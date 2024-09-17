<?php
/**
 * SliderTraits
 */

namespace RawAddons\Traits;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

use Elementor\Controls_Manager;

trait SliderTraits {


	/**
	 * Slider Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function slider_settings( $object ) {

		$object->start_controls_section(
			'slider_settings',
			[
				'label' => __( 'Slider Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$object->add_control(
			'fade',
			[
				'label'        => esc_html__( 'Fade?', 'neuzin-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => false,
				'return_value' => 'yes',
			]
		);

		$object->add_control(
			'dots',
			[
				'label'        => esc_html__( 'Dots?', 'neuzin-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$object->add_control(
			'arrows',
			[
				'label'        => esc_html__( 'Arrows?', 'neuzin-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$object->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Autoplay?', 'neuzin-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$object->add_control(
			'adaptiveHeight',
			[
				'label'        => esc_html__( 'AdaptiveHeight?', 'neuzin-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$object->add_control(
			'infinite',
			[
				'label'        => esc_html__( 'Infinite?', 'neuzin-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);
		$object->add_control(
			'draggable',
			[
				'label'        => esc_html__( 'Draggable?', 'neuzin-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);


		$object->add_control(
			'speed',
			[
				'label'   => __( 'speed', 'neuzin-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 300,
			]
		);

		$object->add_control(
			'autoplaySpeed',
			[
				'label'   => __( 'autoplaySpeed', 'neuzin-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 3000,
			]
		);

		$object->add_control(
			'slider_style',
			[
				'label'     => __( 'Slider Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'main-heading',
			]
		);

		$this->add_responsive_control(
			'slider_height',
			[
				'label'      => __( 'Slider Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 2400,
					],
				],
				'condition'  => [
					'v_direction' => 'yes'
				],
				'selectors'  => [
					'{{WRAPPER}} .swiper-container.swiper-vertical' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);


		$object->add_control(
			'arrow_style',
			[
				'label'     => __( 'Arrow Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'navigation' => 'yes'
				]
			]
		);

		$this->add_control(
			'arrow_position',
			[
				'label'        => esc_html__( 'Arrow Position', 'neeon-core' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'default'   => esc_html__( 'Default', 'neeon-core' ),
					'outside'   => esc_html__( 'Outside', 'neeon-core' ),
					'top-left'  => esc_html__( 'Top Left', 'neeon-core' ),
					'top-right' => esc_html__( 'Top Right', 'neeon-core' ),
				],
				'prefix_class' => 'arrow-',
				'render_type'  => 'template',
				'default'      => 'default',
				'condition'    => [
					'navigation' => 'yes'
				]
			]
		);

		$this->add_control(
			'arrow_show_on_hover',
			[
				'label'        => esc_html__( 'Arrow Show On', 'neeon-core' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'show-on-hover' => esc_html__( 'Show on Hover', 'neeon-core' ),
					'show-always'   => esc_html__( 'Always Show', 'neeon-core' ),
				],
				'prefix_class' => 'arrow-',
				'render_type'  => 'template',
				'default'      => 'show-always',
				'condition'    => [
					'navigation' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'arrow_size',
			[
				'label'      => __( 'Arrow Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 30,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev'             => 'width: {{SIZE}}px;height: {{SIZE}}px;',
					'{{WRAPPER}} .swiper-button-next:after, {{WRAPPER}} .swiper-button-prev:after' => 'font-size: calc(({{SIZE}}px / 50) * 18);',
				],
				'condition'  => [
					'navigation' => 'yes'
				]
			]
		);


		$object->add_responsive_control(
			'arrow_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'condition'  => [
					'navigation' => 'yes'
				]
			]
		);
		$this->start_controls_tabs(
			'arrow_tabs', [
				'condition' => [
					'navigation' => 'yes'
				]
			]
		);

		$this->start_controls_tab(
			'arrow_normal_tab',
			[
				'label' => __( 'Normal', 'neuzin-core' ),
			]
		);

		$this->add_control(
			'arrow_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Color', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next:after, {{WRAPPER}} .swiper-button-prev:after' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'arrow_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Background', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'arrow_hover_tab',
			[
				'label' => __( 'Hover', 'neuzin-core' ),
			]
		);

		$this->add_control(
			'arrow_color_h',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Color:hover', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next:hover:after, {{WRAPPER}} .swiper-button-prev:hover:after' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'arrow_bg_h',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Background:hover', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next:hover, {{WRAPPER}} .swiper-button-prev:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$object->add_control(
			'dots_style',
			[
				'label'     => __( 'Dots Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'pagination' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'dots_size',
			[
				'label'      => __( 'Dots Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 5,
						'max' => 40,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}px;height: {{SIZE}}px;',
				],
				'condition'  => [
					'pagination' => 'yes'
				]
			]
		);


		$object->add_responsive_control(
			'dots_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'condition'  => [
					'pagination' => 'yes'
				]
			]
		);

		$this->add_control(
			'dots_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Dots Color', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}};opacity:1;',
				],
				'condition' => [
					'pagination' => 'yes'
				]
			]
		);

		$this->add_control(
			'dots_bg_active',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Dots Active', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet:hover, {{WRAPPER}} .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'background-color: {{VALUE}};opacity:1;',
				],
				'condition' => [
					'pagination' => 'yes'
				]
			]
		);


		$object->add_control(
			'scrollbar_style',
			[
				'label'     => __( 'Scrollbar Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'scrollbar' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'scrollbar_size',
			[
				'label'      => __( 'Scrollbar Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 5,
						'max' => 40,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .swiper-horizontal>.swiper-scrollbar, {{WRAPPER}} .swiper-scrollbar.swiper-scrollbar-horizontal' => 'height: {{SIZE}}px;',
				],
				'condition'  => [
					'scrollbar' => 'yes'
				]
			]
		);


		$object->add_responsive_control(
			'scrollbar_radius',
			[
				'label'      => __( 'Scrollbar Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} :is(.swiper-scrollbar, .swiper-scrollbar-drag)' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'condition'  => [
					'scrollbar' => 'yes'
				]
			]
		);

		$this->add_control(
			'scrollbar_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Scrollbar Color', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-scrollbar' => 'background-color: {{VALUE}};opacity:1;',
				],
				'condition' => [
					'pagination' => 'yes'
				]
			]
		);

		$this->add_control(
			'scroll_drag_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Scroll drag Color', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-scrollbar-drag' => 'background-color: {{VALUE}};opacity:1;',
				],
				'condition' => [
					'pagination' => 'yes'
				]
			]
		);


		$object->end_controls_section();
	}

}