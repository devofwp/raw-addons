<?php
/**
 * WooCommerce Single Product Data widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\ProductSourceTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\HookScope;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductData
 *
 * The text half of a single product — title, price, short description, stock
 * status and the SKU / category / tag meta — as a list of blocks the user
 * orders themselves.
 *
 * **A repeater rather than a row of switches**, because on a product page the
 * *order* is the design decision: price above title, stock under price, meta
 * last. A fixed order with visibility toggles would force every layout through
 * WooCommerce's own sequence. The repeater's ids live in their own namespace,
 * so `check-controls.py` — which reads `$this->add_control` only — is
 * unaffected either way.
 *
 * Rating and reviews are deliberately absent: W-16 is a widget of its own, and
 * two widgets rendering the same thing is how they drift apart.
 *
 * @see ProductSourceTrait for the "which product?" controls and the resolver.
 */
class ProductData extends ElementorBase {

	use ProductSourceTrait;

	/**
	 * The blocks this widget can render, in the order they are offered.
	 *
	 * The template walks the repeater rather than this list, but the two have
	 * to agree on the keys — a key here with no case in the template simply
	 * renders nothing, which is why the render check pairs them.
	 *
	 * @return array<string,string>
	 */
	public static function blocks(): array {
		return [
			'title'      => esc_html__( 'Title', 'raw-addons' ),
			'price'      => esc_html__( 'Price', 'raw-addons' ),
			'excerpt'    => esc_html__( 'Short Description', 'raw-addons' ),
			'stock'      => esc_html__( 'Stock Status', 'raw-addons' ),
			'sku'        => esc_html__( 'SKU', 'raw-addons' ),
			'categories' => esc_html__( 'Categories', 'raw-addons' ),
			'tags'       => esc_html__( 'Tags', 'raw-addons' ),
		];
	}

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Data', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-data';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-text';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'title', 'price', 'excerpt', 'stock', 'sku', 'meta', 'single' ];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->product_source_section();
		$this->blocks_section();
		$this->options_section();

