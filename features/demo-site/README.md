# Raw Addons demo site

The showcase site for Raw Addons free + Pro: a home page, a filterable library of every widget, one page per
widget with each of its styles, and a **Copy** button on every style that pairs with the plugin's
**Raw Addons Live Paste** editor command.

Local site: **http://test-hpy.local/** (LocalWP site `test-hpy`), theme **Orbiq** + **Orbiq Core**,
Elementor, WooCommerce, Raw Addons + Raw Addons Pro. Nothing in this folder ships with the plugin
(`devTools/build.js` only packages `app/`, `assets/`, `templates/` …).

## Setup on a fresh Local site

```bash
W="$HOME/Local Sites/test-hpy/app/public/wp-content"; C=~/GithubProjects/code
ln -s $C/raw-addons      "$W/plugins/raw-addons"
ln -s $C/raw-addons-pro  "$W/plugins/raw-addons-pro"
ln -s $C/orbiq-core      "$W/plugins/orbiq-core"
ln -s $C/orbiq           "$W/themes/orbiq"
mkdir -p "$W/mu-plugins" && ln -s $C/raw-addons/features/demo-site/mu-plugin/raw-addons-demo.php "$W/mu-plugins/"

cd $C/raw-addons/features/demo-site
./wpt plugin install elementor woocommerce --activate
./wpt theme activate orbiq
./wpt plugin activate orbiq-core raw-addons raw-addons-pro
```

`wpt` is wp-cli for the Local site (it finds Local's per-site MySQL socket). `RD_SITE` picks another site.
Builds run as the admin in `.wp-user` (`RD_USER` overrides), so every widget setting is saved as written.

Every section is a real widget with its own controls; the demo has no HTML widgets (see `WIDGETIZE.md`).

## Build (all idempotent — re-run any step)

```bash
assets/render.sh                 # art + product PNGs (headless Chrome) — only after editing the lists
./wpt eval-file seed.php         # media, authors, 9 posts, 8 products + reviews, options
./wpt eval-file widgets.php      # /widgets/<name>/ for every widget + the /widgets/ index
./wpt eval-file widgets.php post-grid team   # only these widgets
./wpt eval-file site.php         # theme options, header/footer, Home, Pricing, Blog, menu
```

`site.php` reads the catalog `widgets.php` stores, so run `widgets.php` first.

## Docs (/docs/)

```bash
node docs-shots.mjs              # screenshot every style of every widget page → uploads/rd-docs/<widget>/<n>.webp (~25 min)
node docs-shots.mjs team         # only these
./wpt eval-file docs.php         # /docs/, /docs/widgets/ and /docs/widgets/<name>/ for every widget
./wpt eval-file docs.php team    # only these widget pages (+ the two index pages)
```

Each widget page is generated from the widget's registered Elementor settings, read in editor mode
(`rd_docs_editor_controls()` turns off Elementor's optimized control loading, which strips labels on the
front end): quick start, a screenshot gallery of every style (named exactly as on the demo page), a table per
Content section, Style tab sections as cards (or tables when they hold behaviour settings such as Ajax filter),
and the Raw Addons extensions on the Advanced tab. All of it is widgets: Sidebar Nav (left), Hero Banner,
Notice Box, Section Intro, Icon Card Grid (steps, shots), Spec Table (settings), Button Group (pager) and
Anchor Nav in its List look ("On this page"), in three containers whose side columns use the Sticky extension. Re-run `docs.php` after a release, and `docs-shots.mjs`
after rebuilding demo pages. Screenshots are build output and stay in the site's uploads, not in git.

## How the pieces fit

| File | What it does |
|---|---|
| `lib.php` | Elementor JSON builders (`rd_c`, `rd_w`, `rd_kit`, `rd_band`, `rd_cols`, `rd_btn`), `rd_save_page`, `rd_template` (Pro header/footer builder), `rd_media` (imports `assets/` once, keyed by `_rd_src`). |
| `catalog-lib.php` | Widget catalog (category, free/pro), demo settings (`rd_fill_media` swaps placeholder images for demo art/portraits, `rd_fill_sources` points post/product/author widgets at seeded content), page parts (hero, style nav, variant block, related, CTA). |
| `copy.php` | Category names/icons/colours and the one-line description of every widget. **Add a line here when a widget is added.** |
| `overrides.php` | Per-widget tweaks: settings for every block, a replacement block list, dark stage, a note. |
| `../new-widgets/variants-lib.php` | Style discovery shared with the visual-test harness: one block per option of the widget's layout/style control. |
| `mu-plugin/raw-addons-demo.php` | Demo-only: fonts, Lucide, `site.css`/`site.js` inline. |
| `site.css`, `site.js` | Demo-wide tokens, sticky header wrapper, in-stage previews, and the toast shown after a Copy. |
| `docs-lib.php`, `docs.php` | Docs: settings model turned into Spec Table rows; page builder for /docs/. |
| `docs-shots.mjs` | Style screenshots for the docs (puppeteer-core + the installed Chrome). |

### Copy → Live Paste

Each style block is a Panel Header (numbered look, action **Copy**) over a stage container. The Copy action
names a container by its CSS ID (`rd-copy-N`, the unstyled box inside the stage, so the stage frame is not
copied). The plugin's `CopyPayload` (`app/Helper/CopyPayload.php`) finds those IDs in the page's
`_elementor_data`, drops settings that look like credentials (token, API key, secret…), and prints them as
`{ type: 'elementor', siteurl, elements: [ … ] }` — the exact shape of Elementor's own clipboard, **with no
extra keys** (Elementor refuses data with extra keys). The button puts that JSON on the clipboard
(`navigator.clipboard`, or `execCommand` on plain http) and fires `raw-addons:copied`, which `site.js` turns
into the toast.

In the editor, the plugin's **Raw Addons Live Paste** (`src/js/admin/live-paste.js`) reads the clipboard, refuses
blocks whose widgets are not active on the site (a Pro widget on a free install), and runs Elementor's
`document/ui/paste` with the raw data. Because `siteurl` differs from the receiving site, Elementor calls
`import_from_json` and imports the images. Without clipboard access (http sites) it opens Elementor's
"Paste from other site" dialog, which takes the same JSON — so that native command works too.

Widgets in `rd_excluded()` (`catalog-lib.php`) get no page: `partical` needs particles.js, which neither plugin ships.

Free widgets' numbered layouts above `free_layout_limit()` (3) need Pro; the widget page marks those styles **Pro**.
