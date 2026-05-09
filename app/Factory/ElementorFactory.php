<?php

/**
 * ElementorFactor
 */

namespace RawAddons\Factory;

use Elementor\Plugin;
use RawAddons\Ajax\ElementorAjax;
use RawAddons\Elementor\Controls\ImageSelectorControl;
use RawAddons\Elementor\Controls\Select2AjaxControl;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

class ElementorFactory {

	/**
	 * Register Elementor Widget
	 *
	 * @param $widgets
	 *
	 * @return void
	 */
	public static function register_widget( $widgets ) {
		foreach ( $widgets as $class ) {
			if ( strpos( $class, '\\' ) === false ) {
				$class = "RawAddons\\Elementor\\Widgets\\" . $class;
			}
			if ( class_exists( $class ) ) {
				Plugin::instance()->widgets_manager->register( new $class );
			}
		}

	}

	/**
	 * Instantiate ElementorAjax class
	 *
	 * @return void
	 */
	public static function elementor_ajax() {
		new ElementorAjax();
	}

	/**
	 * Register New Controls
	 *
	 * @param $controls_manager
	 *
	 * @return void
	 */
	public static function register_new_control( $controls_manager ) {
		$controls_manager->register( new ImageSelectorControl() );
		$controls_manager->register( new Select2AjaxControl() );
	}
}