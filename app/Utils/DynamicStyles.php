<?php

namespace RawAddons\Utils;

use RawAddons\Helper\Fns;
use RawAddons\Traits\SingletonTraits;

/**
 * DynamicStyles Class
 */
class DynamicStyles {

	use SingletonTraits;

	protected $meta_data;

	/**
	 * Class Construct
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 999 );
	}

	/**
	 * Enqueue Scripts
	 *
	 * @return void
	 */
	public function enqueue_scripts() {
		$dynamic_css = $this->inline_style();
		wp_register_style( 'rawadd-dynamic', false, 'rawadd-main' );
		wp_enqueue_style( 'rawadd-dynamic' );
		wp_add_inline_style( 'rawadd-dynamic', $this->minify_css( $dynamic_css ) );
	}

	/**
	 * Minify CSS
	 *
	 * @param $css
	 *
	 * @return array|string|string[]|null
	 */
	function minify_css( $css ) {
		$css = preg_replace( '/\/\*[^*]*\*+([^\/][^*]*\*+)*\//', '', $css ); // Remove comments
		$css = preg_replace( '/\s+/', ' ', $css ); // Remove multiple spaces
		$css = preg_replace( '/\s*([\{\};])\s*/', '$1', $css ); // Remove spaces around { } ; : ,

		return $css;
	}

	/**
	 * Make Inline CSS
	 *
	 * @return false|string
	 */
	private function inline_style() {

		$primary_color   = neuzin_option( 'neuzin_primary_color', '#FF1212' );
		$primary_dark    = neuzin_option( 'neuzin_primary_dark', '#da0c0c' );
		$primary_light   = neuzin_option( 'neuzin_primary_light', '#ff3838' );
		$secondary_color = neuzin_option( 'neuzin_secondary_color', '#111111' );

		ob_start(); ?>

        :root {
        --rawadd-primary-color: <?php echo esc_html( $primary_color ); ?>;
        --rawadd-primary-dark: <?php echo esc_html( $primary_dark ); ?>;
        --rawadd-primary-light: <?php echo esc_html( $primary_light ); ?>;
        --rawadd-secondary-color: <?php echo esc_html( $secondary_color ); ?>;
        }
		<?php
		return ob_get_clean();
	}

	/**
	 * Topbar Style
	 *
	 * @return void
	 */
	protected function topbar_css() {
		$_topbar_active_color = neuzin_option( 'neuzin_topbar_active_color' );
		echo self::css( 'body .site-header .neuzin-topbar .topbar-container *:not(.dropdown-menu *)', 'color', 'neuzin_topbar_color' );
		echo self::css( 'body .site-header .neuzin-topbar .topbar-container svg:not(.dropdown-menu svg)', 'fill', 'neuzin_topbar_color' );

		if ( ! empty( $_topbar_active_color ) ) : ?>
            body .site-header .neuzin-topbar .topbar-container a:hover:not(.dropdown-menu a:hover),
            body .neuzin-topbar #topbar-menu ul ul li.current_page_item > a,
            body .neuzin-topbar #topbar-menu ul ul li.current-menu-ancestor > a,
            body .neuzin-topbar #topbar-menu ul.neuzin-topbar-menu > li.current-menu-item > a,
            body .neuzin-topbar #topbar-menu ul.neuzin-topbar-menu > li.current-menu-ancestor > a {
            color: <?php echo esc_attr( $_topbar_active_color ); ?>;
            }

            body .site-header .neuzin-topbar .topbar-container a:hover:not(.dropdown-menu a:hover svg) svg,
            body .neuzin-topbar #topbar-menu ul ul li.current-menu-ancestor > a svg,
            body .neuzin-topbar #topbar-menu ul.neuzin-topbar-menu > li.current-menu-item > a svg,
            body .neuzin-topbar #topbar-menu ul.neuzin-topbar-menu > li.current-menu-ancestor > a svg {
            fill: <?php echo esc_attr( $_topbar_active_color ); ?>;
            }
		<?php endif; ?>

		<?php
		echo self::css( 'body .neuzin-topbar', 'background-color', 'neuzin_topbar_bg_color' );

	}


	/**
	 * Generate CSS
	 *
	 * @param $selector
	 * @param $property
	 * @param $theme_mod
	 *
	 * @return string|void
	 */
	public static function css( $selector, $property, $theme_mod, $after_css = '' ) {
		$theme_mod = neuzin_option( $theme_mod );

		if ( ! empty( $theme_mod ) ) {
			return sprintf( '%s { %s:%s%s; }', $selector, $property, $theme_mod, $after_css );
		}
	}

}
