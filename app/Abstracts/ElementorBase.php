<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Abstracts;

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

abstract class ElementorBase extends Widget_Base {

	public $prefix;
	public $foodmenu_name;
	public $foodmenu_base;
	public $foodmenu_category;
	public $foodmenu_icon;
	public $foodmenu_translate;

	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_category = TLP_FOOD_MENU_PREFIX . '-widgets'; // Category /@dev
		$this->foodmenu_icon     = 'rdtheme-el-custom';
		parent::__construct( $data, $args );
	}

	public function get_name() {
		return $this->foodmenu_base;
	}

	public function get_title() {
		return $this->foodmenu_name;
	}

	public function get_icon() {
		return $this->foodmenu_icon;
	}

	public function get_categories() {
		return [ $this->foodmenu_category ];
	}

	function custom_split_with_space_after( $str ) {
		$chars  = mb_str_split( $str );
		$result = [];
		$temp   = '';

		foreach ( $chars as $char ) {
			if ( $char === ' ' ) {
				$temp .= $char;
			} else {
				if ( $temp !== '' ) {
					$result[] = $temp;
					$temp     = '';
				}
				$temp = $char;
			}
		}

		if ( $temp !== '' ) {
			$result[] = $temp;
		}

		return $result;
	}
}