<?php

namespace RawAddons\Modules;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
use WP_Query;

/**
 * Handles building and executing custom post queries.
 */
class PostQuery {

	/**
	 * Post Data store.
	 *
	 * @var self::$data
	 */
	private static $data;

	/**
	 * Make WP_Query
	 *
	 * @param array $data Data used to build the query.
	 *
	 * @return \WP_Query
	 */
	public static function query( array $data ): WP_Query {
		self::$data = $data;
		$post_type  = self::$data['post_type'] ?? [];
		if ( is_archive() && ( $post_type === 'current_query' || ( is_array( $post_type ) && in_array( 'current_query', $post_type, true ) ) ) ) {
			return $GLOBALS['wp_query'];
		}

		if ( ! has_filter( 'posts_orderby', [ __CLASS__, 'sticky_first_orderby' ] ) ) {
			add_filter( 'posts_orderby', [ __CLASS__, 'sticky_first_orderby' ], 10, 2 );
		}
		$query = new WP_Query( self::prepare_query_args() );
		// Remember what this widget shows, for later widgets with "Avoid duplicates".
		self::remember( $query );

		return $query;
	}

	/**
	 * Record the posts a widget shows, so later widgets with "Avoid duplicates" leave them out.
	 * Public for post widgets that build their own WP_Query (Post Slider, Pro Post Flex…).
	 *
	 * @param WP_Query $query Query whose posts are rendered.
	 *
	 * @return void
	 */
	public static function remember( WP_Query $query ): void {
		self::$shown = array_values( array_unique( array_merge( self::$shown, array_map( 'intval', wp_list_pluck( $query->posts, 'ID' ) ) ) ) );
	}

	/**
	 * Add the posts shown so far on this page to post__not_in when "Avoid duplicates" is on.
	 *
	 * @param array $args Query args.
	 * @param array $data Widget settings.
	 *
	 * @return array
	 */
	public static function exclude_shown( array $args, array $data ): array {
		if ( 'on' === ( $data['avoid_duplicates'] ?? '' ) && self::$shown ) {
			$args['post__not_in'] = array_values( array_unique( array_merge( array_map( 'intval', (array) ( $args['post__not_in'] ?? [] ) ), self::$shown ) ) );
		}

		return $args;
	}

	/**
	 * Post IDs shown so far on this page by post widgets (render order).
	 *
	 * @var int[]
	 */
	private static $shown = [];

	/**
	 * "Sticky posts: Show first": sticky posts sort before the rest; each group keeps the widget's order.
	 * Done in SQL so category filters, the post limit and pagination still apply.
	 *
	 * @param string    $orderby ORDER BY clause.
	 * @param \WP_Query $query   Query.
	 *
	 * @return string
	 */
	public static function sticky_first_orderby( $orderby, $query ) {
		$ids = $query->get( 'raw_addons_sticky_first' );
		if ( empty( $ids ) || ! is_array( $ids ) ) {
			return $orderby;
		}
		global $wpdb;
		$list = implode( ',', array_map( 'intval', $ids ) );
		return "FIELD({$wpdb->posts}.ID, {$list}) > 0 DESC" . ( $orderby ? ', ' . $orderby : '' );
	}

	/**
	 * Prepare Query Arguments.
	 *
	 * @return array
	 */
	public static function prepare_query_args(): array {
		$post_type = self::resolve_post_type( self::$data );
		$args      = [
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => (int) ( self::$data['post_limit'] ?? 6 ),
		];

		self::add_tax_query( $args );
		self::add_common_filters( $args );
		self::add_date_range( $args );
		self::add_quick_query( $args );

		return $args;
	}

	/**
	 * Resolved Post Type
	 *
	 * @return array|string
	 */
	protected static function resolve_post_type(): array|string {
		$post_type = self::$data['post_type'] ?? [ 'post' ];

		// Handle array (multi-select) or string (legacy single select).
		if ( is_array( $post_type ) ) {
			$post_types = ! empty( $post_type ) ? Fns::array_sanitize( $post_type ) : [ 'post' ];

			return Fns::post_types_permission( $post_types );
		}

		return Fns::post_type_permission( esc_html( $post_type ) );
	}

