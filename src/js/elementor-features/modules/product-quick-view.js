/**
 * Product Quick View — one modal per page, opened by any trigger on it.
 *
 * Triggers come from two places: the standalone Quick View widget, and the
 * optional button on the shared product card (so a Product Grid, Carousel or
 * Filters widget can open the same modal). Both carry
 * `data-rqv-product`, `data-rqv-ajax` and `data-rqv-nonce`, so this module
 * never needs to know which widget it is looking at.
 *
 * Clicks are handled by delegation from the document, because product cards are
 * replaced wholesale by the filter widget's ajax — a listener bound to a button
 * would not survive the first filter change.
 */
const MODAL_ID = 'raw-addons-quick-view';

let modal   = null;
let dialog  = null;
let body    = null;
let lastFocus = null;
let seq     = 0;

function buildModal() {
	if ( modal ) return modal;

	modal = document.getElementById( MODAL_ID );
	if ( modal ) {
		dialog = modal.querySelector( '.rqv-dialog' );
		body   = modal.querySelector( '.rqv-body' );
		return modal;
	}

	modal = document.createElement( 'div' );
	modal.id = MODAL_ID;
	modal.className = 'raw-addons-quick-view-modal woocommerce';
	modal.setAttribute( 'aria-hidden', 'true' );
	modal.innerHTML =
		'<div class="rqv-overlay" data-rqv-close></div>' +
		'<div class="rqv-dialog" role="dialog" aria-modal="true">' +
			'<button type="button" class="rqv-close" data-rqv-close>&times;</button>' +
			'<div class="rqv-body"></div>' +
		'</div>';

	document.body.appendChild( modal );

	dialog = modal.querySelector( '.rqv-dialog' );
	body   = modal.querySelector( '.rqv-body' );

	return modal;
}

function open() {
	buildModal();
	modal.classList.add( 'is-open' );
	modal.setAttribute( 'aria-hidden', 'false' );
	document.body.classList.add( 'raw-addons-quick-view-open' );
}

function close() {
	if ( ! modal ) return;

	modal.classList.remove( 'is-open', 'is-loading' );
	modal.setAttribute( 'aria-hidden', 'true' );
	document.body.classList.remove( 'raw-addons-quick-view-open' );

	// Emptied on close so a stale product is never behind the fade-in of the
	// next one, and so the add-to-cart form inside cannot be submitted while
	// invisible.
	if ( body ) body.innerHTML = '';

	if ( lastFocus && document.contains( lastFocus ) ) lastFocus.focus();
	lastFocus = null;
}

function load( trigger ) {
	const productId = trigger.getAttribute( 'data-rqv-product' );
	const ajaxUrl   = trigger.getAttribute( 'data-rqv-ajax' );
	const action    = trigger.getAttribute( 'data-rqv-action' );
	const nonce     = trigger.getAttribute( 'data-rqv-nonce' );

	if ( ! productId || ! ajaxUrl || ! action || ! nonce ) return;

	const mine = ++seq;

	lastFocus = trigger;
	open();

	// The close button's label is translated server-side and travels on the
	// trigger, because nothing in this file can reach the translations.
	const closeLabel = trigger.getAttribute( 'data-rqv-close-label' );
	const closeEl    = modal.querySelector( '.rqv-close' );
	if ( closeEl && closeLabel ) closeEl.setAttribute( 'aria-label', closeLabel );

	modal.classList.add( 'is-loading' );
	if ( body ) body.innerHTML = '';

	const payload = new URLSearchParams();
	payload.append( 'action', action );
	payload.append( 'nonce', nonce );
	payload.append( 'product_id', productId );

	fetch( ajaxUrl, { method: 'POST', credentials: 'same-origin', body: payload } )
		.then( ( r ) => r.json() )
		.then( ( res ) => {
			// A later click has already taken over the shared modal.
			if ( mine !== seq ) return;

			modal.classList.remove( 'is-loading' );

			if ( ! res || ! res.success || ! res.data ) {
				if ( body ) body.innerHTML = '';
				return;
			}

			if ( body ) body.innerHTML = res.data.html;

			// WooCommerce binds the variation form on demand rather than by
			// delegation, so markup inserted after page load has to be told to
			// wire itself up.
			const jq = window.jQuery;
			if ( jq && jq.fn.wc_variation_form ) {
				jq( body ).find( '.variations_form' ).each( function () {
					jq( this ).wc_variation_form();
				} );
			}

			// Named closeBtn, not close — the module-level close() function is
			// in scope here and shadowing it invites a very confusing bug.
			const closeBtn = modal.querySelector( '.rqv-close' );
			if ( closeBtn ) closeBtn.focus();
		} )
		.catch( () => {
			if ( mine !== seq ) return;
			modal.classList.remove( 'is-loading' );
		} );
}

function bindGlobal() {
	if ( document._rqvBound ) return;
	document._rqvBound = true;

	document.addEventListener( 'click', ( e ) => {
		const trigger = e.target.closest( '[data-rqv-product]' );
		if ( trigger ) {
			e.preventDefault();
			load( trigger );
			return;
		}

		if ( e.target.closest( '[data-rqv-close]' ) ) {
			e.preventDefault();
			close();
			return;
		}

		// Gallery thumbs live inside markup that arrives with the response, so
		// they are delegated too.
		const thumb = e.target.closest( '.rqv-thumb[data-rqv-full]' );
		if ( thumb ) {
			e.preventDefault();
			const img = modal && modal.querySelector( '.rqv-main-image img' );
			if ( img ) {
				img.removeAttribute( 'srcset' );
				img.removeAttribute( 'sizes' );
				img.src = thumb.getAttribute( 'data-rqv-full' );
			}
			modal.querySelectorAll( '.rqv-thumb.is-active' ).forEach( ( el ) => el.classList.remove( 'is-active' ) );
			thumb.classList.add( 'is-active' );
		}
	} );

	document.addEventListener( 'keydown', ( e ) => {
		if ( ( e.key === 'Escape' || e.key === 'Esc' ) && modal && modal.classList.contains( 'is-open' ) ) {
			close();
		}
	} );
}

export function initProductQuickView( root ) {
	// Nothing per-widget to bind — the triggers are handled by delegation, which
	// is what lets a card replaced by the filter widget's ajax keep working.
	// The call still has to happen so the listeners exist on any page that has
	// a product widget on it.
	bindGlobal();

	if ( root && root.querySelector && root.querySelector( '[data-rqv-product]' ) ) {
		buildModal();
	}
}
