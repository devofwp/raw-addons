<?php
/*
Plugin Name: Raw Addons for Elementor
Plugin URI: https://www.devofwp.com
Description: RawAddons is plugin for make a webpage easily
Version: 1.0.0
Author: DevofWP
Author URI: https://www.devofwp.com
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'RAW_ADDONS' ) ) {
	define( 'RAW_ADDONS_CODE', 'dowp4924' );
	define( 'RAW_ADDONS', '1.0.0' );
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