<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Elementor\Core;

use Elementor\Controls_Manager;

use TLPFoodMenu\Traits\SingletonTraits;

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
			'foodmenu_section_parallax_background',
			[
				'label' => __( 'Raw Parallax', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);
		$element->add_control(
			'foodmenu_section_parallax',
			[
				'label'        => __( 'Parallax', 'tlp-food-menu' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_off'    => __( 'Off', 'tlp-food-menu' ),
				'label_on'     => __( 'On', 'tlp-food-menu' ),
				'default'      => 'no',
				'description'  => 'First you have to choose background image to enable this feature.',
				'prefix_class' => 'foodmenu-parallax-bg-',
			]
		);

		$element->add_control(
			'wawadd_parallax_type',
			[
				'label'        => esc_html__( 'Parallax Type', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'background',
				'options'      => [
					'background' => __( 'Background', 'tlp-food-menu' ),
					'foreground' => __( 'Foreground', 'tlp-food-menu' ),
				],
				'prefix_class' => 'foodmenu-parallax-type-',
				'condition'    => [
					'foodmenu_section_parallax' => 'yes',
				],
			]
		);

		/*$element->add_control(
			'foodmenu_parallax_direction',
			[
				'label'     => __( 'Parallax Direction', 'tlp-food-menu' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'min'       => - 5,
				'max'       => 5,
				'step'      => 0.1,
				'default'   => - 0.5,
				'condition' => [
					'foodmenu_section_parallax' => 'yes',
				],
			]
		);*/

		$element->add_control(
			'foodmenu_parallax_direction',
			[
				'label'      => __( 'Parallax Direction', 'tlp-food-menu' ),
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
					'foodmenu_section_parallax' => 'yes',
				],
			]
		);

		/*$element->add_control(
			'foodmenu_parallax_transition',
			[
				'label'        => __( 'Parallax Transition', 'tlp-food-menu' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_off'    => __( 'on', 'tlp-food-menu' ),
				'label_on'     => __( 'Off', 'tlp-food-menu' ),
				'default'      => false,
				'return_value' => 'on',
				'prefix_class' => 'foodmenu-parallax-transition-',
				'condition'    => [
					'foodmenu_section_parallax' => 'yes',
				],
			]
		);*/

		$element->end_controls_section();
	}

	// Render section background parallax
	public function render_parallax_background( $element ) {
		$settings = $element->get_settings();

		$is_paralax_enable = $settings['foodmenu_section_parallax'] ?? '';

		if ( 'yes' === $is_paralax_enable ) {
			wp_enqueue_script( 'enllax' );
			$foodmenu_parallax_direction = $settings['foodmenu_parallax_direction']['size'] ?? '';

			if ( $foodmenu_parallax_direction ) {
				$element->add_render_attribute( '_wrapper', 'data-enllax-ratio', $foodmenu_parallax_direction );
			}

			if ( $element->get_settings( 'wawadd_parallax_type' ) ) {
				$element->add_render_attribute( '_wrapper', 'data-enllax-type', $settings['wawadd_parallax_type'] );
			}
		}
	}

	function custom_button_control( $button, $args ) {
		$button->add_control( 'animation_btn_enable',
			[
				'label'        => __( 'Animation Button', 'tlp-food-menu' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'enable',
				'options'      => [
					'enable'  => __( 'Enable', 'tlp-food-menu' ),
					'disable' => __( 'Disable', 'tlp-food-menu' ),
				],
				'prefix_class' => 'elementor-button-animation-',
			]
		);

		$button->add_control(
			'button_animation_color',
			[
				'label'     => __( 'Hover Animation Color', 'tlp-food-menu' ),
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
				'label'        => __( 'Counter Style', 'tlp-food-menu' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'default-style',
				'options'      => [
					'default-style' => __( 'Default', 'tlp-food-menu' ),
					'circle-style'  => __( 'Circle BG', 'tlp-food-menu' ),
				],
				'prefix_class' => 'elementor-counter-',
			]
		);

		$counter->add_control(
			'bg_width',
			[
				'label'      => __( 'BG Width', 'tlp-food-menu' ),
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
				'label'     => __( 'Background', 'tlp-food-menu' ),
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
				'label'     => __( 'Alignment', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start;text-align:left;' => [
						'title' => __( 'Left', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center;text-align:center;'   => [
						'title' => __( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end;text-align:right;'  => [
						'title' => __( 'Right', 'tlp-food-menu' ),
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