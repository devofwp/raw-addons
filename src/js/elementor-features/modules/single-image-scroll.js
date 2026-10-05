export function initSingleImageScroll( root ) {
	root.querySelectorAll( '.raw-addons-single-image-scroll[data-sis]' ).forEach( outer => {
		if ( outer._sisBound ) return;
		outer._sisBound = true;

		const cfg    = JSON.parse( outer.dataset.sis || '{}' );
		const layout = cfg.layout  || 'layout-1';
		const speed  = cfg.speed   || 0.4;
		const img    = outer.querySelector( '.sis-img' );

		// Layouts with IntersectionObserver reveal
		const revealLayouts = [ 'layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6', 'layout-8', 'layout-10' ];

		if ( revealLayouts.includes( layout ) ) {
			const observer = new IntersectionObserver( entries => {
				if ( entries[ 0 ].isIntersecting ) {
					outer.classList.add( 'is-visible' );
					observer.disconnect();
				}
			}, { threshold: 0.2 } );
			observer.observe( outer );
		}

		// Layout 1 — Parallax on scroll
		if ( layout === 'layout-1' && img ) {
			// Scale with the intensity so the travel never exceeds the image's
			// overscan: at most ±(scale − 1) / 2 of the height, else edges show.
			const scale    = 1 + speed * 0.3;
			const onScroll = () => {
				const rect     = outer.getBoundingClientRect();
				const wh       = window.innerHeight;
				const progress = Math.min( 1, Math.max( 0, ( wh - rect.top ) / ( wh + rect.height ) ) );
				const offset   = ( progress - 0.5 ) * ( scale - 1 ) * rect.height / scale;
				img.style.transform = `scale(${scale}) translateY(${offset}px)`;
			};
			window.addEventListener( 'scroll', onScroll, { passive: true } );
			onScroll();
		}

		// Layout 9 — Tilt parallax on mousemove
		if ( layout === 'layout-9' ) {
			const figure = outer.querySelector( '.sis-figure' );
			if ( ! figure ) return;
			figure.addEventListener( 'mousemove', e => {
				const rect = figure.getBoundingClientRect();
				const cx   = rect.width  / 2;
				const cy   = rect.height / 2;
				const x    = ( e.clientX - rect.left - cx ) / cx;
				const y    = ( e.clientY - rect.top  - cy ) / cy;
				figure.style.transform = `perspective(700px) rotateY(${x * 8}deg) rotateX(${-y * 6}deg)`;
				if ( img ) img.style.transform = `scale(1.04) translate(${x * -8}px, ${y * -6}px)`;
			} );
			figure.addEventListener( 'mouseleave', () => {
				figure.style.transform = '';
				if ( img ) img.style.transform = '';
			} );
		}
	} );
}
