<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Abstracts;

use Elementor\Widget_Base;
use RawAddons\Managers\WidgetRegistry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

abstract class ElementorBase extends Widget_Base {

	public $prefix;
	public $raw_addons_name;
	public $raw_addons_base;
	public $raw_addons_category;
	public $raw_addons_icon;
	public $raw_addons_translate;

	public function __construct( $data = [], $args = null ) {
		// Group slug → Elementor category, so the editor panel is split the same
		// way the settings screen is. A widget may pre-set the property to opt
		// out. @see WidgetRegistry::category_map()
		if ( empty( $this->raw_addons_category ) ) {
			$this->raw_addons_category = WidgetRegistry::category_for( static::class );
		}

		// Keep the icon a widget set before calling this constructor.
		if ( empty( $this->raw_addons_icon ) ) {
			$this->raw_addons_icon = 'lucide-blocks';
		}
		parent::__construct( $data, $args );
	}

	public function get_name() {
		return $this->raw_addons_base;
	}

	public function get_title() {
		return $this->raw_addons_name;
	}

	public function get_icon() {
		return $this->raw_addons_icon;
	}

	public function get_categories() {
		return [ $this->raw_addons_category ];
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