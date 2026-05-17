import $ from '../core/jq.js';

/**
 * Modern Post Grid
 *
 * Adds two lightweight interactions to `.raw-addons-modern-grid` cards:
 *   1. IntersectionObserver-driven reveal on scroll.
 *   2. Pointer-tracked tilt for `.modern-3`, `.modern-5`, `.modern-10`
 *      heroes (turned off on touch devices and when the user prefers
 *      reduced motion).
 *
 * Initialized by the main `scripts.js` bootstrap, plus re-initialized on
 * Elementor's `frontend/element_ready/widget` hook so it survives the
 * editor preview lifecycle.
 */

const REVEAL_CLASS = 'rawmod-is-revealed';
const TILT_LAYOUTS = [ 'modern-3', 'modern-5', 'modern-10' ];

const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    window.matchMedia &&
    window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

const isTouchDevice = () =>
    typeof window !== 'undefined' &&
    ( 'ontouchstart' in window || ( navigator && navigator.maxTouchPoints > 0 ) );

function bindReveal( cards ) {
    if ( ! ( 'IntersectionObserver' in window ) ) {
        cards.each( function () {
            this.classList.add( REVEAL_CLASS );
        } );
        return;
    }

    const observer = new IntersectionObserver(
        ( entries ) => {
            entries.forEach( ( entry ) => {
                if ( ! entry.isIntersecting ) return;
                entry.target.classList.add( REVEAL_CLASS );
                observer.unobserve( entry.target );
            } );
        },
        { rootMargin: '0px 0px -10% 0px', threshold: 0.08 }
    );

    cards.each( function () {
        observer.observe( this );
    } );
}

function bindTilt( card ) {
    if ( prefersReducedMotion() || isTouchDevice() ) return;
    if ( card.dataset.rawmodTilt === 'on' ) return;
    card.dataset.rawmodTilt = 'on';

    const inner = card.querySelector( '.article-inner-wrapper' );
    if ( ! inner ) return;

    inner.style.willChange = 'transform';

    const handleMove = ( event ) => {
        const rect = inner.getBoundingClientRect();
        const x = ( event.clientX - rect.left ) / rect.width - 0.5;
        const y = ( event.clientY - rect.top ) / rect.height - 0.5;
        const max = 5;
        inner.style.transform = `perspective(800px) rotateY(${ ( x * max ).toFixed( 2 ) }deg) rotateX(${ ( -y * max ).toFixed( 2 ) }deg) translateY(-4px)`;
    };

    const reset = () => {
        inner.style.transform = '';
    };

    inner.addEventListener( 'mousemove', handleMove );
    inner.addEventListener( 'mouseleave', reset );
    inner.addEventListener( 'blur', reset, true );
}

function bindGrid( scope ) {
    const $root = scope && scope.length ? $( scope ) : $( document );

    const $grids = $root.find( '.raw-addons-modern-grid' );
    if ( ! $grids.length ) return;

    const $cards = $grids.find( '.raw-addons-modern-card' );
    if ( ! $cards.length ) return;

    bindReveal( $cards );

    TILT_LAYOUTS.forEach( ( layout ) => {
        $cards.filter( `.${ layout }` ).each( function () {
            bindTilt( this );
        } );
    } );
}

export function init( scope ) {
    bindGrid( scope );

    // `ajax-filter.js` replaces `.raw-addons-article-wrap` content on every
    // filter / pagination interaction. The DOM nodes inside change, so we
    // need to re-bind the IntersectionObserver and tilt handlers each time.
    // We only attach the delegated listener once.
    if ( typeof window !== 'undefined' && ! window.__rawmodAjaxBound ) {
        window.__rawmodAjaxBound = true;
        $( document ).on(
            'ajaxComplete.rawmod',
            function ( _event, _xhr, settings ) {
                if (
                    settings &&
                    typeof settings.data === 'string' &&
                    settings.data.indexOf( 'action=raw_addons_ajax_filter' ) !== -1
                ) {
                    bindGrid();
                }
            }
        );
    }
}
