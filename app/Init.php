<?php
/**
 *
 * This theme uses PSR-4 and OOP logic instead of procedural coding
 * Every function, hook and action is properly divided and organized inside related folders and files
 * Use the file `config/custom/custom.php` to write your custom functions
 *
 * @package raw_addons
 */

namespace RawAddons;

use RawAddons\Helper\Install;
use RawAddons\Traits\SingletonTraits;

final class Init {

	use SingletonTraits;

	/**
	 * Class constructor
	 */
	public function __construct() {
		add_action( 'setup_theme', [ $this, 'after_theme_loaded' ] );
		add_action( 'plugins_loaded', [ $this, 'load_textdomain' ], 20 );

		register_activation_hook( RAW_ADDONS_BASE_FILE_NAME, [ Install::class, 'activate' ] );
		register_deactivation_hook( RAW_ADDONS_BASE_FILE_NAME, [ Install::class, 'deactivate' ] );
	}

	/**
	 * Instantiate all class
	 * @return void
	 */
	public function after_theme_loaded() {
		Hooks\FilterHooks::instance();
		Hooks\ActionHooks::instance();
		Api\RestApi::instance();
		Controllers\ScriptController::instance();

		if ( is_admin() ) {
			Hooks\CategoryHooks::instance();
		}

		if ( did_action( 'elementor/loaded' ) ) {
			error_log( print_r( 'asdfasf', true ) . "\n\n", 3, __DIR__ . '/log.txt' );
			Controllers\ElementorController::instance();
			Controllers\ElmentorBuilderController::instance();
		}

	}

	public function load_textdomain() {
		load_plugin_textdomain( 'raw-addons', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

}
