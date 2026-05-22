<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MetroGrid extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Metro Grid', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-metro-grid';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-inner-section';
	}

	public function get_keywords() {
		return [ 'metro', 'grid', 'tile', 'bento', 'mosaic', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Metro Grid', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Grid Pattern', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Classic 2-Col', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Featured First', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — 3-Col Equal', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Wide + Narrow', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Big Center', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — L-Shape Featured', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Checkerboard', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Magazine Style', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Bento Grid', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Asymmetric Hero', 'raw-addons' ),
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
				'default' => esc_html__( 'Tile Title', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'raw-addons' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'tile_size',
			[
				'label'   => esc_html__( 'Tile Size', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'small',
				'options' => [
					'small' => esc_html__( '1×1 Small', 'raw-addons' ),
					'wide'  => esc_html__( '2×1 Wide', 'raw-addons' ),
					'tall'  => esc_html__( '1×2 Tall', 'raw-addons' ),
					'large' => esc_html__( '2×2 Large', 'raw-addons' ),
				],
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

		$repeater->add_control(
			'accent_color',
			[
				'label' => esc_html__( 'Tile Accent Color', 'raw-addons' ),
				'type'  => Controls_Manager::COLOR,
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Tiles', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'title' => 'Featured', 'tile_size' => 'large', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'title' => 'Item 2',   'tile_size' => 'small', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'title' => 'Item 3',   'tile_size' => 'wide',  'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'title' => 'Item 4',   'tile_size' => 'small', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'title' => 'Item 5',   'tile_size' => 'tall',  'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->add_control(
			'gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'size' => 12 ],
				'selectors'  => [ '{{WRAPPER}} .mg-grid' => 'gap: {{SIZE}}px;' ],
			]
		);

		$this->add_control(
			'base_height',
			[
				'label'      => esc_html__( 'Base Cell Height (px)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => [ 'px' => [ 'min' => 80, 'max' => 400 ] ],
				'default'    => [ 'size' => 180 ],
				'selectors'  => [ '{{WRAPPER}} .mg-grid' => 'grid-auto-rows: {{SIZE}}px;' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Tile Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'tile_title_typo',
				'selector' => '{{WRAPPER}} .mg-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .mg-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label'     => esc_html__( 'Overlay Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(15,23,42,0.5)',
				'selectors' => [ '{{WRAPPER}} .mg-overlay' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'tile_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .mg-tile' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/metro-grid/default', $settings );
	}
}
