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
	 * Editor-only placeholder. The frontend stays silent so a misconfigured
	 * widget never leaks an admin message onto a live page.
	 *
	 * @param string $message Message to show while editing.
	 */
	public static function editor_notice( string $message ): void {
		if ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			return;
		}

		printf(
			'<div class="raw-addons-product-scope rpg-notice">%s</div>',
			esc_html( $message )
		);
	}

	/**
	 * Editor-only "WooCommerce is missing" placeholder.
	 */
	public static function inactive_notice(): void {
		self::editor_notice(
			__( 'WooCommerce is not active. Activate WooCommerce to use this widget.', 'raw-addons' )
		);
	}

	/**
	 * Editor-only "nothing to render" placeholder for the single-product
	 * widgets, whose `current` source resolves to nothing on a page that is
	 * not a product — the Elementor canvas included.
	 */
	public static function no_product_notice(): void {
		self::editor_notice(
			__( 'No product to show. Choose a product, or place this widget where a product is being displayed.', 'raw-addons' )
		);
	}

	/**
	 * The single product a widget should render.
	 *
	 * Shared by every single-product widget (add to cart, product data, images,
	 * tabs, …) so they all resolve `product_source` / `product_id` the same way.
	 *
	 * `current` deliberately returns nothing outside a product context rather
	 * than guessing: in the Elementor canvas `get_the_ID()` is the page being
	 * edited, and silently adding *some* product to the layout would be worse
	 * than an editor notice.
	 *
	 * @param array $settings Widget settings.
	 *
	 * @return \WC_Product|null
	 */
	public static function resolve_product( array $settings ) {
		if ( ! self::is_active() ) {
			return null;
		}

		if ( 'manual' === ( $settings['product_source'] ?? 'manual' ) ) {
			$ids = self::id_list( $settings['product_id'] ?? [] );

			if ( ! $ids ) {
				return null;
			}

			$product = wc_get_product( $ids[0] );

			return $product instanceof \WC_Product ? $product : null;
		}

		// Inside the loop, or on a single product page, WooCommerce has already
		// put the product in the global.
		if ( isset( $GLOBALS['product'] ) && $GLOBALS['product'] instanceof \WC_Product ) {
			return $GLOBALS['product'];
		}

		$id = get_the_ID();

		if ( ! $id || 'product' !== get_post_type( $id ) ) {
			return null;
		}

		$product = wc_get_product( $id );

		return $product instanceof \WC_Product ? $product : null;
	}

	/**
	 * Runs a callback with `$product` and `$post` pointing at the given product.
	 *
	 * WooCommerce's own single-product templates — the variation form, the
	 * grouped table, the tabs — read the globals rather than taking arguments,
	 * so a widget that renders one outside a product page has to stand the
	 * globals up first and put them back afterwards. Every single-product
	 * widget needs this, so it lives here rather than in one template.
	 *
	 * @param \WC_Product $product  Product to make current.
	 * @param callable    $callback Receives the product.
	 */
	public static function with_product( $product, callable $callback ): void {
		$prev_product = $GLOBALS['product'] ?? null;
		$prev_post    = $GLOBALS['post'] ?? null;

		$GLOBALS['product'] = $product;

		$product_post = get_post( $product->get_id() );

		if ( $product_post instanceof \WP_Post ) {
			$GLOBALS['post'] = $product_post;
			setup_postdata( $product_post );
		}

		try {
			$callback( $product );
		} finally {
			$GLOBALS['product'] = $prev_product;
			$GLOBALS['post']    = $prev_post;

			// wp_reset_postdata() restores from the main query, which is the
			// wrong thing when this widget was itself rendered inside another
			// loop — so re-run setup_postdata() on what was actually current
			// and only fall back to the main query when there was nothing.
			if ( $prev_post instanceof \WP_Post ) {
				setup_postdata( $prev_post );
			} else {
				wp_reset_postdata();
			}
		}
	}

	/**
	 * Runs a callback with the globals `comments_template()` needs, and puts
	 * them all back.
	 *
	 * WordPress's `comments_template()` was written for a theme rendering the
	 * one post the main query is on, and it takes several liberties that a
	 * widget cannot leave behind:
	 *
	 * - It **returns immediately** unless `is_single() || is_page() ||
	 *   $withcomments`. On an Elementor page the second is true, but in a
	 *   template part, a shop archive or a header it is not — so the global
	 *   `$withcomments` (WordPress's own escape hatch, and the reason it
	 *   exists) is set for the duration.
	 * - It **overwrites `$wp_query->comments`**, `comment_count`,
	 *   `max_num_comment_pages` and `comments_by_type` with the *product's*
	 *   comments. On a page that has comments of its own, leaving that in place
	 *   would give the page's comment template the product's reviews.
	 * - It can **set the `cpage` query var** and flip `$overridden_cpage`,
	 *   which changes comment pagination links for the rest of the request.
	 *
	 * It also `require`s the template rather than `require_once`ing it, so two
	 * widgets on one page both render — that part needs no help.
	 *
	 * Shared because the Reviews widget and the Product Tabs widget both end up
	 * calling `comments_template()`, and getting this wrong is silent: the
	 * reviews simply do not appear, or somebody else's comments do.
	 *
	 * @param \WC_Product $product  Product whose reviews are wanted.
	 * @param callable    $callback Receives the product.
	 */
	public static function with_product_comments( $product, callable $callback ): void {
		global $wp_query, $withcomments, $overridden_cpage;

		$prev_withcomments = $withcomments;
		$prev_overridden   = $overridden_cpage;
		$prev_cpage        = get_query_var( 'cpage' );

		$has_query      = $wp_query instanceof \WP_Query;
		$prev_comments  = $has_query ? $wp_query->comments : null;
		$prev_count     = $has_query ? $wp_query->comment_count : null;
		$prev_max_pages = $has_query ? $wp_query->max_num_comment_pages : null;
		$prev_by_type   = $has_query ? $wp_query->comments_by_type : null;

		$withcomments = true;

		try {
			self::with_product( $product, $callback );
		} finally {
			$withcomments     = $prev_withcomments;
			$overridden_cpage = $prev_overridden;

			set_query_var( 'cpage', $prev_cpage );

			if ( $has_query ) {
				$wp_query->comments               = $prev_comments;
				$wp_query->comment_count          = $prev_count;
				$wp_query->max_num_comment_pages  = $prev_max_pages;
				$wp_query->comments_by_type       = $prev_by_type;
			}
		}
	}

	/**
	 * Whether WooCommerce's review comments template will actually be used.
	 *
	 * `WC_Template_Loader` only registers its `comments_template` filter when
	 * the active theme declares WooCommerce support (or is a block theme). On a
	 * theme that does neither, `comments_template()` falls through to the
	 * theme's own `comments.php` — which renders blog comments, not reviews.
	 * A widget rendering reviews has to check and, if necessary, add the filter
	 * itself for the length of the render.
	 */
	public static function reviews_template_hooked(): bool {
		return class_exists( '\WC_Template_Loader' )
			&& false !== has_filter( 'comments_template', [ '\WC_Template_Loader', 'comments_template_loader' ] );
	}

	/**
	 * Builds a product query from the shared query controls.
	 *
	 * @param array $settings Widget settings.
	 *
	 * @return \WP_Query
	 */
	public static function product_query( array $settings ): \WP_Query {
		return new \WP_Query( self::product_query_args( $settings ) );
	}

	/**
	 * The same query as arguments rather than a WP_Query.
	 *
	 * Split out so the ajax filter handler can take these args, narrow them
	 * with the visitor's filter choices and run the query itself — instead of
	 * re-deriving a product query that already exists here.
	 *
	 * @param array $settings Widget settings.
	 *
	 * @return array WP_Query arguments.
	 */
	public static function product_query_args( array $settings ): array {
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

			return $args;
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

		return $args;
	}

	/**
	 * The product ids WooCommerce considers related to, upsold from or
	 * cross-sold with a product.
	 *
	 * Three quite different mechanisms behind one control:
	 *
	 * - **related** — `wc_get_related_products()`, which matches on shared
	 *   categories and tags, caches in a day-long transient, asks the data
	 *   store for `$limit + 10` rows and **shuffles** the result by default.
	 *   So it returns *more* than the limit and in a random order; slicing is
	 *   the caller's job, which is why it happens here.
	 * - **upsell / cross_sell** — plain id lists the shop owner picked in the
	 *   product editor, already in the order they dragged them into.
	 *
	 * Note that WooCommerce's own cross-sell display works from the *cart*, not
	 * from a product — that is what the Cart Page widget renders. This is the
	 * per-product reading of the same field, which is what a single-product
	 * widget can offer.
	 *
	 * @param \WC_Product $product  Product to relate from.
	 * @param string      $relation `related`, `upsell` or `cross_sell`.
	 * @param int         $limit    Maximum ids to return.
	 *
	 * @return int[]
	 */
	public static function relation_ids( $product, string $relation, int $limit ): array {
		$limit = max( 1, $limit );

		switch ( $relation ) {
			case 'upsell':
				$ids = $product->get_upsell_ids();
				break;

			case 'cross_sell':
				$ids = $product->get_cross_sell_ids();
				break;

			default:
				// The int cast is not decoration: wc_get_related_products()
				// logs an error and bails when the limit is not an integer,
				// and Elementor number controls hand over strings.
				$ids = wc_get_related_products( (int) $product->get_id(), $limit, [] );
				break;
		}

		$ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $ids ) ) ) );

		// The source product must never appear in its own related list. It is
		// excluded by wc_get_related_products() but not by the id fields, where
		// nothing stops an editor from picking the product itself.
		$ids = array_diff( $ids, [ (int) $product->get_id() ] );

		return array_slice( array_values( $ids ), 0, $limit );
	}

	/**
	 * Query args for an explicit id list, with the shared visibility rules.
	 *
	 * Built on product_query_args() so hidden-from-catalog products and the
	 * "hide out of stock" switch behave exactly as they do in the grid, rather
	 * than being re-derived here.
	 *
	 * `source => manual` pins the results to `post__in` order, which is the
	 * right default: for upsells that is the order the shop owner dragged them
	 * into, and for related products it is whatever WooCommerce's shuffle
	 * produced. An explicit `orderby` overrides it.
	 *
	 * @param int[] $ids      Product ids, in the order they should appear.
	 * @param array $settings Widget settings — `limit`, `orderby`, `order`,
	 *                        `hide_out_of_stock`.
	 *
	 * @return array WP_Query arguments.
	 */
	public static function id_list_query_args( array $ids, array $settings ): array {
		$args = self::product_query_args(
			array_merge(
				$settings,
				[
					'source'      => 'manual',
					'product_ids' => $ids,
				]
			)
		);

		if ( ! empty( $settings['orderby'] ) && 'default' !== $settings['orderby'] ) {
			self::apply_orderby( $args, $settings );
		}

		return $args;
	}

	/**
	 * Narrows an existing set of query args with a visitor's filter choices.
	 *
	 * Every clause here *narrows* — it is added alongside whatever the widget's
	 * own query controls already set, never in place of it. A widget scoped to
	 * one category stays scoped to it no matter what the visitor picks, which
	 * is the whole point of having both.
	 *
	 * The filter values arrive from the browser, so nothing here is trusted:
	 * ids become integers, slugs become sanitised keys, prices become floats,
	 * and unknown taxonomies are dropped. The args being narrowed came from
	 * product_query_args(), which hardcodes `post_type` and `post_status` — so
	 * no filter value can widen the query beyond published products.
	 *
	 * @param array $args    Query args, by reference.
	 * @param array $filters Raw filter values from the request.
	 */
	public static function apply_product_filters( array &$args, array $filters ): void {
		$args['tax_query']  = $args['tax_query'] ?? []; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_query'] = $args['meta_query'] ?? []; // phpcs:ignore WordPress.DB.SlowDBQuery

		// -- Categories ------------------------------------------------------
		$cats = self::id_list( $filters['categories'] ?? [] );
		if ( $cats ) {
			$args['tax_query'][] = [
				'taxonomy' => 'product_cat',
				'field'    => 'term_id',
				'terms'    => $cats,
			];
		}

		// -- Attributes ------------------------------------------------------
		// One clause per attribute taxonomy: OR within an attribute (any of the
		// chosen sizes), AND between attributes (that size *and* that colour).
		$attributes = $filters['attributes'] ?? [];
		if ( is_array( $attributes ) ) {
			foreach ( $attributes as $taxonomy => $slugs ) {
				$taxonomy = sanitize_key( $taxonomy );
				$slugs    = array_values( array_filter( array_map( 'sanitize_title', (array) $slugs ) ) );

				if ( ! $slugs || ! taxonomy_exists( $taxonomy ) ) {
					continue;
				}

				$args['tax_query'][] = [
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => $slugs,
					'operator' => 'IN',
				];
			}
		}

		// -- Price -----------------------------------------------------------
		//
		// `_price` is stored once per variation on a variable product's parent,
		// so a BETWEEN matches when *any* of its prices falls in range — which
		// is what a shopper means by "show me things in this price bracket".
		$min = isset( $filters['min_price'] ) && '' !== $filters['min_price'] ? (float) $filters['min_price'] : null;
		$max = isset( $filters['max_price'] ) && '' !== $filters['max_price'] ? (float) $filters['max_price'] : null;

		if ( null !== $min && null !== $max && $min > $max ) {
			[ $min, $max ] = [ $max, $min ];
		}

		if ( null !== $min || null !== $max ) {
			$clause = [ 'key' => '_price', 'type' => 'NUMERIC' ];

			if ( null !== $min && null !== $max ) {
				$clause['value']   = [ $min, $max ];
				$clause['compare'] = 'BETWEEN';
			} elseif ( null !== $min ) {
				$clause['value']   = $min;
				$clause['compare'] = '>=';
			} else {
				$clause['value']   = $max;
				$clause['compare'] = '<=';
			}

			$args['meta_query'][] = $clause;
		}

		// -- Rating ----------------------------------------------------------
		$rating = isset( $filters['rating'] ) ? (int) $filters['rating'] : 0;
		if ( $rating > 0 && $rating <= 5 ) {
			$args['meta_query'][] = [
				'key'     => '_wc_average_rating',
				'value'   => $rating,
				'type'    => 'DECIMAL',
				'compare' => '>=',
			];
		}

		// -- Stock / sale ----------------------------------------------------
		if ( ! empty( $filters['in_stock'] ) ) {
			$args['tax_query'][] = [
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => [ 'outofstock' ],
				'operator' => 'NOT IN',
			];
		}

		if ( ! empty( $filters['on_sale'] ) ) {
			// wc_get_product_ids_on_sale() returns [] when nothing is on sale,
			// and an empty post__in is ignored by WP_Query rather than matching
			// nothing — so it has to become [0].
			self::intersect_post_in( $args, wc_get_product_ids_on_sale() );
		}

		// -- Search ----------------------------------------------------------
		$search = isset( $filters['search'] ) ? sanitize_text_field( $filters['search'] ) : '';
		if ( '' !== $search ) {
			$args['s'] = $search;
		}

		// -- Ordering --------------------------------------------------------
		//
		// An explicit choice always wins, including over the `post__in` order a
		// manual selection sets: someone who picks "price, low to high" means
		// it, whatever the widget's own default ordering was.
		if ( ! empty( $filters['orderby'] ) ) {
			self::apply_orderby(
				$args,
				[
					'orderby' => sanitize_key( $filters['orderby'] ),
					'order'   => 'ASC' === strtoupper( (string) ( $filters['order'] ?? '' ) ) ? 'ASC' : 'DESC',
				]
			);
		}

		// -- Paging ----------------------------------------------------------
		if ( ! empty( $filters['paged'] ) ) {
			$args['paged'] = max( 1, (int) $filters['paged'] );
			unset( $args['offset'] ); // offset and paged cannot both apply.
		}

		if ( count( $args['tax_query'] ) > 1 ) {
			$args['tax_query']['relation'] = 'AND';
		}

		if ( ! $args['meta_query'] ) {
			unset( $args['meta_query'] );
		}
	}

	/**
	 * Intersects an existing `post__in` with another id list.
	 *
	 * Overwriting would silently widen the query — a widget restricted to a
	 * manual selection would start showing everything on sale the moment the
	 * visitor ticked "on sale".
	 *
	 * @param array $args Query args, by reference.
	 * @param array $ids  Ids to intersect with.
	 */
	public static function intersect_post_in( array &$args, array $ids ): void {
		$ids = array_values( array_filter( array_map( 'absint', $ids ) ) );

		if ( ! empty( $args['post__in'] ) ) {
			$ids = array_values( array_intersect( $args['post__in'], $ids ) );
		}

		// Empty means "nothing matched", which WP_Query only honours as [0].
		$args['post__in'] = $ids ? $ids : [ 0 ];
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

	// -------------------------------------------------------------------------
	// Cart
	//
	// The pieces below are deliberately settings-independent, because they are
	// re-rendered by WooCommerce's cart-fragment ajax — a request that knows
	// nothing about which widget asked for them. See cart_fragments().
	// -------------------------------------------------------------------------

	/**
	 * Whether the cart object exists yet.
	 *
	 * WooCommerce builds the cart on `wp_loaded`, and only for frontend
	 * requests — so under wp-cli, and early in the request, WC()->cart is null
	 * and every call on it is a fatal.
	 */
	public static function has_cart(): bool {
		return self::is_active() && ! empty( WC()->cart );
	}

	/**
	 * Number of items in the cart.
	 */
	public static function cart_count(): int {
		return self::has_cart() ? (int) WC()->cart->get_cart_contents_count() : 0;
	}

	/**
	 * The cart count, marked up exactly as the mini cart renders it.
	 *
	 * `is-empty` is a class rather than a hidden element because the widget's
	 * "hide when empty" control has to work on markup this method produced
	 * without knowing the control existed — so the decision is left to CSS.
	 */
	public static function cart_count_html(): string {
		$count = self::cart_count();

		return sprintf(
			'<span class="rct-count%s">%s</span>',
			$count ? '' : ' is-empty',
			esc_html( number_format_i18n( $count ) )
		);
	}

	/**
	 * The cart subtotal, marked up exactly as the mini cart renders it.
	 */
	public static function cart_subtotal_html(): string {
		$subtotal = self::has_cart() ? WC()->cart->get_cart_subtotal() : '';

		return '<span class="rct-subtotal">' . wp_kses_post( $subtotal ) . '</span>';
	}

	/**
	 * WooCommerce's own mini cart body — item list, subtotal, buttons.
	 *
	 * Guarded on both counts that can be false outside a normal frontend
	 * request: `WC()->cart` is built on `wp_loaded` for frontend requests only,
	 * and `woocommerce_mini_cart()` lives in wc-template-functions.php, which
	 * is included at the same point. Under wp-cli — the headless render
	 * harness — neither is there, and calling straight through would be a
	 * fatal that looks exactly like a broken widget.
	 *
	 * Shared by the mini cart and the side cart, which render the same body in
	 * different chrome.
	 *
	 * @return string Markup, empty when there is no cart to render.
	 */
	public static function mini_cart_html(): string {
		if ( ! self::has_cart() || ! function_exists( 'woocommerce_mini_cart' ) ) {
			return '';
		}

		ob_start();
		woocommerce_mini_cart();

		return (string) ob_get_clean();
	}

	/**
	 * Adds the mini cart's own pieces to WooCommerce's cart fragments.
	 *
	 * WooCommerce already ships `div.widget_shopping_cart_content` as a
	 * built-in fragment, so the cart *body* refreshes for free just by using
	 * that class. Only the count and the subtotal in the toggle need adding
	 * here.
	 *
	 * Registered unconditionally (see Hooks\FilterHooks) because the ajax
	 * request that rebuilds fragments renders no page and therefore cannot
	 * know whether a mini cart was on it. Two extra spans in that response is
	 * the price of the count staying correct.
	 *
	 * @param array $fragments Selector => HTML.
	 *
	 * @return array
	 */
	public static function cart_fragments( $fragments ): array {
		$fragments = is_array( $fragments ) ? $fragments : [];

		if ( ! self::has_cart() ) {
			return $fragments;
		}

		// Keyed on the family scope class, not on any one widget, so every
		// cart widget — mini cart, side cart, whatever comes next — is covered
		// by these two entries without touching this method again.
		$fragments['.raw-addons-cart-scope .rct-count']    = self::cart_count_html();
		$fragments['.raw-addons-cart-scope .rct-subtotal'] = self::cart_subtotal_html();

		return $fragments;
	}

	// -------------------------------------------------------------------------
	// Shortcode pages
	//
	// The "styler" widgets (cart, checkout, my account) all do the same thing:
	// render one of WooCommerce's own page shortcodes inside a wrapper they can
	// style. The rendering is shared here so each widget is only its layout and
	// its controls.
	// -------------------------------------------------------------------------

	/**
	 * Renders one of WooCommerce's page shortcodes, guarded.
	 *
	 * The cart is required for all three of WooCommerce's page shortcodes, and
	 * not only the two that obviously use it: cart and checkout dereference
	 * `WC()->cart` immediately, and `WC_Shortcode_My_Account::output()` opens
	 * with `if ( is_null( WC()->cart ) ) { return; }` of its own. WooCommerce
	 * builds the cart on `wp_loaded` for frontend requests only, so under
	 * wp-cli — the headless render harness — there is none, and calling
	 * straight through is a fatal rather than an empty page.
	 *
	 * (This method briefly took a `$needs_cart` argument, added with the cart
	 * widget on the assumption that my account would not need one. It does.
	 * Removed rather than left as a parameter nobody would ever pass.)
	 *
	 * `do_shortcode()` rather than `WC_Shortcode_Cart::output()` directly, so
	 * anything filtering the shortcode — a currency switcher, a translation
	 * plugin — still gets its turn.
	 *
	 * @param string $tag Shortcode tag, e.g. `woocommerce_cart`.
	 *
	 * @return string Markup, empty when there is nothing that can be rendered.
	 */
	public static function page_shortcode_html( string $tag ): string {
		if ( ! self::is_active() || ! shortcode_exists( $tag ) || ! self::has_cart() ) {
			return '';
		}

		return (string) do_shortcode( '[' . $tag . ']' );
	}

	/**
	 * Editor-only "there is no cart on this request" placeholder.
	 *
	 * Distinct from inactive_notice(): WooCommerce is switched on, the request
	 * simply has no cart to show — which in practice means the widget is being
	 * previewed somewhere the session was never built.
	 */
	public static function no_cart_notice(): void {
		self::editor_notice(
			__( 'The cart could not be loaded on this request. It will render normally on the front end.', 'raw-addons' )
		);
	}

	/**
	 * The attributes a quick-view trigger needs, as one escaped string.
	 *
	 * Both places that can open the modal — the Quick View widget and the
	 * optional button on the product card — emit exactly these, because the JS
	 * finds triggers by `[data-rqv-product]` and reads the endpoint and the
	 * nonce off the element it was clicked on. Keeping that contract in one
	 * method means the two cannot drift apart.
	 *
	 * @param int $product_id Product to preview.
	 *
	 * @return string Ready to drop into a tag.
	 */
	public static function quick_view_attrs( int $product_id ): string {
		return sprintf(
			'data-rqv-product="%s" data-rqv-ajax="%s" data-rqv-action="%s" data-rqv-nonce="%s" data-rqv-close-label="%s"',
			esc_attr( $product_id ),
			esc_url( admin_url( 'admin-ajax.php' ) ),
			esc_attr( \RawAddons\Ajax\QuickViewAjax::ACTION ),
			esc_attr( wp_create_nonce( RawAddons()->nonceText ) ),
			// The modal is built in JavaScript, which has no access to the
			// translations — so its one piece of user-facing text rides along
			// with the trigger instead of being hardcoded English.
			esc_attr__( 'Close', 'raw-addons' )
		);
	}

	/**
	 * Rebuilds WooCommerce's loop add-to-cart link so the ajax handler, the
	 * variable-product redirect and the `woocommerce_loop_add_to_cart_link`
	 * filter all keep working outside the shop loop.
	 *
	 * @param \WC_Product $product Product object.
	 * @param string      $text    Custom label, empty for the WooCommerce default.
	 * @param array       $extra   Optional. `class` — extra classes for the anchor.
	 *                             `icon` — icon HTML. `icon_position` — before|after.
	 *                             `quantity` — initial data-quantity. Omitting all of
	 *                             these produces exactly the markup the card widgets
	 *                             have always emitted.
	 *
	 * @return string Button HTML.
	 */
	public static function add_to_cart_link( $product, string $text = '', array $extra = [] ): string {
		$purchasable = $product->is_purchasable() && $product->is_in_stock();

		$classes = [ 'button', 'product_type_' . $product->get_type() ];

		if ( $purchasable ) {
			$classes[] = 'add_to_cart_button';
		}
		if ( $purchasable && $product->supports( 'ajax_add_to_cart' ) ) {
			$classes[] = 'ajax_add_to_cart';
		}
		if ( ! empty( $extra['class'] ) ) {
			$classes = array_merge( $classes, explode( ' ', (string) $extra['class'] ) );
		}

		$args = [
			'quantity'   => max( 1, absint( $extra['quantity'] ?? 1 ) ),
			'class'      => implode( ' ', $classes ),
			'attributes' => [
				'data-product_id'  => $product->get_id(),
				'data-product_sku' => $product->get_sku(),
				'aria-label'       => $product->add_to_cart_description(),
				'rel'              => 'nofollow',
			],
		];

		$label = $text ? $text : $product->add_to_cart_text();
		$icon  = (string) ( $extra['icon'] ?? '' );

		// Without an icon the label stays a bare escaped string, so the card
		// widgets keep emitting byte-identical markup.
		if ( '' !== $icon ) {
			$inner = '<span class="rpg-cart-icon">' . $icon . '</span>';
			$inner = 'after' === ( $extra['icon_position'] ?? 'before' )
				? '<span class="rpg-cart-label">' . esc_html( $label ) . '</span>' . $inner
				: $inner . '<span class="rpg-cart-label">' . esc_html( $label ) . '</span>';
		} else {
			$inner = esc_html( $label );
		}

		return apply_filters(
			'woocommerce_loop_add_to_cart_link',
			sprintf(
				'<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
				esc_url( $product->add_to_cart_url() ),
				esc_attr( $args['quantity'] ),
				esc_attr( $args['class'] ),
				wc_implode_html_attributes( $args['attributes'] ),
				$inner
			),
			$product,
			$args
		);
	}
}
