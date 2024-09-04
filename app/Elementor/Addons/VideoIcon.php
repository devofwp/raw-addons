<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Addons;

use Elementor\Controls_Manager;
use Elementor\Modules\DynamicTags\Module as TagsModule;
use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * VideoIcon Class
 */
class VideoIcon extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->dowp_name = esc_html__( 'Video', 'raw-addons' );
		$this->dowp_base = 'dowp-video-icon';
		parent::__construct( $data, $args );
	}

	public function get_script_depends() {
		return [ 'dowp-magnific-popup' ];
	}

	public function get_style_depends() {
		return [ 'dowp-magnific-popup' ];
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'sec_general',
			[
				'label' => esc_html__( 'General', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => __( 'Video Style', 'raw-addons' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'icon-style1',
				'options' => [
					'icon-style1' => __( 'Video 01', 'raw-addons' ),
					'icon-style2' => __( 'Video 02', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'image',
			[
				'label'   => __( 'Choose Image', 'raw-addons' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'clip_path',
			[
				'label'   => esc_html__( 'Clip Path', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'default'                    => esc_html__( 'default', 'raw-addons' ),
					'clip-path clip-path-style1' => esc_html__( 'Clip Path Style 1', 'raw-addons' ),
					'clip-path clip-path-style2' => esc_html__( 'Clip Path Style 2', 'raw-addons' ),
					'clip-path clip-path-style3' => esc_html__( 'Clip Path Style 3', 'raw-addons' ),
					'clip-path clip-path-style4' => esc_html__( 'Clip Path Style 4', 'raw-addons' ),
					'clip-path clip-path-style5' => esc_html__( 'Clip Path Style 5', 'raw-addons' ),
					'clip-path clip-path-style6' => esc_html__( 'Clip Path Style 6', 'raw-addons' ),
				],
				'default' => 'default',
			]
		);

		$this->add_control(
			'video_url',
			[
				'label'       => __( 'Video URL', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [
					'active'     => true,
					'categories' => [
						TagsModule::POST_META_CATEGORY,
						TagsModule::URL_CATEGORY,
					],
				],
				'placeholder' => __( 'Enter your URL', 'raw-addons' ),
				'default'     => 'https://www.youtube.com/watch?v=1iIZeIy7TqM',
				'label_block' => true,
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'       => __( 'Button Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter button text', 'raw-addons' ),
				'default'     => __( 'Play Video', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_responsive_control(
			'wrap_height',
			[
				'label'      => __( 'Wrapper Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1000,
						'step' => 1,
					],
					'vh' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .dowp-video-icon-wrapper' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'text_align',
			[
				'label'     => __( 'Alignment', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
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
					'{{WRAPPER}} .dowp-video-icon-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => __( 'Horizontal Align', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'center',
				'options'   => [
					''              => __( 'Default', 'raw-addons' ),
					'flex-start'    => __( 'Start', 'raw-addons' ),
					'center'        => __( 'Center', 'raw-addons' ),
					'flex-end'      => __( 'End', 'raw-addons' ),
					'space-between' => __( 'Space Between', 'raw-addons' ),
					'space-around'  => __( 'Space Around', 'raw-addons' ),
					'space-evenly'  => __( 'Space Evenly', 'raw-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .dowp-video-icon-wrapper' => 'justify-content: {{VALUE}}; display:flex',
				],
			]
		);

		$this->end_controls_section();


		//Play Button Style
		$this->start_controls_section(
			'button_style',
			[
				'label' => esc_html__( 'Play Button Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'button_size',
			[
				'label'      => __( 'Button Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 3,
						'step' => 0.1,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 1,
				],
				'selectors'  => [
					'{{WRAPPER}} .dowp-video-icon-wrapper .icon-box' => 'transform: scale({{SIZE}});',
				],
			]
		);

		$this->add_control(
			'button_spacing',
			[
				'label'      => __( 'Button Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 0,
				],
				'selectors'  => [
					'{{WRAPPER}} .dowp-video-icon-wrapper .icon-box' => 'margin-right:{{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'dowp_animation_duration',
			[
				'label'     => __( 'Animation Duration', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 10,
				'step'      => 1,
				'default'   => '2',
				'selectors' => [
					'{{WRAPPER}} .icon-style1 .dowp-ripple-effect' => 'animation-duration:{{VALUE}}s;',
				],
				'condition' => [
					'layout' => [ 'icon-style1' ],
				],
			]
		);

		$this->start_controls_tabs(
			'button_style_tabs'
		);

		$this->start_controls_tab(
			'button_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-video-icon-wrapper .video-popup-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'icon_bg_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Background Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-video-icon-wrapper .video-popup-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'animation_border2_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Animate Border Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .icon-style2 .video-popup-icon .dowp-ripple-effect::before, {{WRAPPER}} .icon-style2 .video-popup-icon .dowp-ripple-effect::after' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'layout' => 'icon-style2'
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'button_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-video-icon-wrapper .video-popup-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'button_bg_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Background Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-video-icon-wrapper .video-popup-icon:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'animation_border2_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Animate Border Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .icon-style2 .video-popup-icon:hover .dowp-ripple-effect::before, {{WRAPPER}} .icon-style2 .video-popup-icon:hover .dowp-ripple-effect::after' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'layout' => 'icon-style2'
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'text_style',
			[
				'label'     => __( 'Text Style', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typography',
				'label'    => __( 'Text Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .dowp-video-icon-wrapper .button-text',
			]
		);

		$this->add_control(
			'text_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-video-icon-wrapper .button-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'text_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Hover Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-video-icon-wrapper .button-text:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'box_style',
			[
				'label' => esc_html__( 'Box Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .dowp-video-icon-wrapper'        => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
					'{{WRAPPER}} .dowp-video-icon-wrapper:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Overlay Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .dowp-video-icon-wrapper:before' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( "elementor/video-icon/style-1", $data );
	}

}