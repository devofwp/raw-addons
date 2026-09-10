/**
 * Product Images — thumbnail swapping, hover zoom, lightbox, variation sync.
 *
 * No slider library. WooCommerce's own gallery hangs its slider, zoom and
 * lightbox off theme-support flags declared on `after_setup_theme`, which a
 * widget can never reach — see the widget class — so this is all built here.
 *
 * The lightbox is one element per page appended to <body>, the same shape as
 * the Quick View modal: it sits outside every widget wrapper, so it cannot take
 * Elementor style controls and is styled once in the plugin stylesheet. That is
 * also the honest model — two galleries on a page cannot disagree about what
 * one shared overlay should look like.
 */
const LB_CLASS = 'raw-addons-product-lightbox';

let lightbox = null;
let lbItems = [];
let lbIndex = 0;

/* ------------------------------------------------------------------ */
/* Main image                                                          */
/* ------------------------------------------------------------------ */

/**
 * Points the main image at whatever a thumbnail describes.
 *
 * srcset and sizes are cleared before src is set. Leaving a stale srcset in
 * place lets the browser keep serving a candidate from the *previous* image —
 * src is only the fallback when no srcset candidate matches, so the picture
 * would not change at all on a high-density screen.
 */
function showImage( widget, data ) {
	const img = widget.querySelector( '.rpi-main-image' );

	if ( ! img || ! data.src ) return;

	img.removeAttribute( 'srcset' );
	img.removeAttribute( 'sizes' );

	img.src = data.src;
	if ( data.srcset ) img.srcset = data.srcset;
	if ( data.sizes ) img.sizes = data.sizes;
	img.alt = data.alt || '';
	img.setAttribute( 'data-rpi-full', data.full || data.src );
}

function thumbData( button ) {
	return {
		src: button.getAttribute( 'data-rpi-src' ),
		srcset: button.getAttribute( 'data-rpi-srcset' ),
		sizes: button.getAttribute( 'data-rpi-sizes' ),
		alt: button.getAttribute( 'data-rpi-alt' ),
		full: button.getAttribute( 'data-rpi-full' ),
	};
}

function selectThumb( widget, button ) {
	widget
		.querySelectorAll( '.rpi-thumb' )
		.forEach( ( el ) => el.classList.toggle( 'is-active', el === button ) );

	showImage( widget, thumbData( button ) );
}

/* ------------------------------------------------------------------ */
/* Lightbox                                                            */
/* ------------------------------------------------------------------ */

function buildLightbox( labels ) {
	if ( lightbox ) return lightbox;

	lightbox = document.createElement( 'div' );
	lightbox.className = LB_CLASS;
	lightbox.setAttribute( 'role', 'dialog' );
	lightbox.setAttribute( 'aria-modal', 'true' );
	lightbox.hidden = true;
	lightbox.innerHTML =
		'<div class="rpl-overlay"></div>' +
		'<figure class="rpl-figure"><img class="rpl-image" src="" alt="" /></figure>' +
		'<button type="button" class="rpl-close" aria-label="' + labels.close + '">&times;</button>' +
		'<button type="button" class="rpl-prev" aria-label="' + labels.prev + '">&#8249;</button>' +
		'<button type="button" class="rpl-next" aria-label="' + labels.next + '">&#8250;</button>';

	document.body.appendChild( lightbox );

	lightbox.querySelector( '.rpl-overlay' ).addEventListener( 'click', closeLightbox );
	lightbox.querySelector( '.rpl-close' ).addEventListener( 'click', closeLightbox );
	lightbox.querySelector( '.rpl-prev' ).addEventListener( 'click', () => step( -1 ) );
	lightbox.querySelector( '.rpl-next' ).addEventListener( 'click', () => step( 1 ) );

	return lightbox;
}

function paint() {
	const img = lightbox.querySelector( '.rpl-image' );
	const item = lbItems[ lbIndex ];

	if ( ! item ) return;

	img.src = item.full || item.src;
	img.alt = item.alt || '';

	// Hidden rather than disabled for a single image: a control that is there
	// but does nothing is worse than no control.
	const many = lbItems.length > 1;
	lightbox.querySelector( '.rpl-prev' ).hidden = ! many;
	lightbox.querySelector( '.rpl-next' ).hidden = ! many;
}

function step( delta ) {
	if ( ! lbItems.length ) return;

	// Wraps, so the arrows never dead-end on the first or last image.
	lbIndex = ( lbIndex + delta + lbItems.length ) % lbItems.length;
	paint();
}

function openLightbox( widget, index ) {
	const labels = {
		close: widget.getAttribute( 'data-rpi-close-label' ) || 'Close',
		prev: widget.getAttribute( 'data-rpi-prev-label' ) || 'Previous',
		next: widget.getAttribute( 'data-rpi-next-label' ) || 'Next',
	};

	buildLightbox( labels );

	const thumbs = widget.querySelectorAll( '.rpi-thumb' );

	if ( thumbs.length ) {
		lbItems = Array.from( thumbs ).map( thumbData );
	} else {
		// No thumbnail strip — a single-image product, or thumbnails switched
		// off — so the only item is whatever the main image is showing.
		const main = widget.querySelector( '.rpi-main-image' );
		lbItems = main
			? [ { full: main.getAttribute( 'data-rpi-full' ) || main.src, src: main.src, alt: main.alt } ]
			: [];
	}

	if ( ! lbItems.length ) return;

	lbIndex = Math.max( 0, Math.min( index, lbItems.length - 1 ) );
	paint();

	lightbox.hidden = false;
	document.body.classList.add( 'raw-addons-lightbox-open' );
	lightbox.querySelector( '.rpl-close' ).focus();
}

