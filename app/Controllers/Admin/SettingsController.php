<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Controllers\Admin;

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
		add_action( 'wp_ajax_raw_settings_update_action', [ $this, 'update_options' ] );
		add_action( 'wp_ajax_raw_settings_fetch_action', [ $this, 'fetch_options' ] );
	}


	public static function fetch_options() {
		$options_val = get_option( 'raw_addons_options' );
		wp_send_json_success( (object) $options_val );
	}

	public function update_options(): void {
		if ( ! wp_verify_nonce( $_REQUEST['nonce'], rawAddons()->nonceText ) || ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( esc_html__( "Session error !!", "classified-listing" ) );
		}

		$rawOptions = ! empty( $_POST['options'] ) ? $_POST['options'] : '';
		$rawOptions = is_array( $rawOptions ) ? $rawOptions : [];

		update_option( 'raw_addons_options', $rawOptions );
		wp_send_json_success( $rawOptions );
	}

}