export function initAdvancedTab( root ) {
	root.querySelectorAll( '.raw-addons-advanced-tab' ).forEach( ( wrap ) => {
		const tabs   = Array.from( wrap.querySelectorAll( '.at-nav .at-tab' ) );
		const panels = Array.from( wrap.querySelectorAll( '.at-panels .at-panel' ) );

		tabs.forEach( ( tab, idx ) => {
			tab.addEventListener( 'click', () => activate( tabs, panels, idx ) );

			tab.addEventListener( 'keydown', ( e ) => {
				let next = idx;
				if ( e.key === 'ArrowRight' || e.key === 'ArrowDown' ) {
					next = ( idx + 1 ) % tabs.length;
				} else if ( e.key === 'ArrowLeft' || e.key === 'ArrowUp' ) {
					next = ( idx - 1 + tabs.length ) % tabs.length;
				} else if ( e.key === 'Home' ) {
					next = 0;
				} else if ( e.key === 'End' ) {
					next = tabs.length - 1;
				} else {
					return;
				}
				e.preventDefault();
				activate( tabs, panels, next );
				tabs[ next ].focus();
			} );
		} );
	} );
}

function activate( tabs, panels, idx ) {
	tabs.forEach( ( t, i ) => {
		const isActive = i === idx;
		t.classList.toggle( 'is-active', isActive );
		t.setAttribute( 'aria-selected', isActive ? 'true' : 'false' );
		t.setAttribute( 'tabindex', isActive ? '0' : '-1' );
	} );

	panels.forEach( ( p, i ) => {
		const isActive = i === idx;
		p.classList.toggle( 'is-active', isActive );
		if ( isActive ) {
			p.removeAttribute( 'hidden' );
		} else {
			p.setAttribute( 'hidden', '' );
		}
	} );
}
