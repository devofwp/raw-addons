<?php

namespace RawAddons\Modules;

/**
 * Handles predefined "quick" WP_Query argument modifications.
 */
class QuickQuery {

	/**
	 * Get the meta key used for post view counts.
	 */
	public static function get_post_view_count_meta_key() {
		$settings  = get_option( rtTPG()->options['settings'] );
		$count_key = ! empty( $settings['tpg_count_key'] ) ? sanitize_text_field( $settings['tpg_count_key'] ) : 'tpg-post-view-count';

		return apply_filters( 'tpg_post_view_count', $count_key );
	}

	/**
	 * Get term IDs for a given post and taxonomy.
	 */
	public static function get_terms_id( $post_id, $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );
		return is_array( $terms ) ? wp_list_pluck( $terms, 'term_id' ) : [];
	}

	/**
	 * Modify WP_Query arguments based on a quick query type.
	 */
	public static function apply_quick_query( $query_type, $args, $params = [] ) {
		if ( empty( $query_type ) ) {
			return $args;
		}

		if ( str_starts_with( $query_type, 'random_post_' ) ) {
			return self::apply_random_post_filter( $query_type, $args );
		}

		if ( str_starts_with( $query_type, 'most_comment_' ) ) {
			return self::apply_most_commented_filter( $query_type, $args );
		}

		if ( str_starts_with( $query_type, 'popular_post_' ) ) {
			return self::apply_popular_post_filter( $query_type, $args );
		}

		if ( str_starts_with( $query_type, 'related_' ) ) {
			return self::apply_related_terms_filter( $query_type, $args, $params );
		}

		return $args;
	}

	/**
	 * Add arguments to fetch random posts within a recent timeframe.
	 */
	protected static function apply_random_post_filter( $query_type, $args ) {
		$args['orderby']    = 'rand';
		$args['order']      = 'ASC';
		$args['date_query'] = [
			[ 'after' => str_contains( $query_type, '7_days' ) ? '1 week ago' : '1 month ago' ],
		];
		return $args;
	}

	/**
	 * Add arguments to fetch most commented posts in a timeframe.
	 */
	protected static function apply_most_commented_filter( $query_type, $args ) {
		$args['orderby']    = 'comment_count';
		$args['order']      = 'DESC';
		$args['date_query'] = [
			[ 'after' => self::resolve_time_range( $query_type ) ],
		];
		return $args;
	}

	/**
	 * Add arguments to fetch popular posts by view count.
	 */
	protected static function apply_popular_post_filter( $query_type, $args ) {
		$args['meta_key'] = self::get_post_view_count_meta_key();
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';

		if ( $query_type !== 'popular_post_all_times_view' ) {
			$args['date_query'] = [
				[ 'after' => self::resolve_time_range( $query_type ) ],
			];
		}

		return $args;
	}

	/**
	 * Add tax_query to fetch posts with related categories or tags.
	 */
	protected static function apply_related_terms_filter( $query_type, $args, $params ) {
		$taxonomy_map = [
			'related_category' => [ 'category' ],
			'related_tag'      => [ 'post_tag' ],
			'related_cat_tag'  => [ 'category', 'post_tag' ],
		];

		$taxonomies = $taxonomy_map[ $query_type ] ?? [];

		if ( ! empty( $taxonomies ) ) {
			$args = self::apply_related_tax_query( $args, $taxonomies, $params );
		}

		return $args;
	}

	/**
	 * Determine the date range string based on a query key.
	 */
	protected static function resolve_time_range( $key ) {
		if ( str_contains( $key, '1_day' ) ) {
			return '1 day ago';
		} elseif ( str_contains( $key, '7_days' ) ) {
			return '1 week ago';
		} elseif ( str_contains( $key, '30_days' ) ) {
			return '1 month ago';
		}
		return '';
	}

	/**
	 * Adds tax_query to WP_Query arguments based on current post's taxonomy terms.
	 */
	protected static function apply_related_tax_query( $args, $taxonomies, $params ) {
		global $post;

		$post_id = $post->ID ?? $params['current_post'] ?? sanitize_text_field( wp_unslash( $_POST['postId'] ) ?? '' );

		if ( ! $post_id ) {
			return $args;
		}

		$args['post__not_in'] = [ $post_id ];
		$args['tax_query']    = [];

		foreach ( (array) $taxonomies as $taxonomy ) {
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
