/**
 * Product Tabs — switching for the tab, vertical-tab and accordion layouts.
 *
 * Not WooCommerce's `wc-single-product` tab script: that is only enqueued on a
 * product page, knows nothing about a vertical layout or an accordion, and
 * binds to markup this widget does not emit.
 *
 * All three layouts share one state — a `is-active` class on the section, its
 * nav title and its accordion heading — so "accordion on mobile" is purely a
 * media query in CSS and this file does not care which layout is on screen.
 */

/**
 * Which sections a widget currently has open.
 *
 * Read from the DOM rather than tracked in a variable, because the Elementor
 * editor re-renders the widget on every control change and any state held here
 * would be about a node that is no longer in the document.
 */
function sections( widget ) {
	return Array.from( widget.querySelectorAll( '[data-rpt-section]' ) );
}

function setOpen( section, open ) {
	section.classList.toggle( 'is-active', open );

	section.querySelectorAll( '.rpt-acc-title' ).forEach( ( el ) => {
		el.classList.toggle( 'is-active', open );
		el.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	} );

	const key = section.getAttribute( 'data-rpt-section' );
	const widget = section.closest( '.raw-addons-product-tabs' );

	if ( ! widget ) return;

	widget
		.querySelectorAll( '.rpt-nav-title[data-rpt-target="' + key + '"]' )
		.forEach( ( el ) => {
			el.classList.toggle( 'is-active', open );
			el.setAttribute( 'aria-selected', open ? 'true' : 'false' );
		} );
}

/**
 * Opens one section.
 *
 * In the accordion layout with "allow several open" on, a second click closes
 * the section again — anything else makes it impossible to collapse the last
 * one. Everywhere else exactly one section is open, because that is what a tab
 * strip means.
 */
function activate( widget, key ) {
	const multiple = widget.getAttribute( 'data-rpt-multiple' ) === 'yes';
	const all = sections( widget );
	const target = all.find( ( s ) => s.getAttribute( 'data-rpt-section' ) === key );

	if ( ! target ) return;

	if ( multiple ) {
		setOpen( target, ! target.classList.contains( 'is-active' ) );
		return;
	}

	all.forEach( ( s ) => setOpen( s, s === target ) );
}

/**
 * Opens whichever section contains the element the URL points at.
 *
 * This matters more than it looks. A failed review submission comes back to
 * `#comment-…`, and WooCommerce's "N customer reviews" links to `#reviews` —
 * both of which live inside the Reviews panel. Without this the visitor lands
 * on a page whose relevant part is closed, with nothing to say why.
 */
function openFromHash( widget ) {
	const hash = window.location.hash;

	if ( ! hash || hash.length < 2 ) return;

	let node = null;

	try {
		node = widget.querySelector( hash );
	} catch ( e ) {
		// A hash that is not a valid selector — `#!/foo` and friends.
		return;
	}

	const section = node ? node.closest( '[data-rpt-section]' ) : null;

	if ( ! section ) return;

	activate( widget, section.getAttribute( 'data-rpt-section' ) );

	// The panel was display:none a moment ago, so the browser's own scroll to
	// the anchor has already happened against the wrong layout.
	node.scrollIntoView( { block: 'start' } );
}

/**
 * Left/right (or up/down) moves between tabs, per the ARIA tabs pattern.
 *
 * Only in the tab layouts — in an accordion the headings are ordinary buttons
 * and arrow keys should scroll the page, which is what a screen-reader user
 * expects there.
 */
function onNavKeydown( e ) {
	const keys = [ 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End' ];

	if ( keys.indexOf( e.key ) === -1 ) return;

	const button = e.target.closest( '.rpt-nav-title' );

	if ( ! button ) return;

	const widget = button.closest( '.raw-addons-product-tabs' );
	const titles = Array.from( widget.querySelectorAll( '.rpt-nav-title' ) );
	const index = titles.indexOf( button );

	let next = index;

	if ( e.key === 'Home' ) next = 0;
	else if ( e.key === 'End' ) next = titles.length - 1;
	else if ( e.key === 'ArrowLeft' || e.key === 'ArrowUp' ) next = index - 1;
	else next = index + 1;

	// Wraps, so the arrows never dead-end on the first or last tab.
	next = ( next + titles.length ) % titles.length;

	e.preventDefault();
	titles[ next ].focus();
	activate( widget, titles[ next ].getAttribute( 'data-rpt-target' ) );
}

/**
 * Bound once for the page, never once per widget — in the Elementor editor
 * every control change re-renders the widget, and per-widget document
 * listeners would pile up holding detached nodes alive.
 */
function bindDocument() {
	if ( document.rawAddonsProductTabsBound ) return;

	document.rawAddonsProductTabsBound = true;

	document.addEventListener( 'click', ( e ) => {
		const title = e.target.closest ? e.target.closest( '.rpt-title' ) : null;

		if ( ! title ) return;

		const widget = title.closest( '.raw-addons-product-tabs' );

		if ( ! widget ) return;

		activate( widget, title.getAttribute( 'data-rpt-target' ) );
	} );

	document.addEventListener( 'keydown', onNavKeydown );

	// A hash can also arrive without a page load — clicking the "N reviews"
	// link inside the same page, for one.
	window.addEventListener( 'hashchange', () => {
		document
			.querySelectorAll( '.raw-addons-product-tabs' )
			.forEach( openFromHash );
	} );
}

export function initProductTabs( root ) {
	bindDocument();

	root.querySelectorAll( '.raw-addons-product-tabs' ).forEach( openFromHash );
}
