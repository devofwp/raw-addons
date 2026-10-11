<?php
/**
 * WooCommerce Checkout widget.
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
 * Class Checkout
 *
 * Renders WooCommerce's own `[woocommerce_checkout]` shortcode inside a wrapper
 * the widget can lay out and style — the second of the three page stylers.
 *
 * **Unlike the Cart widget, this one belongs on _the_ checkout page.** The
 * shortcode is also what serves the `order-pay` and `order-received` endpoints,
 * and those endpoints only exist on the page WooCommerce is configured to use.
 * Put this widget anywhere else and a visitor placing an order is redirected
 * away from it to the real checkout page's thank-you screen. The widget says so
 * in the editor rather than pretending otherwise. @see editor_placement_notice()
 *
 * Everything it changes about the checkout is a WooCommerce hook held only for
 * the length of the render. @see HookScope
 */
class Checkout extends ElementorBase {

	use WooPageStyleTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Checkout', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-checkout';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-credit-card';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'checkout', 'payment', 'order', 'billing', 'styler', 'shop' ];
	}

	/**
	 * WooCommerce enqueues `wc-checkout` only when `is_checkout()`, decided
	 * during `wp_enqueue_scripts` — before this widget renders and the
	 * shortcode defines `WOOCOMMERCE_CHECKOUT`. On the real checkout page the
	 * page id already makes that true, but the widget must also work on a
	 * staging page or inside a template part, where it would not. Its own
	 * dependencies pull in `woocommerce`, `wc-country-select` and
	 * `wc-address-i18n`; `woocommerce` is what powers the coupon and login
	 * toggles.
	 */
	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-checkout' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general', 'woocommerce-layout' ] : [];
	}

	protected function register_controls() {
		$this->layout_section();
		$this->checkout_section();
		$this->text_section();

		$this->style_headings_section();
		// Form fields, buttons and notices — shared with the cart and
		// my-account widgets. @see WooPageStyleTrait
		$this->woo_page_style_sections();
		$this->style_review_section();
		$this->style_payment_section();
		$this->style_place_order_section();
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
					'default' => esc_html__( 'Default — billing beside shipping', 'raw-addons' ),
					'columns' => esc_html__( 'Two Columns — order review beside the details', 'raw-addons' ),
					'stacked' => esc_html__( 'Stacked — everything full width', 'raw-addons' ),
				],
				'description' => esc_html__( 'Default is what WooCommerce does. All three collapse to one column on mobile.', 'raw-addons' ),
			]
		);

		$this->woo_page_layout_controls(
			esc_html__( 'Sticky Order Review', 'raw-addons' ),
			esc_html__( 'Only has room to move when the details column is the taller of the two, which is the usual case.', 'raw-addons' )
		);

		$this->end_controls_section();
	}

	protected function checkout_section() {
		$this->start_controls_section(
			'sec_checkout',
			[
				'label' => esc_html__( 'Checkout', 'raw-addons' ),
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
				'description'  => esc_html__( 'Validation errors land here. Turning this off hides the reason a failed order was rejected — only do it if something else on the page prints them.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_login',
			[
				'label'        => esc_html__( 'Returning Customer Login', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'The "Returning customer? Click here to login" bar. Only shows when WooCommerce is set to allow it.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_coupon',
			[
				'label'        => esc_html__( 'Coupon Bar', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Coupons must also be enabled in WooCommerce settings.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_order_notes',
			[
				'label'        => esc_html__( 'Order Notes', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'The "Additional information" box.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_review_heading',
			[
				'label'        => esc_html__( '"Your order" Heading', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_thumbnails',
			[
				'label'        => esc_html__( 'Product Thumbnails', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'WooCommerce\'s order review lists names only. This adds the product image to each row.', 'raw-addons' ),
			]
		);

		$this->add_responsive_control(
			'thumb_size',
			[
				'label'      => esc_html__( 'Thumbnail Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 24, 'max' => 120 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 48 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout' => '--rck-thumb: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'show_thumbnails' => 'yes' ],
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
			'place_order_text',
			[
				'label'       => esc_html__( 'Place Order Button', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Place order', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to keep WooCommerce\'s own wording, which is translated.', 'raw-addons' ),
			]
		);

		// There is deliberately no "Your order" *text* control. That heading is
		// printed inline in WooCommerce's form-checkout.php with no filter
		// around it, so the only ways to reword it would be a global `gettext`
		// filter matching an English string, or hiding Woo's heading and
		// printing a second one — both worse than the alternative, which is to
		// switch the heading off above and put a Heading widget over the top.

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	//
	// Every selector targets markup WooCommerce owns, so they are written
	// against WooCommerce's classes. `{{WRAPPER}}` plus the family scope class
	// is enough to out-specify Woo's own rules.
	// -------------------------------------------------------------------------

	protected function style_headings_section() {
		$this->start_controls_section(
			'sec_style_headings',
			[
				'label' => esc_html__( 'Section Headings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'headings_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( '"Billing details", "Ship to a different address?", "Additional information" and "Your order".', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typo',
				'selector' => '{{WRAPPER}} .raw-addons-checkout .checkout h3, {{WRAPPER}} .raw-addons-checkout #order_review_heading',
			]
		);

		$this->add_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout .checkout h3'      => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-checkout #order_review_heading' => 'color: {{VALUE}};',
					// The "ship to a different address" heading wraps a label,
					// which themes colour directly.
					'{{WRAPPER}} .raw-addons-checkout #ship-to-different-address label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'heading_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout .checkout h3'          => 'margin-bottom: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-checkout #order_review_heading' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'toggles_heading',
			[
				'label'     => esc_html__( 'Login & Coupon Bars', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'toggle_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout .woocommerce-form-login-toggle .woocommerce-info'  => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-checkout .woocommerce-form-coupon-toggle .woocommerce-info' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'toggle_link_color',
			[
				'label'     => esc_html__( 'Link Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout .showlogin'  => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-checkout .showcoupon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_review_section() {
		$this->start_controls_section(
			'sec_style_review',
			[
				'label' => esc_html__( 'Order Review', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'review_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout #order_review' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'review_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout #order_review' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'review_border',
				'selector' => '{{WRAPPER}} .raw-addons-checkout #order_review',
			]
		);

		$this->add_control(
			'review_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout #order_review' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'review_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-checkout #order_review',
			]
		);

		$this->add_control(
			'review_table_heading',
			[
				'label'     => esc_html__( 'Table', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'review_row_typo',
				'selector' => '{{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table td, {{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table th',
			]
		);

		$this->add_control(
			'review_row_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table td' => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table th' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'review_cell_padding',
			[
				'label'      => esc_html__( 'Cell Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'review_row_border_color',
			[
				'label'     => esc_html__( 'Row Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout' => '--rck-border: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'review_total_typo',
				'label'    => esc_html__( 'Order Total Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table .order-total th, {{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table .order-total td',
			]
		);

		$this->add_control(
			'review_total_color',
			[
				'label'     => esc_html__( 'Order Total Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table .order-total th' => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-checkout .woocommerce-checkout-review-order-table .order-total td' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_payment_section() {
		$this->start_controls_section(
			'sec_style_payment',
			[
				'label' => esc_html__( 'Payment Methods', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'payment_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout #payment' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'payment_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout #payment' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'payment_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout #payment' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'payment_label_typo',
				'label'    => esc_html__( 'Method Label Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-checkout .wc_payment_methods label',
			]
		);

		$this->add_control(
			'payment_label_color',
			[
				'label'     => esc_html__( 'Method Label Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout .wc_payment_methods label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'payment_method_gap',
			[
				'label'      => esc_html__( 'Space Between Methods', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 12 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout' => '--rck-method-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'payment_box_bg',
			[
				'label'     => esc_html__( 'Description Box Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout .payment_box' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'payment_box_color',
			[
				'label'     => esc_html__( 'Description Box Text', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout .payment_box' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_place_order_section() {
		$this->start_controls_section(
			'sec_style_place_order',
			[
				'label' => esc_html__( 'Place Order Button', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'place_order_full_width',
			[
				'label'        => esc_html__( 'Full Width', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'selectors'    => [
					'{{WRAPPER}} .raw-addons-checkout #place_order' => 'display: block; width: 100%; float: none;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'place_order_typo',
				'selector' => '{{WRAPPER}} .raw-addons-checkout #place_order',
			]
		);

		$this->add_responsive_control(
			'place_order_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout #place_order' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'place_order_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-checkout #place_order' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_place_order' );

		$this->start_controls_tab(
			'tab_place_order_normal',
			[ 'label' => esc_html__( 'Normal', 'raw-addons' ) ]
		);

		$this->add_control(
			'place_order_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout #place_order' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'place_order_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout #place_order' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_place_order_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'place_order_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout #place_order:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'place_order_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-checkout #place_order:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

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

		$scope = new HookScope();
		$this->scope_hooks( $scope, $settings );
		$settings['_checkout_html'] = WooFns::page_shortcode_html( 'woocommerce_checkout' );
		$scope->restore();

		if ( '' === trim( $settings['_checkout_html'] ) ) {
			// Three ways to get here, and only the first is a mistake:
			// no cart on the request at all (wp-cli), an empty cart on the
			// front end (WC_Shortcode_Checkout::checkout() returns nothing and
			// WooCommerce redirects), or registration being required of a
			// logged-out visitor. None of them should print anything to a
			// shopper, so the message is editor-only.
			WooFns::editor_notice(
				__( 'Nothing to check out. The cart is empty, or there is no cart on this request — this renders normally on the front end once a product has been added.', 'raw-addons' )
			);
			return;
		}

		$this->editor_placement_notice();

		Fns::get_template( 'elementor/checkout/default', $settings );
	}

	/**
	 * Warns, in the editor only, when this is not the checkout page.
	 *
	 * The checkout shortcode also serves the `order-pay` and `order-received`
	 * endpoints, and those only resolve on the page WooCommerce is configured
	 * to use — so a checkout laid out on some other page loses the visitor at
	 * the moment they pay. Better said out loud than discovered after launch.
	 */
	private function editor_placement_notice(): void {
		$checkout_id = wc_get_page_id( 'checkout' );

		if ( $checkout_id > 0 && (int) get_the_ID() === (int) $checkout_id ) {
			return;
		}

		WooFns::editor_notice(
			__( 'This is not the page set as WooCommerce\'s Checkout, so the thank-you and pay-for-order screens will not appear here. Place this widget on the checkout page itself.', 'raw-addons' )
		);
	}

	/**
	 * Bends WooCommerce's checkout to the widget's settings, reversibly.
	 *
	 * @param HookScope $scope Scope to record the changes in.
	 * @param array     $s     Widget settings.
	 */
	private function scope_hooks( HookScope $scope, array $s ): void {
		if ( 'yes' !== ( $s['show_notices'] ?? 'yes' ) ) {
			// The checkout queues notices on *two* hooks — one before the form
			// exists at all (cart errors) and one inside it. Removing only the
			// second leaves the errors that matter most still printing.
			$scope->unhook( 'woocommerce_before_checkout_form_cart_notices', 'woocommerce_output_all_notices' );
			$scope->unhook( 'woocommerce_before_checkout_form', 'woocommerce_output_all_notices' );
		}

		if ( 'yes' !== ( $s['show_login'] ?? 'yes' ) ) {
			$scope->unhook( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form' );
		}

		if ( 'yes' !== ( $s['show_coupon'] ?? 'yes' ) ) {
			// Removing the form is not enough on its own: with coupons still
			// enabled the order review keeps rendering its discount rows and
			// the "remove" links, which would be a coupon UI the visitor cannot
			// reach the other half of.
			$scope->unhook( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form' );
			$scope->value( 'woocommerce_coupons_enabled', false );
		}

		if ( 'yes' !== ( $s['show_order_notes'] ?? 'yes' ) ) {
			$scope->value( 'woocommerce_enable_order_notes_field', false );
		}

		if ( 'yes' === ( $s['show_thumbnails'] ?? '' ) ) {
			// WooCommerce's review-order template prints the product name
			// through `woocommerce_cart_item_name`, so the thumbnail has to be
			// prepended to that string — there is no markup hook inside the
			// row. Three arguments, because the filter passes the cart item and
			// its key alongside the name.
			$scope->filter(
				'woocommerce_cart_item_name',
				static function ( $name, $cart_item ) {
					$product = $cart_item['data'] ?? null;

					if ( ! $product instanceof \WC_Product ) {
						return $name;
					}

					return '<span class="rck-thumb">' . $product->get_image( 'woocommerce_gallery_thumbnail' ) . '</span>' . $name;
				},
				20,
				2
			);
		}

		if ( 'columns' === ( $s['layout'] ?? '' ) ) {
			// The side column is two siblings — heading and review — and a grid
			// cannot keep them flush: the details column has to span both rows,
			// and the extra height it brings is shared out into the heading's
			// row too, opening a gap through the middle of the order box. One
			// wrapper makes the side column a single grid item.
			$scope->filter(
				'woocommerce_checkout_before_order_review_heading',
				static function () {
					echo '<div class="rck-side">';
				},
				1,
				0
			);
			$scope->filter(
				'woocommerce_checkout_after_order_review',
				static function () {
					echo '</div>';
				},
				999,
				0
			);
		}

		$place_order = trim( (string) ( $s['place_order_text'] ?? '' ) );
		if ( '' !== $place_order ) {
			$scope->value( 'woocommerce_order_button_text', $place_order );
		}

		// In the editor the cart is almost always empty, and an empty cart
		// makes the shortcode render nothing at all — so the designer would
		// have no checkout to style. Letting it through gives a real form to
		// work against. Deliberately not a control: on the front end an empty
		// cart must still fall through to WooCommerce's own redirect, so a
		// switch here would change nothing a shopper ever sees.
		if ( $this->is_editor() ) {
			$scope->value( 'woocommerce_checkout_redirect_empty_cart', false );
		}
	}

	/**
	 * Whether Elementor is rendering this into the editor canvas.
	 */
	private function is_editor(): bool {
		return \Elementor\Plugin::$instance->editor->is_edit_mode()
			|| \Elementor\Plugin::$instance->preview->is_preview_mode();
	}
}
