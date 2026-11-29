<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template part: the "you are already signed in" block.
 *
 * Shared by every account form widget — a login form and a registration form
 * have exactly the same thing to say to somebody who is already signed in, and
 * the wording, the log-out link and the `.raf-signed-in` class the shared style
 * controls target all have to match between them.
 *
 * Rendered by `templates/elementor/{login,registration}-form/default.php`,
 * which forward the `$_settings` snapshot rather than `get_defined_vars()` —
 * see the note in RESUME.md about `get_template()` and its own scope.
 *
 * @var string $_redirect      Where the log-out link comes back to.
 * @var string $logged_in_text Message, with `%s` for the display name.
 * @var string $label_logout   Log-out link text.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$raf_user = wp_get_current_user();
?>
<div class="raf-signed-in">
	<p class="raf-signed-in-text">
		<?php
		// str_replace rather than printf: the message is a free-text control,
		// and a stray `%` in it — "100% signed in" — would make printf emit a
		// warning or swallow the rest of the string. Both halves are escaped
		// before they meet.
		echo esc_html(
			str_replace(
				'%s',
				$raf_user->display_name,
				/* translators: %s: the user's display name. */
				(string) ( $logged_in_text ?? __( 'You are signed in as %s.', 'raw-addons' ) )
			)
		);
		?>
	</p>
	<p class="raf-links">
		<a href="<?php echo esc_url( wp_logout_url( $_redirect ?? home_url( '/' ) ) ); ?>">
			<?php echo esc_html( $label_logout ?? __( 'Log out', 'raw-addons' ) ); ?>
		</a>
	</p>
</div>
