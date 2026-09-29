# Visual test queue

Worked through by `/test-next`, one widget per run. Regenerate with
`./features/new-widgets/dev.sh visual queue` — ticks and notes are kept.

`[ ]` not tested · `[x]` all variants pass · `[!]` tested, open issue noted below it · `[-]` skipped (reason below)

- [x] `raw-addons-title` — Section Title (free) — 5 blocks: layout ×5
  2026-09-29 — 5 layouts + bg outline × desktop/tablet/mobile; tested with `'{"bg_title":"Raw Addons"}'` (default bg title is empty, so the outline variant shows nothing without it).
  Fixed `SectionTitle.php`: bg_title_style never output the `outline` class, so Outline looked identical to Solid.
  Fixed `_section-title.scss`: outline stroke was #e5e8f0 at 0.1 opacity (invisible) → currentColor at 0.3.
  Fixed `_section-title.scss`: `word-break: break-all` split the ghost title mid-word on phones → `overflow-wrap: anywhere`, 60px under 768px.
  Fixed `_section-title.scss`: layout 1 had no title→description gap (layouts 2–5 do) → 10px.
  Fixed `SectionTitle.php`: the 4 vertical Margin controls and the bg-title Position (wrote `right` for `left`) produced no CSS — see RESUME "Known issues".
- [x] `raw-addons-button` — Button (free) — 20 blocks: layout ×13, slide_direction ×4, animi_direction ×2, icon_position ×3, btn_icon_translate_hover ×2
  2026-09-29 — 13 layouts × desktop/tablet/mobile, each at rest and on hover.
  Fixed `_button.scss` open-close: two exact 50% halves left a 1px white seam through the label → each half 50% + 1px.
  Fixed `_button.scss` creative: white label on the 10% grey pill was unreadable → dark at rest, white on hover — scoped to the Button widget, because the Slider uses the same layout over images.
  Shared: `_button.scss` / `ButtonTraits` also serve Slider and Category Block — check creative there on its own run.
- [!] `raw-addons-slider` — Slider (free) — 22 blocks: style ×2, layout ×3, direction ×2, gallery_position ×10, slide_direction ×4, animi_direction ×2, icon_position ×3, btn_icon_translate_hover ×2, dots_position ×2
  2026-09-29 — default, parallax, layouts 1/2/3 × desktop/tablet/mobile; arrows exercised. The default slides have no image — build the sliders JSON from the control default plus `slider_image` ids 66–69 (the RawTest images) and pass it to `dev.sh visual`.
  Fixed `Slider.php`: slide bg class was bare `zoom-in`; The Post Grid's global `.zoom-in{opacity:0}` hid every slide image → `rawadd-bg-zoom-in`.
  Fixed `Slider.php`: Title Color defaulted to #fff, out-ranking layout 3's dark title → white-on-white; default removed (stylesheet already makes image-layout titles white).
  Fixed `_slider.scss`: prev arrow sat on the title in layouts 1/3/parallax → content clears arrows when they render (80px; 55px on phones).
  Fixed `_slider.scss`: layout 3 thumbnail strip covered the button → confined to the image column (desktop/tablet), under the slide on phones.
  Fixed `_slider.scss`: layout 3 on phones wrapped the image into a clipped second column (fixed 600px slide) → slide grows with content; image gets 16:10.
  Fixed `_slider.scss`: another plugin's `[class*=" col-"]{margin-bottom:30px}` shortened the layout 3 image column → margin reset.
  OPEN (not style): Slider's `layout` and ButtonTraits' `layout` share one control id — Elementor drops the button's, prints "Cannot redeclare control … layout" on every page with WP_DEBUG_DISPLAY, and the slider's button can't pick a button style. Needs ButtonTraits to take a control id (15 conditions hard-wired to `layout`; shared with Button and Category Block).
  OPEN (not style): with 2 slides + Infinite Loop, Prev from the first slide does nothing (Next works; `swiper.slidePrev(0)` works).
  OPEN: the per-slide Background Animation (zoom in/out) has no CSS or JS behind it — the option does nothing.
- [x] `raw-addons-marquee` — Marquee (free) — 6 blocks: source ×2, enable_dark_bg ×2, marquee_direction ×2, title_stroke ×2, title_gradient ×2
  2026-09-29 — text/image source, dark, right direction, stroke, gradient × desktop/tablet/mobile; also every variant with Dark on (`'{"enable_dark_bg":"yes"}'`).
  Fixed `_marquee.scss`: Dark switched the title to white but left the separator icon #212121 on the #212121 bar → icon white too.
  Fixed `_marquee.scss`: default gradient started at #EEF85B, near-invisible on the white bar → brand primary→secondary on light, neon kept for Dark.
  Note: `check-controls.py` flags `title_gradient` as a duplicate id — it is the switcher plus a Background group control *named* `title_gradient` (its fields are `title_gradient_*`), pre-existing and harmless.
