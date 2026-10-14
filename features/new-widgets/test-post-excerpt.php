<?php
/**
 * Executes the Post Excerpt widget's PHP against core's real excerpt pipeline.
 *
 * The widget's whole claim is that it does not have an excerpt of its own: it
 * calls `get_the_excerpt()` and then the `the_excerpt` filter, exactly as
 * core's `the_excerpt()` does, and applies a Length by the route WordPress
 * actually takes for the excerpt in front of it. That route forks:
 *
 *   1. **No manual excerpt** — `wp_trim_excerpt()` builds one and trims it at
 *      `excerpt_length` words with `excerpt_more` on the end. The widget
 *      filters those two for the duration of the call.
 *   2. **A manual excerpt** — `wp_trim_excerpt()` returns it untouched and
 *      never consults either filter, so the widget trims it afterwards.
 *
 * Getting that fork wrong is silent both ways: a Length that does nothing on
 * posts with a hand-written excerpt, or an ending trimmed off by a second
 * pass. Both are asserted here against core's own `wp_trim_excerpt()` and
 * `wp_trim_words()`, which load for real.
 *
 * `formatting.php` and `post-template.php` load standalone on top of
 * `plugin.php`, `functions.php` and `kses.php`. Stubbed: the query
 * conditionals, the postdata functions, `get_post()`, the permalink, the three
 * functions `wp_trim_excerpt()` calls that live in `blocks.php` /
 * `shortcodes.php`, and `generate_postdata()`, which returns the page split —
 * all `get_the_content()` asks of it. The two filters core registers in
 * `default-filters.php` are registered here the same way, and checked against
 * that file.
 *
 *     php features/new-widgets/test-post-excerpt.php <wp-root>
 *
 * `dev.sh checks` runs it.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/post-template.php' ) ) {
	fwrite( STDERR, "usage: php test-post-excerpt.php <wp-root>\n" );
	exit( 1 );
}

define( 'ABSPATH', $wp . '/' );
define( 'WPINC', 'wp-includes' );
// post_password_required() builds the cookie name before it checks for the
// cookie, so the constant has to exist even with no cookie in sight.
define( 'COOKIEHASH', 'rawtest' );

require $wp . '/wp-includes/plugin.php';
require $wp . '/wp-includes/functions.php';
require $wp . '/wp-includes/compat.php';
require $wp . '/wp-includes/utf8.php';
require $wp . '/wp-includes/formatting.php';
require $wp . '/wp-includes/kses.php';
require $wp . '/wp-includes/post-template.php';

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

if ( ! function_exists( '__' ) ) {
	function __( $text, $domain = null ) { return $text; }
}
if ( ! function_exists( '_x' ) ) {
	function _x( $text, $context, $domain = null ) { return $text; }
}
if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( $text, $domain = null ) { return esc_html( $text ); }
}

add_filter( 'pre_option_blog_charset', static function () { return 'UTF-8'; } );

// -----------------------------------------------------------------------------
// The request, as far as the code under test can see it.
// -----------------------------------------------------------------------------

/**
 * The five keys `get_the_content()` reads off it. Core's lives in `query.php`,
 * which cannot be loaded here: it defines the query conditionals and the
 * postdata functions this file has to stand in for, all of which need a real
 * `WP_Query` behind them.
 */
function generate_postdata( $post ) {
	return [
		'page'      => 1,
		'pages'     => explode( '<!--nextpage-->', (string) $post->post_content ),
		'multipage' => 0,
		'more'      => 1,
		'preview'   => false,
	];
}

final class WP_Post {
	public $ID            = 0;
	public $post_title    = '';
	public $post_content  = '';
	public $post_excerpt  = '';
	public $post_status   = 'publish';
	public $post_password = '';

	public function __construct( array $fields ) {
		foreach ( $fields as $k => $v ) {
			$this->$k = $v;
		}
	}
}

/** Sixty words, so core's own 55-word default visibly bites. */
function long_content(): string {
	$words = [];
	for ( $i = 1; $i <= 60; $i++ ) {
		$words[] = 'w' . $i;
	}
	return implode( ' ', $words );
}

