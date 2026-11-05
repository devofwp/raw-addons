<?php
/**
 * Ajax endpoint behind the Registration Form widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Ajax;

use RawAddons\Helper\AuthFns;
use RawAddons\Helper\HookScope;
use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class RegisterAjax
 *
 * Creates an account without leaving the page.
 *
 * Like `LoginAjax`, this is deliberately thin: **the account is created by
 * `register_new_user()` and by nothing else**. That one call is what runs
 * `register_post` and the `registration_errors` filter — which is where every
 * anti-spam, captcha and "who may register" plugin lives — what sends the
 * notification emails, and what fires the `register_new_user` action other
 * plugins build profiles from. Validating the username and email here and
 * calling `wp_insert_user()` would skip all of it and nothing would report it.
 *
 * Four things `register_new_user()` does *not* do, which this class therefore
 * has to:
 *
 * 1. **It does not check `users_can_register`.** wp-login.php checks that
 *    itself before calling it, so an endpoint that forgets is an open
 *    registration form on a site that has registration switched off.
 * 2. **It is not the multisite sign-up flow.** wp-login.php redirects to
 *    wp-signup.php on multisite, where registration is governed by the network
 *    `registration` option rather than by `users_can_register`. Rather than
 *    quietly creating a single-site user under network rules it was never
 *    checked against, this refuses and says where to go.
 * 3. **It cannot take a password.** It generates one and emails a link to set
 *    it. When the widget offers a password field the password is applied with
 *    `wp_set_password()` immediately afterwards — which also clears the
 *    activation key, so the emailed link cannot still be used.
 * 4. **It has no idea about a consent checkbox or a honeypot**, both of which
 *    are this widget's own.
 *
 * **On the consent checkbox and the other flags that travel with the request.**
 * There is no page for this handler to read the widget's settings from, so
 * `terms_required`, `has_password`, `auto_login` and `notify_user` are sent by
 * the browser and are therefore attacker-controlled — the same problem
 * `ProductFilterAjax` documents. Here it is contained rather than validated:
 * none of the four can reach a query or widen what gets created. The worst a
 * crafted request can do is register the way a *different* configuration of the
 * widget would have — skip its own consent tick, or ask for a password on a
 * form that did not offer one. The consent checkbox is a consent affordance and
 * a record (`rawadd_terms_accepted` user meta), not a security control, and no
 * client-rendered checkbox on any plugin can be more than that.
 *
 * On enumeration: unlike the login form, a registration form *has* to say
 * "that username is taken" — a visitor who is not told cannot register. That is
 * WordPress's own behaviour and it is not something a control can fix, so there
 * is no generic-error option here.
 */
class RegisterAjax {

	use SingletonTraits;

	const ACTION = 'raw_addons_register';

