<?php
/**
 * Executes the Author Box widget against core's real avatar, author and meta
 * functions.
 *
 * The widget's design rests on three things that cannot be checked by reading:
 *
 *   1. **`get_the_author_meta()` will hand over the password hash.** It maps
 *      `pass`, `email`, `login`, `activation_key` and `status` onto the
 *      `user_*` columns of the user row, so a widget with a free-text field
 *      key is one typo away from printing `user_pass`, or a live
 *      `user_activation_key`, on a public page. The refusals in
 *      `AuthorFns::field()` are the whole reason that method exists, and they
 *      are asserted here against core's own mapping rather than against a
 *      description of it.
 *   2. **`get_avatar()` is somebody else's function all the way down.** It
 *      returns `false` when avatars are switched off site-wide, it lets a
 *      local-avatar plugin short-circuit it through `pre_get_avatar`, and its
 *      `class` argument is *merged* into core's own classes rather than
 *      replacing them — the opposite of `wp_get_attachment_image()`'s `$attr`,
 *      which is the trap the Featured Image widget documents.
 *      `wp-includes/pluggable.php` loads standalone on top of `functions.php`
 *      and `formatting.php`, so the avatar rendered below is core's.
 *   3. **Three elements can link to one author archive.** Only the first named
 *      one may stay in the tab order; the rest keep the anchor and take
 *      `aria-hidden` + `tabindex="-1"`. Which of them is "first" depends on
 *      what is switched on, and the avatar's own name depends on whether the
 *      display name is on screen beside it — a four-way interaction that is
 *      only really checkable by rendering it.
 *
 * `author-template.php`, `meta.php`, `http.php`, `formatting.php` and
 * `pluggable.php` load standalone, so `get_the_author_meta()`,
 * `get_author_posts_url()`, `is_protected_meta()`, `wp_parse_url()`,
 * `wpautop()`, `wp_kses_post()` and `get_avatar()` are core's own. Stubbed:
 * the query conditionals, `get_userdata()`, `count_user_posts()` — which needs
 * `$wpdb` — and the avatar's two data helpers, which reach the network. The
 * claims about the stubbed ones are checked against core's source at the end.
 *
 *     php features/new-widgets/test-author-box.php <wp-root>
 *
 * `dev.sh checks` runs it.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/author-template.php' ) ) {
	fwrite( STDERR, "usage: php test-author-box.php <wp-root>\n" );
	exit( 1 );
}

define( 'ABSPATH', $wp . '/' );
define( 'WPINC', 'wp-includes' );

if ( ! function_exists( '__' ) ) {
	function __( $text, $domain = null ) { return $text; }
}
if ( ! function_exists( '_x' ) ) {
	function _x( $text, $context, $domain = null ) { return $text; }
}
if ( ! function_exists( '_n' ) ) {
	function _n( $single, $plural, $number, $domain = null ) { return 1 === (int) $number ? $single : $plural; }
}
if ( ! function_exists( '_nx' ) ) {
	function _nx( $single, $plural, $number, $context, $domain = null ) { return 1 === (int) $number ? $single : $plural; }
}
if ( ! function_exists( 'translate' ) ) {
	function translate( $text, $domain = null ) { return $text; }
}

require $wp . '/wp-includes/plugin.php';
require $wp . '/wp-includes/functions.php';
require $wp . '/wp-includes/compat.php';
require $wp . '/wp-includes/utf8.php';
require $wp . '/wp-includes/formatting.php';
require $wp . '/wp-includes/kses.php';
require $wp . '/wp-includes/http.php';
require $wp . '/wp-includes/author-template.php';
require $wp . '/wp-includes/meta.php';

// kses parses attributes with the HTML API on current WordPress, and does not
// load it itself. Same files, same order as wp-settings.php.
foreach (
	[
		'class-wp-token-map.php',
		'html-api/html5-named-character-references.php',
		'html-api/class-wp-html-attribute-token.php',
		'html-api/class-wp-html-span.php',
		'html-api/class-wp-html-doctype-info.php',
		'html-api/class-wp-html-text-replacement.php',
		'html-api/class-wp-html-decoder.php',
		'html-api/class-wp-html-tag-processor.php',
	] as $html_api_file
) {
	if ( is_file( $wp . '/wp-includes/' . $html_api_file ) ) {
		require $wp . '/wp-includes/' . $html_api_file;
	}
}

if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( $text, $domain = null ) { return esc_html( $text ); }
}

add_filter( 'pre_option_blog_charset', static function () { return 'UTF-8'; } );
add_filter( 'pre_option_avatar_default', static function () { return 'mystery'; } );
add_filter( 'pre_option_avatar_rating', static function () { return 'G'; } );
add_filter( 'pre_option_show_avatars', static function () { return $GLOBALS['R']['show_avatars']; } );

// -----------------------------------------------------------------------------
// The request, as far as the code under test can see it.
// -----------------------------------------------------------------------------

final class WP_Post {
	public $ID          = 0;
	public $post_title  = '';
	public $post_type   = 'post';
	public $post_status = 'publish';
	public $post_author = 0;

	public function __construct( array $fields ) {
		foreach ( $fields as $k => $v ) {
			$this->$k = $v;
		}
	}
}

/**
 * Enough of core's WP_User for `get_the_author_meta()`: the columns it maps
 * `pass`, `email` and friends onto are real properties, and everything else
 * falls through to user meta the way core's __get does.
 */
final class WP_User {
	public $ID                  = 0;
	public $display_name        = '';
	public $user_login          = '';
	public $user_email          = '';
	public $user_url            = '';
	public $user_pass           = '';
	public $user_activation_key = '';
	public $user_status         = 0;
	public $user_nicename       = '';
	public $description         = '';

