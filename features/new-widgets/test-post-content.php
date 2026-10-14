<?php
/**
 * Executes the Post Content widget's PHP.
 *
 * Three claims, none checkable by reading:
 *
 *   1. A post not built with Elementor goes through `the_content()`'s own
 *      recipe — core's real `get_the_content()`, the `the_content` filter,
 *      `]]>` escaped — with the post made current for the filters, and the
 *      globals put back afterwards, even when a filter throws.
 *   2. An Elementor-built post goes to Elementor's renderer with CSS and with
 *      edit mode off for the duration, and a protected post of either kind
 *      asks for its password.
 *   3. A post never renders inside itself: not directly, not A → B → A (which
 *      Elementor's own guard misses), and the guard is cleared on the way out
 *      so a later render of the same post still works.
 *
 * `post-template.php` loads standalone; the query functions, the permalink and
 * Elementor are stubbed. The shipped template is rendered, and static contracts
 * close it out with comments stripped.
 *
 *     php features/new-widgets/test-post-content.php <wp-root>
 *
 * `dev.sh checks` runs it.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/post-template.php' ) ) {
	fwrite( STDERR, "usage: php test-post-content.php <wp-root>\n" );
	exit( 1 );
}

define( 'ABSPATH', $wp . '/' );
define( 'WPINC', 'wp-includes' );
define( 'COOKIEHASH', 'test' );

require $wp . '/wp-includes/plugin.php';
require $wp . '/wp-includes/functions.php';
require $wp . '/wp-includes/compat.php';
require $wp . '/wp-includes/utf8.php';
require $wp . '/wp-includes/formatting.php';
require $wp . '/wp-includes/kses.php';
require $wp . '/wp-includes/post-template.php';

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
if ( ! function_exists( 'esc_attr_x' ) ) {
	function esc_attr_x( $text, $context, $domain = null ) { return esc_attr( $text ); }
}
if ( ! function_exists( '_x' ) ) {
	function _x( $text, $context, $domain = null ) { return $text; }
}

add_filter( 'pre_option_blog_charset', static function () { return 'UTF-8'; } );
add_filter( 'pre_option_permalink_structure', static function () { return ''; } );

// -----------------------------------------------------------------------------
// The request, as far as the code under test can see it.
// -----------------------------------------------------------------------------

final class WP_Post {
	public $ID            = 0;
	public $post_title    = '';
	public $post_content  = '';
	public $post_status   = 'publish';
	public $post_password = '';

	public function __construct( array $fields ) {
		foreach ( $fields as $k => $v ) {
			$this->$k = $v;
		}
	}
}

class DocStub {
	public $id;
	public $built;
	public function __construct( $id, $built ) { $this->id = $id; $this->built = $built; }
	public function get_main_id() { return $this->id; }
	public function is_built_with_elementor() { return $this->built; }
}

function reset_request() {
	$GLOBALS['POSTS'] = [
		10 => new WP_Post( [ 'ID' => 10, 'post_content' => 'The loop post.' ] ),
		20 => new WP_Post( [ 'ID' => 20, 'post_content' => 'Classic <b>content</b> with ]]> in it.' ] ),
		21 => new WP_Post( [ 'ID' => 21, 'post_content' => 'Page one.<!--nextpage-->Page two.' ] ),
		22 => new WP_Post( [ 'ID' => 22, 'post_content' => 'Elementor fallback HTML' ] ),
		23 => new WP_Post( [ 'ID' => 23, 'post_content' => 'Draft body', 'post_status' => 'draft' ] ),
		24 => new WP_Post( [ 'ID' => 24, 'post_content' => 'Members only', 'post_password' => 'x' ] ),
		25 => new WP_Post( [ 'ID' => 25, 'post_content' => '' ] ),
		26 => new WP_Post( [ 'ID' => 26, 'post_content' => 'Elementor members', 'post_password' => 'x' ] ),
		30 => new WP_Post( [ 'ID' => 30, 'post_content' => 'The host page' ] ),
	];
	$GLOBALS['R'] = [
		'in_loop'  => false,
		'singular' => false,
		'queried'  => null,
		'can_read' => false,
	];
	$GLOBALS['post']       = null;
	$GLOBALS['postdata']   = [];
	$GLOBALS['multipage']  = 0;
	$GLOBALS['page']       = 1;
	$GLOBALS['more']       = 1;
	$GLOBALS['pages']      = [];
	$GLOBALS['numpages']   = 1;

	$el = \Elementor\Plugin::$instance;
	$el->editor->edit           = false;
	$el->editor->log            = [];
	$el->documents->current     = 0;
	$el->documents->elementor   = [ 22, 26, 30 ];
	$el->frontend->calls        = [];
	$el->frontend->on_render    = null;
}

function absint( $maybeint ) { return abs( (int) $maybeint ); }
function is_admin() { return false; }
function is_preview() { return false; }
function in_the_loop() { return $GLOBALS['R']['in_loop']; }
function is_singular( $types = '' ) { return $GLOBALS['R']['singular']; }
function get_queried_object() { return $GLOBALS['R']['queried'] ? $GLOBALS['POSTS'][ $GLOBALS['R']['queried'] ] : null; }
function get_queried_object_id() { return (int) $GLOBALS['R']['queried']; }
function current_user_can( $cap, ...$args ) { return $GLOBALS['R']['can_read']; }
function get_permalink( $post = 0 ) { return 'https://example.test/?p=' . get_post( $post )->ID; }
function has_block( $name, $post = null ) { return false; }

// Password form dependencies that live outside the loaded files — all it needs
// to render, nothing more. (wp_get_raw_referer() is in functions.php already.)
function site_url( $path = '', $scheme = null ) { return 'https://example.test/' . ltrim( $path, '/' ); }
function wp_is_block_theme() { return false; }
function wp_theme_get_element_class_name( $element ) { return ''; }
function wp_enqueue_style( ...$args ) {}
function wp_style_is( ...$args ) { return false; }
function wp_rand( $min = 0, $max = 0 ) { return 1234; }

function get_post( $post = null ) {
	if ( $post instanceof WP_Post ) {
		return $post;
	}
	if ( null === $post || 0 === $post ) {
		return $GLOBALS['post'];
	}
	return $GLOBALS['POSTS'][ (int) $post ] ?? null;
}

// WP_Query::setup_postdata(), reduced to the globals get_the_content() and
// wp_link_pages() read. Recorded, so the restore can be asserted.
function generate_postdata( $post ) {
	$pages = explode( '<!--nextpage-->', $post->post_content );
	return [
		'id'        => $post->ID,
		'page'      => 1,
		'pages'     => $pages,
		'multipage' => count( $pages ) > 1 ? 1 : 0,
		'more'      => 1,
		'numpages'  => count( $pages ),
		'preview'   => false,
	];
}
function setup_postdata( $post ) {
	$GLOBALS['postdata'][] = $post->ID;
	foreach ( generate_postdata( $post ) as $k => $v ) {
		$GLOBALS[ $k ] = $v;
	}
	do_action( 'the_post', $post );
	return true;
}
function wp_reset_postdata() {
	$GLOBALS['postdata'][] = 'reset';
}

eval( 'namespace Elementor; class Plugin { public static $instance; }' );
\Elementor\Plugin::$instance = (object) [
	'editor'    => new class() {
		public $edit = false;
		public $log  = [];
		public function is_edit_mode() { return $this->edit; }
		public function set_edit_mode( $v ) { $this->edit = $v; $this->log[] = $v; }
	},
	'documents' => new class() {
		public $current   = 0;
		public $elementor = [];
		public function get( $id ) { return new DocStub( $id, in_array( $id, $this->elementor, true ) ); }
		public function get_current() { return $this->current ? new DocStub( $this->current, true ) : null; }
	},
	'frontend'  => new class() {
		public $calls     = [];
		public $on_render = null;
		public function get_builder_content( $id, $with_css = false ) {
			$this->calls[] = [ $id, $with_css, \Elementor\Plugin::$instance->editor->edit ];

			// Elementor switches the current document for the render
			// (documents->switch_to_document), so a widget nested inside B sees
			// B as its host, not the outer page. Without modelling that, the
			// A -> B -> A case is caught by the wrong check and a missing
			// host seed goes unnoticed.
			$docs          = \Elementor\Plugin::$instance->documents;
			$outer         = $docs->current;
			$docs->current = $id;
			try {
				$inner = $this->on_render ? ( $this->on_render )( $id ) : '';
			} finally {
				$docs->current = $outer;
			}

			return '<div class="elementor elementor-' . $id . '">builder ' . $id . $inner . '</div>';
		}
	},
];

$plugin   = dirname( __DIR__, 2 );
$pro      = dirname( $plugin ) . '/raw-addons-pro'; // widget, template and SCSS moved to pro
$template = $pro . '/templates/elementor/post-content/default.php';

require $plugin . '/app/Helper/PostFns.php';
require $plugin . '/app/Helper/PostContentFns.php';

use RawAddons\Helper\PostFns;

// -----------------------------------------------------------------------------

$pass = 0;
$fail = 0;
function t( $label, $ok ) {
	global $pass, $fail;
	printf( "  %-66s %s\n", $label, $ok ? 'ok' : 'FAIL' );
	$ok ? $pass++ : $fail++;
}

/**
 * The shipped template, rendered with the widget's defaults under $settings.
 */
