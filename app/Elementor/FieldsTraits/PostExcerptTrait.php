<?php
/**
 * PostExcerptTrait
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

trait PostExcerptTrait {
	/**
	 * Excerpt Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function excerpt_settings( $object ) {
		// Content Settings
		// =====================================================================

		$object->start_controls_section(
			'content_style',
			[
				'label'     => __( 'Excerpt Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'excerpt_visibility' => 'on',
				],
			]
		);

		$object->add_control(
			'content_limit',
			[
				'label'   => __( 'Excerpt Limit', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '15',
			]
		);

		$object->add_control(
			'excerpt_line',
			[
				'label'        => __( 'Excerpt Line Limit', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'full'       => __( '-Select-', 'raw-addons' ),
					'one-line'   => esc_html__( 'One line', 'raw-addons' ),
					'tow-line'   => esc_html__( 'Tow line', 'raw-addons' ),
					'three-line' => esc_html__( 'Three line', 'raw-addons' ),
				],
				'description'  => __( 'Select how many lines of excerpt text to display.', 'raw-addons' ),
				'default'      => 'full',
				'prefix_class' => 'excerpt-',
			]
		);
		$object->add_control(
			'excerpt_type',
			[
				'label'   => __( 'Excerpt Type', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'plain' => esc_html__( 'Plain Text', 'raw-addons' ),
					'html'  => esc_html__( 'Allow html', 'raw-addons' ),
				],
				'default' => 'plain',
			]
		);

		$object->add_control(
			'allow_excerpt_html',
			[
				'label'     => __( 'Allow HTML', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT2,
				'multiple'  => true,
				'options'   => [
					'strong' => __( '<strong>', 'raw-addons' ),
					'a'      => __( '<a>', 'raw-addons' ),
					'p'      => __( '<p>', 'raw-addons' ),
					'br'     => __( '<br>', 'raw-addons' ),
				],
				'condition' => [
					'excerpt_type' => 'html',
				],
			]
		);

		$object->add_control(
			'excerpt_more',
			[
				'label'   => __( 'Excerpt Ending Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '...',
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typography',
				'selector' => '{{WRAPPER}} .article-inner-wrapper .entry-content',
			]
		);

		$object->add_control(
			'content_spacing',
			[
				'label'              => __( 'Excerpt Spacing', 'raw-addons' ),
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

		$object->add_control(
			'content_color',
			[
				'label'     => __( 'Content Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .article-inner-wrapper .entry-content' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_section();
	}
}