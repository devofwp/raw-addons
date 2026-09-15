<?php
/**
 * Executes the Site Logo widget's PHP against core's real `get_custom_logo()`.
 *
 * The widget makes two claims about somebody else's code, and neither can be
 * checked by reading:
 *
 *   1. A site logo linked home **is** `get_custom_logo()` — not a copy of it.
 *   2. A site logo linked anywhere else is core's markup with a different
 *      link and nothing else different: the same `<img>`, and both of core's
 *      filters still taking effect.
 *
 * `general-template.php` loads standalone on top of `plugin.php`,
 * `functions.php`, `formatting.php` and `kses.php`, so core's function renders
 * right beside the widget and the two are compared. Only the database-backed
 * pieces are stubbed — the theme mod, the attachment, the query conditionals —
 * and options are short-circuited through `pre_option_*` rather than by
 * redefining `get_option()`, which is already loaded for real.
 *
 * Core's `blocks/site-logo.php` is loaded too, late, to prove a block theme's
 * Site Logo block feeds `has_custom_logo()` with no help from this plugin.
 *
 * The template itself is included and rendered, so the title, fallback, tag
 * whitelist and duplicate-link handling are exercised as shipped. A handful of
 * static contracts close it out, with comments stripped before any matching.
 *
 *     php features/new-widgets/test-site-logo.php <wp-root>
 *
 * `dev.sh checks` runs it.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/general-template.php' ) ) {
	fwrite( STDERR, "usage: php test-site-logo.php <wp-root>\n" );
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
require $wp . '/wp-includes/general-template.php';

// Translation stubs: what is tested is structure, not wording.
if ( ! function_exists( '__' ) ) {
	function __( $text, $domain = null ) { return $text; }
}
if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( $text, $domain = null ) { return esc_html( $text ); }
}
if ( ! function_exists( 'esc_attr__' ) ) {
	function esc_attr__( $text, $domain = null ) { return esc_attr( $text ); }
}
if ( ! function_exists( '_x' ) ) {
	function _x( $text, $context, $domain = null ) { return $text; }
}
if ( ! function_exists( 'get_privacy_policy_url' ) ) {
	function get_privacy_policy_url() { return ''; }
}

// -----------------------------------------------------------------------------
// The site, as far as the code under test can see it.
// -----------------------------------------------------------------------------

$GLOBALS['S'] = [];

function reset_site() {
	$GLOBALS['S'] = [
		'logo_id'     => 7,
		'images'      => [ 7, 12, 21 ],
		'alt_meta'    => '',
		'unlink'      => false,
		'front'       => false,
		'paged'       => false,
		'is_home'     => false,
		'supports'    => true,
		'block_theme' => false,
		'blogname'    => 'Raw Test',
		'blogdesc'    => 'Just another test',
	];
	\Elementor\Plugin::$instance->editor->edit = false;
	$GLOBALS['img_calls'] = [];
}

add_filter( 'pre_option_blog_charset', static function () { return 'UTF-8'; } );
add_filter( 'pre_option_blogname', static function () { return $GLOBALS['S']['blogname']; } );
add_filter( 'pre_option_blogdescription', static function () { return $GLOBALS['S']['blogdesc']; } );
add_filter( 'pre_option_page_for_posts', static function () { return '0'; } );

function is_multisite() { return false; }
function is_customize_preview() { return false; }
function is_front_page() { return $GLOBALS['S']['front']; }
function is_paged() { return $GLOBALS['S']['paged']; }
function is_home() { return $GLOBALS['S']['is_home']; }
function get_queried_object_id() { return 0; }
function current_theme_supports( $feature ) { return $GLOBALS['S']['supports']; }
function wp_is_block_theme() { return $GLOBALS['S']['block_theme']; }
function home_url( $path = '' ) { return 'https://example.test' . $path; }
function get_post_meta( $id, $key = '', $single = false ) { return $GLOBALS['S']['alt_meta']; }

function get_theme_support( $feature, ...$args ) {
	if ( 'custom-logo' === $feature && [ 'unlink-homepage-logo' ] === $args ) {
		return $GLOBALS['S']['unlink'];
	}
	return false;
}

// Applies `theme_mod_{$name}` exactly as core's does — which is the hook the
// Site Logo block uses, tested at the end.
function get_theme_mod( $name, $default = false ) {
	$value = 'custom_logo' === $name ? $GLOBALS['S']['logo_id'] : $default;
	return apply_filters( "theme_mod_{$name}", $value );
}

function wp_attachment_is_image( $id ) {
	return in_array( (int) $id, $GLOBALS['S']['images'], true );
}

// Core's shape: defaults, wp_parse_args, loading=false dropped, the
// attributes filter, esc_attr on every value.
function wp_get_attachment_image( $id, $size = 'thumbnail', $icon = false, $attr = '' ) {
	$GLOBALS['img_calls'][] = [ (int) $id, $size, $attr ];

	if ( ! wp_attachment_is_image( $id ) ) {
		return '';
	}

	$default = [
		'src'   => 'https://example.test/uploads/' . (int) $id . '.png',
		'class' => "attachment-$size size-$size",
		'alt'   => trim( strip_tags( get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ),
	];
	$attr    = wp_parse_args( $attr, $default );

	if ( array_key_exists( 'loading', $attr ) && false === $attr['loading'] ) {
		unset( $attr['loading'] );
	}

	$attr = apply_filters( 'wp_get_attachment_image_attributes', $attr, (object) [ 'ID' => $id ], $size );
	$attr = array_map( 'esc_attr', $attr );
	$html = '<img width="200" height="80"';
	foreach ( $attr as $name => $value ) {
		$html .= " $name=\"$value\"";
	}

	return $html . ' />';
}

eval( 'namespace Elementor; class Plugin { public static $instance; }' );
\Elementor\Plugin::$instance = (object) [
	'editor' => new class() {
		public $edit = false;
		public function is_edit_mode() { return $this->edit; }
	},
];

$plugin   = dirname( __DIR__, 2 );
$template = $plugin . '/templates/elementor/site-logo/default.php';

require $plugin . '/app/Helper/HookScope.php';
require $plugin . '/app/Helper/LinkFns.php';
require $plugin . '/app/Helper/SiteLogoFns.php';

use RawAddons\Helper\SiteLogoFns;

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

function img_of( string $html ): string {
	return preg_match( '/<img\b[^>]*>/', $html, $m ) ? $m[0] : '';
}

/**
 * The shipped template, rendered with the widget's defaults under $settings.
 */
