<?php
/**
 * WordPress Nav Menu widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\MenuFieldsTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\MenuFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class NavMenu
 *
 * A WordPress menu — the one built in Appearance → Menus — laid out
 * horizontally or vertically, with dropdown submenus and a toggle for narrow
 * screens.
 *
 * **It renders `wp_nav_menu()`, it does not reimplement a menu.** The pro
 * plugin's Mega Menu builds its items from a repeater, which is a different
 * widget for a different job; this one shows the site's real menu, so every
 * menu-item plugin, every multilingual switcher and WordPress's own
 * `current-menu-item` classes keep working inside it.
 *
 * @see MenuFns::render_menu()  for the call and the one filter it scopes.
 * @see \RawAddons\Modules\NavMenuWalker for the disclosure button, and why it
 *      is a button rather than a hijacked link.
 */
class NavMenu extends ElementorBase {

	use MenuFieldsTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Nav Menu', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-nav-menu';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-menu';
	}

	public function get_keywords() {
		return [ 'menu', 'nav', 'navigation', 'header', 'dropdown', 'hamburger' ];
	}

	protected function register_controls() {
		$this->menu_section();
		$this->submenu_section();
		$this->responsive_section();

		// Every one of these is the family's, shared with the Mobile Menu.
		$this->style_menu_items_section();
		$this->style_menu_submenu_section();
		$this->style_menu_toggle_section();

		// The one thing only this widget has: the panel the toggle opens.
		$this->style_panel_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function menu_section() {
		$this->start_controls_section(
			'sec_menu',
			[
				'label' => esc_html__( 'Menu', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		// The menu picker, depth and accessible name are the family's.
		$this->menu_source_controls();

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Layout', 'raw-addons' ),
				'description' => esc_html__( 'Horizontal puts menu items in a row; vertical stacks them.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'horizontal',
				'options'     => [
					'horizontal' => esc_html__( 'Horizontal', 'raw-addons' ),
					'vertical'   => esc_html__( 'Vertical', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'overflow_more',
			[
				'label'        => esc_html__( 'Fit Items On One Line', 'raw-addons' ),
				'description'  => esc_html__( 'Items that do not fit move into a "More" dropdown, and come back when there is room. If the menu\'s last item is a parent linked to "#", its submenu is used instead.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'layout' => 'horizontal' ],
			]
		);

		$this->add_control(
			'overflow_label',
			[
				'label'     => esc_html__( '"More" Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'More', 'raw-addons' ),
				'condition' => [
					'layout'        => 'horizontal',
					'overflow_more' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'                => esc_html__( 'Alignment', 'raw-addons' ),
				'description'          => esc_html__( 'Stretch makes every top-level item grow to fill the row.', 'raw-addons' ),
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
						'title' => esc_html__( 'Stretch', 'raw-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'default'              => 'flex-start',
				// One control, two things to say: where the row sits, and
				// whether each item may grow to fill it. Same shape the add to
				// cart widget's alignment uses.
				'selectors_dictionary' => [
					'flex-start' => '--rnm-align: flex-start; --rnm-item-grow: 0;',
					'center'     => '--rnm-align: center; --rnm-item-grow: 0;',
					'flex-end'   => '--rnm-align: flex-end; --rnm-item-grow: 0;',
					'stretch'    => '--rnm-align: stretch; --rnm-item-grow: 1;',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-nav-menu' => '{{VALUE}}',
				],
			]
		);



		$this->end_controls_section();
	}

	protected function submenu_section() {
		$this->start_controls_section(
			'sec_submenu',
			[
				'label' => esc_html__( 'Submenus', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->menu_submenu_controls();

		// Stays with this widget rather than the trait: a drawer's submenus are
		// always an accordion opened by the arrow, so "open on hover" is a
		// choice only the dropdown layout can offer.
		$this->add_control(
			'submenu_open',
			[
				'label'       => esc_html__( 'Open On', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'hover',
				'options'     => [
					'hover' => esc_html__( 'Hover or the arrow', 'raw-addons' ),
					'click' => esc_html__( 'The arrow only', 'raw-addons' ),
				],
				'description' => esc_html__( 'Hover never applies on a touch screen, whichever is chosen — the arrow is what makes submenus work there.', 'raw-addons' ),
			]
		);

		$this->add_responsive_control(
			'submenu_width',
			[
				'label'      => esc_html__( 'Dropdown Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 120, 'max' => 480 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 220 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-nav-menu' => '--rnm-submenu-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function responsive_section() {
		$this->start_controls_section(
			'sec_responsive',
			[
				'label' => esc_html__( 'Toggle', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'collapse_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Set this per device. Elementor writes the breakpoints from this site\'s own settings, so it follows whatever you have configured under Site Settings → Layout.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_responsive_control(
			'collapse',
			[
				'label'                => esc_html__( 'Collapse Into A Toggle', 'raw-addons' ),
				'description'          => esc_html__( 'Hides the menu behind a toggle button on the chosen device.', 'raw-addons' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'no',
				'tablet_default'       => 'yes',
				'mobile_default'       => 'yes',
				'options'              => [
					'no'  => esc_html__( 'No — show the menu', 'raw-addons' ),
					'yes' => esc_html__( 'Yes — show a toggle', 'raw-addons' ),
				],
				// Two properties, one choice: whether the list is in the flow
				// and whether the toggle exists. Responsive, so Elementor
				// generates the media queries from the site's own breakpoints
				// rather than this stylesheet guessing at them.
				'selectors_dictionary' => [
					'no'  => '--rnm-list-display: flex; --rnm-toggle-display: none;',
					'yes' => '--rnm-list-display: none; --rnm-toggle-display: inline-flex;',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-nav-menu' => '{{VALUE}}',
				],
			]
		);

		$this->menu_toggle_controls();

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------




	/**
	 * The inline panel the toggle opens — this widget's own chrome, so not in
	 * the trait. The Mobile Menu's drawer is the same idea with different
	 * properties.
	 */
	protected function style_panel_section() {
		$this->start_controls_section(
			'sec_style_panel',
			[
				'label' => esc_html__( 'Open Menu', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'panel_bg',
			[
				'label'       => esc_html__( 'Open Menu Background', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => '#ffffff',
				'description' => esc_html__( 'The panel the toggle opens. It sits over the page, so it needs a background of its own.', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-nav-menu' => '--rnm-panel-bg: {{VALUE}};',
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

		// Elementor's own element id: stable across renders and unique per
		// widget on the page. uniqid() would churn the markup and every ARIA
		// reference built from it on every render.
		$settings['_uid'] = 'rnm-' . $this->get_id();

		Fns::get_template( 'elementor/nav-menu/default', $settings );
	}
}
