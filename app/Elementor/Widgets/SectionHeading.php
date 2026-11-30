<?php
/**
 * Section Heading: the head row above a block of stories — a title with an
 * optional kicker, number and marker, a rule (above, below or filling the gap)
 * and a "more" link with an arrow. Every part is a control, so demo pages need
 * no markup inside heading titles and no page CSS.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SectionHeading extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Section Heading', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-section-heading';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-panel-top';
	}

	public function get_keywords() {
		return [ 'section', 'heading', 'title', 'header', 'more', 'view all', 'news', 'block title', 'kicker' ];
	}

	/**
	 * Allowed title tags.
	 *
	 * @return array
	 */
	private static function tags(): array {
		return [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div', 'p' => 'p' ];
	}

	protected function register_controls() {
		$this->content_controls();
		$this->link_controls();
		$this->style_layout();
		$this->style_rule();
		$this->style_marker();
		$this->style_title();
		$this->style_number_kicker();
		$this->style_link();
	}

	/**
	 * Heading content.
	 *
	 * @return void
	 */
	private function content_controls() {
		$this->start_controls_section( 'sec_heading', [ 'label' => esc_html__( 'Heading', 'raw-addons' ) ] );

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'row',
				'options' => [
					'row'   => esc_html__( 'Title left, link right', 'raw-addons' ),
					'stack' => esc_html__( 'Stacked', 'raw-addons' ),
				],
			]
		);
		$this->add_control( 'kicker', [ 'label' => esc_html__( 'Kicker', 'raw-addons' ), 'description' => esc_html__( 'Small line above the title. Optional.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'number', [ 'label' => esc_html__( 'Number', 'raw-addons' ), 'description' => esc_html__( 'Shown before the title, e.g. 01. Optional.', 'raw-addons' ), 'type' => Controls_Manager::TEXT ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => esc_html__( 'Latest news', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'Title Tag', 'raw-addons' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => self::tags() ] );
		$this->add_control( 'title_link', [ 'label' => esc_html__( 'Title Link', 'raw-addons' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$this->add_control(
			'title_arrow',
			[
				'label'       => esc_html__( 'Arrow After Linked Title', 'raw-addons' ),
				'type'        => Controls_Manager::SWITCHER,
				'description' => esc_html__( 'Uses the arrow chosen under Link.', 'raw-addons' ),
				'condition'   => [ 'title_link[url]!' => '' ],
			]
		);
		$this->add_control(
			'marker',
			[
				'label'     => esc_html__( 'Marker', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'square',
				'separator' => 'before',
				'options'   => [
					'none'   => esc_html__( 'None', 'raw-addons' ),
					'square' => esc_html__( 'Square', 'raw-addons' ),
					'dot'    => esc_html__( 'Dot', 'raw-addons' ),
					'bar'    => esc_html__( 'Bar', 'raw-addons' ),
					'slant'  => esc_html__( 'Slanted bar', 'raw-addons' ),
				],
			]
		);
		$this->add_control(
			'marker_position',
			[
				'label'     => esc_html__( 'Marker Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'before',
				'options'   => [
					'before' => esc_html__( 'Before title', 'raw-addons' ),
					'after'  => esc_html__( 'After title', 'raw-addons' ),
				],
				'condition' => [ 'marker!' => 'none' ],
			]
		);
		$this->add_control(
			'line',
			[
				'label'     => esc_html__( 'Rule', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'top',
				'separator' => 'before',
				'options'   => [
					'none'    => esc_html__( 'None', 'raw-addons' ),
					'top'     => esc_html__( 'Above', 'raw-addons' ),
					'bottom'  => esc_html__( 'Below', 'raw-addons' ),
					'between' => esc_html__( 'Between title and link', 'raw-addons' ),
				],
			]
		);
		$this->add_control(
			'accent',
			[
				'label'   => esc_html__( 'Accent Bar', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'  => esc_html__( 'None', 'raw-addons' ),
					'rule'  => esc_html__( 'On the rule', 'raw-addons' ),
					'title' => esc_html__( 'Under the title', 'raw-addons' ),
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * "More" link.
	 *
	 * @return void
	 */
	private function link_controls() {
		$this->start_controls_section( 'sec_link', [ 'label' => esc_html__( 'Link', 'raw-addons' ) ] );

		$this->add_control( 'more_text', [ 'label' => esc_html__( 'Link Text', 'raw-addons' ), 'description' => esc_html__( 'Leave empty to hide the link.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'View all', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'more_link', [ 'label' => esc_html__( 'Link', 'raw-addons' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'default' => [ 'url' => '#' ] ] );
		$this->add_control(
			'more_icon',
			[
				'label'   => esc_html__( 'Arrow', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'arrow',
				'options' => [
					'arrow'   => esc_html__( 'Arrow →', 'raw-addons' ),
					'chevron' => esc_html__( 'Chevron ›', 'raw-addons' ),
					'custom'  => esc_html__( 'Icon', 'raw-addons' ),
					'none'    => esc_html__( 'None', 'raw-addons' ),
				],
			]
		);
		$this->add_control( 'more_custom_icon', [ 'label' => esc_html__( 'Icon', 'raw-addons' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'lucide lucide-arrow-right', 'library' => 'lucide-icons' ], 'condition' => [ 'more_icon' => 'custom' ] ] );
		$this->add_responsive_control(
			'more_display',
			[
				'label'     => esc_html__( 'Show Link', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''     => esc_html__( 'Show', 'raw-addons' ),
					'none' => esc_html__( 'Hide', 'raw-addons' ),
				],
				'selectors' => [ '{{WRAPPER}} .rsh-more' => 'display: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Layout style.
	 *
	 * @return void
	 */
	private function style_layout() {
		$this->start_controls_section( 'sec_s_layout', [ 'label' => esc_html__( 'Layout', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );

		$this->add_responsive_control(
			'v_align',
			[
				'label'     => esc_html__( 'Vertical Align', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''           => esc_html__( 'Baseline', 'raw-addons' ),
					'center'     => esc_html__( 'Middle', 'raw-addons' ),
					'flex-start' => esc_html__( 'Top', 'raw-addons' ),
					'flex-end'   => esc_html__( 'Bottom', 'raw-addons' ),
				],
				'selectors' => [ '{{WRAPPER}} .rsh' => '--rsh-valign: {{VALUE}};' ],
				'condition' => [ 'layout' => 'row' ],
			]
		);
		$this->add_responsive_control(
			'h_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'  => [ 'title' => esc_html__( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'end'    => [ 'title' => esc_html__( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .rsh' => '--rsh-halign: {{VALUE}};' ],
				'condition' => [ 'layout' => 'stack' ],
			]
		);
		$this->add_responsive_control(
			'gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Rule and accent bar style.
	 *
	 * @return void
	 */
	private function style_rule() {
		$this->start_controls_section( 'sec_s_rule', [ 'label' => esc_html__( 'Rule & Accent', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );

		$this->add_control( 'rule_color', [ 'label' => esc_html__( 'Rule Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh' => '--rsh-rule: {{VALUE}};' ] ] );
		$this->add_control(
			'rule_width',
			[
				'label'      => esc_html__( 'Rule Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 1, 'max' => 10 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-rule-w: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_control(
			'rule_style',
			[
				'label'     => esc_html__( 'Rule Style', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''       => esc_html__( 'Solid', 'raw-addons' ),
					'dashed' => esc_html__( 'Dashed', 'raw-addons' ),
					'dotted' => esc_html__( 'Dotted', 'raw-addons' ),
					'double' => esc_html__( 'Double', 'raw-addons' ),
				],
				'selectors' => [ '{{WRAPPER}} .rsh' => '--rsh-rule-s: {{VALUE}};' ],
			]
		);
		$this->add_responsive_control(
			'rule_space',
			[
				'label'      => esc_html__( 'Space to Rule', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-space: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_control( 'accent_color', [ 'label' => esc_html__( 'Accent Colour', 'raw-addons' ), 'description' => esc_html__( 'Used by the accent bar and the marker.', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'separator' => 'before', 'selectors' => [ '{{WRAPPER}} .rsh' => '--rsh-accent: {{VALUE}};' ] ] );
		$this->add_control(
			'accent_w',
			[
				'label'      => esc_html__( 'Accent Bar Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 200 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-acc-w: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'accent!' => 'none' ],
			]
		);
		$this->add_control(
			'accent_h',
			[
				'label'      => esc_html__( 'Accent Bar Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 1, 'max' => 12 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-acc-h: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'accent!' => 'none' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Marker style.
	 *
	 * @return void
	 */
	private function style_marker() {
		$this->start_controls_section( 'sec_s_marker', [ 'label' => esc_html__( 'Marker', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => [ 'marker!' => 'none' ] ] );

		$this->add_control( 'marker_color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'description' => esc_html__( 'Empty uses the accent colour.', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh' => '--rsh-mk: {{VALUE}};' ] ] );
		$this->add_responsive_control(
			'marker_w',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-mk-w: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_responsive_control(
			'marker_h',
			[
				'label'      => esc_html__( 'Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 60 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-mk-h: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_control(
			'marker_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 20 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-mk-r: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'marker!' => 'dot' ],
			]
		);
		$this->add_control(
			'marker_gap',
			[
				'label'      => esc_html__( 'Space to Title', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-mk-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Title style.
	 *
	 * @return void
	 */
	private function style_title() {
		$this->start_controls_section( 'sec_s_title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );

		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .rsh-title' ] );
		$this->add_control( 'title_color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh-title' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'title_hover', [ 'label' => esc_html__( 'Link Hover Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh-title a:hover, {{WRAPPER}} .rsh-title a:focus-visible' => 'color: {{VALUE}};' ], 'condition' => [ 'title_link[url]!' => '' ] ] );
		$this->add_control( 'title_bg', [ 'label' => esc_html__( 'Background', 'raw-addons' ), 'description' => esc_html__( 'Turns the title into a label box.', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh-title' => 'background-color: {{VALUE}};' ] ] );
		$this->add_responsive_control(
			'title_pad',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .rsh-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);
		$this->add_control(
			'title_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh-title' => 'border-radius: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Number and kicker style.
	 *
	 * @return void
	 */
	private function style_number_kicker() {
		$this->start_controls_section( 'sec_s_num', [ 'label' => esc_html__( 'Number & Kicker', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );

		$this->add_control( 'num_heading', [ 'label' => esc_html__( 'Number', 'raw-addons' ), 'type' => Controls_Manager::HEADING ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'num_typo', 'selector' => '{{WRAPPER}} .rsh-num' ] );
		$this->add_control( 'num_color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh-num' => 'color: {{VALUE}};' ] ] );
		$this->add_control(
			'num_gap',
			[
				'label'      => esc_html__( 'Space to Title', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-num-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control( 'kicker_heading', [ 'label' => esc_html__( 'Kicker', 'raw-addons' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'kicker_typo', 'selector' => '{{WRAPPER}} .rsh-kicker' ] );
		$this->add_control( 'kicker_color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh-kicker' => 'color: {{VALUE}};' ] ] );
		$this->add_control(
			'kicker_gap',
			[
				'label'      => esc_html__( 'Space to Title', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-kicker-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * "More" link style.
	 *
	 * @return void
	 */
	private function style_link() {
		$this->start_controls_section( 'sec_s_link', [ 'label' => esc_html__( 'Link', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );

		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'more_typo', 'selector' => '{{WRAPPER}} .rsh-more' ] );
		$this->add_control( 'more_color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh-more' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'more_hover', [ 'label' => esc_html__( 'Hover Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh-more:hover, {{WRAPPER}} .rsh-more:focus-visible' => 'color: {{VALUE}};' ] ] );
		$this->add_control(
			'more_underline',
			[
				'label'   => esc_html__( 'Underline', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'   => esc_html__( 'None', 'raw-addons' ),
					'hover'  => esc_html__( 'On hover', 'raw-addons' ),
					'always' => esc_html__( 'Always', 'raw-addons' ),
				],
			]
		);
		$this->add_control( 'more_ul_color', [ 'label' => esc_html__( 'Underline Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsh' => '--rsh-ul-c: {{VALUE}};' ], 'condition' => [ 'more_underline!' => 'none' ] ] );
		$this->add_control(
			'more_ul_width',
			[
				'label'      => esc_html__( 'Underline Thickness', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 1, 'max' => 6, 'step' => 0.5 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-ul-w: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'more_underline!' => 'none' ],
			]
		);
		$this->add_control(
			'more_ul_offset',
			[
				'label'      => esc_html__( 'Underline Offset', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 12 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-ul-o: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'more_underline!' => 'none' ],
			]
		);
		$this->add_responsive_control(
			'more_margin',
			[
				'label'      => esc_html__( 'Link Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .rsh-more' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);
		$this->add_control(
			'more_icon_gap',
			[
				'label'      => esc_html__( 'Arrow Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 20 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsh' => '--rsh-icon-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Arrow markup for the chosen icon, already safe for output.
	 *
	 * @param array $s Settings.
	 *
	 * @return string
	 */
	private function arrow_html( array $s ): string {
		$icon = $s['more_icon'] ?? 'arrow';
		if ( 'arrow' === $icon ) {
			return '<span class="rsh-icon" aria-hidden="true">&rarr;</span>';
		}
		if ( 'chevron' === $icon ) {
			return '<span class="rsh-icon" aria-hidden="true">&rsaquo;</span>';
		}
		if ( 'custom' === $icon && ! empty( $s['more_custom_icon']['value'] ) ) {
			ob_start();
			Icons_Manager::render_icon( $s['more_custom_icon'], [ 'aria-hidden' => 'true' ] );
			return '<span class="rsh-icon" aria-hidden="true">' . ob_get_clean() . '</span>';
		}
		return '';
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$tags = self::tags();
		$tag  = isset( $tags[ $s['title_tag'] ?? '' ] ) ? $s['title_tag'] : 'h2';

		$allowed = [
			'layout'          => [ 'row', 'stack' ],
			'marker'          => [ 'none', 'square', 'dot', 'bar', 'slant' ],
			'marker_position' => [ 'before', 'after' ],
			'line'            => [ 'none', 'top', 'bottom', 'between' ],
			'accent'          => [ 'none', 'rule', 'title' ],
			'more_underline'  => [ 'none', 'hover', 'always' ],
		];
		foreach ( $allowed as $key => $values ) {
			$s[ $key ] = in_array( $s[ $key ] ?? '', $values, true ) ? $s[ $key ] : $values[0];
		}

		$s['tag']        = $tag;
		$s['arrow']      = $this->arrow_html( $s );
		$s['title_attr'] = '';
		$s['more_attr']  = '';

		if ( ! empty( $s['title_link']['url'] ) ) {
			$this->add_link_attributes( 'rsh_title_link', $s['title_link'] );
			$s['title_attr'] = $this->get_render_attribute_string( 'rsh_title_link' );
		}
		if ( '' !== trim( (string) ( $s['more_text'] ?? '' ) ) && ! empty( $s['more_link']['url'] ) ) {
			$this->add_link_attributes( 'rsh_more_link', $s['more_link'] );
			$this->add_render_attribute( 'rsh_more_link', 'class', [ 'rsh-more', 'rsh-u-' . $s['more_underline'] ] );
			$s['more_attr'] = $this->get_render_attribute_string( 'rsh_more_link' );
		}

		Fns::get_template( 'elementor/section-heading/default', $s );
	}
}
