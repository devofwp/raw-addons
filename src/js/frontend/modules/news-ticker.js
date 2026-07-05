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

    // Apply height to the news container so items don't overflow.
    if ( newsWrap ) newsWrap.style.height = `${ height }px`;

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
        }
    } );
    observer.observe( document.body, { childList: true, subtree: true } );
}

export function init() {
    document.querySelectorAll( '.raw-addons-newsticker[data-newsticker]' ).forEach( initTicker );
}
