<?php
/**
 * Ajax endpoints behind the Password Reset Form widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Ajax;

use RawAddons\Helper\AuthFns;
use RawAddons\Helper\Fns;
use RawAddons\Helper\HookScope;
use RawAddons\Helper\PasswordResetFns;
use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PasswordResetAjax
 *
 * Two halves of one job, and they are genuinely two requests: "email me a link"
 * and, some minutes later from a different page load, "here is my new
 * password".
 *
 * Both delegate, for the reason the rest of this family does:
 *
 * - **`retrieve_password()`** finds the account, runs `lostpassword_post` and
 *   the `lostpassword_errors` / `lostpassword_user_data` filters — where
 *   captcha and rate-limiting plugins live — generates the key, and sends the
 *   mail through `retrieve_password_title` / `retrieve_password_message` /
 *   `retrieve_password_notification_email` so a site that has customised that
 *   email keeps its customisation.
 * - **`check_password_reset_key()` and `reset_password()`** verify the key and
 *   store the password, firing `validate_password_reset` in between — which is
 *   where password-policy plugins refuse a weak one — and `password_reset` /
 *   `after_password_reset` afterwards.
 *
 * What neither does, and so this class must:
 *
 * 1. **`retrieve_password()` says whether an account exists.**
 *    `invalid_email` and `invalidcombo` both mean "no such account", and on a
 *    form sitting on a public page that is a free account-enumeration oracle.
 *    The default here is to answer "if that account exists, a link is on its
 *    way" either way — the same treatment, and the same opt-out control, as the
 *    login form's error wording.
 * 2. **Neither has any idea about a honeypot**, and a lost-password form is an
 *    outbound-email amplifier: every submission sends a mail to somebody else's
 *    address. It is the one form in this family a bot most wants.
 * 3. **wp-login.php, not `reset_password()`, is what compares the posted key
 *    against the stored one.** The key that counts comes from the cookie; the
 *    posted `rp_key` is compared to it with `hash_equals()`, exactly as
 *    wp-login.php does, so a form left open while a *second* reset was
 *    requested cannot be submitted against the newer key.
 */
class PasswordResetAjax {

	use SingletonTraits;

	/** "Email me a link." */
	const ACTION_REQUEST = 'raw_addons_lost_password';

	/** "Here is my new password." */
	const ACTION_RESET = 'raw_addons_reset_password';

	/**
	 * Error codes from `retrieve_password()` that mean "there is no such
	 * account". Collapsed into the ordinary success message unless the widget
	 * opts into WordPress's wording. @see handle_request()
	 */
	const ACCOUNT_CODES = [ 'invalid_email', 'invalidcombo', 'invalid_username' ];

	public function __construct() {
		add_action( 'wp_ajax_' . self::ACTION_REQUEST, [ $this, 'handle_request' ] );
		add_action( 'wp_ajax_nopriv_' . self::ACTION_REQUEST, [ $this, 'handle_request' ] );
		add_action( 'wp_ajax_' . self::ACTION_RESET, [ $this, 'handle_reset' ] );
		add_action( 'wp_ajax_nopriv_' . self::ACTION_RESET, [ $this, 'handle_reset' ] );
	}

	// -------------------------------------------------------------------------
	// "Email me a link"
	// -------------------------------------------------------------------------

