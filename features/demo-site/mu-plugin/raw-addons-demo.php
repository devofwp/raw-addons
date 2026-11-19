<?php
/**
 * Plugin Name: Raw Addons Demo Site
 * Description: Demo-only glue for the Raw Addons showcase: Copy buttons (Elementor JSON on the clipboard), site styles and the widget index filter. Not part of the plugin.
 * Version:     1.0.0
 *
 * Symlinked into wp-content/mu-plugins/ of the demo site (see features/demo-site/README.md).
 * Everything is read from this folder at request time, so it works wherever the folder is.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Raw_Addons_Demo_Site {

	/** CSS class of the containers that can be copied. */
	const STAGE_CLASS = 'rd-stage';

	public static function init() {
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'assets' ], 20 );
		add_action( 'wp_footer', [ __CLASS__, 'copy_payloads' ], 5 );
		add_filter( 'body_class', static fn( $c ) => array_merge( $c, [ 'rd-demo' ] ) );
		// Pro/free badge in the Elementor editor is not needed; keep the admin bar out of screenshots.
		add_filter( 'show_admin_bar', static fn( $show ) => isset( $_GET['rd-shot'] ) ? false : $show ); // phpcs:ignore WordPress.Security.NonceVerification
	}

	private static function dir() {
		return dirname( __DIR__ );
	}

	/** /docs/ and every page under it. */
	private static function is_docs() {
		if ( ! is_page() ) {
			return false;
		}
		$uri = get_page_uri( get_queried_object_id() );
		return 'docs' === $uri || 0 === strpos( $uri, 'docs/' );
	}

	public static function assets() {
		wp_enqueue_style( 'rd-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700;800&family=JetBrains+Mono:wght@500&display=swap', [], null );
		if ( defined( 'RAW_ADDONS_BASE_URL' ) ) {
			wp_enqueue_style( 'lucide-icons', RAW_ADDONS_BASE_URL . 'assets/fonts/lucid/lucide.css', [], defined( 'RAW_ADDONS_VAR' ) ? RAW_ADDONS_VAR : null );
		}
		wp_register_style( 'rd-site', false, [], '1' );
		wp_enqueue_style( 'rd-site' );
		wp_add_inline_style( 'rd-site', (string) file_get_contents( self::dir() . '/site.css' ) );
		if ( self::is_docs() ) {
			wp_add_inline_style( 'rd-site', (string) file_get_contents( self::dir() . '/docs.css' ) );
		}

		wp_register_script( 'rd-site', false, [], '1', true );
		wp_enqueue_script( 'rd-site' );
		wp_add_inline_script( 'rd-site', (string) file_get_contents( self::dir() . '/site.js' ) );
		if ( self::is_docs() ) {
			wp_add_inline_script( 'rd-site', (string) file_get_contents( self::dir() . '/docs.js' ) );
		}
	}

	/**
	 * Every copyable stage on this page as Elementor clipboard data:
	 * { type: 'elementor', siteurl, elements: [ … ] } — the shape Elementor's
	 * own copy writes, so "Paste from other site" accepts it too, and its
	 * siteurl (this site's REST root) tells the receiving editor to import
	 * the images.
	 */
	public static function copy_payloads() {
		if ( ! is_singular() || ! class_exists( '\Elementor\Plugin' ) ) {
			return;
		}
		$data = json_decode( (string) get_post_meta( get_queried_object_id(), '_elementor_data', true ), true );
		if ( ! is_array( $data ) ) {
			return;
		}
		$found = [];
		self::collect( $data, $found );
		if ( ! $found ) {
			return;
		}
		$out = [];
		foreach ( $found as $id => $el ) {
			// Exactly these three keys: Elementor's paste rejects clipboard data with extra ones.
			$out[ $id ] = [
				'type'     => 'elementor',
				'siteurl'  => get_rest_url(),
				'elements' => [ $el ],
			];
		}
		printf( '<script type="application/json" id="rd-copy-data">%s</script>', wp_json_encode( $out, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES ) );
	}

	private static function collect( array $elements, array &$found ) {
		foreach ( $elements as $el ) {
			$classes = (string) ( $el['settings']['css_classes'] ?? '' );
			if ( preg_match( '/(^|\s)' . self::STAGE_CLASS . '(\s|$)/', $classes ) ) {
				// The demo's own classes stay behind.
				$el['settings']['css_classes'] = trim( preg_replace( '/(^|\s)(rd-[\w-]+|is-dark)(?=\s|$)/', ' ', $classes ) );
				if ( '' === $el['settings']['css_classes'] ) {
					unset( $el['settings']['css_classes'] );
				}
				$found[ $el['id'] ] = $el;
				continue;
			}
			if ( ! empty( $el['elements'] ) ) {
				self::collect( $el['elements'], $found );
			}
		}
	}
}

Raw_Addons_Demo_Site::init();
