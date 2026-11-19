<?php
/**
 * PostGlobalSettings
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Helper\Fns;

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

	/**
	 * Meta ordering controls
	 *
	 * @return void
	 */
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
				'label'       => esc_html__( 'Meta Ordering (Drag and Drop)', 'raw-addons' ),
				'description' => esc_html__( 'Drag items to set the order post meta appears in.', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'meta_title' => esc_html__( 'Author', 'raw-addons' ),
						'meta_name'  => 'author',
					],
					[
						'meta_title' => esc_html__( 'Date', 'raw-addons' ),
						'meta_name'  => 'date',
					],
					[
						'meta_title' => esc_html__( 'Taxonomy', 'raw-addons' ),
						'meta_name'  => 'taxonomy',
					],
					[
						'meta_title' => esc_html__( 'Comment Count', 'raw-addons' ),
						'meta_name'  => 'comment',
					],
					[
						'meta_title' => esc_html__( 'View', 'raw-addons' ),
						'meta_name'  => 'view',
					],
					[
						'meta_title' => esc_html__( 'Reading Time', 'raw-addons' ),
						'meta_name'  => 'reading',
					],
				],
				'classes'     => 'rawaddonson-order-repeater',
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
				'default'      => 'filter-default',
				'prefix_class' => 'raw-addons-',
			]
		);

		$this->add_control(
			'filter_source',
			[
				'label'       => __( 'Taxonomy Source', 'raw-addons' ),
				'description' => __( 'Pick one or more taxonomies. Terms from every selected taxonomy will be listed in the filter.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => Fns::post_tax_meta(),
				'default'     => [ 'category' ],
			]
		);

		$this->add_control(
			'filter_ui',
			[
				'label'        => __( 'Filter UI Style', 'raw-addons' ),
				'description'  => esc_html__( 'Tabs, one dropdown for all terms, or one dropdown per taxonomy.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'tabs'           => __( 'Tabs (Default)', 'raw-addons' ),
					'dropdown'       => __( 'Single Dropdown (Select)', 'raw-addons' ),
					'multi-dropdown' => __( 'Multiple Dropdowns (One Per Taxonomy)', 'raw-addons' ),
				],
				'default'      => 'tabs',
				'prefix_class' => 'raw-addons-filter-ui-',
			]
		);

		$this->add_control(
			'filter_dropdown_placeholder',
			[
				'label'       => __( 'Dropdown Placeholder', 'raw-addons' ),
				'description' => esc_html__( 'Label text shown with the dropdown on the page.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Filter by taxonomy', 'raw-addons' ),
				'condition'   => [
					'filter_ui' => 'dropdown',
				],
			]
		);

		$this->add_control(
			'filter_all_option_label',
			[
				'label'       => __( '"All" Option Label', 'raw-addons' ),
				'description' => __( 'Shown as the first option in each taxonomy dropdown (resets that taxonomy\'s filter).', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'All', 'raw-addons' ),
				'condition'   => [
					'filter_ui' => [ 'dropdown', 'multi-dropdown' ],
				],
			]
		);

		$this->add_control(
			'filter_relation',
			[
				'label'       => __( 'Multi-Taxonomy Relation', 'raw-addons' ),
				'description' => __( 'When more than one taxonomy is filtered at the same time: "AND" only shows posts that match every taxonomy; "OR" shows posts that match any.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'AND' => __( 'AND (match all)', 'raw-addons' ),
					'OR'  => __( 'OR (match any)', 'raw-addons' ),
				],
				'default'     => 'AND',
				'condition'   => [
					'filter_ui' => 'multi-dropdown',
				],
			]
		);

		$this->add_control(
			'filter_show_taxonomy_label',
			[
				'label'        => __( 'Show Taxonomy Group Label', 'raw-addons' ),
				'description'  => __( 'When more than one taxonomy is selected, show the taxonomy name next to each term.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [
					'filter_ui!' => 'multi-dropdown',
				],
			]
		);

		$this->add_responsive_control(
			'filter_v_align',
			[
				'label'     => __( 'Vertical Align', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'row'                            => [
						'title' => esc_html__( 'Start', 'raw-addons' ),
						'icon'  => 'eicon-align-start-h',
					],
					'column;justify-content:center;' => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-align-center-h',
					],
					'row-reverse'                    => [
						'title' => esc_html__( 'End', 'raw-addons' ),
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
				'label'       => __( 'Total Items', 'raw-addons' ),
				'description' => esc_html__( 'Maximum terms listed per taxonomy. Leave empty to list all.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => '6',
			]
		);

		$this->add_control(
			'show_post_count',
			[
				'label'        => __( 'Show Post Count', 'raw-addons' ),
				'description'  => esc_html__( 'Shows each term’s post count in brackets after its name.', 'raw-addons' ),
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
	 * Load more controls
	 *
	 * @return void
	 */
	protected function load_more() {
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
				'label'       => esc_html__( 'Button Style', 'raw-addons' ),
				'description' => esc_html__( 'Load More adds posts below; Next Prev swaps pages; External Link opens a URL.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'load-more' => esc_html__( 'Load More Button', 'raw-addons' ),
					'next-prev' => esc_html__( 'Next Prev Button', 'raw-addons' ),
					'link'      => esc_html__( 'External Link', 'raw-addons' ),
				],
				'default'     => 'load-more',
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
				'label'       => esc_html__( 'Load More Label', 'raw-addons' ),
				'description' => esc_html__( 'Button text. Also used for the External Link button.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Load More',
				'condition'   => [
					'load_btn_style' => [ 'load-more', 'link' ],
				],
			]
		);

		$this->add_control(
			'readmore_link',
			[
				'label'         => __( 'Button Link', 'raw-addons' ),
				'description'   => esc_html__( 'Used only when Button Style is External Link.', 'raw-addons' ),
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
				'selector' => '{{WRAPPER}} .raw-addons-post-ajax-filter .load-post-button .raw-addons-ajax-nav-icon',
			]
		);

		$this->add_responsive_control(
			'load_btn_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-ajax-filter .load-post-button .raw-addons-ajax-nav-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
					'{{WRAPPER}} .raw-addons-post-ajax-filter .load-post-button .raw-addons-ajax-nav-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'load_btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-ajax-filter .load-post-button .raw-addons-ajax-nav-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-ajax-filter .load-post-button .raw-addons-ajax-nav-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_btn_border',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-ajax-filter .load-post-button .raw-addons-ajax-nav-icon' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		// Hover Style.
		$this->start_controls_tab(
			'load_post_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'load_btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-ajax-filter .load-post-button .raw-addons-ajax-nav-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-ajax-filter .load-post-button .raw-addons-ajax-nav-icon:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}}',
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
						'label' => esc_html__( 'Card Background', 'raw-addons' ),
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
				'label'       => esc_html__( 'Flex Item Background', 'raw-addons' ),
				'description' => esc_html__( 'If the top flex-item has a background, you can modify its color for emphasis.', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .article-inner-wrapper' => '--flex-item-bg: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'flex_item_border',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Flex Item Border', 'raw-addons' ),
				'description' => esc_html__( 'If the top flex-item has a border, you can modify its border color.', 'raw-addons' ),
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