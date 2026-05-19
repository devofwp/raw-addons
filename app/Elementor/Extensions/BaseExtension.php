<?php
/**
 * Base class for Elementor element extensions.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Extensions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class BaseExtension {

	/**
	 * Setting key that enables this extension in raw_addons_settings.
	 *
	 * @return string
	 */
	abstract public function get_setting_key(): string;

	/**
	 * Unique slug for this extension (used in control / section IDs).
	 *
	 * @return string
	 */
	abstract public function get_name(): string;

	/**
	 * Where to inject the controls.
	 *
	 * Returns a list of [ element_type, section_id ] tuples. Controls are
	 * appended after the named section ends, for the given element type.
	 * Mirrors the convention used by Happy Elementor / Premium Addons.
	 *
	 * @return array<int, array{0:string,1:string}>
	 */
	protected function get_inject_points(): array {
		return [
			[ 'common', '_section_style' ],
			[ 'section', 'section_advanced' ],
			[ 'column', 'section_advanced' ],
			[ 'container', 'section_layout' ],
		];
	}

	public function __construct() {
		foreach ( $this->get_inject_points() as $point ) {
			[ $type, $section ] = $point;
			add_action(
				"elementor/element/{$type}/{$section}/after_section_end",
				[ $this, 'register_controls' ],
				10,
				2
			);
		}
		add_action( 'elementor/frontend/before_render', [ $this, 'before_render' ] );
	}

	/**
	 * Register controls on the element. Implementations should call
	 * $element->start_controls_section() / add_control() / end_controls_section().
	 *
	 * @param \Elementor\Controls_Stack $element
	 * @param array                     $args
	 */
	abstract public function register_controls( $element, $args );

	/**
	 * Add render attributes (data-*, classes) to the element wrapper.
	 *
	 * @param \Elementor\Element_Base $element
	 */
	public function before_render( $element ) {
		// Override in subclasses when needed.
	}

	/**
	 * Whether the current element type is one this extension targets.
	 *
	 * @param \Elementor\Element_Base $element
	 *
	 * @return bool
	 */
	protected function applies_to( $element ): bool {
		$name  = $element->get_name();
		$types = array_unique( array_column( $this->get_inject_points(), 0 ) );

		if ( in_array( 'common', $types, true ) && 'common' !== $name ) {
			// 'common' targets every widget, so allow it.
			$is_widget = method_exists( $element, 'get_type' ) && 'widget' === $element->get_type();
			if ( $is_widget ) {
				return true;
			}
		}

		return in_array( $name, $types, true );
	}
}
