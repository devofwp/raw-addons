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
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class StepFlow extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Step Flow', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-step-flow';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-git-fork';
	}

	public function get_keywords() {
		return [ 'steps', 'flow', 'process', 'how to', 'guide', 'numbered', 'workflow' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_connector();
		$this->style_step();
		$this->style_text();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Steps', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Horizontal Arrow', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Vertical Left', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Numbered Circle', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Icon Cards', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Zigzag', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Progress Track', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Boxed Fill', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Dotted Line', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Gradient Number', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Minimal Inline', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Step Title', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'   => esc_html__( 'Description', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Brief description of this step.', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'icon',
			[
				'label'   => esc_html__( 'Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => '', 'library' => '' ],
			]
		);

		$repeater->add_control(
			'step_color',
			[
				'label'     => esc_html__( 'Step Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .sf-step-num' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} {{CURRENT_ITEM}} .sf-connector' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'steps',
			[
				'label'       => esc_html__( 'Steps', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'title' => esc_html__( 'Sign Up',       'raw-addons' ), 'description' => esc_html__( 'Create your free account in seconds.', 'raw-addons' ) ],
					[ 'title' => esc_html__( 'Configure',     'raw-addons' ), 'description' => esc_html__( 'Set up your preferences and settings.', 'raw-addons' ) ],
					[ 'title' => esc_html__( 'Go Live',       'raw-addons' ), 'description' => esc_html__( 'Launch and start getting results.', 'raw-addons' ) ],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function style_connector() {
		$this->start_controls_section(
			'sec_style_connector',
			[
				'label' => esc_html__( 'Connector', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'connector_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'default'   => '#e5e7eb',
				'selectors' => [ '{{WRAPPER}} .raw-addons-step-flow .sf-connector' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'connector_size',
			[
				'label'      => esc_html__( 'Thickness', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 2 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-step-flow.horizontal .sf-connector' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-step-flow.vertical .sf-connector'   => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_step() {
		$this->start_controls_section(
			'sec_style_step',
			[
				'label' => esc_html__( 'Step Indicator', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'step_size',
			[
				'label'      => esc_html__( 'Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 44 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-step-flow .sf-step-num' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'step_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'default'   => '#3b82f6',
				'selectors' => [ '{{WRAPPER}} .raw-addons-step-flow .sf-step-num' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'step_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text / Icon Color', 'raw-addons' ),
				'default'   => '#fff',
				'selectors' => [ '{{WRAPPER}} .raw-addons-step-flow .sf-step-num' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'step_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50',
					'unit' => '%', 'isLinked' => true,
				],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-step-flow .sf-step-num' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_text() {
		$this->start_controls_section(
			'sec_style_text',
			[
				'label' => esc_html__( 'Text', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .raw-addons-step-flow .sf-title' ]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-step-flow .sf-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'desc_typo', 'selector' => '{{WRAPPER}} .raw-addons-step-flow .sf-desc' ]
		);

		$this->add_control(
			'desc_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Description Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-step-flow .sf-desc' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/step-flow/default', $data );
	}
}
