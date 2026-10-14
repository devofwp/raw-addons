#!/usr/bin/env python3
"""
Static checks on Elementor widget controls.

Catches the two mistakes that fatal or silently break a widget on load:

  1. The same control id registered twice within one widget (Elementor throws).
  2. A `condition` / `conditions` pointing at a control id that does not exist
     (the control it guards then never shows, and nothing reports why).

Traits are resolved through each widget's `use ...Trait;` statements, so a
widget composed from shared field traits is checked as the whole thing
Elementor actually sees.

Repeater controls are ignored on both sides, because they live in their own
namespace: their ids may freely repeat ids the widget already uses, and a
`condition` inside a repeater row refers to its *sibling row fields*, not to
the widget's controls. Scanning only one side of that — which this did until
W-14 added the first repeater with a conditional field — reports every such
condition as dangling.

    # widgets changed in the working tree (default)
    python3 features/new-widgets/check-controls.py

    # named widgets
    python3 features/new-widgets/check-controls.py ProductGrid ProductCarousel

    # everything, including the legacy widgets
    python3 features/new-widgets/check-controls.py --all

The default is deliberately narrow. The older widgets in this plugin carry
long-standing duplicate ids; auditing them is its own task, and failing every
run on them would make this check useless as a gate for new work.
"""

import os
import re
import subprocess
import sys

PLUGIN_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
WIDGET_DIR = os.path.join(PLUGIN_DIR, "app", "Elementor", "Widgets")
PRO_WIDGET_DIR = os.path.join(os.path.dirname(PLUGIN_DIR), "raw-addons-pro", "app", "Elementor", "Widgets")

# Only `$this->` registrations — `$repeater->add_control` is a separate namespace.
REGISTER_RE = re.compile(
    r"\$this->(?:add_control|add_responsive_control)\(\s*\n?\s*'([^']+)'"
)
# Variables holding an Elementor Repeater. Only registrations on *these* are
# carved out before conditions are collected — a widget that registers through
# some other object (`$object->add_control(...)`, where `$object` is the widget)
# is still in the widget's own namespace and must stay checked.
REPEATER_VAR_RE = re.compile(r"\$([A-Za-z_][A-Za-z0-9_]*)\s*=\s*new\s+Repeater\s*\(")
GROUP_RE = re.compile(r"\$this->add_group_control\(")
SECTION_RE = re.compile(
    r"\$this->(?:start_controls_section|start_controls_tabs|start_controls_tab)\(\s*\n?\s*'([^']+)'"
)
NAME_RE = re.compile(r"'name'\s*=>\s*'([^']+)'")
CONDITION_RE = re.compile(r"'(conditions?)'\s*=>\s*\[")
CONDITION_KEY_RE = re.compile(r"'([A-Za-z0-9_]+)!?'\s*=>")
CONDITION_NAME_RE = re.compile(r"'name'\s*=>\s*'([^']+)'")
USE_TRAIT_RE = re.compile(r"^\s*use\s+([A-Za-z0-9_\\]+Traits?)\s*;", re.M)

# Keys that appear inside a `conditions` array but are not control ids.
CONDITION_KEYWORDS = {"relation", "terms", "name", "operator", "value"}


def read(path):
    with open(path, encoding="utf-8") as fh:
        return fh.read()


def balanced_block(src, open_index):
    """Return the text between the bracket at open_index and its match."""
    depth = 0
    for i in range(open_index, len(src)):
        c = src[i]
        if c == "[":
            depth += 1
        elif c == "]":
            depth -= 1
            if depth == 0:
                return src[open_index + 1 : i]
    return ""


def registered_ids(src):
    """Control ids the file registers, plus the section/tab ids it opens."""
    ids = REGISTER_RE.findall(src)

    # Group controls take their id from the 'name' key of the array argument.
    for m in GROUP_RE.finditer(src):
        bracket = src.find("[", m.end())
        if bracket == -1:
            continue
        block = balanced_block(src, bracket)
        found = NAME_RE.search(block)
        if found:
            ids.append(found.group(1))

    return ids, SECTION_RE.findall(src)


