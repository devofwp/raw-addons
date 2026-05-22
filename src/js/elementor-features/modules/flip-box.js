/**
 * Flip Box click-trigger handler.
 * CSS handles hover-flip; this only handles click-triggered flipping.
 */
export function initFlipBox( root = document ) {
	root.querySelectorAll( '.raw-addons-flip-box.flip-trigger-click' ).forEach( ( box ) => {
		if ( box.__flipInit ) return;
		box.__flipInit = true;

		box.addEventListener( 'click', () => {
			box.classList.toggle( 'is-flipped' );
			const front = box.querySelector( '.flip-front' );
			const back  = box.querySelector( '.flip-back' );
			const flipped = box.classList.contains( 'is-flipped' );
			if ( front ) front.setAttribute( 'aria-hidden', flipped ? 'true' : 'false' );
			if ( back )  back.setAttribute( 'aria-hidden', flipped ? 'false' : 'true' );
		} );
	} );
}