function reset_request() {
	$GLOBALS['POSTS'] = [
		// No excerpt of its own: WordPress builds one from the content.
		10 => new WP_Post( [ 'ID' => 10, 'post_title' => 'Generated Post', 'post_content' => long_content() ] ),
		// A hand-written excerpt: WordPress hands it back untouched.
		11 => new WP_Post(
			[
				'ID'           => 11,
				'post_title'   => 'Manual Post',
				'post_content' => long_content(),
				'post_excerpt' => 'one two three four five six seven eight nine ten eleven twelve',
			]
		),
		// Neither: nothing to show at all.
		12 => new WP_Post( [ 'ID' => 12, 'post_title' => 'Empty Post' ] ),
		13 => new WP_Post( [ 'ID' => 13, 'post_title' => 'Members', 'post_password' => 'x', 'post_content' => long_content() ] ),
		// A manual excerpt carrying inline markup.
		14 => new WP_Post( [ 'ID' => 14, 'post_title' => 'Marked Up', 'post_excerpt' => 'A <em>short</em> excerpt.' ] ),
		15 => new WP_Post( [ 'ID' => 15, 'post_title' => 'Draft', 'post_status' => 'draft', 'post_excerpt' => 'Secret.' ] ),
		// Protected *and* hand-written: core answers with its own sentence and
		// never reaches wp_trim_excerpt(), so a widget trimming on has_excerpt()
		// alone would cut that sentence down to five words.
		16 => new WP_Post( [ 'ID' => 16, 'post_title' => 'Members Too', 'post_password' => 'x', 'post_excerpt' => 'one two three four five six seven eight' ] ),
	];
	$GLOBALS['R'] = [
		'in_loop'  => false,
		'singular' => false,
		'queried'  => null,
		'can_read' => false,
	];
	$GLOBALS['post'] = null;
	\Elementor\Plugin::$instance->editor->edit = false;
}

// Core's own bodies, from files that do not load standalone.
function absint( $maybeint ) { return abs( (int) $maybeint ); }
function is_admin() { return false; }
function wp_get_word_count_type() { return 'words'; }
function in_the_loop() { return $GLOBALS['R']['in_loop']; }
function is_singular( $types = '' ) { return $GLOBALS['R']['singular']; }
function get_queried_object() { return $GLOBALS['R']['queried'] ? $GLOBALS['POSTS'][ $GLOBALS['R']['queried'] ] : null; }
function get_queried_object_id() { return (int) $GLOBALS['R']['queried']; }
function current_user_can( $cap, ...$args ) { return $GLOBALS['R']['can_read']; }
function get_permalink( $post ) { return 'https://example.test/?p=' . $post->ID; }

// with_post() only has to leave these where it found them; what they do to the
// loop globals is core's business and not this widget's.
function setup_postdata( $post ) { $GLOBALS['SETUP'][] = $post instanceof WP_Post ? $post->ID : 0; return true; }
function wp_reset_postdata() { $GLOBALS['SETUP'][] = 'reset'; }

// wp_trim_excerpt() reaches into blocks.php and shortcodes.php, neither of
// which loads standalone. None of the three is the code under test.
function strip_shortcodes( $content ) { return $content; }
function excerpt_remove_blocks( $content ) { return preg_replace( '/<!--\s*\/?wp:.*?-->/s', '', $content ); }
function excerpt_remove_footnotes( $content ) { return $content; }

function get_post( $post = null ) {
	if ( $post instanceof WP_Post ) {
		return $post;
	}
	if ( null === $post || 0 === $post ) {
		return $GLOBALS['post'];
	}
	return $GLOBALS['POSTS'][ (int) $post ] ?? null;
}

eval( 'namespace Elementor; class Plugin { public static $instance; }' );
\Elementor\Plugin::$instance = (object) [
	'editor' => new class() {
		public $edit = false;
		public function is_edit_mode() { return $this->edit; }
	},
];

