<?php
/**
 * Sticky Element — pins a section, column, container or widget on scroll
 * using native CSS `position: sticky`. The offset and break-on-mobile
 * controls are exposed in the editor; the frontend handler applies them
 * via inline styles and a media-query class.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Extensions;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class StickyElement extends BaseExtension {

	public function get_setting_key(): string {
		return 'rawadd_feature_sticky';
	}

	public function get_name(): string {
		return 'rawadd-sticky';
	}

	public function register_controls( $element, $args ) {
		$element->start_controls_section(
			'rawadd_section_sticky',
			[
				'label' => esc_html__( 'Sticky — Raw Addons', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
			'rawadd_sticky_enable',
			[
				'label'        => esc_html__( 'Sticky on Scroll', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Pin this element within its parent while scrolling.', 'raw-addons' ),
			]
		);

		$element->add_control(
			'rawadd_sticky_offset',
			[
				'label'     => esc_html__( 'Top Offset (px)', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 500,
				'step'      => 1,
				'default'   => 0,
				'condition' => [ 'rawadd_sticky_enable' => 'yes' ],
			]
		);

		$element->add_control(
			'rawadd_sticky_breakpoint',
			[
				'label'     => esc_html__( 'Disable Below', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''     => esc_html__( 'Never', 'raw-addons' ),
					'1024' => esc_html__( 'Tablet (1024px)', 'raw-addons' ),
					'768'  => esc_html__( 'Mobile (768px)', 'raw-addons' ),
				],
				'condition' => [ 'rawadd_sticky_enable' => 'yes' ],
			]
		);

		$element->end_controls_section();
	}

	public function before_render( $element ) {
		$settings = $element->get_settings_for_display();
		if ( 'yes' !== ( $settings['rawadd_sticky_enable'] ?? '' ) ) {
			return;
		}

		$offset     = (int) ( $settings['rawadd_sticky_offset'] ?? 0 );
		$breakpoint = (string) ( $settings['rawadd_sticky_breakpoint'] ?? '' );

		$attrs = [
			'class'                 => 'rawadd-sticky',
			'data-rawadd-sticky'    => 'yes',
			'data-rawadd-sticky-offset' => (string) $offset,
		];
		if ( '' !== $breakpoint ) {
			$attrs['data-rawadd-sticky-breakpoint'] = $breakpoint;
		}

		$element->add_render_attribute( '_wrapper', $attrs );
	}
}
