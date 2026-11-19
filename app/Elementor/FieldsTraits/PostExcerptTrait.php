<?php
/**
 * PostExcerptTrait
 */

namespace RawAddons\Elementor\FieldsTraits;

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
				'label'     => __( 'Excerpt Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'excerpt_visibility' => 'on',
				],
			]
		);

		$this->add_control(
			'content_limit',
			[
				'label'       => __( 'Excerpt Limit', 'raw-addons' ),
				'description' => esc_html__( 'Number of words to show from each post.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '15',
			]
		);

		$this->add_control(
			'excerpt_line',
			[
				'label'        => __( 'Excerpt Line Limit', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'full'       => __( '-Select-', 'raw-addons' ),
					'one-line'   => esc_html__( 'One line', 'raw-addons' ),
					'tow-line'   => esc_html__( 'Two lines', 'raw-addons' ),
					'three-line' => esc_html__( 'Three line', 'raw-addons' ),
				],
				'description'  => __( 'Select how many lines of excerpt text to display.', 'raw-addons' ),
				'default'      => 'full',
				'prefix_class' => 'excerpt-',
			]
		);
		$this->add_control(
			'excerpt_type',
			[
				'label'       => __( 'Excerpt Type', 'raw-addons' ),
				'description' => esc_html__( 'Allow html keeps the chosen HTML tags from the post content.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'plain' => esc_html__( 'Plain Text', 'raw-addons' ),
					'html'  => esc_html__( 'Allow html', 'raw-addons' ),
				],
				'default'     => 'plain',
			]
		);

		$this->add_control(
			'allow_excerpt_html',
			[
				'label'       => __( 'Allow HTML', 'raw-addons' ),
				'description' => esc_html__( 'HTML tags kept in the excerpt. Leave empty to keep links and bold text.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => [
					'strong' => __( '<strong>', 'raw-addons' ),
					'a'      => __( '<a>', 'raw-addons' ),
					'p'      => __( '<p>', 'raw-addons' ),
					'br'     => __( '<br>', 'raw-addons' ),
				],
				'condition'   => [
					'excerpt_type' => 'html',
				],
			]
		);

		$this->add_control(
			'excerpt_more',
			[
				'label'       => __( 'Excerpt Ending Text', 'raw-addons' ),
				'description' => esc_html__( 'Added to the end of the excerpt when it is cut short.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '...',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typography',
				'selector' => '{{WRAPPER}} .article-inner-wrapper .post-content',
			]
		);

		$this->add_control(
			'content_spacing',
			[
				'label'              => __( 'Excerpt Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .article-inner-wrapper .post-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'label'     => __( 'Content Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .article-inner-wrapper .post-content' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

}