- [x] `raw-addons-info-box` — Info Box (free) — 50 blocks: layout ×12, icon_shape ×3, btn_visibility ×3, icon_position ×4, hover_animation ×31
  2026-09-29 — 12 layouts, icon shape ×2, button visibility ×2, icon position ×3 × desktop/tablet/mobile; rendered with `'{"link":{"url":"#","is_external":"","nofollow":""}}'` — without a link there is no button at all, so the button variants show nothing.
  Fixed templates/elementor/info-box/style-*.php (all 12): footer printed with no link — empty space, and a bare green strip on style 12 → footer only when there is a link.
  Fixed style-*.php (all 12): Button Style `btn` wrote class `btn`, but the CSS styles `.raw-btn`, so Button and Link styles looked identical → `raw-btn`.
  Fixed `_info-box.scss`: styles 7/12 (white label on colour) got the grey #ddd pill → translucent white pill, solid white on hover.
  Fixed `_info-box.scss`: style 3's button met the subtitle (text is in the header, so the `.text + .info-footer` gap never applied) → 15px.
  Fixed `_info-box.scss`: show-on-hover button could never appear on touch screens → `@media (hover: none)` shows it.
  Fixed `InfoBox.php` Hover tab: icon colour selector missing `:` in `:is()`; hover bg/shadow/border selectors lacked `:hover` and overwrote the normal state.
  Still present (RESUME "Known issues"): 3 vertical-only margin controls with the four-side selector.
- [!] `raw-addons-pricing-table` — Pricing Table (free) — 13 blocks: presets ×7, badge_style ×5, border_enable ×2, enable_icon_move ×2
  2026-09-29 — 7 presets, badge styles 1/2/3/4/5, border off, move icon × desktop/tablet/mobile, rendered with `'{"enable_badge":"yes"}'` (badge is off by default, so badge styles look identical without it). Harness now reads multi-select `presets`.
  Fixed `PricingTable.php`: Featured Text field and the whole badge Style section were conditioned on `is_featured`, a control that does not exist → `enable_badge`; the badge can now be edited and styled.
  Fixed `_pricing-table.scss`: the button had no default colours — rendered as a bare link in the theme's link colour → primary fill, secondary on hover (Style-tab controls still win).
  Fixed `_pricing-table.scss`: left-side badges (1 vertical, 3 ribbon) sat on the header icon → icon nudged right (not with the centred-header preset).
  Fixed `_pricing-table.scss`: Move Icon had no default offset, so the title slid under the icon → top-right default, header reserves room, clears right-side badges (below them on phones).
  OPEN (not style): two more dangling conditions on `icon_type` (no such control) — check-controls.py reports them.
  Still present (RESUME "Known issues"): 1 vertical-only margin control with the four-side selector.
- [!] `raw-addons-testimonial` — Testimonial (free) — 12 blocks: layout ×12
  2026-09-29 — 12 layouts (grid mode) × desktop/tablet/mobile; hover checked on T11/T12. Slider mode (`enable_slider`) is a behaviour toggle, not tested here.
  Fixed `_testimonial.scss`: the quote mark is an Elementor icon and `.elementor-icon` (grey, 50px) beat every layout — accent/white marks were grey, T7's 220px watermark was a 50px glyph over the stars → icon inherits colour and size.
  Fixed `_testimonial.scss`: T11's white mark then spilled out of its 40px accent square onto the white card → sized and centred inside the square.
  Fixed `_testimonial.scss`: T8 "Polaroid" (photo on top) rendered the photo under the quote → flex order.
  Fixed `_testimonial.scss`: cards in one row had unequal heights (visible on T4) → height 100% in grid mode.
  Note (not style): default avatars load from an external service (i.pravatar.cc) — a live site ships a third-party request until the user replaces them.
  OPEN (not style): `arrow_size`, `arrow_color`, `arrow_bg` are declared both in Testimonial.php and SliderTraits.php (check-controls.py) — one copy is dropped by Elementor; affects slider-mode arrow styling only.
