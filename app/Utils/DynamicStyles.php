<?php

namespace RawAddons\Utils;

defined( 'ABSPATH' ) || exit;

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
		wp_register_style( 'raw-addons-dynamic', false, 'raw-addons-main' );
		wp_enqueue_style( 'raw-addons-dynamic' );
		wp_add_inline_style( 'raw-addons-dynamic', $this->minify_css( $dynamic_css ) );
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

		$primary_color   = rawadd_option( 'rawadd_primary_color', '#FF1212' );
		$primary_dark    = rawadd_option( 'rawadd_primary_dark', '#da0c0c' );
		$primary_light   = rawadd_option( 'rawadd_primary_light', '#ff3838' );
		$secondary_color = rawadd_option( 'rawadd_secondary_color', '#111111' );

		ob_start(); ?>

        :root {
        --rawadd-primary-color: <?php echo esc_html( $primary_color ); ?>;
        --raw-addons-primary-dark: <?php echo esc_html( $primary_dark ); ?>;
        --raw-addons-primary-light: <?php echo esc_html( $primary_light ); ?>;
        --raw-addons-secondary-color: <?php echo esc_html( $secondary_color ); ?>;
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
		$_topbar_active_color = rawadd_option( 'rawadd_topbar_active_color' );
		echo wp_strip_all_tags( self::css( 'body .site-header .rawadd-topbar .topbar-container *:not(.dropdown-menu *)', 'color', 'rawadd_topbar_color' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS rule for wp_add_inline_style(); tags stripped, esc_html() would mangle CSS.
		echo wp_strip_all_tags( self::css( 'body .site-header .rawadd-topbar .topbar-container svg:not(.dropdown-menu svg)', 'fill', 'rawadd_topbar_color' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS rule for wp_add_inline_style(); tags stripped, esc_html() would mangle CSS.

		if ( ! empty( $_topbar_active_color ) ) : ?>
            body .site-header .rawadd-topbar .topbar-container a:hover:not(.dropdown-menu a:hover),
            body .rawadd-topbar #topbar-menu ul ul li.current_page_item > a,
            body .rawadd-topbar #topbar-menu ul ul li.current-menu-ancestor > a,
            body .rawadd-topbar #topbar-menu ul.rawadd-topbar-menu > li.current-menu-item > a,
            body .rawadd-topbar #topbar-menu ul.rawadd-topbar-menu > li.current-menu-ancestor > a {
            color: <?php echo esc_attr( $_topbar_active_color ); ?>;
            }

            body .site-header .rawadd-topbar .topbar-container a:hover:not(.dropdown-menu a:hover svg) svg,
            body .rawadd-topbar #topbar-menu ul ul li.current-menu-ancestor > a svg,
            body .rawadd-topbar #topbar-menu ul.rawadd-topbar-menu > li.current-menu-item > a svg,
            body .rawadd-topbar #topbar-menu ul.rawadd-topbar-menu > li.current-menu-ancestor > a svg {
            fill: <?php echo esc_attr( $_topbar_active_color ); ?>;
            }
		<?php endif; ?>

		<?php
		echo wp_strip_all_tags( self::css( 'body .rawadd-topbar', 'background-color', 'rawadd_topbar_bg_color' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS rule for wp_add_inline_style(); tags stripped, esc_html() would mangle CSS.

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
		$theme_mod = rawadd_option( $theme_mod );

		if ( ! empty( $theme_mod ) ) {
			return sprintf( '%s { %s:%s%s; }', $selector, $property, $theme_mod, $after_css );
		}
	}

}
