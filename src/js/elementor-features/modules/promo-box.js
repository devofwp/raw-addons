export function initPromoBox( root ) {
	// Countdown timers
	root.querySelectorAll( '.pb-countdown' ).forEach( ( el ) => {
		if ( el._bound ) return;
		el._bound = true;

		const end = new Date( el.dataset.pbCountdown ).getTime();
		if ( isNaN( end ) ) return;

		function tick() {
			const diff = end - Date.now();
			if ( diff <= 0 ) {
				[ 'd', 'h', 'm', 's' ].forEach( ( u ) => {
					const span = el.querySelector( `[data-unit="${ u }"]` );
					if ( span ) span.textContent = '00';
				} );
				return;
			}
			const d = Math.floor( diff / 86400000 );
			const h = Math.floor( ( diff % 86400000 ) / 3600000 );
			const m = Math.floor( ( diff % 3600000 ) / 60000 );
			const s = Math.floor( ( diff % 60000 ) / 1000 );
			const map = { d, h, m, s };
			Object.entries( map ).forEach( ( [ u, v ] ) => {
				const span = el.querySelector( `[data-unit="${ u }"]` );
				if ( span ) span.textContent = String( v ).padStart( 2, '0' );
			} );
		}

		tick();
		setInterval( tick, 1000 );
	} );

	// Coupon copy buttons
	root.querySelectorAll( '[data-pb-copy]' ).forEach( ( btn ) => {
		if ( btn._bound ) return;
		btn._bound = true;

		btn.addEventListener( 'click', () => {
			const code = btn.dataset.pbCopy;
			if ( navigator.clipboard ) {
				navigator.clipboard.writeText( code ).then( () => showMsg( btn ) );
			} else {
				const ta = document.createElement( 'textarea' );
				ta.value = code;
				ta.style.position = 'fixed';
				ta.style.opacity = '0';
				document.body.appendChild( ta );
				ta.select();
				document.execCommand( 'copy' );
				document.body.removeChild( ta );
				showMsg( btn );
			}
		} );
	} );
}

function showMsg( btn ) {
	const msg = btn.closest( '.pb-coupon' )?.querySelector( '.pb-copy-msg' );
	if ( ! msg ) return;
	msg.textContent = '✓ Copied!';
	setTimeout( () => { msg.textContent = ''; }, 2000 );
}
