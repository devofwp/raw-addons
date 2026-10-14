<?php
/**
 * Executes the Post Meta widget against core's real author, date and comment
 * functions.
 *
 * The widget's design rests on two things that cannot be checked by reading:
 *
 *   1. **Two of core's functions read globals rather than their arguments.**
 *      `get_the_author()` returns `$authordata`, and `get_comments_number_text()`
 *      calls `get_comments_number()` with no post at all. Both are whatever the
 *      last `setup_postdata()` left behind, so outside a loop they answer about
 *      the wrong post with total confidence. The author is therefore read off
 *      `$post->post_author`, and the comment count is counted inside
 *      `PostFns::with_post()`. Here the global is deliberately pointed at a
 *      *different* post and a *different* user, so a widget that read it would
 *      be caught.
 *   2. **An item that resolves to nothing has to disappear before anything is
 *      printed** — together with its icon, its prefix and the separator that
 *      would have gone in front of it. A post in no categories otherwise opens
 *      the meta line with a bullet.
 *
 * `general-template.php`, `author-template.php`, `comment-template.php` and
 * `meta.php` all load standalone on top of `plugin.php`, `functions.php`,
 * `formatting.php` and `kses.php`, so `get_the_date()`, `get_post_timestamp()`,
 * `get_the_author_meta()`, `get_comments_number_text()`, `human_time_diff()`
 * and `is_protected_meta()` are core's own. Stubbed: the query conditionals,
 * the postdata functions, `get_post()` / `get_post_meta()` / `get_userdata()`,
 * the link builders, `get_option()`, and the taxonomy functions — which need
 * the whole registry.
 *
 *     php features/new-widgets/test-post-meta.php <wp-root>
 *
 * `dev.sh checks` runs it.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/comment-template.php' ) ) {
	fwrite( STDERR, "usage: php test-post-meta.php <wp-root>\n" );
	exit( 1 );
}

define( 'ABSPATH', $wp . '/' );
define( 'WPINC', 'wp-includes' );

// wp_initial_constants() is wp-settings.php's job; human_time_diff() and the
// fixtures below both need these.
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 60 * MINUTE_IN_SECONDS );
define( 'DAY_IN_SECONDS', 24 * HOUR_IN_SECONDS );
define( 'WEEK_IN_SECONDS', 7 * DAY_IN_SECONDS );
define( 'MONTH_IN_SECONDS', 30 * DAY_IN_SECONDS );
define( 'YEAR_IN_SECONDS', 365 * DAY_IN_SECONDS );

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
require $wp . '/wp-includes/general-template.php';
require $wp . '/wp-includes/author-template.php';
require $wp . '/wp-includes/comment-template.php';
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

// functions.php pulls in option.php, so get_option() is core's own and would
// go looking for $wpdb. Short-circuiting it is how the site's settings are
// stood up — the same route a real site's cache uses.
add_filter( 'pre_option_date_format', static function () { return 'j F Y'; } );
add_filter( 'pre_option_time_format', static function () { return 'g:i a'; } );
add_filter( 'pre_option_timezone_string', static function () { return 'UTC'; } );
add_filter( 'pre_option_gmt_offset', static function () { return 0; } );

// -----------------------------------------------------------------------------
// The request, as far as the code under test can see it.
// -----------------------------------------------------------------------------

final class WP_Post {
	public $ID                = 0;
	public $post_title        = '';
	public $post_type         = 'post';
	public $post_status       = 'publish';
	public $post_author       = 0;
	public $post_date         = '2026-03-04 09:30:00';
	public $post_date_gmt     = '2026-03-04 09:30:00';
	public $post_modified     = '2026-03-04 09:30:00';
	public $post_modified_gmt = '2026-03-04 09:30:00';
	public $comment_count     = 0;

	public function __construct( array $fields ) {
		foreach ( $fields as $k => $v ) {
			$this->$k = $v;
		}
	}
}

final class WP_Error {
	public $code;
	public function __construct( $code = '' ) { $this->code = $code; }
}

/** Timestamps the human-diff cases are built from. */
define( 'TEST_NOW', time() );

