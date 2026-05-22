<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ImageSwap extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Image Swap', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-image-swap';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-image-before-after';
	}

	public function get_keywords() {
		return [ 'image', 'swap', 'hover', 'reveal', 'before', 'after', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Image Swap', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Swap Effect', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Fade Cross', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Slide Right', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Slide Left', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Slide Up', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Flip Horizontal', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Flip Vertical', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Scale Reveal', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Diagonal Wipe', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Zoom Out/In', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Rotate Swap', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'image_primary',
			[
				'label'   => esc_html__( 'Primary Image', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$this->add_control(
			'image_secondary',
			[
				'label'   => esc_html__( 'Secondary Image (Hover)', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$this->add_control(
			'trigger',
			[
				'label'   => esc_html__( 'Trigger', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'hover',
				'options' => [
					'hover' => esc_html__( 'Hover', 'raw-addons' ),
					'click' => esc_html__( 'Click', 'raw-addons' ),
				],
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
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 800 ] ],
				'default'    => [ 'size' => 300 ],
				'selectors'  => [ '{{WRAPPER}} .isw-wrap' => 'height: {{SIZE}}{{UNIT}};' ],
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
				'selectors'  => [ '{{WRAPPER}} .isw-wrap, {{WRAPPER}} .isw-img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'wrap_shadow',
				'selector' => '{{WRAPPER}} .isw-wrap',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/image-swap/default', $settings );
	}
}
