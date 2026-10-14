<?php
/**
 * Executes the Post Title widget's PHP against core's real `get_the_title()`.
 *
 * Two claims, neither checkable by reading:
 *
 *   1. "Current post" never guesses. In the loop it is the loop post; on a
 *      singular page it is the queried object even when a stray loop left the
 *      global elsewhere; in the editor's ajax render it is the global Elementor
 *      switched to; and on an archive outside the loop — where WordPress has
 *      already pointed `$post` at the first post of the list — it is nothing.
 *   2. The title is core's, filters and Protected:/Private: prefixes included,
 *      made safe with kses rather than flattened with esc_html(), and never an
 *      anchor inside an anchor.
 *
 * `post-template.php` loads standalone on top of `plugin.php`, `functions.php`,
 * `formatting.php` and `kses.php`; only the query conditionals, `get_post()`
 * and the permalink are stubbed. The shipped template is rendered, and static
 * contracts close it out with comments stripped.
 *
 *     php features/new-widgets/test-post-title.php <wp-root>
 *
 * `dev.sh checks` runs it.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/post-template.php' ) ) {
	fwrite( STDERR, "usage: php test-post-title.php <wp-root>\n" );
	exit( 1 );
}

define( 'ABSPATH', $wp . '/' );
define( 'WPINC', 'wp-includes' );

require $wp . '/wp-includes/plugin.php';
require $wp . '/wp-includes/functions.php';
require $wp . '/wp-includes/compat.php';
require $wp . '/wp-includes/utf8.php';
require $wp . '/wp-includes/formatting.php';
require $wp . '/wp-includes/kses.php';
require $wp . '/wp-includes/post-template.php';

// kses parses attributes with the HTML API on current WordPress, and does not
// load it itself. Same files, same order as wp-settings.php; skipped on a
// WordPress that predates them.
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
if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( $text, $domain = null ) { return esc_html( $text ); }
}

add_filter( 'pre_option_blog_charset', static function () { return 'UTF-8'; } );

// -----------------------------------------------------------------------------
// The request, as far as the code under test can see it.
// -----------------------------------------------------------------------------

final class WP_Post {
	public $ID            = 0;
	public $post_title    = '';
	public $post_status   = 'publish';
	public $post_password = '';

	public function __construct( array $fields ) {
		foreach ( $fields as $k => $v ) {
			$this->$k = $v;
		}
	}
}

function reset_request() {
	$GLOBALS['POSTS'] = [
		10 => new WP_Post( [ 'ID' => 10, 'post_title' => 'Hello World' ] ),
		11 => new WP_Post( [ 'ID' => 11, 'post_title' => 'The Queried Page' ] ),
		12 => new WP_Post( [ 'ID' => 12, 'post_title' => 'Chosen Post' ] ),
		13 => new WP_Post( [ 'ID' => 13, 'post_title' => 'Secret Draft', 'post_status' => 'draft' ] ),
		14 => new WP_Post( [ 'ID' => 14, 'post_title' => 'Members', 'post_password' => 'x' ] ),
		15 => new WP_Post( [ 'ID' => 15, 'post_title' => '<br>' ] ),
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

// Core's own body, from load.php — which does not load standalone.
function absint( $maybeint ) { return abs( (int) $maybeint ); }
function is_admin() { return false; }
function in_the_loop() { return $GLOBALS['R']['in_loop']; }
function is_singular( $types = '' ) { return $GLOBALS['R']['singular']; }
function get_queried_object() { return $GLOBALS['R']['queried'] ? $GLOBALS['POSTS'][ $GLOBALS['R']['queried'] ] : null; }
function get_queried_object_id() { return (int) $GLOBALS['R']['queried']; }
function current_user_can( $cap, ...$args ) { return $GLOBALS['R']['can_read']; }
function get_permalink( $post ) { return 'https://example.test/?p=' . $post->ID; }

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

$plugin   = dirname( __DIR__, 2 );
$pro      = dirname( $plugin ) . '/raw-addons-pro'; // widget, template and SCSS moved to pro
$template = $pro . '/templates/elementor/post-title/default.php';

require $plugin . '/app/Helper/LinkFns.php';
require $plugin . '/app/Helper/PostFns.php';
require $plugin . '/app/Helper/PostTitleFns.php';

use RawAddons\Helper\PostFns;
use RawAddons\Helper\PostTitleFns;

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
		'post_source' => 'current',
		'post_id'     => '',
		'title_tag'   => 'h1',
		'link_to'     => 'none',
		'link_url'    => [ 'url' => '' ],
	];

	extract( array_merge( $defaults, $settings ) ); // phpcs:ignore
	ob_start();
	include $GLOBALS['template'];

	return (string) ob_get_clean();
}

function has( string $haystack, string $needle ): bool {
	return false !== strpos( $haystack, $needle );
}

// -----------------------------------------------------------------------------
echo "which post: current never guesses\n";
// -----------------------------------------------------------------------------

reset_request();
$before = hook_hash();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
$out = render();
t( 'in the loop: the loop post', has( $out, '<h1 class="rpti-title">Hello World</h1>' ) );
t( 'the hook table is unchanged after a render', hook_hash() === $before );

reset_request();
$GLOBALS['R']['singular'] = true;
$GLOBALS['R']['queried']  = 11;
$GLOBALS['post']          = $GLOBALS['POSTS'][10];
t( 'singular, stray global: the queried object, not the global', has( render(), 'The Queried Page' ) && ! has( render(), 'Hello World' ) );

reset_request();
$GLOBALS['post'] = $GLOBALS['POSTS'][10];
t( 'archive outside the loop, global set: nothing on the frontend', '' === trim( render() ) );
\Elementor\Plugin::$instance->editor->edit = true;
$out = render();
t( 'editor ajax render: the global Elementor switched to', has( $out, 'Hello World' ) );
$GLOBALS['post'] = null;
t( 'editor, no post at all: the "no post" notice', has( render(), 'No post to show here' ) );

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
t( 'unknown source is treated as current', has( render( [ 'post_source' => 'bogus' ] ), 'Hello World' ) );

// -----------------------------------------------------------------------------
echo "\nwhich post: a chosen one\n";
// -----------------------------------------------------------------------------

reset_request();
t( 'manual, id as a string', has( render( [ 'post_source' => 'manual', 'post_id' => '12' ] ), 'Chosen Post' ) );
t( 'manual, id as a one-item array', has( render( [ 'post_source' => 'manual', 'post_id' => [ '12' ] ] ), 'Chosen Post' ) );
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
t( 'manual ignores the loop post', ! has( render( [ 'post_source' => 'manual', 'post_id' => '12' ] ), 'Hello World' ) );

reset_request();
t( 'a draft, visitor cannot read it: nothing', '' === trim( render( [ 'post_source' => 'manual', 'post_id' => '13' ] ) ) );
$GLOBALS['R']['can_read'] = true;
t( 'a draft, visitor can read it: shown', has( render( [ 'post_source' => 'manual', 'post_id' => '13' ] ), 'Secret Draft' ) );

reset_request();
t( 'an id that does not exist: nothing', '' === trim( render( [ 'post_source' => 'manual', 'post_id' => '999' ] ) ) );
t( 'nothing chosen: nothing', '' === trim( render( [ 'post_source' => 'manual' ] ) ) );
\Elementor\Plugin::$instance->editor->edit = true;
t( 'nothing chosen, editor: the choose-a-post notice', has( render( [ 'post_source' => 'manual' ] ), 'Choose a post' ) );

// -----------------------------------------------------------------------------
echo "\nthe title is core's\n";
// -----------------------------------------------------------------------------

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];

$cb = static function ( $title, $id ) { return 10 === $id ? $title . ' (EN)' : $title; };
add_filter( 'the_title', $cb, 10, 2 );
t( 'a the_title filter takes effect, with the post id', has( render(), 'Hello World (EN)' ) );
remove_filter( 'the_title', $cb, 10 );

$GLOBALS['post'] = $GLOBALS['POSTS'][14];
t( 'protected post: core\'s "Protected:" prefix', has( render(), 'Protected: Members' ) );

$GLOBALS['POSTS'][10]->post_title = 'A <em>big</em> day<script>alert(1)</script>';
$GLOBALS['post']                  = $GLOBALS['POSTS'][10];
$out = render();
t( 'inline markup in a title is kept', has( $out, 'A <em>big</em> day' ) );
t( 'a script in a title is not', ! has( $out, '<script' ) );

$GLOBALS['POSTS'][10]->post_title = 'See <a href="https://x.test">this</a>';
t( 'unlinked: the title\'s own link is kept', has( render(), '<a href="https://x.test">this</a>' ) );
$out = render( [ 'link_to' => 'post' ] );
t( 'linked: the title\'s own link is dropped, its text kept', 1 === substr_count( $out, '<a ' ) && has( $out, 'See this</a>' ) );

$GLOBALS['post'] = $GLOBALS['POSTS'][15];
t( 'a title that is only markup: nothing on the frontend', '' === trim( render() ) );
\Elementor\Plugin::$instance->editor->edit = true;
t( '…and the no-title notice in the editor', has( render(), 'This post has no title' ) );

// -----------------------------------------------------------------------------
echo "\nlinks and tags\n";
// -----------------------------------------------------------------------------

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];

t( 'link none: no anchor', ! has( render(), '<a ' ) );
$out = render( [ 'link_to' => 'post' ] );
t( 'link post: the permalink, no aria-current off its own page', has( $out, '<a class="rpti-link" href="https://example.test/?p=10">Hello World</a>' ) );
$GLOBALS['R']['singular'] = true;
$GLOBALS['R']['queried']  = 10;
t( 'link post on its own page: aria-current', has( render( [ 'link_to' => 'post' ] ), 'href="https://example.test/?p=10" aria-current="page">' ) );
$GLOBALS['R']['singular'] = false;
$GLOBALS['R']['queried']  = null;

$ext = [ 'url' => 'https://acme.test', 'is_external' => 'on', 'nofollow' => 'on' ];
t( 'custom link: target and one combined rel', has( render( [ 'link_to' => 'custom', 'link_url' => $ext ] ), 'href="https://acme.test" target="_blank" rel="noopener nofollow">' ) );
$out = render( [ 'link_to' => 'custom', 'link_url' => [ 'url' => 'javascript:alert(1)' ] ] );
t( 'javascript: URL renders unlinked', ! has( $out, '<a ' ) && ! has( $out, 'javascript' ) && has( $out, 'Hello World' ) );
t( 'unknown link mode is none', ! has( render( [ 'link_to' => 'bogus' ] ), '<a ' ) );

t( 'tag outside the whitelist falls back to h1', has( render( [ 'title_tag' => 'script' ] ), '<h1 class="rpti-title">' ) );
$out = render( [ 'title_tag' => 'H3' ] );
t( 'tag H3 opens and closes as h3', has( $out, '<h3 class="rpti-title">Hello World</h3>' ) );
t( 'no whitespace inside a linked heading', has( render( [ 'link_to' => 'post' ] ), '<h1 class="rpti-title"><a ' ) && has( render( [ 'link_to' => 'post' ] ), '</a></h1>' ) );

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

$widget = php_code( $pro . '/app/Elementor/Widgets/PostTitle.php' ) . php_code( $plugin . '/app/Elementor/FieldsTraits/PostSourceTrait.php' );
$tpl    = php_code( $template );
$helper = php_code( $plugin . '/app/Helper/PostTitleFns.php' );
$scss   = scss_code( $pro . '/src/sass/blocks/_post-title.scss' );

/** Option keys of one control, read from the widget source. */
function control_options( string $src, string $id ): array {
	if ( ! preg_match( "/add_(?:responsive_)?control\(\s*'" . preg_quote( $id, '/' ) . "'.*?'options'\s*=>\s*\[(.*?)\n\t{4}\]/s", $src, $m ) ) {
		return [];
	}
	preg_match_all( "/^\t{5}'([a-z0-9]+)'\s*=>/m", $m[1], $k );
	return $k[1];
}

