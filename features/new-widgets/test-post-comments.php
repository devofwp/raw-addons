<?php
/**
 * Executes the Post Comments widget against core's real `comments_template()`,
 * `Walker_Comment` and `comment_form()`.
 *
 * Three things this widget rests on cannot be checked by reading:
 *
 *   1. **`comments_template()` writes six things and puts none of them back.**
 *      `$wp_query->comments`, `comment_count`, `max_num_comment_pages` and
 *      `comments_by_type`, the global `$overridden_cpage`, and the `cpage`
 *      query var. `Helper\CommentScope` is the undo, and the *only* way to
 *      know it is complete is to run the real function and compare the whole
 *      state before and after — plus a static parse of core's body, below, so
 *      that a WordPress release adding a seventh is caught rather than
 *      silently missed.
 *   2. **The mode is a filter swap, and a filter has to be taken back off.**
 *      `default` points `comments_template` at this plugin's own file through
 *      `HookScope`; if the restore leaked, the *next* widget on the page — or
 *      the theme's own comment section — would render with it too.
 *   3. **`wp_list_comments()` picks its markup from the theme.** Core defaults
 *      `format` to `current_theme_supports( 'html5', 'comment-list' ) ?
 *      'html5' : 'xhtml'`, and the two emit different class names. The bundled
 *      template pins `html5`; the fixture theme below deliberately supports
 *      **neither**, so an unpinned format would produce the xhtml markup and
 *      every style control in the widget would miss.
 *
 * What is core's own here: `comments_template()`, `wp_list_comments()`,
 * `Walker_Comment`, `comment_form()`, `comments_open()`,
 * `get_comments_number()`, `get_comment_author_link()`, `comment_class()`,
 * `get_comment_link()` and the whole `kses` / `formatting` stack. Stubbed: the
 * database layer (`WP_Comment_Query`, `get_post()`, `get_option()` through
 * `pre_option`), the query conditionals, and the handful of link and nonce
 * builders that would reach for `$wpdb`.
 *
 *     php features/new-widgets/test-post-comments.php <wp-root>
 *
 * `dev.sh checks` runs it.
 */

$wp = $argv[1] ?? '';

if ( ! $wp || ! is_file( $wp . '/wp-includes/comment-template.php' ) ) {
	fwrite( STDERR, "usage: php test-post-comments.php <wp-root>\n" );
	exit( 1 );
}

define( 'ABSPATH', $wp . '/' );
define( 'WPINC', 'wp-includes' );
define( 'OBJECT', 'OBJECT' );
define( 'ARRAY_A', 'ARRAY_A' );
define( 'ARRAY_N', 'ARRAY_N' );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'DAY_IN_SECONDS', 86400 );

// comment_form() builds its action URL from the request.
$_SERVER['REQUEST_URI']     = '/a-page/';
$_SERVER['HTTP_HOST']       = 'example.test';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';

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
if ( ! function_exists( '_e' ) ) {
	function _e( $text, $domain = null ) { echo $text; }
}
if ( ! function_exists( 'esc_html_e' ) ) {
	function esc_html_e( $text, $domain = null ) { echo esc_html( $text ); }
}
if ( ! function_exists( 'esc_attr_e' ) ) {
	function esc_attr_e( $text, $domain = null ) { echo esc_attr( $text ); }
}

require $wp . '/wp-includes/plugin.php';
require $wp . '/wp-includes/functions.php';
require $wp . '/wp-includes/compat.php';
require $wp . '/wp-includes/utf8.php';
require $wp . '/wp-includes/formatting.php';
require $wp . '/wp-includes/kses.php';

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

// -----------------------------------------------------------------------------
// The request, as far as the code under test can see it.
// -----------------------------------------------------------------------------

final class WP_Post {
	public $ID             = 0;
	public $post_title     = '';
	public $post_type      = 'post';
	public $post_status    = 'publish';
	public $post_author    = 1;
	public $post_password  = '';
	public $comment_status = 'open';
	public $comment_count  = 0;
	public $post_date      = '2026-01-01 09:00:00';
	public $post_date_gmt  = '2026-01-01 09:00:00';

	public function __construct( array $fields = [] ) {
		foreach ( $fields as $k => $v ) {
			$this->$k = $v;
		}
	}
}

final class WP_Comment {
	public $comment_ID           = 0;
	public $comment_post_ID      = 0;
	public $comment_parent       = 0;
	public $comment_approved     = '1';
	public $comment_author       = '';
	public $comment_author_email = '';
	public $comment_author_url   = '';
	public $comment_content      = '';
	public $comment_type         = 'comment';
	public $comment_date         = '2026-01-02 10:00:00';
	public $comment_date_gmt     = '2026-01-02 10:00:00';
	public $user_id              = 0;

	/** @var WP_Comment[] */
	public $kids = [];

	public function __construct( array $fields = [] ) {
		foreach ( $fields as $k => $v ) {
			$this->$k = $v;
		}
	}

	public function get_children( $args = [] ) {
		$out = [];

		foreach ( $this->kids as $kid ) {
			$out[] = $kid;
			foreach ( $kid->get_children() as $grandkid ) {
				$out[] = $grandkid;
			}
		}

		return $out;
	}
}

/**
 * The database layer, stubbed.
 *
 * `comments_template()` is core's own all the way down to this one `new`; it
 * is what would otherwise need `$wpdb`. The arguments it was built with are
 * recorded, because *those* are core's decision and the test asserts on them.
 */
final class WP_Comment_Query {
	public $comments      = [];
	public $max_num_pages = 1;

	public function __construct( $args = '' ) {
		$GLOBALS['R']['comment_query_args'][] = $args;

		$this->comments      = $GLOBALS['R']['comments'];
		$this->max_num_pages = $GLOBALS['R']['max_comment_pages'];
	}

	public function query( $args = [] ) {
		$GLOBALS['R']['comment_query_args'][] = $args;

		return count( $GLOBALS['R']['comments'] );
	}
}

