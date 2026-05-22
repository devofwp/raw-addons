let overlay    = null;
let container  = null;
let closeBtn   = null;
let currentCfg = null;

function ensureOverlay() {
	if ( overlay ) return;

	overlay = document.createElement( 'div' );
	overlay.id = 'raw-addons-lb-overlay';
	overlay.setAttribute( 'role', 'dialog' );
	overlay.setAttribute( 'aria-modal', 'true' );

	container = document.createElement( 'div' );
	container.id = 'raw-addons-lb-container';

	closeBtn = document.createElement( 'button' );
	closeBtn.id = 'raw-addons-lb-close';
	closeBtn.setAttribute( 'aria-label', 'Close' );
	closeBtn.innerHTML = '&#x2715;';
	closeBtn.addEventListener( 'click', closeLightbox );

	container.appendChild( closeBtn );
	overlay.appendChild( container );
	document.body.appendChild( overlay );

	overlay.addEventListener( 'click', ( e ) => {
		if ( currentCfg?.closeOverlay && e.target === overlay ) closeLightbox();
	} );

	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' && overlay.classList.contains( 'is-open' ) ) closeLightbox();
	} );
}

function openLightbox( cfg ) {
	ensureOverlay();
	currentCfg = cfg;

	// Clear previous content (keep close button)
	Array.from( container.children ).forEach( ( c ) => {
		if ( c !== closeBtn ) c.remove();
	} );

	container.style.maxWidth = ( cfg.maxWidth || 900 ) + 'px';

	const content = buildContent( cfg );
	container.appendChild( content );
	overlay.classList.add( 'is-open' );
	document.body.style.overflow = 'hidden';
	closeBtn.focus();
}

function closeLightbox() {
	if ( ! overlay ) return;
	overlay.classList.remove( 'is-open' );
	document.body.style.overflow = '';

	// Stop iframes/videos on close
	const iframe = container.querySelector( 'iframe' );
	if ( iframe ) {
		const src = iframe.src;
		iframe.src = '';
		iframe.src = src;
	}
}

function buildContent( cfg ) {
	const wrap = document.createElement( 'div' );
	wrap.className = 'lb-content';

	if ( 'image' === cfg.type && cfg.imageUrl ) {
		const img = document.createElement( 'img' );
		img.src = cfg.imageUrl;
		img.alt = '';
		wrap.appendChild( img );
		return wrap;
	}

	if ( ( 'youtube' === cfg.type || 'vimeo' === cfg.type ) && cfg.videoEmbed ) {
		const iframe = document.createElement( 'iframe' );
		iframe.src = cfg.videoEmbed;
		iframe.allow = 'autoplay; fullscreen';
		iframe.allowFullscreen = true;
		iframe.style.cssText = 'width:100%;aspect-ratio:16/9;border:none;display:block;';
		wrap.appendChild( iframe );
		return wrap;
	}

	if ( 'iframe' === cfg.type && cfg.iframeUrl ) {
		const iframe = document.createElement( 'iframe' );
		iframe.src = cfg.iframeUrl;
		iframe.style.cssText = 'width:100%;height:80vh;border:none;display:block;';
		wrap.appendChild( iframe );
		return wrap;
	}

	if ( 'html' === cfg.type && cfg.customHtml ) {
		wrap.innerHTML = cfg.customHtml;
		return wrap;
	}

	return wrap;
}

export function initLightBox( root ) {
	root.querySelectorAll( '.raw-addons-light-box .lb-trigger[data-lb]' ).forEach( ( trigger ) => {
		if ( trigger._lbBound ) return;
		trigger._lbBound = true;

		let cfg;
		try { cfg = JSON.parse( trigger.dataset.lb ); } catch ( e ) { return; }

		trigger.addEventListener( 'click', () => openLightbox( cfg ) );
		trigger.addEventListener( 'keydown', ( e ) => {
			if ( e.key === 'Enter' || e.key === ' ' ) {
				e.preventDefault();
				openLightbox( cfg );
			}
		} );
	} );
}
