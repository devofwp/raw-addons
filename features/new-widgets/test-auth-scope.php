<?php
/**
 * Executes the account-form endpoints' hook scopes against the real WordPress
 * hook API.
 *
 * Two of the three account widgets change a global WordPress filter for the
 * duration of exactly one call and then put it back. Both are the kind of thing
 * that cannot be seen by reading: get the putting-back wrong and you silently
 * change *somebody else's* email for the rest of the request.
 *
 * - **Registration** suppresses WordPress's "here is a link to set your
 *   password" email for a visitor who just chose one.
 * - **Password reset** rewrites the link in the reset email so it points at a
 *   page of this site instead of wp-login.php.
 *
 * Neither needs a database. `wp-includes/plugin.php`, `functions.php` and
 * `formatting.php` all load standalone — which means `add_query_arg()` here is
 * WordPress's own, not a stand-in — and the endpoints' private methods are
 * invoked through reflection, so the code under test is the shipped code rather
 * than a copy of it. Everything that would need the database
 * (`register_new_user`, `retrieve_password`, `network_site_url`,
 * `get_user_locale`, `wp_validate_redirect`) is stubbed, and the stubs are what
 * observe the filters.
 *
 * The assertion in both halves is a hash of the whole `$wp_filter` table before
 * and after — the same one `test-hookscope.php` makes, and the one that catches
 * a restore that puts a callback back at the wrong priority.
 *
 *     php features/new-widgets/test-auth-scope.php <wp-root>
 *
 * `dev.sh checks` runs it. Renamed from `test-register-scope.php` when the
 * password reset widget gave it a second thing to test.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/plugin.php' ) ) {
	fwrite( STDERR, "usage: php test-auth-scope.php <wp-root>\n" );
	exit( 1 );
}

define( 'ABSPATH', $wp . '/' );
define( 'WPINC', 'wp-includes' );

require $wp . '/wp-includes/plugin.php';
require $wp . '/wp-includes/functions.php';
require $wp . '/wp-includes/formatting.php';

$plugin = dirname( __DIR__, 2 );

require $plugin . '/app/Helper/HookScope.php';
require $plugin . '/app/Helper/AuthFns.php';
require $plugin . '/app/Helper/PasswordResetFns.php';
require $plugin . '/app/Traits/SingletonTraits.php';

// -----------------------------------------------------------------------------
// Stubs. Each one records what WordPress would have been asked.
// -----------------------------------------------------------------------------

$GLOBALS['seen']  = [];
$GLOBALS['throw'] = false;

function register_new_user( $login, $email ) {
	$GLOBALS['seen'][] = apply_filters( 'wp_send_new_user_notification_to_user', true, null );

	if ( $GLOBALS['throw'] ) {
		throw new RuntimeException( 'a registration_errors callback blew up' );
	}

	return 42;
}

function network_site_url( $path = '', $scheme = null ) {
	return 'https://example.com/' . ltrim( (string) $path, '/' );
}

function get_user_locale( $user = 0 ) {
	return 'en_US';
}

function wp_validate_redirect( $location, $fallback = '' ) {
	return 0 === strpos( (string) $location, 'https://example.com/' ) ? $location : $fallback;
}

/**
 * Stands in for retrieve_password(), building the email body exactly as
 * WordPress does and pushing it through the filter the widget hooks.
 */
function retrieve_password( $user_login = '' ) {
	$user_data = (object) [
		'ID'         => 7,
		'user_login' => 'bob',
		'user_email' => 'bob@example.com',
	];
	$key       = 'SOMEKEY123';

	$message = "To reset your password, visit the following address:\r\n\r\n";
	// The line from wp-includes/user.php, verbatim.
	$message .= network_site_url( 'wp-login.php?login=' . rawurlencode( $user_data->user_login ) . "&key=$key&action=rp", 'login' )
		. '&wp_lang=' . get_user_locale( $user_data ) . "\r\n\r\n";

	$GLOBALS['seen'][] = apply_filters( 'retrieve_password_message', $message, $key, $user_data->user_login, $user_data );

	if ( $GLOBALS['throw'] ) {
		throw new RuntimeException( 'a lostpassword_post callback blew up' );
	}

	return true;
}

require $plugin . '/app/Ajax/RegisterAjax.php';
require $plugin . '/app/Ajax/PasswordResetAjax.php';

// -----------------------------------------------------------------------------

function hook_hash() {
	$out = '';
	foreach ( $GLOBALS['wp_filter'] as $tag => $hook ) {
		foreach ( $hook->callbacks as $prio => $cbs ) {
			$out .= $tag . '|' . $prio . '|' . count( $cbs ) . ';';
		}
	}
	return md5( $out );
}

$pass = 0;
$fail = 0;
function t( $label, $ok ) {
	global $pass, $fail;
	printf( "  %-62s %s\n", $label, $ok ? 'ok' : 'FAIL' );
	$ok ? $pass++ : $fail++;
}

function invoke( string $class, string $method, array $args ) {
	$m   = new ReflectionMethod( $class, $method );
	$obj = ( new ReflectionClass( $class ) )->newInstanceWithoutConstructor();

	return $m->invoke( $obj, ...$args );
}

