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
		add_action( 'wp_head', [ $this, 'enqueue_scripts' ], 99 );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 99 );
		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'enqueue_scripts' ], 999 );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'load_styles_and_scripts' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'load_meta_scripts' ] );
	}

	public static function get_version() {
		return WP_DEBUG ? time() : RAW_ADDONS;
	}

	/**
	 * Enqueue Scripts
	 * @return void
	 */
	public function enqueue_scripts() {

		$elementor_page = get_post_meta( get_the_ID(), '_elementor_edit_mode', true );

		$asset_loading = 'no';// get_options( 'raw_addons_assets_loading' );
		$min_suffix    = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		$scripts = [
			[
				'handle'  => 'waypoints',
				'src'     => RAW_ADDONS_BASE_URL . 'assets/js/lib/waypoints.min.js',
				'deps'    => '',
				'footer'  => true,
				'enqueue' => true,
			],
			[
				'handle'  => 'slick',
				'src'     => RAW_ADDONS_BASE_URL . 'assets/js/lib/slick.min.js',
				'deps'    => '',
				'footer'  => true,
				'enqueue' => true,
			],
			[
				'handle'  => 'magnific-popup',
				'src'     => RAW_ADDONS_BASE_URL . 'assets/js/lib/magnific-popup.min.js',
				'deps'    => '',
				'footer'  => true,
				'enqueue' => true,
			],
			[
				'handle'  => 'counterup',
				'src'     => RAW_ADDONS_BASE_URL . 'assets/js/lib/counterup.min.js',
				'deps'    => '',
				'footer'  => true,
				'enqueue' => true,
			],
			[
				'handle'  => 'enllax',
				'src'     => RAW_ADDONS_BASE_URL . 'assets/js/lib/enllax.min.js',
				'deps'    => '',
				'footer'  => true,
				'enqueue' => true,
			],
			[
				'handle'  => 'smooth-scroll',
				'src'     => RAW_ADDONS_BASE_URL . 'assets/js/lib/smooth-scroll.min.js',
				'deps'    => '',
				'footer'  => true,
				'enqueue' => true,
			],
			[
				'handle'  => 'raw-addons-main',
				'src'     => RAW_ADDONS_BASE_URL . "assets/js/frontend/scripts{$min_suffix}.js",
				'deps'    => [ 'jquery', 'imagesloaded' ],
				'footer'  => true,
				'enqueue' => true,
			]
		];

		if ( 'yes' === $asset_loading ) {
			//Frontend js file (all in one)
			wp_enqueue_script( 'raw-addons-main', RAW_ADDONS_BASE_URL . 'assets/js/frontend/frontend.min.js', [
				'jquery',
				'imagesloaded'
			], self::get_version(), true );
		} else {
			//All JS register and enqueue
			foreach ( $scripts as $script ) {
				wp_register_script( $script['handle'], $script['src'], $script['deps'], isset( $script['version'] ) ? $script['version'] : self::get_version(), $script['footer'] );
				if ( $script['enqueue'] ) {
					wp_enqueue_script( $script['handle'] );
				}
			}
		}

		//CSS load
		if ( ! rawAddons()->has_pro() ) {
			wp_enqueue_style( 'raw-addons', RAW_ADDONS_BASE_URL . "assets/css/{$min_suffix}style.css", '', self::get_version() );
		}

		//Localize Script for 'raw-addons-main' js
		wp_localize_script(
			'raw-addons-main',
			'RawObj',
			[
				'isRtl'   => is_rtl(),
				'ajaxURL' => admin_url( 'admin-ajax.php' ),
				'hasPro'  => rawAddons()->has_pro(),
				'nonceId' => rawAddons()->nonceId,
				'nonce'   => wp_create_nonce( rawAddons()->nonceText ),
			]
		);

	}

	public static function after_enqueue_scripts() {
		wp_enqueue_script( 'raw-slick', RAW_ADDONS_BASE_URL . 'assets/lib/slick/slick.js', null, self::get_version(), true );

//		self::main_scripts();
	}


	/**
	 * Load necessary CSS and JS
	 *
	 * @return void
	 */
	public static function load_styles_and_scripts( $screen ) {

		//Load Settings assets
		if ( 'toplevel_page_raw-addons' == $screen ) {
			wp_enqueue_style( 'wp-components' );
			wp_enqueue_style( 'wp-editor' );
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

			$rawParams = apply_filters(
				'raw_localize_settings_params',
				[
					'isAdmin' => is_admin(),
					'hasPro'  => rawAddons()->has_pro(),
					'options' => [],
					'ajaxurl' => esc_url( admin_url( 'admin-ajax.php' ) ),
					'nonceId' => rawAddons()->nonceId,
					'nonce'   => wp_create_nonce( rawAddons()->nonceText ),
				]
			);

			wp_localize_script( 'raw-settings', 'rawParams', $rawParams );

			wp_enqueue_style(
				'raw-settings',
				RAW_ADDONS_BASE_URL . 'assets/css/admin/settings.css',
				'',
				null
			);
		}
	}


	public static function load_meta_scripts() {
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'raw-meta-style', RAW_ADDONS_BASE_URL . 'assets/css/admin/admin.css', [], self::get_version() ); // only datepicker

		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_media();

		wp_enqueue_script( 'jquery-ui-datepicker' );
		wp_enqueue_script( 'jquery-timepicker', RAW_ADDONS_BASE_URL . 'assets/js/lib/jquery.timepicker.js', [ 'jquery' ], self::get_version() );
		wp_enqueue_script( 'select2', RAW_ADDONS_BASE_URL . 'assets/js/lib/select2.min.js', [ 'jquery' ], self::get_version() );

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
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'ajaxurl'  => admin_url( 'admin-ajax.php' ),
				'rest_url' => esc_url_raw( rest_url() ),
			]
		);
	}

}