function closeLightbox() {
	if ( ! lightbox || lightbox.hidden ) return;

	lightbox.hidden = true;
	document.body.classList.remove( 'raw-addons-lightbox-open' );
}

/* ------------------------------------------------------------------ */
/* Document-level listeners                                            */
/* ------------------------------------------------------------------ */

/**
 * Bound once for the page, never once per widget.
 *
 * In the Elementor editor every control change re-renders the widget, so
 * per-widget document listeners would pile up over a session, each closing over
 * a node that is no longer in the document.
 */
function bindDocument() {
	if ( document.rawAddonsProductImagesBound ) return;

	document.rawAddonsProductImagesBound = true;

	document.addEventListener( 'keydown', ( e ) => {
		if ( ! lightbox || lightbox.hidden ) return;

		if ( e.key === 'Escape' ) closeLightbox();
		if ( e.key === 'ArrowLeft' ) step( -1 );
		if ( e.key === 'ArrowRight' ) step( 1 );
	} );

	// Delegated, so a gallery that arrives after page load — an editor
	// re-render, or an ajax-swapped template part — needs no rebinding.
	document.addEventListener( 'click', ( e ) => {
		const thumb = e.target.closest ? e.target.closest( '.rpi-thumb' ) : null;

		if ( thumb ) {
			const widget = thumb.closest( '.raw-addons-product-images' );
			if ( widget ) selectThumb( widget, thumb );
			return;
		}

		const expand = e.target.closest ? e.target.closest( '.rpi-expand' ) : null;

		if ( expand ) {
			const widget = expand.closest( '.raw-addons-product-images' );
			if ( ! widget || widget.getAttribute( 'data-rpi-lightbox' ) !== 'yes' ) return;

			const active = widget.querySelector( '.rpi-thumb.is-active' );
			const thumbs = Array.from( widget.querySelectorAll( '.rpi-thumb' ) );

			openLightbox( widget, active ? thumbs.indexOf( active ) : 0 );
		}
	} );

	// `found_variation` and `reset_image` are triggered by WooCommerce through
	// jQuery, so they have to be observed through jQuery: `$.fn.trigger()`
	// walks the tree calling *jQuery* handlers and never dispatches a real DOM
	// event for a custom type, which means a native addEventListener for these
	// would simply never fire. Same reason the cart widgets watch
	// `added_to_cart` this way.
	//
	// The variation itself arrives as the handler's *second argument* — jQuery
	// passes trigger's extra data that way — not on `event.detail`.
	const jq = window.jQuery;

	if ( jq ) {
		jq( document ).on( 'found_variation', '.variations_form', function ( e, variation ) {
			syncVariation( this, variation );
		} );

		jq( document ).on( 'reset_image', '.variations_form', function () {
			syncVariation( this, null );
		} );
	}
}

/**
 * Points every matching gallery at the chosen variation's image.
 *
 * Matched on `data-product_id`, which WooCommerce puts on the variations form,
 * so two products on one page cannot cross the wires. The image keys come from
 * wc_get_product_attachment_props(): src, srcset, sizes, alt, full_src — and
 * srcset/sizes are `false` rather than absent when there are none, which is why
 * they are assigned only when truthy.
 *
 * @param {Element} form      The `.variations_form` the event came from.
 * @param {Object|null} variation The chosen variation, or null to reset.
 */
function syncVariation( form, variation ) {
	if ( ! form || ! form.getAttribute ) return;

	const productId = form.getAttribute( 'data-product_id' );

	if ( ! productId ) return;

	document
		.querySelectorAll( '.raw-addons-product-images[data-rpi-variations="yes"][data-rpi-product="' + productId + '"]' )
		.forEach( ( widget ) => {
			if ( variation && variation.image && variation.image.src ) {
				showImage( widget, {
					src: variation.image.src,
					srcset: variation.image.srcset,
					sizes: variation.image.sizes,
					alt: variation.image.alt,
					full: variation.image.full_src || variation.image.src,
				} );

				// The thumbnail strip still describes the parent's gallery, so
				// nothing in it is the current image any more.
				widget.querySelectorAll( '.rpi-thumb' ).forEach( ( el ) => el.classList.remove( 'is-active' ) );
				return;
			}

			// Reset: back to whichever thumbnail leads the strip.
			const first = widget.querySelector( '.rpi-thumb' );
			if ( first ) selectThumb( widget, first );
		} );
}

/* ------------------------------------------------------------------ */
/* Zoom                                                                */
/* ------------------------------------------------------------------ */

function bindZoom( widget ) {
	const stage = widget.querySelector( '[data-rpi-stage]' );

	if ( ! stage || widget.getAttribute( 'data-rpi-zoom' ) !== 'yes' ) return;

	// Pointer events rather than mouse events, so a stylus works and a finger
	// does not — a touch "hover" would leave the image stuck zoomed with no
	// way to move the origin.
	stage.addEventListener( 'pointermove', ( e ) => {
		if ( e.pointerType === 'touch' ) return;

		const box = stage.getBoundingClientRect();

		if ( ! box.width || ! box.height ) return;

		const x = ( ( e.clientX - box.left ) / box.width ) * 100;
		const y = ( ( e.clientY - box.top ) / box.height ) * 100;

		stage.style.setProperty( '--rpi-zoom-x', x + '%' );
		stage.style.setProperty( '--rpi-zoom-y', y + '%' );
		stage.classList.add( 'is-zooming' );
	} );

	stage.addEventListener( 'pointerleave', () => stage.classList.remove( 'is-zooming' ) );
}

export function initProductImages( root ) {
	bindDocument();

	root.querySelectorAll( '.raw-addons-product-images' ).forEach( bindZoom );
}
