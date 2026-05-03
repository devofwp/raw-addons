<?php
/**
 * PostGlobalSettings
 */

namespace TLPFoodMenu\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use TLPFoodMenu\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

/**
 * PostThumbnailTraits trait.
 */
trait PostThumbnailTraits {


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
				'label'     => __( 'Thumbnail Style', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'thumbnail_visibility' => 'on',
				],
			]
		);

		$this->add_control(
			'thumbnail_size',
			[
				'label'   => esc_html__( 'Image Size', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'large',
				'options' => Fns::image_size_lists(),
			]
		);

		if ( 'slider' !== $this->prefix ) {
			$this->add_control(
				'hide_images',
				[
					'label'   => __( 'Hide Images', 'tlp-food-menu' ),
					'type'    => Controls_Manager::SELECT,
					'options' => [
						'0'  => __( 'Select', 'tlp-food-menu' ),
						'1'  => __( 'All except first one', 'tlp-food-menu' ),
						'2'  => __( 'All except first two', 'tlp-food-menu' ),
						'3'  => __( 'All except first three', 'tlp-food-menu' ),
						'4'  => __( 'All except first four', 'tlp-food-menu' ),
						'5'  => __( 'All except first five', 'tlp-food-menu' ),
						'6'  => __( 'All except first six', 'tlp-food-menu' ),
						'7'  => __( 'All except first seven', 'tlp-food-menu' ),
						'8'  => __( 'All except first eight', 'tlp-food-menu' ),
						'9'  => __( 'All except first nine', 'tlp-food-menu' ),
						'10' => __( 'All except first ten', 'tlp-food-menu' ),

					],
					'default' => '0',
				]
			);
		}

		$this->add_control(
			'thumb_hover_effect',
			[
				'label'        => __( 'Thumb Hover Effect', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'zoon-in'                 => __( 'Zoon In', 'tlp-food-menu' ),
					'zoon-out'                => __( 'Zoon Out', 'tlp-food-menu' ),
					'blur-move move-to-right' => __( 'Blur Move Right', 'tlp-food-menu' ),
					'blur-move move-to-left'  => __( 'Blur Move Left', 'tlp-food-menu' ),
				],
				'prefix_class' => 'img-hover-',
				'default'      => '',
			]
		);

		$this->add_responsive_control(
			'image_gap_list',
			[
				'label'      => __( 'Image Gap', 'tlp-food-menu' ),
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
					'layout' => [ 'list-1', 'list-2', 'list-3' ],
				],
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label'      => __( 'Image Height Ratio', 'tlp-food-menu' ),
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
					'label'      => __( 'Big Image Height Ratio', 'tlp-food-menu' ),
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
				'label'      => __( 'Image Width', 'tlp-food-menu' ),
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
					'layout' => [ 'list-1', 'list-2', 'list-3' ],
				],
			]
		);

		$this->add_control(
			'thumb_box_radius',
			[
				'label'      => __( 'Thumbnail Radius', 'tlp-food-menu' ),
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
				'label' => __( 'Normal', 'foodmenu-core' ),
			]
		);
		$this->add_control(
			'video_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Color', 'foodmenu-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.foodmenu-popup-video, .slick-arrow)' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'video_icon_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Background', 'foodmenu-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.foodmenu-popup-video, .slick-arrow, .slick-dots button)' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background', 'tlp-food-menu' ),
					],
				],
				'exclude'        => [ 'image' ],
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail::before',
			]
		);

		$this->end_controls_tab();

		// Hover Style.
		$this->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => __( 'Hover', 'foodmenu-core' ),
			]
		);

		$this->add_control(
			'video_icon_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Color:hover', 'foodmenu-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.foodmenu-popup-video:hover, .slick-arrow:hover)' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'video_icon_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon BG:hover', 'foodmenu-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.foodmenu-popup-video:hover, .slick-arrow:hover, .slick-dots button:hover, .slick-active button)' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg_hover',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background:hover', 'tlp-food-menu' ),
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

}