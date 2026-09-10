<?php
/**
 * Template: WooCommerce My Account.
 *
 * The contents are WooCommerce's own `[woocommerce_my_account]` output (or, in
 * the editor with the preview control set, its `myaccount/form-login.php`),
 * already rendered by the widget with its hooks in place and taken back out
 * again, and handed over as `$_account_html`. This file is only the wrapper.
 *
 * Nothing here filters or rewrites the markup — everything the widget changes
 * goes through WooCommerce's own hooks in MyAccount::scope_hooks().
 *
 * Two states, and only one of them has a layout: logged in it is a navigation
 * menu beside a content pane, logged out it is a login form. The layout classes
 * are dropped entirely for the second, so the grid never gets handed a single
 * login form to lay out across two columns.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rma_login  = ! empty( $_is_login );
$rma_layout = $layout ?? 'columns';

if ( ! in_array( $rma_layout, [ 'columns', 'tabs', 'stacked' ], true ) ) {
	$rma_layout = 'columns';
}

// With no menu there are no two things to lay out — the content pane is on its
// own, so every layout collapses to the same thing.
if ( 'yes' !== ( $show_nav ?? 'yes' ) ) {
	$rma_layout = 'stacked';
}

$wrapper_classes = [
	'raw-addons-my-account',
	// The Woo page-styler family scope. WooPageStyleTrait keys every one of
	// its selectors on this, and the shared layout properties and grid mixins
	// hang off it — load bearing rather than decoration.
	'raw-addons-woo-page',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	// WooCommerce scopes its own account, table and button CSS under `.woocommerce`.
	'woocommerce',
	// A deliberate pair, even though only `account-is-login` is used by this
	// widget's own CSS: the two states look nothing alike, and a theme wanting
	// to style one of them should not have to write `:not(.account-is-login)`.
	// Not dead output — a documented hook. Leave both.
	'account-is-' . ( $rma_login ? 'login' : 'account' ),
	'layout-' . ( $rma_login ? 'stacked' : $rma_layout ),
];

if ( ! $rma_login && 'columns' === $rma_layout ) {
	$wrapper_classes[] = 'nav-' . ( 'right' === ( $nav_position ?? 'left' ) ? 'right' : 'left' );

	if ( 'yes' === ( $wpage_sticky ?? '' ) ) {
		$wrapper_classes[] = 'sidebar-sticky';
	}
}
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
	<?php
	// WooCommerce escapes its own output; this is that output verbatim.
	echo $_account_html; // phpcs:ignore WordPress.Security.EscapeOutput
	?>
</div>
