<?php
/**
 * WooCommerce Wishlist widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\ProductCardTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\ProductListFns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Wishlist
 *
 * The wishlist page — every product the visitor has saved, as product cards.
 *
 * Deliberately built on the shared card rather than a bespoke table: the saved
 * products then look exactly like they do in the grid they were saved from, and
 * the card's own wishlist button becomes the remove control with no extra
 * markup. Items are added from that same button elsewhere on the site.
 * @see ProductCardTrait
 */
class Wishlist extends ElementorBase {

	use ProductCardTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Wishlist', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-wishlist';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-heart';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'wishlist', 'favourites', 'favorites', 'saved', 'product', 'shop' ];
	}

	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-add-to-cart' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->layout_section();
		$this->product_elements_section();

		// The card's wishlist button is what removes an item here, so it is
		// always on. Defaulting the switcher to `yes` (and hiding it) is what
		// keeps its icon/text/position controls — which are conditioned on it —
		// visible in the panel and present in the rendered settings.
		$this->update_control(
			'show_wishlist',
			[
				'type'    => Controls_Manager::HIDDEN,
				'default' => 'yes',
			]
		);

		$this->product_card_style_sections();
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
				'label'   => esc_html__( 'Card Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1' => esc_html__( 'Style 1 — Classic Card', 'raw-addons' ),
					'layout-2' => esc_html__( 'Style 2 — Hover Actions', 'raw-addons' ),
					'layout-3' => esc_html__( 'Style 3 — Minimal Centered', 'raw-addons' ),
					'layout-4' => esc_html__( 'Style 4 — Horizontal List', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'          => esc_html__( 'Columns', 'raw-addons' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '4',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				],
				'selectors'      => [
					'{{WRAPPER}} .raw-addons-wishlist' => '--rpg-columns: {{VALUE}};',
				],
				'condition'      => [ 'layout!' => 'layout-4' ],
			]
		);

		$this->add_responsive_control(
			'column_gap',
			[
				'label'      => esc_html__( 'Column Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-wishlist' => '--rpg-col-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'row_gap',
			[
				'label'      => esc_html__( 'Row Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-wishlist' => '--rpg-row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'equal_height',
			[
				'label'        => esc_html__( 'Equal Card Height', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'layout!' => 'layout-4' ],
			]
		);

		$this->add_control(
			'limit',
			[
				'label'   => esc_html__( 'Maximum Items', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 100,
				'default' => 24,
			]
		);

		$this->add_control(
			'show_heading',
			[
				'label'        => esc_html__( 'Show Item Count', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'show_clear',
			[
				'label'        => esc_html__( 'Clear All Button', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'clear_text',
			[
				'label'     => esc_html__( 'Clear Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Clear wishlist', 'raw-addons' ),
				'condition' => [ 'show_clear' => 'yes' ],
			]
		);

		$this->add_control(
			'empty_text',
			[
				'label'     => esc_html__( 'Empty Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXTAREA,
				'rows'      => 2,
				'default'   => esc_html__( 'Your wishlist is empty.', 'raw-addons' ),
				'separator' => 'before',
			]
		);

		$this->add_control(
			'empty_link_text',
			[
				'label'       => esc_html__( 'Empty Button Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Browse the shop', 'raw-addons' ),
				'placeholder' => esc_html__( 'Leave empty for no button', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_empty_section() {
		$this->start_controls_section(
			'sec_style_empty',
			[
				'label' => esc_html__( 'Heading & Empty State', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'heading_typo',
				'label'     => esc_html__( 'Item Count Typography', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-wishlist .rpl-count',
				'condition' => [ 'show_heading' => 'yes' ],
			]
		);

		$this->add_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Item Count Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-wishlist .rpl-count' => 'color: {{VALUE}};',
				],
				'condition' => [ 'show_heading' => 'yes' ],
			]
		);

		$this->add_control(
			'clear_color',
			[
				'label'     => esc_html__( 'Clear Button Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-wishlist .rpl-clear' => 'color: {{VALUE}};',
				],
				'condition' => [ 'show_clear' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'empty_typo',
				'label'    => esc_html__( 'Empty Text Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-wishlist .rpl-empty-text',
			]
		);

		$this->add_control(
			'empty_color',
			[
				'label'     => esc_html__( 'Empty Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-wishlist .rpl-empty-text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'empty_btn_color',
			[
				'label'     => esc_html__( 'Empty Button Text', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-wishlist .rpl-empty-link' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'empty_btn_bg',
			[
				'label'     => esc_html__( 'Empty Button Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-wishlist .rpl-empty-link' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'empty_btn_border',
				'selector' => '{{WRAPPER}} .raw-addons-wishlist .rpl-empty-link',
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

		// The card's own wishlist button is what removes an item here, so it is
		// forced on regardless of the card controls — a wishlist you cannot
		// remove things from is not a wishlist.
		$settings['show_wishlist'] = 'yes';

		// get_settings_for_display() drops controls whose condition failed, so
		// a widget saved with the switcher off would still lose its icons.
		// Fall back to the unfiltered values for the button's own controls.
		foreach ( [ 'wishlist_icon', 'wishlist_icon_active', 'wishlist_text', 'wishlist_position' ] as $key ) {
			if ( ! isset( $settings[ $key ] ) ) {
				$settings[ $key ] = $this->get_parsed_dynamic_settings( $key );
			}
		}

		$settings['_settings'] = $settings;
		$settings['_query']    = ProductListFns::query( ProductListFns::WISHLIST, $settings );

		Fns::get_template( 'elementor/wishlist/default', $settings );
	}
}
