<?php
/**
 * PostTraits
 */

namespace RawAddons\Traits;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

use Elementor\Repeater;
use RawAddons\Helper\Fns;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

trait PostTraits {

	use QueryTraits;

	/**
	 * Content Tab
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function layout( $object ) {
		// widget title
		$object->start_controls_section(
			'rawadd_post_grid',
			[
				'label' => esc_html__( 'Layouts', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);


		if ( 'flex' == $object->prefix ) {
			$layouts         = $this->flex_layout();
			$layouts_default = 'flex-1';
		} else {
			$layouts         = $this->grid_layout();
			$layouts_default = 'grid-1';
		}

		$object->add_control(
			'layout',
			[
				'type'         => 'raw-addons-image-select',
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose layout', 'raw-addons' ),
				'options'      => $layouts,
				'default'      => $layouts_default,
				'prefix_class' => 'blog-',
				'render_type'  => 'template',
			]
		);

		if ( 'flex' == $object->prefix ) {
			$conditional_presets = [ 'flex-8', 'flex-9', 'flex-12' ];
			$object->add_control(
				'presets',
				[
					'label'        => __( 'Presets', 'raw-addons' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1'                 => __( 'Preset 1', 'raw-addons' ),
						'preset-2'                 => __( 'Preset 2', 'raw-addons' ),
						'preset-2 rawadd-preset-3' => __( 'Preset 3', 'raw-addons' ),
						'preset-4'                 => __( 'Preset 4', 'raw-addons' ),
					],
					'default'      => 'preset-1',
					'prefix_class' => 'rawadd-',
					'render_type'  => 'template',
					'condition'    => [
						'layout!' => $conditional_presets
					]
				]
			);

			$object->add_control(
				'presets2',
				[
					'label'        => __( 'Presets', 'raw-addons' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1' => __( 'Preset 1', 'raw-addons' ),
						'preset-2' => __( 'Preset 2', 'raw-addons' ),
					],
					'prefix_class' => 'rawadd-',
					'default'      => 'preset-1',
					'render_type'  => 'template',
					'condition'    => [
						'layout' => $conditional_presets
					]
				]
			);

			$object->add_control(
				'flex_border',
				[
					'label'        => __( 'Flex Border', 'raw-addons' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'no-border'     => __( '--Select--', 'raw-addons' ),
						'border-solid'  => __( 'Solid Border', 'raw-addons' ),
						'border-dashed' => __( 'Solid dashed', 'raw-addons' ),
					],
					'default'      => 'no-border',
					'prefix_class' => 'flex-',
					'render_type'  => 'template',
					'condition'    => [
						'layout!' => [ 'flex-11' ]
					]
				]
			);

			$object->add_control(
				'grid_gap',
				[
					'label'     => __( 'Grid Gap', 'raw-addons' ),
					'type'      => Controls_Manager::NUMBER,
					'selectors' => [
						'{{WRAPPER}} .row-grid' => 'gap: {{VALUE}}px;--flex-gap: {{VALUE}}px;',
					],
				]
			);
		}

		if ( 'grid' == $object->prefix ) {
			$object->add_responsive_control(
				'grid_column',
				[
					'label'          => esc_html__( 'Grid Column', 'raw-addons' ),
					'type'           => Controls_Manager::SELECT,
					'default'        => '',
					'tablet_default' => '',
					'mobile_default' => '',
					'options'        => Fns::column_list(),
				]
			);
		}
		if ( 'slider' == $object->prefix ) {
			$object->add_responsive_control(
				'slider_column',
				[
					'label'          => esc_html__( 'Slider Column', 'raw-addons' ),
					'type'           => Controls_Manager::SELECT,
					'default'        => '',
					'tablet_default' => '',
					'mobile_default' => '',
					'options'        => Fns::slider_list(),
				]
			);
		}
		$object->add_responsive_control(
			'alignment',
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
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .article-inner-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);


		$this->add_responsive_control(
			'list_v_alignment',
			[
				'label'     => esc_html__( 'Vertical Align', 'elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'elementor' ),
						'icon'  => 'eicon-v-align-top',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-v-align-middle',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'elementor' ),
						'icon'  => 'eicon-v-align-bottom',
					],
				],
				'condition' => [
					'layout' => [ 'list-1', 'list-2', 'list-3' ],
				],
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .article-inner-wrapper' => 'align-items: {{VALUE}}',
				],
			]
		);


		$object->add_control(
			'field_visibility',
			[
				'label'     => __( 'Visibility', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$object->add_control(
			'thumbnail_visibility',
			[
				'label'        => esc_html__( 'Thumbnail Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$object->add_control(
			'excerpt_visibility',
			[
				'label'        => esc_html__( 'Excerpt Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$object->add_control(
			'meta_visibility',
			[
				'label'        => esc_html__( 'Meta Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$object->add_control(
			'separate_meta_visibility',
			[
				'label'        => esc_html__( 'Separate Meta Visibility', 'raw-addons' ),
				'description'  => esc_html__( 'Displays the metadata separately above the title and within the thumbnail area', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
				'render_type'  => 'template',
				'prefix_class' => 'separate-cat-'
			]
		);

		$object->add_control(
			'readmore_visibility',
			[
				'label'        => esc_html__( 'Read More Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => false,
			]
		);


		$object->add_control(
			'features_heading',
			[
				'label'     => __( 'Features', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$object->add_control(
			'ajax_filter',
			[
				'label'        => esc_html__( 'Ajax Filter', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$object->add_control(
			'section_title_visibility',
			[
				'label'        => esc_html__( 'Section Title Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
				'condition'    => [
					'ajax_filter' => 'yes',
				]
			]
		);

		$object->add_control(
			'load_more',
			[
				'label'        => esc_html__( 'Load More', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$object->add_control(
			'masonry_layout',
			[
				'label'        => esc_html__( 'Masonry Layout', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
				'description'  => esc_html__( 'Masonry works only for front-end', 'raw-addons' ),
				'condition'    => [
					'layout' => [ 'grid-1', 'grid-2', 'grid-3' ]
				]
			]
		);

		$object->end_controls_section();
	}


	protected function global_settings( $object ) {
		$object->start_controls_section(
			'post_global_section_heading',
			[
				'label'   => __( 'Global Settings', 'raw-addons' ),
				'tab'     => Controls_Manager::TAB_STYLE,
				'classes' => 'section-main-heading'
			]
		);
		$object->end_controls_section();

		$this->section_title( $object );
		$this->meta_ordering( $object );
		$this->ajax_filter( $object );
		$this->load_more( $object );
		$this->post_card_settings( $object );
	}

	/**
	 * Section Title
	 *
	 * @param $object
	 *
	 * @return void
	 */

