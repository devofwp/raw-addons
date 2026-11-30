/**
 * Menus — the toggle, the submenu buttons, and the one thing CSS cannot say.
 *
 * One module for the whole menu family: the Nav Menu, whose toggle opens an
 * inline panel, and the Mobile Menu, whose toggle opens a drawer. Both have the
 * same list inside, and the build compiles one self-contained IIFE per file
 * with no way for modules to import each other — so sharing means one file, the
 * shape the account forms and the saved lists already use.
 *
 * The menu works without this file: on a pointer device CSS `:hover` and
 * `:focus-within` open the submenus, and every link is a real link. What is
 * here is the part CSS cannot do — the collapsed panel, the disclosure buttons
 * that make submenus work on a touch screen, and closing everything on Escape.
 *
 * **The collapsed state is not something this file decides.** Which widths show
 * the toggle comes from a responsive Elementor control, so the breakpoints are
 * the site's own and live in generated CSS. All this does is *read back* what
 * that CSS resolved to — is the toggle visible? — and put an `is-collapsed`
 * class on the widget so the stylesheet can lay submenus out as an accordion
 * rather than a flyout. Anything else would mean hardcoding a breakpoint here
 * and having it disagree with the one the user configured.
 */
const OPEN_CLASS      = 'is-open';
const EXPANDED_CLASS  = 'is-expanded';
const COLLAPSED_CLASS = 'is-collapsed';
// Every menu widget carries the family scope class; the chrome each one
// opens is its own business and is found from the widget outwards.
const WIDGET          = '.raw-addons-menu-scope';
const LOCK_CLASS      = 'raw-addons-menu-locked';

function setLabel( button, open ) {
	if ( ! button ) return;

	button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );

	// The accessible name changes with the state, and this file cannot reach
	// the translations — so both wordings ride along on the element and PHP
	// writes the initial one from the same strings.
	const label = button.getAttribute( open ? 'data-rnm-label-close' : 'data-rnm-label-open' );

	if ( label ) button.setAttribute( 'aria-label', label );
}

function closeItem( item ) {
	item.classList.remove( EXPANDED_CLASS );
	setLabel( item.querySelector( ':scope > .rnm-arrow' ), false );

	// A submenu closing takes its children with it, or reopening the parent
	// would reveal a branch the visitor closed some clicks ago.
	item.querySelectorAll( '.' + EXPANDED_CLASS ).forEach( ( child ) => {
		child.classList.remove( EXPANDED_CLASS );
		setLabel( child.querySelector( ':scope > .rnm-arrow' ), false );
	} );
}

function closeSiblings( item ) {
	const parent = item.parentElement;

	if ( ! parent ) return;

	parent.querySelectorAll( ':scope > li.' + EXPANDED_CLASS ).forEach( ( sibling ) => {
		if ( sibling !== item ) closeItem( sibling );
	} );
}

/**
 * Page scroll lock, for the widgets whose toggle opens something that covers
 * the page.
 *
 * Derived from "is any menu that asked for the lock still open?", never
 * assigned on close — two menus opening and closing would otherwise leave
 * whichever closed last in charge, and the page permanently unscrollable. A
 * different body class from the cart and search locks on purpose: each family
 * answers the question for its own widgets, and two rules both setting
 * `overflow: hidden` compose correctly.
 */
function syncScrollLock() {
	const locked = document.querySelector(
		WIDGET + '.' + OPEN_CLASS + '[data-rnm-lock="yes"]'
	);

	document.body.classList.toggle( LOCK_CLASS, !! locked );
}

function openMenu( widget ) {
	widget.classList.add( OPEN_CLASS );
	setLabel( widget.querySelector( '.rnm-toggle' ), true );
	syncScrollLock();

	// Not a full focus trap, but it does mean a keyboard user lands inside the
	// panel rather than continuing down the page behind it. Only where there is
	// something to land on — an inline dropdown has no close button and moving
	// focus off the toggle there would be a step backwards.
	const close = widget.querySelector( '[data-rnm-close]' );

	if ( close && close.focus ) {
		window.requestAnimationFrame( () => close.focus() );
	}
}

function closeMenu( widget, restoreFocus ) {
	if ( ! widget.classList.contains( OPEN_CLASS ) ) return;

	widget.classList.remove( OPEN_CLASS );

	const toggle = widget.querySelector( '.rnm-toggle' );

	setLabel( toggle, false );

	// Everything the visitor opened inside the panel, so reopening it starts
	// from the top level again.
	widget.querySelectorAll( 'li.' + EXPANDED_CLASS ).forEach( closeItem );

	syncScrollLock();

	if ( restoreFocus && toggle ) toggle.focus();
}

