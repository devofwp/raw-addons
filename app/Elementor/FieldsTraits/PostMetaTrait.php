<?php
/**
 * PostMetaTrait
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

/**
 * PostMetaTrait trait
 */
trait PostMetaTrait {

	/**
	 * Meta Settings
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function meta_settings() {
		$this->start_controls_section(
			'meta_info_style',
			[
				'label'     => __( 'Meta Settings', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'meta_visibility' => 'on',
				],
			]
		);

		$this->add_control(
			'general_meta',
			[
				'label'       => __( 'General Meta', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::post_general_meta(),
				'label_block' => true,
				'default'     => [ 'author', 'date', 'category' ],
				'description' => __( 'Select general post meta.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'taxonomy_meta',
			[
				'label'       => __( 'Taxonomy Meta', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::post_tax_meta(),
				'label_block' => true,
				'default'     => [ 'category' ],
				'description' => __( 'Please select relevant taxonomies corresponding to your chosen post type.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'author_avatar',
			[
				'label'       => esc_html__( 'Author Avatar', 'raw-addons' ),
				'description' => esc_html__( 'Shows the author’s profile picture next to their name.', 'raw-addons' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => false,
			]
		);
		$this->add_control(
			'author_prefix',
			[
				'label'       => esc_html__( 'Author Prefix', 'raw-addons' ),
				'description' => esc_html__( 'Text shown before the author name, such as By.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'post_meta_typography',
				'selector' => '{{WRAPPER}} .blog-box .post-content .post-meta a',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'meta_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$this->start_controls_tabs(
			'post_meta_style_tabs'
		);

		$this->start_controls_tab(
			'post_meta_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'meta_color',
			[
				'label'     => __( 'Meta Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-meta' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'author_color',
			[
				'label'     => __( 'Author Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-meta .author a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'post_meta_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'link_hover_color',
			[
				'label'     => __( 'Meta Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-meta a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Separate Meta
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function separate_meta_settings() {
		$this->start_controls_section(
			'separate_meta_style',
			[
				'label'     => __( 'Separate Meta', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'separate_meta_visibility' => 'on',
				],
			]
		);

		$this->add_control(
			'separate_general_meta',
			[
				'label'       => __( 'General Meta', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::post_general_meta(),
				'label_block' => true,
				// Category only: the regular meta below the title already
				// defaults to author/date/category, so the same default here
				// printed date and category twice on every card.
				'default'     => [ 'category' ],
				'description' => __( 'Select general post meta.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'separate_tax_meta',
			[
				'label'       => __( 'Taxonomy Meta', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::post_tax_meta(),
				'label_block' => true,
				'default'     => [ 'category' ],
				'description' => __( 'Please select relevant taxonomies corresponding to your chosen post type.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'separate_meta_position',
			[
				'label'       => __( 'Separate Meta Position', 'raw-addons' ),
				'description' => esc_html__( 'Places the separate meta above the title or over the thumbnail.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'above-title' => __( 'Above Title', 'raw-addons' ),
					'in-thumb'    => __( 'In Thumbnail', 'raw-addons' ),
				],
				'default'     => 'above-title',
			]
		);

		$this->add_responsive_control(
			'thumb_meta_position',
			[
				'label'        => __( 'Vertical Align', 'raw-addons' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
					'top'    => [
						'title' => __( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-justify-start-v',
					],
					'center' => [
						'title' => __( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-justify-center-v',
					],
					'bottom' => [
						'title' => __( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-justify-end-v',
					],
				],
				'condition'    => [
					'separate_meta_position' => 'in-thumb',
				],
				'default'      => 'top',
				'prefix_class' => 'thumb-meta-',
				'render_type'  => 'template',
			]
		);

		$this->add_responsive_control(
			'separate_meta_alignment',
			[
				'label'     => __( 'Horizontal Align', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-justify-start-h',
					],
					'center' => [
						'title' => __( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-justify-center-h',
					],
					'right'  => [
						'title' => __( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-justify-end-h',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'different_cat_color',
			[
				'label'       => esc_html__( 'Apply taxonomy meta color', 'raw-addons' ),
				'description' => esc_html__( 'Gives each term badge the colour set on that term.', 'raw-addons' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => 'yes',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'separate_cat_typography',
				'selector' => '{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner',
			]
		);

		$this->add_control(
			'above_cat_margin',
			[
				'label'      => __( 'Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'default'    => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'above_cat_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'above_cat_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'separate_meta_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner:not(.category), {{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner.category a',
			]
		);

		$this->start_controls_tabs(
			'separate_cat_style_tabs'
		);

		$this->start_controls_tab(
			'separate_cat_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'separate_cat_color',
			[
				'label'     => __( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner'   => 'color: {{VALUE}}',
					'{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'separate_cat_bg',
			[
				'label'     => __( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .separate-meta .category-links a, {{WRAPPER}} .separate-meta .meta-inner:not(.category)' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'separate_cat_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'separate_cat_color_h',
			[
				'label'     => __( 'Link Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner:hover a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'separate_cat_bg_h',
			[
				'label'     => __( 'Background:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

}