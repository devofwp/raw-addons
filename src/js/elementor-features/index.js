/**
 * Raw Addons — Elementor feature handlers.
 *
 * Each module is feature-gated by the presence of its data attributes on the
 * page, so disabling a feature on the settings screen (which strips the
 * server-side controls) also stops the corresponding handler from doing any
 * work.
 *
 * Mounted in three places:
 *   1. Frontend page load (DOMContentLoaded)
 *   2. Elementor frontend ready — wired via jQuery because Elementor
 *      dispatches `elementor/frontend/init` through `$(window).trigger()`,
 *      which native addEventListener doesn't observe.
 *   3. Elementor `element_ready/{type}` per-element hooks, so edits inside
 *      the editor preview re-mount handlers on the freshly rendered DOM.
 */

import './style.scss';

import { initWrapperLinks } from './modules/wrapper-link';
import { initParticles } from './modules/particles';
import { initSticky } from './modules/sticky';
import { initAnimations } from './modules/animation';
import { initFlipBox } from './modules/flip-box';
import { initCountdown } from './modules/countdown';
import { initAdvancedAccordion } from './modules/advanced-accordion';
import { initAdvancedTab } from './modules/advanced-tab';
import { initLightBox } from './modules/light-box';
import { initSourceCode } from './modules/source-code';
import { initCreativeButton } from './modules/creative-button';
import { initFunFactor } from './modules/fun-factor';
import { initTextScroll } from './modules/text-scroll';
import { initScrollingImage } from './modules/scrolling-image';
import { initImageHoverEffect } from './modules/image-hover-effect';
import { initPromoBox } from './modules/promo-box';
import { initChartWidgets } from './modules/chart-widgets';
import { initSocialShare } from './modules/social-share';

function mountAll( scope ) {
	const root = scope && scope.nodeType ? scope : document;
	initWrapperLinks( root );
	initParticles( root );
	initSticky( root );
	initAnimations( root );
	initFlipBox( root );
	initCountdown( root );
	initAdvancedAccordion( root );
	initAdvancedTab( root );
	initLightBox( root );
	initSourceCode( root );
	initCreativeButton( root );
	initFunFactor( root );
	initTextScroll( root );
	initScrollingImage( root );
	initImageHoverEffect( root );
	initPromoBox( root );
	initChartWidgets( root );
	initSocialShare( root );
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', () => mountAll() );
} else {
	mountAll();
}

function bindElementorHooks() {
	const ef = window.elementorFrontend;
	if ( ! ef || ! ef.hooks ) return false;

	// Elementor passes the new element scope as a jQuery object; unwrap it.
	const remount = ( $scope ) => {
		const root = $scope && $scope[ 0 ] ? $scope[ 0 ] : document;
		mountAll( root );
	};

	[ 'section', 'column', 'container', 'widget' ].forEach( ( type ) => {
		ef.hooks.addAction( `frontend/element_ready/${ type }`, remount );
	} );
	return true;
}

if ( ! bindElementorHooks() ) {
	const $ = window.jQuery;
	if ( $ ) {
		$( window ).on( 'elementor/frontend/init', bindElementorHooks );
	} else {
		const poll = setInterval( () => {
			if ( bindElementorHooks() ) clearInterval( poll );
		}, 200 );
	}
}

window.rawAddonsFeatures = { mount: mountAll };
