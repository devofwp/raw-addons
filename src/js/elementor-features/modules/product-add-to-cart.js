/**
 * Add to Cart widget — quantity stepper, wired into WooCommerce's ajax button.
 *
 * WooCommerce's wc-add-to-cart.js reads the quantity with jQuery's
 * `$button.data()`, and jQuery caches every `data-*` attribute the first time
 * it reads one. Writing the attribute alone therefore has no effect once the
 * button has been clicked once — the cached value keeps winning. So the value
 * is written to both the attribute and jQuery's data cache.
 */
export function initProductAddToCart( root ) {
	root.querySelectorAll( '.raw-addons-product-add-to-cart.has-qty' ).forEach( ( widget ) => {
		if ( widget._ratcBound ) return;
		widget._ratcBound = true;

		const input  = widget.querySelector( '.ratc-qty' );
		const button = widget.querySelector( '.ratc-button' );

		if ( ! input ) return;

		const clamp = ( value ) => {
			const min = parseInt( input.getAttribute( 'min' ), 10 ) || 1;
			const max = parseInt( input.getAttribute( 'max' ), 10 );
			let n = parseInt( value, 10 );

			if ( isNaN( n ) ) n = min;
			if ( n < min ) n = min;
			if ( ! isNaN( max ) && max > 0 && n > max ) n = max;

			return n;
		};

		// Pushes a value at the button without touching the field, so the
		// button is never out of step with what is on screen mid-edit.
		const push = ( n ) => {
			if ( ! button ) return;

			button.setAttribute( 'data-quantity', n );

			// Keep jQuery's cache in step — see the note at the top.
			const jq = window.jQuery;
			if ( jq ) {
				jq( button ).data( 'quantity', n );
			}
		};

		// Rewrites the field too. Only on commit — clamping on every keystroke
		// would snap a briefly-empty field back to the minimum while the user
		// is still typing the number they want.
		const commit = () => {
			const n = clamp( input.value );
			input.value = n;
			push( n );
		};

		input.addEventListener( 'input', () => push( clamp( input.value ) ) );
		input.addEventListener( 'change', commit );
		input.addEventListener( 'blur', commit );

		widget.querySelectorAll( '.ratc-qty-step' ).forEach( ( step ) => {
			step.addEventListener( 'click', ( e ) => {
				e.preventDefault();
				const delta = step.classList.contains( 'ratc-qty-plus' ) ? 1 : -1;
				input.value = clamp( ( parseInt( input.value, 10 ) || 0 ) + delta );
				commit();
			} );
		} );

		commit();
	} );
}
