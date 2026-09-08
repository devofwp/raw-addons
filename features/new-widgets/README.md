# New Widgets — Roadmap & Status

Gap analysis of TLP Raw Addons (free + pro, ~115 widgets) against Essential Addons,
The Plus Addons, PowerPack, Royal Addons and ElementsKit. Everything listed here is a
widget those plugins ship that this plugin does **not** have.

**Wiring steps for each widget:** see [`ADD-WIDGET-GUIDE.md`](./ADD-WIDGET-GUIDE.md).

---

## Progress

| Phase | Focus | Done | Total |
|---|---|---|---|
| 1 | WooCommerce | 3 | 18 |
| 2 | Forms | 0 | 11 |
| 3 | Theme Builder / Dynamic | 0 | 19 |
| 4 | Utility & Content | 0 | 33 |
| 5 | Feeds & Integrations | 0 | 15 |
| 6 | Data & Charts | 0 | 8 |
| | **Total** | **3** | **104** |

**Status key:** `[ ]` not started · `[~]` in progress · `[x]` complete

---

## Phase order — why

1. **WooCommerce first.** It is the single biggest hole (0 of ~20 widgets; EAE ships 20+,
   Royal ~18). WooCommerce is installed on this dev site, so every widget is verifiable
   end to end as it is built.
2. **Forms second.** Cheap to build (mostly controls + CSS over an existing shortcode) and
   their absence is a visible checkbox gap on comparison pages. Deferred behind Woo only
   because CF7/WPForms/Gravity are *not* installed locally — each needs its plugin
   installed before it can be verified.
3. **Theme builder parts third.** The pro plugin already has a header/footer builder but
   almost no dynamic widgets to fill it, so these unlock work already paid for.
4. **Utility singles fourth.** Each is roughly a day, no third-party dependency.
5. **Feeds/integrations fifth**, then **data/chart extensions** last.

---

## Phase 1 — WooCommerce (3/18)

> **Shared Woo foundation** — built with W-01/W-02 and reused by every remaining
> product widget:
>
> | File | Role |
> |---|---|
> | `app/Helper/WooFns.php` | `is_active()`, `product_query()`, `badges()`, `add_to_cart_link()`, `inactive_notice()` |
> | `app/Elementor/FieldsTraits/ProductQueryTrait.php` | The Query control section |
> | `app/Elementor/FieldsTraits/ProductCardTrait.php` | Card element controls + 9 card style sections |
> | `templates/elementor/product-parts/card.php` | The card markup |
> | `src/sass/components/_product-card.scss` | The card CSS, scoped to `.raw-addons-product-scope` |
> | `src/sass/components/_woo-messages.scss` | The `.rpg-notice` / `.rpg-empty` message styles, used by every Woo widget |
>
> Term-based widgets (W-03 on) reuse `WooFns` and `_woo-messages.scss` but not
> the product query or card — see W-03.
>
> A new product widget should only need its own layout controls, template wrapper
> and block SCSS.

- [x] **W-01 · Product Grid** — query products, grid layouts, badges, rating, add-to-cart
  - Files: `app/Elementor/Widgets/ProductGrid.php`,
    `templates/elementor/product-grid/default.php`,
    `src/sass/blocks/_product-grid.scss`
  - 4 card styles, 6 query sources, ajax add-to-cart, sale/stock badges,
    responsive columns, equal-height cards, numbered pagination.
    No JS module — reuses WooCommerce's `wc-add-to-cart` script.
  - Added a new `woocommerce` widget category (registry + editor panel + settings screen).
- [x] **W-02 · Product Carousel** — slider variant of the grid
  - Files: `app/Elementor/Widgets/ProductCarousel.php`,
    `templates/elementor/product-carousel/default.php`,
    `src/sass/blocks/_product-carousel.scss`
  - Same 4 card styles and query controls as W-01. Responsive slides-per-view,
    loop, autoplay + pause-on-hover, transition speed, arrows and dots with full
    styling. No JS module — follows the existing `.mew-swiper` pattern, so the
    plugin's frontend bundle boots it (including after an editor re-render),
    exactly like `ImageCarousel`.
