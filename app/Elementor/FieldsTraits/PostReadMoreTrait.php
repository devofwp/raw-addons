<?php
/**
 * PostReadMoreTrait
 */

namespace RawAddons\Elementor\FieldsTraits;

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
				'label'     => __( 'Read More Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'readmore_visibility' => 'on',
				],
			]
		);

		$this->add_control(
			'readmore_btn_style',
			[
				'label'        => esc_html__( 'Style', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'btn-default' => esc_html__( 'Default', 'raw-addons' ),
					'btn-primary' => esc_html__( 'Primary', 'raw-addons' ),
					'btn-text'    => esc_html__( 'Text Button', 'raw-addons' ),
				],
				'default'      => 'btn-default',
				'prefix_class' => 'more-',
			]
		);

		$this->add_control(
			'readmore_text',
			[
				'label'       => __( 'Button Text', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to show only the icon.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Read More', 'raw-addons' ),
				'placeholder' => __( 'Type your title here', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'readmore_typography',
				'selector' => '{{WRAPPER}} .raw-addons-post-card .entry-footer .post-read-more',
			]
		);

		$this->add_control(
			'readmore_spacing',
			[
				'label'              => __( 'Button Spacing', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-post-card .entry-footer' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'readmore_padding',
			[
				'label'      => __( 'Button Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .post-read-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'btn_border_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .post-read-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'show_btn_icon',
			[
				'label'        => __( 'Show Button Icon', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'raw-addons' ),
				'label_off'    => __( 'Hide', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'btn_icon',
			[
				'label'       => esc_html__( 'Button Icon', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to use the default arrow icon. Needs Show Button Icon on.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
			]
		);

		// Button style Tabs.
		$this->start_controls_tabs(
			'readmore_style_tabs'
		);

		$this->start_controls_tab(
			'readmore_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'readmore_color',
			[
				'label'     => __( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .post-read-more' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label'     => __( 'Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .post-read-more :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'readmore_bg',
			[
				'label'     => __( 'Background Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .post-read-more' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'readmore_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'readmore_color_hover',
			[
				'label'     => __( 'Text Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .post-read-more:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'icon_color_hover',
			[
				'label'     => __( 'Icon Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .post-read-more:hover :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'readmore_bg_hover',
			[
				'label'     => __( 'Background Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .post-read-more:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();
		$this->end_controls_section();
	}

}