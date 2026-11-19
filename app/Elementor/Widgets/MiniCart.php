<?php
/**
 * WooCommerce Mini Cart widget.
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
use RawAddons\Elementor\FieldsTraits\CartPanelTrait;
use RawAddons\Elementor\FieldsTraits\CartToggleTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MiniCart
 *
 * A cart toggle — icon, item count, subtotal — with WooCommerce's own mini
 * cart in a dropdown panel underneath.
 *
 * The count, the subtotal and the panel body are all kept up to date by
 * WooCommerce's cart-fragment ajax rather than by any code here, so adding a
 * product anywhere on the page updates this widget without a reload. That is
 * why those three pieces carry fixed class names and no widget settings:
 * the ajax request that rebuilds them renders no page. @see WooFns::cart_fragments()
 */
class MiniCart extends ElementorBase {

	use CartToggleTrait;
	use CartPanelTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Mini Cart', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-mini-cart';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-shopping-cart';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'cart', 'mini cart', 'side cart', 'basket', 'checkout', 'shop' ];
	}

	/**
	 * `wc-cart-fragments` is what keeps the count and the panel current.
	 * `wc-add-to-cart` carries the delegated handler for the panel's remove
	 * links — without it the × next to each item is an ordinary page load.
	 */
	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-cart-fragments', 'wc-add-to-cart' ] : [];
	}

	/**
	 * The panel body is WooCommerce's own mini cart template, styled by its
	 * own stylesheet.
	 */
	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->cart_section();
		$this->dropdown_section();

		$this->cart_toggle_style_sections();
		$this->style_panel_section();
		$this->cart_panel_style_sections( [ 'click_action' => 'dropdown' ] );
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function cart_section() {
		$this->start_controls_section(
			'sec_cart',
			[
				'label' => esc_html__( 'Cart', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		// Icon, count, label and subtotal — shared with every other cart widget.
		$this->cart_toggle_controls();

		$this->add_responsive_control(
			'align',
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
				'default'              => 'flex-start',
				'separator'            => 'before',
				// The wrapper is shrink-wrapped so the dropdown anchors to the
				// toggle; margins place it within the column.
				'selectors_dictionary' => [
					'flex-start' => 'flex-start; margin-inline: 0 auto',
					'center'     => 'center; margin-inline: auto',
					'flex-end'   => 'flex-end; margin-inline: auto 0',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-mini-cart' => '--rct-align: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function dropdown_section() {
		$this->start_controls_section(
			'sec_dropdown',
			[
				'label' => esc_html__( 'Dropdown', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'click_action',
			[
				'label'       => esc_html__( 'On Click', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'dropdown',
				'options'     => [
					'dropdown' => esc_html__( 'Open the Dropdown', 'raw-addons' ),
					'cart'     => esc_html__( 'Go to Cart Page', 'raw-addons' ),
					'checkout' => esc_html__( 'Go to Checkout', 'raw-addons' ),
				],
				'description' => esc_html__( 'The toggle is always a real link to the cart, so it still works with JavaScript disabled.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'open_on',
			[
				'label'       => esc_html__( 'Also Open On', 'raw-addons' ),
				'description' => esc_html__( 'Hover also opens the panel when the pointer enters and closes it on leave.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => [
					''      => esc_html__( 'Click Only', 'raw-addons' ),
					'hover' => esc_html__( 'Hover', 'raw-addons' ),
				],
				'condition'   => [ 'click_action' => 'dropdown' ],
			]
		);

		$this->add_control(
			'open_on_add',
			[
				'label'        => esc_html__( 'Open When a Product Is Added', 'raw-addons' ),
				'description'  => esc_html__( 'Opens the panel after a product is added with WooCommerce’s AJAX button.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => [ 'click_action' => 'dropdown' ],
			]
		);

		$this->add_control(
			'panel_position',
			[
				'label'     => esc_html__( 'Panel Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => [
					'left'   => esc_html__( 'Align Left', 'raw-addons' ),
					'center' => esc_html__( 'Centered', 'raw-addons' ),
					'right'  => esc_html__( 'Align Right', 'raw-addons' ),
				],
				'condition' => [ 'click_action' => 'dropdown' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_panel_section() {
		$this->start_controls_section(
			'sec_style_panel',
			[
				'label'     => esc_html__( 'Dropdown Panel', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'click_action' => 'dropdown' ],
			]
		);

		$this->add_responsive_control(
			'panel_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vw' ],
				'range'      => [ 'px' => [ 'min' => 200, 'max' => 600 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 340 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-mini-cart' => '--rmc-panel-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'panel_offset',
			[
				'label'      => esc_html__( 'Distance From Toggle', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 12 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-mini-cart' => '--rmc-panel-offset: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'panel_max_height',
			[
				'label'       => esc_html__( 'Max Height', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', 'vh' ],
				'range'       => [ 'px' => [ 'min' => 120, 'max' => 900 ] ],
				'default'     => [ 'unit' => 'vh', 'size' => 70 ],
				'description' => esc_html__( 'The item list scrolls past this height.', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-mini-cart' => '--rct-list-max-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'panel_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [ 'top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20, 'unit' => 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-mini-cart .rmc-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'panel_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-mini-cart .rmc-panel' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'panel_border',
				'selector' => '{{WRAPPER}} .raw-addons-mini-cart .rmc-panel',
			]
		);

		$this->add_responsive_control(
			'panel_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-mini-cart .rmc-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'panel_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-mini-cart .rmc-panel',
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

		// Snapshot the control values so the template can hand them to the
		// shared toggle partial without also passing get_template()'s locals.
		$settings['_settings'] = $settings;

		Fns::get_template( 'elementor/mini-cart/default', $settings );
	}
}
