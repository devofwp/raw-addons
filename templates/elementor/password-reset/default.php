<?php
/**
 * Template: Password Reset Form.
 *
 * Two forms, one of which is rendered. The markup is this plugin's, the
 * contract is WordPress's: the field names wp-login.php uses (`user_login` for
 * the request, `pass1` / `pass2` / `rp_key` for the reset), the same action
 * URLs, and the `lostpassword_form` action — which is where a captcha plugin
 * injects its field, and which validates on `lostpassword_errors`, a filter
 * `retrieve_password()` runs.
 *
 * @var string $_uid
 * @var array  $_settings
 * @var array  $_ajax
 * @var bool   $_logged_in
 * @var bool   $_show_form
 * @var bool   $_edit_mode
 * @var string $_state        'request' or 'reset'.
 * @var string $_rp_key       The verified reset key, in the reset state.
 * @var string $_link_target  Page the emailed link should point at, or ''.
 * @var string $_key_error    Set when a link was followed but did not verify.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rpw_ajax   = 'yes' === ( $use_ajax ?? 'yes' );
$rpw_labels = 'yes' === ( $show_labels ?? 'yes' );
$rpw_place  = 'yes' === ( $show_placeholders ?? '' );
$rpw_intro  = 'yes' === ( $show_intro ?? 'yes' );
$rpw_id     = ! empty( $_uid ) ? $_uid : 'rpw-reset';
$rpw_reset  = 'reset' === ( $_state ?? 'request' );

$wrapper_classes = [
	'raw-addons-password-reset',
	// The account-form family scope — AuthFormTrait keys every one of its
	// selectors on this, so it is load bearing rather than decoration.
	'raw-addons-auth-scope',
	// Emitted as a pair on purpose, so a theme can style either state without
	// resorting to :not(). Only one of them is ever on the element.
	$rpw_reset ? 'state-reset' : 'state-request',
];

if ( ! $rpw_labels ) {
	$wrapper_classes[] = 'labels-hidden';
}

/**
 * One text field. Both forms use it, which is what keeps the
 * placeholder/required/autocomplete handling from drifting between them.
 *
 * The field names themselves stay literal at the call sites below — they are
 * WordPress's contract, and a contract nobody can grep for is one that gets
 * broken quietly.
 *
 * @param array $f key, name, type, label, autocomplete.
 */