preg_match( '/\$rpti_tags\s*=\s*\[([^\]]*)\]/', $tpl, $m );
preg_match_all( "/'([a-z0-9]+)'/", $m[1] ?? '', $tags );
t( 'title_tag options === the template whitelist', control_options( $widget, 'title_tag' ) === $tags[1] && $tags[1] );
t( 'link_to options === PostFns::LINK_MODES', control_options( $widget, 'link_to' ) === PostFns::LINK_MODES );
t( 'post_source options === PostFns::SOURCES', control_options( $widget, 'post_source' ) === PostFns::SOURCES );

preg_match_all( "/add_(?:responsive_)?control\(\s*'([a-z0-9_]+)'/", $widget, $ids );
preg_match_all( '/\$(?!rpti_)([a-z_]+)\s*\?\?/', $tpl, $read );
$missing = array_diff( array_unique( $read[1] ), $ids[1] );
t( 'every setting the template reads is a registered control' . ( $missing ? ' [' . implode( ',', $missing ) . ']' : '' ), ! $missing && $read[1] );

preg_match_all( '/--rpti-[a-z-]+/', $widget, $emitted );
preg_match_all( '/(--rpti-[a-z-]+)\s*:/', $scss, $defaulted );
preg_match_all( '/var\((--rpti-[a-z-]+)\)/', $scss, $consumed );
$emitted   = array_values( array_unique( $emitted[0] ) );
$defaulted = array_values( array_unique( $defaulted[1] ) );
$consumed  = array_values( array_unique( $consumed[1] ) );
sort( $emitted );
sort( $defaulted );
sort( $consumed );
t( 'every property a control emits has an SCSS default' . ( array_diff( $emitted, $defaulted ) ? ' [' . implode( ',', array_diff( $emitted, $defaulted ) ) . ']' : '' ), ! array_diff( $emitted, $defaulted ) );
t( 'every property a control emits is read by the SCSS' . ( array_diff( $emitted, $consumed ) ? ' [' . implode( ',', array_diff( $emitted, $consumed ) ) . ']' : '' ), ! array_diff( $emitted, $consumed ) );
t( 'no SCSS default that nothing emits', $defaulted === $emitted );

$markup = $tpl . $helper;
foreach ( [ 'a style control targets' => $widget, 'the SCSS styles' => $scss ] as $what => $src ) {
	preg_match_all( '/\.(rpti-[a-z-]+|raw-addons-post-title[a-z-]*)/', $src, $classes );
	$orphans = array_filter(
		array_unique( $classes[1] ),
		static function ( $c ) use ( $markup ) { return false === strpos( $markup, $c ); }
	);
	t( "every class $what is emitted" . ( $orphans ? ' [' . implode( ',', $orphans ) . ']' : '' ), ! $orphans );
}

t( 'the template never reaches for uniqid() or get_defined_vars()', ! has( $tpl, 'uniqid(' ) && ! has( $tpl, 'get_defined_vars(' ) );
t( 'the helper takes the title from get_the_title(), not post_title', has( $helper, 'get_the_title(' ) && ! has( $helper, '->post_title' ) );

printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
