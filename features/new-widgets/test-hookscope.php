<?php
/**
 * Executable test for RawAddons\Helper\HookScope.
 *
 * Run through dev.sh:  ./features/new-widgets/dev.sh checks
 * Or directly:         php features/new-widgets/test-hookscope.php [wp-root]
 *
 * This is the one piece of this widget project that can be *executed* without
 * the site running: `wp-includes/plugin.php` loads standalone — no database, no
 * WooCommerce — so HookScope runs against the real WordPress hook API rather
 * than a mock. Worth having, because the whole page-styler family depends on
 * the promise that a render leaves the hook table exactly as it found it, and
 * that promise is otherwise only checkable by reading.
 *
 * Several assertions compare a hash of the entire `$wp_filter` table before and
 * after, which catches the failure mode a per-hook check would miss: a restore
 * that puts a callback back at the wrong priority, or leaves an empty hook
 * entry behind.
 */

$wp_root = $argv[1] ?? '';

if ( '' === $wp_root ) {
	$dir = __DIR__;
	while ( '/' !== $dir && ! file_exists( $dir . '/wp-config.php' ) ) {
		$dir = dirname( $dir );
	}
	$wp_root = $dir;
}

if ( ! file_exists( $wp_root . '/wp-includes/plugin.php' ) ) {
	echo "  cannot find wp-includes/plugin.php (looked in {$wp_root}) — skipped\n";
	exit( 0 );
}

define( 'ABSPATH', $wp_root . '/' );
require $wp_root . '/wp-includes/plugin.php'; // pulls in class-wp-hook.php itself.
require dirname( __DIR__, 2 ) . '/app/Helper/HookScope.php';

use RawAddons\Helper\HookScope;

$pass = 0;
$fail = 0;

function check( $label, $got, $want ) {
	global $pass, $fail;

	$ok = $got === $want;
	$ok ? $pass++ : $fail++;

	printf(
		"  %-58s %s%s\n",
		$label,
		$ok ? 'ok' : 'FAIL',
		$ok ? '' : sprintf( '  (got %s, want %s)', var_export( $got, true ), var_export( $want, true ) )
	);
}

/**
 * A hash of every hook and priority currently registered.
 *
 * Sorted by hook name on purpose. When `remove_action()` empties a hook,
 * WordPress `unset()`s the whole `$wp_filter` entry, and restoring it appends
 * the key at the end — so the *order* of `$wp_filter` legitimately changes
 * across a scope even though nothing about the hooks themselves has. Order is
 * meaningless there (every hook is looked up by name), so comparing unsorted
 * would fail for a reason that is not a bug. What must not change is the set of
 * hooks and the priorities registered on each, which is what this compares.
 */
function snapshot() {
	global $wp_filter;

	$map = array_map( fn( $h ) => array_keys( $h->callbacks ), $wp_filter );
	ksort( $map );

	return md5( serialize( $map ) );
}

// --- value() ---------------------------------------------------------------
$before = snapshot();
$scope  = new HookScope();
check( 'value(): filter is off before', apply_filters( 'rt_flag', true ), true );
$scope->value( 'rt_flag', false );
check( 'value(): filter forced while scoped', apply_filters( 'rt_flag', true ), false );
$scope->restore();
check( 'value(): filter released after restore', apply_filters( 'rt_flag', true ), true );
check( 'value(): hook table byte-identical again', snapshot(), $before );

// --- option() --------------------------------------------------------------
$scope = new HookScope();
$scope->option( 'some_option', 'no' );
check( 'option(): pre_option_* filter is set', apply_filters( 'pre_option_some_option', false ), 'no' );
$scope->restore();
check( 'option(): released', apply_filters( 'pre_option_some_option', false ), false );

// --- unhook() --------------------------------------------------------------
function rt_callback() {
	return 'ran';
}

add_action( 'rt_hook', 'rt_callback', 10 );
$before = snapshot();
$scope  = new HookScope();
check( 'unhook(): removes a hooked callback', $scope->unhook( 'rt_hook', 'rt_callback' ), true );
check( 'unhook(): callback really gone', has_action( 'rt_hook', 'rt_callback' ), false );
$scope->restore();
check( 'unhook(): put back at the right priority', has_action( 'rt_hook', 'rt_callback' ), 10 );
check( 'unhook(): hook table byte-identical again', snapshot(), $before );

