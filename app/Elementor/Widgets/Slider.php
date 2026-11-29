<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;
use RawAddons\Traits\ButtonTraits;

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
		$this->raw_addons_name = esc_html__( 'Slider', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-slider';
		$this->raw_addons_icon = 'lucide-gallery-horizontal-end';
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
				'label' => __( 'General', 'raw-addons' ),
			]
		);

		// Slides always come from the list below. A "Posts" source was offered
		// here but never implemented (it rendered these slides anyway), so the
		// control is kept hidden only to preserve already-saved values.
		$this->add_control(
			'slider_source',
			[
				'type'    => Controls_Manager::HIDDEN,
				'default' => 'custom',
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'slider_image',
			[
				'label'       => __( 'Upload Image', 'raw-addons' ),
				'description' => esc_html__( 'Slide background; in the Split layout it shows beside the content.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => Utils::get_placeholder_image_src() ],
			]
		);
		$repeater->add_control(
			'slider_video',
			[
				'label'       => __( 'Upload Video (if needed)', 'raw-addons' ),
				'description' => esc_html__( 'Plays muted and looping over the background; not used in the Split layout.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'media_type'  => [ 'video' ],
			]
		);

		$repeater->add_control(
			'slider_subtitle',
			[
				'label'       => __( 'Subtitle', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Upgrade your wardrobe with trendy outfits', 'raw-addons' ),
				'label_block' => true,
				'rows'        => 4,
			]
		);

		$repeater->add_control(
			'slider_title',
			[
				'label'       => __( 'Title', 'raw-addons' ),
				'description' => esc_html__( 'Wrap words in a span tag to color them with Title Color - 2.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => 'Discover the latest <br><span>fashion trends</span>',
				'label_block' => true,
				'rows'        => 2,
			]
		);

		$repeater->add_control(
			'slider_description',
			[
				'label'       => __( 'Description', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => 'Explore our newest collection with stylish designs, premium quality, <br>and unbeatable prices. Shop now and redefine your look today!',
				'label_block' => true,
				'rows'        => 4,
			]
		);

		$repeater->add_control(
			'slider_link',
			[
				'label'       => __( 'Button Link', 'raw-addons' ),
				'description' => esc_html__( 'Where this slide\'s button goes. Leave empty to use the Button Link from Button Settings.', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => __( 'https://your-link.com', 'raw-addons' ),
				'show_label'  => false,
			]
		);

		$repeater->add_control(
			'slider_animation',
			[
				'label'     => __( 'Additional Settings', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$repeater->add_responsive_control(
			'slider_container_width',
			[
				'label'      => __( 'Container Max Width', 'raw-addons' ),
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
				'selectors'  => [ '{{WRAPPER}} {{CURRENT_ITEM}} .slider-inner-wrapper .container' => 'max-width: {{SIZE}}{{UNIT}};' ],
			]
		);

		$repeater->add_responsive_control(
			'slider_content_width',
			[
				'label'      => __( 'Content Max Width', 'raw-addons' ),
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
				'selectors'  => [ '{{WRAPPER}} {{CURRENT_ITEM}} .slider-inner-wrapper .slider-content-wrap' => 'max-width: {{SIZE}}{{UNIT}};' ],
			]
		);

		// Title Animation

		$repeater->add_control(
			'slider_title_popover_toggle',
			[
				'label'        => __( 'Animation Settings', 'raw-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => __( 'Default', 'raw-addons' ),
				'label_on'     => __( 'Custom', 'raw-addons' ),
				'return_value' => 'yes',
				'classes'      => 'should-inline-popover',
			]
		);
		$repeater->start_popover();
		$repeater->add_control(
			'slider_bg_animation',
			[
				'label'   => __( 'Background Animation', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'zoom-in',
				'options' => [
					'zoom-in'  => __( 'Zoom In', 'raw-addons' ),
					'zoom-out' => __( 'Zoom Out', 'raw-addons' ),
					''         => __( 'None', 'raw-addons' ),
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
				'label'     => __( 'Text Align', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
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
				'label'     => __( 'Horizontal Align', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'raw-addons' ),
						'icon'  => 'eicon-align-start-h',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-align-center-h',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'raw-addons' ),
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
				'label'     => __( 'Vertical Align', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'raw-addons' ),
						'icon'  => 'eicon-align-start-v',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-align-center-v',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'raw-addons' ),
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
				'label'          => esc_html__( 'Overlay Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient', 'video' ],
				'selector'       => '{{WRAPPER}} {{CURRENT_ITEM}} .slider-inner-wrapper .overlay',
				// 'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [ 'label' => esc_html__( 'Background', 'raw-addons' ) ],
					'color'      => [ 'label' => 'Background Color' ],
					'color_b'    => [ 'label' => 'Background Color 2' ],
				],
			]
		);

		$this->add_control(
			'sliders',
			[
				'label'       => __( 'Slider Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'slider_subtitle'    => __( 'Upgrade your wardrobe with trendy outfits', 'raw-addons' ),
						'slider_title'       => 'Discover the latest <br><span>fashion trends</span>',
						'slider_description' => 'Explore our newest collection with stylish designs, premium quality, <br>and unbeatable prices. Shop now and redefine your look today!',
					],
					[
						'slider_subtitle'    => __( 'Adventure starts with high-quality gear', 'raw-addons' ),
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
				'label'       => __( 'Animation Overflow', 'raw-addons' ),
				'description' => esc_html__( 'Hidden clips each text animation to its own box.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'inherit',
				'options'     => [
					'hidden'  => __( 'Hidden', 'raw-addons' ),
					'inherit' => __( 'None', 'raw-addons' ),
				],
				'selectors'   => [ '{{WRAPPER}} .raw-addons-animate-wrap' => 'overflow: {{VALUE}}' ],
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
				'label' => __( 'Slider Options', 'raw-addons' ),
			]
		);

		$this->add_control(
			'style',
			[
				'label'   => __( 'Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default'  => __( 'Default', 'raw-addons' ),
					'parallax' => __( 'Parallax', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'layout',
			[
				'label'        => __( 'Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Split shows the content beside the slide image instead of over it.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => '1',
				'options'      => [
					'1' => __( 'Left Aligned', 'raw-addons' ),
					'2' => __( 'Centered', 'raw-addons' ),
					'3' => __( 'Split (Content + Image)', 'raw-addons' ),
				],
				'prefix_class' => 'slider-layout-',
				'render_type'  => 'template',
			]
		);

		$this->add_control(
			'navigation',
			[
				'label'       => __( 'Navigation', 'raw-addons' ),
				'description' => esc_html__( 'Arrows and dots appear only when there is more than one slide.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'arrows',
				'options'     => [
					'both'   => __( 'Arrows and Dots', 'raw-addons' ),
					'arrows' => __( 'Arrows', 'raw-addons' ),
					'dots'   => __( 'Dots', 'raw-addons' ),
					'none'   => __( 'None', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'slider_height',
			[
				'label'      => __( 'Slider Height', 'raw-addons' ),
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
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-swiper-slider .swiper-slide' => 'height: {{SIZE}}{{UNIT}};',
					// Vertical Swiper sizes slides from the container's own height.
					'{{WRAPPER}} .raw-addons-swiper-slider.slider-direction-vertical' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'slider_padding',
			[
				'label'      => __( 'Slider Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-slider-wrapper .slider-inner-wrapper .container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'effect',
			[
				'label'   => __( 'Effect', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'slide',
				'options' => [
					'slide' => __( 'Slide', 'raw-addons' ),
					'fade'  => __( 'Fade', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'slidesPerView',
			[
				'label'       => __( 'slidesPerView', 'raw-addons' ),
				'description' => esc_html__( 'Number of slides visible at once.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 1,
			]
		);

		$this->add_control(
			'spaceBetween',
			[
				'label'       => __( 'spaceBetween', 'raw-addons' ),
				'description' => esc_html__( 'Gap between visible slides, in pixels.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
			]
		);

		$this->add_control(
			'direction',
			[
				'label'       => __( 'Direction', 'raw-addons' ),
				'description' => esc_html__( 'Vertical moves slides up and down; the slider keeps the Slider Height.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'   => 'horizontal',
				'options'   => [
					'horizontal' => __( 'Horizontal', 'raw-addons' ),
					'vertical'   => __( 'Vertical', 'raw-addons' ),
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
				'label'       => __( 'Autoplay', 'raw-addons' ),
				'description' => esc_html__( 'Moves to the next slide on its own.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'yes',
				'options'     => [
					'yes' => __( 'Yes', 'raw-addons' ),
					'no'  => __( 'No', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'       => __( 'Pause on Hover', 'raw-addons' ),
				'description' => esc_html__( 'Pauses autoplay while the pointer is over the slider.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'yes',
				'options'     => [
					'yes' => __( 'Yes', 'raw-addons' ),
					'no'  => __( 'No', 'raw-addons' ),
				],
				'condition'   => [ 'autoplay' => 'yes' ],
				'render_type' => 'none',
			]
		);

		$this->add_control(
			'pause_on_interaction',
			[
				'label'       => __( 'Pause on Interaction', 'raw-addons' ),
				'description' => esc_html__( 'Stops autoplay for good once a visitor swipes or uses the arrows or dots.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'   => 'yes',
				'options'   => [
					'yes' => __( 'Yes', 'raw-addons' ),
					'no'  => __( 'No', 'raw-addons' ),
				],
				'condition' => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'       => __( 'Autoplay Speed', 'raw-addons' ),
				'description' => esc_html__( 'Milliseconds each slide stays before moving to the next.', 'raw-addons' ),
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
				'label'       => __( 'Infinite Loop', 'raw-addons' ),
				'description' => esc_html__( 'Starts again from the first slide after the last one.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'yes',
				'options'     => [
					'yes' => __( 'Yes', 'raw-addons' ),
					'no'  => __( 'No', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'speed',
			[
				'label'       => __( 'Animation Speed', 'raw-addons' ),
				'description' => esc_html__( 'Length of the slide transition, in milliseconds.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 500,
				'render_type' => 'none',
			]
		);

		$this->add_control(
			'gallery_setting',
			[
				'label' => __( 'Gallery Settings', 'raw-addons' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'enable_gallery',
			[
				'label'        => esc_html__( 'Enable Gallery?', 'raw-addons' ),
				'description'  => esc_html__( 'Shows a strip of slide thumbnails; clicking one switches to that slide.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'gallery_position',
			[
				'label'        => esc_html__( 'Gallery Position', 'raw-addons' ),
				'description'  => esc_html__( 'Where the thumbnail strip sits; (horizontal) options stack thumbnails vertically.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'left-bottom'    => esc_html__( 'Left Bottom', 'raw-addons' ),
					'center-bottom'  => esc_html__( 'Center Bottom', 'raw-addons' ),
					'right-bottom'   => esc_html__( 'Right Bottom', 'raw-addons' ),
					'left-top'       => esc_html__( 'Left Top', 'raw-addons' ),
					'center-top'     => esc_html__( 'Center Top', 'raw-addons' ),
					'right-top'      => esc_html__( 'Right Top', 'raw-addons' ),
					'left-center'    => esc_html__( 'Left Center', 'raw-addons' ),
					'right-center'   => esc_html__( 'Right Center', 'raw-addons' ),
					'left-center-h'  => esc_html__( 'Left Center (horizontal)', 'raw-addons' ),
					'right-center-h' => esc_html__( 'Right Center (horizontal)', 'raw-addons' ),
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
				'label'       => __( 'Slider per view', 'raw-addons' ),
				'description' => esc_html__( 'Number of thumbnails visible at once.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 3,
				'condition'   => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->add_control(
			'gallerySpaceBetween',
			[
				'label'       => __( 'Space between', 'raw-addons' ),
				'description' => esc_html__( 'Gap between thumbnails, in pixels.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 10,
				'condition'   => [
					'enable_gallery' => 'yes',
				],
			]
		);
		$this->add_control(
			'centeredSlides',
			[
				'label'        => esc_html__( 'Centered Slides?', 'raw-addons' ),
				'description'  => esc_html__( 'Keeps the active thumbnail in the middle of the strip.', 'raw-addons' ),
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
				'label'       => esc_html__( 'Offset', 'raw-addons' ),
				'description' => esc_html__( 'Space between the thumbnail strip and the slider edges.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => 0,
						'max'  => 300,
						'step' => 5,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-swiper-gallery-wrapper' => 'padding: {{SIZE}}{{UNIT}};',
				],
				'condition'   => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'nagative_gallery_offset',
			[
				'label'      => esc_html__( 'Negative Offset', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-swiper-gallery-wrapper > div' => 'margin: -{{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'gallery_img_width',
			[
				'label'       => __( 'Slide Width', 'raw-addons' ),
				'description' => esc_html__( 'Width of each thumbnail; also sets the strip’s total length.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'default'     => [
					'unit' => 'px',
					'size' => 80,
				],
				'range'       => [
					'px' => [
						'min'  => 30,
						'max'  => 300,
						'step' => 1,
					],
				],
				'condition'   => [
					'enable_gallery' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'gallery_img_height',
			[
				'label'      => __( 'Slide Height', 'raw-addons' ),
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
				'label'      => esc_html__( 'Radius', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-swiper-gallery-wrapper :is(.slider-inner-wrap, .image-wrapper)' => 'border-radius: {{SIZE}}{{UNIT}};',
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
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'gallery_opacity',
			[
				'label'      => esc_html__( 'Opacity', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-swiper-gallery-wrapper .slider-inner-wrap' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_control(
			'gallery_scale',
			[
				'label'      => esc_html__( 'Scale', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-swiper-gallery-wrapper .image-wrapper' => 'transform:scale({{SIZE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'gallery_border',
				'label'    => __( 'Icon Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-swiper-gallery-wrapper .slider-inner-wrap',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'gallery_active_tab',
			[
				'label' => __( 'Active', 'raw-addons' ),
			]
		);

		$this->add_control(
			'gallery_opacity_h',
			[
				'label'      => esc_html__( 'Active Opacity', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-swiper-gallery-wrapper .swiper-slide-active .slider-inner-wrap' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_control(
			'gallery_scale_h',
			[
				'label'      => esc_html__( 'Active Scale', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-swiper-gallery-wrapper .swiper-slide-active .image-wrapper' => 'transform:scale({{SIZE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'gallery_border_h',
				'label'    => __( 'Active Icon Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-swiper-gallery-wrapper .swiper-slide-active .slider-inner-wrap',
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
				'label' => __( 'Title Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => __( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-slider-wrapper .slider_title_wrap h2',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => __( 'Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				// No default: the stylesheet already makes titles white on the
				// image layouts, and a #fff default out-ranked Layout 3's dark
				// title — white text on the split layout's white background.
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .slider_title_wrap h2' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'title_color_2',
			[
				'label'     => __( 'Title Color - 2', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .slider_title_wrap h2 span' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'title_margin_bottom',
			[
				'label'      => __( 'Margin Bottom', 'raw-addons' ),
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
				'selectors'  => [ '{{WRAPPER}} .raw-addons-slider-wrapper .slider_title_wrap' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function subtitle_style() {
		$this->start_controls_section(
			'subtitle_style',
			[
				'label' => __( 'Sub Title Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => __( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-slider-wrapper .slider_sub_title_wrap h4',
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label'     => __( 'Sub Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .slider_sub_title_wrap h4' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'subtitle_spacing',
			[
				'label'      => __( 'Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-slider-wrapper .slider_sub_title_wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}' ],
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
				'label' => __( 'Description Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'description_typography',
				'label'    => __( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-slider-wrapper .slider_description',
			]
		);

		$this->add_control(
			'description_color',
			[
				'label'     => __( 'Description Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .slider_description' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'description_spacing',
			[
				'label'      => __( 'Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-slider-wrapper .slider_description_wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}' ],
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
				'label' => esc_html__( 'Button Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->traits_btn_layout( $this );
		$this->add_control(
			'button_style',
			[
				'label'     => __( 'Button Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->traits_btn_settings( $this );
		$this->add_control(
			'button_icon_style',
			[
				'label'     => __( 'Icon Style', 'raw-addons' ),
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
				'label'     => __( 'Carousel Settings', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'navigation' => [ 'arrows', 'dots', 'both' ] ],
			]
		);

		$this->add_control(
			'heading_style_arrows',
			[
				'label'     => __( 'Arrows', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_control(
			'arrow_visibility',
			[
				'label'     => __( 'Arrow Visibility', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'visible-always',
				'options'   => [
					'visible-always'   => __( 'Always Visible', 'raw-addons' ),
					'visible-on-hover' => __( 'Visible on hover', 'raw-addons' ),
				],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_responsive_control(
			'arrow_position',
			[
				'label'       => __( 'Arrow Position', 'raw-addons' ),
				'description' => esc_html__( 'Distance of the arrows from the slider sides; negative values move them outward.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => - 300,
						'max'  => 300,
						'step' => 5,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .elementor-swiper-button-prev' => 'left: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .elementor-swiper-button-next' => 'right: {{SIZE}}{{UNIT}};',
				],
				'condition'   => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_responsive_control(
			'arrows_size',
			[
				'label'     => __( 'Font Size', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 15,
						'max' => 60,
					],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .elementor-swiper-button' => 'font-size: {{SIZE}}{{UNIT}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_responsive_control(
			'arrows_width_height',
			[
				'label'     => __( 'Width / Height', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 30,
						'max' => 100,
					],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .elementor-swiper-button' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_responsive_control(
			'arrows_radius',
			[
				'label'     => __( 'Border Radius', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .elementor-swiper-button' => 'border-radius: {{SIZE}}{{UNIT}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->start_controls_tabs( 'arrow_style_tabs' );

		$this->start_controls_tab( 'arrow_style_normal_tab', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'arrows_color',
			[
				'label'     => __( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .elementor-swiper-button' => 'color: {{VALUE}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_control(
			'arrows_bg_color',
			[
				'label'     => __( 'Background Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .elementor-swiper-button' => 'background-color: {{VALUE}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'border',
				'label'     => __( 'Arrow Border', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-slider-wrapper .elementor-swiper-button',
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'arrow_style_hover_tab', [ 'label' => __( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'arrows_color_hover',
			[
				'label'     => __( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .elementor-swiper-button:hover' => 'color: {{VALUE}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_control(
			'arrows_bg_color_hover',
			[
				'label'     => __( 'Background Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .raw-addons-slider-wrapper .elementor-swiper-button:hover' => 'background-color: {{VALUE}};' ],
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'border_hover',
				'label'     => __( 'Arrow Border', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-slider-wrapper .elementor-swiper-button:hover',
				'condition' => [ 'navigation' => [ 'arrows', 'both' ] ],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'heading_style_dots',
			[
				'label'     => __( 'Dots', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [ 'navigation' => [ 'dots', 'both' ] ],
			]
		);

		$this->add_control(
			'dots_position',
			[
				'label'        => __( 'Position', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'outside',
				'options'      => [
					'outside' => __( 'Outside', 'raw-addons' ),
					'inside'  => __( 'Inside', 'raw-addons' ),
				],
				'prefix_class' => 'elementor-pagination-position-',
				'condition'    => [ 'navigation' => [ 'dots', 'both' ] ],
			]
		);

		$this->add_control(
			'dots_size',
			[
				'label'     => __( 'Size', 'raw-addons' ),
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
				'label'     => __( 'Color', 'raw-addons' ),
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
					esc_html__( '%s Animation', 'raw-addons' ),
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
					'label'        => esc_html__( 'Split words', 'raw-addons' ),
					'description'  => esc_html__( 'Animates each letter in turn; HTML formatting in the text is removed.', 'raw-addons' ),
					'type'         => Controls_Manager::SWITCHER,
					'label_on'     => __( 'On', 'raw-addons' ),
					'label_off'    => __( 'Off', 'raw-addons' ),
					'default'      => false,
					'return_value' => 'yes',
				]
			);
		}

		$context->add_control(
			'animi_' . $id,
			[
				'label'              => sprintf( esc_html__( 'Animation', 'raw-addons' ), $title ),
				'description'        => esc_html__( 'Entrance animation played each time this slide becomes active.', 'raw-addons' ),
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
				'label'       => esc_html__( 'Speed', 'raw-addons' ),
				'description' => esc_html__( 'Animation length; with Split words it is spread across the letters.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'1250' => esc_html__( 'Normal (1250ms)', 'raw-addons' ),
					'500'  => esc_html__( 'Faster (500ms, default)', 'raw-addons' ),
					'750'  => esc_html__( 'Fast (750ms)', 'raw-addons' ),
					'1500' => esc_html__( 'Slow (1500ms)', 'raw-addons' ),
					'2000' => esc_html__( 'Slower (2000ms)', 'raw-addons' ),
					'3000' => esc_html__( 'Very Slow (3000ms)', 'raw-addons' ),
					'4000' => esc_html__( '4000ms', 'raw-addons' ),
					'5000' => esc_html__( '5000ms', 'raw-addons' ),
				],
				'render_type' => 'template',
				'default'     => '500',
				'selectors'   => [ "{{WRAPPER}} {{CURRENT_ITEM}} $class" => 'animation-duration: {{VALUE}}ms' ],
			]
		);

		$context->add_control(
			'delay' . $id,
			[
				'label'       => esc_html__( 'Delay', 'raw-addons' ) . ' (ms)',
				'description' => esc_html__( 'Wait before the animation starts once the slide is active.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => $delay,
				'min'         => 0,
				'step'        => 100,
				'render_type' => 'template',
				'selectors'   => [ "{{WRAPPER}} {{CURRENT_ITEM}} $class" => 'animation-delay: {{VALUE}}ms' ],
			]
		);
	}


	/**
	 * Namespaced background-animation class. The bare `zoom-in` / `zoom-out`
	 * values are common utility classes in other plugins — The Post Grid ships
	 * `.zoom-in { opacity: 0 }` globally, which hid every slide image.
	 */
	protected function bg_animation_class( $slide ) {
		return empty( $slide['slider_bg_animation'] ) ? '' : 'rawadd-bg-' . $slide['slider_bg_animation'];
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
			<div class="image-wrapper <?php echo esc_attr( $this->bg_animation_class( $slide ) ); ?>"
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

	protected function slider_split_image( $slide, $data ) {
		$media = $slide['slider_image'] ?? [];

		// The default placeholder (and any image set by URL) has no attachment ID, so fall back to its URL.
		$image_url = ! empty( $media['id'] ) ? wp_get_attachment_image_url( $media['id'], $data['thumbnail_size'] ) : '';

		if ( ! $image_url ) {
			$image_url = $media['url'] ?? '';
		}

		if ( $image_url ) {
			?>
			<div class="slider-split-image <?php echo esc_attr( $this->bg_animation_class( $slide ) ); ?>">
				<img src="<?php echo esc_url( $image_url ); ?>" alt="" />
			</div>
			<?php
		}
	}

	protected function slider_subtitle( $slide ) {
		$sub_title_animation = ! empty( $slide['animi_sub_title'] ) ? 'has-animation' : '';

		if ( $slide['slider_subtitle'] ) :
			?>
			<div class="slider_sub_title_wrap raw-addons-animate-wrap">
				<?php if ( ( $slide['split_words_sub_title'] ?? '' ) !== 'yes' ) : ?>
					<div class="slider_sub_title slider-content-item <?php echo esc_attr( $sub_title_animation ); ?>"
						 data-animation="<?php echo esc_attr( $slide['animi_sub_title'] ); ?>">
						<?php echo wp_kses_post( $slide['slider_subtitle'] ); ?></div>
				<?php else : ?>
					<div class="slider_sub_title">
						<?php
						$sub_title      = wp_strip_all_tags( $slide['slider_subtitle'] );
						$animi_duration = $slide['duration_sub_title'];
						$split_subtitle = $this->custom_split_with_space_after( $sub_title );
						$total_split    = $animi_duration / count( $split_subtitle );

						foreach ( $split_subtitle as $i => $char ) {
							printf( "<div class='slider-content-item %s' data-animation='%s' style='display:inline-block; %s'>%s</div>", esc_attr( $sub_title_animation ), esc_attr( $slide['animi_sub_title'] ), esc_attr( 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms' ), esc_html( str_replace( ' ', '&nbsp;', $char ) ) );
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
			<div class="slider_title_wrap raw-addons-animate-wrap">
				<?php if ( $slide['split_words_title'] !== 'yes' ) : ?>
					<h2 class="slider_title slider-content-item <?php echo esc_attr( $title_animation ); ?>"
						data-animation="<?php echo esc_attr( $slide['animi_title'] ); ?>">
						<?php echo wp_kses_post( $slide['slider_title'] ); ?>
					</h2>
				<?php else : ?>
					<h2 class="slider_title">
						<?php
						$title          = wp_strip_all_tags( $slide['slider_title'] );
						$animi_duration = $slide['duration_title'];
						$split_title    = $this->custom_split_with_space_after( $title );
						$total_split    = $animi_duration / count( $split_title );

						foreach ( $split_title as $i => $char ) {
							printf( "<div class='slider-content-item %s' data-animation='%s' style='display:inline-block; %s'>%s</div>", esc_attr( $title_animation ), esc_attr( $slide['animi_title'] ), esc_attr( 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms' ), esc_html( str_replace( ' ', '&nbsp;', $char ) ) );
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
			<div class="slider_description_wrap raw-addons-animate-wrap">

				<?php if ( $slide['split_words_description'] !== 'yes' ) : ?>
					<div class="slider_description slider-content-item <?php echo esc_attr( $description_animation ); ?>"
						 data-animation="<?php echo esc_attr( $slide['animi_description'] ); ?>">
						<?php echo wp_kses_post( $slide['slider_description'] ); ?></div>

				<?php else : ?>
					<div class="slider_description">
						<?php
						$description       = wp_strip_all_tags( $slide['slider_description'] );
						$animi_duration    = $slide['duration_description'];
						$split_description = $this->custom_split_with_space_after( $description );
						$total_split       = $animi_duration / count( $split_description );

						foreach ( $split_description as $i => $char ) {
							printf( "<div class='slider-content-item %s' data-animation='%s' style='display:inline-block; %s'>%s</div>", esc_attr( $description_animation ), esc_attr( $slide['animi_description'] ), esc_attr( 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms' ), esc_html( str_replace( ' ', '&nbsp;', $char ) ) );
						}
						?>
					</div>
				<?php endif ?>
			</div>
			<?php
		endif;
	}

	protected function slider_button( $slide, $data ) {
		$btn_animation = ! empty( $slide['animi_button'] ) ? 'has-animation' : '';
		if ( $data['button_text'] ) :
			// The slide's own Button Link drives the button's <a>; without one the
			// button keeps the widget-wide link from Button Settings.
			if ( ! empty( $slide['slider_link']['url'] ) ) {
				$data['link'] = $slide['slider_link'];
			}
			?>
			<div class="slider_button_wrap raw-addons-animate-wrap">
				<div class="slider_button slider-content-item <?php echo esc_attr( $btn_animation ); ?>"
					 data-animation="<?php echo esc_attr( $slide['animi_button'] ); ?>">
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
		$layout      = $data['layout'] ?? '1';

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

		// Direction is offered for the Slide effect only, and not for Parallax.
		$vertical = 'parallax' !== $style && 'slide' === $data['effect'] && 'vertical' === ( $data['direction'] ?? '' );
		if ( $vertical ) {
			$swiper_data['direction'] = 'vertical';
		}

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
				'pauseOnMouseEnter'    => $data['pause_on_hover'] == 'yes',
				'disableOnInteraction' => 'no' !== ( $data['pause_on_interaction'] ?? 'yes' ),
			];
		}

		$show_dots   = ( in_array( $data['navigation'], [ 'dots', 'both' ] ) );
		$show_arrows = ( in_array( $data['navigation'], [ 'arrows', 'both' ] ) );

		$slides_count   = count( $data['sliders'] );
		$slider_option  = wp_json_encode( $swiper_data );
		$slider_classes = Fns::class_list(
			[
				$data['arrow_visibility'],
				'slider-style-' . $style,
				$vertical ? 'slider-direction-vertical' : '',
			]
		);

		?>
		<div class="raw-addons-main-slider-wrapper">


		<div class="raw-addons-slider-wrapper swiper-container raw-addons-swiper-slider <?php echo esc_attr( $slider_classes ); ?>"
			 data-options="<?php echo esc_js( $slider_option ); ?>">
			<div class="raw-addons-slider swiper-wrapper">
				<?php
				if ( $data['sliders'] ) :
					foreach ( $data['sliders'] as $slide ) :
						// BG Animation
						?>
						<div class="swiper-slide elementor-repeater-item-<?php echo esc_attr( $slide['_id'] ); ?>">
							<div class="slider-inner-wrapper">
								<div class="overlay"></div>

								<?php if ( '3' !== $layout ) : ?>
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
								<?php else : ?>
									<div class="container">
										<div class="row align-items-center">
											<div class="col-md-6 slider-content-wrap">
												<?php $this->slider_subtitle( $slide ); ?>
												<?php $this->slider_title_render( $slide ); ?>
												<?php $this->slider_description( $slide ); ?>
												<?php $this->slider_button( $slide, $data ); ?>
											</div>
											<div class="col-md-6 slider-image-col">
												<?php $this->slider_split_image( $slide, $data ); ?>
											</div>
										</div>
									</div>
								<?php endif; ?>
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
						<span class="elementor-screen-only"><?php esc_html_e( 'Previous', 'raw-addons' ); ?></span>
					</div>
					<div class="elementor-swiper-button elementor-swiper-button-next rt-next">
						<i class="eicon-chevron-right" aria-hidden="true"></i>
						<span class="elementor-screen-only"><?php esc_html_e( 'Next', 'raw-addons' ); ?></span>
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
		<div class="raw-addons-swiper-gallery-wrapper">
			<div class="swiper-container raw-addons-swiper-gallery"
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