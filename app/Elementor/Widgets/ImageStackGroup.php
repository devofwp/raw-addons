<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ImageStackGroup extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Image Stack Group', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-image-stack-group';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	public function get_keywords() {
		return [ 'image', 'stack', 'group', 'overlap', 'avatar', 'social', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Image Stack Group', 'raw-addons' ),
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
					'layout-1'  => esc_html__( 'Style 1 — Overlap Strip', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Offset Grid', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Masonry Stack', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Layered Depth', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Spread on Hover', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Timeline Photos', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Collage', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Polaroid Wall', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Social Proof', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Cinematic Strip', 'raw-addons' ),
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
			'name',
			[
				'label' => esc_html__( 'Name / Label', 'raw-addons' ),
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
				'default'     => array_fill( 0, 5, [ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ] ),
				'title_field' => '{{{ name || "Image" }}}',
			]
		);

		$this->add_control(
			'show_count_badge',
			[
				'label'        => esc_html__( 'Show Extra Count Badge', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'layout' => 'layout-9' ],
			]
		);

		$this->add_control(
			'extra_count',
			[
				'label'     => esc_html__( 'Extra Count Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( '+2.4k', 'raw-addons' ),
				'condition' => [ 'show_count_badge' => 'yes', 'layout' => 'layout-9' ],
			]
		);

		$this->add_responsive_control(
			'item_size',
			[
				'label'      => esc_html__( 'Item Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 40, 'max' => 300 ] ],
				'default'    => [ 'size' => 80 ],
				'selectors'  => [
					'{{WRAPPER}} .isg-item' => 'width: {{SIZE}}px; height: {{SIZE}}px;',
				],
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
				'default'    => [
					'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50',
					'unit' => '%', 'isLinked' => true,
				],
				'selectors'  => [ '{{WRAPPER}} .isg-item, {{WRAPPER}} .isg-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'border_color',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .isg-item' => 'border-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'item_shadow',
				'selector' => '{{WRAPPER}} .isg-item',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/image-stack-group/default', $settings );
	}
}