	/** @var array Meta, as WP_User::__get() would reach it. */
	public $meta = [];

	public function __construct( array $fields ) {
		foreach ( $fields as $k => $v ) {
			if ( 'meta' === $k ) {
				$this->meta = $v;
				continue;
			}
			$this->$k = $v;
		}
	}

	public function __isset( $key ) { return isset( $this->meta[ $key ] ); }
	public function __get( $key ) { return $this->meta[ $key ] ?? ''; }
}

final class WP_Error {
	public $code;
	public function __construct( $code = '' ) { $this->code = $code; }
}

function reset_request() {
	$GLOBALS['USERS'] = [
		7  => new WP_User(
			[
				'ID'                  => 7,
				'display_name'        => 'Ada Lovelace',
				'user_login'          => 'ada',
				'user_nicename'       => 'ada',
				'user_email'          => 'ada@example.test',
				'user_url'            => 'https://ada.example.test/',
				'user_pass'           => '$P$BsecrethashXYZ',
				'user_activation_key' => 'livekey1234567890',
				'description'         => "Mathematician &amp; writer.\n\nWrote the <em>first</em> program.<script>alert(1)</script>",
				'meta'                => [
					'twitter'        => 'adalovelace',
					'mastodon'       => 'https://mastodon.test/@ada',
					'linkedin'       => '@ada-l',
					'percent_handle' => '100%ada',
					'evil'           => 'javascript:alert(1)',
					'bare_domain'    => 'ada.example.test',
					'wp_capabilities' => [ 'author' => true ],
					'session_tokens' => 'notanarray',
					'hidden_thing'   => 'should not print',
					'_private'       => 'should not print',
					'empty_one'      => '',
				],
			]
		),
		// The user the global is deliberately pointed at, to catch anything
		// reading $authordata instead of the id it was given.
		8  => new WP_User( [ 'ID' => 8, 'display_name' => 'Someone Else', 'user_nicename' => 'else' ] ),
		// A user who has filled nothing in, and whose display name is blank.
		9  => new WP_User( [ 'ID' => 9, 'display_name' => '', 'user_nicename' => 'quiet' ] ),
		// A name that must be escaped wherever it lands.
		12 => new WP_User( [ 'ID' => 12, 'display_name' => 'Tom\'s "Big" & Co', 'user_nicename' => 'tom', 'description' => 'Hi.' ] ),
	];

	$GLOBALS['POSTS'] = [
		10 => new WP_Post( [ 'ID' => 10, 'post_title' => 'The Post', 'post_author' => 7 ] ),
		11 => new WP_Post( [ 'ID' => 11, 'post_title' => 'A Product', 'post_author' => 7, 'post_type' => 'product' ] ),
	];

	$GLOBALS['R'] = [
		'in_loop'      => false,
		'singular'     => false,
		'queried'      => null,
		'is_author'    => false,
		'can_read'     => true,
		'show_avatars' => 1,
		'post_types'   => [ 'post', 'page', 'product' ],
		'count'        => 12,
		'count_calls'  => [],
	];

	$GLOBALS['post']       = null;
	$GLOBALS['authordata'] = null;
	\Elementor\Plugin::$instance->editor->edit = false;
}

// Core's own bodies, from files that do not load standalone.
function absint( $maybeint ) { return abs( (int) $maybeint ); }
function is_admin() { return false; }
function is_wp_error( $thing ) { return $thing instanceof WP_Error; }
function in_the_loop() { return $GLOBALS['R']['in_loop']; }
function is_singular( $types = '' ) { return $GLOBALS['R']['singular']; }
function is_author( $author = '' ) { return $GLOBALS['R']['is_author']; }
function current_user_can( $cap, ...$args ) { return $GLOBALS['R']['can_read']; }
function home_url( $path = '', $scheme = null ) { return 'https://example.test/' . ltrim( (string) $path, '/' ); }
function post_type_exists( $post_type ) { return in_array( $post_type, $GLOBALS['R']['post_types'], true ); }
function setup_postdata( $post ) { return true; }
function wp_reset_postdata() {}

// Core's own get_author_posts_url() is used, so it needs a rewrite object to
// ask for a permastruct — with none, it falls back to the query-string form.
$GLOBALS['wp_rewrite'] = new class() {
	public function get_author_permastruct() { return ''; }
};

function get_queried_object() {
	$q = $GLOBALS['R']['queried'];

	if ( is_array( $q ) ) {
		return 'user' === $q[0] ? ( $GLOBALS['USERS'][ $q[1] ] ?? null ) : ( $GLOBALS['POSTS'][ $q[1] ] ?? null );
	}

	return null;
}

function get_queried_object_id() {
	$q = $GLOBALS['R']['queried'];
	return is_array( $q ) ? (int) $q[1] : 0;
}

function get_post( $post = null ) {
	if ( $post instanceof WP_Post ) {
		return $post;
	}
	if ( null === $post || 0 === $post ) {
		return $GLOBALS['post'];
	}
	return $GLOBALS['POSTS'][ (int) $post ] ?? null;
}

function get_userdata( $user_id ) { return $GLOBALS['USERS'][ (int) $user_id ] ?? false; }

/**
 * `$wpdb` is out of reach, so the arguments are recorded instead — which is
 * the only thing the widget actually decides here. See the `$public_only`
 * assertion below and the contract check against core at the end.
 */
function count_user_posts( $userid, $post_type = 'post', $public_only = false ) {
	$GLOBALS['R']['count_calls'][] = [ (int) $userid, $post_type, $public_only ];

	return $GLOBALS['R']['count'];
}

