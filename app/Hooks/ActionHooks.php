<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Hooks;

use RawAddons\Helper\PasswordResetFns;
use RawAddons\Helper\ProductListFns;
use RawAddons\Traits\SingletonTraits;

class ActionHooks {
	use SingletonTraits;

	public function __construct() {
		add_action( 'raw_addons_daily_scheduled_events', [ __CLASS__, 'daily_scheduled_events' ] );
		add_filter( 'wp_head', [ __CLASS__, 'set_post_view_count' ], 9999 );
		add_action( 'raw_addons_before_post_grid', [ __CLASS__, 'raw_addons_before_post_grid' ] );
		add_action( 'raw_addons_after_post_grid', [ __CLASS__, 'raw_addons_after_post_grid' ] );

		// A guest builds a wishlist or a compare list in a cookie and then
		// signs in — the normal order — so without this the lists are quietly
		// thrown away at the moment they would start being useful.
		add_action( 'wp_login', [ ProductListFns::class, 'merge_on_login' ], 10, 2 );

		// A password reset link arrives with the key in the query string, and a
		// key in the address bar ends up in history, in logs and in the Referer
		// header of every third-party asset the page loads. This moves it into a
		// cookie and reloads without it — wp-login.php's own dance, for a reset
		// form on an ordinary page.
		//
		// Registered on every front-end request rather than by the widget for
		// the same reason the cart fragments are: a header cannot be sent by the
		// time a widget renders. It costs two isset() checks on a request that
		// is not a reset link. @see PasswordResetFns::stash_key()
		add_action( 'template_redirect', [ PasswordResetFns::class, 'stash_key' ], 5 );
	}

	public static function raw_addons_before_post_grid( $data ) {
		$layout = $data['layout'] ?? '';
		if ( str_contains( $layout, 'hover' ) ) {
			add_filter( 'raw_addons_can_show_post_thumbnail', '__return_true' );
		}
	}

	public static function raw_addons_after_post_grid( $data ) {
		$layout = $data['layout'] ?? '';
		if ( str_contains( $layout, 'hover' ) ) {
			remove_filter( 'raw_addons_can_show_post_thumbnail', '__return_false' );
		}
	}

	/**
	 * Remove timeout transient
	 *
	 * @return void
	 */
	public static function daily_scheduled_events() {
		try {
			global $wpdb;
			//phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$expired = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout%' AND option_value < UNIX_TIMESTAMP()" );

			foreach ( $expired as $transient ) {
				$key = str_replace( '_transient_timeout_raw_addons_cache_', 'raw_addons_cache_', $transient );
				delete_transient( $key );
			}
		} catch ( \Exception $e ) {
		}
	}

	/**
	 * Set view count
	 *
	 * @param string $content Content.
	 *
	 * @return string
	 */
	public static function set_post_view_count( $content ) {
		if ( is_single() ) {
			$post_id = get_the_ID();


			if ( ! $post_id && is_admin() ) {
				return $content;
			}

			$user_ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ); // retrieve the current IP address of the visitor.
			$key     = 'raw_addons_cache_' . $user_ip . '_' . $post_id;
			$value   = [ $user_ip, $post_id ];
			$visited = get_transient( $key );

			if ( false === $visited ) {
				// set_transient( $key, $value, HOUR_IN_SECONDS * 12 ); // store the unique key, Post ID & IP address for 12 hours if it does not exist.
				set_transient( $key, $value, HOUR_IN_SECONDS * 12 ); // store the unique key, Post ID & IP address for 12 hours if it does not exist.

				// now run post views function.
				$count_key = RawAddons()->postMetaCountKey;// 'raw_addons_post_views';
				$count     = get_post_meta( $post_id, $count_key, true );

				if ( '' == $count ) {
					update_post_meta( $post_id, $count_key, 1 );
				} else {
					$count = absint( $count );
					$count ++;

					update_post_meta( $post_id, $count_key, $count );
				}
			}
		}

		return $content;
	}

}