		$this->style_blocks_section();
		$this->style_title_section();
		$this->style_price_section();
		$this->style_excerpt_section();
		$this->style_stock_section();
		$this->style_meta_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function blocks_section() {
		$this->start_controls_section(
			'sec_blocks',
			[
				'label' => esc_html__( 'Blocks', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'block',
			[
				'label'   => esc_html__( 'Block', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'title',
				'options' => self::blocks(),
			]
		);

		$repeater->add_control(
			'label',
			[
				'label'       => esc_html__( 'Label', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'WooCommerce default', 'raw-addons' ),
				'description' => esc_html__( 'The text before the value. Leave empty for WooCommerce\'s own, which is translated and knows about singular and plural.', 'raw-addons' ),
				'condition'   => [ 'block' => [ 'sku', 'categories', 'tags' ] ],
			]
		);

		$this->add_control(
			'blocks',
			[
				'label'       => esc_html__( 'Blocks', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ block }}}',
				'default'     => [
					[ 'block' => 'title' ],
					[ 'block' => 'price' ],
					[ 'block' => 'excerpt' ],
					[ 'block' => 'stock' ],
				],
			]
		);

		$this->end_controls_section();
	}

	protected function options_section() {
		$this->start_controls_section(
			'sec_options',
			[
				'label' => esc_html__( 'Options', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title HTML Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => [
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'div'  => 'div',
					'p'    => 'p',
					'span' => 'span',
				],
			]
		);

		$this->add_control(
			'title_link',
			[
				'label'        => esc_html__( 'Link Title to Product', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Useful when the widget shows a chosen product inside another page. On the product\'s own page it would link to itself.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'excerpt_words',
			[
				'label'       => esc_html__( 'Short Description Words', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 200,
				'default'     => 0,
				'description' => esc_html__( '0 keeps the whole short description, with its formatting. Any other number trims it to plain text.', 'raw-addons' ),
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'stock_format',
			[
				'label'       => esc_html__( 'Stock Quantity', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'default',
				'options'     => [
					'default'    => esc_html__( 'Use the WooCommerce setting', 'raw-addons' ),
					''           => esc_html__( 'Always show the number', 'raw-addons' ),
					'low_amount' => esc_html__( 'Only when stock is low', 'raw-addons' ),
					'no_amount'  => esc_html__( 'Never show the number', 'raw-addons' ),
				],
				'description' => esc_html__( 'Only applies to products with stock management on.', 'raw-addons' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_blocks_section() {
		$this->start_controls_section(
			'sec_style_blocks',
			[
				'label' => esc_html__( 'Blocks', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'blocks_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'blocks_gap',
			[
				'label'      => esc_html__( 'Space Between Blocks', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 12 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-data' => '--rpd-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_title_section() {
		$this->start_controls_section(
			'sec_style_title',
			[
				'label' => esc_html__( 'Title', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-data .rpd-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// The anchor needs naming separately: themes colour `a:link`
					// directly, which beats a colour inherited from the heading.
					'{{WRAPPER}} .raw-addons-product-data .rpd-title'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-product-data .rpd-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_color_hover',
			[
				'label'     => esc_html__( 'Link Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-title a:hover' => 'color: {{VALUE}};',
				],
				'condition' => [ 'title_link' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_price_section() {
		$this->start_controls_section(
			'sec_style_price',
			[
				'label' => esc_html__( 'Price', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'price_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-data .rpd-price',
			]
		);

		$this->add_control(
			'price_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// On a sale price WooCommerce wraps the current price in
					// <ins>, which themes colour on its own — so it is named
					// alongside the block.
					'{{WRAPPER}} .raw-addons-product-data .rpd-price'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-product-data .rpd-price ins' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'price_old_color',
			[
				'label'     => esc_html__( 'Original Price Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-price del' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'price_old_typo',
				'label'    => esc_html__( 'Original Price Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-product-data .rpd-price del',
			]
		);

		$this->add_control(
			'price_suffix_color',
			[
				'label'       => esc_html__( 'Suffix Color', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-price .woocommerce-price-suffix' => 'color: {{VALUE}};',
				],
				'description' => esc_html__( 'The "incl. VAT"-style note, when the shop is set to show one.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function style_excerpt_section() {
		$this->start_controls_section(
			'sec_style_excerpt',
			[
				'label' => esc_html__( 'Short Description', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'excerpt_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-data .rpd-excerpt',
			]
		);

		$this->add_control(
			'excerpt_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-excerpt' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_stock_section() {
		$this->start_controls_section(
			'sec_style_stock',
			[
				'label' => esc_html__( 'Stock Status', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'stock_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-data .rpd-stock .stock',
			]
		);

		$this->add_control(
			'stock_in_color',
			[
				'label'     => esc_html__( 'In Stock Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// WooCommerce puts the state in a second class on the same
					// element — `.stock.in-stock`, `.stock.out-of-stock`,
					// `.stock.available-on-backorder` — which is what lets one
					// block take three colours.
					'{{WRAPPER}} .raw-addons-product-data .rpd-stock .stock.in-stock' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'stock_out_color',
			[
				'label'     => esc_html__( 'Out of Stock Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-stock .stock.out-of-stock' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'stock_backorder_color',
			[
				'label'     => esc_html__( 'On Backorder Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-stock .stock.available-on-backorder' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_meta_section() {
		$this->start_controls_section(
			'sec_style_meta',
			[
				'label' => esc_html__( 'SKU, Categories & Tags', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'meta_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-data .rpd-meta',
			]
		);

		$this->add_control(
			'meta_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-meta' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'meta_label_color',
			[
				'label'     => esc_html__( 'Label Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-meta-label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'meta_label_typo',
				'label'    => esc_html__( 'Label Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-product-data .rpd-meta-label',
			]
		);

		$this->add_control(
			'meta_link_color',
			[
				'label'     => esc_html__( 'Link Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-meta a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'meta_link_color_hover',
			[
				'label'     => esc_html__( 'Link Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-data .rpd-meta a:hover' => 'color: {{VALUE}};',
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

		// The stock format is read from an option inside
		// wc_format_stock_for_display(), with no filter of its own — so the
		// control has to hold a `pre_option_` filter across the render. Same
		// machinery the page-styler widgets use, and for the same reason: the
		// option is global and must be put back.
		$scope = new HookScope();

		if ( 'default' !== ( $settings['stock_format'] ?? 'default' ) ) {
			$scope->option( 'woocommerce_stock_format', (string) $settings['stock_format'] );
		}

		// Snapshot the control values before the product object joins the
		// array, so anything taking the whole settings array gets settings only.
		$settings['_settings'] = $settings;
		$settings['_product']  = $product;

		Fns::get_template( 'elementor/product-data/default', $settings );

		$scope->restore();
	}
}