- [x] `raw-addons-post-grid` — Post Grid (free) — 29 blocks: layout ×9, separate_meta_visibility ×2, thumb_hover_effect ×4, title_line_number ×4, excerpt_line ×4, thumb_meta_position ×3, readmore_btn_style ×3, filter_style ×3, filter_ui ×3
  2026-09-29 — 9 layouts + meta/hover-effect/line-clamp/position/read-more/filter variants × desktop/tablet/mobile; filter tab click and all 4 thumb hover effects exercised. Needs posts: `dev.sh fixtures` now also creates 6 `RawTest Grid Post` posts (fixtures-posts.php, runs without WooCommerce).
  Fixed Renderers/PostGridRenderer.php + ModernPostGridRenderer.php + pro PostFlexRenderer.php: `AjaxFilter::instance($settings)` is a singleton — every post widget after the first reused the first one's filter/load-more settings (second grid on a page lost its filter) → `new AjaxFilter()` per widget (pro guarded with class_exists).
  Fixed FieldsTraits/PostMetaTrait.php: separate (above-title) meta defaulted to the same author/date/category as the regular meta → date and category printed twice on every card; default now category only.
  Fixed `__blog-grid.scss`: "Two lines" title/excerpt clamp never applied — the saved value is `tow-line`, the CSS said `two-line` (now both); label typo fixed.
  Fixed `__blog-grid.scss`: "Zoon Out" zoomed in, and the always-on zoom out-ranked the blur-move effects' transforms → zoom-out real, blur-move excluded.
  Fixed `__blog-grid.scss`: hover layouts with no featured image put white text on the white page → dark frame base.
  Fixed `__blog-grid.scss`: rows had no vertical gap (list thumbnails formed one strip, hover tiles touched) → 30px row gap on `.row.raw-addons-article-wrap`; list thumbnail 90px on phones.
  Fixed `_ajax-tab-filter.scss` (compiled into style.css — needs `npx wp-scripts build`): tabs took the theme link colour with no active state; "Background" filter style had no CSS (identical to Default); "Border" boxed the whole group plus an empty box; tabs ran 200px off a phone → per-tab pills, active state, wrap on phones.
  OPEN (not this widget): the `icon-*` icon font (post meta user/calendar/folder, filter prev/next arrows) is not shipped — glyphs render blank. See RESUME "Known issues".
  OPEN (pro, not this widget): pro Post Slider fatals on render — PostSliderRenderer calls RawAddonsPro\Helper\Fns::class_list(), which only exists in the free Fns.
- [x] `raw-addons-post-modern` — Modern Post Grid (free) — 32 blocks: layout ×12, separate_meta_visibility ×2, thumb_hover_effect ×4, title_line_number ×4, excerpt_line ×4, thumb_meta_position ×3, readmore_btn_style ×3, filter_style ×3, filter_ui ×3
  2026-09-29 — 12 layouts + the shared meta/hover/clamp/position/read-more/filter variants × desktop/tablet/mobile; all 4 thumb hover effects measured. The shared-code fixes from Post Grid (filter instance, meta default, tow-line, filter styles, row gap) apply here too — verified, not assumed.
  Fixed `_modern-post-grid.scss`: WP wraps the img in .post-thumbnail-wrap > figure > a with no height and a figure aspect-ratio — covers stopped at the image's natural height (modern-3/5/10) and the split/row layouts pushed the text off the card (modern-2, 11: text column clipped / overlapping the image) → frames pass height through, figure width from the column, minmax(0,…) grid columns.
  Fixed `_modern-post-grid.scss`: modern-9's index numeral was #f1f5f9 on white *and* under the image → outlined accent numeral in the flow above the image.
  Fixed `_modern-post-grid.scss`: the card's own hover zoom (same specificity, later) overrode blur-move → excluded; cover/bg layouts get a dark base when a post has no image; modern-3's meta links were green/grey on the dark overlay → inherit.
  Fixed templates/elementor/modern-post-grid/modern-10.php: the floating category badge printed only with Separate Meta Position = in-thumb, default is above-title (never printed by this template) → badge shows whenever separate meta is on.
- [x] `raw-addons-category-block` — Category Block (free) — 12 blocks: layout ×6, presets ×6
  2026-09-29 — 6 layouts + 6 presets × desktop/tablet/mobile; hover checked on every layout. Rendered with `'{"category":["21","22","23","24","25"]}'` (the RawTest categories — `fixtures-posts.php` now gives them images + one colour, and one long name).
  Fixed CategoryBlock.php: read `raw_addons_tax_*` term meta, pro saves `rawadd_tax_*` → category images/colours never showed; reads the pro key, old key as fallback.
  Fixed `_category-block.scss`: title-on-image presets (bottom / center) put dark text on the image, edge to edge → white with shadow, 10px side padding (pill preset and colour control still win).
  Fixed `_category-block.scss`: style 3 cards had unequal heights when a name wrapped → card fills the column, thumb keeps its circle.
  Fixed `_category-block.scss` + CategoryBlock.php hover selectors: hovers keyed on `.cat-thumb:hover` — on style 6 the title covers the thumb, so hovering it did nothing → keyed on the card.
  Fixed `_category-block.scss`: flat-overlay hover changed the thumb's background, hidden under the image → lightens the overlay.
  Fixed `_category-block.scss`: style 6 — a wrapped name ran into the count badge (tablet), and was clipped mid-word on phones → gap; on phones the badge moves to the tile corner.
  Note (not style): templates style-4.php and style-6.php are identical; layouts differ only by CSS. `check-controls.py` flags `align` from ButtonTraits — CategoryBlock only imports the trait, pre-existing.
  OPEN (not this widget): `Modules/PostMeta.php` still reads `raw_addons_tax_color` — see RESUME "Known issues".