	public function __construct() {
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, [ $this, 'handle' ] );
	}

	/**
	 * Creates the account, or explains why not.
	 */
	public function handle() {
		check_ajax_referer( RawAddons()->nonceText, 'nonce' );

		if ( is_user_logged_in() ) {
			// Nothing to do, and answering anything else would let a stale form
			// in an open tab create accounts from a session that has since
			// changed hands.
			wp_send_json_error(
				[ 'message' => __( 'You are already logged in.', 'raw-addons' ) ],
				400
			);
		}

		if ( is_multisite() ) {
			wp_send_json_error(
				[ 'message' => __( 'Sign-ups on this network are handled by the network sign-up page.', 'raw-addons' ) ],
				400
			);
		}

		if ( ! get_option( 'users_can_register' ) ) {
			// register_new_user() does not check this — wp-login.php does.
			wp_send_json_error(
				[ 'message' => __( 'Registration is not open on this site.', 'raw-addons' ) ],
				403
			);
		}

		if ( AuthFns::honeypot_tripped() ) {
			wp_send_json_error( [ 'message' => AuthFns::generic_failure() ], 400 );
		}

		// phpcs:disable WordPress.Security.NonceVerification -- checked above.
		// The same two field names wp-login.php's register form uses, so a
		// plugin hooked on `register_post` or `register_form` finds what it
		// expects in $_POST.
		$user_login = isset( $_POST['user_login'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['user_login'] ) ) ) : '';
		$user_email = isset( $_POST['user_email'] ) ? trim( sanitize_email( wp_unslash( $_POST['user_email'] ) ) ) : '';

		// Passwords are never sanitised or trimmed: every byte the visitor
		// typed is part of it.
		$pass1 = isset( $_POST['pass1'] ) ? (string) wp_unslash( $_POST['pass1'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- password: every byte counts, compared as a hash.
		$pass2 = isset( $_POST['pass2'] ) ? (string) wp_unslash( $_POST['pass2'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- password: every byte counts, compared as a hash.

		$first_name = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
		$last_name  = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';

		$redirect = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';

		// These four ride along with the request because there is no page for the
		// handler to read the widget's settings from. See the class docblock for
		// what that does and does not mean.
		// Flags are signed by the widget. Without a valid signature a visitor gets the
		// safe defaults: no chosen password, no auto login (email ownership is verified).
		$flags          = AuthFns::flags();
		$wants_password = ! empty( $flags['has_password'] );
		$wants_login    = ! empty( $flags['auto_login'] );
		$terms_required = ! empty( $flags['terms_required'] );
		$terms_agreed   = ! empty( $_POST['rawadd_terms'] );
		$notify_user    = ! empty( $flags['notify_user'] );
		// phpcs:enable WordPress.Security.NonceVerification

		if ( '' === $user_login || '' === $user_email ) {
			wp_send_json_error(
				[ 'message' => __( 'Please enter a username and an email address.', 'raw-addons' ) ],
				400
			);
		}

		if ( AuthFns::throttled( 'register_ip|' . AuthFns::client_ip(), 5, HOUR_IN_SECONDS ) ) {
			wp_send_json_error(
				[ 'message' => __( 'Too many sign-ups from your connection. Please try again later.', 'raw-addons' ) ],
				429
			);
		}

		if ( $terms_required && ! $terms_agreed ) {
			wp_send_json_error(
				[ 'message' => __( 'Please agree to the terms before creating an account.', 'raw-addons' ) ],
				400
			);
		}

		if ( $wants_password ) {
			// Checked before the account is created, so a mistyped confirmation
			// does not leave a half-registered user behind.
			if ( '' === $pass1 ) {
				wp_send_json_error(
					[ 'message' => __( 'Please choose a password.', 'raw-addons' ) ],
					400
				);
			}

			if ( $pass1 !== $pass2 ) {
				wp_send_json_error(
					[ 'message' => __( 'The two passwords do not match.', 'raw-addons' ) ],
					400
				);
			}
		}

		$result = $this->create_user( $user_login, $user_email, $wants_password, $notify_user );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error(
				[ 'message' => $this->error_message( $result ) ],
				400
			);
		}

		$user_id = (int) $result;

		if ( $wants_password ) {
			// register_new_user() generated a password of its own and emailed a
			// link to set it. Replacing it here also clears the activation key
			// (see wp_set_password()), so that link cannot be used either.
			wp_set_password( $pass1, $user_id );

			// Otherwise wp-admin nags about "the auto-generated password" the
			// visitor never had.
			delete_user_meta( $user_id, 'default_password_nag' );
		}

		$this->save_profile( $user_id, $first_name, $last_name );

		if ( $terms_required && $terms_agreed ) {
			// A record of the consent, with the time it was given. The form
			// cannot *prove* it was ticked — see the class docblock — but when
			// it was, it is worth keeping.
			update_user_meta( $user_id, 'rawadd_terms_accepted', time() );
		}

		// Signing in is only possible when the visitor chose the password: there
		// is nothing to sign in *with* otherwise, which is why the widget's
		// control is conditioned on the password field.
		$signed_in = $wants_password && $wants_login
			? $this->sign_in( $user_login, $pass1 )
			: false;

		wp_send_json_success(
			[
				'message'  => $this->success_message( $wants_password, $signed_in ),
				// Only a signed-in visitor is sent anywhere. Redirecting someone
				// who still has to read their email would take the message off
				// the screen before they had read it.
				'redirect' => $signed_in ? AuthFns::safe_redirect( $redirect ) : '',
				// Nothing more for this form to do once the account exists, so
				// the shared module takes it off the page and leaves the
				// message. @see auth-form.js
				'done'     => true,
			]
		);
	}

	/**
	 * Creates the account through WordPress's own registration routine.
	 *
	 * @param string $login    Submitted username.
	 * @param string $email    Submitted email address.
	 * @param bool   $chosen   Whether the visitor supplied their own password.
	 * @param bool   $notify   Whether to send WordPress's new-account email to
	 *                         the visitor anyway when they did.
	 *
	 * @return int|\WP_Error New user id, or whatever registration objected to.
	 */
	private function create_user( string $login, string $email, bool $chosen, bool $notify ) {
		$scope = new HookScope();

		if ( $chosen && ! $notify ) {
			// WordPress's new-account email is a link to *set* a password,
			// which is exactly the wrong thing to send somebody who has just
			// chosen one. Only the visitor's copy is suppressed; the admin
			// notification is left alone.
			$scope->value( 'wp_send_new_user_notification_to_user', false );
		}

		try {
			return register_new_user( $login, $email );
		} finally {
			// In a finally so an exception thrown by somebody else's
			// `registration_errors` callback cannot leave the filter up for the
			// rest of the request.
			$scope->restore();
		}
	}

	/**
	 * Stores the optional profile fields.
	 *
	 * Neither is validated against a widget setting: a visitor setting their own
	 * name on their own new account is not something an allowlist protects
	 * anybody from.
	 *
	 * @param int    $user_id New user id.
	 * @param string $first   First name, already sanitised.
	 * @param string $last    Last name, already sanitised.
	 */
	private function save_profile( int $user_id, string $first, string $last ): void {
		$fields = array_filter(
			[
				'first_name' => $first,
				'last_name'  => $last,
			]
		);

		if ( ! $fields ) {
			return;
		}

		$fields['ID'] = $user_id;

		wp_update_user( $fields );

		$name = trim( $first . ' ' . $last );

		if ( '' !== $name ) {
			// wp_update_user() does not derive the display name from the two
			// halves, so without this every new account is shown by its
			// username.
			wp_update_user(
				[
					'ID'           => $user_id,
					'display_name' => $name,
				]
			);
		}
	}

	/**
	 * Signs the new account in.
	 *
	 * Through `wp_signon()` and nothing else, for the same reason `LoginAjax`
	 * does: that is what runs the `authenticate` chain, so a two-factor or
	 * role-restriction plugin still gets its say. If it refuses, the account
	 * still exists and the visitor is told to sign in — which is the honest
	 * outcome, rather than setting an auth cookie by hand and bypassing the
	 * plugin that just said no.
	 *
	 * @param string $login    Username.
	 * @param string $password The password the visitor chose.
	 */
	private function sign_in( string $login, string $password ): bool {
		$user = wp_signon(
			[
				'user_login'    => $login,
				'user_password' => $password,
				'remember'      => false,
			],
			is_ssl()
		);

		if ( is_wp_error( $user ) ) {
			return false;
		}

		// wp_signon() sets the auth cookie but not the current user for the rest
		// of *this* request, which matters for anything hooked on `wp_login`
		// that asks who is logged in.
		wp_set_current_user( $user->ID );

		// No do_action( 'wp_login' ) here: wp_signon() already fires it, and firing it
		// twice makes login-audit and limit-login plugins count every login double.

		return true;
	}

	/**
	 * What to say once the account exists.
	 *
	 * @param bool $chosen    Whether the visitor set their own password.
	 * @param bool $signed_in Whether they were signed in as well.
	 */
	private function success_message( bool $chosen, bool $signed_in ): string {
		if ( $signed_in ) {
			return __( 'Account created. One moment…', 'raw-addons' );
		}

		if ( $chosen ) {
			return __( 'Account created. You can now sign in.', 'raw-addons' );
		}

		return __( 'Account created. Check your email for a link to set your password.', 'raw-addons' );
	}

	/**
	 * The message for a refused registration.
	 *
	 * WordPress's registration errors are markup — a `<strong>Error:</strong>`
	 * prefix, and a link to the login page when the email is already in use —
	 * and they are worth keeping: "that username is taken" is exactly what the
	 * visitor needs to hear.
	 *
	 * @param \WP_Error $error Whatever register_new_user() came back with.
	 */
	private function error_message( $error ): string {
		$message = $error->get_error_message();

		return $message ? wp_kses_post( $message ) : __( 'Could not create the account. Please try again.', 'raw-addons' );
	}
}
