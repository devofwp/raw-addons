<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Controllers\Admin;

use RawAddons\Managers\CssManager;
use RawAddons\Managers\JsManager;
use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * AdminController Class
 */
class SettingsController {
	use SingletonTraits;

	public function __construct() {
		add_action( 'wp_ajax_raw_addons_save_block_settings', [ $this, 'raw_addons_save_block_settings' ] );
		add_action( 'wp_ajax_rawadd_save_settings', [ $this, 'save_settings' ] );
	}

	public function raw_addons_save_block_settings() {

		if ( ! current_user_can( 'manage_options' ) ) {
			die( 'Verify nonce security' );
		}

		check_ajax_referer( 'raw_addons_settings', RawAddons()->nonceId );

		$all_blocks = ! empty( $_POST['all_blocks'] ) ? map_deep( wp_unslash( $_POST['all_blocks'] ), 'sanitize_text_field' ) : [];
		update_option( 'raw_addons_all_blocks', $all_blocks );

		wp_send_json_success();
	}

	/**
	 * Save settings from new React settings page.
	 */
	public function save_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json( [ 'error' => true, 'msg' => 'Permission denied.' ] );
		}

		check_ajax_referer( 'raw_addons_settings', RawAddons()->nonceId );

		$settings = [];
		$excluded = [ 'action', RawAddons()->nonceId, '_wp_http_referer' ];

		foreach ( wp_unslash( $_POST ) as $key => $value ) {
			if ( in_array( $key, $excluded, true ) ) {
				continue;
			}
			$settings[ sanitize_key( $key ) ] = is_array( $value )
				? map_deep( $value, 'sanitize_text_field' )
				: sanitize_text_field( $value );
		}

		update_option( 'raw_addons_settings', $settings );
		CssManager::instance()->regenerate();
		JsManager::instance()->regenerate();

		wp_send_json( [
			'error' => false,
			'msg'   => esc_html__( 'Settings saved successfully.', 'raw-addons' ),
		] );
	}

	public static function fetch_options() {
		$options_val = get_option( 'raw_addons_settings', [] );
		wp_send_json_success( (object) $options_val );
	}
}
