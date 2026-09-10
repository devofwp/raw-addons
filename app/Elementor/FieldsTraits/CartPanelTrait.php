<?php
/**
 * Styling for the cart panel body — WooCommerce's own mini cart.
 *
 * The *chrome* differs between cart widgets (the Mini Cart hangs a dropdown off
 * its toggle, the Side Cart slides a drawer in from the edge) but the body
 * inside is the same `cart/mini-cart.php` in both, so its controls live here.
 * The matching markup is templates/elementor/cart-parts/panel-body.php and the
 * matching CSS src/sass/components/_cart-panel-body.scss.
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait CartPanelTrait {

	/**
	 * Base selector for the panel body.
	 *
	 * Keyed on `.raw-addons-cart-scope` rather than a widget class so one trait
	 * serves every cart widget, and so it stays ahead of WooCommerce's own
	 * sidebar-widget rules (`.woocommerce ul.cart_list li img` and friends,
	 * which match at two classes and one element).
	 *
	 * @param string $part Class or selector fragment inside the panel.
	 */
	protected function panel_sel( string $part = '' ): string {
		return '{{WRAPPER}} .raw-addons-cart-scope' . ( $part ? ' ' . $part : '' );
	}

	/**
	 * Both panel-body style sections. A widget calls this once.
	 *
	 * @param array $condition Optional control condition applied to both
	 *                         sections, for widgets where the panel is optional.
	 */
	protected function cart_panel_style_sections( array $condition = [] ) {
		$this->style_cart_items_section( $condition );
		$this->style_cart_buttons_section( $condition );
	}

	protected function style_cart_items_section( array $condition = [] ) {
		$args = [
			'label' => esc_html__( 'Cart Items', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		];

		if ( $condition ) {
			$args['condition'] = $condition;
		}

		$this->start_controls_section( 'sec_style_cart_items', $args );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'item_typo', 'selector' => $this->panel_sel( '.woocommerce-mini-cart-item' ) ]
		);

		$this->add_control(
			'item_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->panel_sel( '.woocommerce-mini-cart-item' )   => 'color: {{VALUE}};',
					$this->panel_sel( '.woocommerce-mini-cart-item a' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'item_thumb_size',
			[
				'label'      => esc_html__( 'Thumbnail Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 24, 'max' => 140 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 56 ],
				'selectors'  => [ $this->panel_sel() => '--rct-thumb-size: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'item_divider_color',
			[
				'label'     => esc_html__( 'Divider Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->panel_sel() => '--rct-divider: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'remove_color',
			[
				'label'     => esc_html__( 'Remove Link Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->panel_sel( '.woocommerce-mini-cart-item a.remove' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'total_color',
			[
				'label'     => esc_html__( 'Subtotal Row Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->panel_sel( '.woocommerce-mini-cart__total' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'empty_color',
			[
				'label'     => esc_html__( 'Empty Message Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->panel_sel( '.woocommerce-mini-cart__empty-message' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_cart_buttons_section( array $condition = [] ) {
		$args = [
			'label' => esc_html__( 'Cart Buttons', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		];

		if ( $condition ) {
			$args['condition'] = $condition;
		}

		$this->start_controls_section( 'sec_style_cart_buttons', $args );

		$btn = $this->panel_sel( '.woocommerce-mini-cart__buttons .button' );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'panel_btn_typo', 'selector' => $btn ]
		);

		$this->add_responsive_control(
			'panel_btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$btn => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'panel_btn_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$btn => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_panel_btn' );

		$this->start_controls_tab( 'tab_panel_btn_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'panel_btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $btn => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'panel_btn_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $btn => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_panel_btn_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'panel_btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $btn . ':hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'panel_btn_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $btn . ':hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}
}
