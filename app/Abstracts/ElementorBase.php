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

	/**
	 * How many numbered layouts stay free (the rest need Raw Addons Pro).
	 *
	 * @return int
	 */
	public function free_layout_limit() {
		return (int) apply_filters( 'raw_addons_free_layout_limit', 3, $this->get_name() );
	}

	/**
	 * Layout keys of an options list that need Raw Addons Pro.
	 *
	 * Numbered keys count: `layout-N`, `style-N`, `grid-N`, `lN`, `tN`, `vN` or a bare `N`.
	 *
	 * @param array $options Control options.
	 *
	 * @return string[]
	 */
	protected function pro_layout_keys( $options ) {
		if ( ! is_array( $options ) || RawAddons()->has_pro() ) {
			return [];
		}

		$limit = $this->free_layout_limit();
		$keys  = [];

		foreach ( array_keys( $options ) as $key ) {
			if ( preg_match( '/^(?:(?:layout|style|grid)-|[ltv])?(\d+)$/', (string) $key, $m ) && (int) $m[1] > $limit ) {
				$keys[] = (string) $key;
			}
		}

		return $keys;
	}

	/**
	 * Mark numbered layouts past the free limit as Pro in the `layout` control.
	 *
	 * @param string $id      Control ID.
	 * @param array  $args    Control arguments.
	 * @param array  $options Control options.
	 *
	 * @return bool
	 */
	public function add_control( $id, array $args, $options = [] ) {
		$pro_keys = 'layout' === $id ? $this->pro_layout_keys( $args['options'] ?? null ) : [];

		if ( empty( $pro_keys ) ) {
			return parent::add_control( $id, $args, $options );
		}

		foreach ( $pro_keys as $key ) {
			if ( is_array( $args['options'][ $key ] ) ) {
				// Image selector: locked tile with "Upgrade to PRO!" tooltip.
				$args['options'][ $key ]['is_pro'] = true;
			} else {
				/* translators: %s: layout name. */
				$args['options'][ $key ] = sprintf( esc_html__( '%s (Pro)', 'raw-addons' ), $args['options'][ $key ] );
			}
		}

		$added = parent::add_control( $id, $args, $options );

		parent::add_control(
			'layout_pro_notice',
			[
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => sprintf(
					'%s <a href="%s" target="_blank" rel="noopener">%s</a>',
					esc_html__( 'This layout is available in Raw Addons Pro. The first layout is shown until you upgrade.', 'raw-addons' ),
					esc_url( 'https://www.devofwp.com/downloads/raw-addons-pro-wordpress/' ),
					esc_html__( 'Upgrade to Pro', 'raw-addons' )
				),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
				'condition'       => [ 'layout' => $pro_keys ],
			]
		);

		return $added;
	}

	/**
	 * Without Raw Addons Pro, a Pro layout falls back to the control default.
	 *
	 * Runs before the widget output and wrapper classes are built, so the
	 * template, `prefix_class` and selectors all see the free layout.
	 *
	 * @return void
	 */
	public function enforce_free_layout() {
		$control = $this->get_controls( 'layout' );

		if ( empty( $control['options'] ) ) {
			return;
		}

		$pro_keys = $this->pro_layout_keys( $control['options'] );
		$current  = $this->get_settings( 'layout' );

		if ( $pro_keys && in_array( (string) $current, $pro_keys, true ) ) {
			$fallback = $control['default'] ?? '';

			if ( '' === $fallback || in_array( $fallback, $pro_keys, true ) ) {
				$fallback = (string) array_key_first( $control['options'] );
			}

			$this->set_settings( 'layout', $fallback );
		}
	}

	/**
	 * Render widget content.
	 *
	 * @return void
	 */
	public function render_content() {
		$this->enforce_free_layout();
		parent::render_content();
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