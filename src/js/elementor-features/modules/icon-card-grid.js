// Icon Card Grid: search box, group chips and the Free/Pro switch.
// Bound once per widget root (data-ricg-ready guards Elementor re-inits);
// the "/" shortcut is bound once per document.
export function initIconCardGrid( root ) {
	root.querySelectorAll( '.ricg[data-ricg-filter]' ).forEach( ( el ) => {
		if ( el.dataset.ricgReady ) {
			return;
		}
		el.dataset.ricgReady = '1';

		const search = el.querySelector( '[data-ricg-search]' );
		const chips = Array.from( el.querySelectorAll( '[data-ricg-chip]' ) );
		const tiers = Array.from( el.querySelectorAll( '[data-ricg-tier]' ) );
		const empty = el.querySelector( '.ricg-empty' );
		const useHash = el.hasAttribute( 'data-ricg-hash' );
		let group = 'all';
		let tier = 'all';

		const apply = () => {
			const q = ( search ? search.value : '' ).trim().toLowerCase();
			let shown = 0;
			el.querySelectorAll( '.ricg-card' ).forEach( ( card ) => {
				const on =
					( 'all' === group || card.dataset.group === group ) &&
					( 'all' === tier || card.dataset.tier === tier ) &&
					( ! q || ( card.dataset.search || '' ).includes( q ) );
				card.hidden = ! on;
				shown += on ? 1 : 0;
			} );
			el.querySelectorAll( '.ricg-group' ).forEach( ( sec ) => {
				sec.hidden = ! sec.querySelector( '.ricg-card:not([hidden])' );
			} );
			if ( empty ) {
				empty.hidden = shown > 0;
			}
		};

		const press = ( list, btn ) =>
			list.forEach( ( b ) => {
				b.classList.toggle( 'is-active', b === btn );
				b.setAttribute( 'aria-pressed', b === btn ? 'true' : 'false' );
			} );

		chips.forEach( ( b ) =>
			b.addEventListener( 'click', () => {
				group = b.dataset.ricgChip;
				press( chips, b );
				if ( useHash && window.history && window.history.replaceState ) {
					window.history.replaceState( null, '', 'all' === group ? window.location.pathname + window.location.search : '#' + group );
				}
				apply();
			} )
		);
		tiers.forEach( ( b ) =>
			b.addEventListener( 'click', () => {
				tier = b.dataset.ricgTier;
				press( tiers, b );
				apply();
			} )
		);
		if ( search ) {
			search.addEventListener( 'input', apply );
		}

		// page#group opens on that group.
		if ( useHash && window.location.hash.length > 1 ) {
			const want = decodeURIComponent( window.location.hash.slice( 1 ) );
			const chip = chips.find( ( b ) => b.dataset.ricgChip === want );
			if ( chip ) {
				chip.click();
			}
		}
	} );

	if ( ! document.ricgSlashBound ) {
		document.ricgSlashBound = true;
		document.addEventListener( 'keydown', ( e ) => {
			if ( '/' !== e.key || /input|textarea|select/i.test( ( document.activeElement || {} ).tagName || '' ) || ( document.activeElement && document.activeElement.isContentEditable ) ) {
				return;
			}
			const input = document.querySelector( '.ricg [data-ricg-search]' );
			if ( input ) {
				e.preventDefault();
				input.focus();
			}
		} );
	}
}
