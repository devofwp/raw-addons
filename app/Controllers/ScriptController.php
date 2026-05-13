<?php

namespace RawAddons\Controllers;

use RawAddons\Traits\SingletonTraits;

/**
 * Enqueue.
 */
class ScriptController
{

    use SingletonTraits;

    private $min_suffix;

    /**
     * register default hooks and actions for WordPress
     *
     * @return
     */
    public function __construct()
    {
        add_action('wp_enqueue_scripts', [ $this, 'enqueue_styles' ]);
        add_action('elementor/frontend/after_register_scripts', [ $this, 'register_scripts' ]);
        add_action('elementor/frontend/after_enqueue_scripts', [ $this, 'enqueue_scripts' ]);
        add_action('admin_enqueue_scripts', [ $this, 'load_styles_and_scripts' ]);
//      add_action( 'admin_enqueue_scripts', [ $this, 'load_meta_scripts' ] ); //TODO should move to core plugins
        add_action('enqueue_block_editor_assets', [ $this, 'enqueue_gutenberg_style' ]); //Gutenberg compatibility
        add_filter('script_loader_tag', [ $this, 'as_module' ], 10, 3);
        $this->min_suffix = defined('SCRIPT_DEBUG') && SCRIPT_DEBUG ? '' : '.min';
    }

    /**
     * Output Vite-built bundles as ES modules so their `import` statements work.
     */
    public function as_module($tag, $handle, $src)
    {
        $module_handles = [
            'raw-addons-main',
            'raw-settings',
            'raw-addons-editor-script',
        ];

        if (! in_array($handle, $module_handles, true)) {
            return $tag;
        }

        return sprintf(
            '<script type="module" src="%s" id="%s-js"></script>' . "\n",
            esc_url($src),
            esc_attr($handle)
        );
    }

    public static function get_version()
    {
        return WP_DEBUG ? time() : RAW_ADDONS_VERSION;
    }

    public function register_scripts()
    {

        //All library
        $scripts = [
            'slick' => [
                'src' => RAW_ADDONS_BASE_URL . "assets/lib/slick/slick{$this->min_suffix}.js",
            ],

            'magnific-popup' => [
                'src' => RAW_ADDONS_BASE_URL . "assets/lib/magnific-popup/jquery.magnific-popup{$this->min_suffix}.js",
            ],

            'enllax' => [
                'src' => RAW_ADDONS_BASE_URL . "assets/lib/enllax/jquery.enllax{$this->min_suffix}.js",
            ],

            'particles' => [
                'src' => RAW_ADDONS_BASE_URL . "assets/lib/particles/particles{$this->min_suffix}.js",
            ],

            'newsticker' => [
                'src' => RAW_ADDONS_BASE_URL . "assets/lib/newsticker/newsticker.min.js",
            ],

            'smooth-scroll' => [
                'src' => RAW_ADDONS_BASE_URL . "assets/lib/smooth-scroll/smooth-scroll{$this->min_suffix}.js",
            ],

            'raw-addons-main' => [
                'src'  => RAW_ADDONS_BASE_URL . "build/js/frontend.js",
                'deps' => [ 'jquery', 'imagesloaded' ],
            ],
        ];




        foreach ($scripts as $handle => $args) {
            wp_register_script(
                $handle,
                $args['src'],
                $args['deps'] ?? [],
                $args['version'] ?? self::get_version(),
                [
                    'in_footer' => $args['footer'] ?? true,
                    'strategy'  => $args['strategy'] ?? 'defer',
                ]
            );
        }

        $styles = [
            'magnific-popup' => [
                'src' => RAW_ADDONS_BASE_URL . "assets/lib/magnific-popup/magnific-popup{$this->min_suffix}.css",
            ],
            'slick' => [
                'src' => RAW_ADDONS_BASE_URL . "assets/lib/slick/slick{$this->min_suffix}.css",
            ],
        ];

        foreach ($styles as $handle => $args) {
            wp_register_style(
                $handle,
                $args['src'],
                $args['deps'] ?? [],
                $args['version'] ?? self::get_version(),
                $args['media'] ?? 'all'
            );
        }
    }

