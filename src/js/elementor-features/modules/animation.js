/**
 * Entrance Animation+ — toggles a class on the element when it enters
 * the viewport. The CSS keyframes for each animation type are in
 * src/scss/elementor-features.
 */

const BOUND = '__rawaddAnimBound';

export function initAnimations( scope = document ) {
	const root = scope === document ? document : scope;
	const targets = root.querySelectorAll( '[data-rawadd-anim]' );
	if ( targets.length === 0 ) return;

	if ( typeof IntersectionObserver === 'undefined' ) {
		// Old browsers — just reveal everything.
		targets.forEach( ( el ) => el.classList.add( 'rawadd-anim-in' ) );
		return;
	}

	targets.forEach( ( el ) => {
		if ( el[ BOUND ] ) return;
		el[ BOUND ] = true;

		const duration = parseInt(
			el.getAttribute( 'data-rawadd-anim-duration' ) || '700',
			10
		);
		const delay = parseInt(
			el.getAttribute( 'data-rawadd-anim-delay' ) || '0',
			10
		);
		el.style.setProperty( '--rawadd-anim-duration', `${ duration }ms` );
		el.style.setProperty( '--rawadd-anim-delay', `${ delay }ms` );

		const threshold = Math.max(
			0,
			Math.min(
				1,
				parseInt( el.getAttribute( 'data-rawadd-anim-threshold' ) || '15', 10 ) / 100
			)
		);
		const once = el.getAttribute( 'data-rawadd-anim-once' ) !== 'no';

		const observer = new IntersectionObserver(
			( entries ) => {
				entries.forEach( ( entry ) => {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'rawadd-anim-in' );
						if ( once ) observer.unobserve( entry.target );
					} else if ( ! once ) {
						entry.target.classList.remove( 'rawadd-anim-in' );
					}
				} );
			},
			{ threshold }
		);
		observer.observe( el );
	} );
}