// Exactly what wp-includes/default-filters.php registers for the excerpt; the
// static contracts below check these two lines against that file.
add_filter( 'get_the_excerpt', 'wp_trim_excerpt', 10, 2 );
add_filter( 'the_excerpt', 'wpautop' );

$plugin   = dirname( __DIR__, 2 );
$pro      = dirname( $plugin ) . '/raw-addons-pro'; // widget, template and SCSS moved to pro
$template = $pro . '/templates/elementor/post-excerpt/default.php';

require $plugin . '/app/Helper/HookScope.php';
require $plugin . '/app/Helper/LinkFns.php';
require $plugin . '/app/Helper/PostFns.php';
require $plugin . '/app/Helper/PostExcerptFns.php';

use RawAddons\Helper\PostExcerptFns;
use RawAddons\Helper\PostFns;

// -----------------------------------------------------------------------------

$pass = 0;
$fail = 0;
function t( $label, $ok ) {
	global $pass, $fail;
	printf( "  %-66s %s\n", $label, $ok ? 'ok' : 'FAIL' );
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

/**
 * The shipped template, rendered with the widget's defaults under $settings.
 */
function render( array $settings = [] ): string {
	$defaults = [
		'post_source'    => 'current',
		'post_id'        => '',
		'excerpt_length' => '',
		'excerpt_more'   => '…',
		'more_link_to'   => 'none',
		'more_link_url'  => [ 'url' => '' ],
		'more_text'      => 'Read More',
		'more_position'  => 'block',
	];

	extract( array_merge( $defaults, $settings ) ); // phpcs:ignore
	ob_start();
	include $GLOBALS['template'];

	return (string) ob_get_clean();
}

/** The same, for a chosen post — the commonest shape below. */
function render_post( int $id, array $settings = [] ): string {
	return render( array_merge( [ 'post_source' => 'manual', 'post_id' => (string) $id ], $settings ) );
}

function has( string $haystack, string $needle ): bool {
	return false !== strpos( $haystack, $needle );
}

/** The excerpt text with the markup and the Read More link taken back off. */
function text_of( string $html ): string {
	$html = preg_replace( '#<a class="rpex-more".*?</a>#s', '', $html );
	return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $html ) ) );
}

// -----------------------------------------------------------------------------
echo "the excerpt is core's\n";
// -----------------------------------------------------------------------------

reset_request();
$before = hook_hash();

$out = render_post( 11 );
t( 'a manual excerpt is shown whole', has( $out, 'one two three four five six seven eight nine ten eleven twelve' ) );
t( '…wrapped by the_excerpt\'s wpautop, inside .rpex-text', has( $out, '<div class="rpex-text">' ) && has( $out, '<p>one two' ) );

$out = render_post( 10 );
t( 'no manual excerpt: one is built from the content', has( $out, 'w1 w2 w3' ) );
t( '…trimmed at core\'s own 55 words', has( $out, 'w55' ) && ! has( $out, 'w56' ) );
t( '…and ended with core\'s own excerpt_more', has( $out, '[&hellip;]' ) );

t( 'the hook table is unchanged after a render', hook_hash() === $before );

$cb = static function ( $text, $post ) { return 11 === $post->ID ? 'filtered excerpt' : $text; };
add_filter( 'get_the_excerpt', $cb, 11, 2 );
t( 'a get_the_excerpt filter takes effect, with the post', has( render_post( 11 ), 'filtered excerpt' ) );
remove_filter( 'get_the_excerpt', $cb, 11 );

$cb2 = static function ( $text ) { return $text . '<span class="mark">!</span>'; };
add_filter( 'the_excerpt', $cb2 );
t( 'a the_excerpt filter takes effect', has( render_post( 11 ), 'class="mark"' ) );
remove_filter( 'the_excerpt', $cb2 );

t( 'the hook table is unchanged after all of that', hook_hash() === $before );

reset_request();
$out = render_post( 13, [ 'excerpt_length' => 5 ] );
t( 'a protected post: core\'s sentence, not five words of it', has( $out, 'There is no excerpt because this is a protected post' ) );
t( '…and no ending appended to it', ! has( $out, '…' ) );

