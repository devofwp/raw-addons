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

`/test-next` (`.claude/commands/test-next.md`) is the visual pass: it takes the next
unchecked widget in [`VISUAL-TEST.md`](./VISUAL-TEST.md), puts it on the test page
(`http://test.local/test-4/`) once per style variant with `dev.sh visual <widget>`,
screenshots every variant at desktop/tablet/mobile in Chrome, runs
`visual-check.js` in the page, fixes what is broken, and records the result.
`dev.sh visual restore` puts the test page back as it was.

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
./features/new-widgets/dev.sh checks             # static checks, the grid-collapse check, the account-form contract check, and the eleven executable tests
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
- Carousels emit the `.rawadd-swiper` + `data-rawadd-swiper` contract (renamed from `mew-swiper` in cd13fc1) and need no JS module of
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
- **Single-product widgets resolve their product through `ProductSourceTrait` +
  `WooFns::resolve_product()`, and render WooCommerce's own templates inside
  `WooFns::with_product()`.** Woo's single-product templates (variation form,
  grouped table, tabs) read `global $product` / `$post` rather than taking
  arguments, so anything rendering one outside a product page has to stand the
  globals up and put them back. `with_product()` restores by re-running
  `setup_postdata()` on what was actually current, *not* `wp_reset_postdata()`,
  which restores from the main query and would corrupt an enclosing loop.
- **`current`-product sources return nothing outside a product context rather
  than guessing.** In the Elementor canvas `get_the_ID()` is the page being
  edited, so a fallback would silently drop an arbitrary product into the
  layout. An editor notice is the better failure.
- **Anything reusing a WooCommerce CSS class has to out-specify Woo.**
  `.woocommerce a.button` is (0,2,1); a widget rule of the shape
  `.raw-addons-x .my-button` is only (0,2,0) and loses. Because the wrapper
  carries both the widget class and `woocommerce`, writing the rule as
  `&.woocommerce a.my-button` reaches (0,3,1) and wins regardless of stylesheet
  order. Elementor's generated control selectors are already specific enough.
- **jQuery caches `data-*` attributes.** Any widget that changes a value
  WooCommerce's scripts read with `$el.data()` — the ajax add-to-cart quantity,
  for one — must write both the attribute and `jQuery(el).data(key, value)`, or
  the stale cached value keeps winning after the first read.
- **Anything WooCommerce re-renders for you is markup you no longer own.** The
  cart widgets are driven by `woocommerce_add_to_cart_fragments`: WooCommerce's
  ajax replaces those elements with `$(sel).replaceWith(html)` generated by a
  request that rendered no page. So a fragment target (a) cannot depend on
  widget settings — push the decision into a CSS rule driven by an Elementor
  control instead, the way "hide count when empty" works — and (b) cannot carry
  a JS listener, because `replaceWith()` destroys the node. Bind to the widget
  root, or to the document. Check whether Woo already ships the fragment you
  need before adding one: `div.widget_shopping_cart_content` is built in.
- **Guard anything that needs `WC()->cart`.** It is built on `wp_loaded`, for
  frontend requests only, so under wp-cli — which is what `dev.sh render` uses —
  it is null and `woocommerce_mini_cart()` is not even defined. Route it through
  `WooFns::mini_cart_html()` / `WooFns::has_cart()` rather than calling straight
  through, and make the render marker say that an empty result is expected there.
- **A toggle that opens a panel should still be a real link.** Render it as an
  `<a href>` to the page it stands for and `preventDefault()` in JS, so the
  widget degrades to a working link instead of a dead `<button>` when the script
  does not load.
- **Bind document-level listeners once per page, not once per widget.** In the
  Elementor editor every control change re-renders the widget; per-widget
  `document.addEventListener` calls accumulate over a session, each closing over
  a detached node. Guard with a flag on `document` and operate on a selector.
- **Never forward `get_defined_vars()` into a nested `Fns::get_template()` call.**
  `get_template()` `extract()`s `$args` into its own scope, which already holds
  `$template_name`, `$args`, `$located`, `$pro_check`, `$template_path` and
  `$default_path` — so the nested call's `$template_name` is overwritten with
  the outer template's path and the include recurses into itself. Forward the
  `$_settings` snapshot the widget puts in the settings array instead.
- **After renaming a CSS custom property, diff emitted against consumed.** A
  control whose `selectors` set a variable nothing reads any more still looks
  perfectly healthy in the editor and does nothing at all. Compare
  `grep -o -- "--r[a-z]*-[a-z-]*" <Widget>.php | sort -u` with the same over its
  block SCSS *and* every shared partial it `@use`s. This caught a dead "Max
  Height" control during the W-06 refactor.
- **Anything that has to react to state only WooCommerce knows should be a CSS
  rule keyed on a class the fragment emits.** "Hide when the cart is empty" is
  `:has(.rct-count.is-empty)` reading the `is-empty` class the cart fragment
  writes, with an Elementor control setting the custom property it resolves to.
  `:has()` re-evaluates on its own when the fragment swaps the node out, so
  there is nothing to re-run.
- **Global page state (scroll lock, body classes) must be derived, not
  assigned.** `document.body.style.overflow = ''` on close means whichever of
  two panels closes last wins, and a page can end up permanently unscrollable.
  Query for "is any panel that wanted the lock still open?" and toggle a body
  class from the answer.
- **Off-canvas panels stay inside the widget wrapper** (matching the existing
  Off Canvas widget), so `{{WRAPPER}} …` style selectors keep working. The
  trade-off is the `position: fixed` containing-block caveat — an ancestor with
  a transform/filter/perspective will capture it. Moving the panel to `<body>`
  would need every style selector re-keyed to an element id.
- **An ajax handler must never accept query arguments from the browser.** A
  widget that re-renders itself has to send its settings with the request —
  there is no page for the handler to read them from — which makes every one of
  them attacker-controlled. Read back only an explicit allowlist, cast each
  value to its declared type, clamp anything that bounds work (`limit`), and
  build the query through a helper that hardcodes `post_type` / `post_status`.
  Build the outgoing payload from the *same* constant the handler validates
  against so the two cannot drift. (`app/Ajax/ProductFilterAjax.php` is the
  worked example; `Ajax::ajax_filter()` is the older pattern to avoid.)
- **Markup that ajax replaces must be rendered from one partial**, used by both
  the initial page load and the handler — otherwise the two drift and the first
  filter click silently restyles the page.
- **Guard against out-of-order ajax responses.** A slow broad request landing
  after a fast narrow one leaves the wrong content under the right controls.
  Give each request a sequence number and drop any answer older than the newest
  one already applied.
