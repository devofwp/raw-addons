<?php
/**
 * Template: Registration Form.
 *
 * The markup is this plugin's, the *contract* is WordPress's: the field names
 * wp-login.php's register form uses (`user_login`, `user_email`,
 * `redirect_to`), the same action URL, the `register_form` action — which is
 * where captcha and anti-spam plugins inject their fields — and the
 * `registration_redirect` filter. Dropping any of them would quietly disable
 * somebody else's plugin with nothing to report it.
 *
 * Two fields are this widget's own rather than WordPress's: the honeypot
 * (`AuthFns::HONEYPOT`, shared with the other account forms) and the consent
 * checkbox.
 *
 * @var string $_uid
 * @var array  $_settings
 * @var array  $_ajax
 * @var bool   $_logged_in
 * @var bool   $_show_form
 * @var bool   $_edit_mode
 * @var bool   $_open
 * @var string $_redirect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rrf_ajax   = 'yes' === ( $use_ajax ?? 'yes' );
$rrf_two    = 'two-column' === ( $form_layout ?? 'stacked' );
$rrf_labels = 'yes' === ( $show_labels ?? 'yes' );
$rrf_place  = 'yes' === ( $show_placeholders ?? '' );
$rrf_pass   = 'yes' === ( $show_password ?? 'yes' );
$rrf_terms  = 'yes' === ( $show_terms ?? '' );
$rrf_id     = ! empty( $_uid ) ? $_uid : 'rrf-register';

$wrapper_classes = [
	'raw-addons-registration-form',
	// The account-form family scope — AuthFormTrait keys every one of its
	// selectors on this, so it is load bearing rather than decoration.
	'raw-addons-auth-scope',
	'layout-' . ( $rrf_two ? 'two-column' : 'stacked' ),
];

if ( ! $rrf_labels ) {
	$wrapper_classes[] = 'labels-hidden';
}

/**
 * Filters the registration redirect URL.
 *
 * Applied exactly as wp-login.php applies it to its own hidden field, so a
 * plugin that redirects new members somewhere is honoured here too. The value
 * is validated again server-side by RegisterAjax, which is what stops this
 * being an open redirect whatever comes back.
 *
 * This filter is documented in wp-login.php.
 */
$rrf_redirect = (string) apply_filters( 'registration_redirect', $_redirect, new WP_Error() );

/**
 * One text field. Every input on this form is the same shape, and writing it
 * out six times is how the `placeholder`/`required`/`autocomplete` handling
 * drifts between them.
 *
 * @param array $f name, type, label, autocomplete, required, id.
 */
