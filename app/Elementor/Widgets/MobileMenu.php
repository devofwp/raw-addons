<?php
/**
 * Mobile Menu widget — the site menu in a drawer.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\MenuFieldsTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MobileMenu
 *
 * The same WordPress menu the Nav Menu widget shows, behind a hamburger, in a
 * panel that slides in from the edge of the screen.
 *
 * **Why this is a separate widget rather than a mode of the Nav Menu.** The Nav
 * Menu's toggle opens an inline dropdown *below itself*, inside the header's
 * own flow — which is right for a compact header and wrong for a long menu on a
 * phone. This one covers the screen, locks the page behind it and has a close
 * button and a scrim. They share everything about the menu and nothing about
 * the chrome, which is exactly the split `MenuFieldsTrait` and
 * `_menu-list.scss` describe.
 *
 * Its toggle is always visible, deliberately: a widget called Mobile Menu that
 * needed a second widget to cover desktop would be a worse answer than
 * Elementor's own per-device visibility, which every widget already has.
 *
 * @see MenuFieldsTrait   for the controls this shares with the Nav Menu.
 * @see \RawAddons\Helper\MenuFns::render_menu() for the render.
 */
class MobileMenu extends ElementorBase {

	use MenuFieldsTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Mobile Menu', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-mobile-menu';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-panel-left';
	}

	public function get_keywords() {
		return [ 'menu', 'mobile', 'hamburger', 'drawer', 'off canvas', 'nav', 'navigation', 'header' ];
	}

	protected function register_controls() {
		$this->menu_section();
		$this->drawer_section();
		$this->toggle_section();

		// Everything about the menu itself is the family's.
		$this->style_menu_items_section();
		$this->style_menu_submenu_section();
		$this->style_menu_toggle_section();

		// …and everything about the drawer is this widget's own.
		$this->style_drawer_section();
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

		$this->menu_source_controls();
		$this->menu_submenu_controls();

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
				'label'   => esc_html__( 'Slides In From', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left'  => esc_html__( 'The left', 'raw-addons' ),
					'right' => esc_html__( 'The right', 'raw-addons' ),
					'full'  => esc_html__( 'Nowhere — cover the screen', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'drawer_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 200, 'max' => 720 ],
					'%'  => [ 'min' => 30, 'max' => 100 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 320 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-mobile-menu' => '--rmm-width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'drawer_side!' => 'full' ],
			]
		);

		$this->add_control(
			'drawer_title',
			[
				'label'       => esc_html__( 'Heading', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Optional, at the top of the drawer beside the close button.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'close_icon',
			[
				'label'   => esc_html__( 'Close Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fas fa-times',
					'library' => 'fa-solid',
				],
			]
		);

		$this->add_control(
			'show_overlay',
			[
				'label'        => esc_html__( 'Dim The Page Behind', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'The dimmed area also closes the drawer when clicked, which is the gesture people try first.', 'raw-addons' ),
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'scroll_lock',
			[
				'label'        => esc_html__( 'Stop The Page Scrolling', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->end_controls_section();
	}

	protected function toggle_section() {
		$this->start_controls_section(
			'sec_toggle',
			[
				'label' => esc_html__( 'Toggle', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'toggle_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The toggle is always shown. To hide this widget on wide screens, use Advanced → Responsive, which every Elementor widget already has.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->menu_toggle_controls();

		$this->add_responsive_control(
			'toggle_align',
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
				'selectors' => [
					'{{WRAPPER}} .raw-addons-mobile-menu' => '--rmm-toggle-align: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls — only the drawer; the menu's own are the family's
	// -------------------------------------------------------------------------

	protected function style_drawer_section() {
		$this->start_controls_section(
			'sec_style_drawer',
			[
				'label' => esc_html__( 'Drawer', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'drawer_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					// Given a default on purpose: the drawer sits over the page,
					// and a transparent one shows the page straight through it.
					'{{WRAPPER}} .raw-addons-mobile-menu' => '--rmm-bg: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'drawer_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'unit'     => 'px',
					'top'      => 20,
					'right'    => 20,
					'bottom'   => 20,
					'left'     => 20,
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-mobile-menu .rmm-drawer' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'drawer_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-mobile-menu .rmm-drawer',
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label'     => esc_html__( 'Dimming Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(0, 0, 0, 0.5)',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-mobile-menu' => '--rmm-overlay-bg: {{VALUE}};',
				],
				'condition' => [ 'show_overlay' => 'yes' ],
			]
		);

		$this->add_control(
			'drawer_speed',
			[
				'label'      => esc_html__( 'Slide Speed', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 0, 'max' => 1200, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 320 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-mobile-menu' => '--rmm-speed: {{SIZE}}ms;',
				],
			]
		);

		$this->add_control(
			'drawer_head_heading',
			[
				'label'     => esc_html__( 'Heading And Close', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'drawer_title_typo',
				'selector' => '{{WRAPPER}} .raw-addons-mobile-menu .rmm-title',
			]
		);

		$this->add_control(
			'drawer_title_color',
			[
				'label'     => esc_html__( 'Heading Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-mobile-menu .rmm-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'close_size',
			[
				'label'      => esc_html__( 'Close Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 48 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 20 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-mobile-menu' => '--rmm-close-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'close_color',
			[
				'label'     => esc_html__( 'Close Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-mobile-menu .rmm-close' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'close_color_hover',
			[
				'label'     => esc_html__( 'Close Icon Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-mobile-menu .rmm-close:hover' => 'color: {{VALUE}};',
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
		$settings['_uid'] = 'rmm-' . $this->get_id();

		Fns::get_template( 'elementor/mobile-menu/default', $settings );
	}
}
