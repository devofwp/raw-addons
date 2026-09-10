<?php
/**
 * WooCommerce Off-Canvas / Side Cart widget.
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
 * Class SideCart
 *
 * The same cart toggle the Mini Cart uses, but the contents slide in from the
 * edge of the screen over a dimming overlay instead of dropping down.
 *
 * Everything about how the cart *contents* stay current is inherited from the
 * cart foundation and is worth reading there before changing anything here:
 * the body is WooCommerce's built-in `widget_shopping_cart_content` fragment,
 * and the toggle's count and subtotal come from WooFns. None of those three can
 * depend on this widget's settings, and none may carry a JS listener.
 * @see RawAddons\Helper\WooFns::cart_fragments()
 */
class SideCart extends ElementorBase {

	use CartToggleTrait;
	use CartPanelTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Side Cart', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-side-cart';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-panel-right';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'cart', 'side cart', 'off canvas', 'offcanvas', 'drawer', 'slide', 'basket', 'shop' ];
	}

	/**
	 * `wc-cart-fragments` keeps the count and the drawer body current;
	 * `wc-add-to-cart` carries the delegated handler for the drawer's remove
	 * links. @see MiniCart::get_script_depends()
	 */
	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-cart-fragments', 'wc-add-to-cart' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->cart_section();
		$this->drawer_section();

		$this->cart_toggle_style_sections();
		$this->style_drawer_section();
		$this->style_header_section();
		$this->cart_panel_style_sections();
		$this->style_overlay_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function cart_section() {
		$this->start_controls_section(
			'sec_cart',
			[
				'label' => esc_html__( 'Toggle', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'toggle_display',
			[
				'label'   => esc_html__( 'Toggle Placement', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'inline',
				'options' => [
					'inline'   => esc_html__( 'In Place', 'raw-addons' ),
					'floating' => esc_html__( 'Floating on Screen Edge', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'float_side',
			[
				'label'     => esc_html__( 'Float Side', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
				],
				'condition' => [ 'toggle_display' => 'floating' ],
			]
		);

		$this->add_responsive_control(
			'float_offset_y',
			[
				'label'      => esc_html__( 'Distance From Top', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'range'      => [
					'%'  => [ 'min' => 0, 'max' => 100 ],
					'px' => [ 'min' => 0, 'max' => 1200 ],
				],
				'default'    => [ 'unit' => '%', 'size' => 45 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-side-cart' => '--rsc-float-y: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'toggle_display' => 'floating' ],
			]
		);

		$this->add_responsive_control(
			'float_offset_x',
			[
				'label'      => esc_html__( 'Distance From Edge', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 200 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 0 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-side-cart' => '--rsc-float-x: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'toggle_display' => 'floating' ],
			]
		);

		$this->add_control(
			'hide_toggle_empty',
			[
				'label'        => esc_html__( 'Hide Toggle When Cart Is Empty', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				// Same reasoning as `hide_count_empty`: a CSS rule, because the
				// ajax that re-renders the count knows nothing about controls.
				// `is-empty` on the count is the only signal available here,
				// which is why this needs :has() — see the note in the SCSS.
				'selectors'    => [
					'{{WRAPPER}} .raw-addons-side-cart' => '--rsc-empty-toggle-display: none;',
				],
				'description'  => esc_html__( 'Needs the item count switched on, since that is what reports an empty cart.', 'raw-addons' ),
				'condition'    => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_control(
			'toggle_heading',
			[
				'label'     => esc_html__( 'Contents', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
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
				'default'   => 'flex-start',
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-side-cart' => '--rct-align: {{VALUE}};',
				],
				'condition' => [ 'toggle_display' => 'inline' ],
			]
		);

		$this->end_controls_section();
	}

	protected function drawer_section() {
		$this->start_controls_section(
			'sec_drawer',
			[
				'label' => esc_html__( 'Drawer', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'drawer_side',
			[
				'label'   => esc_html__( 'Slide In From', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'right',
				'options' => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'drawer_title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Your Cart', 'raw-addons' ),
				'placeholder' => esc_html__( 'Leave empty for no title', 'raw-addons' ),
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'     => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => [
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'div'  => 'div',
					'span' => 'span',
				],
				'condition' => [ 'drawer_title!' => '' ],
			]
		);

		$this->add_control(
			'close_icon',
			[
				'label'   => esc_html__( 'Close Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => 'fas fa-times', 'library' => 'fa-solid' ],
			]
		);

		$this->add_control(
			'show_overlay',
			[
				'label'        => esc_html__( 'Overlay', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'close_on_overlay',
			[
				'label'        => esc_html__( 'Close On Overlay Click', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'show_overlay' => 'yes' ],
			]
		);

		$this->add_control(
			'open_on_add',
			[
				'label'        => esc_html__( 'Open When a Product Is Added', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'lock_scroll',
			[
				'label'        => esc_html__( 'Lock Page Scroll While Open', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_drawer_section() {
		$this->start_controls_section(
			'sec_style_drawer',
			[
				'label' => esc_html__( 'Drawer', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'drawer_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vw', '%' ],
				'range'      => [
					'px' => [ 'min' => 240, 'max' => 800 ],
					'vw' => [ 'min' => 20, 'max' => 100 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 400 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-side-cart' => '--rsc-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'drawer_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [ 'top' => 24, 'right' => 24, 'bottom' => 24, 'left' => 24, 'unit' => 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-side-cart .rsc-drawer' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'drawer_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-side-cart .rsc-drawer' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'drawer_border',
				'selector' => '{{WRAPPER}} .raw-addons-side-cart .rsc-drawer',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'drawer_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-side-cart .rsc-drawer',
			]
		);

		$this->add_control(
			'drawer_speed',
			[
				'label'      => esc_html__( 'Slide Speed (ms)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 0, 'max' => 1500, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 350 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-side-cart' => '--rsc-speed: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_header_section() {
		$this->start_controls_section(
			'sec_style_header',
			[
				'label' => esc_html__( 'Drawer Header', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'drawer_title_typo',
				'selector'  => '{{WRAPPER}} .raw-addons-side-cart .rsc-title',
				'condition' => [ 'drawer_title!' => '' ],
			]
		);

		$this->add_control(
			'drawer_title_color',
			[
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-side-cart .rsc-title' => 'color: {{VALUE}};',
				],
				'condition' => [ 'drawer_title!' => '' ],
			]
		);

		$this->add_responsive_control(
			'close_size',
			[
				'label'      => esc_html__( 'Close Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 18 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-side-cart' => '--rsc-close-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'close_color',
			[
				'label'     => esc_html__( 'Close Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-side-cart .rsc-close'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-side-cart .rsc-close svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'close_color_hover',
			[
				'label'     => esc_html__( 'Close Icon Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-side-cart .rsc-close:hover'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-side-cart .rsc-close:hover svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'header_divider_color',
			[
				'label'     => esc_html__( 'Divider Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-side-cart .rsc-header' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_overlay_section() {
		$this->start_controls_section(
			'sec_style_overlay',
			[
				'label'     => esc_html__( 'Overlay', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_overlay' => 'yes' ],
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(0, 0, 0, 0.5)',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-side-cart .rsc-overlay' => 'background-color: {{VALUE}};',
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

		// Snapshot the control values so the template can hand them to the
		// shared toggle partial without also passing get_template()'s locals.
		$settings['_settings'] = $settings;

		Fns::get_template( 'elementor/side-cart/default', $settings );
	}
}
