<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: WooCommerce Mini Cart.
 *
 * The toggle and the panel body are both shared with the other cart widgets —
 * see templates/elementor/cart-parts/. Everything this file owns is the
 * dropdown chrome around them.
 */

use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rmc_action   = $click_action ?? 'dropdown';
$rmc_dropdown = 'dropdown' === $rmc_action;

// The toggle is a real link whatever the click action, so the widget still
// reaches the cart with JavaScript off; the dropdown mode only cancels the
// navigation once its script is running.
$rmc_href = 'checkout' === $rmc_action ? wc_get_checkout_url() : wc_get_cart_url();

$wrapper_classes = [
	'raw-addons-mini-cart',
	// The cart family scope class. WooFns::cart_fragments() keys its selectors
	// on this, and the shared toggle / panel CSS hangs off it — so it is load
	// bearing, not decoration.
	'raw-addons-cart-scope',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	// WooCommerce scopes the mini cart's own CSS — item rows, buttons, the
	// subtotal line — under `.woocommerce`, a class only its pages carry.
	'woocommerce',
	'action-' . $rmc_action,
	'count-' . ( 'badge' === ( $count_style ?? 'badge' ) ? 'badge' : 'inline' ),
];

if ( $rmc_dropdown ) {
	$wrapper_classes[] = 'panel-' . ( $panel_position ?? 'right' );
}

?>
<div
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	<?php if ( $rmc_dropdown ) : ?>
		data-rmc-dropdown="yes"
		data-rmc-hover="<?php echo esc_attr( 'hover' === ( $open_on ?? '' ) ? 'yes' : 'no' ); ?>"
		data-rmc-open-on-add="<?php echo esc_attr( 'yes' === ( $open_on_add ?? '' ) ? 'yes' : 'no' ); ?>"
	<?php endif; ?>
>
	<?php
	Fns::get_template(
		'elementor/cart-parts/toggle',
		array_merge(
			// The control values only. get_defined_vars() would also hand over
			// Fns::get_template()'s own locals — $template_name among them —
			// and the nested extract() would overwrite the parameter, sending
			// the call back into this same file.
			(array) ( $_settings ?? [] ),
			[
				'_toggle_href'       => $rmc_href,
				'_toggle_expandable' => $rmc_dropdown,
			]
		)
	);
	?>

	<?php if ( $rmc_dropdown ) : ?>
		<div class="rmc-panel">
			<?php Fns::get_template( 'elementor/cart-parts/panel-body' ); ?>
		</div>
	<?php endif; ?>
</div>
