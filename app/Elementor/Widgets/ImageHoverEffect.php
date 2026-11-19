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
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ImageHoverEffect extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Image Hover Effect', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-image-hover-effect';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-image-play';
	}

	public function get_keywords() {
		return [ 'image', 'hover', 'effect', 'overlay', 'zoom', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Image Hover Effect', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Effect Style', 'raw-addons' ),
				'description' => esc_html__( 'The animation played when the pointer moves over the image.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Zoom In', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Zoom Out', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Slide Up Overlay', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Slide Down Overlay', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Fade Overlay', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Tilt 3D', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Horizontal Wipe', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Rotate Zoom', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Grayscale to Color', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Clip Reveal', 'raw-addons' ),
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
			'title',
			[
				'label'   => esc_html__( 'Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Image Title', 'raw-addons' ),
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'   => esc_html__( 'Subtitle', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Creative description', 'raw-addons' ),
			]
		);

		$this->add_control(
			'link',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'description'   => esc_html__( 'Makes the whole image clickable. Leave empty for no link.', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'show_external' => true,
			]
		);

		$this->add_control(
			'icon',
			[
				'label'       => esc_html__( 'Overlay Icon', 'raw-addons' ),
				'description' => esc_html__( 'Shown in the overlay above the title. Leave empty for no icon.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label'      => esc_html__( 'Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 800 ] ],
				'default'    => [ 'size' => 320 ],
				'selectors'  => [ '{{WRAPPER}} .ihe-figure' => 'height: {{SIZE}}{{UNIT}};' ],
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

		$this->add_control(
			'overlay_color',
			[
				'label'       => esc_html__( 'Overlay Color', 'raw-addons' ),
				'description' => esc_html__( 'Color of the layer that holds the title, subtitle and icon.', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => 'rgba(15,23,42,0.7)',
				'selectors'   => [ '{{WRAPPER}} .ihe-overlay' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'selector' => '{{WRAPPER}} .ihe-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .ihe-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label'     => esc_html__( 'Subtitle Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.75)',
				'selectors' => [ '{{WRAPPER}} .ihe-subtitle' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ihe-figure' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .ihe-overlay' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .ihe-figure',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/image-hover-effect/default', $settings );
	}
}
