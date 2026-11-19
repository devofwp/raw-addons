<?php
/**
 * WooCommerce Product Category Grid widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductCategoryGrid
 *
 * Renders product_cat terms as a grid of cards — image, name, product count.
 * Unlike the product widgets this queries terms rather than posts, so it uses
 * WooFns::product_categories() instead of the shared product query.
 */
class ProductCategoryGrid extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Category Grid', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-category-grid';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-grid-2x2';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'category', 'categories', 'shop', 'taxonomy', 'grid' ];
	}

	/**
	 * Categories with no image fall back to WooCommerce's placeholder, which is
	 * styled by Woo's own stylesheet.
	 */
	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->layout_section();
		$this->query_section();
		$this->elements_section();

		$this->style_card_section();
		$this->style_image_section();
		$this->style_overlay_section();
		$this->style_title_section();
		$this->style_count_section();
		$this->style_description_section();
		$this->style_button_section();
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
				'label'       => esc_html__( 'Card Style', 'raw-addons' ),
				'description' => esc_html__( 'Changes the card design; Style 4 lists categories in rows instead of a grid.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1' => esc_html__( 'Style 1 — Classic Card', 'raw-addons' ),
					'layout-2' => esc_html__( 'Style 2 — Image Overlay', 'raw-addons' ),
					'layout-3' => esc_html__( 'Style 3 — Circle Centered', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-product-category-grid' => '--rcg-columns: {{VALUE}};',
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
					'{{WRAPPER}} .raw-addons-product-category-grid' => '--rcg-col-gap: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .raw-addons-product-category-grid' => '--rcg-row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'equal_height',
			[
				'label'        => esc_html__( 'Equal Card Height', 'raw-addons' ),
				'description'  => esc_html__( 'Makes every card in a row as tall as the tallest one.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'layout!' => 'layout-4' ],
			]
		);

		$this->end_controls_section();
	}

	protected function query_section() {
		$this->start_controls_section(
			'sec_query',
			[
				'label' => esc_html__( 'Query', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'source',
			[
				'label'       => esc_html__( 'Source', 'raw-addons' ),
				'description' => esc_html__( 'Which product categories the grid pulls in.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'all',
				'options'     => [
					'all'       => esc_html__( 'All Categories', 'raw-addons' ),
					'top_level' => esc_html__( 'Top Level Only', 'raw-addons' ),
					'child_of'  => esc_html__( 'Subcategories Of…', 'raw-addons' ),
					'manual'    => esc_html__( 'Manual Selection', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'term_ids',
			[
				'label'       => esc_html__( 'Categories', 'raw-addons' ),
				'description' => esc_html__( 'Categories to show, in the order you pick them. Empty shows nothing.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => WooFns::is_active() ? Fns::tpg_get_categories_by_id( 'product_cat' ) : [],
				'condition'   => [ 'source' => 'manual' ],
			]
		);

		$this->add_control(
			'parent_id',
			[
				'label'       => esc_html__( 'Parent Category', 'raw-addons' ),
				'description' => esc_html__( 'Shows only the direct subcategories of this category.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => WooFns::is_active() ? Fns::tpg_get_categories_by_id( 'product_cat' ) : [],
				'condition'   => [ 'source' => 'child_of' ],
			]
		);

		$this->add_control(
			'limit',
			[
				'label'       => esc_html__( 'Number of Categories', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 100,
				'default'     => 8,
				'description' => esc_html__( 'Set to 0 to show every matching category.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'orderby',
			[
				'label'       => esc_html__( 'Order By', 'raw-addons' ),
				'description' => esc_html__( 'Category Order uses the drag-and-drop order from Products → Categories.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'name',
				'options'     => [
					'name'       => esc_html__( 'Name', 'raw-addons' ),
					'slug'       => esc_html__( 'Slug', 'raw-addons' ),
					'count'      => esc_html__( 'Product Count', 'raw-addons' ),
					'term_id'    => esc_html__( 'ID', 'raw-addons' ),
					'menu_order' => esc_html__( 'Category Order', 'raw-addons' ),
					'rand'       => esc_html__( 'Random', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'order',
			[
				'label'     => esc_html__( 'Order', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'ASC',
				'options'   => [
					'ASC'  => esc_html__( 'Ascending', 'raw-addons' ),
					'DESC' => esc_html__( 'Descending', 'raw-addons' ),
				],
				'condition' => [ 'orderby!' => 'rand' ],
			]
		);

		$this->add_control(
			'hide_empty',
			[
				'label'        => esc_html__( 'Hide Empty Categories', 'raw-addons' ),
				'description'  => esc_html__( 'Skips categories that have no products.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'exclude_term_ids',
			[
				'label'       => esc_html__( 'Exclude Categories', 'raw-addons' ),
				'description' => esc_html__( 'Categories left out of the grid.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => WooFns::is_active() ? Fns::tpg_get_categories_by_id( 'product_cat' ) : [],
				'condition'   => [ 'source!' => 'manual' ],
			]
		);

		$this->add_control(
			'not_found_text',
			[
				'label'       => esc_html__( 'Nothing Found Text', 'raw-addons' ),
				'description' => esc_html__( 'Shown when no category matches the query.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'No product categories found.', 'raw-addons' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function elements_section() {
		$this->start_controls_section(
			'sec_elements',
			[
				'label' => esc_html__( 'Card Elements', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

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
			'show_placeholder',
			[
				'label'        => esc_html__( 'Placeholder When Empty', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Categories with no image use the WooCommerce placeholder.', 'raw-addons' ),
				'condition'    => [ 'show_image' => 'yes' ],
			]
		);

		$this->add_control(
			'image_hover',
			[
				'label'       => esc_html__( 'Image Hover', 'raw-addons' ),
				'description' => esc_html__( 'Zoom enlarges the image when the card is hovered.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'zoom',
				'options'     => [
					''     => esc_html__( 'None', 'raw-addons' ),
					'zoom' => esc_html__( 'Zoom', 'raw-addons' ),
				],
				'condition'   => [ 'show_image' => 'yes' ],
			]
		);

		$this->add_control(
			'show_title',
			[
				'label'        => esc_html__( 'Title', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'     => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => [
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'div'  => 'div',
					'span' => 'span',
					'p'    => 'p',
				],
				'condition' => [ 'show_title' => 'yes' ],
			]
		);

		$this->add_control(
			'show_count',
			[
				'label'        => esc_html__( 'Product Count', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'count_single',
			[
				'label'       => esc_html__( 'Count Label (Singular)', 'raw-addons' ),
				'description' => esc_html__( 'Shown after a count of 1. Leave empty for the number alone.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Product', 'raw-addons' ),
				'placeholder' => esc_html__( 'Leave empty for the number alone', 'raw-addons' ),
				'condition'   => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_control(
			'count_plural',
			[
				'label'       => esc_html__( 'Count Label (Plural)', 'raw-addons' ),
				'description' => esc_html__( 'Shown after any other count. Leave empty for the number alone.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Products', 'raw-addons' ),
				'placeholder' => esc_html__( 'Leave empty for the number alone', 'raw-addons' ),
				'condition'   => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_control(
			'show_description',
			[
				'label'        => esc_html__( 'Description', 'raw-addons' ),
				'description'  => esc_html__( 'Shows the category’s own description from WooCommerce, when it has one.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'description_length',
			[
				'label'       => esc_html__( 'Description Words', 'raw-addons' ),
				'description' => esc_html__( 'Number of words kept from the description before it is cut.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 100,
				'default'     => 12,
				'condition'   => [ 'show_description' => 'yes' ],
			]
		);

		$this->add_control(
			'show_button',
			[
				'label'        => esc_html__( 'Button', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a button linking to the category page.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to use “Shop Now”.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Shop Now', 'raw-addons' ),
				'condition'   => [ 'show_button' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'content_align',
			[
				'label'     => esc_html__( 'Content Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => esc_html__( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => esc_html__( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-category-grid' => '--rcg-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_card_section() {
		$this->start_controls_section(
			'sec_style_card',
			[
				'label' => esc_html__( 'Card', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rcg-item',
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rcg-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'card_border', 'selector' => '{{WRAPPER}} .rcg-item' ]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rcg-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'card_tabs' );

		$this->start_controls_tab( 'card_tab_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .rcg-item' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'card_tab_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'card_shadow_hover', 'selector' => '{{WRAPPER}} .rcg-item:hover' ]
		);

		$this->add_control(
			'card_lift',
			[
				'label'       => esc_html__( 'Lift on Hover', 'raw-addons' ),
				'description' => esc_html__( 'Moves the card up by this amount when hovered.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'   => [
					'{{WRAPPER}} .rcg-item:hover' => 'transform: translateY(-{{SIZE}}{{UNIT}});',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_image_section() {
		$this->start_controls_section(
			'sec_style_image',
			[
				'label'     => esc_html__( 'Image', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_image' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label'       => esc_html__( 'Height', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', 'vh' ],
				'range'       => [ 'px' => [ 'min' => 80, 'max' => 700 ] ],
				'selectors'   => [
					'{{WRAPPER}} .rcg-thumb'     => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rcg-thumb img' => 'height: 100%; object-fit: cover;',
				],
				'description' => esc_html__( 'Leave empty to keep the image aspect ratio. The circle style sets its own size below.', 'raw-addons' ),
			]
		);

		$this->add_responsive_control(
			'circle_size',
			[
				'label'      => esc_html__( 'Circle Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 60, 'max' => 400 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 160 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-category-grid' => '--rcg-circle: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'layout' => 'layout-3' ],
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rcg-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'image_zoom_scale',
			[
				'label'     => esc_html__( 'Zoom Scale', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 1, 'max' => 1.6, 'step' => 0.02 ] ],
				'default'   => [ 'size' => 1.08 ],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-category-grid' => '--rcg-zoom: {{SIZE}};',
				],
				'condition' => [ 'image_hover' => 'zoom' ],
			]
		);

		$this->add_responsive_control(
			'image_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'selectors'  => [ '{{WRAPPER}} .rcg-thumb' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'layout!' => 'layout-2' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * The overlay style puts the text on top of the image, so it needs a scrim
	 * of its own — without one the title is unreadable over a light photo.
	 */
	protected function style_overlay_section() {
		$this->start_controls_section(
			'sec_style_overlay',
			[
				'label'     => esc_html__( 'Overlay', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'layout' => 'layout-2' ],
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label'     => esc_html__( 'Overlay Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				// No default: the stylesheet's --rcg-overlay fallback applies until set.
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-category-grid' => '--rcg-overlay: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'overlay_color_hover',
			[
				'label'     => esc_html__( 'Overlay Color (Hover)', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-category-grid' => '--rcg-overlay-hover: {{VALUE}};',
				],
			]
		);

		/*
		 * The overlay text cannot simply inherit white from `.rcg-content`:
		 * themes routinely colour `h1–h6` and `a:link` directly, at the same
		 * specificity as the widget stylesheet but from a later file, so the
		 * title reverts to the theme's dark heading colour on top of the image.
		 * Elementor's generated CSS is specific enough — and late enough — to
		 * win, so the colour is set here rather than in the SCSS.
		 */
		$this->add_control(
			'overlay_text_color',
			[
				'label'       => esc_html__( 'Text Color', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => '#ffffff',
				'selectors'   => [
					'{{WRAPPER}} .layout-2 .rcg-content,
					 {{WRAPPER}} .layout-2 .rcg-content .rcg-title,
					 {{WRAPPER}} .layout-2 .rcg-content .rcg-title a,
					 {{WRAPPER}} .layout-2 .rcg-content .rcg-count,
					 {{WRAPPER}} .layout-2 .rcg-content .rcg-desc,
					 {{WRAPPER}} .layout-2 .rcg-content .rcg-btn' => 'color: {{VALUE}};',
				],
				'description' => esc_html__( 'Applies to every text element sitting on the image.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'overlay_position',
			[
				'label'     => esc_html__( 'Content Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'center',
				'options'   => [
					'flex-start' => esc_html__( 'Top', 'raw-addons' ),
					'center'     => esc_html__( 'Middle', 'raw-addons' ),
					'flex-end'   => esc_html__( 'Bottom', 'raw-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-category-grid' => '--rcg-overlay-position: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'overlay_padding',
			[
				'label'      => esc_html__( 'Content Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .layout-2 .rcg-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_title_section() {
		$this->start_controls_section(
			'sec_style_title',
			[
				'label'     => esc_html__( 'Title', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_title' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .rcg-title' ]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-title, {{WRAPPER}} .rcg-title a' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'title_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-title a:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'title_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .rcg-title' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_count_section() {
		$this->start_controls_section(
			'sec_style_count',
			[
				'label'     => esc_html__( 'Product Count', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_count' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'count_typo', 'selector' => '{{WRAPPER}} .rcg-count' ]
		);

		$this->add_control(
			'count_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-count' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'count_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-count' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'count_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .rcg-count' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'count_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rcg-count' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'count_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .rcg-count' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_description_section() {
		$this->start_controls_section(
			'sec_style_description',
			[
				'label'     => esc_html__( 'Description', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_description' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'desc_typo', 'selector' => '{{WRAPPER}} .rcg-desc' ]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-desc' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'desc_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .rcg-desc' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_button_section() {
		$this->start_controls_section(
			'sec_style_button',
			[
				'label'     => esc_html__( 'Button', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_button' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'btn_typo', 'selector' => '{{WRAPPER}} .rcg-btn' ]
		);

		$this->start_controls_tabs( 'btn_tabs' );

		$this->start_controls_tab( 'btn_tab_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-btn' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'btn_border', 'selector' => '{{WRAPPER}} .rcg-btn' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'btn_tab_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-btn:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-btn:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rcg-btn:hover' => 'border-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .rcg-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator'  => 'before',
			]
		);

		$this->add_control(
			'btn_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rcg-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

		// Snapshot the control values before the term list joins the array, so
		// the card template gets settings only.
		$settings['_settings'] = $settings;
		$settings['_terms']    = WooFns::product_categories( $settings );

		Fns::get_template( 'elementor/product-category-grid/default', $settings );
	}
}
