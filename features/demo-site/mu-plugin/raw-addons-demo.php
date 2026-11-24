<?php
/**
 * Plugin Name: Raw Addons Demo Site
 * Description: Demo-only glue for the Raw Addons showcase: fonts, Lucide, demo tokens and the Copy toast. Copy payloads come from the plugin's Panel Header widget. Not part of the plugin.
 * Version:     1.0.0
 *
 * Symlinked into wp-content/mu-plugins/ of the demo site (see features/demo-site/README.md).
 * Everything is read from this folder at request time, so it works wherever the folder is.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Raw_Addons_Demo_Site {

	public static function init() {
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'assets' ], 20 );
		add_filter( 'body_class', static fn( $c ) => array_merge( $c, [ 'rd-demo' ] ) );
		// Pro/free badge in the Elementor editor is not needed; keep the admin bar out of screenshots.
		add_filter( 'show_admin_bar', static fn( $show ) => isset( $_GET['rd-shot'] ) ? false : $show ); // phpcs:ignore WordPress.Security.NonceVerification
	}

	private static function dir() {
		return dirname( __DIR__ );
	}

	public static function assets() {
		wp_enqueue_style( 'rd-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700;800&family=JetBrains+Mono:wght@500&display=swap', [], null );
		if ( defined( 'RAW_ADDONS_BASE_URL' ) ) {
			wp_enqueue_style( 'lucide-icons', RAW_ADDONS_BASE_URL . 'assets/fonts/lucid/lucide.css', [], defined( 'RAW_ADDONS_VAR' ) ? RAW_ADDONS_VAR : null );
		}
		wp_register_style( 'rd-site', false, [], '1' );
		wp_enqueue_style( 'rd-site' );
		wp_add_inline_style( 'rd-site', (string) file_get_contents( self::dir() . '/site.css' ) );

		wp_register_script( 'rd-site', false, [], '1', true );
		wp_enqueue_script( 'rd-site' );
		wp_add_inline_script( 'rd-site', (string) file_get_contents( self::dir() . '/site.js' ) );
	}
}

Raw_Addons_Demo_Site::init();
