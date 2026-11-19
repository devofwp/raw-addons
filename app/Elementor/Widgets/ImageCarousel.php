<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ImageCarousel extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Image Carousel', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-image-carousel';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-gallery-horizontal';
	}

	public function get_keywords() {
		return [ 'image', 'carousel', 'slider', 'gallery', 'raw' ];
	}

	public function get_script_depends() {
		return [ 'swiper' ];
	}

	public function get_style_depends() {
		return [ 'e-swiper' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Image Carousel', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Card Style', 'raw-addons' ),
				'description' => esc_html__( 'Switches between ten preset slide designs.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Clean Slide', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Overlay Caption', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Caption Below', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Zoom on Hover', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Polaroid Frame', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Glassmorphism', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Dark Cinematic', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Rounded Card', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Split Caption', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Minimal Strip', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'       => esc_html__( 'Image', 'raw-addons' ),
				'description' => esc_html__( 'Slides without an image are skipped.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'description' => esc_html__( 'Shown on the slide in every style except Styles 1 and 4.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'caption',
			[
				'label'       => esc_html__( 'Caption', 'raw-addons' ),
				'description' => esc_html__( 'Shown in every style except Styles 1, 4 and 6.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'description'   => esc_html__( 'Leave empty to make the slide not clickable.', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'show_external' => true,
			]
		);

		$this->add_control(
			'slides',
			[
				'label'       => esc_html__( 'Slides', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array_fill( 0, 4, [ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ] ),
				'title_field' => '{{{ title || "Slide" }}}',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_settings',
			[
				'label' => esc_html__( 'Carousel Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'slides_per_view',
			[
				'label'   => esc_html__( 'Slides Per View', 'raw-addons' ),
				'description' => esc_html__( 'Number of slides visible at once on this screen size.', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options' => [
					'1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5',
				],
			]
		);

		$this->add_control(
			'gap',
			[
				'label'   => esc_html__( 'Gap (px)', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 24,
				'min'     => 0,
				'max'     => 80,
			]
		);

		$this->add_control(
			'image_height',
			[
				'label'      => esc_html__( 'Image Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 700 ] ],
				'selectors'  => [ '{{WRAPPER}} .ic-img' => 'height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'loop',
			[
				'label'        => esc_html__( 'Loop', 'raw-addons' ),
				'description'  => esc_html__( 'Starts again from the first slide after the last one.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Autoplay', 'raw-addons' ),
				'description'  => esc_html__( 'Moves to the next slide on its own.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'       => esc_html__( 'Autoplay Delay (ms)', 'raw-addons' ),
				'description' => esc_html__( 'Milliseconds each slide stays before the next one, from 1000 to 10000.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 3500,
				'min'         => 1000,
				'max'         => 10000,
				'condition'   => [ 'autoplay' => 'yes' ],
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
				'label'        => esc_html__( 'Show Dots', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'img_radius',
			[
				'label'      => esc_html__( 'Image Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .ic-img, {{WRAPPER}} .ic-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label'       => esc_html__( 'Overlay Color', 'raw-addons' ),
				'description' => esc_html__( 'Applies only to the overlay styles 2, 6, 7 and 9.', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'selectors'   => [ '{{WRAPPER}} .ic-overlay' => 'background: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Title', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .ic-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .ic-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'caption_color',
			[
				'label'     => esc_html__( 'Caption Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .ic-caption' => 'color: {{VALUE}};' ],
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
			'nav_bg',
			[
				'label'     => esc_html__( 'Arrow Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'background-color: {{VALUE}};' ],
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

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .ic-card',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/image-carousel/default', $settings );
	}
}