function reset_request() {
	$two_hours_ago = gmdate( 'Y-m-d H:i:s', TEST_NOW - 2 * HOUR_IN_SECONDS );
	$ten_min_ago   = gmdate( 'Y-m-d H:i:s', TEST_NOW - 10 * MINUTE_IN_SECONDS );
	$in_three_days = gmdate( 'Y-m-d H:i:s', TEST_NOW + 3 * DAY_IN_SECONDS );

	$GLOBALS['POSTS'] = [
		// The post under test: written two hours ago, edited ten minutes ago.
		10 => new WP_Post(
			[
				'ID'                => 10,
				'post_title'        => 'The Post',
				'post_author'       => 7,
				'post_date'         => $two_hours_ago,
				'post_date_gmt'     => $two_hours_ago,
				'post_modified'     => $ten_min_ago,
				'post_modified_gmt' => $ten_min_ago,
				'comment_count'     => 5,
			]
		),
		// The post the global is pointed at, to catch anything reading it.
		11 => new WP_Post(
			[
				'ID'            => 11,
				'post_title'    => 'Somebody Else\'s Post',
				'post_author'   => 8,
				'comment_count' => 41,
			]
		),
		// No comments, no author on file.
		12 => new WP_Post( [ 'ID' => 12, 'post_title' => 'Quiet Post', 'post_author' => 99 ] ),
		// Published last month, edited today — the only shape that can tell a
		// published day archive from a modified one.
		14 => new WP_Post(
			[
				'ID'                => 14,
				'post_title'        => 'Old Post, Edited Today',
				'post_author'       => 7,
				'post_date'         => gmdate( 'Y-m-d H:i:s', TEST_NOW - 40 * DAY_IN_SECONDS ),
				'post_date_gmt'     => gmdate( 'Y-m-d H:i:s', TEST_NOW - 40 * DAY_IN_SECONDS ),
				'post_modified'     => gmdate( 'Y-m-d H:i:s', TEST_NOW ),
				'post_modified_gmt' => gmdate( 'Y-m-d H:i:s', TEST_NOW ),
			]
		),
		// One comment, and scheduled for three days' time.
		13 => new WP_Post(
			[
				'ID'                => 13,
				'post_title'        => 'Scheduled',
				'post_author'       => 7,
				'post_status'       => 'future',
				'post_date'         => $in_three_days,
				'post_date_gmt'     => $in_three_days,
				'post_modified'     => $in_three_days,
				'post_modified_gmt' => $in_three_days,
				'comment_count'     => 1,
			]
		),
	];
	$GLOBALS['USERS'] = [
		7 => (object) [ 'ID' => 7, 'display_name' => 'Ada Lovelace' ],
		8 => (object) [ 'ID' => 8, 'display_name' => 'Someone Else' ],
	];
	$GLOBALS['META'] = [
		10 => [
			'subtitle'      => 'A subtitle from a custom field',
			'_thumbnail_id' => '90',
			'rating'        => '4.5',
			'sizes'         => [ 'a', 'b' ],
			'empty'         => '',
			'tricky'        => 'Bell & <script>alert(1)</script>Co',
		],
	];
	$GLOBALS['TERMS'] = [
		10 => [
			'category' => [
				(object) [ 'term_id' => 3, 'name' => 'News', 'taxonomy' => 'category' ],
				(object) [ 'term_id' => 4, 'name' => 'Tips & Tricks', 'taxonomy' => 'category' ],
			],
			'post_tag' => [],
		],
	];
	$GLOBALS['TAXONOMIES']  = [ 'category', 'post_tag', 'broken' ];
	$GLOBALS['TERM_ERRORS'] = [];
	$GLOBALS['R']           = [
		'in_loop'  => false,
		'singular' => false,
		'queried'  => null,
		// The scheduled post below is not published, and PostFns only shows an
		// unpublished post to somebody who could already read it. That guard is
		// the family's and is covered by test-post-title.php; here it would
		// only hide a fixture.
		'can_read' => true,
	];
	$GLOBALS['post']       = null;
	$GLOBALS['authordata'] = null;
	$GLOBALS['SETUP']      = [];
	\Elementor\Plugin::$instance->editor->edit = false;
}

// Core's own bodies, from files that do not load standalone.
function absint( $maybeint ) { return abs( (int) $maybeint ); }
function is_admin() { return false; }
// Core's own get_author_posts_url() is used, so it needs a rewrite object to
// ask for a permastruct — with none, it falls back to the query-string form.
$GLOBALS['wp_rewrite'] = new class() {
	public function get_author_permastruct() { return ''; }
};
function in_the_loop() { return $GLOBALS['R']['in_loop']; }
function is_singular( $types = '' ) { return $GLOBALS['R']['singular']; }
function get_queried_object() { return $GLOBALS['R']['queried'] ? $GLOBALS['POSTS'][ $GLOBALS['R']['queried'] ] : null; }
function get_queried_object_id() { return (int) $GLOBALS['R']['queried']; }
function current_user_can( $cap, ...$args ) { return $GLOBALS['R']['can_read']; }
function get_permalink( $post = 0 ) { $post = get_post( $post ); return $post ? 'https://example.test/?p=' . $post->ID : false; }
function home_url( $path = '', $scheme = null ) { return 'https://example.test/' . ltrim( (string) $path, '/' ); }
function get_day_link( $year, $month, $day ) { return sprintf( 'https://example.test/%04d/%02d/%02d/', $year, $month, $day ); }
function get_userdata( $user_id ) { return $GLOBALS['USERS'][ (int) $user_id ] ?? false; }
function is_wp_error( $thing ) { return $thing instanceof WP_Error; }
function setup_postdata( $post ) { $GLOBALS['SETUP'][] = $post instanceof WP_Post ? $post->ID : 0; return true; }
function wp_reset_postdata() { $GLOBALS['SETUP'][] = 'reset'; }

