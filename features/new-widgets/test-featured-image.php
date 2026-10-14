<?php
/**
 * Executes the Featured Image widget against core's real
 * `get_the_post_thumbnail()`.
 *
 * Two claims, neither checkable by reading:
 *
 *   1. **The image is fetched through core's post-thumbnail function, not off
 *      the attachment id.** The two look interchangeable. They are not: core
 *      adds `wp-post-image` with a `wp_get_attachment_image_attributes` filter
 *      that it hooks and unhooks around the `begin_fetch_post_thumbnail_html`
 *      / `end_fetch_post_thumbnail_html` actions, so a widget that fetches the
 *      attachment directly emits an image with no `wp-post-image` on it and
 *      every theme rule keyed on that class stops matching. The mechanism is
 *      exercised here with a stand-in callback on those same actions; that
 *      *core* uses it for `wp-post-image` is checked against `media.php` and
 *      `default-filters.php` themselves.
 *   2. **"Is there an image?" is answered by the markup, not by
 *      `has_post_thumbnail()`.** `post_thumbnail_html` is where plugins put a
 *      site-wide default for posts with no thumbnail; asking first would paint
 *      this widget's fallback over theirs.
 *
 * `post-thumbnail-template.php` loads standalone on top of `plugin.php`,
 * `functions.php`, `formatting.php` and `kses.php`. Stubbed: the query
 * conditionals, the postdata functions, `get_post()` / `get_post_meta()`, the
 * permalink, and `wp_get_attachment_image()` — which cannot load (media.php
 * needs the whole attachment stack) and stands in with core's own attribute
 * pipeline: default `attachment-{size} size-{size}` class,
 * `wp_get_attachment_image_attributes` applied, attributes printed.
 *
 *     php features/new-widgets/test-featured-image.php <wp-root>
 *
 * `dev.sh checks` runs it.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/post-thumbnail-template.php' ) ) {
	fwrite( STDERR, "usage: php test-featured-image.php <wp-root>\n" );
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
require $wp . '/wp-includes/post-thumbnail-template.php';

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
if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( $text, $domain = null ) { return esc_html( $text ); }
}

add_filter( 'pre_option_blog_charset', static function () { return 'UTF-8'; } );

// -----------------------------------------------------------------------------
// The request, as far as the code under test can see it.
// -----------------------------------------------------------------------------

final class WP_Post {
	public $ID          = 0;
	public $post_title  = '';
	public $post_type   = 'post';
	public $post_status = 'publish';

	public function __construct( array $fields ) {
		foreach ( $fields as $k => $v ) {
			$this->$k = $v;
		}
	}
}

function reset_request() {
	$GLOBALS['POSTS'] = [
		10 => new WP_Post( [ 'ID' => 10, 'post_title' => 'Has A Thumbnail' ] ),
		11 => new WP_Post( [ 'ID' => 11, 'post_title' => 'No Thumbnail' ] ),
		12 => new WP_Post( [ 'ID' => 12, 'post_title' => 'Draft', 'post_status' => 'draft' ] ),
		// Attachments are posts too; get_post() is asked for them by the
		// attribute filter and by the caption.
		90 => new WP_Post( [ 'ID' => 90, 'post_title' => 'The Thumbnail', 'post_type' => 'attachment' ] ),
		91 => new WP_Post( [ 'ID' => 91, 'post_title' => 'The Fallback', 'post_type' => 'attachment' ] ),
	];
	$GLOBALS['MEDIA'] = [
		90 => [
			'url'     => 'https://example.test/uploads/thumb-800.jpg',
			'full'    => 'https://example.test/uploads/thumb.jpg',
			'alt'     => 'A thumbnail',
			'caption' => 'A caption with <a href="https://x.test">a link</a>',
		],
		91 => [
			'url'     => 'https://example.test/uploads/fallback-800.png',
			'full'    => 'https://example.test/uploads/fallback.png',
			'alt'     => 'The fallback',
			'caption' => '',
		],
	];
	// Which post has which thumbnail, as `_thumbnail_id` post meta.
	$GLOBALS['THUMBS'] = [ 10 => 90 ];
	$GLOBALS['R']      = [
		'in_loop'   => false,
		'singular'  => false,
		'queried'   => null,
		'can_read'  => false,
		'thumb_sup' => true,
	];
	$GLOBALS['post']     = null;
	$GLOBALS['SETUP']    = [];
	$GLOBALS['FETCHED']  = [];
	$GLOBALS['wp_query'] = (object) [ 'thumbnails_cached' => true ];
	\Elementor\Plugin::$instance->editor->edit = false;
}

// Core's own bodies, from files that do not load standalone.
function absint( $maybeint ) { return abs( (int) $maybeint ); }
function is_admin() { return false; }
function in_the_loop() { return $GLOBALS['R']['in_loop']; }
function is_singular( $types = '' ) { return $GLOBALS['R']['singular']; }
function get_queried_object() { return $GLOBALS['R']['queried'] ? $GLOBALS['POSTS'][ $GLOBALS['R']['queried'] ] : null; }
function get_queried_object_id() { return (int) $GLOBALS['R']['queried']; }
function current_user_can( $cap, ...$args ) { return $GLOBALS['R']['can_read']; }
function current_theme_supports( $feature, ...$args ) { return 'post-thumbnails' === $feature ? $GLOBALS['R']['thumb_sup'] : true; }
function get_permalink( $post ) { return 'https://example.test/?p=' . $post->ID; }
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

/** Only `_thumbnail_id` is ever asked for; core's get_post_thumbnail_id() is real. */
function get_post_meta( $post_id, $key = '', $single = false ) {
	if ( '_thumbnail_id' === $key ) {
		return $GLOBALS['THUMBS'][ (int) $post_id ] ?? '';
	}
	return $single ? '' : [];
}