- [x] `raw-addons-video-icon` — Video Button (free) — 2 blocks: style ×2
  2026-09-29 — backgrounded / bordered × desktop/tablet/mobile, each three ways: defaults, `'{"button_text":"Watch the video"}'`, and with an image `'{"button_text":"Watch the video","video_background":"classic","video_image":{"url":"…/rawtest-a.png","id":66}}'` (the Background group needs `video_background: classic` or no image prints). Hover measured; ripple rings judged frozen (animation timing defeats screenshots).
  Fixed templates/elementor/video-icon/style-1.php: default icon was `<i class="icon-play">` — font not shipped, the play button was a blank green disc → plugin's `play` SVG.
  Fixed app/Modules/Svg.php: `get_svg()` echo mode ran the SVG through `wp_kses_post()`, which strips `<svg>` → printed an empty span; now an SVG allowlist (`Svg::allowed_svg_html()`).
  Fixed `_video-icon.scss`: ripple reached 45px (bordered 30px) outside the widget, over neighbouring content → wrapper padding when there is no image.
  Fixed `_video-icon.scss`: button text sat 15px from the button, under the rings → gap 50px / 35px.
  Fixed `_video-icon.scss`: on an image the label was grey #70778b and the bordered rings black 30% — both lost in the overlay → white label, light rings (controls still win).
  Not tested (not a style variant): the popup the button opens.