function render( array $settings = [] ): string {
	$defaults = [
		'post_source'     => 'current',
		'post_id'         => '',
		'show_page_links' => 'yes',
	];

	extract( array_merge( $defaults, $settings ) ); // phpcs:ignore
	ob_start();
	include $GLOBALS['template'];

	return (string) ob_get_clean();
}

function has( string $haystack, string $needle ): bool {
	return false !== strpos( $haystack, $needle );
}

function manual( $id, array $extra = [] ): array {
	return array_merge( [ 'post_source' => 'manual', 'post_id' => (string) $id ], $extra );
}

// A the_content filter that records which post it believed was current.
$GLOBALS['seen'] = [];
add_filter(
	'the_content',
	static function ( $content ) {
		$GLOBALS['seen'][] = get_the_ID();
		return '[filtered]' . $content;
	}
);

// -----------------------------------------------------------------------------
echo "a post not built with Elementor: the_content()'s recipe\n";
// -----------------------------------------------------------------------------

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
$out = render();
t( 'current, in the loop: the loop post\'s content', has( $out, 'The loop post.' ) );
t( 'wrapped, with entry-content for themes and block styles', has( $out, '<div class="raw-addons-post-content entry-content">' ) );
t( 'through the the_content filter', has( $out, '[filtered]The loop post.' ) );

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
$GLOBALS['seen']         = [];
$out = render( manual( 20 ) );
t( 'manual: the chosen post\'s content', has( $out, 'Classic <b>content</b>' ) );
t( ']]> is escaped, as the_content() does', has( $out, ']]&gt;' ) && ! has( $out, ']]>' ) );
t( 'the filter saw the chosen post as current', [ 20 ] === $GLOBALS['seen'] );
t( 'the global is back on the loop post afterwards', $GLOBALS['post'] === $GLOBALS['POSTS'][10] );
t( '…and its postdata set up again, not reset from the main query', [ 20, 10 ] === $GLOBALS['postdata'] );

