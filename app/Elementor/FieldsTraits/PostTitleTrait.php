<?php
/**
 * PostTitleTrait
 */

namespace TLPFoodMenu\Elementor\FieldsTraits;

// Do not allow directly accessing this file.
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

/**
 * PostTitleTrait trait
 */
trait PostTitleTrait {

	/**
	 * Title Settings
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function title_settings() {
		$this->start_controls_section(
			'title_style',
			[
				'label' => __( 'Title Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1' => esc_html__( 'H1', 'tlp-food-menu' ),
					'h2' => esc_html__( 'H2', 'tlp-food-menu' ),
					'h3' => esc_html__( 'H3', 'tlp-food-menu' ),
					'h4' => esc_html__( 'H4', 'tlp-food-menu' ),
					'h5' => esc_html__( 'H5', 'tlp-food-menu' ),
					'h6' => esc_html__( 'H6', 'tlp-food-menu' ),
				],
			]
		);
		$this->add_control(
			'title_line_number',
			[
				'label'        => esc_html__( 'Title line number', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'full',
				'options'      => [
					'full'       => esc_html__( '-Select-', 'tlp-food-menu' ),
					'one-line'   => esc_html__( 'One line', 'tlp-food-menu' ),
					'tow-line'   => esc_html__( 'Tow line', 'tlp-food-menu' ),
					'three-line' => esc_html__( 'Three line', 'tlp-food-menu' ),
				],
				'prefix_class' => 'title-',
				'render_type'  => 'content',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .tlp-food-menu-post-card .entry-title',
			]
		);

		$this->add_control(
			'title_spacing',
			[
				'label'              => __( 'Title Spacing', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

		$this->start_controls_tabs(
			'title_style_tabs'
		);

		$this->start_controls_tab(
			'title_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => __( 'Title Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-title a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'title_bg_color',
			[
				'label'     => __( 'Title Background', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-title a' => 'background-color: {{VALUE}};padding-left: 8px;padding-right:8px;display:inline!important ;box-decoration-break: clone;',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'title_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'label'     => __( 'Title Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-title a:hover' => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->add_control(
			'title_bg_color_hover',
			[
				'label'     => __( 'Title Background:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-title a:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

}