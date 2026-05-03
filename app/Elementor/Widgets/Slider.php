<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Utils;
use TLPFoodMenu\Abstracts\ElementorBase;
use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Traits\ButtonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Button Class
 */
class Slider extends ElementorBase {

	use ButtonTraits;

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_name = esc_html__( 'Slider', 'tlp-food-menu' );
		$this->foodmenu_base = 'foodmenu-slider';
		new Button();
		parent::__construct( $data, $args );
	}

	public function get_keywords() {
		return [ 'carousel', 'slider' ];
	}

	public function get_style_depends() {
		return [ 'swiper' ];
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->general_settings();
		$this->slider_settings();
		$this->subtitle_style();
		$this->title_style();
		$this->description_style();
		$this->button_settings();
		$this->slider_style();
	}

	/**
	 * General Settings
	 *
	 * @return void
	 */
	protected function general_settings() {
		$this->start_controls_section(
			'section_general_slider',
			[
				'label' => __( 'General', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'slider_source',
			[
				'label'   => esc_html__( 'Slider Source', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'custom' => esc_html__( 'Custom Slider', 'tlp-food-menu' ),
					'posts'  => esc_html__( 'Posts', 'tlp-food-menu' ),
				],
				'default' => 'custom',
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'slider_image',
			[
				'label'   => __( 'Upload Image', 'tlp-food-menu' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => Utils::get_placeholder_image_src() ],
			]
		);
		$repeater->add_control(
			'slider_video',
			[
				'label'      => __( 'Upload Video (if needed)', 'tlp-food-menu' ),
				'type'       => Controls_Manager::MEDIA,
				'media_type' => [ 'video' ],
			]
		);

		$repeater->add_control(
			'slider_subtitle',
			[
				'label'       => __( 'Subtitle', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Upgrade your wardrobe with trendy outfits', 'tlp-food-menu' ),
				'label_block' => true,
				'rows'        => 4,
			]
		);

		$repeater->add_control(
			'slider_title',
			[
				'label'       => __( 'Title', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => 'Discover the latest <br><span>fashion trends</span>',
				'label_block' => true,
				'rows'        => 2,
			]
		);

		$repeater->add_control(
			'slider_description',
			[
				'label'       => __( 'Description', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => 'Explore our newest collection with stylish designs, premium quality, <br>and unbeatable prices. Shop now and redefine your look today!',
				'label_block' => true,
				'rows'        => 4,
			]
		);

		$repeater->add_control(
			'slider_link',
			[
				'label'       => __( 'Button Link', 'tlp-food-menu' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => __( 'https://your-link.com', 'tlp-food-menu' ),
				'show_label'  => false,
			]
		);

		$repeater->add_control(
			'slider_animation',
			[
				'label'     => __( 'Additional Settings', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$repeater->add_responsive_control(
			'slider_container_width',
			[
				'label'      => __( 'Container Max Width', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 3400,
					],
				],
				'selectors'  => [ '{{WRAPPER}} .slider-inner-wrapper .container' => 'max-width: {{SIZE}}{{UNIT}};' ],
			]
		);

		$repeater->add_responsive_control(
			'slider_content_width',
			[
				'label'      => __( 'Content Max Width', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 3400,
					],
				],
				'selectors'  => [ '{{WRAPPER}} .slider-inner-wrapper .slider-content-wrap' => 'max-width: {{SIZE}}{{UNIT}};' ],
			]
		);

		// Title Animation

		$repeater->add_control(
			'slider_title_popover_toggle',
			[
				'label'        => __( 'Animation Settings', 'tlp-food-menu' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => __( 'Default', 'tlp-food-menu' ),
				'label_on'     => __( 'Custom', 'tlp-food-menu' ),
				'return_value' => 'yes',
				'classes'      => 'should-inline-popover',
			]
		);
		$repeater->start_popover();
		$repeater->add_control(
			'slider_bg_animation',
			[
				'label'   => __( 'Background Animation', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'zoom-in',
				'options' => [
					'zoom-in'  => __( 'Zoom In', 'tlp-food-menu' ),
					'zoom-out' => __( 'Zoom Out', 'tlp-food-menu' ),
					''         => __( 'None', 'tlp-food-menu' ),
				],
			]
		);
		$this->animation_settings( $repeater, 'Sub Title', 300 );
		$this->animation_settings( $repeater, 'Title', 500 );
		$this->animation_settings( $repeater, 'Description', 700 );
		$this->animation_settings( $repeater, 'Button', 900 );

		$repeater->end_popover();

		$repeater->add_control( 'hr2', [ 'type' => Controls_Manager::DIVIDER ] );

		$repeater->add_control(
			'text_align',
			[
				'label'     => __( 'Text Align', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'elementor' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'elementor' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => 'left',
				'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}} .slider-inner-wrapper' => 'text-align: {{VALUE}};' ],
			]
		);

		$repeater->add_responsive_control(
			'islider_h_align',
			[
				'label'     => __( 'Horizontal Align', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'elementor' ),
						'icon'  => 'eicon-align-start-h',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-align-center-h',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'elementor' ),
						'icon'  => 'eicon-align-end-h',
					],
				],
				'toggle'    => true,
				'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}} .container .row' => 'justify-content: {{VALUE}}' ],
			]
		);

		$repeater->add_responsive_control(
			'slider_v_align',
			[
				'label'     => __( 'Vertical Align', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'elementor' ),
						'icon'  => 'eicon-align-start-v',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-align-center-v',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'elementor' ),
						'icon'  => 'eicon-align-end-v',
					],
				],
				'toggle'    => true,
				'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}} .slider-inner-wrapper' => 'justify-content: {{VALUE}}' ],
			]
		);

		$repeater->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg',
				'label'          => esc_html__( 'Overlay Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient', 'video' ],
				'selector'       => '{{WRAPPER}} {{CURRENT_ITEM}} .slider-inner-wrapper .overlay',
				// 'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [ 'label' => esc_html__( 'Background', 'tlp-food-menu' ) ],
					'color'      => [ 'label' => 'Background Color' ],
					'color_b'    => [ 'label' => 'Background Color 2' ],
				],
			]
		);

		$this->add_control(
			'sliders',
			[
				'label'       => __( 'Slider Items', 'tlp-food-menu' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'slider_subtitle'    => __( 'Upgrade your wardrobe with trendy outfits', 'tlp-food-menu' ),
						'slider_title'       => 'Discover the latest <br><span>fashion trends</span>',
						'slider_description' => 'Explore our newest collection with stylish designs, premium quality, <br>and unbeatable prices. Shop now and redefine your look today!',
					],
					[
						'slider_subtitle'    => __( 'Adventure starts with high-quality gear', 'tlp-food-menu' ),
						'slider_title'       => 'Explore the great <br><span>outdoors today</span>',
						'slider_description' => 'Get ready for your next adventure with durable, weather-resistant, and stylish gear. <br>Discover top-quality equipment built for explorers.',
					],
				],
				'title_field' => '{{{ slider_title }}}',
			]
		);

		$this->add_control(
			'animation_overflow',
			[
				'label'     => __( 'Animation Overflow', 'tlp-food-menu' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'inherit',
				'options'   => [
					'hidden'  => __( 'Hidden', 'tlp-food-menu' ),
					'inherit' => __( 'None', 'tlp-food-menu' ),
				],
				'selectors' => [ '{{WRAPPER}} .foodmenu-animate-wrap' => 'overflow: {{VALUE}}' ],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Image_Size::get_type(),
			[
				'name'    => 'thumbnail',
				'default' => 'full',
				'exclude' => [ 'custom' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Additional Options
	 *
	 * @return void
	 */
	protected function slider_settings() {
		$this->start_controls_section(
			'section_additional_options',
			[
				'label' => __( 'Slider Options', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'style',
			[
				'label'   => __( 'Style', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default'  => __( 'Default', 'tlp-food-menu' ),
					'parallax' => __( 'Parallax', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_control(
			'navigation',
			[
				'label'   => __( 'Navigation', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'arrows',
				'options' => [
					'both'   => __( 'Arrows and Dots', 'tlp-food-menu' ),
					'arrows' => __( 'Arrows', 'tlp-food-menu' ),
					'dots'   => __( 'Dots', 'tlp-food-menu' ),
					'none'   => __( 'None', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_responsive_control(
			'slider_height',
			[
				'label'      => __( 'Slider Height', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1000,
						'step' => 5,
					],
					'vh' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 600,
				],
				'selectors'  => [ '{{WRAPPER}} .foodmenu-swiper-slider .swiper-slide' => 'height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'slider_padding',
			[
				'label'      => __( 'Slider Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .foodmenu-slider-wrapper .slider-inner-wrapper .container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'effect',
			[
				'label'   => __( 'Effect', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'slide',
				'options' => [
					'slide' => __( 'Slide', 'tlp-food-menu' ),
					'fade'  => __( 'Fade', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_control(
			'slidesPerView',
			[
				'label'   => __( 'slidesPerView', 'tlp-food-menu' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 1,
			]
		);

		$this->add_control(
			'spaceBetween',
			[
				'label'   => __( 'spaceBetween', 'tlp-food-menu' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 0,
			]
		);

		$this->add_control(
			'direction',
			[
				'label'     => __( 'Direction', 'tlp-food-menu' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'horizontal',
				'options'   => [
					'horizontal' => __( 'Horizontal', 'tlp-food-menu' ),
					'vertical'   => __( 'Vertical', 'tlp-food-menu' ),
				],
				'condition' => [
					'style!' => 'parallax',
					'effect' => 'slide',
				],
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'   => __( 'Autoplay', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'yes',
				'options' => [
					'yes' => __( 'Yes', 'tlp-food-menu' ),
					'no'  => __( 'No', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'       => __( 'Pause on Hover', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'yes',
				'options'     => [
					'yes' => __( 'Yes', 'tlp-food-menu' ),
					'no'  => __( 'No', 'tlp-food-menu' ),
				],
				'condition'   => [ 'autoplay' => 'yes' ],
				'render_type' => 'none',
			]
		);

		$this->add_control(
			'pause_on_interaction',
			[
				'label'     => __( 'Pause on Interaction', 'tlp-food-menu' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'yes',
				'options'   => [
					'yes' => __( 'Yes', 'tlp-food-menu' ),
					'no'  => __( 'No', 'tlp-food-menu' ),
				],
				'condition' => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'       => __( 'Autoplay Speed', 'tlp-food-menu' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 5000,
				'condition'   => [ 'autoplay' => 'yes' ],
				'render_type' => 'none',
			]
		);

		// Loop requires a re-render so no 'render_type = none'
		$this->add_control(
			'infinite',
			[
				'label'   => __( 'Infinite Loop', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'yes',
				'options' => [
					'yes' => __( 'Yes', 'tlp-food-menu' ),
					'no'  => __( 'No', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_control(
			'speed',
			[
				'label'       => __( 'Animation Speed', 'tlp-food-menu' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 500,
				'render_type' => 'none',
			]
		);

		$this->add_control(
			'gallery_setting',
			[
				'label' => __( 'Gallery Settings', 'tlp-food-menu' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'enable_gallery',
			[
				'label'        => esc_html__( 'Enable Gallery?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'gallery_position',
			[
				'label'        => esc_html__( 'Gallery Position', 'neeon-core' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'left-bottom'    => esc_html__( 'Left Bottom', 'neeon-core' ),
					'center-bottom'  => esc_html__( 'Center Bottom', 'neeon-core' ),
					'right-bottom'   => esc_html__( 'Right Bottom', 'neeon-core' ),
					'left-top'       => esc_html__( 'Left Top', 'neeon-core' ),
					'center-top'     => esc_html__( 'Center Top', 'neeon-core' ),
					'right-top'      => esc_html__( 'Right Top', 'neeon-core' ),
					'left-center'    => esc_html__( 'Left Center', 'neeon-core' ),
					'right-center'   => esc_html__( 'Right Center', 'neeon-core' ),
					'left-center-h'  => esc_html__( 'Left Center (horizontal)', 'neeon-core' ),
					'right-center-h' => esc_html__( 'Right Center (horizontal)', 'neeon-core' ),
				],
				'condition'    => [
					'enable_gallery' => 'yes',
				],
				'default'      => 'left-bottom',
				'prefix_class' => 'gallery-position-',
				'render_type'  => 'template',
			]
		);

		$this->add_control(
			'gallerySlidesPerView',
			[
				'label'     => __( 'Slider per view', 'tlp-food-menu' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 3,
				'condition' => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->add_control(
			'gallerySpaceBetween',
			[
				'label'     => __( 'Space between', 'tlp-food-menu' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 10,
				'condition' => [
					'enable_gallery' => 'yes',
				],
			]
		);
		$this->add_control(
			'centeredSlides',
			[
				'label'        => esc_html__( 'Centered Slides?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'gallery_offset',
			[
				'label'      => esc_html__( 'Offset', 'tlp-food-menu' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 300,
						'step' => 5,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-swiper-gallery-wrapper' => 'padding: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'nagative_gallery_offset',
			[
				'label'      => esc_html__( 'Negative Offset', 'tlp-food-menu' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 300,
						'step' => 5,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-swiper-gallery-wrapper > div' => 'margin: -{{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'gallery_img_width',
			[
				'label'      => __( 'Slide Width', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [
					'unit' => 'px',
					'size' => 80,
				],
				'range'      => [
					'px' => [
						'min'  => 30,
						'max'  => 300,
						'step' => 1,
					],
				],
				'condition'  => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'gallery_img_height',
			[
				'label'      => __( 'Slide Height', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [
					'unit' => 'px',
					'size' => 80,
				],
				'range'      => [
					'px' => [
						'min'  => 30,
						'max'  => 300,
						'step' => 1,
					],
				],
				'condition'  => [
					'enable_gallery'    => 'yes',
					'gallery_position!' => [ 'left-center-h', 'right-center-h' ],
				],
			]
		);

		$this->add_control(
			'gallery_radius',
			[
				'label'      => esc_html__( 'Radius', 'tlp-food-menu' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-swiper-gallery-wrapper :is(.slider-inner-wrap, .image-wrapper)' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs(
			'gallery_tabs',
			[
				'condition' => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->start_controls_tab(
			'gallery_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'gallery_opacity',
			[
				'label'      => esc_html__( 'Opacity', 'tlp-food-menu' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-swiper-gallery-wrapper .slider-inner-wrap' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_control(
			'gallery_scale',
			[
				'label'      => esc_html__( 'Scale', 'tlp-food-menu' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0.5,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-swiper-gallery-wrapper .image-wrapper' => 'transform:scale({{SIZE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'gallery_border',
				'label'    => __( 'Icon Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-swiper-gallery-wrapper .slider-inner-wrap',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'gallery_active_tab',
			[
				'label' => __( 'Active', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'gallery_opacity_h',
			[
				'label'      => esc_html__( 'Active Opacity', 'tlp-food-menu' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-swiper-gallery-wrapper .swiper-slide-active .slider-inner-wrap' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_control(
			'gallery_scale_h',
			[
				'label'      => esc_html__( 'Active Scale', 'tlp-food-menu' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0.5,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-swiper-gallery-wrapper .swiper-slide-active .image-wrapper' => 'transform:scale({{SIZE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'gallery_border_h',
				'label'    => __( 'Active Icon Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-swiper-gallery-wrapper .swiper-slide-active .slider-inner-wrap',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function title_style() {
		$this->start_controls_section(
			'title_style',
			[
				'label' => __( 'Title Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => __( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-slider-wrapper .slider_title_wrap h2',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => __( 'Title Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .slider_title_wrap h2' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'title_color_2',
			[
				'label'     => __( 'Title Color - 2', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .slider_title_wrap h2 span' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'title_margin_bottom',
			[
				'label'      => __( 'Margin Bottom', 'tlp-food-menu' ),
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
					'size' => 15,
				],
				'selectors'  => [ '{{WRAPPER}} .foodmenu-slider-wrapper .slider_title_wrap' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function subtitle_style() {
		$this->start_controls_section(
			'subtitle_style',
			[
				'label' => __( 'Sub Title Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => __( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-slider-wrapper .slider_sub_title_wrap h4',
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label'     => __( 'Sub Title Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .slider_sub_title_wrap h4' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'subtitle_spacing',
			[
				'label'      => __( 'Spacing', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .foodmenu-slider-wrapper .slider_sub_title_wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}' ],
				'default'    => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$this->end_controls_section();
	}

	protected function description_style() {
		$this->start_controls_section(
			'description_style',
			[
				'label' => __( 'Description Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'description_typography',
				'label'    => __( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-slider-wrapper .slider_description',
			]
		);

		$this->add_control(
			'description_color',
			[
				'label'     => __( 'Description Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .slider_description' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'description_spacing',
			[
				'label'      => __( 'Spacing', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .foodmenu-slider-wrapper .slider_description_wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}' ],
				'default'    => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Button Settings
	 *
	 * @return void
	 */
	protected function button_settings() {
		$this->start_controls_section(
			'button_settings',
			[
				'label' => esc_html__( 'Button Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->traits_btn_layout( $this );
		$this->add_control(
			'button_style',
			[
				'label'     => __( 'Button Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->traits_btn_settings( $this );
		$this->add_control(
			'button_icon_style',
			[
				'label'     => __( 'Icon Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->traits_btn_icon_settings( $this );

		$this->end_controls_section();
	}

	protected function slider_style() {
		$this->start_controls_section(
			'slider_style',
			[
				'label'     => __( 'Carousel Settings', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'navigation' => [ 'arrows', 'dots', 'both' ] ],
			]
		);

		$this->add_control(
			'heading_style_arrows',
			[
				'label'     => __( 'Arrows', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_control(
			'arrow_visibility',
			[
				'label'     => __( 'Arrow Visibility', 'tlp-food-menu' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'visible-always',
				'options'   => [
					'visible-always'   => __( 'Always Visible', 'tlp-food-menu' ),
					'visible-on-hover' => __( 'Visible on hover', 'tlp-food-menu' ),
				],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_responsive_control(
			'arrow_position',
			[
				'label'      => __( 'Arrow Position', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 300,
						'max'  => 300,
						'step' => 5,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .elementor-swiper-button-prev' => 'left: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .elementor-swiper-button-next' => 'right: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_responsive_control(
			'arrows_size',
			[
				'label'     => __( 'Font Size', 'tlp-food-menu' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 15,
						'max' => 60,
					],
				],
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .elementor-swiper-button' => 'font-size: {{SIZE}}{{UNIT}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_responsive_control(
			'arrows_width_height',
			[
				'label'     => __( 'Width / Height', 'tlp-food-menu' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 30,
						'max' => 100,
					],
				],
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .elementor-swiper-button' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_responsive_control(
			'arrows_radius',
			[
				'label'     => __( 'Border Radius', 'tlp-food-menu' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .elementor-swiper-button' => 'border-radius: {{SIZE}}{{UNIT}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->start_controls_tabs( 'arrow_style_tabs' );

		$this->start_controls_tab( 'arrow_style_normal_tab', [ 'label' => __( 'Normal', 'tlp-food-menu' ) ] );

		$this->add_control(
			'arrows_color',
			[
				'label'     => __( 'Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .elementor-swiper-button' => 'color: {{VALUE}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_control(
			'arrows_bg_color',
			[
				'label'     => __( 'Background Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .elementor-swiper-button' => 'background-color: {{VALUE}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'border',
				'label'     => __( 'Arrow Border', 'tlp-food-menu' ),
				'selector'  => '{{WRAPPER}} .foodmenu-slider-wrapper .elementor-swiper-button',
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'arrow_style_hover_tab', [ 'label' => __( 'Hover', 'tlp-food-menu' ) ] );

		$this->add_control(
			'arrows_color_hover',
			[
				'label'     => __( 'Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .elementor-swiper-button:hover' => 'color: {{VALUE}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_control(
			'arrows_bg_color_hover',
			[
				'label'     => __( 'Background Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .foodmenu-slider-wrapper .elementor-swiper-button:hover' => 'background-color: {{VALUE}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'border_hover',
				'label'     => __( 'Arrow Border', 'tlp-food-menu' ),
				'selector'  => '{{WRAPPER}} .foodmenu-slider-wrapper .elementor-swiper-button:hover',
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'heading_style_dots',
			[
				'label'     => __( 'Dots', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [ 'navigation' => [ 'dots', 'both' ] ],
			]
		);

		$this->add_control(
			'dots_position',
			[
				'label'        => __( 'Position', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'outside',
				'options'      => [
					'outside' => __( 'Outside', 'tlp-food-menu' ),
					'inside'  => __( 'Inside', 'tlp-food-menu' ),
				],
				'prefix_class' => 'elementor-pagination-position-',
				'condition'    => [ 'navigation' => [ 'dots', 'both' ] ],
			]
		);

		$this->add_control(
			'dots_size',
			[
				'label'     => __( 'Size', 'tlp-food-menu' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 5,
						'max' => 25,
					],
				],
				'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ],
				'condition' => [ 'navigation' => [ 'dots', 'both' ] ],
			]
		);

		$this->add_control(
			'dots_color',
			[
				'label'     => __( 'Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet' => 'background: {{VALUE}};' ],
				'condition' => [ 'navigation' => [ 'dots', 'both' ] ],
			]
		);

		$this->end_controls_section();
	}

	protected function animation_settings( $context, $title, $delay = '0' ) {
		$id    = strtolower( str_replace( ' ', '_', $title ) );
		$class = '.slider_' . $id . '_wrap .has-animation';

		$context->add_control(
			'title_of_' . $id,
			[
				'label'     => sprintf(
					// translators: %s is the animation type title.
					esc_html__( '%s Animation', 'tlp-food-menu' ),
					$title
				),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		if ( 'Button' !== $title ) {
			$context->add_control(
				'split_words_' . $id,
				[
					'label'        => esc_html__( 'Split words', 'tlp-food-menu' ),
					'type'         => Controls_Manager::SWITCHER,
					'label_on'     => __( 'On', 'tlp-food-menu' ),
					'label_off'    => __( 'Off', 'tlp-food-menu' ),
					'default'      => false,
					'return_value' => 'yes',
				]
			);
		}

		$context->add_control(
			'animi_' . $id,
			[
				'label'              => sprintf( esc_html__( 'Animation', 'tlp-food-menu' ), $title ),
				'type'               => Controls_Manager::ANIMATION,
				'frontend_available' => true,
				'render_type'        => 'template',
				'default'            => 'fadeInUp',
				'label_block'        => false,
			]
		);

		$context->add_control(
			'duration_' . $id,
			[
				'label'       => esc_html__( 'Speed', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'1250' => esc_html__( 'Default (1250ms)', 'tlp-food-menu' ),
					'500'  => esc_html__( 'Faster (500ms)', 'tlp-food-menu' ),
					'750'  => esc_html__( 'Fast (750ms)', 'tlp-food-menu' ),
					'1500' => esc_html__( 'Slow (1500ms)', 'tlp-food-menu' ),
					'2000' => esc_html__( 'Slower (2000ms)', 'tlp-food-menu' ),
					'3000' => esc_html__( 'Very Slow (3000ms)', 'tlp-food-menu' ),
					'4000' => esc_html__( '3000ms', 'tlp-food-menu' ),
					'5000' => esc_html__( '5000ms', 'tlp-food-menu' ),
				],
				'render_type' => 'template',
				'default'     => '500',
				'selectors'   => [ "{{WRAPPER}} {{CURRENT_ITEM}} $class" => 'animation-duration: {{VALUE}}ms' ],
			]
		);

		$context->add_control(
			'delay' . $id,
			[
				'label'       => esc_html__( 'Delay', 'tlp-food-menu' ) . ' (ms)',
				'type'        => Controls_Manager::NUMBER,
				'default'     => $delay,
				'min'         => 0,
				'step'        => 100,
				'render_type' => 'template',
				'selectors'   => [ "{{WRAPPER}} {{CURRENT_ITEM}} $class" => 'animation-delay: {{VALUE}}ms' ],
			]
		);
	}


	protected function slider_image_video( $slide, $data, $imgsize = '' ) {
		$media = $slide['slider_image'];
		$video = $slide['slider_video'];
		if ( isset( $media['id'] ) || isset( $video['id'] ) ) {
			$mime_type  = get_post_mime_type( $video['id'] );
			$thumb_size = $imgsize ?: $data['thumbnail_size'];
			$image      = wp_get_attachment_image_url( $media['id'], $thumb_size );
			if ( ! $image ) {
				$image = $media['url'];
			}
			?>
			<div class="image-wrapper <?php echo esc_attr( $slide['slider_bg_animation'] ); ?>"
				 style="background-image:url(<?php echo esc_url( $image ); ?>)">
				<?php
				if ( strpos( $mime_type, 'video/' ) === 0 ) {
					$video_url = $video['url'] ?? '';
					?>
					<video autoplay muted loop class="slider-video">
						<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
					</video>
				<?php } ?>
			</div>
			<?php
		}
	}

	protected function slider_subtitle( $slide ) {
		$sub_title_animation = ! empty( $slide['animi_sub_title'] ) ? 'has-animation' : '';

		if ( $slide['slider_subtitle'] ) :
			?>
			<div class="slider_sub_title_wrap foodmenu-animate-wrap">
				<?php if ( $slide['split_words_title'] !== 'yes' ) : ?>
					<div class="slider_sub_title slider-content-item <?php echo esc_attr( $sub_title_animation ); ?>"
						 data-animation="<?php echo esc_attr( $slide['animi_sub_title'] ); ?>">
						<?php echo $slide['slider_subtitle']; ?></div>
				<?php else : ?>
					<div class="slider_sub_title">
						<?php
						$sub_title      = wp_strip_all_tags( $slide['slider_subtitle'] );
						$animi_duration = $slide['duration_sub_title'];
						$split_subtitle = $this->custom_split_with_space_after( $sub_title );
						$total_split    = $animi_duration / count( $split_subtitle );

						foreach ( $split_subtitle as $i => $char ) {
							printf( "<div class='slider-content-item %s' data-animation='%s' style='display:inline-block; %s'>%s</div>", esc_attr( $sub_title_animation ), esc_attr( $slide['animi_sub_title'] ), esc_attr( 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms' ), str_replace( ' ', '&nbsp;', esc_html( $char ) ) );
						}
						?>
					</div>
				<?php endif ?>
			</div>
			<?php
		endif;
	}

	protected function slider_title_render( $slide ) {
		$title_animation = ! empty( $slide['animi_title'] ) ? 'has-animation' : '';
		if ( $slide['slider_title'] ) :
			?>
			<div class="slider_title_wrap foodmenu-animate-wrap">
				<?php if ( $slide['split_words_title'] !== 'yes' ) : ?>
					<h2 class="slider_title slider-content-item <?php echo esc_attr( $title_animation ); ?>"
						data-animation="<?php echo esc_attr( $slide['animi_title'] ); ?>">
						<?php echo $slide['slider_title']; ?>
					</h2>
				<?php else : ?>
					<h2 class="slider_title">
						<?php
						$title          = wp_strip_all_tags( $slide['slider_title'] );
						$animi_duration = $slide['duration_title'];
						$split_title    = $this->custom_split_with_space_after( $title );
						$total_split    = $animi_duration / count( $split_title );

						foreach ( $split_title as $i => $char ) {
							printf( "<div class='slider-content-item %s' data-animation='%s' style='display:inline-block; %s'>%s</div>", esc_attr( $title_animation ), esc_attr( $slide['animi_title'] ), esc_attr( 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms' ), str_replace( ' ', '&nbsp;', esc_html( $char ) ) );
						}
						?>
					</h2>
				<?php endif ?>
			</div>
			<?php
		endif;
	}

	protected function slider_description( $slide ) {
		$description_animation = ! empty( $slide['animi_description'] ) ? 'has-animation' : '';

		if ( $slide['slider_description'] ) :
			?>
			<div class="slider_description_wrap foodmenu-animate-wrap">

				<?php if ( $slide['split_words_description'] !== 'yes' ) : ?>
					<div class="slider_description slider-content-item <?php echo esc_attr( $description_animation ); ?>"
						 data-animation="<?php echo esc_attr( $slide['animi_description'] ); ?>">
						<?php echo $slide['slider_description']; ?></div>

				<?php else : ?>
					<div class="slider_description">
						<?php
						$description       = wp_strip_all_tags( $slide['slider_description'] );
						$animi_duration    = $slide['duration_description'];
						$split_description = $this->custom_split_with_space_after( $description );
						$total_split       = $animi_duration / count( $split_description );

						foreach ( $split_description as $i => $char ) {
							printf( "<div class='slider-content-item %s' data-animation='%s' style='display:inline-block; %s'>%s</div>", esc_attr( $description_animation ), esc_attr( $slide['animi_description'] ), esc_attr( 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms' ), str_replace( ' ', '&nbsp;', esc_html( $char ) ) );
						}
						?>
					</div>
				<?php endif ?>
			</div>
			<?php
		endif;
	}

	protected function slider_button( $slide, $data ) {
		$target   = $slide['slider_link']['is_external'] ? ' target="_blank"' : '';
		$nofollow = $slide['slider_link']['nofollow'] ? ' rel="nofollow"' : '';
		$btn_link = $slide['slider_link']['url'] ?: '#';

		$btn_animation = ! empty( $slide['animi_button'] ) ? 'has-animation' : '';
		if ( $data['button_text'] ) :
			?>
			<div class="slider_button_wrap foodmenu-animate-wrap">
				<div class="slider_button slider-content-item <?php echo esc_attr( $btn_animation ); ?>"
					 data-animation="<?php echo esc_attr( $slide['animi_button'] ); ?>"
					 href="<?php echo esc_url( $btn_link ); ?>" <?php echo $target . $nofollow; ?>>
					<?php $this->traits_btn_render( $data ); ?>
				</div>
			</div>
			<?php
		endif;
	}

	/**
	 * Render
	 *
	 * @return void
	 */
	protected function render() {
		$data        = $this->get_settings();
		$slide_count = count( $data['sliders'] );
		$style       = $data['style'];

		$speed       = intval( $data['speed'] );
		$swiper_data = [
			'effect'            => $data['effect'], // 'slide' | 'fade' | 'cube' | 'coverflow' | 'flip'
			'speed'             => $speed,
			'pauseOnMouseEnter' => true,
			'slidesPerView'     => $data['slidesPerView'],
			'spaceBetween'      => $data['spaceBetween'],
			'touchRatio'        => 0.3,
			'direction'         => 'horizontal',
		];

		if ( 'parallax' === $style ) {
			$swiper_data['parallax']   = true;
			$swiper_data['touchRatio'] = 0.2;
		}

		if ( $data['infinite'] == 'yes' ) {
			$swiper_data['loop']         = true;
			$swiper_data['loopedSlides'] = min( $slide_count, 6 );
		}

		if ( 'yes' == $data['autoplay'] ) {
			$swiper_data['autoplay'] = [
				'delay'             => $data['autoplay_speed'],
				'pauseOnMouseEnter' => $data['pause_on_hover'] == 'yes', // 'disableOnInteraction' => $data['pause_on_interaction'] == 'yes' ? true : false,
			];
		}

		$show_dots   = ( in_array( $data['navigation'], [ 'dots', 'both' ] ) );
		$show_arrows = ( in_array( $data['navigation'], [ 'arrows', 'both' ] ) );

		$slides_count   = count( $data['sliders'] );
		$slider_option  = json_encode( $swiper_data );
		$slider_classes = Fns::class_list(
			[
				$data['arrow_visibility'],
				'slider-style-' . $style,
			]
		);

		?>
		<div class="foodmenu-main-slider-wrapper">


		<div class="foodmenu-slider-wrapper swiper-container foodmenu-swiper-slider <?php echo esc_attr( $slider_classes ); ?>"
			 data-options="<?php echo esc_js( $slider_option ); ?>">
			<div class="foodmenu-slider swiper-wrapper">
				<?php
				if ( $data['sliders'] ) :
					foreach ( $data['sliders'] as $slide ) :
						// BG Animation
						?>
						<div class="swiper-slide elementor-repeater-item-<?php echo esc_attr( $slide['_id'] ); ?>">

							<div class="slider-inner-wrapper">
								<div class="overlay"></div>

								<?php $this->slider_image_video( $slide, $data ); ?>

								<div class="container">
									<div class="row">
										<div class="col-md-12 slider-content-wrap">
											<?php $this->slider_subtitle( $slide ); ?>
											<?php $this->slider_title_render( $slide ); ?>
											<?php $this->slider_description( $slide ); ?>
											<?php $this->slider_button( $slide, $data ); ?>
										</div>
									</div>

								</div>

							</div>

						</div>
						<?php
					endforeach;
				endif;
				?>
			</div>

			<?php if ( 1 < $slides_count ) : ?>
				<?php if ( $show_dots ) : ?>
					<div class="swiper-pagination"></div>
				<?php endif; ?>
				<?php if ( $show_arrows ) : ?>
					<div class="elementor-swiper-button elementor-swiper-button-prev rt-prev">
						<i class="eicon-chevron-left" aria-hidden="true"></i>
						<span class="elementor-screen-only"><?php _e( 'Previous', 'elementor' ); ?></span>
					</div>
					<div class="elementor-swiper-button elementor-swiper-button-next rt-next">
						<i class="eicon-chevron-right" aria-hidden="true"></i>
						<span class="elementor-screen-only"><?php _e( 'Next', 'elementor' ); ?></span>
					</div>
				<?php endif; ?>
			<?php endif; ?>

		</div>


		<!-- Gallery -->

		<?php
		$this->gallery_slider( $data );
	}

	public function gallery_slider( $data ) {
		if ( 'yes' !== $data['enable_gallery'] ) {
			return;
		}
		$direction          = in_array( $data['gallery_position'], [ 'left-center-h', 'right-center-h' ] ) ? 'vertical' : 'horizontal';
		$gSpaceBetween      = $data['gallerySpaceBetween'];
		$slidesPerView      = $data['gallerySlidesPerView'];
		$galleryImageWidth  = $data['gallery_img_width']['size'] ?? '80';
		$galleryImageHeight = $data['gallery_img_height']['size'] ?? '80';
		$slide_count        = count( $data['sliders'] );
		$gallery_settings   = [
			'speed'               => intval( $data['speed'] ),
			'slideToClickedSlide' => true,
			'direction'           => $direction,
			'touchRatio'          => 0.2,
			'spaceBetween'        => $gSpaceBetween,
			'slidesPerView'       => $slidesPerView,
			'centeredSlides'      => boolval( $data['centeredSlides'] ),
		];

		if ( $data['infinite'] == 'yes' ) {
			$gallery_settings['loop']         = true;
			$gallery_settings['loopedSlides'] = min( $slide_count, 6 );
		}

		$galleryWidth = ( $galleryImageWidth * $slidesPerView ) + ( ( $slidesPerView - 1 ) * $gSpaceBetween );
		$styles       = "--gallery-img-width: {$galleryImageWidth}px;";
		$styles      .= "--gallery-img-height: {$galleryImageHeight}px;";
		$styles      .= "--gallery-length: {$galleryWidth}px;";

		?>
		<div class="foodmenu-swiper-gallery-wrapper">
			<div class="swiper-container foodmenu-swiper-gallery"
				 style="<?php echo esc_attr( $styles ); ?>"
				 data-options="<?php echo esc_js( wp_json_encode( $gallery_settings ) ); ?>">
				<div class="swiper-wrapper">
					<?php
					foreach ( $data['sliders'] as $slide ) {
						echo '<div class="swiper-slide"><div class="slider-inner-wrap">';
						$this->slider_image_video( $slide, $data, 'thumbnail' );
						echo '</div></div>';
					}
					?>
				</div>
			</div>
		</div>

		</div>
		<?php
	}
}