<?php
/**
 * Ajax endpoint behind the Login Form widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Ajax;

use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class LoginAjax
 *
 * Signs a visitor in without leaving the page.
 *
 * This is an authentication endpoint on a public page, so it is deliberately
 * thin and deliberately boring. Four rules it keeps:
 *
 * 1. **It authenticates through `wp_signon()`, never by hand.** That is what
 *    runs the whole `authenticate` filter chain — which is where two-factor
 *    plugins, "limit login attempts" plugins and role restrictions live — and
 *    what fires `wp_login_failed` on the way out (in `wp_authenticate()`,
 *    wp-includes/pluggable.php). An endpoint that checked the password itself
 *    would silently bypass every one of those.
 * 2. **It does not say whether an account exists.** WordPress's own errors do:
 *    `invalid_username` and `invalid_email` mean "no such account" while
 *    `incorrect_password` means "wrong password", which together are a username
 *    enumeration oracle. wp-login.php has always leaked this, but a login form
 *    embedded on a public marketing page is a much more inviting target, so the
 *    default here is one message for both. The widget can opt back into
 *    WordPress's own wording.
 * 3. **It refuses to redirect off-site.** `wp_validate_redirect()` with the home
 *    URL as the fallback, so a tampered `redirect_to` cannot turn the form into
 *    an open redirect.
 * 4. **It does nothing at all for someone already logged in**, so a stale form
 *    left open in a tab cannot be replayed to re-authenticate as somebody else.
 */
class LoginAjax {

	use SingletonTraits;

	const ACTION = 'raw_addons_login';

	/**
	 * Error codes that mean "there is no such account".
	 *
	 * Collapsed into the same message as a wrong password unless the widget
	 * says otherwise. @see is_enumerating()
	 */
	const ACCOUNT_CODES = [ 'invalid_username', 'invalid_email', 'invalid_email_or_username' ];

	public function __construct() {
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, [ $this, 'handle' ] );
	}

	/**
	 * Signs the visitor in, or explains why not.
	 */
	public function handle() {
		check_ajax_referer( RawAddons()->nonceText, 'nonce' );

		if ( is_user_logged_in() ) {
			// Nothing to do, and answering anything else would let a stale form
			// in an open tab be replayed against a session that has since
			// changed hands.
			wp_send_json_error(
				[ 'message' => __( 'You are already logged in.', 'raw-addons' ) ],
				400
			);
		}

		// phpcs:disable WordPress.Security.NonceVerification -- checked above.
		$user_login = isset( $_POST['log'] ) ? trim( wp_unslash( $_POST['log'] ) ) : '';
		// The password is deliberately not sanitised or trimmed: every byte the
		// visitor typed is part of it, and wp_check_password() compares against
		// a hash of exactly those bytes.
		$password   = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '';
		$remember   = ! empty( $_POST['rememberme'] );
		$redirect   = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
		$generic    = empty( $_POST['show_wp_errors'] );
		// phpcs:enable WordPress.Security.NonceVerification

		if ( '' === $user_login || '' === $password ) {
			wp_send_json_error(
				[ 'message' => __( 'Please enter a username and a password.', 'raw-addons' ) ],
				400
			);
		}

		$user = wp_signon(
			[
				'user_login'    => $user_login,
				'user_password' => $password,
				'remember'      => $remember,
			],
			is_ssl()
		);

		if ( is_wp_error( $user ) ) {
			wp_send_json_error(
				[ 'message' => $this->error_message( $user, $generic ) ],
				401
			);
		}

		// wp_signon() sets the auth cookie but not the current user for the
		// rest of *this* request, which matters for anything hooked on
		// `wp_login` that asks who is logged in.
		wp_set_current_user( $user->ID );

		/** This action is documented in wp-includes/user.php */
		do_action( 'wp_login', $user->user_login, $user );

		wp_send_json_success(
			[
				'message'  => __( 'Signed in. One moment…', 'raw-addons' ),
				'redirect' => $this->safe_redirect( $redirect ),
			]
		);
	}

	/**
	 * The message to show for a failed sign-in.
	 *
	 * @param \WP_Error $error   Whatever wp_signon() came back with.
	 * @param bool      $generic Whether to collapse "no such account" into the
	 *                           same message as a wrong password.
	 */
	private function error_message( $error, bool $generic ): string {
		$code = $error->get_error_code();

		if ( $generic && in_array( $code, self::ACCOUNT_CODES, true ) ) {
			return __( 'Those details were not recognised. Please check and try again.', 'raw-addons' );
		}

		if ( $generic && 'incorrect_password' === $code ) {
			// The same sentence as above, on purpose: two different messages
			// are what makes the pair an oracle.
			return __( 'Those details were not recognised. Please check and try again.', 'raw-addons' );
		}

		$message = $error->get_error_message();

		// WordPress's login errors are markup — `<strong>Error:</strong>` and,
		// for a wrong password, a "Lost your password?" link. The tags are kept
		// (wp_kses_post on the way out of the JS side) but a raw error with no
		// message at all must still say something.
		return $message ? wp_kses_post( $message ) : __( 'Sign in failed. Please try again.', 'raw-addons' );
	}

	/**
	 * Where to send the visitor once they are in.
	 *
	 * `wp_validate_redirect()` refuses any host but this one, falling back to
	 * the home page — without it a tampered `redirect_to` would make every
	 * login form on the site an open redirect.
	 */
	private function safe_redirect( string $redirect ): string {
		$fallback = home_url( '/' );

		if ( '' === $redirect ) {
			return $fallback;
		}

		return wp_validate_redirect( $redirect, $fallback );
	}
}
