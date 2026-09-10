<?php
/**
 * Template: WooCommerce Cart Page.
 *
 * The contents are WooCommerce's own `[woocommerce_cart]` output, already
 * rendered by the widget (with its hooks in place and taken back out again) and
 * handed over as `$_cart_html`. This file is only the wrapper: the classes that
 * pick a layout, and the data attributes the JS module reads.
 *
 * The markup is deliberately *not* filtered or rewritten here — everything the
 * widget changes about the cart is done through WooCommerce's own hooks in
 * CartPage::begin_render_hooks(), so a WooCommerce template update cannot break
 * a string match in this plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rcp_empty   = ! empty( $_is_empty );
$rcp_columns = 'columns' === ( $layout ?? 'columns' );

$wrapper_classes = [
	'raw-addons-cart-page',
	// The Woo page-styler family scope. WooPageStyleTrait keys every one of
	// its selectors on this, so it is load bearing rather than decoration.
	'raw-addons-woo-page',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	// WooCommerce scopes its own cart, table and button CSS under `.woocommerce`.
	'woocommerce',
	// An empty cart has no table and no totals, so the column layout has
	// nothing to lay out — the class is dropped rather than leaving a grid
	// with one lonely notice in it.
	'layout-' . ( $rcp_columns && ! $rcp_empty ? 'columns' : 'stacked' ),
];

if ( $rcp_empty ) {
	$wrapper_classes[] = 'cart-is-empty';
}

// `sidebar-sticky` rather than a cart-specific name: the shared two-column
// layout controls live in WooPageStyleTrait and every page styler spells this
// the same way.
if ( 'yes' === ( $wpage_sticky ?? '' ) && $rcp_columns ) {
	$wrapper_classes[] = 'sidebar-sticky';
}

if ( 'yes' !== ( $show_update_button ?? 'yes' ) ) {
	// There is no filter around the "Update cart" button — it is written
	// inline in cart.php — so hiding it is a CSS rule on the wrapper rather
	// than a hook. It stays in the form so that a submit still carries the
	// quantities, which is what Auto Update relies on.
	$wrapper_classes[] = 'hide-update';
}
?>
<div
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	data-rcp-auto-update="<?php echo esc_attr( 'yes' === ( $auto_update ?? '' ) ? 'yes' : 'no' ); ?>"
>
	<?php
	// WooCommerce escapes its own output; this is that output verbatim.
	echo $_cart_html; // phpcs:ignore WordPress.Security.EscapeOutput
	?>
</div>
