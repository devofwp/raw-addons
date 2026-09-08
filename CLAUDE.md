# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

WordPress plugin "TLP Raw Addons" (formerly "Raw Addons") by devofwp. Provides raw addons display functionality via Elementor widgets (23 custom widgets) and Gutenberg blocks. PHP namespace: `RawAddons\` with PSR-4 autoloading from `./app`.

## Build Commands

```bash
# Development
npm run dev          # One-time dev build (Laravel Mix)
npm run watch        # Watch mode for development
npm run build        # Build Gutenberg blocks (wp-scripts)

# Production
npm run prod         # Production build (minified)
npm run production   # Same as prod

# Linting
npm run lint:js      # JavaScript linting
npm run lint:css     # CSS linting
npm run format       # Code formatting (wp-scripts)

# Packaging
npm run package      # Full package build
npm run zip          # Create distributable ZIP
```

Composer autoload must be dumped after adding new classes:
```bash
composer dump-autoload
```

## Architecture

**Bootstrap chain:** `raw-addons.php` → composer autoload → `RawAddons\Init` (singleton) → conditionally initializes all subsystems (Elementor, Gutenberg, Admin, REST API, AJAX).

**Key patterns:**
- Singleton pattern via `SingletonTraits` trait used throughout
- Elementor widget fields are organized as PHP traits in `app/Elementor/FieldsTraits/`
- Elementor rendering is separated from widget definitions: widgets in `app/Elementor/Widgets/`, renderers in `app/Elementor/Renderers/`
- Template files for Elementor widgets live in `templates/elementor/{widget-name}/`
- Gutenberg block source is in `src/blocks/`, compiled output in `assets/blocks/`

**Controllers initialize subsystems:**
- `ScriptController` — enqueues all scripts/styles
- `ElementorController` / `ElmentorBuilderController` — Elementor integration (note: typo "Elmentor" is intentional in codebase)
- `GutenbergController` — block registration
- `Admin\SettingsController` — React-based settings page (`src/js/settings/`)

**Build system:** Laravel Mix (`webpack.mix.js`) handles SASS→CSS compilation (with RTL variants), JS bundling, library merging (Slick, Magnific Popup, etc.), and .pot translation file generation.

## Ongoing work: new widgets

An ongoing project adds the widgets this plugin is missing relative to Essential Addons,
The Plus Addons, PowerPack, Royal Addons and ElementsKit. Everything about it lives in
`features/new-widgets/`:

- `README.md` — the roadmap: 104 widgets in 6 phases, with status checkboxes
- `ADD-WIDGET-GUIDE.md` — the 8 places a widget must be wired into
- `RESUME.md` — environment setup, the verification loop, and the conventions in force
- `dev.sh` — dev harness (wp-cli against the Local site, asset builds, headless widget
  render, sample shop data, static checks)

**Read `features/new-widgets/RESUME.md` before adding a widget**, and use the
`/next-widget` command to build the next one.

## Source Layout

- `app/` — PHP application code (PSR-4 namespace `RawAddons\`)
- `src/` — Frontend source (JS, SCSS, React settings UI, Gutenberg blocks)
- `assets/` — Compiled/built output (CSS, JS, blocks, vendor libs)
- `templates/` — PHP template files for Elementor widget rendering
- `views/` — Admin view templates

## Plugin Constants

Defined in `raw-addons.php`: `RAW_ADDONS_VAR` (version), `RAW_ADDONS_CODE`, `RAW_ADDONS_PREFIX`, `RAW_ADDONS_BASE_URL`, `RAW_ADDONS_BASE_DIR`.

## Pro Plugin Reference

The pro version lives at `../raw-addons-pro/` (sibling directory). The two plugins are independent (no PHP dependency between them) but share the same architectural patterns.

**Pro plugin details:**
- **Main file:** `raw-addons-pro.php` — namespace `RawAddonsPro\`, PSR-4 from `./app`
- **Entry class:** `RawAddonsPro\app` (singleton via `app/app.php`)
- **Constants prefix:** `RAW_ADDONS_PRO_*` — settings key `raw_addons_options`, text domain `raw-addons-pro`
- **Build commands:** Same as free (`npm run dev/watch/prod/build/zip`) using Laravel Mix
- **Pro-only features:** TaxonomyHooks (term color picker & image meta), Elementor template builder (header/footer), 30+ Elementor widget templates, daily cron job (`raw_addons_daily_scheduled_events`)
- **Shared prefix:** Both plugins use `raw_addons` as settings/option prefix
- **Missing classes:** Pro references modules (`Svg`, `IconList`, Elementor controls/addons) that exist in the free plugin but not in the pro repo — likely shared or loaded from the free plugin at runtime
