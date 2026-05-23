export function initSocialShare( root ) {
	root.querySelectorAll( '.ss-wrap' ).forEach( ( wrap ) => {
		if ( wrap._bound ) return;
		wrap._bound = true;

		wrap.querySelectorAll( '.ss-btn' ).forEach( ( btn ) => {
			btn.addEventListener( 'click', () => handleShare( wrap, btn ) );
		} );
	} );
}

function handleShare( wrap, btn ) {
	const platform = btn.dataset.ssPlatform;
	// Prefer JS window.location for accuracy on actual page.
	const url   = wrap.dataset.ssUrl || encodeURIComponent( window.location.href );
	const title = wrap.dataset.ssTitle || encodeURIComponent( document.title );

	const shareUrls = {
		facebook:  `https://www.facebook.com/sharer/sharer.php?u=${ url }`,
		twitter:   `https://twitter.com/intent/tweet?url=${ url }&text=${ title }`,
		linkedin:  `https://www.linkedin.com/sharing/share-offsite/?url=${ url }`,
		whatsapp:  `https://api.whatsapp.com/send?text=${ title }%20${ url }`,
		telegram:  `https://telegram.me/share/url?url=${ url }&text=${ title }`,
		pinterest: `https://pinterest.com/pin/create/button/?url=${ url }`,
		reddit:    `https://reddit.com/submit?url=${ url }&title=${ title }`,
		email:     `mailto:?subject=${ title }&body=${ url }`,
	};

	if ( platform === 'copy' ) {
		copyUrl( btn, decodeURIComponent( wrap.dataset.ssUrl || window.location.href ) );
		return;
	}

	if ( platform === 'email' ) {
		window.location.href = shareUrls.email;
		return;
	}

	const shareUrl = shareUrls[ platform ];
	if ( shareUrl ) {
		window.open( shareUrl, 'raw-share', 'width=600,height=460,resizable=yes,scrollbars=yes' );
	}
}

function copyUrl( btn, url ) {
	const done = () => {
		const msg = btn.querySelector( '.ss-copy-msg' );
		if ( msg ) {
			msg.textContent = '✓ Copied!';
			setTimeout( () => { msg.textContent = ''; }, 2000 );
		}
		btn.setAttribute( 'aria-label', 'Copied!' );
		setTimeout( () => btn.setAttribute( 'aria-label', 'Copy Link' ), 2000 );
	};

	if ( navigator.clipboard ) {
		navigator.clipboard.writeText( url ).then( done );
	} else {
		const ta = document.createElement( 'textarea' );
		ta.value = url;
		ta.style.cssText = 'position:fixed;opacity:0;pointer-events:none';
		document.body.appendChild( ta );
		ta.select();
		document.execCommand( 'copy' );
		document.body.removeChild( ta );
		done();
	}
}