	protected function section_title( $object ) {
		$object->start_controls_section(
			'section_title_settings',
			[
				'label'     => __( 'Section Title', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'section_title_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'section_title',
			[
				'label'   => __( 'Enter Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Latest Post', 'raw-addons' ),
			]
		);

		$object->add_control(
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

		$object->add_control(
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


		$object->end_controls_section();
	}

	protected function meta_ordering( $object ) {
		$object->start_controls_section(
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

		$object->add_control(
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
		$object->end_controls_section();
	}


	/**
	 * Ajax Filter
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function ajax_filter( $object ) {
		// Thumbnail style
		//========================================================
		$object->start_controls_section(
			'ajax_filter_settings',
			[
				'label'     => __( 'Ajax Filter', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'ajax_filter' => 'yes'
				]
			]
		);

		$object->add_control(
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

		$object->add_control(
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

		$object->add_responsive_control(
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
					'section_title_visibility' => 'yes'
				],
				'selectors' => [
					'{{WRAPPER}} .ajax-filter-wrapper' => 'flex-direction: {{VALUE}}',
				],
			]
		);

		$object->add_responsive_control(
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
					'section_title_visibility!' => 'yes'
				],
				'selectors' => [
					'{{WRAPPER}} .ajax-filter-wrapper' => 'text-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$object->add_control(
			'total_item',
			[
				'label'   => __( 'Total Items', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => '6',
			]
		);

		$object->add_control(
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

		$object->add_control(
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
						'long-arrow-alt-right'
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

		$object->end_controls_section();
	}

	/**
	 * Ajax Filter
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function load_more( $object ) {
		// Thumbnail style
		//========================================================
		$object->start_controls_section(
			'load_more_settings',
			[
				'label'     => __( 'Load More', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'load_more' => 'yes'
				]
			]
		);


		$object->add_control(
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

		$object->add_control(
			'btn_next_label',
			[
				'label'     => esc_html__( 'Next Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Next',
				'condition' => [
					'load_btn_style' => 'next-prev'
				]
			]
		);

		$object->add_control(
			'btn_prev_label',
			[
				'label'     => esc_html__( 'Prev Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Prev',
				'condition' => [
					'load_btn_style' => 'next-prev'
				]
			]
		);

		$object->add_control(
			'btn_loadmore_label',
			[
				'label'     => esc_html__( 'Load More Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Load More',
				'condition' => [
					'load_btn_style' => [ 'load-more', 'link' ]
				]
			]
		);

		$object->add_control(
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

		$object->add_control(
			'btn_loadmore_style',
			[
				'label'     => esc_html__( 'Load More Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'load_btn_typography',
				'selector' => '{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon',
			]
		);

		$object->add_responsive_control(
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
		$object->add_responsive_control(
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
		$object->start_controls_tabs(
			'load_post_style_tabs'
		);

		// Normal Style.
		$object->start_controls_tab(
			'load_post_style_normal_tab',
			[
				'label' => __( 'Normal', 'rawadd-core' ),
			]
		);

		$object->add_control(
			'load_btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'load_btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'load_btn_border',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon' => 'border-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		// Hover Style
		$object->start_controls_tab(
			'load_post_style_hover_tab',
			[
				'label' => __( 'Hover', 'rawadd-core' ),
			]
		);

		$object->add_control(
			'load_btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color:hover', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'load_btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background:hover', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-post-ajax-filter .load-post-button .rawadd-ajax-nav-icon:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();
		// End Icon Style Tab.

		$object->end_controls_section();
	}

	/**
	 * Thumbnail Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function thumbnail_settings() {


		$this->start_controls_section(
			'thumbnail_style',
			[
				'label'     => __( 'Thumbnail Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'thumbnail_visibility' => 'on'
				]
			]
		);

		$this->add_control(
			'thumbnail_size',
			[
				'label'   => esc_html__( 'Image Size', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'large',
				'options' => Fns::image_size_lists(),
			]
		);

		if ( 'slider' !== $this->prefix ) {
			$this->add_control(
				'hide_images',
				[
					'label'   => __( 'Hide Images', 'raw-addons' ),
					'type'    => Controls_Manager::SELECT,
					'options' => [
						'0'  => __( 'Select', 'raw-addons' ),
						'1'  => __( 'All except first one', 'raw-addons' ),
						'2'  => __( 'All except first two', 'raw-addons' ),
						'3'  => __( 'All except first three', 'raw-addons' ),
						'4'  => __( 'All except first four', 'raw-addons' ),
						'5'  => __( 'All except first five', 'raw-addons' ),
						'6'  => __( 'All except first six', 'raw-addons' ),
						'7'  => __( 'All except first seven', 'raw-addons' ),
						'8'  => __( 'All except first eight', 'raw-addons' ),
						'9'  => __( 'All except first nine', 'raw-addons' ),
						'10' => __( 'All except first ten', 'raw-addons' ),

					],
					'default' => '0',
				]
			);
		}

		$this->add_control(
			'thumb_hover_effect',
			[
				'label'        => __( 'Thumb Hover Effect', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'zoon-in'                 => __( 'Zoon In', 'raw-addons' ),
					'zoon-out'                => __( 'Zoon Out', 'raw-addons' ),
					'blur-move move-to-right' => __( 'Blur Move Right', 'raw-addons' ),
					'blur-move move-to-left'  => __( 'Blur Move Left', 'raw-addons' ),
				],
				'prefix_class' => 'img-hover-',
				'default'      => '',
			]
		);

		$this->add_responsive_control(
			'image_gap_list',
			[
				'label'      => __( 'Image Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 1,
						'max'  => 200,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .blog-list .article-inner-wrapper' => 'gap: {{SIZE}}px;',
				],
				'condition'  => [
					'layout' => [ 'list-1', 'list-2', 'list-3' ]
				]
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label'      => __( 'Image Height Ratio', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 1,
						'max'  => 20,
						'step' => .5,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .post-thumbnail-wrap.post-grid .post-thumbnail' => 'aspect-ratio: 10 / {{SIZE}};',
				],
			]
		);

		if ( 'flex' === $this->prefix ) {
			$this->add_responsive_control(
				'big_image_height',
				[
					'label'      => __( 'Big Image Height Ratio', 'raw-addons' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [
						'px' => [
							'min'  => 1,
							'max'  => 20,
							'step' => .01,
						],
					],
					'selectors'  => [
						'{{WRAPPER}} .has-big-image .post-thumbnail-wrap.post-grid .post-thumbnail' => 'aspect-ratio: 10 / {{SIZE}};',
					],
				]
			);
		}

		$this->add_responsive_control(
			'image_width',
			[
				'label'      => __( 'Image Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min'  => 50,
						'max'  => 1000,
						'step' => .5,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .article-inner-wrapper .post-thumbnail-wrap' => 'flex: 0 0 {{SIZE}}{{UNIT}};max-width:{{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'layout' => [ 'list-1', 'list-2', 'list-3' ]
				]
			]
		);

		$this->add_control(
			'thumb_box_radius',
			[
				'label'      => __( 'Thumbnail Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail, {{WRAPPER}} .post-thumbnail-wrap .post-thumbnail img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		// Start Icon Style Tab.
		$this->start_controls_tabs(
			'icon_style_tabs'
		);

		// Normal Style.
		$this->start_controls_tab(
			'icon_style_normal_tab',
			[
				'label' => __( 'Normal', 'rawadd-core' ),
			]
		);
		$this->add_control(
			'video_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Color', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.rawadd-popup-video, .slick-arrow)' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'video_icon_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Background', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.rawadd-popup-video, .slick-arrow, .slick-dots button)' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background', 'raw-addons' ),
					],
				],
				'exclude'        => [ 'image' ],
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail::before',
			]
		);

		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => __( 'Hover', 'rawadd-core' ),
			]
		);

		$this->add_control(
			'video_icon_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Color:hover', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.rawadd-popup-video:hover, .slick-arrow:hover)' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'video_icon_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon BG:hover', 'rawadd-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.rawadd-popup-video:hover, .slick-arrow:hover, .slick-dots button:hover, .slick-active button)' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg_hover',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background:hover', 'raw-addons' ),
					],
				],
				'exclude'        => [ 'image' ],
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail::after',
			]
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();
		// End Icon Style Tab.

		$this->end_controls_section();
	}

	/**
	 * Title Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function title_settings( $object ) {

		// Title Settings
		//=====================================================================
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
				'render_type'  => 'content'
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

	/**
	 * Excerpt Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function excerpt_settings( $object ) {
		// Content Settings
		//=====================================================================

		$object->start_controls_section(
			'content_style',
			[
				'label'     => __( 'Excerpt Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'excerpt_visibility' => 'on'
				]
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
				'prefix_class' => 'excerpt-'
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
				]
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

	/**
	 * Meta Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function meta_settings( $object ) {

		$object->start_controls_section(
			'meta_info_style',
			[
				'label'     => __( 'Meta Settings', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'meta_visibility' => 'on'
				]
			]
		);


		$object->add_control(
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

		$object->add_control(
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

		$object->add_control(
			'author_avatar',
			[
				'label'   => esc_html__( 'Author Avatar', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => false,
			]
		);
		$object->add_control(
			'author_prefix',
			[
				'label' => esc_html__( 'Author Prefix', 'raw-addons' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'post_meta_typography',
				'selector' => '{{WRAPPER}} .blog-box .post-content .post-meta a',
			]
		);

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'meta_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$object->start_controls_tabs(
			'post_meta_style_tabs'
		);

		$object->start_controls_tab(
			'post_meta_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);


		$object->add_control(
			'meta_color',
			[
				'label'     => __( 'Meta Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-meta' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'author_color',
			[
				'label'     => __( 'Author Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-meta .author a' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'post_meta_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$object->add_control(
			'link_hover_color',
			[
				'label'     => __( 'Meta Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-meta a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();

		$object->end_controls_section();
	}


	/**
	 * Separate Meta
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function separate_meta_settings( $object ) {

		$object->start_controls_section(
			'separate_meta_style',
			[
				'label'     => __( 'Separate Meta', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'separate_meta_visibility' => 'on'
				]
			]
		);

		/*	$object->add_control(
				'separate_meta',
				[
					'label'       => __( 'Choose Meta', 'raw-addons' ),
					'type'        => Controls_Manager::SELECT2,
					'multiple'    => true,
					'options'     => Fns::post_general_meta(),
					'default'     => [ 'category' ],
					'label_block' => true,
					'description' => __( 'Select any one separate meta item for the best view', 'raw-addons' ),
				]
			);*/

		$object->add_control(
			'separate_general_meta',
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

		$object->add_control(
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

		$object->add_control(
			'separate_meta_position',
			[
				'label'   => __( 'Separate Meta Position', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'above-title' => __( 'Above Title', 'raw-addons' ),
					'in-thumb'    => __( 'In Thumbnail', 'raw-addons' ),
				],
				'default' => 'above-title',
			]
		);

		$object->add_responsive_control(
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

		$object->add_responsive_control(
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
				'default'   => 'left',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta' => 'text-align: {{VALUE}};',
				],
			]
		);

		$object->add_control(
			'different_cat_color',
			[
				'label'   => esc_html__( 'Apply taxonomy meta color', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'separate_cat_typography',
				'selector' => '{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner',
			]
		);

		$object->add_control(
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


		$object->add_control(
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

		$object->add_control(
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

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'separate_meta_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner:not(.category), {{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner.category a',
			]
		);

		$object->start_controls_tabs(
			'separate_cat_style_tabs'
		);

		$object->start_controls_tab(
			'separate_cat_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);


		$object->add_control(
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
		$object->add_control(
			'separate_cat_bg',
			[
				'label'     => __( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .separate-meta .category-links a, {{WRAPPER}} .separate-meta .meta-inner:not(.category)' => 'background-color: {{VALUE}};',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'separate_cat_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);


		$object->add_control(
			'separate_cat_color_h',
			[
				'label'     => __( 'Link Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner:hover a' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'separate_cat_bg_h',
			[
				'label'     => __( 'Background:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .separate-meta .meta-inner:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();

		$object->end_controls_section();
	}

	/**
	 * Read More Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function readmore_settings( $object ) {

		//Read More Style
		//====================

		$object->start_controls_section(
			'readmore_style',
			[
				'label'     => __( 'Read More Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'readmore_visibility' => 'on'
				]
			]
		);

		$object->add_control(
			'readmore_btn_style',
			[
				'label'        => esc_html__( 'Style', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'btn-default' => esc_html__( 'Default', 'raw-addons' ),
					'btn-primary' => esc_html__( 'Primary', 'raw-addons' ),
					'btn-text'    => esc_html__( 'Text Button', 'raw-addons' ),
				],
				'default'      => 'btn-default',
				'prefix_class' => 'more-'
			]
		);

		$object->add_control(
			'readmore_text',
			[
				'label'       => __( 'Button Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Read More', 'raw-addons' ),
				'placeholder' => __( 'Type your title here', 'raw-addons' ),
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'readmore_typography',
				'selector' => '{{WRAPPER}} .raw-addons-post-card .entry-footer .btn',
			]
		);

		$object->add_control(
			'readmore_spacing',
			[
				'label'              => __( 'Button Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'          => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_control(
			'readmore_padding',
			[
				'label'      => __( 'Button Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		$object->add_control(
			'btn_border_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_control(
			'show_btn_icon',
			[
				'label'        => __( 'Show Button Icon', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'raw-addons' ),
				'label_off'    => __( 'Hide', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'btn_icon',
			[
				'label' => esc_html__( 'Button Icon', 'raw-addons' ),
				'type'  => \Elementor\Controls_Manager::ICONS,
			]
		);

		//Button style Tabs
		$object->start_controls_tabs(
			'readmore_style_tabs'
		);

		$object->start_controls_tab(
			'readmore_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$object->add_control(
			'readmore_color',
			[
				'label'     => __( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .btn' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'icon_color',
			[
				'label'     => __( 'Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .btn :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'readmore_bg',
			[
				'label'     => __( 'Background Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .btn' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'readmore_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$object->add_control(
			'readmore_color_hover',
			[
				'label'     => __( 'Text Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'icon_color_hover',
			[
				'label'     => __( 'Icon Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .btn:hover :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'readmore_bg_hover',
			[
				'label'     => __( 'Background Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-card .entry-footer .btn:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();
		$object->end_controls_section();

	}

	/**
	 * Post Card Styles
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function post_card_settings( $object ) {
		$object->start_controls_section(
			'post_card_style',
			[
				'label' => __( 'Post Card Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$object->add_group_control(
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

		$object->add_control(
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

		$object->add_control(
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

		$object->add_responsive_control(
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

		$object->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'label'    => __( 'Box Shadow', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$object->add_control(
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

		$object->end_controls_section();
	}

	/**
	 * Flex layouts
	 * @return array[]
	 */
	protected function flex_layout() {
		return [
			'flex-1'  => [
				'title' => esc_html__( 'Layout 1', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-1.svg' ) ),
			],
			'flex-2'  => [
				'title' => esc_html__( 'Layout 2', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-2.svg' ) ),
			],
			'flex-3'  => [
				'title' => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-3.svg' ) ),
			],
			'flex-4'  => [
				'title'  => esc_html__( 'Layout 4', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-4.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-5'  => [
				'title'  => esc_html__( 'Layout 5', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-5.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-6'  => [
				'title'  => esc_html__( 'Layout 6', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-6.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-7'  => [
				'title'  => esc_html__( 'Layout 7', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-7.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-8'  => [
				'title'  => esc_html__( 'Layout 8', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-8.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-9'  => [
				'title'  => esc_html__( 'Layout 9', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-9.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-10' => [
				'title'  => esc_html__( 'Layout 10', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-10.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-11' => [
				'title'  => esc_html__( 'Layout 11', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-11.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-12' => [
				'title'  => esc_html__( 'Layout 12', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-12.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-13' => [
				'title'  => esc_html__( 'Layout 13', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-7.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'flex-14' => [
				'title'  => esc_html__( 'Layout 14', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-7.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
		];
	}

	/**
	 * Grid Layout
	 *
	 * @return array[]
	 */
	protected function grid_layout() {
		return [
			'grid-1'  => [
				'title' => esc_html__( 'Layout 1', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/grid-1.svg' ) ),
			],
			'grid-2'  => [
				'title'  => esc_html__( 'Layout 2', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/grid-2.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'grid-3'  => [
				'title'  => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/grid-3.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'hover-1' => [
				'title' => esc_html__( 'Layout 4', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/hover-1.svg' ) ),
			],
			'hover-2' => [
				'title'  => esc_html__( 'Layout 5', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/hover-2.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'hover-3' => [
				'title'  => esc_html__( 'Layout 6', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/hover-3.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'list-1'  => [
				'title' => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/list-1.svg' ) ),
			],
			'list-2'  => [
				'title'  => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/list-2.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
			'list-3'  => [
				'title'  => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/list-3.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro()
			],
		];
	}
}