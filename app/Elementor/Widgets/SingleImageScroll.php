<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SingleImageScroll extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Single Image Scroll', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-single-image-scroll';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-scroll';
	}

	public function get_keywords() {
		return [ 'image', 'scroll', 'parallax', 'reveal', 'animation', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Single Image Scroll', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Effect Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Parallax Depth', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Reveal from Top', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Reveal from Left', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Scale Up on Enter', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Clip Path Reveal', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Frame with Border', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Sticky Scroll', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Fade + Slide Up', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Tilt Parallax', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Split Reveal', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'image',
			[
				'label'   => esc_html__( 'Image', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$this->add_control(
			'alt',
			[
				'label'       => esc_html__( 'Alt Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Image description', 'raw-addons' ),
			]
		);

		$this->add_control(
			'link',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'show_external' => true,
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label'      => esc_html__( 'Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 900 ] ],
				'default'    => [ 'size' => 420 ],
				'selectors'  => [ '{{WRAPPER}} .sis-figure' => 'height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'parallax_speed',
			[
				'label'     => esc_html__( 'Parallax Intensity (0–1)', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'   => [ 'size' => 40 ],
				'condition' => [ 'layout' => [ 'layout-1', 'layout-9' ] ],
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
				'selectors'  => [ '{{WRAPPER}} .sis-figure, {{WRAPPER}} .sis-figure img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'img_shadow',
				'selector' => '{{WRAPPER}} .sis-figure',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'img_border',
				'selector' => '{{WRAPPER}} .sis-figure',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/single-image-scroll/default', $settings );
	}
}
