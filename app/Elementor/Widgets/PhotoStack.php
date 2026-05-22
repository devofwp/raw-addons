<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PhotoStack extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Photo Stack', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-photo-stack';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-media-carousel';
	}

	public function get_keywords() {
		return [ 'photo', 'stack', 'polaroid', 'fan', 'card', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Photo Stack', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Stack Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Fan Right', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Fan Left', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Spread Horizontal', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Scattered', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Z-Depth Layers', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Polaroid Fan', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Card Deck', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Circular Arc', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Peek Grid', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Hover Reveal', 'raw-addons' ),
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
				'label'       => esc_html__( 'Photos', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array_fill( 0, 4, [ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ] ),
				'title_field' => esc_html__( 'Photo', 'raw-addons' ),
			]
		);

		$this->add_responsive_control(
			'image_width',
			[
				'label'      => esc_html__( 'Image Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 80, 'max' => 400 ] ],
				'default'    => [ 'size' => 200 ],
				'selectors'  => [ '{{WRAPPER}} .ps-photo' => 'width: {{SIZE}}px;' ],
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label'      => esc_html__( 'Image Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 80, 'max' => 400 ] ],
				'default'    => [ 'size' => 240 ],
				'selectors'  => [ '{{WRAPPER}} .ps-photo' => 'height: {{SIZE}}px;' ],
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
			'radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .ps-photo' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'photo_shadow',
				'selector' => '{{WRAPPER}} .ps-photo',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/photo-stack/default', $settings );
	}
}