function render( array $settings = [] ): string {
	$defaults = [
		'logo_source'       => 'site',
		'custom_logo_image' => [ 'url' => '', 'id' => '' ],
		'custom_logo_size'  => 'full',
		'alt_text'          => '',
		'link_to'           => 'home',
		'link_url'          => [ 'url' => '' ],
		'fallback'          => 'title',
		'show_title'        => '',
		'show_tagline'      => '',
		'title_tag'         => 'p',
		'text_position'     => 'beside',
	];

	extract( array_merge( $defaults, $settings ) ); // phpcs:ignore
	ob_start();
	include $GLOBALS['template'];

	return (string) ob_get_clean();
}

$ext = [ 'url' => 'https://acme.test', 'is_external' => 'on', 'nofollow' => 'on' ];

// -----------------------------------------------------------------------------
echo "delegation: a site logo linked home is get_custom_logo()\n";
// -----------------------------------------------------------------------------

reset_site();
$core   = get_custom_logo();
$before = hook_hash();
$out    = render();
t( 'core renders a logo in this harness at all', '' !== img_of( $core ) );
t( 'the widget output contains core\'s output verbatim', false !== strpos( $out, $core ) );
t( 'the hook table is unchanged after a render', hook_hash() === $before );

$out = render( [ 'alt_text' => 'Acme' ] );
t( 'an alt override reaches core\'s image', false !== strpos( img_of( $out ), 'alt="Acme"' ) );
t( '…and does not outlive the render (core alone is unchanged)', get_custom_logo() === $core );
t( '…and the hook table is unchanged', hook_hash() === $before );

