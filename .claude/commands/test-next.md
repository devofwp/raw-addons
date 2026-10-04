---
description: Visually test the next widget in every style variant, in a real browser, and fix what is broken.
argument-hint: "[-N | widget name(s), e.g. -3 or raw-addons-card raw-addons-tabs — omit for the next one]"
---

Visually test widgets in all of their style variants and fix every problem found.

Arguments: **$ARGUMENTS** — decide the batch from it:

- empty → **1** widget: the first `[ ]` entry in `features/new-widgets/VISUAL-TEST.md`.
- `-N` (e.g. `-2`, `-3`) → the first **N** `[ ]` entries, in queue order.
- one or more widget names → exactly those widgets, in the order given.

If VISUAL-TEST.md does not exist, create it with
`./features/new-widgets/dev.sh visual queue`. Entries marked `[!]` are revisited only
when named explicitly. If fewer `[ ]` entries remain than N, test what is left.

**Batches run sequentially.** The test page holds one widget at a time, so do Setup
steps 1–3 once, then for each widget in the batch run Setup 4–5, Test, Fix and the
per-widget Finish steps fully, before moving to the next. Update that widget's
VISUAL-TEST.md line as soon as it is done, so an interrupted batch loses nothing.
Re-run `dev.sh build` before a widget only if a previous widget's fix touched code.

## Setup

1. Read `features/new-widgets/RESUME.md` → "Environment", "Conventions" and "Known
   issues" (a known pre-existing issue is not a new finding — but it is fair game to
   fix if it shows up on this widget).
2. `./features/new-widgets/dev.sh doctor`. If the site is down, stop and say so — this
   command is *visual*; static checks alone are not a pass.
3. `./features/new-widgets/dev.sh build` so the widget CSS/JS on disk is current.
4. `./features/new-widgets/dev.sh visual <widget>` — writes the test page
   (default `http://test.local/test-4/`, override with `RAW_VISUAL_PAGE=<slug>`) with
   one block per style variant: `#rawtest-v-0`, `#rawtest-v-1`, … Each block has a
   grey `#N — Control (id) = value` label above the widget.
   - Base settings come from the fixtures demo page when it holds this widget, so
     data-driven widgets (products, posts, author, comments) render real content.
     If the output says `registered defaults` and the widget needs data, run
     `./features/new-widgets/dev.sh fixtures` first, or pass settings JSON as the
     second argument (e.g. `'{"post_source":"manual","post_id":"123"}'`).
   - WooCommerce widgets need WooCommerce active. If it is inactive, mark the entry
     `[-]` with that reason — do not activate plugins without asking.
5. Read the widget's source before judging it: its class in `app/Elementor/Widgets/`,
   its template(s) in `templates/elementor/<slug>/`, its SCSS in `src/sass/`, its JS.
   You need to know what each layout is *meant* to look like to call it broken.

## Scope — styles only

Test the widget's **style variants** — the blocks `dev.sh visual` puts on the page
(layout / style / skin switches) — and nothing else. Do **not** walk through every
control (margins, typography, colours, animation…). Fix every **style-related**
problem seen in those variants: layout, spacing, alignment, overlap, wrapping,
contrast, a variant that renders identically to another, a broken mobile collapse.
A non-style bug you happen to notice: record it in the notes, do not chase it.

If a variant needs content to show anything (e.g. an empty-by-default text the
style decorates), pass it as settings JSON to `dev.sh visual` rather than leaving
the block blank.

## Test — in Chrome (claude-in-chrome), in a new tab

Load the browser tools in one ToolSearch call (tabs_context_mcp, tabs_create_mcp,
navigate, computer, javascript_tool, read_console_messages, browser_batch). Use
`browser_batch` to chain steps.

**Viewports — desktop 1440, tablet 768, mobile 375.** `resize_window` does nothing
when the Chrome window is maximised, so do not rely on it. Use a same-origin iframe
for **every** viewport — desktop too, at 1300px (anything over 1024 gets the
desktop layout; the content container is 1140) — then `window.scrollTo` on the
outer page moves between blocks reliably. Make the iframe taller than the page
(long pages: 60000px+), and wait ~3–4s after load: images decode late and a
too-early screenshot shows grey boxes that are not bugs.

```js
document.documentElement.innerHTML = '<body style="margin:0;background:#555"><iframe id="vt" src="/test-4/?rawvt=' + Date.now() + '" style="width:768px;height:3600px;border:0;background:#fff;display:block"></iframe></body>';
await new Promise( r => document.getElementById( 'vt' ).onload = r );
```

(Never cache-bust with `?m=` — it is WordPress's archive-month var and 404s.)

At each viewport:

1. Run the checker (in the iframe for tablet/mobile via `iframe.contentWindow.eval`):
   ```js
   await fetch( '/wp-content/plugins/raw-addons/features/new-widgets/visual-check.js?' + Date.now() ).then( r => r.text() ).then( t => ( 0, eval )( t ) )
   ```
   It reports per block: empty render, overflow past the block, broken/alt-less
   images, clipped text, leaked PHP/template output, page-level horizontal scroll,
   404'd plugin assets. (`lucide.css` and `assets/blocks/main.js` 404s are known —
   see RESUME "Known issues".)
