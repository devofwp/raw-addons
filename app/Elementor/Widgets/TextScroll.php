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

class TextScroll extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Text Scroll', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-text-scroll';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-scroll-text';
	}

	public function get_keywords() {
		return [ 'text', 'scroll', 'ticker', 'marquee', 'running', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Text Scroll', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Style', 'raw-addons' ),
				'description' => esc_html__( 'Switches between ten preset designs, including vertical and two-row tickers.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Ticker Left', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Ticker Right', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Vertical Up', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Large Background', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Dual Opposite', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Gradient Fade', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Outlined Text', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Neon Glow', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Stacked Rows', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — News Label', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'text',
			[
				'label'   => esc_html__( 'Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Scroll Item', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'icon',
			[
				'label'       => esc_html__( 'Icon / Divider', 'raw-addons' ),
				'description' => esc_html__( 'Optional icon shown before this item’s text.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
			]
		);

		$repeater->add_control(
			'item_color',
			[
				'label'       => esc_html__( 'Custom Color', 'raw-addons' ),
				'description' => esc_html__( 'Overrides the text color for this item only.', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'text' => esc_html__( 'Design Thinking', 'raw-addons' ) ],
					[ 'text' => esc_html__( 'Creative Solutions', 'raw-addons' ) ],
					[ 'text' => esc_html__( 'Modern UI/UX', 'raw-addons' ) ],
					[ 'text' => esc_html__( 'Clean Code', 'raw-addons' ) ],
					[ 'text' => esc_html__( 'Fast Performance', 'raw-addons' ) ],
				],
				'title_field' => '{{{ text }}}',
			]
		);

		$this->add_control(
			'ticker_label',
			[
				'label'       => esc_html__( 'Label', 'raw-addons' ),
				'description' => esc_html__( 'Badge text shown before the scrolling items; leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Breaking', 'raw-addons' ),
				'condition'   => [ 'layout' => 'layout-10' ],
			]
		);

		$this->add_control(
			'speed',
			[
				'label'       => esc_html__( 'Speed (seconds for full loop)', 'raw-addons' ),
				'description' => esc_html__( 'Higher values scroll slower.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => [ 'px' => [ 'min' => 5, 'max' => 120 ] ],
				'default'     => [ 'size' => 20 ],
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
				'label'      => esc_html__( 'Gap Between Items', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 200 ] ],
				'selectors'  => [ '{{WRAPPER}} .ts-item' => 'padding-inline-end: {{SIZE}}px;' ],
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

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'text_typo',
				'selector' => '{{WRAPPER}} .ts-item-text',
			]
		);

		$this->add_control(
			'text_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .ts-item-text' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'bg_color',
			[
				'label'     => esc_html__( 'Track Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .ts-track' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .ts-item-icon' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'track_padding',
			[
				'label'      => esc_html__( 'Track Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .ts-track' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/text-scroll/default', $settings );
	}
}
