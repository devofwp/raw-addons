<?php
/**
 * WooCommerce helpers shared by every product widget.
 *
 * Everything here is pure — no controls, no echo except the editor notice — so
 * widgets, renderers and templates can all reach for the same logic instead of
 * each rebuilding the product query or the add-to-cart markup.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WooFns {

	/**
	 * Whether WooCommerce is available.
	 */
	public static function is_active(): bool {
		return class_exists( 'WooCommerce' );
	}

	/**
	 * Editor-only "WooCommerce is missing" placeholder.
	 *
	 * The frontend stays silent so a deactivated shop never leaks an admin
	 * message onto a live page.
	 */
	public static function inactive_notice(): void {
		if ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			return;
		}

		printf(
			'<div class="raw-addons-product-scope rpg-notice">%s</div>',
			esc_html__( 'WooCommerce is not active. Activate WooCommerce to use this widget.', 'raw-addons' )
		);
	}

	/**
	 * Builds a product query from the shared query controls.
	 *
	 * @param array $settings Widget settings.
	 *
	 * @return \WP_Query
	 */
	public static function product_query( array $settings ): \WP_Query {
		$limit  = ! empty( $settings['limit'] ) ? absint( $settings['limit'] ) : 8;
		$source = $settings['source'] ?? 'latest';

		$args = [
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'posts_per_page'      => $limit,
			'ignore_sticky_posts' => true,
			'tax_query'           => [], // phpcs:ignore WordPress.DB.SlowDBQuery
		];

		// Products hidden from the catalog should stay hidden.
		$args['tax_query'][] = [
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => [ 'exclude-from-catalog' ],
			'operator' => 'NOT IN',
		];

		if ( 'yes' === ( $settings['hide_out_of_stock'] ?? '' ) ) {
			$args['tax_query'][] = [
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => [ 'outofstock' ],
				'operator' => 'NOT IN',
			];
		}

		if ( 'manual' === $source ) {
			$ids = self::id_list( $settings['product_ids'] ?? [] );

			// An empty manual selection must show nothing, not the whole catalog.
			$args['post__in'] = $ids ? $ids : [ 0 ];
			$args['orderby']  = 'post__in';

			return new \WP_Query( $args );
		}

		self::apply_terms( $args, 'product_cat', $settings['category_ids'] ?? [] );
		self::apply_terms( $args, 'product_tag', $settings['tag_ids'] ?? [] );

		$exclude = self::id_list( $settings['exclude_ids'] ?? [] );
		if ( $exclude ) {
			$args['post__not_in'] = $exclude;
		}

		switch ( $source ) {
			case 'featured':
				$args['tax_query'][] = [
					'taxonomy' => 'product_visibility',
					'field'    => 'name',
					'terms'    => 'featured',
				];
				break;

			case 'on_sale':
				$on_sale = wc_get_product_ids_on_sale();
				// wc_get_product_ids_on_sale() returns [] when nothing is on sale;
				// post__in must stay non-empty or WP_Query ignores it entirely.
				$args['post__in'] = $on_sale ? $on_sale : [ 0 ];
				break;

			case 'best_selling':
				$args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'DESC';
				break;

			case 'top_rated':
				$args['meta_key'] = '_wc_average_rating'; // phpcs:ignore WordPress.DB.SlowDBQuery
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'DESC';
				break;
		}

		if ( ! in_array( $source, [ 'best_selling', 'top_rated' ], true ) ) {
			self::apply_orderby( $args, $settings );
		}

		if ( 'yes' === ( $settings['show_pagination'] ?? '' ) ) {
			$args['paged'] = max( 1, (int) ( get_query_var( 'paged' ) ?: get_query_var( 'page' ) ?: 1 ) );
		} elseif ( ! empty( $settings['offset'] ) ) {
			$args['offset'] = absint( $settings['offset'] );
		}

		if ( count( $args['tax_query'] ) > 1 ) {
			$args['tax_query']['relation'] = 'AND';
		}

		return new \WP_Query( $args );
	}

	/**
	 * Builds a product_cat term list from the category query controls.
	 *
	 * Two orderings are done in PHP rather than in the query:
	 *
	 * - `rand` — get_terms() has no random orderby.
	 * - `menu_order` — WooCommerce keeps the drag-and-drop order in the `order`
	 *   term meta, and asking WP_Term_Query to sort by that meta turns the meta
	 *   query into an INNER JOIN, which silently drops every category that has
	 *   never been reordered.
	 *
	 * @param array $settings Widget settings.
	 *
	 * @return \WP_Term[]
	 */
	public static function product_categories( array $settings ): array {
		if ( ! self::is_active() ) {
			return [];
		}

		$source  = $settings['source'] ?? 'all';
		$orderby = $settings['orderby'] ?? 'name';
		$limit   = isset( $settings['limit'] ) ? absint( $settings['limit'] ) : 0;
		$in_php  = in_array( $orderby, [ 'rand', 'menu_order' ], true );

		$args = [
			'taxonomy'   => 'product_cat',
			'hide_empty' => 'yes' === ( $settings['hide_empty'] ?? 'yes' ),
			'order'      => 'DESC' === ( $settings['order'] ?? 'ASC' ) ? 'DESC' : 'ASC',
			'orderby'    => $in_php ? 'name' : $orderby,
		];

		switch ( $source ) {
			case 'manual':
				$ids = self::id_list( $settings['term_ids'] ?? [] );

				// An empty manual selection must show nothing, not everything.
				$args['include'] = $ids ? $ids : [ 0 ];

				if ( ! $in_php ) {
					$args['orderby'] = 'include';
				}
				break;

			case 'top_level':
				$args['parent'] = 0;
				break;

			case 'child_of':
				$parent = self::id_list( $settings['parent_id'] ?? [] );
				// Without a parent chosen there is no meaningful subset to show.
				$args['parent'] = $parent ? $parent[0] : -1;
				break;
		}

		$exclude = self::id_list( $settings['exclude_term_ids'] ?? [] );
		if ( $exclude ) {
			$args['exclude'] = $exclude;
		}

		// Sorting in PHP means the whole set has to come back before it can be
		// cut down, so only the DB orderings get to use `number`.
		if ( $limit && ! $in_php ) {
			$args['number'] = $limit;
		}

		$terms = get_terms( $args );

		if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
			return [];
		}

		if ( 'rand' === $orderby ) {
			shuffle( $terms );
		} elseif ( 'menu_order' === $orderby ) {
			usort(
				$terms,
				static function ( $a, $b ) {
					return (int) get_term_meta( $a->term_id, 'order', true ) <=> (int) get_term_meta( $b->term_id, 'order', true );
				}
			);

			if ( 'DESC' === $args['order'] ) {
				$terms = array_reverse( $terms );
			}
		}

		if ( $limit && $in_php ) {
			$terms = array_slice( $terms, 0, $limit );
		}

		return $terms;
	}

	/**
	 * The category thumbnail, falling back to WooCommerce's placeholder.
	 *
	 * @param \WP_Term $term        Product category term.
	 * @param string   $size        Registered image size.
	 * @param bool     $placeholder Whether a category with no image gets one.
	 * @param array    $attr        Image attributes.
	 *
	 * @return string Image HTML, empty when there is nothing to show.
	 */
	public static function category_image( $term, string $size = 'woocommerce_thumbnail', bool $placeholder = true, array $attr = [] ): string {
		$thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );

		if ( $thumb_id ) {
			return (string) wp_get_attachment_image( $thumb_id, $size, false, $attr );
		}

		return $placeholder ? (string) wc_placeholder_img( $size, $attr ) : '';
	}

	/**
	 * Translates the orderby control into WP_Query arguments. Price, popularity
	 * and rating are meta lookups rather than plain columns.
	 *
	 * @param array $args     Query args, by reference.
	 * @param array $settings Widget settings.
	 */
	private static function apply_orderby( array &$args, array $settings ): void {
		$orderby = $settings['orderby'] ?? 'date';
		$order   = 'ASC' === ( $settings['order'] ?? 'DESC' ) ? 'ASC' : 'DESC';

		switch ( $orderby ) {
			case 'price':
				$args['meta_key'] = '_price'; // phpcs:ignore WordPress.DB.SlowDBQuery
				$args['orderby']  = 'meta_value_num';
				break;

			case 'popularity':
				$args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery
				$args['orderby']  = 'meta_value_num';
				break;

			case 'rating':
				$args['meta_key'] = '_wc_average_rating'; // phpcs:ignore WordPress.DB.SlowDBQuery
				$args['orderby']  = 'meta_value_num';
				break;

			case 'rand':
				$args['orderby'] = 'rand';
				break;

			default:
				$args['orderby'] = $orderby;
		}

		$args['order'] = $order;
	}

	/**
	 * Adds a term filter to the query when ids were selected.
	 *
	 * @param array  $args     Query args, by reference.
	 * @param string $taxonomy Taxonomy name.
	 * @param mixed  $ids      Selected term ids.
	 */
	private static function apply_terms( array &$args, string $taxonomy, $ids ): void {
		$ids = self::id_list( $ids );

		if ( ! $ids ) {
			return;
		}

		$args['tax_query'][] = [
			'taxonomy' => $taxonomy,
			'field'    => 'term_id',
			'terms'    => $ids,
		];
	}

	/**
	 * Normalises a select2 value — which may arrive as an array or a comma
	 * separated string — into a list of positive integers.
	 *
	 * @param mixed $value Raw control value.
	 *
	 * @return int[]
	 */
	public static function id_list( $value ): array {
		if ( is_string( $value ) ) {
			$value = explode( ',', $value );
		}

		if ( ! is_array( $value ) ) {
			return [];
		}

		return array_values( array_filter( array_map( 'absint', $value ) ) );
	}

	/**
	 * The sale / out-of-stock badges a product should show.
	 *
	 * @param array       $settings Widget settings.
	 * @param \WC_Product $product  Product object.
	 *
	 * @return array[] Each entry is [ 'class' => string, 'label' => string ].
	 */
	public static function badges( array $settings, $product ): array {
		$badges = [];

		if ( 'yes' === ( $settings['show_sale_badge'] ?? '' ) && $product->is_on_sale() ) {
			$label = $settings['sale_text'] ?? __( 'Sale', 'raw-addons' );

			if ( 'percent' === ( $settings['badge_type'] ?? 'text' ) ) {
				$regular = (float) $product->get_regular_price();
				$sale    = (float) $product->get_price();

				// Variable products carry no top-level price pair; fall back to
				// the text label instead of printing a nonsense 0%.
				if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
					$label = '-' . round( ( ( $regular - $sale ) / $regular ) * 100 ) . '%';
				}
			}

			$badges[] = [ 'class' => 'rpg-badge-sale', 'label' => $label ];
		}

		if ( 'yes' === ( $settings['show_stock_badge'] ?? '' ) && ! $product->is_in_stock() ) {
			$badges[] = [
				'class' => 'rpg-badge-stock',
				'label' => $settings['stock_text'] ?? __( 'Out of Stock', 'raw-addons' ),
			];
		}

		return $badges;
	}

	/**
	 * Rebuilds WooCommerce's loop add-to-cart link so the ajax handler, the
	 * variable-product redirect and the `woocommerce_loop_add_to_cart_link`
	 * filter all keep working outside the shop loop.
	 *
	 * @param \WC_Product $product Product object.
	 * @param string      $text    Custom label, empty for the WooCommerce default.
	 *
	 * @return string Button HTML.
	 */
	public static function add_to_cart_link( $product, string $text = '' ): string {
		$purchasable = $product->is_purchasable() && $product->is_in_stock();

		$classes = [ 'button', 'product_type_' . $product->get_type() ];

		if ( $purchasable ) {
			$classes[] = 'add_to_cart_button';
		}
		if ( $purchasable && $product->supports( 'ajax_add_to_cart' ) ) {
			$classes[] = 'ajax_add_to_cart';
		}

		$args = [
			'quantity'   => 1,
			'class'      => implode( ' ', $classes ),
			'attributes' => [
				'data-product_id'  => $product->get_id(),
				'data-product_sku' => $product->get_sku(),
				'aria-label'       => $product->add_to_cart_description(),
				'rel'              => 'nofollow',
			],
		];

		$label = $text ? $text : $product->add_to_cart_text();

		return apply_filters(
			'woocommerce_loop_add_to_cart_link',
			sprintf(
				'<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
				esc_url( $product->add_to_cart_url() ),
				esc_attr( $args['quantity'] ),
				esc_attr( $args['class'] ),
				wc_implode_html_attributes( $args['attributes'] ),
				esc_html( $label )
			),
			$product,
			$args
		);
	}
}
