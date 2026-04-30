<?php

/**
 * Plugin Name: Raw Addons
 * Plugin URI: https://github.com/devofwp/raw-addons
 * Description: RawAddons is a plugin for make a webpage easily
 * Author: DevOfWP
 * Version: 1.0.0
 * Text Domain: raw-addons
 * Domain Path: /languages
 * Author URI: https://devofwp.com/
 * License: GPLv3
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package RAW_ADDONS
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'RAW_ADDONS_VAR' ) ) {
	define( 'RAW_ADDONS_VAR', '1.0.0' );
	define( 'RAW_ADDONS_CODE', 'rawadd4924' );
	define( 'RAW_ADDONS_PREFIX', 'raw_addons' );
	define( 'RAW_ADDONS_BASE_URL', plugin_dir_url( __FILE__ ) );
	define( 'RAW_ADDONS_BASE_DIR', plugin_dir_path( __FILE__ ) );
	define( 'RAW_ADDONS_BASE_FILE_NAME', plugin_basename( __FILE__ ) );
}

if ( file_exists( dirname( __FILE__ ) . '/vendor/autoload.php' ) ) :
	require_once dirname( __FILE__ ) . '/vendor/autoload.php';
endif;

if ( class_exists( 'RawAddons\\Init' ) ) :
	function rawAddons() {
		return RawAddons\Init::instance();
	}

	rawAddons();
endif;