$rpw_field = static function ( array $f ) use ( $rpw_id, $rpw_place ) {
	$id = $rpw_id . '-' . $f['key'];
	?>
	<p class="raf-row raf-row-<?php echo esc_attr( $f['key'] ); ?>">
		<label class="raf-label" for="<?php echo esc_attr( $id ); ?>">
			<?php echo esc_html( $f['label'] ); ?>
		</label>
		<input
			type="<?php echo esc_attr( $f['type'] ); ?>"
			name="<?php echo esc_attr( $f['name'] ); ?>"
			id="<?php echo esc_attr( $id ); ?>"
			class="raf-input"
			autocomplete="<?php echo esc_attr( $f['autocomplete'] ); ?>"
			value=""
			required
			<?php if ( 'password' === $f['type'] ) : ?>
				spellcheck="false"
			<?php endif; ?>
			<?php if ( $rpw_place ) : ?>
				placeholder="<?php echo esc_attr( $f['label'] ); ?>"
			<?php endif; ?>
		/>
	</p>
	<?php
};
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">

	<?php if ( $_logged_in && ! $_show_form ) : ?>
		<?php
		// Shared with every other account form. `$_settings` rather than
		// get_defined_vars() — see the note in the partial.
		\RawAddons\Helper\Fns::get_template( 'elementor/auth-parts/signed-in', $_settings );
		?>
	<?php endif; ?>

	<?php if ( $_show_form ) : ?>

		<?php if ( ! empty( $_key_error ) ) : ?>
			<?php
			// Rendered by PHP rather than by the script, because this is the
			// state of the *page load* — the visitor followed a dead link and
			// has not submitted anything yet.
			?>
			<div class="raf-message is-error" role="alert"><?php echo esc_html( $_key_error ); ?></div>
		<?php endif; ?>

		<?php if ( $rpw_intro ) : ?>
			<p class="raf-intro">
				<?php
				echo esc_html(
					$rpw_reset
						? ( $intro_reset ?? __( 'Choose a new password for your account.', 'raw-addons' ) )
						: ( $intro_request ?? __( 'Enter your username or email address and we will send you a link to choose a new password.', 'raw-addons' ) )
				);
				?>
			</p>
		<?php endif; ?>

		<form
			name="<?php echo esc_attr( $rpw_id ); ?>"
			id="<?php echo esc_attr( $rpw_id ); ?>"
			class="raf-form"
			action="<?php echo esc_url( network_site_url( $rpw_reset ? 'wp-login.php?action=resetpass' : 'wp-login.php?action=lostpassword', 'login_post' ) ); ?>"
			method="post"
			<?php if ( $rpw_ajax ) : ?>
				data-raf-ajax="<?php echo esc_url( $_ajax['url'] ); ?>"
				data-raf-action="<?php echo esc_attr( $rpw_reset ? $_ajax['reset'] : $_ajax['request'] ); ?>"
				data-raf-nonce="<?php echo esc_attr( $_ajax['nonce'] ); ?>"
				<?php if ( ! $rpw_reset ) : ?>
					data-raf-errors="<?php echo esc_attr( 'yes' === ( $show_wp_errors ?? '' ) ? 'yes' : 'no' ); ?>"
				<?php endif; ?>
				data-raf-working="<?php echo esc_attr( $rpw_reset ? __( 'Saving…', 'raw-addons' ) : __( 'Sending…', 'raw-addons' ) ); ?>"
				data-raf-network-error="<?php esc_attr_e( 'Could not reach the server. Please try again.', 'raw-addons' ); ?>"
			<?php endif; ?>
		>
			<?php if ( $rpw_reset ) : ?>

				<?php
				$rpw_field(
					[
						'key'          => 'password',
						'name'         => 'pass1',
						'type'         => 'password',
						'label'        => $label_password ?? __( 'New Password', 'raw-addons' ),
						'autocomplete' => 'new-password',
					]
				);

				$rpw_field(
					[
						'key'          => 'password-confirm',
						'name'         => 'pass2',
						'type'         => 'password',
						'label'        => $label_password_confirm ?? __( 'Confirm New Password', 'raw-addons' ),
						'autocomplete' => 'new-password',
					]
				);
				?>

				<?php
				// wp-login.php posts the key back and compares it with the one
				// in the cookie, so a form rendered before a *second* reset was
				// requested cannot be submitted against the newer key. Same
				// check, same field name.
				?>
				<input type="hidden" name="rp_key" value="<?php echo esc_attr( $_rp_key ?? '' ); ?>" />

			<?php else : ?>

				<?php
				$rpw_field(
					[
						'key'          => 'user',
						'name'         => 'user_login',
						'type'         => 'text',
						'label'        => $label_user ?? __( 'Username or Email Address', 'raw-addons' ),
						'autocomplete' => 'username',
					]
				);

				/**
				 * Fires inside the lostpassword form tags, before the hidden fields.
				 *
				 * Where captcha plugins put their field. They validate on
				 * `lostpassword_errors`, which `retrieve_password()` runs — so a
				 * field added here reaches a check that actually happens.
				 *
				 * This action is documented in wp-login.php.
				 */
				do_action( 'lostpassword_form' );
				?>

				<?php
				// Where the emailed link should come back to. Empty means
				// WordPress's own wp-login.php link, which is also what an
				// off-site value falls back to server-side.
				?>
				<input type="hidden" name="reset_page" value="<?php echo esc_url( $_link_target ?? '' ); ?>" />

			<?php endif; ?>

			<?php
			// Shared with every account form worth protecting from a bot — and
			// the request form is the one that most needs it, because every
			// submission sends an email to somebody else's address.
			\RawAddons\Helper\Fns::get_template( 'elementor/auth-parts/honeypot', $_settings );
			?>

			<p class="raf-row raf-row-submit">
				<button type="submit" name="wp-submit" id="<?php echo esc_attr( $rpw_id . '-submit' ); ?>" class="raf-submit">
					<?php
					echo esc_html(
						$rpw_reset
							? ( $label_reset_submit ?? __( 'Save New Password', 'raw-addons' ) )
							: ( $label_request_submit ?? __( 'Send Reset Link', 'raw-addons' ) )
					);
					?>
				</button>
			</p>

			<?php
			// Always rendered, empty until the script has something to say —
			// so the message has a place to appear without the layout jumping.
			?>
			<div class="raf-message" role="alert" aria-live="polite"></div>
		</form>

		<?php if ( 'yes' === ( $show_login_link ?? 'yes' ) ) : ?>
			<?php
			// `??` is not enough: the URL control is present but empty until
			// somebody types in it, and an empty href would point the link at
			// the current page.
			$rpw_login_url = ! empty( $login_url['url'] ) ? $login_url['url'] : wp_login_url();
			?>
			<p class="raf-links">
				<a class="raf-login-link" href="<?php echo esc_url( $rpw_login_url ); ?>">
					<?php echo esc_html( $label_login_link ?? __( 'Back to sign in', 'raw-addons' ) ); ?>
				</a>
			</p>
		<?php endif; ?>
	<?php endif; ?>
</div>
