<?php
/**
 * Event List: upcoming events from posts that have an event date (Event Details box),
 * each with a date badge, title and a "weekday · time · venue" line.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\EventFns;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EventList extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Event List', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-event-list';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-calendar-days';
	}

	public function get_keywords() {
		return [ 'event', 'events', 'calendar', 'whats on', 'agenda', 'upcoming', 'date' ];
	}

	protected function register_controls() {
		$this->query_controls();
		$this->display_controls();
		$this->style_controls();
	}

	/**
	 * Query section.
	 *
	 * @return void
	 */
	private function query_controls() {
		$this->start_controls_section( 'sec_query', [ 'label' => esc_html__( 'Events', 'raw-addons' ) ] );

		$this->add_control(
			'events_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Lists posts that have an Event date, set in the post editor\'s "Event Details" box.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);
		$this->add_control(
			'category_ids',
			[
				'label'       => esc_html__( 'Categories', 'raw-addons' ),
				'description' => esc_html__( 'Only events in these categories. Leave empty for all.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => Fns::tpg_get_categories_by_id( 'category' ),
			]
		);
		$this->add_control(
			'show',
			[
				'label'   => esc_html__( 'Show', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'upcoming',
				'options' => [
					'upcoming' => esc_html__( 'Upcoming events', 'raw-addons' ),
					'all'      => esc_html__( 'All events', 'raw-addons' ),
				],
			]
		);
		$this->add_control(
			'days_ahead',
			[
				'label'       => esc_html__( 'Only the next (days)', 'raw-addons' ),
				'description' => esc_html__( 'E.g. 7 for "this week". 0 shows every upcoming event.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 366,
				'default'     => 0,
				'condition'   => [ 'show' => 'upcoming' ],
			]
		);
		$this->add_control(
			'fallback',
			[
				'label'        => esc_html__( 'Show latest when none are upcoming', 'raw-addons' ),
				'description'  => esc_html__( 'Keeps the list filled with the most recent events instead of the empty message.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'show' => 'upcoming' ],
			]
		);
		$this->add_control(
			'limit',
			[
				'label'   => esc_html__( 'Number of events', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => EventFns::MAX_LIMIT,
				'default' => 4,
			]
		);
		$this->add_control(
			'empty_text',
			[
				'label'   => esc_html__( 'No events message', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'No upcoming events.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Display section.
	 *
	 * @return void
	 */
	private function display_controls() {
		$this->start_controls_section( 'sec_display', [ 'label' => esc_html__( 'Display', 'raw-addons' ) ] );

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'div' => 'div',
				],
			]
		);
		$this->add_control(
			'link_title',
			[
				'label'        => esc_html__( 'Link to the post', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);
		foreach ( [
			'show_weekday' => esc_html__( 'Show weekday', 'raw-addons' ),
			'show_time'    => esc_html__( 'Show time', 'raw-addons' ),
			'show_venue'   => esc_html__( 'Show venue', 'raw-addons' ),
		] as $id => $label ) {
			$this->add_control(
				$id,
				[
					'label'        => $label,
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
				]
			);
		}
		$this->add_control(
			'time_format',
			[
				'label'       => esc_html__( 'Time format', 'raw-addons' ),
				'description' => esc_html__( 'PHP date format, e.g. g:ia (7:30pm) or H:i (19:30). Empty uses the site setting.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'condition'   => [ 'show_time' => 'yes' ],
			]
		);
		$this->add_control(
			'short_time',
			[
				'label'        => esc_html__( 'Short times', 'raw-addons' ),
				'description'  => esc_html__( 'Drop ":00" from on-the-hour times, e.g. 8am instead of 8:00am.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'show_time' => 'yes' ],
			]
		);
		$this->add_control(
			'separator',
			[
				'label'   => esc_html__( 'Details separator', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => ' · ',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Style sections.
	 *
	 * @return void
	 */
	private function style_controls() {
		// List.
		$this->start_controls_section( 'sec_style_list', [ 'label' => esc_html__( 'List', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_responsive_control(
			'row_padding',
			[
				'label'      => esc_html__( 'Row spacing', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [ '{{WRAPPER}} .rel' => '--rel-pad: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_responsive_control(
			'col_gap',
			[
				'label'      => esc_html__( 'Badge gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [ '{{WRAPPER}} .rel' => '--rel-gap: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_control(
			'divider_color',
			[
				'label'     => esc_html__( 'Divider colour', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rel' => '--rel-rule: {{VALUE}};' ],
			]
		);
		$this->add_control(
			'divider_width',
			[
				'label'      => esc_html__( 'Divider width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 6 ] ],
				'selectors'  => [ '{{WRAPPER}} .rel' => '--rel-rule-w: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();

		// Date badge.
		$this->start_controls_section( 'sec_style_badge', [ 'label' => esc_html__( 'Date Badge', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_responsive_control(
			'badge_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 32, 'max' => 140 ] ],
				'selectors'  => [ '{{WRAPPER}} .rel' => '--rel-badge: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_responsive_control(
			'badge_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .rel-date' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);
		$this->add_control(
			'badge_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rel-date' => 'background-color: {{VALUE}};' ],
			]
		);
		$this->add_control(
			'badge_radius',
			[
				'label'      => esc_html__( 'Border radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 70 ] ],
				'selectors'  => [ '{{WRAPPER}} .rel-date' => 'border-radius: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [ 'name' => 'badge_shadow', 'selector' => '{{WRAPPER}} .rel-date' ] );
		$this->add_control( 'day_heading', [ 'label' => esc_html__( 'Day', 'raw-addons' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'day_typo', 'selector' => '{{WRAPPER}} .rel-day' ] );
		$this->add_control( 'day_color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rel-day' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'month_heading', [ 'label' => esc_html__( 'Month', 'raw-addons' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'month_typo', 'selector' => '{{WRAPPER}} .rel-month' ] );
		$this->add_control( 'month_color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rel-month' => 'color: {{VALUE}};' ] ] );
		$this->end_controls_section();

		// Title.
		$this->start_controls_section( 'sec_style_title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .rel-title' ] );
		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Colour', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rel-title, {{WRAPPER}} .rel-title a' => 'color: {{VALUE}};' ],
			]
		);
		$this->add_control(
			'title_hover',
			[
				'label'     => esc_html__( 'Hover colour', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rel-title a:hover, {{WRAPPER}} .rel-title a:focus' => 'color: {{VALUE}};' ],
			]
		);
		$this->end_controls_section();

		// Details.
		$this->start_controls_section( 'sec_style_details', [ 'label' => esc_html__( 'Details', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'details_typo', 'selector' => '{{WRAPPER}} .rel-meta, {{WRAPPER}} .rel-empty' ] );
		$this->add_control(
			'details_color',
			[
				'label'     => esc_html__( 'Colour', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rel-meta, {{WRAPPER}} .rel-empty' => 'color: {{VALUE}};' ],
			]
		);
		$this->add_responsive_control(
			'details_gap',
			[
				'label'      => esc_html__( 'Space above', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'selectors'  => [ '{{WRAPPER}} .rel-meta' => 'margin-top: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s          = $this->get_settings_for_display();
		$s['items'] = EventFns::items( $s );
		Fns::get_template( 'elementor/event-list/default', $s );
	}
}
