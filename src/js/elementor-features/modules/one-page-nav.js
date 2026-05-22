/**
 * One Page Nav widget handler.
 * Highlights the active dot as the user scrolls to each target section.
 */
export function initOnePageNav( root = document ) {
	root.querySelectorAll( '.raw-addons-one-page-nav' ).forEach( ( nav ) => {
		if ( nav.__opnInit ) return;
		nav.__opnInit = true;

		const offset   = parseInt( nav.dataset.offset || '0', 10 );
		const duration = parseInt( nav.dataset.duration || '600', 10 );
		const items    = [ ...nav.querySelectorAll( '.opn-item[data-section]' ) ];

		if ( ! items.length ) return;

		// Smooth scroll on dot click
		items.forEach( ( item ) => {
			const link = item.querySelector( '.opn-link' );
			if ( ! link ) return;

			link.addEventListener( 'click', ( e ) => {
				const sectionId = item.dataset.section;
				const target    = sectionId ? document.getElementById( sectionId ) : null;

				if ( ! target ) return;
				e.preventDefault();

				const top = target.getBoundingClientRect().top + window.scrollY - offset;
				window.scrollTo( { top, behavior: 'smooth' } );
			} );
		} );

		// Active section tracking
		function updateActive() {
			const scrollMid = window.scrollY + window.innerHeight / 2;
			let activeIndex = 0;

			items.forEach( ( item, i ) => {
				const sectionId = item.dataset.section;
				const section   = sectionId ? document.getElementById( sectionId ) : null;
				if ( ! section ) return;

				const top = section.offsetTop - offset;
				if ( scrollMid >= top ) activeIndex = i;
			} );

			items.forEach( ( item, i ) => {
				item.classList.toggle( 'is-active', i === activeIndex );
			} );
		}

		updateActive();
		window.addEventListener( 'scroll', updateActive, { passive: true } );
	} );
}
