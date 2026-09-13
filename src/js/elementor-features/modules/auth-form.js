/**
 * Account forms — submitting without a page load.
 *
 * One module for the whole account-form family — login, registration, and both
 * halves of the password reset. Every one of those forms is a real, working
 * `<form>` posting to wp-login.php with the field names WordPress expects;
 * this only intercepts the submit. With the script absent, or ajax switched off
 * in the widget, the form still works the ordinary way — which is what each
 * widget's control description says.
 *
 * The whole form is serialised, not the fields this file knows about. A
 * reCAPTCHA or two-factor plugin injects its fields through the `login_form_*`
 * filters or the `register_form` / `lostpassword_form` actions, and those
 * fields have to reach the endpoint or the plugin's own check will reject every
 * attempt.
 *
 * Nothing here belongs to one widget: the form carries its endpoint, its action
 * and its wording in `data-raf-*` attributes, and the three shapes of success
 * are told apart by the response alone — a `redirect` means "go there", `done`
 * means "this form is finished, read the message", and neither means "stay, and
 * you may submit again".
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

	// The endpoints' messages can contain WordPress's own markup — a
	// `<strong>Error:</strong>` prefix, a "Lost your password?" link — and they
	// run them through wp_kses_post() before sending. Anything else that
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

/**
 * A form that succeeded but has nowhere to send the visitor — a password reset
 * link that has just been emailed, for instance. The message is the whole
 * result, so the fields are cleared to stop a second identical submit, and the
 * message is applied afterwards because `reset()` would otherwise leave the
 * fields empty under a notice that has not appeared yet.
 *
 * `done` means the form has nothing left to do at all: the account exists, the
 * email is sent, the key is spent. The fields are hidden rather than the form,
 * because the message box lives inside it — see `_auth-form.scss`.
 */
function finishInPlace( form, message, done ) {
	form.reset();
	setWorking( form, false );
	setMessage( form, message, 'success' );

	if ( done ) {
		form.classList.add( 'is-done' );
	}
}

function submit( form ) {
	const url = form.getAttribute( 'data-raf-ajax' );

	if ( ! url ) return;

	// FormData over the whole form, so fields injected by other plugins ride
	// along. `redirect_to` is in there too — the endpoints validate it with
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
				if ( payload.redirect ) {
					setMessage( form, payload.message, 'success' );

					// The auth cookie is set by then, so the load picks up the
					// signed-in session. assign() rather than replace() so the
					// back button still works.
					//
					// Deliberately left working: the page is on its way out and
					// a button that springs back to life invites a second
					// submit.
					window.location.assign( payload.redirect );
					return;
				}

				finishInPlace( form, payload.message, payload.done );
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
	if ( document.rawAddonsAuthFormBound ) return;

	document.rawAddonsAuthFormBound = true;

	document.addEventListener( 'submit', ( e ) => {
		const form = e.target;

		if ( ! form.classList || ! form.classList.contains( 'raf-form' ) ) return;

		// No `data-raf-ajax` means the widget has ajax switched off, and the
		// browser should post the form the ordinary way.
		if ( ! form.getAttribute( 'data-raf-ajax' ) ) return;

		if ( form.classList.contains( WORKING_CLASS ) || form.classList.contains( 'is-done' ) ) {
			// Already in flight, or already finished — swallow the submit. A
			// finished form's controls are hidden, but Enter in a field a
			// browser autofilled can still reach here.
			e.preventDefault();
			return;
		}

		e.preventDefault();
		submit( form );
	} );
}

export function initAuthForm() {
	bindDocument();
}
