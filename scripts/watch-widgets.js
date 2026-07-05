#!/usr/bin/env node
/**
 * Watches src/sass/blocks/ and src/js/elementor-features/modules/ for changes
 * and re-runs the corresponding widget build script automatically.
 *
 * Runs an initial dev build on startup, then watches for file changes.
 * Used by `npm run watch` via concurrently alongside `wp-scripts start`.
 */

const fs           = require( 'fs' );
const path         = require( 'path' );
const { execSync } = require( 'child_process' );

const ROOT     = path.resolve( __dirname, '..' );
const SASS_DIR = path.join( ROOT, 'src/sass/blocks' );
const JS_DIR   = path.join( ROOT, 'src/js/elementor-features/modules' );

const clr = {
	cyan:   ( s ) => `\x1b[36m${ s }\x1b[0m`,
	green:  ( s ) => `\x1b[32m${ s }\x1b[0m`,
	yellow: ( s ) => `\x1b[33m${ s }\x1b[0m`,
	grey:   ( s ) => `\x1b[90m${ s }\x1b[0m`,
};

function ts() {
	return clr.grey( `[${ new Date().toLocaleTimeString() }]` );
}

function run( cmd, label ) {
	console.log( `${ ts() } ${ clr.cyan( label ) } rebuilding…` );
	try {
		execSync( `node ${ cmd }`, { cwd: ROOT, stdio: 'inherit' } );
		console.log( `${ ts() } ${ clr.green( label ) } done.` );
	} catch ( e ) {
		console.error( `${ ts() } ${ clr.yellow( label ) } build failed.` );
	}
}

// Debounce: collapse rapid successive saves into one rebuild.
const timers = {};
function debounce( key, fn, ms = 300 ) {
	clearTimeout( timers[ key ] );
	timers[ key ] = setTimeout( fn, ms );
}

// Initial build.
run( 'scripts/build-widget-css.js --dev', 'Widget CSS' );
run( 'scripts/build-widget-js.js --dev',  'Widget JS ' );

// Watch SCSS.
fs.watch( SASS_DIR, { recursive: true }, ( _event, filename ) => {
	if ( filename && filename.endsWith( '.scss' ) ) {
		debounce( 'css', () => run( 'scripts/build-widget-css.js --dev', `Widget CSS (${ filename })` ) );
	}
} );

// Watch JS modules.
fs.watch( JS_DIR, { recursive: true }, ( _event, filename ) => {
	if ( filename && filename.endsWith( '.js' ) ) {
		debounce( 'js', () => run( 'scripts/build-widget-js.js --dev', `Widget JS  (${ filename })` ) );
	}
} );

console.log( `${ ts() } Watching ${ clr.cyan( 'src/sass/blocks/' ) } and ${ clr.cyan( 'src/js/elementor-features/modules/' ) }` );
