<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Login Form.
 *
 * The markup is this plugin's, but the *contract* is WordPress's: the field
 * names (`log`, `pwd`, `rememberme`, `redirect_to`), the action URL and all
 * three `login_form_*` filters are exactly what `wp_login_form()` emits. That
 * is what keeps a reCAPTCHA or two-factor plugin working — those inject their
 * fields through those filters and validate on `authenticate`, which the ajax
 * endpoint runs through `wp_signon()`.
 *
 * @var string $_uid
 * @var array $_settings
 * @var array $_ajax
 * @var bool  $_logged_in
 * @var bool  $_show_form
 * @var string $_redirect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$raf_ajax     = 'yes' === ( $use_ajax ?? 'yes' );
$raf_inline   = 'inline' === ( $form_layout ?? 'stacked' );
$raf_labels   = 'yes' === ( $show_labels ?? 'yes' );
$raf_place    = 'yes' === ( $show_placeholders ?? '' );
$raf_id       = ! empty( $_uid ) ? $_uid : 'raf-login';

$wrapper_classes = [
	'raw-addons-login-form',
	// The account-form family scope — AuthFormTrait keys every one of its
	// selectors on this, so it is load bearing rather than decoration.
	'raw-addons-auth-scope',
	'layout-' . ( $raf_inline ? 'inline' : 'stacked' ),
];

if ( ! $raf_labels ) {
	$wrapper_classes[] = 'labels-hidden';
}

