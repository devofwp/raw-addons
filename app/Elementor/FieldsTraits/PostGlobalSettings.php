<?php
/**
 * PostGlobalSettings
 */

namespace TLPFoodMenu\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

/**
 * PostGlobalSettings trait
 */
trait PostGlobalSettings {

	/**
	 * Global settings controls
	 *
	 * @return void
	 */
	protected function global_settings() {
		$this->start_controls_section(
			'post_global_section_heading',
			[
				'label'   => __( 'Global Settings', 'tlp-food-menu' ),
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
	 * @return void
	 */
	protected function section_title() {
		$this->start_controls_section(
			'section_title_settings',
			[
				'label'     => __( 'Section Title', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'section_title_visibility' => 'yes',
				],
			]
		);

		$this->add_control(
			'section_title',
			[
				'label'   => __( 'Enter Title', 'tlp-food-menu' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Latest Post', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'section_title_tag',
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
			'section_title_link',
			[
				'label'         => __( 'Link', 'tlp-food-menu' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'tlp-food-menu' ),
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

	/**
	 * Meta ordering controls
	 *
	 * @return void
	 */
	protected function meta_ordering() {
		$this->start_controls_section(
			'meta_ordering_settings',
			[
				'label'      => __( 'Meta Ordering', 'tlp-food-menu' ),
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
				'label'       => esc_html__( 'Meta Ordering (Drag and Drop)', 'tlp-food-menu' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'meta_title' => esc_html__( 'Author', 'tlp-food-menu' ),
						'meta_name'  => 'author',
					],
					[
						'meta_title' => esc_html__( 'Date', 'tlp-food-menu' ),
						'meta_name'  => 'date',
					],
					[
						'meta_title' => esc_html__( 'Taxonomy', 'tlp-food-menu' ),
						'meta_name'  => 'taxonomy',
					],
					[
						'meta_title' => esc_html__( 'Comment Count', 'tlp-food-menu' ),
						'meta_name'  => 'comment',
					],
					[
						'meta_title' => esc_html__( 'View', 'tlp-food-menu' ),
						'meta_name'  => 'view',
					],
					[
						'meta_title' => esc_html__( 'Reading Time', 'tlp-food-menu' ),
						'meta_name'  => 'reading',
					],
				],
				'classes'     => 'foodmenuon-order-repeater',
				'title_field' => '{{{ meta_title }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Ajax Filter
	 *
	 * @return void
	 */
	protected function ajax_filter() {
		$this->start_controls_section(
			'ajax_filter_settings',
			[
				'label'     => __( 'Ajax Filter', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'ajax_filter' => 'yes',
				],
			]
		);

		$this->add_control(
			'filter_style',
			[
				'label'        => __( 'Filter Style', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'filter-default'    => __( 'Default Text', 'tlp-food-menu' ),
					'filter-border'     => __( 'Border Style', 'tlp-food-menu' ),
					'filter-background' => __( 'Backgrounded Style', 'tlp-food-menu' ),
				],
				'default'      => 'default',
				'prefix_class' => 'foodmenu-',
			]
		);

		$this->add_control(
			'filter_source',
			[
				'label'   => __( 'Taxonomy Source', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'category' => __( 'Categories', 'tlp-food-menu' ),
					'post_tag' => __( 'Post Tags', 'tlp-food-menu' ),
				],
				'default' => 'category',
			]
		);

		$this->add_responsive_control(
			'filter_v_align',
			[
				'label'     => __( 'Vertical Align', 'tlp-food-menu' ),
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
				'label'     => __( 'Alignment', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'tlp-food-menu' ),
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
				'label'   => __( 'Total Items', 'tlp-food-menu' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => '6',
			]
		);

		$this->add_control(
			'show_post_count',
			[
				'label'        => __( 'Show Post Count', 'tlp-food-menu' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'tlp-food-menu' ),
				'label_off'    => __( 'Hide', 'tlp-food-menu' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'filter_nav_icon',
			[
				'label'            => __( 'Nav Icon', 'tlp-food-menu' ),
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
	 * Load more controls
	 *
	 * @return void
	 */
	protected function load_more() {
		$this->start_controls_section(
			'load_more_settings',
			[
				'label'     => __( 'Load More', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'load_more' => 'yes',
				],
			]
		);

		$this->add_control(
			'load_btn_style',
			[
				'label'   => esc_html__( 'Button Style', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'load-more' => esc_html__( 'Load More Button', 'tlp-food-menu' ),
					'next-prev' => esc_html__( 'Next Prev Button', 'tlp-food-menu' ),
					'link'      => esc_html__( 'External Link', 'tlp-food-menu' ),
				],
				'default' => 'load-more',
			]
		);

		$this->add_control(
			'btn_next_label',
			[
				'label'     => esc_html__( 'Next Label', 'tlp-food-menu' ),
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
				'label'     => esc_html__( 'Prev Label', 'tlp-food-menu' ),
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
				'label'     => esc_html__( 'Load More Label', 'tlp-food-menu' ),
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
				'label'         => __( 'Button Link', 'tlp-food-menu' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'tlp-food-menu' ),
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
				'label'     => esc_html__( 'Load More Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'load_btn_typography',
				'selector' => '{{WRAPPER}} .foodmenu-post-ajax-filter .load-post-button .foodmenu-ajax-nav-icon',
			]
		);

		$this->add_responsive_control(
			'load_btn_padding',
			[
				'label'      => __( 'Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-post-ajax-filter .load-post-button .foodmenu-ajax-nav-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);
		$this->add_responsive_control(
			'load_btn_radius',
			[
				'label'      => __( 'Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-post-ajax-filter .load-post-button .foodmenu-ajax-nav-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
				'label' => __( 'Normal', 'foodmenu-core' ),
			]
		);

		$this->add_control(
			'load_btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'foodmenu-core' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-post-ajax-filter .load-post-button .foodmenu-ajax-nav-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background', 'foodmenu-core' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-post-ajax-filter .load-post-button .foodmenu-ajax-nav-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_btn_border',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'foodmenu-core' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-post-ajax-filter .load-post-button .foodmenu-ajax-nav-icon' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		// Hover Style.
		$this->start_controls_tab(
			'load_post_style_hover_tab',
			[
				'label' => __( 'Hover', 'foodmenu-core' ),
			]
		);

		$this->add_control(
			'load_btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color:hover', 'foodmenu-core' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-post-ajax-filter .load-post-button .foodmenu-ajax-nav-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background:hover', 'foodmenu-core' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-post-ajax-filter .load-post-button .foodmenu-ajax-nav-icon:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();
		// End Icon Style Tab.

		$this->end_controls_section();
	}

	/**
	 * Post Card Styles controls
	 *
	 * @return void
	 */
	protected function post_card_settings() {
		$this->start_controls_section(
			'post_card_style',
			[
				'label' => __( 'Post Card Style', 'tlp-food-menu' ),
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
						'label' => esc_html__( 'Card Background', 'tlp-food-menu' ),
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
				'label'       => esc_html__( 'Flex Item Background', 'foodmenu-core' ),
				'description' => esc_html__( 'If the top flex-item has a background, you can modify its color for emphasis.', 'foodmenu-core' ),
				'selectors'   => [
					'{{WRAPPER}} .article-inner-wrapper' => '--flex-item-bg: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'flex_item_border',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Flex Item Border', 'foodmenu-core' ),
				'description' => esc_html__( 'If the top flex-item has a border, you can modify its border color.', 'foodmenu-core' ),
				'selectors'   => [
					'{{WRAPPER}} .article-inner-wrapper' => '--flex-item-border: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => __( 'Padding', 'tlp-food-menu' ),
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
				'label'    => __( 'Box Shadow', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$this->add_control(
			'main_box_radius',
			[
				'label'      => __( 'Border Radius', 'tlp-food-menu' ),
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