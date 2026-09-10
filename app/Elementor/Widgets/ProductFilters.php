<?php
/**
 * WooCommerce Product Filters widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\ProductCardTrait;
use RawAddons\Elementor\FieldsTraits\ProductQueryTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductFilters
 *
 * Filter controls — category, attribute, price, rating, stock, search, sort —
 * over a product grid that re-renders by ajax as the visitor changes them.
 *
 * The results are rendered by this widget rather than pointed at a separate
 * Product Grid on the page. Targeting another widget means the ajax handler has
 * to load the page's Elementor document, walk it for the target element and
 * re-render that element's saved settings — a lot of machinery whose failure
 * mode is a filter that silently does nothing. Rendering its own results keeps
 * the whole contract inside one widget, and costs nothing in duplication: the
 * query, the card and the card's controls are all the shared product
 * foundation, exactly as the Product Grid uses them.
 */
class ProductFilters extends ElementorBase {

	use ProductQueryTrait;
	use ProductCardTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Filters', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-filters';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-sliders-horizontal';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'filter', 'filters', 'ajax', 'facet', 'price', 'attribute', 'shop' ];
	}

	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-add-to-cart' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->layout_section();
		$this->filters_section();
		$this->product_query_section();
		$this->product_elements_section();

		$this->style_filters_section();
		$this->style_controls_section();
		$this->product_card_style_sections();
		$this->style_results_section();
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
			'filter_position',
			[
				'label'   => esc_html__( 'Filters Position', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'top',
				'options' => [
					'top'  => esc_html__( 'Above the Products', 'raw-addons' ),
					'left' => esc_html__( 'Sidebar — Left', 'raw-addons' ),
					'right' => esc_html__( 'Sidebar — Right', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'sidebar_width',
			[
				'label'      => esc_html__( 'Sidebar Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 160, 'max' => 520 ],
					'%'  => [ 'min' => 15, 'max' => 50 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 260 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-filters' => '--rpf-sidebar: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'filter_position!' => 'top' ],
			]
		);

		$this->add_responsive_control(
			'layout_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 32 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-filters' => '--rpf-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'          => esc_html__( 'Product Columns', 'raw-addons' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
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
					'{{WRAPPER}} .raw-addons-product-filters' => '--rpg-columns: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'column_gap',
			[
				'label'      => esc_html__( 'Product Column Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-filters' => '--rpg-col-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'row_gap',
			[
				'label'      => esc_html__( 'Product Row Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-filters' => '--rpg-row-gap: {{SIZE}}{{UNIT}};',
				],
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
			'show_pagination',
			[
				'label'        => esc_html__( 'Pagination', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'Pages are fetched by ajax, so the page URL never changes — several filtered grids can share a page.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'prev_text',
			[
				'label'     => esc_html__( 'Previous Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Prev', 'raw-addons' ),
				'condition' => [ 'show_pagination' => 'yes' ],
			]
		);

		$this->add_control(
			'next_text',
			[
				'label'     => esc_html__( 'Next Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Next', 'raw-addons' ),
				'condition' => [ 'show_pagination' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function filters_section() {
		$this->start_controls_section(
			'sec_filters',
			[
				'label' => esc_html__( 'Filters', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_search',
			[
				'label'        => esc_html__( 'Search Box', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'search_label',
			[
				'label'     => esc_html__( 'Search Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Search', 'raw-addons' ),
				'condition' => [ 'show_search' => 'yes' ],
			]
		);

		$this->add_control(
			'show_categories',
			[
				'label'        => esc_html__( 'Category Filter', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'category_label',
			[
				'label'     => esc_html__( 'Category Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Categories', 'raw-addons' ),
				'condition' => [ 'show_categories' => 'yes' ],
			]
		);

		$this->add_control(
			'category_style',
			[
				'label'     => esc_html__( 'Category Display', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'checkbox',
				'options'   => [
					'checkbox' => esc_html__( 'Checkboxes', 'raw-addons' ),
					'pills'    => esc_html__( 'Buttons', 'raw-addons' ),
					'dropdown' => esc_html__( 'Dropdown', 'raw-addons' ),
				],
				'condition' => [ 'show_categories' => 'yes' ],
			]
		);

		$this->add_control(
			'category_source',
			[
				'type'        => Controls_Manager::SELECT2,
				'label'       => esc_html__( 'Limit To Categories', 'raw-addons' ),
				'multiple'    => true,
				'label_block' => true,
				'options'     => WooFns::is_active() ? Fns::tpg_get_categories_by_id( 'product_cat' ) : [],
				'description' => esc_html__( 'Leave empty to list every category that has products.', 'raw-addons' ),
				'condition'   => [ 'show_categories' => 'yes' ],
			]
		);

		$this->add_control(
			'show_attributes',
			[
				'label'        => esc_html__( 'Attribute Filters', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'attribute_taxonomy',
			[
				'label'       => esc_html__( 'Attribute', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => self::attribute_options(),
				'default'     => '',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'attribute_label',
			[
				'label'       => esc_html__( 'Label', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'description' => esc_html__( 'Leave empty to use the attribute name.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'attribute_list',
			[
				'label'       => esc_html__( 'Attributes', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ attribute_label || attribute_taxonomy }}}',
				'default'     => [],
				'condition'   => [ 'show_attributes' => 'yes' ],
			]
		);

		$this->add_control(
			'show_price_filter',
			[
				'label'        => esc_html__( 'Price Filter', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'price_label',
			[
				'label'     => esc_html__( 'Price Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Price', 'raw-addons' ),
				'condition' => [ 'show_price_filter' => 'yes' ],
			]
		);

		$this->add_control(
			'show_rating_filter',
			[
				'label'        => esc_html__( 'Rating Filter', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'rating_label',
			[
				'label'     => esc_html__( 'Rating Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Rating', 'raw-addons' ),
				'condition' => [ 'show_rating_filter' => 'yes' ],
			]
		);

		$this->add_control(
			'show_status_filter',
			[
				'label'        => esc_html__( 'Stock & Sale Filter', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'status_label',
			[
				'label'     => esc_html__( 'Stock & Sale Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Availability', 'raw-addons' ),
				'condition' => [ 'show_status_filter' => 'yes' ],
			]
		);

		$this->add_control(
			'show_sort',
			[
				'label'        => esc_html__( 'Sort Dropdown', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'show_count',
			[
				'label'        => esc_html__( 'Result Count', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_reset',
			[
				'label'        => esc_html__( 'Reset Button', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'reset_text',
			[
				'label'     => esc_html__( 'Reset Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Clear all', 'raw-addons' ),
				'condition' => [ 'show_reset' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Global product attributes as a control option list.
	 *
	 * Registered attributes are a shop-wide setting, so reading them at control
	 * registration time is fine — unlike terms, they do not change per request.
	 *
	 * @return array
	 */
	private static function attribute_options(): array {
		$options = [ '' => esc_html__( '— Select —', 'raw-addons' ) ];

		if ( ! WooFns::is_active() || ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
			return $options;
		}

		foreach ( wc_get_attribute_taxonomies() as $attribute ) {
			$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );

			if ( $taxonomy ) {
				$options[ $taxonomy ] = $attribute->attribute_label;
			}
		}

		return $options;
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_filters_section() {
		$this->start_controls_section(
			'sec_style_filters',
			[
				'label' => esc_html__( 'Filter Panel', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'panel_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-panel' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'panel_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'panel_border',
				'selector' => '{{WRAPPER}} .raw-addons-product-filters .rpf-panel',
			]
		);

		$this->add_responsive_control(
			'panel_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'group_title_typo',
				'label'    => esc_html__( 'Group Title Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-product-filters .rpf-group-title',
			]
		);

		$this->add_control(
			'group_title_color',
			[
				'label'     => esc_html__( 'Group Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-group-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'group_spacing',
			[
				'label'      => esc_html__( 'Space Between Groups', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-filters' => '--rpf-group-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_controls_section() {
		$this->start_controls_section(
			'sec_style_controls',
			[
				'label' => esc_html__( 'Filter Controls', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'option_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-filters .rpf-option',
			]
		);

		$this->add_control(
			'option_color',
			[
				'label'     => esc_html__( 'Option Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-option' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'       => esc_html__( 'Accent Color', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'description' => esc_html__( 'Checkboxes, the active button and the focus ring.', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-filters' => '--rpf-accent: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pill_color',
			[
				'label'     => esc_html__( 'Button Text', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-pill' => 'color: {{VALUE}};',
				],
				'condition' => [ 'category_style' => 'pills' ],
			]
		);

		$this->add_control(
			'pill_bg',
			[
				'label'     => esc_html__( 'Button Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-pill' => 'background-color: {{VALUE}};',
				],
				'condition' => [ 'category_style' => 'pills' ],
			]
		);

		$this->add_control(
			'field_bg',
			[
				'label'     => esc_html__( 'Input Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-field' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'field_border',
				'selector' => '{{WRAPPER}} .raw-addons-product-filters .rpf-field',
			]
		);

		$this->add_responsive_control(
			'field_radius',
			[
				'label'      => esc_html__( 'Input Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-field' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_results_section() {
		$this->start_controls_section(
			'sec_style_results',
			[
				'label' => esc_html__( 'Results & Pagination', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'count_typo',
				'label'     => esc_html__( 'Result Count Typography', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-product-filters .rpf-count',
				'condition' => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_control(
			'count_color',
			[
				'label'     => esc_html__( 'Result Count Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-count' => 'color: {{VALUE}};',
				],
				'condition' => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'pagi_typo', 'selector' => '{{WRAPPER}} .raw-addons-product-filters .rpf-page' ]
		);

		$this->add_control(
			'pagi_color',
			[
				'label'     => esc_html__( 'Pagination Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-page' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pagi_bg',
			[
				'label'     => esc_html__( 'Pagination Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-page' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pagi_active_color',
			[
				'label'     => esc_html__( 'Pagination Active Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-page.is-current' => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-product-filters .rpf-page:hover'      => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pagi_active_bg',
			[
				'label'     => esc_html__( 'Pagination Active Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-filters .rpf-page.is-current' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-product-filters .rpf-page:hover'      => 'background-color: {{VALUE}};',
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

		$settings['_settings'] = $settings;
		$settings['_query']    = WooFns::product_query( $settings );

		Fns::get_template( 'elementor/product-filters/default', $settings );
	}
}
