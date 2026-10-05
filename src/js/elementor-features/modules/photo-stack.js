export function initPhotoStack( root ) {
	// Layout 8 — Circular Arc: position items along a semi-circle
	root.querySelectorAll( '.raw-addons-photo-stack[data-ps-layout="layout-8"]' ).forEach( wrap => {
		if ( wrap._psBound ) return;
		wrap._psBound = true;

		const items = Array.from( wrap.querySelectorAll( '.ps-item' ) );
		const n     = items.length;
		if ( ! n ) return;

		// Scale the arc to the photo so it fans the same at every breakpoint.
		const photo    = items[ 0 ].querySelector( '.ps-photo' );
		const pw       = photo ? photo.offsetWidth : 200;
		const startDeg = -60;
		// …but never wider than the wrapper: the end photos sit at ±sin(60°)·r.
		const room     = ( wrap.clientWidth - pw * 1.3 ) / 2 / Math.sin( Math.PI / 3 ); // 1.3: the end photos are tilted 18°
		const radius   = Math.max( 0, Math.min( pw * 1.3, room ) );
		const totalDeg = 120;

		// Write custom properties, not a transform: an inline transform would
		// beat the stylesheet's :hover scale.
		items.forEach( ( item, i ) => {
			const deg = startDeg + ( totalDeg / ( n - 1 || 1 ) ) * i;
			const rad = ( deg * Math.PI ) / 180;
			item.style.setProperty( '--ps-tx', Math.sin( rad ) * radius + 'px' );
			item.style.setProperty( '--ps-ty', ( radius - Math.cos( rad ) * radius ) + 'px' );
			item.style.setProperty( '--ps-rot', deg * 0.3 + 'deg' );
			item.style.zIndex = n - i;
		} );
	} );

	// Layout 10 — Hover Reveal: stagger items into view
	root.querySelectorAll( '.raw-addons-photo-stack[data-ps-layout="layout-10"]' ).forEach( wrap => {
		if ( wrap._psBound ) return;
		wrap._psBound = true;

		const items  = Array.from( wrap.querySelectorAll( '.ps-item' ) );
		let   timers = [];
		const clear  = () => {
			timers.forEach( clearTimeout );
			timers = [];
		};

		wrap.addEventListener( 'mouseenter', () => {
			clear();
			items.forEach( ( item, i ) => {
				timers.push( setTimeout( () => item.classList.add( 'is-revealed' ), i * 80 ) );
			} );
		} );

		// Cancel pending staggers, or a quick in-and-out leaves cards fanned.
		wrap.addEventListener( 'mouseleave', () => {
			clear();
			items.forEach( item => item.classList.remove( 'is-revealed' ) );
		} );
	} );
}
