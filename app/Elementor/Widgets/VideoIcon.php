<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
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
		$this->raw_addons_name = esc_html__( 'Video Button', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-video-icon';
		$this->raw_addons_icon = 'lucide-play';
		parent::__construct( $data, $args );
	}

	public function get_script_depends() {
		return [ 'raw-addons-main' ];
	}

	public function get_style_depends() {
		return [];
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->general_settings();
		$this->button_settings();
		$this->image_settings();
	}

	/**
	 * General Settings
	 * @return void
	 */
	protected function general_settings() {
		$this->start_controls_section(
			'sec_general',
			[
				'label' => esc_html__( 'General', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'style',
			[
				'label'        => __( 'Style', 'raw-addons' ),
				'description'  => esc_html__( 'Look of the pulsing ripple around the play button.', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'backgrounded',
				'options'      => [
					'backgrounded' => esc_html__( 'Backgrounded', 'raw-addons' ),
					'bordered'     => esc_html__( 'Bordered', 'raw-addons' ),
				],
				'prefix_class' => 'ripple-',
			]
		);


		$this->add_control(
			'video_url',
			[
				'label'       => __( 'Video URL', 'raw-addons' ),
				'description' => esc_html__( 'YouTube or Vimeo link. Plays in a popup; small screens open it directly.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your URL', 'raw-addons' ),
				'default'     => 'https://www.youtube.com/watch?v=1iIZeIy7TqM',
				'label_block' => true,
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'       => __( 'Button Text', 'raw-addons' ),
				'description' => esc_html__( 'Text shown next to the play button. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter button text', 'raw-addons' ),
				'label_block' => true,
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
					'{{WRAPPER}} .raw-addons-video-icon-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function image_settings() {
		$this->start_controls_section(
			'image_settings',
			[
				'label'     => esc_html__( 'Image Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'video',
				'label'          => __( 'Background Image', 'raw-addons' ),
				'types'          => [ 'classic' ],
				'fields_options' => [
					'background' => [
						'label'   => esc_html__( 'Choose Image', 'raw-addons' ),
					],
					'position' => [
						'default' => 'center center',
					],
					'size' => [
						'default' => 'cover',
					],
				],
				'exclude'        => [ 'gradient', 'video', 'color' ],
				'selector'       => '{{WRAPPER}} .raw-addons-video-icon-wrapper',
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'type'        => Controls_Manager::SLIDER,
				'label'       => esc_html__( 'Image Height', 'raw-addons' ),
				'description' => esc_html__( 'Height of the box when a background image is set.', 'raw-addons' ),
				'size_units'  => [ 'px', 'vh' ],
				'range'       => [
					'px' => [
						'min' => 100,
						'max' => 2000,
					],
					'vh' => [
						'min' => 5,
						'max' => 100,
					],
				],
				'condition'   => [
					'video_image[url]!' => ''
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-video-icon-wrapper.has-image' => 'height: {{SIZE}}{{UNIT}};',
				],
				'separator'   => 'before',
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-video-icon-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};overflow:hidden;',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'image_overlay',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay', 'raw-addons' ),
					],
				],
				'exclude'        => [ 'image' ],
				'selector'       => '{{WRAPPER}} .raw-addons-video-icon-wrapper.has-image::before',
				'condition'  => [
					'video_image[url]!' => ''
				],
			]
		);

		$this->add_group_control(
		    Group_Control_Border::get_type(),
		    [
		        'name'     => 'video-border',
		        'label'    => __( 'Video Border', 'raw-addons' ),
		        'selector' => '{{WRAPPER}} .raw-addons-video-icon-wrapper',
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Box_Shadow::get_type(),
		    [
		        'name' => 'video_box_shadow',
		        'selector' => '{{WRAPPER}} .raw-addons-video-icon-wrapper',
		    ]
		);

		$this->end_controls_section();
	}


	/**
	 * Button Settings
	 * @return void
	 */
	protected function button_settings() {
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
						'min'  => 30,
						'max'  => 300,
						'step' => 5,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-video-icon-wrapper .video-popup-icon' => 'width:{{SIZE}}px;height:{{SIZE}}px;',
				],
			]
		);

		$this->add_control(
			'button_icon',
			[
				'label' => esc_html__( 'Choose Icon', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to use the default play icon.', 'raw-addons' ),
				'type' => \Elementor\Controls_Manager::ICONS,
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
				'label'     => esc_html__( 'Play Icon Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-video-icon-wrapper .video-popup-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'icon_bg_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Background', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-video-icon-wrapper .video-popup-icon' => 'background-color: {{VALUE}}',
				],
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
				'label'     => esc_html__( 'Play Icon Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-video-icon-wrapper .video-popup-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'button_bg_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Background Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-video-icon-wrapper .video-popup-icon:hover' => 'background-color: {{VALUE}}',
				],
			]
		);


		$this->end_controls_tab();


		$this->add_control(
			'ripple_style',
			[
				'label'     => __( 'Ripple Style', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);


		$this->add_control(
			'ripple_circle_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Ripple Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}}.ripple-backgrounded .ripple-circle' => '--rippleColor: {{VALUE}}',
					'{{WRAPPER}}.ripple-bordered .video-popup-icon' => '--rippleColor2: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tabs();


		$this->add_control(
			'text_style',
			[
				'label'     => __( 'Text Style', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'button_text!' => ''
				]
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'      => 'content_typography',
				'label'     => __( 'Text Typography', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-video-icon-wrapper .button-text',
				'condition' => [
					'button_text!' => ''
				]
			]
		);

		$this->add_control(
			'text_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-video-icon-wrapper .button-text' => 'color: {{VALUE}}',
				],
				'condition' => [
					'button_text!' => ''
				]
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