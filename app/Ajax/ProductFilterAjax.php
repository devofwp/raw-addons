<?php
/**
 * Ajax endpoint behind the Product Filters widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Ajax;

use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;
use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductFilterAjax
 *
 * Answers a filter change with a fresh block of product cards.
 *
 * The widget's own settings travel with the request, because the handler has no
 * page to read them from. That makes them attacker-controlled, so they are not
 * used as query arguments: only the keys in ALLOWED_SETTINGS are read back,
 * each is cast to the type it is supposed to be, and the result is handed to
 * WooFns::product_query_args(), which hardcodes `post_type` and `post_status`.
 * A tampered payload can therefore change which *published products* come back
 * — the same thing the filter UI does — and nothing else.
 *
 * This is deliberately unlike the older Ajax::ajax_filter(), which accepts a
 * whole `query` array from the browser and passes it to WP_Query. Do not copy
 * that pattern here.
 */
class ProductFilterAjax {

	use SingletonTraits;

	const ACTION = 'raw_addons_product_filter';

	/**
	 * Settings the handler will read off the request, and how to clean each.
	 *
	 * `int`  — absint
	 * `ids`  — list of positive integers
	 * `text` — sanitize_text_field
	 * `key`  — sanitize_key
	 */
	private const ALLOWED_SETTINGS = [
		// Query scope, set by the widget's own controls.
		'source'            => 'key',
		'limit'             => 'int',
		'offset'            => 'int',
		'orderby'           => 'key',
		'order'             => 'key',
		'category_ids'      => 'ids',
		'tag_ids'           => 'ids',
		'product_ids'       => 'ids',
		'exclude_ids'       => 'ids',
		'hide_out_of_stock' => 'key',
		'show_pagination'   => 'key',
		'prev_text'         => 'text',
		'next_text'         => 'text',
		'not_found_text'    => 'text',
		// Card appearance. Display-only — the worst a tampered value can do is
		// render the asking visitor a differently styled card.
		'layout'            => 'key',
		'columns'           => 'key',
		'equal_height'      => 'key',
		'show_image'        => 'key',
		'image_size'        => 'key',
		'image_hover'       => 'key',
		'show_sale_badge'   => 'key',
		'badge_type'        => 'key',
		'sale_text'         => 'text',
		'show_stock_badge'  => 'key',
		'stock_text'        => 'text',
		'show_category'     => 'key',
		'show_title'        => 'key',
		'title_tag'         => 'key',
		'show_rating'       => 'key',
		'show_price'        => 'key',
		'show_excerpt'      => 'key',
		'excerpt_length'    => 'int',
		'show_cart'         => 'key',
		'cart_text'         => 'text',
		'cart_position'     => 'key',
	];

	/**
	 * Hard ceiling on how many products one request may render, whatever the
	 * payload asks for.
	 */
	const MAX_LIMIT = 48;

