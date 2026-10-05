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

		// How much of the window top the pinned nav covers: its sticky top
		// (admin bar + offset, from the inline style) plus its height — except
		// the sidebar (L2) and floating dots (L9), which sit beside the content.
		const coveredTop = () => {
			const top = parseFloat( getComputedStyle( nav ).top ) || 0;
			return [ 'layout-2', 'layout-9' ].includes( layout ) ? top : top + nav.offsetHeight;
		};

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
					const offset = coveredTop();
					const top = target.getBoundingClientRect().top + window.scrollY - offset;
					window.scrollTo( { top, behavior: 'smooth' } );
				}
				activate( idx );
			} );
		} );

		// Highlight active nav item on scroll via IntersectionObserver
		if ( typeof IntersectionObserver !== 'undefined' ) {
			const stickyH = Math.round( coveredTop() );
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

		// Floating dots (L9) are fixed to the window: show them only while the
		// widget itself is on screen.
		if ( layout === 'layout-9' && typeof IntersectionObserver !== 'undefined' ) {
			new IntersectionObserver(
				( [ e ] ) => wrap.classList.toggle( 'is-in-view', e.isIntersecting ),
				{ threshold: 0 }
			).observe( wrap.querySelector( '.sct-body' ) || wrap );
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