final class Fake_User {
	public $ID           = 0;
	public $display_name = '';
	public $user_url     = '';
	public $user_email   = '';

	public function exists() { return $this->ID > 0; }
}

/** A fake theme, so `theme` mode has a real comments.php to include. */
$GLOBALS['THEME_DIR'] = sys_get_temp_dir() . '/rawtest-theme-' . getmypid();
@mkdir( $GLOBALS['THEME_DIR'], 0777, true );
file_put_contents( $GLOBALS['THEME_DIR'] . '/comments.php', "<?php echo '<div class=\"theme-comments\">THEME TEMPLATE</div>';" );
register_shutdown_function(
	static function () {
		@unlink( $GLOBALS['THEME_DIR'] . '/comments.php' );
		@rmdir( $GLOBALS['THEME_DIR'] );
	}
);

function reset_request() {
	$parent = new WP_Comment(
		[
			'comment_ID'         => 1,
			'comment_post_ID'    => 10,
			'comment_author'     => 'Ada Lovelace',
			'comment_author_url' => 'https://ada.example.test/',
			'comment_content'    => 'The first comment.',
		]
	);
	$reply  = new WP_Comment(
		[
			'comment_ID'      => 2,
			'comment_post_ID' => 10,
			'comment_parent'  => 1,
			'comment_author'  => 'Bob',
			'comment_content' => 'A threaded reply.',
		]
	);
	$ping   = new WP_Comment(
		[
			'comment_ID'      => 3,
			'comment_post_ID' => 10,
			'comment_author'  => 'Another Site',
			'comment_content' => 'A pingback.',
			'comment_type'    => 'pingback',
		]
	);

	$parent->kids = [ $reply ];

	$GLOBALS['POSTS'] = [
		// Open, three comments (one of them a pingback).
		10 => new WP_Post( [ 'ID' => 10, 'post_title' => 'The Post', 'comment_count' => 3 ] ),
		// Closed, but has comments already.
		11 => new WP_Post( [ 'ID' => 11, 'post_title' => 'Closed Post', 'comment_status' => 'closed', 'comment_count' => 3 ] ),
		// Closed and empty: nothing to show at all.
		12 => new WP_Post( [ 'ID' => 12, 'post_title' => 'Quiet Post', 'comment_status' => 'closed', 'comment_count' => 0 ] ),
		// Open and empty: the form, and nothing else.
		13 => new WP_Post( [ 'ID' => 13, 'post_title' => 'New Post', 'comment_count' => 0 ] ),
		// Password protected.
		14 => new WP_Post( [ 'ID' => 14, 'post_title' => 'Secret', 'post_password' => 'hunter2', 'comment_count' => 3 ] ),
	];

	$GLOBALS['R'] = [
		'comments'           => [ $parent, $reply, $ping ],
		'max_comment_pages'  => 1,
		'comment_query_args' => [],
		'in_loop'            => false,
		'singular'           => true,
		'queried'            => null,
		'can_read'           => true,
		'enqueued'           => [],
		'html5'              => false,
		'password_posts'     => [ 14 ],
		'options'            => [
			'thread_comments'       => 1,
			'thread_comments_depth' => 5,
			'page_comments'         => 0,
			'comments_per_page'     => 50,
			'comment_order'         => 'asc',
			'default_comments_page' => 'oldest',
			'require_name_email'    => 1,
			'show_avatars'          => 1,
			'comment_registration'  => 0,
			'blog_charset'          => 'UTF-8',
			'timezone_string'       => 'UTC',
			'gmt_offset'            => 0,
			'date_format'           => 'j F Y',
			'time_format'           => 'g:i a',
			'close_comments_for_old_posts' => 0,
		],
	];

	$GLOBALS['QV']               = [];
	$GLOBALS['post']             = null;
	$GLOBALS['comment']          = null;
	$GLOBALS['withcomments']     = null;
	$GLOBALS['overridden_cpage'] = null;
	$GLOBALS['CURRENT_USER']     = new Fake_User();
	$GLOBALS['wp_query']         = new WP_Query();

	\Elementor\Plugin::$instance->editor->edit = false;
}

/** Enough WP_Query for comments_template() to write to. */
final class WP_Query {
	public $comments              = [];
	public $comment_count         = 0;
	public $max_num_comment_pages = 0;
	public $comments_by_type      = [];
}

// get_option() is core's own and would go looking for $wpdb; `pre_option` is
// the documented short circuit, and the one HookScope::option() pulls.
add_filter(
	'pre_option',
	static function ( $pre, $option ) {
		return $GLOBALS['R']['options'][ $option ] ?? '';
	},
	10,
	2
);