**W-01 and W-02 verified on `test.local`** — Elementor 4.2.4, WooCommerce 11.1.0:

- Both register in the editor panel under *Raw Addons — WooCommerce*; both appear on the
  settings screen with working toggles (116 of 116 enabled).
- 8 sample products (`RawTest *`, 3 on sale, 1 out of stock, 4 rated) render correctly in
  all 4 card styles: percentage sale badges, out-of-stock badge, star ratings, sale price
  strike-through, categories, excerpts, hover cart button.
- Out-of-stock products correctly get WooCommerce's "Read more" link instead of an
  add-to-cart button.
- Ajax add-to-cart works end to end — cart count went 0 → 1, button gained `added`,
  "View cart" link appeared.
- Query sources verified: latest, on_sale (3 of 8), best_selling, featured (correctly
  empty, not "everything"), manual with nothing selected (correctly empty, not everything).
  `limit` respected (8 / 4 / 2).
- Carousel: Swiper initialises (`swiper-initialized`, `mewSwiperInstance` set), arrows
  advance slides, 8 bullets, responsive breakpoints in the emitted options JSON.
- No console errors on the frontend or in the editor.

**Bug found and fixed during verification:** WooCommerce scopes its star-rating CSS under
`.woocommerce`, a class only its own pages carry, so ratings rendered as the raw
screen-reader sentence instead of stars. Both templates now add `woocommerce` to the
wrapper, both widgets declare `woocommerce-general` in `get_style_depends()`, and the card
SCSS neutralises Woo's `float: right` on `.star-rating` (written for the shop loop).

**Test fixtures left on the site** (delete whenever you like):
`RawTest *` products (IDs 70–77), 4 placeholder images (66–69), the `Raw Test Apparel` /
`Raw Test Gear` categories, and the page *RawTest Product Widgets* (`?page_id=78`) which
lays out all 4 configurations for eyeballing.
- [x] **W-03 · Product Category Grid** — product_cat terms with image + count
  - Files: `app/Elementor/Widgets/ProductCategoryGrid.php`,
    `templates/elementor/product-category-grid/default.php`,
    `templates/elementor/product-parts/category-card.php`,
    `src/sass/blocks/_product-category-grid.scss`,
    `src/sass/components/_woo-messages.scss` (new shared partial),
    plus `WooFns::product_categories()` and `WooFns::category_image()`.
  - 4 card styles (classic, image overlay, circle centred, horizontal), 4 sources
    (all / top level / subcategories of / manual), 6 orderings, hide-empty,
    exclude, placeholder fallback, singular+plural count labels, description,
    button. No JS module — hover effects are pure CSS.
  - **This queries terms, not posts**, so it does not use `ProductQueryTrait` /
    `ProductCardTrait` / `card.php`. Its query lives in `WooFns` alongside
    `product_query()` so a future Category Carousel reuses it; the card markup is
    already split into `product-parts/category-card.php` for the same reason.
  - Things worth not rediscovering:
    - **`menu_order` is sorted in PHP, not by the query.** WooCommerce keeps the
      drag-and-drop order in the `order` term meta; passing that as `meta_key` to
      `get_terms()` turns the meta query into an INNER JOIN and silently drops
      every category that has never been reordered. `rand` is also PHP-side —
      `get_terms()` has no random orderby. Both skip `number` and slice after
      sorting.
    - **Inherited colour is not enough for the overlay style.** Themes colour
      `h1–h6` and `a:link` directly; those rules match at the same specificity as
      the widget stylesheet but load after it, so a white `.rcg-content` did not
      reach the title. Fixed with an `overlay_text_color` control (default
      `#ffffff`) whose selectors are specific enough — and emitted late enough by
      Elementor — to win. Found in the browser, not by the headless render.
    - Empty `manual` / `child_of` selections show nothing rather than everything,
      the same trap `product_query()` documents.
    - The overlay layout only positions content absolutely on `.rcg-item.has-image`,
      so a category with images switched off does not collapse to a zero-height card.
  - `dev.sh fixtures` now gives one test category a thumbnail, leaves the other
    without one (placeholder path), adds descriptions, and creates the
    `Raw Test Jackets` child category so `top_level` / `child_of` are testable.
    `dev.sh render` gained category markers.
  - **Verified on `test.local`** — Elementor 4.2.4, WooCommerce 11.1.0: all four
    layouts on the demo page; editor panel entry under *Raw Addons — WooCommerce*,
    live control changes re-render the preview; settings toggle present and
    proven to gate registration; every query source, ordering, limit and exclude
    path exercised headlessly; hover zoom and overlay scrim confirmed in the
    browser; no console errors from this plugin.
