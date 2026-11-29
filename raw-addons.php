<?php

/**
 * Plugin Name: Raw Addons
 * Plugin URI: https://devofwp.com/raw-addons/
 * Description: 60+ free Elementor widgets: post grids, sliders, pricing tables, WooCommerce product grids, login form and more.
 * Author: devofwp
 * Author URI: https://devofwp.com/
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Requires Plugins: elementor
 * Text Domain: raw-addons
 * Domain Path: /languages
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package RAW_ADDONS
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Pro teasers: when true and Raw Addons Pro is not active, Pro-only layouts are listed
 * in the widget layout pickers, locked Pro widgets and extensions on the settings
 * screens, and the License page in the settings menu. Off by default; can also be
 * defined in wp-config.php.
 */
if ( ! defined( 'RAW_ADDONS_PRO_TEASERS' ) ) {
	define( 'RAW_ADDONS_PRO_TEASERS', false ); // pro-teasers-switch
}

if ( ! defined( 'RAW_ADDONS_VERSION' ) ) {
	define( 'RAW_ADDONS_VERSION', '1.0.0' );
	define( 'RAW_ADDONS_CODE', 'rawaddons4924' );
	define( 'RAW_ADDONS_PREFIX', 'raw_addons' );
	define( 'RAW_ADDONS_BASE_URL', plugin_dir_url( __FILE__ ) );
	define( 'RAW_ADDONS_BASE_DIR', plugin_dir_path( __FILE__ ) );
	define( 'RAW_ADDONS_BASE_FILE_NAME', plugin_basename( __FILE__ ) );
}

if ( file_exists( dirname( __FILE__ ) . '/vendor/autoload.php' ) ) :
	require_once dirname( __FILE__ ) . '/vendor/autoload.php';
endif;

if ( class_exists( 'RawAddons\\Init' ) ) :
	function RawAddons() {
		return RawAddons\Init::instance();
	}

	RawAddons();
endif;
