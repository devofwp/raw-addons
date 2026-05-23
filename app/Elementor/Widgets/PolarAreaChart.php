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

class PolarAreaChart extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Polar Area Chart', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-polar-area-chart';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-polar-chart';
	}

	public function get_keywords() {
		return [ 'polar', 'area', 'chart', 'radial', 'data', 'raw' ];
	}

	public function get_script_depends() {
		return [ 'chartjs' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Polar Area Chart', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'   => esc_html__( 'Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'layout-1',
			'options' => [
				'layout-1'  => esc_html__( 'Style 1 — Classic', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Dark Theme', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Pastel', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Outlined Segments', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Minimal', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Vivid Colors', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Monochrome', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Large', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Compact', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Semi-Transparent', 'raw-addons' ),
			],
		] );

		$this->add_control( 'chart_height', [
			'label'   => esc_html__( 'Chart Height (px)', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 380,
			'min'     => 100,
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

		$rep->add_control( 'seg_label', [
			'label'   => esc_html__( 'Segment Label', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Category', 'raw-addons' ),
		] );

		$rep->add_control( 'seg_value', [
			'label'   => esc_html__( 'Value', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 20,
			'min'     => 0,
		] );

		$rep->add_control( 'seg_color', [
			'label'   => esc_html__( 'Color', 'raw-addons' ),
			'type'    => Controls_Manager::COLOR,
			'default' => '#3b82f6',
		] );

		$this->add_control( 'segments', [
			'label'       => esc_html__( 'Segments', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [
				[ 'seg_label' => esc_html__( 'Design', 'raw-addons' ),     'seg_value' => 40, 'seg_color' => '#3b82f6' ],
				[ 'seg_label' => esc_html__( 'Development', 'raw-addons' ),'seg_value' => 55, 'seg_color' => '#22c55e' ],
				[ 'seg_label' => esc_html__( 'Marketing', 'raw-addons' ),  'seg_value' => 30, 'seg_color' => '#f59e0b' ],
				[ 'seg_label' => esc_html__( 'Support', 'raw-addons' ),    'seg_value' => 25, 'seg_color' => '#ef4444' ],
				[ 'seg_label' => esc_html__( 'Research', 'raw-addons' ),   'seg_value' => 45, 'seg_color' => '#8b5cf6' ],
			],
			'title_field' => '{{{ seg_label }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'chart_bg', [
			'label'     => esc_html__( 'Chart Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .pac-chart-wrap' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'chart_padding', [
			'label'      => esc_html__( 'Padding', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px' ],
			'selectors'  => [ '{{WRAPPER}} .pac-chart-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_control( 'chart_title', [
			'label' => esc_html__( 'Chart Title', 'raw-addons' ),
			'type'  => Controls_Manager::TEXT,
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/polar-area-chart/default', $settings );
	}
}