function wp_attachment_is_image( $post = null ) {
	return isset( $GLOBALS['MEDIA'][ (int) $post ] );
}

function wp_get_attachment_image_url( $attachment_id, $size = 'thumbnail', $icon = false ) {
	$id = (int) $attachment_id;
	if ( ! isset( $GLOBALS['MEDIA'][ $id ] ) ) {
		return false;
	}
	return 'full' === $size ? $GLOBALS['MEDIA'][ $id ]['full'] : $GLOBALS['MEDIA'][ $id ]['url'];
}

function wp_get_attachment_caption( $post_id = 0 ) {
	$id = (int) $post_id;
	return isset( $GLOBALS['MEDIA'][ $id ] ) ? $GLOBALS['MEDIA'][ $id ]['caption'] : false;
}

/**
 * media.php cannot be loaded — it needs the whole attachment stack — so this
 * stands in for `wp_get_attachment_image()`. It keeps the one part the widget's
 * claim depends on: core's default `attachment-{size} size-{size}` class, which
 * a `class` in `$attr` would *replace*, and the
 * `wp_get_attachment_image_attributes` filter, which is where core puts
 * `wp-post-image` from.
 */
function wp_get_attachment_image( $attachment_id, $size = 'thumbnail', $icon = false, $attr = '' ) {
	$id = (int) $attachment_id;

	if ( ! isset( $GLOBALS['MEDIA'][ $id ] ) ) {
		return '';
	}

	$size_class   = is_array( $size ) ? implode( 'x', $size ) : $size;
	$default_attr = [
		'src'      => $GLOBALS['MEDIA'][ $id ]['url'],
		'class'    => "attachment-$size_class size-$size_class",
		'decoding' => 'async',
		'alt'      => $GLOBALS['MEDIA'][ $id ]['alt'],
	];

	$attr = wp_parse_args( $attr, $default_attr );
	$attr = apply_filters( 'wp_get_attachment_image_attributes', $attr, get_post( $id ), $size );

	$out = '';
	foreach ( $attr as $name => $value ) {
		if ( false === $value ) {
			continue;
		}
		$out .= sprintf( ' %s="%s"', $name, esc_attr( $value ) );
	}

	return '<img' . $out . ' />';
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
$template = $pro . '/templates/elementor/featured-image/default.php';

require $plugin . '/app/Helper/LinkFns.php';
require $plugin . '/app/Helper/PostFns.php';
require $plugin . '/app/Helper/FeaturedImageFns.php';

use RawAddons\Helper\FeaturedImageFns;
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
		'image_size'     => 'large',
		'fallback'       => 'none',
		'fallback_image' => [ 'url' => '', 'id' => '' ],
		'show_caption'   => '',
		'caption_source' => 'caption',
		'caption_text'   => '',
		'link_to'        => 'none',
		'link_url'       => [ 'url' => '' ],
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

// -----------------------------------------------------------------------------
echo "the image is core's post thumbnail\n";
// -----------------------------------------------------------------------------

reset_request();
$before = hook_hash();

$out = render_post( 10 );
t( 'the thumbnail is rendered', has( $out, 'src="https://example.test/uploads/thumb-800.jpg"' ) );
t( 'core\'s own size classes survive — no class was passed', has( $out, 'class="attachment-large size-large"' ) );
t( 'the attachment\'s alt survives', has( $out, 'alt="A thumbnail"' ) );

// The exact mechanism core uses for wp-post-image: a filter added on one action
// and removed on the other. Standing in for core's own callback, which lives in
// media.php and cannot be loaded here — the static contracts below check that
// core really does use these two hooks for it.
reset_request();
$class_filter = static function ( $attr ) {
	$attr['class'] .= ' wp-post-image';
	return $attr;
};
$add    = static function ( $post_id, $thumb_id, $size ) use ( $class_filter ) {
	$GLOBALS['FETCHED'][] = [ 'begin', $post_id, $thumb_id, $size ];
	add_filter( 'wp_get_attachment_image_attributes', $class_filter );
};
$remove = static function ( $post_id, $thumb_id, $size ) use ( $class_filter ) {
	$GLOBALS['FETCHED'][] = [ 'end', $post_id, $thumb_id, $size ];
	remove_filter( 'wp_get_attachment_image_attributes', $class_filter );
};
add_action( 'begin_fetch_post_thumbnail_html', $add, 10, 3 );
add_action( 'end_fetch_post_thumbnail_html', $remove, 10, 3 );

$out = render_post( 10 );
t( 'begin_fetch_post_thumbnail_html fires with the post, the thumbnail and the size', [ 'begin', 10, 90, 'large' ] === ( $GLOBALS['FETCHED'][0] ?? [] ) );
t( 'end_fetch_post_thumbnail_html fires too', [ 'end', 10, 90, 'large' ] === ( $GLOBALS['FETCHED'][1] ?? [] ) );
t( 'a filter hung off those actions reaches the image — this is wp-post-image', has( $out, 'class="attachment-large size-large wp-post-image"' ) );

remove_action( 'begin_fetch_post_thumbnail_html', $add, 10 );
remove_action( 'end_fetch_post_thumbnail_html', $remove, 10 );

reset_request();
$size_cb = static function ( $size, $post_id ) { return 10 === $post_id ? 'thumbnail' : $size; };
add_filter( 'post_thumbnail_size', $size_cb, 10, 2 );
t( 'a post_thumbnail_size filter takes effect', has( render_post( 10 ), 'class="attachment-thumbnail size-thumbnail"' ) );
remove_filter( 'post_thumbnail_size', $size_cb, 10 );

$html_cb = static function ( $html, $post_id, $thumb_id ) { return $html . '<!-- by ' . $post_id . '/' . $thumb_id . ' -->'; };
add_filter( 'post_thumbnail_html', $html_cb, 10, 3 );
t( 'a post_thumbnail_html filter takes effect, with core\'s arguments', has( render_post( 10 ), '<!-- by 10/90 -->' ) );
remove_filter( 'post_thumbnail_html', $html_cb, 10 );

t( 'the hook table is unchanged after all of that', hook_hash() === $before );

reset_request();
$GLOBALS['post'] = $GLOBALS['POSTS'][11];
render_post( 10 );
t( 'the post is made current for the fetch', in_array( 10, $GLOBALS['SETUP'], true ) );
t( '…and the one that was current is restored, not wp_reset_postdata()', 'reset' !== end( $GLOBALS['SETUP'] ) && 11 === (int) end( $GLOBALS['SETUP'] ) );
t( 'the global post is back where it was', $GLOBALS['post'] === $GLOBALS['POSTS'][11] );

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
t( 'in the loop: the loop post\'s thumbnail', has( render(), 'thumb-800.jpg' ) );

reset_request();
$GLOBALS['post'] = $GLOBALS['POSTS'][10];
t( 'archive outside the loop, global set: nothing on the frontend', '' === trim( render() ) );

reset_request();
t( 'a draft the visitor cannot read: nothing', '' === trim( render_post( 12 ) ) );

// -----------------------------------------------------------------------------
echo "\nno image, and the fallback\n";
// -----------------------------------------------------------------------------

reset_request();
t( 'a post with no thumbnail and no fallback: nothing on the frontend', '' === trim( render_post( 11 ) ) );

\Elementor\Plugin::$instance->editor->edit = true;
t( 'editor: the no-image notice', has( render_post( 11 ), 'This post has no featured image' ) );
$GLOBALS['R']['thumb_sup'] = false;
t( '…and different advice when the theme has no post-thumbnails support', has( render_post( 11 ), 'does not support featured images' ) );
$GLOBALS['R']['thumb_sup'] = true;

reset_request();
$fb  = [ 'fallback' => 'image', 'fallback_image' => [ 'url' => '', 'id' => 91 ] ];
$out = render_post( 11, $fb );
t( 'the fallback image is rendered', has( $out, 'fallback-800.png' ) );
t( '…at the widget\'s size', has( $out, 'class="attachment-large size-large"' ) );
t( '…and the frame says it is a fallback', has( $out, 'class="rfi-frame is-fallback"' ) );

$out = render_post( 10, $fb );
t( 'a post that has a thumbnail never sees the fallback', has( $out, 'thumb-800.jpg' ) && ! has( $out, 'fallback' ) );

$out = render_post( 11, [ 'fallback' => 'none', 'fallback_image' => [ 'url' => '', 'id' => 91 ] ] );
t( 'a fallback image set but switched off is not used', '' === trim( $out ) );

$out = render_post( 11, [ 'fallback' => 'image', 'fallback_image' => [ 'url' => 'https://cdn.test/x.jpg', 'id' => '' ] ] );
t( 'a fallback with a URL and no attachment renders a plain img', has( $out, '<img src="https://cdn.test/x.jpg" alt="" />' ) );
$out = render_post( 11, [ 'fallback' => 'image', 'fallback_image' => [ 'url' => 'javascript:alert(1)', 'id' => '' ] ] );
t( 'a javascript: fallback URL renders nothing', '' === trim( $out ) );

// The trap this widget is built around: a plugin supplying a default image
// through post_thumbnail_html for posts that have none. has_post_thumbnail() is
// false there, and a widget that asked it would paint its own fallback over
// somebody else's.
reset_request();
$default_cb = static function ( $html, $post_id, $thumb_id ) {
	return $thumb_id ? $html : '<img src="https://plugin.test/default.jpg" alt="" />';
};
add_filter( 'post_thumbnail_html', $default_cb, 10, 3 );
$out = render_post( 11, $fb );
t( 'a plugin\'s post_thumbnail_html default wins over the widget\'s fallback', has( $out, 'plugin.test/default.jpg' ) && ! has( $out, 'fallback-800' ) );
t( '…and is not labelled a fallback', ! has( $out, 'is-fallback' ) );
remove_filter( 'post_thumbnail_html', $default_cb, 10 );

// -----------------------------------------------------------------------------
echo "\nthe caption\n";
// -----------------------------------------------------------------------------

reset_request();
$out = render_post( 10 );
t( 'no caption: a div, not a figure', has( $out, '<div class="rfi-figure">' ) && ! has( $out, 'figcaption' ) );

$out = render_post( 10, [ 'show_caption' => 'yes' ] );
t( 'a caption turns the wrapper into a figure', has( $out, '<figure class="rfi-figure">' ) && has( $out, '</figure>' ) );
t( '…in a figcaption', has( $out, '<figcaption class="rfi-caption">' ) );
t( '…and a link inside it survives kses', has( $out, '<a href="https://x.test">a link</a>' ) );

$GLOBALS['MEDIA'][90]['caption'] = 'Safe<script>alert(1)</script>';
t( 'a script in a caption does not', ! has( render_post( 10, [ 'show_caption' => 'yes' ] ), '<script' ) );

reset_request();
$out = render_post( 10, [ 'show_caption' => 'yes', 'caption_source' => 'custom', 'caption_text' => 'Typed here' ] );
t( 'a typed caption replaces the image\'s own', has( $out, 'Typed here' ) && ! has( $out, 'A caption with' ) );

$out = render_post( 10, [ 'show_caption' => 'yes', 'caption_source' => 'custom', 'caption_text' => '' ] );
t( 'an empty typed caption renders no figcaption', ! has( $out, 'figcaption' ) && has( $out, '<div class="rfi-figure">' ) );

$out = render_post( 11, [ 'show_caption' => 'yes', 'fallback' => 'image', 'fallback_image' => [ 'url' => '', 'id' => 91 ] ] );
t( 'the fallback image has no caption of its own, so none is shown', ! has( $out, 'figcaption' ) );

// -----------------------------------------------------------------------------
echo "\nthe link\n";
// -----------------------------------------------------------------------------

reset_request();
$out = render_post( 10 );
t( 'no link: a span frame, no anchor', has( $out, '<span class="rfi-frame">' ) && ! has( $out, '<a ' ) );

$out = render_post( 10, [ 'link_to' => 'post' ] );
t( 'link post: an anchor frame with the permalink', has( $out, '<a class="rfi-frame" href="https://example.test/?p=10"' ) );
$GLOBALS['R']['singular'] = true;
$GLOBALS['R']['queried']  = 10;
t( 'on the post\'s own page: aria-current', has( render_post( 10, [ 'link_to' => 'post' ] ), 'aria-current="page"' ) );
$GLOBALS['R']['singular'] = false;
$GLOBALS['R']['queried']  = null;

$out = render_post( 10, [ 'link_to' => 'media' ] );
t( 'link media: the full-size file, not the rendered size', has( $out, 'href="https://example.test/uploads/thumb.jpg"' ) && has( $out, 'src="https://example.test/uploads/thumb-800.jpg"' ) );

$out = render_post( 11, [ 'link_to' => 'media', 'fallback' => 'image', 'fallback_image' => [ 'url' => '', 'id' => 91 ] ] );
t( 'link media on a fallback: the fallback\'s own file', has( $out, 'href="https://example.test/uploads/fallback.png"' ) );

$out = render_post( 11, [ 'link_to' => 'media', 'fallback' => 'image', 'fallback_image' => [ 'url' => 'https://cdn.test/x.jpg', 'id' => '' ] ] );
t( 'link media with no attachment: the URL it was given', has( $out, 'href="https://cdn.test/x.jpg"' ) );

// Straight at the method: the template only ever hands it a URL that has
// already been through esc_url(), so the guard inside is for the next caller.
$js_link = FeaturedImageFns::link( 'media', [], $GLOBALS['POSTS'][10], 'javascript:alert(1)' );
t( 'a javascript: media URL resolves to no link at all', '' === $js_link['href'] );

$ext = [ 'url' => 'https://acme.test', 'is_external' => 'on', 'nofollow' => 'on' ];
t( 'custom link: target and one combined rel', has( render_post( 10, [ 'link_to' => 'custom', 'link_url' => $ext ] ), 'href="https://acme.test" target="_blank" rel="noopener nofollow"' ) );
$out = render_post( 10, [ 'link_to' => 'custom', 'link_url' => [ 'url' => 'javascript:alert(1)' ] ] );
t( 'javascript: URL renders unlinked', ! has( $out, '<a ' ) && ! has( $out, 'javascript' ) && has( $out, 'thumb-800' ) );
t( 'unknown link mode is none', ! has( render_post( 10, [ 'link_to' => 'bogus' ] ), '<a ' ) );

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

$widget = php_code( $pro . '/app/Elementor/Widgets/FeaturedImage.php' ) . php_code( $plugin . '/app/Elementor/FieldsTraits/PostSourceTrait.php' );
$tpl    = php_code( $template );
$helper = php_code( $plugin . '/app/Helper/FeaturedImageFns.php' );
$scss   = scss_code( $pro . '/src/sass/blocks/_featured-image.scss' );

/** Option keys of one control, read from the widget source. */
function control_options( string $src, string $id ): array {
	if ( ! preg_match( "/add_(?:responsive_)?control\(\s*'" . preg_quote( $id, '/' ) . "'.*?'options'\s*=>\s*\[(.*?)\n\t{4}\]/s", $src, $m ) ) {
		return [];
	}
	preg_match_all( "/^\t{5}'([a-z0-9_]+)'\s*=>/m", $m[1], $k );
	return $k[1];
}

/** `selectors_dictionary` keys of one control. */
function control_dictionary( string $src, string $id ): array {
	if ( ! preg_match( "/add_(?:responsive_)?control\(\s*'" . preg_quote( $id, '/' ) . "'.*?'selectors_dictionary'\s*=>\s*\[(.*?)\n\t{4}\]/s", $src, $m ) ) {
		return [];
	}
	preg_match_all( "/^\t{5}'([a-z0-9_]+)'\s*=>/m", $m[1], $k );
	return $k[1];
}

$modes = control_options( $widget, 'link_to' );
sort( $modes );
$declared = FeaturedImageFns::LINK_MODES;
sort( $declared );
t( 'link_to options === FeaturedImageFns::LINK_MODES', $modes && $modes === $declared );

$family = PostFns::LINK_MODES;
sort( $family );
t( 'LINK_MODES is the family\'s plus exactly "media"', [ 'media' ] === array_values( array_diff( $declared, $family ) ) && ! array_diff( $family, $declared ) );
t( 'post_source options === PostFns::SOURCES', control_options( $widget, 'post_source' ) === PostFns::SOURCES );

$ratios = control_options( $widget, 'image_ratio' );
t( 'every Aspect Ratio option has a CSS value in the dictionary', $ratios && $ratios === control_dictionary( $widget, 'image_ratio' ) );
$aligns = control_options( $widget, 'image_align' );
t( 'every Alignment option has one too', $aligns && $aligns === control_dictionary( $widget, 'image_align' ) );

// The Image Size group control registers `{name}_size`, which the template
// reads but no add_control() line mentions.
preg_match_all( "/add_(?:responsive_)?control\(\s*'([a-z0-9_]+)'/", $widget, $ids );
preg_match_all( "/Group_Control_Image_Size::get_type\(\),\s*\[\s*'name'\s*=>\s*'([a-z0-9_]+)'/s", $widget, $groups );
$registered = array_merge( $ids[1], array_map( static function ( $n ) { return $n . '_size'; }, $groups[1] ) );

preg_match_all( '/\$(?!rfi_)([a-z_]+)\s*\?\?/', $tpl, $read );
$missing = array_diff( array_unique( $read[1] ), $registered );
t( 'every setting the template reads is a registered control' . ( $missing ? ' [' . implode( ',', $missing ) . ']' : '' ), ! $missing && $read[1] );

preg_match_all( '/--rfi-[a-z-]+/', $widget, $emitted );
preg_match_all( '/(--rfi-[a-z-]+)\s*:/', $scss, $defaulted );
preg_match_all( '/var\((--rfi-[a-z-]+)\)/', $scss, $consumed );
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
	preg_match_all( '/\.(rfi-[a-z-]+|raw-addons-featured-image)/', $src, $classes );
	$orphans = array_filter(
		array_unique( $classes[1] ),
		static function ( $c ) use ( $tpl ) { return false === strpos( $tpl, $c ); }
	);
	t( "every class $what is emitted" . ( $orphans ? ' [' . implode( ',', $orphans ) . ']' : '' ), ! $orphans );
}