function get_post( $post = null ) {
	if ( $post instanceof WP_Post ) {
		return $post;
	}
	if ( null === $post || 0 === $post ) {
		return $GLOBALS['post'];
	}
	return $GLOBALS['POSTS'][ (int) $post ] ?? null;
}

function get_post_meta( $post_id, $key = '', $single = false ) {
	$value = $GLOBALS['META'][ (int) $post_id ][ $key ] ?? '';
	return $single ? $value : [ $value ];
}

function taxonomy_exists( $taxonomy ) {
	return in_array( $taxonomy, $GLOBALS['TAXONOMIES'], true );
}

/**
 * `false` for none, a WP_Error for a taxonomy that is not on this post type —
 * which is what a taxonomy stored in the widget becomes when the plugin that
 * registered it is switched off.
 */
function get_the_terms( $post, $taxonomy ) {
	$post = get_post( $post );

	// `broken` is registered, but not for this post type — the state a
	// taxonomy chosen in the widget ends up in when the plugin that owned it
	// is switched off. That is a WP_Error, not the `false` that means "none".
	if ( ! $post || ! taxonomy_exists( $taxonomy ) || 'broken' === $taxonomy ) {
		return new WP_Error( 'invalid_taxonomy' );
	}

	$terms = $GLOBALS['TERMS'][ $post->ID ][ $taxonomy ] ?? [];

	return $terms ? $terms : false;
}

function get_term_link( $term, $taxonomy = '' ) {
	$id = is_object( $term ) ? (int) $term->term_id : (int) $term;

	if ( in_array( $id, $GLOBALS['TERM_ERRORS'], true ) ) {
		return new WP_Error( 'invalid_term' );
	}

	return 'https://example.test/category/' . $id . '/';
}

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
$template = $pro . '/templates/elementor/post-meta/default.php';

require $plugin . '/app/Helper/LinkFns.php';
require $plugin . '/app/Helper/PostFns.php';
// The author name resolver moved here in W-38; PostMetaFns::author() delegates.
require $plugin . '/app/Helper/AuthorFns.php';
require $plugin . '/app/Helper/PostMetaFns.php';

use RawAddons\Helper\PostFns;
use RawAddons\Helper\PostMetaFns;

// -----------------------------------------------------------------------------

