<?php
/**
 * Executes the menu family's PHP: the walker, the render, and the shared trait.
 *
 * The whole claim of `NavMenuWalker` is "it adds one button and changes nothing
 * else" — every `<li>` class, every link attribute and every one of the filters
 * `Walker_Nav_Menu` applies is supposed to survive untouched. That is a claim
 * about somebody else's code and it cannot be checked by reading either half.
 *
 * It can be run, though. `class-walker-nav-menu.php` loads standalone on top of
 * `plugin.php`, `functions.php`, `compat.php`, `utf8.php`, `formatting.php` and
 * `kses.php` — no database and no WordPress bootstrap — so the walker under
 * test here is the shipped class extending core's actual one, and the filters
 * it fires are core's actual filters.
 *
 * Two things are stubbed, and only because they need the database or the
 * translation machinery: `__` / `esc_attr__` / `_x` pass their input through,
 * and `blog_charset` is short-circuited with `pre_option_blog_charset` — the
 * same lever `HookScope::option()` pulls — rather than by redefining
 * `get_option()`, which `functions.php` has already loaded for real.
 *
 * `MenuFns::render_menu()` is exercised the same way, with `wp_nav_menu()`
 * stubbed so the filter it scopes can be observed going up and coming back down.
 *
 * `MenuFieldsTrait` is exercised too, against a recorder standing in for an
 * Elementor widget. That is not a detail: the whole point of the extraction is
 * that every selector the trait emits is keyed on `.raw-addons-menu-scope`, and
 * that both widgets put that class on their wrapper. One selector left pointing
 * at a widget class would style one widget and silently skip the other.
 *
 *     php features/new-widgets/test-menu.php <wp-root>
 *
 * `dev.sh checks` runs it. Renamed from `test-nav-menu.php` when the Mobile
 * Menu made it a family test rather than one widget's.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/class-walker-nav-menu.php' ) ) {
	fwrite( STDERR, "usage: php test-menu.php <wp-root>\n" );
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

// Translation stubs: l10n.php needs far more of WordPress than this, and what
// is being tested is structure, not wording.
if ( ! function_exists( '__' ) ) {
	function __( $text, $domain = null ) { return $text; }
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

// get_option() is the real one by now — functions.php loads option.php — so it
// is short-circuited rather than replaced.
add_filter( 'pre_option_blog_charset', static function () { return 'UTF-8'; } );

require $wp . '/wp-includes/class-wp-error.php';

if ( ! function_exists( 'is_wp_error' ) ) {
	function is_wp_error( $thing ) { return $thing instanceof WP_Error; }
}

require $wp . '/wp-includes/class-wp-walker.php';
require $wp . '/wp-includes/class-walker-nav-menu.php';

$plugin = dirname( __DIR__, 2 );

require $plugin . '/app/Helper/HookScope.php';
require $plugin . '/app/Modules/NavMenuWalker.php';

// Stubs for the two database-backed functions MenuFns calls.
$GLOBALS['nav_args'] = null;
$GLOBALS['nav_seen'] = null;
$GLOBALS['nav_ret']  = '<ul id="x" class="rnm-list"></ul>';
$GLOBALS['throw']    = false;

function wp_nav_menu( $args = [] ) {
	$GLOBALS['nav_args'] = $args;
	// What the submenu filter says while the call is in flight.
	$GLOBALS['nav_seen'] = apply_filters( 'nav_menu_submenu_css_class', [ 'sub-menu' ], (object) $args, 1 );

	if ( $GLOBALS['throw'] ) {
		throw new RuntimeException( 'a nav_menu_css_class callback blew up' );
	}

	return $GLOBALS['nav_ret'];
}

function wp_get_nav_menus( $args = [] ) {
	return [
		(object) [ 'slug' => 'primary', 'name' => 'Primary', 'term_id' => 4 ],
		(object) [ 'slug' => 'footer', 'name' => 'Footer', 'term_id' => 9 ],
	];
}

require $plugin . '/app/Helper/MenuFns.php';

// -----------------------------------------------------------------------------

$pass = 0;
$fail = 0;
function t( $label, $ok ) {
	global $pass, $fail;
	printf( "  %-64s %s\n", $label, $ok ? 'ok' : 'FAIL' );
	$ok ? $pass++ : $fail++;
}

function hook_hash() {
	$out = '';
	foreach ( $GLOBALS['wp_filter'] as $tag => $hook ) {
		foreach ( $hook->callbacks as $prio => $cbs ) {
			$out .= $tag . '|' . $prio . '|' . count( $cbs ) . ';';
		}
	}
	return md5( $out );
}

/**
 * One menu item, walked.
 *
 * @param bool   $children Whether the item has a submenu.
 * @param string $title    Item title.
 * @param string $icon     Icon markup for the disclosure button.
 * @param bool   $arrows   Whether the walker emits buttons at all.
 */