t( 'the template never reaches for uniqid() or get_defined_vars()', ! has( $tpl, 'uniqid(' ) && ! has( $tpl, 'get_defined_vars(' ) );
t( 'the helper fetches through get_the_post_thumbnail()', has( $helper, 'get_the_post_thumbnail(' ) );
t( '…and never asks has_post_thumbnail()', ! has( $helper, 'has_post_thumbnail(' ) );
t( '…and passes no class to it, which would replace core\'s', ! preg_match( "/get_the_post_thumbnail\([^;]*'class'/s", $helper ) );
t( 'the helper makes the post current around the fetch', has( $helper, 'PostFns::with_post(' ) );
t( 'the fallback is built from the media control, not dressed as a thumbnail', has( $helper, 'wp_get_attachment_image(' ) && ! has( $helper, 'wp-post-image' ) );

// The whole delegation argument rests on these three lines of core. If a
// WordPress release moves any of them, the reasoning above is about a
// mechanism the site no longer has.
$defaults_php = file_get_contents( $wp . '/wp-includes/default-filters.php' );
t( 'core still adds its class filter on begin_fetch_post_thumbnail_html', has( $defaults_php, "add_action( 'begin_fetch_post_thumbnail_html', '_wp_post_thumbnail_class_filter_add' );" ) );
t( 'core still removes it on end_fetch_post_thumbnail_html', has( $defaults_php, "add_action( 'end_fetch_post_thumbnail_html', '_wp_post_thumbnail_class_filter_remove' );" ) );
$media_php = file_get_contents( $wp . '/wp-includes/media.php' );
t( 'that filter is still what appends wp-post-image', (bool) preg_match( "/function _wp_post_thumbnail_class_filter\(\s*\\\$attr\s*\)\s*\{\s*\\\$attr\['class'\]\s*\.=\s*' wp-post-image';/", $media_php ) );
t( 'and wp_get_attachment_image still lets a class in $attr replace its own', (bool) preg_match( "/'class'\s*=>\s*\"attachment-\\\$size_class size-\\\$size_class\"/", $media_php ) && has( $media_php, 'wp_parse_args( $attr, $default_attr )' ) );

printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
