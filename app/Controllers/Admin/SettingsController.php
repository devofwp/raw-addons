<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Controllers\Admin;

use TLPFoodMenu\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * AdminController Class
 */
class SettingsController {
	use SingletonTraits;

	public function __construct() {
		add_action( 'wp_ajax_foodmenu_save_block_settings', [ $this, 'foodmenu_save_block_settings' ] );
		add_action( 'wp_ajax_fmp_save_settings', [ $this, 'save_settings' ] );
	}

	public function foodmenu_save_block_settings() {

		if ( ! current_user_can( 'manage_options' ) ) {
			die( 'Verify nonce security' );
		}

		check_ajax_referer( TLPFoodMenu()->nonceText, TLPFoodMenu()->nonceId );

		$all_blocks = ! empty( $_POST['all_blocks'] ) ? map_deep( $_POST['all_blocks'], 'sanitize_text_field' ) : [];
		update_option( 'foodmenu_all_blocks', $all_blocks );

		wp_send_json_success();
	}

	/**
	 * Save settings from new React settings page.
	 */
	public function save_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json( [ 'error' => true, 'msg' => 'Permission denied.' ] );
		}

		check_ajax_referer( TLPFoodMenu()->nonceText, TLPFoodMenu()->nonceId );

		$settings = [];
		$excluded = [ 'action', TLPFoodMenu()->nonceId, '_wp_http_referer' ];

		foreach ( $_POST as $key => $value ) {
			if ( in_array( $key, $excluded, true ) ) {
				continue;
			}
			$settings[ sanitize_text_field( $key ) ] = is_array( $value )
				? map_deep( $value, 'sanitize_text_field' )
				: sanitize_text_field( $value );
		}

		update_option( 'food_menu_settings', $settings );

		wp_send_json( [
			'error' => false,
			'msg'   => esc_html__( 'Settings saved successfully.', 'tlp-food-menu' ),
		] );
	}

	public static function fetch_options() {
		$options_val = get_option( 'food_menu_settings', [] );
		wp_send_json_success( (object) $options_val );
	}
}