	/**
	 * Taxonomy clauses from widget settings, without the relation.
	 *
	 * The Elementor controls save one `{taxonomy}_ids` key per taxonomy
	 * (category_ids, post_tag_ids, product_cat_ids…), or `{taxonomy}_ids2` when
	 * several post types are selected. Older settings used the bare taxonomy name.
	 * Only public taxonomies are honoured.
	 *
	 * @param array $data Widget settings.
	 *
	 * @return array
	 */
	public static function tax_query_clauses( array $data ): array {
		$multi = ! empty( $data['multi_post_type'] ) && 'on' === $data['multi_post_type'];
		$terms = [];

		foreach ( $data as $key => $value ) {
			if ( empty( $value ) || ! is_string( $key ) ) {
				continue;
			}
			if ( str_ends_with( $key, $multi ? '_ids2' : '_ids' ) ) {
				$taxonomy = substr( $key, 0, $multi ? -5 : -4 );
			} else {
				continue;
			}
			if ( taxonomy_exists( $taxonomy ) && is_taxonomy_viewable( $taxonomy ) ) {
				$terms[ $taxonomy ] = $value;
			}
		}

		foreach ( [ 'category', 'post_tag' ] as $taxonomy ) {
			if ( empty( $terms[ $taxonomy ] ) && ! empty( $data[ $taxonomy ] ) ) {
				$terms[ $taxonomy ] = $data[ $taxonomy ];
			}
		}

		$clauses = [];
		foreach ( $terms as $taxonomy => $ids ) {
			$clauses[] = [
				'taxonomy' => $taxonomy,
				'field'    => 'term_id',
				'terms'    => array_map( 'absint', (array) $ids ),
			];
		}

		return $clauses;
	}

	/**
	 * Add taxonomy Query
	 *
	 * @param array $args main query args.
	 *
	 * @return void
	 */
	protected static function add_tax_query( array &$args ): void {
		$tax_query = self::tax_query_clauses( self::$data );

		if ( $tax_query ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			$args['tax_query'] = [
				'relation' => self::$data['tax_relation'] ?? 'OR',
				...$tax_query,
			];
		}

		if ( ! empty( self::$data['tags'] ) ) {
			$args['tag_slug__in'] = self::$data['tags'];
		}
	}

	/**
	 * Add common filters to query
	 *
	 * @param array $args query args modify.
	 *
	 * @return void
	 */
	protected static function add_common_filters( array &$args ): void {
		foreach (
			[
				'orderby' => 'orderby',
				'order'   => 'order',
				'post_id' => 'post__in',
				'exclude' => 'post__not_in',
				'offset'  => 'offset',
			] as $key => $arg_key
		) {
			if ( ! empty( self::$data[ $key ] ) ) {
				$args[ $arg_key ] = self::$data[ $key ];
			}
		}

		$meta_key = Fns::orderby_meta_key( self::$data );
		if ( $meta_key ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['meta_key'] = $meta_key;
		}

		if ( 'on' === ( self::$data['ignore_sticky_posts'] ?? '' ) ) {
			$args['ignore_sticky_posts'] = 1;
		}

		$sticky = array_values( array_filter( array_map( 'intval', (array) get_option( 'sticky_posts', [] ) ) ) );
		switch ( self::$data['sticky_posts'] ?? '' ) {
			case 'first':
				$args['ignore_sticky_posts'] = 1; // Ours, not WordPress's blog-home behaviour.
				if ( $sticky ) {
					$args['raw_addons_sticky_first'] = $sticky;
				}
				break;
			case 'only':
				$args['ignore_sticky_posts'] = 1;
				$args['post__in']            = $sticky ? ( empty( $args['post__in'] ) ? $sticky : array_values( array_intersect( array_map( 'intval', (array) $args['post__in'] ), $sticky ) ) ) : [ 0 ];
				$args['post__in']            = $args['post__in'] ?: [ 0 ];
				break;
			case 'exclude':
				$args['post__not_in'] = array_merge( array_map( 'intval', (array) ( $args['post__not_in'] ?? [] ) ), $sticky );
				break;
		}

		$args = self::exclude_shown( $args, self::$data );

		if ( ! empty( self::$data['author'] ) ) {
			$args['author__in'] = array_map( 'intval', self::$data['author'] );
		}
	}

	/**
	 * Add date range query.
	 *
	 * @param array $args main query args modify.
	 *
	 * @return void
	 */
	protected static function add_date_range( array &$args ): void {
		if ( empty( self::$data['date_range'] ) || ! str_contains( self::$data['date_range'], 'to' ) ) {
			return;
		}

		[ $after, $before ] = array_map( 'trim', explode( 'to', esc_html( self::$data['date_range'] ) ) );

		$args['date_query'] = [
			[
				'after'     => $after,
				'before'    => $before,
				'inclusive' => true,
			],
		];
	}

	/**
	 * Get terms id.
	 *
	 * @param int    $post_id used post id.
	 * @param string $taxonomy used taxonomy id.
	 *
	 * @return array
	 */
	public static function get_terms_id( int $post_id, string $taxonomy ): array {
		$terms = get_the_terms( $post_id, $taxonomy );

		return is_array( $terms ) ? wp_list_pluck( $terms, 'term_id' ) : [];
	}

