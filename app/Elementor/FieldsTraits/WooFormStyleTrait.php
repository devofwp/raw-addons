<?php
/**
 * Styling for WooCommerce's own form markup, wherever a widget renders it.
 *
 * Inputs, selects, textareas, labels and buttons under WooCommerce's classes:
 * the cart's coupon box, the whole checkout, the my-account forms, the product
 * review form. Those are the same elements under the same class names whatever
 * is rendering them, so the two sections live here rather than once per widget.
 *
 * **Nothing in this trait conditions on a control the widget must supply**, so
 * it can be used on its own. WooPageStyleTrait pulls it in and adds the parts
 * that do have such a contract — the notices section and the two-column layout
 * controls.
 *
 * The scope class is `.raw-addons-woo-page`. Despite the name it means "this
 * widget renders WooCommerce's own markup", not "this widget is a page styler" —
 * the Product Reviews widget carries it for the review form. Renaming it would
 * touch four templates and two stylesheets for no behaviour change, so the name
 * stays and this note explains it.
 *
 * Matching CSS: src/sass/components/_woo-page.scss.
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

trait WooFormStyleTrait {

	/**
	 * Base selector for anything inside a Woo page widget.
	 *
	 * Keyed on the family scope class rather than a widget class, so one trait
	 * serves all three widgets. It also buys the specificity these rules need:
	 * `.woocommerce a.button` is (0,2,1) and a rule of the shape
	 * `{{WRAPPER}} .raw-addons-woo-page .button` is (0,3,0), which wins.
	 *
	 * @param string $part Selector fragment inside the widget.
	 */
	protected function woo_page_sel( string $part = '' ): string {
		return '{{WRAPPER}} .raw-addons-woo-page' . ( $part ? ' ' . $part : '' );
	}

	/**
	 * Every input, select and textarea WooCommerce renders inside these pages.
	 *
	 * Listed explicitly rather than as a bare `input`, so the submit buttons and
	 * the hidden nonce fields are not caught by the field styling.
	 */
	protected function woo_page_field_sel(): string {
		$parts = [
			'input[type="text"]',
			'input[type="email"]',
			'input[type="tel"]',
			'input[type="password"]',
			'input[type="number"]',
			'input[type="search"]',
			'input[type="url"]',
			'select',
			'textarea',
			'.select2-container .select2-selection',
		];

		return implode( ', ', array_map( [ $this, 'woo_page_sel' ], $parts ) );
	}

	/**
	 * Every button WooCommerce renders inside these pages.
	 *
	 * `.checkout-button` is deliberately *not* here — the cart widget gives
	 * "Proceed to checkout" its own section, because it is the one button on
	 * the page that people want to look different from the rest.
	 */
	protected function woo_page_button_sel( string $suffix = '' ): string {
		$parts = [
			'.button:not(.checkout-button)',
			'button.button:not(.checkout-button)',
			'input[type="submit"]',
		];

		return implode(
			', ',
			array_map(
				function ( $part ) use ( $suffix ) {
					return $this->woo_page_sel( $part . $suffix );
				},
				$parts
			)
		);
	}

	protected function style_woo_fields_section() {
		$this->start_controls_section(
			'sec_style_woo_fields',
			[
				'label' => esc_html__( 'Form Fields', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'wpage_field_typo',
				'selector' => $this->woo_page_field_sel(),
			]
		);

		$this->add_control(
			'wpage_field_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->woo_page_field_sel() => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'wpage_field_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->woo_page_field_sel() => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'wpage_placeholder_color',
			[
				'label'     => esc_html__( 'Placeholder Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// ::placeholder cannot be grouped with the other selectors —
					// a browser that does not know one selector in a list drops
					// the whole rule, so it gets its own.
					$this->woo_page_sel( 'input::placeholder' )    => 'color: {{VALUE}};',
					$this->woo_page_sel( 'textarea::placeholder' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'wpage_field_border',
				'selector' => $this->woo_page_field_sel(),
			]
		);

		$this->add_control(
			'wpage_field_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$this->woo_page_field_sel() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'wpage_field_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$this->woo_page_field_sel() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'wpage_field_focus_color',
			[
				'label'     => esc_html__( 'Focus Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->woo_page_sel( 'input:focus' )    => 'border-color: {{VALUE}}; outline-color: {{VALUE}};',
					$this->woo_page_sel( 'select:focus' )   => 'border-color: {{VALUE}}; outline-color: {{VALUE}};',
					$this->woo_page_sel( 'textarea:focus' ) => 'border-color: {{VALUE}}; outline-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'wpage_label_heading',
			[
				'label'     => esc_html__( 'Labels', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'wpage_label_typo',
				'selector' => $this->woo_page_sel( 'label' ),
			]
		);

		$this->add_control(
			'wpage_label_color',
			[
				'label'     => esc_html__( 'Label Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->woo_page_sel( 'label' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Buttons
	// -------------------------------------------------------------------------

	protected function style_woo_buttons_section() {
		$this->start_controls_section(
			'sec_style_woo_buttons',
			[
				'label' => esc_html__( 'Buttons', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'wpage_btn_typo',
				'selector' => $this->woo_page_button_sel(),
			]
		);

		$this->add_responsive_control(
			'wpage_btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$this->woo_page_button_sel() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'wpage_btn_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$this->woo_page_button_sel() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_wpage_btn' );

		$this->start_controls_tab(
			'tab_wpage_btn_normal',
			[ 'label' => esc_html__( 'Normal', 'raw-addons' ) ]
		);

		$this->add_control(
			'wpage_btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->woo_page_button_sel() => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'wpage_btn_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->woo_page_button_sel() => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'wpage_btn_border',
				'selector' => $this->woo_page_button_sel(),
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_wpage_btn_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'wpage_btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->woo_page_button_sel( ':hover' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'wpage_btn_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->woo_page_button_sel( ':hover' ) => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'wpage_btn_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->woo_page_button_sel( ':hover' ) => 'border-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

}
