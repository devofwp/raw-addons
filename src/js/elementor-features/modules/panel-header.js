// Panel Header "Copy" action: puts a section's Elementor data (printed by
// CopyPayload in #raw-addons-copy-data) on the clipboard for Live Paste.
// One document-level listener; dispatches `raw-addons:copied` ({ ok }) so a
// site can show its own message.
export function initPanelHeader() {
	if ( document.rphCopyBound ) {
		return;
	}
	document.rphCopyBound = true;

	let payloads = null;
	const getPayload = ( id ) => {
		if ( null === payloads ) {
			const node = document.getElementById( 'raw-addons-copy-data' );
			try {
				payloads = node ? JSON.parse( node.textContent ) : {};
			} catch ( e ) {
				payloads = {};
			}
		}
		return payloads[ id ];
	};

	// execCommand fallback: navigator.clipboard is missing on plain-http sites.
	const legacyCopy = ( text ) => {
		const ta = document.createElement( 'textarea' );
		ta.value = text;
		ta.setAttribute( 'readonly', '' );
		ta.style.cssText = 'position:fixed;top:-1000px;opacity:0';
		document.body.appendChild( ta );
		ta.select();
		let ok = false;
		try {
			ok = document.execCommand( 'copy' );
		} catch ( e ) {
			ok = false;
		}
		ta.remove();
		return ok;
	};

	const copyText = async ( text ) => {
		if ( navigator.clipboard && window.isSecureContext ) {
			try {
				await navigator.clipboard.writeText( text );
				return true;
			} catch ( e ) {
				// Fall through to the legacy path.
			}
		}
		return legacyCopy( text );
	};

	document.addEventListener( 'click', async ( ev ) => {
		const btn = ev.target.closest( '[data-raw-copy]' );
		if ( ! btn ) {
			return;
		}
		ev.preventDefault();
		const label = btn.querySelector( 'span' );
		const original = label ? label.textContent : '';
		const payload = getPayload( btn.getAttribute( 'data-raw-copy' ) );
		const ok = payload ? await copyText( JSON.stringify( payload ) ) : false;

		btn.classList.toggle( 'is-copied', ok );
		btn.classList.toggle( 'is-failed', ! ok );
		if ( label && ok && btn.dataset.copied ) {
			label.textContent = btn.dataset.copied;
		}
		setTimeout( () => {
			btn.classList.remove( 'is-copied', 'is-failed' );
			if ( label ) {
				label.textContent = original;
			}
		}, 2500 );

		document.dispatchEvent( new CustomEvent( 'raw-addons:copied', { detail: { ok, empty: ! payload, button: btn } } ) );
	} );
}