// get_avatar() is core's; these two reach the network and the database.
function get_avatar_url( $id_or_email, $args = null ) {
	$size = (int) ( $args['size'] ?? 96 );
	return 'https://avatars.test/u' . ( is_object( $id_or_email ) ? $id_or_email->ID : (int) $id_or_email ) . '?s=' . $size;
}
function get_avatar_data( $id_or_email, $args = null ) {
	$args['url']          = get_avatar_url( $id_or_email, $args );
	$args['found_avatar'] = true;
	return $args;
}
function wp_get_loading_optimization_attributes( $tag, $attr, $context ) { return []; }
function get_comment( $comment = null ) { return null; }

require $wp . '/wp-includes/pluggable.php';

eval( 'namespace Elementor; class Plugin { public static $instance; }' );
\Elementor\Plugin::$instance = (object) [
	'editor' => new class() {
		public $edit = false;
		public function is_edit_mode() { return $this->edit; }
	},
];

// Icons_Manager echoes; only that it was reached with the right icon matters.
eval(
	'namespace Elementor; class Icons_Manager {
		public static function render_icon( $icon, $attributes = [], $tag = "i" ) {
			echo "<i class=\"" . $icon["value"] . "\" aria-hidden=\"" . ( $attributes["aria-hidden"] ?? "" ) . "\"></i>";
			return true;
		}
	}'
);

$plugin   = dirname( __DIR__, 2 );
$pro      = dirname( $plugin ) . '/raw-addons-pro'; // widget, template and SCSS moved to pro
$template = $pro . '/templates/elementor/author-box/default.php';

require $plugin . '/app/Helper/LinkFns.php';
require $plugin . '/app/Helper/PostFns.php';
require $plugin . '/app/Helper/AuthorFns.php';

use RawAddons\Helper\AuthorFns;

// -----------------------------------------------------------------------------

$pass = 0;
$fail = 0;
function t( $label, $ok ) {
	global $pass, $fail;
	printf( "  %-76s %s\n", $label, $ok ? 'ok' : 'FAIL' );
	$ok ? $pass++ : $fail++;
}

function hook_hash() {
	$out = '';
	foreach ( $GLOBALS['wp_filter'] as $tag => $hook ) {
		foreach ( $hook->callbacks as $prio => $cbs ) {
			$out .= $tag . '|' . $prio . '|' . implode( ',', array_keys( $cbs ) ) . ';';
		}
	}
	return md5( $out );
}

function has( string $haystack, string $needle ): bool {
	return false !== strpos( $haystack, $needle );
}

/** The shipped template, rendered with the widget's defaults under $settings. */
function render( array $settings = [] ): string {
	$defaults = [
		'author_source' => 'post',
		'author_id'     => '',
		'show_avatar'   => 'yes',
		'avatar_size'   => 96,
		'avatar_link'   => 'yes',
		'show_name'     => 'yes',
		'name_tag'      => 'h4',
		'name_link'     => 'yes',
		'show_bio'      => 'yes',
		'show_count'    => '',
		'count_label'   => '',
		'count_link'    => 'yes',
		'show_website'  => '',
		'website_label' => 'Website',
		'new_tab'       => 'yes',
		'profile_links' => [],
	];

	extract( array_merge( $defaults, $settings ) ); // phpcs:ignore
	ob_start();
	include $GLOBALS['template'];

	return (string) ob_get_clean();
}

/** The same, for a chosen user — the commonest shape below. */
function render_user( int $id, array $settings = [] ): string {
	return render( array_merge( [ 'author_source' => 'manual', 'author_id' => (string) $id ], $settings ) );
}

/** One repeater row, with the widget's own defaults filled in. */
function prow( string $key, array $extra = [] ): array {
	return array_merge(
		[
			'field_key'   => $key,
			'url_pattern' => '',
			'item_icon'   => [ 'value' => '', 'library' => '' ],
			'item_label'  => '',
			'show_label'  => '',
		],
		$extra
	);
}

// -----------------------------------------------------------------------------
echo "which user: the post's author, the archive's, or a chosen one\n";
// -----------------------------------------------------------------------------

reset_request();
$before = hook_hash();

$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
t( 'post source: the author of the loop post', 7 === ( AuthorFns::resolve_user( [ 'author_source' => 'post' ] )->ID ?? 0 ) );

reset_request();
t( 'post source outside the loop and off a singular page: nothing', null === AuthorFns::resolve_user( [ 'author_source' => 'post' ] ) );

reset_request();
$GLOBALS['R']['is_author'] = true;
$GLOBALS['R']['queried']   = [ 'user', 8 ];
t( 'archive source: the queried author', 8 === ( AuthorFns::resolve_user( [ 'author_source' => 'archive' ] )->ID ?? 0 ) );

// The queried object is a user only on an author archive; anywhere else it is
// a post, a term or nothing, and taking it on trust would show a user object
// that is not there.
$GLOBALS['R']['is_author'] = false;
t( 'archive source anywhere but an author archive: nothing', null === AuthorFns::resolve_user( [ 'author_source' => 'archive' ] ) );

reset_request();
$GLOBALS['R']['is_author'] = true;
$GLOBALS['R']['queried']   = [ 'post', 10 ];
t( '…and nothing when the queried object is not a user', null === AuthorFns::resolve_user( [ 'author_source' => 'archive' ] ) );

reset_request();
t( 'manual source: the chosen user', 7 === ( AuthorFns::resolve_user( [ 'author_source' => 'manual', 'author_id' => '7' ] )->ID ?? 0 ) );
t( 'manual source with nothing chosen: nothing', null === AuthorFns::resolve_user( [ 'author_source' => 'manual', 'author_id' => '' ] ) );
t( 'manual source with an id nobody owns: nothing', null === AuthorFns::resolve_user( [ 'author_source' => 'manual', 'author_id' => '404' ] ) );
t( 'an unknown source falls back to the post', null === AuthorFns::resolve_user( [ 'author_source' => 'nonsense' ] ) );

