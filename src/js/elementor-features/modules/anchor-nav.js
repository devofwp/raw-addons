// Anchor Nav: highlight the link of the section in view and keep it visible
// in the horizontally scrolling row.
export function initAnchorNav( root ) {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	root.querySelectorAll( '.ran[data-ran-spy]' ).forEach( ( nav ) => {
		if ( nav.dataset.ranReady ) {
			return;
		}
		nav.dataset.ranReady = '1';

		const links = new Map();
		nav.querySelectorAll( 'a[href^="#"]' ).forEach( ( a ) => links.set( a.getAttribute( 'href' ).slice( 1 ), a ) );

		const io = new IntersectionObserver(
			( entries ) => {
				entries.forEach( ( en ) => {
					if ( ! en.isIntersecting || ! links.has( en.target.id ) ) {
						return;
					}
					links.forEach( ( a ) => {
						a.classList.remove( 'is-active' );
						a.removeAttribute( 'aria-current' );
					} );
					const a = links.get( en.target.id );
					a.classList.add( 'is-active' );
					a.setAttribute( 'aria-current', 'location' );
					nav.scrollTo( { left: a.offsetLeft - ( nav.clientWidth - a.offsetWidth ) / 2, behavior: 'smooth' } );
				} );
			},
			{ rootMargin: '-45% 0px -50% 0px' }
		);

		links.forEach( ( a, id ) => {
			const target = document.getElementById( id );
			if ( target ) {
				io.observe( target );
			}
		} );
	} );
}