// The same argument array wp_login_form() hands its filters, so a plugin
// hooking them sees what it expects to see.
$raf_filter_args = [
	'echo'           => false,
	'redirect'       => $_redirect,
	'form_id'        => $raf_id,
	'label_username' => $label_username ?? '',
	'label_password' => $label_password ?? '',
	'label_remember' => $label_remember ?? '',
	'label_log_in'   => $label_submit ?? '',
	'id_username'    => $raf_id . '-user',
	'id_password'    => $raf_id . '-pass',
	'id_remember'    => $raf_id . '-remember',
	'id_submit'      => $raf_id . '-submit',
	'remember'       => 'yes' === ( $show_remember ?? 'yes' ),
	'value_username' => '',
	'value_remember' => false,
];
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
		<form
			name="<?php echo esc_attr( $raf_id ); ?>"
			id="<?php echo esc_attr( $raf_id ); ?>"
			class="raf-form"
			action="<?php echo esc_url( site_url( 'wp-login.php', 'login_post' ) ); ?>"
			method="post"
			<?php if ( $raf_ajax ) : ?>
				data-raf-ajax="<?php echo esc_url( $_ajax['url'] ); ?>"
				data-raf-action="<?php echo esc_attr( $_ajax['action'] ); ?>"
				data-raf-nonce="<?php echo esc_attr( $_ajax['nonce'] ); ?>"
				data-raf-errors="<?php echo esc_attr( 'yes' === ( $show_wp_errors ?? '' ) ? 'yes' : 'no' ); ?>"
				data-raf-working="<?php esc_attr_e( 'Signing in…', 'raw-addons' ); ?>"
				data-raf-network-error="<?php esc_attr_e( 'Could not reach the server. Please try again.', 'raw-addons' ); ?>"
			<?php endif; ?>
		>
			<?php
			// Where captcha plugins put their "before the fields" markup.
			echo apply_filters( 'login_form_top', '', $raf_filter_args ); // phpcs:ignore WordPress.Security.EscapeOutput, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook, applied on purpose.
			?>

			<p class="raf-row raf-row-username">
				<label class="raf-label" for="<?php echo esc_attr( $raf_id . '-user' ); ?>">
					<?php echo esc_html( $label_username ?? __( 'Username or Email', 'raw-addons' ) ); ?>
				</label>
				<input
					type="text"
					name="log"
					id="<?php echo esc_attr( $raf_id . '-user' ); ?>"
					class="raf-input"
					autocomplete="username"
					value=""
					required
					<?php if ( $raf_place ) : ?>
						placeholder="<?php echo esc_attr( $label_username ?? __( 'Username or Email', 'raw-addons' ) ); ?>"
					<?php endif; ?>
				/>
			</p>

			<p class="raf-row raf-row-password">
				<label class="raf-label" for="<?php echo esc_attr( $raf_id . '-pass' ); ?>">
					<?php echo esc_html( $label_password ?? __( 'Password', 'raw-addons' ) ); ?>
				</label>
				<input
					type="password"
					name="pwd"
					id="<?php echo esc_attr( $raf_id . '-pass' ); ?>"
					class="raf-input"
					autocomplete="current-password"
					spellcheck="false"
					value=""
					required
					<?php if ( $raf_place ) : ?>
						placeholder="<?php echo esc_attr( $label_password ?? __( 'Password', 'raw-addons' ) ); ?>"
					<?php endif; ?>
				/>
			</p>

			<?php
			// Where two-factor plugins put a code field.
			echo apply_filters( 'login_form_middle', '', $raf_filter_args ); // phpcs:ignore WordPress.Security.EscapeOutput, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook, applied on purpose.
			?>

			<?php if ( 'yes' === ( $show_remember ?? 'yes' ) ) : ?>
				<p class="raf-row raf-row-remember">
					<label class="raf-remember">
						<input type="checkbox" name="rememberme" id="<?php echo esc_attr( $raf_id . '-remember' ); ?>" value="forever" />
						<span><?php echo esc_html( $label_remember ?? __( 'Remember me', 'raw-addons' ) ); ?></span>
					</label>
				</p>
			<?php endif; ?>

			<p class="raf-row raf-row-submit">
				<button type="submit" name="wp-submit" id="<?php echo esc_attr( $raf_id . '-submit' ); ?>" class="raf-submit">
					<?php echo esc_html( $label_submit ?? __( 'Log In', 'raw-addons' ) ); ?>
				</button>
				<input type="hidden" name="redirect_to" value="<?php echo esc_url( $_redirect ); ?>" />
			</p>

			<?php
			// Where reCAPTCHA usually lands.
			echo apply_filters( 'login_form_bottom', '', $raf_filter_args ); // phpcs:ignore WordPress.Security.EscapeOutput, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook, applied on purpose.
			?>

			<?php
			// Always rendered, empty until the script has something to say —
			// so the message has a place to appear without the layout jumping.
			?>
			<div class="raf-message" role="alert" aria-live="polite"></div>
		<?php echo \RawAddons\Helper\AuthFns::flags_fields( [ 'errors' => 'yes' === ( $show_wp_errors ?? '' ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput -- built with esc_attr. ?>
		</form>

		<?php
		$raf_links = [];

		if ( 'yes' === ( $show_lost_password ?? 'yes' ) ) {
			$raf_links[] = sprintf(
				'<a class="raf-lost" href="%s">%s</a>',
				esc_url( wp_lostpassword_url( $_redirect ) ),
				esc_html( $label_lost_password ?? __( 'Lost your password?', 'raw-addons' ) )
			);
		}

		// get_option( 'users_can_register' ) is what wp_registration_url()
		// itself does not check — the link would otherwise point at a screen
		// that turns visitors away.
		if ( 'yes' === ( $show_register ?? 'yes' ) && get_option( 'users_can_register' ) ) {
			$raf_links[] = sprintf(
				'<a class="raf-register" href="%s">%s</a>',
				esc_url( wp_registration_url() ),
				esc_html( $label_register ?? __( 'Create an account', 'raw-addons' ) )
			);
		}
		?>

		<?php if ( $raf_links ) : ?>
			<p class="raf-links">
				<?php echo implode( '', $raf_links ); // phpcs:ignore WordPress.Security.EscapeOutput -- each part escaped above. ?>
			</p>
		<?php endif; ?>
	<?php endif; ?>
</div>
