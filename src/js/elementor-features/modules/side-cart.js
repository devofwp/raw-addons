/**
 * Side Cart — off-canvas drawer open/close.
 *
 * As with the Mini Cart, nothing here binds a listener to `.rct-count`,
 * `.rct-subtotal` or `.widget_shopping_cart_content`: WooCommerce's cart
 * fragment ajax replaces those nodes with replaceWith(), destroying whatever
 * was attached. Listeners go on the widget root, the toggle, the close button,
 * the overlay, or the document.
 *
 * The document-level listeners are bound once for the page, not once per
 * widget — in the Elementor editor every control change re-renders the widget,
 * and per-widget document listeners would pile up holding detached nodes alive.
 */
const OPEN_CLASS = 'is-open';
const LOCK_CLASS = 'raw-addons-cart-locked';

function syncScrollLock() {
	// Driven by whether *any* drawer that asked for the lock is open, so two
	// side carts on one page cannot leave the page permanently unscrollable.
	const locked = document.querySelector(
		'.raw-addons-side-cart.' + OPEN_CLASS + '[data-rsc-lock="yes"]'
	);

	document.body.classList.toggle( LOCK_CLASS, !! locked );
}

function openCart( widget ) {
	widget.classList.add( OPEN_CLASS );

	const toggle = widget.querySelector( '.rct-toggle' );
	const drawer = widget.querySelector( '.rsc-drawer' );
	const close  = widget.querySelector( '.rsc-close' );

	if ( toggle ) toggle.setAttribute( 'aria-expanded', 'true' );
	if ( drawer ) drawer.setAttribute( 'aria-hidden', 'false' );

	syncScrollLock();

	// Not a full focus trap, but it does mean a keyboard user lands inside the
	// drawer rather than continuing down the page behind it.
	if ( close ) close.focus();
}

function closeCart( widget, restoreFocus ) {
	if ( ! widget.classList.contains( OPEN_CLASS ) ) return;

	widget.classList.remove( OPEN_CLASS );

	const toggle = widget.querySelector( '.rct-toggle' );
	const drawer = widget.querySelector( '.rsc-drawer' );

	if ( toggle ) toggle.setAttribute( 'aria-expanded', 'false' );
	if ( drawer ) drawer.setAttribute( 'aria-hidden', 'true' );

	syncScrollLock();

	if ( restoreFocus && toggle ) toggle.focus();
}

function closeAll( restoreFocus ) {
	document
		.querySelectorAll( '.raw-addons-side-cart.' + OPEN_CLASS )
		.forEach( ( widget ) => closeCart( widget, restoreFocus ) );
}

function bindGlobal() {
	if ( document._rscGlobalBound ) return;
	document._rscGlobalBound = true;

	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' || e.key === 'Esc' ) closeAll( true );
	} );

	// `added_to_cart` is a jQuery event triggered on document.body by
	// WooCommerce's own ajax button — not a native DOM event, so it can only
	// be observed through jQuery.
	const jq = window.jQuery;
	if ( jq ) {
		jq( document.body ).on( 'added_to_cart', () => {
			document
				.querySelectorAll( '.raw-addons-side-cart[data-rsc-open-on-add="yes"]' )
				.forEach( openCart );
		} );
	}
}

export function initSideCart( root ) {
	bindGlobal();

	root.querySelectorAll( '.raw-addons-side-cart' ).forEach( ( widget ) => {
		if ( widget._rscBound ) return;
		widget._rscBound = true;

		const toggle  = widget.querySelector( '.rct-toggle' );
		const drawer  = widget.querySelector( '.rsc-drawer' );
		const close   = widget.querySelector( '.rsc-close' );
		const overlay = widget.querySelector( '.rsc-overlay' );

		if ( ! toggle || ! drawer ) return;

		// The toggle stays a real link to the cart page so the widget works
		// without JS; the navigation is only cancelled now that it is running.
		toggle.addEventListener( 'click', ( e ) => {
			e.preventDefault();

			if ( widget.classList.contains( OPEN_CLASS ) ) {
				closeCart( widget, true );
			} else {
				openCart( widget );
			}
		} );

		if ( close ) {
			close.addEventListener( 'click', ( e ) => {
				e.preventDefault();
				closeCart( widget, true );
			} );
		}

		if ( overlay && widget.getAttribute( 'data-rsc-overlay-close' ) === 'yes' ) {
			overlay.addEventListener( 'click', () => closeCart( widget, true ) );
		}
	} );
}
