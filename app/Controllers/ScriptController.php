<?php

namespace RawAddons\Controllers;

use RawAddons\Traits\SingletonTraits;

/**
 * Enqueue.
 */
class ScriptController {
	use SingletonTraits;

	/**
	 * register default hooks and actions for WordPress
	 * @return
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 99 );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'load_styles_and_scripts' ] );
	}

	public static function get_version() {
		return WP_DEBUG ? time() : RAW_ADDONS;
	}

	/**
	 * Enqueue Scripts
	 * @return void
	 */
	public function enqueue_scripts() {

	}

	/**
	 * Load necessary CSS and JS
	 *
	 * @return void
	 */
	public static function load_styles_and_scripts( $screen ) {
		if ( 'toplevel_page_raw-addons' == $screen ) {
			wp_enqueue_style('wp-components');
			    wp_enqueue_style('wp-editor');
			wp_enqueue_script(
				'raw-settings',
				RAW_ADDONS_BASE_URL . 'assets/js/admin/settings.js',
				[
					'wp-block-editor',
					'wp-blocks',
					'wp-components',
					'wp-element',
					'wp-i18n',
					'jquery',
				],
				null,
				true
			);
		}
	}


}
