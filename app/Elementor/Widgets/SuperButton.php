<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SuperButton extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Super Button', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-super-button';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	public function get_keywords() {
		return [ 'super', 'button', 'cta', 'badge', 'advanced', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Super Button', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Badge + Icon', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Progress Bar', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Split Icon / Text', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Pill with Glow', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Outlined Arrow', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Ghost Ripple', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Dual CTA', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Icon Button Row', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — CTA with Subtitle', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Full-Width Banner', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'   => esc_html__( 'Primary Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Get Started', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_url',
			[
				'label'         => esc_html__( 'Primary Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'default'       => [ 'url' => '#' ],
				'show_external' => true,
			]
		);

		$this->add_control(
			'icon',
			[
				'label'   => esc_html__( 'Primary Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => 'fas fa-arrow-right', 'library' => 'solid' ],
			]
		);

		$this->add_control(
			'sub_text',
			[
				'label'     => esc_html__( 'Subtitle / Description', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'No credit card required', 'raw-addons' ),
				'condition' => [ 'layout' => [ 'layout-9', 'layout-10' ] ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_badge',
			[
				'label' => esc_html__( 'Badge', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_badge',
			[
				'label'        => esc_html__( 'Show Badge', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'badge_text',
			[
				'label'     => esc_html__( 'Badge Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'New', 'raw-addons' ),
				'condition' => [ 'show_badge' => 'yes' ],
			]
		);

		$this->add_control(
			'badge_position',
			[
				'label'     => esc_html__( 'Badge Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'top-right',
				'options'   => [
					'top-right'  => esc_html__( 'Top Right', 'raw-addons' ),
					'top-left'   => esc_html__( 'Top Left', 'raw-addons' ),
					'inline-end' => esc_html__( 'Inline End', 'raw-addons' ),
				],
				'condition' => [ 'show_badge' => 'yes' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_progress',
			[
				'label'     => esc_html__( 'Progress Bar', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [ 'layout' => 'layout-2' ],
			]
		);

		$this->add_control(
			'progress_value',
			[
				'label'   => esc_html__( 'Progress %', 'raw-addons' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default' => [ 'size' => 65 ],
			]
		);

		$this->add_control(
			'progress_label',
			[
				'label'   => esc_html__( 'Progress Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( '65% Complete', 'raw-addons' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_second_btn',
			[
				'label'     => esc_html__( 'Secondary Button', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [ 'layout' => 'layout-7' ],
			]
		);

		$this->add_control(
			'second_text',
			[
				'label'   => esc_html__( 'Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Learn More', 'raw-addons' ),
			]
		);

		$this->add_control(
			'second_url',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'default'       => [ 'url' => '#' ],
				'show_external' => true,
			]
		);

		$this->add_control(
			'second_icon',
			[
				'label' => esc_html__( 'Icon', 'raw-addons' ),
				'type'  => Controls_Manager::ICONS,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Primary Button', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typo',
				'selector' => '{{WRAPPER}} .sb-btn-primary',
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .sb-btn-primary' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .sb-btn-primary' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'btn_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .sb-btn-primary' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .sb-btn-primary' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'btn_shadow',
				'selector' => '{{WRAPPER}} .sb-btn-primary',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_badge_style',
			[
				'label'     => esc_html__( 'Badge', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_badge' => 'yes' ],
			]
		);

		$this->add_control(
			'badge_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .sb-badge' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'badge_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .sb-badge' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/super-button/default', $settings );
	}
}
