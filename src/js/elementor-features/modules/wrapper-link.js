/**
 * Wrapper Link — makes a section / container clickable.
 *
 * Inner anchors, buttons, and form controls keep their own behavior so the
 * wrapper click is ignored when the original target is interactive.
 */

const BOUND = '__rawaddWrapperLinkBound';

export function initWrapperLinks( scope = document ) {
	const root = scope === document ? document : scope;
	const targets = root.querySelectorAll( '[data-rawadd-wrapper-link]' );
	targets.forEach( ( el ) => {
		if ( el[ BOUND ] ) return;
		el[ BOUND ] = true;

		el.style.cursor = 'pointer';

		el.addEventListener( 'click', ( e ) => {
			if (
				e.target.closest(
					'a, button, input, textarea, select, label, [contenteditable="true"]'
				)
			) {
				return;
			}
			const url = el.getAttribute( 'data-rawadd-wrapper-link' );
			if ( ! url ) return;

			const target = el.getAttribute( 'data-rawadd-wrapper-target' );
			if ( target === '_blank' ) {
				const nofollow = el.getAttribute(
					'data-rawadd-wrapper-nofollow'
				);
				const rel = nofollow ? 'noopener noreferrer nofollow' : 'noopener noreferrer';
				const win = window.open( url, '_blank', rel );
				if ( win ) win.opener = null;
			} else {
				window.location.href = url;
			}
		} );
	} );
}