function walk( bool $children, string $title = 'Shop', string $icon = '', bool $arrows = true ): string {
	$item = (object) [
		'ID'               => 12,
		'title'            => $title,
		'url'              => '/shop/',
		'classes'          => $children ? [ 'menu-item', 'menu-item-has-children' ] : [ 'menu-item' ],
		'target'           => '',
		'attr_title'       => '',
		'xfn'              => '',
		'description'      => '',
		'current'          => false,
		'db_id'            => 12,
		'menu_item_parent' => 0,
		'object_id'        => 3,
		'object'           => 'page',
		'type'             => 'post_type',
		'type_label'       => 'Page',
		'post_parent'      => 0,
		'menu_order'       => 1,
	];

	$args = (object) [
		'before'       => '',
		'after'        => '',
		'link_before'  => '',
		'link_after'   => '',
		'depth'        => 0,
		'walker'       => null,
		'item_spacing' => 'preserve',
	];

	$walker = new RawAddons\Modules\NavMenuWalker( $icon, $arrows );
	// What Walker::display_element() sets immediately before calling start_el.
	$walker->has_children = $children;

	$out = '';
	$walker->start_el( $out, $item, 0, $args, 0 );

	return $out;
}

$before = hook_hash();

// -----------------------------------------------------------------------------
echo "the walker — one button, nothing else touched\n";
// -----------------------------------------------------------------------------

$with = walk( true );
$without = walk( false );

t( 'an item with children gets a disclosure button', 1 === substr_count( $with, 'class="rnm-arrow"' ) );
t( 'an item without children gets none', false === strpos( $without, 'rnm-arrow' ) );
t( 'the button comes after the link, not before', strpos( $with, 'rnm-arrow' ) > strpos( $with, '</a>' ) );
t( 'the <li> is still open — end_el closes it', false === strpos( $with, '</li>' ) );
t( 'arrows off: no button even with children', false === strpos( walk( true, 'Shop', '', false ), 'rnm-arrow' ) );

t( "WordPress's own item classes survive", false !== strpos( $with, 'menu-item-has-children' ) );
t( "WordPress's own item id survives", false !== strpos( $with, 'id="menu-item-12"' ) );
t( 'the link is still a real link to the item URL', false !== strpos( $with, '<a href="/shop/"' ) );

t( 'the button starts closed', false !== strpos( $with, 'aria-expanded="false"' ) );
t( 'the accessible name names the item', false !== strpos( $with, 'Open submenu of Shop' ) );
t( 'both wordings ride along for the script', false !== strpos( $with, 'data-rnm-label-open="Open submenu of Shop"' )
	&& false !== strpos( $with, 'data-rnm-label-close="Close submenu of Shop"' ) );
t( 'no icon chosen: a CSS caret rather than an empty button', false !== strpos( $with, 'rnm-caret' ) );
t( 'an icon is used when there is one', false !== strpos( walk( true, 'Shop', '<i class="fa"></i>' ), '<i class="fa"></i>' ) );