// Core's own bodies, from files that do not load standalone.
function absint( $maybeint ) { return abs( (int) $maybeint ); }
function is_admin() { return false; }
function is_wp_error( $thing ) { return false; }
function in_the_loop() { return $GLOBALS['R']['in_loop']; }
function is_single( $p = '' ) { return $GLOBALS['R']['singular']; }
function is_page( $p = '' ) { return false; }
function is_singular( $types = '' ) { return $GLOBALS['R']['singular']; }
function is_comment_feed() { return false; }
function get_queried_object() { return $GLOBALS['R']['queried'] ? $GLOBALS['POSTS'][ $GLOBALS['R']['queried'] ] : null; }
function get_queried_object_id() { return (int) $GLOBALS['R']['queried']; }
function current_user_can( $cap, ...$args ) { return false; }
function is_user_logged_in() { return $GLOBALS['CURRENT_USER']->ID > 0; }
function get_current_user_id() { return $GLOBALS['CURRENT_USER']->ID; }
function wp_get_current_user() { return $GLOBALS['CURRENT_USER']; }
function wp_get_current_commenter() { return [ 'comment_author' => '', 'comment_author_email' => '', 'comment_author_url' => '' ]; }
function wp_get_unapproved_comment_author_email() { return ''; }
function current_theme_supports( $feature, ...$args ) { return $GLOBALS['R']['html5']; }
function get_query_var( $var, $default = '' ) { return $GLOBALS['QV'][ $var ] ?? $default; }
function set_query_var( $var, $value ) { $GLOBALS['QV'][ $var ] = $value; }
function setup_postdata( $post ) { return true; }
function wp_reset_postdata() {}
function home_url( $path = '', $scheme = null ) { return 'https://example.test/' . ltrim( (string) $path, '/' ); }
function site_url( $path = '', $scheme = null ) { return 'https://example.test' . $path; }
function admin_url( $path = '', $scheme = 'admin' ) { return 'https://example.test/wp-admin/' . $path; }
function get_permalink( $post = 0 ) { return 'https://example.test/?p=' . ( is_object( $post ) ? $post->ID : 10 ); }
function get_the_title( $post = 0 ) { $post = get_post( $post ); return $post ? $post->post_title : ''; }
function get_the_ID() { return (int) ( $GLOBALS['post']->ID ?? 0 ); }
function wp_is_internal_link( $link ) { return 0 === strpos( (string) $link, 'https://example.test' ); }
function wp_login_url( $redirect = '' ) { return 'https://example.test/wp-login.php'; }
function wp_logout_url( $redirect = '' ) { return 'https://example.test/wp-login.php?action=logout'; }
function get_edit_user_link( $id = null ) { return ''; }
function get_privacy_policy_url() { return ''; }
function edit_comment_link( $text = null, $before = '', $after = '' ) {}
function wp_create_nonce( $action = -1 ) { return 'nonce'; }
function wp_required_field_indicator() { return '<span class="required">*</span>'; }
/** comment.php's, verbatim in behaviour: split a flat list by comment_type. */
function separate_comments( &$comments ) {
	$types = [ 'comment' => [], 'trackback' => [], 'pingback' => [], 'pings' => [] ];

	foreach ( $comments as $i => $comment ) {
		$type = '' === $comment->comment_type ? 'comment' : $comment->comment_type;
		$types[ $type ][] = &$comments[ $i ];

		if ( 'trackback' === $type || 'pingback' === $type ) {
			$types['pings'][] = &$comments[ $i ];
		}
	}

	foreach ( $types as $type => $list ) {
		if ( ! $list ) {
			unset( $types[ $type ] );
		}
	}

	return $types;
}
function wp_required_field_message() { return '<p class="required-field-message">Required fields are marked *</p>'; }

/**
 * `link-template.php` does not load standalone, so this is core's shape rather
 * than core's code: the early return off a singular page, and nothing at all
 * below two pages. Both of those are asserted against core's real source at
 * the bottom of this file.
 */
