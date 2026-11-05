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

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Install;
use RawAddons\Traits\SingletonTraits;

final class Init {

	use SingletonTraits;

	/**
	 * @var string
	 */
	public $nonceId = '__raw_wpnonce';

	/**
	 * @var string
	 */
	public $nonceText = 'raw_nonce_secret';

	/**
	 * Option settings key
	 *
	 * @var string
	 */
	public $settingKey = 'raw_addons_options';

	/**
	 * Post Meta Count Key
	 *
	 * @var string
	 */
	public $postMetaCountKey = 'raw_addons_post_views';

	/**
	 * Class constructor
	 */
	public function __construct() {
//		add_action( 'setup_theme', [ $this, 'after_theme_loaded' ] );
		$this->_init();
		add_action( 'init', [ $this, 'load_textdomain' ], 20 );

		register_activation_hook( RAW_ADDONS_BASE_FILE_NAME, [ Install::class, 'activate' ] );
		register_deactivation_hook( RAW_ADDONS_BASE_FILE_NAME, [ Install::class, 'deactivate' ] );
	}

	/**
	 * Instantiate all class
	 * @return void
	 */
	public function _init() {
		Ajax\Ajax::instance();
		Ajax\ProductFilterAjax::instance();
		Ajax\QuickViewAjax::instance();
		Ajax\ProductListAjax::instance();
		Ajax\LoginAjax::instance();
		Ajax\RegisterAjax::instance();
		Ajax\PasswordResetAjax::instance();
		Hooks\FilterHooks::instance();
		Hooks\ActionHooks::instance();
		Api\RestApi::instance();
		Controllers\ScriptController::instance();
		Controllers\PostMetaController::instance();
		Controllers\GutenbergController::instance();

		if ( is_admin() ) {
			Controllers\Admin\SettingsController::instance();
			Controllers\Admin\AdminController::instance();
		}

		if ( did_action( 'elementor/loaded' ) ) {
			Controllers\ElementorController::instance();
			Controllers\ElmentorBuilderController::instance();
		}
	}

	public function load_textdomain() {
		load_plugin_textdomain( 'raw-addons', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	/**
	 * @return string
	 */
	public function has_pro() {
		return class_exists( 'RawAddonsPro\\app' );
	}

}
