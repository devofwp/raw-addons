<?php
/**
 * PostGlobalSettings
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

trait PostGlobalSettings {

	protected function global_settings() {
		$this->start_controls_section(
			'post_global_section_heading',
			[
				'label'   => __( 'Global Settings', 'raw-addons' ),
				'tab'     => Controls_Manager::TAB_STYLE,
				'classes' => 'section-main-heading',
			]
		);
		$this->end_controls_section();

		$this->section_title();
		$this->meta_ordering();
		$this->ajax_filter();
		$this->load_more();
		$this->post_card_settings();
	}

	/**
	 * Section Title
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function section_title() {
		$this->start_controls_section(
			'section_title_settings',
			[
				'label'     => __( 'Section Title', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'section_title_visibility' => 'yes',
				],
			]
		);

		$this->add_control(
			'section_title',
			[
				'label'   => __( 'Enter Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Latest Post', 'raw-addons' ),
			]
		);

		$this->add_control(
			'section_title_tag',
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

		$this->add_control(
			'section_title_link',
			[
				'label'         => __( 'Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'raw-addons' ),
				'show_external' => true,
				'dynamic'       => [
					'active' => true,
				],
				'default'       => [
					'url'         => '',
					'is_external' => true,
					'nofollow'    => true,
				],
			]
		);

		$this->end_controls_section();
	}

	protected function meta_ordering() {
		$this->start_controls_section(
			'meta_ordering_settings',
			[
				'label'      => __( 'Meta Ordering', 'raw-addons' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'conditions' => [
					'relation' => 'or',
					'terms'    => [
						[
							'name'     => 'separate_meta_visibility',
							'operator' => '==',
							'value'    => 'on',
						],
						[
							'name'     => 'meta_visibility',
							'operator' => '==',
							'value'    => 'on',
						],
					],
				],
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'meta_ordering_hidden',
			[
				'type' => Controls_Manager::HIDDEN,
			]
		);

		$this->add_control(
			'meta_ordering',
			[
				'label'       => esc_html__( 'Meta Ordering (Drag and Drop)', 'the-post-grid' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'meta_title' => esc_html__( 'Author', 'the-post-grid' ),
						'meta_name'  => 'author',
					],
					[
						'meta_title' => esc_html__( 'Date', 'the-post-grid' ),
						'meta_name'  => 'date',
					],
					[
						'meta_title' => esc_html__( 'Taxonomy', 'the-post-grid' ),
						'meta_name'  => 'taxonomy',
					],
					[
						'meta_title' => esc_html__( 'Comment Count', 'the-post-grid' ),
						'meta_name'  => 'comment',
					],
					[
						'meta_title' => esc_html__( 'View', 'the-post-grid' ),
						'meta_name'  => 'view',
					],
					[
						'meta_title' => esc_html__( 'Reading Time', 'the-post-grid' ),
						'meta_name'  => 'reading',
					],
				],
				'classes'     => 'rawaddon-order-repeater',
				'title_field' => '{{{ meta_title }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Ajax Filter
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function ajax_filter() {
		// Thumbnail style
		// ========================================================
		$this->start_controls_section(
			'ajax_filter_settings',
			[
				'label'     => __( 'Ajax Filter', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'ajax_filter' => 'yes',
				],
			]
		);

		$this->add_control(
			'filter_style',
			[
				'label'        => __( 'Filter Style', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'filter-default'    => __( 'Default Text', 'raw-addons' ),
					'filter-border'     => __( 'Border Style', 'raw-addons' ),
					'filter-background' => __( 'Backgrounded Style', 'raw-addons' ),
				],
				'default'      => 'default',
				'prefix_class' => 'rawadd-',
			]
		);

		$this->add_control(
			'filter_source',
			[
				'label'   => __( 'Taxonomy Source', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'category' => __( 'Categories', 'raw-addons' ),
					'post_tag' => __( 'Post Tags', 'raw-addons' ),
				],
				'default' => 'category',
			]
		);

		$this->add_responsive_control(
			'filter_v_align',
			[
				'label'     => __( 'Vertical Align', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'row'                            => [
						'title' => esc_html__( 'Start', 'elementor' ),
						'icon'  => 'eicon-align-start-h',
					],
					'column;justify-content:center;' => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-align-center-h',
					],
					'row-reverse'                    => [
						'title' => esc_html__( 'End', 'elementor' ),
						'icon'  => 'eicon-align-end-h',
					],
				],
				'toggle'    => true,
				'condition' => [
					'section_title_visibility' => 'yes',
				],
				'selectors' => [
					'{{WRAPPER}} .ajax-filter-wrapper' => 'flex-direction: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'filter_alignment',
			[
				'label'     => __( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'condition' => [
					'section_title_visibility!' => 'yes',
				],
				'selectors' => [
					'{{WRAPPER}} .ajax-filter-wrapper' => 'text-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'total_item',
			[
				'label'   => __( 'Total Items', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => '6',
			]
		);

		$this->add_control(
			'show_post_count',
			[
				'label'        => __( 'Show Post Count', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'raw-addons' ),
				'label_off'    => __( 'Hide', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'filter_nav_icon',
			[
				'label'            => __( 'Nav Icon', 'raw-addons' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				],
				'recommended'      => [
					'fa-solid'   => [
						'chevron-right',
						'angle-right',
						'angle-double-right',
						'caret-right',
						'arrow-right',
						'caret-square-right',
						'long-arrow-alt-right',
					],
					'fa-regular' => [
						'caret-square-right',
						'arrow-right',
					],
				],
				'skin'             => 'inline',
				'label_block'      => false,
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Ajax Filter
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function load_more() {
		// Thumbnail style
		// ========================================================
		$this->start_controls_section(
			'load_more_settings',
			[
				'label'     => __( 'Load More', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'load_more' => 'yes',
				],
			]
		);

		$this->add_control(
			'load_btn_style',
			[
				'label'   => esc_html__( 'Button Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'load-more' => esc_html__( 'Load More Button', 'raw-addons' ),
					'next-prev' => esc_html__( 'Next Prev Button', 'raw-addons' ),
					'link'      => esc_html__( 'External Link', 'raw-addons' ),
				],
				'default' => 'load-more',
			]
		);

		$this->add_control(
			'btn_next_label',
			[
				'label'     => esc_html__( 'Next Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Next',
				'condition' => [
					'load_btn_style' => 'next-prev',
				],
			]
		);

		$this->add_control(
			'btn_prev_label',
			[
				'label'     => esc_html__( 'Prev Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Prev',
				'condition' => [
					'load_btn_style' => 'next-prev',
				],
			]
		);

		$this->add_control(
			'btn_loadmore_label',
			[
				'label'     => esc_html__( 'Load More Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Load More',
				'condition' => [
					'load_btn_style' => [ 'load-more', 'link' ],
				],
			]
		);

		$this->add_control(
			'readmore_link',
			[
				'label'         => __( 'Button Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'raw-addons' ),
				'show_external' => true,
				'dynamic'       => [
					'active' => true,
				],
				'default'       => [
					'url'         => '',
					'is_external' => true,
					'nofollow'    => true,
				],
			]
		);

		$this->add_control(
			'btn_loadmore_style',
			[
				'label'     => esc_html__( 'Load More Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'load_btn_typography',
				'selector' => '{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon',
			]
		);

		$this->add_responsive_control(
			'load_btn_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);
		$this->add_responsive_control(
			'load_btn_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		// Start Icon Style Tab.
		$this->start_controls_tabs(
			'load_post_style_tabs'
		);

		// Normal Style.
		$this->start_controls_tab(
			'load_post_style_normal_tab',
			[
				'label' => __( 'Normal', 'rawadd-core' ),
			]
		);

		$this->add_control(
			'load_btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_btn_border',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'load_post_style_hover_tab',
			[
				'label' => __( 'Hover', 'rawadd-core' ),
			]
		);

		$this->add_control(
			'load_btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color:hover', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background:hover', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();
		// End Icon Style Tab.

		$this->end_controls_section();
	}

	/**
	 * Post Card Styles
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function post_card_settings() {
		$this->start_controls_section(
			'post_card_style',
			[
				'label' => __( 'Post Card Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'card_bg',
				'selector'       => '{{WRAPPER}} .article-inner-wrapper',
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Card Background', 'the-post-grid' ),
					],
					'color'      => [
						'label' => 'Background Color',
					],
					'color_b'    => [
						'label' => 'Background Color 2',
					],
				],
			]
		);

		$this->add_control(
			'flex_item_bg',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Flex Item Background', 'rawadd-core' ),
				'description' => esc_html__( 'If the top flex-item has a background, you can modify its color for emphasis.', 'rawadd-core' ),
				'selectors'   => [
					'{{WRAPPER}} .article-inner-wrapper' => '--flex-item-bg: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'flex_item_border',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Flex Item Border', 'rawadd-core' ),
				'description' => esc_html__( 'If the top flex-item has a border, you can modify its border color.', 'rawadd-core' ),
				'selectors'   => [
					'{{WRAPPER}} .article-inner-wrapper' => '--flex-item-border: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .article-inner-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'label'    => __( 'Box Shadow', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$this->add_control(
			'main_box_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .article-inner-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

}