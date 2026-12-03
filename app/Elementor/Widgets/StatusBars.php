<?php
/**
 * Status Bars: an uptime strip. One bar per day (or hour), coloured by the
 * incidents entered for it, with a title, a summary figure, a note and an
 * optional legend under the bars.
 *
 * @package RawAddons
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

class StatusBars extends ElementorBase {

	/** Incident levels, from mildest to worst. */
	const LEVELS = [ 'minor', 'major', 'outage' ];

	/** Upper bound for the number of bars, so a typo cannot render thousands of nodes. */
	const MAX_BARS = 120;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Status Bars', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-status-bars';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-activity';
	}

	public function get_keywords() {
		return [ 'status', 'uptime', 'incident', 'availability', 'sla', 'health', 'bars' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_head', [ 'label' => esc_html__( 'Header', 'raw-addons' ) ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => esc_html__( 'Uptime, last 90 days', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div', 'p' => 'p' ],
			]
		);
		$this->add_control( 'summary', [ 'label' => esc_html__( 'Summary Figure', 'raw-addons' ), 'description' => esc_html__( 'The headline number, e.g. 99.98%.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '99.98%', 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'note', [ 'label' => esc_html__( 'Note', 'raw-addons' ), 'description' => esc_html__( 'Shown after the figure, e.g. "one 14-minute incident".', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => esc_html__( 'one 14-minute incident on day 42', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_bars', [ 'label' => esc_html__( 'Bars', 'raw-addons' ) ] );
		$this->add_control( 'bars', [ 'label' => esc_html__( 'Number of Bars', 'raw-addons' ), 'description' => esc_html__( 'One bar per day or hour. The last bar is the most recent.', 'raw-addons' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => self::MAX_BARS, 'default' => 90 ] );
		$this->add_control( 'unit_label', [ 'label' => esc_html__( 'Bar Name', 'raw-addons' ), 'description' => esc_html__( 'Used in each bar\'s tooltip, e.g. "Day 12".', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Day', 'raw-addons' ) ] );
		$this->add_control( 'ok_text', [ 'label' => esc_html__( 'No-Incident Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'No incidents', 'raw-addons' ) ] );

		$r = new Repeater();
		$r->add_control( 'position', [ 'label' => esc_html__( 'Bar Number', 'raw-addons' ), 'description' => esc_html__( '1 is the oldest bar.', 'raw-addons' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => self::MAX_BARS, 'default' => 1 ] );
		$r->add_control(
			'level',
			[
				'label'   => esc_html__( 'Level', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'minor',
				'options' => [
					'minor'  => esc_html__( 'Minor (degraded)', 'raw-addons' ),
					'major'  => esc_html__( 'Major (partial outage)', 'raw-addons' ),
					'outage' => esc_html__( 'Outage', 'raw-addons' ),
				],
			]
		);
		$r->add_control( 'label', [ 'label' => esc_html__( 'Tooltip', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => esc_html__( '14 minutes of slow sync', 'raw-addons' ) ] );
		$this->add_control(
			'incidents',
			[
				'label'       => esc_html__( 'Incidents', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '#{{{ position }}} · {{{ level }}}',
				'default'     => [ [ 'position' => 42, 'level' => 'minor', 'label' => esc_html__( '14 minutes of slow sync', 'raw-addons' ) ] ],
			]
		);
		$this->add_control( 'legend_start', [ 'label' => esc_html__( 'Legend Left', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'placeholder' => esc_html__( '90 days ago', 'raw-addons' ), 'separator' => 'before' ] );
		$this->add_control( 'legend_end', [ 'label' => esc_html__( 'Legend Right', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'placeholder' => esc_html__( 'Today', 'raw-addons' ) ] );
		$this->add_control( 'footer', [ 'label' => esc_html__( 'Footer Line', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => '' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_style_bars', [ 'label' => esc_html__( 'Bars', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_responsive_control( 'bar_height', [ 'label' => esc_html__( 'Height', 'raw-addons' ), 'type' => Controls_Manager::SLIDER, 'size_units' => [ 'px' ], 'range' => [ 'px' => [ 'min' => 8, 'max' => 120 ] ], 'selectors' => [ '{{WRAPPER}} .rsb' => '--rsb-h: {{SIZE}}{{UNIT}};' ] ] );
		$this->add_responsive_control( 'bar_gap', [ 'label' => esc_html__( 'Gap', 'raw-addons' ), 'type' => Controls_Manager::SLIDER, 'size_units' => [ 'px' ], 'range' => [ 'px' => [ 'min' => 0, 'max' => 10 ] ], 'selectors' => [ '{{WRAPPER}} .rsb' => '--rsb-gap: {{SIZE}}{{UNIT}};' ] ] );
		$this->add_control( 'bar_radius', [ 'label' => esc_html__( 'Corner Radius', 'raw-addons' ), 'type' => Controls_Manager::SLIDER, 'size_units' => [ 'px' ], 'range' => [ 'px' => [ 'min' => 0, 'max' => 10 ] ], 'selectors' => [ '{{WRAPPER}} .rsb' => '--rsb-radius: {{SIZE}}{{UNIT}};' ] ] );
		foreach ( [ 'ok' => __( 'No Incident', 'raw-addons' ), 'minor' => __( 'Minor', 'raw-addons' ), 'major' => __( 'Major', 'raw-addons' ), 'outage' => __( 'Outage', 'raw-addons' ) ] as $k => $l ) {
			$this->add_control( 'color_' . $k, [ 'label' => esc_html( $l ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsb' => '--rsb-' . $k . ': {{VALUE}};' ] ] );
		}
		$this->end_controls_section();

		$this->start_controls_section( 'sec_style_text', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_control( 'title_color', [ 'label' => esc_html__( 'Title Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsb-title' => 'color: {{VALUE}};' ] ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'label' => esc_html__( 'Title', 'raw-addons' ), 'selector' => '{{WRAPPER}} .rsb-title' ] );
		$this->add_control( 'summary_color', [ 'label' => esc_html__( 'Figure Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsb-figure' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'muted_color', [ 'label' => esc_html__( 'Note and Legend Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsb' => '--rsb-muted: {{VALUE}};' ] ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'meta_typo', 'label' => esc_html__( 'Note and Legend', 'raw-addons' ), 'selector' => '{{WRAPPER}} .rsb-meta, {{WRAPPER}} .rsb-legend, {{WRAPPER}} .rsb-foot' ] );
		$this->end_controls_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/status-bars/default', $this->get_settings_for_display() );
	}
}
