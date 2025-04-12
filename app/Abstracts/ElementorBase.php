<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Abstracts;

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

abstract class ElementorBase extends Widget_Base {

	public $prefix;
	public $rawadd_name;
	public $rawadd_base;
	public $rawadd_category;
	public $rawadd_icon;
	public $rawadd_translate;

	public function __construct( $data = [], $args = null ) {
		$this->rawadd_category = RAW_ADDONS_PREFIX . '-widgets'; // Category /@dev
		$this->rawadd_icon     = 'rdtheme-el-custom';
		parent::__construct( $data, $args );
	}

	public function get_name() {
		return $this->rawadd_base;
	}

	public function get_title() {
		return $this->rawadd_name;
	}

	public function get_icon() {
		return $this->rawadd_icon;
	}

	public function get_categories() {
		return [ $this->rawadd_category ];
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