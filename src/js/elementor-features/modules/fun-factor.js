export function initFunFactor( root ) {
	root.querySelectorAll( '.raw-addons-fun-factor .ff-card[data-ff]' ).forEach( card => {
		if ( card._ffBound ) return;
		card._ffBound = true;

		const cfg        = JSON.parse( card.dataset.ff || '{}' );
		const numEl      = card.querySelector( '.ff-number' );
		const ringFill   = card.querySelector( '.ff-ring-fill' );
		if ( ! numEl ) return;

		let started = false;

		const start = cfg.start  || 0;
		const end   = cfg.end    || 0;
		const dur   = cfg.duration || 2000;
		const sep   = cfg.separator || false;
		// Decimals the user typed (from PHP); 0 keeps the old whole-number count.
		const dec   = Math.min( Math.max( parseInt( cfg.decimals, 10 ) || 0, 0 ), 6 );

		const format = n => {
			const fixed = Number( n.toFixed( dec ) );
			return sep
				? fixed.toLocaleString( undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec } )
				: fixed.toFixed( dec );
		};

		const animate = () => {
			if ( started ) return;
			started = true;

			const startTime = performance.now();

			// Ring: compute circumference once
			let circ = 0;
			if ( ringFill ) {
				const r = parseFloat( ringFill.getAttribute( 'r' ) || 60 );
				circ = 2 * Math.PI * r;
				ringFill.style.strokeDasharray  = circ;
				ringFill.style.strokeDashoffset = circ;
			}

			const tick = now => {
				const elapsed = now - startTime;
				const progress = Math.min( elapsed / dur, 1 );
				const ease = easeOutQuart( progress );
				const current = start + ( end - start ) * ease;

				numEl.textContent = format( current );

				if ( ringFill ) {
					const offset = circ - ( circ * ( current / end ) );
					ringFill.style.strokeDashoffset = offset;
				}

				if ( progress < 1 ) {
					requestAnimationFrame( tick );
				} else {
					numEl.textContent = format( end );
					if ( ringFill ) ringFill.style.strokeDashoffset = circ - circ;
				}
			};

			requestAnimationFrame( tick );
		};

		const observer = new IntersectionObserver(
			entries => {
				if ( entries[ 0 ].isIntersecting ) {
					animate();
					observer.disconnect();
				}
			},
			{ threshold: 0.3 }
		);

		observer.observe( card );
	} );
}

function easeOutQuart( t ) {
	return 1 - Math.pow( 1 - t, 4 );
}
