# New Widgets — Roadmap & Status

Gap analysis of TLP Raw Addons (free + pro, ~115 widgets) against Essential Addons,
The Plus Addons, PowerPack, Royal Addons and ElementsKit. Everything listed here is a
widget those plugins ship that this plugin does **not** have.

**Wiring steps for each widget:** see [`ADD-WIDGET-GUIDE.md`](./ADD-WIDGET-GUIDE.md).

---

## Progress

| Phase | Focus | Done | Total |
|---|---|---|---|
| 1 | WooCommerce | 18 | 18 |
| 2 | Forms | 4 | 11 |
| 3 | Theme Builder / Dynamic | 10 | 19 |
| 4 | Utility & Content | 0 | 33 |
| 5 | Feeds & Integrations | 0 | 15 |
| 6 | Data & Charts | 0 | 8 |
| | **Total** | **32** | **104** |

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

## Phase 1 — WooCommerce (18/18) — complete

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
> | `src/sass/components/_product-grid-layout.scss` | The `card-grid` mixin — the grid the cards sit in, shared by the Grid, the Filters results and Related Products |
> | `src/sass/components/_woo-messages.scss` | The `.rpg-notice` / `.rpg-empty` message styles, used by every Woo widget |
>
> Term-based widgets (W-03 on) reuse `WooFns` and `_woo-messages.scss` but not
> the product query or card — see W-03.
>
> **Single-product widgets** (W-04, and W-14–W-18) share a second foundation,
> built with W-04:
>
> | File | Role |
> |---|---|
> | `app/Elementor/FieldsTraits/ProductSourceTrait.php` | The "Current Product / Choose a Product" controls, and `resolved_product()` — the resolve-or-print-a-notice preamble every one of these widgets opens with |
> | `WooFns::resolve_product()` | Turns those controls into a `WC_Product`, or null |
> | `WooFns::with_product()` | Stands up `$product` / `$post` around a WooCommerce template call, and restores them |
> | `WooFns::with_product_comments()` | The same, plus everything `comments_template()` needs and everything it clobbers — used by W-16, and by W-17's Reviews tab |
> | `WooFns::reviews_template_hooked()` | Whether WooCommerce's review template will actually be used, which depends on theme support |
> | `WooFns::editor_notice()` / `no_product_notice()` | Editor-only placeholders; the frontend stays silent |
>
> **Cart widgets** (W-05, and W-06 next) share a third, built with W-05. Read
> the W-05 entry before touching any of it — the whole design follows from the
> fact that WooCommerce, not this plugin, re-renders these pieces:
>
> | File | Role |
> |---|---|
> | `app/Elementor/FieldsTraits/CartToggleTrait.php` | The toggle's controls + its four style sections |
> | `app/Elementor/FieldsTraits/CartPanelTrait.php` | Style sections for the cart body (items, buttons) |
> | `templates/elementor/cart-parts/toggle.php` | The toggle markup |
> | `templates/elementor/cart-parts/panel-body.php` | The `widget_shopping_cart_content` wrapper |
> | `src/sass/components/_cart-toggle.scss` | Toggle CSS, scoped to `.raw-addons-cart-scope` |
> | `src/sass/components/_cart-panel-body.scss` | Cart-body CSS, same scope |
> | `WooFns::cart_fragments()` | Adds `.rct-count` / `.rct-subtotal` to `woocommerce_add_to_cart_fragments` |
> | `Hooks\FilterHooks` | Registers that filter on **every** request — the ajax that rebuilds fragments renders no page |
> | `WooFns::cart_count_html()` / `cart_subtotal_html()` | The markup for those two, used by both the widget and the fragment |
> | `WooFns::mini_cart_html()` | WooCommerce's mini cart body, guarded for the no-cart (wp-cli) case |
> | `WooFns::has_cart()` | Whether `WC()->cart` exists yet at all |
>
> Every cart widget's wrapper must carry **`raw-addons-cart-scope`** — the
> fragment selectors and all the shared CSS key on it. A new cart widget should
> only need its own chrome: a panel, its layout controls and its block SCSS.
>
> Anything a cart fragment replaces **cannot depend on widget settings**, and
> **cannot carry a JS listener**. The panel body reuses WooCommerce's built-in
> `div.widget_shopping_cart_content` fragment and so needs no filter at all.
>
> A new product widget should only need its own layout controls, template wrapper
> and block SCSS.
>
> The card also carries two optional buttons that every card widget inherits.
> Both keep their markup in `card.php`, their controls in `ProductCardTrait`,
> and their behaviour in a shared module:
>
> | Button | Module | Endpoint | Added by |
> |---|---|---|---|
> | Quick view | `product-quick-view.js` (one shared modal) | `Ajax\QuickViewAjax` | W-08 |
> | Wishlist heart | `product-list.js` | `Ajax\ProductListAjax` (+ `Helper\ProductListFns`) | W-09 |
> | Compare button | `product-list.js` | same | W-10 |
>
> All find their buttons by data attribute through a document-level delegated
> listener — which is what lets a card replaced by the Filters widget's ajax
> keep working — and all emit those attributes from a single helper
> (`WooFns::quick_view_attrs()`, `ProductListFns::button_attrs()`) so the
> places that render each button cannot drift apart.
>
> **Saved lists** (wishlist, compare) share one store, one endpoint and one
> script, keyed by a list name:
>
> | File | Role |
> |---|---|
> | `app/Helper/ProductListFns.php` | Storage (user meta / guest cookie), per-list ceilings, query, button attributes and labels |
> | `app/Ajax/ProductListAjax.php` | add / remove / toggle / clear for any known list |
> | `src/js/elementor-features/modules/product-list.js` | One delegated listener for every toggle |
> | `src/sass/components/_product-list.scss` | Toolbar, empty state, refusal message |
>
> A widget renders its saved set however suits it — the Wishlist reuses the
> product card, the Compare table does not — and marks each removable entry
> `data-rpl-entry="<id>"` so the shared script can prune it.
>
> **Page-styler widgets** (W-11, W-12, W-13 — the family is complete) share a
> fourth foundation. These widgets render one of WooCommerce's own page
> shortcodes rather than any markup of ours:
>
> | File | Role |
> |---|---|
> | `app/Helper/HookScope.php` | A reversible set of hook changes — `value()`, `option()`, `unhook()`, `move()`, `restore()` |
> | `WooFns::page_shortcode_html()` | Runs the shortcode, guarded for the no-cart (wp-cli) case |
> | `WooFns::no_cart_notice()` | Editor-only "no cart on this request" placeholder |
> | `app/Elementor/FieldsTraits/WooPageStyleTrait.php` | Form-field, button and notice style sections, **plus the two-column layout controls** |
> | `src/sass/components/_woo-page.scss` | Baseline CSS, the `--rwp-*` layout properties and the `two-column-grid` / `two-column-collapse` mixins |
> | `features/new-widgets/test-hookscope.php` | Executable test for the above — the one part of this project that runs without the site |
> | `features/new-widgets/check-grid-collapse.py` | Catches a two-column layout that does not really collapse on mobile |
>
> All three shortcodes need `WC()->cart`, including my account — its
> `output()` opens with `if ( is_null( WC()->cart ) ) { return; }`. So all three
> render nothing under wp-cli and fall through to an editor notice; every cart /
> checkout / account marker in `dev.sh render` reading 0 is expected.
>
> Every page-styler widget's wrapper must carry **`raw-addons-woo-page`** — the
> trait keys every one of its selectors on it, and that class is also what buys
> the specificity to beat WooCommerce's own `.woocommerce a.button` rules.
>
> The layout half is a contract, not just a convenience. A widget calling
> `woo_page_layout_controls()` must have a control with the id **`layout`** and a
> **`columns`** option, and its template must emit **`layout-columns`** and —
> when `$wpage_sticky` is on — **`sidebar-sticky`**. `check-controls.py` enforces
> the first half (the trait's four controls all condition on `layout`); the
> second is checked by hand. The *grid host* differs per widget — the cart lays
> out its own children, the checkout lays out the children of `form.checkout` —
> which is why the CSS is a mixin rather than a rule.
>
> **These widgets change WooCommerce's output only through WooCommerce's own
> hooks, added right before the shortcode runs and taken back out right after.**
> Nothing is string-replaced and no WooCommerce template is copied into this
> plugin. `HookScope` records the undo as a side effect of making the change, so
> the two halves cannot drift; `restore()` is what makes a second styler widget
> on the same page get its own settings rather than the first one's.
>
> **Ajax-driven product widgets** (W-07, and anything that re-renders products
> without a page load) add:
>
> | File | Role |
> |---|---|
> | `WooFns::product_query_args()` | The same query as args, so a handler can narrow it |
> | `WooFns::apply_product_filters()` | Narrows those args with the visitor's choices — never replaces |
> | `WooFns::intersect_post_in()` | Combines `post__in` lists instead of overwriting one with another |
> | `templates/elementor/product-parts/results.php` | The cards + pagination block, rendered identically on page load and by ajax |
> | `app/Ajax/ProductFilterAjax.php` | The endpoint, with a strict settings allowlist |
>
> **The handler must never take query arguments from the browser.** Widget
> settings have to travel with the request, so they are attacker-controlled;
> read back only an allowlist, cast each value, and let
> `product_query_args()` supply `post_type` / `post_status`. See W-07.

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
- [x] **W-04 · Add to Cart Button** — standalone, any product, quantity + variations
  - Files: `app/Elementor/Widgets/ProductAddToCart.php`,
    `app/Elementor/FieldsTraits/ProductSourceTrait.php` (new shared trait),
    `templates/elementor/product-add-to-cart/default.php`,
    `src/sass/blocks/_product-add-to-cart.scss`,
    `src/js/elementor-features/modules/product-add-to-cart.js`,
    plus `WooFns::resolve_product()`, `WooFns::with_product()`,
    `WooFns::editor_notice()` / `no_product_notice()`, and an optional
    icon/class/quantity argument on `WooFns::add_to_cart_link()`.
  - Ships as the widget **"Add to Cart"** — it is more than a button, because
    the roadmap's "quantity + variations" needs the real WooCommerce form.
  - **Two modes, because one piece of markup cannot do both jobs:**
    - `button` — the loop-style ajax anchor, so the cart updates without a page
      load. Optional quantity box with +/− steppers. This is the default.
    - `form` — WooCommerce's own `woocommerce_template_single_add_to_cart()`,
      which is what variable (variation dropdowns), grouped (quantity table)
      and external (link-out) products need. Submits normally, no ajax.
  - Also: custom label, icon before/after, price above/inline/below,
    responsive alignment including full-width, and style sections for the
    button (normal/hover), the quantity box, the price and the variation form.
  - **This is the first widget of the single-product half of the family**
    (W-14–W-18 are the rest), so the two things all of them need were put in
    the shared places rather than in this widget: `ProductSourceTrait` for the
    "current product / choose a product" controls, and `WooFns::resolve_product()`
    + `WooFns::with_product()` for resolving it and standing up the globals.
  - Things worth not rediscovering:
    - **jQuery caches `data-*` attributes, so setting the attribute alone does
      not change the ajax quantity.** WooCommerce's `wc-add-to-cart.js` reads
      the quantity with `$button.data()`, and jQuery reads every `data-`
      attribute into its own cache the first time it touches one. After the
      first click the cache wins and the button keeps adding the original
      quantity. The JS module writes both the attribute *and*
      `jQuery(button).data('quantity', n)`.
    - **`wc-add-to-cart-variation` must not be declared in `get_script_depends()`.**
      WooCommerce's `woocommerce_variable_add_to_cart()` enqueues it itself
      while the form renders, which is still early enough for
      `WC_Frontend_Scripts::localize_printed_scripts()` (on
      `wp_print_footer_scripts`, priority 5) to attach
      `wc_add_to_cart_variation_params` and print the `wp.template` the script
      needs. Declaring it in the widget would load it on every page carrying
      this widget, variable product or not.
    - **WooCommerce's own templates read globals, not arguments.** The
      variation form, the grouped table and the tabs all use `global $product`
      / `$post`, so rendering one outside a product page means standing the
      globals up and putting them back — that is what `WooFns::with_product()`
      is for. It deliberately re-runs `setup_postdata()` on whatever was
      current rather than calling `wp_reset_postdata()`, which would restore
      from the *main* query and corrupt an enclosing loop.
    - **`.woocommerce a.button` is (0,2,1) and sets `display: inline-block`.**
      A plain `.raw-addons-product-add-to-cart .ratc-button` is (0,2,0) and
      loses, which flattens the icon/label row. The wrapper carries both the
      widget class and `woocommerce`, so the rule is written
      `&.woocommerce a.ratc-button` — (0,3,1) — and wins regardless of
      stylesheet order. Elementor's own control selectors are already specific
      enough and needed no help.
    - **A variable/grouped product in `button` mode is a link, not a button.**
      `supports( 'ajax_add_to_cart' )` is false for those types, so
      `add_to_cart_link()` correctly emits "Select options" pointing at the
      product page. The quantity box is hidden in that case (a quantity next to
      a link that navigates away is a lie) and an editor-only notice says why
      and points at Full Form mode.
    - **One alignment control has to set two things** — which end of the box
      the content sits at, and whether the button may grow. `selectors_dictionary`
      maps each choice to `--ratc-align` *and* `--ratc-grow`, which keeps
      "Full Width" a responsive choice instead of a separate non-responsive
      switch.
    - Clamping the quantity on every keystroke snaps a briefly-empty field back
      to the minimum mid-typing, so the field is only rewritten on
      `change`/`blur`; `input` just pushes the clamped value at the button.
  - `dev.sh fixtures` now also creates **`RawTest Variable Tee`** — a variable
    product with a `RawTest Size` attribute and three variations — because
    without one there is nothing to test the form mode against. Note that
    `wc_create_attribute()` only writes the option row; the `pa_` taxonomy is
    registered on `init`, which has already fired under wp-cli, so the fixture
    registers it by hand for the rest of the request. The demo page gained
    three configurations (ajax + quantity + inline price, centred custom label,
    variable product in form mode). `dev.sh render` gained add-to-cart markers.
  - **Runtime verification did not happen this session** — the Local site
    `test` was stopped (no MySQL socket, `test.local` → 502) and could not be
    started from the CLI. Static checks, both asset builds and the settings
    bundle all pass. Everything under "Things worth not rediscovering" above
    was derived by reading WooCommerce 11.1.0's source in
    `wp-content/plugins/woocommerce/`, not observed in a browser. **The next
    session should start the site and run the verification loop against this
    widget before building W-05.**
- [x] **W-05 · Mini Cart** — cart icon + count + dropdown
  - Files: `app/Elementor/Widgets/MiniCart.php`,
    `templates/elementor/mini-cart/default.php`,
    `src/sass/blocks/_mini-cart.scss`,
    `src/js/elementor-features/modules/mini-cart.js`,
    plus `WooFns::has_cart()`, `cart_count()`, `cart_count_html()`,
    `cart_subtotal_html()`, `mini_cart_html()`, `cart_fragments()`, and the
    `woocommerce_add_to_cart_fragments` registration in `Hooks\FilterHooks`.
  - A cart toggle — icon, live item count (badge on the icon or inline),
    optional label and subtotal — with WooCommerce's own mini cart in a
    dropdown panel. Click can instead go straight to the cart or checkout.
    Hover-to-open, auto-open when a product is added, panel left/centre/right,
    and style sections for the toggle, icon, count badge, label/subtotal,
    panel, panel items and panel buttons.
  - **The whole widget hangs off WooCommerce's cart fragments, not off any
    refresh code of ours.** This is the thing to understand before touching it:
    - `div.widget_shopping_cart_content` is a **built-in** WooCommerce fragment
      (`WC_AJAX::get_refreshed_fragments()` seeds the array with it before the
      filter runs). Wrapping the panel body in that class means the item list,
      subtotal and buttons refresh after every add or remove with **no filter
      of ours involved**. Do not reinvent this.
    - Only the toggle's count and subtotal needed adding, via
      `woocommerce_add_to_cart_fragments`. That filter is registered in
      `FilterHooks` on **every** request, not by the widget — the ajax request
      that rebuilds fragments renders no page, so it cannot know which widgets
      were on it. It is also deliberately not gated on the widget's enable
      toggle; see the comment there before "optimising" it.
    - **Consequence: `.rmc-count`, `.rmc-subtotal` and
      `.widget_shopping_cart_content` cannot depend on widget settings**, because
      the request that regenerates them has none. Anything settings-dependent
      has to live outside those three elements. "Hide count when empty" is
      therefore a CSS rule (`.rmc-count.is-empty { display: none }`) driven by
      an Elementor control, not a PHP `if` — the class is baked into the
      fragment markup and CSS makes the decision.
    - **Consequence: nothing may bind a JS listener to those three elements.**
      `cart-fragments.js` uses `$(key).replaceWith(value)`, which destroys the
      node and every listener on it. The module binds to the widget root, the
      toggle, or the document — never to a fragment target.
    - `cart-fragments.js` also *restores* cached fragments from sessionStorage
      on page load and replaces the nodes then too, so the server-rendered
      markup for those three elements must match what the fragment produces
      byte for byte. Both come from the same `WooFns` methods for that reason.
  - Other things worth not rediscovering:
    - **`WC()->cart` is null under wp-cli.** WooCommerce builds the cart on
      `wp_loaded` and only for frontend requests, and `woocommerce_mini_cart()`
      lives in `wc-template-functions.php`, included at the same point. Calling
      either straight through fatals in the headless render harness.
      `WooFns::mini_cart_html()` guards both and returns an empty string, so a
      `dev.sh render` of this widget reporting `cart items 0` is **expected**,
      not a broken panel — the render marker says so too.
    - **The toggle is always a real `<a href>` to the cart page**, whatever the
      click action; the dropdown mode only calls `preventDefault()` once its
      script is running. So the widget still reaches the cart with JS off,
      instead of being a dead `<button>`.
    - `.remove_from_cart_button` inside the panel is handled by a *delegated*
      listener in WooCommerce's `wc-add-to-cart` script — so that handle has to
      be in `get_script_depends()` alongside `wc-cart-fragments`, or the × next
      to each item degrades to a full page load.
    - Woo's `.woocommerce ul.cart_list li img` floats the thumbnail right for a
      sidebar widget layout, which drops it out of the panel's flex row. The
      item rules are written at (0,4,3) to beat Woo's (0,2,1) — see the
      specificity note in `RESUME.md`.
    - The count is rendered in **exactly one** place (badge inside the icon, or
      inline). A second copy would not be a second view of the count — the
      fragment replaces every match, so it would be two identical badges.
    - The module's document-level listeners (outside-click, Escape,
      `added_to_cart`) are bound **once per page**, not once per widget: in the
      Elementor editor every control change re-renders the widget, and
      per-widget document listeners would pile up holding detached nodes alive.
  - `dev.sh render` gained mini-cart markers; the demo page gained a mini cart
    (added to `$single_widgets`, which merges no base settings — merging the
    product ones in is the trap `fixtures.php` already documents).
  - **Runtime verification did not happen this session** — the Local site
    `test` was stopped again (no MySQL socket, `test.local` → 502). Static
    checks, both asset builds and the settings bundle pass. Everything above
    was derived from WooCommerce 11.1.0's source
    (`class-wc-ajax.php`, `cart-fragments.js`, `add-to-cart.js`,
    `templates/cart/mini-cart.php`, `woocommerce.css`), not observed in a
    browser. **This widget is more runtime-dependent than any built so far —
    it is all ajax — so it needs a real browser pass before it is trusted:
    add a product and watch the count, subtotal and panel update without a
    reload; remove an item from the panel; check the panel after a back-button
    navigation (the `pageshow` path in `cart-fragments.js`).**
- [x] **W-06 · Off-Canvas / Side Cart** — slide-in cart panel
  - Files: `app/Elementor/Widgets/SideCart.php`,
    `templates/elementor/side-cart/default.php`,
    `src/sass/blocks/_side-cart.scss`,
    `src/js/elementor-features/modules/side-cart.js`.
  - **Plus the cart foundation this widget forced out of W-05** (second widget
    in the family → extract, per the guide):
    `app/Elementor/FieldsTraits/CartToggleTrait.php`,
    `app/Elementor/FieldsTraits/CartPanelTrait.php`,
    `templates/elementor/cart-parts/toggle.php`,
    `templates/elementor/cart-parts/panel-body.php`,
    `src/sass/components/_cart-toggle.scss`,
    `src/sass/components/_cart-panel-body.scss`.
    **W-05 was refactored onto all of it** — the Mini Cart is now only its
    dropdown chrome (about 200 lines lighter).
  - The same cart toggle the Mini Cart uses, but the contents slide in from the
    screen edge over a dimming overlay. Toggle can sit in place or float fixed
    to a screen edge; drawer from left or right, with title, close icon,
    overlay + click-to-close, auto-open on add, page-scroll lock, and a
    "hide the toggle when the cart is empty" option.
  - **The rename that came with the extraction:** the toggle's shared parts are
    now `.rct-*` (`rct-toggle`, `rct-icon`, `rct-count`, `rct-label`,
    `rct-subtotal`) and every cart widget carries **`raw-addons-cart-scope`**.
    That class is load bearing, not decoration: `WooFns::cart_fragments()` keys
    its selectors on it (`.raw-addons-cart-scope .rct-count`), so one pair of
    fragment entries now covers every cart widget — present and future —
    without touching that method again. Panel chrome stays widget-specific
    (`rmc-panel` for the dropdown, `rsc-drawer` for the drawer).
  - Things worth not rediscovering:
    - **`get_defined_vars()` must never be used to forward a template's
      variables to a nested `Fns::get_template()` call.** `get_template()`
      `extract()`s its `$args` into its *own* scope, where `$template_name`,
      `$args`, `$located`, `$pro_check`, `$template_path` and `$default_path`
      already live — so the nested call's `$template_name` parameter gets
      overwritten with the *outer* template's path and the include recurses
      into itself. Both cart templates forward `$_settings` instead, the
      snapshot the widget puts in the settings array. This was caught reading
      the code, not at runtime; it would have been an infinite include.
    - **A refactor can silently kill a control.** Moving the panel body into a
      shared partial renamed its CSS variable, and the Mini Cart's "Max Height"
      control went on emitting `--rmc-panel-max-height`, which nothing read any
      more — a control that looked fine and did nothing. Found by diffing the
      set of `--rct-*`/`--rmc-*`/`--rsc-*` names each widget *emits* against
      the set its SCSS *consumes*; worth repeating after any CSS-variable
      rename:
      `grep -o -- "--r[a-z]*-[a-z-]*" <widget>.php | sort -u` against the same
      over its SCSS and the shared partials.
    - **"Hide toggle when empty" is a `:has()` rule, not PHP.** The only signal
      that the cart is empty is the `is-empty` class the fragment puts on the
      count — and the ajax that writes it knows nothing about controls. So the
      rule is `.rct-toggle:has(.rct-count.is-empty) { display: var(--rsc-empty-toggle-display, inline-flex) }`,
      with the control setting the property to `none`. `:has()` re-evaluates by
      itself when the fragment swaps the count out, which is exactly what is
      wanted; the fallback in `var()` keeps the toggle visible when the control
      is off.
    - **Page-scroll lock is a `<body>` class driven by a query, not
      `body.style.overflow`.** The existing Off Canvas widget writes the inline
      style directly; with two drawers on a page, whichever closes last wins and
      can leave the page permanently unscrollable. `syncScrollLock()` instead
      asks "is *any* drawer that wanted the lock still open?" and toggles
      `body.raw-addons-cart-locked` from the answer.
    - **The drawer is rendered inside the widget wrapper, not moved to
      `<body>`** — matching the existing Off Canvas widget. That keeps every
      `{{WRAPPER}} …` style selector working. The cost is the standard
      `position: fixed` caveat: an ancestor with a transform, filter or
      perspective becomes the containing block and the drawer positions against
      it rather than the viewport. Portalling to `<body>` would fix that but
      break every style control unless the selectors moved to `#id`-based ones.
    - The flex chain from `.rsc-drawer` down to the item list all needs
      `min-height: 0`, or the list refuses to shrink below its content height
      and the whole drawer scrolls instead of just the items.
    - **Directional controls mirror under RTL.** The build emits
      `drawer-right { right: 0 }` as `left: 0` in `side-cart-rtl.css`. That is
      the RTL processor doing its job and is consistent with every other
      directional widget in the plugin (the Mini Cart's panel-left/right flips
      the same way) — but it does mean an RTL site choosing "Right" gets the
      physical left. Left as-is for consistency rather than special-cased.
    - Each widget still gets its own JS module: the build compiles one
      self-contained IIFE per file and modules cannot import each other, so the
      ~20 lines of open/close/Escape scaffolding are duplicated between
      `mini-cart.js` and `side-cart.js` by design, not by oversight.
  - `dev.sh render` markers were updated for the renamed classes and gained
    drawer/overlay counts; the demo page gained a floating side cart.
  - **Runtime verification did not happen this session** — the Local site
    `test` was stopped for the third session running (no MySQL socket,
    `test.local` → 502). What *was* proven statically: `php -l` across the tree,
    and the control-id checker, which resolves `use …Trait;` and was confirmed
    this session to catch both duplicate ids across a trait boundary and
    conditions pointing at controls that do not exist (checked by temporarily
    introducing one of each and watching it fail). Both asset builds and the
    settings bundle compile. **Nothing has been executed.** The refactor of
    W-05 makes a browser pass over *both* cart widgets necessary, not just this
    one.
