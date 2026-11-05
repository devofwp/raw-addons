<?php
/**
 * The password-reset key: getting it out of the URL, and back again.
 *
 * WordPress emails a link carrying a one-time key. wp-login.php's `rp` handler
 * does not simply render a form from that URL — it moves the key into a cookie
 * and redirects to the same page without it, because a key sitting in the
 * address bar ends up in browser history, in server logs, and in the `Referer`
 * header of every third-party asset the page loads. The same reasoning applies
 * to a reset form on an ordinary page, so the same dance is done here.
 *
 * The redirect has to happen before anything is rendered, so it runs on
 * `template_redirect` from `Hooks\ActionHooks` rather than from the widget —
 * by the time a widget renders it is far too late to send a header. That means
 * it is registered on every front-end request, like the cart fragments; it
 * costs two `isset()` calls on a request that is not a reset link.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PasswordResetFns {

	/**
	 * The query argument that marks a reset link, matching wp-login.php's.
	 */
	const ACTION = 'rp';

	/**
	 * Cookie name.
	 *
	 * Deliberately *not* wp-login.php's `wp-resetpass-{COOKIEHASH}`: that one is
	 * written scoped to wp-login.php's own path, so sharing the name would mean
	 * two cookies of the same name on different paths and whichever the browser
	 * chose to send. This one is ours and is scoped to the page the link points
	 * at.
	 */
	public static function cookie_name(): string {
		return 'rawadd-resetpass-' . COOKIEHASH;
	}

	/**
	 * Moves a reset key from the URL into a cookie, then reloads without it.
	 *
	 * Hooked on `template_redirect`. Does nothing at all unless the request
	 * carries all three of `action=rp`, `key` and `login` — which is the shape
	 * of the link this plugin puts in the email, and wp-login.php's shape too.
	 */
	public static function stash_key(): void {
		if ( is_admin() || wp_doing_ajax() ) {
			return;
		}

		// phpcs:disable WordPress.Security.NonceVerification -- a link from an
		// email cannot carry a nonce; the key itself is the credential, and it
		// is verified by check_password_reset_key() before anything is shown.
		if ( self::ACTION !== sanitize_key( wp_unslash( $_GET['action'] ?? '' ) ) || empty( $_GET['key'] ) || empty( $_GET['login'] ) ) {
			return;
		}

		$value = sprintf(
			'%s:%s',
			sanitize_text_field( wp_unslash( $_GET['login'] ) ),
			preg_replace( '/[^a-zA-Z0-9]/', '', sanitize_text_field( wp_unslash( $_GET['key'] ) ) ) // core reset keys are alphanumeric.
		);
		// phpcs:enable WordPress.Security.NonceVerification

		setcookie( self::cookie_name(), $value, 0, self::cookie_path(), COOKIE_DOMAIN, is_ssl(), true );

		// The browser only sends the new value on the *next* request, so a read
		// later in this one would still see nothing. Same trap the saved lists
		// documented.
		$_COOKIE[ self::cookie_name() ] = $value;

		wp_safe_redirect( remove_query_arg( [ 'action', 'key', 'login', 'wp_lang' ] ) );
		exit;
	}

	/**
	 * The path the cookie is scoped to: the site's cookie path. The reset form posts to
	 * admin-ajax.php, so a cookie scoped to the reset page would never reach the handler.
	 * Using a constant (not REQUEST_URI) also means a crafted URL cannot break setcookie().
	 */
	private static function cookie_path(): string {
		return defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/';
	}

	/**
	 * The login and key currently in play, or null.
	 *
	 * The cookie first, because that is where `stash_key()` put it. The query
	 * string is read as a fallback for the case where the redirect never
	 * happened — a page rendered outside the normal template stack, or a
	 * `template_redirect` short-circuited by another plugin — so a visitor
	 * following a link from their email always gets a form rather than a blank
	 * widget.
	 *
	 * @return array{login: string, key: string}|null
	 */
	public static function pending(): ?array {
		$cookie = isset( $_COOKIE[ self::cookie_name() ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ self::cookie_name() ] ) ) : '';

		if ( is_string( $cookie ) && 0 < strpos( $cookie, ':' ) ) {
			list( $login, $key ) = explode( ':', wp_unslash( $cookie ), 2 );

			return [
				'login' => $login,
				'key'   => $key,
			];
		}

		// phpcs:disable WordPress.Security.NonceVerification -- see stash_key().
		if ( self::ACTION === sanitize_key( wp_unslash( $_GET['action'] ?? '' ) ) && ! empty( $_GET['key'] ) && ! empty( $_GET['login'] ) ) {
			return [
				'login' => sanitize_text_field( wp_unslash( $_GET['login'] ) ),
				'key'   => preg_replace( '/[^a-zA-Z0-9]/', '', sanitize_text_field( wp_unslash( $_GET['key'] ) ) ),
			];
		}
		// phpcs:enable WordPress.Security.NonceVerification

		return null;
	}

	/**
	 * Throws the cookie away.
	 *
	 * Called once the key has been spent, and whenever it turns out to be
	 * invalid or expired — otherwise a dead key would keep putting the widget
	 * into its reset state on every subsequent visit.
	 */
	public static function forget(): void {
		setcookie( self::cookie_name(), ' ', time() - YEAR_IN_SECONDS, self::cookie_path(), COOKIE_DOMAIN, is_ssl(), true );

		unset( $_COOKIE[ self::cookie_name() ] );
	}

	/**
	 * The reset link for a given key, pointing at a page of this site.
	 *
	 * Same three arguments wp-login.php reads, in the same order this plugin's
	 * `stash_key()` looks for them.
	 *
	 * @param string $page       Page URL, already validated as same-site.
	 * @param string $key        The reset key.
	 * @param string $user_login The account's login.
	 */
	public static function link( string $page, string $key, string $user_login ): string {
		return add_query_arg(
			[
				'action' => self::ACTION,
				'key'    => rawurlencode( $key ),
				'login'  => rawurlencode( $user_login ),
			],
			$page
		);
	}

	/**
	 * The link WordPress itself would have put in the email.
	 *
	 * Rebuilt exactly as `retrieve_password()` builds it — same argument order,
	 * same `rawurlencode()`, same trailing `wp_lang` — so the swap below is an
	 * exact string replacement of a string this plugin computed the same way,
	 * not a pattern match against somebody else's output.
	 *
	 * `features/new-widgets/check-auth-forms.py` compares this expression
	 * against the line in `wp-includes/user.php` and fails if they drift, which
	 * is what keeps the swap from silently becoming a no-op after a WordPress
	 * release.
	 *
	 * @param string   $key        The reset key.
	 * @param string   $user_login The account's login.
	 * @param \WP_User $user_data  The account.
	 */
	public static function core_link( string $key, string $user_login, $user_data ): string {
		return network_site_url( 'wp-login.php?login=' . rawurlencode( $user_login ) . "&key=$key&action=rp", 'login' )
			. '&wp_lang=' . get_user_locale( $user_data );
	}

	/**
	 * Points the reset email at a page of this site instead of wp-login.php.
	 *
	 * Added to the scope for the duration of one `retrieve_password()` call and
	 * taken straight back out — the filter is global and the email it rewrites
	 * is somebody else's on the very next request.
	 *
	 * **If the replacement finds nothing the message is returned untouched**,
	 * which means the visitor gets WordPress's own working link rather than a
	 * broken one. That is the right failure: a plugin filtering the message at a
	 * lower priority may legitimately have rewritten the URL already.
	 *
	 * @param HookScope $scope Scope to register on.
	 * @param string    $page  Same-site page URL carrying the reset widget.
	 */
	public static function point_email_at( HookScope $scope, string $page ): void {
		$scope->filter(
			'retrieve_password_message',
			static function ( $message, $key, $user_login, $user_data ) use ( $page ) {
				return str_replace(
					self::core_link( $key, $user_login, $user_data ),
					self::link( $page, $key, $user_login ),
					(string) $message
				);
			},
			20,
			4
		);
	}
}
