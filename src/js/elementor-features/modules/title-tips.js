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
					item.classList.toggle( 'is-visible' );
					const visible = item.classList.contains( 'is-visible' );
					box.setAttribute( 'aria-hidden', visible ? 'false' : 'true' );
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
