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
	public $dowp_name;
	public $dowp_base;
	public $dowp_category;
	public $dowp_icon;
	public $dowp_translate;

	public function __construct( $data = [], $args = null ) {
		$this->dowp_category = RAW_ADDONS_PREFIX . '-widgets'; // Category /@dev
		$this->dowp_icon     = 'rdtheme-el-custom';
		parent::__construct( $data, $args );
	}

	public function get_name() {
		return $this->dowp_base;
	}

	public function get_title() {
		return $this->dowp_name;
	}

	public function get_icon() {
		return $this->dowp_icon;
	}

	public function get_categories() {
		return [ $this->dowp_category ];
	}
}