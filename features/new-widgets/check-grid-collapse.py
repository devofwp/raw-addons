#!/usr/bin/env python3
"""
Checks that a grid which collapses to one column on mobile really collapses.

The trap this exists for: a desktop rule like

    .raw-addons-x.layout-columns > .side { grid-column: 2; }

is (0,3,0) — or (1,3,0) once an id is involved — while the collapse mixin's
`> * { grid-column: 1 / -1 }` reset is only (0,2,0)/(0,3,0). **A media query
does not raise specificity**, so the desktop rule keeps winning inside it, and
`grid-column: 2` in a single-track grid silently creates an implicit second
column. Desktop looks right, phones are broken — exactly the sort of thing that
survives to production. Found in W-13, present in W-11 and W-12 as shipped.

Scope is deliberately narrow, so this reports bugs rather than noise: it looks
only at grid hosts that a media query collapses to a **single track**, and only
at the children that host places by name. A grid that places children at every
viewport (the metro grid, the video overlay layers) is not collapsing and is not
this widget's problem.

A specificity tie is fine — the media-query block is emitted after the desktop
rules, so source order settles it. Anything *lower* is a bug.

Run:  python3 features/new-widgets/check-grid-collapse.py
"""
import re
import subprocess
import sys
from pathlib import Path

PLUGIN_DIR = Path(__file__).resolve().parents[2]
CSS_DIR = PLUGIN_DIR / 'assets' / 'css' / 'widgets'
# Widgets moved to the pro plugin show up as deleted SCSS here; their CSS is built there.
PRO_CSS_DIR = PLUGIN_DIR.parent / 'raw-addons-pro' / 'assets' / 'css' / 'widgets'


def changed_slugs():
    """Widget slugs whose SCSS is modified in the working tree.

    Same default as check-controls.py, and for the same reason: the older
    widgets have pre-existing problems of their own (see RESUME.md), and a
    check that always fails is a check nobody runs. `--all` widens it.
    """
    try:
        out = subprocess.run(
            ['git', 'status', '--porcelain'],
            cwd=PLUGIN_DIR, capture_output=True, text=True, check=True,
        ).stdout
    except Exception:
        return None

    slugs = set()
    for line in out.splitlines():
        path = line[3:].strip().strip('"')
        m = re.search(r'src/sass/(?:blocks|components)/_([a-z0-9-]+)\.scss$', path)
        if m:
            slugs.add(m.group(1))
    return slugs


def specificity(selector):
    """(id, class, element) — good enough for the flat selectors this build emits."""
    s = selector.strip()
    ids = len(re.findall(r'#[\w-]+', s))
    classes = (
        len(re.findall(r'\.[\w-]+', s))
        + len(re.findall(r'\[[^\]]+\]', s))
        + len(re.findall(r':(?!:)[\w-]+', s))
    )
    elements = len(re.findall(r'(?:^|[\s>+~])([a-z][\w-]*)', s))
    return (ids, classes, elements)


def rules(css):
    """[(selector, declarations, inside_media)] in source order."""
    out, i, in_media = [], 0, False
    while i < len(css):
        j = css.find('{', i)
        if j < 0:
            break
        head = css[i:j].strip()
        if head.startswith('@media'):
            in_media = True
            i = j + 1
            continue
        k = css.find('}', j)
        if k < 0:
            break
        body = css[j + 1:k]
        for sel in head.split(','):
            out.append((sel.strip(), body, in_media))
        i = k + 1
        if in_media and css[i:i + 1] == '}':
            in_media = False
            i += 1
    return out


def child_of(selector):
    """The last simple selector, i.e. the child being placed."""
    return re.split(r'[\s>]+', selector.strip())[-1]


def host_of(selector):
    """Everything before the final child, i.e. the grid host."""
    parts = re.split(r'(?=[\s>]+)', selector.strip())
    return ''.join(parts[:-1]).strip().rstrip('>').strip() or selector.strip()


SINGLE_TRACK = re.compile(r'grid-template-columns:\s*(?:minmax\(0,\s*1fr\)|1fr|100%)\s*(?:;|$)')

# `grid-column` values that are still correct once the grid has one track.
# Anything else — `2`, `2 / 3`, `span 2` — points at a track that no longer
# exists, and the browser answers by inventing an implicit one.
SAFE_COLUMN = {'1', '1/-1', '1/2', 'auto', 'initial', 'unset'}


def column_value(body):
    """The last grid-column declaration in a rule body, normalised."""
    found = re.findall(r'grid-column:\s*([^;}]+)', body)
    return re.sub(r'\s+', '', found[-1]).lower() if found else None


def main():
    check_all = '--all' in sys.argv[1:]
    named = {a for a in sys.argv[1:] if not a.startswith('-')}
    slugs = named or (None if check_all else changed_slugs())

    problems = []
    hosts_checked = 0
    files_checked = 0

    for path in sorted(CSS_DIR.glob('*.css')) + sorted(PRO_CSS_DIR.glob('*.css')):
        if path.name.endswith('-rtl.css'):
            continue
        if slugs is not None and path.stem not in slugs:
            continue

        css = path.read_text()
        if 'grid-column' not in css or '@media' not in css:
            continue

        files_checked += 1
        parsed = rules(css)

        # Hosts a media query collapses to one track. Those are the only grids
        # where a leftover `grid-column: 2` can do damage.
        collapsing = {
            sel.strip()
            for sel, body, in_media in parsed
            if in_media and SINGLE_TRACK.search(body)
        }

        if not collapsing:
            continue

        def under_collapsing_host(sel):
            h = host_of(sel)
            return any(h == c or h.startswith(c) or c.startswith(h) for c in collapsing)

        desktop, mobile = {}, {}
        for sel, body, in_media in parsed:
            if 'grid-column' not in body or not under_collapsing_host(sel):
                continue
            key = child_of(sel)
            if key == '*':
                continue
            if not in_media and column_value(body) in SAFE_COLUMN:
                # Placed in track 1, which survives the collapse untouched.
                continue
            target = mobile if in_media else desktop
            target[key] = max(target.get(key, (0, 0, 0)), specificity(sel))

        # The blanket `> *` reset inside the media query is the floor every
        # named child has to clear.
        blanket = max(
            (
                specificity(sel)
                for sel, body, in_media in parsed
                if in_media and 'grid-column' in body and child_of(sel) == '*' and under_collapsing_host(sel)
            ),
            default=(0, 0, 0),
        )

        for key, dspec in sorted(desktop.items()):
            hosts_checked += 1
            mspec = max(mobile.get(key, (0, 0, 0)), blanket)
            if mspec < dspec:
                problems.append(
                    f'{path.name}: `{key}` is placed at {dspec} on desktop but only reset at '
                    f'{mspec} inside the media query — it keeps its desktop column on mobile'
                )

    scope = 'all widgets' if check_all else ('named widgets' if named else 'widgets changed in the working tree')
    print(f'  {hosts_checked} placed child(ren) checked in {files_checked} collapsing grid stylesheet(s) ({scope})')
    for p in problems:
        print(f'  {p}')
    print(f'  {len(problems)} problem(s)')

    return 1 if problems else 0


if __name__ == '__main__':
    sys.exit(main())
