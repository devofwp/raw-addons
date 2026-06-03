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

class BarChart extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Bar Chart', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-bar-chart';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-bar-chart-2';
	}

	public function get_keywords() {
		return [ 'bar', 'chart', 'graph', 'data', 'statistics', 'raw' ];
	}

	public function get_script_depends() {
		return [ 'chartjs' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Bar Chart', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'   => esc_html__( 'Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'layout-1',
			'options' => [
				'layout-1'  => esc_html__( 'Style 1 — Vertical Classic', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Horizontal Bars', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Grouped Multi-Dataset', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Stacked', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Dark Theme', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Gradient Tones', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Rounded Bars', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Minimal (No Grid)', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Outlined Bars', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Neon Glow', 'raw-addons' ),
			],
		] );

		$this->add_control( 'x_labels', [
			'label'   => esc_html__( 'X-Axis Labels (comma-separated)', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Jan, Feb, Mar, Apr, May, Jun', 'raw-addons' ),
		] );

		$this->add_control( 'chart_height', [
			'label'   => esc_html__( 'Chart Height (px)', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 350,
			'min'     => 100,
			'max'     => 800,
		] );

		$this->add_control( 'show_legend', [
			'label'        => esc_html__( 'Show Legend', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
		] );

		$this->add_control( 'show_grid', [
			'label'        => esc_html__( 'Show Grid Lines', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
		] );

		$this->add_control( 'animation_duration', [
			'label'   => esc_html__( 'Animation Duration (ms)', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 800,
			'min'     => 0,
			'max'     => 3000,
		] );

		$rep = new Repeater();

		$rep->add_control( 'ds_label', [
			'label'   => esc_html__( 'Dataset Label', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Dataset', 'raw-addons' ),
		] );

		$rep->add_control( 'ds_values', [
			'label'       => esc_html__( 'Values (comma-separated)', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => '12, 19, 8, 15, 22, 10',
			'description' => esc_html__( 'One value per X-axis label.', 'raw-addons' ),
		] );

		$rep->add_control( 'ds_color', [
			'label'   => esc_html__( 'Bar Color', 'raw-addons' ),
			'type'    => Controls_Manager::COLOR,
			'default' => '#3b82f6',
		] );

		$this->add_control( 'datasets', [
			'label'       => esc_html__( 'Datasets', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [
				[ 'ds_label' => esc_html__( 'Revenue', 'raw-addons' ), 'ds_values' => '12, 19, 8, 15, 22, 10', 'ds_color' => '#3b82f6' ],
				[ 'ds_label' => esc_html__( 'Expenses', 'raw-addons' ), 'ds_values' => '7, 11, 5, 9, 13, 6',  'ds_color' => '#22c55e' ],
			],
			'title_field' => '{{{ ds_label }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'chart_bg', [
			'label'     => esc_html__( 'Chart Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .bc-chart-wrap' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'chart_padding', [
			'label'      => esc_html__( 'Padding', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px' ],
			'selectors'  => [ '{{WRAPPER}} .bc-chart-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_control( 'chart_title', [
			'label' => esc_html__( 'Chart Title', 'raw-addons' ),
			'type'  => Controls_Manager::TEXT,
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/bar-chart/default', $settings );
	}
}