reset_request();
render( manual( 20 ) );
t( 'no previous post: postdata reset from the main query', [ 20, 'reset' ] === $GLOBALS['postdata'] && null === $GLOBALS['post'] );

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
$boom = static function () { throw new RuntimeException( 'somebody else\'s filter' ); };
add_filter( 'the_content', $boom, 5 );
$threw = false;
try {
	render( manual( 20 ) );
} catch ( RuntimeException $e ) {
	$threw = true;
	ob_end_clean();
}
remove_filter( 'the_content', $boom, 5 );
t( 'a throwing filter propagates, and the global is still restored', $threw && $GLOBALS['post'] === $GLOBALS['POSTS'][10] );
t( '…and the post is not left refused by the recursion guard', has( render( manual( 20 ) ), 'Classic' ) );

reset_request();
$out = render( manual( 21 ) );
t( 'a paged post: the first page only', has( $out, 'Page one.' ) && ! has( $out, 'Page two.' ) );
t( '…with page links', has( $out, 'post-page-numbers' ) );
t( 'page links off: none', ! has( render( manual( 21, [ 'show_page_links' => '' ] ) ), 'post-page-numbers' ) );
t( 'a single-page post: no page links', ! has( render( manual( 20 ) ), 'post-page-numbers' ) );

reset_request();
remove_all_filters( 'the_content' );
t( 'no content: nothing on the frontend', '' === trim( render( manual( 25 ) ) ) );
\Elementor\Plugin::$instance->editor->edit = true;
t( '…and the no-content notice in the editor', has( render( manual( 25 ) ), 'This post has no content' ) );
add_filter(
	'the_content',
	static function ( $content ) {
		$GLOBALS['seen'][] = get_the_ID();
		return '[filtered]' . $content;
	}
);

