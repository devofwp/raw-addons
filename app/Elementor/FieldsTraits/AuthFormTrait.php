<?php
/**
 * Style controls shared by the account form widgets.
 *
 * Login, Registration and Password Reset are three different forms with the
 * same parts: a form box, a stack of labelled fields, a submit button, a row of
 * links and a message area. Those five style sections live here — plus the
 * content controls for the "already signed in" state, which every account form
 * needs — so the widgets cannot drift apart, and so a site using two of them
 * gets the same controls in both.
 *
 * The CSS half of the same split is `src/sass/components/_auth-form.scss`, and
 * the signed-in markup is `templates/elementor/auth-parts/signed-in.php`.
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
	 * All five shared style sections. A widget calls this once.
	 */
	protected function auth_style_sections() {
		$this->style_auth_box_section();
		$this->style_auth_fields_section();
		$this->style_auth_button_section();
		$this->style_auth_links_section();
		$this->style_auth_message_section();
	}

	// -------------------------------------------------------------------------
	// The "already signed in" state — content controls
	//
	// Shared because every account form has the same problem: somebody who is
	// already signed in has no business being shown a login or a registration
	// form, and the person *editing* the page is always signed in, so this is
	// also what the Elementor canvas shows.
	//
	// The markup is shared too — `templates/elementor/auth-parts/signed-in.php`.
	// -------------------------------------------------------------------------

	/**
	 * @param string $default_text   The message, which differs per form only in
	 *                               wording. `%s` is the display name.
	 * @param string $default_action What a signed-in visitor sees by default.
	 *                               `message` for the forms a signed-in visitor
	 *                               has no business using, `form` for the ones
	 *                               they might — resetting your own password
	 *                               while signed in is perfectly ordinary.
	 */
	protected function auth_logged_in_section( string $default_text = '', string $default_action = 'message' ) {
		$this->start_controls_section(
			'sec_logged_in',
			[
				'label' => esc_html__( 'Already Signed In', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'logged_in_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'What a visitor who is already signed in sees instead of the form. You are signed in while editing, so this is what the editor shows.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'logged_in_action',
			[
				'label'   => esc_html__( 'Show', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $default_action,
				'options' => [
					'message' => esc_html__( 'A message and a log-out link', 'raw-addons' ),
					'hide'    => esc_html__( 'Nothing at all', 'raw-addons' ),
					'form'    => esc_html__( 'The form anyway', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'logged_in_text',
			[
				'label'       => esc_html__( 'Message', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				/* translators: %s: the user's display name. */
				'default'     => $default_text ? $default_text : esc_html__( 'You are signed in as %s.', 'raw-addons' ),
				/* translators: %s: a literal placeholder token shown to the editor. */
				'description' => esc_html__( '%s is replaced with the display name.', 'raw-addons' ),
				'condition'   => [ 'logged_in_action' => 'message' ],
			]
		);

		$this->add_control(
			'label_logout',
			[
				'label'     => esc_html__( 'Log Out Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Log out', 'raw-addons' ),
				'condition' => [ 'logged_in_action' => 'message' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// The form box
	// -------------------------------------------------------------------------

	protected function style_auth_box_section() {
		$this->start_controls_section(
			'sec_style_form',
			[
				'label' => esc_html__( 'Form', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'form_max_width',
			[
				'label'      => esc_html__( 'Maximum Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 200, 'max' => 900 ],
					'%'  => [ 'min' => 20, 'max' => 100 ],
				],
				'default'    => [ 'unit' => '%', 'size' => 100 ],
				'selectors'  => [ $this->auth_sel() => '--raf-max-width: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'form_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => 'flex-start',
				'selectors' => [ $this->auth_sel() => '--raf-align: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'logged_in_typo',
				'label'     => esc_html__( 'Signed-In Message Typography', 'raw-addons' ),
				'selector'  => $this->auth_sel( '.raf-signed-in' ),
				'separator' => 'before',
			]
		);

		$this->add_control(
			'logged_in_color',
			[
				'label'     => esc_html__( 'Signed-In Message Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->auth_sel( '.raf-signed-in' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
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
