/**
 * Search Form — opening and closing the two layouts that hide their field.
 *
 * The form itself needs no JavaScript at all: it is a real `<form method="get">`
 * posting `s` to the site's home URL, and the classic layout never calls into
 * this file. What is here is only the toggle behaviour for the two layouts that
 * keep the field behind an icon.
 *
 * Nothing here validates or intercepts a submit. An empty search is refused by
 * the input's own `required` attribute, which works with the script absent.
 */
const OPEN_CLASS = 'is-open';
const LOCK_CLASS = 'raw-addons-search-locked';
const WIDGET     = '.raw-addons-search-form';

function syncScrollLock() {
	// Derived from "is any overlay that asked for the lock still open?", never
	// assigned on close — two widgets opening and closing would otherwise leave
	// whichever closed last in charge, and the page permanently unscrollable.
	//
	// A different body class from the cart widgets' lock on purpose: each
	// family answers the question for its own widgets, and two rules both
	// setting `overflow: hidden` compose correctly.
	const locked = document.querySelector(
		WIDGET + '.' + OPEN_CLASS + '[data-rsf-lock="yes"]'
	);

	document.body.classList.toggle( LOCK_CLASS, !! locked );
}

function setToggleLabel( widget, open ) {
	const toggle = widget.querySelector( '.rsf-toggle' );

	if ( ! toggle ) return;

	toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );

	// The accessible name changes with the state, and this file cannot reach
	// the translations — so both wordings ride along on the element and PHP
	// sets the initial one from the same strings.
	const label = toggle.getAttribute( open ? 'data-rsf-label-close' : 'data-rsf-label-open' );

	if ( label ) toggle.setAttribute( 'aria-label', label );
}

function openSearch( widget ) {
	widget.classList.add( OPEN_CLASS );

	const panel = widget.querySelector( '.rsf-panel' );
	const input = widget.querySelector( '.rsf-input' );

	if ( panel ) panel.setAttribute( 'aria-hidden', 'false' );

	setToggleLabel( widget, true );
	syncScrollLock();

	// Focusing immediately would be focusing an element that is still
	// `visibility: hidden` for this frame, which browsers decline to do.
	window.requestAnimationFrame( () => {
		if ( input ) input.focus();
	} );
}

function closeSearch( widget, restoreFocus ) {
	if ( ! widget.classList.contains( OPEN_CLASS ) ) return;

	widget.classList.remove( OPEN_CLASS );

	const panel  = widget.querySelector( '.rsf-panel' );
	const toggle = widget.querySelector( '.rsf-toggle' );

	if ( panel ) panel.setAttribute( 'aria-hidden', 'true' );

	setToggleLabel( widget, false );
	syncScrollLock();

	// Where the keyboard was before it was moved into the panel. Only on a
	// deliberate close — an outside click has already put focus somewhere the
	// visitor chose.
	if ( restoreFocus && toggle ) toggle.focus();
}

function closeAll( except ) {
	document.querySelectorAll( WIDGET + '.' + OPEN_CLASS ).forEach( ( widget ) => {
		if ( widget !== except ) closeSearch( widget, false );
	} );
}

/**
 * Bound once for the page, never once per widget — the Elementor editor
 * re-renders on every control change, and per-widget document listeners would
 * pile up holding detached nodes alive.
 */
function bindDocument() {
	if ( document.rawAddonsSearchFormBound ) return;

	document.rawAddonsSearchFormBound = true;

	document.addEventListener( 'click', ( e ) => {
		const toggle = e.target.closest ? e.target.closest( '.rsf-toggle' ) : null;

		if ( toggle ) {
			const widget = toggle.closest( WIDGET );

			if ( ! widget ) return;

			if ( widget.classList.contains( OPEN_CLASS ) ) {
				closeSearch( widget, true );
			} else {
				// Two open search panels on one page is never what anybody
				// wanted, and for the overlay it would stack two scrims.
				closeAll( widget );
				openSearch( widget );
			}

			return;
		}

		// The overlay's own close button and its scrim.
		const closer = e.target.closest ? e.target.closest( '.rsf-close, .rsf-backdrop' ) : null;

		if ( closer ) {
			const widget = closer.closest( WIDGET );

			if ( widget ) closeSearch( widget, true );

			return;
		}

		// A click anywhere else closes an expanded field. The overlay is left
		// alone here: its scrim covers the page, so any click outside the form
		// has already been caught above.
		document
			.querySelectorAll( WIDGET + '.layout-expand.' + OPEN_CLASS )
			.forEach( ( widget ) => {
				if ( ! widget.contains( e.target ) ) closeSearch( widget, false );
			} );
	} );

	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key !== 'Escape' ) return;

		closeAll( null );
	} );
}

export function initSearchForm() {
	bindDocument();

	// A widget re-rendered by the editor comes back closed, so anything the
	// body class was asserting about it is stale.
	syncScrollLock();
}