$rrf_field = static function ( array $f ) use ( $rrf_id, $rrf_place ) {
	$id = $rrf_id . '-' . $f['name'];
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
			<?php if ( ! empty( $f['required'] ) ) : ?>
				required
			<?php endif; ?>
			<?php if ( 'password' === $f['type'] ) : ?>
				spellcheck="false"
			<?php endif; ?>
			<?php if ( $rrf_place ) : ?>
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

	<?php if ( ! $_open && ! $_logged_in ) : ?>
		<p class="raf-closed">
			<?php echo esc_html( $label_closed ?? __( 'Registration is not open on this site.', 'raw-addons' ) ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! $_open && $_edit_mode ) : ?>
		<p class="raf-editor-note">
			<?php esc_html_e( 'Only you can see the form below: registration is off in Settings → General, so visitors see the message above instead. It is rendered here so it can still be styled.', 'raw-addons' ); ?>
		</p>
	<?php endif; ?>

	<?php if ( $_show_form ) : ?>
		<form
			name="<?php echo esc_attr( $rrf_id ); ?>"
			id="<?php echo esc_attr( $rrf_id ); ?>"
			class="raf-form"
			action="<?php echo esc_url( site_url( 'wp-login.php?action=register', 'login_post' ) ); ?>"
			method="post"
			novalidate="novalidate"
			<?php if ( $rrf_ajax ) : ?>
				data-raf-ajax="<?php echo esc_url( $_ajax['url'] ); ?>"
				data-raf-action="<?php echo esc_attr( $_ajax['action'] ); ?>"
				data-raf-nonce="<?php echo esc_attr( $_ajax['nonce'] ); ?>"
				data-raf-working="<?php esc_attr_e( 'Creating your account…', 'raw-addons' ); ?>"
				data-raf-network-error="<?php esc_attr_e( 'Could not reach the server. Please try again.', 'raw-addons' ); ?>"
			<?php endif; ?>
		>
			<?php
			$rrf_field(
				[
					'key'          => 'username',
					'name'         => 'user_login',
					'type'         => 'text',
					'label'        => $label_username ?? __( 'Username', 'raw-addons' ),
					'autocomplete' => 'username',
					'required'     => true,
				]
			);

			$rrf_field(
				[
					'key'          => 'email',
					'name'         => 'user_email',
					'type'         => 'email',
					'label'        => $label_email ?? __( 'Email', 'raw-addons' ),
					'autocomplete' => 'email',
					'required'     => true,
				]
			);

			if ( 'yes' === ( $show_first_name ?? '' ) ) {
				$rrf_field(
					[
						'key'          => 'first-name',
						'name'         => 'first_name',
						'type'         => 'text',
						'label'        => $label_first_name ?? __( 'First Name', 'raw-addons' ),
						'autocomplete' => 'given-name',
					]
				);
			}

			if ( 'yes' === ( $show_last_name ?? '' ) ) {
				$rrf_field(
					[
						'key'          => 'last-name',
						'name'         => 'last_name',
						'type'         => 'text',
						'label'        => $label_last_name ?? __( 'Last Name', 'raw-addons' ),
						'autocomplete' => 'family-name',
					]
				);
			}

			if ( $rrf_pass ) {
				$rrf_field(
					[
						'key'          => 'password',
						'name'         => 'pass1',
						'type'         => 'password',
						'label'        => $label_password ?? __( 'Password', 'raw-addons' ),
						'autocomplete' => 'new-password',
						'required'     => true,
					]
				);

				$rrf_field(
					[
						'key'          => 'password-confirm',
						'name'         => 'pass2',
						'type'         => 'password',
						'label'        => $label_password_confirm ?? __( 'Confirm Password', 'raw-addons' ),
						'autocomplete' => 'new-password',
						'required'     => true,
					]
				);
			}
			?>

			<?php
			/**
			 * Fires following the 'Email' field in the user registration form.
			 *
			 * Where captcha and anti-spam plugins put their fields. They
			 * validate on `registration_errors`, which `register_new_user()`
			 * runs — so a field added here reaches a check that actually
			 * happens.
			 *
			 * This action is documented in wp-login.php.
			 */
			do_action( 'register_form' );
			?>

			<?php if ( $rrf_terms ) : ?>
				<?php
				$rrf_terms_url  = $terms_url['url'] ?? '';
				$rrf_terms_word = $label_terms_link ?? __( 'terms and conditions', 'raw-addons' );
				$rrf_terms_link = $rrf_terms_url
					? sprintf(
						'<a href="%s"%s%s>%s</a>',
						esc_url( $rrf_terms_url ),
						! empty( $terms_url['is_external'] ) ? ' target="_blank"' : '',
						! empty( $terms_url['nofollow'] ) ? ' rel="nofollow"' : '',
						esc_html( $rrf_terms_word )
					)
					: esc_html( $rrf_terms_word );

				// The sentence is escaped first, then the already-escaped link
				// is substituted into it — so a `<` typed into the control is
				// text, and the only markup here is the link this template
				// built.
				$rrf_terms_text = esc_html( (string) ( $label_terms ?? __( 'I agree to the %s.', 'raw-addons' ) ) );
				$rrf_terms_text = false === strpos( $rrf_terms_text, '%s' )
					? $rrf_terms_text . ' ' . $rrf_terms_link
					: str_replace( '%s', $rrf_terms_link, $rrf_terms_text );
				?>
				<p class="raf-row raf-row-terms">
					<label class="raf-check">
						<input type="checkbox" name="rawadd_terms" id="<?php echo esc_attr( $rrf_id . '-terms' ); ?>" value="1" required />
						<span class="raf-terms-text">
							<?php echo wp_kses_post( $rrf_terms_text ); ?>
						</span>
					</label>
				</p>
			<?php endif; ?>

			<?php
			// Shared with every account form that is worth protecting from a
			// bot. `$_settings` rather than get_defined_vars() — see the note
			// in the partial it lives beside.
			\RawAddons\Helper\Fns::get_template( 'elementor/auth-parts/honeypot', $_settings );
			?>

			<p class="raf-row raf-row-submit">
				<button type="submit" name="wp-submit" id="<?php echo esc_attr( $rrf_id . '-submit' ); ?>" class="raf-submit">
					<?php echo esc_html( $label_submit ?? __( 'Create Account', 'raw-addons' ) ); ?>
				</button>
				<input type="hidden" name="redirect_to" value="<?php echo esc_url( $rrf_redirect ); ?>" />
				<?php
				// The widget's own configuration, travelling with the request
				// because the endpoint has no page to read it from. None of it
				// can widen what gets created — see the RegisterAjax docblock.
				?>
				<input type="hidden" name="has_password" value="<?php echo esc_attr( $rrf_pass ? '1' : '' ); ?>" />
				<input type="hidden" name="auto_login" value="<?php echo esc_attr( $rrf_pass && 'yes' === ( $auto_login ?? 'yes' ) ? '1' : '' ); ?>" />
				<input type="hidden" name="notify_user" value="<?php echo esc_attr( 'yes' === ( $notify_user ?? '' ) ? '1' : '' ); ?>" />
				<input type="hidden" name="terms_required" value="<?php echo esc_attr( $rrf_terms ? '1' : '' ); ?>" />
			</p>

			<?php
			// Always rendered, empty until the script has something to say —
			// so the message has a place to appear without the layout jumping.
			?>
			<div class="raf-message" role="alert" aria-live="polite"></div>
		</form>

		<?php if ( 'yes' === ( $show_login_link ?? 'yes' ) ) : ?>
			<p class="raf-links">
				<?php
				// `??` is not enough: the URL control is present but empty
				// until somebody types in it, and an empty href would point
				// the link at the current page.
				$rrf_login_url = ! empty( $login_url['url'] ) ? $login_url['url'] : wp_login_url();
				?>
				<a class="raf-login-link" href="<?php echo esc_url( $rrf_login_url ); ?>">
					<?php echo esc_html( $label_login_link ?? __( 'Already have an account? Sign in', 'raw-addons' ) ); ?>
				</a>
			</p>
		<?php endif; ?>
	<?php endif; ?>
</div>
