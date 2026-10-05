export function initScrollSequence( root ) {
	root.querySelectorAll( '.ssq-outer' ).forEach( ( outer ) => {
		if ( outer._bound ) return;
		outer._bound = true;

		const cfg        = JSON.parse( outer.dataset.ssq || '{}' );
		const layout     = cfg.layout || 'layout-1';
		const frameCount = parseInt( cfg.frameCount || 0 );
		if ( frameCount < 2 ) return;

		const frames    = [ ...outer.querySelectorAll( '.ssq-frame' ) ];
		const progress  = outer.querySelector( '.ssq-progress-bar' );
		const counter   = outer.querySelector( '.ssq-current' );

		let activeIdx = 0;

		const showFrame = ( idx ) => {
			const clamped = Math.max( 0, Math.min( frameCount - 1, idx ) );
			if ( clamped === activeIdx && frames[ clamped ].classList.contains( 'is-active' ) ) return;

			frames[ activeIdx ]?.classList.remove( 'is-active' );
			frames[ clamped ]?.classList.add( 'is-active' );
			activeIdx = clamped;

			if ( counter ) counter.textContent = clamped + 1;
		};

		const onScroll = () => {
			const rect  = outer.getBoundingClientRect();
			// The sticky box (not the window) is what stays put while the
			// outer scrolls past, so the run length is outer − box.
			const sticky = outer.querySelector( '.ssq-sticky' );
			const total  = outer.offsetHeight - ( sticky ? sticky.offsetHeight : window.innerHeight );
			if ( total <= 0 ) return;

			const prog = Math.max( 0, Math.min( 1, -rect.top / total ) );
			const idx  = Math.min( frameCount - 1, Math.floor( prog * frameCount ) );

			showFrame( idx );

			if ( progress ) {
				progress.style.width = ( prog * 100 ).toFixed( 1 ) + '%';
			}
		};

		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();

		// Eagerly preload all frame images
		frames.forEach( ( f ) => {
			const img = f.querySelector( 'img' );
			if ( img && img.getAttribute( 'loading' ) === 'lazy' ) {
				img.setAttribute( 'loading', 'eager' );
			}
		} );
	} );
}
