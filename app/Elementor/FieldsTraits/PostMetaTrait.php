<?php
/**
 * PostMetaTrait
 */

namespace TLPFoodMenu\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use TLPFoodMenu\Helper\Fns;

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
				'label'     => __( 'Meta Settings', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'meta_visibility' => 'on',
				],
			]
		);

		$this->add_control(
			'general_meta',
			[
				'label'       => __( 'General Meta', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::post_general_meta(),
				'label_block' => true,
				'default'     => [ 'author', 'date', 'category' ],
				'description' => __( 'Select general post meta.', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'taxonomy_meta',
			[
				'label'       => __( 'Taxonomy Meta', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::post_tax_meta(),
				'label_block' => true,
				'default'     => [ 'category' ],
				'description' => __( 'Please select relevant taxonomies corresponding to your chosen post type.', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'author_avatar',
			[
				'label'   => esc_html__( 'Author Avatar', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => false,
			]
		);
		$this->add_control(
			'author_prefix',
			[
				'label' => esc_html__( 'Author Prefix', 'tlp-food-menu' ),
				'type'  => Controls_Manager::TEXT,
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
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$this->start_controls_tabs(
			'post_meta_style_tabs'
		);

		$this->start_controls_tab(
			'post_meta_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'meta_color',
			[
				'label'     => __( 'Meta Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .food_menu-post-meta' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'author_color',
			[
				'label'     => __( 'Author Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .food_menu-post-meta .author a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'post_meta_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'link_hover_color',
			[
				'label'     => __( 'Meta Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .food_menu-post-meta a:hover' => 'color: {{VALUE}}',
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
				'label'     => __( 'Separate Meta', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'separate_meta_visibility' => 'on',
				],
			]
		);

		$this->add_control(
			'separate_general_meta',
			[
				'label'       => __( 'General Meta', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::post_general_meta(),
				'label_block' => true,
				'default'     => [ 'author', 'date', 'category' ],
				'description' => __( 'Select general post meta.', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'separate_tax_meta',
			[
				'label'       => __( 'Taxonomy Meta', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::post_tax_meta(),
				'label_block' => true,
				'default'     => [ 'category' ],
				'description' => __( 'Please select relevant taxonomies corresponding to your chosen post type.', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'separate_meta_position',
			[
				'label'   => __( 'Separate Meta Position', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'above-title' => __( 'Above Title', 'tlp-food-menu' ),
					'in-thumb'    => __( 'In Thumbnail', 'tlp-food-menu' ),
				],
				'default' => 'above-title',
			]
		);

		$this->add_responsive_control(
			'thumb_meta_position',
			[
				'label'        => __( 'Vertical Align', 'tlp-food-menu' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
					'top'    => [
						'title' => __( 'Left', 'tlp-food-menu' ),
						'icon'  => 'eicon-justify-start-v',
					],
					'center' => [
						'title' => __( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-justify-center-v',
					],
					'bottom' => [
						'title' => __( 'Right', 'tlp-food-menu' ),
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
				'label'     => __( 'Horizontal Align', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'tlp-food-menu' ),
						'icon'  => 'eicon-justify-start-h',
					],
					'center' => [
						'title' => __( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-justify-center-h',
					],
					'right'  => [
						'title' => __( 'Right', 'tlp-food-menu' ),
						'icon'  => 'eicon-justify-end-h',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .separate-meta' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'different_cat_color',
			[
				'label'   => esc_html__( 'Apply taxonomy meta color', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'separate_cat_typography',
				'selector' => '{{WRAPPER}} .tlp-food-menu-post-card .separate-meta .meta-inner',
			]
		);

		$this->add_control(
			'above_cat_margin',
			[
				'label'      => __( 'Margin', 'tlp-food-menu' ),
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
					'{{WRAPPER}} .tlp-food-menu-post-card .separate-meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'above_cat_radius',
			[
				'label'      => __( 'Border Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .tlp-food-menu-post-card .separate-meta .meta-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'above_cat_padding',
			[
				'label'      => __( 'Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .tlp-food-menu-post-card .separate-meta .meta-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'separate_meta_border',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .tlp-food-menu-post-card .separate-meta .meta-inner:not(.category), {{WRAPPER}} .tlp-food-menu-post-card .separate-meta .meta-inner.category a',
			]
		);

		$this->start_controls_tabs(
			'separate_cat_style_tabs'
		);

		$this->start_controls_tab(
			'separate_cat_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'separate_cat_color',
			[
				'label'     => __( 'Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .separate-meta .meta-inner'   => 'color: {{VALUE}}',
					'{{WRAPPER}} .tlp-food-menu-post-card .separate-meta .meta-inner a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'separate_cat_bg',
			[
				'label'     => __( 'Background', 'tlp-food-menu' ),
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
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'separate_cat_color_h',
			[
				'label'     => __( 'Link Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .separate-meta .meta-inner:hover a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'separate_cat_bg_h',
			[
				'label'     => __( 'Background:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .separate-meta .meta-inner:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

}