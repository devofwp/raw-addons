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
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Countdown extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Countdown', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-countdown';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-timer';
	}

	public function get_keywords() {
		return [ 'countdown', 'timer', 'date', 'time', 'deadline', 'counter' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->labels_section();
		$this->expiry_section();
		$this->style_box();
		$this->style_number();
		$this->style_label();
		$this->style_separator();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Countdown', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Layout', 'raw-addons' ),
				'description' => esc_html__( 'Changes the look of the countdown boxes; Style 2 adds progress rings.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Classic Dark', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Circle Rings', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Minimal Dots', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Gradient Blocks', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Neon Glow', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Glassmorphism', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Flip Card', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Bordered Squares', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Inline Compact', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Large Minimal', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'due_date',
			[
				'label'          => esc_html__( 'Due Date', 'raw-addons' ),
				'description'    => esc_html__( 'Date and time the countdown reaches zero.', 'raw-addons' ),
				'type'           => Controls_Manager::DATE_TIME,
				'default'        => gmdate( 'Y-m-d H:i', strtotime( '+30 days' ) ),
				'picker_options' => [ 'enableTime' => true ],
			]
		);

		$this->add_control(
			'timezone',
			[
				'label'       => esc_html__( 'Timezone', 'raw-addons' ),
				'description' => esc_html__( 'Timezone the due date is read in. Visitor Local ends at that clock time in each visitor\'s own timezone.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'wp',
				'options'     => [
					'wp'    => esc_html__( 'WordPress Site Timezone', 'raw-addons' ),
					'user'  => esc_html__( 'Visitor Local Timezone', 'raw-addons' ),
					'utc'   => esc_html__( 'UTC', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'separator',
			[
				'label'       => esc_html__( 'Separator', 'raw-addons' ),
				'description' => esc_html__( 'Character shown between the time units. Leave empty to use a colon.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => ':',
			]
		);

		$this->add_control(
			'show_days',
			[
				'label'        => esc_html__( 'Show Days', 'raw-addons' ),
				'description'  => esc_html__( 'When hidden, days are not rolled into the hours count.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_hours',
			[
				'label'        => esc_html__( 'Show Hours', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_minutes',
			[
				'label'        => esc_html__( 'Show Minutes', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_seconds',
			[
				'label'        => esc_html__( 'Show Seconds', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->end_controls_section();
	}

	protected function labels_section() {
		$this->start_controls_section(
			'sec_labels',
			[
				'label' => esc_html__( 'Labels', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'label_days',
			[
				'label'   => esc_html__( 'Days Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Days', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_hours',
			[
				'label'   => esc_html__( 'Hours Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Hours', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_minutes',
			[
				'label'   => esc_html__( 'Minutes Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Minutes', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_seconds',
			[
				'label'   => esc_html__( 'Seconds Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Seconds', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function expiry_section() {
		$this->start_controls_section(
			'sec_expiry',
			[
				'label' => esc_html__( 'After Expiry', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'expiry_action',
			[
				'label'       => esc_html__( 'Action', 'raw-addons' ),
				'description' => esc_html__( 'What happens on the live page when the countdown reaches zero.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'message',
				'options'     => [
					'message'  => esc_html__( 'Show Message', 'raw-addons' ),
					'hide'     => esc_html__( 'Hide Widget', 'raw-addons' ),
					'redirect' => esc_html__( 'Redirect', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'expiry_message',
			[
				'label'       => esc_html__( 'Expiry Message', 'raw-addons' ),
				'description' => esc_html__( 'Replaces the countdown numbers once time runs out.', 'raw-addons' ),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => esc_html__( 'The countdown has ended!', 'raw-addons' ),
				'condition'   => [ 'expiry_action' => 'message' ],
			]
		);

		$this->add_control(
			'expiry_redirect',
			[
				'label'       => esc_html__( 'Redirect URL', 'raw-addons' ),
				'description' => esc_html__( 'Visitors are sent to this address when the countdown ends.', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'condition'   => [ 'expiry_action' => 'redirect' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_box() {
		$this->start_controls_section(
			'sec_style_box',
			[
				'label' => esc_html__( 'Box', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-h-align-left' ],
					'center'     => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-h-align-center' ],
					'flex-end'   => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-h-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-countdown .cd-items' => 'justify-content: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		$this->add_responsive_control(
			'box_min_width',
			[
				'label'      => esc_html__( 'Box Min Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: it restated the SCSS (80px) at higher specificity and blocked the phone layout
				'range'      => [ 'px' => [ 'min' => 40, 'max' => 240 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-countdown .cd-item' => 'min-width: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => esc_html__( 'Box Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-countdown .cd-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'box_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-countdown .cd-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'box_gap',
			[
				'label'      => esc_html__( 'Gap Between Items', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: same as the SCSS --cd-gap, and it blocked the phone layout
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-countdown .cd-items' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->start_controls_tabs( 'box_tabs' );

		$this->start_controls_tab( 'box_tab_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'box_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-countdown .cd-item',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'box_border', 'selector' => '{{WRAPPER}} .raw-addons-countdown .cd-item' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'box_shadow', 'selector' => '{{WRAPPER}} .raw-addons-countdown .cd-item' ]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_number() {
		$this->start_controls_section(
			'sec_style_number',
			[
				'label' => esc_html__( 'Number', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'number_typo', 'selector' => '{{WRAPPER}} .raw-addons-countdown .cd-number' ]
		);

		$this->add_control(
			'number_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-countdown .cd-number' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'number_margin',
			[
				'label'      => esc_html__( 'Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-countdown .cd-number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_label() {
		$this->start_controls_section(
			'sec_style_label',
			[
				'label' => esc_html__( 'Label', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'label_typo', 'selector' => '{{WRAPPER}} .raw-addons-countdown .cd-label' ]
		);

		$this->add_control(
			'label_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-countdown .cd-label' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_separator() {
		$this->start_controls_section(
			'sec_style_sep',
			[
				'label' => esc_html__( 'Separator', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'sep_typo', 'selector' => '{{WRAPPER}} .raw-addons-countdown .cd-sep' ]
		);

		$this->add_control(
			'sep_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-countdown .cd-sep' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data         = $this->get_settings();
		$due_raw      = ! empty( $data['due_date'] ) ? $data['due_date'] : gmdate( 'Y-m-d H:i', strtotime( '+30 days' ) );
		$timezone     = ! empty( $data['timezone'] ) ? $data['timezone'] : 'wp';
		$wp_offset    = get_option( 'gmt_offset', 0 );

		if ( 'wp' === $timezone ) {
			$due_ts = strtotime( $due_raw ) - ( $wp_offset * HOUR_IN_SECONDS );
		} else {
			$due_ts = strtotime( $due_raw );
		}

		// Visitor Local Timezone: the browser rebuilds the target from these
		// wall-clock parts in its own timezone (dueTs above is only a UTC fallback).
		$due_local = null;
		if ( 'user' === $timezone ) {
			$parsed = date_parse( $due_raw );
			if ( empty( $parsed['error_count'] ) && false !== $parsed['year'] ) {
				$due_local = [
					(int) $parsed['year'],
					(int) $parsed['month'] - 1, // JS months are 0-based.
					(int) $parsed['day'],
					(int) $parsed['hour'],
					(int) $parsed['minute'],
					(int) $parsed['second'],
				];
			}
		}

		$widget_data = wp_json_encode( [
			'dueTs'         => $due_ts * 1000,
			'timezone'      => $timezone,
			'dueLocal'      => $due_local,
			'expiryAction'  => $data['expiry_action'] ?? 'message',
			'expiryRedirect'=> esc_url_raw( $data['expiry_redirect']['url'] ?? '' ), // drops javascript: URLs
			'show'          => [
				'days'    => 'yes' === ( $data['show_days'] ?? 'yes' ),
				'hours'   => 'yes' === ( $data['show_hours'] ?? 'yes' ),
				'minutes' => 'yes' === ( $data['show_minutes'] ?? 'yes' ),
				'seconds' => 'yes' === ( $data['show_seconds'] ?? 'yes' ),
			],
		] );

		$data['_widget_data'] = $widget_data;
		$data['_due_ts']      = $due_ts;
		Fns::get_template( 'elementor/countdown/default', $data );
	}
}
