<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RadarChart extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Radar Chart', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-radar-chart';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-chart-scatter';
	}

	public function get_keywords() {
		return [ 'radar', 'spider', 'chart', 'skill', 'data', 'raw' ];
	}

	public function get_script_depends() {
		return [ 'chartjs' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Radar Chart', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'   => esc_html__( 'Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'layout-1',
			'options' => [
				'layout-1'  => esc_html__( 'Style 1 — Classic', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Dark Theme', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Filled Area', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Multi-Dataset', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Pastel', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Minimal (No Grid Fill)', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Large', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Compact', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Neon', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Skill / Performance', 'raw-addons' ),
			],
		] );

		$this->add_control( 'axes', [
			'label'   => esc_html__( 'Axes / Categories (comma-separated)', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Speed, Design, Usability, Features, Support', 'raw-addons' ),
		] );

		$this->add_control( 'chart_height', [
			'label'   => esc_html__( 'Chart Height (px)', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 380,
			'min'     => 150,
			'max'     => 700,
		] );

		$this->add_control( 'show_legend', [
			'label'        => esc_html__( 'Show Legend', 'raw-addons' ),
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
			'default' => esc_html__( 'Product', 'raw-addons' ),
		] );

		$rep->add_control( 'ds_values', [
			'label'       => esc_html__( 'Values (comma-separated)', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => '80, 65, 90, 75, 85',
			'description' => esc_html__( 'One value per axis.', 'raw-addons' ),
		] );

		$rep->add_control( 'ds_color', [
			'label'   => esc_html__( 'Color', 'raw-addons' ),
			'type'    => Controls_Manager::COLOR,
			'default' => '#3b82f6',
		] );

		$this->add_control( 'datasets', [
			'label'       => esc_html__( 'Datasets', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [
				[ 'ds_label' => esc_html__( 'Product A', 'raw-addons' ), 'ds_values' => '80, 65, 90, 75, 85', 'ds_color' => '#3b82f6' ],
				[ 'ds_label' => esc_html__( 'Product B', 'raw-addons' ), 'ds_values' => '55, 80, 60, 85, 70', 'ds_color' => '#22c55e' ],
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
			'selectors' => [ '{{WRAPPER}} .rc-chart-wrap' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'chart_padding', [
			'label'      => esc_html__( 'Padding', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px' ],
			'selectors'  => [ '{{WRAPPER}} .rc-chart-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_control( 'chart_title', [
			'label' => esc_html__( 'Chart Title', 'raw-addons' ),
			'type'  => Controls_Manager::TEXT,
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/radar-chart/default', $settings );
	}
}