// -----------------------------------------------------------------------------
echo "\nthe name: the user's, never the global \$authordata\n";
// -----------------------------------------------------------------------------

reset_request();
t( 'the display name is rendered', has( render_user( 7 ), 'Ada Lovelace' ) );

// The trap: the global is another user entirely. get_the_author() answers with
// that one; get_the_author_meta( …, $id ) with the one that was asked for.
$GLOBALS['authordata'] = $GLOBALS['USERS'][8];
$out                   = render_user( 7 );
t( 'with a stale global authordata, still the chosen user', has( $out, 'Ada Lovelace' ) && ! has( $out, 'Someone Else' ) );
t( '…and the fixture can tell the two apart — get_the_author() says the other', 'Someone Else' === get_the_author() );

reset_request();
t( 'the name is escaped', has( render_user( 12 ), 'Tom&#039;s &quot;Big&quot; &amp; Co' ) );
t( 'a blank display name renders no name at all', ! has( render_user( 9, [ 'show_bio' => '' ] ), 'rab-name' ) );
t( 'display_name() hands the name back unescaped, for an alt attribute', 'Tom\'s "Big" & Co' === AuthorFns::display_name( 12 ) );

$out = render_user( 7, [ 'name_tag' => 'h2' ] );
t( 'the name tag is the control\'s', has( $out, '<h2 class="rab-name">' ) );
t( 'a tag outside the whitelist falls back to h4', has( render_user( 7, [ 'name_tag' => 'script' ] ), '<h4 class="rab-name">' ) );
t( 'Link off: the name is not an anchor', ! has( render_user( 7, [ 'name_link' => '', 'avatar_link' => '' ] ), '<a ' ) );
t( 'Link on: the author archive', has( render_user( 7 ), 'href="https://example.test/?author=7"' ) );

// -----------------------------------------------------------------------------
echo "\nthe avatar, through core's real get_avatar()\n";
// -----------------------------------------------------------------------------

reset_request();
$avatar = AuthorFns::avatar( $GLOBALS['USERS'][7], 96 );
t( 'core\'s own avatar classes survive', has( $avatar, "class='avatar avatar-96 photo rab-avatar-img'" ) );
t( '…so the class argument is merged, not substituted, unlike $attr on wp_get_attachment_image()', has( $avatar, 'avatar-96' ) && has( $avatar, 'rab-avatar-img' ) );
t( 'the size reaches the avatar service, not only the CSS', has( $avatar, 's=96' ) && has( $avatar, "height='96'" ) );
t( 'a 2x srcset is core\'s, at twice the size', has( $avatar, 's=192 2x' ) );

t( 'the alt is empty by default — the name is beside it', has( $avatar, "alt=''" ) );
t( 'an alt passed in is used, and escaped', has( AuthorFns::avatar( $GLOBALS['USERS'][12], 96, AuthorFns::display_name( 12 ) ), 'alt=\'Tom&#039;s &quot;Big&quot; &amp; Co\'' ) );

t( 'the requested size is clamped at the top', has( AuthorFns::avatar( $GLOBALS['USERS'][7], 9999 ), 's=512' ) );
t( '…and at the bottom', has( AuthorFns::avatar( $GLOBALS['USERS'][7], 1 ), 's=16' ) );

// A local-avatar plugin returns early here; a widget that built a Gravatar URL
// itself would show the Gravatar on every site that has replaced it.
add_filter( 'pre_get_avatar', static function () { return '<img src="/local.png" class="avatar" alt="" />'; } );
t( 'a local-avatar plugin\'s pre_get_avatar short-circuit reaches the widget', has( AuthorFns::avatar( $GLOBALS['USERS'][7], 96 ), '/local.png' ) );
remove_all_filters( 'pre_get_avatar' );

add_filter( 'get_avatar', static function () { return '<img src="/filtered.png" alt="" />'; } );
t( '…and so does the get_avatar filter', has( AuthorFns::avatar( $GLOBALS['USERS'][7], 96 ), '/filtered.png' ) );
remove_all_filters( 'get_avatar' );

$GLOBALS['R']['show_avatars'] = 0;
t( 'avatars switched off site-wide: nothing, and never the string "false"', '' === AuthorFns::avatar( $GLOBALS['USERS'][7], 96 ) );
t( '…and the widget does not force_display past a site setting', ! has( render_user( 7 ), 'rab-avatar' ) );
t( 'avatars_enabled() reports the setting', ! AuthorFns::avatars_enabled() );
$GLOBALS['R']['show_avatars'] = 1;
t( '…and reports it the other way too', AuthorFns::avatars_enabled() );

// -----------------------------------------------------------------------------
echo "\nthe bio: core's filters, kses, and paragraphs\n";
// -----------------------------------------------------------------------------

reset_request();
$bio = AuthorFns::bio( $GLOBALS['USERS'][7] );
t( 'the bio is rendered', has( $bio, 'Mathematician' ) );
t( 'markup the profile field legitimately carries survives', has( $bio, '<em>first</em>' ) );
t( 'a script in it does not', ! has( $bio, '<script' ) );
t( 'blank lines become paragraphs — the profile field is a plain textarea', 2 === substr_count( $bio, '<p>' ) );
t( 'an empty bio renders nothing at all', '' === AuthorFns::bio( $GLOBALS['USERS'][8] ) );

add_filter( 'get_the_author_description', static function () { return 'FROM THE RETRIEVAL FILTER'; } );
t( 'core\'s get_the_author_description filter reaches the widget', has( AuthorFns::bio( $GLOBALS['USERS'][7] ), 'FROM THE RETRIEVAL FILTER' ) );
remove_all_filters( 'get_the_author_description' );