$pass = 0;
$fail = 0;
function t( $label, $ok ) {
	global $pass, $fail;
	printf( "  %-72s %s\n", $label, $ok ? 'ok' : 'FAIL' );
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

/** Every PHP notice, warning or deprecation raised while $fn ran. */
function errors_during( callable $fn ): array {
	$errors = [];
	set_error_handler(
		static function ( $no, $str ) use ( &$errors ) {
			$errors[] = $str;
			return true;
		}
	);

	try {
		$fn();
	} finally {
		restore_error_handler();
	}

	return $errors;
}

/** One repeater row, with the widget's own defaults filled in. */
function row( string $type, array $extra = [] ): array {
	return array_merge(
		[
			'item_type'      => $type,
			'item_icon'      => [ 'value' => '', 'library' => '' ],
			'item_prefix'    => '',
			'item_link'      => '',
			'date_format'    => 'default',
			'date_custom'    => 'F j, Y',
			'terms_taxonomy' => 'category',
			'terms_sep'      => ', ',
			'meta_key'       => '',
		],
		$extra
	);
}

/** The shipped template, rendered with the widget's defaults under $settings. */
function render( array $settings = [] ): string {
	$defaults = [
		'post_source'    => 'current',
		'post_id'        => '',
		'meta_items'     => [],
		'separator_text' => '•',
	];

	extract( array_merge( $defaults, $settings ) ); // phpcs:ignore
	ob_start();
	include $GLOBALS['template'];

	return (string) ob_get_clean();
}

/** The same, for a chosen post — the commonest shape below. */
function render_post( int $id, array $items, array $settings = [] ): string {
	return render( array_merge( [ 'post_source' => 'manual', 'post_id' => (string) $id, 'meta_items' => $items ], $settings ) );
}

/** One resolved item's value, with the markup stripped off. */
function value_of( string $html ): string {
	return preg_match( '#<(?:span class="rpme-value"|a class="rpme-link"[^>]*)>\s*(.*?)\s*</(?:span|a)>#s', $html, $m ) ? $m[1] : '';
}

// -----------------------------------------------------------------------------
echo "author: the post's, never the global \$authordata\n";
// -----------------------------------------------------------------------------

reset_request();
$before = hook_hash();

$out = render_post( 10, [ row( 'author' ) ] );
t( 'the author of the post is rendered', has( $out, 'Ada Lovelace' ) );

// The trap: the global is another user entirely. get_the_author() would answer
// with this one, get_the_author_meta( …, $post->post_author ) with the post's.
reset_request();
$GLOBALS['authordata'] = $GLOBALS['USERS'][8];
$out                   = render_post( 10, [ row( 'author' ) ] );
t( 'with a stale global authordata, still the post\'s author', has( $out, 'Ada Lovelace' ) && ! has( $out, 'Someone Else' ) );
t( '…and the fixture can tell the two apart — get_the_author() says the other', 'Someone Else' === get_the_author() );

reset_request();
$out = render_post( 10, [ row( 'author', [ 'item_link' => 'yes' ] ) ] );
t( 'Link on: the author archive', has( $out, '<a class="rpme-link" href="https://example.test/?author=7">' ) );
t( 'Link off: no anchor', ! has( render_post( 10, [ row( 'author' ) ] ), '<a ' ) );

t( 'an author with no account at all drops the item', '' === PostMetaFns::author( $GLOBALS['POSTS'][12], true )['html'] );

// -----------------------------------------------------------------------------
echo "\ndate and time, through core's own formatters\n";
// -----------------------------------------------------------------------------

reset_request();
$expected = gmdate( 'j F Y', TEST_NOW - 2 * HOUR_IN_SECONDS );
t( 'the default format is the site\'s Date Format setting', value_of( render_post( 10, [ row( 'date' ) ] ) ) === $expected );

$out = render_post( 10, [ row( 'date', [ 'date_format' => 'custom', 'date_custom' => 'Y/m/d' ] ) ] );
t( 'a custom format is used verbatim', value_of( $out ) === gmdate( 'Y/m/d', TEST_NOW - 2 * HOUR_IN_SECONDS ) );

reset_request();
add_filter( 'get_the_date', static function () { return 'FILTERED'; } );
t( 'core\'s get_the_date filter reaches the widget', 'FILTERED' === value_of( render_post( 10, [ row( 'date' ) ] ) ) );
remove_all_filters( 'get_the_date' );

reset_request();
t( 'human format: "2 hours ago"', '2 hours ago' === value_of( render_post( 10, [ row( 'date', [ 'date_format' => 'human' ] ) ] ) ) );
t( 'a post scheduled for the future says "in", not "ago"', 'in 3 days' === value_of( render_post( 13, [ row( 'date', [ 'date_format' => 'human' ] ) ] ) ) );

t( 'Last Updated is the modified date, not the published one', '10 minutes ago' === value_of( render_post( 10, [ row( 'modified', [ 'date_format' => 'human' ] ) ] ) ) );
t( '…and the published date is still the older one', '2 hours ago' === value_of( render_post( 10, [ row( 'date', [ 'date_format' => 'human' ] ) ] ) ) );

// Day archives are indexed by publication date, so a Last Updated item that
// linked to its own day would point at an archive the post is not in.
$published = gmdate( 'Y/m/d', TEST_NOW - 40 * DAY_IN_SECONDS );
$modified  = gmdate( 'Y/m/d', TEST_NOW );
$out       = render_post( 14, [ row( 'modified', [ 'item_link' => 'yes' ] ) ] );
t( 'a Last Updated link points at the published day archive', has( $out, 'href="https://example.test/' . $published . '/"' ) );
t( '…not at the day it was edited', ! has( $out, 'https://example.test/' . $modified . '/' ) );
t( 'a Date link points there too', has( render_post( 14, [ row( 'date', [ 'item_link' => 'yes' ] ) ] ), 'href="https://example.test/' . $published . '/"' ) );

$expected_time = gmdate( 'g:i a', TEST_NOW - 2 * HOUR_IN_SECONDS );
t( 'time: the site\'s Time Format setting', value_of( render_post( 10, [ row( 'time' ) ] ) ) === $expected_time );
t( 'time: a custom format', value_of( render_post( 10, [ row( 'time', [ 'date_format' => 'custom', 'date_custom' => 'H:i' ] ) ] ) ) === gmdate( 'H:i', TEST_NOW - 2 * HOUR_IN_SECONDS ) );
t( 'time is never linked, even with the switch on — there is no hour archive', ! has( render_post( 10, [ row( 'time', [ 'item_link' => 'yes' ] ) ] ), '<a ' ) );

// -----------------------------------------------------------------------------
echo "\ncomments: counted for this post, not for the global one\n";
// -----------------------------------------------------------------------------

reset_request();
t( '5 comments', '5 Comments' === value_of( render_post( 10, [ row( 'comments' ) ] ) ) );
t( '1 comment, in the singular', '1 Comment' === value_of( render_post( 13, [ row( 'comments' ) ] ) ) );
t( 'no comments', 'No Comments' === value_of( render_post( 12, [ row( 'comments' ) ] ) ) );

// The trap: get_comments_number_text() takes no post. It calls
// get_comments_number() with no argument, which reads the global.
reset_request();
$GLOBALS['post'] = $GLOBALS['POSTS'][11];
$out             = render_post( 10, [ row( 'comments' ) ] );
t( 'with the global pointing elsewhere, still this post\'s count', '5 Comments' === value_of( $out ) );
t( '…and the fixture can tell the two apart', '41 Comments' === get_comments_number_text() );
t( 'the global post is put back afterwards', 11 === ( $GLOBALS['post']->ID ?? 0 ) );
t( '…by re-running setup_postdata on it, not wp_reset_postdata', in_array( 11, $GLOBALS['SETUP'], true ) && ! in_array( 'reset', $GLOBALS['SETUP'], true ) );

reset_request();
$out = render_post( 10, [ row( 'comments', [ 'item_link' => 'yes' ] ) ] );
t( 'linked to the comments when there are some', has( $out, 'href="https://example.test/?p=10#comments"' ) );
t( 'linked to the reply form when there are none', has( render_post( 12, [ row( 'comments', [ 'item_link' => 'yes' ] ) ] ), '#respond' ) );

// A theme may legitimately wrap the count in markup through this filter, which
// is why the text goes through kses rather than esc_html().
reset_request();
add_filter( 'comments_number', static function () { return '<span class="count">5</span> replies'; } );
t( 'a theme\'s markup in the comments_number filter survives', has( render_post( 10, [ row( 'comments' ) ] ), '<span class="count">5</span> replies' ) );
remove_all_filters( 'comments_number' );

add_filter( 'comments_number', static function () { return 'Talk <script>alert(1)</script>'; } );
$out = render_post( 10, [ row( 'comments' ) ] );
t( '…but a script in it does not', ! has( $out, '<script' ) && has( $out, 'Talk' ) );
remove_all_filters( 'comments_number' );

// -----------------------------------------------------------------------------
echo "\nterms: one link each, never a link around the lot\n";
// -----------------------------------------------------------------------------

reset_request();
$out = render_post( 10, [ row( 'terms', [ 'item_link' => 'yes' ] ) ] );
t( 'both terms are rendered', has( $out, 'News' ) && has( $out, 'Tips &amp; Tricks' ) );
t( 'each term is its own link', 2 === substr_count( $out, '<a class="rpme-term"' ) );
t( 'and the value is not wrapped in another anchor — that would nest <a>', ! has( $out, 'rpme-link' ) );
t( 'the separator between terms is the control\'s', has( $out, '</a>, <a' ) );
t( 'a term name is escaped', has( $out, 'Tips &amp; Tricks' ) && ! has( $out, 'Tips & Tricks' ) );

$out = render_post( 10, [ row( 'terms', [ 'terms_sep' => ' / ' ] ) ] );
t( 'Link off: plain text, with the separator', has( $out, 'News / Tips &amp; Tricks' ) && ! has( $out, '<a' ) );

$GLOBALS['TERM_ERRORS'] = [ 4 ];
$out                    = render_post( 10, [ row( 'terms', [ 'item_link' => 'yes' ] ) ] );
t( 'a term whose link errors stays as text, the other stays a link', has( $out, '>News</a>' ) && has( $out, ', Tips &amp; Tricks' ) );
$GLOBALS['TERM_ERRORS'] = [];

t( 'a taxonomy that is no longer registered renders nothing', '' === PostMetaFns::terms( $GLOBALS['POSTS'][10], 'gone', true )['html'] );
t( '…and a WP_Error from get_the_terms renders nothing', '' === PostMetaFns::terms( $GLOBALS['POSTS'][10], 'broken', true )['html'] );
// A WP_Error is an object, so an `if ( false === $terms )` guard lets it
// through and the foreach walks its properties instead of terms. The output
// happens to come out empty either way — the warning is the only visible
// difference, which is what this asserts.
$errs = errors_during( static function () { PostMetaFns::terms( $GLOBALS['POSTS'][10], 'broken', true ); } );
t( '…without a PHP warning: a WP_Error is an object a foreach would walk into', ! $errs );
t( 'a post with no terms in that taxonomy renders nothing', '' === PostMetaFns::terms( $GLOBALS['POSTS'][10], 'post_tag', true )['html'] );
t( 'the terms resolver never hands back a wrapper link', '' === PostMetaFns::terms( $GLOBALS['POSTS'][10], 'category', true )['link']['href'] );

// -----------------------------------------------------------------------------
echo "\ncustom fields\n";
// -----------------------------------------------------------------------------

reset_request();
t( 'a field\'s value is rendered', 'A subtitle from a custom field' === value_of( render_post( 10, [ row( 'custom', [ 'meta_key' => 'subtitle' ] ) ] ) ) );
t( 'a protected key is refused', '' === PostMetaFns::custom_field( $GLOBALS['POSTS'][10], '_thumbnail_id' )['html'] );

// is_protected_meta is a filter, which is how a plugin hides a key of its own
// that does not start with an underscore.
add_filter( 'is_protected_meta', static function ( $protected, $key ) { return 'rating' === $key ? true : $protected; }, 10, 2 );
t( 'a plugin\'s is_protected_meta filter is honoured', '' === PostMetaFns::custom_field( $GLOBALS['POSTS'][10], 'rating' )['html'] );
remove_all_filters( 'is_protected_meta' );

t( 'a serialised array is refused rather than printed as "Array"', '' === PostMetaFns::custom_field( $GLOBALS['POSTS'][10], 'sizes' )['html'] );
t( 'a key that is not set renders nothing', '' === PostMetaFns::custom_field( $GLOBALS['POSTS'][10], 'nope' )['html'] );
t( 'an empty value renders nothing', '' === PostMetaFns::custom_field( $GLOBALS['POSTS'][10], 'empty' )['html'] );
t( 'an empty key renders nothing', '' === PostMetaFns::custom_field( $GLOBALS['POSTS'][10], '' )['html'] );
$out = render_post( 10, [ row( 'custom', [ 'meta_key' => 'tricky' ] ) ] );
t( 'the value is escaped', has( $out, 'Bell &amp;' ) && ! has( $out, '<script' ) );
t( 'a custom field is never linked', ! has( $out, '<a ' ) );

// -----------------------------------------------------------------------------
echo "\nthe list, its separators and its empties\n";
// -----------------------------------------------------------------------------

reset_request();
$three = [ row( 'author' ), row( 'date' ), row( 'comments' ) ];
$out   = render_post( 10, $three );
t( 'three items, three list entries', 3 === substr_count( $out, '<li class="rpme-item' ) );
t( 'two separators — none in front of the first', 2 === substr_count( $out, 'class="rpme-separator"' ) );
t( 'the separator is hidden from assistive technology', has( $out, '<span class="rpme-separator" aria-hidden="true">•</span>' ) );
t( 'the item carries its type as a class', has( $out, 'rpme-item rpme-item-author' ) );

// The whole reason items are resolved before anything is printed: this post has
// no tags, so the first configured item produces nothing at all.
$out = render_post( 10, [ row( 'terms', [ 'terms_taxonomy' => 'post_tag' ] ), row( 'author' ), row( 'date' ) ] );
t( 'an item with nothing to say is dropped', 2 === substr_count( $out, '<li class="rpme-item' ) && ! has( $out, 'rpme-item-terms' ) );
t( '…and leaves no separator dangling in front of the line', 1 === substr_count( $out, 'class="rpme-separator"' ) );

$out = render_post( 10, [ row( 'terms', [ 'terms_taxonomy' => 'post_tag', 'item_prefix' => 'Tagged', 'item_icon' => [ 'value' => 'fas fa-tag' ] ] ), row( 'author' ) ] );
t( 'a dropped item takes its prefix and its icon with it', ! has( $out, 'Tagged' ) && ! has( $out, 'fa-tag' ) );

t( 'an empty separator renders none', ! has( render_post( 10, $three, [ 'separator_text' => '' ] ), 'rpme-separator' ) );
t( 'a whitespace-only separator counts as empty', ! has( render_post( 10, $three, [ 'separator_text' => '   ' ] ), 'rpme-separator' ) );
t( 'the separator is escaped', has( render_post( 10, $three, [ 'separator_text' => '<b>' ] ), '&lt;b&gt;' ) );

t( 'an unknown item type is skipped', 1 === substr_count( render_post( 10, [ row( 'bogus' ), row( 'author' ) ] ), '<li class="rpme-item' ) );

$out = render_post( 10, [ row( 'author', [ 'item_prefix' => 'By', 'item_icon' => [ 'value' => 'fas fa-user' ] ] ) ] );
t( 'the icon is rendered inside its own wrapper, hidden from screen readers', has( $out, '<span class="rpme-icon">' ) && has( $out, 'fa-user" aria-hidden="true"' ) );
t( 'the prefix is rendered', has( $out, '<span class="rpme-prefix">By</span>' ) );
t( 'no icon chosen, no icon wrapper', ! has( render_post( 10, [ row( 'author' ) ] ), 'rpme-icon' ) );
t( 'an unlinked value is a span', has( render_post( 10, [ row( 'author' ) ] ), '<span class="rpme-value">' ) );

// -----------------------------------------------------------------------------
echo "\nnotices, and the globals afterwards\n";
// -----------------------------------------------------------------------------

reset_request();
t( 'no post, no output on the frontend', '' === trim( render( [ 'meta_items' => $three ] ) ) );

\Elementor\Plugin::$instance->editor->edit = true;
t( 'no post, an editor notice', has( render( [ 'meta_items' => $three ] ), 'raw-addons-post-notice' ) );
t( 'no items at all, an editor notice', has( render_post( 10, [] ), 'raw-addons-post-notice' ) );
t( 'every item empty, an editor notice rather than an empty list', has( render_post( 10, [ row( 'terms', [ 'terms_taxonomy' => 'post_tag' ] ) ] ), 'raw-addons-post-notice' ) );
\Elementor\Plugin::$instance->editor->edit = false;
t( 'every item empty, nothing at all on the frontend', '' === trim( render_post( 10, [ row( 'terms', [ 'terms_taxonomy' => 'post_tag' ] ) ] ) ) );

reset_request();
$before          = hook_hash();
$GLOBALS['post'] = $GLOBALS['POSTS'][11];
render_post( 10, [ row( 'author' ), row( 'comments' ), row( 'terms' ), row( 'date' ) ] );
t( 'a full render leaves the global post where it found it', 11 === ( $GLOBALS['post']->ID ?? 0 ) );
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

$widget = php_code( $pro . '/app/Elementor/Widgets/PostMeta.php' ) . php_code( $plugin . '/app/Elementor/FieldsTraits/PostSourceTrait.php' );
$tpl    = php_code( $template );
$helper = php_code( $plugin . '/app/Helper/PostMetaFns.php' );
$scss   = scss_code( $pro . '/src/sass/blocks/_post-meta.scss' );

/** Option keys of one control, read from the widget source. */
function control_options( string $src, string $id ): array {
	if ( ! preg_match( "/add_(?:responsive_)?control\(\s*'" . preg_quote( $id, '/' ) . "'.*?'options'\s*=>\s*\[(.*?)\n\t{4}\]/s", $src, $m ) ) {
		return [];
	}
	preg_match_all( "/^\t{5}'([a-z0-9_]+)'\s*=>/m", $m[1], $k );
	return $k[1];
}

/** `selectors_dictionary` of one control, keys and values. */
function control_dictionary( string $src, string $id ): array {
	if ( ! preg_match( "/add_(?:responsive_)?control\(\s*'" . preg_quote( $id, '/' ) . "'.*?'selectors_dictionary'\s*=>\s*\[(.*?)\n\t{4}\]/s", $src, $m ) ) {
		return [];
	}
	preg_match_all( "/^\t{5}'([a-z0-9_]+)'\s*=>\s*'(.*?)',$/m", $m[1], $k );
	return array_combine( $k[1], $k[2] );
}

$types = control_options( $widget, 'item_type' );
sort( $types );
$declared = PostMetaFns::TYPES;
sort( $declared );
t( 'item_type options === PostMetaFns::TYPES', $types && $types === $declared );
t( 'date_format options === PostMetaFns::DATE_FORMATS', control_options( $widget, 'date_format' ) === PostMetaFns::DATE_FORMATS );
t( 'post_source options === PostFns::SOURCES', control_options( $widget, 'post_source' ) === PostFns::SOURCES );

preg_match( "/'item_link'.*?'condition'\s*=>\s*\[ 'item_type' => \[(.*?)\] \]/s", $widget, $m );
preg_match_all( "/'([a-z_]+)'/", $m[1] ?? '', $linkable );
t( 'the Link switch is shown for exactly PostMetaFns::LINKABLE', ( $linkable[1] ?? [] ) === PostMetaFns::LINKABLE );
t( 'LINKABLE is a subset of TYPES', ! array_diff( PostMetaFns::LINKABLE, PostMetaFns::TYPES ) );

$layout = control_dictionary( $widget, 'layout' );
t( 'every Layout option sets the direction *and* the separator\'s display', $layout && 2 === count( array_filter( $layout, static function ( $v ) { return has( $v, '--rpme-direction' ) && has( $v, '--rpme-separator-display' ); } ) ) );
$aligns = control_options( $widget, 'align' );
t( 'every Alignment option has a flex value', $aligns && $aligns === array_keys( control_dictionary( $widget, 'align' ) ) );

preg_match_all( "/add_(?:responsive_)?control\(\s*'([a-z0-9_]+)'/", $widget, $ids );
preg_match_all( '/\$(?!rpme_)([a-z_]+)\s*\?\?/', $tpl, $read );
$missing = array_diff( array_unique( $read[1] ), $ids[1] );
t( 'every setting the template reads is a registered control' . ( $missing ? ' [' . implode( ',', $missing ) . ']' : '' ), ! $missing && $read[1] );

preg_match_all( '/--rpme-[a-z-]+/', $widget, $emitted );
preg_match_all( '/(--rpme-[a-z-]+)\s*:/', $scss, $defaulted );
preg_match_all( '/var\((--rpme-[a-z-]+)\)/', $scss, $consumed );
$emitted   = array_values( array_unique( $emitted[0] ) );
$defaulted = array_values( array_unique( $defaulted[1] ) );
$consumed  = array_values( array_unique( $consumed[1] ) );
sort( $emitted );
sort( $defaulted );
sort( $consumed );
t( 'every property a control emits has an SCSS default' . ( array_diff( $emitted, $defaulted ) ? ' [' . implode( ',', array_diff( $emitted, $defaulted ) ) . ']' : '' ), ! array_diff( $emitted, $defaulted ) );
t( 'every property a control emits is read by the SCSS' . ( array_diff( $emitted, $consumed ) ? ' [' . implode( ',', array_diff( $emitted, $consumed ) ) . ']' : '' ), ! array_diff( $emitted, $consumed ) );
t( 'no SCSS default that nothing emits', $defaulted === $emitted );

// The markup is the template's, except for the per-term anchors, which the
// helper builds — so both are the haystack.
$emits = $tpl . $helper;

foreach ( [ 'a style control targets' => $widget, 'the SCSS styles' => $scss ] as $what => $src ) {
	preg_match_all( '/\.(rpme-[a-z-]+|raw-addons-post-meta)/', $src, $classes );
	$orphans = array_filter(
		array_unique( $classes[1] ),
		static function ( $c ) use ( $emits ) { return false === strpos( $emits, $c ); }
	);
	t( "every class $what is emitted" . ( $orphans ? ' [' . implode( ',', $orphans ) . ']' : '' ), ! $orphans );
}

t( 'the template never reaches for uniqid() or get_defined_vars()', ! has( $tpl, 'uniqid(' ) && ! has( $tpl, 'get_defined_vars(' ) );
t( 'the author is read off post_author', has( $helper, '$post->post_author' ) );
t( '…and never through get_the_author(), which reads a global', ! preg_match( '/get_the_author\(\)/', $helper ) );
t( 'the comment count is taken inside with_post()', (bool) preg_match( '/with_post\(.*?get_comments_number_text\(/s', $helper ) );
t( '…and is passed the post rather than leaning on the global', (bool) preg_match( '/get_comments_number_text\( false, false, false, \$post \)/', $helper ) );
t( 'the date comes from get_the_date(), never the_date()', has( $helper, 'get_the_date(' ) && ! preg_match( '/[^_]the_date\(\s*\$/', $helper ) );
t( 'a custom field is checked against is_protected_meta()', has( $helper, 'is_protected_meta(' ) );

// The two claims above are about core's code, not ours. If a WordPress release
// changes either, the reasoning is about a mechanism the site no longer has.
$author_php = file_get_contents( $wp . '/wp-includes/author-template.php' );
t( 'core\'s get_the_author() still returns the global $authordata', (bool) preg_match( '/function get_the_author\(.*?global \$authordata;/s', $author_php ) );
t( 'get_the_author_meta() still takes a user id that skips that global', (bool) preg_match( '/function get_the_author_meta\(\s*\$field = \047\047,\s*\$user_id = false\s*\)/', $author_php ) );
$comment_php = file_get_contents( $wp . '/wp-includes/comment-template.php' );
// The post parameter arrived in WordPress 5.4 and is still optional, which is
// the whole trap: a call that omits it is not an error, it silently counts
// whatever the global happens to be.
t( 'get_comments_number_text() still takes the post last, and optionally', (bool) preg_match( '/function get_comments_number_text\(\s*\$zero = false,\s*\$one = false,\s*\$more = false,\s*\$post = 0\s*\)/', $comment_php ) );
t( '…and still counts through get_comments_number()', (bool) preg_match( '/function get_comments_number_text\(.*?get_comments_number\(\s*\$post\s*\)/s', $comment_php ) );
t( 'get_comments_number() still falls back to the global for 0', (bool) preg_match( '/function get_comments_number\(\s*\$post = 0\s*\)\s*\{\s*\$post = get_post\( \$post \);/', $comment_php ) );
$meta_php = file_get_contents( $wp . '/wp-includes/meta.php' );
t( 'is_protected_meta() still means the leading underscore', (bool) preg_match( "/function is_protected_meta\(.*?'_'\s*===\s*\\\$sanitized_key\[0\]/s", $meta_php ) );
t( '…and is still a filter, so a plugin can hide a key of its own', (bool) preg_match( "/function is_protected_meta\(.*?apply_filters\(\s*'is_protected_meta'/s", $meta_php ) );

printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
