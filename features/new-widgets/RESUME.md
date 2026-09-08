# Resume this work

Everything a fresh session needs to continue building the missing widgets. Nothing
here depends on the conversation it came from.

**Fastest path:** open a session in the plugin directory and type `/next-widget`.

---

## The three documents

| File | What it is |
|---|---|
| [`README.md`](./README.md) | The roadmap — 104 missing widgets in 6 phases, with status checkboxes. The source of truth for what is done and what is next. |
| [`ADD-WIDGET-GUIDE.md`](./ADD-WIDGET-GUIDE.md) | The 8 places every widget must be wired into. Miss one and the widget silently has no CSS, no toggle, or no editor entry. |
| This file | Environment setup and the verification loop. |

## The command

`/next-widget` (defined in `.claude/commands/next-widget.md`) picks the next unchecked
widget from the roadmap, builds it against the guide, verifies it, and ticks the box.
`/next-widget W-05` targets a specific one.

The command is committed to the repo, so it works from any machine that has this
repo checked out — including a cloud session at claude.ai/code.

---

## Environment

```bash
bun install                              # or npm install — node_modules is gitignored
./features/new-widgets/dev.sh doctor     # what is available right now
```

`dev.sh` exists because two things about this setup are not discoverable:

1. **The database socket.** `wp-config.php` says `DB_HOST=localhost`, which resolves to a
   system socket that does not exist. Local (localwp.com) puts one socket per site under
   `~/Library/Application Support/Local/run/<site-id>/mysql/mysqld.sock`, and the site id
   is an opaque key in `sites.json`. `dev.sh` looks it up by site name and predefines
   `DB_HOST` through `wp --require` so wp-cli connects.
2. **Widget assets are not built by `npm run build` alone.** Per-widget CSS and JS come
   from `scripts/build-widget-css.js` / `build-widget-js.js`. `assets/css/` and
   `assets/js/` are gitignored, so on a fresh clone every widget is unstyled until you
   build — a missing stylesheet looks exactly like a broken widget.

```bash
./features/new-widgets/dev.sh build              # widget CSS + JS
./features/new-widgets/dev.sh wp <args...>       # wp-cli against the site
./features/new-widgets/dev.sh render <widget>    # render a widget headlessly
./features/new-widgets/dev.sh fixtures           # sample products + demo page
./features/new-widgets/dev.sh checks             # static PHP + control-id checks
```

Set `RAW_SITE` if the Local site is not called `test`. Set `RAW_SOCK` / `RAW_WP` to
override discovery.

## Verification loop

Run all four. The first two work anywhere; the last two need the site running.

```bash
./features/new-widgets/dev.sh checks
./features/new-widgets/dev.sh build
./features/new-widgets/dev.sh fixtures
./features/new-widgets/dev.sh render raw-addons-<slug> '{"limit":4}'
```

Then look at it in a browser — the headless render catches fatals and bad queries, but
not layout or JS:

- **Frontend:** the demo page URL that `fixtures` prints
- **Editor:** the editor URL that `fixtures` prints — confirm the widget appears in the
  panel under its category, and that the preview renders
- **Settings:** `/wp-admin/admin.php?page=raw-addons#/widgets` — confirm the toggle exists.
  This needs `npx wp-scripts build`, which the widget build does *not* cover.

**If the site is stopped** (`doctor` shows no socket, `http://test.local` returns 502),
start it in Local. Without it you can still do `checks` and `build`; say plainly in the
final report that runtime verification did not run, rather than implying it passed.

## Conventions established so far

- New widgets extend `ElementorBase` with a plain `register_controls()`, not the
  array-driven `ElementorWidgetBase`.
- Anything shared by more than one widget in a family goes in a trait under
  `app/Elementor/FieldsTraits/` (controls) or a helper class under `app/Helper/` (logic).
  The WooCommerce family already has `WooFns`, `ProductQueryTrait`, `ProductCardTrait`,
  a shared card template and a shared card SCSS partial — see the README's "Shared Woo
  foundation" box. Reuse them; do not re-derive a product query.
- Shared SCSS lives in `src/sass/components/` and is pulled into a block partial with
  `@use '../components/<name>';`. It must **not** live in `src/sass/blocks/`, where the
  build would emit it as its own orphan stylesheet.
- Widgets that render WooCommerce data need `woocommerce` on the wrapper element and
  `woocommerce-general` in `get_style_depends()` — Woo scopes its own card CSS, star
  ratings included, under that class.
- Carousels emit the `.mew-swiper` + `data-mew-swiper` contract and need no JS module of
  their own; the plugin's frontend bundle initialises them, including after an editor
  re-render.
- **Text that sits on top of an image needs its colour set by a control, not by CSS
  inheritance.** Themes colour `h1–h6` and `a:link` directly. Those rules match at the
  same specificity as a widget stylesheet but load after it, so `color: #fff` on a
  wrapper never reaches the heading inside. Give the layout its own colour control with
  a default — Elementor's generated CSS is both specific and late enough to win, and the
  user can still change it. (Found on W-03's overlay style.)
- Anything a widget renders that is not the widget's own content — the "WooCommerce is
  not active" notice, the empty-result line — is styled by
  `src/sass/components/_woo-messages.scss`. Pull it in with
  `@use '../components/woo-messages';` rather than restating the rules.
- When a widget family renders something the harness cannot see, extend the harness:
  `render.php` carries per-family markers and `fixtures.php` the sample data. A render
  that reports `0 cards` because the marker is product-specific looks exactly like a
  broken widget.

## Known issues, not caused by this work

- `raw-addons-pro/src/js/frontend/scripts.js:39` has a stray `console.log('asdfasdf')`
  firing on every page load.
- `check-controls.py --all` reports ~49 duplicate control ids across the older widgets.
  Real, pre-existing, and its own task — which is why the checker defaults to the
  widgets changed in the working tree rather than failing on all of them.

## Test fixtures on the dev site

`RawTest *` products, the `Raw Test Apparel` / `Raw Test Gear` categories and the
`Raw Test Jackets` child category, four placeholder images, and the page *RawTest
Product Widgets*. `Raw Test Apparel` deliberately has a category thumbnail and
`Raw Test Gear` deliberately has none, so both the image and the WooCommerce-placeholder
paths are on screen. All recreated by `dev.sh fixtures` and safe to delete at any time.
