<?php
/**
 * Style controls shared by the account form widgets.
 *
 * Login, Registration and Password Reset are three different forms with the
 * same parts: a stack of labelled fields, a submit button, a row of links and a
 * message area. Those four sections live here so the three widgets cannot drift
 * apart, and so a site using two of them gets the same controls in both.
 *
 * **Nothing here conditions on a control the widget must supply**, so it can be
 * used on its own — the lesson `WooPageStyleTrait` learned the hard way.
 *
 * The scope class is `.raw-addons-auth-scope`, which every widget using this
 * trait puts on its wrapper.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait AuthFormTrait {

	/**
	 * Base selector for anything inside an account form widget.
	 *
	 * @param string $part Selector fragment inside the widget.
	 */
	protected function auth_sel( string $part = '' ): string {
		return '{{WRAPPER}} .raw-addons-auth-scope' . ( $part ? ' ' . $part : '' );
	}

	/**
	 * Every text-like input these forms render.
	 *
	 * Listed by type rather than as a bare `input`, so the submit button, the
	 * remember checkbox and any hidden field a security plugin injected are not
	 * caught by the field styling.
	 */
	protected function auth_field_sel(): string {
		$parts = [
			'input[type="text"]',
			'input[type="email"]',
			'input[type="password"]',
			'input[type="tel"]',
		];

		return implode( ', ', array_map( [ $this, 'auth_sel' ], $parts ) );
	}

	/**
	 * All four shared sections. A widget calls this once.
	 */
	protected function auth_style_sections() {
		$this->style_auth_fields_section();
		$this->style_auth_button_section();
		$this->style_auth_links_section();
		$this->style_auth_message_section();
	}

	// -------------------------------------------------------------------------
	// Fields
	// -------------------------------------------------------------------------

	protected function style_auth_fields_section() {
		$this->start_controls_section(
			'sec_style_auth_fields',
			[
				'label' => esc_html__( 'Fields', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'auth_field_gap',
			[
				'label'      => esc_html__( 'Space Between Fields', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 16 ],
				'selectors'  => [ $this->auth_sel() => '--raf-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'auth_field_typo',
				'selector' => $this->auth_field_sel(),
			]
		);

		$this->add_control(
			'auth_field_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_field_sel() => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'auth_field_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_field_sel() => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'auth_placeholder_color',
			[
				'label'     => esc_html__( 'Placeholder Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// ::placeholder gets its own rule: a browser that does not
					// know one selector in a list drops the whole rule.
					$this->auth_sel( 'input::placeholder' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'auth_field_border',
				'selector' => $this->auth_field_sel(),
			]
		);

		$this->add_control(
			'auth_field_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$this->auth_field_sel() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'auth_field_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$this->auth_field_sel() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'auth_field_focus_color',
			[
				'label'     => esc_html__( 'Focus Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->auth_sel( 'input:focus' ) => 'border-color: {{VALUE}}; outline-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'auth_label_heading',
			[
				'label'     => esc_html__( 'Labels', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'auth_label_typo',
				'selector' => $this->auth_sel( '.raf-label' ),
			]
		);

		$this->add_control(
			'auth_label_color',
			[
				'label'     => esc_html__( 'Label Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-label' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Button
	// -------------------------------------------------------------------------

	protected function style_auth_button_section() {
		$this->start_controls_section(
			'sec_style_auth_button',
			[
				'label' => esc_html__( 'Submit Button', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'auth_button_full',
			[
				'label'        => esc_html__( 'Full Width', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'selectors'    => [ $this->auth_sel( '.raf-submit' ) => 'width: 100%;' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'auth_button_typo',
				'selector' => $this->auth_sel( '.raf-submit' ),
			]
		);

		$this->add_responsive_control(
			'auth_button_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'unit'     => 'px',
					'top'      => 12,
					'right'    => 20,
					'bottom'   => 12,
					'left'     => 20,
					'isLinked' => false,
				],
				'selectors'  => [
					$this->auth_sel( '.raf-submit' ) => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'auth_button_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$this->auth_sel( '.raf-submit' ) => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_auth_button' );

		$this->start_controls_tab(
			'tab_auth_button_normal',
			[ 'label' => esc_html__( 'Normal', 'raw-addons' ) ]
		);

		$this->add_control(
			'auth_button_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-submit' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'auth_button_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-submit' ) => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'auth_button_border',
				'selector' => $this->auth_sel( '.raf-submit' ),
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_auth_button_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'auth_button_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-submit:hover' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'auth_button_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-submit:hover' ) => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'auth_button_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-submit:hover' ) => 'border-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Links
	// -------------------------------------------------------------------------

	protected function style_auth_links_section() {
		$this->start_controls_section(
			'sec_style_auth_links',
			[
				'label' => esc_html__( 'Links', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'auth_link_typo',
				'selector' => $this->auth_sel( '.raf-links a' ),
			]
		);

		$this->add_control(
			'auth_link_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-links a' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'auth_link_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-links a:hover' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'auth_link_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start'    => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'        => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end'      => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
					'space-between' => [
						'title' => esc_html__( 'Space Between', 'raw-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'default'   => 'space-between',
				'selectors' => [ $this->auth_sel( '.raf-links' ) => 'justify-content: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Messages
	// -------------------------------------------------------------------------

	protected function style_auth_message_section() {
		$this->start_controls_section(
			'sec_style_auth_message',
			[
				'label' => esc_html__( 'Messages', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'auth_message_typo',
				'selector' => $this->auth_sel( '.raf-message' ),
			]
		);

		$this->add_responsive_control(
			'auth_message_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$this->auth_sel( '.raf-message' ) => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'auth_error_color',
			[
				'label'     => esc_html__( 'Error Text', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel() => '--raf-error-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'auth_error_bg',
			[
				'label'     => esc_html__( 'Error Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel() => '--raf-error-bg: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'auth_success_color',
			[
				'label'     => esc_html__( 'Success Text', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel() => '--raf-success-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'auth_success_bg',
			[
				'label'     => esc_html__( 'Success Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel() => '--raf-success-bg: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}
}
