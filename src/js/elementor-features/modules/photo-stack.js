export function initPhotoStack( root ) {
	// Layout 8 — Circular Arc: position items along a semi-circle
	root.querySelectorAll( '.raw-addons-photo-stack[data-ps-layout="layout-8"]' ).forEach( wrap => {
		if ( wrap._psBound ) return;
		wrap._psBound = true;

		const items = Array.from( wrap.querySelectorAll( '.ps-item' ) );
		const n     = items.length;
		if ( ! n ) return;

		const radius    = 120;
		const startDeg  = -60;
		const totalDeg  = 120;

		items.forEach( ( item, i ) => {
			const deg = startDeg + ( totalDeg / ( n - 1 || 1 ) ) * i;
			const rad = ( deg * Math.PI ) / 180;
			const tx  = Math.sin( rad ) * radius;
			const ty  = -Math.cos( rad ) * radius + radius;
			item.style.transform = `translate(${tx}px, ${ty}px) rotate(${deg * 0.3}deg)`;
			item.style.zIndex    = n - i;
		} );
	} );

	// Layout 10 — Hover Reveal: stagger items into view
	root.querySelectorAll( '.raw-addons-photo-stack[data-ps-layout="layout-10"]' ).forEach( wrap => {
		if ( wrap._psBound ) return;
		wrap._psBound = true;

		const items = Array.from( wrap.querySelectorAll( '.ps-item' ) );
		const fan   = [ -18, -9, 0, 9, 18 ];

		wrap.addEventListener( 'mouseenter', () => {
			items.forEach( ( item, i ) => {
				const angle = fan[ i % fan.length ];
				item.style.setProperty( '--ps-rot', angle + 'deg' );
				setTimeout( () => item.classList.add( 'is-revealed' ), i * 80 );
			} );
		} );

		wrap.addEventListener( 'mouseleave', () => {
			items.forEach( item => item.classList.remove( 'is-revealed' ) );
		} );
	} );
}