2. Console errors: `read_console_messages` (pattern `error|Uncaught|raw`, reload
   after the first call so page-load errors are captured).
3. Look at **every block's screenshot**. `scrollIntoView`/`scrollTo` inside the Astra
   page do not move it — use `computer` wheel scroll at desktop (its result already
   includes a screenshot), and `window.scrollTo` on the *outer* page + `zoom` on the
   iframe region for tablet/mobile. Judge each variant against the SCSS intent and
   against its siblings.
4. Hover-driven styles (buttons, cards, image effects): hover every variant. Give
   each target an `aria-label` from JS (e.g. `vt-btn-3`), get refs with `find`, then
   `computer` `scroll_to` + `hover` by ref and screenshot — no coordinate guessing.
   `zoom` regions are in *screenshot* pixels, not CSS pixels (the frame size is
   printed with every screenshot). To *measure* a hover (computed transform,
   colour), first inject `*{transition:none!important}` into the page — in a
   background tab transitions do not advance, so a measured hover reads the
   resting value even while `:hover` matches.
5. For interactive styles only (sliders, tabs, accordions, popups), click through
   the one interaction that style is about — open *and* close. Avoid anything that
   raises a native `alert/confirm`. Sliders: stop autoplay first
   (`el.swiper.autoplay.stop()`), click arrows by *coordinates* — `scroll_to` and
   ref clicks call `scrollIntoView`, which scrolls the overflow-hidden slider
   sideways and makes a healthy slider look broken — and read `swiper.realIndex`
   to confirm the move.
6. Data-driven blocks that render empty or imageless are not a pass: feed them
   content (settings JSON to `dev.sh visual`; RawTest images are attachments
   66–69) before judging the layout.

Editor: open the editor URL once at desktop and confirm the preview renders all
blocks. That is enough — no control-by-control testing.

## Fix

For every problem found:

- Fix the root cause in source — SCSS in `src/sass/`, the template, the widget class,
  or the JS — never by editing built files in `assets/`.
- If the code is shared (a trait, a shared partial, `_product-grid-layout.scss`, a
  helper), grep who else uses it, and re-check those widgets render — a fix here must
  not break a neighbour.
- If the bug lives in `../raw-addons-pro/`, fix it there. Follow the global rules on
  cross-plugin symbols: verify on the checked-out branch, guard, never duplicate.
- Rebuild: `dev.sh build` (per-widget CSS/JS). Also `npx wp-scripts build` when
  you touched a partial that is `@forward`ed from `src/sass/blocks/blocks-base.scss`
  or `style.scss` (e.g. `_ajax-tab-filter.scss`, `utility/*`) — it lands in
  `assets/css/style.css`, which the frontend loads and `dev.sh build` does not
  rebuild — or the settings UI. Then
  regenerate the page (`dev.sh visual <widget>`), and **re-screenshot the affected
  variants at the affected viewports** to prove it is fixed.
- Run `./features/new-widgets/dev.sh checks` after PHP or SCSS changes.
- Changelog: follow the global changelog rule for whichever plugin you changed. The
  free plugin has no `readme.txt` (see RESUME "Known issues") — say so in the report
  rather than creating one.

A problem you cannot fix safely in this run (needs a product decision, needs
external credentials like a map API key or social feed token, or is too large):
leave it, and record it.

## Finish

- Update the widget's line in `features/new-widgets/VISUAL-TEST.md`: `[x]` if every
  variant passes at every viewport after fixes, `[!]` if something is still open,
  `[-]` if it could not be tested. Under the line, indented two spaces, add short
  notes: what was fixed (file + one-line why), what is still open, anything a future
  run would otherwise rediscover.
- If you learned something that applies to many widgets (a shared bug pattern, a
  platform quirk), add it to RESUME.md "Conventions" or "Known issues".
- Leave the test page on the last widget — `dev.sh visual restore` puts back the
  page's original content when the user wants it back.
- Before reporting, if a fix touched shared CSS/PHP (a trait, `_button.scss`, a
  shared partial), make sure it cannot regress a sibling widget that uses the same
  variant in a different context (e.g. the Slider puts buttons on images) — scope
  the fix to this widget's wrapper class if it could.
- Report — one section per widget in the batch: variants × viewports tested, issues
  found, what was fixed and how it was verified, what is still open and why. Never
  say a variant passed if you did not look at its screenshot. For a batch, open with
  a one-line summary per widget (`[x]` / `[!]` / `[-]`).

End the report with the queue progress on its own line — tested entries (`[x]`,
`[!]`, `[-]`) over all entries in VISUAL-TEST.md, e.g. **Progress: 2/139**.

Do not commit — ask first. Batch size is set by the argument (default one widget).