$GLOBALS['S']['front'] = true;
$out = render();
t( 'front page: core\'s aria-current survives', false !== strpos( $out, 'aria-current="page"' ) );

$GLOBALS['S']['unlink'] = true;
$out = render( [ 'alt_text' => 'Acme' ] );
t( 'unlink-homepage-logo: core\'s span, no link', false !== strpos( $out, '<span class="custom-logo-link">' ) && false === strpos( $out, '<a ' ) );
t( 'unlink-homepage-logo: decorative alt="" is not overridden', false !== strpos( img_of( $out ), 'alt=""' ) );

// -----------------------------------------------------------------------------
echo "\nrebuild: any other link is core's markup with a different link\n";
// -----------------------------------------------------------------------------

reset_site();
$core_img = img_of( get_custom_logo() );

$out = render( [ 'link_to' => 'custom', 'link_url' => $ext ] );
t( 'custom link: <img> identical to core\'s', img_of( $out ) === $core_img );
t( 'custom link: href, target and one combined rel', false !== strpos( $out, '<a href="https://acme.test" target="_blank" rel="noopener nofollow" class="custom-logo-link">' ) );
t( 'custom link: no rel="home" on a link that is not home', false === strpos( $out, 'rel="home"' ) );

$out = render( [ 'link_to' => 'none' ] );
t( 'no link: core\'s own span shape', false !== strpos( $out, '<span class="custom-logo-link">' ) && false === strpos( $out, '<a ' ) );
t( 'no link: <img> identical to core\'s', img_of( $out ) === $core_img );

$out = render( [ 'link_to' => 'custom', 'link_url' => [ 'url' => 'javascript:alert(1)' ] ] );
t( 'javascript: URL becomes an unlinked logo', false === strpos( $out, '<a ' ) && false === stripos( $out, 'javascript' ) );

$out = render( [ 'link_to' => 'bogus' ] );
t( 'unknown link mode is treated as home', false !== strpos( $out, get_custom_logo() ) );

$GLOBALS['S']['alt_meta'] = 'The Raw Test mark';
t( 'attachment with its own alt: rebuilt <img> still identical', img_of( render( [ 'link_to' => 'none' ] ) ) === img_of( get_custom_logo() ) );
$GLOBALS['S']['alt_meta'] = '';

t( 'custom link: alt override applied', false !== strpos( img_of( render( [ 'link_to' => 'none', 'alt_text' => 'Acme' ] ) ), 'alt="Acme"' ) );

// Somebody else's plugin, on both of core's filters.
$attr_cb = static function ( $attr ) { $attr['data-dark'] = 'logo-dark.png'; return $attr; };
$html_cb = static function ( $html ) { return $html . '<!--swapped-->'; };
add_filter( 'get_custom_logo_image_attributes', $attr_cb );
add_filter( 'get_custom_logo', $html_cb );

foreach ( [ 'home', 'custom', 'none' ] as $mode ) {
	$out = render( [ 'link_to' => $mode, 'link_url' => $ext ] );
	t( "third-party image-attributes filter takes effect ($mode)", false !== strpos( $out, 'data-dark="logo-dark.png"' ) );
	t( "third-party get_custom_logo filter takes effect ($mode)", false !== strpos( $out, '<!--swapped-->' ) );
}

remove_filter( 'get_custom_logo_image_attributes', $attr_cb );
remove_filter( 'get_custom_logo', $html_cb );