add_filter( 'the_author_description', static function ( $bio ) { return $bio . ' PLUS THE DISPLAY FILTER'; } );
t( '…and so does the_author_description, which is what the_author_meta() applies', has( AuthorFns::bio( $GLOBALS['USERS'][7] ), 'PLUS THE DISPLAY FILTER' ) );
remove_all_filters( 'the_author_description' );

t( 'the bio is off when the switch is off', ! has( render_user( 7, [ 'show_bio' => '' ] ), 'rab-bio' ) );

// -----------------------------------------------------------------------------
echo "\nthe post count: public only, and in the right post type\n";
// -----------------------------------------------------------------------------

reset_request();
render_user( 7, [ 'show_count' => 'yes' ] );
$call = $GLOBALS['R']['count_calls'][0] ?? [];
t( 'the count is asked for with $public_only = true', true === ( $call[2] ?? null ) );
t( '…because core\'s default counts private posts for whoever can read them', false === ( new ReflectionFunction( 'count_user_posts' ) )->getParameters()[2]->getDefaultValue() );
t( 'the count is asked for this user', 7 === ( $call[0] ?? 0 ) );

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][11];
render( [ 'author_source' => 'post', 'show_count' => 'yes' ] );
t( 'under a custom post type, that type is what is counted', 'product' === ( $GLOBALS['R']['count_calls'][0][1] ?? '' ) );

reset_request();
render_user( 7, [ 'show_count' => 'yes' ] );
t( 'for a chosen user there is no post to ask, so it is posts', 'post' === ( $GLOBALS['R']['count_calls'][0][1] ?? '' ) );

reset_request();
$GLOBALS['R']['post_types'] = [ 'post' ];
t( 'a post type that is no longer registered falls back to posts', 'post' === ( AuthorFns::post_count( $GLOBALS['USERS'][7], 'gone' ) ? $GLOBALS['R']['count_calls'][0][1] : '' ) );

reset_request();
t( 'the plural wording', '12 Posts' === AuthorFns::count_text( 12 ) );
t( 'the singular wording', '1 Post' === AuthorFns::count_text( 1 ) );
t( 'none is still a sentence', '0 Posts' === AuthorFns::count_text( 0 ) );
t( 'a custom wording, with %s standing for the number', 'Written 12 articles' === AuthorFns::count_text( 12, 'Written %s articles' ) );
t( 'a custom wording with no %s is used as it is', 'Prolific' === AuthorFns::count_text( 12, 'Prolific' ) );
// sprintf() would throw on this; str_replace() does not.
t( 'a stray % in the wording does not blow up', '100% of 12' === AuthorFns::count_text( 12, '100% of %s' ) );

$out = render_user( 7, [ 'show_count' => 'yes' ] );
t( 'the count is a list item of its own', has( $out, 'rab-meta-item rab-count' ) );
t( '…linked to the archive when the switch is on', has( $out, 'class="rab-meta-link"' ) );
t( 'no count when the switch is off', ! has( render_user( 7 ), 'rab-count' ) );

// -----------------------------------------------------------------------------
echo "\nprofile fields: what must never be printed\n";
// -----------------------------------------------------------------------------

reset_request();
$ada = $GLOBALS['USERS'][7];

foreach ( [ 'pass', 'user_pass', 'activation_key', 'user_activation_key', 'login', 'user_login', 'email', 'user_email', 'status', 'user_status', 'session_tokens' ] as $forbidden ) {
	t( "the $forbidden field is refused", '' === AuthorFns::field( $ada, $forbidden ) );
}
t( '…whatever case it is typed in', '' === AuthorFns::field( $ada, 'User_Pass' ) );
t( 'and the fixture really does hold a hash to leak', has( $ada->user_pass, '$P$' ) );
t( '…and a live activation key', '' !== $ada->user_activation_key );
t( 'core still maps pass onto user_pass, which is why both are listed', has( (string) get_the_author_meta( 'pass', 7 ), '$P$' ) );

t( 'a key starting with an underscore is refused', '' === AuthorFns::field( $ada, '_private' ) );

// is_protected_meta is a filter, which is how a plugin hides a key of its own
// that does not start with an underscore.
add_filter( 'is_protected_meta', static function ( $protected, $key ) { return 'hidden_thing' === $key ? true : $protected; }, 10, 2 );
t( 'a plugin\'s is_protected_meta filter is honoured, for the user type', '' === AuthorFns::field( $ada, 'hidden_thing' ) );
remove_all_filters( 'is_protected_meta' );

t( 'a serialised array is refused rather than printed as "Array"', '' === AuthorFns::field( $ada, 'wp_capabilities' ) );
t( 'an empty key is refused', '' === AuthorFns::field( $ada, '' ) );
t( 'an empty value is nothing', '' === AuthorFns::field( $ada, 'empty_one' ) );
t( 'an ordinary field comes back', 'adalovelace' === AuthorFns::field( $ada, 'twitter' ) );

// -----------------------------------------------------------------------------
echo "\nprofile links: a URL, or a handle and a pattern\n";
// -----------------------------------------------------------------------------