$out = render_post( 16, [ 'excerpt_length' => 5 ] );
t( 'a protected post with an excerpt of its own: still core\'s sentence', has( $out, 'There is no excerpt because this is a protected post' ) );
t( '…not its own excerpt, and not five words of either', ! has( $out, 'one two' ) && ! has( $out, '…' ) );

// -----------------------------------------------------------------------------
echo "\nlength: the generated excerpt, through core's own filters\n";
// -----------------------------------------------------------------------------

reset_request();
$out = render_post( 10, [ 'excerpt_length' => 5, 'excerpt_more' => '…' ] );
t( 'length 5: exactly five words', 'w1 w2 w3 w4 w5…' === text_of( $out ) );

$out = render_post( 10, [ 'excerpt_length' => 80 ] );
t( 'a length above core\'s 55 widens it', has( $out, 'w60' ) );
t( '…and nothing was trimmed, so no ending', ! has( text_of( $out ), '…' ) );

$out = render_post( 10, [ 'excerpt_length' => 5, 'excerpt_more' => ' [more]' ] );
t( 'the ending is used verbatim, leading space and all', has( $out, 'w5 [more]' ) );

// The generated excerpt is trimmed by WordPress, once. Trimming the result a
// second time would flatten it, and anything a later filter had added to it.
$rich = static function ( $text, $post ) { return 10 === $post->ID ? 'A <em>rich</em> excerpt, from a filter, of rather more than five words.' : $text; };
add_filter( 'get_the_excerpt', $rich, 11, 2 );
t( 'a generated excerpt is never trimmed a second time', has( render_post( 10, [ 'excerpt_length' => 5 ] ), '<em>rich</em>' ) );
remove_filter( 'get_the_excerpt', $rich, 11 );

// At 15, so "ours wins" is about HookScope's priority of 20 and not merely
// about ours having been added last.
$theirs = static function () { return 3; };
add_filter( 'excerpt_length', $theirs, 15 );
t( 'the widget\'s length beats a plugin\'s excerpt_length filter', has( render_post( 10, [ 'excerpt_length' => 5 ] ), 'w5' ) );
t( '…and that plugin\'s filter is back in charge without one', 'w1 w2 w3 [&hellip;]' === text_of( render_post( 10 ) ) );
remove_filter( 'excerpt_length', $theirs, 15 );

t( 'the hook table is unchanged after every length render', hook_hash() === $before );

// -----------------------------------------------------------------------------
echo "\nlength: the manual excerpt, which core never trims\n";
// -----------------------------------------------------------------------------

reset_request();
$out = render_post( 11, [ 'excerpt_length' => 5, 'excerpt_more' => '…' ] );
t( 'length 5 on a hand-written excerpt: five words', 'one two three four five…' === text_of( $out ) );

$out = render_post( 11, [ 'excerpt_length' => 40 ] );
t( 'a length longer than it: untouched, no ending', 'one two three four five six seven eight nine ten eleven twelve' === text_of( $out ) );

$out = render_post( 14, [ 'excerpt_length' => 0 ] );
t( 'no length: a manual excerpt keeps its inline markup', has( $out, '<em>short</em>' ) );
$out = render_post( 14, [ 'excerpt_length' => 2 ] );
t( 'a length flattens it, as wp_trim_words does', ! has( $out, '<em>' ) && has( $out, 'A short' ) );

$lengths = static function () { return 3; };
add_filter( 'excerpt_length', $lengths );
t( 'no excerpt_length filter is left up for a manual excerpt', 'one two three four five…' === text_of( render_post( 11, [ 'excerpt_length' => 5 ] ) ) );
remove_filter( 'excerpt_length', $lengths );

// -----------------------------------------------------------------------------
echo "\nthe hook table and the globals survive a throwing filter\n";
// -----------------------------------------------------------------------------

reset_request();
$before          = hook_hash();
$GLOBALS['post'] = $GLOBALS['POSTS'][12];