reset_request();
$out = render( manual( 24 ) );
t( 'protected: the password form, not the content', has( $out, 'post-password-form' ) && ! has( $out, 'Members only' ) );

// -----------------------------------------------------------------------------
echo "\nan Elementor-built post: Elementor's renderer\n";
// -----------------------------------------------------------------------------

reset_request();
$GLOBALS['seen'] = [];
$out   = render( manual( 22 ) );
$calls = \Elementor\Plugin::$instance->frontend->calls;
t( 'rendered by Elementor, not from the fallback HTML', has( $out, 'builder 22' ) && ! has( $out, 'fallback' ) );
t( 'asked for once, with CSS', [ [ 22, true, false ] ] === $calls );
t( 'the_content filter not run for it', [] === $GLOBALS['seen'] );

reset_request();
\Elementor\Plugin::$instance->editor->edit = true;
render( manual( 22 ) );
$calls = \Elementor\Plugin::$instance->frontend->calls;
t( 'in the editor: edit mode is off during the render', false === $calls[0][2] );
t( '…and back on afterwards', true === \Elementor\Plugin::$instance->editor->edit );

reset_request();
\Elementor\Plugin::$instance->editor->edit = true;
\Elementor\Plugin::$instance->frontend->on_render = static function () { throw new RuntimeException( 'widget fatal' ); };
try {
	render( manual( 22 ) );
} catch ( RuntimeException $e ) {
	ob_end_clean();
}
t( 'a throwing render still restores edit mode', true === \Elementor\Plugin::$instance->editor->edit );
\Elementor\Plugin::$instance->frontend->on_render = null;
t( '…and does not leave the post refused', has( render( manual( 22 ) ), 'builder 22' ) );

reset_request();
$out = render( manual( 26 ) );
t( 'protected Elementor post: the password form, Elementor not asked', has( $out, 'post-password-form' ) && [] === \Elementor\Plugin::$instance->frontend->calls );

// -----------------------------------------------------------------------------
echo "\nnever inside itself\n";
// -----------------------------------------------------------------------------

reset_request();
\Elementor\Plugin::$instance->documents->current = 30;
$GLOBALS['R']['singular'] = true;
$GLOBALS['R']['queried']  = 30;
t( 'current = the host document: nothing on the frontend', '' === trim( render() ) );
t( '…and Elementor never asked to render it', [] === \Elementor\Plugin::$instance->frontend->calls );
\Elementor\Plugin::$instance->editor->edit = true;
$out = render();
t( 'in the editor: placeholder text, marked as such', has( $out, 'is-placeholder' ) && has( $out, 'This is placeholder text' ) );
t( '…with a notice saying why', has( $out, 'inside the post it would show' ) );
t( 'manual pointing at the host: the same', has( render( manual( 30 ) ), 'is-placeholder' ) );

// B embeds B, rendered from host 30: Elementor's guard compares against the
// global (still 30) and would recurse forever.
reset_request();
\Elementor\Plugin::$instance->documents->current = 30;
\Elementor\Plugin::$instance->frontend->on_render = static function ( $id ) {
	return 22 === $id ? render( manual( 22 ) ) : '';
};
$out = render( manual( 22 ) );
t( 'B inside B: rendered once, then stopped', 1 === count( \Elementor\Plugin::$instance->frontend->calls ) && 1 === substr_count( $out, 'builder 22' ) );

// A -> B -> A.
reset_request();
\Elementor\Plugin::$instance->documents->current = 30;
\Elementor\Plugin::$instance->frontend->on_render = static function ( $id ) {
	return 22 === $id ? render( manual( 30 ) ) : '';
};
render( manual( 22 ) );
t( 'A → B → A: the host is never rendered inside itself', [ 22 ] === array_column( \Elementor\Plugin::$instance->frontend->calls, 0 ) );

