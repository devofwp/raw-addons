/**
 * Login Form — signing in without a page load.
 *
 * The form is a real, working `<form>` posting to wp-login.php with the field
 * names WordPress expects. This only intercepts the submit; with the script
 * absent, or ajax switched off in the widget, the form still works — it just
 * takes the visitor to the WordPress login screen on a bad password, which is
 * what the control's description says.
 *
 * The whole form is serialised, not the three fields it knows about. A
 * reCAPTCHA or two-factor plugin injects its fields through the
 * `login_form_*` filters, and those fields have to reach the endpoint or the
 * plugin's own `authenticate` check will reject every attempt.
 */
const WORKING_CLASS = 'is-working';

function setMessage( form, text, kind ) {
	const box = form.querySelector( '.raf-message' );

	if ( ! box ) return;

	box.classList.remove( 'is-error', 'is-success' );

	if ( ! text ) {
		box.textContent = '';
		return;
	}

	// The endpoint's messages can contain WordPress's own markup — a
	// `<strong>Error:</strong>` prefix, a "Lost your password?" link — and it
	// runs them through wp_kses_post() before sending. Anything else that
	// reaches here is our own translated string.
	box.innerHTML = text;
	box.classList.add( kind === 'success' ? 'is-success' : 'is-error' );
}

function setWorking( form, working ) {
	const button = form.querySelector( '.raf-submit' );

	form.classList.toggle( WORKING_CLASS, working );

	if ( ! button ) return;

	button.disabled = working;

	if ( working ) {
		// Remembered on the element rather than in a variable: the editor
		// re-renders the widget and a module-level cache would be about a
		// button that is no longer in the document.
		if ( ! button.dataset.rafLabel ) {
			button.dataset.rafLabel = button.textContent;
		}

		const busy = form.getAttribute( 'data-raf-working' );
		if ( busy ) button.textContent = busy;
	} else if ( button.dataset.rafLabel ) {
		button.textContent = button.dataset.rafLabel;
	}
}

function submit( form ) {
	const url = form.getAttribute( 'data-raf-ajax' );

	if ( ! url ) return;

	// FormData over the whole form, so fields injected by other plugins ride
	// along. `redirect_to` is in there too — the endpoint validates it with
	// wp_validate_redirect(), because everything here is editable in devtools.
	const data = new FormData( form );

	data.append( 'action', form.getAttribute( 'data-raf-action' ) );
	data.append( 'nonce', form.getAttribute( 'data-raf-nonce' ) );

	if ( form.getAttribute( 'data-raf-errors' ) === 'yes' ) {
		data.append( 'show_wp_errors', '1' );
	}

	setWorking( form, true );
	setMessage( form, '' );

	window
		.fetch( url, {
			method: 'POST',
			body: data,
			credentials: 'same-origin',
		} )
		.then( ( res ) => res.json() )
		.then( ( json ) => {
			const payload = ( json && json.data ) || {};

			if ( json && json.success ) {
				setMessage( form, payload.message, 'success' );

				// The auth cookie is set by then, so the reload picks up the
				// signed-in session. assign() rather than replace() so the back
				// button still works.
				if ( payload.redirect ) {
					window.location.assign( payload.redirect );
				} else {
					window.location.reload();
				}

				// Deliberately not re-enabled: the page is on its way out and a
				// button that springs back to life invites a second submit.
				return;
			}

			setMessage( form, payload.message, 'error' );
			setWorking( form, false );
		} )
		.catch( () => {
			// A network failure, or a security plugin answering with something
			// that is not JSON. Falling back to a normal submit would lose the
			// visitor to wp-login.php, so say so and let them retry.
			setMessage( form, form.getAttribute( 'data-raf-network-error' ) || 'Could not reach the server. Please try again.', 'error' );
			setWorking( form, false );
		} );
}

/**
 * Bound once for the page, never once per widget — the Elementor editor
 * re-renders on every control change, and per-widget document listeners would
 * pile up holding detached nodes alive.
 */
function bindDocument() {
	if ( document.rawAddonsLoginFormBound ) return;

	document.rawAddonsLoginFormBound = true;

	document.addEventListener( 'submit', ( e ) => {
		const form = e.target;

		if ( ! form.classList || ! form.classList.contains( 'raf-form' ) ) return;

		// No `data-raf-ajax` means the widget has ajax switched off, and the
		// browser should post the form the ordinary way.
		if ( ! form.getAttribute( 'data-raf-ajax' ) ) return;

		if ( form.classList.contains( WORKING_CLASS ) ) {
			// Already in flight — swallow the double submit.
			e.preventDefault();
			return;
		}

		e.preventDefault();
		submit( form );
	} );
}

export function initLoginForm() {
	bindDocument();
}
