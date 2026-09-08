# How to add a widget

Every widget in this plugin has to be wired into **eight** places. Miss one and the widget
either does not appear, has no CSS, or ignores its settings toggle.

Naming used below for a widget called *Product Grid*:

| Thing | Value |
|---|---|
| Class name | `ProductGrid` |
| Slug | `product-grid` |
| Elementor name | `raw-addons-product-grid` |
| Setting key | `rawadd_module_product_grid` |

---

## 1. Widget class — `app/Elementor/Widgets/ProductGrid.php`

Extends `RawAddons\Abstracts\ElementorBase`. Set `raw_addons_name` / `raw_addons_base`
in the constructor **before** `parent::__construct()`, because the parent resolves the
editor category from the class name.

```php
class ProductGrid extends ElementorBase {
    public function __construct( $data = [], $args = null ) {
        $this->raw_addons_name = esc_html__( 'Product Grid', 'raw-addons' );
        $this->raw_addons_base = 'raw-addons-product-grid';
        parent::__construct( $data, $args );
    }

    public function get_icon()     { return 'lucide-shopping-bag'; }
    public function get_keywords() { return [ 'woocommerce', 'product', 'shop' ]; }

    protected function register_controls() { /* content + style sections */ }

    protected function render() {
        Fns::get_template( 'elementor/product-grid/default', $this->get_settings() );
    }
}
```

`ElementorWidgetBase` (the array-driven `widget_fields()` base) also exists but newer
widgets use `ElementorBase` with plain `register_controls()` — follow that.

## 2. Template — `templates/elementor/product-grid/default.php`

`Fns::get_template( 'elementor/{slug}/{layout}', $settings )` `extract()`s the settings
array, so every control id is available as a local variable. Multi-layout widgets use one
file per layout (`style-1.php`, `grid-1.php`, …). Escape all output.

## 3. SCSS — `src/sass/blocks/_product-grid.scss`

`scripts/build-widget-css.js` compiles **every** `src/sass/blocks/_*.scss` standalone into
`assets/css/widgets/{slug}.css` plus a `-rtl.css`. The filename determines the slug. The
partial must be self-sufficient — `src/sass` is on the load path if you need shared
abstracts.

## 4. JS (only if interactive) — `src/js/elementor-features/modules/product-grid.js`

Export exactly one init function taking a root element:

```js
export function initProductGrid( root ) {
    root.querySelectorAll( '.raw-addons-product-grid' ).forEach( ( el ) => { … } );
}
```

`scripts/build-widget-js.js` strips the `export`, wraps it in an IIFE, and appends boot
code that runs it on `DOMContentLoaded` and on every Elementor `frontend/element_ready/*`
hook. **No bare dynamic `import()`** — that needs its own webpack entry (see `particles`).

## 5. Register — `app/Controllers/ElementorController.php`

Add the class name to the `$widgets` array in `register_widget()`.

## 6. Registry maps — `app/Managers/WidgetRegistry.php`

Four maps, all keyed by the short class name:

| Map | Add | Required |
|---|---|---|
| `setting_map()` | `'ProductGrid' => 'rawadd_module_product_grid'` | yes — drives the enable/disable toggle |
| `css_map()` | `'ProductGrid' => 'product-grid'` | yes, if it has SCSS |
| `js_map()` | `'ProductGrid' => 'product-grid'` | only if it has a JS module |
| `category_map()` | `'ProductGrid' => 'woocommerce'` | yes — otherwise it lands in the fallback category |

A group slug used here must exist in `categories()`; add it there first if it is new.

## 7. Settings UI — `src/js/settings/components/sections/WidgetsSettings.jsx`

Add an entry to the matching group in `MODULE_GROUPS`:

```js
{
    key: 'rawadd_module_product_grid',
    label: 'Product Grid',
    description: 'Display WooCommerce products in a responsive grid.',
    icon: ShoppingBag,          // lucide-react, imported at the top of the file
},
```

Group labels must stay in sync with `WidgetRegistry::categories()`. Pro-only widgets get
`pro: true`.

## 8. Build

```bash
npm run build:widgets        # CSS + JS, production
npm run build:widgets:dev    # expanded + source maps
npm run watch                # rebuilds on change
composer dump-autoload       # only when adding a new PHP class
```

The React settings bundle is built by `npm run build` (wp-scripts).

---

## Checklist to paste into each widget's commit

```
- [ ] app/Elementor/Widgets/{Class}.php
- [ ] templates/elementor/{slug}/*.php
- [ ] src/sass/blocks/_{slug}.scss
- [ ] src/js/elementor-features/modules/{slug}.js   (if interactive)
- [ ] ElementorController::register_widget() list
- [ ] WidgetRegistry: setting_map / css_map / js_map / category_map
- [ ] WidgetsSettings.jsx MODULE_GROUPS entry
- [ ] composer dump-autoload + npm run build:widgets
- [ ] Verified in the Elementor editor and on the frontend
- [ ] features/new-widgets/README.md marked [x]
```