<?php
/**
 * Product card controls — which parts of a product card are shown, and how
 * every one of those parts is styled.
 *
 * Shared by all product widgets that render a card (grid, carousel, …) so the
 * card looks and behaves identically wherever it appears. The matching markup
 * lives in templates/elementor/product-parts/card.php and the matching CSS in
 * src/sass/components/_product-card.scss.
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait ProductCardTrait {

	/**
	 * Content tab — which card elements are rendered.
	 */
	protected function product_elements_section() {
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
			'image_hover',
			[
				'label'       => esc_html__( 'Image Hover', 'raw-addons' ),
				'description' => esc_html__( 'Swap shows the first gallery image on hover, when the product has one.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'zoom',
				'options'     => [
					''     => esc_html__( 'None', 'raw-addons' ),
					'zoom' => esc_html__( 'Zoom', 'raw-addons' ),
					'swap' => esc_html__( 'Swap Gallery Image', 'raw-addons' ),
				],
				'condition'   => [ 'show_image' => 'yes' ],
			]
		);

		$this->add_control(
			'show_sale_badge',
			[
				'label'        => esc_html__( 'Sale Badge', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'badge_type',
			[
				'label'       => esc_html__( 'Badge Content', 'raw-addons' ),
				'description' => esc_html__( 'Discount Percentage shows the saving, such as -20%. Variable products show the text instead.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'text',
				'options'     => [
					'text'    => esc_html__( 'Text', 'raw-addons' ),
					'percent' => esc_html__( 'Discount Percentage', 'raw-addons' ),
				],
				'condition'   => [ 'show_sale_badge' => 'yes' ],
			]
		);

		$this->add_control(
			'sale_text',
			[
				'label'     => esc_html__( 'Sale Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Sale', 'raw-addons' ),
				'condition' => [ 'show_sale_badge' => 'yes', 'badge_type' => 'text' ],
			]
		);

		$this->add_control(
			'show_stock_badge',
			[
				'label'        => esc_html__( 'Out of Stock Badge', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'stock_text',
			[
				'label'     => esc_html__( 'Out of Stock Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Out of Stock', 'raw-addons' ),
				'condition' => [ 'show_stock_badge' => 'yes' ],
			]
		);

		$this->add_control(
			'show_category',
			[
				'label'        => esc_html__( 'Category', 'raw-addons' ),
				'description'  => esc_html__( 'Shows the product’s categories above the title.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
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
			'show_rating',
			[
				'label'        => esc_html__( 'Rating', 'raw-addons' ),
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
			'show_excerpt',
			[
				'label'        => esc_html__( 'Short Description', 'raw-addons' ),
				'description'  => esc_html__( 'Shows the product’s short description as plain text.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'excerpt_length',
			[
				'label'       => esc_html__( 'Description Words', 'raw-addons' ),
				'description' => esc_html__( 'Maximum number of words from the short description.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 100,
				'default'     => 12,
				'condition'   => [ 'show_excerpt' => 'yes' ],
			]
		);

		$this->add_control(
			'show_cart',
			[
				'label'        => esc_html__( 'Add to Cart Button', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'cart_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to use WooCommerce’s own text, such as Add to cart.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Leave empty for the WooCommerce default', 'raw-addons' ),
				'condition'   => [ 'show_cart' => 'yes' ],
			]
		);

		$this->add_control(
			'cart_position',
			[
				'label'       => esc_html__( 'Button Position', 'raw-addons' ),
				'description' => esc_html__( 'Over Image on Hover falls back to In Content when the image is hidden.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'content',
				'options'     => [
					'content' => esc_html__( 'In Content', 'raw-addons' ),
					'hover'   => esc_html__( 'Over Image on Hover', 'raw-addons' ),
				],
				'condition'   => [ 'show_cart' => 'yes' ],
			]
		);

		$this->add_control(
			'show_quick_view',
			[
				'label'        => esc_html__( 'Quick View Button', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'Opens the product in a modal without leaving the page. Needs the Product Quick View widget left enabled on the settings screen — that is what ships the modal.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'quick_view_text',
			[
				'label'       => esc_html__( 'Quick View Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Quick View', 'raw-addons' ),
				'placeholder' => esc_html__( 'Leave empty for an icon-only button', 'raw-addons' ),
				'condition'   => [ 'show_quick_view' => 'yes' ],
			]
		);

		$this->add_control(
			'quick_view_icon',
			[
				'label'     => esc_html__( 'Quick View Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [ 'value' => 'fas fa-eye', 'library' => 'fa-solid' ],
				'condition' => [ 'show_quick_view' => 'yes' ],
			]
		);

		$this->add_control(
			'quick_view_position',
			[
				'label'     => esc_html__( 'Quick View Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'hover',
				'options'   => [
					'content' => esc_html__( 'In Content', 'raw-addons' ),
					'hover'   => esc_html__( 'Over Image on Hover', 'raw-addons' ),
				],
				'condition' => [ 'show_quick_view' => 'yes' ],
			]
		);

		$this->add_control(
			'show_wishlist',
			[
				'label'        => esc_html__( 'Wishlist Button', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'Saves the product to the visitor\'s wishlist. Needs the Wishlist widget left enabled on the settings screen — that is what ships the script.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'wishlist_icon',
			[
				'label'     => esc_html__( 'Wishlist Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [ 'value' => 'far fa-heart', 'library' => 'fa-regular' ],
				'condition' => [ 'show_wishlist' => 'yes' ],
			]
		);

		$this->add_control(
			'wishlist_icon_active',
			[
				'label'       => esc_html__( 'Saved Icon', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => 'fas fa-heart', 'library' => 'fa-solid' ],
				'description' => esc_html__( 'Shown once the product is on the list. Both icons are rendered and swapped in CSS, so the state can change without a round trip.', 'raw-addons' ),
				'condition'   => [ 'show_wishlist' => 'yes' ],
			]
		);

		$this->add_control(
			'wishlist_text',
			[
				'label'       => esc_html__( 'Wishlist Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Leave empty for an icon-only button', 'raw-addons' ),
				'condition'   => [ 'show_wishlist' => 'yes' ],
			]
		);

		$this->add_control(
			'wishlist_position',
			[
				'label'     => esc_html__( 'Wishlist Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'image',
				'options'   => [
					'image'   => esc_html__( 'On the Image', 'raw-addons' ),
					'content' => esc_html__( 'In Content', 'raw-addons' ),
				],
				'condition' => [ 'show_wishlist' => 'yes' ],
			]
		);

		$this->add_control(
			'show_compare',
			[
				'label'        => esc_html__( 'Compare Button', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'Adds the product to the compare table. Needs the Product Compare widget left enabled on the settings screen — that is what ships the script.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'compare_icon',
			[
				'label'     => esc_html__( 'Compare Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [ 'value' => 'fas fa-exchange-alt', 'library' => 'fa-solid' ],
				'condition' => [ 'show_compare' => 'yes' ],
			]
		);

		$this->add_control(
			'compare_icon_active',
			[
				'label'       => esc_html__( 'Added Icon', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => 'fas fa-check', 'library' => 'fa-solid' ],
				'description' => esc_html__( 'Shown once the product is in the table. Both icons are rendered and swapped in CSS, so the state can change without a round trip.', 'raw-addons' ),
				'condition'   => [ 'show_compare' => 'yes' ],
			]
		);

		$this->add_control(
			'compare_text',
			[
				'label'       => esc_html__( 'Compare Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Compare', 'raw-addons' ),
				'placeholder' => esc_html__( 'Leave empty for an icon-only button', 'raw-addons' ),
				'condition'   => [ 'show_compare' => 'yes' ],
			]
		);

		$this->add_control(
			'compare_position',
			[
				'label'     => esc_html__( 'Compare Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'content',
				'options'   => [
					'image'   => esc_html__( 'On the Image', 'raw-addons' ),
					'content' => esc_html__( 'In Content', 'raw-addons' ),
				],
				'condition' => [ 'show_compare' => 'yes' ],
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
					'{{WRAPPER}} .raw-addons-product-scope' => '--rpg-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab — every card part, in render order.
	 */
	protected function product_card_style_sections() {
		$this->style_card_section();
		$this->style_image_section();
		$this->style_badge_section();
		$this->style_category_section();
		$this->style_title_section();
		$this->style_rating_section();
		$this->style_price_section();
		$this->style_excerpt_section();
		$this->style_button_section();
		$this->style_quick_view_section();
		$this->style_wishlist_section();
	}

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
				'selector' => '{{WRAPPER}} .rpg-item',
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rpg-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'card_border', 'selector' => '{{WRAPPER}} .rpg-item' ]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rpg-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'card_tabs' );

		$this->start_controls_tab( 'card_tab_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .rpg-item' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'card_tab_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'card_shadow_hover', 'selector' => '{{WRAPPER}} .rpg-item:hover' ]
		);

		$this->add_control(
			'card_lift',
			[
				'label'      => esc_html__( 'Lift on Hover', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'  => [
					'{{WRAPPER}} .rpg-item:hover' => 'transform: translateY(-{{SIZE}}{{UNIT}});',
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
				'range'       => [ 'px' => [ 'min' => 100, 'max' => 700 ] ],
				'selectors'   => [
					'{{WRAPPER}} .rpg-thumb'     => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rpg-thumb img' => 'height: 100%; object-fit: cover;',
				],
				'description' => esc_html__( 'Leave empty to keep the image aspect ratio.', 'raw-addons' ),
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rpg-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .raw-addons-product-scope' => '--rpg-zoom: {{SIZE}};',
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
				'selectors'  => [ '{{WRAPPER}} .rpg-thumb' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_badge_section() {
		$this->start_controls_section(
			'sec_style_badge',
			[
				'label'      => esc_html__( 'Badges', 'raw-addons' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'conditions' => [
					'relation' => 'or',
					'terms'    => [
						[ 'name' => 'show_sale_badge', 'operator' => '===', 'value' => 'yes' ],
						[ 'name' => 'show_stock_badge', 'operator' => '===', 'value' => 'yes' ],
					],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'badge_typo', 'selector' => '{{WRAPPER}} .rpg-badge' ]
		);

		$this->add_control(
			'badge_sale_color',
			[
				'label'     => esc_html__( 'Sale Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-badge-sale' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'badge_sale_bg',
			[
				'label'     => esc_html__( 'Sale Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-badge-sale' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'badge_stock_color',
			[
				'label'     => esc_html__( 'Out of Stock Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-badge-stock' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'badge_stock_bg',
			[
				'label'     => esc_html__( 'Out of Stock Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-badge-stock' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'badge_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .rpg-badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'badge_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rpg-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'badge_offset',
			[
				'label'      => esc_html__( 'Offset', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-scope' => '--rpg-badge-offset: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_category_section() {
		$this->start_controls_section(
			'sec_style_category',
			[
				'label'     => esc_html__( 'Category', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_category' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'cat_typo', 'selector' => '{{WRAPPER}} .rpg-cat' ]
		);

		$this->add_control(
			'cat_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-cat, {{WRAPPER}} .rpg-cat a' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'cat_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-cat a:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'cat_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .rpg-cat' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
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
			[ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .rpg-title' ]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-title, {{WRAPPER}} .rpg-title a' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'title_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-title a:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'title_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .rpg-title' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_rating_section() {
		$this->start_controls_section(
			'sec_style_rating',
			[
				'label'     => esc_html__( 'Rating', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_rating' => 'yes' ],
			]
		);

		$this->add_control(
			'star_color',
			[
				'label'     => esc_html__( 'Star Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#f5a623',
				'selectors' => [ '{{WRAPPER}} .raw-addons-product-scope' => '--rpg-star: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'star_empty_color',
			[
				'label'     => esc_html__( 'Empty Star Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .raw-addons-product-scope' => '--rpg-star-empty: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'star_size',
			[
				'label'      => esc_html__( 'Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 30 ] ],
				'selectors'  => [ '{{WRAPPER}} .rpg-rating .star-rating' => 'font-size: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'rating_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .rpg-rating' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_price_section() {
		$this->start_controls_section(
			'sec_style_price',
			[
				'label'     => esc_html__( 'Price', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_price' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'price_typo', 'selector' => '{{WRAPPER}} .rpg-price' ]
		);

		$this->add_control(
			'price_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-price' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'price_del_color',
			[
				'label'     => esc_html__( 'Old Price Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-price del' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'price_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .rpg-price' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_excerpt_section() {
		$this->start_controls_section(
			'sec_style_excerpt',
			[
				'label'     => esc_html__( 'Short Description', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_excerpt' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'excerpt_typo', 'selector' => '{{WRAPPER}} .rpg-excerpt' ]
		);

		$this->add_control(
			'excerpt_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-excerpt' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'excerpt_spacing',
			[
				'label'      => esc_html__( 'Spacing Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .rpg-excerpt' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_button_section() {
		$this->start_controls_section(
			'sec_style_button',
			[
				'label'     => esc_html__( 'Add to Cart Button', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_cart' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'btn_typo', 'selector' => '{{WRAPPER}} .rpg-cart .button' ]
		);

		$this->start_controls_tabs( 'btn_tabs' );

		$this->start_controls_tab( 'btn_tab_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-cart .button' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-cart .button' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'btn_border', 'selector' => '{{WRAPPER}} .rpg-cart .button' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'btn_tab_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-cart .button:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-cart .button:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-cart .button:hover' => 'border-color: {{VALUE}};' ],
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
					'{{WRAPPER}} .rpg-cart .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .rpg-cart .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'btn_full_width',
			[
				'label'        => esc_html__( 'Full Width', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'selectors'    => [
					'{{WRAPPER}} .rpg-cart .button' => 'display: block; width: 100%; text-align: center;',
				],
				'condition'    => [ 'cart_position' => 'content' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * The card's quick-view button. The *modal* it opens is not styled here —
	 * there is one modal per page shared by every trigger, so it lives outside
	 * every widget wrapper and Elementor's selectors cannot reach it.
	 * @see src/sass/components/_quick-view-modal.scss
	 */
	protected function style_quick_view_section() {
		$this->start_controls_section(
			'sec_style_quick_view',
			[
				'label'     => esc_html__( 'Quick View Button', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_quick_view' => 'yes' ],
			]
		);

		$selector = '{{WRAPPER}} .raw-addons-product-scope .rpg-quick-view';

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'qv_typo', 'selector' => $selector ]
		);

		$this->add_responsive_control(
			'qv_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 48 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-scope' => '--rpg-qv-icon: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'qv_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'qv_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_qv' );

		$this->start_controls_tab( 'tab_qv_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'qv_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$selector          => 'color: {{VALUE}};',
					$selector . ' svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'qv_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $selector => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'qv_border', 'selector' => $selector ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_qv_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'qv_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$selector . ':hover'     => 'color: {{VALUE}};',
					$selector . ':hover svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'qv_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $selector . ':hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * The card's saved-list toggles.
	 *
	 * One section for both, because the wishlist heart and the compare button
	 * are the same markup with different icons — styling them apart would mean
	 * two identical sets of controls for no gain.
	 */
	protected function style_wishlist_section() {
		$this->start_controls_section(
			'sec_style_wishlist',
			[
				'label'      => esc_html__( 'Wishlist & Compare Buttons', 'raw-addons' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'conditions' => [
					'relation' => 'or',
					'terms'    => [
						[ 'name' => 'show_wishlist', 'operator' => '==', 'value' => 'yes' ],
						[ 'name' => 'show_compare', 'operator' => '==', 'value' => 'yes' ],
					],
				],
			]
		);

		$selector = '{{WRAPPER}} .raw-addons-product-scope .rpg-list-toggle';

		$this->add_responsive_control(
			'wl_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 48 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-scope' => '--rpg-list-icon: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'wl_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'wl_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_wl' );

		$this->start_controls_tab( 'tab_wl_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'wl_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$selector          => 'color: {{VALUE}};',
					$selector . ' svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'wl_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $selector => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_wl_saved', [ 'label' => esc_html__( 'Saved', 'raw-addons' ) ] );

		$this->add_control(
			'wl_color_active',
			[
				'label'       => esc_html__( 'Color', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => '#e0245e',
				'description' => esc_html__( 'Used once the product is on the list.', 'raw-addons' ),
				'selectors'   => [
					$selector . '.is-active'          => 'color: {{VALUE}};',
					$selector . '.is-active svg'      => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'wl_bg_active',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $selector . '.is-active' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}
}
