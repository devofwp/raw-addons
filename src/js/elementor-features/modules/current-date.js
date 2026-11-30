/**
 * Current Date — the server prints today's date. A page served from a cache on a
 * later day would show a stale date, so when the reader's own date differs, the
 * text is rebuilt with Intl in the page's language. Same day: nothing changes.
 */

const RCD_PARTS = {
	full: { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' },
	long: { weekday: 'long', day: 'numeric', month: 'long' },
	medium: { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' },
	date: { day: 'numeric', month: 'long', year: 'numeric' },
	site: { day: 'numeric', month: 'long', year: 'numeric' },
};

export function initCurrentDate( root ) {
	const now = new Date();
	const pad = ( n ) => String( n ).padStart( 2, '0' );
	const ymd = `${ now.getFullYear() }-${ pad( now.getMonth() + 1 ) }-${ pad( now.getDate() ) }`;
	const lang = document.documentElement.lang || undefined;

	root.querySelectorAll( '.rcd-date[data-rcd]' ).forEach( ( el ) => {
		if ( el.getAttribute( 'datetime' ) === ymd ) {
			return;
		}
		const parts = RCD_PARTS[ el.getAttribute( 'data-rcd' ) ] || RCD_PARTS.full;
		try {
			el.textContent = now.toLocaleDateString( lang, parts );
			el.setAttribute( 'datetime', ymd );
		} catch ( e ) {
			// Unknown locale: keep the server's date.
		}
	} );
}
