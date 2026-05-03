<?php

/**
 * Plugin Name: Food Menu
 * Plugin URI: https://github.com/radiustheme/tlp-food-menu
 * Description: TLPFoodMenu is a plugin for make a webpage easily
 * Author: radiustheme
 * Version: 4.1.1
 * Text Domain: tlp-food-menu
 * Domain Path: /languages
 * Author URI: https://radiustheme.com/
 * License: GPLv3
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package TLP_FOOD_MENU
 */


if (! defined('ABSPATH')) {
    exit;
}

if (! defined('TLP_FOOD_MENU_VERSION')) {
    define('TLP_FOOD_MENU_VERSION', '4.1.1');
    define('TLP_FOOD_MENU_CODE', 'foodmenu4924');
    define('TLP_FOOD_MENU_PREFIX', 'food_menu');
    define('TLP_FOOD_MENU_BASE_URL', plugin_dir_url(__FILE__));
    define('TLP_FOOD_MENU_BASE_DIR', plugin_dir_path(__FILE__));
    define('TLP_FOOD_MENU_BASE_FILE_NAME', plugin_basename(__FILE__));
}

if (file_exists(dirname(__FILE__) . '/vendor/autoload.php')) :
    require_once dirname(__FILE__) . '/vendor/autoload.php';
endif;

if (class_exists('TLPFoodMenu\\Init')) :
    function TLPFoodMenu()
    {
        return TLPFoodMenu\Init::instance();
    }

    TLPFoodMenu();
endif;
