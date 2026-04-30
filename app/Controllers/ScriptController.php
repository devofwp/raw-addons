<?php

namespace RawAddons\Controllers;

use RawAddons\Traits\SingletonTraits;

/**
 * Enqueue.
 */
class ScriptController {

	use SingletonTraits;

	private $min_suffix;

	/**
	 * register default hooks and actions for WordPress
	 *
	 * @return
	 */
	public function __construct() {
//		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 1 );
		add_action( 'elementor/frontend/after_register_scripts', [ $this, 'register_scripts' ] );
		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'load_styles_and_scripts' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'load_meta_scripts' ] );
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_gutenberg_style' ] ); //Gutenberg compatibility
		$this->min_suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';
	}

	public static function get_version() {
		return WP_DEBUG ? time() : RAW_ADDONS;
	}

	public function register_scripts() {

		$scripts = [
			[
				'handle' => 'slick',
				'src'    => RAW_ADDONS_BASE_URL . "assets/lib/slick/slick{$this->min_suffix}.js",
				'deps'   => '',
				'footer' => true,
			],
			[
				'handle' => 'magnific-popup',
				'src'    => RAW_ADDONS_BASE_URL . "assets/lib/magnific-popup/jquery.magnific-popup{$this->min_suffix}.js",
				'deps'   => '',
				'footer' => true,
			],
//			[
//				'handle'  => 'counterup',
//				'src'     => RAW_ADDONS_BASE_URL . "assets/js/lib/counterup{$this->min_suffix}.js",
//				'deps'    => '',
//				'footer'  => true,
//
//			],
			[
				'handle' => 'enllax',
				'src'    => RAW_ADDONS_BASE_URL . "assets/lib/enllax/jquery.enllax{$this->min_suffix}.js",
				'deps'   => '',
				'footer' => true,
			],
			[
				'handle' => 'particles',
				'src'    => RAW_ADDONS_BASE_URL . "assets/lib/particles/particles{$this->min_suffix}.js",
				'deps'   => '',
				'footer' => true,
			],
			[
				'handle' => 'newsticker',
				'src'    => RAW_ADDONS_BASE_URL . "assets/lib/newsticker/newsticker.min.js",
				'deps'   => '',
				'footer' => true,
			],
			[
				'handle' => 'smooth-scroll',
				'src'    => RAW_ADDONS_BASE_URL . "assets/lib/smooth-scroll/smooth-scroll{$this->min_suffix}.js",
				'deps'   => '',
				'footer' => true,
			],
			[
				'handle' => 'raw-addons-main',
				'src'    => RAW_ADDONS_BASE_URL . "assets/js/frontend/scripts{$this->min_suffix}.js",
				'deps'   => [ 'jquery', 'imagesloaded' ],
				'footer' => true,
			],
		];

		foreach ( $scripts as $script ) {
			wp_register_script( $script['handle'], $script['src'], $script['deps'], isset( $script['version'] ) ? $script['version'] : self::get_version(), $script['footer'] );
		}


	}

	/**
	 * Enqueue Scripts
	 *
	 * @return void
	 */
	public function enqueue_scripts() {
		$elementor_page = get_post_meta( get_the_ID(), '_elementor_edit_mode', true );

		$asset_loading = 'no';// get_options( 'raw_addons_assets_loading' );

		if ( 'yes' === $asset_loading ) {
			//Frontend js file (all in one)
			wp_enqueue_script( 'raw-addons-main', RAW_ADDONS_BASE_URL . 'assets/js/frontend/frontend.min.js', [
				'jquery',
				'imagesloaded',
			], self::get_version(), true );
		} else {
			//wp_enqueue_script( 'slick' );
			//wp_enqueue_script( 'enllax' ); //load from ElementorCore file render
			wp_enqueue_script( 'newsticker' );
			wp_enqueue_script( 'raw-addons-main' );
		}

		//CSS load
		if ( ! rawAddons()->has_pro() ) {
			wp_enqueue_style( 'raw-addons', RAW_ADDONS_BASE_URL . "assets/css/style{$this->min_suffix}.css", '', self::get_version() );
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


	/**
	 * Load necessary CSS and JS
	 *
	 * @return void
	 */
	public function load_styles_and_scripts( $hook_suffix ) {


		//Load Settings assets
		if ( 'toplevel_page_raw-addons' == $hook_suffix ) {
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
					'wp-util',
				],
				null,
				true
			);

			wp_enqueue_script(
				'rawadd-admin-settings',
				RAW_ADDONS_BASE_URL . 'assets/js/admin/rawadd-admin-settings.js',
				[ 'jquery' ],
				self::get_version(),
				true
			);

			$rawParams = apply_filters(
				'raw_localize_settings_params',
				[
					'isAdmin'    => is_admin(),
					'hasPro'     => rawAddons()->has_pro(),
					'options'    => [],
					'ajaxurl'    => esc_url( admin_url( 'admin-ajax.php' ) ),
					'nonceId'    => rawAddons()->nonceId,
					'nonce'      => wp_create_nonce( rawAddons()->nonceText ),
					'all_blocks' => self::get_all_rawadd_blocks(),
				]
			);

			wp_localize_script( 'raw-settings', 'rawaddAdminSettings', $rawParams );

			wp_enqueue_style(
				'raw-settings',
				RAW_ADDONS_BASE_URL . 'assets/css/admin/settings.css',
				'',
				null
			);
		}
	}

	public function load_meta_scripts() {
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'raw-meta-style', RAW_ADDONS_BASE_URL . 'assets/css/admin/admin.css', [], self::get_version() ); // only datepicker

		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_media();

		//	wp_enqueue_script( 'jquery-ui-datepicker' );
		//	wp_enqueue_script( 'jquery-timepicker', RAW_ADDONS_BASE_URL . 'assets/js/lib/jquery.timepicker.js', [ 'jquery' ], self::get_version() );
		wp_enqueue_script( 'select2', RAW_ADDONS_BASE_URL . 'assets/lib/select2/select2.min.js', [ 'jquery' ], self::get_version() );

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

	public function enqueue_gutenberg_style () {
		wp_enqueue_style( 'rawadd-guten', RAW_ADDONS_BASE_URL . 'assets/css/gutenberg.css', [], RAW_ADDONS );
	}

	public static function get_all_rawadd_blocks() {
		$all_blocks = get_option( 'rawadd_all_blocks' );

		//For new installation. return default data
		if ( empty( $all_blocks ) ) {
			return self::get_rawadd_blocks();
		}

		//If inserted new item after installation
		if ( count( self::get_rawadd_blocks() ) > count( $all_blocks ) ) {
			return array_merge( self::get_rawadd_blocks(), $all_blocks );
		}

		//Return all data from options table
		return $all_blocks;
	}

	public static function get_rawadd_blocks() {
		$default_blocks = [
			'accordion'        => [
				'label'      => __( 'Accordion', 'raw-addons' ),
				'value'      => 'accordion',
				'visibility' => 'true',
			],
			'advanced_heading' => [
				'label'      => __( 'Advanced Heading', 'raw-addons' ),
				'value'      => 'advanced_heading',
				'visibility' => 'true',
			],
		];

		$pro_blocks    = apply_filters( 'rawadd_blocks_pro', [] );
		$merged_blocks = array_merge( $default_blocks, $pro_blocks );

		return $merged_blocks;
	}

}
