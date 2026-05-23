export function initPricingTablePro( root ) {
	root.querySelectorAll( '.ptp-wrap' ).forEach( ( wrap ) => {
		if ( wrap._bound ) return;
		wrap._bound = true;

		const grid    = wrap.querySelector( '.ptp-grid' );
		const buttons = wrap.querySelectorAll( '.ptp-toggle-btn' );

		if ( ! grid || ! buttons.length ) return;

		function switchPeriod( period ) {
			buttons.forEach( ( btn ) => {
				const active = btn.dataset.ptpPeriod === period;
				btn.classList.toggle( 'is-active', active );
				btn.setAttribute( 'aria-pressed', String( active ) );
			} );

			grid.querySelectorAll( '.ptp-price-wrap' ).forEach( ( pw ) => {
				if ( pw.dataset.ptpPeriod === period ) {
					pw.removeAttribute( 'hidden' );
				} else {
					pw.setAttribute( 'hidden', '' );
				}
			} );
		}

		buttons.forEach( ( btn ) => {
			btn.addEventListener( 'click', () => switchPeriod( btn.dataset.ptpPeriod ) );
		} );
	} );
}
