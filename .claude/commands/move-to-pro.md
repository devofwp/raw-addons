---
description: Move the next free widget(s) from features/free-to-pro/PLAN.md into raw-addons-pro, verify, and tick them off.
argument-hint: "[--N | ClassName ...]  e.g. --3, or ImageSwap — omit for the next one"
---

Move widgets from the free plugin (`raw-addons`) to the pro plugin (`../raw-addons-pro`)
following `features/free-to-pro/PLAN.md`.

## Which widgets

Arguments: `$ARGUMENTS`

- empty → the next 1 unchecked widget in PLAN.md
- `--N` (e.g. `--3`) → the next N unchecked widgets, in plan order
- one or more class names (e.g. `ImageSwap PhotoStack`) → exactly those

`./features/free-to-pro/inventory.sh --next N` prints the next N. Say which widgets you
picked before starting. If a named widget is not in PLAN.md's move list or is already
`[x]`, stop and ask.

## Ground rules

- Work on the checked-out branch of both repos. No new branches, no commits, no push.
- **Never duplicate free code into pro.** The moved class keeps `use RawAddons\...` for
  everything that stays in free: `RawAddons\Abstracts\ElementorBase` (it resolves the
  editor category via `WidgetRegistry`), the `FieldsTraits`, `Fns`, `WooFns`, renderers,
  shared templates and SCSS components. Only what the widget *owns* moves.
- The pro side must not fatal without free: moved widgets are registered only inside a
  `class_exists( '\RawAddons\Abstracts\ElementorBase' )` guard (see step 3).
- Free keeps the widget's `setting_map` and `category_map` entries — that is how the
  existing pro widgets (Unfold, MegaMenu…) get their toggle and editor category.

## Per widget

### 1. Inventory

```bash
./features/free-to-pro/inventory.sh <Class>
```

Stop and ask if it reports `COLLISION`, a missing pro repo, or "registered: NO".
`Particals` is the planned exception — follow its note in PLAN.md instead of the steps
below. Read the class file and its owned templates before moving anything.

### 2. Move what the widget owns (free → pro, same relative paths)

| Free | Pro |
|---|---|
| `app/Elementor/Widgets/{Class}.php` | `app/Elementor/Widgets/{Class}.php` |
| `templates/elementor/{dir}/` — only dirs inventory marks `owned` | `templates/elementor/{dir}/` |
| `src/sass/blocks/_{css-slug}.scss` | `src/sass/blocks/_{css-slug}.scss` |
| `src/js/elementor-features/modules/{js-slug}.js` — only if no free widget maps to the same slug in `js_map()` | same path |

**Template files a free helper loads by path stay in free.** Before moving an `owned`
template dir, `grep -rn "templates/elementor/{dir}" app/` in free. A file referenced there
(e.g. `post-comments/comments.php`, loaded by `PostCommentsFns::template_path()` via
`RAW_ADDONS_BASE_DIR`) stays put; move only the files the widget itself renders.

**Shared JS stays in free.** If any widget that stays free maps to the same `js_map()`
slug (e.g. `product-quick-view`, `product-list` — free product cards use them), leave the
module *and* the moved widget's free `js_map` line where they are, and add no pro
`JS_FILES` entry. Pro keys default to enabled, so the shared script keeps shipping.

Run file moves with `bash -euo pipefail` (the user shell is zsh, which does not
word-split `$var` — an empty variable once turned `mv templates/elementor/$S` into
moving the whole templates folder). Precheck every path before each `mv`.

Then edit the moved files:

- Namespace → `RawAddonsPro\Elementor\Widgets`. Keep every `use RawAddons\...` import;
  add `use RawAddons\Abstracts\ElementorBase;` explicitly if the class relied on
  same-namespace resolution for anything that stayed in free.
- Text domain `'raw-addons'` → `'raw-addons-pro'` in the class and moved templates.
- `Fns::get_template( 'elementor/{owned-dir}/…', <any args> )` → add `true` as the third
  argument (the second is not always `$settings` — some pass `$this->get_settings_for_display()`) (`$pro_check`, loads from `RAW_ADDONS_PRO_BASE_DIR/templates/`). Calls to
  SHARED template dirs stay unchanged. Check templates that include sub-templates too.
- SCSS: a relative `@use '../components/x'` that does not exist in pro → `@use
  'components/x'`. The widget CSS build falls back to free's `src/sass`, so shared
  partials resolve without being copied.
