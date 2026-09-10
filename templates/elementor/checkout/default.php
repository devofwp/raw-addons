<?php
/**
 * Template: WooCommerce Checkout.
 *
 * The contents are WooCommerce's own `[woocommerce_checkout]` output, already
 * rendered by the widget (with its hooks in place and taken back out again) and
 * handed over as `$_checkout_html`. This file is only the wrapper: the classes
 * that pick a layout and switch pieces off.
 *
 * Nothing here filters or rewrites the markup — everything the widget changes
 * about the checkout goes through WooCommerce's own hooks in
 * Checkout::scope_hooks(), so a WooCommerce template update cannot break a
 * string match in this plugin.
 *
 * Note that the same shortcode also serves the `order-pay` and `order-received`
 * endpoints, so on the real checkout page this wrapper will sometimes contain
 * the thank-you screen rather than a form. The layout classes simply have
 * nothing to place in that case, which is why the grid places children by name
 * rather than by position.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rck_layout = $layout ?? 'columns';

if ( ! in_array( $rck_layout, [ 'default', 'columns', 'stacked' ], true ) ) {
	$rck_layout = 'columns';
}

$wrapper_classes = [
	'raw-addons-checkout',
	// The Woo page-styler family scope. WooPageStyleTrait keys every one of
	// its selectors on this, and the shared layout properties and grid mixin
	// hang off it — load bearing rather than decoration.
	'raw-addons-woo-page',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	// WooCommerce scopes its own checkout, form and button CSS under `.woocommerce`.
	'woocommerce',
	'layout-' . $rck_layout,
];

if ( 'columns' === $rck_layout && 'yes' === ( $wpage_sticky ?? '' ) ) {
	$wrapper_classes[] = 'sidebar-sticky';
}

if ( 'yes' !== ( $show_review_heading ?? 'yes' ) ) {
	// `<h3 id="order_review_heading">` is written inline in WooCommerce's
	// form-checkout.php with no hook around it, so hiding it is a CSS rule on
	// the wrapper rather than an unhook.
	$wrapper_classes[] = 'hide-review-heading';
}

if ( 'yes' === ( $show_thumbnails ?? '' ) ) {
	// The thumbnails themselves are prepended by a filter on
	// `woocommerce_cart_item_name`; this only turns their CSS on.
	$wrapper_classes[] = 'has-thumbnails';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
	<?php
	// WooCommerce escapes its own output; this is that output verbatim.
	echo $_checkout_html; // phpcs:ignore WordPress.Security.EscapeOutput
	?>
</div>
