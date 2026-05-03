<?php
/**
 * PostReadMoreTrait
 */

namespace TLPFoodMenu\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

/**
 * PostReadMoreTrait trait
 */
trait PostReadMoreTrait {

	/**
	 * Read More Settings
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function readmore_settings() {

		$this->start_controls_section(
			'readmore_style',
			[
				'label'     => __( 'Read More Style', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'readmore_visibility' => 'on',
				],
			]
		);

		$this->add_control(
			'readmore_btn_style',
			[
				'label'        => esc_html__( 'Style', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'btn-default' => esc_html__( 'Default', 'tlp-food-menu' ),
					'btn-primary' => esc_html__( 'Primary', 'tlp-food-menu' ),
					'btn-text'    => esc_html__( 'Text Button', 'tlp-food-menu' ),
				],
				'default'      => 'btn-default',
				'prefix_class' => 'more-',
			]
		);

		$this->add_control(
			'readmore_text',
			[
				'label'       => __( 'Button Text', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Read More', 'tlp-food-menu' ),
				'placeholder' => __( 'Type your title here', 'tlp-food-menu' ),
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'readmore_typography',
				'selector' => '{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn',
			]
		);

		$this->add_control(
			'readmore_spacing',
			[
				'label'              => __( 'Button Spacing', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'          => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'readmore_padding',
			[
				'label'      => __( 'Button Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'btn_border_radius',
			[
				'label'      => __( 'Border Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'show_btn_icon',
			[
				'label'        => __( 'Show Button Icon', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'tlp-food-menu' ),
				'label_off'    => __( 'Hide', 'tlp-food-menu' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'btn_icon',
			[
				'label' => esc_html__( 'Button Icon', 'tlp-food-menu' ),
				'type'  => \Elementor\Controls_Manager::ICONS,
			]
		);

		// Button style Tabs.
		$this->start_controls_tabs(
			'readmore_style_tabs'
		);

		$this->start_controls_tab(
			'readmore_style_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'readmore_color',
			[
				'label'     => __( 'Text Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label'     => __( 'Icon Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'readmore_bg',
			[
				'label'     => __( 'Background Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'readmore_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'readmore_color_hover',
			[
				'label'     => __( 'Text Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'icon_color_hover',
			[
				'label'     => __( 'Icon Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn:hover :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'readmore_bg_hover',
			[
				'label'     => __( 'Background Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();
		$this->end_controls_section();
	}

}