/**
 * Sticky Element — applies inline `top` offset and the breakpoint class
 * that drives the disable-below media query in CSS.
 *
 * The sticky behaviour itself is `position: sticky` set from the SCSS,
 * which works inside Elementor sections, columns and containers.
 */

const BOUND = '__rawaddStickyBound';

export function initSticky( scope = document ) {
	const root = scope === document ? document : scope;
	root.querySelectorAll( '[data-rawadd-sticky="yes"]' ).forEach( ( el ) => {
		if ( el[ BOUND ] ) return;
		el[ BOUND ] = true;

		const offset = parseInt( el.getAttribute( 'data-rawadd-sticky-offset' ) || '0', 10 );
		if ( ! Number.isNaN( offset ) ) {
			el.style.top = `${ offset }px`;

			// Header Builder: the <header> wrapper is what sticks (see style.scss).
			const wrap = el.parentElement && el.parentElement.parentElement;
			if ( wrap && wrap.classList.contains( 'raw-addons-header-builder' ) ) {
				wrap.style.setProperty( '--rawadd-sticky-top', `${ offset }px` );
			}
		}

		const breakpoint = el.getAttribute( 'data-rawadd-sticky-breakpoint' );
		if ( breakpoint ) {
			el.classList.add( `rawadd-sticky-disable-${ breakpoint }` );
		}
	} );
}
