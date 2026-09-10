<?php
/**
 * WooCommerce My Account widget.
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
 * Class MyAccount
 *
 * Renders WooCommerce's own `[woocommerce_my_account]` shortcode inside a
 * wrapper the widget can lay out and style — the last of the three page
 * stylers.
 *
 * **This one has two completely different states**, which is what separates it
 * from the cart and the checkout: logged out it is a login (and optionally
 * register) form, logged in it is a navigation menu beside a content pane whose
 * contents depend on the endpoint in the URL. The layout controls only apply to
 * the second, and the template drops them for the first rather than laying out
 * a grid with a login form alone in it.
 *
 * Like the other two, everything it changes about WooCommerce's output is a
 * hook held only for the length of the render. @see HookScope
 */
class MyAccount extends ElementorBase {

	use WooPageStyleTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'My Account', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-my-account';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-circle-user';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'account', 'my account', 'login', 'register', 'dashboard', 'orders', 'styler' ];
	}

	/**
	 * `woocommerce` powers the "show password" toggles and the country/state
	 * selects on the edit-address form; `wc-password-strength-meter` is what
	 * the registration and edit-account forms use. WooCommerce enqueues both
	 * only when `is_account_page()`, which is settled during
	 * `wp_enqueue_scripts` — true on the real account page, false in a template
	 * part or on a staging page, which is why they are declared here.
	 */
	public function get_script_depends() {
		return WooFns::is_active() ? [ 'woocommerce', 'wc-country-select', 'wc-address-i18n' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general', 'woocommerce-layout' ] : [];
	}

	protected function register_controls() {
		$this->layout_section();
		$this->account_section();
		$this->editor_section();

		$this->style_navigation_section();
		$this->style_content_section();
		// Form fields, buttons and notices — shared with the cart and checkout
		// widgets. @see WooPageStyleTrait
		$this->woo_page_style_sections();
		$this->style_tables_section();
		$this->style_login_section();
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
					'columns' => esc_html__( 'Sidebar — menu beside the content', 'raw-addons' ),
					'tabs'    => esc_html__( 'Tabs — menu as a row above the content', 'raw-addons' ),
					'stacked' => esc_html__( 'Stacked — menu as a list above the content', 'raw-addons' ),
				],
				'description' => esc_html__( 'Sidebar is what WooCommerce does. All three collapse to one column on mobile. None of them apply to the logged-out login form.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'nav_position',
			[
				'label'     => esc_html__( 'Menu Side', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'left',
				'options'   => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
				],
				'condition' => [ 'layout' => 'columns' ],
			]
		);

		$this->woo_page_layout_controls(
			esc_html__( 'Sticky Menu', 'raw-addons' ),
			esc_html__( 'Keeps the account menu in view while a long orders table scrolls.', 'raw-addons' )
		);

		$this->add_responsive_control(
			'tabs_align',
			[
				'label'     => esc_html__( 'Tabs Alignment', 'raw-addons' ),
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
					'stretch'    => [
						'title' => esc_html__( 'Justified', 'raw-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'default'              => 'flex-start',
				// One choice has to set two things — where the row sits, and
				// whether a tab may grow to fill it. `justify-content: stretch`
				// does nothing to flex items, so "Justified" needs `flex-grow`
				// on the items as well. Same trick as the Add to Cart widget's
				// alignment control.
				'selectors_dictionary' => [
					'flex-start' => '--rma-tabs-align: flex-start; --rma-tab-grow: 0;',
					'center'     => '--rma-tabs-align: center; --rma-tab-grow: 0;',
					'flex-end'   => '--rma-tabs-align: flex-end; --rma-tab-grow: 0;',
					'stretch'    => '--rma-tabs-align: flex-start; --rma-tab-grow: 1;',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-my-account' => '{{VALUE}}',
				],
				'condition'            => [ 'layout' => 'tabs' ],
			]
		);

		$this->end_controls_section();
	}

	protected function account_section() {
		$this->start_controls_section(
			'sec_account',
			[
				'label' => esc_html__( 'Account', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_nav',
			[
				'label'        => esc_html__( 'Account Menu', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Turn off if the menu is provided elsewhere on the page. With no menu there is no way to reach the other account pages from here.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'hide_endpoints',
			[
				'label'       => esc_html__( 'Hide Menu Items', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => self::endpoint_options(),
				'default'     => [],
				'label_block' => true,
				'description' => esc_html__( 'Hiding an item only takes it out of the menu — the page itself is still reachable by URL.', 'raw-addons' ),
				'condition'   => [ 'show_nav' => 'yes' ],
			]
		);

		$this->add_control(
			'show_notices',
			[
				'label'        => esc_html__( 'Notices', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( '"Address changed successfully", login errors, and the log-out confirmation. Turning this off hides the reason a failed login was rejected.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_register',
			[
				'label'        => esc_html__( 'Register Form', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'The second column of the logged-out screen. Registration must also be enabled in WooCommerce settings.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function editor_section() {
		$this->start_controls_section(
			'sec_editor',
			[
				'label' => esc_html__( 'Editor Preview', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'editor_preview',
			[
				'label'       => esc_html__( 'Show While Editing', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'auto',
				'options'     => [
					'auto'  => esc_html__( 'Whatever my login state gives', 'raw-addons' ),
					'login' => esc_html__( 'The logged-out login form', 'raw-addons' ),
				],
				'description' => esc_html__( 'Changes only what you see in this editor — a visitor always gets the screen that matches their own login state. You are signed in while editing, so this is the only way to style the login form without logging out.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	/**
	 * The account menu, as Elementor SELECT2 options.
	 *
	 * Read from WooCommerce rather than hardcoded, because the list is not
	 * fixed: an endpoint with its slug blanked in settings is dropped, the
	 * Addresses item is singular or plural depending on whether shipping is on,
	 * and Payment Methods disappears when no gateway supports tokenisation.
	 *
	 * @return array<string,string>
	 */
	private static function endpoint_options(): array {
		if ( ! WooFns::is_active() || ! function_exists( 'wc_get_account_menu_items' ) ) {
			return [];
		}

		return wc_get_account_menu_items();
	}

	// -------------------------------------------------------------------------
	// Style controls
	//
	// Every selector targets markup WooCommerce owns, so they are written
	// against WooCommerce's classes. `{{WRAPPER}}` plus the family scope class
	// is enough to out-specify Woo's own rules.
	// -------------------------------------------------------------------------

	protected function style_navigation_section() {
		$this->start_controls_section(
			'sec_style_nav',
			[
				'label'     => esc_html__( 'Account Menu', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_nav' => 'yes' ],
			]
		);

		$this->add_control(
			'nav_bg',
			[
				'label'     => esc_html__( 'Menu Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'nav_padding',
			[
				'label'      => esc_html__( 'Menu Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'nav_border',
				'selector' => '{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation',
			]
		);

		$this->add_control(
			'nav_radius',
			[
				'label'      => esc_html__( 'Menu Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'nav_item_gap',
			[
				'label'      => esc_html__( 'Space Between Items', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 48 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 2 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account' => '--rma-nav-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'nav_typo',
				'selector' => '{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation-link a',
			]
		);

		$this->add_responsive_control(
			'nav_link_padding',
			[
				'label'      => esc_html__( 'Item Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'unit'     => 'px',
					'top'      => 10,
					'right'    => 14,
					'bottom'   => 10,
					'left'     => 14,
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation-link a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'nav_link_radius',
			[
				'label'      => esc_html__( 'Item Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation-link a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_nav_item' );

		$this->start_controls_tab(
			'tab_nav_normal',
			[ 'label' => esc_html__( 'Normal', 'raw-addons' ) ]
		);

		$this->add_control(
			'nav_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation-link a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'nav_item_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation-link a' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_nav_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'nav_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation-link a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'nav_item_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation-link a:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_nav_active',
			[ 'label' => esc_html__( 'Active', 'raw-addons' ) ]
		);

		$this->add_control(
			'nav_color_active',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// `.is-active` sits on the <li>, not on the <a> — see
					// wc_get_account_menu_item_classes().
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation-link.is-active a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'nav_item_bg_active',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-navigation-link.is-active a' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'nav_divider_color',
			[
				'label'     => esc_html__( 'Divider Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account' => '--rma-nav-divider: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_content_section() {
		$this->start_controls_section(
			'sec_style_content',
			[
				'label' => esc_html__( 'Content Panel', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'content_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'content_border',
				'selector' => '{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content',
			]
		);

		$this->add_control(
			'content_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'content_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'content_typo',
				'label'     => esc_html__( 'Text Typography', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'content_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'content_link_color',
			[
				'label'     => esc_html__( 'Link Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content a:not(.button)' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_tables_section() {
		$this->start_controls_section(
			'sec_style_tables',
			[
				'label' => esc_html__( 'Orders & Downloads Tables', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'table_typo',
				'selector' => '{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content table.shop_table td',
			]
		);

		$this->add_control(
			'table_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content table.shop_table td' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'table_head_typo',
				'label'    => esc_html__( 'Header Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content table.shop_table thead th',
			]
		);

		$this->add_control(
			'table_head_color',
			[
				'label'     => esc_html__( 'Header Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content table.shop_table thead th' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'table_head_bg',
			[
				'label'     => esc_html__( 'Header Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content table.shop_table thead th' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'table_cell_padding',
			[
				'label'      => esc_html__( 'Cell Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content table.shop_table td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-MyAccount-content table.shop_table th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'table_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account' => '--rma-table-border: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_login_section() {
		$this->start_controls_section(
			'sec_style_login',
			[
				'label' => esc_html__( 'Login & Register', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'login_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The logged-out screen. Use Editor Preview on the Content tab to see it while you are signed in.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_responsive_control(
			'login_gap',
			[
				'label'      => esc_html__( 'Gap Between Columns', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 32 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account' => '--rma-login-gap: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'show_register' => 'yes' ],
			]
		);

		$this->add_control(
			'login_box_bg',
			[
				'label'     => esc_html__( 'Box Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-form-login'    => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-form-register' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'login_box_padding',
			[
				'label'      => esc_html__( 'Box Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-form-login'    => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-form-register' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'login_box_radius',
			[
				'label'      => esc_html__( 'Box Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-form-login'    => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-form-register' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'login_title_typo',
				'label'     => esc_html__( 'Heading Typography', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-my-account.account-is-login h2',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'login_title_color',
			[
				'label'     => esc_html__( 'Heading Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account.account-is-login h2' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'lost_password_color',
			[
				'label'     => esc_html__( '"Lost your password?" Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-my-account .woocommerce-LostPassword a' => 'color: {{VALUE}};',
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

		$scope = new HookScope();
		$this->scope_hooks( $scope, $settings );
		$settings['_account_html'] = $this->account_html( $settings );
		$scope->restore();

		if ( '' === trim( $settings['_account_html'] ) ) {
			WooFns::no_cart_notice();
			return;
		}

		// Which of the two screens came back. Keyed on the *content pane*, not
		// on the navigation: `my-account.php` always renders the pane, whereas
		// the navigation is exactly what the Account Menu switch removes — so
		// keying on the nav would report every menu-less account page as a
		// login form.
		$settings['_is_login'] = false === strpos( $settings['_account_html'], 'woocommerce-MyAccount-content' );

		Fns::get_template( 'elementor/my-account/default', $settings );
	}

	/**
	 * The account markup — normally the shortcode, sometimes just the login form.
	 *
	 * The Editor Preview control exists because the person designing this page
	 * is signed in to wp-admin, so the shortcode can only ever hand them the
	 * logged-in screen; the login form would be unstyleable without logging
	 * out. There is no filter inside `WC_Shortcode_My_Account::output()` to
	 * flip that decision, so the forced case renders WooCommerce's own template
	 * directly instead. It is gated on edit/preview mode, so a visitor always
	 * gets the screen their real login state calls for.
	 *
	 * @param array $s Widget settings.
	 */
	private function account_html( array $s ): string {
		$force_login = 'login' === ( $s['editor_preview'] ?? 'auto' )
			&& $this->is_editor()
			&& WooFns::has_cart();

		if ( ! $force_login ) {
			return WooFns::page_shortcode_html( 'woocommerce_my_account' );
		}

		ob_start();
		wc_get_template( 'myaccount/form-login.php' );

		return (string) ob_get_clean();
	}

	/**
	 * Whether Elementor is rendering this into the editor canvas.
	 */
	private function is_editor(): bool {
		return \Elementor\Plugin::$instance->editor->is_edit_mode()
			|| \Elementor\Plugin::$instance->preview->is_preview_mode();
	}

	/**
	 * Bends WooCommerce's account page to the widget's settings, reversibly.
	 *
	 * @param HookScope $scope Scope to record the changes in.
	 * @param array     $s     Widget settings.
	 */
	private function scope_hooks( HookScope $scope, array $s ): void {
		if ( 'yes' !== ( $s['show_notices'] ?? 'yes' ) ) {
			// Two hooks again, and for the same reason as the checkout: one
			// inside the logged-in content pane, one on the logged-out form.
			$scope->unhook( 'woocommerce_account_content', 'woocommerce_output_all_notices' );
			$scope->unhook( 'woocommerce_before_customer_login_form', 'woocommerce_output_all_notices' );
		}

		if ( 'yes' !== ( $s['show_nav'] ?? 'yes' ) ) {
			$scope->unhook( 'woocommerce_account_navigation', 'woocommerce_account_navigation' );
		}

		if ( 'yes' !== ( $s['show_register'] ?? 'yes' ) ) {
			// form-login.php reads the option directly in two places — the
			// wrapper's column classes and the register column itself — so the
			// option is the only lever that gets both.
			$scope->option( 'woocommerce_enable_myaccount_registration', 'no' );
		}

		$hidden = array_filter( (array) ( $s['hide_endpoints'] ?? [] ) );

		if ( $hidden ) {
			$scope->filter(
				'woocommerce_account_menu_items',
				static function ( $items ) use ( $hidden ) {
					foreach ( $hidden as $endpoint ) {
						unset( $items[ $endpoint ] );
					}

					return $items;
				}
			);
		}
	}
}