function paginate_comments_links( $args = [] ) {
	if ( ! is_singular() ) {
		return;
	}

	$max  = (int) $GLOBALS['wp_query']->max_num_comment_pages;
	$html = $max > 1 ? '<ul class="page-numbers"><li><a class="page-numbers" href="#">1</a></li></ul>' : '';

	if ( empty( $args['echo'] ) ) {
		return $html;
	}

	echo $html; // phpcs:ignore
}
function get_avatar( $id_or_email, $size = 96, $default_value = '', $alt = '', $args = null ) {
	$GLOBALS['R']['avatar_sizes'][] = (int) $size;

	return "<img class='avatar avatar-" . (int) $size . " photo' alt='' />";
}
function wp_enqueue_script( $handle, ...$rest ) { $GLOBALS['R']['enqueued'][] = $handle; }
function post_password_required( $post = null ) {
	$post = get_post( $post );

	return $post && in_array( (int) $post->ID, $GLOBALS['R']['password_posts'], true );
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

function get_comment( $comment = null, $output = OBJECT ) {
	if ( $comment instanceof WP_Comment ) {
		return $comment;
	}

	return $GLOBALS['comment'] ?? null;
}

$GLOBALS['wp_rewrite'] = new class() {
	public $comments_pagination_base = 'comment-page';
	public function using_permalinks() { return false; }
	public function get_author_permastruct() { return ''; }
};

require $wp . '/wp-includes/class-wp-walker.php';
require $wp . '/wp-includes/class-walker-comment.php';
require $wp . '/wp-includes/comment-template.php';

// comments_template() builds the theme path out of these; wp_set_template_globals()
// sets them on `setup_theme` on a real request.
$GLOBALS['wp_stylesheet_path'] = $GLOBALS['THEME_DIR'];
$GLOBALS['wp_template_path']   = $GLOBALS['THEME_DIR'];

eval( 'namespace Elementor; class Plugin { public static $instance; }' );
\Elementor\Plugin::$instance = (object) [
	'editor' => new class() {
		public $edit = false;
		public function is_edit_mode() { return $this->edit; }
	},
];

$plugin = dirname( __DIR__, 2 );
$pro    = dirname( $plugin ) . '/raw-addons-pro'; // widget, default template and SCSS moved to pro; comments.php stays

define( 'RAW_ADDONS_BASE_DIR', $plugin . '/' );

require $plugin . '/app/Helper/HookScope.php';
require $plugin . '/app/Helper/CommentScope.php';
require $plugin . '/app/Helper/LinkFns.php';
require $plugin . '/app/Helper/PostFns.php';
require $plugin . '/app/Helper/PostCommentsFns.php';

use RawAddons\Helper\CommentScope;
use RawAddons\Helper\PostCommentsFns;

// -----------------------------------------------------------------------------

$pass = 0;
$fail = 0;
function t( $label, $ok ) {
	global $pass, $fail;
	printf( "  %-78s %s\n", $label, $ok ? 'ok' : 'FAIL' );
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

/** Everything CommentScope promises to put back, as one comparable value. */
function comment_state(): string {
	$q = $GLOBALS['wp_query'];

	return wp_json_encode(
		[
			'withcomments' => $GLOBALS['withcomments'],
			'overridden'   => $GLOBALS['overridden_cpage'],
			'cpage'        => get_query_var( 'cpage' ),
			'comments'     => array_map( static function ( $c ) { return $c->comment_ID; }, (array) $q->comments ),
			'count'        => $q->comment_count,
			'max_pages'    => $q->max_num_comment_pages,
			'by_type'      => $q->comments_by_type,
		]
	);
}

/** The widget's settings, with its own defaults filled in. */
function settings( array $extra = [] ): array {
	return array_merge(
		[
			'show_title'      => 'yes',
			'title_tag'       => 'h3',
			'title_label'     => '',
			'avatar_size'     => 48,
			'comment_type'    => 'all',
			'show_pagination' => 'yes',
			'show_closed'     => 'yes',
			'closed_text'     => 'Comments are closed.',
			'show_form'       => 'yes',
			'form_title'      => '',
			'form_submit'     => '',
		],
		$extra
	);
}

/** The bundled template, rendered for one post. */
function render_post( int $id, array $extra = [], string $mode = 'default' ): string {
	$GLOBALS['R']['avatar_sizes'] = [];

	return PostCommentsFns::render( $GLOBALS['POSTS'][ $id ], $mode, settings( $extra ) );
}

/** The widget template, which resolves the post and prints the notices. */
function render_widget( array $settings = [] ): string {
	$defaults = array_merge(
		[
			'post_source'     => 'current',
			'post_id'         => '',
			'comments_source' => 'default',
		],
		settings()
	);

	extract( array_merge( $defaults, $settings ) ); // phpcs:ignore
	ob_start();
	include dirname( __DIR__, 3 ) . '/raw-addons-pro/templates/elementor/post-comments/default.php';

	return (string) ob_get_clean();
}

// -----------------------------------------------------------------------------
echo "CommentScope: everything comments_template() writes, put back\n";
// -----------------------------------------------------------------------------

reset_request();
$before_hooks = hook_hash();
$GLOBALS['withcomments']     = null;
$GLOBALS['overridden_cpage'] = null;
set_query_var( 'cpage', 3 );
$GLOBALS['wp_query']->comments              = [ new WP_Comment( [ 'comment_ID' => 99 ] ) ];
$GLOBALS['wp_query']->comment_count         = 1;
$GLOBALS['wp_query']->max_num_comment_pages = 7;
$GLOBALS['wp_query']->comments_by_type      = [ 'comment' => [] ];

$page_state = comment_state();

$returned = CommentScope::around(
	static function () {
		// Everything comments_template() would do to this page's state.
		$GLOBALS['overridden_cpage']                = true;
		$GLOBALS['wp_query']->comments              = [];
		$GLOBALS['wp_query']->comment_count         = 0;
		$GLOBALS['wp_query']->max_num_comment_pages = 1;
		$GLOBALS['wp_query']->comments_by_type      = [ 'pingback' => [] ];
		set_query_var( 'cpage', 1 );

		return 'the callback ran';
	}
);

t( 'the callback\'s return value is handed back', 'the callback ran' === $returned );
t( 'every global comments_template() writes is put back', $page_state === comment_state() );
t( 'and the hook table is byte-identical', $before_hooks === hook_hash() );

reset_request();
$inside = null;
CommentScope::around(
	static function () use ( &$inside ) {
		$inside = $GLOBALS['withcomments'];
	}
);
t( '$withcomments is true inside — comments_template() returns early without it', true === $inside );
t( '…and null again afterwards, as it was found', null === $GLOBALS['withcomments'] );

reset_request();
set_query_var( 'cpage', 4 );
$page_state = comment_state();

try {
	CommentScope::around(
		static function () {
			$GLOBALS['wp_query']->comments = [ 'wrecked' ];
			set_query_var( 'cpage', 9 );

			throw new RuntimeException( 'a comments_array callback threw' );
		}
	);
} catch ( RuntimeException $e ) {
	$caught = true;
}

t( 'a throwing callback still restores everything', ! empty( $caught ) && $page_state === comment_state() );

// Two comment widgets on one page, nested inside each other's render.
reset_request();
$page_state = comment_state();
CommentScope::around(
	static function () {
		$GLOBALS['wp_query']->comment_count = 5;

		CommentScope::around(
			static function () {
				$GLOBALS['wp_query']->comment_count = 9;
			}
		);

		return $GLOBALS['wp_query']->comment_count;
	}
);
t( 'nested scopes each restore to what they found', $page_state === comment_state() );

// -----------------------------------------------------------------------------
echo "\nthe extraction: the product reviews path still restores the same things\n";
// -----------------------------------------------------------------------------

require $plugin . '/app/Helper/WooFns.php';

reset_request();
set_query_var( 'cpage', 2 );
$GLOBALS['wp_query']->comment_count = 4;
$page_state                         = comment_state();
$prev_post                          = $GLOBALS['post'] = $GLOBALS['POSTS'][11];

$fake_product = new class() {
	public function get_id() { return 10; }
};

\RawAddons\Helper\WooFns::with_product_comments(
	$fake_product,
	static function () {
		$GLOBALS['wp_query']->comment_count = 0;
		set_query_var( 'cpage', 1 );
		$GLOBALS['overridden_cpage'] = true;
	}
);

t( 'WooFns::with_product_comments() restores the same state through CommentScope', $page_state === comment_state() );
t( '…and still puts the global post back itself', $prev_post === $GLOBALS['post'] );
t( '…and the global product', null === ( $GLOBALS['product'] ?? null ) );

// -----------------------------------------------------------------------------
echo "\nthe mode is a filter swap, and the filter comes back off\n";
// -----------------------------------------------------------------------------

reset_request();
$before_hooks = hook_hash();

$out = render_post( 10 );
t( 'default mode includes this plugin\'s own template', has( $out, 'raw-addons-post-comments' ) && ! has( $out, 'THEME TEMPLATE' ) );
t( '…and the comments_template filter is taken back off afterwards', $before_hooks === hook_hash() );

$out = render_post( 10, [], 'theme' );
t( 'theme mode includes the theme\'s comments.php', has( $out, 'THEME TEMPLATE' ) && ! has( $out, 'raw-addons-post-comments' ) );

t( 'an unknown mode falls back to this widget\'s own template', has( render_post( 10, [], 'nonsense' ), 'raw-addons-post-comments' ) );

// A comment plugin hooking comments_template at the default priority: it wins
// in theme mode, which is the reason that mode exists, and loses in default
// mode, which is the reason to choose the other one.
reset_request();
add_filter( 'comments_template', static function () { return $GLOBALS['THEME_DIR'] . '/comments.php'; }, 10 );
t( 'a comment plugin at priority 10 wins in theme mode', has( render_post( 10, [], 'theme' ), 'THEME TEMPLATE' ) );
t( '…and loses to this widget\'s own layout in default mode', has( render_post( 10 ), 'raw-addons-post-comments' ) );
remove_all_filters( 'comments_template' );

// The priority is what does that work, not the insertion order: a plugin
// hooked *later* than 10 would win a tie, and one hooked at 10 only loses
// because this filter is added per render, after everything on `init`.
reset_request();
add_filter( 'comments_template', static function () { return $GLOBALS['THEME_DIR'] . '/comments.php'; }, 15 );
t( '…and so does one hooked later than the default priority', has( render_post( 10 ), 'raw-addons-post-comments' ) );
remove_all_filters( 'comments_template' );

reset_request();
render_post( 10 );
t( 'the template arguments are cleared after the call', '' === PostCommentsFns::arg( 'title_tag' ) );
t( '…and the switch reader falls back to its default', PostCommentsFns::on( 'show_title', true ) && ! PostCommentsFns::on( 'show_title' ) );

$depth = ob_get_level();
render_post( 10 );
t( 'the output buffer is balanced afterwards', $depth === ob_get_level() );

// -----------------------------------------------------------------------------
echo "\nthe list: core's own walker, and the format this widget pins\n";
// -----------------------------------------------------------------------------

reset_request();
$out = render_post( 10 );

// The fixture theme supports nothing. Core would default `format` to 'xhtml'
// here, which emits <div class="comment-body"> and
// <div class="comment-meta commentmetadata"> — different class names from the
// ones every style control in this widget targets.
t( 'the theme fixture supports no html5, so an unpinned format would be xhtml', ! current_theme_supports( 'html5', 'comment-list' ) );
t( 'the html5 markup is emitted anyway — the template pins the format', has( $out, '<article id="div-comment-1" class="comment-body">' ) );
t( '…with the class names the style controls target', has( $out, 'class="comment-meta"' ) && has( $out, 'class="comment-metadata"' ) && has( $out, 'class="comment-content"' ) );
t( '…and not the xhtml ones', ! has( $out, 'commentmetadata' ) );

t( 'core\'s comment_class() classes survive', has( $out, 'class="comment even thread-even depth-1 parent"' ) );
t( 'the author link is core\'s get_comment_author_link()', has( $out, '<b class="fn"><a href="https://ada.example.test/"' ) );
t( 'a threaded reply is nested in core\'s own <ol class="children">', has( $out, '<ol class="children">' ) );
t( 'the list is wrapped in this widget\'s <ol>, which the walker\'s <li>s need', has( $out, '<ol class="rpcm-list comment-list">' ) );

t( 'the avatar size reaches get_avatar(), not only the CSS', in_array( 48, $GLOBALS['R']['avatar_sizes'], true ) );
render_post( 10, [ 'avatar_size' => 96 ] );
t( '…and follows the control', in_array( 96, $GLOBALS['R']['avatar_sizes'], true ) );
$out = render_post( 10, [ 'avatar_size' => 0 ] );
t( 'avatar size 0 renders no avatar at all', ! has( $out, 'class=\'avatar' ) );

$out = render_post( 10 );
// short_ping => true, so core's walker prints "Pingback: <author link>" rather
// than the pingback's body — which is the compact form a theme would use.
t( 'pingbacks are shown by default', has( $out, 'pingback' ) && has( $out, 'Another Site' ) );
$out = render_post( 10, [ 'comment_type' => 'comment' ] );
t( 'Comments only leaves the pingback out', ! has( $out, 'Another Site' ) && has( $out, 'The first comment' ) );

// comments_array is the filter every comment plugin uses to reorder or filter
// the list; it fires inside comments_template(), so it has to reach the widget.
reset_request();
add_filter( 'comments_array', static function ( $comments ) { return array_slice( $comments, 0, 1 ); } );
$out = render_post( 10 );
t( 'core\'s comments_array filter reaches the widget', has( $out, 'The first comment' ) && ! has( $out, 'A threaded reply' ) );
remove_all_filters( 'comments_array' );

// -----------------------------------------------------------------------------
echo "\nthe heading, the closed notice and the form\n";
// -----------------------------------------------------------------------------

reset_request();
$out = render_post( 10 );
t( 'the heading counts the post\'s comments', has( $out, '<h3 class="rpcm-title">3 Comments</h3>' ) );
t( 'the heading tag follows the control', has( render_post( 10, [ 'title_tag' => 'h2' ] ), '<h2 class="rpcm-title">' ) );
t( 'a tag outside the whitelist falls back to h3', has( render_post( 10, [ 'title_tag' => 'script' ] ), '<h3 class="rpcm-title">' ) );
t( 'a custom wording, with %s standing for the number', has( render_post( 10, [ 'title_label' => 'Join the %s replies' ] ), '>Join the 3 replies<' ) );
// sprintf() would throw on this; str_replace() does not.
t( 'a stray % in the wording does not blow up', has( render_post( 10, [ 'title_label' => '100% of %s' ] ), '>100% of 3<' ) );
t( 'the heading is escaped', has( render_post( 10, [ 'title_label' => '<b>%s</b>' ] ), '&lt;b&gt;3&lt;/b&gt;' ) );
t( 'no heading when the switch is off', ! has( render_post( 10, [ 'show_title' => '' ] ), 'rpcm-title' ) );
// A heading saying "0 Comments" over an empty list is noise.
t( 'no heading on a post with no comments', ! has( render_post( 13 ), 'rpcm-title' ) );
t( 'and no list either', ! has( render_post( 13 ), 'rpcm-list' ) );
t( 'the singular wording', '1 Comment' === PostCommentsFns::title_text( new WP_Post( [ 'ID' => 20, 'comment_count' => 1 ] ) ) );

reset_request();
$out = render_post( 11 );
t( 'a closed post still shows the comments it has', has( $out, 'The first comment' ) );
t( '…with the closed notice', has( $out, '<p class="rpcm-closed">Comments are closed.</p>' ) );
t( '…and comment_form() prints nothing of its own', ! has( $out, 'class="comment-form"' ) );
t( 'the closed wording follows the control', has( render_post( 11, [ 'closed_text' => 'No more, thanks.' ] ), '>No more, thanks.<' ) );
t( 'no closed notice when the switch is off', ! has( render_post( 11, [ 'show_closed' => '' ] ), 'rpcm-closed' ) );
// A post that never took a comment has not "closed" anything, and the widget
// template refuses it outright — but the helper is callable on its own.
$out = render_post( 12 );
t( 'a closed post with no comments announces nothing', ! has( $out, 'rpcm-closed' ) );
t( '…no list and no form either', ! has( $out, 'rpcm-list' ) && ! has( $out, 'class="comment-form"' ) );

reset_request();
$out = render_post( 10 );
t( 'the form is core\'s comment_form()', has( $out, 'id="commentform"' ) && has( $out, 'class="comment-form"' ) );
t( 'the submit button carries this widget\'s class beside core\'s', has( $out, 'class="submit rpcm-submit"' ) );
t( 'the form heading follows the control', has( render_post( 10, [ 'form_title' => 'Say something' ] ), '>Say something ' ) );
t( 'the submit wording follows the control', has( render_post( 10, [ 'form_submit' => 'Send it' ] ), 'value="Send it"' ) );
t( 'WordPress\'s own wording when the controls are empty', has( $out, 'Leave a Reply' ) );
t( 'no form when the switch is off', ! has( render_post( 10, [ 'show_form' => '' ] ), 'comment-form' ) );

// comment_form_defaults is where a captcha or a consent field comes from, so it
// has to survive the three arguments this widget passes.
reset_request();
add_filter(
	'comment_form_defaults',
	static function ( $defaults ) {
		$defaults['comment_notes_after'] = '<p class="a-plugin">FROM A PLUGIN</p>';

		return $defaults;
	}
);
t( 'a plugin\'s comment_form_defaults filter still reaches the form', has( render_post( 10 ), 'FROM A PLUGIN' ) );
remove_all_filters( 'comment_form_defaults' );

// -----------------------------------------------------------------------------
echo "\npagination, the reply script, and the password case\n";
// -----------------------------------------------------------------------------

reset_request();
$GLOBALS['R']['max_comment_pages']       = 3;
$GLOBALS['R']['options']['page_comments'] = 1;
$out                                      = render_post( 10 );
t( 'pagination renders when the site pages its comments', has( $out, 'class="rpcm-pagination"' ) );
t( '…in its own nav, with a label', has( $out, 'aria-label="Comments navigation"' ) );

// paginate_comments_links() asks the *main* query, not the post we stood up —
// in a template part on an archive it silently renders nothing, so the widget
// asks first rather than leaving an empty <nav> behind.
$GLOBALS['R']['singular'] = false;
t( 'off a singular page there is no empty pagination wrapper', ! has( render_post( 10 ), 'rpcm-pagination' ) );
$GLOBALS['R']['singular'] = true;
t( 'no pagination when the switch is off', ! has( render_post( 10, [ 'show_pagination' => '' ] ), 'rpcm-pagination' ) );

reset_request();
render_post( 10 );
t( 'the reply script is enqueued when threading is on and comments are open', in_array( 'comment-reply', $GLOBALS['R']['enqueued'], true ) );

reset_request();
render_post( 11 );
t( '…and not on a closed post, which has nothing to reply to', ! in_array( 'comment-reply', $GLOBALS['R']['enqueued'], true ) );

reset_request();
$GLOBALS['R']['options']['thread_comments'] = 0;
render_post( 10 );
t( '…nor when the site does not thread comments', ! in_array( 'comment-reply', $GLOBALS['R']['enqueued'], true ) );

// Core's comments_template() does not check the password — the theme's
// comments.php is what usually does — so a widget that skipped it would
// publish the replies to a post nobody may read.
reset_request();
$out = render_post( 14 );
t( 'a password-protected post renders nothing at all', '' === $out );
t( '…and comments_template() is never reached for it', ! $GLOBALS['R']['comment_query_args'] );

// -----------------------------------------------------------------------------
echo "\nthe widget template: which post, and the notices\n";
// -----------------------------------------------------------------------------

reset_request();
t( 'no post, no output on the frontend', '' === trim( render_widget() ) );

\Elementor\Plugin::$instance->editor->edit = true;
t( 'no post, an editor notice', has( render_widget(), 'raw-addons-post-notice' ) );
t( 'a post with no comments and none accepted says so in the editor', has( render_widget( [ 'post_source' => 'manual', 'post_id' => '12' ] ), 'not accepting them' ) );
t( 'a password-protected post says which it is', has( render_widget( [ 'post_source' => 'manual', 'post_id' => '14' ] ), 'password protected' ) );
\Elementor\Plugin::$instance->editor->edit = false;
t( 'and nothing at all on the frontend for either', '' === trim( render_widget( [ 'post_source' => 'manual', 'post_id' => '12' ] ) ) );

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
$out                     = render_widget();
t( 'the loop post\'s comments are what render', has( $out, 'The first comment' ) );
t( 'the widget template adds no wrapper of its own around them', 0 === strpos( trim( $out ), '<div id="comments"' ) );

reset_request();
$GLOBALS['R']['in_loop'] = true;
$GLOBALS['post']         = $GLOBALS['POSTS'][10];
$state                   = comment_state();
render_widget();
t( 'a full widget render leaves the page\'s own comment state alone', $state === comment_state() );
t( '…and the global post where it found it', 10 === ( $GLOBALS['post']->ID ?? 0 ) );

t( 'has_anything(): open and empty is something — the form', PostCommentsFns::has_anything( $GLOBALS['POSTS'][13] ) );
t( 'has_anything(): closed with comments is something', PostCommentsFns::has_anything( $GLOBALS['POSTS'][11] ) );
t( 'has_anything(): closed and empty is nothing', ! PostCommentsFns::has_anything( $GLOBALS['POSTS'][12] ) );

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

$widget   = php_code( $pro . '/app/Elementor/Widgets/PostComments.php' ) . php_code( $plugin . '/app/Elementor/FieldsTraits/PostSourceTrait.php' );
$tpl      = php_code( $pro . '/templates/elementor/post-comments/default.php' );
$bundled  = php_code( $plugin . '/templates/elementor/post-comments/comments.php' );
$helper   = php_code( $plugin . '/app/Helper/PostCommentsFns.php' );
$scope    = php_code( $plugin . '/app/Helper/CommentScope.php' );
$woo      = php_code( $plugin . '/app/Helper/WooFns.php' );
$scss     = scss_code( $pro . '/src/sass/blocks/_post-comments.scss' );

/** Option keys of one control, read from the widget source. */
function control_options( string $src, string $id ): array {
	if ( ! preg_match( "/add_(?:responsive_)?control\(\s*'" . preg_quote( $id, '/' ) . "'.*?'options'\s*=>\s*\[(.*?)\n\t{4}\]/s", $src, $m ) ) {
		return [];
	}
	preg_match_all( "/^\t{5}'([a-z0-9_]+)'\s*=>/m", $m[1], $k );
	return $k[1];
}

t( 'comments_source options === PostCommentsFns::MODES', control_options( $widget, 'comments_source' ) === PostCommentsFns::MODES );

preg_match( "/\\\$rpcm_tags\s*=\s*\[(.*?)\];/s", $bundled, $m );
preg_match_all( "/'([a-z0-9]+)'/", $m[1] ?? '', $tags );
t( 'the bundled template\'s tag whitelist === the title_tag control\'s options', ( $tags[1] ?? [] ) === control_options( $widget, 'title_tag' ) );

preg_match_all( "/add_(?:responsive_)?control\(\s*'([a-z0-9_]+)'/", $widget, $ids );
preg_match_all( '/\$(?!rpcm_)([a-z_]+)\s*\?\?/', $tpl, $read );
$missing = array_diff( array_unique( $read[1] ), $ids[1] );
t( 'every setting the widget template reads is a registered control' . ( $missing ? ' [' . implode( ',', $missing ) . ']' : '' ), ! $missing && $read[1] );

// The bundled template reads through arg()/on(), so the contract is between
// those keys and what the widget template forwards.
preg_match_all( "/PostCommentsFns::(?:arg|on)\(\s*'([a-z0-9_]+)'/", $bundled, $keys );
// Only the array handed to PostCommentsFns::render(), not the one handed to
// PostFns::resolve_post() a few lines above it — they sit at the same
// indentation, and a blanket match reported the post source as unread.
preg_match( '/PostCommentsFns::render\((.*?)\n\);/s', $tpl, $call );
preg_match_all( "/'([a-z0-9_]+)'\s*=>/", $call[1] ?? '', $forwarded );
$unforwarded = array_diff( array_unique( $keys[1] ), $forwarded[1] );
t( 'every key the bundled template reads is forwarded to it' . ( $unforwarded ? ' [' . implode( ',', $unforwarded ) . ']' : '' ), ! $unforwarded && $keys[1] );
$unread = array_diff( $forwarded[1], array_unique( $keys[1] ) );
t( 'and nothing is forwarded that nothing reads' . ( $unread ? ' [' . implode( ',', $unread ) . ']' : '' ), ! $unread );

preg_match_all( '/--rpcm-[a-z-]+/', $widget, $emitted );
preg_match_all( '/(--rpcm-[a-z-]+)\s*:/', $scss, $defaulted );
preg_match_all( '/var\((--rpcm-[a-z-]+)\)/', $scss, $consumed );
$emitted   = array_values( array_unique( $emitted[0] ) );
$defaulted = array_values( array_unique( $defaulted[1] ) );
$consumed  = array_values( array_unique( $consumed[1] ) );
sort( $emitted );
sort( $defaulted );
sort( $consumed );
t( 'every property a control emits has an SCSS default' . ( array_diff( $emitted, $defaulted ) ? ' [' . implode( ',', array_diff( $emitted, $defaulted ) ) . ']' : '' ), ! array_diff( $emitted, $defaulted ) );
t( 'every property a control emits is read by the SCSS' . ( array_diff( $emitted, $consumed ) ? ' [' . implode( ',', array_diff( $emitted, $consumed ) ) . ']' : '' ), ! array_diff( $emitted, $consumed ) );
t( 'no SCSS default that nothing emits' . ( array_diff( $defaulted, $emitted ) ? ' [' . implode( ',', array_diff( $defaulted, $emitted ) ) . ']' : '' ), $defaulted === $emitted );

// Every `rpcm-` class is this plugin's and must be emitted by the bundled
// template; the rest belong to core and are checked against its output above.
foreach ( [ 'a style control targets' => $widget, 'the SCSS styles' => $scss ] as $what => $src ) {
	preg_match_all( '/\.(rpcm-[a-z-]+|raw-addons-post-comments)/', $src, $classes );
	$orphans = array_filter(
		array_unique( $classes[1] ),
		static function ( $c ) use ( $bundled ) { return false === strpos( $bundled, $c ); }
	);
	t( "every rpcm- class $what is emitted" . ( $orphans ? ' [' . implode( ',', $orphans ) . ']' : '' ), ! $orphans );
}

t( 'the templates never reach for uniqid() or get_defined_vars()', ! has( $tpl . $bundled, 'uniqid(' ) && ! has( $tpl . $bundled, 'get_defined_vars(' ) );
t( 'the bundled template pins the list format rather than letting the theme pick', (bool) preg_match( "/'format'\s*=>\s*'html5'/", $bundled ) );
t( 'the filter swap goes through HookScope, not a bare add_filter', has( $helper, 'HookScope' ) && ! preg_match( "/add_filter\(\s*'comments_template'/", $helper ) );
t( 'the scope is restored in a finally', (bool) preg_match( '/finally\s*\{[^}]*restore\(\)/s', $helper ) );
t( 'the password check happens before comments_template() is reached', (bool) preg_match( '/post_password_required\(.*?CommentScope::around/s', $helper ) );
t( 'the heading wording never goes through sprintf()', ! preg_match( '/sprintf\(\s*\$label/', $helper ) );
t( 'WooFns no longer keeps its own copy of the restore', ! has( $woo, "\$prev_withcomments" ) && has( $woo, 'CommentScope::around' ) );
t( 'the SCSS carries no width media query of its own — Elementor owns the breakpoints', ! preg_match( '/@media[^{]*width/', $scss ) );

// -----------------------------------------------------------------------------
// The claims above are about core's code. If a WordPress release changes one,
// the reasoning is about a mechanism the site no longer has — and the first
// of these is the one that matters most: a seventh thing written and not
// restored would corrupt the page around the widget, silently.
// -----------------------------------------------------------------------------

$comment_php = file_get_contents( $wp . '/wp-includes/comment-template.php' );
preg_match( '/function comments_template\(.*?\n\}/s', $comment_php, $m );
$core_fn = $m[0] ?? '';

t( 'comments_template() was found in core to parse', '' !== $core_fn );

preg_match_all( '/\$wp_query->([a-z_]+)\s*=(?!=)/', $core_fn, $writes );
$written = array_values( array_unique( $writes[1] ) );
sort( $written );
$covered = CommentScope::WP_QUERY_PROPS;
sort( $covered );
t( 'CommentScope covers every WP_Query property comments_template() assigns' . ( array_diff( $written, $covered ) ? ' [' . implode( ',', array_diff( $written, $covered ) ) . ']' : '' ), $written && ! array_diff( $written, $covered ) );
t( '…and claims none it does not', ! array_diff( $covered, $written ) );

// The globals it declares, minus the ones it only reads. Anything it assigns
// to has to be in the scope; $wp_query is covered property by property above.
preg_match( '/function comments_template\([^)]*\)\s*\{\s*global ([^;]+);/s', $core_fn, $g );
$globals  = array_map( static function ( $s ) { return trim( $s, " \t\n$" ); }, explode( ',', $g[1] ?? '' ) );
$assigned = [];
foreach ( $globals as $name ) {
	if ( preg_match( '/(?<![>\w$])\$' . preg_quote( $name, '/' ) . '\s*=(?!=)/', $core_fn ) ) {
		$assigned[] = $name;
	}
}
sort( $assigned );
t( 'the only global comments_template() assigns is $overridden_cpage' . ( $assigned ? ' [' . implode( ',', $assigned ) . ']' : '' ), [ 'overridden_cpage' ] === $assigned );
t( 'CommentScope restores that one', has( $scope, '$overridden_cpage' ) );

t( 'it still returns early without $withcomments', (bool) preg_match( '/!\s*\(\s*is_single\(\)\s*\|\|\s*is_page\(\)\s*\|\|\s*\$withcomments\s*\)/', $core_fn ) );
t( '…which CommentScope is what sets', has( $scope, '$withcomments = true' ) );
t( 'it still sets the cpage query var', (bool) preg_match( "/set_query_var\(\s*'cpage'/", $core_fn ) );
t( '…which CommentScope puts back', (bool) preg_match( "/set_query_var\(\s*'cpage',\s*\\\$prev_cpage\s*\)/", $scope ) );
t( 'it still chooses the template through the comments_template filter', (bool) preg_match( "/apply_filters\(\s*'comments_template'/", $core_fn ) );
t( 'it still `require`s rather than `require_once`s, so two widgets both render', has( $core_fn, 'require $include;' ) && ! has( $core_fn, 'require_once $include' ) );

t( 'wp_list_comments() still picks its format from the theme when not told', (bool) preg_match( "/'format'\s*=>\s*current_theme_supports\(\s*'html5',\s*'comment-list'\s*\)\s*\?\s*'html5'\s*:\s*'xhtml'/", $comment_php ) );
t( '…and still returns early on an empty \$wp_query->comments', (bool) preg_match( '/function wp_list_comments\(.*?if \( empty\( \$wp_query->comments \) \) \{\s*return;/s', $comment_php ) );
t( 'comment_form() still prints nothing when comments are closed', (bool) preg_match( '/function comment_form\(.*?! comments_open\( \$post \) \) \{.*?return;/s', $comment_php ) );

$link_php = file_get_contents( $wp . '/wp-includes/link-template.php' );
t( 'paginate_comments_links() still returns early off a singular page', (bool) preg_match( '/function paginate_comments_links\(.*?if \( ! is_singular\(\) \) \{\s*return;/s', $link_php ) );

// -----------------------------------------------------------------------------
printf( "\n  %d passed, %d failed\n", $pass, $fail );
exit( $fail ? 1 : 0 );
