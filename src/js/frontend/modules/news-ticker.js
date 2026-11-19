/**
 * Native news-ticker: shows list items one at a time with configurable effects.
 * Replaces the old breakingNews jQuery plugin dependency.
 *
 * Data schema (from data-newsticker attribute):
 *   { direction: 'ltr'|'rtl', height: 30,
 *     effect: 'slide-left'|'slide-right'|'slide-up'|'slide-down'|'fade'|'typography'|'scroll'
 *             (legacy ''|'slide' = the old vertical slide) }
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

    // Off-screen positions per slide effect: [ incoming-from, outgoing-to ].
    // `slide` / empty are the values saved before the directional options
    // existed — keep their old vertical behaviour.
    const SLIDES = {
        'slide-left':  [ 'translateX(100%)', 'translateX(-100%)' ],
        'slide-right': [ 'translateX(-100%)', 'translateX(100%)' ],
        'slide-up':    [ 'translateY(100%)', 'translateY(-100%)' ],
        'slide-down':  [ 'translateY(-100%)', 'translateY(100%)' ],
        'slide':       rtl ? [ 'translateY(100%)', 'translateY(-100%)' ] : [ 'translateY(-100%)', 'translateY(100%)' ],
    };
    const slide  = SLIDES[ effect ] || null;
    const scroll = effect === 'scroll';
    const typing = effect === 'typography';
    const ul     = newsWrap.querySelector( 'ul' );

    let paused  = false;
    let hovered = false;

    if ( scroll ) {
        // Continuous marquee: every item in one row moving across the bar.
        ul.style.display    = 'flex';
        ul.style.width      = 'max-content';
        ul.style.whiteSpace = 'nowrap';
        ul.style[ rtl ? 'right' : 'left' ] = '0';
        if ( rtl ) ul.style.left = 'auto';
        items.forEach( ( item ) => {
            item.style.position = 'relative';
            item.style.width    = 'auto';
            item.style.opacity  = '1';
            item.style.flex     = '0 0 auto';
            item.style.paddingInlineEnd = '30px';
        } );
    } else {
        // Position all items absolutely inside the container.
        items.forEach( ( item, i ) => {
            item.style.position = 'absolute';
            item.style.width    = '100%';
            item.style.top      = '0';
            item.style.opacity  = i === 0 ? '1' : '0';
            if ( slide ) {
                item.style.transform = i === 0 ? 'none' : slide[ 0 ];
            }
            item.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        } );
    }

    // The stylesheet hides the ticker until it has been laid out.
    el.classList.add( 'is-ready' );

    // Typography effect: type the incoming title one character at a time.
    let typeTimer = null;
    function typeTitle( item ) {
        clearInterval( typeTimer );
        const title = item.querySelector( '.title' );
        if ( ! title ) return;
        if ( title.dataset.fullText === undefined ) title.dataset.fullText = title.textContent;
        const full = title.dataset.fullText;
        let n = 0;
        title.textContent = '';
        typeTimer = setInterval( () => {
            n++;
            title.textContent = full.slice( 0, n );
            if ( n >= full.length ) clearInterval( typeTimer );
        }, 40 );
    }

    let current = 0;

    let showNext = function ( delta ) {
        const prev = current;
        current = ( current + delta + items.length ) % items.length;
        if ( prev === current ) return;

        // Hide previous.
        items[ prev ].style.opacity = '0';
        if ( slide ) {
            items[ prev ].style.transform = delta < 0 ? slide[ 0 ] : slide[ 1 ];
            // Prepare incoming on the side it enters from (reversed for "previous").
            items[ current ].style.transition = 'none';
            items[ current ].style.transform  = delta < 0 ? slide[ 1 ] : slide[ 0 ];
            // Trigger reflow so the transition fires.
            items[ current ].getBoundingClientRect(); // eslint-disable-line
            items[ current ].style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        }

        items[ current ].style.opacity = '1';
        if ( slide ) {
            items[ current ].style.transform = 'none';
        }
        if ( typing ) typeTitle( items[ current ] );
    };

    let interval = null;
    let frame    = null;
    let offset   = 0;

    if ( scroll ) {
        // px per second; RTL moves the other way.
        const speed = 60;
        let last    = null;
        offset      = newsWrap.clientWidth;
        const tick  = ( now ) => {
            if ( last !== null && ! paused && ! hovered ) {
                offset -= ( speed * ( now - last ) ) / 1000;
                if ( offset < -ul.scrollWidth ) offset = newsWrap.clientWidth;
            }
            last = now;
            ul.style.transform = `translateX(${ rtl ? -offset : offset }px)`;
            frame = requestAnimationFrame( tick );
        };
        frame = requestAnimationFrame( tick );
        newsWrap.addEventListener( 'mouseenter', () => { hovered = true; } );
        newsWrap.addEventListener( 'mouseleave', () => { hovered = false; } );
        // Buttons nudge the row instead of switching items.
        showNext = ( delta ) => {
            offset -= delta * 150;
            if ( offset < -ul.scrollWidth ) offset = newsWrap.clientWidth;
            if ( offset > newsWrap.clientWidth ) offset = -ul.scrollWidth;
        };
    } else {
        if ( typing ) typeTitle( items[ 0 ] );
        interval = setInterval( () => {
            if ( ! paused ) showNext( 1 );
        }, 4000 );
    }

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
            clearInterval( typeTimer );
            if ( frame ) cancelAnimationFrame( frame );
            observer.disconnect();
            if ( resizeObserver ) resizeObserver.disconnect();
        }
    } );
    observer.observe( document.body, { childList: true, subtree: true } );
}

export function init() {
    document.querySelectorAll( '.raw-addons-newsticker[data-newsticker]' ).forEach( initTicker );
}
