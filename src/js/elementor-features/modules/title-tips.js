export function initTitleTips( root ) {
	root.querySelectorAll( '.raw-addons-title-tips[data-tt]' ).forEach( wrap => {
		if ( wrap._ttBound ) return;
		wrap._ttBound = true;

		const cfg     = JSON.parse( wrap.dataset.tt || '{}' );
		const trigger = cfg.trigger || 'hover';

		wrap.querySelectorAll( '.tt-trigger-wrap' ).forEach( item => {
			const btn     = item.querySelector( '.tt-trigger' );
			const box     = item.querySelector( '.tt-box' );
			if ( ! btn || ! box ) return;

			// Determine position from layout class on parent
			const pos = getLayoutPos( wrap );
			item.dataset.ttPos = pos;
			box.setAttribute( 'aria-hidden', 'true' );

			const show = () => {
				item.classList.add( 'is-visible' );
				box.setAttribute( 'aria-hidden', 'false' );
				keepInViewport( item, box, pos );
			};
			const hide = () => {
				item.classList.remove( 'is-visible' );
				box.setAttribute( 'aria-hidden', 'true' );
			};

			if ( trigger === 'hover' ) {
				item.addEventListener( 'mouseenter', show );
				item.addEventListener( 'mouseleave', hide );
				item.addEventListener( 'focusin',    show );
				item.addEventListener( 'focusout',   hide );
			} else {
				btn.addEventListener( 'click', e => {
					e.stopPropagation();
					if ( item.classList.contains( 'is-visible' ) ) {
						hide();
					} else {
						show();
					}
				} );
				document.addEventListener( 'click', () => {
					hide();
				} );
			}

			btn.addEventListener( 'keydown', e => {
				if ( e.key === 'Escape' ) hide();
			} );
		} );
	} );
}

function getLayoutPos( wrap ) {
	if ( wrap.classList.contains( 'layout-2' ) ) return 'bottom';
	if ( wrap.classList.contains( 'layout-3' ) ) return 'left';
	if ( wrap.classList.contains( 'layout-4' ) ) return 'right';
	return 'top';
}

// A tooltip on a trigger near the screen edge would run off it. Side tooltips
// (left/right) flip to the other side; top/bottom ones slide along by
// --tt-shift, which the SCSS adds to the box and subtracts from the arrow.
function keepInViewport( item, box, pos ) {
	const gap = 8;
	const vw  = document.documentElement.clientWidth;

	item.dataset.ttPos = pos;
	box.style.setProperty( '--tt-shift', '0px' );

	let r = box.getBoundingClientRect();
	if ( pos === 'left' && r.left < gap ) {
		item.dataset.ttPos = 'right';
	} else if ( pos === 'right' && r.right > vw - gap ) {
		item.dataset.ttPos = 'left';
	}
	if ( item.dataset.ttPos !== 'top' && item.dataset.ttPos !== 'bottom' ) {
		return;
	}

	r = box.getBoundingClientRect();
	let shift = 0;
	if ( r.left < gap ) {
		shift = gap - r.left;
	} else if ( r.right > vw - gap ) {
		shift = vw - gap - r.right;
	}
	box.style.setProperty( '--tt-shift', Math.round( shift ) + 'px' );
}