- [ ] **W-04 · Add to Cart Button** — standalone, any product, quantity + variations
- [ ] **W-05 · Mini Cart** — cart icon + count + dropdown
- [ ] **W-06 · Off-Canvas / Side Cart** — slide-in cart panel
- [ ] **W-07 · Product Filters (Ajax)** — price / category / attribute / rating filters
- [ ] **W-08 · Product Quick View** — modal product preview
- [ ] **W-09 · Wishlist** — add/remove, wishlist page
- [ ] **W-10 · Product Compare** — compare table
- [ ] **W-11 · Cart Page Styler** — style the Woo cart shortcode
- [ ] **W-12 · Checkout Styler** — style the Woo checkout shortcode
- [ ] **W-13 · My Account Styler** — style the Woo account shortcode
- [ ] **W-14 · Single Product Data** — title, price, excerpt, meta, stock
- [ ] **W-15 · Single Product Images** — main image + gallery
- [ ] **W-16 · Single Product Rating & Reviews**
- [ ] **W-17 · Single Product Tabs**
- [ ] **W-18 · Related / Upsell / Cross-sell**

## Phase 2 — Forms (0/11)

- [ ] **W-19 · Contact Form 7 Styler**
- [ ] **W-20 · WPForms Styler**
- [ ] **W-21 · Gravity Forms Styler**
- [ ] **W-22 · Fluent Forms Styler**
- [ ] **W-23 · Ninja Forms Styler**
- [ ] **W-24 · Formidable / Everest Forms Styler**
- [ ] **W-25 · Mailchimp Subscription Form**
- [ ] **W-26 · Login Form**
- [ ] **W-27 · Registration Form**
- [ ] **W-28 · Password Reset Form**
- [ ] **W-29 · Search Form** — non-Ajax, header style

## Phase 3 — Theme Builder / Dynamic (0/19)

- [ ] **W-30 · Nav Menu**
- [ ] **W-31 · Mobile Menu**
- [ ] **W-32 · Site Logo** — widget class (pro has only a template)
- [ ] **W-33 · Post Title**
- [ ] **W-34 · Post Content**
- [ ] **W-35 · Post Excerpt**
- [ ] **W-36 · Featured Image**
- [ ] **W-37 · Post Meta**
- [ ] **W-38 · Author Box**
- [ ] **W-39 · Post Comments**
- [ ] **W-40 · Post Navigation** — prev/next
- [ ] **W-41 · Archive Title**
- [ ] **W-42 · Archive Posts**
- [ ] **W-43 · Search Results**
- [ ] **W-44 · Post Terms** — categories/tags
- [ ] **W-45 · Related Posts**
- [ ] **W-46 · Sidebar / Widget Area**
- [ ] **W-47 · Sitemap / Page List**
- [ ] **W-48 · Language Switcher**

## Phase 4 — Utility & Content (0/33)