def strip_repeater_calls(src):
    """
    Blank out `$repeater->add_control( ... )` calls, keeping offsets intact.

    A condition inside one of those refers to another field of the same
    repeater row, which is a different namespace from the widget's controls —
    so it must not be checked against them. Replacing the call with spaces
    rather than deleting it keeps every other offset in the file unchanged.

    The variables are found from their `new Repeater()` assignment rather than
    by name, so this cannot accidentally silence a widget that registers its
    real controls through some other variable.
    """
    repeater_vars = set(REPEATER_VAR_RE.findall(src))

    if not repeater_vars:
        return src

    call_re = re.compile(
        r"\$(?:%s)->(?:add_control|add_responsive_control|add_group_control)\("
        % "|".join(re.escape(v) for v in sorted(repeater_vars))
    )

    out = list(src)
    for m in call_re.finditer(src):
        bracket = src.find("[", m.end())
        if bracket == -1:
            continue
        block = balanced_block(src, bracket)
        for i in range(m.start(), bracket + len(block) + 2):
            if i < len(out) and out[i] != "\n":
                out[i] = " "
    return "".join(out)


def condition_targets(src):
    """Control ids referenced by `condition` / `conditions` arrays."""
    src = strip_repeater_calls(src)

    out = []
    for m in CONDITION_RE.finditer(src):
        block = balanced_block(src, src.index("[", m.end() - 1))
        if m.group(1) == "condition":
            out.extend(CONDITION_KEY_RE.findall(block))
        else:
            out.extend(CONDITION_NAME_RE.findall(block))
    return [c for c in out if c not in CONDITION_KEYWORDS]


def trait_files(src):
    """
    Resolve `use SomeTrait;` to trait file paths.

    A widget names each trait twice — once as a namespace import at the top of
    the file, once as a `use` inside the class body — so deduplicate, or every
    control in a shared trait reads as a duplicate of itself.
    """
    files = []
    for fq in USE_TRAIT_RE.findall(src):
        short = fq.rsplit("\\", 1)[-1]
        for root, _dirs, names in os.walk(os.path.join(PLUGIN_DIR, "app")):
            if short + ".php" in names:
                path = os.path.join(root, short + ".php")
                if path not in files:
                    files.append(path)
                break
    return files


def changed_widgets():
    """Widget files added or modified in the working tree."""
    try:
        out = subprocess.run(
            ["git", "status", "--porcelain"],
            cwd=PLUGIN_DIR,
            capture_output=True,
            text=True,
            check=True,
        ).stdout
    except (subprocess.CalledProcessError, FileNotFoundError):
        return []

    names = []
    for line in out.splitlines():
        path = line[3:].strip()
        if path.startswith("app/Elementor/Widgets/") and path.endswith(".php"):
            names.append(os.path.basename(path)[:-4])
    return names


def check(name):
    """Check one widget. Returns a list of problem strings."""
    path = os.path.join(WIDGET_DIR, name + ".php")
    if not os.path.isfile(path):
        # Widgets moved to the pro plugin show up here as deletions; check the pro copy.
        path = os.path.join(PRO_WIDGET_DIR, name + ".php")
    if not os.path.isfile(path):
        return [f"{name}: no such widget file"]

    src = read(path)
    sources = [(name + ".php", src)]
    sources += [(os.path.basename(t), read(t)) for t in trait_files(src)]

    seen = {}
    sections = []
    conditions = []
    problems = []

    for label, text in sources:
        ids, secs = registered_ids(text)
        sections.extend(secs)
        conditions.extend((c, label) for c in condition_targets(text))

        for cid in ids:
            if cid in seen:
                problems.append(
                    f"{name}: duplicate control id '{cid}' ({seen[cid]} and {label})"
                )
            seen[cid] = label

    known = set(seen) | set(sections)
    for cid, label in conditions:
        if cid not in known:
            problems.append(
                f"{name}: condition targets unknown control '{cid}' (in {label})"
            )

    return problems


def main():
    args = [a for a in sys.argv[1:] if not a.startswith("-")]
    check_all = "--all" in sys.argv

    if check_all:
        names = sorted(f[:-4] for f in os.listdir(WIDGET_DIR) if f.endswith(".php"))
        scope = "all widgets"
    elif args:
        names = args
        scope = "named widgets"
    else:
        names = changed_widgets()
        scope = "widgets changed in the working tree"

    if not names:
        print("  no widgets to check (nothing changed — pass names or --all)")
        return 0

    problems = []
    for name in names:
        problems.extend(check(name))

    for p in problems:
        print(f"  {p}")

    print(f"  {len(names)} {scope} checked, {len(problems)} problem(s)")
    return 1 if problems else 0


if __name__ == "__main__":
    sys.exit(main())