	public function __construct() {
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, [ $this, 'handle' ] );
	}

	/**
	 * The settings the browser should send back with each filter change.
	 *
	 * Built from the same list the handler validates against, so the payload
	 * and the allowlist cannot drift apart — a setting added to one is
	 * automatically honoured by the other.
	 *
	 * @param array $settings Full widget settings.
	 *
	 * @return array
	 */
	public static function payload_settings( array $settings ): array {
		return array_intersect_key( $settings, self::ALLOWED_SETTINGS );
	}

	/**
	 * Renders the filtered results.
	 */
	public function handle() {
		check_ajax_referer( RawAddons()->nonceText, 'nonce' );

		if ( ! WooFns::is_active() ) {
			wp_send_json_error( [ 'message' => __( 'WooCommerce is not active.', 'raw-addons' ) ], 400 );
		}

		$settings = $this->sanitize_settings( $this->decode( 'settings' ) );
		$filters  = $this->sanitize_filters( $this->decode( 'filters' ) );

		$args = WooFns::product_query_args( $settings );
		WooFns::apply_product_filters( $args, $filters );

		$query = new \WP_Query( $args );

		ob_start();
		Fns::get_template(
			'elementor/product-parts/results',
			array_merge( $settings, [ '_query' => $query, '_settings' => $settings ] )
		);
		$html = ob_get_clean();

		$found = (int) $query->found_posts;

		wp_send_json_success(
			[
				'html'  => $html,
				'found' => $found,
				// Formatted here rather than in the browser so the plural rule
				// and the number formatting stay with the translation, instead
				// of being re-implemented in JavaScript.
				'count' => sprintf(
					/* translators: %s: number of products found. */
					esc_html( _n( '%s product', '%s products', $found, 'raw-addons' ) ),
					esc_html( number_format_i18n( $found ) )
				),
				'pages' => (int) $query->max_num_pages,
				'page'  => max( 1, (int) ( $args['paged'] ?? 1 ) ),
			]
		);
	}

	/**
	 * Reads one JSON field off the request.
	 *
	 * Sent as JSON rather than as nested form fields because the filter payload
	 * is two levels deep (attributes keyed by taxonomy), which is unpleasant to
	 * encode by hand in the browser. wp_unslash() first — WordPress slashes
	 * $_POST, and the backslashes would break json_decode on any quoted string.
	 *
	 * @param string $key Request key.
	 *
	 * @return array
	 */
	private function decode( string $key ): array {
		if ( empty( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return [];
		}

		$raw = json_decode( wp_unslash( $_POST[ $key ] ), true ); // phpcs:ignore WordPress.Security

		return is_array( $raw ) ? $raw : [];
	}

	/**
	 * Keeps only the known settings, each cast to its declared type.
	 *
	 * @param array $raw Decoded request settings.
	 *
	 * @return array
	 */
	private function sanitize_settings( array $raw ): array {
		$clean = [];

		foreach ( self::ALLOWED_SETTINGS as $key => $type ) {
			if ( ! isset( $raw[ $key ] ) ) {
				continue;
			}

			switch ( $type ) {
				case 'int':
					$clean[ $key ] = absint( $raw[ $key ] );
					break;

				case 'ids':
					$clean[ $key ] = WooFns::id_list( $raw[ $key ] );
					break;

				case 'key':
					$clean[ $key ] = sanitize_key( is_scalar( $raw[ $key ] ) ? $raw[ $key ] : '' );
					break;

				default:
					$clean[ $key ] = sanitize_text_field( is_scalar( $raw[ $key ] ) ? $raw[ $key ] : '' );
			}
		}

		// One request must never be able to ask for the whole catalogue.
		$clean['limit'] = min( self::MAX_LIMIT, max( 1, (int) ( $clean['limit'] ?? 8 ) ) );

		return $clean;
	}

	/**
	 * Cleans the visitor's filter choices. WooFns::apply_product_filters()
	 * sanitises again on the way into the query; this is the outer layer that
	 * fixes the *shape* of the payload.
	 *
	 * @param array $raw Decoded request filters.
	 *
	 * @return array
	 */
	private function sanitize_filters( array $raw ): array {
		$attributes = [];

		if ( ! empty( $raw['attributes'] ) && is_array( $raw['attributes'] ) ) {
			foreach ( $raw['attributes'] as $taxonomy => $slugs ) {
				$taxonomy = sanitize_key( $taxonomy );

				if ( '' === $taxonomy ) {
					continue;
				}

				$attributes[ $taxonomy ] = array_values(
					array_filter( array_map( 'sanitize_title', (array) $slugs ) )
				);
			}
		}

		return [
			'categories' => WooFns::id_list( $raw['categories'] ?? [] ),
			'attributes' => $attributes,
			'min_price'  => isset( $raw['min_price'] ) && is_scalar( $raw['min_price'] ) ? (string) (float) $raw['min_price'] : '',
			'max_price'  => isset( $raw['max_price'] ) && is_scalar( $raw['max_price'] ) ? (string) (float) $raw['max_price'] : '',
			'rating'     => isset( $raw['rating'] ) ? min( 5, max( 0, (int) $raw['rating'] ) ) : 0,
			'in_stock'   => ! empty( $raw['in_stock'] ),
			'on_sale'    => ! empty( $raw['on_sale'] ),
			'search'     => isset( $raw['search'] ) && is_scalar( $raw['search'] ) ? sanitize_text_field( $raw['search'] ) : '',
			'orderby'    => isset( $raw['orderby'] ) && is_scalar( $raw['orderby'] ) ? sanitize_key( $raw['orderby'] ) : '',
			'order'      => isset( $raw['order'] ) && is_scalar( $raw['order'] ) ? sanitize_key( $raw['order'] ) : '',
			'paged'      => isset( $raw['paged'] ) ? max( 1, (int) $raw['paged'] ) : 0,
		];
	}
}
