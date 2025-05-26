<?php
/**
 * PostTitleTrait
 */

namespace RawAddons\Elementor\FieldsTraits;

// Do not allow directly accessing this file.
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait PostTitleTrait {
	/**
	 * Title Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function title_settings( $object ) {
		// Title Settings
		// =====================================================================
		$object->start_controls_section(
			'title_style',
			[
				'label' => __( 'Title Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$object->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1' => esc_html__( 'H1', 'raw-addons' ),
					'h2' => esc_html__( 'H2', 'raw-addons' ),
					'h3' => esc_html__( 'H3', 'raw-addons' ),
					'h4' => esc_html__( 'H4', 'raw-addons' ),
					'h5' => esc_html__( 'H5', 'raw-addons' ),
					'h6' => esc_html__( 'H6', 'raw-addons' ),
				],
			]
		);
		$object->add_control(
			'title_line_number',
			[
				'label'        => esc_html__( 'Title line number', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'full',
				'options'      => [
					'full'       => esc_html__( '-Select-', 'raw-addons' ),
					'one-line'   => esc_html__( 'One line', 'raw-addons' ),
					'tow-line'   => esc_html__( 'Tow line', 'raw-addons' ),
					'three-line' => esc_html__( 'Three line', 'raw-addons' ),
				],
				'prefix_class' => 'title-',
				'render_type'  => 'content',
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .raw-addons-post-card .entry-title',
			]
		);

		$object->add_control(
			'title_spacing',
			[
				'label'              => __( 'Title Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .raw-addons-post-card .entry-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '14',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$object->start_controls_tabs(
			'title_style_tabs'
		);

		$object->start_controls_tab(
			'title_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$object->add_control(
			'title_color',
			[
				'label'     => __( 'Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-title a' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'title_bg_color',
			[
				'label'     => __( 'Title Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-title a' => 'background-color: {{VALUE}};padding-left: 8px;padding-right:8px;display:inline!important ;box-decoration-break: clone;',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'title_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$object->add_control(
			'title_hover_color',
			[
				'label'     => __( 'Title Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-title a:hover' => 'color: {{VALUE}} !important',
				],
			]
		);

		$object->add_control(
			'title_bg_color_hover',
			[
				'label'     => __( 'Title Background:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-title a:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();

		$object->end_controls_section();
	}
}