	/**
	 * Add Quick query to main query.
	 *
	 * @param array $args main query args used to make quick query.
	 *
	 * @return void
	 */
	protected static function add_quick_query( array &$args ): void {
		if ( ! empty( self::$data['quick_query'] ) ) {
			$args = self::apply_quick_query( self::$data['quick_query'], $args );
		}
	}

	/**
	 * Apply queick query
	 *
	 * @param string $query_type Query type.
	 * @param array  $args Query args.
	 * @param array  $params optional param.
	 *
	 * @return array
	 */
	public static function apply_quick_query( string $query_type, array $args, array $params = [] ): array {
		if ( str_starts_with( $query_type, 'random_post_' ) ) {
			return self::apply_random_post_filter( $query_type, $args );
		} elseif ( str_starts_with( $query_type, 'most_comment_' ) ) {
			return self::apply_most_commented_filter( $query_type, $args );
		} elseif ( str_starts_with( $query_type, 'popular_post_' ) ) {
			return self::apply_popular_post_filter( $query_type, $args );
		} elseif ( str_starts_with( $query_type, 'related_' ) ) {
			return self::apply_related_terms_filter( $query_type, $args, $params );
		} else {
			return $args;
		}
	}

	/**
	 * Quick query random post filter.
	 *
	 * @param string $query_type Query type.
	 * @param array  $args Query args.
	 *
	 * @return array
	 */
	protected static function apply_random_post_filter( string $query_type, array $args ): array {
		return array_merge(
			$args,
			[
				'orderby'    => 'rand',
				'order'      => 'ASC',
				'date_query' => [
					[ 'after' => str_contains( $query_type, '7_days' ) ? '1 week ago' : '1 month ago' ],
				],
			]
		);
	}

	/**
	 * Apply most commented posts filter.
	 *
	 * @param string $query_type Query type.
	 * @param array  $args Post Args.
	 *
	 * @return array
	 */
	protected static function apply_most_commented_filter( string $query_type, array $args ): array {
		return array_merge(
			$args,
			[
				'orderby'    => 'comment_count',
				'order'      => 'DESC',
				'date_query' => [
					[ 'after' => self::resolve_time_range( $query_type ) ],
				],
			]
		);
	}

	/**
	 * Apply popular post filter.
	 *
	 * @param string $query_type Query type.
	 * @param array  $args Query Args.
	 *
	 * @return array
	 */
	protected static function apply_popular_post_filter( string $query_type, array $args ): array {
		$args = array_merge(
			$args,
			[
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_key' => RawAddons()->postMetaCountKey,
				'orderby'  => 'meta_value_num',
				'order'    => 'DESC',
			]
		);

		if ( $query_type !== 'popular_post_all_times_view' ) {
			$args['date_query'] = [
				[ 'after' => self::resolve_time_range( $query_type ) ],
			];
		}

		return $args;
	}

	/**
	 * Apply related terms filter.
	 *
	 * @param string $query_type Query type.
	 * @param array  $args Query args.
	 * @param array  $params params optional.
	 *
	 * @return array
	 */
	protected static function apply_related_terms_filter( string $query_type, array $args, array $params ): array {
		$taxonomy_map = [
			'related_category' => [ 'category' ],
			'related_tag'      => [ 'post_tag' ],
			'related_cat_tag'  => [ 'category', 'post_tag' ],
		];

		$taxonomies = $taxonomy_map[ $query_type ] ?? [];

		return self::apply_related_tax_query( $args, $taxonomies, $params );
	}

	/**
	 * Resolve time range.
	 *
	 * @param string $key query type key.
	 *
	 * @return string
	 */
	protected static function resolve_time_range( string $key ): string {
		return match ( true ) {
			str_contains( $key, '1_day' ) => '1 day ago',
			str_contains( $key, '7_days' ) => '1 week ago',
			str_contains( $key, '30_days' ) => '1 month ago',
			default => '',
		};
	}

	/**
	 * Apply Related taxonomy query.
	 *
	 * @param array $args Query args.
	 * @param array $taxonomies taxonomy id.
	 * @param array $params params options.
	 *
	 * @return array
	 */
	protected static function apply_related_tax_query( array $args, array $taxonomies, array $params ): array {
		global $post;

		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$post_id = $post->ID ?? $params['current_post'] ?? sanitize_text_field( wp_unslash( $_POST['postId'] ?? '' ) );

		if ( ! $post_id ) {
			return $args;
		}

		$args['post__not_in'] = [ $post_id ];
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		$args['tax_query'] = [];

		foreach ( $taxonomies as $taxonomy ) {
			$term_ids = self::get_terms_id( $post_id, $taxonomy );

			if ( ! empty( $term_ids ) ) {
				$args['tax_query'][] = [
					'taxonomy' => $taxonomy,
					'field'    => 'term_id',
					'terms'    => $term_ids,
				];
			}
		}

		return $args;
	}
}
