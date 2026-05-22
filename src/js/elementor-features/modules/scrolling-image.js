export function initScrollingImage( root ) {
	root.querySelectorAll( '.raw-addons-scrolling-image[style*="--si-speed"]' ).forEach( wrap => {
		if ( wrap._siBound ) return;
		wrap._siBound = true;

		if ( wrap.dataset.siPause ) {
			const inners = wrap.querySelectorAll( '.si-inner' );
			wrap.addEventListener( 'mouseenter', () => {
				inners.forEach( el => ( el.style.animationPlayState = 'paused' ) );
			} );
			wrap.addEventListener( 'mouseleave', () => {
				inners.forEach( el => ( el.style.animationPlayState = '' ) );
			} );
		}
	} );
}
