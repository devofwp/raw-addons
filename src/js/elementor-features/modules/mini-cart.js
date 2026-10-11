/**
 * Mini Cart — dropdown open/close.
 *
 * Nothing here binds a listener to `.rct-count`, `.rct-subtotal` or
 * `.widget_shopping_cart_content`. WooCommerce's cart-fragment ajax swaps those
 * nodes out with replaceWith(), which destroys them along with any listener
 * attached to them. Everything below is bound either to the widget root, to the
 * toggle — neither of which is ever a fragment target — or to the document.
 *
 * The document-level listeners are bound once for the whole page rather than
 * once per widget: in the Elementor editor every control change re-renders the
 * widget, and per-widget document listeners would pile up over a session,
 * each holding a detached node alive.
 */
const OPEN_CLASS = 'is-open';

// Keep the panel inside the viewport. The position control anchors it to one
// edge of the toggle, so a left-aligned toggle with a right-anchored panel
// would otherwise open off-screen. The panel is `visibility: hidden` while
// closed, which still lays it out, so it can be measured before it shows.
const VIEWPORT_GUTTER = 16;

function fitPanel( widget ) {
	const panel = widget.querySelector( '.rmc-panel' );
	if ( ! panel ) return;

	panel.style.setProperty( '--rmc-shift', '0px' );

	const rect = panel.getBoundingClientRect();
	const max  = document.documentElement.clientWidth - VIEWPORT_GUTTER;
	let shift  = 0;

	if ( rect.left < VIEWPORT_GUTTER ) {
		shift = VIEWPORT_GUTTER - rect.left;
	} else if ( rect.right > max ) {
		shift = max - rect.right;
	}

	panel.style.setProperty( '--rmc-shift', Math.round( shift ) + 'px' );
}

function openCart( widget ) {
	fitPanel( widget );
	widget.classList.add( OPEN_CLASS );

	const toggle = widget.querySelector( '.rct-toggle' );
	if ( toggle ) toggle.setAttribute( 'aria-expanded', 'true' );
}

function closeCart( widget ) {
	widget.classList.remove( OPEN_CLASS );

	const toggle = widget.querySelector( '.rct-toggle' );
	if ( toggle ) toggle.setAttribute( 'aria-expanded', 'false' );
}

function closeAll( except ) {
	document.querySelectorAll( '.raw-addons-mini-cart.' + OPEN_CLASS ).forEach( ( widget ) => {
		if ( widget !== except ) closeCart( widget );
	} );
}

function bindGlobal() {
	if ( document._rmcGlobalBound ) return;
	document._rmcGlobalBound = true;

	// Clicking anywhere outside an open cart closes it. The toggle's own
	// handler runs first and stops this from immediately undoing it.
	document.addEventListener( 'click', ( e ) => {
		document.querySelectorAll( '.raw-addons-mini-cart.' + OPEN_CLASS ).forEach( ( widget ) => {
			if ( ! widget.contains( e.target ) ) closeCart( widget );
		} );
	} );

	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' || e.key === 'Esc' ) closeAll();
	} );

	// `added_to_cart` is a jQuery event triggered on document.body by
	// WooCommerce's own ajax button — not a native DOM event, so it can only
	// be observed through jQuery.
	const jq = window.jQuery;
	if ( jq ) {
		jq( document.body ).on( 'added_to_cart', () => {
			document
				.querySelectorAll( '.raw-addons-mini-cart[data-rmc-open-on-add="yes"]' )
				.forEach( openCart );
		} );
	}
}

export function initMiniCart( root ) {
	bindGlobal();

	root.querySelectorAll( '.raw-addons-mini-cart[data-rmc-dropdown="yes"]' ).forEach( ( widget ) => {
		if ( widget._rmcBound ) return;
		widget._rmcBound = true;

		const toggle = widget.querySelector( '.rct-toggle' );
		const panel  = widget.querySelector( '.rmc-panel' );

		if ( ! toggle || ! panel ) return;

		// The toggle stays a real link to the cart page so the widget works
		// without JS; the navigation is only cancelled now that it is running.
		toggle.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			e.stopPropagation();

			if ( widget.classList.contains( OPEN_CLASS ) ) {
				closeCart( widget );
			} else {
				closeAll( widget );
				openCart( widget );
			}
		} );

		if ( widget.getAttribute( 'data-rmc-hover' ) === 'yes' ) {
			widget.addEventListener( 'mouseenter', () => openCart( widget ) );
			widget.addEventListener( 'mouseleave', () => closeCart( widget ) );
		}
	} );
}