// A menu item title is author-controlled text that lands inside an attribute.
// This is the assertion that caught the real bug: the first version of arrow()
// escaped the *format string* — esc_attr__( 'Open submenu of %s' ), which has
// nothing in it to escape — and then sprintf()'d the raw title into it, so a
// quote in the title closed the attribute and everything after it became
// markup.
$nasty = walk( true, 'Tom\'s "Big" <b>Shop</b>' );

t( 'a quote in a title is encoded, not left to close the attribute',
	false !== strpos( $nasty, '&quot;Big&quot;' )
	&& false === strpos( $nasty, 'of Tom\'s "Big"' ) );
t( 'an apostrophe in a title is encoded too', false !== strpos( $nasty, 'Tom&#039;s' ) );
t( 'tags are stripped from the label rather than nested in it',
	false === strpos( $nasty, '<b>Shop</b></button>' )
	&& false !== strpos( $nasty, 'Big&quot; Shop' ) );
t( 'the visible link text is left exactly as WordPress rendered it',
	false !== strpos( $nasty, '<b>Shop</b></a>' ) );

// -----------------------------------------------------------------------------
echo "\nthe walker — core's filters still fire\n";
// -----------------------------------------------------------------------------

$fired = [];

foreach ( [ 'nav_menu_item_args', 'nav_menu_css_class', 'nav_menu_item_id', 'nav_menu_link_attributes', 'walker_nav_menu_start_el' ] as $tag ) {
	add_filter(
		$tag,
		static function ( $value ) use ( $tag, &$fired ) {
			$fired[ $tag ] = true;
			return $value;
		},
		5
	);
}

// One that actually changes something, so "fired" is not the only evidence.
add_filter(
	'nav_menu_css_class',
	static function ( $classes ) {
		$classes[] = 'from-a-filter';
		return $classes;
	}
);

$filtered = walk( true );

foreach ( [ 'nav_menu_item_args', 'nav_menu_css_class', 'nav_menu_item_id', 'nav_menu_link_attributes', 'walker_nav_menu_start_el' ] as $tag ) {
	t( "core's $tag still fires", ! empty( $fired[ $tag ] ) );
}

t( 'a class added by a filter reaches the markup', false !== strpos( $filtered, 'from-a-filter' ) );
t( 'and the button is still there alongside it', false !== strpos( $filtered, 'rnm-arrow' ) );

// -----------------------------------------------------------------------------
echo "\nMenuFns::render_menu — the scoped submenu class\n";
// -----------------------------------------------------------------------------

$clean = hook_hash();

$html = RawAddons\Helper\MenuFns::render_menu( 'primary', 'rnm-1-list', '<i></i>', true, 2 );
$args = $GLOBALS['nav_args'];

t( 'the submenu class is added while the call is in flight', in_array( 'rnm-submenu', (array) $GLOBALS['nav_seen'], true ) );
t( "…alongside WordPress's own sub-menu class", in_array( 'sub-menu', (array) $GLOBALS['nav_seen'], true ) );
t( 'hook table restored afterwards', hook_hash() === $clean );
t( 'the filter no longer answers', ! in_array( 'rnm-submenu', apply_filters( 'nav_menu_submenu_css_class', [ 'sub-menu' ], (object) [], 1 ), true ) );

t( 'fallback_cb is never wp_page_menu', '__return_empty_string' === ( $args['fallback_cb'] ?? '' ) );
t( 'the markup is returned, not echoed', false === ( $args['echo'] ?? true ) );
t( 'the walker handed over is this plugin\'s', ( $args['walker'] ?? null ) instanceof RawAddons\Modules\NavMenuWalker );
t( 'the list carries the class the stylesheet targets', 'rnm-list' === ( $args['menu_class'] ?? '' ) );
t( 'the list id is the one the toggle points aria-controls at', 'rnm-1-list' === ( $args['menu_id'] ?? '' ) );
t( 'the depth control reaches wp_nav_menu', 2 === ( $args['depth'] ?? null ) );
t( 'no container div of WordPress\'s own', false === ( $args['container'] ?? true ) );
t( 'the rendered markup comes back', $html === $GLOBALS['nav_ret'] );

