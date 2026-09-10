/**
 * Saved product lists — the wishlist heart and the compare button.
 *
 * One module for both, because the interaction is identical and only the list
 * name differs. Clicks are delegated from the document for two reasons: product
 * cards are replaced wholesale by the Filters widget's ajax, and the same
 * product can appear on a page more than once (a grid and a carousel, say).
 * Every button for a product is updated from one response, so two controls for
 * the same product can never disagree.
 *
 * The server is the only authority on state — the response says whether the
 * product ended up on the list, and the buttons follow that rather than
 * assuming the click worked.
 */
const ACTIVE = 'is-active';

function labelFor( button, inList ) {
	return button.getAttribute( inList ? 'data-rpl-label-remove' : 'data-rpl-label-add' );
}

function setButtonState( button, inList ) {
	button.classList.toggle( ACTIVE, inList );
	button.setAttribute( 'aria-pressed', inList ? 'true' : 'false' );

	const label = labelFor( button, inList );
	if ( label ) button.setAttribute( 'aria-label', label );
}

function buttonsFor( list, productId ) {
	return document.querySelectorAll(
		'[data-rpl-list="' + list + '"][data-rpl-product="' + productId + '"]'
	);
}

/**
 * A full list cannot take anything new, so every button for a product that is
 * *not* already on it is marked — clicking would only produce an error.
 */
function markFull( list, full ) {
	document
		.querySelectorAll( '.rpg-list-toggle[data-rpl-list="' + list + '"]' )
		.forEach( ( button ) => {
			const disabled = full && ! button.classList.contains( ACTIVE );
			button.classList.toggle( 'is-disabled', disabled );
			button.setAttribute( 'aria-disabled', disabled ? 'true' : 'false' );
		} );
}

function updateCounts( list, text ) {
	if ( typeof text !== 'string' ) return;

	document
		.querySelectorAll( '[data-rpl-count="' + list + '"]' )
		.forEach( ( el ) => { el.textContent = text; } );
}

/**
 * Drops a removed product out of any widget that lists that saved set, and
 * shows the empty state when the last one goes.
 */
function pruneWidgets( list, productId ) {
	document.querySelectorAll( '[data-rpl-widget="' + list + '"]' ).forEach( ( widget ) => {
		widget
			.querySelectorAll( '[data-rpl-entry="' + productId + '"]' )
			.forEach( ( entry ) => entry.remove() );

		if ( ! widget.querySelector( '[data-rpl-entry]' ) ) {
			widget.classList.add( 'is-empty' );
		}
	} );
}

function emptyWidgets( list ) {
	document.querySelectorAll( '[data-rpl-widget="' + list + '"]' ).forEach( ( widget ) => {
		widget.querySelectorAll( '[data-rpl-entry]' ).forEach( ( entry ) => entry.remove() );
		widget.classList.add( 'is-empty' );
	} );
}

function announce( button, message ) {
	if ( ! message ) return;

	// Deliberately not an alert(): a blocking dialog for "the compare table is
	// full" is worse than the problem. The message is written next to the
	// button and clears itself.
	const host = button.closest( '.rpg-item, .rpl-toolbar' ) || button.parentNode;
	if ( ! host ) return;

	let note = host.querySelector( '.rpl-message' );
	if ( ! note ) {
		note = document.createElement( 'p' );
		note.className = 'rpl-message';
		note.setAttribute( 'role', 'status' );
		host.appendChild( note );
	}

	note.textContent = message;
	clearTimeout( note._rplTimer );
	note._rplTimer = setTimeout( () => note.remove(), 4000 );
}

function request( button ) {
	const ajaxUrl = button.getAttribute( 'data-rpl-ajax' );
	const action  = button.getAttribute( 'data-rpl-action' );
	const nonce   = button.getAttribute( 'data-rpl-nonce' );
	const list    = button.getAttribute( 'data-rpl-list' );
	const op      = button.getAttribute( 'data-rpl-op' ) || 'toggle';
	const product = button.getAttribute( 'data-rpl-product' ) || '0';

	if ( ! ajaxUrl || ! action || ! nonce || ! list || button.disabled ) return;

	// Guards against a double-click sending two toggles, which would add and
	// then immediately remove.
	button.disabled = true;
	button.classList.add( 'is-busy' );

	const payload = new URLSearchParams();
	payload.append( 'action', action );
	payload.append( 'nonce', nonce );
	payload.append( 'list', list );
	payload.append( 'op', op );
	payload.append( 'product_id', product );

	fetch( ajaxUrl, { method: 'POST', credentials: 'same-origin', body: payload } )
		.then( ( r ) => r.json() )
		.then( ( res ) => {
			if ( ! res || ! res.data ) return;

			if ( ! res.success ) {
				announce( button, res.data.message );
				if ( res.data.full ) markFull( list, true );
				return;
			}

			if ( 'clear' === op ) {
				document
					.querySelectorAll( '.rpg-list-toggle[data-rpl-list="' + list + '"]' )
					.forEach( ( el ) => setButtonState( el, false ) );

				emptyWidgets( list );
				updateCounts( list, res.data.count_text );
				markFull( list, false );
				return;
			}

			buttonsFor( list, res.data.product_id ).forEach( ( el ) => {
				setButtonState( el, res.data.in_list );
			} );

			updateCounts( list, res.data.count_text );
			markFull( list, !! res.data.full );

			if ( ! res.data.in_list ) {
				pruneWidgets( list, res.data.product_id );
			}
		} )
		.catch( () => {} )
		.then( () => {
			button.disabled = false;
			button.classList.remove( 'is-busy' );
		} );
}

function bindGlobal() {
	if ( document._rplBound ) return;
	document._rplBound = true;

	document.addEventListener( 'click', ( e ) => {
		const button = e.target.closest( '[data-rpl-product]' );
		if ( ! button ) return;

		e.preventDefault();
		request( button );
	} );
}

export function initProductList() {
	// Nothing per-widget: the buttons are delegated, which is what lets a card
	// replaced by the filter widget's ajax keep working.
	bindGlobal();
}
