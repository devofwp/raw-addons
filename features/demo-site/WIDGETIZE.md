# Demo site: static HTML → widgets

Every section of the demo (http://test-hpy.local/) used to be an Elementor **HTML widget** filled by
`rd_html()` and styled by `site.css`. The rule now: every visible piece is a real widget with real
controls. Sections are rebuilt from new Raw Addons widgets (free plugin) plus existing ones, and the
same widgets are reused on every demo page.

## New widgets (raw-addons, free)

| Widget | Slug | Replaces |
|---|---|---|
| Hero Banner | `hero-banner` | home hero, pricing hero, widget-index hero, widget-page hero (crumbs, icon, tags, tip) |
| Section Intro | `section-intro` | every kicker + h2 + text block, Live Copy split text, FAQ intro, related head |
| Icon Card Grid | `icon-card-grid` | category tiles, feature grid, how-to steps, widget cards, filterable widget index |
| CTA Banner | `cta-banner` | the CTA band on every page |
| Notice Box | `notice-box` | announcement bar, demo notes, hero tip, how-to note |
| Panel Header | `panel-header` | browser-window bar, live-card head, style header with the Copy button |
| Anchor Nav | `anchor-nav` | sticky style navigation on widget pages; List look = docs "On this page" |
| Button Group | `button-group` | header buttons, docs previous / next |
| Sidebar Nav | `sidebar-nav` | docs sidebar (grouped links, filter, current page) |
| Spec Table | `spec-table` | docs settings tables and Style-tab cards |

Shared: `UiKitTrait` (buttons and checks repeaters, colours, text styles), `UiKit` render helpers,
`src/sass/components/_ui-kit.scss` (buttons, kicker, checks, badges), and the Panel Header copy
payloads (`app/Helper/CopyPayload.php`). Icon Card Grid also has a Shot look (picture cards) and Notice
Box an Accent look (tip on a light background).

## Existing widgets reused

Pricing Table (plans), Comparison Table (plan compare), Testimonial (quotes), Advanced Accordion (FAQ),
Site Logo + Nav Menu (header, footer link columns from WP menus), Social Icon (footer), Heading (outlined
footer wordmark), Text Editor (footer small print), Image (Live Copy visual, rendered from `assets/flow.html`).
Stats use Icon Card Grid's Stat look.

## Groups

- [x] **G1 Shared kit + Hero Banner + Section Intro + CTA Banner + Notice Box**
- [x] **G2 Icon Card Grid** (tiles, features, steps, cards, filterable index)
- [x] **G3 Panel Header + Anchor Nav + copy payloads in the plugin**
- [x] **G4 Rebuild pages**: widget pages (`catalog-lib.php`, `widgets.php`), Home + Pricing (`site.php`)
- [x] **G5 Header + footer** templates from widgets
- [x] **G6 Docs** (`docs.php`): sidebar, article, TOC

Section bands (ink / soft backgrounds, padding) are Elementor container settings set by `rd_band()` in
`lib.php`, not CSS classes. `site.css` keeps only demo-wide tokens, the sticky header wrapper, in-stage
previews of fixed-position widgets, and the toast. No published page has an HTML widget (checked in the DB).
