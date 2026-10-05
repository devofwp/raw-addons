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
- [x] `raw-addons-team` — Team (free) — 12 blocks: layout ×12
  - Fixed `_team.scss`: L3/L7 collapsed and overlapped the next element on mobile (Elementor's wrapping mobile container) — widget width = `--container-widget-width`, as Elementor's Video does.
  - Fixed `_team.scss`: grid cards now equal height (L11 bios made uneven cards); L8 horizontal cards go single-column ≤1024 (its 720 rule lost to the base 2-col rule).
  - Fixed `_team.scss`: `@media (hover: none)` shows L1/L3 social and the L7 bio on touch.
  - Not tested: slider mode (`enable_slider`) — not a style variant.
- [!] `raw-addons-partical` — Partical (pro) — 2 blocks: style ×2
  - Open: both styles render an empty 0px div — `particlesJS` never loads. The particles.js lib (`assets/lib/particles/`) was deleted in `b1b8185` and the `particles` handle is registered nowhere.
  - Needs a decision: restore the lib + handle, or port the widget to the tsparticles engine the Particles Background extension uses.
  - Also: `id="particles-js"` is hard-coded (pro and free `Particals.php`), so a second instance on a page would never init — make it per-widget.
- [x] `raw-addons-skill-bars` — Skill Bars (free) — 12 blocks: layout ×12
  - Fixed `modules/skill-bars.js`: queried `.mew-sk-card` (old prefix) — no bar ever filled in any layout. Now `.rawadd-sk-card`; editor shows bars filled (no scroll-in there).
  - Fixed `_skill-bars.scss`: L12 hexagons grew to full width at 1 column — capped at 220px, centred.
  - Fixed `modules/particles.js`: guard missing `particlesJS` — its throw would stop every later frontend module (skill bars included) when a Partical widget is on the page.
  - Default `columns` is 1, so L5/L8/L12 stack — by design. Tablet checked with visual-check only (same 1-col layout).
- [x] `raw-addons-advanced-heading` — Advanced Heading (free) — 12 blocks: layout ×12
  - Fixed `_advanced-heading.scss`: L9 number touched the text (90px pad vs ~88px "01") — pad 104px; ≤640px number 50px, pad 72px.
  - L12 at mobile: visual-check only (looked at desktop/tablet).
- [x] `raw-addons-image-accordion` — Image Accordion (free) — 12 blocks: layout ×12
  - Fixed `_image-accordion.scss`: images covered only the top of each panel (`.elementor img{height:auto}`) — rule scoped under `.rawadd-ia`.
  - Fixed `_image-accordion.scss`: L3 black wedges at slat edges — counter-skewed image wider, `max-width:none` (theme capped it).
  - Fixed `_image-accordion.scss`: ≤640px panels stack vertically (L6 captions clipped at ~75px wide); L3 skew / L7 rotation undone there.
  - Fixed `modules/image-accordion.js`: queried `.mew-ia` — click trigger never worked. Same `mew-` leftover fixed in `team-testimonial-slider.js` (Team/Testimonial slider mode never initialised) and `image-grid.js` (filter + popup).
- [x] `raw-addons-image-grid` — Image Grid (free) — 12 blocks: layout ×12
  - Fixed `_image-grid.scss`: img rule scoped under `.rawadd-ig` (`.elementor img{height:auto}` pattern).
  - Fixed `_image-grid.scss`: L10 even items dropped 40px over the next row — row-gap +40px; L11 caption was clipped by the 4:3 link — ratio moved to the image.
  - Fixed `ImageGrid.php`: phones got 3 columns of 97px — `columns` now has `mobile_default` 2 (+ a "1" option); the media rules were dead (lost to `{{WRAPPER}}`, one was self-referencing `min(3, var(--rawadd-cols))`).
  - Fixed `_image-grid.scss`: L7 bento ≤640px uses 2 tracks (4 tracks were 70px slivers).
  - Tablet: visual-check + geometry only. The 74 large picsum images paint slowly — force `loading=eager` and wait before screenshots.
- [x] `raw-addons-card` — Card (free) — 3 blocks: layout ×3
  - Fixed `Card.php`: template read `$settings` that render() never passed — image never printed, two PHP warnings per card. Now passes `settings` (and uses get_settings_for_display).
  - Fixed `_card.scss`: badge stretched full width (card-body is a flex column) — `align-self: flex-start`.
  - Test with image: settings JSON `{"image":{"id":66,"url":".../rawtest-a.png"},"badge_text":"New","link":{"url":"#"},"button_text":"Read More"}`.
- [x] `raw-addons-flip-box` — Flip Box (free) — 5 blocks: front_bg_slideshow_ken_burns_zoom_direction ×2, back_bg_slideshow_ken_burns_zoom_direction ×2, flip_direction ×2, flip_trigger ×2
  - Fixed `flip-box/default.php`: never flipped and showed the BACK face at rest — `prefix_class` puts `flip-direction-*`/`flip-trigger-*` on the Elementor wrapper, but SCSS + JS read them from `.raw-addons-flip-box`. Template now adds them to its root.
  - Fixed `_flip-box.scss`: face title took the theme's dark heading colour (unreadable on the back) — `color: inherit`.
  - Ken Burns direction blocks look the same as the default — they only act with a background slideshow (not a bug).
  - Tablet: visual-check only.
- [x] `raw-addons-hot-spot` — Hot Spot (free) — 1 blocks: no variants
  - Fixed `_hot-spot.scss`: dots were 64×36 ovals — Astra pads every `<button>` 15px 30px; reset padding/box-shadow, sized icon svg.
  - Fixed `Fns::get_template()` (found here): exposes `$settings` — 18 templates read it and silently ignored all settings. See RESUME.
  - Mobile tooltips stay inside 375px (measured).
- [x] `raw-addons-gradient-heading` — Gradient Heading (free) — 1 blocks: no variants
  - Passes as is (desktop + mobile shot; tablet same single line). No changes.
- [x] `raw-addons-hover-box` — Hover Box (free) — 5 blocks: normal_bg_slideshow_ken_burns_zoom_direction ×2, hover_bg_slideshow_ken_burns_zoom_direction ×2, hover_effect ×3
  - Fixed `hover-box/default.php`: effect never applied (`prefix_class` on the wrapper, SCSS reads the root) — root now carries `hoverbox-effect-*`. Fade/slide-up/scale verified by computed transform/opacity.
  - Fixed `_hover-box.scss`: inline-SVG icon unsized → giant black shape covering the box; title took the theme's dark heading colour on the purple hover face.
  - Same svg sizing added to `_flip-box.scss` (`.face-icon`) — its defaults have no icon, so it never showed.
  - Tablet: visual-check only.
- [x] `raw-addons-off-canvas` — Off Canvas (free) — 3 blocks: trigger_type ×3
  - Fixed `_off-canvas.scss` + template: trigger icon and close × were 0×0 inline SVGs (icon-only was an empty pill, close invisible); text-only looked like the button — `oc-trigger--{type}` class, square icon-only, link-style text-only.
  - Fixed `_off-canvas.scss`: logged-in, the admin bar covered the panel's close button — panels offset by `--wp-admin--admin-bar--height`; close lost Astra's button shadow.
  - Open/close verified (panel 960..1300 open, off-screen after close). Tablet: visual-check only.
- [x] `raw-addons-one-page-nav` — One Page Nav (free) — 2 blocks: nav_position ×2
  - Fixed `one-page-nav/default.php`: left/right never applied (`prefix_class` on the wrapper) — root now carries `opn-position-*`.
  - Fixed `_one-page-nav.scss`: default white dots were invisible on light pages — thin dark ring (defaults left as they are).
  - visual-check reports 0px: expected, the nav is position:fixed. Tablet not shot.
- [x] `raw-addons-countdown` — Countdown (free) — 10 blocks: layout ×10
  - Fixed `_countdown.scss`: L6 glassmorphism was white-on-white (invisible) — gives the layout a gradient backdrop like L5's dark panel.
  - Fixed `_countdown.scss` + `Countdown.php`: phones wrapped units 3+1 with a dangling ":" — ≤480px one row, no separators; `box_min_width`/`box_gap` defaults removed (restated the SCSS and out-specified it).
  - Tablet: visual-check only.
- [x] `raw-addons-advanced-accordion` — Advanced Accordion (free) — 10 blocks: layout ×10
  - Fixed `_advanced-accordion.scss`: every toggle chevron and item icon was a 0×0 inline SVG (no open/close indicator in any layout) — sized 1em/currentColor.
  - L7 needs per-item icons to show its tiles: test with `items[].icon` set (fa-star/cog/paint-brush). Open/close verified (single-open). Tablet: visual-check only.
  - Note: L2 "Plus / Minus" shows chevrons — the open/close icons are control defaults (chevron), not a layout bug.
- [x] `raw-addons-advanced-tab` — Advanced Tab (free) — 12 blocks: layout ×10, icon_position ×3
  - Fixed `advanced-tab/default.php`: icon position "top" never stacked (`prefix_class` on the wrapper) — root carries `tab-icon-*`.
  - Fixed `_advanced-tab.scss`: tab icons were 0×0 inline SVGs; Astra button shadow reset.
  - Fixed `AdvancedTab.php`: `nav_gap` default 4px out-specified L8's 1.5rem gap — default removed.
  - Test with `tabs[].tab_icon` set. Tab switching verified. Mobile: 3 tabs wrap to 2 rows (acceptable). Tablet: visual-check only.
- [x] `raw-addons-light-box` — Light Box (free) — 10 blocks: layout ×10
  - Image layouts only render since the `Fns::get_template` `$settings` fix (template reads `$settings` for the trigger image).
  - Fixed `_light-box.scss`: inline-SVG icons unsized — giant black triangles on L4/L6/L9, no overlay icon on L1/L2.
  - Fixed `_light-box.scss`: L1/L2/L5/L8 share markup and rendered identically — L2 always-visible play button, L5 card + caption gradient, L8 framed 160px thumbnail. L9 neon got a dark fill (green on white was illegible).
  - Open/close verified. Test data: `trigger_image` id 67 (the content image key is not `image` — lightbox showed the placeholder). Tablet: visual-check only.
- [x] `raw-addons-dual-button` — Dual Button (free) — 10 blocks: layout ×10
  - Fixed `_dual-button.scss`: icon svg sizing (L9 arrows); L10 neon button got a dark fill (green on white illegible).
  - Hover states not exercised (static colour rules only). Tablet: visual-check only.
- [x] `raw-addons-feature-list` — Feature List (free) — 10 blocks: layout ×10
  - Fixed `_feature-list.scss`: L9 defined a per-item `$gradients` map but never applied it — looked identical to L5; now cycles per item.
  - Fixed `FeatureList.php`: `icon_box_size` (40), `icon_size` (18), `row_gap` (16) defaults restated the SCSS and out-specified L5's 60px large icon and L7's gap 0 — removed (18px moved into SCSS).
  - Icon svg sizing added. Desktop + mobile shot; tablet visual-check only.
- [x] `raw-addons-list-group` — List Group (free) — 10 blocks: layout ×10
  - Fixed `_list-group.scss`: item icons were 0×0 inline SVGs (L4 "Icon Left" showed no icons) — sized.
  - Test with `items[].icon` + `items[].badge` set; the fixture has neither. Mobile shot (first 4 layouts), tablet visual-check only.
- [x] `raw-addons-timeline` — Timeline (free) — 10 blocks: layout ×10
  - Fixed `_timeline.scss`: L4 "Center Line" bunched every card on the left (flex, no widths) — 1fr|dot|1fr grid; phones (≤767) had no rules at all — L3/L4 fall back to the left line.
  - Fixed `Timeline.php`: `line_width`/`dot_size`/`item_gap`/`line_color`/`dot_color` defaults restated the SCSS and overrode L5/L6/L8/L9/L10 (L9's purple dot rendered blue) — removed.
  - Dot icon svg sized (L9 "Icon Centered" needs `items[].icon`; fixture has none). Tablet: visual-check only.
- [x] `raw-addons-breadcrumbs` — Breadcrumbs (free) — 10 blocks: layout ×10
  - Fixed `_breadcrumbs.scss`: home icon was a 0×0 inline SVG.
  - Fixed `breadcrumbs/default.php`: L2 "Arrow", L3 "Chevron", L6 "Icon Separator" all used the control's default "/" and looked like L1 — they now get →, ›, » while the separator control is left at "/" (a custom separator still wins).
  - Only 2 crumbs on the test page (Home / page). Tablet: visual-check only.
- [x] `raw-addons-review` — Review (free) — 10 blocks: layout ×10
  - Fixed `Review.php`: `columns` default '1' kept L9 "Grid Card" a single column; `star_size`/`avatar_size`/`card_gap`/`star_color` defaults restated the SCSS and overrode L2/L4/L8 sizes — removed.
  - Fixed `_review.scss`: L2 "Avatar Left" put the author on the RIGHT (author is last in the markup) — grid; L5 bubble white-on-white looked like L1 — tinted bubble + tail; L9 3/2/1-column grid; L10 glass got a gradient backdrop; ≤640px L2 and L4 stack (text was a word per line).
  - Tablet: not shot. The Chrome tab froze twice mid-run (site was fine) — reopen the tab if `vt()` times out.
- [x] `raw-addons-step-flow` — Step Flow (free) — 10 blocks: layout ×10
  - Fixed `StepFlow.php`: size/bg/colour/radius/connector defaults restated the SCSS and overrode L3/L7/L8/L10 (L7 circle blue-on-blue, L8 dash solid) — removed; controls now set `--sf-num`/`--sf-line`/`--sf-line-w`.
  - Fixed `_step-flow.scss`: horizontal circles sat left of centred text — centred, connector absolutely spans circle to circle; L1 got its arrowhead; L3 outlined ring (was = L1); L5 alternating tinted cards (connector was invisible); L6 thick gradient track (was = L2); L10 number beside left-aligned text (wrapped a word per line); ≤767 horizontal layouts stack into a left vertical list.
- [x] `raw-addons-logo-grid` — Logo Grid (free) — 11 blocks: layout ×10, grayscale ×2
  - Fixed `_logo-grid.scss`: Grayscale switch did nothing — `prefix_class` lands on the Elementor wrapper, SCSS looked on the inner div (also kept off L10 Dark); L5 circles hugged the cell's left edge — centred; L9 ticker `gap` made the −50% loop jump — trailing margin instead.
  - Fixed `logo-grid/default.php`: L9 ticker showed an empty band mid-loop with 6 logos — each half now repeats to ≥12 logos.
  - Fixed `LogoGrid.php`: gap 20 / image height 60 defaults overrode L5/L7/L9 sizes — removed.
  - Fixture logos have no image — test with `logos[].logo` = attachments 66–69. Not a style bug: the ticker's duplicate half is not `aria-hidden`.
- [x] `raw-addons-toc` — Table of Content (free) — 10 blocks: layout ×10
  - Fixed `_table-of-content.scss`: L9 pills nested sub-headings inside the parent pill — sub-lists flattened (`display: contents`), long pills ellipsised; L5 numbered only top level — nested `counters()` (1.1, 1.2); L10 header divider; theme box-shadow on the toggle button reset.
  - Fixed `table-of-content/default.php` + `TableOfContent.php`: L10 "Collapsible" had no toggle unless the Collapsible switch was on (= L1) — L10 always collapsible, "Collapsed by Default" shown for it.
  - The test page has no h2/h3, so every TOC hides itself — seed headings into the iframe and re-eval `assets/js/widgets/table-of-content.js`. Open (not style): in the editor the widget is invisible on a page without headings — no placeholder; L5 + "Show Numbers" double-numbers; L7 "Sidebar Fixed" is not sticky.
- [x] `raw-addons-data-table` — Data Table (free) — 10 blocks: layout ×10
  - Fixed `_data-table.scss`: Astra's `table, td, th { border }` grid showed on every layout (L4 "Minimal Lines" had vertical rules, last row open at the bottom) — widget resets borders, each layout sets its own; L1 = L2 (both striped) — L1 now row dividers; L9 gradient restarted per header cell — moved to `thead tr`; L10 glass invisible on white — gradient backdrop.
  - Faint sub-pixel seams between solid header cells are Chrome antialiasing at fractional column widths, not borders. Not style: `tfoot` (Show Footer) has no styling in any layout.
- [x] `raw-addons-source-code` — Source Code (free) — 10 blocks: layout ×10
  - Fixed `_source-code.scss`: Astra's bare-`pre` light background/padding painted over every dark theme's body (L1/L3/L5–L9 code unreadable) — `.sc-pre` resets it; L10 "Minimal" hid the whole header and with it the Copy button — header now floats as just the button; L5–L9 differed only by a shade of near-black — each gets its palette's accent on the language label.
  - Not style: Copy does nothing when `navigator.clipboard.writeText` rejects (e.g. in the test iframe) — no fallback or feedback. No syntax highlighting, so the "VS Code / Monokai / Dracula" themes are background + text colour only. Tablet: L1–L3, L9–L10 shot + checker.
- [!] `raw-addons-pdf-viewer` — PDF Viewer (free) — 10 blocks: layout ×10
  - Fixed `PdfViewer.php`: Height default 600px overrode L10's 80vh (L10 = L1) — removed (SCSS keeps 600px).
  - Fixed `_pdf-viewer.scss`: L7 `perspective rotateX` resampled the embedded document (jagged text) — inset white floating card instead; L9 glass invisible on white — gradient backdrop, transparent footer.
  - Open (product decision): L10 "Full Bleed" never bleeds — `--page-padding` is defined nowhere; true bleed needs `100vw`, which adds a horizontal scrollbar on classic-scrollbar systems.
  - Test with `{"pdf_url":"http://test.local/wp-content/uploads/rawtest/pdf-stand-in.html","show_download":"yes"}` — a real PDF (`uploads/rawtest/rawtest.pdf`) loads Chrome's PDF viewer, which detaches/freezes the claude-in-chrome harness. Desktop shot on the page directly (1642px); mobile all blocks seen at top, tablet L5–L6 + checker.
- [x] `raw-addons-age-gate` — Age Gate (free) — 10 blocks: layout ×10
  - Fixed `_age-gate.scss`: L2/L8 title invisible (theme colours h2) — title inherits the card colour; theme box-shadow on the Exit button; L6/L10 bars squashed buttons into 2 lines and the disclaimer into a column — grid (text | buttons, disclaimer under), flush to the screen edge, stacked ≤767; L7 = L1 — logo/18+ badge on the card's top edge; editor: fixed overlays covered the whole canvas — previewed in place under `.elementor-editor-active`.
  - Fixed `default.php`: L5 "DOB Picker" = L1 unless "Use DOB" was on — L5 always asks; L7 renders an `{min_age}+` badge when no logo. `AgeGate.php`: Enter button colour defaults overrode L9's red — removed.
  - Test one overlay at a time in a viewport-sized iframe (they are `position: fixed`, so a tall iframe stretches them). A clicked Enter is remembered in sessionStorage per widget id — clear it, or the gate (also in the editor) stays hidden.
- [!] `raw-addons-calendly` — Calendly (free) — 10 blocks: layout ×10
  - Fixed `_calendly.scss`: L9 glass invisible on white — gradient backdrop; ≤480 L6/L9 padding 8px. `calendly/default.php`: inline `min-width:320px` overflowed the padded L9 wrapper at 375 — now `min(320px, 100%)` in SCSS.
  - Open (product decision, same as PDF Viewer L10): L10 "Full Width" is only a taller L1 — `margin-inline: 0` does nothing; a real bleed needs `100vw`.
  - The default URL embeds Calendly's 404 page — fine for frame styling; a real event page needs an account. Calendly frames paint late (8s+) in a background tab. Not style: the template prints Calendly's `widget.js` `<script>` once per widget.
- [-] `raw-addons-advanced-google-map` — Advanced Google Map (free) — 10 blocks: layout ×10
  - Not testable: needs a Google Maps API key (`api_key` setting) — without one every layout is an empty 420px canvas, so the map styles (L6–L9 JSON styles, L8 satellite) cannot be judged. Re-run with `'{"api_key":"…"}'` once a key exists.
  - Seen without a key (not style): the red "API key is required" notice prints on the public frontend for visitors, under a blank 420px box — should be editor-only. L10 "Full Bleed" has the same undefined `--page-padding` as PDF Viewer / Calendly L10.
  - Fixed `AdvancedGoogleMap.php`: `Height` default 420px restated the SCSS and overrode L10's 60vh — removed (blank-canvas heights confirmed: L10 now taller).
- [x] `raw-addons-animated-link` — Animated Link (free) — 10 blocks: layout ×10
  - Fixed `_animated-link.scss`: `.al-link { overflow: hidden }` clipped the −2px underline (L1/L2 hover showed nothing) and cut L5's glow into a hard box — removed; L7 "Clip Reveal" was invisible at rest (chars `clip-path`-ed away) — readable at rest, staggered accent recolour on hover; L10 shimmer band rested on the first letter — 300% gradient so it is off-screen at both ends.
  - Fixed `AnimatedLink.php`: accent default painted `::before` solid for every layout — L8 "Border Draw" hover was an opaque blue box over the text — accent is now `--al-accent`, no default.
  - Hover verified by real mouse hover at desktop; L10 sweep checked by pausing the animation at 400ms. Not style: L7 uses `str_split`, which breaks multibyte text into bytes.
- [x] `raw-addons-creative-button` — Creative Button (free) — 10 blocks: layout ×10
  - Fixed `_creative-button.scss`: `.cb-wrap` is the root, written as a descendant — never flex, so Alignment (default center) did nothing and every button sat left — `&.cb-wrap`; L1 skewed fill peeked in at rest — −110%; L3 bare text at rest — faint inset outline; L4 fixed 48px height mis-centred the text and L10 double-padded (span + size padding) — both stack their two labels in one grid cell, L4 swaps downward, L10 slides up and turns accent; L9 ring clipped by `overflow: hidden` — visible.
  - Fixed `CreativeButton.php`: accent default painted `::before/::after` of every layout — now `--cb-accent`, no default; SCSS effect colours read it.
  - All 10 hovered with the real mouse at desktop; L7 ripple adds `is-rippling` on click.
- [x] `raw-addons-super-button` — Super Button (free) — 10 blocks: layout ×10
  - Fixed `SuperButton.php` (+ `FunFactor.php`): icon default used library `'solid'`, which Elementor does not know, so Font Awesome was never enqueued and every icon was blank (L3 split had an empty slot, L8 an empty icon button) — `'fa-solid'`; `super-button/default.php` maps saved `solid/regular/brands` to `fa-*` so existing widgets heal too.
  - Fixed `_super-button.scss`: the inline-SVG icon was unsized (huge, black, wrapped the label) — 1em, `currentColor`, raised above L6's ripple fill; L10 banner stacks ≤600.
  - Hovered L5/L6/L8 with the mouse; all others rest-checked at 3 viewports.
- [x] `raw-addons-title-tips` — Title Tips (free) — 11 blocks: layout ×10, trigger_type ×2
  - Fixed `_title-tips.scss`: every tooltip shrank to ~70px (absolute at `left:50%` of a tiny inline trigger) and wrapped every other word — `width: max-content`; CSS `:hover` also opened the "click" trigger variant — tooltips open only on `.is-visible` (JS adds it on hover or click); L6 glass white-on-white — frosted dark glass; L8 "Neon" = L1 — cyan neon border/glow.
  - Fixed `title-tips.js`: tooltips on triggers near the screen edge ran off it (all of them at 375/768) — `keepInViewport()` slides top/bottom tips by `--tt-shift` (arrow stays on the trigger) and flips L3/L4 sides; the click handler now goes through `show()`. `TitleTips.php`: Max Width default 220 overrode L10's 320 — removed.
  - Verified: real mouse hover (L1), click variant ignores hover / opens on click / closes on outside click. Checker's remaining flag is the open tooltip extending above its block — expected for a popup.
- [x] `raw-addons-fun-factor` — Fun Factor (free) — 10 blocks: layout ×10
  - Fixed `_fun-factor.scss`: the icon (inline SVG) collapsed to 0×0 in its flex wrapper, so no layout showed one — L2 "Icon + Number Card" and L3 "Inline" lost their point — sized 1em, `currentColor`; L6 terminal prompt inherited centre alignment — left. (`FunFactor.php` icon library `solid` → `fa-solid` was fixed in the Super Button run.)
  - Counters animate on scroll-in with rAF, which crawls in a background tab — set `.ff-number` text by hand to judge the final width (250 fits L10 at 375). L5's ring always ends full (it fills to `current / end`): decorative, not a percentage.
- [x] `raw-addons-text-scroll` — Text Scroll (free) — 10 blocks: layout ×10
  - Fixed `_text-scroll.scss`: each `.ts-inner` is one copy but animated `-50%` of its own width — every loop jumped (end frame ≠ start) — `-100%` for left/right/up; L9 "Stacked Rows" rendered one row — two rows, the second 1.5× slower.
  - Fixed `text-scroll/default.php`: 5 items made an 875px copy in a 1140px track, so the loop showed an empty band — repeat to ≥12 items per copy, `--ts-speed` scaled by the repeat so the configured speed holds; L9 renders two tracks. `TextScroll.php`: Gap default 60 overrode L3's 0 (vertical items off-centre) and L4's 80 — removed.
  - Verified seamless by pausing every animation at 0% and 99.95% of its duration — identical frames.
- [x] `raw-addons-scrolling-image` — Scrolling Image (free) — 12 blocks: layout ×10, direction ×3
  - Fixed `_scrolling-image.scss`: root rules were written as `.si-wrap` *inside* `.raw-addons-scrolling-image` (same element), so no `overflow:hidden` — every strip ran past the column (1020px page scroll); `.si-inner` animated `-50%` of one copy — loop jumped — `-100%`; L9 row copies shrank (570px) — `flex-shrink:0`; Direction "Up" had no window (1400px tall) — `.si-is-vertical` 400px window shared with L10; L7 rotated the 3360px track about its own centre (visible end ~1.9× magnified) — tilt the window instead; L7/L8 shadow/zoom clipped — vertical padding; L5 400px banner on mobile — 280×160.
  - Fixed `scrolling-image/default.php`: 5 images = 1120px copy in a 1140px window (empty band) — repeat to ≥12 items, speed scaled; adds `si-is-vertical`. `ScrollingImage.php`: Gap/Width/Height defaults (24/200/140) overrode L5's 400×220 and L10's 160×120 — now no default, set `--si-gap/--si-img-w/--si-img-h`.
  - Feed real images (attachments 66–69) — the placeholder default makes every layout look alike. Pause-on-hover not exercised (behavioural).
- [x] `raw-addons-image-hover-effect` — Image Hover Effect (free) — 10 blocks: layout ×10
  - Fixed `_image-hover-effect.scss`: overlay icon (Elementor inline SVG) collapsed to 0×0 — sized 1em, `currentColor`; L10 "Clip Reveal (diagonal)" grew left→right, the same wipe as L7 — triangle from the top-left corner; L6 JS tilt snapped — `transition: transform`.
  - Verified hover end-states by reading computed styles under a real mouse hover (transitions off): all 10 distinct. RawTest images are flat colours, so zoom/rotate are only visible in the numbers. Pass an `icon` in the settings JSON — no default icon.
  - Open (product call, not fixed): overlay title/text is hover-only, so touch devices never see it.
- [x] `raw-addons-image-swap` — Image Swap (free) — 10 blocks: layout ×10
  - Fixed `_image-swap.scss`: CSS `:hover` also swapped the "Click" trigger — hover rules now `:not([data-isw-trigger="click"])`; L8 "Diagonal Wipe" was a straight right→left wipe — triangle from the bottom-right corner; L5/L6 flips had no depth (`perspective` on `.isw-wrap` never reaches the grandchild flipper) — perspective on `.isw-link`.
  - Verified hover end-states via computed styles under real hover (all 10 distinct), mid-flip / mid-wipe frames by setting the transform by hand, click trigger ignores hover. Images render `alt=""` (non-style, not chased).
- [x] `raw-addons-photo-stack` — Photo Stack (free) — 10 blocks: layout ×10
  - Fixed `_photo-stack.scss` (rewritten): root rules nested as `.ps-wrap` under the root (same element) never matched — no flex centring, no height, items piled top-left; L1/L2 "Fan Right/Left" were the same symmetric fan — pivot on opposite bottom corners; L3/L5/L7 read `--ps-z` nobody set, so all photos sat on one spot; L10 was an empty block until hovered — now a neat pile that fans out; mobile: photos 130×160, L3 tighter spread, L9 two columns.
  - Fixed `photo-stack/default.php`: vars only emitted for L1/2/4/6 and L4's scatter branch was unreachable (`elseif` after an array containing layout-4) — every item now gets `--ps-i/z/off/rot/tx/ty`. `PhotoStack.php`: Width/Height defaults overrode L9's 100% — no default, `--ps-w/--ps-h`.
  - Fixed `photo-stack.js`: L8 arc wrote an inline `transform` (killed the CSS hover scale) — writes vars; radius scales to the photo and is capped to the wrapper (overflowed at 375); L10 stagger timers cleared on mouseleave.
  - Arc radius is computed once at init; resizing across breakpoints without reload keeps the old arc (not chased).
- [x] `raw-addons-single-image-scroll` — Single Image Scroll (free) — 10 blocks: layout ×10
  - Fixed `_single-image-scroll.scss`: L10 "Split Reveal" halves sat inside `.sis-link`, not the flex figure — stacked at natural height (~2× too tall), and each half showed the same centre crop — `.sis-link` is the flex row, img 200% wide with the right one shifted back, slides ±50%; L7 "Sticky Scroll" never stuck (sticky img inside an overflow:hidden figure of its own height) — image `position:fixed` clipped by `clip-path: inset(0)` on the frame; L9 JS tilt snapped — eased.
  - Fixed `single-image-scroll.js`: L1 parallax travel (±speed·50px) exceeded the fixed 1.1 overscan (±21px) at high intensity — scale grows with intensity, travel capped to it.
  - Use a photo (`uploads/2026/01/hoodie-with-logo-2.jpg`), not the flat RawTest images — the split/parallax are invisible on a flat colour. L7 cannot be judged inside the test iframe (100vh = iframe height); check it on the page itself. Reveal layouts crawl in a background tab — inject `*{transition:none!important}` before judging them.
  - L7 fixed image breaks under any ancestor with a transform (Elementor motion effects) — inherent to the technique.
- [x] `raw-addons-image-stack-group` — Image Stack Group (free) — 10 blocks: layout ×10
  - Fixed `ImageStackGroup.php`: Item Size (80) and Border Radius (50%) defaults overrode every layout's shape (L2 12px, L7 8px, L10 needed `!important`) — no default, `--isg-size` / `--isg-radius` with per-layout fallbacks.
  - Fixed `_image-stack-group.scss` (rewritten): names were inside `overflow:hidden` items, so L6's never showed — img clips itself, L6 names sit beside the timeline, L8 names are the polaroid caption strip; L5 "Spread on Hover" claimed JS that does not exist and looked like L4 — CSS deck fans into a row on hover (`--isg-off` from the template); L7 collage scattered 80px tiles across 1140px — compact box; L10 dark band ran full width — hugs the frames; L3 offset alternate tiles; mobile: L5 tighter spread, L9 56px avatars (badge overflowed 53px).
  - Pass names + `show_count_badge` in the settings JSON — L6/L8/L9 decorate them.
- [x] `raw-addons-justified-grid` — Justified Grid (free) — 10 blocks: layout ×10
  - Fixed `_justified-grid.scss`: root `display:flex; flex-wrap` was nested as `.jg-wrap` under the root (same element) — every image sat on its own line; badges showed on all layouts — now only L10 "Label Badge"; L3 caption-below column; L9 caption contrast on the light glass; mobile overlay/polaroid tightened.
  - Fixed `justified-grid.js`: rows forced `rowHeight` and stretched widths, so every image was cropped — a full row now takes the height that fills the width at the images' own ratios; widths floored to 0.01px (no wrap from rounding); "Hide Incomplete" hid by item count, now by "would be stretched"; row height capped at width/2.5 so phones get 2–3 per row.
  - `JustifiedGrid.php`: Overlay Color default overrode L2's lighter tint and L9's glass — removed (SCSS base is the same .65).
  - All test attachments are square: set varied `data-ratio` on the items in the browser and nudge the iframe width (ResizeObserver re-lays out) to exercise justification.
- [x] `raw-addons-metro-grid` — Metro Grid (free) — 10 blocks: layout ×10
  - Fixed `MetroGrid.php`: Row Height (180) and Overlay Color defaults overrode L8/L9/L10's row heights, L7's checker tint, L9's lighter overlay *and* the hover lighten on every layout — no defaults.
  - Fixed `_metro-grid.scss`: per-tile Accent Color (`--mg-accent`) was emitted but never read — tints L7's alternate tiles, bottom bar elsewhere; L2 rendered exactly like L3 when tile 1 was already Large — full-width banner; L10 "Asymmetric Hero" became a full-width banner (tile 1's Large span) — hero pinned to the wide column, tiles 2–4 beside it; `grid-auto-flow: dense`; no mobile collapse (4 columns at 375) — 2 columns, layout placements reset.
  - Per-tile sizes (Large/Wide/Tall) dominate the layouts — feed mixed sizes; small-only tiles make the layouts look alike.
- [x] `raw-addons-loop-tab` — Loop Tab (free) — 10 blocks: layout ×10
  - Fixed `_loop-tab.scss`: root `display:flex` and every layout's `flex-direction` were nested as `.lt-wrap` under the root (same element) — L2 Left / L3 Right / L4 Bottom all rendered as top tabs; L8 open state keyed on the trigger class (never set right) — now `.lt-panel.is-active`, chevron 9px and centred; L10 select text clipped by the theme's fixed height; mobile: L2/L3 nav stacks on top and scrolls sideways (no stray scrollbar), tighter buttons/panels.
  - Fixed `loop-tab.js`: accordion indexed the hidden tab-nav buttons, so trigger i never matched panel i and the closed trigger stayed blue — indexes triggers, toggles their class/`aria-expanded`; autoplay now moves the L10 dropdown with the panel.
  - Test with `{"auto_play":""}` — autoplay (3s) swaps tabs between screenshots.
- [x] `raw-addons-multi-scroll` — Multi Scroll (free) — 10 blocks: layout ×10
  - Fixed `_multi-scroll.scss`: `overflow:hidden` on the wrapper made it a scroll container, so L2's sticky left panel never stuck — `overflow: clip`; L3/L4 scrolled panels that had no height (nothing to scroll), so both rendered like L1 — both panels are sticky one-section windows (under the admin bar, `--wp-admin--admin-bar--height`) over a wrapper `--ms-count × --ms-panel-h` tall; L7 sections half height (two rows share a screen); L6 image did not fill — theme `.entry-content img {height:auto}` beat `.ms-img`; L9 slide exposed the panel edge — wider sections; mobile: sticky off, sections 50vh.
  - Fixed `multi-scroll.js`: progress measured against `innerHeight` instead of the sticky panel; L3 only moved the right panel — left runs down, right runs up; runs once on init. `MultiScroll.php`: Section Height now sets `--ms-panel-h` (panels and sections read the same value). Template emits `--ms-count`.
  - Test in an iframe the size of a real window (e.g. 1300×860) and scroll *inside* it (`contentWindow.scrollTo` + a `scroll` event, `scroll-behavior:auto`) — a tall iframe makes `100vh` its own height.
- [x] `raw-addons-scroll-tabs` — Scroll Tabs (free) — 10 blocks: layout ×10
  - Fixed `ScrollTabs.php`: Nav Background (#fff) and Active Color (blue) defaults overrode L10's dark bar (its light labels vanished on white), L6's active pill (blue on blue), L7/L9 transparency and L8's tint — no defaults.
  - Fixed `_scroll-tabs.scss`: L4 timeline line ran 14px below the dots and past the last one — through the dot centres, stops at the last; L5 was a vertical column pinned to the top — a row with a track; L9 dots: inline sticky `top` beat `top:50%` (dots half off-screen) and, being fixed, floated over the whole page — centred, shown only while the widget is on screen; mobile: one swipeable nav row, no scrollbar band.
  - Fixed `scroll-tabs/default.php` + `.js`: the sticky nav hid under the admin bar — `top` adds `--wp-admin--admin-bar--height`; click/observer offset subtracted L2's full-height sidebar (100vh) — side navs no longer count their height; L9 visibility observer.
  - Background-tab IntersectionObservers only fire when a frame paints — take a screenshot before reading an IO-driven class.
- [x] `raw-addons-scroll-sequence` — Scroll Sequence (free) — 10 blocks: layout ×10
  - Fixed `_scroll-sequence.scss`: frame images never cover-fit — theme `.entry-content img {height:auto}` tied with `.ssq-frame img` and won, so a width-scaled image overflowed each frame — `.ssq-outer .ssq-frame img`; sticky box hid under the admin bar; L6/L8 wipes showed the background past half-way (outgoing frame collapsed while the new one was still wiping) — outgoing waits .4s, active on top; L10 "HUD" padding never moved the absolute frames — frames stop 60px short, progress + counter sit in the dark strip; L10 caption contrast.
  - Fixed `scroll-sequence.js`: progress ran against `innerHeight` instead of the 80vh sticky box (last frame reached early).
  - Feed 4 distinct frames + captions (L9/L10). End states only were judged (transitions do not advance in a background tab); the wipe fix is by construction.
- [x] `raw-addons-lord-icon` — Lord Icon (free) — 10 blocks: layout ×10
  - Fixed `lord-icon/default.php`: L9 "Button Style" only rendered when a link was set, else fell through to the bare icon (= L1) — renders as a `<span>` button without a link.
  - Fixed `_lord-icon.scss`: L6 icon (blue/purple) vanished on the blue→purple card — white disc; L9 icon vanished on the blue button and was 80px tall — white chip, 28px.
  - Fixed: icons were blank in the Elementor editor — the template `wp_enqueue_script`ed the Lordicon player during render, which never prints in the editor's ajax render. Registered `lordicon-player` in `ScriptController` and returned it from `LordIcon::get_script_depends()`; verified 10/10 icons draw in the editor preview and on the frontend.
  - The checker's "no text and no media" on L1/2/3/7/10 is a false positive — the icon draws inside `<lord-icon>`'s shadow root (needs cdn.lordicon.com). Not chased: the Alignment control sets `text-align` on a flex wrapper, so it does nothing.
- [x] `raw-addons-image-carousel` — Image Carousel (free) — 10 blocks: layout ×10
  - Fixed (shared): no carousel initialised — cd13fc1 renamed the initialiser (`team-testimonial-slider.js`) to `.rawadd-swiper` / `data-rawadd-swiper` but 7 templates still emitted `mew-swiper` (image/team/testimonial/product/twitter carousels, advanced/creative slider). Renamed them to match; RESUME convention updated.
  - Fixed `ImageCarousel.php`: Title Color default (#fff) made the below-image titles of L3/L5/L8/L10 invisible; Overlay Color default replaced L6/L7/L9's glass/gradients; Image Height default overrode L5/L10 — no defaults.
  - Fixed `_image-carousel.scss`: `.ic-img` lost to the theme's `img {height:auto}` once the height default went — `.ic-wrap .ic-img`; L6 glass blurred the whole image — dark frosted strip at the bottom; pagination dots sat on the captions — own row under the slides, arrows re-centred.
  - Verified: 10/10 swipers initialise (frontend + editor), next arrow moves `realIndex` 0→1, 3/2/1 slides per view at desktop/tablet/mobile.
- [x] `raw-addons-team-carousel` — Team Carousel (free) — 10 blocks: layout ×10
  - Fixed `TeamCarousel.php`: Card Background default (#fff) hid L6's light text and L8's glass; Photo Height default (220) turned L2's 100px avatar into an oval — no defaults.
  - Fixed `team-carousel/default.php`: social links were bare `<i class="fab …">` — Font Awesome brands is never loaded (Elementor's inline-SVG icons experiment), so empty circles — rendered through `Icons_Manager::render_icon()`; L9 banner forced to one per view.
  - Fixed `_team-carousel.scss`: `.tc-wrap .tc-photo` (theme `img` height); white cards had no edge on a white page — shadow; L8 glass got a gradient backdrop; L9 socials floated as a third column — grid card; track padding so the shadow/hover lift is not clipped; dots in their own row.
  - Elementor caches a page's asset list in `_elementor_page_assets` — after changing `get_style_depends()` regenerate the page (or delete that meta) before judging.
- [x] `raw-addons-testimonial-carousel` — Testimonial Carousel (free) — 10 blocks: layout ×10
  - Fixed `TestimonialCarousel.php`: Card Background (#fff) default turned L6's dark card, L7's glass and L8's transparent card white (L6/L7 light text invisible); Star/Quote-mark colour defaults overrode L5/L7 — no defaults.
  - Fixed `_testimonial-carousel.scss`: L2 "Avatar Left" rendered like L1 — grid card, avatar column beside stars/quote/name; L4 speech bubble white-on-white (tail invisible) — tinted bubble + tail; L7 glass got a gradient backdrop; avatar/logo scoped above the theme `img` rule; track padding for shadows/tail, dots in their own row.
  - Carousel init relies on the `rawadd-swiper` rename (Image Carousel run). Arrows default off — test navigation with a dot (realIndex 0→1 verified).
- [x] `raw-addons-advanced-slider` — Advanced Slider (free) — 10 blocks: layout ×10
  - Fixed `advanced-slider/default.php`: buttons rendered only with a URL, so the default/fixture slides had none — a `<span>` button without a link.
  - Fixed `_advanced-slider.scss`: L7 Ken Burns animated the slide's own `transform`, overwriting Swiper's fade positioning (slides after the first could go blank) and zooming the text — zooms a `::before` copy of the background; L5 side caption floated mid-slide — full-height panel; L6 white text on a 0.2 tint — text shadow; mobile: stacked split pushed the text out of the slide — photo 42%, arrows hidden (they covered the text).
  - Fixed (shared) `team-testimonial-slider.js`: `__paginationType` (fraction/progressbar) was never passed to Swiper — `pagination.type`; needs `npx wp-scripts build` (lands in `assets/js/frontend.js`).
  - 100vh slides: test in a window-sized iframe. Verified L7 next arrow → realIndex 1 with the slide transform intact.
- [x] `raw-addons-creative-slider` — Creative Slider (free) — 10 blocks: layout ×10
  - Fixed `_creative-slider.scss`: L1/2/4/6–10 put the track at `overflow:visible`, so the parked neighbour slides spilled over the page (1291px horizontal scroll) and over the next widget (L8/L9) — the widget box clips (`overflow:hidden` on `.cs-wrap`), with room for L1's cube shadow and L4's fanned cards; L3 coverflow used full-width slides (nothing to tilt) — 60%; L4 card stack sized to a card; captions lifted clear of the dots.
  - L5–L10 are transition variants: at rest they look alike by design (L6–10 show the caption, L1–5 on hover). Verified L9 (vertical creative) next → realIndex 1, no spill.
- [x] `raw-addons-remote-carousel` — Remote Carousel (free) — 10 blocks: layout ×10
  - Fixed `_remote-carousel.scss`: L2/L3 sidebar — the main Swiper sat in a flex item at `min-width:auto` and grew without limit (page 220,080px wide; froze the tab) — `min-width:0`, and `align-items:stretch` when stacked (≤768 still ran 70,000px+); vertical thumbs were each 500px tall (Swiper's `height:100%`), so only one showed — auto height; L7 "Top Strip" had no rules (= L1) — strip above; L9 film strip on a dark sprocket band; L4 dots were pills (theme button padding); L5 number/title/caption ran on one line — grid; L8 accordion caption took the theme's white button text.
  - Fixed `remote-carousel/default.php`: L6 got a dead (never initialised) thumbnail strip — removed. `remote-carousel.js`: sidebar thumbs vertical only above 768px (Swiper breakpoint) instead of a CSS row hack.
  - Verified: accordion click syncs the slide; 15/15 swipers initialise on desktop/tablet/mobile and in the editor.
- [x] `raw-addons-promo-box` — Promo Box (free) — 10 blocks: layout ×10
  - Fixed `PromoBox.php`: Button BG/Text defaults overrode L3's white-on-gradient button — no defaults; Alignment also sets `--pb-justify` (text-align never moved the flex rows, so buttons/countdown stayed left under centred text).
  - Fixed `_promo-box.scss`: buttons/countdown follow `--pb-justify`; L4 floating badge was half clipped by `overflow:hidden`; L10 coupon code is a `<button>` that took the theme's white text (invisible); L7 strip squeezed the title to one word per line — badge/title/subtitle/buttons only; L8 glass got a gradient backdrop; mobile coupon/strip wrap and centre.
  - Pass an `image` (L2/L5/L8 split/hero, inline in L4/L7/L9/L10) — no default image.
- [x] `raw-addons-comparison-table` — Comparison Table (free) — 10 blocks: layout ×10
  - Fixed `ComparisonTable.php`: Highlight Color painted the highlighted column's body cells solid blue under dark text — body cells get a 9% tint; Header Background (set on the `<tr>`, hidden behind the cells) turned L5's transparent header dark; Header Text/Stripe defaults overrode L5/L3/L10 — no defaults; header-bg selector moved to the cells.
  - Fixed `_comparison-table.scss`: `!important` on the highlighted header blocked the control; L3 was #0f172a vs L1's #1e293b (identical) — a dark table; L8 flood-filled whole cells — pill badges on a new `.ct-val` span (template); L9 sticky header never stuck (the overflow-x box is a scroll container) — unclipped ≥768px, under the admin bar, static on phones; L10 glass got a gradient backdrop; column icons (inline SVG) filled the header — 1em.
  - Feed `col_icon`s and 10+ rows with section rows (L7 needs >480px to scroll; L9 to stick). Verified L9 header at 32px (admin bar) mid-scroll.
- [x] `raw-addons-price-menu` — Price Menu (free) — 10 blocks: layout ×10
  - Fixed `PriceMenu.php`: Price Color / Divider Color defaults overrode L5's chalkboard (yellow prices, dark dividers) — no defaults.
  - Fixed `_price-menu.scss`: in the grid layouts section titles and `.pm-divider`s were grid cells — in L10 every dish stacked in the left column with dividers on the right — titles span the row, dividers hidden, L10 column rule drawn as a centred background line; L4 double lines (item border + divider); L8 = L1 — bold dotted leaders, no dividers; leader started half-way (body and leader both flex:1) — body sized to content, price pushed right; mobile: two-column layouts stack, leaders hidden.
  - Feed items with section titles, images, badges, a popular flag and an old price — the fixture has no images (L3 is an image card).
- [x] `raw-addons-advanced-pricing-table` — Advanced Pricing Table (free) — 10 blocks: layout ×10
  - Fixed `AdvancedPricingTable.php`: Columns wrote `grid-template-columns` at Elementor specificity — beat the tablet/phone collapse (3 columns at 375) and L7/L10's single column — now sets `--apt-cols`; Card Background (#fff) whitewashed L3's dark cards and L9's glass, Check colour overrode L3 — no defaults.
  - Fixed `_advanced-pricing-table.scss`: grid reads `--apt-cols`; L5 "Minimal Outlined" = L1 on a white page — centred, outlined buttons, no shadow/lift; L8 "Icon Feature" = L1 — check/cross in round chips; L9 glass got a gradient backdrop; L7 horizontal rows stack on phones.
- [x] `raw-addons-pricing-table-pro` — Pricing Table Pro (free) — 10 blocks: layout ×10
  - Fixed `PricingTablePro.php`: Columns wrote `grid-template-columns` and beat the tablet/phone collapse — sets `--ptp-cols`; Card Background (#fff) whitewashed L3's dark cards, Toggle Active Color overrode L7's dark segment, Check colour — no defaults.
  - Fixed `_pricing-table-pro.scss`: grid reads `--ptp-cols`; "Billed $X / year" sat inline after "/ mo" (flex item) — own line; L10 sticky toggle offset below the admin bar.
  - Verified the Monthly/Annual toggle with a real click (9/29/79 → 7/23/63). L1/2/4/5/7/8/9 differ only in the toggle's look — by design.
- [x] `raw-addons-advanced-comparison-table` — Adv. Comparison Table (free) — 10 blocks: layout ×10
  - Fixed `AdvancedComparisonTable.php`: Header Background painted the empty corner cell and L5's transparent header dark, Header Text (#fff) hid L5's header, Stripe painted light rows into L4's dark mode — no defaults; header-bg skips the corner cell.
  - Fixed `advanced-comparison-table/default.php`: plan buttons needed a URL (fixture had none) — `<span>` button without one.
  - Fixed `_advanced-comparison-table.scss`: corner cell lost its transparency to `.act-header-row th`; L2 sticky header never stuck inside the overflow-x box — unclipped ≥768px, under the admin bar, opaque corner, static on phones; L9 sticky on the cells; L3 highlighted button blue on blue; phones: 110px feature column, tighter cells.
  - Verified L2 header at 32px mid-scroll and the L10 tooltip under a real hover. Outer page is 1774 CSS px wide but screenshots are 1512 px — scale hover coordinates by ~0.85.
- [x] `raw-addons-bar-chart` — Bar Chart (free) — 10 blocks: layout ×10
  - Fixed `bar-chart/default.php`: L3 "Grouped" = L1 (Chart.js groups by default) — slim bars with clear group gaps; L6 "Gradient Tones" only tinted the background — bars fade from colour to a pale tint; L8 "No Grid" hid the whole x axis (no month labels) — only gridlines/axis lines go.
  - Fixed (shared) `chart-widgets.js`: the `_neon` flag (bar L10, radar) reached Chart.js and did nothing — a glow plugin draws each dataset with a shadow in its colour; `applyGradients` takes per-dataset stops and only sets `fill` on line charts.
  - The fixture's per-dataset colours override the dark/pastel/neon palettes — by design. Bars animate in slowly in a background tab — wait or call `chart.update('none')` before judging heights.
- [x] `raw-addons-line-chart` — Line Chart (free) — 10 blocks: layout ×10
  - Fixed `line-chart/default.php`: L4 "Multi-Line Comparison" had no settings of its own (= L1) — heavier lines, a different hollow marker per series, legend on top keyed by marker; L8 "No Grid" hid the whole y axis — keeps the value labels; L10 points-only legend had empty swatches (line width 0) — point-style legend.
  - L9's gradient area relies on the shared `chart-widgets.js` (Bar Chart run) — still fills for line charts.
- [x] `raw-addons-pie-doughnut-chart` — Pie &amp; Doughnut Chart (free) — 10 blocks: layout ×10
  - Fixed `pie-doughnut-chart/default.php`: L7/L8/L10 differed only by palette, which per-segment colours skip — rendered like L1/L2 — L7 flat pie keyed from the side, L8 tints the colours in use to pastel, L10 exploded segments.
  - Fixed (shared) `chart-widgets.js`: L6's HTML centre label was centred on the canvas box, so the bottom legend left it below the ring's centre — positioned from `chart.chartArea` after layout.
  - Pass `center_text` / `center_value` for L6. Charts animate slowly in a background tab — set `options.animation=false; chart.update()` before judging shapes.
- [x] `raw-addons-polar-area-chart` — Polar Area Chart (free) — 10 blocks: layout ×10
  - Fixed `polar-area-chart/default.php`: L4 "Outlined" drew the border in the fill colour (invisible) — tinted fill + solid edge; L3 pastel skipped by per-segment colours (= L1) — tints the colours in use; L6 "Vivid" = L1 — white seams; L8 "Large" was the default height — ×1.4; radial tick labels sat on Chart.js's white backdrop (white boxes on L2 dark) — transparent.
  - Fixed `_polar-area-chart.scss`: L6 `border-radius:50%; overflow:hidden` clipped the chart and legend into a circle — removed.
  - Charts mount on the first paint after load (IntersectionObserver) — screenshot, then `chart.options.animation=false; chart.update()`, then judge.
- [x] `raw-addons-radar-chart` — Radar Chart (free) — 10 blocks: layout ×10
  - Fixed `radar-chart/default.php`: L4 "Multi-Dataset" had no settings of its own (= L1) — hollow per-series markers, every other series dashed, point-style legend; L5 pastel skipped by per-dataset colours — tints the colours in use; L7 "Large" was the default height — ×1.4; L9 "Neon" never set the glow flag — `_neon` (drawn by the shared plugin from the Bar Chart run); L10 ≈ L3 — circular web.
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
