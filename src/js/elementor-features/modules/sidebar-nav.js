// Sidebar Nav: filter box, mobile toggle, and keep the current link in view
// when the sidebar scrolls inside itself.
export function initSidebarNav( root ) {
	root.querySelectorAll( '[data-rsn]' ).forEach( ( nav ) => {
		if ( nav.dataset.rsnReady ) {
			return;
		}
		nav.dataset.rsnReady = '1';

		const toggle = nav.querySelector( '.rsn-toggle' );
		if ( toggle ) {
			toggle.addEventListener( 'click', () => {
				const open = nav.classList.toggle( 'is-open' );
				toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			} );
		}

		const input = nav.querySelector( '[data-rsn-filter]' );
		const groups = [ ...nav.querySelectorAll( '.rsn-group' ) ];
		const empty = nav.querySelector( '.rsn-empty' );
		if ( input ) {
			input.addEventListener( 'input', () => {
				const q = input.value.trim().toLowerCase();
				let any = false;
				nav.querySelectorAll( '.rsn-links li' ).forEach( ( li ) => {
					li.hidden = !! q && ! ( li.dataset.rsnName || '' ).includes( q );
					any = any || ! li.hidden;
				} );
				groups.forEach( ( g ) => {
					const hits = g.querySelectorAll( 'li:not([hidden])' ).length;
					g.hidden = ! hits;
					g.open = q ? hits > 0 : '1' === g.dataset.rsnOpen;
				} );
				if ( empty ) {
					empty.hidden = any;
				}
			} );
		}

		// Scroll the current link into the middle of a self-scrolling sidebar.
		const inner = nav.querySelector( '.rsn-inner' );
		const current = nav.querySelector( '.rsn-links a.is-current' );
		if ( inner && current && inner.scrollHeight > inner.clientHeight ) {
			const box = inner.getBoundingClientRect();
			const r = current.getBoundingClientRect();
			if ( r.bottom > box.bottom - 40 ) {
				inner.scrollTop += r.top - box.top - box.height / 3;
			}
		}
	} );
}