$boom = static function () { throw new \RuntimeException( 'boom' ); };
add_filter( 'get_the_excerpt', $boom, 11 );
$threw = false;
try {
	PostExcerptFns::excerpt_html( $GLOBALS['POSTS'][10], 5, '…' );
} catch ( \RuntimeException $e ) {
	$threw = true;
}
remove_filter( 'get_the_excerpt', $boom, 11 );

t( 'a throwing filter is not swallowed', $threw );
t( 'the length filters are taken back down anyway', hook_hash() === $before );
t( 'the global post is put back anyway', $GLOBALS['post'] === $GLOBALS['POSTS'][12] );

reset_request();
$GLOBALS['post']  = $GLOBALS['POSTS'][12];
$GLOBALS['SETUP'] = [];
render_post( 10 );
t( 'the post is made current for the render', in_array( 10, $GLOBALS['SETUP'], true ) );
t( '…and the one that was current is restored, not wp_reset_postdata()', 'reset' !== end( $GLOBALS['SETUP'] ) && 12 === (int) end( $GLOBALS['SETUP'] ) );
t( 'the global post is back where it was', $GLOBALS['post'] === $GLOBALS['POSTS'][12] );

// -----------------------------------------------------------------------------
echo "\nwhich post, and nothing to show\n";
// -----------------------------------------------------------------------------

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][11];
t( 'in the loop: the loop post', has( render(), 'one two three' ) );

reset_request();
$GLOBALS['post'] = $GLOBALS['POSTS'][11];
t( 'archive outside the loop, global set: nothing on the frontend', '' === trim( render() ) );
\Elementor\Plugin::$instance->editor->edit = true;
t( 'editor, no post at all: the "no post" notice', has( render( [ 'post_source' => 'manual' ] ), 'Choose a post' ) );

reset_request();
t( 'a post with no excerpt and no content: nothing on the frontend', '' === trim( render_post( 12 ) ) );
\Elementor\Plugin::$instance->editor->edit = true;
t( '…and the no-excerpt notice in the editor', has( render_post( 12 ), 'This post has no excerpt' ) );

reset_request();
t( 'a draft the visitor cannot read: nothing', '' === trim( render_post( 15 ) ) );
$GLOBALS['R']['can_read'] = true;
t( 'a draft the visitor can read: shown', has( render_post( 15 ), 'Secret.' ) );

// -----------------------------------------------------------------------------
echo "\nthe Read More link\n";
// -----------------------------------------------------------------------------

reset_request();
t( 'no link by default', ! has( render_post( 11 ), 'class="rpex-more"' ) );

$out = render_post( 11, [ 'more_link_to' => 'post' ] );
t( 'link post: the permalink', has( $out, '<a class="rpex-more" href="https://example.test/?p=11"' ) );
t( '…named with the post title for a screen reader', has( $out, '<span class="rpex-sr"> about Manual Post</span>' ) );
t( '…and the visible text is still the link\'s own', has( $out, '>Read More<span' ) );
t( '…with no aria-label to replace it', ! has( $out, 'aria-label' ) );

$GLOBALS['R']['singular'] = true;
$GLOBALS['R']['queried']  = 11;
t( 'on the post\'s own page: aria-current', has( render_post( 11, [ 'more_link_to' => 'post' ] ), 'aria-current="page"' ) );
$GLOBALS['R']['singular'] = false;
$GLOBALS['R']['queried']  = null;

$ext = [ 'url' => 'https://acme.test', 'is_external' => 'on', 'nofollow' => 'on' ];
t( 'custom link: target and one combined rel', has( render_post( 11, [ 'more_link_to' => 'custom', 'more_link_url' => $ext ] ), 'href="https://acme.test" target="_blank" rel="noopener nofollow"' ) );
$out = render_post( 11, [ 'more_link_to' => 'custom', 'more_link_url' => [ 'url' => 'javascript:alert(1)' ] ] );
t( 'javascript: URL renders no link at all', ! has( $out, 'class="rpex-more"' ) && ! has( $out, 'javascript' ) && has( $out, 'one two' ) );
t( 'unknown link mode is none', ! has( render_post( 11, [ 'more_link_to' => 'bogus' ] ), 'class="rpex-more"' ) );