$before = hook_hash();

// -----------------------------------------------------------------------------
echo "registration — the new-account email\n";
// -----------------------------------------------------------------------------

$R = 'RawAddons\Ajax\RegisterAjax';

$GLOBALS['seen'] = [];
$id              = invoke( $R, 'create_user', [ 'bob', 'bob@example.com', true, false ] );
t( 'chosen password: new-user email suppressed during the call', $GLOBALS['seen'] === [ false ] );
t( 'chosen password: account id returned', 42 === $id );
t( 'chosen password: hook table restored', hook_hash() === $before );
t( 'after restore, the filter no longer answers', true === apply_filters( 'wp_send_new_user_notification_to_user', true, null ) );

$GLOBALS['seen'] = [];
invoke( $R, 'create_user', [ 'bob', 'bob@example.com', true, true ] );
t( 'notify on: the email is left alone', $GLOBALS['seen'] === [ true ] );
t( 'notify on: hook table restored', hook_hash() === $before );

$GLOBALS['seen'] = [];
invoke( $R, 'create_user', [ 'bob', 'bob@example.com', false, false ] );
t( 'no password field: the email is left alone', $GLOBALS['seen'] === [ true ] );
t( 'no password field: hook table restored', hook_hash() === $before );

$GLOBALS['throw'] = true;
$threw            = false;
try {
	invoke( $R, 'create_user', [ 'bob', 'bob@example.com', true, false ] );
} catch ( Throwable $e ) {
	$threw = true;
}
$GLOBALS['throw'] = false;
t( 'a throwing hook does not swallow the exception', $threw );
t( 'a throwing hook still leaves the hook table restored', hook_hash() === $before );
t( 'and the filter is not still answering', true === apply_filters( 'wp_send_new_user_notification_to_user', true, null ) );

invoke( $R, 'create_user', [ 'a', 'a@example.com', true, false ] );
invoke( $R, 'create_user', [ 'b', 'b@example.com', true, false ] );
t( 'two registrations in one request leave nothing behind', hook_hash() === $before );

// -----------------------------------------------------------------------------
echo "\npassword reset — the link in the email\n";
// -----------------------------------------------------------------------------

$P        = 'RawAddons\Ajax\PasswordResetAjax';
$our_page = 'https://example.com/account/';
$wp_link  = 'https://example.com/wp-login.php?login=bob&key=SOMEKEY123&action=rp&wp_lang=en_US';

$GLOBALS['seen'] = [];
invoke( $P, 'send_link', [ 'bob', $our_page ] );
$message = $GLOBALS['seen'][0] ?? '';
t( "WordPress's own wp-login.php link is gone from the email", false === strpos( $message, $wp_link ) );
t( 'the email now points at the chosen page', false !== strpos( $message, $our_page . '?action=rp&key=SOMEKEY123&login=bob' ) );
t( 'the link the email carries is the one the widget will accept', false !== strpos( $message, 'action=rp' ) && false !== strpos( $message, 'key=SOMEKEY123' ) && false !== strpos( $message, 'login=bob' ) );
t( 'hook table restored', hook_hash() === $before );

// The three query arguments PasswordResetFns::stash_key() looks for have to be
// the three the link carries, or the visitor lands on a page that does nothing.
$link = RawAddons\Helper\PasswordResetFns::link( $our_page, 'SOMEKEY123', 'bob' );
foreach ( [ 'action=rp', 'key=SOMEKEY123', 'login=bob' ] as $arg ) {
	t( "the built link carries $arg", false !== strpos( $link, $arg ) );
}

// No page chosen: WordPress's own link must survive untouched.
$GLOBALS['seen'] = [];
invoke( $P, 'send_link', [ 'bob', '' ] );
t( 'no page chosen: the wp-login.php link is left alone', false !== strpos( $GLOBALS['seen'][0] ?? '', $wp_link ) );
t( 'no page chosen: no filter was added at all', hook_hash() === $before );

// An off-site page is refused and falls back to WordPress's link rather than
// putting a reset key in a link to somebody else's server.
$GLOBALS['seen'] = [];
invoke( $P, 'send_link', [ 'bob', 'https://evil.example.net/steal/' ] );
t( 'an off-site page is refused', false !== strpos( $GLOBALS['seen'][0] ?? '', $wp_link ) );
t( 'an off-site page leaves no filter behind', hook_hash() === $before );

// A throwing lostpassword_post callback must not leave the filter up: the very
// next reset email on this request would otherwise be rewritten too.
$GLOBALS['throw'] = true;
$threw            = false;
try {
	invoke( $P, 'send_link', [ 'bob', $our_page ] );
} catch ( Throwable $e ) {
	$threw = true;
}
$GLOBALS['throw'] = false;
t( 'a throwing hook does not swallow the exception', $threw );
t( 'a throwing hook still leaves the hook table restored', hook_hash() === $before );

// A real assertion rather than a hash: the filter is gone, so a message put
// through it now comes back exactly as it went in.
$untouched = apply_filters( 'retrieve_password_message', $wp_link, 'SOMEKEY123', 'bob', null );
t( 'the message filter no longer rewrites anything', $untouched === $wp_link );

printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