- [x] **W-07 · Product Filters (Ajax)** — price / category / attribute / rating filters
  - Files: `app/Elementor/Widgets/ProductFilters.php`,
    `app/Ajax/ProductFilterAjax.php` (new endpoint, registered in `Init::_init()`),
    `templates/elementor/product-filters/default.php`,
    `templates/elementor/product-parts/results.php` (new shared partial),
    `src/sass/blocks/_product-filters.scss`,
    `src/js/elementor-features/modules/product-filters.js`,
    plus `WooFns::product_query_args()`, `apply_product_filters()` and
    `intersect_post_in()`.
  - Search, category (checkboxes / buttons / dropdown), any number of global
    product attributes, price min–max, rating, in-stock, on-sale, sort and a
    reset — over a product grid that re-renders by ajax, with ajax pagination
    and a live result count. Filters above the grid or in a left/right sidebar.
  - **It renders its own results rather than targeting a separate Product
    Grid.** Pointing at another widget means the ajax handler has to load the
    page's Elementor document, walk it for the target element and re-render
    that element's saved settings — a lot of machinery whose failure mode is a
    filter that silently does nothing. Rendering its own results keeps the
    contract inside one widget and costs no duplication: the query, the card
    and the card's controls are all the shared product foundation. If a future
    version does need to drive an external grid, that is the piece to add.
  - Things worth not rediscovering:
    - **The handler must not accept query arguments from the browser.** The
      widget's settings have to travel with the request — there is no page to
      read them from — which makes them attacker-controlled. `ProductFilterAjax`
      therefore reads back *only* the keys in `ALLOWED_SETTINGS`, casts each to
      its declared type, clamps `limit` to `MAX_LIMIT`, and feeds the result to
      `WooFns::product_query_args()`, which hardcodes `post_type` and
      `post_status`. A tampered payload can change which *published products*
      come back and nothing else. **The older `Ajax::ajax_filter()` does the
      opposite** — it takes a whole `query` array from the browser and hands it
      to `WP_Query`. That is pre-existing and out of scope here, but do not
      copy the pattern.
    - `ProductFilterAjax::payload_settings()` builds the browser's payload from
      the *same* constant the handler validates against, so the two cannot
      drift — add a setting to the allowlist and both ends honour it.
    - **Every filter clause narrows; none replaces.** A widget scoped to one
      category stays scoped to it whatever the visitor ticks. `post__in` is the
      trap: `source => on_sale` and `source => manual` both set it, so the
      on-sale filter goes through `intersect_post_in()` rather than assigning —
      overwriting would make ticking "on sale" *widen* a manual selection to
      the whole sale catalogue.
    - **Ajax responses can arrive out of order.** A slow broad request landing
      after a fast narrow one shows the wrong products under the right ticked
      boxes. Every request carries a sequence number and anything older than
      the newest already-applied answer is dropped.
    - **Everything inside `.rpf-results` is replaced on every request**, so
      nothing there may hold a listener — pagination is handled by delegation
      from the widget root. The add-to-cart buttons in the fresh cards keep
      working because WooCommerce's `wc-add-to-cart` binds to `document.body`,
      not to the buttons.
    - **The result count sentence is built server-side** and sent as `count` in
      the response. Formatting it in JS would mean re-implementing the plural
      rule and `number_format_i18n()` outside the translation.
    - `WooFns::product_categories()` reads `$settings['limit']`, and this
      widget's `limit` is *products per page* — passing the widget's own
      settings would silently cap the category list at 8. The template builds a
      purpose-made array instead.
    - Price filters on the `_price` meta rather than the
      `wc_product_meta_lookup` table. A variable product stores one `_price`
      row per variation on the parent, so `BETWEEN` matches when any of its
      prices falls in the bracket — which is what a shopper means.
    - Bugs caught in self-review, all of which would have shipped broken:
      `uniqid()` inside the rating loop gave every radio its own `name`, so they
      never deselected each other (one name per widget now, plus an "Any rating"
      option so the filter can be cleared); the widget had ajax pagination but
      no control to switch it on; `change` and `input` both fired for text and
      number fields, sending two identical requests per keystroke pause; and
      the panel was a `<form>`, so Enter in the search box would have reloaded
      the page.
  - `dev.sh render` gained filter markers; the demo page gained a sidebar
    filter widget.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the fourth session running (`test.local` → 502). Static checks that did
    pass: `php -l`; the control-id checker (which resolves traits); both asset
    builds; the settings bundle; and two purpose-written consistency checks —
    that every key in `ALLOWED_SETTINGS` is a real control, and that every
    content control feeding the query or the card survives the ajax round trip
    (35 of 35). **None of the ajax has been executed.** This is the least
    verifiable widget built so far: nonce handling, the request/response shape,
    the out-of-order guard and the results swap are all runtime-only concerns.
