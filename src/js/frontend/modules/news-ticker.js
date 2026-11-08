/**
 * Native news-ticker: shows list items one at a time with configurable effects.
 * Replaces the old breakingNews jQuery plugin dependency.
 *
 * Data schema (from data-newsticker attribute):
 *   { direction: 'ltr'|'rtl', effect: ''|'fade'|'slide', height: 30 }
 */

const TICKER_BOUND = '__rawTickerBound';

function initTicker( el ) {
    if ( el[ TICKER_BOUND ] ) return;
    el[ TICKER_BOUND ] = true;

    let cfg = {};
    try { cfg = JSON.parse( el.getAttribute( 'data-newsticker' ) || '{}' ); } catch ( _ ) {}

    const effect    = cfg.effect    || 'slide';
    const direction = cfg.direction || 'ltr';
    const height    = parseInt( cfg.height, 10 ) || 30;

    const newsWrap  = el.querySelector( '.ticker-news' );
    const items     = newsWrap ? Array.from( newsWrap.querySelectorAll( 'ul li' ) ) : [];

    if ( items.length === 0 ) return;

    // The ticker's height (per layout, or the Height control) — on the bar,
    // not the news box: layouts size the news box as a share of the bar.
    el.style.height = `${ height }px`;

    // The label and the control buttons are absolutely positioned over the
    // bar; keep the news box between them (the old jQuery plugin did this).
    const label    = el.querySelector( '.ticker-label' );
    const controls = el.querySelector( '.ticker-controls' );
    const rtl      = direction === 'rtl';
    // A label or control bar hidden with CSS (display:none, e.g. on phones) has
    // offsetLeft 0; measuring it anyway pushed the news box off the bar.
    const shown = ( node ) => node && node.offsetParent !== null;
    function layout() {
        const start = shown( label ) ? ( rtl ? el.clientWidth - label.offsetLeft : label.offsetLeft + label.offsetWidth ) : 0;
        const end   = shown( controls ) ? ( rtl ? controls.offsetLeft + controls.offsetWidth : el.clientWidth - controls.offsetLeft ) : 0;
        newsWrap.style[ rtl ? 'right' : 'left' ] = `${ start }px`;
        newsWrap.style[ rtl ? 'left' : 'right' ] = `${ end + 6 }px`;
    }
    layout();
    const resizeObserver = typeof ResizeObserver !== 'undefined' ? new ResizeObserver( layout ) : null;
    if ( resizeObserver ) resizeObserver.observe( el );

    // Position all items absolutely inside the container.
    items.forEach( ( item, i ) => {
        item.style.position = 'absolute';
        item.style.width    = '100%';
        item.style.top      = '0';
        item.style.opacity  = i === 0 ? '1' : '0';
        if ( effect === 'slide' ) {
            item.style.transform = i === 0 ? 'translateY(0)' : ( direction === 'rtl' ? 'translateY(-100%)' : 'translateY(100%)' );
        }
        item.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
    } );

    // The stylesheet hides the ticker until it has been laid out.
    el.classList.add( 'is-ready' );

    let current = 0;
    let paused  = false;

    function showNext( delta ) {
        const prev = current;
        current = ( current + delta + items.length ) % items.length;

        // Hide previous.
        items[ prev ].style.opacity   = '0';
        if ( effect === 'slide' ) {
            items[ prev ].style.transform = direction === 'rtl' ? 'translateY(-100%)' : 'translateY(100%)';
        }

        // Prepare incoming from opposite side.
        if ( effect === 'slide' ) {
            items[ current ].style.transition = 'none';
            items[ current ].style.transform  = direction === 'rtl' ? 'translateY(100%)' : 'translateY(-100%)';
            // Trigger reflow so the transition fires.
            items[ current ].getBoundingClientRect(); // eslint-disable-line
            items[ current ].style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        }

        items[ current ].style.opacity   = '1';
        if ( effect === 'slide' ) {
            items[ current ].style.transform = 'translateY(0)';
        }
    }

    const interval = setInterval( () => {
        if ( ! paused ) showNext( 1 );
    }, 4000 );

    // Controls.
    const prevBtn  = el.querySelector( '.bn-prev' )?.closest( 'button' );
    const nextBtn  = el.querySelector( '.bn-next' )?.closest( 'button' );
    const pauseBtn = el.querySelector( '.ticker-pause' );

    if ( prevBtn ) {
        prevBtn.addEventListener( 'click', () => showNext( -1 ) );
    }
    if ( nextBtn ) {
        nextBtn.addEventListener( 'click', () => showNext( 1 ) );
    }
    if ( pauseBtn ) {
        pauseBtn.addEventListener( 'click', () => {
            paused = ! paused;
            pauseBtn.classList.toggle( 'is-paused', paused );
        } );
    }

    // Clean up on element removal.
    const observer = new MutationObserver( () => {
        if ( ! document.contains( el ) ) {
            clearInterval( interval );
            observer.disconnect();
            if ( resizeObserver ) resizeObserver.disconnect();
        }
    } );
    observer.observe( document.body, { childList: true, subtree: true } );
}

export function init() {
    document.querySelectorAll( '.raw-addons-newsticker[data-newsticker]' ).forEach( initTicker );
}