    /**
     * Enqueue frontend styles in <head> via wp_enqueue_scripts.
     *
     * @return void
     */
    public function enqueue_styles()
    {
        wp_enqueue_style('lucide-icons', RAW_ADDONS_BASE_URL . 'assets/fonts/lucid/lucide.css', [], self::get_version());
        wp_enqueue_style('raw-addons', RAW_ADDONS_BASE_URL . "build/css/style.css", '', self::get_version());
        wp_add_inline_style('raw-addons', $this->get_primary_color_css());
        do_action('raw_addons_enqueue_styles');
    }

    /**
     * Enqueue Scripts
     *
     * @return void
     */
    public function enqueue_scripts()
    {

        wp_enqueue_script('raw-addons-main');

        //Localize Script for 'raw-addons-main' js
        wp_localize_script(
            'raw-addons-main',
            'RawObj',
            [
                'isRtl'   => is_rtl(),
                'ajaxURL' => admin_url('admin-ajax.php'),
                'hasPro'  => RawAddons()->has_pro(),
                'nonceId' => RawAddons()->nonceId,
                'nonce'   => wp_create_nonce(RawAddons()->nonceText),
            ]
        );
    }


    /**
     * Load necessary CSS and JS
     *
     * @return void
     */
    public function load_styles_and_scripts($hook_suffix)
    {


        //Load Settings assets
        if ('toplevel_page_raw-addons' === $hook_suffix) {
            wp_enqueue_style('wp-components');
            wp_enqueue_style('wp-editor');
            wp_enqueue_script(
                'raw-settings',
                RAW_ADDONS_BASE_URL . 'build/js/settings.js',
                [
                    'wp-element',
                    'wp-i18n',
                    'jquery',
                ],
                self::get_version(),
                true
            );

            $saved_settings = get_option('raw_addons_settings', []);

            $rawParams = apply_filters(
                'raw_localize_settings_params',
                [
                    'isAdmin'    => is_admin(),
                    'hasPro'     => RawAddons()->has_pro(),
                    'settings'   => (object) $saved_settings,
                    'ajaxUrl'    => esc_url(admin_url('admin-ajax.php')),
                    'nonceId'    => RawAddons()->nonceId,
                    'nonce'      => wp_create_nonce(RawAddons()->nonceText),
                    'assetsUrl'  => RAW_ADDONS_BASE_URL . 'assets',
                    'userName'   => wp_get_current_user()->display_name,
                    'all_blocks' => self::get_all_raw_addons_blocks(),
                ]
            );

            wp_localize_script('raw-settings', 'rawaddonsAdminSettings', $rawParams);

            wp_enqueue_style(
                'raw-settings',
                RAW_ADDONS_BASE_URL . 'build/css/settings.css',
                [],
                self::get_version()
            );
            wp_add_inline_style('raw-settings', $this->get_primary_color_css());
        }
    }

    public function load_meta_scripts()
    {
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_style('raw-meta-style', RAW_ADDONS_BASE_URL . 'dist/css/meta-style.css', [], self::get_version()); // only datepicker

        wp_enqueue_script('wp-color-picker');
        wp_enqueue_media();

        //  wp_enqueue_script( 'jquery-ui-datepicker' );
        //  wp_enqueue_script( 'jquery-timepicker', RAW_ADDONS_BASE_URL . 'assets/js/lib/jquery.timepicker.js', [ 'jquery' ], self::get_version() );
        wp_enqueue_script('select2', RAW_ADDONS_BASE_URL . 'assets/lib/select2/select2.min.js', [ 'jquery' ], self::get_version());

        wp_enqueue_script(
            'raw-admin-script',
            RAW_ADDONS_BASE_URL . 'assets/js/admin/admin.js',
            [ 'jquery', 'jquery-ui-core', 'wp-color-picker', 'jquery-ui-datepicker' ],
            self::get_version()
        );
        wp_localize_script(
            'raw-admin-script',
            'rawFramwork',
            [
                'nonce'    => wp_create_nonce('wp_rest'),
                'ajaxurl'  => admin_url('admin-ajax.php'),
                'rest_url' => esc_url_raw(rest_url()),
            ]
        );
    }

    public function enqueue_gutenberg_style()
    {
        wp_enqueue_style('raw-addons-guten', RAW_ADDONS_BASE_URL . 'assets/css/gutenberg.css', [], RAW_ADDONS_VERSION);
    }