	public function handle_request() {
		check_ajax_referer( RawAddons()->nonceText, 'nonce' );

		if ( AuthFns::honeypot_tripped() ) {
			wp_send_json_error( [ 'message' => AuthFns::generic_failure() ], 400 );
		}

		// phpcs:disable WordPress.Security.NonceVerification -- checked above.
		// The same field name wp-login.php's lost-password form uses, so a
		// plugin hooked on `lostpassword_post` finds what it expects.
		$user_login = isset( $_POST['user_login'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['user_login'] ) ) ) : '';
		$generic    = empty( AuthFns::flags()['errors'] ); // signed by the widget, never taken from the visitor
		$page       = isset( $_POST['reset_page'] ) ? esc_url_raw( wp_unslash( $_POST['reset_page'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification

		if ( '' === $user_login ) {
			wp_send_json_error(
				[ 'message' => __( 'Please enter your username or email address.', 'raw-addons' ) ],
				400
			);
		}

		// Throttle per account and per IP. Over the limit, answer exactly like a sent email so
		// the limit reveals nothing, but send nothing.
		$account_key = 'reset_account|' . strtolower( $user_login );
		$ip_key      = 'reset_ip|' . AuthFns::client_ip();
		if ( AuthFns::throttled( $ip_key, 10, HOUR_IN_SECONDS ) || AuthFns::throttled( $account_key, 3, 15 * MINUTE_IN_SECONDS ) ) {
			wp_send_json_success(
				[
					'message' => $this->sent_message(),
					'done'    => true,
				]
			);
		}

		$result = $this->send_link( $user_login, $page );

		if ( is_wp_error( $result ) ) {
			$code = $result->get_error_code();

			// In generic mode every failure looks like a sent email: errors such as
			// "could not send" only happen for real accounts and would reveal them.
			if ( $generic ) {
				// Answered as a success on purpose. Two different answers for
				// "that account exists" and "it does not" is the whole oracle,
				// and nothing has actually gone wrong from the visitor's point
				// of view — they mistyped, and they will notice when no email
				// arrives.
				wp_send_json_success(
					[
						'message' => $this->sent_message(),
						'done'    => true,
					]
				);
			}

			$message = $result->get_error_message();

			wp_send_json_error(
				[
					'message' => $message
						? wp_kses_post( $message )
						: __( 'Could not send the reset link. Please try again.', 'raw-addons' ),
				],
				400
			);
		}

		wp_send_json_success(
			[
				'message' => $this->sent_message(),
				// The form has nothing more to do — submitting it again only
				// sends a second email. @see auth-form.js
				'done'    => true,
			]
		);
	}

	/**
	 * Asks WordPress to send the reset email.
	 *
	 * @param string $user_login Username or email address, as typed.
	 * @param string $page       Page the link should point at, if any.
	 *
	 * @return true|\WP_Error
	 */
	private function send_link( string $user_login, string $page ) {
		$scope = new HookScope();
		$page  = $this->reset_page( $page );

		if ( '' !== $page ) {
			PasswordResetFns::point_email_at( $scope, $page );
		}

		try {
			return retrieve_password( $user_login );
		} finally {
			// In a finally because a `lostpassword_post` callback is somebody
			// else's code and may throw. A filter on the reset email left
			// standing would rewrite the *next* one on this request.
			$scope->restore();
		}
	}

	/**
	 * The page the emailed link should point at.
	 *
	 * The widget sends this because the endpoint has no page to read it from,
	 * which makes it attacker-controlled — so it is put through
	 * `wp_validate_redirect()` and anything off-site becomes an empty string
	 * and leaves WordPress's own wp-login.php link in the email.
	 *
	 * The residual risk is deliberately accepted and worth stating: a crafted
	 * request can make the link in *somebody else's* email point at a different
	 * page **of this site**. The key still only ever reaches the account
	 * owner's mailbox, and every destination is a page the site's own authors
	 * published, so this cannot move the key to an attacker.
	 *
	 * @param string $page Whatever arrived with the request.
	 */
	private function reset_page( string $page ): string {
		// The page must be the one the widget printed (signed on render), so a
		// visitor cannot point someone else's reset email at a page of their choice.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- the caller verified the nonce.
		$signature = isset( $_POST['reset_page_sig'] ) ? sanitize_text_field( wp_unslash( $_POST['reset_page_sig'] ) ) : '';
		if ( '' === $page || ! Fns::verify_signature( 'reset_page|' . $page, $signature ) ) {
			return '';
		}

		// An empty fallback rather than the home page: a reset link pointing at
		// a page with no reset form on it is worse than WordPress's own link,
		// and '' is what tells send_link() to leave the email alone.
		return AuthFns::safe_redirect( $page, '' );
	}

	/**
	 * The one thing a request is ever told.
	 *
	 * Worded so it is true whether or not the account existed — which is the
	 * point. @see ACCOUNT_CODES
	 */
	private function sent_message(): string {
		return __( 'If an account matches that, a link to reset the password is on its way. Check your email.', 'raw-addons' );
	}

	// -------------------------------------------------------------------------
	// "Here is my new password"
	// -------------------------------------------------------------------------

	public function handle_reset() {
		check_ajax_referer( RawAddons()->nonceText, 'nonce' );

		if ( AuthFns::honeypot_tripped() ) {
			wp_send_json_error( [ 'message' => AuthFns::generic_failure() ], 400 );
		}

		$pending = PasswordResetFns::pending();

		if ( ! $pending ) {
			wp_send_json_error( [ 'message' => $this->bad_key_message() ], 400 );
		}

		// phpcs:disable WordPress.Security.NonceVerification -- checked above.
		$posted_key = isset( $_POST['rp_key'] ) ? preg_replace( '/[^a-zA-Z0-9]/', '', sanitize_text_field( wp_unslash( $_POST['rp_key'] ) ) ) : ''; // core reset keys are alphanumeric.

		// wp-login.php's check, and worth keeping: the key that counts is the
		// one in the cookie, and a form rendered before a *second* reset was
		// requested would otherwise still submit against the older one.
		// hash_equals() rather than !== so the comparison is constant-time.
		if ( ! hash_equals( $pending['key'], $posted_key ) ) {
			PasswordResetFns::forget();
			wp_send_json_error( [ 'message' => $this->bad_key_message() ], 400 );
		}

		$user = check_password_reset_key( $pending['key'], $pending['login'] );

		if ( is_wp_error( $user ) ) {
			// A dead key must not keep putting the widget back into its reset
			// state on every later visit.
			PasswordResetFns::forget();

			wp_send_json_error(
				[
					'message' => 'expired_key' === $user->get_error_code()
						? __( 'That reset link has expired. Please request a new one.', 'raw-addons' )
						: $this->bad_key_message(),
				],
				400
			);
		}

		// Passwords are read byte for byte — no sanitising, no escaping. The
		// one exception is the trim below, which is what wp-login.php does and
		// is about *setting* a password rather than checking one.
		$pass1 = isset( $_POST['pass1'] ) ? (string) wp_unslash( $_POST['pass1'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- password: every byte counts, compared as a hash.
		$pass2 = isset( $_POST['pass2'] ) ? (string) wp_unslash( $_POST['pass2'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- password: every byte counts, compared as a hash.
		// phpcs:enable WordPress.Security.NonceVerification

		if ( '' === $pass1 || '' === trim( $pass1 ) ) {
			wp_send_json_error(
				[ 'message' => __( 'The password cannot be empty, or a space or all spaces.', 'raw-addons' ) ],
				400
			);
		}

		// wp-login.php trims the new password and hands the *trimmed* value on,
		// so a `validate_password_reset` callback reading $_POST['pass1'] sees
		// the same string that is about to be stored. Matched here for the same
		// reason: a password policy plugin has to be looking at the real value.
		$pass1 = trim( $pass1 );
		$_POST['pass1'] = $pass1; // phpcs:ignore WordPress.Security.NonceVerification

		if ( $pass1 !== trim( $pass2 ) ) {
			wp_send_json_error(
				[ 'message' => __( 'The two passwords do not match.', 'raw-addons' ) ],
				400
			);
		}

		$errors = new \WP_Error();

		/** This action is documented in wp-login.php */
		do_action( 'validate_password_reset', $errors, $user ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook, applied on purpose.

		if ( $errors->has_errors() ) {
			wp_send_json_error(
				[ 'message' => wp_kses_post( $errors->get_error_message() ) ],
				400
			);
		}

		reset_password( $user, $pass1 );

		// The key is spent. Without this the widget would go on offering the
		// reset form, against a key that no longer verifies.
		PasswordResetFns::forget();

		wp_send_json_success(
			[
				'message' => __( 'Your password has been reset. You can now sign in.', 'raw-addons' ),
				// Deliberately no sign-in and no redirect: WordPress ends its
				// own reset on a page that says "log in", and reset_password()
				// has just destroyed every session for the account. Handing out
				// a new one from a link that arrived by email would be a
				// different security decision than the one WordPress made.
				'done'    => true,
			]
		);
	}

	/**
	 * One message for every way a key can fail to be usable.
	 *
	 * "No such key", "wrong key" and "key for a different account" are all the
	 * same thing to the visitor, and telling them apart would help nobody but
	 * somebody guessing keys.
	 */
	private function bad_key_message(): string {
		return __( 'That reset link is not valid. Please request a new one.', 'raw-addons' );
	}
}
