<?php
/**
 * WooCommerce Product Compare widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;
use RawAddons\Helper\ProductListFns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductCompare
 *
 * The compare table — one column per product the visitor added, one row per
 * attribute being compared.
 *
 * Unlike the Wishlist, this cannot reuse the product card: the whole point is
 * reading the same field across several products on one line, which is a table,
 * not a set of cards. It does share everything else — the store, the endpoint,
 * the toggle button and its script all come from the saved-list foundation.
 * @see ProductListFns
 */
class ProductCompare extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Compare', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-compare';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-columns-3';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'compare', 'comparison', 'table', 'product', 'shop' ];
	}

	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-add-to-cart' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->rows_section();
		$this->labels_section();

		$this->style_table_section();
		$this->style_buttons_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	/**
	 * The rows the table can show, in render order.
	 *
	 * Keyed by the control id that switches each on, so the template can walk
	 * this same list rather than restating the order in markup.
	 *
	 * @return array<string,string>
	 */
	public static function rows(): array {
		return [
			'show_image'       => esc_html__( 'Image', 'raw-addons' ),
			'show_title'       => esc_html__( 'Title', 'raw-addons' ),
			'show_price'       => esc_html__( 'Price', 'raw-addons' ),
			'show_rating'      => esc_html__( 'Rating', 'raw-addons' ),
			'show_description' => esc_html__( 'Description', 'raw-addons' ),
			'show_stock'       => esc_html__( 'Availability', 'raw-addons' ),
			'show_sku'         => esc_html__( 'SKU', 'raw-addons' ),
			'show_categories'  => esc_html__( 'Categories', 'raw-addons' ),
			'show_attributes'  => esc_html__( 'Attributes', 'raw-addons' ),
			'show_cart'        => esc_html__( 'Add to Cart', 'raw-addons' ),
		];
	}

	protected function rows_section() {
		$this->start_controls_section(
			'sec_rows',
			[
				'label' => esc_html__( 'Rows', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		// Written out one by one rather than looped over self::rows(), even
		// though that would be shorter: check-controls.py reads literal
		// `add_control( 'id'` calls, and controls conjured in a loop are
		// invisible to it — which would quietly cost the only static check that
		// catches conditions pointing at controls that do not exist.

		$this->add_control(
			'show_image',
			[
				'label'        => esc_html__( 'Image', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_title',
			[
				'label'        => esc_html__( 'Title', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_price',
			[
				'label'        => esc_html__( 'Price', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_rating',
			[
				'label'        => esc_html__( 'Rating', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_description',
			[
				'label'        => esc_html__( 'Description', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_stock',
			[
				'label'        => esc_html__( 'Availability', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_sku',
			[
				'label'        => esc_html__( 'SKU', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_categories',
			[
				'label'        => esc_html__( 'Categories', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_attributes',
			[
				'label'        => esc_html__( 'Attributes', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_cart',
			[
				'label'        => esc_html__( 'Add to Cart', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'image_size',
			[
				'label'     => esc_html__( 'Image Size', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'woocommerce_thumbnail',
				'options'   => Fns::image_size_lists(),
				'condition' => [ 'show_image' => 'yes' ],
			]
		);

		$this->add_control(
			'excerpt_length',
			[
				'label'     => esc_html__( 'Description Words', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 4,
				'max'       => 120,
				'default'   => 20,
				'condition' => [ 'show_description' => 'yes' ],
			]
		);

		$this->add_control(
			'show_remove',
			[
				'label'        => esc_html__( 'Remove Buttons', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'show_labels',
			[
				'label'        => esc_html__( 'Row Labels', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'The first column, naming what each row shows.', 'raw-addons' ),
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

		$this->end_controls_section();
	}

	protected function labels_section() {
		$this->start_controls_section(
			'sec_labels',
			[
				'label' => esc_html__( 'Text', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'clear_text',
			[
				'label'     => esc_html__( 'Clear Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Clear all', 'raw-addons' ),
				'condition' => [ 'show_clear' => 'yes' ],
			]
		);

		$this->add_control(
			'empty_text',
			[
				'label'   => esc_html__( 'Empty Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Nothing to compare yet. Add a couple of products to see them side by side.', 'raw-addons' ),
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

	protected function style_table_section() {
		$this->start_controls_section(
			'sec_style_table',
			[
				'label' => esc_html__( 'Table', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'column_width',
			[
				'label'       => esc_html__( 'Minimum Column Width', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [ 'px' => [ 'min' => 120, 'max' => 420 ] ],
				'default'     => [ 'unit' => 'px', 'size' => 200 ],
				'description' => esc_html__( 'The table scrolls sideways rather than squeezing columns below this.', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-compare' => '--rpc-col: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .raw-addons-product-compare td, {{WRAPPER}} .raw-addons-product-compare th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'cell_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-compare td',
			]
		);

		$this->add_control(
			'cell_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-compare td' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'label_typo',
				'label'     => esc_html__( 'Row Label Typography', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-product-compare th',
				'condition' => [ 'show_labels' => 'yes' ],
			]
		);

		$this->add_control(
			'label_color',
			[
				'label'     => esc_html__( 'Row Label Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-compare th' => 'color: {{VALUE}};',
				],
				'condition' => [ 'show_labels' => 'yes' ],
			]
		);

		$this->add_control(
			'border_color',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-compare' => '--rpc-border: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'stripe_color',
			[
				'label'     => esc_html__( 'Alternate Row Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-compare' => '--rpc-stripe: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_buttons_section() {
		$this->start_controls_section(
			'sec_style_buttons',
			[
				'label' => esc_html__( 'Buttons & Empty State', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'remove_color',
			[
				'label'     => esc_html__( 'Remove Button Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-compare .rpc-remove' => 'color: {{VALUE}};',
				],
				'condition' => [ 'show_remove' => 'yes' ],
			]
		);

		$this->add_control(
			'clear_color',
			[
				'label'     => esc_html__( 'Clear Button Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-compare .rpl-clear' => 'color: {{VALUE}};',
				],
				'condition' => [ 'show_clear' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'empty_typo',
				'label'    => esc_html__( 'Empty Text Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-product-compare .rpl-empty-text',
			]
		);

		$this->add_control(
			'empty_color',
			[
				'label'     => esc_html__( 'Empty Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-compare .rpl-empty-text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'empty_btn_color',
			[
				'label'     => esc_html__( 'Empty Button Text', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-compare .rpl-empty-link' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'empty_btn_bg',
			[
				'label'     => esc_html__( 'Empty Button Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-compare .rpl-empty-link' => 'background-color: {{VALUE}};',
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

		// The compare list is small by design, so there is no paging and no
		// limit control — the whole list is the table.
		$settings['_settings'] = $settings;
		$settings['_query']    = ProductListFns::query(
			ProductListFns::COMPARE,
			array_merge( $settings, [ 'limit' => ProductListFns::max( ProductListFns::COMPARE ) ] )
		);

		Fns::get_template( 'elementor/product-compare/default', $settings );
	}
}
