<?php
/**
 * Controls shared by the menu widgets.
 *
 * Nav Menu and Mobile Menu are the same WordPress menu with different chrome:
 * one lays it out in a row, the other slides it in from the edge of the screen.
 * The menu picker, the submenu behaviour, the toggle icons and every style
 * section that is about the *menu* rather than the chrome live here, so the two
 * cannot drift apart and a site using both gets the same controls in both.
 *
 * The scope class is `.raw-addons-menu-scope`, which every widget using this
 * trait puts on its wrapper — `menu_sel()` keys every selector on it. The CSS
 * half of the same split is `src/sass/components/_menu-list.scss`, and the
 * rendering half is `Helper\MenuFns` plus `Modules\NavMenuWalker`.
 *
 * **Nothing here conditions on a control the widget must supply**, so a widget
 * can take any subset — the lesson `WooPageStyleTrait` learned the hard way.
 * The content helpers register controls without opening a section, so each
 * widget decides which of its own sections they belong in; the style helpers
 * are whole sections, because those are identical in both.
 *
 * Extracted from the Nav Menu widget when the Mobile Menu needed all of it.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Helper\MenuFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait MenuFieldsTrait {

	/**
	 * Base selector for anything inside a menu widget.
	 *
	 * @param string $part Selector fragment inside the widget.
	 */
	protected function menu_sel( string $part = '' ): string {
		return '{{WRAPPER}} .raw-addons-menu-scope' . ( $part ? ' ' . $part : '' );
	}

	// -------------------------------------------------------------------------
	// Content controls
	//
	// Registered without a section of their own: a Nav Menu wants them under
	// "Menu", a Mobile Menu under "Drawer", and neither should have to accept
	// the other's section label.
	// -------------------------------------------------------------------------

	/**
	 * Which menu, how deep, and what to call it.
	 */
	protected function menu_source_controls() {
		$options = MenuFns::menu_options();
		$link    = '<a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '" target="_blank">'
			. esc_html__( 'Appearance → Menus', 'raw-addons' ) . '</a>';

		// Registered once, with its arguments computed — not as an if/else with
		// an add_control() in each arm. Only one arm would ever run, but
		// `check-controls.py` reads literal `add_control( 'id'` calls and
		// reports the pair as a duplicate id, which is the right call: it
		// cannot know they are exclusive, and the next reader cannot either.
		$this->add_control(
			'menu',
			[
				'label'       => esc_html__( 'Menu', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				// A SELECT with no options is a control that cannot be used and
				// cannot explain itself, so an empty site gets a single
				// placeholder entry and a description saying what to do.
				'options'     => $options ? $options : [ '' => esc_html__( 'No menus yet', 'raw-addons' ) ],
				'default'     => $options ? array_key_first( $options ) : '',
				'description' => $options
					? sprintf(
						/* translators: %s: link to the menus screen. */
						__( 'Menus are built in %s.', 'raw-addons' ),
						$link
					)
					: sprintf(
						/* translators: %s: link to the menus screen. */
						__( 'This site has no menus yet. Create one in %s, then reload this page.', 'raw-addons' ),
						$link
					),
			]
		);

		$this->add_control(
			'depth',
			[
				'label'       => esc_html__( 'Levels To Show', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 5,
				'step'        => 1,
				'default'     => 0,
				'description' => esc_html__( '0 shows every level the menu has.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'aria_label',
			[
				'label'       => esc_html__( 'Accessible Name', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Main', 'raw-addons' ),
				'description' => esc_html__( 'Names this navigation for screen readers — "Main", "Footer", "Legal". A page with two menus needs two different names.', 'raw-addons' ),
			]
		);
	}

	/**
	 * How a submenu opens.
	 */
	protected function menu_submenu_controls() {
		$this->add_control(
			'submenu_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'A parent item keeps its own link. The arrow beside it is a separate button that opens the submenu, so the parent page stays reachable and the submenu works by keyboard and on touch.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'show_arrow',
			[
				'label'        => esc_html__( 'Submenu Arrow', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Turning this off leaves submenus reachable by hover and keyboard focus only — which is not enough on a touch screen. Leave it on unless every parent item is a placeholder.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'arrow_icon',
			[
				'label'       => esc_html__( 'Arrow Icon', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [
					'value'   => 'fas fa-chevron-down',
					'library' => 'fa-solid',
				],
				'description' => esc_html__( 'Leave empty for a plain CSS caret.', 'raw-addons' ),
				'condition'   => [ 'show_arrow' => 'yes' ],
			]
		);
	}

	/**
	 * The toggle's two icons and its optional label.
	 */
	protected function menu_toggle_controls() {
		$this->add_control(
			'toggle_icon',
			[
				'label'   => esc_html__( 'Toggle Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fas fa-bars',
					'library' => 'fa-solid',
				],
			]
		);

		$this->add_control(
			'toggle_icon_active',
			[
				'label'       => esc_html__( 'Icon When Open', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [
					'value'   => 'fas fa-times',
					'library' => 'fa-solid',
				],
				'description' => esc_html__( 'Both icons are always in the markup and swapped in CSS, so opening and closing needs nothing from the server.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'toggle_text',
			[
				'label'       => esc_html__( 'Toggle Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Optional, beside the icon. The button always has an accessible name whether or not this is filled in.', 'raw-addons' ),
			]
		);
	}

	// -------------------------------------------------------------------------
	// Style sections — identical in both widgets, so whole sections
	// -------------------------------------------------------------------------

	protected function style_menu_items_section() {
		$this->start_controls_section(
			'sec_style_items',
			[
				'label' => esc_html__( 'Menu Items', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'item_typo',
				'selector' => $this->menu_sel( '.rnm-list > li > a' ),
			]
		);

		$this->add_responsive_control(
			'item_gap',
			[
				'label'      => esc_html__( 'Space Between Items', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 4 ],
				'selectors'  => [
					$this->menu_sel() => '--rnm-item-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'item_padding',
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
					$this->menu_sel( '.rnm-list > li > a' ) => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_item' );

		$this->start_controls_tab( 'tab_item_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'item_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// The arrow inherits this, so one colour covers the row
					// unless the arrow is given its own below.
					$this->menu_sel( '.rnm-list > li > a' )        => 'color: {{VALUE}};',
					$this->menu_sel( '.rnm-list > li > .rnm-arrow' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'item_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-list > li > a' ) => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_item_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'item_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-list > li > a:hover' )  => 'color: {{VALUE}};',
					$this->menu_sel( '.rnm-list > li > a:focus' )  => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'item_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-list > li > a:hover' ) => 'background-color: {{VALUE}};',
					$this->menu_sel( '.rnm-list > li > a:focus' ) => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_item_active', [ 'label' => esc_html__( 'Current', 'raw-addons' ) ] );

		$this->add_control(
			'item_active_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The item for the page being viewed. WordPress marks it; this only colours it.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'item_color_active',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// WordPress's own classes, not ours — `current-menu-item`
					// is on the page's own item, `current-menu-ancestor` on its
					// parents. Both are what every theme has always used.
					$this->menu_sel( '.rnm-list > li.current-menu-item > a' )     => 'color: {{VALUE}};',
					$this->menu_sel( '.rnm-list > li.current-menu-ancestor > a' ) => 'color: {{VALUE}};',
					$this->menu_sel( '.rnm-list > li.current-menu-parent > a' )   => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'item_bg_active',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-list > li.current-menu-item > a' )     => 'background-color: {{VALUE}};',
					$this->menu_sel( '.rnm-list > li.current-menu-ancestor > a' ) => 'background-color: {{VALUE}};',
					$this->menu_sel( '.rnm-list > li.current-menu-parent > a' )   => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'item_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'separator'  => 'before',
				'selectors'  => [
					$this->menu_sel( '.rnm-list > li > a' ) => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'arrow_size',
			[
				'label'      => esc_html__( 'Arrow Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 6, 'max' => 32 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 12 ],
				'selectors'  => [
					$this->menu_sel() => '--rnm-arrow-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'show_arrow' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_menu_submenu_section() {
		$this->start_controls_section(
			'sec_style_submenu',
			[
				'label' => esc_html__( 'Submenus', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'submenu_typo',
				'selector' => $this->menu_sel( '.rnm-submenu > li > a' ),
			]
		);

		$this->add_control(
			'submenu_bg',
			[
				'label'     => esc_html__( 'Dropdown Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					// Given a default on purpose: a dropdown with no background
					// of its own is transparent, and the page underneath shows
					// straight through it.
					$this->menu_sel() => '--rnm-submenu-bg: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'submenu_item_padding',
			[
				'label'      => esc_html__( 'Item Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'unit'     => 'px',
					'top'      => 8,
					'right'    => 14,
					'bottom'   => 8,
					'left'     => 14,
					'isLinked' => false,
				],
				'selectors'  => [
					$this->menu_sel( '.rnm-submenu > li > a' ) => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_submenu_item' );

		$this->start_controls_tab( 'tab_submenu_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'submenu_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-submenu > li > a' )          => 'color: {{VALUE}};',
					$this->menu_sel( '.rnm-submenu > li > .rnm-arrow' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_submenu_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'submenu_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-submenu > li > a:hover' ) => 'color: {{VALUE}};',
					$this->menu_sel( '.rnm-submenu > li > a:focus' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'submenu_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-submenu > li > a:hover' ) => 'background-color: {{VALUE}};',
					$this->menu_sel( '.rnm-submenu > li > a:focus' ) => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'submenu_border',
				'selector'  => $this->menu_sel( '.rnm-submenu' ),
				'separator' => 'before',
			]
		);

		$this->add_control(
			'submenu_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					$this->menu_sel( '.rnm-submenu' ) => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'submenu_shadow',
				'selector' => $this->menu_sel( '.rnm-submenu' ),
			]
		);

		$this->end_controls_section();
	}

	protected function style_menu_toggle_section() {
		$this->start_controls_section(
			'sec_style_toggle',
			[
				'label' => esc_html__( 'Toggle', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'toggle_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 22 ],
				'selectors'  => [
					$this->menu_sel() => '--rnm-toggle-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'toggle_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$this->menu_sel( '.rnm-toggle' ) => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_toggle' );

		$this->start_controls_tab( 'tab_toggle_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'toggle_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-toggle' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'toggle_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-toggle' ) => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_toggle_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'toggle_color_hover',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-toggle:hover' ) => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'toggle_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$this->menu_sel( '.rnm-toggle:hover' ) => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'toggle_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'separator'  => 'before',
				'selectors'  => [
					$this->menu_sel( '.rnm-toggle' ) => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}
}
