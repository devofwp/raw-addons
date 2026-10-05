export function initMultiScroll( root ) {
	root.querySelectorAll( '.ms-wrap' ).forEach( ( wrap ) => {
		if ( wrap._bound ) return;
		wrap._bound = true;

		const cfg = JSON.parse( wrap.dataset.ms || '{}' );
		const layout = cfg.layout || 'layout-1';

		if ( layout === 'layout-2' ) {
			initFixedLeft( wrap );
		} else if ( layout === 'layout-3' ) {
			initOppositeDir( wrap );
		} else if ( layout === 'layout-4' ) {
			initSpeedDiff( wrap, cfg );
		} else if ( layout === 'layout-5' ) {
			initFadeDepth( wrap );
		} else if ( layout === 'layout-9' ) {
			initZoomVsSlide( wrap );
		} else if ( layout === 'layout-10' ) {
			initRotatingPanel( wrap );
		}
	} );
}

function initFixedLeft() {
	// Layout 2 is pure CSS (a sticky left panel sized by --ms-panel-h).
}

// Scroll progress through a wrapper whose panels are sticky windows: 0 when
// the wrapper's top reaches the window top, 1 when its bottom meets the panel.
function stickyProgress( wrap, panel ) {
	const total = wrap.offsetHeight - panel.offsetHeight;
	if ( total <= 0 ) return null;
	return Math.max( 0, Math.min( 1, -wrap.getBoundingClientRect().top / total ) );
}

function initOppositeDir( wrap ) {
	const left  = wrap.querySelector( '.ms-panel-left' );
	const right = wrap.querySelector( '.ms-panel-right' );
	if ( ! left || ! right ) return;

	// Left runs top-to-bottom, right bottom-to-top.
	const onScroll = () => {
		const prog = stickyProgress( wrap, left );
		if ( prog === null ) return;
		left.scrollTop  = ( left.scrollHeight - left.clientHeight ) * prog;
		right.scrollTop = ( right.scrollHeight - right.clientHeight ) * ( 1 - prog );
	};

	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();
	wrap._cleanup = () => window.removeEventListener( 'scroll', onScroll );
}

function initSpeedDiff( wrap, cfg ) {
	const left  = wrap.querySelector( '.ms-panel-left' );
	const right = wrap.querySelector( '.ms-panel-right' );
	if ( ! left || ! right ) return;

	const spLeft  = ( cfg.spLeft  || 0.6 );
	const spRight = ( cfg.spRight || 1.0 );

	const onScroll = () => {
		const prog = stickyProgress( wrap, left );
		if ( prog === null ) return;
		const maxL = left.scrollHeight  - left.clientHeight;
		const maxR = right.scrollHeight - right.clientHeight;
		left.scrollTop  = maxL * prog * spLeft;
		right.scrollTop = maxR * prog * spRight;
	};

	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();
}

function initFadeDepth( wrap ) {
	const sections = wrap.querySelectorAll( '.ms-section' );
	const obs = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( e ) => {
				const el = e.target;
				el.style.opacity = e.isIntersecting ? '1' : '0';
				el.style.transform = e.isIntersecting ? 'none' : 'scale(.96)';
			} );
		},
		{ threshold: 0.4 }
	);
	sections.forEach( ( s ) => obs.observe( s ) );
}

function initZoomVsSlide( wrap ) {
	const left  = wrap.querySelector( '.ms-panel-left' );
	const right = wrap.querySelector( '.ms-panel-right' );
	if ( ! left || ! right ) return;

	const onScroll = () => {
		const rect  = wrap.getBoundingClientRect();
		const total = wrap.offsetHeight - window.innerHeight;
		if ( total <= 0 ) return;
		const prog = Math.max( 0, Math.min( 1, -rect.top / total ) );
		const scale = 1 + prog * 0.15;
		const tx    = -prog * 60;
		left.querySelectorAll( '.ms-section' ).forEach( ( s, i ) => {
			const localProg = Math.max( 0, Math.min( 1, prog * 2 - i ) );
			s.style.transform = `scale(${ 1 + localProg * 0.1 })`;
		} );
		right.querySelectorAll( '.ms-section' ).forEach( ( s, i ) => {
			const localProg = Math.max( 0, Math.min( 1, prog * 2 - i ) );
			s.style.transform = `translateX(${ localProg * -40 }px)`;
		} );
	};

	window.addEventListener( 'scroll', onScroll, { passive: true } );
}

function initRotatingPanel( wrap ) {
	const right = wrap.querySelector( '.ms-panel-right' );
	if ( ! right ) return;

	const onScroll = () => {
		const rect  = wrap.getBoundingClientRect();
		const total = wrap.offsetHeight - window.innerHeight;
		if ( total <= 0 ) return;
		const prog = Math.max( 0, Math.min( 1, -rect.top / total ) );
		const deg  = prog * 10 - 5;
		right.style.transform = `rotateY(${ deg }deg)`;
	};

	window.addEventListener( 'scroll', onScroll, { passive: true } );
}
