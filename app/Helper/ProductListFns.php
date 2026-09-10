<?php
/**
 * Saved product lists — the wishlist and the compare list.
 *
 * Both are the same thing: an ordered set of product ids belonging to the
 * current visitor, toggled from a button on the product card, rendered by a
 * widget, and changed over ajax. Only the labels, the storage key and what the
 * widget does with the ids differ — so everything else lives here and each list
 * is named by a key from LISTS.
 *
 * Two stores, because a saved list has to work before anyone logs in:
 *
 * - **Logged in** — user meta, so the list follows the account between devices.
 * - **Guest** — a cookie, *not* localStorage. The lists are rendered
 *   server-side (the widgets query the products and print the markup), and PHP
 *   cannot read localStorage on the request that renders the page. A cookie is
 *   the only client-side store the server can see on first paint.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductListFns {

	const WISHLIST = 'wishlist';
	const COMPARE  = 'compare';

	/**
	 * The lists this class knows about.
	 *
	 * `max` differs on purpose: a wishlist is a long-lived shortlist, while a
	 * compare table stops being readable past a handful of columns.
	 */
	const LISTS = [
		self::WISHLIST => [ 'max' => 100 ],
		self::COMPARE  => [ 'max' => 4 ],
	];

	/** How long a guest's lists survive, in days. */
	const COOKIE_DAYS = 30;

	/**
	 * Ids read or written during this request, per list, so a read after a
	 * write in the same request sees the new list rather than the cookie the
	 * browser sent.
	 *
	 * @var array<string,int[]>
	 */
	private static $runtime = [];

	/**
	 * Whether a list name is one we handle. Everything public takes a list name
	 * from somewhere, ajax included, so nothing may act on an unknown one.
	 *
	 * @param string $list List key.
	 */
	public static function is_list( string $list ): bool {
		return isset( self::LISTS[ $list ] );
	}

	/**
	 * Storage key for a list — the user meta key and the cookie name.
	 *
	 * @param string $list List key.
	 */
	public static function storage_key( string $list ): string {
		return 'raw_addons_' . $list;
	}

	/**
	 * The current visitor's list.
	 *
	 * @param string $list List key.
	 *
	 * @return int[] Product ids, newest last.
	 */
	public static function get_ids( string $list ): array {
		if ( ! self::is_list( $list ) ) {
			return [];
		}

		if ( isset( self::$runtime[ $list ] ) ) {
			return self::$runtime[ $list ];
		}

		$key = self::storage_key( $list );

		if ( is_user_logged_in() ) {
			$ids = get_user_meta( get_current_user_id(), $key, true );
		} else {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$ids = isset( $_COOKIE[ $key ] ) ? explode( ',', wp_unslash( $_COOKIE[ $key ] ) ) : [];
		}

		self::$runtime[ $list ] = self::clean( $ids );

		return self::$runtime[ $list ];
	}

	/**
	 * Whether a product is on a list.
	 *
	 * @param string $list       List key.
	 * @param int    $product_id Product id.
	 */
	public static function has( string $list, int $product_id ): bool {
		return in_array( $product_id, self::get_ids( $list ), true );
	}

	/**
	 * How many items are on a list.
	 *
	 * @param string $list List key.
	 */
	public static function count( string $list ): int {
		return count( self::get_ids( $list ) );
	}

	/**
	 * Whether a list is at its ceiling. The compare table has a small one, so
	 * the UI has to be able to say why another product will not go on.
	 *
	 * @param string $list List key.
	 */
	public static function is_full( string $list ): bool {
		return self::count( $list ) >= self::max( $list );
	}

	/**
	 * A list's item ceiling.
	 *
	 * @param string $list List key.
	 */
	public static function max( string $list ): int {
		return (int) ( self::LISTS[ $list ]['max'] ?? 100 );
	}

	/**
	 * Adds a product. Idempotent.
	 *
	 * @param string $list       List key.
	 * @param int    $product_id Product id.
	 *
	 * @return int[] The list as it now stands.
	 */
	public static function add( string $list, int $product_id ): array {
		$ids = self::get_ids( $list );

		if ( $product_id > 0 && ! in_array( $product_id, $ids, true ) ) {
			$ids[] = $product_id;
		}

		return self::save( $list, $ids );
	}

	/**
	 * Removes a product. Idempotent.
	 *
	 * @param string $list       List key.
	 * @param int    $product_id Product id.
	 *
	 * @return int[] The list as it now stands.
	 */
	public static function remove( string $list, int $product_id ): array {
		return self::save( $list, array_values( array_diff( self::get_ids( $list ), [ $product_id ] ) ) );
	}

	/**
	 * Empties a list.
	 *
	 * @param string $list List key.
	 *
	 * @return int[]
	 */
	public static function clear( string $list ): array {
		return self::save( $list, [] );
	}

	/**
	 * Writes a list back to whichever store this visitor uses.
	 *
	 * @param string $list List key.
	 * @param array  $ids  Product ids.
	 *
	 * @return int[] The cleaned list that was stored.
	 */
	public static function save( string $list, array $ids ): array {
		if ( ! self::is_list( $list ) ) {
			return [];
		}

		$ids = self::clean( $ids );
		$max = self::max( $list );

		// Keep the newest entries when the cap is hit — the oldest are the ones
		// the visitor has had longest to act on.
		if ( count( $ids ) > $max ) {
			$ids = array_slice( $ids, -$max );
		}

		self::$runtime[ $list ] = $ids;

		$key = self::storage_key( $list );

		if ( is_user_logged_in() ) {
			update_user_meta( get_current_user_id(), $key, $ids );

			return $ids;
		}

		self::write_cookie( $key, implode( ',', $ids ), (bool) $ids );

		return $ids;
	}

	/**
	 * Folds a guest's cookie lists into their account on login.
	 *
	 * Without this, saving things and *then* signing in — the normal order —
	 * quietly throws the lists away.
	 *
	 * @param string   $user_login Username.
	 * @param \WP_User $user       The user logging in.
	 */
	public static function merge_on_login( $user_login, $user = null ): void {
		if ( ! $user instanceof \WP_User ) {
			return;
		}

		foreach ( array_keys( self::LISTS ) as $list ) {
			$key = self::storage_key( $list );

			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$guest = isset( $_COOKIE[ $key ] ) ? self::clean( explode( ',', wp_unslash( $_COOKIE[ $key ] ) ) ) : [];

			if ( ! $guest ) {
				continue;
			}

			$merged = self::clean( array_merge( self::clean( get_user_meta( $user->ID, $key, true ) ), $guest ) );
			$max    = self::max( $list );

			if ( count( $merged ) > $max ) {
				$merged = array_slice( $merged, -$max );
			}

			update_user_meta( $user->ID, $key, $merged );

			// The guest list has been absorbed; leaving the cookie behind would
			// re-merge it on every subsequent login.
			self::$runtime[ $list ] = $merged;
			self::write_cookie( $key, '', false );
		}
	}

	/**
	 * A WP_Query over a list, built through the shared product query so catalog
	 * visibility and stock rules apply exactly as they do elsewhere.
	 *
	 * @param string $list     List key.
	 * @param array  $settings Widget settings (limit, ordering, …).
	 *
	 * @return \WP_Query
	 */
	public static function query( string $list, array $settings = [] ): \WP_Query {
		$args = WooFns::product_query_args(
			array_merge(
				$settings,
				[
					'source'      => 'manual',
					// An empty list must show nothing rather than everything —
					// product_query_args() turns [] into [0] for exactly this.
					'product_ids' => self::get_ids( $list ),
				]
			)
		);

		return new \WP_Query( $args );
	}

	/**
	 * The attributes a list toggle needs, as one escaped string.
	 *
	 * Every place that can change a list emits these, and the JS finds buttons
	 * by `[data-rpl-product]` rather than by widget — so keeping the contract in
	 * one method is what stops the call sites drifting apart.
	 *
	 * @param string $list         List key.
	 * @param int    $product_id   Product the button acts on, 0 for "clear".
	 * @param string $product_name Product name, for the accessible labels.
	 *
	 * @return string
	 */
	public static function button_attrs( string $list, int $product_id, string $product_name = '' ): string {
		$attrs = sprintf(
			'data-rpl-list="%s" data-rpl-product="%s" data-rpl-ajax="%s" data-rpl-action="%s" data-rpl-nonce="%s"',
			esc_attr( $list ),
			esc_attr( $product_id ),
			esc_url( admin_url( 'admin-ajax.php' ) ),
			esc_attr( \RawAddons\Ajax\ProductListAjax::ACTION ),
			esc_attr( wp_create_nonce( RawAddons()->nonceText ) )
		);

		if ( '' === $product_name ) {
			return $attrs;
		}

		// Both labels ride along, because the button's accessible name has to
		// describe what clicking it will do *now* — and the JS flips the state
		// without new markup, so it cannot ask the server for wording.
		$labels = self::button_labels( $list, $product_name );

		return $attrs . sprintf(
			' data-rpl-label-add="%s" data-rpl-label-remove="%s"',
			esc_attr( $labels['add'] ),
			esc_attr( $labels['remove'] )
		);
	}

	/**
	 * The accessible names for a list toggle in both states.
	 *
	 * One source, used for the initial `aria-label` in PHP and for the
	 * `data-rpl-label-*` attributes the JS swaps between — so the two wordings
	 * cannot drift apart.
	 *
	 * @param string $list         List key.
	 * @param string $product_name Product name.
	 *
	 * @return array{add:string,remove:string}
	 */
	public static function button_labels( string $list, string $product_name ): array {
		if ( self::COMPARE === $list ) {
			return [
				/* translators: %s: product name. */
				'add'    => sprintf( __( 'Add %s to compare', 'raw-addons' ), $product_name ),
				/* translators: %s: product name. */
				'remove' => sprintf( __( 'Remove %s from compare', 'raw-addons' ), $product_name ),
			];
		}

		return [
			/* translators: %s: product name. */
			'add'    => sprintf( __( 'Add %s to your wishlist', 'raw-addons' ), $product_name ),
			/* translators: %s: product name. */
			'remove' => sprintf( __( 'Remove %s from your wishlist', 'raw-addons' ), $product_name ),
		];
	}

	/**
	 * The "N items" sentence for a list.
	 *
	 * Formatted in PHP wherever it appears — page load and ajax response alike —
	 * so the plural rule and the number formatting stay with the translation
	 * instead of being re-implemented in JavaScript.
	 *
	 * @param string $list List key.
	 */
	public static function count_text( string $list ): string {
		$count = self::count( $list );

		return sprintf(
			/* translators: %s: number of saved products. */
			esc_html( _n( '%s item', '%s items', $count, 'raw-addons' ) ),
			esc_html( number_format_i18n( $count ) )
		);
	}

	/**
	 * Sets or clears a cookie, keeping `$_COOKIE` in step.
	 *
	 * The browser only sends the new value on the *next* request, so without
	 * the `$_COOKIE` write a read later in this one would still see the old
	 * list. `setcookie()` itself only works before output has begun — true in
	 * an ajax handler, not necessarily on a rendered page — which is why the
	 * runtime cache above is what this request actually reads.
	 *
	 * @param string $key   Cookie name.
	 * @param string $value Cookie value.
	 * @param bool   $keep  Whether to keep it or expire it.
	 */
	private static function write_cookie( string $key, string $value, bool $keep ): void {
		$_COOKIE[ $key ] = $value;

		if ( headers_sent() ) {
			return;
		}

		setcookie(
			$key,
			$value,
			[
				'expires'  => $keep ? time() + ( DAY_IN_SECONDS * self::COOKIE_DAYS ) : time() - DAY_IN_SECONDS,
				'path'     => defined( 'COOKIEPATH' ) ? COOKIEPATH : '/',
				'domain'   => defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '',
				'secure'   => is_ssl(),
				// Readable by scripts on purpose: under full-page caching the
				// server-rendered button states are whatever the cached copy
				// had, and hydrating them from the cookie is the fix. Nothing
				// does that yet, but locking the door on it buys nothing — the
				// value is a list of public product ids, not a secret.
				'httponly' => false,
				'samesite' => 'Lax',
			]
		);
	}

	/**
	 * Normalises a stored value into a list of unique positive integers,
	 * preserving order.
	 *
	 * @param mixed $ids Raw stored value.
	 *
	 * @return int[]
	 */
	private static function clean( $ids ): array {
		if ( is_string( $ids ) ) {
			$ids = explode( ',', $ids );
		}

		if ( ! is_array( $ids ) ) {
			return [];
		}

		return array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
	}
}