- [ ] **W-49 · Back to Top**
- [ ] **W-50 · Reading Progress Bar**
- [ ] **W-51 · Progress Bar** — linear + circular/radial
- [ ] **W-52 · Divider / Animated Separator**
- [ ] **W-53 · Blockquote**
- [ ] **W-54 · Advanced Tooltip** — attach to any element
- [ ] **W-55 · Icon**
- [ ] **W-56 · Icon List**
- [ ] **W-57 · Dark Mode Switcher**
- [ ] **W-58 · Preloader**
- [ ] **W-59 · Custom Mouse Cursor**
- [ ] **W-60 · Interactive Circle**
- [ ] **W-61 · Circle Menu**
- [ ] **W-62 · Lottie Animation** — generic + on-scroll (LordIcon is Lordicon-only)
- [ ] **W-63 · Image Masking**
- [ ] **W-64 · Image Magnifier / Zoom**
- [ ] **W-65 · Audio Player**
- [ ] **W-66 · Video Playlist**
- [ ] **W-67 · Filterable Gallery**
- [ ] **W-68 · Coupon Code**
- [ ] **W-69 · Advertisement Banner**
- [ ] **W-70 · Message Box / Alert**
- [ ] **W-71 · Announcement Bar** — sticky top promo bar
- [ ] **W-72 · Protected Content** — password-gated
- [ ] **W-73 · Conditional Content** — role/date/device rules
- [ ] **W-74 · Cookie Consent**
- [ ] **W-75 · WhatsApp / Phone Floating Button**
- [ ] **W-76 · Weather**
- [ ] **W-77 · QR Code**
- [ ] **W-78 · Date & Clock**
- [ ] **W-79 · Recipe**
- [ ] **W-80 · FAQ Schema**
- [ ] **W-81 · How-To Schema**

## Phase 5 — Feeds & Integrations (0/15)

- [ ] **W-82 · Google Reviews**
- [ ] **W-83 · Business Reviews Wall** — mixed sources
- [ ] **W-84 · Facebook Page / Reviews / Badge**
- [ ] **W-85 · Trustpilot Reviews**
- [ ] **W-86 · YouTube Feed / Gallery**
- [ ] **W-87 · Vimeo Feed**
- [ ] **W-88 · Pinterest Feed**
- [ ] **W-89 · TikTok Feed**
- [ ] **W-90 · RSS Feed Reader**
- [ ] **W-91 · Social Embed** — X / IG / FB / YouTube / Vimeo
- [ ] **W-92 · LMS Course Grid** — LearnDash / Tutor / LifterLMS
- [ ] **W-93 · EDD Downloads Grid**
- [ ] **W-94 · Knowledge Base / Docs Grid**
- [ ] **W-95 · OpenStreetMap / Mapbox**
- [ ] **W-96 · Store Locator**

## Phase 6 — Data & Charts (0/8)

- [ ] **W-97 · Chart from CSV / Google Sheets** — the 5 existing charts are static-data only
- [ ] **W-98 · Gauge Chart**
- [ ] **W-99 · Funnel Chart**
- [ ] **W-100 · Bubble / Scatter Chart**
- [ ] **W-101 · Mixed Chart**
- [ ] **W-102 · Data Table from CSV / Google Sheets**
- [ ] **W-103 · Devices Mockup** — phone/laptop frames
- [ ] **W-104 · Text Path** — text along an SVG path

---

## Explicitly out of scope

Already covered by an existing widget, listed here so they are not re-proposed:

| Competitor widget | Covered by |
|---|---|
| Content Ticker | `NewsTicker`, `TextScroll` |
| Image Comparison / Before-After | `BeforeAfter` (pro) |
| Dual Color Heading | `GradientHeading` |
| Fancy / Animated Text | `AnimatedHeading`, `AnimatedText` (pro) |
| Number Counter | `FunFactor`, `AnimatedCounter` (pro) |
| Meeting Scheduler | `Calendly` |
| 360 Photo Viewer | `Rotation360` (pro) |
| Draw SVG | `SvgDrawing` (pro) |
| Full Page Scroll / Page Piling | `MultiScroll` |
| Stacked Cards | `PhotoStack`, `ImageStackGroup` |
| Code Snippet / Syntax Highlighter | `SourceCode` |
| Restaurant Menu / Price List | `PriceMenu` |
| Popup Box / Modal | `ModalPopup` (pro) |
| Content Toggle / Switcher | `ContentSwitcher`, `AdvancedToggle` (pro) |