    public static function get_all_raw_addons_blocks()
    {
        $all_blocks = get_option('raw_addons_all_blocks');

        //For new installation. return default data
        if (empty($all_blocks)) {
            return self::get_raw_addons_blocks();
        }

        //If inserted new item after installation
        if (count(self::get_raw_addons_blocks()) > count($all_blocks)) {
            return array_merge(self::get_raw_addons_blocks(), $all_blocks);
        }

        //Return all data from options table
        return $all_blocks;
    }

    private function get_primary_color_css(): string
    {
        $settings = get_option('raw_addons_settings', []);
        $color    = ! empty($settings['rawadd_primary_color'])
            ? sanitize_hex_color($settings['rawadd_primary_color'])
            : '';

        if (! $color) {
            $color = '#16a34a';
        }

        return sprintf(
            ':root{--rawadd-primary-color:%s;--rawadd-primary-dark:%s;--rawadd-primary-light:%s;--rawadd-primary-soft:%s;}',
            esc_attr($color),
            esc_attr($this->hex_adjust_lightness($color, -18)),
            esc_attr($this->hex_adjust_lightness($color, 18)),
            esc_attr($this->hex_adjust_lightness($color, 50))
        );
    }

    private function hex_adjust_lightness(string $hex, float $delta): string
    {
        [ $h, $s, $l ] = $this->hex_to_hsl($hex);
        $l = max(0.0, min(100.0, $l + $delta));
        return $this->hsl_to_hex($h, $s, $l);
    }

    private function hex_to_hsl(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (3 === strlen($hex)) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        $r = hexdec(substr($hex, 0, 2)) / 255;
        $g = hexdec(substr($hex, 2, 2)) / 255;
        $b = hexdec(substr($hex, 4, 2)) / 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $l   = ( $max + $min ) / 2;
        $d   = $max - $min;

        if (0.0 === $d) {
            return [ 0.0, 0.0, $l * 100 ];
        }

        $s = $d / ( 1 - abs(2 * $l - 1) );

        switch ($max) {
            case $r:
                $h = fmod(( $g - $b ) / $d, 6);
                break;
            case $g:
                $h = ( $b - $r ) / $d + 2;
                break;
            default:
                $h = ( $r - $g ) / $d + 4;
        }

        $h = round($h * 60);
        if ($h < 0) {
            $h += 360;
        }

        return [ $h, $s * 100, $l * 100 ];
    }

    private function hsl_to_hex(float $h, float $s, float $l): string
    {
        $s /= 100;
        $l /= 100;
        $c  = ( 1 - abs(2 * $l - 1) ) * $s;
        $x  = $c * ( 1 - abs(fmod($h / 60, 2) - 1) );
        $m  = $l - $c / 2;

        if ($h < 60) {
            $r = $c;
            $g = $x;
            $b = 0.0;
        } elseif ($h < 120) {
            $r = $x;
            $g = $c;
            $b = 0.0;
        } elseif ($h < 180) {
            $r = 0.0;
            $g = $c;
            $b = $x;
        } elseif ($h < 240) {
            $r = 0.0;
            $g = $x;
            $b = $c;
        } elseif ($h < 300) {
            $r = $x;
            $g = 0.0;
            $b = $c;
        } else {
            $r = $c;
            $g = 0.0;
            $b = $x;
        }

        return sprintf(
            '#%02x%02x%02x',
            (int) round(( $r + $m ) * 255),
            (int) round(( $g + $m ) * 255),
            (int) round(( $b + $m ) * 255)
        );
    }

    public static function get_raw_addons_blocks()
    {
        $default_blocks = [
            'accordion'        => [
                'label'      => __('Accordion', 'raw-addons'),
                'value'      => 'accordion',
                'visibility' => 'true',
            ],
            'advanced_heading' => [
                'label'      => __('Advanced Heading', 'raw-addons'),
                'value'      => 'advanced_heading',
                'visibility' => 'true',
            ],
        ];

        $pro_blocks    = apply_filters('raw_addons_blocks_pro', []);
        $merged_blocks = array_merge($default_blocks, $pro_blocks);

        return $merged_blocks;
    }
}