// The guard that stops a widget "restoring" something it never removed —
// i.e. re-enabling behaviour another plugin had deliberately taken off.
$scope = new HookScope();
check( 'unhook(): refuses a callback that is not hooked', $scope->unhook( 'rt_hook', 'rt_absent' ), false );
check( 'unhook(): records no undo for it', $scope->count(), 0 );
$scope->restore();
check( 'unhook(): did NOT add the absent callback', has_action( 'rt_hook', 'rt_absent' ), false );

// The priority is read, not guessed. A callback hooked at a non-default
// priority must still be removed, and must come back at that same priority —
// this is the case a `$priority` argument would have got wrong (WooCommerce
// hooks its notices at 5 on one hook and 10 on another).
add_action( 'rt_prio_hook', 'rt_callback', 5 );
$before = snapshot();
$scope  = new HookScope();
check( 'unhook(): removes a callback hooked at priority 5', $scope->unhook( 'rt_prio_hook', 'rt_callback' ), true );
check( 'unhook(): really gone despite the odd priority', has_action( 'rt_prio_hook', 'rt_callback' ), false );
$scope->restore();
check( 'unhook(): restored at 5, not at the default 10', has_action( 'rt_prio_hook', 'rt_callback' ), 5 );
check( 'unhook(): hook table byte-identical after odd priority', snapshot(), $before );

// Priority 0 is falsy but not `false` — the guard has to use a strict compare
// or a callback hooked at 0 would be treated as absent.
add_action( 'rt_zero_hook', 'rt_callback', 0 );
$scope = new HookScope();
check( 'unhook(): priority 0 is not mistaken for "not hooked"', $scope->unhook( 'rt_zero_hook', 'rt_callback' ), true );
$scope->restore();
check( 'unhook(): priority 0 restored as 0', has_action( 'rt_zero_hook', 'rt_callback' ), 0 );

// --- move() ----------------------------------------------------------------
$before = snapshot();
$scope  = new HookScope();
check( 'move(): reports the move', $scope->move( 'rt_hook', 'rt_other', 'rt_callback' ), true );
check( 'move(): gone from the source', has_action( 'rt_hook', 'rt_callback' ), false );
check( 'move(): present on the target', has_action( 'rt_other', 'rt_callback' ), 10 );
$scope->restore();
check( 'move(): back on the source', has_action( 'rt_hook', 'rt_callback' ), 10 );
check( 'move(): gone from the target', has_action( 'rt_other', 'rt_callback' ), false );
check( 'move(): hook table byte-identical again', snapshot(), $before );

// move() carries the source priority to the target rather than defaulting.
add_action( 'rt_move_src', 'rt_callback', 7 );
$before = snapshot();
$scope  = new HookScope();
$scope->move( 'rt_move_src', 'rt_move_dst', 'rt_callback' );
check( 'move(): lands on the target at the source priority', has_action( 'rt_move_dst', 'rt_callback' ), 7 );
$scope->restore();
check( 'move(): hook table byte-identical after odd priority', snapshot(), $before );

// --- ordering, and a restore that runs twice -------------------------------
$before = snapshot();
$scope  = new HookScope();
$scope->value( 'rt_multi', 'a' );
$scope->value( 'rt_multi', 'b', 30 );
$scope->unhook( 'rt_hook', 'rt_callback' );
check( 'several changes recorded', $scope->count(), 3 );
check( 'later priority wins while scoped', apply_filters( 'rt_multi', 'x' ), 'b' );
$scope->restore();
check( 'all released', apply_filters( 'rt_multi', 'x' ), 'x' );
$scope->restore();
check( 'restore() is idempotent', $scope->count(), 0 );
check( 'hook table byte-identical after mixed scope', snapshot(), $before );

// --- two scopes open at once, i.e. two page-styler widgets on one page ------
$before = snapshot();
$a      = new HookScope();
$b      = new HookScope();
$a->value( 'rt_two', 'A' );
$b->value( 'rt_two', 'B', 30 );
check( 'second widget wins while both are open', apply_filters( 'rt_two', '' ), 'B' );
$b->restore();
check( 'first widget survives the second closing', apply_filters( 'rt_two', '' ), 'A' );
$a->restore();
check( 'both released', apply_filters( 'rt_two', '' ), '' );
check( 'hook table byte-identical after two scopes', snapshot(), $before );

printf( "\n  %d passed, %d failed\n", $pass, $fail );

exit( $fail ? 1 : 0 );
