<?php
/**
 * Header & Footer Builder: picks the template for the current request and renders it.
 *
 * @package raw-addons
 */

namespace RawAddons\Builder;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\FnsBuilder;

class Builder {

	/**
	 * Chosen template id per type, cached for the request.
	 *
	 * @var array
	 */
	private static $chosen = [];

	/**
	 * Template id to use for a type on the current request, or 0.
	 *
	 * @param string $type header|footer.
	 *
	 * @return int
	 */
	public static function check_builder_visibility( $type ) {
		if ( isset( self::$chosen[ $type ] ) ) {
			return self::$chosen[ $type ];
		}

		$best_id    = 0;
		$best_score = 0;
		foreach ( FnsBuilder::get_template_type( $type ) as $template_id ) {
			$show_on     = get_post_meta( $template_id, 'show_on', true );
			$choose_post = get_post_meta( $template_id, 'choose_post', true );
			$score       = FnsBuilder::match_score(
				is_array( $show_on ) ? $show_on : [],
				is_array( $choose_post ) ? $choose_post : []
			);

			// Templates come most recently edited first, so on a tie the newest wins.
			if ( $score > $best_score ) {
				$best_score = $score;
				$best_id    = (int) $template_id;
			}
		}

		self::$chosen[ $type ] = (int) apply_filters( 'raw_addons_builder_template_id', $best_id, $type ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.

		return self::$chosen[ $type ];
	}

	/**
	 * Print the Elementor content of the chosen template.
	 *
	 * @param string $type header|footer.
	 *
	 * @return void
	 */
	public static function get_elementor_content( $type ) {
		$id = self::check_builder_visibility( $type );
		if ( ! $id || ! class_exists( '\Elementor\Plugin' ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor renders and escapes its own widgets.
		echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id );
	}

	/**
	 * Render the header or footer template inside the theme's own markup.
	 * Themes call this where their header / footer would be, and keep their own
	 * when it returns false.
	 *
	 * @param string $type header|footer.
	 *
	 * @return bool True when a template was printed.
	 */
	public static function render( $type ) {
		if ( ! in_array( $type, [ 'header', 'footer' ], true ) || ! self::check_builder_visibility( $type ) ) {
			return false;
		}
		if ( false === apply_filters( "raw_addons_{$type}_builder_enable", true ) ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
			return false;
		}

		if ( 'header' === $type ) {
			echo '<header id="masthead" class="site-header raw-addons-header-builder" role="banner">';
			self::get_elementor_content( 'header' );
			echo '</header>';
		} else {
			echo '<footer id="colophon" class="site-footer raw-addons-footer-builder" role="contentinfo">';
			self::get_elementor_content( 'footer' );
			echo '</footer>';
		}

		return true;
	}

	/**
	 * Load the chosen templates' CSS in <head> so they do not render unstyled.
	 *
	 * @return void
	 */
	public static function enqueue_styles() {
		if ( ! class_exists( '\Elementor\Plugin' ) || ! class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
			return;
		}

		foreach ( [ 'header', 'footer' ] as $type ) {
			$id = self::check_builder_visibility( $type );
			if ( $id ) {
				\Elementor\Plugin::instance()->frontend->enqueue_styles();
				\Elementor\Core\Files\CSS\Post::create( $id )->enqueue();
			}
		}
	}
}
