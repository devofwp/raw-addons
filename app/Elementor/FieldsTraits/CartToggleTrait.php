<?php
/**
 * The cart toggle — which parts of it are shown, and how each part is styled.
 *
 * Shared by every cart widget (Mini Cart, Side Cart, …) so the thing a visitor
 * clicks is identical wherever it appears. The matching markup lives in
 * templates/elementor/cart-parts/toggle.php and the matching CSS in
 * src/sass/components/_cart-toggle.scss.
 *
 * The count and the subtotal inside the toggle are re-rendered by WooCommerce's
 * cart-fragment ajax, which knows nothing about these controls — so anything
 * that depends on a control has to be a CSS rule, not markup. `hide_count_empty`
 * is the worked example. @see RawAddons\Helper\WooFns::cart_fragments()
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait CartToggleTrait {

	/**
	 * Base selector for the toggle's parts.
	 *
	 * `.raw-addons-cart-scope` is on every cart widget's wrapper, so one
	 * selector serves them all — and at three classes it stays ahead of both
	 * WooCommerce's `.woocommerce a.button` (0,2,1) and the theme link rules
	 * that match at two.
	 *
	 * @param string $part Class of the part, e.g. `.rct-count`.
	 * @param string $state Optional pseudo-class, e.g. `:hover`.
	 */
	protected function toggle_sel( string $part = '', string $state = '' ): string {
		return '{{WRAPPER}} .raw-addons-cart-scope' . ( $part ? ' ' . $part : '' ) . $state;
	}

	// -------------------------------------------------------------------------
	// Content
	// -------------------------------------------------------------------------

	/**
	 * The toggle's content controls. Registered inside a section the widget
	 * opens, so a widget can put its own controls alongside them.
	 */
	protected function cart_toggle_controls() {
		$this->add_control(
			'show_icon',
			[
				'label'        => esc_html__( 'Icon', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'cart_icon',
			[
				'label'     => esc_html__( 'Choose Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [ 'value' => 'fas fa-shopping-cart', 'library' => 'fa-solid' ],
				'condition' => [ 'show_icon' => 'yes' ],
			]
		);

		$this->add_control(
			'show_count',
			[
				'label'        => esc_html__( 'Item Count', 'raw-addons' ),
				'description'  => esc_html__( 'Shows how many items are in the cart, counting each quantity.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'count_style',
			[
				'label'     => esc_html__( 'Count Style', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'badge',
				'options'   => [
					'badge'  => esc_html__( 'Badge on Icon', 'raw-addons' ),
					'inline' => esc_html__( 'Inline', 'raw-addons' ),
				],
				'condition' => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_control(
			'hide_count_empty',
			[
				'label'        => esc_html__( 'Hide Count When Empty', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				// A CSS rule rather than a PHP condition, because the ajax that
				// re-renders the count cannot see this control. The `is-empty`
				// class is baked into the fragment markup for exactly this.
				'selectors'    => [
					$this->toggle_sel( '.rct-count.is-empty' ) => 'display: none;',
				],
				'condition'    => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_control(
			'show_label',
			[
				'label'        => esc_html__( 'Label', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'label_text',
			[
				'label'     => esc_html__( 'Label Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Cart', 'raw-addons' ),
				'condition' => [ 'show_label' => 'yes' ],
			]
		);

		$this->add_control(
			'show_subtotal',
			[
				'label'        => esc_html__( 'Subtotal', 'raw-addons' ),
				'description'  => esc_html__( 'Shows the cart subtotal, before shipping and discounts.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);
	}

	// -------------------------------------------------------------------------
	// Style
	// -------------------------------------------------------------------------

	/**
	 * Every style section the toggle needs. A widget calls this once from
	 * register_controls().
	 */
	protected function cart_toggle_style_sections() {
		$this->style_toggle_section();
		$this->style_toggle_icon_section();
		$this->style_toggle_count_section();
		$this->style_toggle_text_section();
	}

	protected function style_toggle_section() {
		$this->start_controls_section(
			'sec_style_toggle',
			[
				'label' => esc_html__( 'Toggle', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'toggle_gap',
			[
				'label'      => esc_html__( 'Spacing Between Parts', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 8 ],
				'selectors'  => [ $this->toggle_sel() => '--rct-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'toggle_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$this->toggle_sel( '.rct-toggle' ) => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'toggle_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$this->toggle_sel( '.rct-toggle' ) => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_toggle' );

		$this->start_controls_tab( 'tab_toggle_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'toggle_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->toggle_sel( '.rct-toggle' ) => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'toggle_border', 'selector' => $this->toggle_sel( '.rct-toggle' ) ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_toggle_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'toggle_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->toggle_sel( '.rct-toggle', ':hover' ) => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'toggle_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->toggle_sel( '.rct-toggle', ':hover' ) => 'border-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_toggle_icon_section() {
		$this->start_controls_section(
			'sec_style_icon',
			[
				'label'     => esc_html__( 'Icon', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_icon' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [ $this->toggle_sel() => '--rct-icon-size: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->toggle_sel( '.rct-icon' )     => 'color: {{VALUE}};',
					$this->toggle_sel( '.rct-icon svg' ) => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'icon_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->toggle_sel( '.rct-toggle:hover .rct-icon' )     => 'color: {{VALUE}};',
					$this->toggle_sel( '.rct-toggle:hover .rct-icon svg' ) => 'fill: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_toggle_count_section() {
		$this->start_controls_section(
			'sec_style_count',
			[
				'label'     => esc_html__( 'Count', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'count_typo', 'selector' => $this->toggle_sel( '.rct-count' ) ]
		);

		$this->add_control(
			'count_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->toggle_sel( '.rct-count' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'count_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->toggle_sel( '.rct-count' ) => 'background-color: {{VALUE}};' ],
				'condition' => [ 'count_style' => 'badge' ],
			]
		);

		$this->add_responsive_control(
			'count_size',
			[
				'label'      => esc_html__( 'Badge Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 12, 'max' => 48 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 18 ],
				'selectors'  => [ $this->toggle_sel() => '--rct-badge-size: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'count_style' => 'badge' ],
			]
		);

		$this->add_responsive_control(
			'count_offset_x',
			[
				'label'      => esc_html__( 'Badge Offset X', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => -40, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => -8 ],
				'selectors'  => [ $this->toggle_sel() => '--rct-badge-x: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'count_style' => 'badge' ],
			]
		);

		$this->add_responsive_control(
			'count_offset_y',
			[
				'label'      => esc_html__( 'Badge Offset Y', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => -40, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => -8 ],
				'selectors'  => [ $this->toggle_sel() => '--rct-badge-y: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'count_style' => 'badge' ],
			]
		);

		$this->add_responsive_control(
			'count_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$this->toggle_sel( '.rct-count' ) => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [ 'count_style' => 'badge' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_toggle_text_section() {
		$this->start_controls_section(
			'sec_style_text',
			[
				'label'      => esc_html__( 'Label & Subtotal', 'raw-addons' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'conditions' => [
					'relation' => 'or',
					'terms'    => [
						[ 'name' => 'show_label', 'operator' => '==', 'value' => 'yes' ],
						[ 'name' => 'show_subtotal', 'operator' => '==', 'value' => 'yes' ],
					],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'label_typo',
				'label'     => esc_html__( 'Label Typography', 'raw-addons' ),
				'selector'  => $this->toggle_sel( '.rct-label' ),
				'condition' => [ 'show_label' => 'yes' ],
			]
		);

		$this->add_control(
			'label_color',
			[
				'label'     => esc_html__( 'Label Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->toggle_sel( '.rct-label' ) => 'color: {{VALUE}};' ],
				'condition' => [ 'show_label' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'subtotal_typo',
				'label'     => esc_html__( 'Subtotal Typography', 'raw-addons' ),
				'selector'  => $this->toggle_sel( '.rct-subtotal' ),
				'condition' => [ 'show_subtotal' => 'yes' ],
			]
		);

		$this->add_control(
			'subtotal_color',
			[
				'label'     => esc_html__( 'Subtotal Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->toggle_sel( '.rct-subtotal' )         => 'color: {{VALUE}};',
					$this->toggle_sel( '.rct-subtotal .amount' ) => 'color: {{VALUE}};',
				],
				'condition' => [ 'show_subtotal' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}
}
