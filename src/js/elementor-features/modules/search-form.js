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

/**
 * An expand field that would open past the viewport edge opens the other way.
 *
 * "Expand left" suits an icon at the right of a header; at the left edge of a
 * layout the field slid off-screen. Measured while closed: the panel is 0 wide
 * then, so its anchored edge is the icon's edge, and the inner box carries the
 * full open width.
 */
function fitExpand( widget ) {
	if ( ! widget.classList.contains( 'layout-expand' ) ) return;

	widget.classList.remove( 'is-flipped' );

	const panel = widget.querySelector( '.rsf-panel' );
	const inner = widget.querySelector( '.rsf-panel-inner' );

	if ( ! panel || ! inner ) return;

	const edge  = panel.getBoundingClientRect();
	const box   = widget.getBoundingClientRect();
	const width = inner.offsetWidth;
	// From where the closed panel sits, not the class name: the RTL stylesheet mirrors the sides.
	const left  = edge.left < box.left + box.width / 2;

	if ( left ? edge.right - width < 0 : edge.left + width > document.documentElement.clientWidth ) {
		widget.classList.add( 'is-flipped' );
	}
}

function openSearch( widget ) {
	fitExpand( widget );
	widget.classList.add( OPEN_CLASS );

	const panel = widget.querySelector( '.rsf-panel' );
	const input = widget.querySelector( '.rsf-input' );

	if ( panel ) panel.setAttribute( 'aria-hidden', 'false' );

	setToggleLabel( widget, true );
	syncScrollLock();

	// Focusing immediately would be focusing an element that is still
	// `visibility: hidden`, which browsers decline to do. A theme rule such as
	// `input { transition: all }` keeps the inherited visibility hidden for the
	// length of its own transition, so keep trying for up to ~half a second.
	if ( ! input ) return;

	let tries = 30;
	const tryFocus = () => {
		if ( ! widget.classList.contains( OPEN_CLASS ) ) return;
		input.focus();
		if ( document.activeElement !== input && --tries > 0 ) {
			window.requestAnimationFrame( tryFocus );
		}
	};

	window.requestAnimationFrame( tryFocus );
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
