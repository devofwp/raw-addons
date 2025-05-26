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
				'label'     => __( 'Thumbnail Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'thumbnail_visibility' => 'on',
				],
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
					'layout' => [ 'list-1', 'list-2', 'list-3' ],
				],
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
					'layout' => [ 'list-1', 'list-2', 'list-3' ],
				],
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

}