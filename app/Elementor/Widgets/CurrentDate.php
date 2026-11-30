<?php
/**
 * Current Date: today's date for headers and briefings ("Monday 30 November 2026"),
 * with optional text after it. Printed by the server in the site's language and
 * timezone; a tiny script refreshes it when a cached page is served on a later day.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CurrentDate extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Current Date', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-current-date';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-calendar';
	}

	public function get_keywords() {
		return [ 'date', 'today', 'current date', 'day', 'header', 'edition' ];
	}

	/**
	 * Formats: PHP date format for the server, the same parts for the browser refresh.
	 *
	 * @return array
	 */
	public static function formats(): array {
		return [
			'full'   => [ esc_html__( 'Monday 30 November 2026', 'raw-addons' ), 'l j F Y' ],
			'long'   => [ esc_html__( 'Monday 30 November', 'raw-addons' ), 'l j F' ],
			'medium' => [ esc_html__( 'Mon, 30 Nov 2026', 'raw-addons' ), 'D, d M Y' ],
			'date'   => [ esc_html__( '30 November 2026', 'raw-addons' ), 'j F Y' ],
			'site'   => [ esc_html__( 'Site date format (Settings → General)', 'raw-addons' ), '' ],
		];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_date', [ 'label' => esc_html__( 'Date', 'raw-addons' ) ] );

		$this->add_control(
			'format',
			[
				'label'   => esc_html__( 'Format', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'full',
				'options' => array_map( fn( $f ) => $f[0], self::formats() ),
			]
		);
		$this->add_control( 'text_after', [ 'label' => esc_html__( 'Text After', 'raw-addons' ), 'description' => esc_html__( 'Optional, e.g. "Morning briefing".', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'dynamic' => [ 'active' => true ] ] );
		$this->add_control(
			'layout',
			[
				'label'     => esc_html__( 'Text Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'inline',
				'options'   => [
					'inline'  => esc_html__( 'Same line', 'raw-addons' ),
					'stacked' => esc_html__( 'Below the date', 'raw-addons' ),
				],
				'condition' => [ 'text_after!' => '' ],
			]
		);
		$this->add_control( 'separator_text', [ 'label' => esc_html__( 'Separator', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '·', 'condition' => [ 'text_after!' => '', 'layout' => 'inline' ] ] );
		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'  => [ 'title' => esc_html__( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'end'    => [ 'title' => esc_html__( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .rcd' => '--rcd-align: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section( 'sec_s_date', [ 'label' => esc_html__( 'Date', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'date_typo', 'selector' => '{{WRAPPER}} .rcd-date' ] );
		$this->add_control( 'date_color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcd-date' => 'color: {{VALUE}};' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_s_after', [ 'label' => esc_html__( 'Text After', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => [ 'text_after!' => '' ] ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'after_typo', 'selector' => '{{WRAPPER}} .rcd-after, {{WRAPPER}} .rcd-sep' ] );
		$this->add_control( 'after_color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcd-after' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'sep_color', [ 'label' => esc_html__( 'Separator Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcd-sep' => 'color: {{VALUE}};' ], 'condition' => [ 'layout' => 'inline' ] ] );
		$this->add_control(
			'gap',
			[
				'label'      => esc_html__( 'Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'selectors'  => [ '{{WRAPPER}} .rcd' => '--rcd-gap: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$formats = self::formats();
		$format  = isset( $formats[ $s['format'] ?? '' ] ) ? $s['format'] : 'full';
		$php     = $formats[ $format ][1] ?: (string) get_option( 'date_format', 'F j, Y' );

		Fns::get_template(
			'elementor/current-date/default',
			[
				'format'     => $format,
				'date_text'  => wp_date( $php ),
				'ymd'        => wp_date( 'Y-m-d' ),
				'text_after' => (string) ( $s['text_after'] ?? '' ),
				'separator'  => (string) ( $s['separator_text'] ?? '·' ),
				'stacked'    => 'stacked' === ( $s['layout'] ?? 'inline' ),
			]
		);
	}
}
