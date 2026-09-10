<?php
/**
 * WooCommerce Cart Page widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\WooPageStyleTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\HookScope;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class CartPage
 *
 * Renders WooCommerce's own `[woocommerce_cart]` shortcode inside a wrapper the
 * widget can style and lay out — the first of the three "page styler" widgets
 * (cart, checkout, my account).
 *
 * **This widget does not own its markup.** Everything inside the wrapper comes
 * from WooCommerce's cart templates, so the widget changes what appears there
 * the only way that is safe: by adding and removing WooCommerce's own hooks and
 * filters *around* the render, and putting them all back afterwards. Nothing is
 * string-replaced out of the output and no template is copied into this plugin,
 * which is what keeps a WooCommerce update from silently breaking the widget.
 *
 * @see WooFns::page_shortcode_html()
 */
class CartPage extends ElementorBase {

	use WooPageStyleTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Cart Page', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-cart-page';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-shopping-cart';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'cart', 'basket', 'checkout', 'styler', 'shop' ];
	}

	/**
	 * WooCommerce enqueues `wc-cart` only when `is_cart()` — which is decided
	 * during `wp_enqueue_scripts`, long before this widget renders and defines
	 * the WOOCOMMERCE_CART constant. So on any page that is not *the* cart page
	 * the shipping calculator and the coupon box would arrive without their
	 * script unless the handle is declared here. Its own dependencies pull in
	 * `wc-country-select` and `wc-address-i18n`.
	 */
	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-cart' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general', 'woocommerce-layout' ] : [];
	}

	protected function register_controls() {
		$this->layout_section();
		$this->cart_section();
		$this->text_section();

		$this->style_table_section();
		$this->style_quantity_section();
		// Form fields, buttons and notices — shared with the checkout and
		// my-account widgets. @see WooPageStyleTrait
		$this->woo_page_style_sections();
		$this->style_totals_section();
		$this->style_checkout_button_section();
		$this->style_cross_sells_section();
		$this->style_empty_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function layout_section() {
		$this->start_controls_section(
			'sec_layout',
			[
				'label' => esc_html__( 'Layout', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Layout', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'columns',
				'options'     => [
					'stacked' => esc_html__( 'Stacked — totals below the table', 'raw-addons' ),
					'columns' => esc_html__( 'Two Columns — totals beside the table', 'raw-addons' ),
				],
				'description' => esc_html__( 'Stacked is what WooCommerce does by default. Both collapse to one column on mobile.', 'raw-addons' ),
			]
		);

		$this->woo_page_layout_controls(
			esc_html__( 'Sticky Totals', 'raw-addons' ),
			esc_html__( 'Keeps the totals box in view while a long cart scrolls.', 'raw-addons' )
		);

		$this->end_controls_section();
	}

	protected function cart_section() {
		$this->start_controls_section(
			'sec_cart',
			[
				'label' => esc_html__( 'Cart', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_notices',
			[
				'label'        => esc_html__( 'Notices', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( '"Coupon applied", "Cart updated" and the error messages. Turn this off only if something else on the page already prints them.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_coupon',
			[
				'label'        => esc_html__( 'Coupon Field', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Coupons must also be enabled in WooCommerce settings.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_shipping_calc',
			[
				'label'        => esc_html__( 'Shipping Calculator', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_update_button',
			[
				'label'        => esc_html__( 'Update Cart Button', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Without it there is no way to apply a quantity change unless Auto Update is on.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'auto_update',
			[
				'label'        => esc_html__( 'Auto Update Quantities', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Submits the cart a moment after a quantity changes. WooCommerce reloads the page to do this, so it is off by default.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'keep_on_page',
			[
				'label'        => esc_html__( 'Stay on This Page', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'Points the cart form, the remove links and the undo links at this page. Without it, updating anything sends the visitor to the shop\'s own cart page.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_cross_sells',
			[
				'label'        => esc_html__( 'Cross-Sells', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( '"You may be interested in…" — only products the shop has set as cross-sells appear.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'cross_sells_limit',
			[
				'label'     => esc_html__( 'Cross-Sell Products', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 12,
				'default'   => 2,
				'condition' => [ 'show_cross_sells' => 'yes' ],
			]
		);

		$this->add_control(
			'cross_sells_columns',
			[
				'label'     => esc_html__( 'Cross-Sell Columns', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 6,
				'default'   => 2,
				'condition' => [ 'show_cross_sells' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function text_section() {
		$this->start_controls_section(
			'sec_text',
			[
				'label' => esc_html__( 'Text', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'empty_text',
			[
				'label'       => esc_html__( 'Empty Cart Message', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => '',
				'placeholder' => esc_html__( 'Your cart is currently empty.', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to keep WooCommerce\'s own wording, which is translated.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'return_text',
			[
				'label'       => esc_html__( 'Return to Shop Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Return to shop', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	//
	// Every selector below targets markup WooCommerce owns, so they are written
	// against WooCommerce's classes rather than any of ours. `{{WRAPPER}}` plus
	// the family scope class is enough to out-specify Woo's own rules.
	// -------------------------------------------------------------------------

	protected function style_table_section() {
		$this->start_controls_section(
			'sec_style_table',
			[
				'label' => esc_html__( 'Cart Table', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'thumb_size',
			[
				'label'      => esc_html__( 'Thumbnail Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 32, 'max' => 220 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 72 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page' => '--rcp-thumb: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'cell_padding',
			[
				'label'      => esc_html__( 'Cell Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page .woocommerce-cart-form__contents td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-cart-page .woocommerce-cart-form__contents th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'table_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page' => '--rcp-border: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'head_heading',
			[
				'label'     => esc_html__( 'Header Row', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'head_typo',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .woocommerce-cart-form__contents thead th',
			]
		);

		$this->add_control(
			'head_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .woocommerce-cart-form__contents thead th' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'head_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .woocommerce-cart-form__contents thead th' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'row_heading',
			[
				'label'     => esc_html__( 'Item Rows', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'row_typo',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .woocommerce-cart-form__cart-item td',
			]
		);

		$this->add_control(
			'row_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .woocommerce-cart-form__cart-item td' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'product_name_color',
			[
				'label'     => esc_html__( 'Product Name Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .product-name a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'row_bg',
			[
				'label'     => esc_html__( 'Row Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page' => '--rcp-row-bg: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'row_stripe',
			[
				'label'     => esc_html__( 'Alternate Row Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page' => '--rcp-row-stripe: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'remove_heading',
			[
				'label'     => esc_html__( 'Remove Button', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'remove_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .product-remove a.remove' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'remove_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .product-remove a.remove:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'remove_bg_hover',
			[
				'label'     => esc_html__( 'Hover Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .product-remove a.remove:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_quantity_section() {
		$this->start_controls_section(
			'sec_style_quantity',
			[
				'label' => esc_html__( 'Quantity', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'qty_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 48, 'max' => 200 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 84 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page' => '--rcp-qty-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'qty_height',
			[
				'label'      => esc_html__( 'Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 24, 'max' => 90 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page .quantity .qty' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'qty_typo',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .quantity .qty',
			]
		);

		$this->add_control(
			'qty_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .quantity .qty' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'qty_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .quantity .qty' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'qty_border',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .quantity .qty',
			]
		);

		$this->add_control(
			'qty_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page .quantity .qty' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_totals_section() {
		$this->start_controls_section(
			'sec_style_totals',
			[
				'label' => esc_html__( 'Cart Totals', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'totals_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .cart_totals' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'totals_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page .cart_totals' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'totals_border',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .cart_totals',
			]
		);

		$this->add_control(
			'totals_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page .cart_totals' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'totals_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .cart_totals',
			]
		);

		$this->add_control(
			'totals_title_heading',
			[
				'label'     => esc_html__( 'Heading', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'totals_title_typo',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .cart_totals > h2',
			]
		);

		$this->add_control(
			'totals_title_color',
			[
				'label'     => esc_html__( 'Heading Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .cart_totals > h2' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'totals_rows_heading',
			[
				'label'     => esc_html__( 'Rows', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'totals_row_typo',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .cart_totals table th, {{WRAPPER}} .raw-addons-cart-page .cart_totals table td',
			]
		);

		$this->add_control(
			'totals_row_color',
			[
				'label'     => esc_html__( 'Row Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .cart_totals table th' => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-cart-page .cart_totals table td' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'totals_order_typo',
				'label'    => esc_html__( 'Order Total Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .cart_totals .order-total th, {{WRAPPER}} .raw-addons-cart-page .cart_totals .order-total td',
			]
		);

		$this->add_control(
			'totals_order_color',
			[
				'label'     => esc_html__( 'Order Total Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .cart_totals .order-total th' => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-cart-page .cart_totals .order-total td' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_checkout_button_section() {
		$this->start_controls_section(
			'sec_style_checkout_btn',
			[
				'label' => esc_html__( 'Proceed to Checkout', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'checkout_full_width',
			[
				'label'        => esc_html__( 'Full Width', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'selectors'    => [
					'{{WRAPPER}} .raw-addons-cart-page .wc-proceed-to-checkout a.checkout-button' => 'display: block; width: 100%; text-align: center;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'checkout_typo',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .wc-proceed-to-checkout a.checkout-button',
			]
		);

		$this->add_responsive_control(
			'checkout_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page .wc-proceed-to-checkout a.checkout-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'checkout_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page .wc-proceed-to-checkout a.checkout-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_checkout_btn' );

		$this->start_controls_tab(
			'tab_checkout_btn_normal',
			[ 'label' => esc_html__( 'Normal', 'raw-addons' ) ]
		);

		$this->add_control(
			'checkout_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .wc-proceed-to-checkout a.checkout-button' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'checkout_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .wc-proceed-to-checkout a.checkout-button' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_checkout_btn_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'checkout_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .wc-proceed-to-checkout a.checkout-button:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'checkout_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .wc-proceed-to-checkout a.checkout-button:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_cross_sells_section() {
		$this->start_controls_section(
			'sec_style_cross_sells',
			[
				'label'     => esc_html__( 'Cross-Sells', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_cross_sells' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'cross_sells_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-cart-page' => '--rcp-cross-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'cross_sells_title_typo',
				'label'    => esc_html__( 'Heading Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .cross-sells > h2',
			]
		);

		$this->add_control(
			'cross_sells_title_color',
			[
				'label'     => esc_html__( 'Heading Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .cross-sells > h2' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_empty_section() {
		$this->start_controls_section(
			'sec_style_empty',
			[
				'label' => esc_html__( 'Empty Cart', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'empty_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => 'center',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page.cart-is-empty' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'empty_typo',
				'selector' => '{{WRAPPER}} .raw-addons-cart-page .cart-empty',
			]
		);

		$this->add_control(
			'empty_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-cart-page .cart-empty' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		if ( ! WooFns::is_active() ) {
			WooFns::inactive_notice();
			return;
		}

		$settings = $this->get_settings_for_display();

		// Every change the widget makes to WooCommerce's cart is a hook, held
		// only for the length of the render. @see scope_hooks()
		$scope = new HookScope();
		$this->scope_hooks( $scope, $settings );
		$settings['_cart_html'] = WooFns::page_shortcode_html( 'woocommerce_cart' );
		$scope->restore();

		if ( '' === trim( $settings['_cart_html'] ) ) {
			// WooCommerce is on but there was no cart to render — wp-cli, or a
			// request where the session was never built. Silent on the front
			// end, explained in the editor.
			WooFns::no_cart_notice();
			return;
		}

		// Which of WooCommerce's two cart templates came back. Keyed on the
		// form class rather than on the empty template's `cart-empty` class,
		// because only one of the two is guaranteed: `cart-empty` is added by a
		// str_replace in wc_empty_cart_message() and disappears the moment a
		// theme overrides that notice, whereas cart.php cannot render without
		// its form.
		$settings['_is_empty'] = false === strpos( $settings['_cart_html'], 'woocommerce-cart-form' );

		Fns::get_template( 'elementor/cart-page/default', $settings );
	}

	/**
	 * Bends WooCommerce's cart to the widget's settings, reversibly.
	 *
	 * Nothing here edits markup — every change is a WooCommerce hook or filter,
	 * added immediately before the shortcode runs and undone immediately after.
	 * That matters for two reasons: a second cart widget further down the page
	 * must get its own settings rather than this one's, and `wc_get_cart_url()`
	 * is used by the mini cart, the add-to-cart redirect and half of
	 * WooCommerce besides — leaving it pointed at this page would quietly
	 * rewrite links the widget has no business touching.
	 *
	 * The recording of the undo half is HookScope's job, not this method's.
	 *
	 * @param HookScope $scope Scope to record the changes in.
	 * @param array     $s     Widget settings.
	 */
	private function scope_hooks( HookScope $scope, array $s ): void {
		if ( 'yes' !== ( $s['show_notices'] ?? 'yes' ) ) {
			$scope->unhook( 'woocommerce_before_cart', 'woocommerce_output_all_notices' );
		}

		if ( 'yes' !== ( $s['show_coupon'] ?? 'yes' ) ) {
			$scope->value( 'woocommerce_coupons_enabled', false );
		}

		if ( 'yes' !== ( $s['show_shipping_calc'] ?? 'yes' ) ) {
			// One option covers all three places the calculator can appear:
			// the cart-totals fallback row, woocommerce_shipping_calculator()
			// itself, and the "change address" link in cart-shipping.php.
			$scope->option( 'woocommerce_enable_shipping_calc', 'no' );
		}

		if ( 'yes' === ( $s['keep_on_page'] ?? 'yes' ) ) {
			$permalink = get_permalink();

			if ( $permalink ) {
				// The cart form's action, every remove link and every undo link
				// all derive from wc_get_cart_url(), so this one filter keeps
				// the whole cart on the page the widget is on. WooCommerce
				// handles the resulting POST/GET in WC_Form_Handler on
				// `wp_loaded`, which does not care which page received it.
				$scope->value( 'woocommerce_get_cart_url', $permalink );
			}
		}

		if ( 'yes' !== ( $s['show_cross_sells'] ?? 'yes' ) ) {
			$scope->unhook( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
		} else {
			$scope->value( 'woocommerce_cross_sells_total', max( 1, absint( $s['cross_sells_limit'] ?? 2 ) ) );
			$scope->value( 'woocommerce_cross_sells_columns', max( 1, absint( $s['cross_sells_columns'] ?? 2 ) ) );

			if ( 'columns' === ( $s['layout'] ?? 'columns' ) ) {
				// Cross-sells are hooked *inside* `.cart-collaterals`, which in
				// the two-column layout is the narrow totals column — a product
				// grid does not belong there. Moving the same callback to
				// `woocommerce_after_cart` puts it below the whole cart, where
				// it can run full width.
				$scope->move(
					'woocommerce_cart_collaterals',
					'woocommerce_after_cart',
					'woocommerce_cross_sell_display'
				);
			}
		}

		$empty_text = trim( (string) ( $s['empty_text'] ?? '' ) );
		if ( '' !== $empty_text ) {
			$scope->value( 'wc_empty_cart_message', $empty_text );
		}

		$return_text = trim( (string) ( $s['return_text'] ?? '' ) );
		if ( '' !== $return_text ) {
			$scope->value( 'woocommerce_return_to_shop_text', $return_text );
		}
	}
}