reset_request();
t( 'a value that is already a URL is used as it is', 'https://mastodon.test/@ada' === AuthorFns::profile_url( $ada, 'mastodon' ) );
t( '…and a pattern beside it is ignored', 'https://mastodon.test/@ada' === AuthorFns::profile_url( $ada, 'mastodon', 'https://wrong.test/%s' ) );
t( 'a handle needs a pattern', 'https://x.test/adalovelace' === AuthorFns::profile_url( $ada, 'twitter', 'https://x.test/%s' ) );
t( 'a handle with no pattern is dropped, not linked to nowhere', '' === AuthorFns::profile_url( $ada, 'twitter' ) );
t( 'a pattern with no %s is dropped too', '' === AuthorFns::profile_url( $ada, 'twitter', 'https://x.test/' ) );
t( 'a leading @ is not part of the path', 'https://in.test/ada-l' === AuthorFns::profile_url( $ada, 'linkedin', 'https://in.test/%s' ) );
// sprintf() would read this as a format specifier.
t( 'a % in the handle does not blow up, and is encoded', 'https://x.test/100%25ada' === AuthorFns::profile_url( $ada, 'percent_handle', 'https://x.test/%s' ) );
t( 'a javascript: value is dropped by esc_url(), not rendered', '' === AuthorFns::profile_url( $ada, 'evil' ) );
// The pattern is the editor's, not the visitor's — but a method that promises
// an escaped URL has to keep that promise on both of its branches.
t( '…and so is a javascript: URL pattern', '' === AuthorFns::profile_url( $ada, 'twitter', 'javascript:alert("%s")' ) );
t( 'a bare domain counts as a handle — there is no scheme to trust', '' === AuthorFns::profile_url( $ada, 'bare_domain' ) );
t( 'is_url() knows a protocol-relative URL', AuthorFns::is_url( '//example.test/a' ) );
t( '…and a mailto:', AuthorFns::is_url( 'mailto:a@b.test' ) );
t( '…and that a handle is not one', ! AuthorFns::is_url( 'adalovelace' ) );

$rows = [ prow( 'mastodon', [ 'item_icon' => [ 'value' => 'fab fa-mastodon' ] ] ), prow( 'twitter' ), prow( 'nothing_here' ) ];
$out  = render_user( 7, [ 'profile_links' => $rows ] );
t( 'a row that resolves to nothing is dropped', 1 === substr_count( $out, 'class="rab-profile"' ) );
t( '…and takes its icon with it', 1 === substr_count( $out, '<i class=' ) );
t( 'a new tab adds noopener beside it, in one rel attribute', has( $out, 'target="_blank" rel="me noopener"' ) );
$out_same_tab = render_user( 7, [ 'profile_links' => $rows, 'new_tab' => '' ] );
t( 'rel="me" says the profile is the same person', has( $out_same_tab, 'rel="me"' ) );
t( 'no new tab, no target', ! has( $out_same_tab, 'target="_blank"' ) );

$out = render_user( 7, [ 'profile_links' => [ prow( 'mastodon', [ 'item_icon' => [ 'value' => 'fab fa-mastodon' ] ] ) ] ] );
t( 'an icon-only link is named by a clipped span, not an aria-label', has( $out, '<span class="rab-sr">Mastodon</span>' ) && ! has( $out, 'aria-label' ) );

$out = render_user( 7, [ 'profile_links' => [ prow( 'mastodon', [ 'item_icon' => [ 'value' => 'fab fa-mastodon' ], 'show_label' => 'yes', 'item_label' => 'On Mastodon' ] ) ] ] );
t( 'Show Label puts the label on screen instead', has( $out, '<span class="rab-profile-label">On Mastodon</span>' ) && ! has( $out, 'rab-sr' ) );

$out = render_user( 7, [ 'profile_links' => [ prow( 'mastodon' ) ] ] );
t( 'a row with no icon at all shows its label rather than nothing', has( $out, '<span class="rab-profile-label">Mastodon</span>' ) );

// -----------------------------------------------------------------------------
echo "\nthe website\n";
// -----------------------------------------------------------------------------

reset_request();
$out = render_user( 7, [ 'show_website' => 'yes' ] );
t( 'the website is a list item of its own', has( $out, 'rab-meta-item rab-website' ) );
t( 'linked to the profile URL', has( $out, 'href="https://ada.example.test/"' ) );
t( 'labelled by the control', has( $out, '>Website</a>' ) );
t( 'an empty label falls back to the address itself', has( render_user( 7, [ 'show_website' => 'yes', 'website_label' => '' ] ), '>https://ada.example.test/</a>' ) );
t( 'a user with no website shows none', ! has( render_user( 8, [ 'show_website' => 'yes' ] ), 'rab-website' ) );

// -----------------------------------------------------------------------------
echo "\none archive, at most one named link to it\n";
// -----------------------------------------------------------------------------

reset_request();
$dup = 'aria-hidden="true" tabindex="-1"';

$out = render_user( 7, [ 'show_count' => 'yes' ] );
t( 'avatar, name and count all linked: three anchors to the archive', 3 === substr_count( $out, 'href="https://example.test/?author=7"' ) );
t( '…of which exactly two are out of the tab order', 2 === substr_count( $out, $dup ) );
t( '…and the one left is the name', (bool) preg_match( '/rab-name-link" href="https:\/\/example\.test\/\?author=7">/', $out ) );
t( 'an archive link on this site carries no rel="me" — it is not somewhere else', ! preg_match( '/author=7"[^>]*rel="me"/', $out ) );
t( 'the avatar\'s alt is empty while the name is on screen', has( $out, "alt=''" ) );

// With the name off, the avatar link is the only way to the archive — an
// alt="" there would be a link with no accessible name at all.
$out = render_user( 7, [ 'show_name' => '' ] );
t( 'name off: the avatar link carries the name as its alt', has( $out, "alt='Ada Lovelace'" ) );
t( '…and is not hidden from assistive technology', ! has( $out, $dup ) );

// Name shown but unlinked, and no count: same reasoning again.
$out = render_user( 7, [ 'name_link' => '' ] );
t( 'name shown but unlinked: the avatar link is named and kept', has( $out, "alt='Ada Lovelace'" ) && ! has( $out, $dup ) );

