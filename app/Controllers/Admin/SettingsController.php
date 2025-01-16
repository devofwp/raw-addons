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
//		add_action( 'wp_ajax_raw_settings_update_action', [ $this, 'update_options' ] );
//		add_action( 'wp_ajax_raw_settings_fetch_action', [ $this, 'fetch_options' ] );

		add_action( 'wp_ajax_rtrb_save_block_settings', [ $this, 'rtrb_save_block_settings' ] );
	}

	public function rtrb_save_block_settings() {

		error_log( print_r( $_POST, TRUE ) . "\n", 3, __DIR__ . '/log.txt' );


		if ( ! current_user_can( 'manage_options' ) ) {
			die( 'Verify nonce security' );
		}

		check_ajax_referer(  rawAddons()->nonceText );

		$all_blocks = ! empty( $_POST['all_blocks'] ) ? map_deep( $_POST['all_blocks'], 'sanitize_text_field' ) : [];
		update_option( 'rtrb_all_blocks', $all_blocks );

		die();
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