// A callback that throws, while the alt override is up.
$before = hook_hash();
$boom   = static function () { throw new RuntimeException( 'somebody else\'s filter' ); };
add_filter( 'get_custom_logo_image_attributes', $boom, 5 );
$mid = hook_hash();
foreach ( [ 'home', 'none' ] as $mode ) {
	$threw = false;
	try {
		render( [ 'link_to' => $mode, 'alt_text' => 'Acme' ] );
	} catch ( RuntimeException $e ) {
		$threw = true;
		ob_end_clean();
	}
	t( "a throwing filter propagates and the scope is restored ($mode)", $threw && hook_hash() === $mid );
}
remove_filter( 'get_custom_logo_image_attributes', $boom, 5 );
t( 'hook table back to where it started', hook_hash() === $before );

// -----------------------------------------------------------------------------
echo "\ntitle, tagline and fallback\n";
// -----------------------------------------------------------------------------

reset_site();
$GLOBALS['S']['logo_id'] = 0;

$out = render();
t( 'no logo: the site title stands in, linked home', false !== strpos( $out, '<a class="rsl-title-link" href="https://example.test/" rel="home">Raw Test</a>' ) );
t( 'no logo: the only link is not hidden', false === strpos( $out, 'aria-hidden' ) );
t( 'no logo: wrapper says has-no-logo', false !== strpos( $out, 'has-no-logo' ) );

$GLOBALS['S']['blogname'] = 'Tom\'s "Big" <Shop>';
$out = render();
t( 'a hostile site title is escaped', false === strpos( $out, '<Shop>' ) && false !== strpos( $out, '&lt;Shop&gt;' ) );
$GLOBALS['S']['blogname'] = 'Raw Test';

t( 'no logo, fallback none: nothing on the frontend', '' === trim( render( [ 'fallback' => 'none' ] ) ) );

\Elementor\Plugin::$instance->editor->edit = true;
t( 'no logo, fallback none, editor: Site Identity advice', false !== strpos( render( [ 'fallback' => 'none' ] ), 'Customize → Site Identity' ) );
$GLOBALS['S']['block_theme'] = true;
t( '…on a block theme: Site Logo block advice', false !== strpos( render( [ 'fallback' => 'none' ] ), 'Site Logo block' ) );
$GLOBALS['S']['block_theme'] = false;
$GLOBALS['S']['supports']    = false;
t( '…with no theme support: choose an image instead', false !== strpos( render( [ 'fallback' => 'none' ] ), 'no site logo setting' ) );
t( 'custom source with no image, editor: choose-an-image advice', false !== strpos( render( [ 'fallback' => 'none', 'logo_source' => 'custom' ] ), 'Choose an image' ) );
\Elementor\Plugin::$instance->editor->edit = false;
$GLOBALS['S']['supports'] = true;

$out = render( [ 'fallback' => 'none', 'show_tagline' => 'yes' ] );
t( 'tagline only: tagline without a title', false !== strpos( $out, '<p class="rsl-tagline">Just another test</p>' ) && false === strpos( $out, 'rsl-title' ) );

t( 'title tag outside the whitelist falls back to p', false !== strpos( render( [ 'title_tag' => 'script' ] ), '<p class="rsl-title">' ) );
$out = render( [ 'title_tag' => 'H2' ] );
t( 'title tag h2 opens and closes as h2', false !== strpos( $out, '<h2 class="rsl-title">' ) && false !== strpos( $out, '</h2>' ) );

t( 'text position below', false !== strpos( render( [ 'text_position' => 'below' ] ), 'text-below' ) );
t( 'unknown text position is beside', false !== strpos( render( [ 'text_position' => 'x' ] ), 'text-beside' ) );

$GLOBALS['S']['front'] = true;
t( 'front page, no logo: the title carries aria-current', false !== strpos( render(), 'rel="home" aria-current="page">' ) );
$GLOBALS['S']['unlink'] = true;
$out = render();
t( 'front page + unlink support: the title is unlinked too', false !== strpos( $out, '<span class="rsl-title-link">' ) && false === strpos( $out, '<a ' ) );

