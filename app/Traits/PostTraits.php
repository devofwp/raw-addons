<?php
/**
 * PostTraits
 */

namespace RawAddons\Traits;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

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
			'dowp_post_grid',
			[
				'label' => esc_html__( 'Post Grid', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);


		if ( 'dowp-post-flex' == $object->dowp_base ) {
			$layouts         = $this->flex_layout();
			$layouts_default = 'flex-1';
		} else {
			$layouts         = $this->grid_layout();
			$layouts_default = 'grid-1';
		}

		$object->add_control(
			'layout',
			[
				'type'         => 'raw_addons-image-select',
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose layout', 'raw-addons' ),
				'options'      => $layouts,
				'default'      => $layouts_default,
				'prefix_class' => 'dowp-',
				'render_type'  => 'template',
			]
		);

		if ( 'dowp-post-flex' == $object->dowp_base ) {

			$conditional_presets = [ 'flex-8', 'flex-9', 'flex-12' ];
			$object->add_control(
				'presets',
				[
					'label'        => __( 'Presets', 'raw-addons' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1'               => __( 'Preset 1', 'raw-addons' ),
						'preset-2'               => __( 'Preset 2', 'raw-addons' ),
						'preset-2 dowp-preset-3' => __( 'Preset 3', 'raw-addons' ),
						'preset-4'               => __( 'Preset 4', 'raw-addons' ),
					],
					'default'      => 'preset-1',
					'prefix_class' => 'dowp-',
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
					'prefix_class' => 'dowp-',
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

		if ( 'dowp-post-grid' == $object->dowp_base ) {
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
		if ( 'dowp-post-slider' == $object->dowp_base ) {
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

		$object->add_control(
			'field_visibility',
			[
				'label'     => __( 'Field Visibility', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);


		$object->add_control(
			'section_title_visibility',
			[
				'label'   => esc_html__( 'Section Title Visibility', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'ajax_filter',
			[
				'label'   => esc_html__( 'Ajax Filter', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'load_more',
			[
				'label'     => esc_html__( 'Load More', 'raw-addons' ),
				'type'      => Controls_Manager::SWITCHER,
				'default'   => 'yes',
				'separator' => 'after',
			]
		);


		$object->add_control(
			'thumbnail_visibility',
			[
				'label'   => esc_html__( 'Thumbnail Visibility', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'excerpt_visibility',
			[
				'label'   => esc_html__( 'Excerpt Visibility', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'meta_visibility',
			[
				'label'   => esc_html__( 'Meta Visibility', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'separate_cat_visibility',
			[
				'label'   => esc_html__( 'Separate Category Visibility', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'readmore_visibility',
			[
				'label'   => esc_html__( 'Read More Visibility', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);


		$object->add_control(
			'query_settings',
			[
				'label'     => __( 'Query Settings', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->query( $object );

		$object->end_controls_section();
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

	/**
	 * Slider Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function slider_settings( $object ) {

		$object->start_controls_section(
			'slider_settings',
			[
				'label' => __( 'Slider Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$object->add_responsive_control(
			'direction',
			[
				'label'   => esc_html__( 'Direction', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default' => __( 'Default', 'raw-addons' ),
					'ltr'     => __( 'LTR', 'raw-addons' ),
					'rtl'     => __( 'RTL', 'raw-addons' ),
				],
			]
		);

		$object->add_control(
			'spaceBetween',
			[
				'label'   => __( 'Space Between', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 30,
			]
		);
		$object->add_control(
			'speed',
			[
				'label'   => __( 'Speed', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 300,
			]
		);

		$object->add_control(
			'navigation',
			[
				'label'        => esc_html__( 'Arrow', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'prefix_class' => 'has-arrows-',
			]
		);

		$object->add_control(
			'pagination',
			[
				'label'        => esc_html__( 'Dots', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'prefix_class' => 'has-dots-',
			]
		);
		$object->add_control(
			'dynamic_dots',
			[
				'label'        => esc_html__( 'Dynamic Dots', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$object->add_control(
			'scrollbar',
			[
				'label'        => esc_html__( 'Scrollbar?', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'no',
				'return_value' => 'yes',
				'prefix_class' => 'has-scrollbar-',
			]
		);

		$object->add_control(
			'grabCursor',
			[
				'label'        => esc_html__( 'Grab Cursor ?', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);
		$object->add_control(
			'allowTouchMove',
			[
				'label'        => esc_html__( 'Allow Touch Move?', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);
		$object->add_control(
			'loop',
			[
				'label'        => esc_html__( 'Loop?', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);
		$object->add_control(
			'autoHeight',
			[
				'label'        => esc_html__( 'Auto Height?', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);
		$object->add_control(
			'lazy',
			[
				'label'        => esc_html__( 'Lazy Load?', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);
		$object->add_control(
			'slidesPerGroup',
			[
				'label'        => esc_html__( 'Slides Per Group?', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$object->add_control(
			'v_direction',
			[
				'label'        => esc_html__( 'Vertical Direction', 'raw-addons' ),
				'description'  => esc_html__( 'If you enable this feature you must have to use a fixed height for the slider from the below.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => false,
				'return_value' => 'yes',
			]
		);

		$object->add_control(
			'slider_style',
			[
				'label'     => __( 'Slider Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'main-heading',
			]
		);

		$this->add_responsive_control(
			'slider_height',
			[
				'label'      => __( 'Slider Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 2400,
					],
				],
				'condition'  => [
					'v_direction' => 'yes'
				],
				'selectors'  => [
					'{{WRAPPER}} .swiper-container.swiper-vertical' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);


		$object->add_control(
			'arrow_style',
			[
				'label'     => __( 'Arrow Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'navigation' => 'yes'
				]
			]
		);

		$this->add_control(
			'arrow_position',
			[
				'label'        => esc_html__( 'Arrow Position', 'neeon-core' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'default'   => esc_html__( 'Default', 'neeon-core' ),
					'outside'   => esc_html__( 'Outside', 'neeon-core' ),
					'top-left'  => esc_html__( 'Top Left', 'neeon-core' ),
					'top-right' => esc_html__( 'Top Right', 'neeon-core' ),
				],
				'prefix_class' => 'arrow-',
				'render_type'  => 'template',
				'default'      => 'default',
				'condition'    => [
					'navigation' => 'yes'
				]
			]
		);

		$this->add_control(
			'arrow_show_on_hover',
			[
				'label'        => esc_html__( 'Arrow Show On', 'neeon-core' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'show-on-hover' => esc_html__( 'Show on Hover', 'neeon-core' ),
					'show-always'   => esc_html__( 'Always Show', 'neeon-core' ),
				],
				'prefix_class' => 'arrow-',
				'render_type'  => 'template',
				'default'      => 'show-always',
				'condition'    => [
					'navigation' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'arrow_size',
			[
				'label'      => __( 'Arrow Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 30,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev'             => 'width: {{SIZE}}px;height: {{SIZE}}px;',
					'{{WRAPPER}} .swiper-button-next:after, {{WRAPPER}} .swiper-button-prev:after' => 'font-size: calc(({{SIZE}}px / 50) * 18);',
				],
				'condition'  => [
					'navigation' => 'yes'
				]
			]
		);


		$object->add_responsive_control(
			'arrow_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'condition'  => [
					'navigation' => 'yes'
				]
			]
		);
		$this->start_controls_tabs(
			'arrow_tabs', [
				'condition' => [
					'navigation' => 'yes'
				]
			]
		);

		$this->start_controls_tab(
			'arrow_normal_tab',
			[
				'label' => __( 'Normal', 'neuzin-core' ),
			]
		);

		$this->add_control(
			'arrow_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Color', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next:after, {{WRAPPER}} .swiper-button-prev:after' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'arrow_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Background', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'arrow_hover_tab',
			[
				'label' => __( 'Hover', 'neuzin-core' ),
			]
		);

		$this->add_control(
			'arrow_color_h',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Color:hover', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next:hover:after, {{WRAPPER}} .swiper-button-prev:hover:after' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'arrow_bg_h',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Arrow Background:hover', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next:hover, {{WRAPPER}} .swiper-button-prev:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$object->add_control(
			'dots_style',
			[
				'label'     => __( 'Dots Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'pagination' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'dots_size',
			[
				'label'      => __( 'Dots Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 5,
						'max' => 40,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}px;height: {{SIZE}}px;',
				],
				'condition'  => [
					'pagination' => 'yes'
				]
			]
		);


		$object->add_responsive_control(
			'dots_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'condition'  => [
					'pagination' => 'yes'
				]
			]
		);

		$this->add_control(
			'dots_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Dots Color', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}};opacity:1;',
				],
				'condition' => [
					'pagination' => 'yes'
				]
			]
		);

		$this->add_control(
			'dots_bg_active',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Dots Active', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet:hover, {{WRAPPER}} .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'background-color: {{VALUE}};opacity:1;',
				],
				'condition' => [
					'pagination' => 'yes'
				]
			]
		);


		$object->add_control(
			'scrollbar_style',
			[
				'label'     => __( 'Scrollbar Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'scrollbar' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'scrollbar_size',
			[
				'label'      => __( 'Scrollbar Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 5,
						'max' => 40,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .swiper-horizontal>.swiper-scrollbar, {{WRAPPER}} .swiper-scrollbar.swiper-scrollbar-horizontal' => 'height: {{SIZE}}px;',
				],
				'condition'  => [
					'scrollbar' => 'yes'
				]
			]
		);


		$object->add_responsive_control(
			'scrollbar_radius',
			[
				'label'      => __( 'Scrollbar Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .swiper-scrollbar-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'condition'  => [
					'scrollbar' => 'yes'
				]
			]
		);

		$this->add_control(
			'scrollbar_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Scrollbar Color', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .swiper-scrollbar-bullet' => 'background-color: {{VALUE}};opacity:1;',
				],
				'condition' => [
					'pagination' => 'yes'
				]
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
					'filter-default' => __( 'Categories', 'raw-addons' ),
					'filter-border'  => __( 'Border Style', 'raw-addons' ),
				],
				'default'      => 'default',
				'prefix_class' => 'dowp-',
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
			'icon_v_align',
			[
				'label'        => __( 'Vertical Align', 'raw-addons' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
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
				'prefix_class' => 'icon-position-',
				'toggle'       => true,
				'selectors'    => [
					'{{WRAPPER}} .ajax-filter-wrapper' => 'flex-direction: {{VALUE}}',
				],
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
				'selector' => '{{WRAPPER}} .dowp-post-ajax-filter .load-post-button .dowp-ajax-nav-icon',
			]
		);

		$object->add_responsive_control(
			'load_btn_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .dowp-post-ajax-filter .load-post-button .dowp-ajax-nav-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
					'{{WRAPPER}} .dowp-post-ajax-filter .load-post-button .dowp-ajax-nav-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
				'label' => __( 'Normal', 'dowp-core' ),
			]
		);

		$object->add_control(
			'load_btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'dowp-core' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-post-ajax-filter .load-post-button .dowp-ajax-nav-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'load_btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background', 'dowp-core' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-post-ajax-filter .load-post-button .dowp-ajax-nav-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'load_btn_border',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'dowp-core' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-post-ajax-filter .load-post-button .dowp-ajax-nav-icon' => 'border-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		// Hover Style
		$object->start_controls_tab(
			'load_post_style_hover_tab',
			[
				'label' => __( 'Hover', 'dowp-core' ),
			]
		);
		$object->add_control(
			'load_btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color:hover', 'dowp-core' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-post-ajax-filter .load-post-button .dowp-ajax-nav-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'load_btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background:hover', 'dowp-core' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-post-ajax-filter .load-post-button .dowp-ajax-nav-icon:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}}',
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
	protected function thumbnail_settings( $object ) {

		$object->start_controls_section(
			'post_content_section_heading',
			[
				'label'   => __( 'Post Content', 'raw-addons' ),
				'tab'     => Controls_Manager::TAB_STYLE,
				'classes' => 'section-main-heading'
			]
		);
		$object->end_controls_section();

		$object->start_controls_section(
			'thumbnail_style',
			[
				'label'     => __( 'Thumbnail Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'thumbnail_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'thumbnail_size',
			[
				'label'   => esc_html__( 'Image Size', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'large',
				'options' => Fns::image_size_lists(),
			]
		);

		$object->add_control(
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

		$object->add_responsive_control(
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

		$object->add_control(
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
		$object->start_controls_tabs(
			'icon_style_tabs'
		);

		// Normal Style.
		$object->start_controls_tab(
			'icon_style_normal_tab',
			[
				'label' => __( 'Normal', 'dowp-core' ),
			]
		);
		$object->add_control(
			'video_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Color', 'dowp-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.dowp-popup-video, .slick-arrow)' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'video_icon_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Background', 'dowp-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.dowp-popup-video, .slick-arrow)' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background', 'raw-addons' ),
					],
				],
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}}.is-overlay-yes .post-thumbnail-wrap .post-thumbnail::before',
			]
		);

		$object->end_controls_tab();

		// Hover Style
		$object->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => __( 'Hover', 'dowp-core' ),
			]
		);

		$object->add_control(
			'video_icon_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Color:hover', 'dowp-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.dowp-popup-video:hover, .slick-arrow:hover)' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'video_icon_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon BG:hover', 'dowp-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.dowp-popup-video:hover, .slick-arrow:hover)' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg_hover',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background:hover', 'raw-addons' ),
					],
				],
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}}.is-overlay-yes .post-thumbnail-wrap .post-thumbnail::after',
			]
		);
		$object->end_controls_tab();

		$object->end_controls_tabs();
		// End Icon Style Tab.


		$object->end_controls_section();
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
				'selector' => '{{WRAPPER}} .raw_addons-post-card .entry-title',
			]
		);

		$object->add_control(
			'title_spacing',
			[
				'label'              => __( 'Title Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .raw_addons-post-card .entry-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .raw_addons-post-card .entry-title a' => 'color: {{VALUE}}',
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
				'label'     => __( 'Title Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-card .entry-title a:hover' => 'color: {{VALUE}} !important',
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
					'excerpt_visibility' => 'yes'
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
					'meta_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'meta_list',
			[
				'label'       => __( 'Choose Meta', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::blog_meta_list(),
				'label_block' => true,
				'default'     => [ 'author', 'date' ],
				'description' => __( 'Select post meta.', 'raw-addons' ),
			]
		);

		$object->add_control(
			'meta_author',
			[
				'label'   => esc_html__( 'Author Avatar', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => false,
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
	 * Separate Category
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function separate_category( $object ) {


		$object->start_controls_section(
			'separate_cat_style',
			[
				'label'     => __( 'Separate Category', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'separate_cat_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'separate_cat',
			[
				'label'       => __( 'Choose Meta', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::blog_meta_list(),
				'default'     => [ 'category' ],
				'label_block' => true,
				'description' => __( 'Select any one separate meta item for the best view', 'raw-addons' ),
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

		$object->add_control(
			'different_cat_color',
			[
				'label'   => esc_html__( 'Different Category Color', 'raw-addons' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'thumb_meta_position',
			[
				'label'        => __( 'Thumb meta position', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'top'    => __( 'top', 'raw-addons' ),
					'center' => __( 'Center', 'raw-addons' ),
					'bottom' => __( 'bottom', 'raw-addons' ),
				],
				'condition'    => [
					'separate_meta_position' => 'in-thumb'
				],
				'prefix_class' => 'thumb-meta-',
				'default'      => 'top',
			]
		);

		$object->add_responsive_control(
			'separate_meta_alignment',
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
				'default'   => 'left',
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-card .separate-meta' => 'text-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'separate_cat_typography',
				'selector' => '{{WRAPPER}} .raw_addons-post-card .separate-meta .meta-inner',
			]
		);

		$object->add_control(
			'above_cat_margin',
			[
				'label'      => __( 'Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw_addons-post-card .separate-meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .raw_addons-post-card .separate-meta .meta-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .raw_addons-post-card .separate-meta .meta-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'separate_meta_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw_addons-post-card .separate-meta .meta-inner',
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
					'{{WRAPPER}} .raw_addons-post-card .separate-meta .meta-inner' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'separate_cat_link_color',
			[
				'label'     => __( 'Link Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-card .separate-meta .meta-inner a' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'separate_cat_bg',
			[
				'label'     => __( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .separate-meta .category-links a, {{WRAPPER}} .separate-meta .meta-inner:not(.category)' => 'background-color: {{VALUE}};border-color:{{VALUE}}',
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
					'{{WRAPPER}} .raw_addons-post-card .separate-meta .meta-inner a:hover' => 'color: {{VALUE}}',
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
					'readmore_visibility' => 'yes'
				]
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
				'selector' => '{{WRAPPER}} .raw_addons-post-card .entry-footer .btn',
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
					'{{WRAPPER}} .raw_addons-post-card .entry-footer' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .raw_addons-post-card .entry-footer .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .raw_addons-post-card .entry-footer .btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .raw_addons-post-card .entry-footer .btn' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'icon_color',
			[
				'label'     => __( 'Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-card .entry-footer .btn :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'readmore_bg',
			[
				'label'     => __( 'Background Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-card .entry-footer .btn' => 'background-color: {{VALUE}}',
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
					'{{WRAPPER}} .raw_addons-post-card .entry-footer .btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'icon_color_hover',
			[
				'label'     => __( 'Icon Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-card .entry-footer .btn:hover :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'readmore_bg_hover',
			[
				'label'     => __( 'Background Color:hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw_addons-post-card .entry-footer .btn:hover' => 'background-color: {{VALUE}}',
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
				'label'       => esc_html__( 'Flex Item Background', 'dowp-core' ),
				'description' => esc_html__( 'If the top flex-item has a background, you can modify its color for emphasis.', 'dowp-core' ),
				'selectors'   => [
					'{{WRAPPER}} .article-inner-wrapper' => '--flex-item-bg: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'flex_item_border',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Flex Item Border', 'dowp-core' ),
				'description' => esc_html__( 'If the top flex-item has a border, you can modify its border color.', 'dowp-core' ),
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
				'title' => esc_html__( 'Layout 4', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-4.svg' ) ),
			],
			'flex-5'  => [
				'title' => esc_html__( 'Layout 5', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-5.svg' ) ),
			],
			'flex-6'  => [
				'title' => esc_html__( 'Layout 6', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-6.svg' ) ),
			],
			'flex-7'  => [
				'title' => esc_html__( 'Layout 7', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-7.svg' ) ),
			],
			'flex-8'  => [
				'title' => esc_html__( 'Layout 8', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-8.svg' ) ),
			],
			'flex-9'  => [
				'title' => esc_html__( 'Layout 9', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-9.svg' ) ),
			],
			'flex-10' => [
				'title' => esc_html__( 'Layout 10', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-10.svg' ) ),
			],
			'flex-11' => [
				'title' => esc_html__( 'Layout 11', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-11.svg' ) ),
			],
			'flex-12' => [
				'title' => esc_html__( 'Layout 12', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-12.svg' ) ),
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
			'grid-1' => [
				'title' => esc_html__( 'Layout 1', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/grid-1.svg' ) ),
			],
			'grid-2' => [
				'title' => esc_html__( 'Layout 2', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/grid-2.svg' ) ),
			],
			'grid-3' => [
				'title' => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/grid-3.svg' ) ),
			],
			'list'   => [
				'title' => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/list-1.svg' ) ),
			],
			'list-2' => [
				'title' => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/list-2.svg' ) ),
			],
			'list-3' => [
				'title' => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/list-3.svg' ) ),
			],
		];
	}
}