$out = render_user( 7, [ 'name_link' => '', 'show_count' => 'yes' ] );
t( '…unless the count link is there to carry the name instead', has( $out, "alt=''" ) && 1 === substr_count( $out, $dup ) );

$out = render_user( 7, [ 'avatar_link' => '', 'show_count' => 'yes' ] );
t( 'avatar unlinked: the name is named and the count is the duplicate', 1 === substr_count( $out, $dup ) );
// The invariant that lets the name link pass no $duplicate at all: the avatar
// takes the accessible name only when neither of the other two links exists,
// so a named avatar and a name link can never appear together.
t( 'a name link is never itself a duplicate', ! preg_match( '/rab-name-link[^>]*aria-hidden/', $out ) );
t( 'the avatar is then a span, not an anchor', has( $out, '<span class="rab-avatar">' ) );

// -----------------------------------------------------------------------------
echo "\nnotices, and the globals afterwards\n";
// -----------------------------------------------------------------------------

reset_request();
t( 'no user, no output on the frontend', '' === trim( render() ) );

\Elementor\Plugin::$instance->editor->edit = true;
t( 'no user, an editor notice', has( render(), 'raw-addons-post-notice' ) );
t( 'the archive source says why it is empty in the editor', has( render( [ 'author_source' => 'archive' ] ), 'no author archive here' ) );
t( 'the manual source says to choose a user', has( render( [ 'author_source' => 'manual' ] ), 'Choose a user' ) );

$nothing = [ 'show_bio' => '', 'show_name' => '', 'show_avatar' => '' ];
t( 'everything off, an editor notice rather than an empty box', has( render_user( 7, $nothing ), 'raw-addons-post-notice' ) );

$GLOBALS['R']['show_avatars'] = 0;
t( 'avatars off and nothing else filled in: the notice says which', has( render_user( 8, [ 'show_bio' => '', 'show_name' => '' ] ), 'Settings' ) );
$GLOBALS['R']['show_avatars'] = 1;

\Elementor\Plugin::$instance->editor->edit = false;
t( 'everything off, nothing at all on the frontend', '' === trim( render_user( 7, $nothing ) ) );

reset_request();
$before                  = hook_hash();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
$GLOBALS['authordata']   = $GLOBALS['USERS'][8];
render(
	[
		'show_count'    => 'yes',
		'show_website'  => 'yes',
		'profile_links' => [ prow( 'twitter', [ 'url_pattern' => 'https://x.test/%s' ] ) ],
	]
);
t( 'a full render leaves the global post where it found it', 10 === ( $GLOBALS['post']->ID ?? 0 ) );
t( 'and the hook table byte-identical', $before === hook_hash() );

// -----------------------------------------------------------------------------
echo "\nstatic contracts (comments stripped)\n";
// -----------------------------------------------------------------------------

function php_code( string $file ): string {
	$out = '';
	foreach ( token_get_all( file_get_contents( $file ) ) as $tok ) {
		if ( is_array( $tok ) && in_array( $tok[0], [ T_COMMENT, T_DOC_COMMENT ], true ) ) {
			continue;
		}
		$out .= is_array( $tok ) ? $tok[1] : $tok;
	}
	return $out;
}

function scss_code( string $file ): string {
	$s = preg_replace( '#/\*.*?\*/#s', '', file_get_contents( $file ) );
	return preg_replace( '#^\s*//.*$#m', '', $s );
}

$widget = php_code( $pro . '/app/Elementor/Widgets/AuthorBox.php' );
$tpl    = php_code( $template );
$helper = php_code( $plugin . '/app/Helper/AuthorFns.php' );
$scss   = scss_code( $pro . '/src/sass/blocks/_author-box.scss' );

/** Option keys of one control, read from the widget source. */
function control_options( string $src, string $id ): array {
	if ( ! preg_match( "/add_(?:responsive_)?control\(\s*'" . preg_quote( $id, '/' ) . "'.*?'options'\s*=>\s*\[(.*?)\n\t{4}\]/s", $src, $m ) ) {
		return [];
	}
	preg_match_all( "/^\t{5}'([a-z0-9_]+)'\s*=>/m", $m[1], $k );
	return $k[1];
}

t( 'author_source options === AuthorFns::SOURCES', control_options( $widget, 'author_source' ) === AuthorFns::SOURCES );

preg_match( "/\\\$rab_tags\s*=\s*\[(.*?)\];/s", $tpl, $m );
preg_match_all( "/'([a-z0-9]+)'/", $m[1] ?? '', $tags );
t( 'the template\'s tag whitelist === the name_tag control\'s options', ( $tags[1] ?? [] ) === control_options( $widget, 'name_tag' ) );

preg_match_all( "/add_(?:responsive_)?control\(\s*'([a-z0-9_]+)'/", $widget, $ids );
preg_match_all( '/\$(?!rab_)([a-z_]+)\s*\?\?/', $tpl, $read );
$missing = array_diff( array_unique( $read[1] ), $ids[1] );
t( 'every setting the template reads is a registered control' . ( $missing ? ' [' . implode( ',', $missing ) . ']' : '' ), ! $missing && $read[1] );

