<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Addons;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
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
		$this->rawadd_name = esc_html__( 'Slider', 'raw-addons' );
		$this->rawadd_base = 'rawadd-slider';
		$this->Button      = new Button();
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
				'label' => __( 'Slider', 'gymedge-core' ),
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'slider_image',
			[
				'label'      => __( 'Upload Image', 'gymedge-core' ),
				'type'       => \Elementor\Controls_Manager::MEDIA,
				'media_type' => [ 'image', 'video' ],
				'default'    => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'slider_subtitle',
			[
				'label'       => __( 'Subtitle', 'gymedge-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'Upgrade your wardrobe with trendy outfits', 'gymedge-core' ),
				'label_block' => true,
				'rows'        => 4,
			]
		);

		$repeater->add_control(
			'slider_title',
			[
				'label'       => __( 'Title', 'gymedge-core' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => 'Discover the latest <br><span>fashion trends</span>',
				'label_block' => true,
				'rows'        => 2,
			]
		);

		$repeater->add_control(
			'slider_description',
			[
				'label'       => __( 'Description', 'gymedge-core' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => 'Explore our newest collection with stylish designs, premium quality, <br>and unbeatable prices. Shop now and redefine your look today!',
				'label_block' => true,
				'rows'        => 4,
			]
		);

		$repeater->add_control(
			'slider_link',
			[
				'label'       => __( 'Button Link', 'gymedge-core' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => __( 'https://your-link.com', 'gymedge-core' ),
				'show_label'  => false,
			]
		);

		$repeater->add_control(
			'slider_animation',
			[
				'label'     => __( 'Additional Settings', 'gymedge-core' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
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
				'selectors'  => [
					'{{WRAPPER}} .slider-inner-wrapper .container' => 'max-width: {{SIZE}}{{UNIT}};',
				],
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
				'selectors'  => [
					'{{WRAPPER}} .slider-inner-wrapper .slider-content-wrap' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		// Title Animation

		$repeater->add_control(
			'slider_title_popover_toggle',
			[
				'label'        => __( 'Animation Settings', 'gymedge-core' ),
				'type'         => \Elementor\Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => __( 'Default', 'gymedge-core' ),
				'label_on'     => __( 'Custom', 'gymedge-core' ),
				'return_value' => 'yes',
				'classes'      => 'should-inline-popover',
			]
		);
		$repeater->start_popover();
		$repeater->add_control(
			'slider_bg_animation',
			[
				'label'   => __( 'Background Animation', 'gymedge-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'zoom-in',
				'options' => [
					'zoom-in'  => __( 'Zoom In', 'gymedge-core' ),
					'zoom-out' => __( 'Zoom Out', 'gymedge-core' ),
					''         => __( 'None', 'gymedge-core' ),
				],
			]
		);
		$this->animation_settings( $repeater, 'Sub Title', 300 );
		$this->animation_settings( $repeater, 'Title', 500 );
		$this->animation_settings( $repeater, 'Description', 700 );
		$this->animation_settings( $repeater, 'Button', 900 );

		$repeater->end_popover();

		$repeater->add_control(
			'hr2',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

		$repeater->add_control(
			'text_align',
			[
				'label'     => __( 'Text Align', 'gymedge-core' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'elementor' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'gymedge-core' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'elementor' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => 'left',
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .slider-inner-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);

		$repeater->add_responsive_control(
			'islider_h_align',
			[
				'label'     => __( 'Horizontal Align', 'raw-addons' ),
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
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .container .row' => 'justify-content: {{VALUE}}',
				],
			]
		);

		$repeater->add_responsive_control(
			'slider_v_align',
			[
				'label'     => __( 'Vertical Align', 'raw-addons' ),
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
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .slider-inner-wrapper' => 'justify-content: {{VALUE}}',
				],
			]
		);

		$repeater->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg',
				'label'          => esc_html__( 'Overlay Background', 'the-post-grid' ),
				'types'          => [ 'classic', 'gradient', 'video' ],
				'selector'       => '{{WRAPPER}} {{CURRENT_ITEM}} .slider-inner-wrapper .overlay',
				//				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'the-post-grid' ),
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
			'sliders',
			[
				'label'       => __( 'Slider Items', 'gymedge-core' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'slider_subtitle'    => __( 'Upgrade your wardrobe with trendy outfits', 'gymedge-core' ),
						'slider_title'       => 'Discover the latest <br><span>fashion trends</span>',
						'slider_description' => 'Explore our newest collection with stylish designs, premium quality, <br>and unbeatable prices. Shop now and redefine your look today!',
					],
					[
						'slider_subtitle'    => __( 'Adventure starts with high-quality gear', 'gymedge-core' ),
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
				'label'     => __( 'Animation Overflow', 'gymedge-core' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'inherit',
				'options'   => [
					'hidden'  => __( 'Hidden', 'gymedge-core' ),
					'inherit' => __( 'None', 'gymedge-core' ),
				],
				'selectors' => [
					"{{WRAPPER}} .rawadd-animate-wrap" => 'overflow: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Image_Size::get_type(),
			[
				'name'    => 'thumbnail',
				'default' => 'full',
				'exclude' => [
					'custom',
				],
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
				'label' => __( 'Additional Options', 'gymedge-core' ),
			]
		);

		$this->add_control(
			'navigation',
			[
				'label'   => __( 'Navigation', 'gymedge-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'arrows',
				'options' => [
					'both'   => __( 'Arrows and Dots', 'gymedge-core' ),
					'arrows' => __( 'Arrows', 'gymedge-core' ),
					'dots'   => __( 'Dots', 'gymedge-core' ),
					'none'   => __( 'None', 'gymedge-core' ),
				],
			]
		);

		$this->add_responsive_control(
			'slider_height',
			[
				'label'      => __( 'Slider Height', 'gymedge-core' ),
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
					'{{WRAPPER}} .rawadd-swiper-slider .swiper-slide' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'slider_padding',
			[
				'label'      => __( 'Slider Padding', 'gymedge-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-slider-wrapper .slider-inner-wrapper .container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'effect',
			[
				'label'   => __( 'Effect', 'gymedge-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'slide',
				'options' => [
					'slide' => __( 'Slide', 'gymedge-core' ),
					'fade'  => __( 'Fade', 'gymedge-core' ),
				],
			]
		);

		$this->add_control(
			'slidesPerView',
			[
				'label'   => __( 'slidesPerView', 'neuzin-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 1,
			]
		);

		$this->add_control(
			'spaceBetween',
			[
				'label'   => __( 'spaceBetween', 'neuzin-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 0,
			]
		);

		$this->add_control(
			'direction',
			[
				'label'     => __( 'Direction', 'gymedge-core' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'horizontal',
				'options'   => [
					'horizontal' => __( 'Horizontal', 'gymedge-core' ),
					'vertical'   => __( 'Vertical', 'gymedge-core' ),
				],
				'condition' => [
					'effect' => 'slide',
				],
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'   => __( 'Autoplay', 'gymedge-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'yes',
				'options' => [
					'yes' => __( 'Yes', 'gymedge-core' ),
					'no'  => __( 'No', 'gymedge-core' ),
				],

			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'       => __( 'Pause on Hover', 'gymedge-core' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'yes',
				'options'     => [
					'yes' => __( 'Yes', 'gymedge-core' ),
					'no'  => __( 'No', 'gymedge-core' ),
				],
				'condition'   => [
					'autoplay' => 'yes',
				],
				'render_type' => 'none',
			]
		);

		$this->add_control(
			'pause_on_interaction',
			[
				'label'     => __( 'Pause on Interaction', 'gymedge-core' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'yes',
				'options'   => [
					'yes' => __( 'Yes', 'gymedge-core' ),
					'no'  => __( 'No', 'gymedge-core' ),
				],
				'condition' => [
					'autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'       => __( 'Autoplay Speed', 'gymedge-core' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 5000,
				'condition'   => [
					'autoplay' => 'yes',
				],
				'render_type' => 'none',
			]
		);

		// Loop requires a re-render so no 'render_type = none'
		$this->add_control(
			'infinite',
			[
				'label'   => __( 'Infinite Loop', 'gymedge-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'yes',
				'options' => [
					'yes' => __( 'Yes', 'gymedge-core' ),
					'no'  => __( 'No', 'gymedge-core' ),
				],
			]
		);

		$this->add_control(
			'speed',
			[
				'label'       => __( 'Animation Speed', 'gymedge-core' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 500,
				'render_type' => 'none',
			]
		);

		$this->end_controls_section();
	}

	protected function title_style() {
		$this->start_controls_section(
			'title_style',
			[
				'label' => __( 'Title Settings', 'gymedge-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => __( 'Typography', 'gymedge-core' ),
				'selector' => '{{WRAPPER}} .rawadd-slider-wrapper .slider_title_wrap h2',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => __( 'Title Color', 'gymedge-core' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .slider_title_wrap h2' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_color_2',
			[
				'label'     => __( 'Title Color - 2', 'gymedge-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .slider_title_wrap h2 span' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_margin_bottom',
			[
				'label'      => __( 'Margin Bottom', 'gymedge-core' ),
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
				'selectors'  => [
					'{{WRAPPER}} .rawadd-slider-wrapper .slider_title_wrap' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function subtitle_style() {
		$this->start_controls_section(
			'subtitle_style',
			[
				'label' => __( 'Sub Title Settings', 'gymedge-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => __( 'Typography', 'gymedge-core' ),
				'selector' => '{{WRAPPER}} .rawadd-slider-wrapper .slider_sub_title_wrap h4',
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label'     => __( 'Sub Title Color', 'gymedge-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .slider_sub_title_wrap h4' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'subtitle_spacing',
			[
				'label'      => __( 'Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-slider-wrapper .slider_sub_title_wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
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
				'label' => __( 'Description Settings', 'gymedge-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'description_typography',
				'label'    => __( 'Typography', 'gymedge-core' ),
				'selector' => '{{WRAPPER}} .rawadd-slider-wrapper .slider_description',
			]
		);

		$this->add_control(
			'description_color',
			[
				'label'     => __( 'Description Color', 'gymedge-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .slider_description' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'description_spacing',
			[
				'label'      => __( 'Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-slider-wrapper .slider_description_wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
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
				'label' => esc_html__( 'Button Settings', 'gymedge-core' ),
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
				'label'     => __( 'Carousel Settings', 'gymedge-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'navigation' => [ 'arrows', 'dots', 'both' ],
				],
			]
		);

		$this->add_control(
			'heading_style_arrows',
			[
				'label'     => __( 'Arrows', 'gymedge-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->add_control(
			'arrow_visibility',
			[
				'label'     => __( 'Arrow Visibility', 'gymedge-core' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'visible-always',
				'options'   => [
					'visible-always'   => __( 'Always Visible', 'gymedge-core' ),
					'visible-on-hover' => __( 'Visible on hover', 'gymedge-core' ),
				],
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->add_responsive_control(
			'arrow_position',
			[
				'label'      => __( 'Arrow Position', 'gymedge-core' ),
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
				'condition'  => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->add_responsive_control(
			'arrows_size',
			[
				'label'     => __( 'Font Size', 'gymedge-core' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 15,
						'max' => 60,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .elementor-swiper-button' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->add_responsive_control(
			'arrows_width_height',
			[
				'label'     => __( 'Width / Height', 'gymedge-core' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 30,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .elementor-swiper-button' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->add_responsive_control(
			'arrows_radius',
			[
				'label'     => __( 'Border Radius', 'gymedge-core' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .elementor-swiper-button' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->start_controls_tabs(
			'arrow_style_tabs'
		);

		$this->start_controls_tab(
			'arrow_style_normal_tab',
			[
				'label' => __( 'Normal', 'gymedge-core' ),
			]
		);

		$this->add_control(
			'arrows_color',
			[
				'label'     => __( 'Color', 'gymedge-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .elementor-swiper-button' => 'color: {{VALUE}};',
				],
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->add_control(
			'arrows_bg_color',
			[
				'label'     => __( 'Background Color', 'gymedge-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .elementor-swiper-button' => 'background-color: {{VALUE}};',
				],
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'      => 'border',
				'label'     => __( 'Arrow Border', 'gymedge-core' ),
				'selector'  => '{{WRAPPER}} .rawadd-slider-wrapper .elementor-swiper-button',
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'arrow_style_hover_tab',
			[
				'label' => __( 'Hover', 'gymedge-core' ),
			]
		);

		$this->add_control(
			'arrows_color_hover',
			[
				'label'     => __( 'Color', 'gymedge-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .elementor-swiper-button:hover' => 'color: {{VALUE}};',
				],
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->add_control(
			'arrows_bg_color_hover',
			[
				'label'     => __( 'Background Color', 'gymedge-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rawadd-slider-wrapper .elementor-swiper-button:hover' => 'background-color: {{VALUE}};',
				],
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'      => 'border_hover',
				'label'     => __( 'Arrow Border', 'gymedge-core' ),
				'selector'  => '{{WRAPPER}} .rawadd-slider-wrapper .elementor-swiper-button:hover',
				'condition' => [
					'navigation' => [ 'arrows', 'both' ],
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'heading_style_dots',
			[
				'label'     => __( 'Dots', 'gymedge-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'navigation' => [ 'dots', 'both' ],
				],
			]
		);

		$this->add_control(
			'dots_position',
			[
				'label'        => __( 'Position', 'gymedge-core' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'outside',
				'options'      => [
					'outside' => __( 'Outside', 'gymedge-core' ),
					'inside'  => __( 'Inside', 'gymedge-core' ),
				],
				'prefix_class' => 'elementor-pagination-position-',
				'condition'    => [
					'navigation' => [ 'dots', 'both' ],
				],
			]
		);

		$this->add_control(
			'dots_size',
			[
				'label'     => __( 'Size', 'gymedge-core' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 5,
						'max' => 25,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'navigation' => [ 'dots', 'both' ],
				],
			]
		);

		$this->add_control(
			'dots_color',
			[
				'label'     => __( 'Color', 'gymedge-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'background: {{VALUE}};',
				],
				'condition' => [
					'navigation' => [ 'dots', 'both' ],
				],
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
				'label'     => sprintf( esc_html__( '%s Animation', 'raw-addons' ), $title ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		if ( 'Button' !== $title ) {
			$context->add_control(
				'split_words_' . $id,
				[
					'label'        => esc_html__( 'Split words', 'raw-addons' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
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
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'1250' => esc_html__( 'Default (1250ms)', 'raw-addons' ),
					'500'  => esc_html__( 'Faster (500ms)', 'raw-addons' ),
					'750'  => esc_html__( 'Fast (750ms)', 'raw-addons' ),
					'1500' => esc_html__( 'Slow (1500ms)', 'raw-addons' ),
					'2000' => esc_html__( 'Slower (2000ms)', 'raw-addons' ),
					'3000' => esc_html__( 'Very Slow (3000ms)', 'raw-addons' ),
					'4000' => esc_html__( '3000ms', 'raw-addons' ),
					'5000' => esc_html__( '5000ms', 'raw-addons' ),
				],
				'render_type' => 'template',
				'default'     => '500',
				'selectors'   => [
					"{{WRAPPER}} {{CURRENT_ITEM}} $class" => 'animation-duration: {{VALUE}}ms',
				],
			]
		);

		$context->add_control(
			'delay' . $id,
			[
				'label'       => esc_html__( 'Delay', 'raw-addons' ) . ' (ms)',
				'type'        => Controls_Manager::NUMBER,
				'default'     => $delay,
				'min'         => 0,
				'step'        => 100,
				'render_type' => 'template',
				'selectors'   => [
					"{{WRAPPER}} {{CURRENT_ITEM}} $class" => 'animation-delay: {{VALUE}}ms',
				]
			]
		);
	}

	protected function render() {
		$data = $this->get_settings();

		/*$data['swiper_data'] = [
			'effect'              => $data['effect'], //'slide' | 'fade' | 'cube' | 'coverflow' | 'flip'
			'fadeEffect'          => [ 'crossFade' => true ],
			'direction'           => $data['direction'],
			'loop'                => $data['infinite'] == 'yes' ? true : false,
			'speed'               => $data['speed'],
			'slidesPerView'       => 2,
			'spaceBetween'        => 0,
			'slideToClickedSlide' => true,
			'allowTouchMove'      => true,
			'loopedSlides'        => 50,
			'navigation'          => [
				'nextEl' => '.elementor-swiper-button-prev',
				'prevEl' => '.elementor-swiper-button-next',
			],
			'pagination'          => [
				'el'        => '.swiper-pagination',
				'clickable' => true,
				'type'      => 'bullets',
			],
		];*/

		$data['swiper_data'] = [
			'effect'            => $data['effect'], //'slide' | 'fade' | 'cube' | 'coverflow' | 'flip'
			'speed'             => intval( $data['speed'] ),
			'loop'              => $data['infinite'] == 'yes',
			'pauseOnMouseEnter' => true,
			'slidesPerView'     => $data['slidesPerView'],
			'spaceBetween'      => $data['spaceBetween'],

		];

		//		'pagination'        => [
		//			'el'        => '.swiper-pagination',
		//			'clickable' => true,
		//			'type'      => 'bullets',
		//		],
		//			'navigation'        => [
		//			'nextEl' => '.elementor-swiper-button-prev',
		//			'prevEl' => '.elementor-swiper-button-next',
		//		],
		//		'on'                => [
		//			'init'        => 'currentItemModify',
		//			'slideChange' => 'currentItemModify'
		//		]

		if ( 'yes' == $data['autoplay'] ) {
			$data['swiper_data']['autoplay'] = [
				'delay'             => $data['autoplay_speed'],
				'pauseOnMouseEnter' => $data['pause_on_hover'] == 'yes',
				// 'disableOnInteraction' => $data['pause_on_interaction'] == 'yes' ? true : false,
			];
		}

		$show_dots   = ( in_array( $data['navigation'], [ 'dots', 'both' ] ) );
		$show_arrows = ( in_array( $data['navigation'], [ 'arrows', 'both' ] ) );

		$slides_count  = count( $data['sliders'] );
		$slider_option = json_encode( $data['swiper_data'] );

		?>
        <div class="rawadd-main-slider-wrapper">
            <div class="rawadd-slider-wrapper swiper-container rawadd-swiper-slider <?php echo esc_attr( $data['arrow_visibility'] ) ?>" data-option="<?php echo esc_js( $slider_option ); ?>">
                <div class="rawadd-slider swiper-wrapper">
					<?php if ( $data['sliders'] ) :
						foreach ( $data['sliders'] as $slide ) :


							// BG Animation
							?>
                            <div class="swiper-slide elementor-repeater-item-<?php echo esc_attr( $slide['_id'] ) ?>">

                                <div class="slider-inner-wrapper">
                                    <div class="overlay"></div>

									<?php $this->slider_image_video( $slide, $data ) ?>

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
						<?php endforeach;
					endif; ?>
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
        </div>
		<?php
	}

	protected function slider_image_video( $slide, $data ) {
		$media = $slide['slider_image']; // This is the array you logged
		if ( isset( $media['id'] ) ) {
			$mime_type = get_post_mime_type( $media['id'] );

			if ( strpos( $mime_type, 'video/' ) === 0 ) {
				$video = $slide['slider_image']['url'] ?? '';
				?>
                <div class="bg <?php echo esc_attr( $slide['slider_bg_animation'] ); ?>">
                    <video autoplay muted loop class="slider-video">
                        <source src="<?php echo esc_url( $video ) ?>" type="video/mp4">
                    </video>
                </div>
				<?php
			} else {
				$image = wp_get_attachment_image_url( $slide['slider_image']['id'], $data['thumbnail_size'] );
				if ( ! $image ) {
					$image = $slide['slider_image']['url'];
				}
				?>
                <div class="bg <?php echo esc_attr( $slide['slider_bg_animation'] ); ?>"
                     style="background-image:url(<?php echo esc_url( $image ) ?>)"></div>
				<?php
			}
		}
	}

	protected function slider_subtitle( $slide ) {
		$sub_title_animation = ! empty( $slide['animi_sub_title'] ) ? 'has-animation' : '';

		if ( $slide['slider_subtitle'] ) : ?>
            <div class="slider_sub_title_wrap rawadd-animate-wrap">
				<?php if ( $slide['split_words_title'] !== 'yes' ) : ?>
                    <div class="slider_sub_title slider-content-item <?php echo esc_attr( $sub_title_animation ) ?>"
                         data-animation="<?php echo esc_attr( $slide['animi_sub_title'] ); ?>">
						<?php echo $slide['slider_subtitle'] ?></div>
				<?php else : ?>
                    <div class="slider_sub_title">
						<?php
						$sub_title      = wp_strip_all_tags( $slide['slider_subtitle'] );
						$animi_duration = $slide['duration_sub_title'];
						$split_subtitle = $this->custom_split_with_space_after( $sub_title );
						$total_split    = $animi_duration / count( $split_subtitle );

						foreach ( $split_subtitle as $i => $char ) {
							printf(
								"<div class='slider-content-item %s' data-animation='%s' style='display:inline-block; %s'>%s</div>",
								esc_attr( $sub_title_animation ),
								esc_attr( $slide['animi_sub_title'] ),
								esc_attr( 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms' ),
								str_replace( ' ', '&nbsp;', esc_html( $char ) )
							);
						}
						?>
                    </div>
				<?php endif ?>
            </div>
		<?php endif;
	}

	protected function slider_title_render( $slide ) {
		$title_animation = ! empty( $slide['animi_title'] ) ? 'has-animation' : '';
		if ( $slide['slider_title'] ) :?>
            <div class="slider_title_wrap rawadd-animate-wrap">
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
							printf(
								"<div class='slider-content-item %s' data-animation='%s' style='display:inline-block; %s'>%s</div>",
								esc_attr( $title_animation ),
								esc_attr( $slide['animi_title'] ),
								esc_attr( 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms' ),
								str_replace( ' ', '&nbsp;', esc_html( $char ) )
							);
						}
						?>
                    </h2>
				<?php endif ?>
            </div>
		<?php endif;
	}

	protected function slider_description( $slide ) {
		$description_animation = ! empty( $slide['animi_description'] ) ? 'has-animation' : '';

		if ( $slide['slider_description'] ) : ?>
            <div class="slider_description_wrap rawadd-animate-wrap">

				<?php if ( $slide['split_words_description'] !== 'yes' ) : ?>
                    <div class="slider_description slider-content-item <?php echo esc_attr( $description_animation ) ?>"
                         data-animation="<?php echo esc_attr( $slide['animi_description'] ); ?>">
						<?php echo $slide['slider_description'] ?></div>

				<?php else : ?>
                    <div class="slider_description">
						<?php
						$description       = wp_strip_all_tags( $slide['slider_description'] );
						$animi_duration    = $slide['duration_description'];
						$split_description = $this->custom_split_with_space_after( $description );
						$total_split       = $animi_duration / count( $split_description );

						foreach ( $split_description as $i => $char ) {
							printf(
								"<div class='slider-content-item %s' data-animation='%s' style='display:inline-block; %s'>%s</div>",
								esc_attr( $description_animation ),
								esc_attr( $slide['animi_description'] ),
								esc_attr( 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms' ),
								str_replace( ' ', '&nbsp;', esc_html( $char ) )
							);
						}
						?>
                    </div>
				<?php endif ?>
            </div>
		<?php endif;
	}

	protected function slider_button( $slide, $data ) {
		$target   = $slide['slider_link']['is_external'] ? ' target="_blank"' : '';
		$nofollow = $slide['slider_link']['nofollow'] ? ' rel="nofollow"' : '';
		$btn_link = $slide['slider_link']['url'] ?: '#';

		$btn_animation = ! empty( $slide['animi_button'] ) ? 'has-animation' : '';
		if ( $data['button_text'] ) : ?>
            <div class="slider_button_wrap rawadd-animate-wrap">
                <div class="slider_button slider-content-item <?php echo esc_attr( $btn_animation ) ?>"
                     data-animation="<?php echo esc_attr( $slide['animi_button'] ); ?>"
                     href="<?php echo esc_url( $btn_link ) ?>" <?php echo $target . $nofollow; ?>>
					<?php $this->traits_btn_render( $data ); ?>
                </div>
            </div>
		<?php endif;
	}

}