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

class JustifiedGrid extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Justified Grid', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-justified-grid';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-gallery-justified';
	}

	public function get_keywords() {
		return [ 'justified', 'grid', 'gallery', 'masonry', 'photo', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Justified Grid', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Item Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Classic', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Dark Overlay', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Caption Below', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Overlay Slide Up', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Rounded Corners', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Polaroid Frame', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Zoom Hover', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Colored Border', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Glassmorphism Overlay', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Label Badge', 'raw-addons' ),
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
			'caption',
			[
				'label' => esc_html__( 'Caption', 'raw-addons' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'badge',
			[
				'label' => esc_html__( 'Badge Label', 'raw-addons' ),
				'type'  => Controls_Manager::TEXT,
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
			'images',
			[
				'label'       => esc_html__( 'Images', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array_fill( 0, 6, [ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ] ),
				'title_field' => esc_html__( 'Image', 'raw-addons' ),
			]
		);

		$this->add_control(
			'row_height',
			[
				'label'   => esc_html__( 'Row Height (px)', 'raw-addons' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [ 'px' => [ 'min' => 80, 'max' => 400 ] ],
				'default' => [ 'size' => 200 ],
			]
		);

		$this->add_control(
			'gap',
			[
				'label'   => esc_html__( 'Gap (px)', 'raw-addons' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'default' => [ 'size' => 6 ],
			]
		);

		$this->add_control(
			'last_row',
			[
				'label'   => esc_html__( 'Last Row', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left'    => esc_html__( 'Align Left', 'raw-addons' ),
					'justify' => esc_html__( 'Justify', 'raw-addons' ),
					'hide'    => esc_html__( 'Hide Incomplete', 'raw-addons' ),
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Item Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label'     => esc_html__( 'Overlay Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(15,23,42,0.65)',
				'selectors' => [ '{{WRAPPER}} .jg-overlay' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'caption_typo',
				'selector' => '{{WRAPPER}} .jg-caption',
			]
		);

		$this->add_control(
			'caption_color',
			[
				'label'     => esc_html__( 'Caption Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .jg-caption' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/justified-grid/default', $settings );
	}
}
