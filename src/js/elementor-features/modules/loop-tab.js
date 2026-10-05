export function initLoopTab( root ) {
	root.querySelectorAll( '.raw-addons-loop-tab[data-lt]' ).forEach( wrap => {
		if ( wrap._ltBound ) return;
		wrap._ltBound = true;

		const cfg         = JSON.parse( wrap.dataset.lt || '{}' );
		const isAccordion = cfg.isAccordion || false;
		const isDropdown  = cfg.isDropdown  || false;
		const autoPlay    = cfg.auto        !== false;
		const interval    = cfg.interval    || 3000;
		const pauseHover  = cfg.pauseHover  !== false;

		// The accordion renders a (hidden) tab nav too: index its triggers, not
		// the nav buttons, or button i never lines up with panel i.
		const buttons = Array.from( wrap.querySelectorAll( isAccordion ? '.lt-accordion-trigger' : '.lt-nav .lt-nav-btn' ) );
		const panels  = Array.from( wrap.querySelectorAll( '.lt-panel' ) );
		const progBar = wrap.querySelector( '.lt-progress-bar' );
		const select  = wrap.querySelector( '.lt-dropdown-select' );

		let current  = 0;
		let timer    = null;
		let paused   = false;

		const activateTab = idx => {
			if ( idx < 0 || idx >= panels.length ) return;
			current = idx;

			panels.forEach( ( p, i ) => {
				const isActive = i === idx;
				p.classList.toggle( 'is-active', isActive );
				if ( isActive ) { p.removeAttribute( 'hidden' ); } else { p.setAttribute( 'hidden', '' ); }
			} );

			buttons.forEach( ( b, i ) => {
				const isActive = i === idx;
				b.classList.toggle( 'is-active', isActive );
				b.setAttribute( isAccordion ? 'aria-expanded' : 'aria-selected', isActive ? 'true' : 'false' );
			} );

			// Keep the dropdown in step when autoplay moves on.
			if ( select && select.value !== String( idx ) ) select.value = String( idx );

			restartProgress();
		};

		const restartProgress = () => {
			if ( ! progBar ) return;
			progBar.style.animation = 'none';
			void progBar.offsetWidth;
			progBar.style.animation = '';
			progBar.style.animationDuration = interval + 'ms';
		};

		const next = () => activateTab( ( current + 1 ) % panels.length );

		const startTimer = () => {
			if ( ! autoPlay ) return;
			clearInterval( timer );
			timer = setInterval( () => { if ( ! paused ) next(); }, interval );
		};

		// Click handlers for tab buttons
		if ( ! isAccordion ) {
			buttons.forEach( ( btn, i ) => {
				btn.addEventListener( 'click', () => {
					activateTab( i );
					if ( autoPlay ) startTimer();
				} );
				btn.addEventListener( 'keydown', e => {
					if ( e.key === 'ArrowRight' || e.key === 'ArrowDown' ) {
						e.preventDefault();
						activateTab( ( i + 1 ) % panels.length );
					}
					if ( e.key === 'ArrowLeft' || e.key === 'ArrowUp' ) {
						e.preventDefault();
						activateTab( ( i - 1 + panels.length ) % panels.length );
					}
				} );
			} );
		}

		// Accordion handlers
		if ( isAccordion ) {
			panels.forEach( ( panel, i ) => {
				const trigger = panel.querySelector( '.lt-accordion-trigger' );
				const body    = panel.querySelector( '.lt-accordion-body' );
				if ( ! trigger || ! body ) return;

				trigger.addEventListener( 'click', () => {
					const opening = ! panel.classList.contains( 'is-active' );
					panels.forEach( p => {
						p.classList.remove( 'is-active' );
						const t = p.querySelector( '.lt-accordion-trigger' );
						const b = p.querySelector( '.lt-accordion-body' );
						if ( t ) {
							t.setAttribute( 'aria-expanded', 'false' );
							t.classList.remove( 'is-active' );
						}
					} );
					if ( opening ) {
						panel.classList.add( 'is-active' );
						trigger.setAttribute( 'aria-expanded', 'true' );
						trigger.classList.add( 'is-active' );
					}
				} );
			} );
		}

		// Dropdown handler
		if ( isDropdown ) {
			if ( select ) {
				select.addEventListener( 'change', () => activateTab( parseInt( select.value, 10 ) ) );
			}
		}

		if ( pauseHover ) {
			wrap.addEventListener( 'mouseenter', () => { paused = true; } );
			wrap.addEventListener( 'mouseleave', () => { paused = false; } );
		}

		activateTab( 0 );
		startTimer();
	} );
}
