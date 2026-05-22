export function initImageSwap( root ) {
	root.querySelectorAll( '.raw-addons-image-swap .isw-wrap[data-isw-trigger="click"]' ).forEach( wrap => {
		if ( wrap._iswBound ) return;
		wrap._iswBound = true;

		wrap.addEventListener( 'click', e => {
			e.preventDefault();
			wrap.classList.toggle( 'is-swapped' );
		} );
	} );
}