// No menu chosen: nothing rendered and nothing hooked.
$GLOBALS['nav_args'] = null;
$empty = RawAddons\Helper\MenuFns::render_menu( '', 'x' );
t( 'an empty menu slug renders nothing', '' === $empty );
t( '…and does not call wp_nav_menu at all', null === $GLOBALS['nav_args'] );
t( '…and leaves no filter behind', hook_hash() === $clean );

// wp_nav_menu returning false must not leak into the template.
$GLOBALS['nav_ret'] = false;
t( 'a false from wp_nav_menu becomes an empty string', '' === RawAddons\Helper\MenuFns::render_menu( 'primary', 'x' ) );
$GLOBALS['nav_ret'] = '<ul></ul>';

// A throwing hook must not leave the filter up for the next menu on the page.
$GLOBALS['throw'] = true;
$threw = false;
try {
	RawAddons\Helper\MenuFns::render_menu( 'primary', 'x' );
} catch ( Throwable $e ) {
	$threw = true;
}
$GLOBALS['throw'] = false;
t( 'a throwing hook does not swallow the exception', $threw );
t( 'a throwing hook still leaves the hook table restored', hook_hash() === $clean );

// -----------------------------------------------------------------------------
echo "\nMenuFns::menu_options\n";
// -----------------------------------------------------------------------------

$options = RawAddons\Helper\MenuFns::menu_options();

t( 'menus are keyed by slug, not by term id', array_keys( $options ) === [ 'primary', 'footer' ] );
t( 'and labelled with their names', 'Primary' === ( $options['primary'] ?? '' ) );
t( 'has_menus() agrees', true === RawAddons\Helper\MenuFns::has_menus() );

// -----------------------------------------------------------------------------
echo "\nMenuFieldsTrait — one scope class, both widgets\n";
// -----------------------------------------------------------------------------

// Stand-ins for the Elementor classes the trait names. Only the constants and
// the one static method are needed; nothing here pretends to be Elementor.
if ( ! class_exists( 'Elementor\\Controls_Manager' ) ) {
	eval( 'namespace Elementor; class Controls_Manager {
		const SELECT = "select"; const TEXT = "text"; const NUMBER = "number";
		const SWITCHER = "switcher"; const ICONS = "icons"; const COLOR = "color";
		const SLIDER = "slider"; const DIMENSIONS = "dimensions"; const CHOOSE = "choose";
		const HEADING = "heading"; const RAW_HTML = "raw_html"; const URL = "url";
		const TAB_CONTENT = "content"; const TAB_STYLE = "style";
	}
	class Group_Control_Border { public static function get_type() { return "border"; } }
	class Group_Control_Box_Shadow { public static function get_type() { return "box-shadow"; } }
	class Group_Control_Typography { public static function get_type() { return "typography"; } }' );
}

if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( $text, $domain = null ) { return esc_html( $text ); }
}
if ( ! function_exists( 'admin_url' ) ) {
	function admin_url( $path = '' ) { return 'https://example.com/wp-admin/' . $path; }
}

require $plugin . '/app/Elementor/FieldsTraits/MenuFieldsTrait.php';

/**
 * A recorder standing in for an Elementor widget: it answers the handful of
 * methods the trait calls and keeps what it was given.
 */
class MenuTraitRecorder {
	use RawAddons\Elementor\FieldsTraits\MenuFieldsTrait;

	// The trait's methods are protected, as they should be — a widget calls
	// them on itself. Re-exposing them here is what a stand-in is for.
	public function build() {
		$this->menu_source_controls();
		$this->menu_submenu_controls();
		$this->menu_toggle_controls();
		$this->style_menu_items_section();
		$this->style_menu_submenu_section();
		$this->style_menu_toggle_section();
	}

