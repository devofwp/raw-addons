/*
 * In-page checker for the visual-test page built by `dev.sh visual <widget>`.
 *
 * Paste the whole file into the browser's JS tool (Claude in Chrome
 * `javascript_tool`) at each viewport. It returns a JSON report per variant
 * block; it does not replace looking at the screenshots — it catches what is
 * easy to miss by eye (a 404'd image, a 1px horizontal overflow, a widget
 * that rendered zero height, a stylesheet that never loaded).
 */
( () => {
	const vw = document.documentElement.clientWidth;
	const report = {
		viewport: `${ window.innerWidth }x${ window.innerHeight }`,
		pageOverflowX: document.documentElement.scrollWidth > vw
			? `${ document.documentElement.scrollWidth - vw }px wider than viewport`
			: null,
		missingCss: [],
		blocks: [],
	};

	// Per-widget stylesheets this plugin enqueues. A 404 here looks exactly
	// like a broken widget, so it is reported before anything else.
	performance.getEntriesByType( 'resource' )
		.filter( ( r ) => /raw-addons/.test( r.name ) && r.responseStatus >= 400 )
		.forEach( ( r ) => report.missingCss.push( `${ r.responseStatus } ${ r.name }` ) );

	document.querySelectorAll( '[id^="rawtest-v-"]' ).forEach( ( block ) => {
		const label = block.querySelector( '.rawtest-label' )?.innerText.trim() || block.id;
		const widget = [ ...block.querySelectorAll( '.elementor-widget' ) ]
			.find( ( el ) => ! el.classList.contains( 'rawtest-label' ) );
		const issues = [];

		if ( ! widget ) {
			report.blocks.push( { label, issues: [ 'widget element missing from DOM' ] } );
			return;
		}

		const box = widget.getBoundingClientRect();
		const blockBox = block.getBoundingClientRect();
		const container = widget.querySelector( '.elementor-widget-container' ) || widget;

		if ( box.height < 4 ) {
			issues.push( `widget height ${ Math.round( box.height ) }px (rendered empty?)` );
		}
		if ( ! container.innerText.trim() && ! container.querySelector( 'img,svg,video,iframe,canvas,input,button' ) ) {
			issues.push( 'widget has no text and no media' );
		}

		// Children that stick out of the variant block horizontally.
		const overflow = [ ...widget.querySelectorAll( '*' ) ].filter( ( el ) => {
			const r = el.getBoundingClientRect();
			const cs = getComputedStyle( el );
			if ( ! r.width || cs.position === 'fixed' || cs.visibility === 'hidden' ) {
				return false;
			}
			// Carousels/marquees clip on purpose.
			if ( el.closest( '.swiper, .slick-slider, [class*="marquee"], [class*="ticker"], [style*="overflow"]' ) && el.closest( '.swiper-wrapper, .slick-track, [class*="marquee"], [class*="ticker"]' ) ) {
				return false;
			}
			// Hidden behind a clipping ancestor inside the widget (snake borders,
			// slide-in fills) — off-box on purpose, never visible.
			for ( let a = el.parentElement; a && a !== widget; a = a.parentElement ) {
				if ( getComputedStyle( a ).overflow !== 'visible' ) {
					return false;
				}
			}
			return r.right > blockBox.right + 1 || r.left < blockBox.left - 1;
		} ).slice( 0, 5 ).map( ( el ) => `${ el.tagName.toLowerCase() }.${ [ ...el.classList ].join( '.' ) }` );
		if ( overflow.length ) {
			issues.push( `overflows its block: ${ overflow.join( ', ' ) }` );
		}

		widget.querySelectorAll( 'img' ).forEach( ( img ) => {
			if ( img.complete && img.naturalWidth === 0 && img.getAttribute( 'src' ) ) {
				issues.push( `broken image: ${ img.getAttribute( 'src' ) }` );
			}
			if ( ! img.hasAttribute( 'alt' ) ) {
				issues.push( `img without alt: ${ img.getAttribute( 'src' ) }` );
			}
		} );

		// Text that overflows its own box (clipped or spilling words).
		widget.querySelectorAll( 'h1,h2,h3,h4,h5,h6,p,a,span,button,li' ).forEach( ( el ) => {
			if ( el.children.length || ! el.innerText.trim() ) {
				return;
			}
			if ( el.scrollWidth > el.clientWidth + 1 && getComputedStyle( el ).overflow === 'hidden' && getComputedStyle( el ).textOverflow !== 'ellipsis' ) {
				issues.push( `clipped text: "${ el.innerText.trim().slice( 0, 40 ) }"` );
			}
		} );

		// Raw template leakage.
		// Whitespace collapsed: WP_DEBUG prints `<b>Notice</b>: ...` across lines.
		// The whole variant block is scanned — a notice printed while the widget
		// registers its controls lands above the widget, not inside it.
		const text = block.innerText.replace( /\s+/g, ' ' );
		const leak = text.match( /\{\{[^}]*\}\}|\bArray\b|\b(Notice|Warning|Deprecated) ?:|Fatal error|Undefined (index|array key|variable)|was called incorrectly/ );
		if ( leak ) {
			issues.push( `leaked into output: "${ leak[ 0 ] }"` );
		}

		report.blocks.push( {
			label,
			size: `${ Math.round( box.width ) }x${ Math.round( box.height ) }`,
			issues: [ ...new Set( issues ) ],
		} );
	} );

	report.blocksWithIssues = report.blocks.filter( ( b ) => b.issues.length ).length;
	return JSON.stringify( report, null, 1 );
} )();
