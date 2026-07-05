/**
 * Per-widget JS entry for the Particles Background extension.
 * Built by webpack so dynamic import() for tsparticles chunk-splits correctly.
 */
import { initParticles } from '../elementor-features/modules/particles';

function boot( root ) {
	initParticles( root || document );
}

const readyState = document.readyState;
if ( readyState === 'complete' || readyState === 'interactive' ) {
	boot();
} else {
	document.addEventListener( 'DOMContentLoaded', () => boot() );
}

function bindEl() {
	const ef = window.elementorFrontend;
	if ( ! ef?.hooks ) return false;
	[ 'section', 'column', 'container', 'widget' ].forEach( ( type ) => {
		ef.hooks.addAction( `frontend/element_ready/${ type }`, ( scope ) => {
			boot( scope?.[ 0 ] ?? document );
		} );
	} );
	return true;
}

if ( ! bindEl() ) {
	const $ = window.jQuery;
	if ( $ ) {
		$( window ).on( 'elementor/frontend/init', bindEl );
	} else {
		const poll = setInterval( () => { if ( bindEl() ) clearInterval( poll ); }, 200 );
	}
}