reset_site();
$out = render( [ 'show_title' => 'yes' ] );
t( 'logo + title: the title link is out of the tab order', false !== strpos( $out, 'rel="home" aria-hidden="true" tabindex="-1">Raw Test</a>' ) );
t( 'logo + title: exactly one link is focusable', substr_count( $out, '<a ' ) - substr_count( $out, 'tabindex="-1"' ) === 1 );
t( 'logo + title: wrapper says has-logo', false !== strpos( $out, 'has-logo' ) );
$out = render( [ 'show_title' => 'yes', 'link_to' => 'none' ] );
t( 'logo + title, no link: title is a span, nothing hidden', false !== strpos( $out, '<span class="rsl-title-link">' ) && false === strpos( $out, 'aria-hidden' ) );

// -----------------------------------------------------------------------------
echo "\nan image chosen in the widget\n";
// -----------------------------------------------------------------------------

reset_site();
$out  = render( [ 'logo_source' => 'custom', 'custom_logo_image' => [ 'id' => 12, 'url' => 'x' ], 'custom_logo_size' => 'medium' ] );
$call = end( $GLOBALS['img_calls'] );
t( 'asks for the chosen attachment at the chosen size', 12 === $call[0] && 'medium' === $call[1] );
t( 'eager: no loading attribute, like core\'s logo', false === strpos( img_of( $out ), 'loading=' ) );
t( 'not dressed as the Site Identity logo', false === strpos( $out, 'custom-logo' ) && false !== strpos( $out, 'rsl-image' ) );
t( 'no alt anywhere: the site title names the link', false !== strpos( img_of( $out ), 'alt="Raw Test"' ) );
t( 'linked home in the widget\'s own wrapper', false !== strpos( $out, '<a href="https://example.test/" rel="home" class="rsl-logo-link">' ) );

render( [ 'logo_source' => 'custom', 'custom_logo_image' => [ 'id' => 12 ], 'custom_logo_size' => '' ] );
$call = end( $GLOBALS['img_calls'] );
t( 'an empty size means full', 'full' === $call[1] );

$out = render( [ 'logo_source' => 'custom', 'custom_logo_image' => [ 'id' => 99, 'url' => 'https://cdn.test/l.svg' ], 'link_to' => 'none' ] );
t( 'a URL with no attachment still renders, escaped', false !== strpos( $out, '<span class="rsl-logo-link"><img src="https://cdn.test/l.svg" alt="Raw Test" class="rsl-image" /></span>' ) );

$out = render( [ 'logo_source' => 'custom', 'custom_logo_image' => [ 'id' => 7, 'url' => '' ], 'link_to' => 'custom', 'link_url' => $ext, 'alt_text' => 'Acme' ] );
t( 'custom image: override alt, combined rel', false !== strpos( img_of( $out ), 'alt="Acme"' ) && false !== strpos( $out, 'rel="noopener nofollow" class="rsl-logo-link"' ) );

$GLOBALS['S']['logo_id'] = 0;
t( 'custom source, nothing chosen: title fallback', false !== strpos( render( [ 'logo_source' => 'custom' ] ), 'rsl-title' ) );

// -----------------------------------------------------------------------------
echo "\nblock themes (core's blocks/site-logo.php, loaded for real)\n";
// -----------------------------------------------------------------------------

reset_site();
$GLOBALS['S']['logo_id'] = 0;
t( 'no theme mod, no site_logo option: no logo', ! has_custom_logo() );

require $wp . '/wp-includes/blocks/site-logo.php';
add_filter( 'pre_option_site_logo', static function () { return 21; } );
t( 'the Site Logo block\'s option answers has_custom_logo()', has_custom_logo() );
t( '…and the widget renders that logo', false !== strpos( render(), 'uploads/21.png' ) );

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