preg_match_all( '/--rab-[a-z-]+/', $widget, $emitted );
preg_match_all( '/(--rab-[a-z-]+)\s*:/', $scss, $defaulted );
preg_match_all( '/var\((--rab-[a-z-]+)\)/', $scss, $consumed );
$emitted   = array_values( array_unique( $emitted[0] ) );
$defaulted = array_values( array_unique( $defaulted[1] ) );
$consumed  = array_values( array_unique( $consumed[1] ) );
sort( $emitted );
sort( $defaulted );
sort( $consumed );
t( 'every property a control emits has an SCSS default' . ( array_diff( $emitted, $defaulted ) ? ' [' . implode( ',', array_diff( $emitted, $defaulted ) ) . ']' : '' ), ! array_diff( $emitted, $defaulted ) );
t( 'every property a control emits is read by the SCSS' . ( array_diff( $emitted, $consumed ) ? ' [' . implode( ',', array_diff( $emitted, $consumed ) ) . ']' : '' ), ! array_diff( $emitted, $consumed ) );
t( 'no SCSS default that nothing emits' . ( array_diff( $defaulted, $emitted ) ? ' [' . implode( ',', array_diff( $defaulted, $emitted ) ) . ']' : '' ), $defaulted === $emitted );

foreach ( [ 'a style control targets' => $widget, 'the SCSS styles' => $scss ] as $what => $src ) {
	preg_match_all( '/\.(rab-[a-z-]+|raw-addons-author-box)/', $src, $classes );
	$orphans = array_filter(
		array_unique( $classes[1] ),
		static function ( $c ) use ( $tpl, $helper ) { return false === strpos( $tpl, $c ) && false === strpos( $helper, $c ); }
	);
	t( "every class $what is emitted" . ( $orphans ? ' [' . implode( ',', $orphans ) . ']' : '' ), ! $orphans );
}

t( 'the template never reaches for uniqid() or get_defined_vars()', ! has( $tpl, 'uniqid(' ) && ! has( $tpl, 'get_defined_vars(' ) );
t( 'the avatar is get_avatar(), never a gravatar URL built here', has( $helper, 'get_avatar(' ) && ! has( $helper, 'gravatar.com' ) && ! has( $helper, 'md5(' ) );
t( 'force_display is never passed, so a site setting is never overridden', ! has( $helper, 'force_display' ) );
t( 'the name is never read through get_the_author(), which reads a global', ! preg_match( '/get_the_author\(\)/', $helper ) );
t( 'the count is asked for with a literal true', (bool) preg_match( '/count_user_posts\(\s*\$user->ID,\s*\$post_type,\s*true\s*\)/', $helper ) );
t( 'the field reader checks is_protected_meta() for the user type', (bool) preg_match( "/is_protected_meta\(\s*\\\$key,\s*'user'\s*\)/", $helper ) );
t( 'neither the count wording nor the URL pattern goes through sprintf()', ! preg_match( '/sprintf\(\s*\$(label|pattern)/', $helper ) );
t( 'the SCSS carries no width media query of its own — Elementor owns the breakpoints', ! preg_match( '/@media[^{]*width/', $scss ) );
t( 'the clipped span is clipped, not display:none', has( $scss, 'clip-path: inset(50%)' ) && ! preg_match( '/\.rab-sr\s*\{[^}]*display:\s*none/s', $scss ) );

// The claims above are about core's code, not ours. If a WordPress release
// changes one, the reasoning is about a mechanism the site no longer has.
$author_php = file_get_contents( $wp . '/wp-includes/author-template.php' );
t( 'core\'s get_the_author() still returns the global $authordata', (bool) preg_match( '/function get_the_author\(.*?global \$authordata;/s', $author_php ) );
t( 'get_the_author_meta() still maps pass/email/login onto the user_* columns', (bool) preg_match( "/function get_the_author_meta\(.*?array\(\s*'login', 'pass', 'nicename', 'email', 'url', 'registered', 'activation_key', 'status'\s*\)/s", $author_php ) );
t( '…and still applies a per-field filter a plugin can hook', (bool) preg_match( '/function get_the_author_meta\(.*?apply_filters\( "get_the_author_\{\$field\}"/s', $author_php ) );
t( 'the_author_meta() still applies the_author_{$field} on display', (bool) preg_match( '/function the_author_meta\(.*?apply_filters\( "the_author_\{\$field\}"/s', $author_php ) );

$pluggable = file_get_contents( $wp . '/wp-includes/pluggable.php' );
t( 'get_avatar() still returns false when show_avatars is off', (bool) preg_match( "/if \( ! \\\$args\['force_display'\] && ! get_option\( 'show_avatars' \) \) \{\s*return false;/", $pluggable ) );
t( '…and still merges the class argument into its own classes', (bool) preg_match( "/\\\$class\s*=\s*array\( 'avatar', 'avatar-' \. \(int\) \\\$args\['size'\], 'photo' \);.*?array_merge\( \\\$class, \\\$args\['class'\] \)/s", $pluggable ) );
t( '…and still offers pre_get_avatar as a short circuit', (bool) preg_match( "/apply_filters\( 'pre_get_avatar', null/", $pluggable ) );

$user_php = file_get_contents( $wp . '/wp-includes/user.php' );
t( 'count_user_posts() still defaults $public_only to false', (bool) preg_match( '/function count_user_posts\(\s*\$userid,\s*\$post_type = \047post\047,\s*\$public_only = false\s*\)/', $user_php ) );
t( 'wp_get_user_contact_methods() still starts from an empty list', (bool) preg_match( '/function wp_get_user_contact_methods\(.*?\$methods\s*=\s*array\(\);/s', $user_php ) );
t( '…so the whole list comes from the user_contactmethods filter', (bool) preg_match( "/function wp_get_user_contact_methods\(.*?apply_filters\( 'user_contactmethods'/s", $user_php ) );

$post_php = file_get_contents( $wp . '/wp-includes/post.php' );
t( 'get_posts_by_author_sql() still adds private posts when $public_only is false', (bool) preg_match( "/if \( false === \\\$public_only \) \{.*?post_status = 'private'/s", $post_php ) );

// -----------------------------------------------------------------------------
printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