- [x] **W-08 · Product Quick View** — modal product preview
  - Files: `app/Elementor/Widgets/ProductQuickView.php`,
    `app/Ajax/QuickViewAjax.php` (registered in `Init::_init()`),
    `templates/elementor/product-quick-view/default.php`,
    `templates/elementor/product-parts/quick-view.php` (the modal's contents),
    `src/sass/components/_quick-view-modal.scss` (shared),
    `src/sass/blocks/_product-quick-view.scss`,
    `src/js/elementor-features/modules/product-quick-view.js`,
    plus `WooFns::quick_view_attrs()`; and **changes to the shared card** —
    `ProductCardTrait` gained `show_quick_view` / `quick_view_text` /
    `quick_view_icon` / `quick_view_position` and a style section,
    `product-parts/card.php` renders the button, and `_product-card.scss`
    styles it.
  - Preview a product — gallery, title, rating, price, short description, the
    real add-to-cart form (variations included), SKU/category/stock, and a link
    to the full page — in a modal, without leaving the page.
  - **Two ways in, one modal.** The widget is only a *trigger* for one chosen
    product. The card also gained an optional quick-view button, so a Product
    Grid, Carousel or Filters widget opens the same modal — which is the point:
    a quick view that only worked on its own widget would be useless. Both
    triggers emit the same attributes from `WooFns::quick_view_attrs()`, and
    the JS finds them by `[data-rqv-product]` rather than by widget.
  - **The modal is not styleable per widget, deliberately.** There is one modal
    per page, created in JS and appended to `<body>`, so it sits outside every
    widget wrapper and Elementor's `{{WRAPPER}} …` selectors cannot reach it.
    That is the right way round: two triggers with different settings would
    otherwise disagree about what the same modal should look like. The trigger
    has full style controls; the modal is styled once in
    `_quick-view-modal.scss`. Its contents are fixed for the same reason —
    which also means the endpoint takes a product id and nothing else, so
    unlike W-07 there are no settings for a tampered payload to play with.
  - Things worth not rediscovering:
    - **`wc_get_product()` will happily return drafts and hidden products**, so
      an endpoint that takes an id must check the status itself or it becomes a
      way to read unpublished content. `QuickViewAjax::is_previewable()` allows
      `publish`, and `private` only for a user who could already read it.
    - **The variation script cannot be declared in `get_script_depends()` for
      the card button.** That method is per widget *type*, but the quick-view
      button is a per-instance option — so a Product Grid cannot know at
      registration time whether it needs it. `card.php` calls
      `wp_enqueue_script( 'wc-add-to-cart-variation' )` at render time instead;
      widgets render during `the_content`, which is early enough for the handle
      to print in the footer and be localised. Without this, quick-viewing a
      *variable* product from a grid card would show dropdowns that compute
      nothing. (The standalone widget declares it normally — it is always a
      trigger.)
    - **WooCommerce's variation form does not bind by delegation.** Markup that
      arrives after page load has to be wired up by hand, which the module does
      with `jQuery( form ).wc_variation_form()` after inserting the response.
    - **Triggers are handled by delegation from the document**, because product
      cards are replaced wholesale by the Filters widget's ajax — a listener
      bound to a button would not survive the first filter change.
    - The shared modal means clicks can overlap: each request carries a
      sequence number and a response that is no longer the newest is dropped,
      or a slow first click would overwrite a fast second one.
    - **`js_map` is one slug per widget**, and the merged bundle is built from
      *enabled widgets*, not from what is on the page. So `ProductQuickView`,
      `ProductGrid` and `ProductCarousel` all map to `product-quick-view` —
      the same many-to-one shape the five chart widgets already use.
      `ProductFilters` cannot join them because it already maps to its own
      module; in practice the bundle still contains the module because the
      other three are enabled by default. If Grid or Carousel ever needs its
      own JS, merge it into that module rather than re-pointing the map.
      The card control says as much in its description.
    - **A `@use`d component's rules must be inserted inside the right block.**
      Appending quick-view rules to the end of `_product-card.scss` put them
      inside its trailing `@media (prefers-reduced-motion: reduce)` block —
      a bare custom property directly in a media query, which failed the Sass
      build for *three* widgets at once. The file has several top-level blocks;
      its last `}` is not the root's.
  - `dev.sh render` gained quick-view markers — note that `qv modal` is not one
    of them: the modal is built in JavaScript and filled by ajax, so a headless
    render can only ever show the triggers. The demo page turns the card button
    on for the grids and adds a standalone trigger for the variable product.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the fifth session running. Static checks that did pass: `php -l`; the
    control-id checker across **all four** card-using widgets (the trait change
    could have collided with any of them); both asset builds; the settings
    bundle; a check that both trigger sites go through
    `WooFns::quick_view_attrs()` and that every `data-rqv-*` the JS reads is
    emitted; and confirmation in the compiled CSS that the card rules landed in
    the right block and the reduced-motion block survived. **No ajax, no modal
    and no card button has been executed.**
- [x] **W-09 · Wishlist** — add/remove, wishlist page
  - Files: `app/Helper/WishlistFns.php` (storage), `app/Ajax/WishlistAjax.php`
    (registered in `Init::_init()`), `app/Elementor/Widgets/Wishlist.php`,
    `templates/elementor/wishlist/default.php`,
    `src/sass/blocks/_wishlist.scss`,
    `src/js/elementor-features/modules/wishlist.js`,
    the `wp_login` merge hooked in `Hooks\ActionHooks`, and **changes to the
    shared card** — `ProductCardTrait` gained `show_wishlist` /
    `wishlist_icon` / `wishlist_icon_active` / `wishlist_text` /
    `wishlist_position` and a style section, `product-parts/card.php` renders
    the heart, and `_product-card.scss` styles it.
  - Add and remove from anywhere (the heart on any product card), and a
    Wishlist widget that lists what was saved. Item count, clear-all, and an
    empty state with a link to the shop.
  - **Two stores, because a wishlist has to work before anyone logs in:** user
    meta when logged in, a **cookie** for guests. Not localStorage — the list is
    rendered server-side (the widget queries the products and prints cards), and
    PHP cannot read localStorage on the request that renders the page.
    `wp_login` folds a guest's cookie into their account, because building a
    list and *then* signing in is the normal order and would otherwise throw the
    list away.
  - **The wishlist page is the shared product card, not a bespoke table.** Saved
    products then look exactly as they did in the grid they were saved from, and
    the card's own heart becomes the remove control with no extra markup. The
    widget forces `show_wishlist` on for that reason — a wishlist you cannot
    remove things from is not a wishlist. (Side effect: the card's Wishlist
    Button toggle is visible in this widget's panel but does nothing.)
  - Things worth not rediscovering:
    - **Full-page caching will serve the wrong heart states.** They are rendered
      server-side from the cookie, so a cached page shows whoever's list was
      cached. The cookie is deliberately left script-readable so a future
      hydrate-on-load can fix it; nothing does that yet. This is the widget's
      one real architectural limitation and it is inherent to server-rendered
      wishlist state.
    - **`$_COOKIE` has to be updated by hand after `setcookie()`.** The browser
      only sends the new value on the *next* request, so a read later in the
      same request would still see the old list. `WishlistFns` keeps a runtime
      cache and writes `$_COOKIE` too, which is what makes "add, then re-read
      the count" correct inside one ajax call.
    - **The button sends `toggle`, not `add`/`remove`.** The browser never tells
      the server what it thinks the current state is, so two hearts for the same
      product on one page cannot disagree — and the response is what sets the
      state, rather than the click optimistically flipping it.
    - **Both icons are always in the DOM**, swapped in CSS on `.is-active`, so a
      toggle needs no new markup from the server.
    - **The accessible name has to change with the state** ("Add X" ↔ "Remove
      X"), and the JS cannot reach the translations — so both strings come from
      `WishlistFns::button_labels()` and ride along as `data-rwl-label-*`. PHP's
      initial label uses the same method, so the two wordings cannot drift.
    - The empty state is keyed on `$_query->found_posts`, **not** on the stored
      count: a product that has since been deleted is still an id on the list,
      and counting it would leave the widget showing neither cards nor an empty
      state. The empty block is always rendered and hidden by CSS, so removing
      the last item is purely client-side.
    - `js_map` is one slug per widget and Grid/Carousel are already pointed at
      `product-quick-view`, so `Wishlist` is the only widget free to carry this
      module — leaving the Wishlist widget enabled is what ships the script, as
      the card control's description says. Same constraint W-08 hit.
    - A **standalone "Add to Wishlist" button** widget was not built — the card
      heart covers grids, carousels and filtered grids, which is where saving
      happens. `ProductSourceTrait` plus `WishlistFns::button_attrs()` make it a
      small addition if a single-product page ever needs one.
  - `dev.sh render` gained wishlist markers — note that under wp-cli there is no
    cookie and no logged-in user, so `wl saved 0` and an empty state are the
    expected headless result. The demo page turns the heart on for the grids and
    adds the wishlist page below them.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the sixth session running. Static checks that did pass: `php -l`; the
    control-id checker across **all five** card-using widgets; both asset
    builds; the settings bundle; and a check that both button sites go through
    `WishlistFns::button_attrs()` and that every `data-rwl-*` the JS reads is
    emitted (the two apparent gaps, `data-rwl-op` and `data-rwl-count`, are
    template-side by design — the clear button and the counter). **No cookie
    has been written, no ajax executed and no heart clicked.**
- [x] **W-10 · Product Compare** — compare table
  - Files: `app/Elementor/Widgets/ProductCompare.php`,
    `templates/elementor/product-compare/default.php`,
    `src/sass/blocks/_product-compare.scss`.
  - **Plus the saved-list foundation this widget forced out of W-09** (second
    widget in the family → extract, per the guide):
    `app/Helper/ProductListFns.php`, `app/Ajax/ProductListAjax.php`,
    `src/js/elementor-features/modules/product-list.js`,
    `src/sass/components/_product-list.scss`, and the card's toggle markup /
    controls / CSS generalised to serve both lists.
    **`WishlistFns` and `WishlistAjax` were deleted** and W-09 refactored onto
    the shared versions; the old `wishlist.js` module is gone too.
  - A real `<table>` — one column per compared product, one row per field:
    image, title, price, rating, description, availability, SKU, categories,
    a row per attribute any of them has, and add-to-cart. Sticky row-label
    column, per-column remove, clear-all, empty state.
  - **Unlike the Wishlist, this cannot reuse the product card.** The whole point
    is reading one field across several products on a single line, which is what
    a table row *is* — screen readers get the relationship for free and the row
    labels are real `<th scope="row">`. Everything else is shared.
  - The extraction, concretely: `ProductListFns` is the store keyed by a list
    name (`LISTS` holds each list's item ceiling), `ProductListAjax` is one
    endpoint for both, `product-list.js` is one delegated listener for both, and
    the card renders both toggles from one loop over a config array rather than
    two near-identical blocks. The class names went generic with it —
    `.rpg-list-toggle` / `.rpg-list-icon` / `.rpl-*` — with `rpg-wishlist` and
    `rpg-compare` kept as modifier classes so custom CSS can still target one.
  - Things worth not rediscovering:
    - **Registering controls in a loop makes them invisible to
      `check-controls.py`.** The row toggles were first written as a `foreach`
      over `rows()`, and the checker immediately reported two conditions
      pointing at "unknown" controls — because it reads literal
      `add_control( 'id'` calls. They are written out one by one for that
      reason. Shorter code is not worth blinding the only static check that
      catches dangling conditions. `rows()` survives as the ordered label map
      the template walks; a key that drifts out of sync simply never renders.
    - **A full list has to refuse, not silently evict.** The compare ceiling is
      4 (`LISTS`), and the endpoint answers an over-limit add with a 409 and a
      message rather than dropping the oldest column — the visitor chose those
      columns. The script writes the message next to the button (never an
      `alert()`, which is worse than the problem) and marks every non-member
      toggle `.is-disabled`.
    - **Columns are cells, not a wrapper.** Removing a product has to take one
      cell out of *every* row, so `data-rpl-entry` sits on each `<td>` and the
      script removes all matching cells at once — the same attribute the
      wishlist puts on a whole card, which is why one pruning routine serves
      both.
    - The attributes row is really N rows, one per attribute, and only for
      attributes at least one compared product actually has — otherwise the
      table grows an empty row for every attribute the shop has ever
      registered. `wc_display_product_attributes()` is no use here: it renders
      the whole block per product, and the columns would not line up.
    - `js_map` is one slug per widget, so `Wishlist` and `ProductCompare` both
      point at `product-list` — leaving *either* enabled ships the script for
      both card toggles. Grid and Carousel remain spoken for by
      `product-quick-view`.
  - `dev.sh render` markers were generalised for both lists and gained table
    counts; the demo page turns the compare button on for the grids and adds
    the table below the wishlist.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the seventh session running. Static checks that did pass: `php -l`; the
    control-id checker across **all seven** touched widgets (it caught the loop
    problem above, so it is doing real work); both asset builds; the settings
    bundle; a check that `rows()` and the registered controls agree; a check
    that every `data-rpl-*` the JS reads is emitted by the helper or a template
    and that all three templates go through `ProductListFns::button_attrs()`;
    and a grep confirming no dangling `WishlistFns` / `WishlistAjax` /
    `data-rwl-` references and no stale `wishlist.js` build output.
    **Nothing has been executed — and this session refactored a working
    widget (W-09) as well as adding a new one, so both need a browser pass.**
- [x] **W-11 · Cart Page Styler** — style the Woo cart shortcode
  - Files: `app/Elementor/Widgets/CartPage.php`,
    `templates/elementor/cart-page/default.php`,
    `src/sass/blocks/_cart-page.scss`,
    `src/js/elementor-features/modules/cart-page.js`.
  - **Plus the page-styler foundation this widget starts** (W-12 Checkout and
    W-13 My Account are the rest of the family):
    `app/Elementor/FieldsTraits/WooPageStyleTrait.php`,
    `src/sass/components/_woo-page.scss`,
    plus `WooFns::page_shortcode_html()` and `WooFns::no_cart_notice()`.
  - **Refactored by W-12** — its hand-rolled `begin_render_hooks()` /
    `end_render_hooks()` pair became `HookScope`, and its four layout controls
    (`sidebar_width`, `layout_gap`, `sticky_totals`, `sticky_offset`, emitting
    `--rcp-sidebar` / `--rcp-gap` / `--rcp-sticky-top`) became the trait's shared
    ones (`wpage_*`, emitting `--rwp-*`). The wrapper class `totals-sticky` was
    renamed `sidebar-sticky` to match. Anything written against the old names
    needs updating; the widget is about 90 lines lighter.
  - Ships as the widget **"Cart Page"**. WooCommerce's own `[woocommerce_cart]`
    output, in a wrapper that can lay it out in two columns (table left, totals
    right, optionally sticky) and style every part of it: table header and rows,
    thumbnails, quantity boxes, the remove ×, form fields, buttons, notices, the
    totals box, "Proceed to checkout", cross-sells and the empty-cart state.
    Content controls turn the coupon field, the shipping calculator, the
    notices, the update button and the cross-sells on and off, and set the
    cross-sell count and columns.
  - **The widget does not own its markup, and never rewrites it.** Everything it
    changes about the cart is a WooCommerce hook or filter added immediately
    before the shortcode runs and undone immediately after — no template is
    copied into this plugin and no string is replaced in the output, so a
    WooCommerce template update cannot silently break it. `begin_render_hooks()`
    / `end_render_hooks()` are the pair; read them together.
  - Things worth not rediscovering:
    - **The undo half is not optional politeness.** `wc_get_cart_url()` is used
      by the mini cart, the add-to-cart redirect and half of WooCommerce
      besides, and the widget points it at the current page. Leaving that filter
      up would rewrite links all over the rest of the page. Same for the
      cross-sell hook: a second cart widget further down must get its own
      settings, not this one's. Every `remove_action()` is also guarded on
      `has_action()` — undoing an action another plugin had deliberately removed
      would *add* behaviour the widget never disabled.
    - **One filter makes the cart work on any page.** `wc_get_cart_url()` is
      where the form's `action`, every remove link and every undo link come
      from, so filtering `woocommerce_get_cart_url` to `get_permalink()` keeps
      the whole cart on the page the widget is on. Without it (the "Stay on This
      Page" control off) changing a quantity bounces the visitor to the shop's
      real cart page — that is WooCommerce's own behaviour, not a bug.
      `WC_Form_Handler::update_cart_action()` runs on `wp_loaded` and does not
      care which page received the POST, so nothing else needs doing.
    - **`wc-cart` has to be declared in `get_script_depends()`.** WooCommerce
      enqueues it only when `is_cart()`, which is decided during
      `wp_enqueue_scripts` — long before this widget renders and the shortcode
      defines `WOOCOMMERCE_CART`. On any page that is not *the* cart page the
      shipping calculator and the coupon box would arrive without their script.
      Its own deps pull in `wc-country-select` and `wc-address-i18n`.
    - **The shortcode defines `WOOCOMMERCE_CART`, so `is_cart()` becomes true
      for the rest of the request.** That is `wc_maybe_define_constant()` inside
      `WC_Shortcode_Cart::output()` and it cannot be undone. The visible
      consequence: `wc-add-to-cart`'s `is_cart` param is localised in the
      footer, *after* this widget has rendered, so another add-to-cart widget on
      the same page will reload rather than show "View cart". Inherent to using
      the shortcode anywhere but the cart page; not worth papering over.
    - **A `var()` with no definition does not fall back to WooCommerce's value —
      it drops the property.** Every `--rcp-*` is given a default at the top of
      `_cart-page.scss` for that reason: an unset "Border Color" control would
      otherwise wipe out Woo's own table border rather than leave it alone.
    - **Two-column means moving the cross-sells.** They are hooked *inside*
      `.cart-collaterals`, which in the two-column layout is the narrow totals
      column. The same callback is re-hooked to `woocommerce_after_cart`, where
      it lands full width under the whole cart. The grid places only the form and
      the collaterals explicitly and gives everything else `grid-column: 1 / -1`,
      so the notices wrapper and anything a plugin adds to `woocommerce_after_cart`
      span the full width instead of being squeezed into a track.
    - **`ul.products` cannot honour a gap control as WooCommerce ships it** —
      floats and percentage widths. The cross-sells list is re-laid-out as a
      grid so the Gap control does something; the column count still comes from
      Woo's own `columns-N` class, which the widget drives through
      `woocommerce_cross_sells_columns`. The float/width/margin resets win on
      specificity ((0,5,1) against Woo's (0,3,1)) rather than with `!important`.
    - **The "Update cart" button has no filter** — it is written inline in
      `cart.php` — so hiding it is a CSS rule on the wrapper. It deliberately
      stays *in* the form: Auto Update clicks it, and `display: none` does not
      stop a programmatic click.
    - **Auto Update clicks the button rather than submitting the form.**
      `WC_Form_Handler` keys on `$_POST['update_cart']`, and a bare
      `form.submit()` does not include a named button's value — the update would
      silently do nothing. Enter in a quantity field is intercepted for the same
      reason. There is no ajax cart-update endpoint for the shortcode cart, so
      auto-update *is* a page reload; that is why the control is off by default.
    - **Empty-cart detection keys on `woocommerce-cart-form`, not on
      `cart-empty`.** The latter is added by a `str_replace` inside
      `wc_empty_cart_message()` and vanishes the moment a theme overrides that
      notice; `cart.php` cannot render without its form.
    - **`pre_option_woocommerce_enable_shipping_calc` is the single lever for
      the shipping calculator.** It covers all three places it can appear: the
      `cart-totals.php` fallback row, `woocommerce_shipping_calculator()` itself
      and the "change address" link in `cart-shipping.php`.
    - No `js_map` conflict: `CartPage` has its own module and is not one of the
      card-rendering widgets, so it maps straight to `cart-page`.
  - `dev.sh render` gained cart-page markers — note that under wp-cli
    `WC()->cart` is null, so `page_shortcode_html()` returns nothing and the
    widget falls back to its editor notice. **Every cart marker reading 0 is the
    expected headless result**, and the marker comment says so. The demo page
    gained two cart widgets (full two-column with everything on; stacked with
    everything off and custom empty text), placed last so there is something in
    the cart by the time you reach them.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the eighth session running (no MySQL socket, `test.local` → 502), so
    `dev.sh render`, `dev.sh fixtures` and every browser check were impossible.
    Static checks that did pass: `php -l` across the tree; the control-id
    checker on `CartPage`, **including a deliberate typo test proving it
    resolves the new `WooPageStyleTrait` and would catch a condition pointing at
    a control that does not exist**; both asset builds; the settings bundle
    (`Receipt` icon and `rawadd_module_cart_page` both present in
    `assets/js/settings.js`); a `--rcp-*` emitted-vs-consumed diff (9 of 9 match,
    no dead controls); a check that every hook tag, filter and callback the
    widget touches exists in the installed WooCommerce 11.1.0; a check that every
    class the style controls target is really emitted by WooCommerce's cart
    templates; a hand check that every `add_*`/`remove_*` in
    `begin_render_hooks()` is paired with an undo; and a check that every
    `data-rcp-*` and DOM hook the JS reads is emitted by this template or by
    `cart.php`. **Nothing has been executed: no cart rendered, no quantity
    changed, no coupon applied, no two-column layout seen.** This widget is
    mostly CSS over markup nobody here has looked at in a browser, so the
    layout — the grid placement in particular — is the part most likely to need
    a correction on the first real look.
- [x] **W-12 · Checkout Styler** — style the Woo checkout shortcode
  - Files: `app/Elementor/Widgets/Checkout.php`,
    `templates/elementor/checkout/default.php`,
    `src/sass/blocks/_checkout.scss`.
  - **Plus the page-styler foundation this widget forced out of W-11** (second
    widget in the family → extract, per the guide):
    `app/Helper/HookScope.php`,
    `features/new-widgets/test-hookscope.php` (and its wiring into
    `dev.sh checks`), `WooPageStyleTrait::woo_page_layout_controls()`, and the
    `--rwp-*` properties + `two-column-grid` / `two-column-collapse` mixins in
    `src/sass/components/_woo-page.scss`.
    **W-11 was refactored onto all of it.**
  - Ships as the widget **"Checkout"**. WooCommerce's own
    `[woocommerce_checkout]` output in a wrapper that can lay it out three ways
    — WooCommerce's default (billing beside shipping), two columns (order review
    beside the details, optionally sticky), or fully stacked — and style section
    headings, the login and coupon bars, form fields, buttons, notices, the
    order review box and its table, the payment methods, and the Place Order
    button. Content controls switch the notices, login bar, coupon bar, order
    notes and "Your order" heading on and off, add product thumbnails to the
    review table, and reword the Place Order button.
  - **This widget belongs on _the_ checkout page, and says so.** The same
    shortcode also serves the `order-pay` and `order-received` endpoints, and
    those only resolve on the page WooCommerce is configured to use — so a
    checkout laid out anywhere else loses the visitor at the moment they pay.
    `editor_placement_notice()` compares `get_the_ID()` with
    `wc_get_page_id( 'checkout' )` and says so in the editor. That is the sharp
    difference from the Cart widget, which is happy anywhere.
  - Things worth not rediscovering:
    - **The grid host is `form.checkout`, not the wrapper.** The notices, the
      login bar and the coupon bar are emitted by
      `woocommerce_before_checkout_form` — *outside* the form — and have to stay
      full width above it. Inside the form the children are
      `#customer_details`, `#order_review_heading` and `#order_review`;
      `#customer_details` takes column 1 with `grid-row: span 2` so the heading
      and the review stack beside it rather than leaving the review stranded in
      a row of its own. Everything not named spans both tracks, which is what
      keeps an express-checkout button row from being squeezed into a column.
    - **Sticky here is weaker than on the cart, and the control says so.** On
      the cart, `.cart_totals` is a plain block *inside* a grid item, so its
      containing block is the whole column. On the checkout, `#order_review`
      *is* the grid item, so sticky is confined to its own grid area — which is
      only taller than the element when `#customer_details` (spanning both rows)
      is the taller of the two. That is the normal case, and `align-self: start`
      is what leaves the slack; when the details column is shorter there is
      genuinely nowhere to stick to.
    - **The editor shows an empty cart, which means an empty checkout.**
      `WC_Shortcode_Checkout::checkout()` returns *nothing at all* when the cart
      is empty, so the designer would have no form to style. The widget filters
      `woocommerce_checkout_redirect_empty_cart` to false, **but only in edit or
      preview mode** — on the front end an empty cart must still fall through to
      WooCommerce's redirect. Deliberately not a control: a switch that changes
      nothing a shopper ever sees is the dead control `RESUME.md` warns about.
    - **The checkout queues notices on two hooks, not one.**
      `woocommerce_before_checkout_form_cart_notices` fires before the form
      exists at all (cart errors) and `woocommerce_before_checkout_form` fires
      inside it. Removing only the second leaves the errors that matter most
      still printing.
    - **Hiding the coupon form is not enough on its own.** With coupons still
      enabled the order review keeps rendering its discount rows and their
      "remove" links — a coupon UI whose other half the visitor cannot reach. So
      the widget unhooks the form *and* filters `woocommerce_coupons_enabled`.
    - **There is no filter for the "Your order" heading text.** It is printed
      inline in `form-checkout.php` with `esc_html_e()`. So the widget offers a
      switch to hide it and no text control — the alternatives were a global
      `gettext` filter matching an English string, or hiding Woo's heading and
      printing a second one with a duplicate `id`. Both worse than saying "turn
      it off and put a Heading widget over the top".
    - **Thumbnails go through `woocommerce_cart_item_name`.** The review-order
      row has no markup hook inside it; the product name is the only thing that
      passes through a filter, and it lands inside `td.product-name`. Hence the
      thumbnail is *prepended to the name string* and the cell is re-laid-out as
      a flex row so the name does not wrap under the image. The output passes
      through `wp_kses_post()`, which keeps the `<span>` and the `<img>` (it may
      drop `decoding`, which costs nothing).
    - **`wc-checkout` has to be declared in `get_script_depends()`.** Woo
      enqueues it only when `is_checkout()`, decided during
      `wp_enqueue_scripts` — before the shortcode defines `WOOCOMMERCE_CHECKOUT`.
      On the real checkout page the page id already makes that true, but the
      widget must also work in a template part or on a staging page. Its deps
      pull in `woocommerce` (which powers the login/coupon toggles),
      `wc-country-select` and `wc-address-i18n`.
    - No JS module. Everything interactive on a checkout — the toggles, the
      country/state fields, the ajax `update_order_review`, the submit — is
      WooCommerce's own script. There was nothing left worth inventing, so the
      widget has no `js_map` entry.
  - `dev.sh render` gained checkout markers, and `dev.sh checks` gained the
    HookScope test. Note the double caveat on the render markers: under wp-cli
    `WC()->cart` is null *and* an empty cart makes the shortcode render nothing,
    so this widget always falls through to its editor notice headlessly —
    every checkout marker reading 0 is expected. The demo page gained two
    checkout widgets (two-column with everything on and thumbnails; stacked with
    everything off and a custom button label).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the ninth session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible.
  - **But something was executed for the first time in this project.**
    `features/new-widgets/test-hookscope.php` runs `HookScope` against the real
    WordPress hook API — `wp-includes/plugin.php` loads standalone, no database
    and no WooCommerce — and **28 of 28 assertions pass**. It covers each
    method, the guard that stops `unhook()` "restoring" a callback another
    plugin had removed, `restore()` being idempotent, two scopes open at once
    (two styler widgets on one page), and — the important one — a hash of the
    entire `$wp_filter` table being byte-identical before and after each scope,
    which catches a restore that puts a callback back at the wrong priority.
    `dev.sh checks` now runs it, and a deliberately failing assertion was
    confirmed to make `dev.sh checks` exit non-zero.
  - Other static checks that passed: `php -l`; the control-id checker on both
    page stylers, **including a deliberate typo test proving it enforces the new
    `layout` contract across the trait boundary** (it reported all four of the
    trait's conditions); both asset builds; the settings bundle; a
    `--rwp-*`/`--rcp-*`/`--rck-*` emitted-vs-consumed diff for *both* widgets
    after the refactor (9/9 and 6/6, no dead controls — this is the check that
    catches a refactor silently killing a control); a check that every hook tag,
    callback and styled class the widget touches exists in the installed
    WooCommerce 11.1.0; a wrapper-class emitted-vs-consumed check; and a
    family-contract check over every widget calling
    `woo_page_layout_controls()`. **No checkout has been rendered, no order
    placed, and neither of the two refactored cart layouts has been seen.**
    The W-11 refactor means the Cart widget needs a browser pass as much as this
    one does.
- [x] **W-13 · My Account Styler** — style the Woo account shortcode
  - Files: `app/Elementor/Widgets/MyAccount.php`,
    `templates/elementor/my-account/default.php`,
    `src/sass/blocks/_my-account.scss`.
  - Plus, to the shared foundation: `features/new-widgets/check-grid-collapse.py`
    (new, wired into `dev.sh checks`), a `$children...` argument on the
    `two-column-collapse` mixin, and a hardening of `HookScope::unhook()` /
    `move()` — **both described under "bugs found" below, and both fix defects
    in W-11 and W-12 as shipped.**
  - Ships as the widget **"My Account"**. WooCommerce's own
    `[woocommerce_my_account]` output with three layouts — menu in a sidebar
    (left or right, optionally sticky), menu as a row of tabs above the content,
    or menu as a plain list above it — and style sections for the menu (normal /
    hover / active, dividers, spacing), the content panel, the orders and
    downloads tables, the shared form fields / buttons / notices, and the
    logged-out login and register boxes. Content controls hide the menu, hide
    individual menu items, hide notices, and hide the register column.
  - **This is the one page styler with two completely different screens.**
    Logged out it is a login (and optionally register) form; logged in it is a
    navigation menu beside a content pane whose contents depend on the endpoint
    in the URL. The layout classes only apply to the second — the template drops
    them for the first rather than handing the grid a lone login form.
  - Things worth not rediscovering:
    - **Bug found, and it was already shipped in W-11 and W-12: a media query
      does not raise specificity, so those two-column layouts did not actually
      collapse on mobile.** The desktop rule `> .cart-collaterals { grid-column:
      2 }` is (0,3,0) — (1,3,0) for the checkout's `#order_review` — while the
      mixin's `> * { grid-column: 1 / -1 }` reset was only (0,2,0)/(0,3,0). The
      desktop rule kept winning *inside* the media query, and `grid-column: 2`
      in a single-track grid makes the browser invent an implicit second column.
      Desktop looked right; phones were broken. `two-column-collapse` now takes
      the child selectors and emits a reset for each at matching specificity,
      and `check-grid-collapse.py` computes the specificity of every placed
      child against its mobile reset so this cannot come back. Confirmed by
      removing the fix and watching the check fail. Run with `--all` it also
      finds one **pre-existing** instance in the Video widget (v3 layout) — see
      RESUME.md's known-issues list.
    - **Second bug, in the shared helper: `HookScope::unhook()` took a priority
      argument, which could only ever be a way to get it wrong.**
      `remove_action()` matches only at the exact registered priority, so a
      wrong guess silently removes nothing *and* the undo then adds a second
      copy at the wrong priority. WooCommerce hooks `woocommerce_output_all_notices`
      at **5** on `woocommerce_account_content` and at **10** everywhere else,
      which is precisely the trap. `unhook()` and `move()` now read the real
      priority from `has_action()` and the argument is gone. Note the guard has
      to be `false === $priority`, not falsy — priority 0 is legal.
    - **The Editor Preview control is not a dead control, despite only
      affecting the editor.** Whoever designs this page is signed in to
      wp-admin, so the shortcode can only ever hand them the logged-in screen —
      the login form would be unstyleable without logging out. There is no
      filter inside `WC_Shortcode_My_Account::output()` to flip that decision,
      so the forced case renders `myaccount/form-login.php` directly, gated on
      edit/preview mode. (Contrast the Checkout's empty-cart preview, which is
      *always* the right thing in the editor and so is not a control at all.)
    - **The login/account state is detected from the content pane, not the
      navigation.** `my-account.php` always renders
      `div.woocommerce-MyAccount-content`, whereas the nav is exactly what the
      Account Menu switch removes — keying on the nav would report every
      menu-less account page as a login form.
    - **The notices are printed inside the content pane**
      (`woocommerce_account_content`, priority 5), not before the nav. That is
      what makes the wrapper a clean two-child grid host, unlike the checkout
      where the notices sit outside the form.
    - **Woo's own account layout is floats scoped to a body class.**
      `.woocommerce-account .woocommerce-MyAccount-navigation { float: left;
      width: 30% }` only applies on the real account page, so the widget looks
      different there than anywhere else unless the floats are undone. They are,
      once, at (0,3,0) via `&.woocommerce`, for every layout.
    - **The menu items come from WooCommerce, not a hardcoded list.**
      `wc_get_account_menu_items()` drops an endpoint whose slug has been
      blanked in settings, says "Address" or "Addresses" depending on whether
      shipping is on, and removes Payment Methods when no gateway supports
      tokenisation. Hiding items goes through the
      `woocommerce_account_menu_items` filter — which only takes them out of the
      *menu*; the pages stay reachable by URL, as the control says.
    - **"Justified" tabs need two properties from one control.**
      `justify-content: stretch` does nothing to flex items, so the choice sets
      `--rma-tabs-align` *and* `--rma-tab-grow` through `selectors_dictionary` —
      the same trick as the Add to Cart widget's alignment control.
    - Sticky is stronger here than on the checkout: both grid items sit in a
      single row, so the menu's grid area is as tall as the content pane and it
      has that whole height to travel through.
    - `.account-is-account` is emitted although nothing in this plugin's CSS
      uses it — a deliberate hook so a theme can style either state without
      writing `:not(.account-is-login)`. The template says so; do not tidy it
      away.
    - **`page_shortcode_html()`'s `$needs_cart` argument is gone.** It was added
      in W-11 on the assumption that my account would not need a cart. It does —
      `WC_Shortcode_My_Account::output()` guards on `WC()->cart` itself — so the
      parameter was removed rather than left as one nobody would ever pass.
    - No JS module: every interactive part of an account page — the show/password
      toggles, the country/state selects — is WooCommerce's own script, declared
      in `get_script_depends()` because Woo only enqueues them when
      `is_account_page()`.
  - `dev.sh render` gained account markers; the demo page gained two account
    widgets (sidebar with sticky menu; justified tabs with two menu items
    hidden and registration off).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the tenth session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible.
  - **Executed:** `test-hookscope.php`, now **36 of 36 assertions passing**,
    extended this session with the non-default-priority and priority-zero cases
    the `unhook()` bug turned on. Its `snapshot()` also had to start sorting by
    hook name: WordPress `unset()`s a `$wp_filter` entry when the last callback
    is removed and appends it again on restore, so the *key order* legitimately
    changes across a scope. The old unsorted comparison was passing by luck of
    ordering, and started failing the moment new hooks were added before it.
  - Other static checks that passed: `php -l`; the control-id checker on all
    three page stylers; `check-grid-collapse.py` on the changed widgets (0
    problems, and confirmed to fail when the fix is removed); both asset builds;
    the settings bundle; a `--rwp-*`/`--rcp-*`/`--rck-*`/`--rma-*`
    emitted-vs-consumed diff for all three widgets (9/9, 6/6, 9/9, no dead
    controls); a check that every hook tag, callback, option and styled class
    exists in the installed WooCommerce 11.1.0; **and a new check that every
    priority passed to `unhook()` matched what WooCommerce actually registered**
    — which is what surfaced the `unhook()` bug. **No account page has been
    rendered, no menu clicked and no login form seen.** The mobile-collapse fix
    touches all three page stylers, so all three need a browser pass at narrow
    widths, not just this one.
- [x] **W-14 · Single Product Data** — title, price, excerpt, meta, stock
  - Files: `app/Elementor/Widgets/ProductData.php`,
    `templates/elementor/product-data/default.php`,
    `src/sass/blocks/_product-data.scss`.
  - Plus, to the shared foundation:
    `ProductSourceTrait::resolved_product()` (the resolve-or-notice preamble,
    with W-04 refactored onto it), and a fix to `check-controls.py` —
    **see "bugs found" below.**
  - Ships as the widget **"Product Data"**. Title, price, short description,
    stock status, SKU, categories and tags for one product — the one being
    displayed, or one the user picks — as **a repeater the user orders
    themselves**, not a fixed sequence with visibility switches. On a product
    page the order *is* the design decision (price above title, stock under
    price, meta last), and a fixed order would force every layout through
    WooCommerce's own. Plus title tag and optional link, short-description word
    trim, a stock-quantity format override, and a style section per block.
  - **Rating and reviews are deliberately absent** — W-16 is a widget of its
    own, and two widgets rendering the same thing is how they drift apart. The
    roadmap's own scope line for W-14 ("title, price, excerpt, meta, stock")
    says the same.
  - Things worth not rediscovering:
    - **Bug found in `check-controls.py`: it was checking one side of the
      repeater namespace and not the other.** Repeater ids are registered with
      `$repeater->add_control()`, which the checker has always (correctly)
      skipped — but a `condition` *inside* a repeater field refers to a sibling
      row field, and those were still being checked against the widget's
      controls. This widget's `label` field (conditioned on `block`) was the
      first conditional repeater field in the project, and it reported a
      dangling condition that was not one. The checker now blanks
      `$repeater->add_control(...)` calls before collecting conditions, finding
      the variables from their `new Repeater()` assignment rather than by name —
      **so it cannot silence a widget like `Projects` that registers real
      controls through `$object->add_control()`**, which the first, broader
      attempt would have done. Confirmed both ways: a typo in a non-repeater
      condition still fails, and a duplicate id across the trait boundary still
      fails.
    - **That fix cut the legacy backlog from 50 problems to 38** (`--all`): 12
      of the old reports were repeater false positives. **RESUME.md's old note
      that `--all` shows "~49 duplicate control ids" was wrong** — it is 5
      duplicates and 33 dangling conditions. The remaining 33 have two causes,
      both pre-existing: widgets registering through `$object->add_control()`
      (`Projects`), and control ids built by string concatenation
      (`SectionTitle`'s `$id . '_enable_animation'`), which is the same
      limitation the "do not register controls in a loop" convention already
      describes. `PricingTable`'s `is_featured` looks like a genuine dangling
      condition, plus a duplicated array key in the same `condition` array.
    - **Values come from WooCommerce, wrappers are ours.** `get_price_html()`,
      `wc_get_stock_html()`, `wc_get_product_category_list()` and
      `wc_get_product_tag_list()` are the same calls WooCommerce's own
      `single-product/*.php` templates make, so currency switchers, tax
      suffixes, stock wording and category links all keep working. The title
      goes through `get_the_title()` rather than `$product->get_name()` for the
      same reason — the `the_title` filter is what a translation plugin hooks.
    - **The title tag is whitelisted in the template against the control's own
      options.** It goes straight into markup; a stored value that never came
      from the control must not.
    - **The stock-quantity control is a `pre_option_` filter, because
      `wc_format_stock_for_display()` reads the option directly with no filter
      around it.** It is held across the render with `HookScope` — the first use
      of that helper outside the page-styler family, and the reason it is a
      helper rather than a page-styler method. Note `''` is a *valid* value for
      `woocommerce_stock_format` ("always show the number"), and `get_option()`
      short-circuits on anything `!== false`, so an empty string works.
    - **One block, three colours: WooCommerce puts the state in a second class
      on the same element** — `.stock.in-stock`, `.stock.out-of-stock`,
      `.stock.available-on-backorder`, from `get_availability_class()`. That is
      what lets the Stock section offer three colour controls over one block.
    - The price block names `ins` and `del` in its colour selectors: on a sale
      price WooCommerce wraps the current price in `<ins>` and the old one in
      `<del>`, and themes colour both directly, so a colour on the block alone
      never reaches them. Same reasoning as the title's anchor.
    - Meta labels fall back to WooCommerce's own wording **in WooCommerce's text
      domain on purpose** — `_n( 'Category:', 'Categories:', …, 'woocommerce' )`
      — so they match the rest of the shop, pick up the site's existing
      translation and get the plural forms right without this plugin
      duplicating them. Each row can override the label anyway.
    - Blocks are a flex column with `gap`, not margins: the spacing control is
      then one value with no first/last-child exceptions, and `text-align` still
      reaches every block because flex items in a column are full width.
      WooCommerce's and the theme's own margins on `p.price` and `p.stock` are
      zeroed, or they fight the gap.
    - No JS module: nothing here is interactive.
  - `dev.sh render` gained product-data markers — and unlike the three page
    stylers this widget needs no cart, so it **does** render headlessly: a run
    with a manual product id should show real counts, and all-zero means the
    product did not resolve. The demo page gained two configurations
    (WooCommerce's own order; a rearranged one with meta rows, a custom SKU
    label, a trimmed excerpt and a linked title).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the eleventh session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. This is the first
    widget in a while that the headless renderer *could* have exercised
    properly, which makes the gap more annoying than usual.
  - Static checks that passed: `php -l`; the control-id checker on all changed
    widgets, with the repeater fix verified in both directions; the
    grid-collapse check; the HookScope test (36/36, executed); both asset
    builds; the settings bundle; and six purpose-written consistency checks —
    `blocks()` keys against the template's `switch` cases (7/7), every `wc_*`
    function the template calls confirmed present in WooCommerce 11.1.0, the
    filters it applies, every `.rpd-*` class the style controls target confirmed
    emitted by the template, the title-tag whitelist confirmed identical to the
    control's options, and the custom-property emitted-vs-consumed diff.
    **Nothing has been executed against a real product.**
- [x] **W-15 · Single Product Images** — main image + gallery
  - Files: `app/Elementor/Widgets/ProductImages.php`,
    `templates/elementor/product-images/default.php`,
    `src/sass/blocks/_product-images.scss`,
    `src/sass/components/_product-lightbox.scss` (new shared partial),
    `src/js/elementor-features/modules/product-images.js`.
  - Ships as the widget **"Product Images"**. The featured image and gallery as
    a main image with a thumbnail strip (below, left, right or hidden), hover
    zoom that follows the pointer, a lightbox with arrows and keyboard control,
    and optional syncing to the chosen variation's image. Plus image sizes, a
    fixed aspect ratio with cover/contain, and style sections for the main image
    and the thumbnails.
  - **It does not use WooCommerce's own gallery, and that is the main decision
    here.** `woocommerce_show_product_images()` produces markup whose slider,
    zoom and lightbox are each gated on a *theme support* flag —
    `wc-product-gallery-slider`, `-zoom`, `-lightbox` — which a theme declares on
    `after_setup_theme`, long before any widget exists and far too early for one
    to influence. WooCommerce also only enqueues the gallery scripts when
    `is_product()`, decided during `wp_enqueue_scripts`. A widget rendering that
    markup would therefore get no slider, no zoom and no lightbox on most sites,
    and none at all anywhere but a product page. So the gallery is this plugin's
    own: plain `wp_get_attachment_image()` output, one small module, no library.
  - Things worth not rediscovering:
    - **jQuery-triggered custom events do not reach native listeners.** The
      variation sync was first written as
      `document.addEventListener( 'found_variation', … )`, which would never
      have fired: `$.fn.trigger()` walks the tree calling *jQuery* handlers and
      only calls a native method when one exists for the type, so a custom event
      never becomes a real DOM event. It has to be
      `jQuery( document ).on( 'found_variation', '.variations_form', … )`. The
      cart widgets already do this for `added_to_cart` and say why — the same
      trap, caught here only by going back to WooCommerce's source. **And the
      variation arrives as the handler's second argument**
      (`function ( e, variation )`), because that is how jQuery passes
      `trigger()`'s extra data; it is not on `event.detail`.
    - **Clear `srcset` and `sizes` before setting `src`.** Swapping the main
      image by assigning `src` alone leaves the previous image's `srcset` in
      place, and `src` is only the fallback when no srcset candidate matches —
      so on any high-density screen the picture would not change at all. The
      module removes both attributes first, then sets them from the new image.
      Note WooCommerce's variation payload gives `srcset`/`sizes` as `false`
      rather than omitting them, so they are assigned only when truthy.
    - **The featured image is not in the gallery meta.** `get_gallery_image_ids()`
      returns only the extra images, so "the images for this product" is the
      featured id followed by the gallery — which is what WooCommerce's own
      template does too. `gallery_ids()` joins them and deduplicates, because a
      shop can put the featured image in the gallery as well and it would
      otherwise appear twice.
    - **The lightbox is one element per page, appended to `<body>`** — so it is
      outside every widget wrapper, `{{WRAPPER}} …` cannot reach it, and it has
      no style controls. Styled once in
      `src/sass/components/_product-lightbox.scss`, exactly the arrangement the
      Quick View modal uses and for the same reason: two galleries on one page
      cannot disagree about what one shared overlay should look like. The
      control's description says where the styling lives.
    - **Zoom uses pointer events, not mouse events.** `pointermove` with a
      `pointerType === 'touch'` guard means a stylus works and a finger does
      not — a touch "hover" would leave the image stuck zoomed with no way to
      move the origin. The origin follows the pointer through two custom
      properties written on the stage, so the part under the cursor is the part
      that grows; a fixed origin would zoom the centre wherever you point.
    - **The mobile reset names both children.** `thumbs-left` / `thumbs-right`
      place `.rpi-main` and `.rpi-thumbs` at (0,3,0), so the blanket `> *` reset
      would lose inside the media query — the bug W-13 found and
      `check-grid-collapse.py` now guards. Confirmed by replacing the named
      resets with a blanket one and watching the check report both children.
    - The expand button is revealed on hover **and on `:focus-visible`** — a
      control that only exists for a mouse is not a control.
    - A product with fewer than two images gets an `is-single` class and no
      strip: a thumbnail of the picture directly above it is not a gallery.
      A product with no image at all falls back to `wc_placeholder_img()`, so a
      shop that has replaced the placeholder gets its own.
    - No badges. The sale/stock badge over an image already belongs to the
      product card, and pulling `_product-card.scss` into this widget for two
      rules — or duplicating them — was worse than leaving it out. The roadmap's
      brief for W-15 is "main image + gallery".
  - `dev.sh render` gained image markers. Like W-14 and unlike the page stylers
    this widget needs no cart, so it **does** render headlessly. Note `images
    expand` counts the *trigger*, not the overlay — the overlay is built in
    JavaScript and appended to `<body>`, so a headless render can never show it.
  - `dev.sh fixtures` changed in two ways: **`RawTest Canvas Tote` now carries
    three gallery images** rather than one, because it is the product every
    single-product widget points at and this one is unusable against a single
    image; and the "product already exists" branch now **reconciles the gallery**
    on an existing product instead of skipping it entirely, or the change would
    only ever reach a fresh site. The demo page gained two configurations
    (thumbnails below with a square ratio and zoom; a left-hand strip on the
    variable product with zoom off, paired with the Add to Cart form higher up
    so variation syncing can be tried).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the twelfth session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **This is the
    least-verified widget of the recent run and the one that most needs a
    browser**: the zoom, the lightbox, the thumbnail swap and the variation sync
    are all runtime-only, and none of them has been executed.
  - Static checks that passed: `php -l`; the control-id checker; the
    grid-collapse check (and a deliberate regression confirming it catches this
    widget's case); the HookScope test (36/36, executed); both asset builds, with
    the compiled module confirmed to parse and the lightbox CSS confirmed present
    in the widget stylesheet; the settings bundle; and six purpose-written
    consistency checks — every `data-rpi-*` the JS reads confirmed emitted by the
    template, every `.rpi-*` class the style controls and the JS reference
    confirmed emitted, every `rpl-*` class the JS builds confirmed styled in the
    component partial, the custom-property emitted-vs-consumed diff (10/10, with
    the two JS-set zoom properties accounted for), every `variation.image.*` key
    the JS reads confirmed present in `wc_get_product_attachment_props()`, and
    the `js_map` slug confirmed free.
- [x] **W-16 · Single Product Rating & Reviews**
  - Files: `app/Elementor/Widgets/ProductReviews.php`,
    `templates/elementor/product-reviews/default.php`,
    `src/sass/blocks/_product-reviews.scss`.
  - Plus, to the shared foundation: `WooFns::with_product_comments()` and
    `WooFns::reviews_template_hooked()`, and
    **`app/Elementor/FieldsTraits/WooFormStyleTrait.php`** — the field and button
    style sections split out of `WooPageStyleTrait`, which now `use`s it. The
    three page stylers are unchanged; they still call
    `woo_page_style_sections()`.
  - Ships as the widget **"Product Reviews"**. A rating summary (stars, the
    average as a number, the review count with an optional `#reviews` link), an
    optional per-star breakdown with bars, and WooCommerce's own review list and
    review form. Controls hide the list heading, the form and the avatars;
    styling covers the stars, the summary text, the breakdown bars, the review
    list, and — through the shared trait — the form's fields and buttons.
  - **W-14 deliberately left rating out so this widget could own it**, and this
    one owns it completely rather than half-sharing.
  - Things worth not rediscovering:
    - **`comments_template()` was written for a theme, and it takes liberties a
      widget cannot leave behind.** This is the whole reason
      `WooFns::with_product_comments()` exists; read it before touching the
      render. Three separate problems:
      1. It **returns immediately** unless `is_single() || is_page() ||
         $withcomments`. On an Elementor page the second is true — but in a
         template part, a shop archive or a header it is not, and the widget
         would silently render nothing. The global `$withcomments` is
         WordPress's own escape hatch and is exactly what it is for.
      2. It **overwrites `$wp_query->comments`**, `comment_count`,
         `max_num_comment_pages` and `comments_by_type` with the *product's*
         comments. On a page that has comments of its own, leaving that would
         hand the page's comment template the product's reviews.
      3. It can **set the `cpage` query var** and flip `$overridden_cpage`,
         changing comment pagination for the rest of the request.
      A purpose-written check parses WordPress's own `comments_template()` and
      confirms the helper captures every global it assigns, every
      `$wp_query->…` it overwrites and every query var it sets — so this stays
      true when WordPress adds one.
    - **It uses `require`, not `require_once`** — so two of these widgets on one
      page both render. That part needed no help, but it is the sort of thing
      worth knowing before working around it.
    - **WooCommerce's review template is only wired up on themes that declare
      WooCommerce support.** `WC_Template_Loader::init()` adds its
      `comments_template` filter inside `if ( self::$theme_support )`, so on a
      theme that declares neither support nor block-theme status,
      `comments_template()` falls through to the theme's `comments.php` and
      renders *blog comments* instead of reviews. The widget checks with
      `WooFns::reviews_template_hooked()` and adds WooCommerce's own loader for
      the length of the render when nobody else has.
    - **The rating summary is not `single-product/rating.php`.** That template
      hardcodes a `#reviews` anchor, which points at nothing when the summary is
      shown on its own — so the summary is our markup with the link behind a
      control. The stars themselves are still `wc_get_rating_html()`.
    - **Woo's star rating is an icon font, not images.** `.star-rating` sizes
      itself in `em`, so one `font-size` scales the whole thing; the empty stars
      are the element's own `::before` and the filled ones the inner `span`'s,
      which is why there are two colour controls rather than one icon swap. It
      also floats right inside the shop loop and has to be unfloated here.
    - **The list heading and the form are hidden with CSS.** WooCommerce renders
      both from one template with no filter between them, so there is nothing to
      unhook — the same situation as the cart's "Update cart" button.
    - **Hiding avatars is its own control, not a zero size.** The first version
      tried `[style*='--rpr-avatar: 0']`, which cannot work: Elementor writes
      custom properties into a stylesheet, not inline. A 0px image would also
      still eat the flex gap. Caught while reviewing the SCSS, not by a check.
    - **The breakdown loop supplies the zeroes.** `get_rating_counts()` is keyed
      by star value and only holds the values that actually occur, so walking
      the array would leave out a rating nobody gave rather than showing it as
      an empty bar.
    - The trait split was forced by the checker, and correctly: `WooPageStyleTrait`
      conditions its notices section on `show_notices` and its layout controls on
      `layout`, neither of which this widget has, so using it whole would have
      reported four dangling conditions. `WooFormStyleTrait` conditions on
      nothing and can be used alone. Note the scope class is still
      `.raw-addons-woo-page` — it means "this widget renders WooCommerce's own
      markup", not "this is a page styler", and renaming it would touch four
      templates and two stylesheets for no behaviour change. The trait docblock
      says so.
    - Two of these widgets on a page means two `id="reviews"` elements. That is
      WooCommerce's markup and not worth fighting; it only matters if the count
      link is on.
  - `dev.sh render` gained review markers. Unlike the page stylers this one
    **does** render headlessly, because `with_product_comments()` sets
    `$withcomments` — which is a real check on that helper. `review form 0` is
    normal when the shop requires a verified purchase.
  - `dev.sh fixtures` now gives the demo product **four extra reviews spread
    across 5, 5, 3 and 1 stars**, because one review per product makes the
    breakdown a single bar and that block is the one with no WooCommerce
    precedent to compare against. Inserted idempotently by author name, so
    re-running does not pile up duplicates and it also works on a site where the
    products already exist. The demo page gained two configurations (everything
    on; summary only with the link off).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the thirteenth session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **Nothing about
    `comments_template()` has been executed**, which is the part of this widget
    most likely to surprise: the guard, the `$wp_query` restore and the
    theme-support fallback are all runtime behaviour reasoned out from
    WordPress's and WooCommerce's source.
  - Static checks that passed: `php -l`; the control-id checker across all four
    trait-affected widgets (the three page stylers plus this one); the
    grid-collapse check; the HookScope test (36/36, executed); both asset builds;
    the settings bundle; and five purpose-written consistency checks — the
    `comments_template()` side-effect audit described above, every `.rpr-*` class
    the style controls target confirmed emitted, every wrapper class confirmed
    consumed, every WooCommerce review class confirmed present in WooCommerce
    11.1.0's templates, and the custom-property emitted-vs-consumed diff (9/9).
- [x] **W-17 · Single Product Tabs**
  - Files: `app/Elementor/Widgets/ProductTabs.php`,
    `templates/elementor/product-tabs/default.php`,
    `src/sass/blocks/_product-tabs.scss`,
    `src/js/elementor-features/modules/product-tabs.js`.
  - Ships as the widget **"Product Tabs"**. WooCommerce's product data tabs —
    Description, Additional information, Reviews and anything a plugin has
    added — as horizontal tabs, vertical tabs or an accordion, with an
    accordion fallback on mobile. Per-tab switches for the three core tabs, a
    text field for third-party keys, per-tab title overrides, and style sections
    for the titles (normal / hover / active) and the panels.
  - **The tab contents are WooCommerce's; only the chrome is ours.** The list
    comes from `apply_filters( 'woocommerce_product_tabs', [] )` and each panel
    is filled by that tab's own callback, invoked exactly as `tabs.php` invokes
    it — `call_user_func( $callback, $key, $tab )` — so a plugin that registers
    a tab and a theme that overrides `tabs/description.php` both keep working.
    What is replaced is the list markup and the switching, because WooCommerce's
    tab script is only enqueued on `is_product()` and offers neither a vertical
    layout nor an accordion.
  - Things worth not rediscovering:
    - **The Reviews tab's callback is literally `comments_template`**, so the
      whole tab loop — not just the Reviews panel — runs inside
      `WooFns::with_product_comments()`. It has to be the whole loop, because
      the *list itself* is assembled by callbacks that read the globals:
      `woocommerce_default_product_tabs()` reads `$post->post_content` for the
      Description tab and calls `comments_open()` for the Reviews one. Build the
      list outside that context and a product's Description tab silently
      disappears.
    - **WooCommerce calls that callback as `comments_template( 'reviews',
      $tab )`** — the first argument is `$file`, so it asks for a template
      called `reviews`. That only works because
      `WC_Template_Loader::comments_template_loader` filters `$include` to the
      real path regardless of input, and **that filter is only registered on
      themes declaring WooCommerce support**. Without it the Reviews tab falls
      through to `theme-compat/comments.php`. Same trap W-16 documented; this
      widget applies the same `WooFns::reviews_template_hooked()` fix.
    - **The tabs arrive already sorted.** `woocommerce_sort_product_tabs` is
      hooked onto the same filter at priority 99, so `tabs.php` does no sorting
      and neither does this widget. Sorting again would be harmless but
      re-implementing the priority rule would not.
    - **Callbacks echo; they do not return.** Each is captured with an output
      buffer, which is also why the list is built up front rather than lazily
      while the template loops — the buffering has to happen inside the comments
      context.
    - **A tab whose callback prints nothing is dropped**, because a title that
      opens onto an empty box is worse than no title. Deliberately keyed on
      whitespace-emptiness, not text-emptiness: a tab whose content is a table,
      an image or an embed has no text of its own and must survive.
    - **Every panel keeps WooCommerce's own hooks** — the `#tab-{key}` id, the
      `woocommerce-Tabs-panel` / `wc-tab` / `entry-content` classes — alongside
      the widget's `.rpt-*` ones. That is what keeps an existing anchor link, a
      theme's panel CSS and the Reviews tab's own `#reviews` target working.
    - **Each panel carries its own heading, always**, hidden by CSS in the tab
      layouts. That is the whole trick behind "accordion on mobile": it becomes
      a media query with no second render and no JavaScript involved in the
      switch. One `is-active` state drives the section, its nav title and its
      accordion heading, so the module does not care which layout is on screen.
    - **The URL hash has to open the panel it points into.** A failed review
      submission comes back to `#comment-…` and WooCommerce's "N customer
      reviews" links to `#reviews` — both inside the Reviews panel. Without the
      hash handling the visitor lands on a page whose relevant part is closed,
      with nothing to say why. The module also re-scrolls, because the browser's
      own jump already happened while the panel was `display: none`.
    - **ARIA roles follow the layout, because a tabpanel outside a tablist is
      not a tabpanel.** Tabs and vertical tabs get `tablist`/`tab`/`tabpanel`;
      the accordion gets plain buttons with `aria-expanded` and panels as
      labelled regions. The one compromise is "accordion on mobile", where the
      markup cannot change per viewport and stays a tablist — noted in the
      template.
    - Arrow-key navigation is bound only to the nav titles, not the accordion
      headings: in an accordion, arrow keys should scroll the page.
    - **`uniqid()` is the wrong source for an element id in a widget template.**
      It changes on every render and churns the markup for no reason; Elementor's
      own `$this->get_id()` is stable across renders and unique per widget on the
      page. Caught while reviewing, not by a check.
    - The vertical layout's mobile reset names both grid children — the desktop
      rules are (0,3,0) and a media query does not raise specificity. The
      grid-collapse check covers it.
  - `dev.sh render` gained tab markers; it renders headlessly for the same
    reason the Reviews widget does. `tab panels 0` means the product has no
    description, no attributes and no open reviews — not a broken widget. The
    demo page gained three configurations (horizontal on the simple product,
    vertical with a renamed Description tab on the variable one, and an
    accordion with several-open and Reviews switched off).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the fourteenth session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **No tab has been
    clicked, no accordion opened and no hash-targeted panel exercised.**
  - Static checks that passed: `php -l`; the control-id checker; the
    grid-collapse check (now 8 placed children across 5 stylesheets); the
    HookScope test (36/36, executed); both asset builds, with the compiled
    module confirmed to parse and both media queries confirmed present in the
    stylesheet; the settings bundle; and six purpose-written consistency
    checks — `core_tabs()` keys confirmed to be tabs WooCommerce actually
    registers, the per-tab title controls confirmed to match those keys *and*
    the filter name confirmed to be the same expression `tabs.php` uses, every
    `data-rpt-*` the JS reads confirmed emitted, every `.rpt-*` class confirmed
    emitted, WooCommerce's compatibility classes confirmed preserved, and the
    custom-property emitted-vs-consumed diff (6/6).
- [x] **W-18 · Related / Upsell / Cross-sell**
  - Files: `app/Elementor/Widgets/ProductRelated.php`,
    `templates/elementor/product-related/default.php`,
    `src/sass/blocks/_product-related.scss`.
  - Plus, to the shared foundation: `WooFns::relation_ids()`,
    `WooFns::id_list_query_args()`, and
    **`src/sass/components/_product-grid-layout.scss`** — the card grid, which
    was duplicated verbatim between the Product Grid and the Product Filters
    results. Both were refactored onto the mixin.
  - Ships as the widget **"Related Products"**. Related products, upsells or
    cross-sells for one product, rendered with the shared product card — so it
    inherits all four card styles, every card style section and the optional
    quick-view, wishlist and compare buttons for nothing. Plus a heading with
    its own styling, columns and gaps, ordering, hide-out-of-stock, and a
    hide-when-empty switch.
  - **The widget that reuses the most, and the last of the WooCommerce phase.**
    It is really only two things: turning a relation into a list of ids, and a
    layout. Everything else was already built.
  - Things worth not rediscovering:
    - **`wc_get_related_products()` returns more than you asked for, in a random
      order.** It queries `$limit + 10` rows from the data store and then
      **shuffles** — so the caller has to slice, which `WooFns::relation_ids()`
      does. It also logs an error and bails when `$limit` is not an integer, and
      Elementor number controls hand over strings, so the cast is load-bearing
      rather than tidiness.
    - **That shuffle happens *before* the slice, which makes an explicit
      "Order by" a lie.** Sorting by price after a shuffle means "sort a random
      handful by price", not "the cheapest related products". So when the order
      is anything but WooCommerce's own, the widget switches
      `woocommerce_product_related_posts_shuffle` off for the render (through
      `HookScope`) and the set is stable before it is cut down.
    - **Upsells and cross-sells are not the same kind of thing as related
      products.** They are plain id lists the shop owner picked, already in the
      order they were dragged into — hence `orderby => default` meaning
      "post__in" rather than "date". And note WooCommerce's *own* cross-sell
      display works from the **cart**, not from a product; that is what the Cart
      Page widget renders. This is the per-product reading of the same field,
      which is the only one a single-product widget can offer.
    - **The source product has to be excluded by hand from the id lists.**
      `wc_get_related_products()` excludes it, but nothing stops an editor
      putting a product in its own upsell list.
    - **Bug found and fixed before it shipped: the column-gap control emitted
      `--rpg-column-gap` while the family reads `--rpg-col-gap`.** A dead
      control that would have looked perfectly healthy in the editor. Caught by
      diffing the emitted names against the shared partials, which is the check
      `RESUME.md` has recommended since W-06 — worth running against the shared
      partials, not only the widget's own SCSS.
    - **The grid extraction was verified without a browser, by diffing the
      compiled CSS.** `_product-grid.scss` and `_product-filters.scss` were
      byte-identical in this block; after the refactor both stylesheets compile
      to **byte-identical output**, which is a stronger guarantee than a visual
      check would have given. Worth reaching for whenever a refactor is supposed
      to be behaviour-neutral. (The first attempt at the automated replacement
      left a stray `}` and both stylesheets failed to compile — the build caught
      it immediately.)
    - `$_query` is deliberately null rather than an empty `WP_Query` when the
      relation produced no ids: an upsell list can be empty because nobody set
      one, and there is no point running a query to discover that. The template
      tells the two apart.
    - The heading class is `rrp-heading`, not `rpr-` — that prefix belongs to
      the Product Reviews widget. They are scoped to different wrappers so
      nothing would actually collide, but two widgets sharing a prefix is how a
      future selector ends up in the wrong file.
    - **The layout *controls* were not extracted, only the CSS.** Grid, Carousel,
      Filters and Related each want a different set — the carousel has
      slides-per-view, the filters a sidebar width — so only the parts that were
      genuinely identical moved. See the note in `RESUME.md`'s known issues about
      the remaining overlap.
  - `dev.sh render` gained related-product markers. It renders headlessly — no
    cart needed. `dev.sh fixtures` now also **sets upsells and cross-sells on the
    demo product**, because nothing else in the fixtures did and those two
    relations would otherwise look broken rather than empty. The demo page gained
    two configurations (related products with a heading, and an upsell row
    ordered by price with the empty state on).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the fifteenth session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **No relation has
    been resolved against a real product**, which for this widget is most of what
    there is to get wrong.
  - Static checks that passed: `php -l`; the control-id checker across 15 changed
    widgets; the grid-collapse check; the HookScope test (36/36, executed); both
    asset builds; the settings bundle; **the compiled-CSS diff proving the grid
    extraction changed nothing**; and five purpose-written consistency checks —
    every WooCommerce function, product method and filter the helpers use
    confirmed present in WooCommerce 11.1.0, the custom-property
    emitted-vs-consumed diff against the shared partials (which is what caught
    the `--rpg-col-gap` bug), every class the style controls target confirmed
    emitted by this template or the shared card, the shared card confirmed to
    receive the `$_product` / `$_settings` it expects, and all three consumers of
    the new grid mixin confirmed to define the three properties it reads.

---

**Phase 1 is complete: 18 of 18 WooCommerce widgets.** None of them has been
verified in a browser — the Local site has been stopped since W-04. The
`dev.sh render` harness and `dev.sh fixtures` cover every one of them, so the
first session with a running site should work through the phase from W-04
onwards rather than starting Phase 2.

## Phase 2 — Forms (4/11)

> **Everything buildable in this phase is built.** W-26–W-29 needed nothing but
> WordPress and are done. The seven left all need something this site has not
> got: W-19–W-24 style CF7, WPForms, Gravity, Fluent, Ninja and Formidable, and
> a styler is nothing but selectors — with the plugin absent there is no way to
> check a single one of them, and this project has verified every widget against
> the target plugin's own source. W-25 needs a Mailchimp API key.
>
> **So the next session should start Phase 3**, unless a form plugin has been
> installed in the meantime — check `wp-content/plugins/` before assuming.
>
> **Account-form foundation** — started by W-26, extracted by W-27, finished by
> W-28. The family is complete: Login, Registration and Password Reset:
>
> | File | Role |
> |---|---|
> | `app/Elementor/FieldsTraits/AuthFormTrait.php` | The form-box, field, button, link and message style sections, **and** the "already signed in" content controls |
> | `app/Helper/AuthFns.php` | The honeypot name, the one refusal message, and `safe_redirect()` — the three things every account endpoint needs |
> | `src/sass/components/_auth-form.scss` | The row stack, labels, button, links, message box, honeypot, the finished-form state and every `--raf-*` default |
> | `templates/elementor/auth-parts/signed-in.php` | The signed-in message and its log-out link |
> | `templates/elementor/auth-parts/honeypot.php` | The honeypot field, named from `AuthFns::HONEYPOT` |
> | `src/js/elementor-features/modules/auth-form.js` | One delegated submit listener for every account form |
> | `features/new-widgets/test-auth-scope.php` | **Executed** — both endpoints' hook scopes, against the real WordPress hook API |
> | `features/new-widgets/check-auth-forms.py` | The family's contracts with WordPress: field names, action URLs, extension points, delegation, redirects |
>
> Every account-form widget's wrapper carries **`raw-addons-auth-scope`**; the
> trait and the component key every selector on it. Nothing in the trait
> conditions on a control the widget must supply, so it can be used on its own —
> the lesson `WooPageStyleTrait` learned the hard way in W-16.
>
> The shared module tells three shapes of success apart from the response alone:
> a `redirect` means "go there", `done` means "this form is finished, read the
> message" (the fields are hidden, not the form — the message lives inside it),
> and neither means "stay, you may submit again".
>
> A fourth account widget should need only its own fields, its own endpoint and
> its own block SCSS. Add it to `FORMS` in `check-auth-forms.py` at the same
> time; that is what makes its WordPress contract checkable.

- [ ] **W-19 · Contact Form 7 Styler**
- [ ] **W-20 · WPForms Styler**
- [ ] **W-21 · Gravity Forms Styler**
- [ ] **W-22 · Fluent Forms Styler**
- [ ] **W-23 · Ninja Forms Styler**
- [ ] **W-24 · Formidable / Everest Forms Styler**
- [ ] **W-25 · Mailchimp Subscription Form**
- [x] **W-26 · Login Form**
  - Files: `app/Elementor/Widgets/LoginForm.php`,
    `app/Ajax/LoginAjax.php` (new endpoint, registered in `Init::_init()`),
    `app/Elementor/FieldsTraits/AuthFormTrait.php` (new shared trait),
    `templates/elementor/login-form/default.php`,
    `src/sass/blocks/_login-form.scss`,
    `src/js/elementor-features/modules/login-form.js`,
    plus a new **`forms`** widget category (registry + editor panel + settings
    screen), the way W-01 added `woocommerce`.
  - **Built out of roadmap order, deliberately.** W-19 (Contact Form 7) is next
    on the list but CF7 is not installed, and a styler is nothing but selectors —
    every widget in this project has had its selectors checked against the target
    plugin's own source, and there was nothing to check against. W-26 needs
    nothing but WordPress, which *is* present, so it is verifiable to the same
    standard. W-19–W-24 stay unchecked until their plugins are installed; see the
    note at the top of this phase.
  - A styleable WordPress login form: stacked or inline, labels and/or
    placeholders, remember-me, lost-password and register links, a configurable
    redirect, and a signed-in state that can show a message, the form anyway, or
    nothing. Sign-in happens without a page reload by default.
  - Things worth not rediscovering:
    - **It does not call `wp_login_form()`.** That function's markup is fixed —
      `<p class="login-username">` wrappers, labels only, no placeholders — and a
      styler needs the markup. What it keeps is everything that matters to
      *other* code: the field names WordPress expects (`log`, `pwd`,
      `rememberme`, `redirect_to`), the same `site_url( 'wp-login.php',
      'login_post' )` action, and **all three `login_form_top` /
      `login_form_middle` / `login_form_bottom` filters** — which is where
      reCAPTCHA and two-factor plugins inject their fields. Dropping those would
      quietly disable every one of them, and nothing would report it. A check
      confirms all three are applied and that the four field names match
      `wp_login_form()`'s.
    - **The endpoint authenticates through `wp_signon()` and nothing else.**
      That is what runs the whole `authenticate` filter chain — two-factor,
      limit-login-attempts, role restrictions all live there — and what fires
      **`wp_login_failed`** on the way out (in `wp_authenticate()`,
      pluggable.php). An endpoint that checked the password itself would bypass
      every one of those silently, and a brute-force blocker would never see the
      attempts. A check confirms the `wp_signon → wp_authenticate →
      wp_login_failed` chain in the installed WordPress, and that the endpoint
      calls neither `wp_check_password()` nor `wp_set_auth_cookie()` itself.
    - **WordPress's own login errors are a username-enumeration oracle.**
      `invalid_username` / `invalid_email` mean "no such account" while
      `incorrect_password` means "wrong password" — together they tell an
      attacker which accounts exist. wp-login.php has always leaked this, but a
      login form on a public marketing page is a far more inviting target, so the
      default here is **one message for both**, with a control to opt back into
      WordPress's wording. All three codes were confirmed to be what the
      installed WordPress actually returns.
    - **`redirect_to` is validated twice, and the server-side one is the one
      that counts.** The widget validates it so a mistyped URL never reaches the
      page; the endpoint validates it again with `wp_validate_redirect()` because
      the hidden field is editable in devtools. Without the second, every login
      form on the site would be an open redirect.
    - **The JS posts the whole form, not the three fields it knows about.**
      `new FormData( form )` — so a captcha field injected through
      `login_form_bottom` rides along and the plugin's own `authenticate` check
      can see it. Sending only `log`/`pwd`/`rememberme` would make every
      captcha-protected site reject every attempt.
    - **The password is not sanitised or trimmed.** Every byte the visitor typed
      is part of it, and `wp_check_password()` compares against a hash of exactly
      those bytes. `wp_unslash()` only, and only because WordPress slashes
      `$_POST`.
    - **The endpoint refuses when somebody is already logged in**, so a stale
      form left open in a tab cannot be replayed against a session that has since
      changed hands.
    - `wp_signon()` sets the auth cookie but not the current user for the rest of
      *this* request, so `wp_set_current_user()` follows it — otherwise anything
      hooked on `wp_login` that asks who is logged in gets the wrong answer.
    - **"Hide labels" hides them visually, it does not remove them.** A field
      with no accessible name is not an improvement over an ugly one.
    - The register link checks `get_option( 'users_can_register' )` itself —
      `wp_registration_url()` does not, and the link would otherwise point at a
      screen that turns visitors away.
    - The "reload this page" redirect uses `home_url( add_query_arg( [], $wp->request ) )`
      rather than `get_permalink()`: the widget can sit in a header on an
      archive, where there is no permalink to come back to.
    - **A convention this project wrote in W-17 caught a mistake in W-26.**
      The template used `uniqid()` for its element ids; `RESUME.md` says not to,
      and it is now `$this->get_id()`. Worth noting that the convention list is
      doing work rather than just accumulating.
    - The signed-in message uses `str_replace( '%s', … )` rather than `printf`.
      It is a free-text control, and a stray `%` in it — "100% signed in" — would
      make `printf` warn or swallow the rest of the string.
  - `dev.sh render` gained login markers. It renders headlessly — no plugin and
    no cart needed — but wp-cli has no logged-in user, so it always shows the
    *form* and never the signed-in message. The demo page gained two
    configurations (stacked with everything on; inline with placeholders, and
    told to show the form even to a logged-in admin, which is the only way to
    see it while editing).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the sixteenth session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **No sign-in has
    been attempted.** For this widget that gap matters more than usual: it is an
    authentication endpoint, and the correct-password path, the wrong-password
    path, the nonce, the redirect and the captcha pass-through are all runtime
    behaviour. Everything below was reasoned out from WordPress's own source in
    `wp-includes/`, which is present and was read.
  - Static checks that passed: `php -l`; the control-id checker; the
    grid-collapse check; the HookScope test (36/36, executed); both asset builds
    with the compiled module confirmed to parse; the settings bundle, with the
    new Forms group confirmed present; and a seven-part security and contract
    audit — the endpoint's non-negotiables (nonce first, `wp_signon()` only, no
    hand-rolled password check or cookie, redirect validated, refuses when
    logged in, password unsanitised), the `wp_login_failed` chain traced through
    the installed WordPress, the three enumeration codes confirmed real, the four
    field names and the action URL confirmed to match `wp_login_form()`, all
    three `login_form_*` filters confirmed applied, `FormData` confirmed to send
    the whole form, and the property/class emitted-vs-consumed diff (7/7).
    **One of those checks reported a false positive** — it matched
    `wp_check_password` inside a comment — and was re-run with comments stripped,
    the same fix the repeater namespace needed in W-14.
- [x] **W-27 · Registration Form**
  - Files: `app/Elementor/Widgets/RegistrationForm.php`,
    `app/Ajax/RegisterAjax.php` (new endpoint, registered in `Init::_init()`),
    `templates/elementor/registration-form/default.php`,
    `src/sass/blocks/_registration-form.scss`,
    plus an executable test of its hook scope — written as
    `features/new-widgets/test-register-scope.php` and **renamed to
    `test-auth-scope.php` by W-28**, which gave it a second thing to test.
  - **Plus the account-form foundation this widget forced out of W-26** (second
    widget in the family → extract, per the guide):
    `src/sass/components/_auth-form.scss`,
    `templates/elementor/auth-parts/signed-in.php`,
    `src/js/elementor-features/modules/auth-form.js` (was `login-form.js`),
    and two more sections in `AuthFormTrait` — `style_auth_box_section()` and
    `auth_logged_in_section()`. **W-26 was refactored onto all of it**: the
    Login Form now registers *no* style controls of its own and its SCSS is
    down to the one thing only it has, its inline layout.
  - A styleable WordPress sign-up form: username and email always, optional
    first/last name, an optional password pair, an optional consent checkbox
    with a link to a terms page, a link back to the login page, stacked or
    two-column, and an account created without a page reload.
  - **The account is created by `register_new_user()` and nothing else.** That
    one call is what runs `register_post` and the `registration_errors` filter —
    where every captcha, anti-spam and "who may register" plugin lives — what
    sends the notification emails, and what fires `register_new_user` for
    anything building profiles. Validating username and email here and calling
    `wp_insert_user()` would skip all of it and nothing would report it. Same
    rule W-26 wrote down for `wp_signon()`.
  - Things worth not rediscovering:
    - **`register_new_user()` does not check `users_can_register`.**
      wp-login.php checks it before calling, so an endpoint that forgets is an
      open registration form on a site that has registration switched off. The
      widget checks it too, to decide what to render.
    - **It is not the multisite sign-up flow either.** wp-login.php redirects to
      wp-signup.php on multisite, where registration is governed by the network
      `registration` option rather than by `users_can_register`. The endpoint
      refuses rather than quietly creating a single-site user under rules it was
      never checked against.
    - **It cannot take a password** — it generates one and emails a link to set
      it. The password the visitor chose is applied with `wp_set_password()`
      straight afterwards, which also blanks `user_activation_key`, so the link
      in that email cannot still be used. (The first design filtered
      `random_password` instead. It works — `wp_generate_password()` really does
      apply that filter — but any *other* `wp_generate_password()` call made by
      a `register_post` callback would have eaten the injection and the visitor
      would have been left unable to log in. Setting the password afterwards has
      no such race.)
    - **`default_password_nag` has to be deleted when the visitor chose the
      password.** `register_new_user()` sets it unconditionally, and wp-admin
      then nags every new member about an auto-generated password they never
      had.
    - **WordPress's new-account email is a link to *set* a password**, which is
      exactly the wrong thing to send somebody who has just chosen one. It is
      suppressed with the `wp_send_new_user_notification_to_user` filter, held
      up through `HookScope` for the duration of the one call and put back in a
      `finally` — the admin's copy is untouched, and a control turns it back on.
      This is the widget's only novel control flow and it is the one thing here
      that is actually **executed**: `test-auth-scope.php` (then named
      `test-register-scope.php`) runs
      `create_user()` against the real hook API with a stubbed
      `register_new_user()` and asserts a hash of the whole `$wp_filter` table
      before and after, including the case where somebody else's hook throws
      (12 assertions, all passing). No database needed.
    - **Auto-login is only offered when the visitor chose a password**, because
      otherwise there is nothing to sign in *with* — the control conditions on
      `show_password` and the endpoint checks the same thing rather than
      trusting the flag. It signs in through `wp_signon()`, so a two-factor or
      role-restriction plugin still gets its say; if it refuses, the account
      still exists and the visitor is told to sign in, which is the honest
      outcome rather than setting an auth cookie by hand and bypassing the
      plugin that just said no.
    - **Only a signed-in visitor is redirected.** Sending somebody who still has
      to read their email off to another page takes the message that says so off
      the screen. The module tells the two shapes of success apart by whether
      the response carried a `redirect` — which is the whole reason it is now
      shared with the login form rather than copied.
    - **A registration form cannot hide whether an account exists**, unlike a
      login form. "That username is taken" is what the visitor needs to hear, so
      there is no generic-error control here and W-26's enumeration reasoning
      deliberately does not carry over.
    - **The four widget flags travel with the request and are therefore
      attacker-controlled** (`has_password`, `auto_login`, `notify_user`,
      `terms_required`) — the W-07 problem, but contained rather than validated:
      none of them reaches a query or widens what is created. The worst a
      crafted request achieves is registering the way a *differently configured*
      widget would have. The consent checkbox is a consent affordance and a
      record (`rawadd_terms_accepted` user meta), not a security control, and no
      client-rendered checkbox on any plugin can be more than that. Said out
      loud in the class docblock rather than implied.
    - **The honeypot is moved off screen, not `display: none`d** (some bots skip
      hidden fields), is `tabindex="-1"` and `aria-hidden`, and a filled one is
      answered with the ordinary failure message — telling it apart would only
      tell whoever wrote the bot which field to leave alone. Its name lives in
      one constant (`RegisterAjax::HONEYPOT`) that the widget passes to the
      template, so the two ends cannot drift.
    - **Registration being closed is a frontend refusal, not an editing one.**
      The canvas renders the form anyway with an editor-only note saying why —
      the same accommodation W-13 makes for an empty cart. A designer who cannot
      see the form cannot style it.
    - **The field names are literal strings, but not in an `input` tag.** Six
      near-identical fields go through one closure, which is how the
      `placeholder`/`required`/`autocomplete` handling stops drifting between
      them — but it means a grep for `name="user_login"` finds nothing in the
      template. The consistency check had to learn to read `'name' => '…'` as
      well; a future ad-hoc grep will not. (The rendered HTML does contain the
      literal, which is what `dev.sh render`'s marker counts.)
    - **`novalidate` is on the form, matching wp-login.php**, so the `required`
      attributes do not block submission — every check is the server's. They are
      kept for the accessibility semantics.
    - `js_map` is one slug per widget and both account widgets now point at
      `auth-form`, so leaving *either* enabled ships the script for both — the
      same many-to-one shape the saved-list and chart widgets use.
    - The refactor of W-26 changed its compiled CSS in exactly one way beyond
      the scope-class rename: `.raf-remember input` gained `flex: 0 0 auto`, so
      the remember-me checkbox can no longer be squeezed by a long label. Proved
      by diffing the pre-extraction stylesheet against the new one with the
      scope class substituted back — everything else was additive selectors that
      the login form does not carry.
  - `dev.sh render` gained registration markers; the demo page gained two
    configurations (stacked with password, consent and auto-login; two-column
    with names, placeholders and no password field, told to show the form to a
    logged-in admin).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the seventeenth session running (`test.local` → 502; a Local MySQL *is*
    running on this machine but it belongs to a different site). So `dev.sh
    render`, `dev.sh fixtures` and every browser check were impossible. **No
    account has been created, no email sent and no form submitted.** For this
    widget the gap matters as much as it did for W-26: it writes to the users
    table.
  - Static checks that passed: `php -l`; the control-id checker over both
    account widgets; the grid-collapse check; the HookScope test (36/36,
    executed); **the new hook-scope test (12/12, executed; 26/26 after W-28 extended it)**; both
    asset builds; the settings bundle with the new Forms entry confirmed
    present; the compiled-CSS diff proving the W-26 extraction changed nothing
    but the one line above; and a 91-part consistency check — every `$_POST` key
    the endpoint reads matched against what the template emits and back again,
    the wp-login.php field names and action URL, `register_form` and
    `registration_redirect` confirmed applied, the endpoint confirmed to call
    `register_new_user()` and *not* `wp_insert_user` / `wp_create_user` /
    `wp_hash_password` / `wp_set_auth_cookie` (with comments stripped, the W-26
    lesson), the four guards, the passwords confirmed unsanitised, the
    custom-property emitted-vs-consumed diff against the shared component, every
    class the trait's selectors target confirmed emitted, every `data-raf-*` the
    shared module reads confirmed emitted by an account template, no stale
    `login-form.js` left in source or build, and every WordPress function relied
    on confirmed present in the installed WordPress 7.1.
- [x] **W-28 · Password Reset Form**
  - Files: `app/Elementor/Widgets/PasswordReset.php`,
    `app/Ajax/PasswordResetAjax.php` (two endpoints, registered in
    `Init::_init()`),
    `app/Helper/PasswordResetFns.php`,
    `templates/elementor/password-reset/default.php`,
    `src/sass/blocks/_password-reset.scss`,
    plus the `template_redirect` registration in `Hooks\ActionHooks`.
  - **Plus the rest of the account-form foundation** (third widget in the
    family): `app/Helper/AuthFns.php` (honeypot name, the one refusal message,
    `safe_redirect()`), `templates/elementor/auth-parts/honeypot.php`, the
    `done` state in `auth-form.js` and `_auth-form.scss`, and a
    `$default_action` argument on the trait's signed-in section.
    **W-26 and W-27 were refactored onto all of it** — three copies of
    `safe_redirect()` became one, and the honeypot moved out of `RegisterAjax`.
  - Also: `features/new-widgets/check-auth-forms.py` (new, wired into
    `dev.sh checks`) and `features/new-widgets/test-auth-scope.php` — which is
    `test-register-scope.php` renamed and extended, since it now has two things
    to test. Anything referring to the old filename means this one.
  - **Two forms in one widget**, because a password reset is two page loads
    separated by an email:
    - **request** — "what is your username or email?", which asks WordPress to
      send the link. This is where a Login Form's "Lost your password?" leads.
    - **reset** — "choose a new password", shown only when the request carries a
      key `check_password_reset_key()` accepts.
    A widget that did only the first half would email a link that lands on
    wp-login.php — the screen the site was presumably trying to keep people off.
  - Things worth not rediscovering:
    - **The key has to come out of the URL, and that cannot be done from a
      widget.** wp-login.php moves it into a cookie and redirects to the same
      page without it, because a reset key in the address bar ends up in
      browser history, in access logs, and in the `Referer` header of every
      third-party asset the page loads. By the time a widget renders it is far
      too late to send a header, so `PasswordResetFns::stash_key()` runs on
      `template_redirect` from `ActionHooks` — registered on every front-end
      request, like the cart fragments, for the same reason: the request that
      needs it cannot know a widget is coming. It costs two `isset()` calls and
      does nothing unless `action=rp`, `key` and `login` are all present.
    - **The cookie is deliberately not wp-login.php's.** Core writes
      `wp-resetpass-{COOKIEHASH}` scoped to wp-login.php's own path; sharing the
      name would mean two cookies of one name on different paths and whichever
      the browser felt like sending. Ours is `rawadd-resetpass-{COOKIEHASH}`,
      scoped to the page the link points at.
    - **The reset state is decided by a key that verifies, never by a query
      argument.** A widget that showed the password form because `?action=rp`
      was present would be offering a password box to anybody who typed it. A
      key that fails leaves the visitor on the *request* form with an
      explanation — which is exactly wp-login.php's `?error=expiredkey`
      behaviour — and the cookie is thrown away, or a dead key would put the
      widget into its reset state on every later visit.
    - **The emailed link is redirected by an exact string replacement, and that
      is a checked contract rather than a hopeful one.** There is no filter on
      the URL — only `retrieve_password_message`, the whole body — so
      `PasswordResetFns::core_link()` rebuilds the link exactly as
      `retrieve_password()` builds it (same argument order, same
      `rawurlencode()`, same trailing `wp_lang`) and swaps that one string. If
      it ever stops matching, the visitor gets WordPress's own working link
      rather than a broken one — a safe failure, but a silent one, which is why
      `check-auth-forms.py` compares our expression against the line in
      `wp-includes/user.php` and fails on any drift. **Both the "argument order
      changed" and the "wp_lang dropped" drifts were introduced deliberately
      and watched to fail.** The comparison normalises exactly two differences
      (core reads the login off the user object, and keeps the locale in a local
      `$locale`) and only applies the second after confirming core really does
      assign `$locale = get_user_locale( $user_data )` — otherwise the check
      would paper over the drift it exists to catch.
    - **`retrieve_password()` is an account-enumeration oracle.**
      `invalid_email` and `invalidcombo` both mean "no such account", and on a
      public page that is a free membership list. The default is to answer "if
      an account matches that, a link is on its way" either way, with the same
      opt-out control the login form has. Note the asymmetry with W-27: a
      *registration* form has to say "that username is taken", so the same
      reasoning deliberately does not carry over there.
    - **A lost-password form is an outbound-email amplifier** — every submission
      sends mail to somebody else's address — so it is the form in this family
      that most wants the honeypot. That is what pulled the honeypot out of
      `RegisterAjax` and into `AuthFns` plus a shared partial.
    - **The posted key is compared against the cookie with `hash_equals()`**,
      which is wp-login.php's check and worth keeping: a form rendered before a
      *second* reset was requested would otherwise still submit against the
      older key.
    - **`safe_redirect()` needed a fallback parameter, and the checker is what
      said so.** Sending somebody to the home page is right for "where do I go
      now that I am signed in" and wrong for "which page should the emailed link
      come back to" — an unusable URL there must become *nothing*, leaving
      WordPress's own link in the email rather than pointing it at a home page
      carrying no reset form. The endpoint had hand-rolled
      `wp_validate_redirect( $page, '' )` for that; the new check flagged it as
      a fourth copy of the validation, which it was.
    - **The new password is trimmed, and that is not a contradiction of W-26.**
      "Never sanitise or trim a password" is about *authenticating* — comparing
      against a hash of exactly the bytes typed. wp-login.php trims a password
      being *set*, rejects one that is all spaces, and hands the trimmed value
      on, so a `validate_password_reset` callback sees the string that is about
      to be stored. Matched here for that reason, including writing the trimmed
      value back to `$_POST['pass1']` before firing the action.
    - **No sign-in after a reset, deliberately.** `reset_password()` has just
      destroyed every session for the account, and WordPress's own flow ends on
      a page that says "log in". Handing out a fresh session on the strength of
      a link that arrived by email would be a different security decision than
      the one WordPress made, and not one to make silently.
    - **The `done` response shape.** "Your link is on its way" and "your
      password is saved" are successes with nowhere to go, and leaving the form
      sitting there invites a second submit that sends a second email or fails
      against a spent key. The response carries `done`, and the module hides the
      form's children rather than the form — the message box lives inside it.
      W-27 now sends it too.
    - Both forms go through one field helper, but the field names stay literal
      at the call sites: they are WordPress's contract, and a contract nobody
      can grep for is one that gets broken quietly. `check-auth-forms.py` reads
      both spellings.
  - `dev.sh render` gained password-reset markers — note that under wp-cli there
    is no cookie and no query string, so it is always the *request* form:
    `pw reset 0` and `pw rp key 0` are the expected headless result. The markers
    are counted from strings only this widget emits, because `name="user_login"`
    and `name="pass1"` would count the registration form's fields too. The demo
    page gained two configurations (request form pointing its email at itself;
    the reset half shown for editing, with WordPress's error wording on so the
    enumeration difference is visible side by side).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the eighteenth session running (`test.local` → 502). So `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **No email has
    been sent, no link followed and no password reset.** For this widget that
    gap is the widest yet: the cookie hand-off, the `template_redirect`
    redirect, the key verification and the email itself are all runtime-only.
  - Static checks that passed: `php -l`; the control-id checker across all three
    account widgets; the grid-collapse check; the HookScope test (36/36,
    executed); **the account-form hook-scope test (26/26, executed)** — which
    now runs the reset-link swap against WordPress's own `add_query_arg()`, so
    the replacement is proven to actually hit rather than argued to; **the new
    `check-auth-forms.py` (116/116)**, itself proven to fail on two deliberately
    introduced drifts; both asset builds; the settings bundle with the new entry
    confirmed present; and the custom-property emitted-vs-consumed diff against
    the shared component (7/7/7).
- [x] **W-29 · Search Form** — non-Ajax, header style
  - Files: `app/Elementor/Widgets/SearchForm.php`,
    `templates/elementor/search-form/default.php`,
    `templates/elementor/search-form/submit.php`,
    `src/sass/blocks/_search-form.scss`,
    `src/js/elementor-features/modules/search-form.js`.
  - Three layouts out of one piece of markup — a field with a button, an icon
    that expands into a field, and an icon that opens a full-screen overlay.
    Button as icon / text / both / none and inside or beside the field, an
    optional visible label, placeholder, post-type narrowing, and full style
    control over the field, the button, the toggle and the overlay.
  - **This is not the existing Ajax Search widget.** That one is a hero-section
    search box with a category dropdown and a "popular searches" row; it is old,
    array-driven, and lives in the *Post & Blog* category. This is the header
    search the roadmap asked for, in *Forms*, and it shares nothing with it
    deliberately — refactoring the old widget was not in scope and would have
    changed a shipped widget's markup.
  - **Deliberately not ajax**, as the roadmap says. It is a real
    `<form method="get">` posting `s` to `home_url( '/' )`, so the results are
    the theme's own search template and everything hooked on `pre_get_posts`
    behaves exactly as it does for every other search on the site. It also
    works with JavaScript off — the script only opens and closes the two
    layouts that hide their field.
  - Things worth not rediscovering:
    - **`required` on the input is the whole empty-search guard, and it is free
      — but it interacts with hiding the field.** A browser asked to validate a
      form whose `required` field is not focusable refuses to submit and logs
      "An invalid form control with name='s' is not focusable". That cannot
      happen here because the only submit controls live *inside* the panel that
      gets hidden, so while the field is unreachable so is every way of
      submitting. Anyone adding a submit control outside the panel — or a
      `form.requestSubmit()` — has to revisit this.
    - **The closed panel is `visibility: hidden`, not just zero-width.** Width
      alone animates nicely and leaves the input in the tab order, so a keyboard
      user lands in an invisible search field. `visibility` is animatable enough
      for the transition and takes the field out of the tab order, which also
      keeps the `required` trap above out of reach.
    - **`post_type[]` is left for WordPress to police.** `WP::parse_request()`
      accepts an array query var and then does
      `array_intersect( $post_type, get_post_types( [ 'publicly_queryable' => true ] ) )`,
      so a hand-edited query string cannot reach a post type the site keeps out
      of search. The widget emits the choice and validates nothing, which is the
      right division — and the control only *offers* types with
      `exclude_from_search => false`, because a type WordPress has been told to
      keep out of search cannot be put back in by a query argument.
    - **`get_search_query()` must not be run through `esc_attr()`.** It escapes
      for an attribute itself — core's own search form writes
      `value="<?php echo get_search_query(); ?>"` — and wrapping it again
      double-encodes an apostrophe on the results page.
    - **The toggle is a `<button type="button">`, unlike the cart toggles.**
      Those are anchors because they stand for a page that exists; this one goes
      nowhere, and a link that goes nowhere is a link a keyboard user cannot
      make sense of. The convention in `RESUME.md` about toggles being real
      links is about the first case, not this one.
    - **The submit button is `require`d from a sibling file rather than
      `Fns::get_template()`d.** It renders in one of two places — inside the
      field wrapper or beside it — and needs the *enclosing* template's local
      variables, which `get_template()` does not pass; forwarding
      `get_defined_vars()` into it is the recursion trap this project already
      documents. A plain `require` of a sibling shares the scope, which is
      exactly what is wanted, and keeps the button in one place.
    - **The scroll lock is a second, separate body class.** The cart widgets own
      `raw-addons-cart-locked`; this owns `raw-addons-search-locked`. They must
      not be shared: each family derives "is any of mine still open?" for
      itself, and two independent rules both setting `overflow: hidden` compose
      correctly, whereas one shared class with two independent writers is the
      "whichever closed last wins" bug the side cart already fixed once.
    - **Focus has to wait a frame.** The input is `visibility: hidden` in the
      frame the class is added, and browsers decline to focus that — so the
      `focus()` goes in a `requestAnimationFrame`.
    - **`::-webkit-search-cancel-button` has to be turned off** for the
      button-inside layout, or WebKit's own clear × lands on top of the submit
      button.
    - Opening one search closes any other on the page: two expanded fields is
      never what anyone wanted, and two overlays would stack two scrims.
    - Directional controls mirror under RTL — the build emits
      `expand-left { right: 100% }` as `left: 100%` in `search-form-rtl.css`,
      confirmed in the compiled output. Same behaviour as every other
      directional widget here, and the same caveat: an RTL site choosing "left"
      gets the physical right.
    - The overlay is rendered inside the widget wrapper rather than moved to
      `<body>`, matching the off-canvas and cart widgets, so `{{WRAPPER}} …`
      selectors keep working — with the same `position: fixed` containing-block
      caveat when an ancestor has a transform or filter.
  - `dev.sh render` gained search markers — this is the only widget in the phase
    that renders *completely* headlessly, since it needs no plugin, no cart, no
    session and no query string. `search toggle 0` and `search overlay 0` for a
    classic instance are the layout, not a fault. The demo page gained all four
    configurations.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the nineteenth session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **No icon has
    been clicked, no overlay opened and no search run.** For this widget that is
    the bulk of what there is to get wrong: the two hiding layouts are almost
    entirely open/close behaviour.
  - Static checks that passed: `php -l`; the control-id checker — **proven this
    session to resolve negated conditions** (`button_type!`) by renaming the
    control away and watching all five reports appear; the grid-collapse check;
    the HookScope test (36/36, executed); the account-form tests (26/26
    executed, 116/116 static) confirming nothing in this session regressed them;
    both asset builds; the settings bundle; and a 69-part consistency check —
    every part of WordPress's search-form contract compared against core's own
    `get_search_form()` output, the label proven to target the input's id, every
    class the style controls target confirmed emitted by a template *and* known
    to the SCSS, the custom-property emitted/read/defaulted diff, every
    `data-rsf-*` and every selector the script uses confirmed present in the
    markup, the lock class confirmed identical between script and SCSS and
    distinct from the cart's, the submit button confirmed to exist exactly once,
    `array_intersect` on `publicly_queryable` confirmed present in the installed
    WordPress, and the built assets confirmed on disk.
  - **A bug caught in my own check, worth repeating:** the first version
    reported a `get_defined_vars()` that only appears in a docblock explaining
    why it is *not* used — the exact trap `RESUME.md` already records from W-26.
    Writing the convention down did not stop it being walked into; strip
    comments in any check that asserts an absence, from the first draft.
  - **A duplicate import caught before it broke the build:** `Search` was
    already imported in `WidgetsSettings.jsx` for the Ajax Search entry, and
    adding a second binding to the same statement would have failed the bundle.
    Check the existing lucide imports before adding one.

## Phase 3 — Theme Builder / Dynamic (10/19)

> **Menu foundation** — started by W-30, extracted by W-31. The two menu
> widgets are the same WordPress menu with different chrome:
>
> | File | Role |
> |---|---|
> | `app/Helper/MenuFns.php` | `menu_options()`, `has_menus()`, `render_menu()`, `no_menu_notice()` |
> | `app/Modules/NavMenuWalker.php` | `Walker_Nav_Menu` plus a disclosure button, and nothing else |
> | `app/Elementor/FieldsTraits/MenuFieldsTrait.php` | The menu picker, the submenu and toggle controls, and the three style sections that are about the *menu* |
> | `src/sass/components/_menu-list.scss` | The list reset, links, arrow, submenus, toggle and every `--rnm-*` default |
> | `src/js/elementor-features/modules/menu.js` | One delegated listener for both widgets (was `nav-menu.js`) |
> | `features/new-widgets/test-menu.php` | **Executed** — the walker against core's real one, `render_menu()`'s scoped filter, and the trait's scope contract (was `test-nav-menu.php`) |
>
> Every menu widget's wrapper carries **`raw-addons-menu-scope`** — the trait
> keys every one of its selectors on it and the component styles it, so it is
> load bearing rather than decoration. `--rnm-*` is the **family's** property
> prefix; a widget's own chrome gets its own (`--rmm-*` for the drawer).
> The shared module names neither widget: it works from the scope class and
> finds chrome to close by `[data-rnm-close]`.
>
> W-30 also added a **`theme`** widget category (registry + editor panel +
> settings screen), the way W-01 added `woocommerce` and W-26 added `forms`.
> Every remaining Phase 3 widget belongs in it.
>
> **Post foundation** — started by W-33, extracted by W-34, extended by W-35.
> A new post widget needs all of it and should add nothing of its own:
>
> | File | Role |
> |---|---|
> | `app/Helper/PostFns.php` | `SOURCES`, `resolve_post()`, `with_post()`, `is_edit_mode()`, `current_document_id()`, `editor_notice()` / `no_post_notice()`, and (W-35) `LINK_MODES` + `post_link()` |
> | `app/Elementor/FieldsTraits/PostSourceTrait.php` | `post_source_controls( $note )` — the `post_source` / `post_source_note` / `post_id` controls |
> | `src/sass/components/_post-notice.scss` | `.raw-addons-post-notice`, the editor-only placeholder |
> | `app/Helper/LinkFns.php` | The resolved-link shape and `attributes()` — shared with the Site Logo |
>
> Each widget owns one helper of its own for the thing it renders
> (`PostTitleFns::title_html()`, `PostContentFns::render()`,
> `PostExcerptFns::excerpt_html()`), and its template calls
> `PostFns::resolve_post()` itself so the executed test can render it with
> nothing but WordPress loaded. Class prefixes so far: `rpti-` title,
> `rpco-` content, `rpex-` excerpt, `rfi-` featured image, `rpme-` meta.
>
> **W-37 added `PostMetaFns`, which the rest of Phase 3 should mine rather
> than re-derive**: `terms()` is what W-44 (Post Terms) needs whole,
> `author()` was most of W-38 (Author Box), and `comments()` is W-39's count.
> Each already carries the guard that makes it correct outside the loop.
>
> **W-39 added `Helper\CommentScope`** — the undo for everything
> `comments_template()` writes, shared by the Post Comments widget and the
> WooCommerce Product Reviews widget (`WooFns::with_product_comments()` now
> delegates to it). It is deliberately orthogonal to whatever stands the post
> up, so a third widget rendering somebody's comments wraps its own
> `with_*()` in `CommentScope::around()` and needs nothing else.
> `Helper\PostCommentsFns` is the post family's side: both of its modes run
> `comments_template()` and only choose which file it includes.
>
> **W-38 added `Helper\AuthorFns`, the *user* half of the family.** Anything
> about a person rather than a post belongs there, and anything that needs an
> author's display name or archive link should call it rather than reading
> `$post->post_author` again — `PostMetaFns::author()` now delegates to
> `AuthorFns::name()`:
>
> | Method | Role |
> |---|---|
> | `SOURCES` / `resolve_user()` | Which user: the current post's author, the author an archive is about, or a chosen one |
> | `name()` / `display_name()` / `archive_url()` / `archive_link()` | The name, escaped or raw, and the link to their archive |
> | `avatar()` / `avatars_enabled()` | Core's `get_avatar()`, and whether the site allows one at all |
> | `bio()` | The profile's biographical info, through both of core's filters |
> | `post_count()` / `count_text()` | How many posts, counted **public-only** |
> | `field()` | One profile field, with the refusals that keep a password hash off the page |
> | `profile_url()` / `profile_links()` / `profile_link()` | A contact field as a link, whether it holds a URL or a handle |
>
> A third menu widget should need only its own chrome and its own block SCSS —
> and should be added to the executed test, not just to the roadmap.

- [x] **W-30 · Nav Menu**
  - Files: `app/Elementor/Widgets/NavMenu.php`,
    `app/Helper/MenuFns.php`,
    `app/Modules/NavMenuWalker.php`,
    `templates/elementor/nav-menu/default.php`,
    `src/sass/blocks/_nav-menu.scss`,
    `src/js/elementor-features/modules/nav-menu.js` — **renamed to `menu.js`
    by W-31**, which also moved most of this widget's controls and CSS into
    `MenuFieldsTrait` and `_menu-list.scss` —
    plus `features/new-widgets/test-nav-menu.php` (executable, wired into
    `dev.sh checks`; **renamed to `test-menu.php` by W-31**) and a new
    **`theme`** widget category.
  - A WordPress menu — the real one from Appearance → Menus — horizontal or
    vertical, with dropdown submenus, current-page styling, and a toggle that
    collapses it on narrow screens.
  - **It renders `wp_nav_menu()`; it does not reimplement a menu.** The pro
    plugin's Mega Menu builds items from a repeater, which is a different widget
    for a different job. This one shows the site's actual menu, so every
    menu-item plugin, every multilingual switcher and WordPress's own
    `current-menu-item` classes keep working inside it.
  - Things worth not rediscovering:
    - **A real bug the executed test caught, and the reason that test exists.**
      The walker built its button label as
      `sprintf( esc_attr__( 'Open submenu of %s' ), $title )` — which escapes
      the *format string*, a string with nothing in it to escape, and then drops
      the **raw** title into it. A menu item called `Tom's "Big" Shop` closed the
      `aria-label` attribute and everything after it became markup. `esc_attr()`
      belongs around the finished sentence, never around the format. Nothing
      static would have found this; it was found by rendering a hostile title
      through core's actual walker.
    - **Core's walker loads standalone**, on top of `plugin.php`,
      `functions.php`, `compat.php`, `utf8.php`, `formatting.php` and
      `kses.php` — so "this walker adds one button and changes nothing else" is
      a claim that can be *run* rather than argued. The test asserts the button
      lands after the `</a>` and inside the still-open `<li>`, that WordPress's
      item id and classes survive, and that all five filters core applies
      (`nav_menu_item_args`, `nav_menu_css_class`, `nav_menu_item_id`,
      `nav_menu_link_attributes`, `walker_nav_menu_start_el`) still fire *and*
      still take effect. Only the database- and translation-backed functions are
      stubbed; `blog_charset` is short-circuited with `pre_option_blog_charset`
      rather than by redefining `get_option()`, which `functions.php` has
      already loaded for real.
    - **The submenu arrow is a separate button, not a hijacked parent link.** A
      parent item is usually a real page, and making its link open a dropdown
      takes that page away from everyone not using a mouse. Hover-only is worse:
      unreachable by keyboard, unusable on touch. The disclosure pattern keeps
      both, and CSS `:hover` / `:focus-within` still opens submenus with no
      script at all.
    - **The breakpoint is not in this stylesheet, deliberately.** "Collapse into
      a toggle" is a *responsive* Elementor control whose `selectors_dictionary`
      sets `--rnm-list-display` and `--rnm-toggle-display` together, so Elementor
      generates the media queries from the site's own breakpoints. A hardcoded
      `@media (max-width: 767px)` would disagree with whatever the user
      configured under Site Settings → Layout. The check confirms the stylesheet
      contains no width media query of its own.
    - **The script reads the collapsed state back out of CSS rather than
      deciding it.** `getComputedStyle( toggle ).display !== 'none'` answers "is
      the toggle actually on screen?", and the answer becomes an `is-collapsed`
      class so the stylesheet can lay submenus out as an accordion instead of a
      flyout. Any other arrangement means a breakpoint in JS disagreeing with
      the one in CSS. It also closes a menu left open and then widened — the
      toggle that would close it has just disappeared.
    - **`fallback_cb` must not be left at WordPress's default.**
      `wp_nav_menu()`'s default is `wp_page_menu`, which on a site with no menu
      chosen quietly puts a list of *every published page* into somebody's
      header. It is set to `__return_empty_string`, and an empty result becomes
      an editor-only notice — which says which of the two problems it is, since
      "you have not picked a menu" and "this site has no menus yet" want
      different advice.
    - **Menus are stored by slug, not term id.** A layout exported from staging
      and imported to live comes back pointing at a different term id; the slug
      survives.
    - **Submenus are hidden with `visibility`, not `display`.** It allows the
      fade, and more importantly it takes the links out of the tab order while
      closed — the same reasoning the search form's expanding field uses.
    - **The submenu class is added through `nav_menu_submenu_css_class` and
      taken straight back out**, via `HookScope`, rather than by overriding
      `start_lvl()`. Overriding would mean copying six lines of core into this
      plugin, where they can drift; the filter cannot.
    - **Registering one control in an if/else is a duplicate id.** The menu
      picker was first written as "if there are menus, `add_control('menu', …)`,
      else `add_control('menu', …)` with a placeholder" — only one arm ever runs,
      but `check-controls.py` reads literal `add_control( 'id'` calls and
      reported the pair. It is right to: it cannot know the arms are exclusive,
      and neither can the next reader. Compute the arguments, register once.
    - The current-page style controls target WordPress's own
      `current-menu-item` / `current-menu-ancestor` / `current-menu-parent`, not
      classes of ours — checked to be present in the installed
      `nav-menu-template.php`.
    - `Escape` closes the innermost open submenu first and only then the whole
      menu, and moves focus back to the control that opened what it just closed.
  - `dev.sh render` gained nav markers — note that `nav menu 0` with
    `nav notice 1` means the site has no menu, which is the widget working. The
    demo page gained two configurations (horizontal hover; vertical arrow-only,
    forced collapsed so the toggle can be exercised without resizing).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the twentieth session running (`test.local` → 502), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **No menu has
    been rendered from the database, no dropdown opened and no toggle
    clicked.** What is unusual here is how much of that gap the executed test
    closes: the markup the walker produces, and every filter it preserves, are
    genuinely exercised. What is not is the CSS — flyout positioning, the
    collapsed panel and the accordion are unverified.
  - Static checks that passed: `php -l`; the control-id checker (which caught
    the duplicate id above); the grid-collapse check; the HookScope test (36/36,
    executed); the account-form tests (26/26 executed, 116/116 static),
    unchanged; **the new menu test (45/45, executed; 71/71 after W-31 extended it)**; both asset builds;
    the settings bundle with the new Theme Builder group confirmed present; and
    a 71-part consistency check — every class the style controls target
    confirmed emitted by this plugin *or* confirmed to be one core emits, the
    custom-property emitted/read/defaulted diff, every `data-rnm-*` and every
    state class the script uses confirmed present in markup and stylesheet, the
    stylesheet confirmed to contain no width media query of its own, the walker
    confirmed to override nothing but `start_el`, and the lucide `Menu` import
    confirmed to appear exactly once.
  - **Two bugs in my own checks, both found and fixed:** one counted import
    lines rather than bindings, and the first attempt parsed the wrong `import`
    statement entirely. A check that reports a problem in correct code is worth
    exactly as much as one that misses a real one.
- [x] **W-31 · Mobile Menu**
  - Files: `app/Elementor/Widgets/MobileMenu.php`,
    `templates/elementor/mobile-menu/default.php`,
    `src/sass/blocks/_mobile-menu.scss`.
  - **Plus the menu foundation this widget forced out of W-30** (second widget
    in the family → extract, per the guide):
    `app/Elementor/FieldsTraits/MenuFieldsTrait.php`,
    `src/sass/components/_menu-list.scss`,
    and `nav-menu.js` → `menu.js`, now serving both.
    **W-30 was refactored onto all of it** — the Nav Menu widget went from 802
    lines to 285, and its block SCSS from 287 to 106.
  - The same menu the Nav Menu shows, behind a hamburger, in a drawer that
    slides in from the left or right (or covers the screen), over an optional
    dimming scrim, with a heading, a close button and a page-scroll lock.
  - **Why a separate widget rather than a mode of the Nav Menu.** That widget's
    toggle opens an inline dropdown *below itself*, inside the header's own
    flow — right for a compact header, wrong for a long menu on a phone. This
    one covers the screen and locks the page behind it. They share everything
    about the menu and nothing about the chrome, which is exactly the line the
    trait and the component draw.
  - Its toggle is always visible, deliberately: a widget called Mobile Menu that
    needed a second widget to cover desktop would be a worse answer than
    Elementor's own per-device visibility, which every widget already has. The
    control panel says so rather than leaving it to be guessed.
  - Things worth not rediscovering:
    - **The extraction lost a control, and the diff caught it.** Cutting
      `submenu_section` by string index swallowed `submenu_open`, which sat
      between the two anchors — the "a refactor can silently kill a control"
      trap from W-06, in a new costume. Before/after set-diff of every
      registered id is what found it. **Do that diff on any extraction**, and
      note it cannot come from git when the file is still untracked: keep a copy
      of what you cut. (`submenu_open` then stayed with the Nav Menu on purpose:
      a drawer's submenus are always an accordion, so "open on hover" is a
      choice only the dropdown layout can offer.)
    - **The extraction also lost the toggle icon swap, and a *check* caught
      that.** The SCSS split cut at the "Vertical" heading, so `.rnm-icon-close`
      and its two `.is-open` rules stayed in the Nav Menu's partial — where the
      Mobile Menu could not see them, and its hamburger would never have turned
      into an ×. Nothing about the build complained. The consistency check
      asking "is the icon swap in the shared component?" is what reported it.
      Then moving it duplicated it, because the block being moved already
      contained those rules — caught by counting the rule in the *compiled* CSS
      rather than the source, since `.rnm-icon-close {` also matches the
      `&.is-open .rnm-icon-close {` line.
    - **A rule the component shares and one widget overrides must tie on
      specificity and lose on order.** `.raw-addons-menu-scope .rnm-toggle` sets
      `display: inline-flex`; the Nav Menu needs
      `display: var(--rnm-toggle-display)` so its responsive control can hide it.
      Both are (0,2,0), the component is `@use`d at the top of the block partial,
      so the widget's rule comes later in source order and wins. Verified in the
      compiled CSS, not assumed.
    - **The compiled CSS proves the extraction changed nothing.** Saving
      `nav-menu.css`, doing the split, rebuilding and diffing the rule set with
      the scope class substituted back came out identical — 33 rules, none lost,
      none added. That is a stronger guarantee than a visual check and it works
      with the site down, which is the whole reason the technique is in
      `RESUME.md`.
    - **The shared module names neither widget.** It works from
      `.raw-addons-menu-scope` and finds things to close by `[data-rnm-close]` —
      a data attribute rather than a class, so it never has to know that this
      widget's chrome is called `rmm-close` and `rmm-overlay`. Both prefixes
      stay meaningful: `rnm-` is the family's, `rmm-` is this drawer's.
    - **The scroll lock is a third, separate body class.** Cart owns
      `raw-addons-cart-locked`, search owns `raw-addons-search-locked`, menus own
      `raw-addons-menu-locked`. Each family derives "is any of mine still open?"
      for itself, and independent rules all setting `overflow: hidden` compose
      correctly; one shared class with three writers is the bug the side cart
      already fixed once.
    - **The drawer is `visibility: hidden` as well as translated off-screen.**
      The transform animates it; the visibility is what takes its links out of
      the tab order, so a keyboard user does not tab through an off-screen menu.
    - The flex chain from `.rmm-drawer` down to the list all needs
      `min-height: 0`, or the list refuses to shrink below its content height
      and the whole drawer scrolls instead of just the items — the same thing
      the side cart hit.
    - **`is-collapsed` works out for free here.** The shared component keys its
      hover-flyout rules on `:not(.is-collapsed)`, and the module puts that class
      on any widget whose toggle is visible. This widget's toggle is *always*
      visible, so its submenus are always an accordion with no special case.
  - `dev.sh render` gained drawer markers; the demo page gained two
    configurations (left drawer with scrim, heading and lock; right drawer with
    neither scrim nor lock, so the page behind should still scroll).
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the twenty-first session running (`test.local` → 502). **No drawer has
    been opened, no scrim clicked and no page locked.** The extraction makes
    this session's gap wider than usual: a working widget (W-30) was rewritten
    as well as a new one added, and only the CSS diff and the executed test
    stand behind that.
  - Static checks that passed: `php -l`; the control-id checker across both menu
    widgets; the grid-collapse check; the HookScope test (36/36, executed); the
    account-form tests (26/26 executed, 116/116 static), unchanged;
    **`test-menu.php` (71/71, executed)** — extended this session to drive
    `MenuFieldsTrait` through a recorder standing in for an Elementor widget and
    assert **every selector it emits is keyed on `.raw-addons-menu-scope`**,
    proven to fail by pointing one selector at a widget class and watching it
    report the stray; both asset builds; the settings bundle; the compiled-CSS
    rule diff above; and a 66-part consistency check covering the prefix split,
    the data-attribute contract, the three distinct lock classes and the ARIA
    wiring.
  - **A check bug worth the third mention:** the consistency check counted
    `data-rnm-close` three times where the template emits it twice — the third
    was in a comment explaining the attribute. That is now three separate
    sessions walking into the same trap. Any check asserting a *count* or an
    *absence* must strip comments in its first draft.
- [x] **W-32 · Site Logo** — widget class (pro has only a template)
  - Files: `app/Elementor/Widgets/SiteLogo.php`,
    `app/Helper/SiteLogoFns.php`,
    `templates/elementor/site-logo/default.php`,
    `src/sass/blocks/_site-logo.scss`,
    plus `features/new-widgets/test-site-logo.php` (executable, wired into
    `dev.sh checks`). No JS module — nothing about it is interactive.
  - The site's logo for a header or footer template: the Site Identity logo
    (or the Site Logo block's, on a block theme) or an image chosen in the
    widget; linked home, to a custom URL, or unlinked; an alt-text override;
    optionally the site title and tagline beside or below it; and a fallback
    to the site title when there is no logo. Styling covers alignment, width,
    max height, border, radius, opacity and CSS filters with a hover state,
    and the title/tagline typography.
  - **Not the first member of a family.** It is the first *site-identity*
    widget, not a second menu, so nothing was extracted. W-33+ (post title,
    content, meta…) are a different family again; the one thing they will
    plausibly share with this is the title-tag whitelist, and that is three
    lines.
  - Things worth not rediscovering:
    - **The pro plugin's template is dead code.**
      `raw-addons-pro/templates/elementor/site-logo/style-1.php` — the
      "template" this roadmap entry refers to — calls `raw_addons_site_logo()`,
      which is defined nowhere in either plugin, so rendering it fatals. It was
      not used as a starting point. Recorded under Known issues in `RESUME.md`.
    - **A site logo linked home is `get_custom_logo()`, unmodified.** That
      carries the `unlink-homepage-logo` theme support (core swaps the link for
      a `<span>` on the front page), `aria-current`, the alt fallback, and both
      filters dark-mode/retina/multilingual logo plugins hook. Any other link is
      rebuilt, because core has no filter on the URL — in core's shape
      (`a.custom-logo-link > img.custom-logo`, or core's own
      `span.custom-logo-link`) with core's image attributes, and with both
      `get_custom_logo_image_attributes` and `get_custom_logo` applied with
      core's arguments.
    - **The rebuild never takes core's decorative branch.** Core blanks the alt
      only for an unlinked logo on the home page *under theme support* — the
      "you are already home" case. A logo pointing somewhere else, or one the
      widget was told not to link, is not that case, so it keeps a real alt.
    - **The alt override goes through `HookScope`**, on
      `get_custom_logo_image_attributes`, so the default case stays a plain
      `get_custom_logo()` call; it is restored in a `finally` so a throwing
      filter cannot leave every later logo (the theme's own header included)
      renamed. It deliberately leaves core's decorative `alt=""` alone.
    - **Block themes need nothing.** `wp-includes/blocks/site-logo.php` filters
      `theme_mod_custom_logo` to read the Site Logo block's `site_logo` option,
      so `has_custom_logo()` already answers for them. The test loads that core
      file for real and proves it.
    - **A chosen image is not dressed as the Site Identity logo** —
      `rsl-image` / `rsl-logo-link`, not `custom-logo` — because those classes
      mean one specific thing to themes and plugins. It still gets core's
      logo treatment: `loading` off (a logo is above the fold) and the site
      name as alt when the attachment has none, since a linked image with no
      alt is a link with no name.
    - **The image-size control excludes "custom".** That path goes through
      Elementor's on-the-fly resize, which cannot take an alt override; a
      logo's on-screen size is the Width control's job, and a registered size's
      srcset keeps it sharp.
    - **The site title beside a linked logo is `aria-hidden` and
      `tabindex="-1"`.** It is a second link to the same place with the same
      name. It keeps its link for mouse users; both attributes are needed
      because a focusable element inside `aria-hidden` is its own failure.
      When the logo is missing or unlinked, the title is the only link and
      nothing is hidden. On the front page under `unlink-homepage-logo` the
      title is unlinked too, matching core's logo.
    - **`rel` is built from a list**, so `target="_blank"` (`noopener`) and
      `nofollow` combine into one attribute. Several older templates here emit
      two `rel` strings and the second silently wins.
    - `esc_url()` turns a `javascript:` URL into an empty string, which then
      renders an unlinked logo rather than a link that runs something.
    - The alignment control uses logical values (`start`/`end`,
      `flex-start`/`flex-end`) because Elementor's generated CSS never passes
      through the RTL build — which is why `site-logo-rtl.css` is byte-for-byte
      the size of `site-logo.css`: there was nothing to flip.
    - The default title tag is `p`, not `h1`: a header template repeats on every
      page, and a heading there puts the site name above every post title in
      the outline. The pro template's "h1 unless singular" trick is exactly
      what this avoids.
    - `get_bloginfo( …, 'display' )` is escaped again with `esc_html()`: the
      `bloginfo` display filters escape, but a plugin can unhook them, and
      `esc_html()` does not double-encode.
  - `dev.sh render` gained logo markers — `logo core 1` means a Site Identity
    logo is set, `logo core 0` with `logo title 1` is the fallback. The demo page
    gained three configurations: the default (core's function) with title and
    tagline; unlinked with the tagline below, centred and height-capped; and a
    custom external nofollow link with the title beside it — tab through that
    one: the focus should land once, not twice.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the twenty-second session running (`test.local` → 502). So `dev.sh
    render`, `dev.sh fixtures` and every browser check were impossible. **The
    widget has not been seen in the Elementor panel, in a preview, on a
    frontend page or on the settings screen.** What the executed test does not
    cover is everything visual: the flex layout, the max-height/width
    interaction, the hover transition, and the real Customizer logo on this
    site's active theme.
  - Static and executed checks that passed: `php -l`; the control-id checker
    (including the two `relation: or` conditions); the grid-collapse check; the
    HookScope test (36/36); the account-form tests (26/26 executed, 116/116
    static); the menu test (71/71) — all unchanged; both widget builds, with
    `site-logo.css` and `site-logo-rtl.css` on disk; the settings bundle, with
    `rawadd_module_site_logo` and its description confirmed present in the
    compiled `assets/js/settings.js` (webpack's one warning is the pre-existing
    250 KiB entrypoint size); the lucide `Image` binding confirmed already
    imported, so no import was added; `Group_Control_Css_Filter` confirmed in
    the installed Elementor 4.2.4; and **the new `test-site-logo.php` (68/68,
    executed)** — core's `get_custom_logo()` and `blocks/site-logo.php` loaded
    for real, the delegation proven verbatim, the rebuilt `<img>` proven
    byte-identical to core's in both rebuilt link modes, third-party filters on
    both hooks proven to take effect in all three, the hook table proven
    restored even when a filter throws, the template's fallback, escaping, tag
    whitelist and duplicate-link handling rendered as shipped, and static
    contracts (options vs whitelists, settings read vs controls registered,
    custom properties emitted/defaulted/consumed, classes targeted vs emitted)
    with comments stripped.
  - **The test was proven able to fail**, since it passed on its first run: six
    mutants in a scratchpad copy — delegation removed (3 failures), scope
    restore removed (5), the rebuilt `<img>` class changed (3), duplicate-link
    hiding off (2), a `section` option added to the tag control (1), and a
    custom property renamed in the widget (3). Every one was caught.
- [x] **W-33 · Post Title**
  - Files: `app/Elementor/Widgets/PostTitle.php`,
    `app/Helper/PostTitleFns.php`,
    `templates/elementor/post-title/default.php`,
    `src/sass/blocks/_post-title.scss`,
    plus `features/new-widgets/test-post-title.php` (executable, wired into
    `dev.sh checks`). No JS module. **Also added `app/Helper/LinkFns.php`**,
    extracted from the Site Logo (see below).
  - The title of the current post, page or loop item, or of a post chosen
    with the `raw-select2` picker (any searchable post type); as h1–h6, p, div
    or span (default h1); linked to nothing (default), the post, or a custom
    URL; logical alignment including justify. Style: typography, colour, link
    hover colour and transition speed, text stroke, text shadow.
  - **Why W-19–W-25 were skipped again:** CF7, WPForms, Gravity, Fluent, Ninja
    and Formidable are still not installed (see RESUME's "do not build a
    styler for a plugin that is not installed"), and W-25 needs Mailchimp's
    live API. They remain the first unchecked entries.
  - **Start of the dynamic family.** Its "which post" parts were extracted in
    W-34 into `PostFns` + `PostSourceTrait` + `_post-notice.scss` — see that
    entry. `PostTitleFns` now holds only `title_html()` and `link()`.
  - **`LinkFns` was extracted from `SiteLogoFns`**, because this is the second
    widget with "link to X / a custom URL / nothing":
    `LinkFns::none()`, `from_url_control()` and `attributes()` (the rel-list
    and duplicate-link handling). `SiteLogoFns::link_attributes()` is gone;
    the site-logo template and helper call `LinkFns::attributes()`. Proven
    neutral: `test-site-logo.php` output saved before, re-run after, `diff`
    byte-identical (68/68).
  - Things worth not rediscovering:
    - **"Current post" never guesses.** Loop → `get_post()`; singular →
      `get_queried_object()` (not the global, which a sidebar loop that forgot
      `wp_reset_postdata()` leaves elsewhere); Elementor edit mode → the
      global, as a fallback; anything else → null. The
      trap: on an archive, *outside* the loop, WordPress has already set
      `$post` to the first post of the list, so a header-template title that
      read the global would show an arbitrary post's title.
    - ~~The editor's ajax re-render relies on the edit-mode branch.~~
      **Corrected in W-34:** `Widgets_Manager::ajax_render_widget()` runs
      `query_posts( [ 'p' => <document> ] )` before rendering, so that render is
      already singular and resolves through the queried object. The edit-mode
      branch is only a fallback. Read in Elementor 4.2.4's
      `includes/managers/widgets.php`, not observed.
    - **The title is `get_the_title()`**, so `the_title` and core's
      Protected:/Private: prefixes apply, then `wp_kses( …, post )`, not
      `esc_html()` — titles may carry `<em>`/`<br>` and core prints them raw.
    - **A linked title drops the title's own `<a>`** (`unset( $allowed['a'] )`):
      nested anchors make browsers close the outer link early and split the
      title. Unlinked, the title's link is kept.
    - A manual post is shown when published, or when
      `current_user_can( 'read_post' )` — a stored id is otherwise a way to
      print a draft's title publicly.
    - A title that is only markup (`<br>`) renders nothing (plus an editor
      notice) rather than an empty heading.
    - No whitespace inside the heading element in the template, so an inline or
      justified title has no stray leading space.
    - **Class prefix is `rpti-`, not `rpt-`**: `rpt-` belongs to Product Tabs.
    - The "in a header or footer template the editor shows the template's own
      title" note in the control is reasoning (the preview is singular on the
      `elementor-raw_addons` post), not observed.
  - `dev.sh render` gained `post title` / `title link` / `title current`
    markers (the `title notice` one became the family's `post notice` in W-34). Under wp-cli there is no loop and no singular
    query, so the defaults are *meant* to render nothing; use
    `'{"post_source":"manual","post_id":"<id>"}'`. The demo page gained three
    configurations: current (the demo page's own title, h1); the Canvas Tote,
    h3, linked, centred; current with an external nofollow link, h2.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    (no DB socket, `test.local` → 502). `dev.sh fixtures`, `dev.sh render` and
    every browser check were impossible: **the widget has not been seen in the
    Elementor panel, a preview, a frontend page or the settings screen**, the
    `raw-select2` picker with `source_type => 'any'` has not been used, and the
    `lucide-heading` icon name is unverified (the lucide font is neither
    tracked nor built on disk).
  - Static and executed checks that passed: `php -l` on every file; the
    control-id checker on `PostTitle` and `SiteLogo` by name (0 problems);
    the grid-collapse check; HookScope 36/36; account forms 26/26 executed and
    116/116 static; menu 71/71; site logo 68/68 (byte-identical to before the
    extraction); widget build with `post-title.css` / `post-title-rtl.css` on
    disk; `npx wp-scripts build` with `rawadd_module_post_title` and its
    description confirmed in `assets/js/settings.js` (`Heading` was already
    imported, so no import was added); `composer dump-autoload`; and **the new
    `test-post-title.php` (43/43, executed)** — core's `post-template.php` and
    kses loaded for real, the four resolution branches, the draft check, the
    `the_title` filter and Protected: prefix, kses keeping `<em>` and dropping
    `<script>`, the nested-anchor strip, link modes, tag whitelist, and static
    contracts with comments stripped.
  - **The test was proven able to fail**: eight mutants in a scratchpad copy —
    archive falls back to the global (1 failure), global instead of the
    queried object (1), draft status check removed (1), `->post_title`
    instead of `get_the_title()` (3), nested-anchor strip removed (1), a
    `section` tag option added (1), a custom property renamed (3), `esc_html()`
    instead of kses (5). Every one was caught, each mutation confirmed applied
    by hash before running.
- [x] **W-34 · Post Content**
  - Files: `app/Elementor/Widgets/PostContent.php`,
    `app/Helper/PostContentFns.php`,
    `templates/elementor/post-content/default.php`,
    `src/sass/blocks/_post-content.scss`,
    plus `features/new-widgets/test-post-content.php` (executable, wired into
    `dev.sh checks`). No JS module.
  - **Family foundation, extracted here** (second post widget):
    `app/Helper/PostFns.php` (`SOURCES`, `resolve_post()`, `with_post()`,
    `is_edit_mode()`, `current_document_id()`, `editor_notice()`,
    `no_post_notice()`), `app/Elementor/FieldsTraits/PostSourceTrait.php`
    (`post_source_controls( $note )`: `post_source`, `post_source_note`,
    `post_id`) and `src/sass/components/_post-notice.scss`
    (`.raw-addons-post-notice`). Post Title was moved onto all three.
  - The content of the current post or loop item, or of a post chosen with the
    picker, rendered the way WordPress or Elementor would: page links for posts
    split with Page Break (switch, on by default) and logical alignment. Style
    sections: text (colour, typography, paragraph spacing), headings (colour,
    typography), and text links (colour, hover colour; button blocks excluded).
  - **Post Title extraction, proven neutral:**
    - `test-post-title.php` output is identical apart from one label
      (`PostTitleFns::SOURCES` → `PostFns::SOURCES`), 43/43.
    - The control-id set is identical: the same 13 ids. The first attempt
      compared two *empty* sets (a single-line grep that cannot see an id on
      the line after `add_control(`); it was redone with a multi-line regex
      against the W-33 source.
    - Compiled `post-title.css` differs only by the notice rule, renamed to
      `.raw-addons-post-notice` and moved to the top by the `@use`.
    - The render marker `title notice` became `post notice`.
  - Things worth not rediscovering:
    - **Two render paths.** An Elementor-built post goes through
      `Frontend::get_builder_content( $id, true )` with edit mode off, then
      restored. That is `get_builder_content_for_display()` minus its
      recursion guard, which only compares `get_the_ID()` to the target.
      That guard is wrong both ways: it blocks a header template showing the
      post the page is about, and it misses B-embeds-B rendered from page A.
      Every other post uses `the_content()`'s own recipe inside
      `PostFns::with_post()`: `get_the_content()`, the `the_content` filter,
      then `]]>` escaped. Shortcodes, blocks and Elementor's filter all read
      the global post.
    - **Recursion guard.** A static render stack seeded with the host
      document's id, cut back in a `finally`. The seed matters because
      Elementor switches the current document for each nested render. Without
      it, A → B → A renders A inside itself once.
    - **Self-reference** (the widget inside the post it would show, including
      `current` on its own page or template): nothing on the site; in the
      editor, a notice plus placeholder paragraphs, a heading, a list, a quote
      and a link, marked `is-placeholder`, so the style controls can be set.
    - **Password check first**, before both paths. Elementor's method returns
      `''` for a protected post, which would otherwise read as "no content".
    - `get_the_content()` is called **without** a post argument, after
      `setup_postdata()`, so the request's page number carries through. With a
      post argument core regenerates postdata, which is always page 1. The
      teaser/"more" behaviour is core's own: a manual embed that is not the
      queried post shows the teaser and a more link. Reasoned from core, not
      observed.
    - **Elementor's `the_content` filter is priority 9**, before `wpautop`'s
      10. A workaround re-adding the filters Elementor removes was written on
      the belief that it runs last, then deleted. Elementor's own restore
      already lands in time. Reasoned from source, not observed.
    - The wrapper carries `entry-content`, as core's Post Content block does;
      themes and block styles key alignments, galleries and embeds on it.
    - Link colour selectors exclude `.wp-element-button`, so a button block
      does not end up with link-coloured text on its own background.
    - **Class prefix is `rpco-`**: `rpc-` belongs to the Product Carousel and
      Compare.
  - Harness: `dev.sh render` gained `post content` / `content placeholder` /
    `page links` markers. `fixtures` now creates **RawTest Classic Post**, a
    block post with a text link, heading, list, quote, button block and a page
    break. The demo page gained two configurations: `current` (the demo page
    itself, i.e. the self-reference case: nothing on the site, placeholder in
    the editor) and the classic post, manual, with a link and heading colour.
  - **Runtime verification did not happen**: the Local site `test` was still
    stopped (no DB socket, `test.local` → 502). `dev.sh fixtures`,
    `dev.sh render` and every browser check were impossible. **Not verified:**
    - the widget in the Elementor panel, a preview, a frontend page or the
      settings screen;
    - the Elementor-built path against real Elementor (it ran only against a
      stub);
    - the real editor placeholder;
    - the `lucide-file-text` icon name (the font is not on disk).
  - Static and executed checks that passed:
    - `php -l`; control-id checker on `PostTitle`, `PostContent`, `SiteLogo`
      (0 problems); grid collapse.
    - HookScope 36/36; account forms 26/26 and 116/116; menu 71/71;
      site logo 68/68; post title 43/43.
    - Widget build, with `post-content.css` and its RTL copy on disk.
    - `npx wp-scripts build`, with `rawadd_module_post_content` and its
      description in `assets/js/settings.js` (`FileText` already imported).
    - `composer dump-autoload`.
    - **The new `test-post-content.php` (47/47, executed)**: core's
      `post-template.php` and kses loaded for real. It covers the_content
      recipe and filter context, global and postdata restore (including when a
      filter throws), page links, the empty and password cases, the Elementor
      path's CSS flag and edit-mode bracketing, and every recursion shape
      (host, B-in-B, A → B → A, a filter re-rendering, the stack emptying).
      Static contracts close it out.
  - **The test was proven able to fail**: ten mutants in a scratchpad copy,
    each confirmed applied by hash, all caught by an assertion with no crashes
    (failing assertions in brackets):
    - stack not cut back in the `finally` (11);
    - host seed removed (1);
    - stack membership check removed (2);
    - `wp_reset_postdata()` instead of restoring the loop post (1);
    - edit mode left on (1);
    - password check removed (2);
    - `]]>` not escaped (1);
    - no global post swap (9);
    - a custom property renamed (3);
    - page links removed (1).

    The host-seed mutant **passed** at first, because the Elementor stub did
    not model `switch_to_document()`. The stub was fixed and all ten re-run.
- [x] **W-35 · Post Excerpt**
  - Files: `app/Elementor/Widgets/PostExcerpt.php`,
    `app/Helper/PostExcerptFns.php`,
    `templates/elementor/post-excerpt/default.php`,
    `templates/elementor/post-excerpt/more-link.php`,
    `src/sass/blocks/_post-excerpt.scss`,
    plus `features/new-widgets/test-post-excerpt.php` (executable, wired into
    `dev.sh checks`). No JS module — nothing about it is interactive.
  - **Also moved into the family helper**: `PostTitleFns::link()` and its
    `LINK_MODES` became `PostFns::post_link()` / `PostFns::LINK_MODES`, because
    the Read More link is the second one in the family. `PostTitleFns` now
    holds only `title_html()`. Proven neutral the usual way — `test-post-title.php`
    output saved before and after, `diff` showing one changed line, the label
    naming the constant that moved; 43/43 either side.
  - The excerpt of the current post, page or loop item, or of a post chosen
    with the picker: a Length in words, an Ending used only when the text was
    actually shortened, logical alignment, and an optional Read More link to
    the post or a custom URL, on its own line or running on from the text.
    Style: excerpt colour, typography and paragraph spacing; Read More
    typography, colour, hover colour, transition and gap.
  - **Why W-19–W-25 are still skipped:** CF7, WPForms, Gravity, Fluent, Ninja
    and Formidable are still not in `wp-content/plugins/`, and W-25 still needs
    a Mailchimp key. Phase 2's own note says to carry on with Phase 3 until one
    of them is installed.
  - Things worth not rediscovering:
    - **WordPress has two excerpts and they are shortened in two different
      places.** With no manual excerpt, `wp_trim_excerpt()` builds one from the
      content and trims it at `excerpt_length` words ending with
      `excerpt_more` — both filters. With a manual excerpt it returns that
      string untouched and *never consults either filter*, so the obvious
      implementation of a Length control (filter `excerpt_length`) silently
      does nothing on exactly the posts whose author cared enough to write an
      excerpt. The helper branches on `has_excerpt()`: filters for the first
      case, `wp_trim_words()` afterwards for the second.
    - **Doing both is not the safe option.** Trimming a generated excerpt a
      second time also flattens it — `wp_trim_words()` runs `wp_strip_all_tags()`
      whether or not it trims — so anything a `get_the_excerpt` filter added
      after `wp_trim_excerpt()` is lost. That mutant *passed* the first version
      of the test, which is what the extra assertion is for.
    - **A protected post needs the guard even though core returns early.**
      `get_the_excerpt()` answers "There is no excerpt because this is a
      protected post." *before* applying its filters, so `wp_trim_excerpt()`
      never runs — but `has_excerpt()` is still true if the post has one, and
      the manual branch would then trim core's sentence to five words. That
      mutant also passed until a protected post *with* an excerpt was added to
      the fixtures. Both survivors came from fixtures that could not tell the
      two branches apart, not from missing assertions.
    - **This widget needs no recursion guard, unlike the Post Content — and the
      reason is Elementor's, not ours.** An auto excerpt runs the raw
      `post_content` through `the_content`, which Elementor would normally
      answer with the built page (this widget included). It does not:
      `Frontend` flags `get_the_excerpt` at priority 1 and unflags it at 20,
      `wp_trim_excerpt()` runs at 10 in between, and `apply_builder_in_content()`
      returns the raw content while that flag is up. The test asserts both
      halves of that against the installed `elementor/includes/frontend.php`, so
      if a future Elementor drops it the check fails rather than the site.
    - **The same flag is why an Elementor-built page usually has no excerpt at
      all** — its layout is in post meta and `post_content` is empty. That is
      the common editor case, so the "no excerpt" notice says to use the post
      editor's Excerpt box rather than just reporting emptiness.
    - **The ending is passed to `wp_trim_words()` verbatim, leading space and
      all.** Core's own default is `' [&hellip;]'` *with* the space; this
      widget's is `…` without one, because it reads better attached. A test
      expectation written from memory got this wrong and was corrected against
      the real output, not the other way round.
    - **Read More is placed by moving it, not by CSS alone.** "On its own line"
      renders the link as a sibling after `.rpex-text`; "running on from the
      text" renders it *inside*, after the last paragraph, which the stylesheet
      then makes `display: inline`. A sibling of a block cannot join the last
      line whatever its own `display` is. One partial, `require`d from the two
      places — `Fns::get_template()` would give it its own scope and forwarding
      the locals is the recursion trap the family already hit.
    - **The link is named with a visually hidden span, not an `aria-label`.**
      Every card in a loop says "Read More", so the post has to be in the
      accessible name — but an `aria-label` *replaces* the visible text, and
      voice control then has nothing to match when someone says "click Read
      More". `<span class="rpex-sr"> about {title}</span>` adds to it instead.
      The control panel says so, since it is invisible in the preview.
    - **Class prefix is `rpex-`**: `rpti-` is the Post Title's and `rpco-` the
      Post Content's.
    - `.rpex-more-block` / `.rpex-more-inline` are on the wrapper rather than
      the link, so the stylesheet can key the *paragraph's* display on them.
    - The gap in inline mode adds to the word space the template's newline
      already leaves; the stylesheet says so. Removing that newline would make
      Gap 0 glue the link to the last word.
  - `dev.sh render` gained `post excerpt` / `excerpt more` / `excerpt inline` /
    `excerpt sr` markers. As with the title and the content, `current` resolves
    nothing under wp-cli, so render with
    `'{"post_source":"manual","post_id":"<id>"}'`. `fixtures` gained a second
    post — **RawTest Excerpt Post**, which has a hand-written excerpt where
    RawTest Classic Post has only content, so the demo page shows both branches
    — and three configurations: generated at 20 words with an inline link,
    hand-written at 10 words with `[more]` and a block link, and the current
    post with no length at all.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the twenty-third session running (`test.local` → 502, no MySQL socket),
    so `dev.sh render`, `dev.sh fixtures` and every browser check were
    impossible. **The widget has not been seen in the Elementor panel, in a
    preview, on a frontend page or on the settings screen**, and the
    `lucide-text-quote` icon name is unverified (the icon font is neither
    tracked nor built on disk; the name does exist in the installed
    `lucide-react`). What the executed test does not cover is the CSS: the
    inline link sharing a line with the last paragraph is reasoned from the
    block-in-inline rules and from where the markup sits, not seen.
  - Static and executed checks that passed: `php -l` on every file; the
    control-id checker on `PostExcerpt`, `PostTitle` and `PostContent` (0
    problems); the grid-collapse check; HookScope 36/36; account forms 26/26
    executed and 116/116 static; menu 71/71; site logo 68/68; post title 43/43
    (unchanged by the extraction); post content 47/47; the widget build with
    `post-excerpt.css` and its RTL copy on disk; `npx wp-scripts build` with
    `rawadd_module_post_excerpt` and its description confirmed in
    `assets/js/settings.js` and no missing-export warning for the new
    `TextQuote` import; `composer dump-autoload`; and **the new
    `test-post-excerpt.php` (76/76, executed)** — core's `wp_trim_excerpt()`,
    `wp_trim_words()`, `wpautop()`, `get_the_excerpt()` and
    `post_password_required()` loaded for real, both length branches, a
    plugin's `excerpt_length` filter beaten at priority 15 and restored, the
    hook table and the global post proven intact including when a filter
    throws, the link's four modes and two positions, and static contracts with
    comments stripped — plus the two `default-filters.php` registrations and
    the two Elementor excerpt-flag lines the whole design rests on, checked
    against those files.
  - **The test was proven able to fail**: eighteen mutants in a scratchpad
    copy, each confirmed applied by hash (failing assertions in brackets) —
    manual trim removed (3), the scope filters removed (4), the scope never
    restored (4), `the_excerpt` not applied (4), `with_post()` dropped (2),
    trim on both branches (1), the password guard removed (2), the scope
    priority dropped to 10 (1), the empty guard removed (2), inline forced (4),
    the hidden span renamed (2), an `aria-label` added (2), the link text
    unescaped (1), the Read More fallback removed (1), a custom property
    renamed (3), an extra `more_position` option (1) and an extra
    `more_link_to` option (1). **Two passed on the first run** — trim-on-both
    and the password guard — and both were fixtures' fault, not assertions':
    see the two bullets above. `query.php` cannot be loaded beside this test,
    because it defines the very query conditionals and postdata functions the
    harness has to stand in for; `generate_postdata()` is stubbed on its own
    instead, which is all `get_the_content()` asks for.
- [x] **W-36 · Featured Image**
  - Files: `app/Elementor/Widgets/FeaturedImage.php`,
    `app/Helper/FeaturedImageFns.php`,
    `templates/elementor/featured-image/default.php`,
    `src/sass/blocks/_featured-image.scss`,
    plus `features/new-widgets/test-featured-image.php` (executable, wired into
    `dev.sh checks`). No JS module — the hover zoom is CSS.
  - Nothing was extracted: the post family's foundation (`PostFns`,
    `PostSourceTrait`, `_post-notice.scss`, `LinkFns`) already covered
    everything shared, and this widget's own helper adds only what an image
    needs.
  - The featured image of the current post, page or loop item, or of a post
    chosen with the picker: a registered image size, a fallback image for posts
    that have none, an optional caption (the attachment's own or one typed
    here), a link to nothing / the post / the image file / a custom URL, and
    logical alignment. Style: width, aspect ratio with object-fit and position,
    border, radius, shadow, and Normal/Hover tabs for opacity, CSS filters and
    a zoom, with a transition speed. Caption: colour, typography, alignment,
    gap.
  - **Why W-19–W-25 are still skipped:** no form plugin is in
    `wp-content/plugins/` yet and W-25 still needs a Mailchimp key. Phase 2's
    own note says to carry on with Phase 3 until one is installed.
  - Things worth not rediscovering:
    - **`get_the_post_thumbnail()` and `wp_get_attachment_image( get_post_thumbnail_id() )`
      are not the same call.** Core puts `wp-post-image` on the image with a
      `wp_get_attachment_image_attributes` filter that it *adds* on
      `begin_fetch_post_thumbnail_html` and *removes* on
      `end_fetch_post_thumbnail_html` (`_wp_post_thumbnail_class_filter_add` in
      `default-filters.php`, the body in `media.php`). Fetch the attachment
      directly and the class never appears — and every theme rule, lazy-loader
      and CDN plugin keyed on it silently stops matching. Delegating also
      carries `post_thumbnail_size`, `post_thumbnail_html` and core's
      in-the-loop cache priming. The test exercises the add/remove mechanism
      with a stand-in callback and checks against `media.php` and
      `default-filters.php` that core really is what hangs off it.
    - **Passing `class` in `$attr` replaces core's, it does not add to it.**
      `wp_get_attachment_image()` does `wp_parse_args( $attr, $default_attr )`,
      so a `class` of ours would delete `attachment-{size} size-{size}` — the
      classes themes size images with. The widget passes no attributes at all
      and styles `.rfi-frame img`, which reaches the fallback image too.
      (Note the interaction: core's own `wp-post-image` is appended with
      `.=`, so it survives either way — it is the *size* classes that are lost.)
    - **"Has this post an image?" is answered by the returned markup, never by
      `has_post_thumbnail()`.** `post_thumbnail_html` is where plugins supply a
      site-wide default image for posts that have none; that filter fires even
      when the thumbnail id is 0 (core passes it as 0 deliberately). A widget
      asking `has_post_thumbnail()` first would declare those posts empty and
      paint its own fallback over somebody else's. Asserted.
    - **The fallback image is not dressed as a post thumbnail.** It is built
      with `wp_get_attachment_image()` and gets no `wp-post-image`, because it
      is not one; the *frame* carries `is-fallback` instead, so the two states
      are still tellable apart in CSS without touching the image's attributes.
    - **The `<figure>` is only a figure when there is a caption**; otherwise the
      wrapper is a `<div>`. A figure with no figcaption is a grouping in the
      outline that says nothing. The tag comes from whether the caption came
      back empty, not from a setting, so there is nothing to whitelist — same
      for the frame's `a` / `span`.
    - **The frame owns the border, the radius and `overflow: hidden`; the image
      owns the zoom.** A radius on the image alone leaves a scaled image
      spilling past the corners. `line-height: 0` on the frame is what kills
      the inline gap under the `<img>` that the template's own whitespace would
      otherwise leave.
    - **Alignment is auto margins, not `text-align` or flex.** The figure is a
      block with a width of its own, so moving the *box* is the job;
      `margin-inline: var(--rfi-margin-start) var(--rfi-margin-end)` through a
      `selectors_dictionary` does it and follows the document direction.
      `featured-image-rtl.css` came out byte-identical to `featured-image.css`,
      which is the check that every directional property here is logical.
    - **`aspect-ratio: auto` is a real value**, so "Original" is the
      stylesheet's own default rather than a missing declaration — no
      `condition` needed on the property and no invalid-at-computed-value trap.
    - **Custom image dimensions are excluded from the size control**, for a
      stronger reason than W-32's: Elementor's on-the-fly resize means building
      the `<img>` here, and the markup would then never pass through
      `post_thumbnail_html`.
    - A `media` link needs the image, which `PostFns::post_link()` has not got —
      so `FeaturedImageFns::LINK_MODES` is the family's three plus `media`, and
      `FeaturedImageFns::link()` resolves that one and delegates the rest. The
      test asserts the difference is exactly `media`. There is no lightbox; the
      control says so rather than implying one.
    - `esc_url()` on the media URL is for the next caller, not this template —
      everything the template hands it has already been escaped. It is asserted
      directly against the method, because a template-level test cannot reach it
      and the mutant survived until it was.
    - The no-image notice changes wording when the theme has no
      `post-thumbnails` support: without it there is no Featured Image box in
      the post editor, so "set a featured image" is advice with nowhere to
      follow it.
    - **Class prefix is `rfi-`**: `rpti-`, `rpco-` and `rpex-` are the other
      three post widgets', and `rsl-` is the Site Logo's.
  - `dev.sh render` gained `featured image` / `fi post image` / `fi fallback` /
    `fi figure` / `fi caption` / `fi link` markers. `fi post image` counts
    core's `wp-post-image`, so `fi image 1` with `fi post image 0` means either
    the fallback rendered or the delegation was lost — the one marker worth
    watching. As with the rest of the family, `current` resolves nothing under
    wp-cli. `fixtures` now gives **RawTest Classic Post** a featured image (the
    first placeholder) and a caption on that attachment, leaves **RawTest
    Excerpt Post** without one so the fallback path is on the page, and adds
    three configurations: plain; cropped to 16:9, captioned, linked to the file
    and zoomed on hover at 60% width centred; and the fallback with a typed
    caption linked to the post.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the twenty-fourth session running (`test.local` → 502, no MySQL socket),
    so `dev.sh render`, `dev.sh fixtures` and every browser check were
    impossible. **The widget has not been seen in the Elementor panel, in a
    preview, on a frontend page or on the settings screen**, no real attachment
    has been through it, and the `lucide-image-plus` icon name is unverified
    (the icon font is neither tracked nor built on disk; the name does exist in
    the installed `lucide-react`). Unverified by anything: the visual result of
    the ratio crop, the clipped hover zoom and the CSS-filter hover tab.
  - Static and executed checks that passed: `php -l` on every file; the
    control-id checker on the two widgets changed in the tree (0 problems);
    the grid-collapse check; HookScope 36/36; account forms 26/26 executed and
    116/116 static; menu 71/71; site logo 68/68; post title 43/43; post content
    47/47; post excerpt 76/76; the widget build with `featured-image.css` and
    its RTL copy on disk and byte-identical; `npx wp-scripts build` with
    `rawadd_module_featured_image` and its description confirmed in
    `assets/js/settings.js` and no missing-export warning for the new
    `ImagePlus` import; `composer dump-autoload`; and **the new
    `test-featured-image.php` (66/66, executed)** — core's real
    `get_the_post_thumbnail()` and `get_post_thumbnail_id()` loaded from
    `post-thumbnail-template.php`, both fetch actions asserted to fire with
    core's arguments, a filter hung off them proven to reach the image, the
    three filters, the fallback and its four shapes, the `post_thumbnail_html`
    default beating the fallback, the caption through kses, the four link modes,
    the globals proven restored, and static contracts with comments stripped —
    plus the four lines of `media.php` / `default-filters.php` the whole
    delegation argument rests on.
  - **The test was proven able to fail**: eighteen mutants in a scratchpad copy,
    each confirmed applied by hash (failing assertions in brackets) — the
    attachment fetched directly instead of delegating (8), a `class` passed to
    the thumbnail (4), `has_post_thumbnail()` asked first (3), `with_post()`
    dropped (3), the media link pointing at the rendered size rather than the
    full file (2), `esc_html()` instead of kses on the caption (1), one notice
    wording for both theme cases (1), `esc_url()` dropped from the media link
    (1), always a `<figure>` (2), always an `<a>` (3), the `is-fallback` class
    removed (1), the empty guard removed (5), the fallback used even when
    switched off (1), the caption switch ignored (4), a custom property renamed
    (3), an extra ratio option (1) and an extra link mode (1). **One passed on
    the first run** — the `esc_url()` on the media URL, which this template can
    never reach because it escapes earlier; the assertion added for it calls the
    method directly.
- [x] **W-37 · Post Meta**
  - Files: `app/Elementor/Widgets/PostMeta.php`, `app/Helper/PostMetaFns.php`,
    `templates/elementor/post-meta/default.php`,
    `src/sass/blocks/_post-meta.scss`, plus
    `features/new-widgets/test-post-meta.php` (executable, wired into
    `dev.sh checks`). No JS module — nothing about it is interactive.
  - Nothing was extracted: the post family's foundation (`PostFns`,
    `PostSourceTrait`, `_post-notice.scss`, `LinkFns`) already covered
    everything shared. What this widget *adds* is a helper three later widgets
    should reuse — see the Post foundation box above.
  - The byline of the current post, page or loop item, or of a post chosen
    with the picker: a repeater of items, each one an Author, Date, Last
    Updated, Time, Comments, Terms or Custom Field, with its own icon, prefix
    and Link switch. Dates take the site's setting, a custom PHP format, or a
    relative "2 hours ago". Layout is one line or stacked (responsive), with
    logical alignment and a separator between items. Style: item gap, colour,
    typography, prefix colour, link colour and hover; icon colour, size and
    inner gap; separator colour and size.
  - **Why W-19–W-25 are still skipped:** no form plugin is in
    `wp-content/plugins/` yet and W-25 still needs a Mailchimp key. Phase 2's
    own note says to carry on with Phase 3 until one is installed.
  - Things worth not rediscovering:
    - **Two of core's meta functions answer about the global post, not the one
      you name.** `get_the_author()` returns `$authordata`, which only
      `setup_postdata()` sets — in a sidebar or a header template it is the
      previous loop's author. The author is read off `$post->post_author`
      through `get_the_author_meta( 'display_name', $id )`, which is the
      overload that skips the global entirely.
    - **`get_comments_number_text()` grew a `$post` parameter in WordPress
      5.4, and it is still the *fourth and optional* one.** The obvious call —
      no arguments — is not an error, it just counts whatever the global
      happens to be. (A first draft of this widget's test asserted the
      function "still takes no post"; core had moved on, and the assertion was
      corrected against `comment-template.php` rather than the other way
      round.) The count is passed the post **and** taken inside
      `PostFns::with_post()`, for two different reasons: the argument is what
      counts correctly, and the scope is because the `comments_number` filter
      fires inside and theme callbacks read `get_the_ID()` rather than the
      number they were handed. A mutant that passed the post but dropped the
      scope is caught by that second half.
    - **`get_the_terms()` answers `false` for "none" but a `WP_Error` for a
      taxonomy that is not registered for this post type** — which is the
      normal state of a taxonomy chosen here after its plugin is switched off.
      Guarding with `false === $terms` instead of `! is_array( $terms )`
      produces *identical output*, because `foreach` over a `WP_Error` walks
      its `$code` property and `$term->name` on a string is null. The only
      visible difference is a PHP warning, so the test asserts on warnings —
      that mutant survived until it did.
    - **A `terms` item links each term, so its resolver must return a link
      that goes nowhere.** Wrapping the value in another `<a>` nests anchors,
      and the parser closes the first one early: the terms stop being links at
      all. `PostMetaFns::terms()` therefore ignores its own `$link` when it
      builds the returned link.
    - **The date link is always the *published* day archive, even on a Last
      Updated item.** Day archives are indexed by publication date, so a
      modified date linking to its own day lands on an archive the post is not
      in. The fixture that proves this needs a post published in one month and
      edited in another — with both on the same day the mutant passes.
    - **`human_time_diff()` only reports distance, never direction**, so "ago"
      on a scheduled post is simply wrong. `human()` compares against `time()`
      and says "in 3 days" for anything not yet published. Its wording is also
      core's, not a guess: "10 **minutes** ago", not "10 mins" — an expectation
      written from memory got that wrong and was corrected against the real
      output.
    - **`the_date()` is not `get_the_date()`.** The printing version has a
      static guard that prints nothing the second time it is called for the
      same day, so a loop of posts published together would show the date once.
      Asserted statically.
    - **A custom field is refused when `is_protected_meta()` says so**, which
      is core's own "not for display" marker — the leading underscore plus
      whatever a plugin has registered as hidden. Without it, typing
      `_edit_lock`, an ACF reference or a licence key into the Field Key box
      prints it on a public page. Arrays are refused too, or the page says
      "Array".
    - **Items are resolved before anything is printed.** An item with nothing
      to say — a post in no categories, an unset field — disappears with its
      icon, its prefix *and* the separator that would have preceded it.
      Deciding that while printing is what leaves a bullet hanging at the start
      of the line.
    - **The separator is markup, not a CSS `content:` string.** The text comes
      from a control, and a quote mark in it would close the CSS string and
      leak into the rule. Its `display` is still the stylesheet's, which is
      what lets a responsive Layout drop the separators only on the
      breakpoints where the items stack.
    - **One responsive control writes three custom properties.** No rule can
      read the *value* of `--rpme-direction`, so the Layout dictionary also
      sets `--rpme-separator-display` (the separator has to go when items
      stack) and `--rpme-cross` — because Alignment means `justify-content` on
      one line but `align-items` when stacked. `--rpme-cross: var(--rpme-align)`
      in a dictionary value is legal and resolves lazily; on one line it stays
      `center`, which is what keeps a large icon from pushing its neighbours'
      text off the baseline.
    - **Class prefix is `rpme-`**: `rpti-`, `rpco-`, `rpex-` and `rfi-` are the
      rest of the family's, and `rsl-` is the Site Logo's.
    - The taxonomy control's options are read from
      `get_taxonomies( [ 'public' => true ] )` at control-registration time,
      which only happens in the editor — where every plugin that registers one
      is loaded.
  - `dev.sh render` gained `post meta` / `meta items` / `meta seps` /
    `meta links` / `meta terms` markers. `meta items` counts the items that
    survived resolving, so it is lower than the number configured whenever one
    had nothing to say, and `meta seps` should always be one less than
    `meta items` (or 0). As with the rest of the family, `current` resolves
    nothing under wp-cli. `fixtures` gives **RawTest Classic Post** a category,
    two tags and both a public and a protected custom field, and adds three
    configurations: the default linked byline; a stacked, centred one with
    icons, a relative date and a custom modified format; and one on the excerpt
    post whose first two configured items are empty, which is where a dangling
    separator would show.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the twenty-fifth session running (`test.local` → 502, no MySQL socket),
    so `dev.sh render`, `dev.sh fixtures` and every browser check were
    impossible. **The widget has not been seen in the Elementor panel, in a
    preview, on a frontend page or on the settings screen**, no real taxonomy,
    comment or user has been through it, and the `lucide-info` icon name is
    unverified (the icon font is neither tracked nor built on disk; `Info` does
    exist in the installed `lucide-react`, and is already imported by the
    settings screen). Unverified by anything: the stacked layout, the
    responsive breakpoint behaviour, and whether the repeater's `title_field`
    reads well in the panel.
  - Static and executed checks that passed: `php -l` on every file; the
    control-id checker on the three widgets changed in the tree (0 problems);
    the grid-collapse check; HookScope 36/36; account forms 26/26 executed and
    116/116 static; menu 71/71; site logo 68/68; post title 43/43; post content
    47/47; post excerpt 76/76; featured image 66/66; the widget build with
    `post-meta.css` and its RTL copy on disk and byte-identical; `npx
    wp-scripts build` with `rawadd_module_post_meta` and its description
    confirmed in `assets/js/settings.js` and no new missing-export warning;
    `composer dump-autoload`; and **the new `test-post-meta.php` (100/100,
    executed)** — core's real `get_the_date()`, `get_the_modified_date()`,
    `get_the_time()`, `get_post_timestamp()`, `human_time_diff()`,
    `get_the_author_meta()`, `get_author_posts_url()`,
    `get_comments_number_text()` and `is_protected_meta()` loaded from
    `general-template.php`, `author-template.php`, `comment-template.php` and
    `meta.php`, a stale global deliberately pointed at another post and another
    user for the author and the comment count, both date branches and the
    future case, the day-archive link, the four term cases, the protected and
    array meta cases, the separator and empty-item rules, the globals and the
    hook table proven intact, and static contracts with comments stripped —
    plus the six lines of `comment-template.php`, `author-template.php` and
    `meta.php` the whole design rests on.
  - **The test was proven able to fail**: twenty-seven mutants in a scratchpad
    copy, each confirmed applied by hash (failing assertions in brackets) — the
    author read from the global (3), the comment count neither scoped nor
    passed the post (3), passed the post but not scoped (2), the comment text
    escaped with `esc_html()` instead of kses (1), empty items not dropped (3),
    the modified date linked to its own day (3), "ago" on a future post (1),
    the modified item reading the published timestamp (1), the `WP_Error`
    guard weakened to `false ===` (2), the terms wrapped in a link (2), term
    names unescaped (3), `get_term_link()`'s error unguarded (1), protected
    meta keys allowed through (3), array values printed (1), a custom value
    unescaped (1), `time` made linkable (1), a separator in front of the first
    item (2), the separator exposed to screen readers (1), the separator
    unescaped (1), the icon rendered when none was chosen (1), the no-items
    notice dropped (2), an extra item type (1), the Link switch offered for a
    custom field (1), the stacked layout forgetting to hide the separator (1),
    a custom property renamed on one side only (3), and an SCSS default removed
    (2). **Three passed on the first run**, two of them the fixtures' fault and
    fixed above (the same-day modified date, and a "broken" taxonomy that
    returned `false` rather than the `WP_Error` it was supposed to model). The
    third — swapping the `TYPES` allowlist for an emptiness check — is
    **equivalent**, not a gap: `resolve()`'s `switch` has no arm for an unknown
    type and returns nothing, which the empty-item guard then drops. The
    allowlist stays as the first of two defences.
- [x] **W-38 · Author Box**
  - Files: `app/Elementor/Widgets/AuthorBox.php`,
    `app/Helper/AuthorFns.php` (new — the family's *user* half),
    `templates/elementor/author-box/default.php`,
    `src/sass/blocks/_author-box.scss`,
    `features/new-widgets/test-author-box.php` (executable, wired into
    `dev.sh checks`), plus render markers and three demo configurations in
    `fixtures.php`. No JS module — nothing here is interactive.
  - Plus, to the shared foundation: **`PostMetaFns::author()` now delegates to
    `AuthorFns::name()`**. The Author Box was the second widget to need "this
    user's display name, optionally linked to their archive", and the post-meta
    test's 100 lines of output came out **byte-identical** after the move.
  - Who wrote this: avatar, name, biographical info, post count, website and a
    repeater of profile links — from the author of the current post, from the
    author an archive is about, or from a chosen user. Avatar beside the text
    at either end or above it, everything switchable, ten style sections.
  - Things worth not rediscovering:
    - **`get_the_author_meta()` will hand over the password hash.** It maps
      `pass`, `email`, `login`, `activation_key` and `status` onto the `user_*`
      columns of the user row, so a widget with a free-text "field key" control
      is one typo away from printing `user_pass`, or a live
      `user_activation_key`, on a public page. `AuthorFns::field()` refuses
      `FORBIDDEN_FIELDS` (both spellings of each), anything
      `is_protected_meta( $key, 'user' )` calls hidden, and anything that is
      not a scalar. This is the single most important line in the widget and
      the reason the free-text key needed a guard at all rather than a select.
    - **`count_user_posts()` counts private posts by default.** `$public_only`
      defaults to `false`, and `get_posts_by_author_sql()` then adds
      `post_status = 'private'` for anyone who can read them — so the same page
      says "12 Posts" to an editor and "9 Posts" to a visitor, and whichever of
      them warms the page cache decides what everybody else sees. The widget
      passes `true`.
    - **`wp_get_user_contact_methods()` returns an empty array on current
      WordPress.** Core registers *no* contact methods any more; the whole list
      comes from the `user_contactmethods` filter, which Yoast, Jetpack and
      themes add to. A select built from it would be empty on a plain site, so
      the profile-links repeater takes a free-text key and the section's
      description *names* whatever the site has registered. (This is also why
      the field guard above is load-bearing.)
    - **A contact field holds one of two things and there is no telling which.**
      Some plugins store `https://example.com/ada`, others store `ada` or
      `@ada`. A value that already has a scheme is used as it is; anything else
      needs the row's own URL pattern, and without one the row is **dropped**
      rather than linked to nowhere. `str_replace( '%s', … )`, never
      `sprintf()` — a handle may legitimately contain a `%`, which would throw
      on PHP 8. Same reasoning for the post-count wording control.
    - **The avatar is `get_avatar()`, and it returns `false`.** Not an empty
      string — `false`, whenever Settings → Discussion has avatars switched
      off. The widget does **not** pass `force_display` to override that (it is
      a site-wide privacy decision), so the empty result becomes an editor
      notice that names the setting. `pre_get_avatar` / `get_avatar` are how
      local-avatar plugins work, which is why nothing here builds a Gravatar
      URL.
    - **`get_avatar()`'s `class` argument is *merged* into core's own classes**
      — `avatar avatar-{size} photo` survive — which is the **opposite** of
      `wp_get_attachment_image()`'s `$attr`, where passing `class` deletes
      core's. Two core image functions, two opposite conventions; check which
      one you are in.
    - **Three elements can link to one author archive**, and three tab stops to
      the same place with the same name is two too many. The avatar, the name
      and the count each resolve *before* any of them is printed, and only the
      first named one stays in the tab order; the rest keep the anchor and take
      `aria-hidden` + `tabindex="-1"`. The knot is the avatar's `alt`: empty
      while the name is beside it (or a screen reader says the name twice), but
      a *linked* avatar with `alt=""` and nothing named after it is a link with
      no accessible name — worse than the repetition. So the alt carries the
      name in exactly that case, and the duplicate marking follows from whether
      the alt is empty.
    - **A dead argument the mutation pass found.** The name link was passing
      `$duplicate` too, and the mutant that deleted it *survived*: the avatar
      only claims the accessible name when no name link follows, so
      `$rab_archive_named` can never be true at the name link. The argument was
      removed and the invariant written next to it, rather than a fixture
      invented to justify keeping it.
    - **`rel="me"` belongs on profile links, not on the archive link.** It
      claims the thing at the other end is the same person *somewhere else*; an
      archive on this very site is not somewhere else. That is why
      `archive_link()` exists beside `profile_link()` — and why the archive
      link never opens in a new tab.
    - **The post count counts the post type the box is under.** An author box
      below a `product` counts that author's products; for an archive or a
      chosen user there is no post to ask and WordPress's own author archive
      lists posts, so `post` is the answer there.
    - **There is deliberately no "author of a chosen post" source.** Picking a
      post to get at its author is a longer way of picking the author, which
      the "Choose a User" source already does — which is why this widget does
      *not* use `PostSourceTrait`, the only Phase 3 post widget that does not.
    - **This is the first use of the select2 `user` source in this plugin.**
      `Ajax\ElementorAjax` has had a `case 'user':` in both of its handlers all
      along but nothing was pointed at it. It reads correctly, and the search
      handler is fine; note that the *titles* handler labels each user
      `display_name . '-' . ID`, which will look odd in the control. **It has
      not been opened in a browser** — a session with a running site should
      check that control first.
    - `AuthorFns::bio()` applies **both** of core's filters, in core's order:
      `get_the_author_description` (retrieval) and `the_author_description`
      (display, which is what `the_author_meta()` applies). Then `wp_kses_post()`
      — the field legitimately carries limited markup, since WordPress runs it
      through `wp_filter_kses` on save — and then `wpautop()`, because the
      profile field is a plain textarea and a three-paragraph bio would
      otherwise render as one run-on line.
    - The compiled `author-box-rtl.css` is **byte-identical** to
      `author-box.css`, which is the proof that every alignment in the layout is
      logical (`start`/`end`, `flex-start`/`flex-end`) rather than physical.
  - `dev.sh render` gained author-box markers; `dev.sh fixtures` now fills the
    demo author's profile in (bio, website, two contact keys and one protected
    one) — without that the widget would have had a name and nothing else to
    show — and the demo page gained three configurations: the default box, an
    everything-on centred one with both kinds of profile link plus two rows
    that must disappear, and a no-name box whose avatar link has to pick the
    accessible name up.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the sixteenth session running (no MySQL socket), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **No avatar has
    been fetched, no real profile read, and the new select2 `user` control has
    never been opened.**
  - Static checks that passed: `php -l`; the control-id checker; the
    grid-collapse check; every other executed test unchanged (including the
    post-meta test **byte-identical** across the `author()` extraction); both
    asset builds; the settings bundle (`npx wp-scripts build`, with
    `rawadd_module_author_box` confirmed in the output); and the new
    **152-assertion executed test** — core's real `get_avatar()` from
    `pluggable.php`, which turns out to load standalone given four stubs, core's
    real `get_the_author_meta()`, `wp_kses_post()`, `wpautop()`,
    `wp_parse_url()` and `is_protected_meta()`, a stale global `$authordata`
    deliberately pointed at another user, every refused field asserted against a
    fixture that really holds a hash and a live activation key, the four-way
    duplicate-link interaction, the globals and the hook table proven intact,
    and static contracts with comments stripped — plus twelve lines of
    `author-template.php`, `pluggable.php`, `user.php` and `post.php` the whole
    design rests on.
  - **The test was proven able to fail**: thirty mutants in a scratchpad copy,
    each confirmed applied, **29 killed**. The survivor —
    `get_userdata()`'s return checked with `$user ?` instead of
    `instanceof \WP_User` — is **equivalent**, not a gap: core's
    `get_userdata()` returns `WP_User|false` and nothing filters it, so no input
    can tell the two apart. The `instanceof` stays as the declared return
    type's guarantee. Two earlier survivors were real and were fixed: a missing
    `esc_url()` case on the URL-pattern branch (now asserted) and the dead
    `$duplicate` argument above (now deleted).
- [x] **W-39 · Post Comments**
  - Files: `app/Elementor/Widgets/PostComments.php`,
    `app/Helper/PostCommentsFns.php`,
    `app/Helper/CommentScope.php` (new — shared with the Woo reviews widget),
    `templates/elementor/post-comments/default.php` (the widget template) **and
    `templates/elementor/post-comments/comments.php`** (the one core
    `require`s),
    `src/sass/blocks/_post-comments.scss`,
    `features/new-widgets/test-post-comments.php` (executable, wired into
    `dev.sh checks`), plus render markers, comment fixtures and three demo
    configurations. No JS module — core's `comment-reply` is the only script,
    and the template enqueues it.
  - Plus, to the shared foundation: **`WooFns::with_product_comments()` now
    delegates to `CommentScope::around()`.** W-16 wrote that restore for the
    Product Reviews widget; this is the second widget to need it, so the part
    that is really about `comments_template()` moved out and the part that is
    about WooCommerce stayed.
  - The comment thread and the reply form for a post: the theme's own comment
    template, or this widget's layout with ten style sections over it.
  - **The design in one line: both modes run `comments_template()`, and the
    mode only decides which file it includes.** That is the entry worth
    reading before touching any of this:
    - **`wp_list_comments()` returns early when `$wp_query->comments` is
      empty**, and the only thing in WordPress that fills it is
      `comments_template()` — which also applies `comments_array`, works out
      `max_num_comment_pages`, honours the threading / page-comments /
      comment-order settings, includes the visitor's own unapproved comment and
      sets `cpage`. Fetching comments here and handing them over instead skips
      every one of those, pagination first. "Just call `wp_list_comments()`"
      looks simpler and is wrong.
    - So `default` points the `comments_template` filter at this plugin's own
      file through `HookScope`, for the length of one call — which is exactly
      how `WC_Template_Loader::comments_template_loader` swaps in WooCommerce's
      review template. `theme` adds nothing, so Jetpack Comments, wpDiscuz and
      the theme keep working; that is what that mode is *for*.
    - Core `require`s the file, so nothing can be passed to it. The settings
      are parked on a static (`PostCommentsFns::$args`) and cleared in a
      `finally`, the same channel WooCommerce uses.
  - Things worth not rediscovering:
    - **`comments_template()` writes six things and puts none of them back**:
      `$wp_query->comments`, `comment_count`, `max_num_comment_pages` and
      `comments_by_type`, the global `$overridden_cpage`, and the `cpage` query
      var. On a page that has comments of its own, leaving that in place hands
      the page's own comment section somebody else's comments. `CommentScope`
      is the undo, and the executed test **parses core's function body** and
      diffs every `$wp_query->… =` and every assigned global against the
      scope's list — so a WordPress release adding a seventh fails the check
      rather than corrupting pages quietly.
    - **It also returns immediately unless `is_single() || is_page() ||
      $withcomments`.** The global is WordPress's own escape hatch and the only
      reason it exists; without it the widget renders nothing in a template
      part or an archive header.
    - **`wp_list_comments()` picks its markup from the theme.** `format`
      defaults to `current_theme_supports( 'html5', 'comment-list' ) ? 'html5'
      : 'xhtml'`, and the two emit *different class names* —
      `<article class="comment-body">` with `.comment-metadata`, against
      `<div class="comment-body">` with `.comment-meta.commentmetadata`. Every
      style control in this widget targets one set, so the bundled template
      pins `html5`. The test's fixture theme deliberately supports neither, so
      an unpinned format would produce the xhtml markup and the assertion
      fails. **This is the single most likely thing to have shipped broken.**
    - **Core does not check the post password before showing comments.** The
      *theme's* `comments.php` is what usually does (`if (
      post_password_required() ) return;`), so a widget that renders its own
      template and skips the check publishes the replies to a post nobody is
      allowed to read. `PostCommentsFns::render()` checks before
      `comments_template()` is reached at all.
    - **`comment_form()` prints nothing when comments are closed** — it fires
      `comment_form_comments_closed` and returns — so the "Comments are closed"
      line is the widget's to add. It is shown only when there *are* comments;
      a post that never took one has not closed anything.
    - **`paginate_comments_links()` returns immediately unless `is_singular()`**
      — it asks the *main* query, not the post the widget stood up. In a
      template part on an archive the links are silently nothing. The template
      has no `is_singular()` guard of its own: the mutation pass proved one
      could not fail, because the empty-result check already keeps a bare
      `<nav>` off the page. The behaviour is still surprising enough to be
      worth the comment that is there.
    - **Only three arguments are passed to `comment_form()`** (`title_reply`,
      `label_submit`, `class_submit`), and `array_filter`ed so an empty control
      leaves core's own wording. Everything else stays core's, which is what
      keeps `comment_form_defaults`, `comment_form_default_fields` and the
      captcha or consent plugins hooked to them working. A widget that
      rebuilt the fields would break all of them.
    - **`comment-reply` is enqueued from the template, not
      `get_script_depends()`** — that is per widget *type* and cannot know
      whether this instance has threading on and comments open. Same reasoning
      as the quick-view script.
    - **The wrapper carries `id="comments"`** because that is the anchor core's
      own `get_comments_link()` builds and the Post Meta widget's comment item
      points at. Two comment blocks on one page share the id, exactly as two
      theme comment sections would — and core's own `#respond` has the same
      property.
    - **`HookScope::value()`'s default priority of 20 is load bearing**, and
      the first version of the test could not tell: a plugin hooked at 10 loses
      to a filter added at 10 *later*, which ours always is. The assertion that
      matters uses a plugin at priority **15**.
    - Every local in the bundled template is prefixed `rpcm_` because
      `comments_template()`'s own locals — `$comments`, `$comment_author`,
      `$req` — are in scope and themes expect them intact.
    - The class prefix is `rpcm-`; `rpc-` already belongs to Product Compare.
      Almost every *style* selector, though, targets a class this plugin did
      not invent (`comment-body`, `comment-metadata`, `comment-content`,
      `reply`, `children`, `comment-form`, `comment-reply-title`), which is the
      point of rendering core's markup.
    - The compiled `post-comments-rtl.css` is **byte-identical** to
      `post-comments.css` — the reply indent is `padding-inline-start`.
  - `dev.sh render` gained post-comment markers; `dev.sh fixtures` now **adds
    three comments to `RawTest Classic Post`** (one of them a threaded reply,
    without which the indent control has nothing to act on) and **closes
    comments on the excerpt post** with one comment already there, so the
    closed case is on screen. The demo page gained three configurations: the
    default box, the closed post with a custom heading and no avatars, and the
    same post through the theme's template.
  - **Runtime verification did not happen** — the Local site `test` was stopped
    for the seventeenth session running (no MySQL socket), so `dev.sh render`,
    `dev.sh fixtures` and every browser check were impossible. **No real
    comment has been rendered, no reply link clicked and no form submitted**,
    and the `theme` mode has never met an actual theme's `comments.php`.
  - Static checks that passed: `php -l`; the control-id checker across both
    changed widgets; the grid-collapse check; every other executed test
    unchanged; both asset builds; the settings bundle (with
    `rawadd_module_post_comments` confirmed in the output); and the new
    **112-assertion executed test**, which runs **core's own
    `comments_template()`, `wp_list_comments()`, `Walker_Comment` and
    `comment_form()`** — `class-walker-comment.php` and `comment-template.php`
    load standalone, and only the database layer (`WP_Comment_Query`,
    `get_post()`, `get_option()` through `pre_option`) is stubbed. It renders a
    real threaded list, a real reply form, a fake theme's template for the
    other mode, and asserts the whole comment state is byte-identical before
    and after — plus eleven lines of `comment-template.php` and
    `link-template.php` the design rests on.
  - **The test was proven able to fail**: thirty-three mutants in a scratchpad
    copy, each confirmed applied, **33 killed, none surviving**. Four survived
    the first pass and every one was worth the trip: the priority-20 filter
    (the assertion was too weak — fixed with a plugin at priority 15), the
    closed-notice count guard (no fixture had "closed and empty" reaching the
    helper — added), the `is_singular()` pagination guard (**genuinely
    redundant — deleted**), and one mutant that turned out to have edited only
    a comment, which is a broken harness rather than a result.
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