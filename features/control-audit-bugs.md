# Widget control audit — bugs found (2026-11-19)

Found while adding Elementor control descriptions to both plugins. **Section A fixed 2026-11-19 (uncommitted); B–D still open.** Not done in A: `filter_nav_icon` (arrows hard-coded in AjaxFilter.php); Projects widget is not registered at all.
Line numbers are approximate (descriptions were added above them). "P" = raw-addons-pro, "F" = raw-addons (free).

## A. Settings that are broken or do nothing — FIXED

| Plugin | Widget / file | Problem |
|---|---|---|
| P | ContentSwitcher.php ~437 | `function_exists( 'Elementor\Plugin' )` tests a class → always false, so "Template ID" content never renders. Use `class_exists`. |
| P | LoopGrid.php ~485 | Query has no `paged`; with pagination on, every page shows the same posts. |
| P | advanced-data-table.js `render()` | Always slices to `rowsPerPage`; with pagination off only the first 5 rows are reachable. |
| P | ImageSwap — image-swap.js:6 | Click trigger calls `preventDefault()` on the wrapper, so the Link never opens. |
| P | AdvancedSearch.php ~250 | Category select is sent as `cat_slug`, which normal search ignores; `post_types` only affects live suggestions. |
| P | AnimatedCounter.php ~356 | Thousands separator "None" becomes `''`, JS falls back to `,` (`|| ','`). |
| P | StickyVideo.php ~337 | Embeds load only on thumbnail click; with Custom Thumbnail cleared the video never appears. `autoplay` has no effect on embeds. |
| P | BusinessHour.php | `time_format` never read; "today" uses row position + UTC (`gmdate`) instead of the site timezone. |
| P | MultiScroll.php | Left repeater `content_type = image` + `image` never rendered; `speed_left/right` shown for layout-3 but only layout-4 uses them. |
| P | TwitterXFeed | X API v2 rejects `max_results` < 5, so 1–4 return nothing; failed lookups cached empty 24 h; label "Like / Reply" but links are like/repost. |
| P | Instagram / Facebook feed templates | Failed API calls cached as empty for the whole cache time; Instagram `media_count` not capped at 30; "Open on Instagram" and "New Tab" identical. |
| P | EventCalendar | `event_end_date`, `event_description` never displayed; card styles 3 & 7 ignore `event_link`. |
| P | one-page-nav.js | `scroll_duration` unused (native smooth scroll). |
| P | TOC / SingleImageScroll JS | A value of 0 is replaced by the default (`|| 80`, `|| 0.4`). SingleImageScroll `parallax_speed` shown for Style 9 but only Style 1 uses it. |
| P | AdvancedComparisonTable | Feature rows have only `val_1`–`val_4`; plan columns 5+ always show "—". |
| P | SuperButton.php | Badge + Progress Bar sections show for every style; badge ignored in 2/3/8, progress bar only renders in style 2 (needs conditions). |
| P | AdvancedGoogleMap | "Style 8 — Satellite View" doesn't change the map type. |
| P | BarChart / PieDoughnut | `ds_color` / `seg_color` have defaults, so per-style palettes only apply after clearing the colour; `show_grid` no-op on Style 2. |
| P | SvgDrawing.php | Stroke selectors miss `polygon`/`rect` → Star preset ignores stroke width. |
| P | OffCanvas | Default text promises shortcodes; template only runs `wp_kses_post`. |
| P | ParallaxImage | Slider allows 1, JS caps at 0.8. |
| P | ScrollReveal render | Image type uses the hidden Title ("Card Title") as alt text. |
| F | NewsTicker.php:133 | Effect options `slide-left/up…` but JS checks only `'slide'` → everything fades. |
| F | NewsTicker.php:151 | Position Fixed Top/Bottom: no code adds `.bn-fixed-*`; setting + Custom Position do nothing. |
| F | Slider.php | `slider_source` (Posts), `direction`, `pause_on_interaction` never read; per-slide container/content width use `{{WRAPPER}}` (hit every slide); Sub Title render checks `split_words_title`; slide button is a `<div href>`; `rawadd-bg-zoom-in/out` have no CSS in slider.css; option `'4000'` labelled "3000ms" (also SectionTitle:704). |
| F | SectionTitle.php:407 | `subtitle_icon_size` is NUMBER but selector uses `{{SIZE}}` → never applies. |
| F | Countdown.php:440 | "Visitor Local Timezone" unused (JS ignores timezone; server treats as UTC). |
| F | Projects.php | `Fns::grid_column()` checks `list-1/list-3` but ids are `list/list-2`; `Fns::entry_content()` gets a string not array (Excerpt Limit no-op, possible warnings); `meta_list` passed as `include`, never read; layout labels use text domain `raw_addons`. |
| F | InfoBox | `image_space` targets `.icon-position-top` but Top's value is `center`; `icon_h_align` shares `prefix_class` with `icon_position`; image size ignored in 11/12 templates (hard-coded `full`); Hover Animation class has no CSS. |
| F | AjaxSearch | No front-end JS: suggested words link to `#`, category select does nothing. |
| F | HotSpot.php:67 | Image-size group control never used (template prints full URL). |
| F | PricingTable.php:289 | `faature_list_title` never rendered by style-1; `badge_style` lacks `enable_badge` condition; `.footer-text` printed when empty. |
| F | Team.php | `space_between` uses `?: 30` (0 impossible); placeholder `#` social links show on live pages. |
| F | FunFactor (fun-factor.js) | `Math.round` drops decimals; initial `number_format($start)` adds commas even with separator off. |
| F | LightBox template:26 | Image-trigger styles need `trigger_image['id']`; placeholder has none, so the fallback button shows. |
| F | Shared traits | Read More style selectors target `.entry-footer .btn` but markup is `raw-btn post-read-more` (PostReadMoreTrait:69); `author_avatar` saves `'yes'` but Fns.php:1293 checks `'on'`; Order by meta value never sets `meta_key` (PostQueryTraits:205, also Projects); `filter_nav_icon` and `slider_column` never read; `filter_style` default `'default'` not an option. |
| F | PostQuery.php:82 | `(int) self::$data['post_limit'] ?? 6` precedence bug — fallback never applies. |