- Delete free's built assets for the slug: `assets/css/widgets/{css-slug}.css`,
  `{css-slug}-rtl.css`, `assets/js/widgets/{js-slug}.js` (and any `.map`).

### 3. Wire it into pro

- `app/Controllers/ElementorController.php` → `use` the class and add it in
  `raw_addons_elemetor_widgets()`, inside this guarded block (create it on the first move,
  append to it afterwards):

  ```php
  // Widgets moved from the free plugin; they extend free's ElementorBase and traits.
  if ( class_exists( '\RawAddons\Abstracts\ElementorBase' ) ) {
  	$widgets[] = ImageSwap::class;
  }
  ```

- `app/Managers/WidgetAssets.php` → add `'{Class}' => '{css-slug}'` to `CSS_FILES` and,
  if it has JS, `'{Class}' => '{js-slug}'` to `JS_FILES`.
- Static hooks the free plugin registered for this class (AJAX handlers etc., listed under
  "other references") move to pro's `ElementorController::__construct()`, like
  `AdvancedSearch::ajax_suggest`. Helpers they call that live in free stay in free.

### 4. Unwire it from free

- `app/Controllers/ElementorController.php` → remove `'{Class}'` from the widget list.
- `app/Managers/WidgetRegistry.php` → remove its `css_map()` line, and its `js_map()` line
  unless that module is shared (see above).
- `src/js/settings/components/sections/WidgetsSettings.jsx` → add `pro: true` to its entry.
- Every other reference inventory listed: fix it, or say why it is fine (docs/tests in
  `features/new-widgets/` just need the path updated where they load the class file).
  `features/new-widgets/test-*.php` (run by `dev.sh checks`) read the widget class, template
  and SCSS by path: add `$pro = dirname( $plugin ) . '/raw-addons-pro';` and repoint just
  those three; helpers and traits stay on `$plugin`.

## After all selected widgets are moved

Build and verify once for the batch:

```bash
composer dump-autoload                                   # free
(cd ../raw-addons-pro && composer dump-autoload)
npm run build:widgets                                    # free CSS/JS
(cd ../raw-addons-pro && npm run build:widgets)          # pro CSS/JS
npm run build                                            # free settings bundle (pro: true)
./features/new-widgets/dev.sh checks
```

Read the *whole* `checks` output (e.g. `grep -vE ' 0 failed| 0 problem|all files parse'`), not
just lines with "failed" — the control-id and grid checks report `N problem(s)`.

Per moved widget:

- `php -l` on the moved class and templates in pro.
- `ls ../raw-addons-pro/assets/css/widgets/{css-slug}.css` (and JS) exists; free's copy
  does not.
- `./features/new-widgets/dev.sh render raw-addons-{slug}` with pro active renders markup
  and no PHP notices. If the site is down, say so in one line and mark the widget as
  moved-but-unrendered rather than verified.
- `grep -rnw '{Class}' app src/js templates` in free returns only the registry
  setting/category lines (plus a shared `js_map` line) and the settings entry.
- **Browser test on http://test.local/ — required for every moved widget.** Put it on the
  visual page with `./features/new-widgets/dev.sh visual raw-addons-{slug} ['{json}']`,
  open http://test.local/test-4/ with Claude in Chrome, and confirm: every style block
  renders, its CSS loads from `raw-addons-pro/assets/css/widgets/`, no PHP notices in the
  markup, no console errors, and the interactive part works (open the modal, toggle,
  submit…). Undo any test data you add (cart, wishlist, compare). Screenshot each widget.
  Finish with `./features/new-widgets/dev.sh visual restore` and close the tab.

Only tick `- [x]` in PLAN.md for widgets that passed. If one fails and cannot be fixed,
leave it `[ ]`, put the files back the way they were, and report it.

## Changelog (both repos)

Neither repo has a readme changelog yet. Use `CHANGELOG.md` at each plugin root; create it
on first use with an unreleased block one segment above the released version
(`RAW_ADDONS_VERSION` / `RAW_ADDONS_PRO`, currently 4.1.1):

```
= 4.1.1.1 ( UNRELEASE ) =
```

If the topmost block is already `( UNRELEASE )`, append to it. One line per batch per repo,
≤16 words, e.g. free `Tweak: Image Swap, Photo Stack moved to Raw Addons Pro.` and pro
`New: Image Swap and Photo Stack widgets (moved from the free plugin).` Do not touch
version headers or `Stable tag`.

## Report

Short: widgets moved, browser-verified or not, anything left over, and `Progress: X/55` from
PLAN.md. Then `git status --short` for both repos and ask whether to commit.
