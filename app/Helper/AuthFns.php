<?php
/**
 * The pieces every account-form endpoint needs.
 *
 * Login, Registration and Password Reset are three different endpoints, but
 * three of their concerns are identical: a honeypot that has to be named the
 * same in the template and in the handler, a redirect that must never leave the
 * site, and a refusal message that must not say *why* it refused.
 *
 * Extracted when Password Reset became the third widget to want all three.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AuthFns {

	/**
	 * Count an attempt and report whether the limit is exceeded within the window.
	 * Used to stop email bombing and mass sign-ups from one source.
	 *
	 * @param string $key    Bucket name (already unique per action and subject).
	 * @param int    $limit  Allowed attempts per window.
	 * @param int    $window Window length in seconds.
	 *
	 * @return bool True when the caller must refuse.
	 */
	public static function throttled( $key, $limit, $window ) {
		$name  = 'rawadd_rl_' . md5( $key );
		$count = (int) get_transient( $name );
		if ( $count >= $limit ) {
			return true;
		}
		set_transient( $name, $count + 1, $window );

		return false;
	}

	/**
	 * Client IP as seen by the server. Forwarded headers are not trusted: anyone can send them.
	 *
	 * @return string
	 */
	public static function client_ip() {
		return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	}

	/**
	 * Hidden fields carrying widget flags (show errors, password field, auto login…) with a
	 * server signature, so a visitor cannot switch them on by editing the request.
	 *
	 * @param array $flags Flag name => bool.
	 *
	 * @return string HTML.
	 */
	public static function flags_fields( array $flags ) {
		$payload = http_build_query( array_map( function ( $value ) {
			return $value ? 1 : 0;
		}, $flags ) );

		return '<input type="hidden" name="rawadd_flags" value="' . esc_attr( $payload ) . '" />'
			. '<input type="hidden" name="rawadd_flags_sig" value="' . esc_attr( Fns::sign( 'auth|' . $payload ) ) . '" />';
	}

	/**
	 * Read the signed widget flags from the request. Missing or edited flags give an empty
	 * array, so every handler falls back to its safe default.
	 *
	 * @return array Flag name => 0|1.
	 */
	public static function flags() {
		// phpcs:disable WordPress.Security.NonceVerification -- callers verify the nonce first.
		$payload   = isset( $_POST['rawadd_flags'] ) && is_string( $_POST['rawadd_flags'] ) ? sanitize_text_field( wp_unslash( $_POST['rawadd_flags'] ) ) : '';
		$signature = isset( $_POST['rawadd_flags_sig'] ) && is_string( $_POST['rawadd_flags_sig'] ) ? sanitize_text_field( wp_unslash( $_POST['rawadd_flags_sig'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification

		if ( '' === $payload || ! Fns::verify_signature( 'auth|' . $payload, $signature ) ) {
			return [];
		}
		parse_str( $payload, $flags );

		return array_map( 'absint', (array) $flags );
	}

	/**
	 * The honeypot field's name.
	 *
	 * Hidden from people, irresistible to a bot that fills every input it
	 * finds. One constant because the template emits it and the handler reads
	 * it, and a typo in either would disable the trap with nothing to report.
	 */
	const HONEYPOT = 'rawadd_hp';

	/**
	 * Whether the honeypot was filled in.
	 *
	 * Read straight from `$_POST`: every caller has already checked the nonce,
	 * which is the only ordering that matters here.
	 */
	public static function honeypot_tripped(): bool {
		// phpcs:ignore WordPress.Security.NonceVerification -- callers check first.
		$value = isset( $_POST[ self::HONEYPOT ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ self::HONEYPOT ] ) ) ) : '';

		return '' !== $value;
	}

	/**
	 * The one message a refused submission gets.
	 *
	 * Deliberately says nothing about *why*. Telling a bot that it fell into
	 * the honeypot only tells whoever wrote it which field to leave alone next
	 * time.
	 */
	public static function generic_failure(): string {
		return __( 'Could not complete that request. Please try again.', 'raw-addons' );
	}

	/**
	 * A redirect that cannot leave this site.
	 *
	 * Every account form puts its destination in a hidden field, and every
	 * hidden field is editable in devtools — so the widget's own validation can
	 * never be the only one. `wp_validate_redirect()` refuses any host but this
	 * one.
	 *
	 * **The fallback is a parameter because the right answer differs.** Sending
	 * somebody to the home page is the sensible default for "where do I go now
	 * that I am signed in". It is the wrong answer for the password reset
	 * widget, which asks a different question — "which page should the emailed
	 * link come back to" — and whose correct answer for an unusable URL is
	 * *nothing*, leaving WordPress's own wp-login.php link in the email rather
	 * than pointing it at a home page that carries no reset form. Passing `''`
	 * says so; hand-rolling the check at the call site is how three copies of
	 * this drift apart.
	 *
	 * @param string      $redirect Whatever arrived with the request.
	 * @param string|null $fallback What to use when it is empty or off-site.
	 *                              Defaults to the home page.
	 */
	public static function safe_redirect( string $redirect, ?string $fallback = null ): string {
		if ( null === $fallback ) {
			$fallback = home_url( '/' );
		}

		if ( '' === $redirect ) {
			return $fallback;
		}

		return (string) wp_validate_redirect( $redirect, $fallback );
	}
}
