/**
 * Product Filters — collects the visitor's choices and swaps in the results
 * the server sends back.
 *
 * Two things about this are load bearing:
 *
 * 1. Everything inside `.rpf-results` is replaced on every request, so nothing
 *    in there may carry a listener. Pagination is handled by delegation from
 *    the widget root, which survives.
 * 2. Responses can arrive out of order — a slow "all products" request can land
 *    after a fast narrow one and show the wrong results with the right filters
 *    still ticked. Every request carries a sequence number and anything older
 *    than the newest answer already applied is dropped.
 */
export function initProductFilters( root ) {
	root.querySelectorAll( '.raw-addons-product-filters' ).forEach( ( widget ) => {
		if ( widget._rpfBound ) return;
		widget._rpfBound = true;

		const results = widget.querySelector( '[data-rpf-results]' );
		const counter = widget.querySelector( '[data-rpf-count]' );

		if ( ! results ) return;

		const ajaxUrl = widget.getAttribute( 'data-rpf-ajax' );
		const action  = widget.getAttribute( 'data-rpf-action' );
		const nonce   = widget.getAttribute( 'data-rpf-nonce' );

		let settings = {};
		try {
			settings = JSON.parse( widget.getAttribute( 'data-rpf-settings' ) || '{}' );
		} catch ( e ) {
			settings = {};
		}

		// Sequence numbers: `sent` is the last request issued, `applied` the
		// newest one whose answer has been rendered.
		let sent    = 0;
		let applied = 0;
		let page    = 1;
		let timer   = null;

		const checked = ( selector ) =>
			Array.from( widget.querySelectorAll( selector ) ).filter( ( el ) => el.checked );

		function collect() {
			const filters = { paged: page };

			// Categories — checkboxes, pills and the dropdown are three views of
			// one value, and only one of them is ever rendered.
			const catBoxes = checked( 'input[data-rpf-category]' ).map( ( el ) =>
				el.getAttribute( 'data-rpf-category' )
			);
			const catPills = Array.from(
				widget.querySelectorAll( '.rpf-pill.is-active[data-rpf-category]' )
			).map( ( el ) => el.getAttribute( 'data-rpf-category' ) );
			const catSelect = widget.querySelector( '[data-rpf-category-select]' );

			const categories = catBoxes.concat( catPills );
			if ( catSelect && catSelect.value ) categories.push( catSelect.value );
			if ( categories.length ) filters.categories = categories;

			// Attributes — grouped by their taxonomy.
			const attributes = {};
			checked( 'input[data-rpf-attribute]' ).forEach( ( el ) => {
				const tax = el.getAttribute( 'data-rpf-attribute' );
				if ( ! attributes[ tax ] ) attributes[ tax ] = [];
				attributes[ tax ].push( el.value );
			} );
			if ( Object.keys( attributes ).length ) filters.attributes = attributes;

			const min = widget.querySelector( '[data-rpf-min]' );
			const max = widget.querySelector( '[data-rpf-max]' );
			if ( min && min.value !== '' ) filters.min_price = min.value;
			if ( max && max.value !== '' ) filters.max_price = max.value;

			const rating = checked( 'input[data-rpf-rating]' )[ 0 ];
			if ( rating ) filters.rating = rating.value;

			const inStock = widget.querySelector( '[data-rpf-in-stock]' );
			const onSale  = widget.querySelector( '[data-rpf-on-sale]' );
			if ( inStock && inStock.checked ) filters.in_stock = 1;
			if ( onSale && onSale.checked ) filters.on_sale = 1;

			const search = widget.querySelector( '[data-rpf-search]' );
			if ( search && search.value.trim() !== '' ) filters.search = search.value.trim();

			const sort = widget.querySelector( '[data-rpf-sort]' );
			if ( sort && sort.value ) {
				const parts = sort.value.split( '|' );
				filters.orderby = parts[ 0 ];
				filters.order   = parts[ 1 ] || 'DESC';
			}

			return filters;
		}

		function request() {
			if ( ! ajaxUrl || ! action || ! nonce ) return;

			const seq = ++sent;

			results.setAttribute( 'aria-busy', 'true' );
			widget.classList.add( 'is-loading' );

			const body = new URLSearchParams();
			body.append( 'action', action );
			body.append( 'nonce', nonce );
			body.append( 'settings', JSON.stringify( settings ) );
			body.append( 'filters', JSON.stringify( collect() ) );

			fetch( ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body,
			} )
				.then( ( r ) => r.json() )
				.then( ( payload ) => {
					// A newer answer has already been rendered — drop this one.
					if ( seq <= applied ) return;
					applied = seq;

					if ( ! payload || ! payload.success || ! payload.data ) return;

					results.innerHTML = payload.data.html;

					// The server sends the finished sentence — plural rule and
					// number formatting belong with the translation, not here.
					if ( counter && typeof payload.data.count === 'string' ) {
						counter.textContent = payload.data.count;
					}
				} )
				.catch( () => {} )
				.then( () => {
					// Another request is already in flight — leave the busy
					// state alone so it does not flicker between the two.
					if ( seq < sent ) return;

					results.setAttribute( 'aria-busy', 'false' );
					widget.classList.remove( 'is-loading' );
				} );
		}

		// Any change to a filter takes the visitor back to page one — staying on
		// page 4 of a result set that now has two pages shows nothing.
		function refresh( immediate ) {
			page = 1;
			clearTimeout( timer );

			if ( immediate ) {
				request();
			} else {
				timer = setTimeout( request, 350 );
			}
		}

		// Typed input is debounced; ticking or selecting something is not.
		// Text and number fields are handled by `input` only — letting `change`
		// see them too would fire a second identical request on blur.
		widget.addEventListener( 'change', ( e ) => {
			const el = e.target;

			if ( el.type === 'number' || el.type === 'search' ) return;

			if ( el.closest( '.rpf-panel' ) || el.hasAttribute( 'data-rpf-sort' ) ) {
				refresh( true );
			}
		} );

		widget.addEventListener( 'input', ( e ) => {
			if ( e.target.hasAttribute( 'data-rpf-search' ) || e.target.type === 'number' ) {
				refresh( false );
			}
		} );

		widget.addEventListener( 'click', ( e ) => {
			const pill = e.target.closest( '.rpf-pill[data-rpf-category]' );
			if ( pill ) {
				e.preventDefault();
				const active = pill.classList.toggle( 'is-active' );
				pill.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
				refresh( true );
				return;
			}

			if ( e.target.closest( '[data-rpf-reset]' ) ) {
				e.preventDefault();
				reset();
				return;
			}

			// Delegated, because the pagination lives inside the block that gets
			// replaced on every request.
			const pageBtn = e.target.closest( '.rpf-page[data-page]' );
			if ( pageBtn && ! pageBtn.disabled ) {
				e.preventDefault();
				page = parseInt( pageBtn.getAttribute( 'data-page' ), 10 ) || 1;
				clearTimeout( timer );
				request();

				const top = widget.getBoundingClientRect().top + window.pageYOffset - 80;
				window.scrollTo( { top: top, behavior: 'smooth' } );
			}
		} );

		function reset() {
			widget.querySelectorAll( '.rpf-panel input[type="checkbox"], .rpf-panel input[type="radio"]' )
				.forEach( ( el ) => { el.checked = false; } );

			widget.querySelectorAll( '.rpf-panel input[type="number"], .rpf-panel input[type="search"]' )
				.forEach( ( el ) => { el.value = ''; } );

			widget.querySelectorAll( '.rpf-panel select' ).forEach( ( el ) => { el.value = ''; } );

			widget.querySelectorAll( '.rpf-pill.is-active' ).forEach( ( el ) => {
				el.classList.remove( 'is-active' );
				el.setAttribute( 'aria-pressed', 'false' );
			} );

			refresh( true );
		}
	} );
}
