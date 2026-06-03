<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AdvancedSlider extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Advanced Slider', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-advanced-slider';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-gallery-vertical';
	}

	public function get_keywords() {
		return [ 'advanced', 'slider', 'hero', 'banner', 'fullscreen', 'raw' ];
	}

	public function get_script_depends() {
		return [ 'swiper' ];
	}

	public function get_style_depends() {
		return [ 'e-swiper' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_slides',
			[
				'label' => esc_html__( 'Slides', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Full Screen Hero', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Split 50/50', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Boxed Center', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Bottom Overlay', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Side Caption', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Minimal Text', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Ken Burns', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Gradient Overlay', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Stacked Content', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Magazine Header', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'bg_image',
			[
				'label'   => esc_html__( 'Background Image', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'bg_color',
			[
				'label'   => esc_html__( 'Background Color', 'raw-addons' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#0f172a',
			]
		);

		$repeater->add_control(
			'overlay_opacity',
			[
				'label'   => esc_html__( 'Overlay Opacity (%)', 'raw-addons' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default' => [ 'size' => 50 ],
			]
		);

		$repeater->add_control(
			'kicker',
			[
				'label' => esc_html__( 'Kicker / Label', 'raw-addons' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'   => esc_html__( 'Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Slide Title', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'raw-addons' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'raw-addons' ),
				'type'  => Controls_Manager::TEXTAREA,
				'rows'  => 2,
			]
		);

		$repeater->add_control(
			'btn1_text',
			[
				'label'   => esc_html__( 'Button 1 Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Get Started', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'btn1_url',
			[
				'label'         => esc_html__( 'Button 1 URL', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'show_external' => true,
			]
		);

		$repeater->add_control(
			'btn2_text',
			[
				'label' => esc_html__( 'Button 2 Text', 'raw-addons' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'btn2_url',
			[
				'label'         => esc_html__( 'Button 2 URL', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'show_external' => true,
			]
		);

		$repeater->add_control(
			'content_align',
			[
				'label'   => esc_html__( 'Text Align', 'raw-addons' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left'   => [ 'title' => esc_html__( 'Left', 'raw-addons' ),   'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => esc_html__( 'Right', 'raw-addons' ),  'icon' => 'eicon-text-align-right' ],
				],
				'default' => 'left',
			]
		);

		$this->add_control(
			'slides',
			[
				'label'       => esc_html__( 'Slides', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'title'    => esc_html__( 'First Slide Title', 'raw-addons' ),
						'subtitle' => esc_html__( 'A compelling subtitle here', 'raw-addons' ),
						'btn1_text'=> esc_html__( 'Get Started', 'raw-addons' ),
					],
					[
						'title'    => esc_html__( 'Second Slide Title', 'raw-addons' ),
						'subtitle' => esc_html__( 'Another great subtitle', 'raw-addons' ),
						'btn1_text'=> esc_html__( 'Learn More', 'raw-addons' ),
					],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_settings',
			[
				'label' => esc_html__( 'Slider Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'slide_height',
			[
				'label'      => esc_html__( 'Slide Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [ 'px' => [ 'min' => 200, 'max' => 1200 ], 'vh' => [ 'min' => 30, 'max' => 100 ] ],
				'default'    => [ 'size' => 100, 'unit' => 'vh' ],
				'selectors'  => [ '{{WRAPPER}} .ads-slide' => 'min-height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'effect',
			[
				'label'   => esc_html__( 'Transition Effect', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'fade',
				'options' => [
					'slide' => esc_html__( 'Slide', 'raw-addons' ),
					'fade'  => esc_html__( 'Fade', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'speed',
			[
				'label'   => esc_html__( 'Transition Speed (ms)', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 800,
				'min'     => 200,
				'max'     => 3000,
			]
		);

		$this->add_control(
			'loop',
			[
				'label'        => esc_html__( 'Loop', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Autoplay', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 5000,
				'min'       => 1000,
				'condition' => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'arrows',
			[
				'label'        => esc_html__( 'Show Arrows', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'pagination',
			[
				'label'        => esc_html__( 'Show Pagination', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'pagination_type',
			[
				'label'     => esc_html__( 'Pagination Type', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'bullets',
				'options'   => [
					'bullets'  => esc_html__( 'Bullets', 'raw-addons' ),
					'fraction' => esc_html__( 'Fraction', 'raw-addons' ),
					'progressbar' => esc_html__( 'Progress Bar', 'raw-addons' ),
				],
				'condition' => [ 'pagination' => 'yes' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Content Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label'   => esc_html__( 'Default Overlay Color', 'raw-addons' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#000000',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'kicker_typo',
				'label'    => esc_html__( 'Kicker', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .ads-kicker',
			]
		);

		$this->add_control(
			'kicker_color',
			[
				'label'     => esc_html__( 'Kicker Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#93c5fd',
				'selectors' => [ '{{WRAPPER}} .ads-kicker' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Title', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .ads-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .ads-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Description Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,.8)',
				'selectors' => [ '{{WRAPPER}} .ads-desc, {{WRAPPER}} .ads-subtitle' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'nav_color',
			[
				'label'     => esc_html__( 'Arrow Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'dot_color',
			[
				'label'     => esc_html__( 'Dot Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}}; opacity: 1;' ],
			]
		);

		$this->add_control(
			'dot_active_color',
			[
				'label'     => esc_html__( 'Active Dot Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/advanced-slider/default', $settings );
	}
}
