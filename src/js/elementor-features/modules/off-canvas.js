/**
 * Off Canvas widget handler.
 * Scope-aware: only initialises panels within the given root element.
 */
export function initOffCanvas( root = document ) {
	root.querySelectorAll( '.raw-addons-off-canvas' ).forEach( ( widget ) => {
		if ( widget.__ocInit ) return;
		widget.__ocInit = true;

		const trigger    = widget.querySelector( '.oc-trigger' );
		const overlay    = widget.querySelector( '.oc-overlay' );
		const panel      = widget.querySelector( '.oc-panel' );
		const closeBtn   = widget.querySelector( '.oc-close' );
		const closeOnOverlay = widget.dataset.closeOverlay !== 'no';

		if ( ! trigger || ! panel ) return;

		function open() {
			widget.classList.add( 'is-open' );
			trigger.setAttribute( 'aria-expanded', 'true' );
			panel.setAttribute( 'aria-hidden', 'false' );
			if ( overlay ) overlay.setAttribute( 'aria-hidden', 'false' );
			document.body.style.overflow = 'hidden';
		}

		function close() {
			widget.classList.remove( 'is-open' );
			trigger.setAttribute( 'aria-expanded', 'false' );
			panel.setAttribute( 'aria-hidden', 'true' );
			if ( overlay ) overlay.setAttribute( 'aria-hidden', 'true' );
			document.body.style.overflow = '';
		}

		trigger.addEventListener( 'click', open );
		if ( closeBtn ) closeBtn.addEventListener( 'click', close );
		if ( overlay && closeOnOverlay ) overlay.addEventListener( 'click', close );

		document.addEventListener( 'keydown', ( e ) => {
			if ( e.key === 'Escape' && widget.classList.contains( 'is-open' ) ) close();
		} );
	} );
}
