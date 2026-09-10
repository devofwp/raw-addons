<?php
/**
 * Style controls shared by the WooCommerce "page" widgets.
 *
 * The cart, checkout and my-account widgets all render one of WooCommerce's own
 * page shortcodes. Their *layouts* have nothing in common, but three things do:
 * the form fields, the buttons and the notices — a checkout is almost nothing
 * else, and the cart's coupon box, quantity inputs and "Update cart" button are
 * the same elements under the same WooCommerce classes.
 *
 * The field and button halves are in WooFormStyleTrait, because they condition
 * on nothing and a widget that only renders a WooCommerce *form* — the Product
 * Reviews widget — wants them without the rest. What is left here is the part
 * with a contract: the notices section needs a `show_notices` control and the
 * layout controls need a `layout` control with a `columns` option.
 *
 * The trait also carries the two-column layout controls, because "narrow
 * sidebar beside the main body, optionally sticky" is the same idea in all
 * three — only the *children* being placed differ, and those live in each
 * widget's own SCSS via the `two-column-grid` mixin in
 * `src/sass/components/_woo-page.scss`.
 *
 * Matching CSS: src/sass/components/_woo-page.scss.
 *
 * Control ids are prefixed `wpage_` so a widget can add its own field/button
 * controls without colliding with these.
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

trait WooPageStyleTrait {

	// The field and button sections, and the selector helpers both halves use.
	use WooFormStyleTrait;

	/**
	 * WooCommerce's three notice types.
	 */
	protected function woo_page_notice_sel(): string {
		$parts = [ '.woocommerce-message', '.woocommerce-info', '.woocommerce-error' ];

		return implode( ', ', array_map( [ $this, 'woo_page_sel' ], $parts ) );
	}

	/**
	 * The two-column layout controls shared by every page styler.
	 *
	 * Not a section of its own — a widget calls this from inside its own Layout
	 * section, straight after its `layout` control, because the *options* of
	 * that control differ per widget (the cart has two, the checkout three)
	 * while everything that follows from choosing "columns" does not.
	 *
	 * Contract: the calling widget must have a control with the id `layout` and
	 * a `columns` option, and its template must add the `layout-columns` class
	 * and — when Sticky is on — `sidebar-sticky`. The matching CSS is the
	 * `two-column-grid` mixin, which the widget includes against whichever two
	 * children make up its columns.
	 *
	 * @param string $sticky_label Widget wording for the sticky switch, e.g.
	 *                             "Sticky Totals". Empty keeps the generic one.
	 * @param string $sticky_desc  Optional description for that switch.
	 */
	protected function woo_page_layout_controls( string $sticky_label = '', string $sticky_desc = '' ) {
		$this->add_responsive_control(
			'wpage_sidebar_width',
			[
				'label'      => esc_html__( 'Side Column Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 220, 'max' => 620 ],
					'%'  => [ 'min' => 20, 'max' => 55 ],
				],
				'default'    => [ 'unit' => '%', 'size' => 34 ],
				'selectors'  => [
					$this->woo_page_sel() => '--rwp-sidebar: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'layout' => 'columns' ],
			]
		);

		$this->add_responsive_control(
			'wpage_layout_gap',
			[
				'label'      => esc_html__( 'Column Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 120 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 40 ],
				'selectors'  => [
					$this->woo_page_sel() => '--rwp-gap: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'layout' => 'columns' ],
			]
		);

		$this->add_control(
			'wpage_sticky',
			[
				'label'        => $sticky_label ? $sticky_label : esc_html__( 'Sticky Side Column', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'description'  => $sticky_desc,
				'condition'    => [ 'layout' => 'columns' ],
			]
		);

		$this->add_control(
			'wpage_sticky_offset',
			[
				'label'      => esc_html__( 'Sticky Offset', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 250 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					$this->woo_page_sel() => '--rwp-sticky-top: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'layout'       => 'columns',
					'wpage_sticky' => 'yes',
				],
			]
		);
	}

	/**
	 * All three shared sections. A widget calls this once.
	 */
	protected function woo_page_style_sections() {
		$this->style_woo_fields_section();
		$this->style_woo_buttons_section();
		$this->style_woo_notices_section();
	}

	// -------------------------------------------------------------------------
	// Form fields
	// -------------------------------------------------------------------------

	// -------------------------------------------------------------------------
	// Notices
	// -------------------------------------------------------------------------

	protected function style_woo_notices_section() {
		$this->start_controls_section(
			'sec_style_woo_notices',
			[
				'label'     => esc_html__( 'Notices', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				// Every widget using this trait has a `show_notices` switch; a
				// widget that ever does not can drop the condition by
				// overriding this method.
				'condition' => [ 'show_notices' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'wpage_notice_typo',
				'selector' => $this->woo_page_notice_sel(),
			]
		);

		$this->add_responsive_control(
			'wpage_notice_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$this->woo_page_sel( '.woocommerce-message' ) => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					$this->woo_page_sel( '.woocommerce-info' )    => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					$this->woo_page_sel( '.woocommerce-error' )   => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'wpage_notice_success_bg',
			[
				'label'     => esc_html__( 'Success Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->woo_page_sel( '.woocommerce-message' ) => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'wpage_notice_success_color',
			[
				'label'     => esc_html__( 'Success Text', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->woo_page_sel( '.woocommerce-message' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'wpage_notice_info_bg',
			[
				'label'     => esc_html__( 'Info Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->woo_page_sel( '.woocommerce-info' ) => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'wpage_notice_info_color',
			[
				'label'     => esc_html__( 'Info Text', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->woo_page_sel( '.woocommerce-info' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'wpage_notice_error_bg',
			[
				'label'     => esc_html__( 'Error Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->woo_page_sel( '.woocommerce-error' ) => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'wpage_notice_error_color',
			[
				'label'     => esc_html__( 'Error Text', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->woo_page_sel( '.woocommerce-error' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}
}