$widget = php_code( $plugin . '/app/Elementor/Widgets/SiteLogo.php' );
$tpl    = php_code( $template );
$helper = php_code( $plugin . '/app/Helper/SiteLogoFns.php' );
$scss   = scss_code( $plugin . '/src/sass/blocks/_site-logo.scss' );

/** Option keys of one control, read from the widget source. */
function control_options( string $src, string $id ): array {
	if ( ! preg_match( "/add_(?:responsive_)?control\(\s*'" . preg_quote( $id, '/' ) . "'.*?'options'\s*=>\s*\[(.*?)\]/s", $src, $m ) ) {
		return [];
	}
	preg_match_all( "/'([a-z0-9]+)'\s*=>/", $m[1], $k );
	return $k[1];
}

preg_match( '/\$rsl_tags\s*=\s*\[([^\]]*)\]/', $tpl, $m );
preg_match_all( "/'([a-z0-9]+)'/", $m[1] ?? '', $tags );
t( 'title_tag options === the template whitelist', control_options( $widget, 'title_tag' ) === $tags[1] && $tags[1] );
t( 'link_to options === SiteLogoFns::LINK_MODES', control_options( $widget, 'link_to' ) === SiteLogoFns::LINK_MODES );

preg_match_all( "/add_(?:responsive_)?control\(\s*'([a-z0-9_]+)'/", $widget, $ids );
preg_match_all( "/'name'\s*=>\s*'([a-z0-9_]+)'/", $widget, $groups );
$known = array_merge( $ids[1], array_map( static function ( $g ) { return $g . '_size'; }, $groups[1] ) );
preg_match_all( '/\$(?!rsl_|wrapper_classes)([a-z_]+)\s*\?\?/', $tpl, $read );
$missing = array_diff( array_unique( $read[1] ), $known );
t( 'every setting the template reads is a registered control' . ( $missing ? ' [' . implode( ',', $missing ) . ']' : '' ), ! $missing );

preg_match_all( '/--rsl-[a-z-]+/', $widget, $emitted );
preg_match_all( '/(--rsl-[a-z-]+)\s*:/', $scss, $defaulted );
preg_match_all( '/var\((--rsl-[a-z-]+)\)/', $scss, $consumed );
$emitted   = array_unique( $emitted[0] );
$defaulted = array_unique( $defaulted[1] );
$consumed  = array_unique( $consumed[1] );
sort( $emitted );
sort( $defaulted );
sort( $consumed );
t( 'every property a control emits has an SCSS default' . ( array_diff( $emitted, $defaulted ) ? ' [' . implode( ',', array_diff( $emitted, $defaulted ) ) . ']' : '' ), ! array_diff( $emitted, $defaulted ) );
t( 'every property a control emits is read by the SCSS' . ( array_diff( $emitted, $consumed ) ? ' [' . implode( ',', array_diff( $emitted, $consumed ) ) . ']' : '' ), ! array_diff( $emitted, $consumed ) );
t( 'no SCSS default that nothing emits', $defaulted === $emitted );

preg_match_all( '/\.(rsl-[a-z-]+)/', $widget, $targeted );
$markup  = $tpl . $helper;
$orphans = array_filter(
	array_unique( $targeted[1] ),
	static function ( $c ) use ( $markup ) { return false === strpos( $markup, $c ); }
);
t( 'every class a style control targets is emitted' . ( $orphans ? ' [' . implode( ',', $orphans ) . ']' : '' ), ! $orphans );

preg_match_all( '/\.(rsl-[a-z-]+)/', $scss, $styled );
$orphans = array_filter(
	array_unique( $styled[1] ),
	static function ( $c ) use ( $markup ) { return false === strpos( $markup, $c ); }
);
t( 'every class the SCSS styles is emitted' . ( $orphans ? ' [' . implode( ',', $orphans ) . ']' : '' ), ! $orphans );

t( 'the template never reaches for uniqid() or get_defined_vars()', false === strpos( $tpl, 'uniqid(' ) && false === strpos( $tpl, 'get_defined_vars(' ) );

printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
