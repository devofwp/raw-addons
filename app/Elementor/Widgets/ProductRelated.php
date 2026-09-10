<?php
/**
 * WooCommerce Related / Upsell / Cross-sell widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\ProductCardTrait;
use RawAddons\Elementor\FieldsTraits\ProductSourceTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\HookScope;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductRelated
 *
 * The products WooCommerce associates with one product — related, upsells or
 * cross-sells — rendered with the shared product card.
 *
 * The card, its controls and its optional quick-view / wishlist / compare
 * buttons all come from the product foundation, so this widget is only two
 * things: turning a relation into a list of ids, and a layout. It is the last
 * widget of the WooCommerce phase and the one that reuses the most.
 *
 * @see ProductSourceTrait for the "which product?" controls and the resolver.
 * @see ProductCardTrait   for the card's element and style controls.
 * @see WooFns::relation_ids()
 */
class ProductRelated extends ElementorBase {

	use ProductSourceTrait;
	use ProductCardTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Related Products', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-related';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-git-compare-arrows';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'related', 'upsell', 'cross-sell', 'recommended', 'single' ];
	}

	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-add-to-cart' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->product_source_section();
		$this->source_section();
		$this->layout_section();
		$this->product_elements_section();

		$this->style_heading_section();
		$this->product_card_style_sections();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function source_section() {
		$this->start_controls_section(
			'sec_source',
			[
				'label' => esc_html__( 'Related Products', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'relation',
			[
				'label'       => esc_html__( 'Show', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'related',
				'options'     => [
					'related'    => esc_html__( 'Related Products', 'raw-addons' ),
					'upsell'     => esc_html__( 'Upsells', 'raw-addons' ),
					'cross_sell' => esc_html__( 'Cross-Sells', 'raw-addons' ),
				],
				'description' => esc_html__( 'Related products are worked out from shared categories and tags. Upsells and cross-sells are the lists set on the product itself.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'limit',
			[
				'label'   => esc_html__( 'Products', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 24,
				'default' => 4,
			]
		);

		$this->add_control(
			'orderby',
			[
				'label'       => esc_html__( 'Order By', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'default',
				'options'     => [
					'default'    => esc_html__( 'WooCommerce\'s own order', 'raw-addons' ),
					'date'       => esc_html__( 'Date', 'raw-addons' ),
					'title'      => esc_html__( 'Title', 'raw-addons' ),
					'price'      => esc_html__( 'Price', 'raw-addons' ),
					'popularity' => esc_html__( 'Popularity', 'raw-addons' ),
					'rating'     => esc_html__( 'Rating', 'raw-addons' ),
					'menu_order' => esc_html__( 'Menu Order', 'raw-addons' ),
					'rand'       => esc_html__( 'Random', 'raw-addons' ),
				],
				'description' => esc_html__( 'WooCommerce shuffles related products and keeps upsells in the order they were dragged into. Anything else re-sorts them.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'order',
			[
				'label'     => esc_html__( 'Order', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'DESC',
				'options'   => [
					'DESC' => esc_html__( 'Descending', 'raw-addons' ),
					'ASC'  => esc_html__( 'Ascending', 'raw-addons' ),
				],
				'condition' => [ 'orderby!' => [ 'default', 'rand' ] ],
			]
		);

		$this->add_control(
			'hide_out_of_stock',
			[
				'label'        => esc_html__( 'Hide Out of Stock', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'heading_text',
			[
				'label'       => esc_html__( 'Heading', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Related products', 'raw-addons' ),
				'placeholder' => esc_html__( 'Leave empty for no heading', 'raw-addons' ),
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'heading_tag',
			[
				'label'     => esc_html__( 'Heading HTML Tag', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h2',
				'options'   => [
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
				'condition' => [ 'heading_text!' => '' ],
			]
		);

		$this->add_control(
			'hide_when_empty',
			[
				'label'        => esc_html__( 'Hide When There Are None', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'A product with no upsells would otherwise show a heading over an empty row. Turn this off to show the "nothing found" line instead.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'not_found_text',
			[
				'label'     => esc_html__( 'Nothing Found Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'No related products found.', 'raw-addons' ),
				'condition' => [ 'hide_when_empty!' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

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
					'layout-1' => esc_html__( 'Classic', 'raw-addons' ),
					'layout-2' => esc_html__( 'Overlay', 'raw-addons' ),
					'layout-3' => esc_html__( 'Minimal', 'raw-addons' ),
					'layout-4' => esc_html__( 'Horizontal', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-product-related' => '--rpg-columns: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'column_gap',
			[
				'label'      => esc_html__( 'Column Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-related' => '--rpg-col-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'row_gap',
			[
				'label'      => esc_html__( 'Row Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-related' => '--rpg-row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'equal_height',
			[
				'label'        => esc_html__( 'Equal Height Cards', 'raw-addons' ),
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

	protected function style_heading_section() {
		$this->start_controls_section(
			'sec_style_heading',
			[
				'label'     => esc_html__( 'Heading', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'heading_text!' => '' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-related .rrp-heading',
			]
		);

		$this->add_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-related .rrp-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'heading_align',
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
					'{{WRAPPER}} .raw-addons-product-related .rrp-heading' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'heading_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-related .rrp-heading' => 'margin-bottom: {{SIZE}}{{UNIT}};',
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

		$relation = $settings['relation'] ?? 'related';
		$limit    = max( 1, absint( $settings['limit'] ?? 4 ) );

		$scope = new HookScope();

		// WooCommerce shuffles the related-product list *before* it is cut down
		// to the limit. With an explicit order that would mean "sort a random
		// handful by price", which is not what anyone picking an order wants —
		// so the shuffle is switched off for the render and the set becomes
		// stable before it is sliced.
		if ( 'related' === $relation && 'default' !== ( $settings['orderby'] ?? 'default' ) ) {
			$scope->value( 'woocommerce_product_related_posts_shuffle', false );
		}

		$ids = WooFns::relation_ids( $product, $relation, $limit );

		$scope->restore();

		$settings['_settings'] = $settings;
		$settings['_product']  = $product;
		$settings['_query']    = $ids
			? new \WP_Query( WooFns::id_list_query_args( $ids, $settings ) )
			: null;

		Fns::get_template( 'elementor/product-related/default', $settings );
	}
}
