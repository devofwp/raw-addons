---
description: Build the next missing Elementor widget from the new-widgets roadmap, verify it, and mark it complete.
argument-hint: "[widget id, e.g. W-05 — omit to take the next unchecked one]"
---

Continue the new-widgets project in `features/new-widgets/`.

Target: **$1** — if that is empty, take the first unchecked `[ ]` entry in
`features/new-widgets/README.md`, working phases in order.

## Before writing anything

Read, in this order:

1. `features/new-widgets/README.md` — the roadmap. Confirm the target is still unchecked,
   and read the "Shared Woo foundation" box if the target is a WooCommerce widget.
2. `features/new-widgets/ADD-WIDGET-GUIDE.md` — the 8 wiring points.
3. `features/new-widgets/RESUME.md` — environment, verification loop, and the conventions
   established by the widgets already built.

Then run `./features/new-widgets/dev.sh doctor` and say what the environment can and
cannot do this session.

Look at the two or three most recently built widgets in `app/Elementor/Widgets/` and
match them. Reuse the existing traits and helpers — do not re-derive a query, a card
template, or a slider init that already exists.

## Build

Work through all 8 wiring points in the guide. A widget is not done because the class
exists: the registry maps, the settings-screen entry and the built assets are part of it.

If the widget belongs to a family that has no shared foundation yet and this is the
second widget in that family, extract the shared parts into a trait or helper first,
the way the product widgets did — rather than duplicating and leaving it for later.

## Verify

```bash
./features/new-widgets/dev.sh checks
./features/new-widgets/dev.sh build
./features/new-widgets/dev.sh render raw-addons-<slug> '{...}'
```

Then check it in a browser: the frontend demo page, the Elementor editor panel and
preview, and the settings screen toggle (that last one needs `npx wp-scripts build`).
Exercise whatever is interactive — clicks, sliders, ajax.

If the site is not running, do the static checks, and state plainly in your report that
runtime verification did not happen. Never imply a check ran when it did not.

## Finish

- Tick the entry in `features/new-widgets/README.md` and update both progress tables.
- Under the entry, record: the files added, what the widget does, and anything a future
  session would otherwise have to rediscover — a bug found, a platform quirk worked
  around, a decision and its reason.
- If you established a new convention, add it to the "Conventions" section of
  `RESUME.md`.
- Report: what was built, what was verified and how, what was not verified and why.

Then stop. One widget per invocation, so the work stays reviewable.
