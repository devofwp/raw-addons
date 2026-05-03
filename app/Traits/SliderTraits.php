<?php
/**
 * SliderTraits
 */

namespace TLPFoodMenu\Traits;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;

trait SliderTraits {


	/**
	 * Slider Settings
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function slider_settings() {

		$this->start_controls_section(
			'slider_settings',
			[
				'label' => __( 'Slider Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'fade',
			[
				'label'        => esc_html__( 'Fade?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => false,
				'return_value' => 'yes',
				'description'  => esc_html__( 'This option works only for the single column.', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'dots',
			[
				'label'        => esc_html__( 'Dots?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'prefix_class' => 'slick-dots-',
			]
		);

		$this->add_control(
			'arrows',
			[
				'label'        => esc_html__( 'Arrows?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'prefix_class' => 'slick-arrow-',
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Autoplay?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'adaptiveHeight',
			[
				'label'        => esc_html__( 'AdaptiveHeight?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'infinite',
			[
				'label'        => esc_html__( 'Infinite?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);
		$this->add_control(
			'draggable',
			[
				'label'        => esc_html__( 'Draggable?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);


		$this->add_control(
			'speed',
			[
				'label'   => __( 'speed', 'tlp-food-menu' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 300,
			]
		);

		$this->add_control(
			'autoplaySpeed',
			[
				'label'     => __( 'autoplaySpeed', 'tlp-food-menu' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 3000,
				'condition' => [
					'autoplay' => 'yes',
				]
			]
		);

		$this->add_control(
			'slider_style',
			[
				'label'   => __( 'Slider Style', 'tlp-food-menu' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'main-heading',
			]
		);


		$this->add_control(
			'arrow_style',
			[
				'label'     => __( 'Arrow Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'condition' => [
					'arrows' => 'yes'
				]
			]
		);

		$this->add_control(
			'arrow_position',
			[
				'label'        => esc_html__( 'Arrow Position', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'default'    => esc_html__( 'Center Inside', 'tlp-food-menu' ),
					'outside'    => esc_html__( 'Center Outside', 'tlp-food-menu' ),
					'top-left'   => esc_html__( 'Top Left', 'tlp-food-menu' ),
					'top-center' => esc_html__( 'Top Center', 'tlp-food-menu' ),
					'top-right'  => esc_html__( 'Top Right', 'tlp-food-menu' ),
				],
				'prefix_class' => 'arrow-',
				'render_type'  => 'template',
				'default'      => 'default',
				'condition'    => [
					'arrows' => 'yes'
				]
			]
		);

		$this->add_control(
			'arrow_show_on_hover',
			[
				'label'        => esc_html__( 'Arrow Show On', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'show-on-hover' => esc_html__( 'Show on Hover', 'tlp-food-menu' ),
					'show-always'   => esc_html__( 'Always Show', 'tlp-food-menu' ),
				],
				'prefix_class' => 'arrow-',
				'render_type'  => 'template',
				'default'      => 'show-always',
				'condition'    => [
					'arrows'         => 'yes',
					'arrow_position' => [ 'default', 'outside' ]
				]
			]
		);

		$this->add_responsive_control(
			'arrow_size',
			[
				'label'      => __( 'Arrow Size', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 30,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .navigation .slick-arrow'         => 'width: {{SIZE}}px;height: {{SIZE}}px;',
					'{{WRAPPER}} .navigation .slick-arrow::before' => 'transform: scale(calc(({{SIZE}} * 0.8) / 50));',
				],
				'condition'  => [
					'arrows' => 'yes'
				]
			]
		);


		$this->add_responsive_control(
			'arrow_radius',
			[
				'label'      => __( 'Border Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .navigation .slick-arrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'condition'  => [
					'arrows' => 'yes'
				]
			]
		);
		$this->start_controls_tabs(
			'arrow_tabs', [
				'condition' => [
					'arrows' => 'yes'
				]
			]
		);

		$this->start_controls_tab(
			'arrow_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'arrow_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .navigation .slick-arrow:before' => 'background: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'arrow_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Background', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .navigation .slick-arrow' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'arrow_box_shadow',
				'selector' => '{{WRAPPER}} .navigation .slick-arrow',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'arrow_border',
				'label'    => __( 'Icon Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .navigation .slick-arrow',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'arrow_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'arrow_color_h',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Color:hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .navigation .slick-arrow:hover:before' => 'background: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'arrow_bg_h',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Background:hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .navigation .slick-arrow:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'arrow_box_shadow_hover',
				'selector' => '{{WRAPPER}} .navigation .slick-arrow:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'arrow_border_hover',
				'label'    => __( 'Icon Border:hover', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .navigation .slick-arrow',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'dots_style',
			[
				'label'     => __( 'Dots Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'dots' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'dots_size',
			[
				'label'      => __( 'Dots Size', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 5,
						'max' => 40,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .slick-dots:not(.post-thumbnail .slick-dots) button' => 'width: {{SIZE}}px;height: {{SIZE}}px;',
				],
				'condition'  => [
					'dots' => 'yes'
				]
			]
		);


		$this->add_responsive_control(
			'dots_radius',
			[
				'label'      => __( 'Border Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .slick-dots:not(.post-thumbnail .slick-dots) button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'condition'  => [
					'dots' => 'yes'
				]
			]
		);

		$this->add_control(
			'dots_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Dots Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .slick-dots:not(.post-thumbnail .slick-dots) button' => 'background-color: {{VALUE}};opacity:1;',
				],
				'condition' => [
					'dots' => 'yes'
				]
			]
		);

		$this->add_control(
			'dots_bg_active',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Dots Active', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .slick-dots:not(.post-thumbnail .slick-dots) button:hover, {{WRAPPER}} .slick-dots:not(.post-thumbnail .slick-dots) .slick-active button' => 'background-color: {{VALUE}};opacity:1;',
				],
				'condition' => [
					'dots' => 'yes'
				]
			]
		);


		$this->end_controls_section();
	}

}