$out = render_post( 11, [ 'more_link_to' => 'post', 'more_text' => '' ] );
t( 'an empty text falls back to Read More', has( $out, '>Read More<span' ) );
$out = render_post( 11, [ 'more_link_to' => 'post', 'more_text' => '<b>Go</b>' ] );
t( 'the text is escaped', has( $out, '&lt;b&gt;Go&lt;/b&gt;' ) && ! has( $out, '<b>Go' ) );

// -----------------------------------------------------------------------------
echo "\nwhere the link sits\n";
// -----------------------------------------------------------------------------

$out = render_post( 11, [ 'more_link_to' => 'post', 'more_position' => 'block' ] );
t( 'block: the wrapper says so', has( $out, 'raw-addons-post-excerpt rpex-more-block' ) );
t( '…and the link is after the text, not inside it', preg_match( '#</div>\s*<a class="rpex-more"#', $out ) === 1 );

$out = render_post( 11, [ 'more_link_to' => 'post', 'more_position' => 'inline' ] );
t( 'inline: the wrapper says so', has( $out, 'raw-addons-post-excerpt rpex-more-inline' ) );
t( '…and the link is inside .rpex-text, after the last paragraph', preg_match( '#</p>\s*<a class="rpex-more".*</a>\s*</div>#s', $out ) === 1 );

t( 'an unknown position is treated as block', has( render_post( 11, [ 'more_link_to' => 'post', 'more_position' => 'bogus' ] ), 'rpex-more-block' ) );
t( 'the link is rendered exactly once in either position', 1 === substr_count( render_post( 11, [ 'more_link_to' => 'post', 'more_position' => 'inline' ] ), 'class="rpex-more"' ) );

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

$widget = php_code( $pro . '/app/Elementor/Widgets/PostExcerpt.php' ) . php_code( $plugin . '/app/Elementor/FieldsTraits/PostSourceTrait.php' );
$tpl    = php_code( $template ) . php_code( $pro . '/templates/elementor/post-excerpt/more-link.php' );
$helper = php_code( $plugin . '/app/Helper/PostExcerptFns.php' );
$scss   = scss_code( $pro . '/src/sass/blocks/_post-excerpt.scss' );

/** Option keys of one control, read from the widget source. */
function control_options( string $src, string $id ): array {
	if ( ! preg_match( "/add_(?:responsive_)?control\(\s*'" . preg_quote( $id, '/' ) . "'.*?'options'\s*=>\s*\[(.*?)\n\t{4}\]/s", $src, $m ) ) {
		return [];
	}
	preg_match_all( "/^\t{5}'([a-z0-9_]+)'\s*=>/m", $m[1], $k );
	return $k[1];
}

$modes = control_options( $widget, 'more_link_to' );
t( 'more_link_to options are non-empty and all PostFns::LINK_MODES', $modes && ! array_diff( $modes, PostFns::LINK_MODES ) );
t( 'post_source options === PostFns::SOURCES', control_options( $widget, 'post_source' ) === PostFns::SOURCES );

$positions = control_options( $widget, 'more_position' );
t( 'more_position offers exactly block and inline', [ 'block', 'inline' ] === $positions );
t( '…and the template branches on the one it names', has( $tpl, "'inline' ===" ) );

preg_match_all( "/add_(?:responsive_)?control\(\s*'([a-z0-9_]+)'/", $widget, $ids );
preg_match_all( '/\$(?!rpex_)([a-z_]+)\s*\?\?/', $tpl, $read );
$missing = array_diff( array_unique( $read[1] ), $ids[1] );
t( 'every setting the template reads is a registered control' . ( $missing ? ' [' . implode( ',', $missing ) . ']' : '' ), ! $missing && $read[1] );

