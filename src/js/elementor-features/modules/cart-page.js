/**
 * Cart Page — optional auto-update of quantities.
 *
 * WooCommerce has no ajax cart-update endpoint for the shortcode cart: the
 * "Update cart" button is a plain submit and the page reloads. So auto-update
 * is exactly that — submit the form for the visitor once they have stopped
 * typing — rather than a pretend-ajax that would have to re-render the totals,
 * the coupon rows, the shipping block and the notices by hand.
 *
 * Everything else this widget does is CSS or PHP. If auto-update is off, this
 * module attaches nothing.
 */
const SETTLE_MS = 700;

/**
 * Submits the cart the way WooCommerce expects.
 *
 * The handler in WC_Form_Handler keys on `$_POST['update_cart']`, which a bare
 * form.submit() would not include — only a real click on the named button puts
 * it in the payload. So the button is clicked rather than the form submitted,
 * and if it has been hidden by the "Update Cart Button" control the click still
 * works: `display: none` does not stop a programmatic click.
 */
function submitCart( form ) {
	const button = form.querySelector( '[name="update_cart"]' );

	if ( ! button ) return;

	// Woo's own cart script disables this button until something changes; it is
	// enabled here for the same reason a real user's change would enable it.
	button.disabled = false;
	button.click();
}

export function initCartPage( root ) {
	root.querySelectorAll( '.raw-addons-cart-page' ).forEach( ( widget ) => {
		if ( widget.getAttribute( 'data-rcp-auto-update' ) !== 'yes' ) return;

		const form = widget.querySelector( '.woocommerce-cart-form' );

		if ( ! form ) return;

		let timer = null;

		// Delegated from the form rather than bound to each `.qty`, so a cart
		// re-rendered in the editor preview needs no rebinding — and because
		// the quantity inputs are the only number fields in it.
		form.addEventListener( 'input', ( e ) => {
			const input = e.target;

			if ( ! input.classList || ! input.classList.contains( 'qty' ) ) return;

			// An empty field is mid-edit, not a request to remove the item.
			if ( input.value === '' ) return;

			window.clearTimeout( timer );
			timer = window.setTimeout( () => submitCart( form ), SETTLE_MS );
		} );

		// Committing the field with Enter would otherwise submit the form with
		// no `update_cart` in the payload, which WooCommerce ignores — so the
		// visitor's change would silently do nothing.
		form.addEventListener( 'keydown', ( e ) => {
			if ( e.key !== 'Enter' ) return;

			const input = e.target;

			if ( ! input.classList || ! input.classList.contains( 'qty' ) ) return;

			e.preventDefault();
			window.clearTimeout( timer );
			submitCart( form );
		} );
	} );
}
