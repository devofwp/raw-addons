export function initAdvancedAccordion( root ) {
	root.querySelectorAll( '.raw-addons-advanced-accordion' ).forEach( ( wrap ) => {
		const collapse = wrap.dataset.collapse !== 'no';

		wrap.querySelectorAll( '.acc-header' ).forEach( ( header ) => {
			header.addEventListener( 'click', () => toggle( wrap, header.closest( '.acc-item' ), collapse ) );
			header.addEventListener( 'keydown', ( e ) => {
				if ( e.key === 'Enter' || e.key === ' ' ) {
					e.preventDefault();
					toggle( wrap, header.closest( '.acc-item' ), collapse );
				}
			} );
		} );
	} );
}

function toggle( wrap, item, collapse ) {
	const isOpen = item.classList.contains( 'is-open' );

	if ( collapse ) {
		wrap.querySelectorAll( '.acc-item.is-open' ).forEach( ( other ) => {
			if ( other !== item ) close( other );
		} );
	}

	if ( isOpen ) {
		close( item );
	} else {
		open( item );
	}
}

function open( item ) {
	const body   = item.querySelector( '.acc-body' );
	const header = item.querySelector( '.acc-header' );
	item.classList.add( 'is-open' );
	body.removeAttribute( 'hidden' );
	header.setAttribute( 'aria-expanded', 'true' );
}

function close( item ) {
	const body   = item.querySelector( '.acc-body' );
	const header = item.querySelector( '.acc-header' );
	item.classList.remove( 'is-open' );
	body.setAttribute( 'hidden', '' );
	header.setAttribute( 'aria-expanded', 'false' );
}
