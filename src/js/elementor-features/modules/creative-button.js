export function initCreativeButton( root ) {
	root.querySelectorAll( '.raw-addons-creative-button [data-cb-layout="layout-7"]' ).forEach( btn => {
		if ( btn._cbBound ) return;
		btn._cbBound = true;

		btn.addEventListener( 'click', e => {
			const ripple = btn.querySelector( '.cb-ripple-el' );
			if ( ! ripple ) return;

			const rect   = btn.getBoundingClientRect();
			const size   = Math.max( rect.width, rect.height ) * 2;
			const x      = e.clientX - rect.left - size / 2;
			const y      = e.clientY - rect.top  - size / 2;

			ripple.style.cssText = `width:${size}px;height:${size}px;left:${x}px;top:${y}px;`;
			btn.classList.remove( 'is-rippling' );
			void btn.offsetWidth; // reflow
			btn.classList.add( 'is-rippling' );

			const done = () => btn.classList.remove( 'is-rippling' );
			ripple.removeEventListener( 'animationend', done );
			ripple.addEventListener( 'animationend', done, { once: true } );
		} );
	} );
}
