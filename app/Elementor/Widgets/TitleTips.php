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

class TitleTips extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Title Tips', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-title-tips';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-badge-info';
	}

	public function get_keywords() {
		return [ 'tooltip', 'tips', 'title', 'hint', 'popup', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Title Tips', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Tooltip Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Arrow Top Dark', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Arrow Bottom', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Arrow Left', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Arrow Right', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Card Light', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Glassmorphism', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Gradient', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Neon', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Minimal Dot', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Wide Card', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'trigger_type',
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

		$repeater = new Repeater();

		$repeater->add_control(
			'trigger_text',
			[
				'label'   => esc_html__( 'Trigger Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'hover me', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'tooltip_content',
			[
				'label'   => esc_html__( 'Tooltip Content', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'This is a helpful tooltip message.', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'tooltip_icon',
			[
				'label' => esc_html__( 'Tooltip Icon', 'raw-addons' ),
				'type'  => Controls_Manager::ICONS,
			]
		);

		$repeater->add_control(
			'accent_color',
			[
				'label' => esc_html__( 'Accent Color', 'raw-addons' ),
				'type'  => Controls_Manager::COLOR,
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Tooltips', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'trigger_text'    => esc_html__( 'Hover me', 'raw-addons' ),
						'tooltip_content' => esc_html__( 'This is a helpful tooltip.', 'raw-addons' ),
					],
					[
						'trigger_text'    => esc_html__( 'And me', 'raw-addons' ),
						'tooltip_content' => esc_html__( 'Another tooltip message here.', 'raw-addons' ),
					],
				],
				'title_field' => '{{{ trigger_text }}}',
			]
		);

		$this->add_control(
			'display_mode',
			[
				'label'   => esc_html__( 'Display Mode', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'inline',
				'options' => [
					'inline' => esc_html__( 'Inline Row', 'raw-addons' ),
					'block'  => esc_html__( 'Block Column', 'raw-addons' ),
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_trigger_style',
			[
				'label' => esc_html__( 'Trigger Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'trigger_typo',
				'selector' => '{{WRAPPER}} .tt-trigger',
			]
		);

		$this->add_control(
			'trigger_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tt-trigger' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'trigger_underline_color',
			[
				'label'     => esc_html__( 'Underline Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tt-trigger' => 'border-bottom-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_tooltip_style',
			[
				'label' => esc_html__( 'Tooltip Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'tooltip_typo',
				'selector' => '{{WRAPPER}} .tt-box',
			]
		);

		$this->add_control(
			'tooltip_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tt-box' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'tooltip_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tt-box' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'tooltip_max_width',
			[
				'label'      => esc_html__( 'Max Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 400 ] ],
				'default'    => [ 'size' => 220 ],
				'selectors'  => [ '{{WRAPPER}} .tt-box' => 'max-width: {{SIZE}}px;' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'tooltip_shadow',
				'selector' => '{{WRAPPER}} .tt-box',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/title-tips/default', $settings );
	}
}