- **Before trusting a claim about a core function's signature, read the
  installed file.** `get_comments_number_text()` took no post until WordPress
  5.4 and takes an optional one now; a test written from memory asserted the
  old shape and failed against WP 7.1. The assertion was corrected against
  `comment-template.php`, not the other way round. The same applies to core's
  wording — `human_time_diff()` says "10 minutes", not "10 mins". (W-37, and
  the excerpt's ending before it.)
- **A guard whose only symptom is a PHP warning needs a test that watches for
  warnings.** `get_the_terms()` returns `false` for "none" and a `WP_Error`
  for a taxonomy that is not registered for the post type. Guarding on `false`
  rather than "is it an array" produces byte-identical output, because
  `foreach` over a `WP_Error` walks its properties and reading `->name` off a
  string is null. Wrap the call in a `set_error_handler()` and assert nothing
  was raised; that mutant survives every output assertion. (W-37.)
- **One responsive control can write several custom properties, and that is
  how a rule reacts to something it cannot read.** CSS cannot select on the
  *value* of a custom property, so a layout that must also hide an element and
  swap which flex property an alignment reaches writes all three from one
  `selectors_dictionary` — including `--rpme-cross: var(--rpme-align)`, which
  is legal in a dictionary value and resolves lazily. Per breakpoint, in step,
  no `@container style()` needed. (W-37.)
- **A repeater item that resolves to nothing must be dropped before anything
  is printed**, together with its icon, its prefix and the separator that would
  have preceded it. Deciding while printing is what leaves a bullet hanging at
  the start of a meta line. (W-37.)
- **Filters narrow, they never replace.** When a widget's own query controls
  already scope the results, a visitor's filter must add a clause rather than
  swap one out — and `post__in` in particular has to be intersected, or ticking
  a filter can *widen* the result set.
- **An endpoint that takes an object id must check that object's status itself.**
  `wc_get_product()` / `get_post()` return drafts, pending and hidden content
  quite happily, so an id straight off the request is a way to read unpublished
  posts unless the handler rejects them. `QuickViewAjax::is_previewable()` is
  the shape: allow `publish`, allow `private` only for a user who could already
  read it.
- **Anything shared by several widgets but rendered outside all of them —
  a modal appended to `<body>`, for instance — cannot use Elementor style
  controls**, because `{{WRAPPER}}` does not reach it. Style it once in a
  `src/sass/components/` partial and say so in the widget's controls, rather
  than adding settings that would silently do nothing. It is also the honest
  model: one shared element cannot take conflicting settings from two triggers.
- **`get_script_depends()` is per widget *type*, not per instance.** A script
  that only some instances need (because it hangs off an optional control)
  cannot be declared there. Call `wp_enqueue_script()` in the template instead —
  widgets render during `the_content`, early enough for the handle to print in
  the footer and for WooCommerce to localise it.
- **`js_map` is one slug per widget, and the bundle is built from *enabled*
  widgets rather than from what is on the page.** A feature shared by several
  widgets therefore points them all at one module (as the chart widgets do); a
  widget that already has its own module cannot join, so check that before
  relying on the mapping.
- **When appending to a shared SCSS partial, check which block you are landing
  in.** These files have several top-level blocks — the last `}` in the file is
  usually *not* the root rule's. Appending to the end of `_product-card.scss`
  put rules inside its trailing `@media (prefers-reduced-motion: reduce)` and
  broke the Sass build for three widgets at once.
- **State a guest can build has to live in a cookie, not localStorage**, if any
  of it is rendered server-side. PHP cannot read localStorage on the request
  that renders the page, so a server-rendered list would come back empty on
  every first paint. Two consequences to carry: `$_COOKIE` must be written by
  hand alongside `setcookie()` (the browser only sends the new value next
  request, so a read later in the same one sees the old value), and anything
  rendered from it is wrong under full-page caching.
- **Let the server own toggle state.** Send `toggle` rather than `add`/`remove`,
  and apply whatever the response says to *every* control for that item on the
  page. Two buttons for the same product then cannot disagree, and a click that
  fails does not leave the UI claiming it succeeded.
- **When an accessible name changes with state, both wordings have to reach the
  JS.** It cannot see the translations, so put them in one PHP method used both
  for the initial `aria-label` and for the `data-*-label-*` attributes the
  script swaps between — otherwise the two wordings drift.
- **An "empty" state should key on what the query found, not on what was
  stored.** Saved ids can outlive the posts they point at; counting the stored
  ids would leave a widget showing neither content nor its empty message. Render
  the empty block always and hide it with CSS, so the last item can be removed
  client-side without another round trip.
- **Do not register Elementor controls in a loop.** `check-controls.py` reads
  literal `add_control( 'id'` calls, so controls conjured from an array are
  invisible to it — and with them goes the only static check that catches a
  `condition` pointing at a control that does not exist. Write them out, and
  keep the array as the ordered label map the template walks if you need one.
- **A store with a ceiling should refuse, not evict.** When a saved list is full,
  answer the request with an error the UI can show, rather than silently
  dropping the oldest entry — the visitor chose what is in there. Put the
  message inline near the control; never `alert()`.
- **A widget that renders someone else's markup must change it through their
  hooks, and put every one of them back — via `Helper\HookScope`.** The
  page-styler widgets render WooCommerce's own shortcodes; nothing is
  string-replaced out of the output and no WooCommerce template is copied here,
  so a WooCommerce update cannot break a match in this plugin. `HookScope`
  records the undo *as a side effect of making the change*, which is the point:
  keeping an add and a matching undo in sync by hand at every call site is
  exactly the pairing that rots.

      $scope = new HookScope();
      $scope->value( 'woocommerce_coupons_enabled', false );
      $scope->unhook( 'woocommerce_before_cart', 'woocommerce_output_all_notices' );
      $html = WooFns::page_shortcode_html( 'woocommerce_cart' );
      $scope->restore();

  Why the restore matters: global helpers like `wc_get_cart_url()` are read by
  half of WooCommerce, so a filter left up rewrites links the widget has no
  business touching — and a second instance of the same widget further down the
  page must get its own settings, not the first one's. `unhook()` and `move()`
  are guarded on `has_action()`, so restoring can never *add* a callback a
  different plugin had deliberately removed, and both **read the registered
  priority rather than taking one** — `remove_action()` matches only at the
  exact priority, so a wrong guess removes nothing and the undo then adds a
  duplicate at the wrong one. (WooCommerce hooks `woocommerce_output_all_notices`
  at 5 on one hook and 10 on the others, which is exactly that trap.) `option()`
  covers the cases where WooCommerce reads an option straight in a template with
  no filter around it.
  All of it is executed by `features/new-widgets/test-hookscope.php`, which
  `dev.sh checks` runs.
- **Give every CSS custom property a default in the SCSS.** A `var(--x)` that is
  never defined is invalid at computed-value time, which drops the property
  rather than falling back to whatever the theme or WooCommerce had set. So an
  Elementor colour control nobody has touched does not "leave the border alone" —
  it deletes it. Defaults at the top of the block partial, the way
  `_cart-page.scss` and `_product-compare.scss` do it.
- **A style control has to be able to reach the property it names.** Before
  adding a "Gap" control over third-party markup, check the markup can honour it:
  WooCommerce lays `ul.products` out with floats and percentage widths, where
  `gap` does nothing at all. Re-lay the container out (as a grid, say) so the
  control works, rather than shipping a control that silently no-ops.
- **Do not build a styler for a plugin that is not installed.** Every widget in
  this project has had its selectors checked against the target plugin's own
  source in `wp-content/plugins/`, and a styler is nothing *but* selectors —
  with the plugin absent there is nothing to check and a wrong class name fails
  silently. Phase 2's W-19–W-24 are blocked on exactly this; W-26–W-29 need
  nothing but WordPress and are verifiable today. Say the blocker out loud and
  pick verifiable work rather than guessing.
- **An authentication endpoint delegates; it never re-implements.** Sign a user
  in with `wp_signon()` and nothing else: that runs the whole `authenticate`
  filter chain (two-factor, limit-login-attempts, role restrictions) and fires
  `wp_login_failed` on the way out, so a brute-force blocker still sees the
  attempt. Checking the password or setting the auth cookie by hand bypasses all
  of it silently. Never sanitise or trim a password — every byte the visitor
  typed is part of it. And validate `redirect_to` **server-side** with
  `wp_validate_redirect()`, whatever the form already did, or the widget is an
  open redirect.
- **WordPress's own login errors leak which accounts exist.**
  `invalid_username` / `invalid_email` versus `incorrect_password` is a username
  enumeration oracle. wp-login.php has always leaked it, but a form embedded on
  a public page is a far more inviting target — default to one message for both
  and make WordPress's wording an opt-in.
- **When you own the markup of somebody else's form, keep their extension
  points.** The login form is this plugin's markup but WordPress's contract:
  the same field names, the same action URL, and all three `login_form_*`
  filters — which is where reCAPTCHA and two-factor plugins inject fields. And
  the ajax must post the **whole form** (`new FormData( form )`), or those
  injected fields never reach the server and every captcha-protected site
  rejects every attempt.
- **A grep-based check has to be told the difference between code and a
  comment.** A security check here reported the endpoint as calling
  `wp_check_password()` when the phrase only appeared in a docblock explaining
  why it does not. Strip comments before matching — the same class of mistake as
  the repeater-namespace fix in `check-controls.py`.
- **A refactor that is supposed to change nothing can be proved to change
  nothing.** Save the compiled CSS, do the extraction, rebuild, `diff`. Byte
  identical is a stronger guarantee than a visual check, and it works with the
  site down — which is how the card grid was pulled out of two working widgets
  in W-18 without a browser. The same trick applies to any behaviour-neutral
  change with a build step behind it.
- **Run the emitted-vs-consumed property diff against the shared partials, not
  just the widget's own SCSS.** W-18's column-gap control emitted
  `--rpg-column-gap` while the whole product family reads `--rpg-col-gap` — a
  dead control that looks perfectly healthy in the editor. The widget's own
  stylesheet had nothing to say about it, because the property is consumed by a
  component partial.
- **Do not share a class prefix between two widgets.** `rpr-` belongs to Product
  Reviews; Related Products uses `rrp-`. They are scoped to different wrappers
  so nothing collides today, but a shared prefix is how a selector ends up in
  the wrong file later.
- **When you replace someone else's chrome, keep their hooks on the content.**
  The tabs widget emits its own list markup and switching, but every panel still
  carries WooCommerce's `#tab-{key}` id and `woocommerce-Tabs-panel` /
  `wc-tab` / `entry-content` classes. Those are what existing anchor links,
  theme CSS and the Reviews panel's own `#reviews` target depend on; dropping
  them is an invisible break that only shows up on somebody else's site. Invoke
  third-party callbacks exactly as the original template does, too —
  `call_user_func( $callback, $key, $tab )`, same arguments, same order.
- **Ask what *builds the list*, not just what fills it.** WooCommerce's tab list
  is assembled by callbacks that read `global $post` and call `comments_open()`,
  so gathering the list outside the product context silently loses tabs — the
  Description tab simply never appears. The context has to wrap the whole
  collection loop, not only the part that renders each panel.
- **Never use `uniqid()` for an element id in a widget template.** It changes on
  every render, churning the markup and any ARIA wiring built from it.
  Elementor's `$this->get_id()` is stable across renders and unique per widget
  on the page; pass it into the template.
- **ARIA roles have to follow the layout.** A `tabpanel` outside a `tablist` is
  not a tabpanel, so a widget offering both tabs and an accordion must emit
  different roles for each — `tablist`/`tab`/`tabpanel` for one, plain buttons
  with `aria-expanded` and labelled regions for the other. A responsive
  "accordion on mobile" cannot change markup per viewport and is a genuine
  compromise; say so in the template rather than pretending otherwise.
- **If a panel can be closed, the URL hash has to be able to open it.** A failed
  comment or review submission returns to `#comment-…`, and in-page links point
  at `#reviews`; if that target is inside a collapsed panel the visitor lands on
  a page whose relevant part is hidden. Open the containing panel on load and on
  `hashchange`, and re-scroll — the browser's own jump already happened while
  the panel was `display: none`.
- **A WordPress template function written for themes will assume it owns the
  request.** `comments_template()` is the worked example: it returns early
  unless the *main query* is singular, it overwrites `$wp_query->comments` and
  three siblings with a different post's comments, and it can set the `cpage`
  query var for the rest of the request. A widget calling one of these has to
  set whatever escape-hatch global the function documents (`$withcomments`
  here), then capture and restore everything it writes.
  `WooFns::with_product_comments()` is the shape. Worth a purpose-written check
  that parses the WordPress function and confirms nothing it assigns is missed —
  otherwise the next WordPress release quietly adds one.
- **Check whether the integration you are relying on is even registered.**
  WooCommerce only adds its `comments_template` filter when the theme declares
  WooCommerce support or is a block theme; without it, a reviews widget renders
  the theme's *blog comments* and looks merely mis-styled rather than wrong. If
  a widget depends on another plugin's hook being present, test for it
  (`has_filter()`) and add it for the render rather than assuming.
- **Split a trait when part of it has a contract the new consumer cannot meet.**
  `WooPageStyleTrait`'s notices section conditions on `show_notices` and its
  layout controls on `layout`; a widget wanting only the form-field styling
  would have reported four dangling conditions. `WooFormStyleTrait` is the half
  that conditions on nothing. The control-id checker is what forces this, and it
  is right to: a partially-used trait is a widget with controls that reference
  ids it does not have.
- **jQuery-triggered custom events never reach a native listener.**
  `$.fn.trigger( 'found_variation' )` walks the tree calling *jQuery* handlers
  and only invokes a native method when one exists for that type — a custom
  event is never dispatched as a real DOM event. So anything WooCommerce
  announces this way (`added_to_cart`, `found_variation`, `reset_image`,
  `updated_cart_totals`, …) has to be watched with
  `jQuery( document ).on( type, selector, handler )`, and the payload arrives as
  the handler's **second argument**, not on `event.detail`. Everything else in a
  module can and should stay native.
- **Do not reuse a WooCommerce feature whose behaviour is gated on theme
  support.** The product gallery's slider, zoom and lightbox each hang off an
  `add_theme_support( 'wc-product-gallery-*' )` call made on `after_setup_theme`,
  and its scripts are enqueued only when `is_product()`. Both decisions are
  settled long before a widget renders, so a widget reusing that markup ships
  something that quietly does nothing on most sites. Check *when* a feature's
  switch is thrown before deciding to inherit it; sometimes owning the markup is
  the smaller risk.
- **Swapping an image means clearing `srcset` and `sizes` first.** `src` is only
  the fallback when no srcset candidate matches, so assigning it alone leaves a
  high-density screen showing the *previous* picture. Remove both attributes,
  set `src`, then set them again from the new image — and remember WooCommerce
  hands them over as `false` rather than omitting them.
- **A static check that knows about a namespace has to know about both sides of
  it.** `check-controls.py` had always skipped `$repeater->add_control()`
  registrations — right, they are their own namespace — but was still checking
  `condition`s written *inside* repeater fields against the widget's controls,
  so the first conditional repeater field in the project reported a dangling
  condition that was not one. When you exclude something from one half of a
  check, ask what the other half now believes. And scope the exclusion
  precisely: keying it on "any variable that is not `$this`" would have silenced
  real checks in widgets that register through a passed-in object, so the
  repeater variables are found from their `new Repeater()` assignment instead.
- **Reach for `Helper\HookScope` outside the page stylers too.** Any widget
  whose control has to change something WooCommerce reads globally during the
  render — an option with no filter around it, a hook — wants the same
  add-then-restore discipline. W-14's stock-quantity control is one line
  (`$scope->option( 'woocommerce_stock_format', … )`) because of it. Note that
  `''` can be a meaningful option value, and `get_option()` short-circuits on
  anything `!== false`, so an empty string does work.
- **Order is a design decision; ship a repeater, not a row of switches.** For a
  widget that stacks several independent blocks (title, price, stock, meta), a
  fixed sequence with visibility toggles forces every layout through whatever
  order the plugin chose. Repeater ids live in their own namespace, so they cost
  nothing in the control-id check — as long as that check knows it (above).
- **When a value goes straight into markup, whitelist it in the template against
  the control's own options.** A tag name from a stored setting is the obvious
  case. Cheap, and a purpose-written check can confirm the two lists are
  identical.
- **A media query does not raise specificity — a "mobile" reset can lose to the
  desktop rule it is meant to undo.** `> .side { grid-column: 2 }` is (0,3,0),
  or (1,3,0) with an id, while a blanket `> * { grid-column: 1 / -1 }` inside
  the media query is (0,2,0). The desktop rule keeps winning, and `grid-column:
  2` in a single-track grid makes the browser invent an implicit second column:
  desktop looks right and phones are broken. Reset the same children **by name**
  at matching specificity — a tie is fine, the media block comes later in source
  order — and mind extra nesting, which raises the desktop rule again.
  `check-grid-collapse.py` computes this for every placed child and `dev.sh
  checks` runs it. This bug shipped in two widgets before it was caught.
- **Prefer reading a value over accepting it as an argument.** A parameter that
  duplicates something the system can already tell you is only a way to get it
  wrong, and the failure is usually silent — a `remove_action()` at the wrong
  priority does nothing at all, and its undo then adds a second copy. If
  `has_action()` will tell you the priority, do not let a caller pass one. Same
  reasoning killed `page_shortcode_html()`'s `$needs_cart`: it was a guess about
  a widget that had not been built yet, and the guess was wrong.
- **A state class the widget's own CSS does not use is not automatically dead.**
  `account-is-login` / `account-is-account` are emitted as a pair so a theme can
  style either state without resorting to `:not()`. Say so in the template, or a
  later session — or a consistency check — will tidy one of them away.
- **Share the controls, not the layout.** When two widgets in a family need
  "narrow side column beside the main body, optionally sticky", the four
  controls and their custom properties are identical and belong in the family
  trait (`woo_page_layout_controls()`, emitting `--rwp-*`) — but the *grid host*
  and which children get placed are not. Put the recipe in a Sass `@mixin` in
  the shared component partial and `@include` it against whatever element
  actually holds the columns. The cart lays out its own children; the checkout
  lays out the children of `form.checkout`.
- **A shared trait's controls can depend on ids the widget owns — write the
  contract down and let the checker enforce it.** `WooPageStyleTrait` conditions
  its layout controls on `layout` and its notice section on `show_notices`,
  neither of which it defines. That is fine and even good: `check-controls.py`
  resolves traits, so a widget that adopts the trait without those controls
  fails the check immediately (verified by deliberately renaming `layout` and
  watching all four conditions get reported). Say what the contract is in the
  trait's docblock.
- **`position: sticky` on a grid item is confined to its own grid area, not the
  column.** An element that is a plain block *inside* a grid item can travel the
  whole column; an element that *is* the grid item can only travel the slack in
  its own row — which exists only when some other item spans that row and is
  taller. If a sticky control can be weak for that reason, say so in the
  control's description rather than shipping something that silently does
  nothing on half of pages.
- **Some things simply have no hook, and the honest answer is a different
  control.** WooCommerce prints "Your order" and "Update cart" inline with no
  filter. Hiding them is a CSS rule keyed on a wrapper class; *rewording* them
  would need a global `gettext` filter matched against an English string, or a
  duplicate element with a duplicate id. Offer the switch, skip the text field,
  and write down why — a missing control is better than a fragile one.
- **Prefer an editor-only fix to a control nobody can see the effect of.** The
  checkout renders nothing at all when the cart is empty, which is the normal
  state of the Elementor canvas. Filtering that away *in edit and preview mode
  only* gives the designer something to style; making it a control would have
  shipped a switch that changes nothing a shopper ever sees.
- **Some of this code can actually be run.** `wp-includes/plugin.php` loads
  standalone — no database, no WooCommerce — so anything built on the hook API
  is executable even with the site stopped, which it has been for nine sessions.
  `features/new-widgets/test-hookscope.php` is the pattern: assert on a hash of
  the whole `$wp_filter` table before and after, which catches a restore that
  puts a callback back at the wrong priority. Reach for this before writing
  another "verified by reading the source" note.
  `test-auth-scope.php` shows it reaching further: it loads the widget's
  *own* endpoint class, stubs the one WordPress function it calls, and invokes
  the real private method through reflection — so the code under test is the
  shipped code rather than a copy of it. Anything whose dependencies are a
  handful of functions can be run this way.
- **Ask what the WordPress function you are delegating to does *not* do.**
  `register_new_user()` is the worked example: it runs the whole validation and
  notification chain, so calling it is right — but it does not check
  `users_can_register`, it is not the multisite sign-up flow, and it cannot take
  a password. wp-login.php does all three around it, and an endpoint that copies
  only the call copies only half the behaviour. Read the *caller* in WordPress
  core, not just the function.
- **Prefer fixing up after a delegated call to injecting into it.** Making
  `register_new_user()` use the visitor's password by filtering
  `random_password` works — the filter really is applied — but any *other*
  `wp_generate_password()` call made by somebody's `register_post` callback
  would consume the injection first and the visitor would be left unable to log
  in. `wp_set_password()` straight afterwards has no such race, and it blanks
  `user_activation_key` into the bargain, so the "set your password" link the
  registration email carried dies with it. A filter that can be consumed by the
  wrong caller is not a hook, it is a guess about call order.
- **A flag that only weakens the sender's own experience is contained, not
  validated.** The ajax-settings rule (allowlist, cast, clamp) is about
  arguments that reach a query. A registration form's `terms_required` or
  `auto_login` reaches neither — the worst a crafted request achieves is
  registering the way a differently configured widget would have. Say which of
  the two a flag is in the docblock, because the next reader will otherwise
  assume the stricter rule was forgotten. And be straight about what a consent
  checkbox is: an affordance and a record, never a control, on any plugin.
- **A field name is part of somebody else's contract — keep it greppable.**
  Routing six near-identical inputs through one closure is right (it is how the
  `placeholder`/`required`/`autocomplete` handling stops drifting between them),
  but it means `name="user_login"` no longer appears anywhere in the template
  and a grep for the WordPress contract finds nothing. Keep the names as literal
  strings at the call sites, and if a check looks for them, teach it both
  spellings. Same family of problem as registering controls in a loop.
- **Two shapes of success need telling apart by the response, not by the
  widget.** "Go somewhere" and "stay here and read this" are both successes; a
  shared front-end module decides between them on whether the payload carried a
  redirect. That is what let one module serve the login form and the
  registration form instead of two near-copies — and it is the right place for
  the decision, because only the server knows whether the visitor ended up
  signed in.
- - **A credential in a URL has to be moved out of it, and a widget cannot do
  that.** A password reset key in the address bar ends up in browser history, in
  access logs, and in the `Referer` header of every third-party asset the page
  loads — which is why wp-login.php stashes it in a cookie and redirects to the
  same page without it. A widget renders far too late to send a header, so that
  work belongs on `template_redirect`, registered on every front-end request
  from `Hooks\ActionHooks`. Same reasoning as the cart fragments: the request
  that has to do the work cannot know which widgets are coming.
- **Never let a query argument alone put a widget into a privileged state.**
  The reset form appears because `check_password_reset_key()` accepted a key,
  not because `?action=rp` was in the URL. The weaker version looks identical in
  every screenshot and hands a password box to anyone who types the argument.
- **When you must string-replace somebody else's output, rebuild the needle the
  way they built it — and have a check watch the two.** There is no filter on
  the URL inside WordPress's reset email, only on the whole body, so the link is
  swapped by replacing a string this plugin computes exactly as
  `retrieve_password()` computes it. The failure is safe (the visitor gets
  WordPress's own working link) but silent, and silent is the problem:
  `check-auth-forms.py` compares our expression against the line in
  `wp-includes/user.php` and fails on drift. Prove such a check works by
  introducing the drift and watching it fail — two shapes, not one, because a
  check can catch the obvious break and miss the subtle one.
- **A normalising comparison must not normalise away the thing it is checking.**
  The drift check above has to reconcile two harmless differences (core reads
  the login off the user object, and keeps the locale in a local `$locale`) —
  and the second is only applied *after* confirming core really does assign
  `$locale = get_user_locale( $user_data )`. Without that, a WordPress release
  changing what `$locale` holds would be silently accepted.
- **"Never trim a password" is about checking one, not setting one.**
  Authenticating compares against a hash of exactly the bytes typed, so every
  byte counts. wp-login.php *does* trim a password being set, rejects one that
  is all spaces, and hands the trimmed value on — so a `validate_password_reset`
  callback sees the string that is about to be stored. A reset endpoint that
  does not match core there stores a password its own policy plugins never saw.
- **Enumeration reasoning does not carry across a family uniformly.** A login
  form and a lost-password form must not say whether an account exists; a
  registration form has to, or nobody can register. Decide it per form and write
  down which way and why, or a later session will "fix" the inconsistency.
- **Give a shared validator the fallback as a parameter, not a policy.**
  `AuthFns::safe_redirect()` defaults to the home page, which is right for
  "where do I go now that I am signed in" and wrong for "which page should the
  emailed link come back to" — there, an unusable URL must become nothing at
  all. The call site that needed the other answer had hand-rolled the check, and
  the family check caught it as a fourth copy of validation that had escaped the
  helper. When a check reports a duplicate, ask whether the helper is missing a
  parameter before assuming the call site is wrong.
- **Let the response say what shape the success was.** A shared front-end module
  serving several forms should not know which widget it is in: a `redirect`
  means "go there", a `done` flag means "this form is finished, read the
  message", and neither means "stay, you may submit again". Hide the form's
  children rather than the form when it is done — the message box lives inside
  it.
- **A family check earns its keep at the third widget.** `check-auth-forms.py`
  is a table of the three account forms and, for each, the field names, action
  URLs and extension points it owes WordPress, plus what its endpoint must and
  must not call. It found a real duplicate validation the moment it was written.
  Add the next widget to that table when you add the widget, not after.
- - **Let the platform do the validating when it can.** An empty search is
  refused by the input's own `required` attribute — no JS, no handler, works
  with the script absent. But `required` has one trap worth knowing: a browser
  asked to validate a form whose required field is not focusable refuses to
  submit and logs "An invalid form control … is not focusable". That is only
  safe when every way of submitting is hidden alongside the field, which is
  worth writing in the template next to the attribute.
- **A hidden-but-animatable element must leave the tab order, not just shrink.**
  Zero width animates beautifully and keeps the input focusable, so a keyboard
  user tabs into an invisible field. `visibility: hidden` transitions well
  enough and takes the element out of the tab order — and it is what keeps the
  `required` trap above out of reach.
- **Two families that both lock page scroll need two body classes, not one.**
  Each family derives "is any of mine still open?" for its own widgets, and two
  independent rules both setting `overflow: hidden` compose correctly — if
  either is on, the page is locked. One shared class with two independent
  writers is the "whichever closed last wins" bug in a new costume.
- **Focusing an element in the same frame you reveal it does not work.** It is
  still `visibility: hidden` for that frame and the browser declines. Put the
  `focus()` in a `requestAnimationFrame`.
- **Decide whether a widget is a link or a button from what it stands for.** A
  cart toggle is an `<a href>` because there is a cart page behind it and the
  widget should degrade to reaching it. A search toggle goes nowhere at all, so
  it is a `<button type="button">` — a link to nothing is worse for a keyboard
  user than no link. The "a toggle should still be a real link" convention is
  about the first case only.
- **Use a plain `require` of a sibling template part when the part needs the
  enclosing scope.** `Fns::get_template()` gives the part its own scope, and
  forwarding `get_defined_vars()` into it is the recursion trap. A partial that
  is rendered in two places within one template — a button that can sit inside
  or beside a field — wants the parent's locals, and `require __DIR__ . '/x.php'`
  is the honest way to say so. Reserve `get_template()` for parts shared
  *between* templates, which take an explicit `$_settings` snapshot.
- **Writing a convention down does not stop you walking into it.** The check
  written this session for the search form reported a `get_defined_vars()` that
  appears only in a docblock explaining why it is not used — exactly the
  comment-versus-code mistake already recorded here from W-26. Strip comments in
  any check that asserts an *absence*, in the first draft, not after it lies to
  you.
- **Check the existing imports before adding one.** `WidgetsSettings.jsx` pulls
  a long list of lucide icons in a single statement; adding `Search` a second
  time would have failed the settings bundle. Grep the file for the icon name
  first.
- - **`esc_attr()` goes around the finished sentence, never around the format
  string.** `sprintf( esc_attr__( 'Open submenu of %s' ), $title )` escapes a
  string that has nothing in it to escape and then drops the raw title into it —
  so a menu item called `Tom's "Big" Shop` closes the attribute and everything
  after it becomes markup. Build the sentence first, escape the result. This
  shipped in W-30 and was caught only by rendering a hostile title through the
  real walker.
- **A third-party base class you extend can often be executed.** Core's
  `Walker_Nav_Menu` loads on top of `plugin.php`, `functions.php`, `compat.php`,
  `utf8.php`, `formatting.php` and `kses.php` — no database — which turns "my
  subclass adds one thing and changes nothing else" from a claim into a test:
  render an item, assert the addition landed where it should, and assert every
  filter the parent applies still fires *and still takes effect*. Register a
  filter that changes something and look for the change; "the hook fired" alone
  can be true of a parent whose output you then threw away.
- **Short-circuit a DB-backed function with its own filter rather than
  redefining it.** `get_option()` is already loaded for real by
  `functions.php`, so `function get_option()` in a test is a fatal error —
  but `add_filter( 'pre_option_blog_charset', … )` gets the same result and
  exercises the real code path. The same lever `HookScope::option()` pulls.
- **`wp_nav_menu()`'s default `fallback_cb` is `wp_page_menu`.** Left alone, a
  widget with no menu chosen quietly renders a list of every published page into
  somebody's header. Set it to `__return_empty_string` and turn the empty result
  into an editor notice — and make the notice distinguish "you have not picked
  one" from "this site has none yet", because they need different advice.
- **Store a menu, a template or a term by slug, not by id.** A layout exported
  from staging and imported to live comes back pointing at a different term id;
  the slug survives.
- **Let Elementor own the breakpoint.** A responsive control with a
  `selectors_dictionary` can flip several custom properties at once, and
  Elementor generates the media queries from the *site's* configured
  breakpoints. A hardcoded `@media (max-width: 767px)` in a block partial will
  disagree with whatever the user set under Site Settings → Layout. Where the
  script also needs to know, have it *read the result back*
  (`getComputedStyle( toggle ).display !== 'none'`) rather than carry a second
  copy of the number — and re-check on resize, because a panel left open and
  then widened has just lost the control that closes it.
- **Do not register one control id in two arms of an if/else.** Only one arm
  ever runs, but `check-controls.py` reads literal `add_control( 'id'` calls and
  reports the pair as a duplicate — correctly, because it cannot know the arms
  are exclusive and neither can the next reader. Compute the arguments into
  variables and register once.
- **Override as little of a base class as you can get away with.** The nav
  walker overrides `start_el()` and nothing else; the submenu class it needs is
  added through WordPress's `nav_menu_submenu_css_class` filter inside a
  `HookScope` instead of by re-implementing `start_lvl()`. Copied core methods
  drift on the next WordPress release; filters do not.
- - **Diff the set of registered control ids across any extraction, and keep a
  copy of what you cut.** Moving sections by string index is how `submenu_open`
  vanished in W-31 — it sat between the two anchors and went with them, and
  every check still passed because a control that does not exist cannot dangle.
  A before/after set-diff found it in seconds. Note that git will not save you
  when the file is still untracked, which is the normal state of a widget built
  a session ago.
- **The same diff has to be run over the CSS, and it is stronger there.** Save
  the compiled stylesheet, do the split, rebuild, and compare the rule sets with
  the scope class substituted back. W-31's came out identical — 33 rules, none
  lost, none added — which is a real guarantee that the extraction changed
  nothing, available with the site down.
- **A rule set diff does not catch what was *left behind*.** The icon-swap rules
  stayed in the Nav Menu's partial where the new widget could not see them, so
  its hamburger would never have become an ×; the Nav Menu's own CSS was
  unchanged and the build was happy. Only a check asking "is the shared thing in
  the shared place?" reported it. When you split a file, enumerate what the
  *new* consumer needs, not just what the old one still has.
- **After moving a block, count the moved rules in the compiled CSS.** Moving
  the toggle block duplicated the icon rules, because the block already
  contained them. Counting in the source is unreliable — `.rnm-icon-close {`
  also matches `&.is-open .rnm-icon-close {` — so count in the build output,
  which is the ground truth for "emitted once".
- **A shared rule one widget overrides should tie on specificity and win on
  order.** The component sets `.raw-addons-menu-scope .rnm-toggle { display:
  inline-flex }`; the Nav Menu needs its responsive custom property instead.
  Both are (0,2,0), and because the block `@use`s the component at the top, the
  widget's rule comes later and wins. Verify that in the compiled CSS rather
  than assuming the order.
- **A family module should name no widget.** `menu.js` works from the family
  scope class and finds things to close by `[data-rnm-close]` — a data attribute
  — so it never has to know that one widget's chrome is `rmm-close` and
  another's is something else. That keeps the per-widget prefixes meaningful
  (`rnm-` the family's, `rmm-` the drawer's) instead of leaking one into the
  other.
- **A trait's scope contract can be executed.** Stand a recorder in for the
  Elementor widget — an object answering `add_control()`, `add_group_control()`
  and friends — call the trait's methods on it, and assert every selector it
  emitted starts with the family scope class. That is the whole reason one set
  of controls can serve two widgets, and one selector left pointing at a widget
  class would style one and silently skip the other. Prove the assertion works
  by pointing a selector at a widget class and watching it name the stray.
- **Any check that asserts a count or an absence must strip comments in its
  first draft.** This has now bitten three separate sessions: a
  `wp_check_password` in a docblock, a `get_defined_vars()` in a docblock, and a
  `data-rnm-close` in a comment explaining the attribute. Writing the convention
  down has not been enough — build the stripper into the check template.
- **Delegate in the default case; rebuild only what core has no filter for, in core's
  shape, through core's filters — and render core beside the rebuild to prove it.**
  A site logo linked home *is* `get_custom_logo()`, which carries the
  `unlink-homepage-logo` theme support, `aria-current`, the alt fallback and the two
  filters logo plugins hook. Only a different link — which core cannot be told —
  rebuilds the markup, and the rebuild applies `get_custom_logo_image_attributes` and
  `get_custom_logo` with core's arguments. `general-template.php` loads standalone, so
  `test-site-logo.php` renders core's real function and asserts the two `<img>` tags
  are byte-identical, with a third-party filter on each hook taking effect in every
  link mode. "Mirrors core" stops being a claim.
- **Prove a new executed test can fail by mutating a scratchpad copy, not the working
  tree.** `rsync -R` the test and the handful of files it loads into a scratch
  directory (the test resolves the plugin from its own path, so the copy is
  self-contained), break one thing per copy with `perl -0pi`, and run each. W-32's
  68-assertion test passed on its first run, which proves nothing until six mutants —
  delegation removed, restore removed, `<img>` class changed, duplicate-link hiding
  off, tag whitelist drifted, a custom property renamed — each failed it. Confirm the
  mutation actually applied (`grep -c`) before believing a pass.
- **A second link to the same place beside the first is a tab stop to remove, not a
  link to delete.** A site title next to a linked logo keeps its link for the mouse
  and gets `aria-hidden="true" tabindex="-1"` — the logo's alt text already names the
  link, and hiding needs both attributes, because a focusable element inside
  `aria-hidden` is its own accessibility failure. The moment the logo is absent or
  unlinked, the title is the only link and nothing is hidden.
- **Build `rel` from a list.** Several older templates write `target="_blank"
  rel="noopener"` and `rel="nofollow"` as two separate strings, so the second silently
  replaces the first. `LinkFns::attributes()` is the shape (extracted from the Site Logo in W-33).
- **Use logical values in a `selectors_dictionary`.** Elementor's generated CSS is not
  run through the RTL build, so `text-align: left` from a control stays left on an RTL
  site. `start` / `end` and `flex-start` / `flex-end` follow the document direction
  without help.
- - When a widget family renders something the harness cannot see, extend the harness:
  `render.php` carries per-family markers and `fixtures.php` the sample data. A render
  that reports `0 cards` because the marker is product-specific looks exactly like a
  broken widget.
- **A post-context widget's "current post" is the loop post, the queried object, or
  the editor's switched global — never just `$post`.** On an archive, outside the loop,
  WordPress has already pointed the global at the first post of the list, so a header
  template reading it shows an arbitrary post's title. On a singular page prefer
  `get_queried_object()` to the global, which a sidebar loop that skipped
  `wp_reset_postdata()` leaves elsewhere. The editor's ajax re-render is singular too:
  `Widgets_Manager::ajax_render_widget()` runs `query_posts( [ 'p' => <document> ] )`
  first. **The post family's foundation is `Helper\PostFns` (`resolve_post()`,
  `with_post()`, `current_document_id()`, `editor_notice()` / `no_post_notice()`) +
  `FieldsTraits\PostSourceTrait` + `components/_post-notice.scss`**, extracted in
  W-34. A new post widget uses all three; its template calls `PostFns::resolve_post()`
  itself so the executed test can render the template with only WordPress loaded.
- **Output someone's title through their function and kses, not `esc_html()`.**
  `get_the_title()` carries `the_title` and core's Protected:/Private: prefixes; titles
  legitimately hold `<em>`/`<br>`, so `esc_html()` would print the tags as text. When
  the widget wraps that markup in its own link, remove `a` from the allowed tags — an
  anchor inside an anchor makes browsers close the outer link early.
- **An executed test that reaches kses needs more than `kses.php`.** Current WordPress
  parses attributes with `WP_HTML_Tag_Processor`, which `kses.php` does not load; require
  `class-wp-token-map.php` and the `html-api/` files up to the tag processor in
  `wp-settings.php` order, guarded with `is_file()`. `absint()` lives in `load.php`,
  which does not load standalone — stub it with core's one-line body.
  `test-post-title.php` has both.
- **An extraction out of a widget that has an executed test is proven by diffing the
  test's output.** Save the full output before, extract, re-run, `diff`. W-33 moved
  `SiteLogoFns`' link builder into `LinkFns` with the site-logo test's 68 lines
  byte-identical — cheaper than, and as strong as, the compiled-CSS diff.
- **A widget that renders a post's content owns recursion — do not lean on
  Elementor's guard.** `get_builder_content_for_display()` refuses only when
  `get_the_ID()` equals the target, which blocks a header template showing the post the
  page is about and misses B-embeds-B rendered from page A (the global stays A all the
  way down). `PostContentFns` keeps a render stack **seeded with the host document**,
  because Elementor switches the current document for every nested render — without
  the seed, A → B → A renders A inside itself once. Cut the stack back in a `finally`,
  or one throwing filter refuses that post for the rest of the request.
- **A stub has to model the state change the code under test reacts to.** The Post
  Content test's Elementor stub first ignored `switch_to_document()`, so the A → B → A
  case was caught by the host check and a mutant that deleted the host seed *passed*.
  When a mutant survives, suspect the stub before deciding the code is redundant.
- **A comparison of two empty sets passes.** A single-line `grep -o` for
  `add_control( 'id'` — where the id sits on the next line — found 0 control ids before
  and after the W-34 extraction and reported "identical sets". Assert the sets are
  non-empty; use a multi-line regex (Python's `re`) for anything Elementor-shaped.
- **These shells are zsh: an unquoted `$FILES` is one word.** A mutation script looping
  `for f in $FILES` copied nothing and reported every mutant as "did not apply". Use an
  array (`FILES=( … )`, `"${FILES[@]}"`), and treat "did not apply" as a broken
  harness, not a result.
- **Read the other plugin's priority constant before working around its ordering.**
  A "restore Elementor's removed content filters" workaround was written for W-34 on
  the belief that Elementor's `the_content` filter runs last; it is priority 9
  (`Frontend::THE_CONTENT_FILTER_PRIORITY`), before `wpautop`'s 10, so Elementor's own
  restore already lands in time. The workaround was deleted before it shipped.
- **A control over somebody else's text has to know which path that text takes.**
  WordPress has two excerpts: with no manual one, `wp_trim_excerpt()` builds and
  trims it at the `excerpt_length` / `excerpt_more` filters; with a manual one it
  returns the string untouched and consults neither. So the obvious Length
  control — filter `excerpt_length` — silently does nothing on exactly the posts
  whose author bothered to write an excerpt. Branch on `has_excerpt()`: the
  filters for the generated path, `wp_trim_words()` afterwards for the manual
  one. Ask where the value you want to influence is *actually* decided before
  reaching for the filter named after it.
- **Do not re-trim what the platform already trimmed.** `wp_trim_words()` runs
  `wp_strip_all_tags()` whether or not it shortens anything, so a "just trim it
  again to be sure" pass silently flattens markup a later filter had added. The
  two branches above are not an optimisation; they are the behaviour.
- **A surviving mutant can be the fixtures' fault, not the assertions'.** Two of
  W-35's eighteen passed at first: "trim on both branches" and "password guard
  removed" were *behaviourally identical* on the posts the test had. The fix was
  a post whose excerpt is generated but carries markup from a later filter, and
  a post that is both protected and has a manual excerpt. When a mutant
  survives, ask what input would tell the two versions apart before concluding
  the code is redundant — the same lesson as W-34's stub, one layer out.
- **An accessible name that must *add* to the visible text is a hidden span, not
  an `aria-label`.** Every Read More in a loop says the same thing, so the post
  has to be in the name — but `aria-label` replaces the visible text, and voice
  control then has nothing to match when someone says "click Read More". A
  visually hidden span (the clip-rect pattern, never `display: none`, which
  takes it out of the accessibility tree too) appends instead. Say so in the
  controls, since it is invisible in the preview.
- **"On the same line as the last paragraph" is a markup decision, not a CSS
  one.** An element that is a sibling of a block cannot join that block's last
  line whatever its own `display` is. Render it *inside*, after the last
  paragraph, and make that paragraph `display: inline`; render it outside when
  it should have its own line. One partial `require`d from both places, and the
  wrapper carries the class, so the stylesheet can key the paragraph's display
  on it.
- **Some of WordPress cannot be loaded beside a harness that stands in for it.**
  `query.php` defines the query conditionals and the postdata functions an
  executed test has to stub, so requiring it is a redeclare fatal. Where only
  one function from such a file is needed — `generate_postdata()`, which is all
  `get_the_content()` asks for — define that one and leave the file alone.
- **The post family's link resolver is `PostFns::post_link()`** (with
  `PostFns::LINK_MODES`), extracted from `PostTitleFns` in W-35 when the Post
  Excerpt's Read More became the second one. `PostTitleFns` is now just
  `title_html()`. A third post widget offering "nothing / the post / a custom
  URL" uses it and `LinkFns::attributes()`, and adds nothing of its own.
- **Two WordPress functions that return the same image are not the same call.**
  `get_the_post_thumbnail( $post, $size )` fires
  `begin_fetch_post_thumbnail_html` / `end_fetch_post_thumbnail_html`, and core
  uses exactly that pair to add and remove the filter that appends
  `wp-post-image`. `wp_get_attachment_image( get_post_thumbnail_id( $post ) )`
  returns the same picture with that class missing, so every theme rule,
  lazy-loader and CDN plugin keyed on it stops matching — silently, and only on
  somebody else's site. Before picking the "simpler" of two core functions, look
  at what the longer one fires on the way through.
- **`$attr` on `wp_get_attachment_image()` replaces, it does not merge.** The
  call is `wp_parse_args( $attr, $default_attr )`, so passing `class` deletes
  core's `attachment-{size} size-{size}` — the classes themes size images with.
  Pass no attributes and style a wrapper instead; a widget almost never needs to
  name the image itself.
- **Ask a filter, not a conditional, whether there is content.** `has_post_thumbnail()`
  is false for a post whose image a plugin supplies through `post_thumbnail_html`
  — a filter that fires even with a thumbnail id of 0, on purpose. Calling the
  render and testing what came back covers both; testing the conditional first
  paints your fallback over somebody else's default. The same shape as the
  excerpt's two branches: find out where the value is really decided.
- **A `<figure>` without a `<figcaption>` is a grouping that says nothing.**
  Pick the wrapper tag from whether the caption came back empty — and note that
  a tag derived from *content* rather than from a stored setting needs no
  whitelist, unlike every tag control in this project.
- **Clip the zoom on the frame, not the image.** Border, radius and
  `overflow: hidden` belong on the element wrapping the image; a radius on the
  image alone leaves a scaled image spilling past the corners. `line-height: 0`
  on that frame is what removes the inline gap under an `<img>` that the
  template's own whitespace leaves.
- **Move a box with auto margins, not `text-align`.** When the thing being
  aligned is a block with a width of its own, `margin-inline: <start> <end>`
  through a `selectors_dictionary` is the control that works, and it follows the
  document direction for free. The proof it is all logical: the widget's
  `-rtl.css` comes out byte-identical to its `.css`.
- **`aspect-ratio: auto` is a real value.** An "Original" option in a ratio
  control can therefore be the stylesheet's own default rather than a missing
  declaration — no `condition` on the property, and no
  invalid-at-computed-value trap.
- **A mutant that only a direct call can kill is telling you the guard is for
  the next caller.** `esc_url()` inside `FeaturedImageFns::link()` is
  unreachable through the template, which escapes earlier. That is not a reason
  to delete it; it is a reason to assert it against the method itself. Decide
  which of the two the survivor means before touching the code.
- **A control that reads a key off a user is a credential leak waiting to
  happen.** `get_the_author_meta()` maps `pass`, `email`, `login`,
  `activation_key` and `status` onto the `user_*` columns of the user row, so a
  free-text field key can print `user_pass`, or a live `user_activation_key`,
  on a public page. Any widget reading an arbitrary user field must go through
  `AuthorFns::field()`, which refuses both spellings of each of those,
  `is_protected_meta( $key, 'user' )` and anything non-scalar. The same
  question is worth asking of every "read whatever key the editor typed"
  control: what does the function you are delegating to *also* reach? (W-38.)
- **Read what a core counter counts before showing the number.**
  `count_user_posts()`'s `$public_only` defaults to `false`, and
  `get_posts_by_author_sql()` then includes private posts for whoever can read
  them — so the page says one number to an editor and another to a visitor, and
  whichever of them warms the cache decides what everybody sees. Pass `true`.
  A number that changes with the viewer is a bug even when neither number is
  secret. (W-38.)
- **Two core image functions, two opposite conventions for `class`.**
  `get_avatar()` *merges* the class argument into its own `avatar avatar-{size}
  photo`; `wp_get_attachment_image()`'s `$attr` *replaces* core's classes. Check
  which one you are in before passing a class, and assert it — the failure is
  invisible locally and breaks somebody else's theme rules.
- **A core function that returns `false` is not a core function that returns
  `''`.** `get_avatar()` answers `false` when Settings → Discussion has avatars
  off, and `force_display` would override a site-wide privacy decision a widget
  has no business reversing. Normalise to `''` in the helper, and make the
  editor notice say *which* of "no picture" and "no avatars on this site" it
  is — they need different advice.
- **`wp_get_user_contact_methods()` is empty on current WordPress.** Core
  registers none; the entire list comes from the `user_contactmethods` filter
  that Yoast, Jetpack and themes add to. A select built from it is an empty
  control on a plain site, so take a free-text key and *name* what is
  registered in the description instead. And expect the values to be
  inconsistent: some plugins store a URL, others a bare handle or `@handle`.
  Use the value when it has a scheme, substitute it into the row's own URL
  pattern when it does not, and drop the row when there is no pattern — a link
  to nowhere is worse than no link.
- **`str_replace( '%s', … )`, not `sprintf()`, for any pattern a user typed.**
  A `%` in a label ("100% of %s") or in a social handle makes `sprintf()` throw
  on PHP 8. The placeholder is a convenience, not a format string.
- **`rel="me"` means "the same person, somewhere else".** It belongs on links
  to a profile on another site, not on a link to an archive on this one — which
  is why `AuthorFns` has `archive_link()` beside `profile_link()`. An internal
  link also never wants `target="_blank"`: the visitor is not leaving.
- **When several elements can link to one place, work out which links exist
  before printing any of them.** Only the first *named* one may stay in the tab
  order; the rest keep their anchor and take `aria-hidden` + `tabindex="-1"`.
  The subtlety is what "named" means: an avatar's `alt` is rightly empty while
  the name is beside it, but a *linked* avatar with `alt=""` and nothing named
  after it is a link with no accessible name — worse than the repetition. Let
  the alt carry the name in exactly that case, and derive the duplicate marking
  from whether the alt came out empty. (W-38.)
- **A surviving mutant can mean the argument is dead, not that the test is.**
  W-38's name link was passing a `$duplicate` flag that the structure made
  permanently false; the mutant deleting it survived because nothing could tell
  the two apart. The fix was to delete the argument and write the invariant
  beside it, not to invent a fixture that justified keeping it. Ask "what input
  distinguishes these?" first — if the answer is "none, and here is why", the
  code is the thing to change.
- **`wp-includes/pluggable.php` loads standalone**, given `is_wp_error()`,
  `get_comment()` and the two avatar data helpers as stubs, on top of
  `plugin.php` / `functions.php` / `formatting.php`. So `get_avatar()`,
  `wp_mail()`, `wp_redirect()` and the rest of core's pluggable layer can be
  *executed* in a test rather than described. `http.php` (for `wp_parse_url()`)
  loads on its own too. The standalone-loadable list this project has found so
  far: `plugin.php`, `functions.php`, `compat.php`, `utf8.php`,
  `formatting.php`, `kses.php` (+ the `html-api/` files), `general-template.php`,
  `author-template.php`, `comment-template.php`, `meta.php`, `http.php`,
  `pluggable.php` and core's `Walker_Nav_Menu`.
- **A shell mutation harness is better written in Python than in zsh.** W-38's
  first attempt lost `$key` and `$value` to shell interpolation inside the
  `perl -0pe` expressions and reported 19 of 25 mutants as "did not apply" — a
  broken harness that looks exactly like a thorough one if you do not read it.
  Literal string replacement in Python, with an assertion that the file
  actually changed, has no quoting layer to get wrong. (The older note about
  zsh arrays still stands; this is the layer above it.)
- **The undo for a core template function belongs in its own class, not in the
  widget family that needed it first.** `WooFns::with_product_comments()`
  carried the whole `comments_template()` restore for three sessions; the
  moment a *post* widget needed the same list put back, the half that is about
  core moved to `Helper\CommentScope` and the half that is about WooCommerce
  stayed. The give-away is that the restore was orthogonal to what stood the
  post up — `with_product()` on one side, `PostFns::with_post()` on the
  other. Same shape as `HookScope`. (W-39.)
- **Have the test parse the core function whose side effects you are undoing.**
  `CommentScope::WP_QUERY_PROPS` is compared against every `$wp_query->… =` in
  core's `comments_template()` body, and the globals it declares against the
  ones it actually assigns. A WordPress release adding a seventh thing to write
  then fails the check instead of corrupting the page around the widget
  silently. This is cheap — one `preg_match_all` over
  `file_get_contents( $wp . '/wp-includes/…' )` — and it is the only defence
  against a restore that was complete when it was written. (W-39.)
- **Ask what fills the global the core function you want to call reads from.**
  `wp_list_comments()` returns early on an empty `$wp_query->comments`, and
  only `comments_template()` fills it — along with the `comments_array` filter,
  `max_num_comment_pages`, the threading and paging settings, the visitor's own
  unapproved comment and `cpage`. Calling the inner function with a list
  fetched yourself compiles, renders something, and quietly loses all of that.
  The right move was to run the real entry point and swap *which template it
  includes* through its own filter, which is what WooCommerce does for reviews.
- **A core renderer whose markup depends on `add_theme_support` has to be
  pinned.** `wp_list_comments()` defaults `format` to
  `current_theme_supports( 'html5', 'comment-list' ) ? 'html5' : 'xhtml'`, and
  the two emit different class names — so a stylesheet written against one
  silently misses on half of all sites. Pass the format explicitly when you own
  the layout, and make the test's fixture theme support *neither*, so an
  unpinned version fails rather than passing by luck. Same family as the
  product gallery's theme-support gating.
- **Check whether core's own template function makes the security check you
  are assuming.** `comments_template()` does **not** check
  `post_password_required()` — the theme's `comments.php` is what conventionally
  does. Render your own template in its place and you have quietly published
  the replies to a post nobody may read. Ask "which layer was doing this?"
  before replacing a layer.
- **`wp-includes/comment-template.php`, `class-walker-comment.php` and
  `class-wp-walker.php` load standalone**, so `comments_template()`,
  `wp_list_comments()`, `Walker_Comment` and `comment_form()` can all be
  *executed* against fixtures — only the database layer (`WP_Comment_Query`,
  `get_post()`) and a dozen link/nonce builders need stubbing, and `get_option()`
  goes through the generic `pre_option` filter rather than being redefined. A
  fake theme written to `sys_get_temp_dir()` with a `register_shutdown_function`
  cleanup gives the "theme's own template" path something real to include.
- **A test that only proves a tie does not prove a priority.**
  `HookScope::value()` defaults to priority 20 so a comment plugin's
  `comments_template` filter loses; the first assertion used a plugin at
  priority 10, which loses to *any* filter added later at 10 — so the mutant
  that dropped the priority to 10 survived. Assert against a hook registered
  at a priority **between** the default and yours.
- **When a mutant proves a guard cannot fail, delete the guard.** The bundled
  comment template had an `is_singular()` check in front of
  `paginate_comments_links()`; core returns nothing there anyway and the
  empty-result check already kept the `<nav>` off the page, so no input could
  tell the two versions apart. The comment explaining *why* core returns
  nothing stayed — that is the part a future reader needs. (Third time this
  has come up: see the Featured Image's `esc_url()` and the Author Box's dead
  `$duplicate`. Decide which of the three the survivor is.)
- **A mutant that edits only a comment is a broken harness, not a survivor.**
  One of W-39's thirty-three replaced a `} finally {` block whose only
  difference from the replacement was the comment inside it, and reported
  "SURVIVED". Check that the mutation changes *code* — strip comments from both
  sides before comparing, or pick anchors that contain none.

## Known issues, not caused by this work

- **`assets/fonts/lucid/lucide.css` does not exist**, but
  `Controllers\ScriptController` enqueues it on every admin page
  (`ScriptController.php:108`). `assets/fonts/` is *not* gitignored — unlike
  `assets/css/` and `assets/js/` — and no build script writes it, so this is a
  missing file rather than an unbuilt one. Every widget in this plugin returns
  a `lucide-*` icon name from `get_icon()`, so every icon in the Elementor
  panel is presumably blank and the stylesheet 404s. Found while trying to
  check W-38's `lucide-user-round` against the font; it is pre-existing and
  affects all ~120 widgets equally, so it is a release/packaging question
  rather than a widget one. The names follow lucide's own kebab-case
  (`UserRound` → `lucide-user-round`, as `ImagePlus` → `lucide-image-plus`),
  which is all a new widget can go on until the font is there.

- **`raw-addons-pro/templates/elementor/site-logo/style-1.php` calls
  `raw_addons_site_logo()`, which is defined nowhere in either plugin**, so anything
  rendering that template fatals. The roadmap's "pro has only a template" for W-32
  referred to it; it was not used as a starting point, and nothing in the pro plugin
  appears to render it. Left alone — it is the pro repo's to delete or fix.
- The free plugin has **no `readme.txt`**, so there is no changelog to record widget
  additions in. Creating one is a release decision, not a widget-session one.
- `raw-addons-pro/src/js/frontend/scripts.js:39` has a stray `console.log('asdfasdf')`
  firing on every page load.
- `check-controls.py --all` reports **38 problems** across the older widgets: 5
  duplicate control ids and 33 dangling conditions. (An older note here said
  "~49 duplicate ids"; that was wrong on both the count and the split, and 12 of
  the reports it counted were repeater false positives the checker no longer
  makes.) Three separate causes, all pre-existing and each its own task:
  widgets registering through `$object->add_control()` rather than `$this->`
  (`Projects`); control ids built by string concatenation (`SectionTitle`'s
  `$id . '_enable_animation'`), the same limitation the "do not register
  controls in a loop" convention describes; and at least one genuine dangling
  condition plus a duplicated array key in `PricingTable`'s `is_featured`. (The `is_featured` conditions were repointed to `enable_badge` in the visual pass, 2026-09-29; `icon_type` is still dangling.)
  This is why the checker defaults to the widgets changed in the working tree.
- **The product card-list widgets still duplicate their layout *controls*.**
  Grid, Carousel, Filters and Related each register their own `layout` /
  `columns` / gap / `equal_height` section. The *CSS* was extracted in W-18
  (`_product-grid-layout.scss`), and the controls genuinely differ at the edges —
  the carousel has slides-per-view, the filters a sidebar width — so only the
  identical parts moved. A trait taking the differences as arguments would
  remove maybe 60 more lines across four widgets; worth doing with a browser
  available, not blind.
- ~~`check-grid-collapse.py --all` reported the **Video** v3 text bar keeping
  column 2 below 768px~~ — fixed in the Video visual pass (2026-09-29);
  `--all` is clean. The checker reads `grid-column`/`grid-row`, not the
  `grid-area` shorthand — write resets longhand.

- **Vertical-only DIMENSIONS controls whose selector uses all four sides never
  output CSS.** With `'allowed_dimensions' => 'vertical'` the editor only fills
  TOP/BOTTOM, so `margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} …` has an empty
  placeholder and Elementor (`core/files/css/base.php`) throws and drops the
  whole rule. Use Elementor core's form: `margin-top: {{TOP}}{{UNIT}};
  margin-bottom: {{BOTTOM}}{{UNIT}};`. Fixed in `SectionTitle` (visual pass);
  still present in `PostReadMoreTrait`, `Projects`, `InfoBox` (×3),
  `PricingTable` and pro `AnimatedCounter`.
- **The plugin's global grid (`src/sass/base/_grid.scss`, in `style.css`) styles any
  `.col-N` / `[class^='col-']` site-wide** — `max-width`, gutters, `margin-bottom`. WooCommerce
  names its two-up halves `.col-1` / `.col-2`, so Woo's own checkout / my-account pages are
  hit too, not just our widgets. Our Woo page widgets reset it in `_woo-page.scss`; the global
  grid itself is untouched (scoping it is a product decision — who uses `.col-N` markup?).
- **WooCommerce page shortcodes wrap their output in an inner `div.woocommerce`.** A grid on
  our wrapper sees one child; the grid host must be `> .woocommerce` (Cart Page), or an
  element inside the form (Checkout). Hide its clearfix `::before/::after` — pseudos with
  `content` are grid items and each costs a row gap.
- **Astra replaces WooCommerce's three stylesheets** (`woocommerce-layout/-smallscreen/-general`)
  with its own `*-grid.min.css`, which lack some core rules (e.g. the password show/hide
  toggle) that Astra re-adds only on the real Woo pages. A Woo template rendered by a widget
  on an ordinary page loses them — port the rule under our wrapper (`_woo-page.scss`).
- **Astra styles every `<button>` white-on-blue, hover and focus included.** A widget using a
  `<button>` as a tab title, thumbnail or toggle with only `background: none` ends up white
  text on a white page. Reset `color: inherit` (and bg/border) in the rest, `:hover` and
  `:focus` states — found on Product Tabs titles and Product Images thumbs.
- **A shared component's rules are emitted again in every widget stylesheet that `@use`s it.**
  When two such widgets share a page, the *later* file's copy wins ties — so a widget that
  overrides a component rule at equal specificity loses on some pages and not others (Nav Menu's
  toggle showed on desktop once Mobile Menu's CSS loaded). Override one class heavier.
- **Pro's GSAP libs were deleted in pro commit `fff7179`** while `ScriptController` still
  enqueues `assets/lib/gsap/*.min.js`; restored (untracked) in the Animated Counter pass —
  commit them in pro, or every ScrollTrigger widget silently stops animating.
- **Screenshotting GSAP/ScrollTrigger widgets:** the test tab is a background tab, so rAF is
  throttled and tweens sit mid-flight; ScrollTrigger also restarts them. Freeze first —
  `ScrollTrigger.getAll().forEach(s=>s.disable(false))` then set every tween's
  `progress(1)` and `pause()` (in the iframe's window).
- **Never put a clearfix on a grid or flex container.** Themes give `.clearfix` a
  `::before`/`::after` with `content`, and those are grid/flex items — they take a cell and
  shift everything after them (Post Flex). Same for any `::before`/`::after` with content.
- **Pro `assets/css/style.css` cannot be rebuilt in this environment** (pro has no
  node_modules; free's toolchain lacks pro deps). Per-widget pro CSS can:
  `cd ../raw-addons-pro && node ../raw-addons/scripts/build-widget-css.js --root .`.
- **Recurring widget-SCSS bugs from the visual pass** — check for these first:
  (1) Elementor inline-SVG icons have no intrinsic size and collapse to 0×0 in a
  flex parent — give `svg` `width/height: 1em; fill: currentColor` (Fun Factor,
  Image Hover Effect); (2) rules nested as `.raw-addons-x { .x-wrap {…} }` when the
  root element *is* `.x-wrap` never match (Scrolling Image lost `overflow:hidden`);
  (3) marquee copies animating `-50%` of one copy instead of `-100%` (Text Scroll,
  Scrolling Image); (4) a control `default` that overrides per-layout sizes — drop
  the default and route the control through a CSS variable with a per-layout
  fallback; (5) "diagonal" clip-path wipes that are actually horizontal;
  (6) labels absolutely placed outside an `overflow:hidden` item never show —
  clip the img (`border-radius: inherit`) instead; (7) layouts that read a
  per-item custom property the template only emits for some layouts.
  (8) a widget `img`/`select` rule at (0,1,1) loses to Astra's `.entry-content
  img { height:auto }` on source order — scope it one class deeper; (9) sticky
  or fixed UI at `top:0` hides under the admin bar — use
  `var(--wp-admin--admin-bar--height, 0px)`; (10) `overflow:hidden` on an
  ancestor silently disables `position:sticky` — use `overflow: clip`.
  (11) a template that calls `wp_enqueue_script()` during render works on the
  frontend but not in the editor preview (ajax render) — register the handle in
  `ScriptController` and return it from `get_script_depends()`.
  (12) bare `<i class="fab fa-…">` icons render empty — Font Awesome is not
  loaded on this site (inline-SVG icons experiment); render them through
  `\Elementor\Icons_Manager::render_icon( [ 'value' => …, 'library' => 'fa-brands' ] )`
  and size `svg` at 1em. (All social-feed widgets fixed in the 2026-10-06 visual pass.)
  (13) a Swiper inside a flex item needs `min-width: 0` (row) or a stretched
  width (column) — otherwise it measures its own wrapper and grows to tens of
  thousands of px, which can freeze the browser tab; (14) a `<button>` used as a
  nav item inherits Astra's white button text and padding — set both on it.
  (14b) **mobile section overlap from Elementor's column-wrap containers.**
  Elementor sets `.e-con { --flex-wrap-mobile: wrap }`, and in a wrapping
  column Chrome sizes the line from the widget's fit-content width before
  stretching it — square card images then grow after the height is fixed and
  the last row spills into the next section. Only shows on a *fresh* load (any
  later style injection re-lays it out and hides it — measure before poking).
  Fix as Elementor does for video/maps/swiper:
  `.e-con .elementor-widget-<name>:not([class*='elementor-widget__width-']) { width: 100% }`.
  Found on Wishlist (2026-10-11); Product Grid did not reproduce.
  (14c) Theme `select { width: 100% }` (Astra) stretches inline toolbar selects
  (sort dropdowns) onto their own line — give them `width: auto`.
  (15) a "Columns" control that writes `grid-template-columns` straight onto
  the grid out-specifies the SCSS tablet/phone media queries (3 columns at
  375px) — have it set a `--x-cols` variable the grid reads.
  (16) chart "palette" layouts (pastel/vivid/neon/dark) do nothing once the
  user sets per-series colours — the palette is only a fallback — so they need
  a non-colour difference too (tint the colours in use, borders, markers,
  grid shape). Charts mount via IntersectionObserver on the first paint and
  animate slowly in a background tab: screenshot once, then
  `chart.options.animation=false; chart.update()` before judging.
  Widgets sized in `vh` or driven by scroll position (Multi Scroll, Scroll
  Tabs, Scroll Sequence) must be tested in an iframe the size of a real window,
  scrolled from inside (`contentWindow.scrollTo` + a `scroll` event).
  RawTest images (66–69) are flat colours, so zoom/parallax/split effects are
  invisible on them — use a photo such as `uploads/2026/01/hoodie-with-logo-2.jpg`.
- **The MCP tab can get frozen as a background tab** (visual pass, 2026-10-06): sync JS
  keeps working but `await fetch`, timers and iframe `onload` never resolve, so every
  `javascript_exec` with an `await` times out at 45s. Do not `await` in-page: use the
  `computer wait` action between steps, and load the checker with a *synchronous* XHR
  (`x.open('GET', url, false)`) then `w.eval(x.responseText)`. If even that throws a
  NetworkError, close the tab and open a fresh one.
- **API-fed feed widgets** (Instagram; likely Facebook/Twitter-X feeds): seed the widget's
  own transient with fake posts under a fake token (`dev.sh wp eval-file`) rather than
  judging ten identical placeholders. See the Instagram Feed note in VISUAL-TEST.md.
- **Every product widget's stylesheet repeats the whole shared card CSS**
  (`components/_product-card.scss` is `@use`d by grid, carousel, filters,
  related, wishlist), and Elementor loads all of them on a page that has any
  product widget. So a widget-specific override of a card rule at equal
  specificity loses to whichever sibling stylesheet loads later — add a class
  (e.g. `.raw-addons-product-carousel.raw-addons-product-scope.layout-4`).
  Found in the Product Carousel visual pass, 2026-10-06.
- **Visual pass browser notes** (`/test-next`): `resize_window` does nothing when
  the Chrome window is maximised — load the test page in a same-origin iframe of
  the target width instead. `window.scrollTo` / `scrollIntoView` do not move the
  Astra page; use wheel scroll, or scroll the outer page when using the iframe.
  Never cache-bust with `?m=` — it is WordPress's archive-month query var and
  404s the page. `assets/blocks/main.js` 404s until `npm run build` runs
  (Gutenberg build, not a widget fault).

- **Other plugins' global CSS reaches into our widgets.** Found in the Slider
  visual pass: The Post Grid ships `.zoom-in, .scale-up { opacity: 0 }` and some
  plugin's `style.css` gives every `[class*=" col-"]` a 30px bottom margin. Never
  emit a bare utility-looking class (`zoom-in`, `fade`, `active`…) as a *value*
  — prefix it (`rawadd-bg-zoom-in`) — and reset margins on any `col-*` we style.
- **Widgets that use `ButtonTraits` and also declare their own `layout` control
  collide** — the trait registers `layout` too. Elementor keeps the first and
  prints a "Cannot redeclare control" notice on every page (Slider today). The
  control checker cannot see it because the trait registers through
  `$object->add_control()`.
- **Visual harness:** option keys that look numeric come back from `array_keys()`
  as ints; `visual.php` casts them back to strings, because widgets compare
  strictly (`'3' !== $layout`). Pages saved by Elementor always hold strings.
  Also, `computer` `scroll_to` / ref-clicks call `scrollIntoView`, which scrolls
  an `overflow: hidden` slider sideways (`scrollLeft`) — click sliders by
  coordinates, or reset `scrollLeft = 0` before judging a screenshot.

- **Patterns from the Info Box visual pass — look for them in other widgets:**
  a Style-tab *Hover* tab whose selectors lack `:hover` (the "hover" values
  silently overwrite the normal state); a control value echoed as a class
  (`'readmore ' . $button_style` → `btn`) while the SCSS styles a different
  name (`.raw-btn`), so two options render identically; and "show on hover"
  UI with no `@media (hover: none)` fallback, invisible on phones.
  `grep -n "_h'" -A12` over a widget's hover tab finds the first quickly.

- **An icon rendered inside `.elementor-icon` ignores its wrapper's colour and
  size**: Elementor's frontend sets `.elementor-icon { color: #69727d;
  font-size: 50px }`. A widget that styles the *wrapper* (Testimonial's
  `.rawadd-tm-quote-mark`) must add `.wrapper .elementor-icon { color: inherit;
  font-size: inherit }`, or every colour/size it sets is silently dead.

- **The frontend `icon-*` icon font is not in the plugin at all** (wider than the
  admin `lucide.css` note above): `icon-user`, `icon-calendar`, `icon-folder`,
  `icon-angle-left/right` have no @font-face or rules anywhere, and there is no
  `assets/fonts/` directory. Post meta icons and the post filter's prev/next
  buttons render blank. Packaging question, not a widget fix.
- **Pro Post Slider fatals on render**: `PostSliderRenderer` calls
  `RawAddonsPro\Helper\Fns::class_list()`, which exists only in the free
  `RawAddons\Helper\Fns`. Found while regression-checking Post Grid.
- **Two more patterns from the Post Grid visual pass**: option *values* with
  typos (`tow-line`, `zoon-in`) used as classes while the SCSS spells them
  correctly — fix in CSS (accept both), never rename a saved value; and
  singletons that take settings (`AjaxFilter::instance( $settings )`) — the
  first widget on the page wins for all.
- **Term image/colour meta keys differ between the plugins.** Pro's
  `Hooks/TaxonomyHooks.php` saves `rawadd_tax_color` / `rawadd_tax_image`; the
  free plugin read `raw_addons_tax_*`, so a colour or image set on a category
  never reached the front end. Category Block now reads `rawadd_tax_*` with the
  old key as fallback (visual pass, 2026-09-29). **Still wrong in
  `Modules/PostMeta.php::posted_in()`** — category colour pills on post meta.
- **Style-control defaults that restate the base CSS silently override
  every layout.** Elementor prints a control's `default` on every widget
  instance, at (0,3,0)+ specificity — so `title_color: #fff` beats a layout's
  own dark title, `video_height: 480` beats every per-layout height *and* the
  mobile heights. Found on Video (10 controls). The fix that keeps the control
  useful: no default, `selectors` write a custom property on the widget root,
  and the SCSS reads it with each layout's fallback —
  `color: var(--x-title-color, #0f172a)`. Look for it on any widget whose
  layouts differ in colour or size.
- **`.elementor img { height:auto }` (0,1,1)** beats a bare `.my-cover
  { height:100% }` (0,1,0). A cover image then takes its natural height; with
  `overflow:hidden` it just looks top-cropped instead of centred. Scope cover
  rules under the widget root.
- **An absolutely positioned grid child needs explicit end lines.**
  `grid-column: 1` is `1 / auto`, and for an abspos child `auto` is the
  container's padding edge, so it spans the whole grid. Write `1 / 2`.
- **Themes style bare form controls.** Astra gives every `input`, `select`
  and `button` a `0 1px 2px` shadow (plus radius/background); inside a
  composite control — a pill search bar — that draws a box around each part.
  Reset `box-shadow` / `background` on the widget's own fields. (Ajax Search.)
- **Elementor renders icon-picker icons as inline SVG** (`<svg
  class="e-font-icon-svg">`, the "Inline Font Icons" feature, on here), not
  `<i>`. SCSS that sizes/colours only `i` leaves an unsized black SVG that
  can take its parent's height and crush the neighbouring text. Style
  `:is(i, svg)` and give the svg `width/height: 1em; fill: currentColor`.
  (Download; grep `\bi {` in a widget's SCSS to find others.)
- **`assets/images/` is not in the tree** (last touched in `b1b8185`). Every
  `raw-addons-image-select` layout picker points at
  `assets/images/layout/…svg`, so all layout thumbnails in the Elementor panel
  404. Packaging, not a widget fix. (Found on News Ticker.)
- **CSS written for a replaced jQuery plugin.** News Ticker's SCSS still hid
  the widget until the old `breakingNews` plugin revealed and laid it out;
  the native rewrite never did, so the widget was invisible. When a module's
  header says "replaces the old … plugin", check the SCSS for state classes and
  hidden-until-ready rules the old plugin used to drive.
- **`wp_kses_post()` strips inline SVG.** It has no `svg`/`path` in its
  allowlist, so any SVG echoed through it prints nothing. `Svg::get_svg()`'s
  echo mode did exactly that (fixed in the Video Button pass — use
  `Svg::allowed_svg_html()` with `wp_kses()`). A widget whose icon falls back
  to `<i class="icon-…">` is blank for the same reason as the post meta icons
  (the `icon-*` font is not shipped) — fall back to `Svg::get_svg()` instead.
- **Elementor's mobile containers wrap by default** (`--flex-wrap-mobile: wrap` on
  every `.e-con`). A wrapping flex column sizes each widget at fit-content first, so a
  widget whose cards have *no in-flow content* (an `aspect-ratio` box with absolutely
  positioned photo/info) collapses to ~0 height and overlaps the next element below
  767px. Fix as Elementor does for Video/Accordion: `.e-con > .elementor-widget-X,
  .e-con-inner > .elementor-widget-X { width: var(--container-widget-width, 100%) }`.
  (Team L3/L7.) Look for it in any card widget built from absolute layers.
- **Old `mew-` class prefix in frontend JS.** Widgets were renamed `mew-*` → `rawadd-*`
  but some `src/js/frontend/modules/*.js` kept querying `.mew-*`, so the JS silently did
  nothing (Skill Bars fill, Image Accordion click, Team/Testimonial slider, Image Grid
  filter/popup — all fixed 2026-10-04). `grep -rn "mew-" src/js` should stay empty.
- **`prefix_class` lands on the Elementor wrapper, not the widget's root element.**
  SCSS written as `.my-root.prefix-value` (or JS querying `.my-root.prefix-value`) never
  matches. Write `.prefix-value .my-root`, or echo the class onto the root in the
  template. (Flip Box never flipped because of this.) `grep -n "prefix_class"` a widget,
  then check its SCSS uses the class as an ancestor.
- **`Fns::get_template()` now also exposes `$settings`** (= the args array). 18
  templates (Promo Box, the charts, pricing/comparison tables, price menu, social
  share/icon, light box, the feed widgets…) read `$settings['key'] ?? fallback`, but
  get_template only `extract()`ed the args, so `$settings` was undefined and `??`
  silently rendered every setting as its fallback (verified on Promo Box: title and
  layout ignored). Fixed centrally 2026-10-04; those widgets will look different
  — i.e. finally honour their settings — on their visual pass.
- **Where SCSS lands**: `dev.sh build` compiles per-widget files in
  `assets/css/widgets/`, but partials `@forward`ed from `blocks/blocks-base.scss`
  (e.g. `_ajax-tab-filter.scss`) also go into `assets/css/style.css`, which only
  `npx wp-scripts build` rebuilds — and style.css is what the frontend loads.

## Test fixtures on the dev site

The demo author (whoever wrote `RawTest Classic Post`, normally the admin) has
their biographical info, website, `rawtest_twitter`, `rawtest_site` and a
protected `_rawtest_hidden` filled in by `fixtures`, because the Author Box
would otherwise have a name and nothing else to show. `fixtures` writes to that
real user account — it is the one thing in there that is not a `RawTest *`
object and not safe to simply delete.

`RawTest Classic Post` carries three comments (one a threaded reply) and the
excerpt post has comments **closed** with one already on it, both written by
`fixtures` for the Post Comments widget — without the reply the indent control
has nothing to act on, and without the closed post the "Comments are closed"
path is never on screen.

`RawTest *` products — `RawTest Canvas Tote` is the one the single-product
widgets point at, and carries three gallery images so the Product Images widget
has a strip worth clicking through plus four extra reviews spread across 5, 5, 3
and 1 stars so the Reviews widget's per-star breakdown is not a single bar, and
two upsells and two cross-sells so the Related Products widget can show all three
of its relations — `RawTest Variable Tee` (a variable product with a
`RawTest Size` attribute and three variations, for the add-to-cart form), the
`Raw Test Apparel` / `Raw Test Gear` categories and the `Raw Test Jackets` child
category, four placeholder images, and the page *RawTest Product Widgets*. `Raw Test Apparel` deliberately has a category thumbnail and
`Raw Test Gear` deliberately has none, so both the image and the WooCommerce-placeholder
paths are on screen. All recreated by `dev.sh fixtures` and safe to delete at any time. `fixtures`
does not recreate a product that already exists, so a change to its definition
normally only reaches a fresh site — the gallery is the one field it reconciles
on an existing product, because deleting eight products to pick up one extra
picture is a poor trade.

Blog categories `RawTest News`, `RawTest Guides`, `RawTest Travel`, `RawTest Food`
and `RawTest Design and Architecture` (created by `fixtures-posts.php`, WooCommerce not
needed) carry a category image in `rawadd_tax_image`, and `RawTest Guides` a colour in
`rawadd_tax_color` — for the Category Block. The long name is on purpose: it is what
breaks the tile layouts. Pass them explicitly to keep `Uncategorized` out:
`dev.sh visual raw-addons-category-block '{"category":["21","22","23","24","25"]}'`
(ids are this site's).

Note that the cart widgets on the demo page (mini cart, side cart, cart page)
show nothing until something is actually in the session cart — add a product
from one of the add-to-cart widgets higher up the page first.
- **Astra draws a grid on every table** (`table, td, th { border: 1px solid
  var(--ast-border-color) }`, cells `border-width: 0 1px 1px 0`). Any widget that
  renders a `<table>` inherits vertical rules and a table border unless it resets
  `border: 0` on `table, th, td` under its own wrapper and then sets its own lines.
  Found on Data Table; the comparison/pricing table widgets are likely affected too.
- **Visual pass: embedded PDFs break the browser harness.** A real PDF in an
  `<iframe>` loads Chrome's PDF viewer, after which claude-in-chrome detaches or the
  renderer stops answering. Point PDF/embed widgets at a same-origin HTML stand-in
  (`uploads/rawtest/pdf-stand-in.html`). Also: the Astra page ignores `scrollTo(0,y)`
  because of smooth scrolling — `scrollTo({ top: y, behavior: 'instant' })` after
  setting `documentElement.style.scrollBehavior = 'auto'` works directly on the page.
- **Elementor lazy-loads container backgrounds:** `.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded) *`
  gets `background-image: none !important` until its IntersectionObserver fires,
  which it often does not inside the test iframe. A gradient that "does not apply"
  below the third block is this, not the widget — add `e-lazyloaded` to every
  `.e-con` in the iframe before judging backgrounds.
- **Two bug shapes seen across the "creative" widget family (Animated Link, Creative
  Button):** (1) an "Accent / Effect Color" control with a default whose selectors
  target `::before`/`::after` of *every* layout — it paints pseudo-elements a layout
  uses for something else (a border, a gradient) solid. Emit a CSS variable instead
  (`--x-accent`) with no default and read it in SCSS. (2) A class that sits on the
  widget's *root* element written in SCSS as a descendant of the root class
  (`.raw-addons-x { .x-wrap {…} }` when the root is `class="raw-addons-x x-wrap"`) —
  the rule never matches; use `&.x-wrap`.
- **ICONS control defaults must use Elementor's library keys** (`fa-solid`,
  `fa-regular`, `fa-brands`), not `solid`. An unknown library renders the `<i>` but
  never enqueues Font Awesome, so the icon is blank on the frontend. With the inline
  SVG icon mode on, icons come out as `<svg>` with no size — style them `width/height:
  1em; fill: currentColor`. (`grep -rn "'library' *=> *'solid'" app` — fixed in
  Super Button and Fun Factor.)
- **Marquee/ticker loops (Logo Grid, Text Scroll):** a seamless loop needs (a) the
  translate to equal exactly one copy's width — `-100%` when each copy animates
  itself, `-50%` only when one track holds both copies — with spacing as trailing
  margin/padding, not `gap`; and (b) each copy wider than the widget, so short lists
  must be repeated server-side (scale the duration by the repeat so the speed setting
  still means the same thing). Check by pausing every animation at 0% and ~99.9% of
  its duration: the two frames must match.

- **`dev.sh visual` wrote switched-off switchers as `'no'` until 2026-10-12**, but
  Elementor saves `''`. Widgets that test a switcher with `! empty()` / `(bool)`
  (slick `dots`/`arrows` in `Fns::slick_args()` and `PostSliderRenderer`) rendered
  those "= no" blocks as *on*. Fixed in `visual.php`; switcher-off blocks in earlier
  passes may have been judged against the wrong state.
- **Slick arrows (`.slick-arrow`, `_slick.scss`) drew a solid square** — the mask
  `../images/arrow.svg` never existed. Now an inline SVG chevron (2026-10-12), so every
  slick slider's arrows changed appearance.

- **Form controls inside widgets lose to the theme.** Astra styles `input[type=text]`,
  `select` and `button` at (0,1,1) — border, radius, shadow, fixed height, hover
  background. A widget rule of one class (0,1,0) loses all of it. Prefix the control
  rules with the widget root class (`.rawadd-as .rawadd-as-input`) and reset
  `border-radius`, `box-shadow`, `margin`, `min-height`, plus `:hover`/`:focus`.
  (Advanced Search visual pass.)

- **Elementor icons render as inline SVG with no size.** With the inline-SVG icon
  experiment on (it is, here), `Icons_Manager::render_icon()` prints a bare `<svg>`
  that is 0px wide unless the widget CSS gives it `width/height: 1em;
  fill: currentColor`. A widget styled for `<i>` font icons shows nothing.
  (Advanced Toggle visual pass.)
- **Several pro widgets shipped without the JS their markup needs** (Advanced
  Toggle had none; Modal Popup's targeted different classes). When a variant's
  interactive state never appears, grep `src/js/elementor-features/modules/` for
  the widget's classes before debugging CSS.

- **Style-control defaults that flatten the layouts.** A colour/size control with a
  `default` emits its CSS on every widget instance, at Elementor's specificity, so
  it overrides each layout's own value — ten "styles" render as one. Seen on pro
  Content Switcher (Off/On colour, Switch Width) and Horizontal Timeline (Dot Color,
  Dot Size) and Business Hour (Today BG, Closed Color). Leave such controls default-less so the layout owns the look until the
  user sets a value.
