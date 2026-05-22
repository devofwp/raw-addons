export function initTextScroll( root ) {
	root.querySelectorAll( '.raw-addons-text-scroll[style*="--ts-speed"]' ).forEach( wrap => {
		if ( wrap._tsBound ) return;
		wrap._tsBound = true;

		// Speed is set via CSS custom property in inline style — already applied.
		// Handle pause-on-hover via JS for elements that may not support CSS :hover
		// on animation-play-state in older browsers.
		if ( wrap.dataset.tsPause ) {
			const inners = wrap.querySelectorAll( '.ts-inner' );
			wrap.addEventListener( 'mouseenter', () => {
				inners.forEach( el => ( el.style.animationPlayState = 'paused' ) );
			} );
			wrap.addEventListener( 'mouseleave', () => {
				inners.forEach( el => ( el.style.animationPlayState = '' ) );
			} );
		}
	} );
}
