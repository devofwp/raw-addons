export function initCountdown( root ) {
	root.querySelectorAll( '.raw-addons-countdown[data-cd]' ).forEach( ( el ) => {
		let cfg;
		try { cfg = JSON.parse( el.dataset.cd ); } catch ( e ) { return; }

		const { timezone, dueLocal, expiryAction, expiryRedirect } = cfg;
		let { dueTs } = cfg;

		// Visitor Local Timezone: read the due date's clock time in the
		// browser's own timezone instead of the server's UTC timestamp.
		if ( 'user' === timezone && Array.isArray( dueLocal ) && dueLocal.length >= 5 ) {
			const [ y, mo, d, h, mi, s = 0 ] = dueLocal.map( Number );
			const local = new Date( y, mo, d, h, mi, s ).getTime();
			if ( ! Number.isNaN( local ) ) dueTs = local;
		}
		const units = { days: null, hours: null, minutes: null, seconds: null };

		[ 'days', 'hours', 'minutes', 'seconds' ].forEach( ( k ) => {
			units[ k ] = el.querySelector( `.cd-${ k } .cd-number` );
		} );

		// SVG ring helpers for layout-2
		const rings = {
			days:    el.querySelector( '.cd-ring-days' ),
			hours:   el.querySelector( '.cd-ring-hours' ),
			minutes: el.querySelector( '.cd-ring-minutes' ),
			seconds: el.querySelector( '.cd-ring-seconds' ),
		};
		const CIRCUMFERENCE = 276.46; // 2π × 44

		function setRing( ring, value, max ) {
			if ( ! ring ) return;
			const offset = CIRCUMFERENCE - ( value / max ) * CIRCUMFERENCE;
			ring.style.strokeDashoffset = offset;
		}

		function pad( n ) {
			return String( n ).padStart( 2, '0' );
		}

		function tick() {
			const now    = Date.now();
			let   diff   = Math.max( 0, dueTs - now );

			const d = Math.floor( diff / 86400000 );           diff -= d * 86400000;
			const h = Math.floor( diff / 3600000 );            diff -= h * 3600000;
			const m = Math.floor( diff / 60000 );              diff -= m * 60000;
			const s = Math.floor( diff / 1000 );

			if ( units.days    ) units.days.textContent    = pad( d );
			if ( units.hours   ) units.hours.textContent   = pad( h );
			if ( units.minutes ) units.minutes.textContent = pad( m );
			if ( units.seconds ) units.seconds.textContent = pad( s );

			setRing( rings.days,    d, 365 );
			setRing( rings.hours,   h, 24 );
			setRing( rings.minutes, m, 60 );
			setRing( rings.seconds, s, 60 );

			// Flip-card animation hint
			el.querySelectorAll( '.cd-item' ).forEach( ( item ) => {
				item.classList.toggle( 'is-flipping', false );
			} );

			if ( dueTs - now <= 0 ) {
				clearInterval( timer );
				handleExpiry();
			}
		}

		function handleExpiry() {
			if ( 'hide' === expiryAction ) {
				el.style.display = 'none';
				return;
			}
			if ( 'redirect' === expiryAction && expiryRedirect ) {
				window.location.href = expiryRedirect;
				return;
			}
			const msg = el.querySelector( '.cd-expired-message' );
			if ( msg ) {
				el.querySelector( '.cd-items' )?.classList.add( 'is-hidden' );
				msg.removeAttribute( 'hidden' );
			}
		}

		tick();
		const timer = setInterval( tick, 1000 );
	} );
}