	public $controls  = [];
	public $sections  = [];
	public $selectors = [];

	public function add_control( $id, $args = [] ) {
		$this->controls[ $id ] = $args;
		foreach ( array_keys( $args['selectors'] ?? [] ) as $sel ) {
			$this->selectors[] = $sel;
		}
	}
	public function add_responsive_control( $id, $args = [] ) { $this->add_control( $id, $args ); }
	public function add_group_control( $type, $args = [] ) {
		$this->controls[ 'group:' . ( $args['name'] ?? $type ) ] = $args;
		if ( ! empty( $args['selector'] ) ) { $this->selectors[] = $args['selector']; }
	}
	public function start_controls_section( $id, $args = [] ) { $this->sections[] = $id; }
	public function end_controls_section() {}
	public function start_controls_tabs( $id ) {}
	public function start_controls_tab( $id, $args = [] ) {}
	public function end_controls_tab() {}
	public function end_controls_tabs() {}
}

$rec = new MenuTraitRecorder();
$rec->build();

t( 'the trait registers something at all', count( $rec->controls ) > 20 );

foreach ( [ 'menu', 'depth', 'aria_label', 'show_arrow', 'arrow_icon',
	'toggle_icon', 'toggle_icon_active', 'toggle_text' ] as $id ) {
	t( "the trait registers '$id'", isset( $rec->controls[ $id ] ) );
}

foreach ( [ 'sec_style_items', 'sec_style_submenu', 'sec_style_toggle' ] as $id ) {
	t( "the trait opens section '$id'", in_array( $id, $rec->sections, true ) );
}

// The contract the extraction exists to keep.
$bad = array_values( array_filter(
	$rec->selectors,
	static function ( $sel ) {
		return 0 !== strpos( $sel, '{{WRAPPER}} .raw-addons-menu-scope' );
	}
) );

t( 'every selector the trait emits is keyed on the family scope class', [] === $bad );

if ( $bad ) {
	foreach ( $bad as $sel ) {
		echo "      stray selector: $sel\n";
	}
}
t( 'no selector names an individual widget',
	false === strpos( implode( ' ', $rec->selectors ), 'raw-addons-nav-menu' )
	&& false === strpos( implode( ' ', $rec->selectors ), 'raw-addons-mobile-menu' ) );
t( 'and there are enough of them to be worth checking', count( $rec->selectors ) > 20 );

// The menu picker defaults to a menu that exists.
$menu = $rec->controls['menu'];
t( 'the menu picker offers the site\'s menus', array_keys( $menu['options'] ) === [ 'primary', 'footer' ] );
t( 'and defaults to one of them', 'primary' === $menu['default'] );

// The style controls that colour the current page use WordPress's classes.
$current = implode( ' ', $rec->selectors );
foreach ( [ 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent' ] as $cls ) {
	t( "the current-page styling uses WordPress's .$cls", false !== strpos( $current, $cls ) );
}

// -----------------------------------------------------------------------------
echo "\nboth widgets carry the scope class the trait and the CSS key on\n";
// -----------------------------------------------------------------------------

// Mobile Menu moved to the pro plugin; Nav Menu stays free.
foreach ( [ 'nav-menu' => $plugin, 'mobile-menu' => dirname( $plugin ) . '/raw-addons-pro' ] as $slug => $root ) {
	$tpl = file_get_contents( $root . "/templates/elementor/$slug/default.php" );
	t( "$slug puts raw-addons-menu-scope on its wrapper", false !== strpos( $tpl, "'raw-addons-menu-scope'" ) );
	t( "$slug renders through MenuFns::render_menu()", false !== strpos( $tpl, 'MenuFns::render_menu(' ) );
	t( "$slug shows the editor notice when there is nothing", false !== strpos( $tpl, 'no_menu_notice()' ) );
}

printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
