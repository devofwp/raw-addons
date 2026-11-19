<?php
/**
 * WooCommerce Add to Cart widget.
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
use RawAddons\Elementor\FieldsTraits\ProductSourceTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductAddToCart
 *
 * A standalone add-to-cart control for one product, anywhere on the site.
 *
 * Two modes, because one piece of markup cannot serve both jobs:
 *
 * - `button` renders the loop-style ajax button (plus an optional quantity
 *   stepper), which adds to the cart without a page load but only for product
 *   types WooCommerce can add in one step. Variable and grouped products get
 *   WooCommerce's own "Select options" link to the product page.
 * - `form` renders WooCommerce's real single-product add-to-cart form, so
 *   variation dropdowns, grouped tables and external products all work exactly
 *   as they do on the product page. Submits normally, no ajax.
 */
class ProductAddToCart extends ElementorBase {

	use ProductSourceTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Add to Cart', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-add-to-cart';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-shopping-cart';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'add to cart', 'cart', 'buy', 'purchase', 'product', 'button', 'quantity', 'variation' ];
	}

	/**
	 * `wc-add-to-cart` is WooCommerce's own loop ajax handler, reused so the
	 * button behaves identically to the one on the shop archive.
	 *
	 * `wc-add-to-cart-variation` is deliberately *not* listed: WooCommerce's
	 * woocommerce_variable_add_to_cart() enqueues it itself while the form
	 * renders, which is still early enough for WC_Frontend_Scripts to localise
	 * it on wp_print_footer_scripts. Listing it here would load it on every
	 * page carrying this widget, variable product or not.
	 */
	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-add-to-cart' ] : [];
	}

	/**
	 * The quantity input, the variation dropdowns and the "View cart" link are
	 * all styled by WooCommerce's own stylesheet.
	 */
	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->product_source_section();
		$this->layout_section();

		$this->style_button_section();
		$this->style_quantity_section();
		$this->style_price_section();
		$this->style_form_section();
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
			'mode',
			[
				'label'       => esc_html__( 'Mode', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'button',
				'options'     => [
					'button' => esc_html__( 'Button — Ajax', 'raw-addons' ),
					'form'   => esc_html__( 'Full Form — Quantity & Variations', 'raw-addons' ),
				],
				'description' => esc_html__( 'Button adds to the cart without a page load. Full Form renders the WooCommerce add-to-cart form, which is what variable, grouped and external products need.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Add to cart', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to use the WooCommerce label, which changes with the product type and stock status.', 'raw-addons' ),
				'condition'   => [ 'mode' => 'button' ],
			]
		);

		$this->add_control(
			'show_quantity',
			[
				'label'        => esc_html__( 'Quantity Input', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a quantity box beside the button for products that add in one click.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => [ 'mode' => 'button' ],
			]
		);

		$this->add_control(
			'qty_steppers',
			[
				'label'        => esc_html__( 'Plus / Minus Buttons', 'raw-addons' ),
				'description'  => esc_html__( 'Adds minus and plus buttons on each side of the quantity box.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'mode' => 'button', 'show_quantity' => 'yes' ],
			]
		);

		$this->add_control(
			'qty_default',
			[
				'label'       => esc_html__( 'Default Quantity', 'raw-addons' ),
				'description' => esc_html__( 'Starting quantity, kept within the product’s stock and purchase limits.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'default'     => 1,
				'condition'   => [ 'mode' => 'button', 'show_quantity' => 'yes' ],
			]
		);

		$this->add_control(
			'button_icon',
			[
				'label'     => esc_html__( 'Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'condition' => [ 'mode' => 'button' ],
			]
		);

		$this->add_control(
			'icon_position',
			[
				'label'     => esc_html__( 'Icon Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'before',
				'options'   => [
					'before' => esc_html__( 'Before Text', 'raw-addons' ),
					'after'  => esc_html__( 'After Text', 'raw-addons' ),
				],
				'condition' => [ 'mode' => 'button', 'button_icon[value]!' => '' ],
			]
		);

		$this->add_control(
			'show_price',
			[
				'label'        => esc_html__( 'Show Price', 'raw-addons' ),
				'description'  => esc_html__( 'Shows the product’s current price with the button.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'price_position',
			[
				'label'       => esc_html__( 'Price Position', 'raw-addons' ),
				'description' => esc_html__( 'Puts the price above the button, below it or on the same row.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'above',
				'options'     => [
					'above'  => esc_html__( 'Above', 'raw-addons' ),
					'inline' => esc_html__( 'Same Row', 'raw-addons' ),
					'below'  => esc_html__( 'Below', 'raw-addons' ),
				],
				'condition'   => [ 'show_price' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'                => esc_html__( 'Alignment', 'raw-addons' ),
				'description'          => esc_html__( 'Full Width stretches the button across the available space.', 'raw-addons' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => [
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
					'stretch'    => [
						'title' => esc_html__( 'Full Width', 'raw-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'default'              => 'flex-start',
				'separator'            => 'before',
				// One control has to set two things: which end of the box the
				// content sits at, and whether the button is allowed to grow.
				// A dictionary keeps that as one choice for the user instead of
				// a separate "full width" switch that could not be responsive.
				'selectors_dictionary' => [
					'flex-start' => '--ratc-align: flex-start; --ratc-grow: 0;',
					'center'     => '--ratc-align: center; --ratc-grow: 0;',
					'flex-end'   => '--ratc-align: flex-end; --ratc-grow: 0;',
					'stretch'    => '--ratc-align: stretch; --ratc-grow: 1;',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart' => '{{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'element_gap',
			[
				'label'       => esc_html__( 'Gap', 'raw-addons' ),
				'description' => esc_html__( 'Space between the price, quantity box and button.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', 'em' ],
				'range'       => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'     => [ 'unit' => 'px', 'size' => 12 ],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart' => '--ratc-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	/**
	 * Every rule here has to reach both the anchor the button mode emits and
	 * the <button> WooCommerce's form emits, so the selectors are paired.
	 */
	private function button_selector( string $suffix = '' ): string {
		return '{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-button' . $suffix
			. ', {{WRAPPER}} .raw-addons-product-add-to-cart form.cart button[type="submit"]' . $suffix
			. ', {{WRAPPER}} .raw-addons-product-add-to-cart form.cart .single_add_to_cart_button' . $suffix;
	}

	protected function style_button_section() {
		$this->start_controls_section(
			'sec_style_button',
			[
				'label' => esc_html__( 'Button', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'btn_typo', 'selector' => $this->button_selector() ]
		);

		$this->add_responsive_control(
			'btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					$this->button_selector() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$this->button_selector() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_icon_gap',
			[
				'label'      => esc_html__( 'Icon Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 8 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-button' => '--ratc-icon-gap: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'mode' => 'button', 'button_icon[value]!' => '' ],
			]
		);

		$this->start_controls_tabs( 'tabs_btn' );

		$this->start_controls_tab( 'tab_btn_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->button_selector() => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->button_selector() => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'btn_border', 'selector' => $this->button_selector() ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'btn_shadow', 'selector' => $this->button_selector() ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_btn_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->button_selector( ':hover' ) => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->button_selector( ':hover' ) => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $this->button_selector( ':hover' ) => 'border-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'btn_shadow_hover', 'selector' => $this->button_selector( ':hover' ) ]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'heading_added',
			[
				'label'     => esc_html__( 'View Cart Link', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [ 'mode' => 'button' ],
			]
		);

		$this->add_control(
			'added_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .added_to_cart' => 'color: {{VALUE}};',
				],
				'condition' => [ 'mode' => 'button' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'added_typo',
				'selector'  => '{{WRAPPER}} .raw-addons-product-add-to-cart .added_to_cart',
				'condition' => [ 'mode' => 'button' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_quantity_section() {
		$this->start_controls_section(
			'sec_style_qty',
			[
				'label'     => esc_html__( 'Quantity', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'mode' => 'button', 'show_quantity' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'qty_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 40, 'max' => 260 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 120 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart' => '--ratc-qty-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'qty_height',
			[
				'label'      => esc_html__( 'Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 24, 'max' => 90 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart' => '--ratc-qty-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'qty_typo', 'selector' => '{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-qty' ]
		);

		$this->add_control(
			'qty_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-qty' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'qty_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-qty-box' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'qty_border',
				'selector' => '{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-qty-box',
			]
		);

		$this->add_responsive_control(
			'qty_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-qty-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'qty_step_color',
			[
				'label'     => esc_html__( 'Stepper Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-qty-step' => 'color: {{VALUE}};',
				],
				'condition' => [ 'qty_steppers' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_price_section() {
		$this->start_controls_section(
			'sec_style_price',
			[
				'label'     => esc_html__( 'Price', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_price' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'price_typo', 'selector' => '{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-price' ]
		);

		$this->add_control(
			'price_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-price' => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-price ins' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'price_old_color',
			[
				'label'       => esc_html__( 'Original Price Color', 'raw-addons' ),
				'description' => esc_html__( 'Color of the crossed-out regular price on sale products.', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .ratc-price del' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_form_section() {
		$this->start_controls_section(
			'sec_style_form',
			[
				'label'     => esc_html__( 'Variations & Form', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'mode' => 'form' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'var_label_typo',
				'label'    => esc_html__( 'Attribute Label', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-product-add-to-cart table.variations label, {{WRAPPER}} .raw-addons-product-add-to-cart .variations .label',
			]
		);

		$this->add_control(
			'var_label_color',
			[
				'label'     => esc_html__( 'Attribute Label Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart table.variations label' => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-product-add-to-cart .variations .label'      => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'var_select_color',
			[
				'label'     => esc_html__( 'Dropdown Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .variations select' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'var_select_bg',
			[
				'label'     => esc_html__( 'Dropdown Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .variations select' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'var_select_border',
				'selector' => '{{WRAPPER}} .raw-addons-product-add-to-cart .variations select',
			]
		);

		$this->add_responsive_control(
			'var_select_padding',
			[
				'label'      => esc_html__( 'Dropdown Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart .variations select' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'form_row_gap',
			[
				'label'      => esc_html__( 'Row Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-add-to-cart' => '--ratc-form-row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		$settings = $this->get_settings_for_display();
		$product  = $this->resolved_product( $settings );

		if ( ! $product ) {
			// resolved_product() has already printed the editor notice.
			return;
		}

		// Snapshot the control values before the product object joins the
		// array, so anything taking the whole settings array gets settings only.
		$settings['_settings'] = $settings;
		$settings['_product']  = $product;

		Fns::get_template( 'elementor/product-add-to-cart/default', $settings );
	}
}
