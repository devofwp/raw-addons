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
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OnePageNav extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'One Page Nav', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-one-page-nav';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-navigation';
	}

	public function get_keywords() {
		return [ 'one page', 'navigation', 'nav', 'dots', 'scroll', 'section', 'anchor' ];
	}

	protected function register_controls() {
		$this->nav_items_section();
		$this->settings_section();
		$this->style_nav();
		$this->style_dot();
		$this->style_label();
	}

	protected function nav_items_section() {
		$this->start_controls_section(
			'sec_nav',
			[
				'label' => esc_html__( 'Navigation Items', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'nav_label',
			[
				'label'       => esc_html__( 'Label', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Section', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'nav_section_id',
			[
				'label'       => esc_html__( 'Target Section ID', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'section-1',
				'label_block' => true,
				'description' => esc_html__( 'Enter the CSS ID of the target section (without #).', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'nav_icon',
			[
				'label'   => esc_html__( 'Dot Icon (optional)', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => '', 'library' => '' ],
			]
		);

		$this->add_control(
			'nav_items',
			[
				'label'       => esc_html__( 'Nav Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'nav_label' => esc_html__( 'Home', 'raw-addons' ), 'nav_section_id' => 'section-home' ],
					[ 'nav_label' => esc_html__( 'About', 'raw-addons' ), 'nav_section_id' => 'section-about' ],
					[ 'nav_label' => esc_html__( 'Services', 'raw-addons' ), 'nav_section_id' => 'section-services' ],
					[ 'nav_label' => esc_html__( 'Contact', 'raw-addons' ), 'nav_section_id' => 'section-contact' ],
				],
				'title_field' => '{{{ nav_label }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function settings_section() {
		$this->start_controls_section(
			'sec_settings',
			[
				'label' => esc_html__( 'Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'nav_position',
			[
				'label'        => esc_html__( 'Position', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'right',
				'options'      => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
				],
				'prefix_class' => 'opn-position-',
			]
		);

		$this->add_control(
			'show_labels',
			[
				'label'        => esc_html__( 'Show Labels on Hover', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'scroll_offset',
			[
				'label'       => esc_html__( 'Scroll Offset (px)', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
				'description' => esc_html__( 'Adjust scroll position for fixed headers.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'scroll_duration',
			[
				'label'   => esc_html__( 'Scroll Duration (ms)', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 600,
			]
		);

		$this->end_controls_section();
	}

	protected function style_nav() {
		$this->start_controls_section(
			'sec_style_nav',
			[
				'label' => esc_html__( 'Navigation', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'nav_vertical_offset',
			[
				'label'      => esc_html__( 'Vertical Offset (from center)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [ 'px' => [ 'min' => - 500, 'max' => 500 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-one-page-nav' => 'margin-top: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'dot_gap',
			[
				'label'      => esc_html__( 'Gap Between Dots', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 12 ],
				'range'      => [ 'px' => [ 'min' => 4, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-one-page-nav ul' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_dot() {
		$this->start_controls_section(
			'sec_style_dot',
			[
				'label' => esc_html__( 'Dot', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'dot_size',
			[
				'label'      => esc_html__( 'Dot Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 12 ],
				'range'      => [ 'px' => [ 'min' => 4, 'max' => 40 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-one-page-nav .opn-dot' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'dot_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'default'   => 'rgba(255,255,255,0.5)',
				'selectors' => [ '{{WRAPPER}} .raw-addons-one-page-nav .opn-dot' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'dot_active_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Active Color', 'raw-addons' ),
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .raw-addons-one-page-nav li.is-active .opn-dot' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'dot_border_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'default'   => 'rgba(255,255,255,0.7)',
				'selectors' => [ '{{WRAPPER}} .raw-addons-one-page-nav .opn-dot' => 'border-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'dot_active_size',
			[
				'label'      => esc_html__( 'Active Dot Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 16 ],
				'range'      => [ 'px' => [ 'min' => 4, 'max' => 40 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-one-page-nav li.is-active .opn-dot' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_label() {
		$this->start_controls_section(
			'sec_style_label',
			[
				'label'     => esc_html__( 'Label', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_labels' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'label_typo', 'selector' => '{{WRAPPER}} .raw-addons-one-page-nav .opn-label' ]
		);

		$this->add_control(
			'label_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .raw-addons-one-page-nav .opn-label' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'label_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'default'   => 'rgba(0,0,0,0.7)',
				'selectors' => [ '{{WRAPPER}} .raw-addons-one-page-nav .opn-label' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'label_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-one-page-nav .opn-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'label_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-one-page-nav .opn-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/one-page-nav/default', $data );
	}
}
