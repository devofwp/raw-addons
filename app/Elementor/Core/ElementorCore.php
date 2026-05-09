<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Core;

use Elementor\Controls_Manager;

use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

class ElementorCore {

	use SingletonTraits;

	public function __construct() {
		add_action( 'elementor/element/counter/section_counter/after_section_start', [ $this, 'custom_counter_control' ], 10, 2 );
		add_action( 'elementor/element/button/section_style/after_section_start', [ $this, 'custom_button_control' ], 10, 2 );

		//Container Layout
		add_action( 'elementor/frontend/before_render', [ $this, 'render_parallax_background' ] );

		add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'add_elementor_section_background_controls' ], 1 );
		add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'add_elementor_section_background_controls' ], 1 );
		add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'add_elementor_section_background_controls' ], 1 );

		add_filter( 'elementor/controls/animations/additional_animations', [ $this, 'custom_additional_animations' ] );
	}

	public function custom_additional_animations( $animation ) {
		$animation['Custom'] = [
			'translateInLeft'  => 'Translate In Left',
			'translateInRight' => 'Translate In Right',
		];

		return $animation;
	}

	public function add_elementor_section_background_controls( $element ) {
		$element->start_controls_section(
			'raw_addons_section_parallax_background',
			[
				'label' => __( 'Raw Parallax', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);
		$element->add_control(
			'raw_addons_section_parallax',
			[
				'label'        => __( 'Parallax', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_off'    => __( 'Off', 'raw-addons' ),
				'label_on'     => __( 'On', 'raw-addons' ),
				'default'      => 'no',
				'description'  => 'First you have to choose background image to enable this feature.',
				'prefix_class' => 'raw-addons-parallax-bg-',
			]
		);

		$element->add_control(
			'wawadd_parallax_type',
			[
				'label'        => esc_html__( 'Parallax Type', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'background',
				'options'      => [
					'background' => __( 'Background', 'raw-addons' ),
					'foreground' => __( 'Foreground', 'raw-addons' ),
				],
				'prefix_class' => 'raw-addons-parallax-type-',
				'condition'    => [
					'raw_addons_section_parallax' => 'yes',
				],
			]
		);

		/*$element->add_control(
			'raw_addons_parallax_direction',
			[
				'label'     => __( 'Parallax Direction', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'min'       => - 5,
				'max'       => 5,
				'step'      => 0.1,
				'default'   => - 0.5,
				'condition' => [
					'raw_addons_section_parallax' => 'yes',
				],
			]
		);*/

		$element->add_control(
			'raw_addons_parallax_direction',
			[
				'label'      => __( 'Parallax Direction', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [
					'unit' => 'px',
					'size' => - 0.5,
				],
				'range'      => [
					'px' => [
						'min'  => - 5,
						'max'  => 5,
						'step' => 0.1,
					],
				],
				'condition'  => [
					'raw_addons_section_parallax' => 'yes',
				],
			]
		);

		/*$element->add_control(
			'raw_addons_parallax_transition',
			[
				'label'        => __( 'Parallax Transition', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_off'    => __( 'on', 'raw-addons' ),
				'label_on'     => __( 'Off', 'raw-addons' ),
				'default'      => false,
				'return_value' => 'on',
				'prefix_class' => 'raw-addons-parallax-transition-',
				'condition'    => [
					'raw_addons_section_parallax' => 'yes',
				],
			]
		);*/

		$element->end_controls_section();
	}

	// Render section background parallax
	public function render_parallax_background( $element ) {
		$settings = $element->get_settings();

		$is_paralax_enable = $settings['raw_addons_section_parallax'] ?? '';

		if ( 'yes' === $is_paralax_enable ) {
			wp_enqueue_script( 'enllax' );
			$raw_addons_parallax_direction = $settings['raw_addons_parallax_direction']['size'] ?? '';

			if ( $raw_addons_parallax_direction ) {
				$element->add_render_attribute( '_wrapper', 'data-enllax-ratio', $raw_addons_parallax_direction );
			}

			if ( $element->get_settings( 'wawadd_parallax_type' ) ) {
				$element->add_render_attribute( '_wrapper', 'data-enllax-type', $settings['wawadd_parallax_type'] );
			}
		}
	}

	function custom_button_control( $button, $args ) {
		$button->add_control( 'animation_btn_enable',
			[
				'label'        => __( 'Animation Button', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'enable',
				'options'      => [
					'enable'  => __( 'Enable', 'raw-addons' ),
					'disable' => __( 'Disable', 'raw-addons' ),
				],
				'prefix_class' => 'elementor-button-animation-',
			]
		);

		$button->add_control(
			'button_animation_color',
			[
				'label'     => __( 'Hover Animation Color', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .elementor-button::after' => 'background-color: {{VALUE}};',
				],
				'condition' => [
					'animation_btn_enable' => 'enable',
				],
			]
		);
	}

	function custom_counter_control( $counter, $args ) {
		$counter->add_control( 'counter_style',
			[
				'label'        => __( 'Counter Style', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'default-style',
				'options'      => [
					'default-style' => __( 'Default', 'raw-addons' ),
					'circle-style'  => __( 'Circle BG', 'raw-addons' ),
				],
				'prefix_class' => 'elementor-counter-',
			]
		);

		$counter->add_control(
			'bg_width',
			[
				'label'      => __( 'BG Width', 'raw-addons' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 170,
						'max'  => 300,
						'step' => 5,
					],
				],
				'condition'  => [
					'counter_style' => 'circle-style',
				],
				'selectors'  => [
					'{{WRAPPER}} .elementor-counter::after'           => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}',
					'{{WRAPPER}} .elementor-counter::before'          => 'width: calc({{SIZE}}px + 42px); height: calc({{SIZE}}px + 42px)',
					'{{WRAPPER}} .elementor-widget-container::before' => 'width: calc({{SIZE}}px + 84px); height: calc({{SIZE}}px + 84px)',
				],
			]
		);

		$counter->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'      => 'background',
				'label'     => __( 'Background', 'raw-addons' ),
				'types'     => [ 'gradient' ],
				'selector'  => '{{WRAPPER}} .elementor-widget-container::before, {{WRAPPER}} .elementor-counter::before, {{WRAPPER}} .elementor-counter::after',
				'condition' => [
					'counter_style' => 'circle-style',
				],
			]
		);

		$counter->add_responsive_control(
			'alignment',
			[
				'label'     => __( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start;text-align:left;' => [
						'title' => __( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center;text-align:center;'   => [
						'title' => __( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end;text-align:right;'  => [
						'title' => __( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .elementor-counter .elementor-counter-number-prefix, {{WRAPPER}} .elementor-counter .elementor-counter-number-suffix' => 'flex-grow: inherit;',
					'{{WRAPPER}} .elementor-counter .elementor-counter-number-wrapper'                                                                 => 'justify-content: {{VALUE}};',
				],
				'condition' => [
					'counter_style' => 'default-style',
				],
			]
		);
	}

}