/**
 * Is the toggle actually on screen? The stylesheet knows; this asks it.
 */
function syncCollapsed( widget ) {
	const toggle = widget.querySelector( '.rnm-toggle' );

	if ( ! toggle ) return;

	const collapsed = window.getComputedStyle( toggle ).display !== 'none';

	widget.classList.toggle( COLLAPSED_CLASS, collapsed );

	// A menu left open and then widened would otherwise keep its panel — and
	// the toggle that closes it has just disappeared.
	if ( ! collapsed ) closeMenu( widget, false );
}

/**
 * "Fit items on one line" — the priority+ pattern.
 *
 * Top-level items that do not fit move, from the end, into a "More" item's
 * submenu, and move back when there is room again. The host is the menu's own
 * last item when that is a placeholder parent (a link to "#" with a submenu, the
 * way a "More" item is usually built in Appearance → Menus); otherwise it is the
 * item the template ships in a <template>. Collapsed or vertical, everything goes
 * back where it was: the panel lists the whole menu.
 */
const FIT_CLASS = 'rnm-fit';
const MOVED     = 'rnmMoved';

function overflows( list ) {
	const items = [ ...list.children ].filter( ( li ) => ! li.hidden );

	if ( items.length < 2 ) return false;

	const box   = list.getBoundingClientRect();
	const first = items[ 0 ].getBoundingClientRect();
	const last  = items[ items.length - 1 ].getBoundingClientRect();

	// Past either edge (a one-line list, or one aligned to the end), or a
	// second row (the default list wraps).
	return last.right > box.right + 1
		|| first.left < box.left - 1
		|| items.some( ( li ) => Math.abs( li.getBoundingClientRect().top - first.top ) > first.height / 2 );
}

function moreHost( widget, list ) {
	if ( widget.rnmHost ) return widget.rnmHost;

	const items = [ ...list.children ];

	// Remember the order once, so items always come back to their own place.
	items.forEach( ( li, i ) => {
		li.dataset.rnmIndex = String( i );
	} );

	const last = items[ items.length - 1 ];
	const link = last && last.querySelector( ':scope > a' );
	const sub  = last && last.querySelector( ':scope > .rnm-submenu' );
	const href = link ? ( link.getAttribute( 'href' ) || '' ).trim() : null;

	if ( sub && ( '' === href || '#' === href ) ) {
		last.classList.add( 'rnm-more-host' );
		widget.rnmHost = { li: last, sub, own: true };

		return widget.rnmHost;
	}

	const tpl = widget.querySelector( 'template.rnm-more-tpl' );

	if ( ! tpl ) return null;

	const li = tpl.content.firstElementChild.cloneNode( true );

	list.appendChild( li );
	widget.rnmHost = { li, sub: li.querySelector( ':scope > .rnm-submenu' ), own: false };

	return widget.rnmHost;
}

function restoreItems( list, host ) {
	const moved = [ ...host.sub.querySelectorAll( ':scope > li' ) ]
		.filter( ( li ) => li.dataset[ MOVED ] );

	moved.forEach( ( li ) => {
		delete li.dataset[ MOVED ];
		closeItem( li );

		const index = Number( li.dataset.rnmIndex );
		const next  = [ ...list.children ].find( ( other ) => other === host.li || Number( other.dataset.rnmIndex ) > index );

		list.insertBefore( li, next || null );
	} );
}

function fitMenu( widget ) {
	if ( ! widget.classList.contains( FIT_CLASS ) ) return;

	const list = widget.querySelector( ':scope > .rnm-list' );

	if ( ! list ) return;

	const host = moreHost( widget, list );

	if ( ! host ) return;

	// The Elementor wrapper must be allowed to shrink below its content, or a
	// one-line list pushes the whole row wider instead of overflowing itself.
	const wrap = widget.closest( '.elementor-widget' );

	if ( wrap ) wrap.classList.add( 'rnm-fit-host' );

	restoreItems( list, host );

	if ( ! host.own ) host.li.hidden = true;

	if ( widget.classList.contains( COLLAPSED_CLASS ) || widget.classList.contains( 'layout-vertical' ) ) return;

	if ( ! overflows( list ) ) return;

	if ( ! host.own ) host.li.hidden = false;

	// From the end, each one to the top of the submenu: the order inside it is
	// the menu's own, followed by the host's own children.
	while ( overflows( list ) ) {
		const candidates = [ ...list.children ].filter( ( li ) => li !== host.li && ! li.hidden );

		// Down to "More" alone if it must: a narrow column beats a wrapped row.
		if ( ! candidates.length ) break;

		const li = candidates[ candidates.length - 1 ];

		closeItem( li );
		li.dataset[ MOVED ] = '1';
		host.sub.insertBefore( li, host.sub.firstElementChild );
	}
}

