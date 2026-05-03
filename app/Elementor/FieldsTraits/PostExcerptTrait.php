<?php
/**
 * PostExcerptTrait
 */

namespace TLPFoodMenu\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

/**
 * PostExcerptTrait trait
 */
trait PostExcerptTrait {

	/**
	 * Excerpt Settings controls
	 *
	 * @return void
	 */
	protected function excerpt_settings() {

		$this->start_controls_section(
			'content_style',
			[
				'label'     => __( 'Excerpt Style', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'excerpt_visibility' => 'on',
				],
			]
		);

		$this->add_control(
			'content_limit',
			[
				'label'   => __( 'Excerpt Limit', 'tlp-food-menu' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '15',
			]
		);

		$this->add_control(
			'excerpt_line',
			[
				'label'        => __( 'Excerpt Line Limit', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'full'       => __( '-Select-', 'tlp-food-menu' ),
					'one-line'   => esc_html__( 'One line', 'tlp-food-menu' ),
					'tow-line'   => esc_html__( 'Tow line', 'tlp-food-menu' ),
					'three-line' => esc_html__( 'Three line', 'tlp-food-menu' ),
				],
				'description'  => __( 'Select how many lines of excerpt text to display.', 'tlp-food-menu' ),
				'default'      => 'full',
				'prefix_class' => 'excerpt-',
			]
		);
		$this->add_control(
			'excerpt_type',
			[
				'label'   => __( 'Excerpt Type', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'plain' => esc_html__( 'Plain Text', 'tlp-food-menu' ),
					'html'  => esc_html__( 'Allow html', 'tlp-food-menu' ),
				],
				'default' => 'plain',
			]
		);

		$this->add_control(
			'allow_excerpt_html',
			[
				'label'     => __( 'Allow HTML', 'tlp-food-menu' ),
				'type'      => Controls_Manager::SELECT2,
				'multiple'  => true,
				'options'   => [
					'strong' => __( '<strong>', 'tlp-food-menu' ),
					'a'      => __( '<a>', 'tlp-food-menu' ),
					'p'      => __( '<p>', 'tlp-food-menu' ),
					'br'     => __( '<br>', 'tlp-food-menu' ),
				],
				'condition' => [
					'excerpt_type' => 'html',
				],
			]
		);

		$this->add_control(
			'excerpt_more',
			[
				'label'   => __( 'Excerpt Ending Text', 'tlp-food-menu' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '...',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typography',
				'selector' => '{{WRAPPER}} .article-inner-wrapper .entry-content',
			]
		);

		$this->add_control(
			'content_spacing',
			[
				'label'              => __( 'Excerpt Spacing', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .article-inner-wrapper .entry-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$this->add_control(
			'content_color',
			[
				'label'     => __( 'Content Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .article-inner-wrapper .entry-content' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

}