- [!] `raw-addons-video` — Video (free) — 20 blocks: layout ×12, overlay_style ×4, play_icon_style ×6
  2026-09-29 — 12 layouts, solid/blur/dotted overlays, ripple/square/rounded/minimal/gradient play icons × desktop/tablet/mobile (gradient overlay + pulse icon are the defaults, seen in every block). Hover measured; inline play clicked on v1 (YouTube iframe fills the stage, cover/overlay/button hide). Default YouTube cover used — loads from i.ytimg.com.
  Fixed Video.php: 10 Style controls had defaults restating the base look (height 480, title #fff, play #fff/#0f172a, size 90, badge/category colours); Elementor prints them on every widget and they out-rank the layout CSS — every stage was 480px, v7/v10 titles and v8's category pill white on white, v9's neon button white, Minimal identical to the default, Gradient's triangle dark → no defaults, the controls write custom properties (`--rawadd-vid-h`, `--rawadd-title-color`, `--rawadd-play-bg`…) read with a per-layout fallback.
  Fixed Video.php: Category Background wrote `background-color` under a gradient image — did nothing → `--rawadd-cat-bg`, read as `background`.
  Fixed `_video.scss`: cover img was `.elementor img { height:auto }`-ed to its natural height — top-cropped behind overflow:hidden, spilling out of v10 → (0,2,0) selector.
  Fixed `_video.scss`: v3 — overlay/play spanned the whole stage (`grid-column:1` on an absolute child = `1 / auto`), the unstyled `.rawadd-vid-frame` made a 53px second row, and below 768px the text bar kept column 2 (RESUME known issue) → explicit grid lines, frame out of flow, reset.
  Fixed `_video.scss`: v6 subtitle under the letterbox bar; v7 white caption rendered empty at the top → grid, caption under the video; v9 gradient title spread over the whole bar (read white); v10 caption could not reach the polaroid strip; v11 duration badge cut off by the diagonal; v12 subtitle ran under the play button.
  Fixed `_video.scss`: phones — 260px stages put the caption under the play button and the badge on the subtitle → 320px, badge top-right (not v12), tighter v1/v4/v11 captions, v6 drops its subtitle, v12's button moves to the badge row. Layout heights now go through `--rawadd-vid-h-layout` so the responsive rules can lower them.
  OPEN (product decision, not style): the default YouTube URL is dQw4w9WgXcQ — "Never Gonna Give You Up". Every new Video widget ships a Rickroll as its demo video and cover; pick a neutral default.
  Not tested: popup play mode (`play_mode`) and the self-hosted custom control bar — behaviour, not style variants.
- [!] `raw-addons-ajax-search` — Ajax Search (free) — 1 blocks: no variants
  2026-09-29 — default block × desktop/tablet/mobile, plus 7 longer keywords (`word_repeat`) and the icon-only button (`'{"btn_display":""}'`). Button hover measured (gradient slides).
  Fixed `_ajax-search.scss`: the theme's 1px input/select/button shadow drew a box around each part of the pill and a seam between them → none; select transparent.
  Fixed `_ajax-search.scss`: phones — the 150px button sat left under full-width fields, the input's divider did not show → full width; keywords were a non-wrapping inline-flex and ran off the screen → wrap, centred.
  Fixed templates/elementor/ajax-search/style-1.php: icon-only button printed `<i class="icon-raw-addons-filter-2">` (font not shipped) — an empty circle → `Svg::get_svg('search')`, aria-label.
  OPEN (not style, large): there is no JavaScript for this widget in either plugin — no live ("ajax") results, `#raw_addons_datafetch` never fills, the clear "x" never shows, keyword chips are `href="#"` and do nothing, and the category `<select>` submits a category *URL* as `categories`. It works only as a plain search form posting `s` to the blog archive.
  Note: the `::placeholder` rule is one selector list mixing vendor pseudos — invalid as a whole, so it never applies (left: it would make the placeholder black).
- [x] `raw-addons-download` — Download (free) — 1 blocks: no variants
  2026-09-29 — default block × desktop/tablet/mobile, with links and a long second title (items JSON with `link.url` and a 70-char title). Hover measured.
  Fixed `_download.scss`: Elementor prints the Font Awesome list icon as inline SVG, the SCSS only styled `i` → an unsized black 34px chevron that squeezed the title to one word per line; now `:is(i, svg)`, 1em, currentColor (the Icon colour/size controls already targeted svg).
  Fixed templates/elementor/download/style-1.php + app/Modules/Svg.php: trailing `icon-raw-addons-download` font icon (not shipped) rendered 0px → new `download` entry in the Svg list.
  Fixed `_download.scss`: a long title wrapped the download icon onto its own line (`flex-wrap: wrap`) → nowrap + gap; phones 20px padding instead of 40px sides.
  Fixed `_download.scss`: rows had no hover feedback by default → border + text to primary (hover controls still win).
  Note (not style): `Fns::link_attr()` prints `href=URL` unquoted (esc_attr'd as one string) — a URL with a space breaks the attribute. Shared helper, used across templates.
- [x] `raw-addons-list-item` — List Item (free) — 1 blocks: no variants
  2026-09-29 — default block × desktop/tablet/mobile, with the new default icons, one long title, and per-item Icon/Title colour on item 2 (list JSON). Hover measured.
  Fixed ListsItem.php: the six default items named `icon-raw-addons-*` icons (font not shipped) — every new widget rendered a blank 22px gap per row → Font Awesome solid (ships with Elementor). Items saved with the old icons stay blank until the font ships (RESUME "Known issues").
  Fixed ListsItem.php + `_icon-list.scss`: Icon Typo/Color/Hover controls and CSS targeted `i`, but Elementor prints FA icons as `<svg>` → controls target `.elementor-icon`, svg 1em / currentColor.
  Fixed ListsItem.php + templates/elementor/list-item/style-1.php: per-item Icon Color / Title Color used Pricing Table's selector and the `<li>` had no `elementor-repeater-item-*` class — both did nothing → `{{CURRENT_ITEM}}` selectors + the class.
  Note: logo-slider/style-1.php also prints `icon-raw-addons-left/right-arrow` — its arrows will be blank (for that widget's pass).
- [!] `raw-addons-news-ticker` — News Ticker (free) — 8 blocks: layout ×8
  2026-09-29 — 8 layouts × desktop/tablet/mobile with the RawTest grid posts; prev / next / pause / resume clicked on layout 1 (index 6→7→6, pause↔play icon); button hover seen.
  Fixed `_newsticker.scss` + src/js/frontend/modules/news-ticker.js (in `assets/js/frontend.js` — needs `npx wp-scripts build`): every layout was INVISIBLE — the SCSS was written for the old jQuery plugin (`opacity:0` until revealed, items `display:none`, news box from left 0 under the label) and the native module did none of it → CSS shows items / first item, JS sizes the bar, keeps the news box between label and controls (ResizeObserver, RTL-aware) and adds `is-ready`.
  Fixed templates/elementor/news-ticker/style-1.php + app/Modules/Svg.php: prev/pause/play/next were `icon-*` font glyphs (not shipped) → `chevron-right` (rotated for prev), new `pause`, `play`; pause/play swap keyed on the `is-paused` class the JS actually sets.
  Fixed app/Modules/Svg.php: the SVG allowlist dropped `<defs>/<clipPath>` but kept their `<rect fill=white>` → chevrons painted as white bars.
  Fixed app/Helper/Fns.php `query_args()`: read `quick_query` / `author` unguarded → two PHP warnings printed above every ticker (News Ticker registers neither). `! empty()`; Post Grid / Modern Post Grid re-rendered clean.
  Fixed NewsTicker.php: the controls "Position" slider wrote `--raadd-ticker-pos`, the SCSS reads `--raw-addons-ticker-pos` → dead control.
  Fixed `_newsticker.scss`: phones — titles cut hard (ellipsis sat on the li, text is in a flex span) → ellipsis on `.title`; label is icon-only ≤500px when it has an icon; stale 30px phone margin on layout 8 removed.
  OPEN (behaviour, not style): the Effect control offers slide-left/right/up/down, typography, scroll, fade — the native module implements only 'fade' and 'slide', so every effect is a cross-fade. Fixed Top/Bottom Position is not implemented either (no `bn-fixed-*` class is ever added).
  OPEN (not style): the module initialises on document ready only — an Elementor editor re-render of the widget is not re-initialised (it stays on its first item).
- [ ] `raw-addons-team` — Team (free) — 12 blocks: layout ×12
- [ ] `raw-addons-partical` — Partical (pro) — 2 blocks: style ×2
- [ ] `raw-addons-skill-bars` — Skill Bars (free) — 12 blocks: layout ×12
- [ ] `raw-addons-advanced-heading` — Advanced Heading (free) — 12 blocks: layout ×12
- [ ] `raw-addons-image-accordion` — Image Accordion (free) — 12 blocks: layout ×12
- [ ] `raw-addons-image-grid` — Image Grid (free) — 12 blocks: layout ×12
- [ ] `raw-addons-card` — Card (free) — 3 blocks: layout ×3
- [ ] `raw-addons-flip-box` — Flip Box (free) — 5 blocks: front_bg_slideshow_ken_burns_zoom_direction ×2, back_bg_slideshow_ken_burns_zoom_direction ×2, flip_direction ×2, flip_trigger ×2
- [ ] `raw-addons-hot-spot` — Hot Spot (free) — 1 blocks: no variants
- [ ] `raw-addons-gradient-heading` — Gradient Heading (free) — 1 blocks: no variants
- [ ] `raw-addons-hover-box` — Hover Box (free) — 5 blocks: normal_bg_slideshow_ken_burns_zoom_direction ×2, hover_bg_slideshow_ken_burns_zoom_direction ×2, hover_effect ×3
- [ ] `raw-addons-off-canvas` — Off Canvas (free) — 3 blocks: trigger_type ×3
- [ ] `raw-addons-one-page-nav` — One Page Nav (free) — 2 blocks: nav_position ×2
- [ ] `raw-addons-countdown` — Countdown (free) — 10 blocks: layout ×10
- [ ] `raw-addons-advanced-accordion` — Advanced Accordion (free) — 10 blocks: layout ×10
- [ ] `raw-addons-advanced-tab` — Advanced Tab (free) — 12 blocks: layout ×10, icon_position ×3
- [ ] `raw-addons-light-box` — Light Box (free) — 10 blocks: layout ×10
- [ ] `raw-addons-dual-button` — Dual Button (free) — 10 blocks: layout ×10
- [ ] `raw-addons-feature-list` — Feature List (free) — 10 blocks: layout ×10
- [ ] `raw-addons-list-group` — List Group (free) — 10 blocks: layout ×10
- [ ] `raw-addons-timeline` — Timeline (free) — 10 blocks: layout ×10
- [ ] `raw-addons-breadcrumbs` — Breadcrumbs (free) — 10 blocks: layout ×10
- [ ] `raw-addons-review` — Review (free) — 10 blocks: layout ×10
- [ ] `raw-addons-step-flow` — Step Flow (free) — 10 blocks: layout ×10
- [ ] `raw-addons-logo-grid` — Logo Grid (free) — 11 blocks: layout ×10, grayscale ×2
- [ ] `raw-addons-toc` — Table of Content (free) — 10 blocks: layout ×10
- [ ] `raw-addons-data-table` — Data Table (free) — 10 blocks: layout ×10
- [ ] `raw-addons-source-code` — Source Code (free) — 10 blocks: layout ×10
- [ ] `raw-addons-pdf-viewer` — PDF Viewer (free) — 10 blocks: layout ×10
- [ ] `raw-addons-age-gate` — Age Gate (free) — 10 blocks: layout ×10
- [ ] `raw-addons-calendly` — Calendly (free) — 10 blocks: layout ×10
- [ ] `raw-addons-advanced-google-map` — Advanced Google Map (free) — 10 blocks: layout ×10
- [ ] `raw-addons-animated-link` — Animated Link (free) — 10 blocks: layout ×10
- [ ] `raw-addons-creative-button` — Creative Button (free) — 10 blocks: layout ×10
- [ ] `raw-addons-super-button` — Super Button (free) — 10 blocks: layout ×10
- [ ] `raw-addons-title-tips` — Title Tips (free) — 11 blocks: layout ×10, trigger_type ×2
- [ ] `raw-addons-fun-factor` — Fun Factor (free) — 10 blocks: layout ×10
- [ ] `raw-addons-text-scroll` — Text Scroll (free) — 10 blocks: layout ×10
- [ ] `raw-addons-scrolling-image` — Scrolling Image (free) — 12 blocks: layout ×10, direction ×3
- [ ] `raw-addons-image-hover-effect` — Image Hover Effect (free) — 10 blocks: layout ×10
- [ ] `raw-addons-image-swap` — Image Swap (free) — 10 blocks: layout ×10
- [ ] `raw-addons-photo-stack` — Photo Stack (free) — 10 blocks: layout ×10
- [ ] `raw-addons-single-image-scroll` — Single Image Scroll (free) — 10 blocks: layout ×10
- [ ] `raw-addons-image-stack-group` — Image Stack Group (free) — 10 blocks: layout ×10
- [ ] `raw-addons-justified-grid` — Justified Grid (free) — 10 blocks: layout ×10
- [ ] `raw-addons-metro-grid` — Metro Grid (free) — 10 blocks: layout ×10
- [ ] `raw-addons-loop-tab` — Loop Tab (free) — 10 blocks: layout ×10
- [ ] `raw-addons-multi-scroll` — Multi Scroll (free) — 10 blocks: layout ×10
- [ ] `raw-addons-scroll-tabs` — Scroll Tabs (free) — 10 blocks: layout ×10
- [ ] `raw-addons-scroll-sequence` — Scroll Sequence (free) — 10 blocks: layout ×10
- [ ] `raw-addons-lord-icon` — Lord Icon (free) — 10 blocks: layout ×10
- [ ] `raw-addons-image-carousel` — Image Carousel (free) — 10 blocks: layout ×10
- [ ] `raw-addons-team-carousel` — Team Carousel (free) — 10 blocks: layout ×10
- [ ] `raw-addons-testimonial-carousel` — Testimonial Carousel (free) — 10 blocks: layout ×10
- [ ] `raw-addons-advanced-slider` — Advanced Slider (free) — 10 blocks: layout ×10
- [ ] `raw-addons-creative-slider` — Creative Slider (free) — 10 blocks: layout ×10
- [ ] `raw-addons-remote-carousel` — Remote Carousel (free) — 10 blocks: layout ×10
- [ ] `raw-addons-promo-box` — Promo Box (free) — 10 blocks: layout ×10
- [ ] `raw-addons-comparison-table` — Comparison Table (free) — 10 blocks: layout ×10
- [ ] `raw-addons-price-menu` — Price Menu (free) — 10 blocks: layout ×10
- [ ] `raw-addons-advanced-pricing-table` — Advanced Pricing Table (free) — 10 blocks: layout ×10
- [ ] `raw-addons-pricing-table-pro` — Pricing Table Pro (free) — 10 blocks: layout ×10
- [ ] `raw-addons-advanced-comparison-table` — Adv. Comparison Table (free) — 10 blocks: layout ×10
- [ ] `raw-addons-bar-chart` — Bar Chart (free) — 10 blocks: layout ×10
- [ ] `raw-addons-line-chart` — Line Chart (free) — 10 blocks: layout ×10
- [ ] `raw-addons-pie-doughnut-chart` — Pie &amp; Doughnut Chart (free) — 10 blocks: layout ×10
- [ ] `raw-addons-polar-area-chart` — Polar Area Chart (free) — 10 blocks: layout ×10
- [ ] `raw-addons-radar-chart` — Radar Chart (free) — 10 blocks: layout ×10
- [ ] `raw-addons-social-icon` — Social Icon (free) — 10 blocks: layout ×10
- [ ] `raw-addons-social-share` — Social Share (free) — 10 blocks: layout ×10
- [ ] `raw-addons-instagram-feed` — Instagram Feed (free) — 10 blocks: layout ×10
- [ ] `raw-addons-twitter-x-feed` — Twitter/X Feed (free) — 10 blocks: layout ×10
- [ ] `raw-addons-facebook-feed` — Facebook Feed (free) — 10 blocks: layout ×10
- [ ] `raw-addons-twitter-carousel` — Twitter Carousel (free) — 10 blocks: layout ×10
- [ ] `raw-addons-product-grid` — Product Grid (free) — 5 blocks: layout ×4, badge_type ×2
- [ ] `raw-addons-product-carousel` — Product Carousel (free) — 5 blocks: layout ×4, badge_type ×2
- [ ] `raw-addons-product-category-grid` — Product Category Grid (free) — 4 blocks: layout ×4
- [ ] `raw-addons-product-add-to-cart` — Add to Cart (free) — 1 blocks: no variants
- [ ] `raw-addons-mini-cart` — Mini Cart (free) — 2 blocks: count_style ×2
- [ ] `raw-addons-side-cart` — Side Cart (free) — 2 blocks: count_style ×2
- [ ] `raw-addons-product-filters` — Product Filters (free) — 7 blocks: layout ×4, category_style ×3, badge_type ×2
- [ ] `raw-addons-product-quick-view` — Product Quick View (free) — 3 blocks: trigger_type ×3
- [ ] `raw-addons-wishlist` — Wishlist (free) — 5 blocks: layout ×4, badge_type ×2
- [ ] `raw-addons-product-compare` — Product Compare (free) — 1 blocks: no variants
- [ ] `raw-addons-cart-page` — Cart Page (free) — 2 blocks: layout ×2
- [ ] `raw-addons-checkout` — Checkout (free) — 3 blocks: layout ×3
- [ ] `raw-addons-my-account` — My Account (free) — 3 blocks: layout ×3
- [ ] `raw-addons-product-data` — Product Data (free) — 1 blocks: no variants
- [ ] `raw-addons-product-images` — Product Images (free) — 1 blocks: no variants
- [ ] `raw-addons-product-reviews` — Product Reviews (free) — 1 blocks: no variants
- [ ] `raw-addons-product-tabs` — Product Tabs (free) — 3 blocks: layout ×3
- [ ] `raw-addons-product-related` — Related Products (free) — 5 blocks: layout ×4, badge_type ×2
- [ ] `raw-addons-login-form` — Login Form (free) — 2 blocks: form_layout ×2
- [ ] `raw-addons-registration-form` — Registration Form (free) — 2 blocks: form_layout ×2
- [ ] `raw-addons-password-reset` — Password Reset Form (free) — 1 blocks: no variants
- [ ] `raw-addons-search-form` — Search Form (free) — 7 blocks: layout ×3, button_type ×4, expand_direction ×2
- [ ] `raw-addons-nav-menu` — Nav Menu (free) — 2 blocks: layout ×2
- [ ] `raw-addons-mobile-menu` — Mobile Menu (free) — 1 blocks: no variants
- [ ] `raw-addons-site-logo` — Site Logo (free) — 1 blocks: no variants
- [ ] `raw-addons-post-title` — Post Title (free) — 1 blocks: no variants
- [ ] `raw-addons-post-content` — Post Content (free) — 1 blocks: no variants
- [ ] `raw-addons-post-excerpt` — Post Excerpt (free) — 1 blocks: no variants
- [ ] `raw-addons-featured-image` — Featured Image (free) — 1 blocks: no variants
- [ ] `raw-addons-post-meta` — Post Meta (free) — 2 blocks: layout ×2
- [ ] `raw-addons-author-box` — Author Box (free) — 3 blocks: layout ×3
- [ ] `raw-addons-post-comments` — Post Comments (free) — 1 blocks: no variants
- [ ] `raw-addons-animated-counter` — Animated Counter (pro) — 3 blocks: layout ×3
- [ ] `raw-addons-animated-heading` — Animated Heading (pro) — 4 blocks: split_type ×4
- [ ] `raw-addons-before-after` — Before After (pro) — 1 blocks: no variants
- [ ] `raw-addons-horizontal-scroll` — Horizontal Scroll (pro) — 1 blocks: no variants
- [ ] `raw-addons-image-reveal` — Image Reveal (pro) — 4 blocks: reveal_direction ×4
- [ ] `raw-addons-parallax-img` — Parallax Image (pro) — 2 blocks: parallax_direction ×2
- [ ] `raw-addons-post-flex` — Post Flex (pro) — 40 blocks: layout ×14, presets ×4, presets2 ×2, flex_border ×3, separate_meta_visibility ×2, thumb_hover_effect ×4, title_line_number ×4, excerpt_line ×4, thumb_meta_position ×3, readmore_btn_style ×3, filter_style ×3, filter_ui ×3
- [ ] `raw-addons-post-slider` — Post Slider (pro) — 31 blocks: layout ×9, separate_meta_visibility ×2, thumb_hover_effect ×4, title_line_number ×4, excerpt_line ×4, thumb_meta_position ×3, readmore_btn_style ×3, dots ×2, arrows ×2, arrow_position ×5, arrow_show_on_hover ×2
- [ ] `raw-addons-scroll-reveal` — Scroll Reveal (pro) — 1 blocks: no variants
- [ ] `raw-addons-svg-drawing` — SVG Drawing (pro) — 1 blocks: no variants
- [ ] `raw-addons-advanced-search` — Advanced Search (pro) — 12 blocks: layout ×12
- [ ] `raw-addons-animated-text` — Animated Text (pro) — 4 blocks: animation_type ×4
- [ ] `raw-addons-modal-popup` — Modal Popup (pro) — 16 blocks: layout ×10, trigger_type ×7
- [ ] `raw-addons-advanced-toggle` — Advanced Toggle (pro) — 10 blocks: layout ×10
- [ ] `raw-addons-content-switcher` — Content Switcher (pro) — 10 blocks: layout ×10
- [ ] `raw-addons-horizontal-timeline` — Horizontal Timeline (pro) — 10 blocks: layout ×10
- [ ] `raw-addons-business-hour` — Business Hour (pro) — 10 blocks: layout ×10
