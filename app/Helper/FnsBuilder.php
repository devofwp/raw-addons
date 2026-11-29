<?php
/**
 * Header & Footer Builder helpers: display-rule options and rule matching.
 *
 * @package raw-addons
 */

namespace RawAddons\Helper;

defined( 'ABSPATH' ) || exit;

class FnsBuilder {

	/**
	 * Post type that stores header / footer templates.
	 */
	const POST_TYPE = 'elementor-raw_addons';

	/**
	 * Template ids per type, cached for the request.
	 *
	 * @var array
	 */
	private static $templates = [];

	/**
	 * Display-rule options for the template settings box, grouped.
	 *
	 * @return array [ group => [ 'label' => string, 'value' => [ rule => label ] ] ]
	 */
	public static function get_builder_type() {
		$default_pages = [
			'is_front_page' => __( 'Front Page', 'raw-addons' ),
			'is_home'       => __( 'Blog / Posts Page', 'raw-addons' ),
			'is_search'     => __( 'Search Results', 'raw-addons' ),
			'is_archive'    => __( 'All Archives (any type)', 'raw-addons' ),
			'is_404'        => __( '404 Page', 'raw-addons' ),
		];

		if ( class_exists( 'WooCommerce' ) ) {
			$default_pages['is_shop'] = __( 'WooCommerce Shop Page', 'raw-addons' );
		}

		$options = [
			'sitewide'      => [
				'label' => __( 'Sitewide', 'raw-addons' ),
				'value' => [
					'sitewide-global'    => __( 'Entire Website', 'raw-addons' ),
					'sitewide-singulars' => __( 'All Singulars', 'raw-addons' ),
					'sitewide-archives'  => __( 'All Archives', 'raw-addons' ),
				],
			],
			'default-pages' => [
				'label' => __( 'Special Pages', 'raw-addons' ),
				'value' => $default_pages,
			],
		];

		foreach ( Fns::get_post_types() as $post_type => $post_type_name ) {
			$values = [];
			if ( 'page' === $post_type ) {
				$values['single-page'] = __( 'All Pages', 'raw-addons' );
			} else {
				/* translators: %s: post type name. */
				$values[ "single-$post_type" ] = sprintf( __( 'All %s Single', 'raw-addons' ), $post_type_name );
				if ( 'post' === $post_type || get_post_type_archive_link( $post_type ) ) {
					/* translators: %s: post type name. */
					$values[ "archive-$post_type" ] = sprintf( __( 'All %s Archive', 'raw-addons' ), $post_type_name );
				}
			}

			foreach ( get_object_taxonomies( $post_type, 'objects' ) as $taxonomy ) {
				if ( 'post_format' === $taxonomy->name || ! $taxonomy->public ) {
					continue;
				}
				$values[ 'tax-' . $taxonomy->name ] = $taxonomy->label;
			}

			$options[ $post_type ] = [
				'label' => $post_type_name,
				'value' => $values,
			];
		}

		return apply_filters( 'raw_addons_builder_type', $options ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
	}

	/**
	 * Every valid rule key, for validating saved values.
	 *
	 * @return string[]
	 */
	public static function get_rule_keys() {
		$keys = [];
		foreach ( self::get_builder_type() as $group ) {
			$keys = array_merge( $keys, array_keys( $group['value'] ) );
		}

		return $keys;
	}

	/**
	 * Published template ids of a type (header / footer), most recently edited first.
	 *
	 * @param string $type header|footer.
	 *
	 * @return int[]
	 */
	public static function get_template_type( $type ) {
		if ( ! isset( self::$templates[ $type ] ) ) {
			self::$templates[ $type ] = get_posts(
				[
					'post_type'      => self::POST_TYPE,
					'posts_per_page' => - 1,
					'post_status'    => 'publish',
					'fields'         => 'ids',
					'orderby'        => 'modified',
					'order'          => 'DESC',
					'no_found_rows'  => true,
					'meta_query'     => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- few templates, once per request, cached.
						[
							'key'   => 'template_type',
							'value' => $type,
						],
					],
				]
			);
		}

		return self::$templates[ $type ];
	}

	/**
	 * How specifically a template's rules match the current request. 0 = no match.
	 * The most specific template wins: a chosen post beats a page type, which beats
	 * "all singulars / archives", which beats "entire website".
	 *
	 * @param array $show_on     Rule keys.
	 * @param array $choose_post Chosen post ids.
	 *
	 * @return int
	 */
	public static function match_score( array $show_on, array $choose_post ) {
		$score = 0;
		$best  = function ( $points ) use ( &$score ) {
			$score = max( $score, $points );
		};

		if ( is_singular() ) {
			$id = get_queried_object_id();
			if ( $id && in_array( $id, array_map( 'absint', $choose_post ), true ) ) {
				$best( 100 );
			}
			if ( is_front_page() && in_array( 'is_front_page', $show_on, true ) ) {
				$best( 80 );
			}
			$post_type = get_post_type( $id );
			// 'single|page' is the key older versions saved for "All Pages".
			if ( in_array( "single-$post_type", $show_on, true ) || ( 'page' === $post_type && in_array( 'single|page', $show_on, true ) ) ) {
				$best( 60 );
			}
			if ( in_array( 'sitewide-singulars', $show_on, true ) ) {
				$best( 20 );
			}
		}

		if ( is_front_page() && is_home() && in_array( 'is_front_page', $show_on, true ) ) {
			$best( 80 ); // Front page showing the latest posts.
		}
		if ( is_home() && in_array( 'is_home', $show_on, true ) ) {
			$best( 70 );
		}
		if ( is_search() && in_array( 'is_search', $show_on, true ) ) {
			$best( 70 );
		}
		if ( is_404() && in_array( 'is_404', $show_on, true ) ) {
			$best( 70 );
		}

		if ( is_archive() ) {
			if ( function_exists( 'is_shop' ) && is_shop() && in_array( 'is_shop', $show_on, true ) ) {
				$best( 70 );
			}
			if ( is_post_type_archive() ) {
				foreach ( (array) get_query_var( 'post_type' ) as $post_type ) {
					if ( in_array( "archive-$post_type", $show_on, true ) ) {
						$best( 60 );
					}
				}
			}
			if ( ( is_category() || is_tag() || is_tax() ) && get_queried_object() instanceof \WP_Term ) {
				if ( in_array( 'tax-' . get_queried_object()->taxonomy, $show_on, true ) ) {
					$best( 60 );
				}
			}
			if ( ( is_date() || is_author() ) && in_array( 'archive-post', $show_on, true ) ) {
				$best( 50 );
			}
			if ( in_array( 'is_archive', $show_on, true ) ) {
				$best( 40 );
			}
			if ( in_array( 'sitewide-archives', $show_on, true ) ) {
				$best( 20 );
			}
		}

		if ( is_home() && ! is_front_page() && in_array( 'archive-post', $show_on, true ) ) {
			$best( 50 ); // The posts page is the post archive.
		}

		if ( in_array( 'sitewide-global', $show_on, true ) ) {
			$best( 10 );
		}

		return $score;
	}
}
