<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HotSpot extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Hot Spot', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-hot-spot';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-crosshair';
	}

	public function get_keywords() {
		return [ 'hotspot', 'hot spot', 'image', 'tooltip', 'pin', 'marker', 'interactive' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_marker();
		$this->style_tooltip();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Hot Spot', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'image',
			[
				'label'       => esc_html__( 'Image', 'raw-addons' ),
				'description' => esc_html__( 'Background image the hot spot markers are placed on.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => Utils::get_placeholder_image_src() ],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[ 'name' => 'thumbnail', 'default' => 'full' ]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'spot_title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'description' => esc_html__( 'Tooltip heading, also read out by screen readers for the marker.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Hot Spot', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'spot_content',
			[
				'label'       => esc_html__( 'Tooltip Content', 'raw-addons' ),
				'description' => esc_html__( 'Text shown in the tooltip when the marker is hovered or focused.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Describe this hot spot item here.', 'raw-addons' ),
				'rows'        => 3,
			]
		);

		$repeater->add_control(
			'spot_icon',
			[
				'label'   => esc_html__( 'Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => 'fas fa-plus', 'library' => 'fa-solid' ],
			]
		);

		$repeater->add_control(
			'spot_x',
			[
				'label'       => esc_html__( 'Position X (%)', 'raw-addons' ),
				'description' => esc_html__( 'Distance from the image’s left edge, as a percentage of its width.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'default'     => [ 'size' => 50 ],
				'range'       => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
			]
		);

		$repeater->add_control(
			'spot_y',
			[
				'label'       => esc_html__( 'Position Y (%)', 'raw-addons' ),
				'description' => esc_html__( 'Distance from the image’s top edge, as a percentage of its height.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'default'     => [ 'size' => 50 ],
				'range'       => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
			]
		);

		$repeater->add_control(
			'tooltip_position',
			[
				'label'       => esc_html__( 'Tooltip Direction', 'raw-addons' ),
				'description' => esc_html__( 'Side of the marker where the tooltip appears.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'top',
				'options'     => [
					'top'    => esc_html__( 'Top', 'raw-addons' ),
					'bottom' => esc_html__( 'Bottom', 'raw-addons' ),
					'left'   => esc_html__( 'Left', 'raw-addons' ),
					'right'  => esc_html__( 'Right', 'raw-addons' ),
				],
			]
		);

		$repeater->add_control(
			'marker_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Marker Color', 'raw-addons' ),
				'description' => esc_html__( 'Overrides the marker background for this spot only.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'spots',
			[
				'label'       => esc_html__( 'Spots', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'spot_title'   => esc_html__( 'Hot Spot 1', 'raw-addons' ),
						'spot_content' => esc_html__( 'Describe this hot spot item here.', 'raw-addons' ),
						'spot_x'       => [ 'size' => 25 ],
						'spot_y'       => [ 'size' => 40 ],
					],
					[
						'spot_title'   => esc_html__( 'Hot Spot 2', 'raw-addons' ),
						'spot_content' => esc_html__( 'Describe this hot spot item here.', 'raw-addons' ),
						'spot_x'       => [ 'size' => 65 ],
						'spot_y'       => [ 'size' => 60 ],
					],
				],
				'title_field' => '{{{ spot_title }}}',
			]
		);

		$this->add_control(
			'pulse_animation',
			[
				'label'        => esc_html__( 'Pulse Animation', 'raw-addons' ),
				'description'  => esc_html__( 'Adds an animated pulsing ring around every marker.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'raw-addons' ),
				'label_off'    => esc_html__( 'Off', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();
	}

	protected function style_marker() {
		$this->start_controls_section(
			'sec_style_marker',
			[
				'label' => esc_html__( 'Marker', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'marker_size',
			[
				'label'      => esc_html__( 'Marker Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 36 ],
				'range'      => [ 'px' => [ 'min' => 16, 'max' => 80 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-hot-spot .hotspot-marker .hotspot-dot' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'marker_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'raw-addons' ),
				'default'   => '#6c63ff',
				'selectors' => [ '{{WRAPPER}} .raw-addons-hot-spot .hotspot-marker .hotspot-dot' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'marker_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .raw-addons-hot-spot .hotspot-marker .hotspot-dot i' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'marker_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 14 ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-hot-spot .hotspot-marker .hotspot-dot i' => 'font-size: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'pulse_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Pulse Color', 'raw-addons' ),
				'default'   => '#6c63ff',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-hot-spot .hotspot-marker.has-pulse::before' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-hot-spot .hotspot-marker.has-pulse::after'  => 'background-color: {{VALUE}};',
				],
				'condition' => [ 'pulse_animation' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_tooltip() {
		$this->start_controls_section(
			'sec_style_tooltip',
			[
				'label' => esc_html__( 'Tooltip', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'tooltip_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 200 ],
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 500 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-hot-spot .hotspot-tooltip' => 'width: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'tooltip_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-hot-spot .hotspot-tooltip' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'tooltip_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'default'   => '#1a1a2e',
				'selectors' => [ '{{WRAPPER}} .raw-addons-hot-spot .hotspot-tooltip' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'tooltip_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-hot-spot .hotspot-tooltip' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'tooltip_shadow', 'selector' => '{{WRAPPER}} .raw-addons-hot-spot .hotspot-tooltip' ]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'tooltip_title_typo', 'label' => esc_html__( 'Title Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-hot-spot .hotspot-tooltip .tooltip-title' ]
		);

		$this->add_control(
			'tooltip_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .raw-addons-hot-spot .hotspot-tooltip .tooltip-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'tooltip_text_typo', 'label' => esc_html__( 'Content Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-hot-spot .hotspot-tooltip .tooltip-text' ]
		);

		$this->add_control(
			'tooltip_text_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Content Color', 'raw-addons' ),
				'default'   => 'rgba(255,255,255,0.8)',
				'selectors' => [ '{{WRAPPER}} .raw-addons-hot-spot .hotspot-tooltip .tooltip-text' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/hot-spot/default', $data );
	}
}