preg_match_all( '/--rpex-[a-z-]+/', $widget, $emitted );
preg_match_all( '/(--rpex-[a-z-]+)\s*:/', $scss, $defaulted );
preg_match_all( '/var\((--rpex-[a-z-]+)\)/', $scss, $consumed );
$emitted   = array_values( array_unique( $emitted[0] ) );
$defaulted = array_values( array_unique( $defaulted[1] ) );
$consumed  = array_values( array_unique( $consumed[1] ) );
sort( $emitted );
sort( $defaulted );
sort( $consumed );
t( 'every property a control emits has an SCSS default' . ( array_diff( $emitted, $defaulted ) ? ' [' . implode( ',', array_diff( $emitted, $defaulted ) ) . ']' : '' ), ! array_diff( $emitted, $defaulted ) );
t( 'every property a control emits is read by the SCSS' . ( array_diff( $emitted, $consumed ) ? ' [' . implode( ',', array_diff( $emitted, $consumed ) ) . ']' : '' ), ! array_diff( $emitted, $consumed ) );
t( 'no SCSS default that nothing emits', $defaulted === $emitted );

foreach ( [ 'a style control targets' => $widget, 'the SCSS styles' => $scss ] as $what => $src ) {
	preg_match_all( '/\.(rpex-[a-z-]+|raw-addons-post-excerpt)/', $src, $classes );
	$orphans = array_filter(
		array_unique( $classes[1] ),
		static function ( $c ) use ( $tpl ) { return false === strpos( $tpl, $c ); }
	);
	t( "every class $what is emitted" . ( $orphans ? ' [' . implode( ',', $orphans ) . ']' : '' ), ! $orphans );
}

t( 'the template never reaches for uniqid() or get_defined_vars()', ! has( $tpl, 'uniqid(' ) && ! has( $tpl, 'get_defined_vars(' ) );
t( 'the helper reads the excerpt through get_the_excerpt(), not post_excerpt', has( $helper, 'get_the_excerpt(' ) && ! has( $helper, '->post_excerpt' ) );
t( 'the helper applies the_excerpt as core does', has( $helper, "apply_filters( 'the_excerpt'" ) );
t( 'the helper takes the manual/generated fork from has_excerpt()', has( $helper, 'has_excerpt(' ) );
t( 'the helper changes the length through a restorable HookScope', has( $helper, 'new HookScope()' ) && has( $helper, '$scope->restore()' ) );
t( 'the helper trims with wp_trim_words(), not by hand', has( $helper, 'wp_trim_words(' ) && ! has( $helper, 'substr(' ) );

// The two registrations this whole test stands on are core's, not ours: if a
// WordPress release moves either, every assertion above is measuring a
// pipeline the site no longer has.
$defaults_php = file_get_contents( $wp . '/wp-includes/default-filters.php' );
t( 'core still hooks wp_trim_excerpt to get_the_excerpt at 10', has( $defaults_php, "add_filter( 'get_the_excerpt', 'wp_trim_excerpt', 10, 2 );" ) );
t( 'core still hooks wpautop to the_excerpt', has( $defaults_php, "add_filter( 'the_excerpt', 'wpautop' );" ) );

// Elementor keeps its builder out of every excerpt, which is why this widget
// needs no render stack of its own. If that ever stops being true, an auto
// excerpt of an Elementor page would render the page — and this widget with it.
$elementor = dirname( $plugin ) . '/elementor/includes/frontend.php';
if ( is_file( $elementor ) ) {
	$src = file_get_contents( $elementor );
	t( 'Elementor still flags get_the_excerpt around the builder', has( $src, "add_filter( 'get_the_excerpt', [ \$this, 'start_excerpt_flag' ], 1 );" ) && has( $src, "add_filter( 'get_the_excerpt', [ \$this, 'end_excerpt_flag' ], 20 );" ) );
	t( '…and still returns the raw content while that flag is up', (bool) preg_match( '/is_preview_mode\(\)\s*\|\|\s*\$this->_is_excerpt\s*\)\s*\{\s*return \$content;/', $src ) );
} else {
	t( 'Elementor not installed: excerpt-flag contract unchecked', true );
}

printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
