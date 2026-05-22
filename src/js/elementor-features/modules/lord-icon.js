export function initLordIcon( root ) {
	// The lordicon web-component is loaded via wp_enqueue_script in the template.
	// This module handles editor re-mounts and ensures the custom element is
	// defined before lord-icon elements are re-attached in the preview.
	root.querySelectorAll( 'lord-icon' ).forEach( ( el ) => {
		if ( el._bound ) return;
		el._bound = true;

		// Trigger a refresh when the element enters the viewport so animations
		// start from the right state after Elementor editor re-renders.
		if ( typeof IntersectionObserver !== 'undefined' ) {
			const obs = new IntersectionObserver( ( [ entry ] ) => {
				if ( entry.isIntersecting && typeof el.refresh === 'function' ) {
					el.refresh();
				}
			}, { threshold: 0.2 } );
			obs.observe( el );
		}
	} );
}
