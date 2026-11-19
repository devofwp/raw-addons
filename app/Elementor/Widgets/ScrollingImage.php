<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ScrollingImage extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Scrolling Image', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-scrolling-image';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-scroll';
	}

	public function get_keywords() {
		return [ 'scrolling', 'image', 'marquee', 'gallery', 'strip', 'slider', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Scrolling Image', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Style', 'raw-addons' ),
				'description' => esc_html__( 'Switches between ten preset designs; Style 9 shows two rows moving opposite ways.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Standard Strip', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Card Style', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Overlap Stack', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Grayscale to Color', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Large Banner', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Bordered Frame', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — 3D Perspective', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Zoom Spotlight', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Dual Row', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Vertical Strip', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'       => esc_html__( 'Image', 'raw-addons' ),
				'description' => esc_html__( 'Items without an image are skipped.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'alt',
			[
				'label'       => esc_html__( 'Alt Text', 'raw-addons' ),
				'description' => esc_html__( 'Describes the image for screen readers and search engines.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Image description', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'caption',
			[
				'label'       => esc_html__( 'Caption', 'raw-addons' ),
				'description' => esc_html__( 'Optional text shown with the image.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'description'   => esc_html__( 'Leave empty to keep the image unlinked.', 'raw-addons' ),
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
				'default'     => array_fill( 0, 5, [ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ] ),
				'title_field' => esc_html__( 'Image Item', 'raw-addons' ),
			]
		);

		$this->add_control(
			'direction',
			[
				'label'   => esc_html__( 'Direction', 'raw-addons' ),
				'description' => esc_html__( 'Way the strip moves. Style 10 always scrolls vertically.', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left'  => esc_html__( 'Left (RTL)', 'raw-addons' ),
					'right' => esc_html__( 'Right (LTR)', 'raw-addons' ),
					'up'    => esc_html__( 'Up', 'raw-addons' ),
				],
				'condition' => [ 'layout!' => 'layout-9' ],
			]
		);

		$this->add_control(
			'speed',
			[
				'label'       => esc_html__( 'Speed (seconds)', 'raw-addons' ),
				'description' => esc_html__( 'Seconds for one full loop; higher values scroll slower.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => [ 'px' => [ 'min' => 5, 'max' => 120 ] ],
				'default'     => [ 'size' => 25 ],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'        => esc_html__( 'Pause on Hover', 'raw-addons' ),
				'description'  => esc_html__( 'Stops the scrolling while the pointer is over it.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'gap',
			[
				'label'     => esc_html__( 'Gap', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'selectors' => [ '{{WRAPPER}} .si-wrap' => '--si-gap: {{SIZE}}px;' ],
			]
		);

		$this->add_control(
			'image_width',
			[
				'label'      => esc_html__( 'Image Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vw' ],
				'range'      => [ 'px' => [ 'min' => 80, 'max' => 600 ] ],
				'selectors'  => [ '{{WRAPPER}} .si-wrap' => '--si-img-w: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'image_height',
			[
				'label'      => esc_html__( 'Image Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [ 'px' => [ 'min' => 60, 'max' => 500 ] ],
				'selectors'  => [ '{{WRAPPER}} .si-wrap' => '--si-img-h: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Image Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'img_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .si-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'img_shadow',
				'selector' => '{{WRAPPER}} .si-item img',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'img_border',
				'selector' => '{{WRAPPER}} .si-item img',
			]
		);

		$this->add_control(
			'track_bg',
			[
				'label'     => esc_html__( 'Track Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .si-track' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/scrolling-image/default', $settings );
	}
}