reset_request();
$depth = 0;
$self  = static function ( $content ) use ( &$depth ) {
	if ( ++$depth > 5 ) {
		return $content . '[RUNAWAY]';
	}
	return $content . render( manual( 20 ) );
};
add_filter( 'the_content', $self, 20 );
$out = render( manual( 20 ) );
remove_filter( 'the_content', $self, 20 );
t( 'a classic post re-rendering itself through a filter: stopped at once', ! has( $out, '[RUNAWAY]' ) && 1 === substr_count( $out, 'Classic' ) );

reset_request();
render( manual( 22 ) );
render( manual( 22 ) );
t( 'the same post twice in a row: rendered twice (the stack empties)', 2 === count( \Elementor\Plugin::$instance->frontend->calls ) );

reset_request();
t( 'a draft the visitor cannot read: nothing', '' === trim( render( manual( 23 ) ) ) );
$GLOBALS['post'] = $GLOBALS['POSTS'][10];
t( 'archive outside the loop, global set: nothing', '' === trim( render() ) );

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

$widget = php_code( $pro . '/app/Elementor/Widgets/PostContent.php' ) . php_code( $plugin . '/app/Elementor/FieldsTraits/PostSourceTrait.php' );
$tpl    = php_code( $template );
$helper = php_code( $plugin . '/app/Helper/PostContentFns.php' );
$scss   = scss_code( $pro . '/src/sass/blocks/_post-content.scss' );

preg_match( "/add_control\(\s*'post_source'.*?'options'\s*=>\s*\[(.*?)\n\t{4}\]/s", $widget, $m );
preg_match_all( "/^\t{5}'([a-z0-9]+)'\s*=>/m", $m[1] ?? '', $k );
t( 'post_source options === PostFns::SOURCES', $k[1] === PostFns::SOURCES );

preg_match_all( "/add_(?:responsive_)?control\(\s*'([a-z0-9_]+)'/", $widget, $ids );
preg_match_all( '/\$(?!rpco_|wrapper_classes)([a-z_]+)\s*\?\?/', $tpl, $read );
$missing = array_diff( array_unique( $read[1] ), $ids[1] );
t( 'every setting the template reads is a registered control' . ( $missing ? ' [' . implode( ',', $missing ) . ']' : '' ), ! $missing && $read[1] );

preg_match_all( '/--rpco-[a-z-]+/', $widget, $emitted );
preg_match_all( '/(--rpco-[a-z-]+)\s*:/', $scss, $defaulted );
preg_match_all( '/var\((--rpco-[a-z-]+)\)/', $scss, $consumed );
$emitted   = array_values( array_unique( $emitted[0] ) );
$defaulted = array_values( array_unique( $defaulted[1] ) );
$consumed  = array_values( array_unique( $consumed[1] ) );
sort( $emitted );
sort( $defaulted );
sort( $consumed );
t( 'every property a control emits has an SCSS default', $emitted && ! array_diff( $emitted, $defaulted ) );
t( 'every property a control emits is read by the SCSS', ! array_diff( $emitted, $consumed ) );
t( 'no SCSS default that nothing emits', $defaulted === $emitted );

preg_match_all( '/\.(raw-addons-post-content[a-z-]*|is-[a-z-]+)/', $widget . $scss, $classes );
$orphans = array_filter(
	array_unique( $classes[1] ),
	static function ( $c ) use ( $tpl ) { return false === strpos( $tpl, $c ); }
);
t( 'every class a control or the SCSS targets is emitted' . ( $orphans ? ' [' . implode( ',', $orphans ) . ']' : '' ), ! $orphans );

$pw = strpos( $helper, 'post_password_required(' );
$br = strpos( $helper, 'self::is_built_with_elementor(' );
t( 'the password check comes before either render path', false !== $pw && false !== $br && $pw < $br );
t( 'the stack is cut back in a finally', (bool) preg_match( '/finally\s*\{\s*self::\$stack\s*=\s*array_slice/', $helper ) );
preg_match( '/function placeholder_html\(\).*?\n\t\}/s', $helper, $ph );
t( 'every placeholder string is escaped', isset( $ph[0] ) && 9 === substr_count( $ph[0], 'esc_html__(' ) && ! preg_match( '/\s__\(/', $ph[0] ) );
t( 'the template never reaches for uniqid() or get_defined_vars()', ! has( $tpl, 'uniqid(' ) && ! has( $tpl, 'get_defined_vars(' ) );

printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
