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
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RemoteCarousel extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Remote Carousel', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-remote-carousel';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-radio-tower';
	}

	public function get_keywords() {
		return [ 'remote', 'carousel', 'thumbs', 'slider', 'gallery', 'raw' ];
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
				'label' => esc_html__( 'Slides', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Navigation Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Bottom Thumbnails', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Left Sidebar Thumbs', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Right Sidebar Thumbs', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Dot + Number Nav', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Text Nav List', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Progress + Counter', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Top Strip Nav', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Accordion Titles', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Film Strip', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Dot + Caption Map', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Image', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'   => esc_html__( 'Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Slide Title', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'caption',
			[
				'label' => esc_html__( 'Caption / Description', 'raw-addons' ),
				'type'  => Controls_Manager::TEXTAREA,
				'rows'  => 2,
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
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
				'default'     => [
					[ 'title' => esc_html__( 'First Slide', 'raw-addons' ),  'caption' => esc_html__( 'Caption for the first slide', 'raw-addons' ) ],
					[ 'title' => esc_html__( 'Second Slide', 'raw-addons' ), 'caption' => esc_html__( 'Caption for the second slide', 'raw-addons' ) ],
					[ 'title' => esc_html__( 'Third Slide', 'raw-addons' ),  'caption' => esc_html__( 'Caption for the third slide', 'raw-addons' ) ],
					[ 'title' => esc_html__( 'Fourth Slide', 'raw-addons' ), 'caption' => esc_html__( 'Caption for the fourth slide', 'raw-addons' ) ],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_settings',
			[
				'label' => esc_html__( 'Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'main_height',
			[
				'label'      => esc_html__( 'Main Image Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [ 'px' => [ 'min' => 200, 'max' => 900 ], 'vh' => [ 'min' => 20, 'max' => 100 ] ],
				'default'    => [ 'size' => 500, 'unit' => 'px' ],
				'selectors'  => [ '{{WRAPPER}} .rc-main-slide img' => 'height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'thumb_size',
			[
				'label'      => esc_html__( 'Thumb Size (px)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => [ 'px' => [ 'min' => 40, 'max' => 200 ] ],
				'default'    => [ 'size' => 80 ],
				'selectors'  => [ '{{WRAPPER}} .rc-thumb-slide img' => 'width: {{SIZE}}px; height: {{SIZE}}px;' ],
				'condition'  => [
					'layout' => [ 'layout-1', 'layout-2', 'layout-3', 'layout-7', 'layout-9' ],
				],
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
				'default'      => '',
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 4000,
				'min'       => 1000,
				'condition' => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'main_arrows',
			[
				'label'        => esc_html__( 'Main Slide Arrows', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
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
			'main_radius',
			[
				'label'      => esc_html__( 'Main Image Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .rc-main-slide img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'thumb_radius',
			[
				'label'      => esc_html__( 'Thumb Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .rc-thumb-slide img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'thumb_active_border',
			[
				'label'     => esc_html__( 'Active Thumb Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#3b82f6',
				'selectors' => [ '{{WRAPPER}} .rc-thumb-slide.swiper-slide-thumb-active img, {{WRAPPER}} .rc-thumb-slide.is-active img' => 'border-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'caption_typo',
				'selector' => '{{WRAPPER}} .rc-caption',
			]
		);

		$this->add_control(
			'caption_color',
			[
				'label'     => esc_html__( 'Caption Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rc-caption' => 'color: {{VALUE}};' ],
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

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/remote-carousel/default', $settings );
	}
}