## B. Security / escaping

| Plugin | Where | Problem |
|---|---|---|
| F | templates/elementor/marquee/text.php | Item link `href` built without `esc_url`. |
| F | PostMeta.php:131 | Author prefix printed unescaped. |
| F | social-share/default.php:49 | Custom title/URL not URL-encoded before JS builds share links (`&`, spaces break them). |

## C. Accessibility

- HoverBox template: hover layer is `aria-hidden="true"` but contains a focusable link.
- SocialIcon: icon-only styles give links no accessible name; `nofollow` ignored unless the link opens in a new tab.
- ImageHoverEffect template ignores the link's nofollow.

## D. Labels, typos, dead options (cosmetic)

- Typos: "Zoon In/Out" (PostThumbnailTraits:83), "Icon Positioin" (InfoBox), "Desecending"/"Conents" (ProjectIsotope), "Category Background:hove" (CategoryBlock:426).
- Wrong labels: InfoBox `readmore_border_radius` "Read More Padding"; Download "Title Spacing" (is icon gap); Marquee `icon_margin` "Item Gap" (duplicate of `item_gap`); CategoryBlock `category_bg` "Category Color"; `thumb_meta_position` vertical align titled Left/Center/Right; PostLayoutTraits list-1/2/3 all "Layout 3", hover-1 "Layout 4"; NewsTicker Layout 8 uses newsticker-7.svg.
- Defaults not in options: `general_meta` includes `category`; `filter_style` `'default'`; Projects `post_source` array default on a SELECT.
- Missing conditions: `readmore_link` (no External Link condition); MultiScroll speeds.
- `filter_dropdown_placeholder` renders as a `<label>`, not a placeholder.
- HorizontalTimeline: `dot_color` is both a repeater field id and a widget control id.
- Uses `get_settings()` instead of `get_settings_for_display()` (dynamic tags unresolved): DataTable, Download, FlipBox, LogoGrid, NewsTicker, ProjectIsotope.
- Untranslatable layout labels: Testimonial.php:79, Video.php:76.
- CategoryBlock: "Default from layout" columns renders 5 on desktop; group control name contains `:hover`.
- ProductRelated: `hide_out_of_stock` applied after the limit (documented in its description).
