export function initScrollTabs( root ) {
	root.querySelectorAll( '.sct-wrap' ).forEach( ( wrap ) => {
		if ( wrap._bound ) return;
		wrap._bound = true;

		const nav      = wrap.querySelector( '.sct-nav' );
		const items    = [ ...wrap.querySelectorAll( '.sct-nav-item' ) ];
		const sections = [ ...wrap.querySelectorAll( '.sct-section' ) ];
		const cfg      = JSON.parse( wrap.dataset.sct || '{}' );
		const layout   = cfg.layout || 'layout-1';

		if ( ! nav || ! items.length ) return;

		// Activate a tab by index
		const activate = ( idx ) => {
			items.forEach( ( it, i ) => {
				it.classList.toggle( 'is-active', i === idx );
				it.setAttribute( 'aria-selected', i === idx ? 'true' : 'false' );
			} );
		};

		// Click nav items
		items.forEach( ( item, idx ) => {
			item.addEventListener( 'click', ( e ) => {
				e.preventDefault();
				const target = sections[ idx ];
				if ( target ) {
					const offset = parseInt( cfg.stickyTop || 0 ) + ( nav.offsetHeight || 0 );
					const top = target.getBoundingClientRect().top + window.scrollY - offset;
					window.scrollTo( { top, behavior: 'smooth' } );
				}
				activate( idx );
			} );
		} );

		// Highlight active nav item on scroll via IntersectionObserver
		if ( typeof IntersectionObserver !== 'undefined' ) {
			const stickyH = ( nav.offsetHeight || 60 ) + parseInt( cfg.stickyTop || 0 );
			const obs = new IntersectionObserver(
				( entries ) => {
					entries.forEach( ( entry ) => {
						if ( entry.isIntersecting ) {
							const idx = sections.indexOf( entry.target );
							if ( idx >= 0 ) activate( idx );
						}
					} );
				},
				{ rootMargin: `-${ stickyH }px 0px -60% 0px`, threshold: 0 }
			);
			sections.forEach( ( s ) => obs.observe( s ) );
		}

		// Sticky class for box-shadow
		if ( layout !== 'layout-9' ) {
			const sentinelBefore = document.createElement( 'div' );
			wrap.insertAdjacentElement( 'afterbegin', sentinelBefore );
			const sentinel = new IntersectionObserver(
				( [ e ] ) => nav.classList.toggle( 'is-stuck', ! e.isIntersecting ),
				{ threshold: 1.0 }
			);
			sentinel.observe( sentinelBefore );
		}
	} );
}