function syncAll() {
	document.querySelectorAll( WIDGET ).forEach( ( widget ) => {
		syncCollapsed( widget );
		fitMenu( widget );
	} );
}

/**
 * Bound once for the page, never once per widget — the Elementor editor
 * re-renders on every control change, and per-widget document listeners would
 * pile up holding detached nodes alive.
 */
function bindDocument() {
	if ( document.rawAddonsNavMenuBound ) return;

	document.rawAddonsNavMenuBound = true;

	document.addEventListener( 'click', ( e ) => {
		if ( ! e.target.closest ) return;

		const toggle = e.target.closest( '.rnm-toggle' );

		if ( toggle ) {
			const widget = toggle.closest( WIDGET );

			if ( ! widget ) return;

			if ( widget.classList.contains( OPEN_CLASS ) ) {
				closeMenu( widget, true );
			} else {
				openMenu( widget );
			}

			return;
		}

		// A drawer's close button and the scrim behind it. Found by data
		// attribute rather than class so the module never has to know a
		// widget's own chrome prefix.
		const closer = e.target.closest( '[data-rnm-close]' );

		if ( closer ) {
			const widget = closer.closest( WIDGET );

			if ( widget ) closeMenu( widget, true );

			return;
		}

		// The "More" item's link goes nowhere: it opens the submenu instead of
		// jumping to the top of the page.
		const moreLink = e.target.closest( '.rnm-more-link, .rnm-more-host > a[href="#"]' );

		if ( moreLink ) {
			e.preventDefault();

			const button = moreLink.parentElement.querySelector( ':scope > .rnm-arrow' );

			if ( button ) {
				button.click();
			} else {
				moreLink.parentElement.classList.toggle( EXPANDED_CLASS );
			}

			return;
		}

		const arrow = e.target.closest( '.rnm-arrow' );

		if ( arrow ) {
			const item = arrow.closest( 'li' );

			if ( ! item ) return;

			const open = ! item.classList.contains( EXPANDED_CLASS );

			// One branch open at a time: two sibling flyouts overlapping is
			// never what was wanted, and in the accordion it doubles the
			// scrolling.
			closeSiblings( item );

			if ( open ) {
				item.classList.add( EXPANDED_CLASS );
				setLabel( arrow, true );
			} else {
				closeItem( item );
			}

			return;
		}

		// A click outside closes an open panel, and any flyout left open by a
		// button press on a device with no hover to take it away again.
		document.querySelectorAll( WIDGET ).forEach( ( widget ) => {
			if ( widget.contains( e.target ) ) return;

			closeMenu( widget, false );
			widget.querySelectorAll( 'li.' + EXPANDED_CLASS ).forEach( closeItem );
		} );
	} );

	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key !== 'Escape' ) return;

		document.querySelectorAll( WIDGET ).forEach( ( widget ) => {
			// Innermost first: Escape should close the submenu you are in
			// before it closes the whole menu around it.
			const expanded = widget.querySelectorAll( 'li.' + EXPANDED_CLASS );

			if ( expanded.length ) {
				const deepest = expanded[ expanded.length - 1 ];
				const arrow   = deepest.querySelector( ':scope > .rnm-arrow' );

				closeItem( deepest );

				if ( arrow ) arrow.focus();

				return;
			}

			closeMenu( widget, true );
		} );
	} );

	// Item widths change when the web fonts arrive, after the first fit.
	if ( document.fonts && document.fonts.ready ) {
		document.fonts.ready.then( syncAll );
	}

	window.addEventListener( 'load', syncAll );

	// Throttled to one check per frame: a drag-resize fires this continuously,
	// and getComputedStyle() forces a style recalculation every time.
	let queued = false;

	window.addEventListener( 'resize', () => {
		if ( queued ) return;

		queued = true;

		window.requestAnimationFrame( () => {
			queued = false;
			syncAll();
		} );
	} );
}

export function initMenu() {
	bindDocument();

	// Runs on load and after every editor re-render, which is exactly when the
	// generated CSS may have changed under us — and when a widget that was
	// open has come back closed, leaving the body class asserting something
	// stale.
	syncAll();
	syncScrollLock();
}
