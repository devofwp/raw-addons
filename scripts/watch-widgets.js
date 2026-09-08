#!/usr/bin/env node
/**
 * Watches src/sass/blocks/ and src/js/elementor-features/modules/ for changes
 * and re-runs the corresponding widget build script automatically.
 *
 * Runs an initial dev build on startup, then watches for file changes.
 * Used by `npm run watch` via concurrently alongside `wp-scripts start`.
 *
 * Flags
 *   --root <dir>   Plugin to watch. Defaults to this script's own plugin;
 *                  the pro plugin passes `--root .`.
 */

const fs           = require( 'fs' );
const path         = require( 'path' );
const { execSync } = require( 'child_process' );

function argValue( name ) {
	const i = process.argv.indexOf( name );
	return i !== -1 && process.argv[ i + 1 ] ? process.argv[ i + 1 ] : null;
}

const rootArg = argValue( '--root' );

// Where the sources being watched live.
const ROOT     = rootArg
	? path.resolve( process.cwd(), rootArg )
	: path.resolve( __dirname, '..' );
// Where the build scripts live — always this plugin, the pro plugin reuses them.
const SCRIPTS  = __dirname;
const SASS_DIR = path.join( ROOT, 'src/sass/blocks' );
const JS_DIR   = path.join( ROOT, 'src/js/elementor-features/modules' );
const ROOT_ARG = `--root ${ JSON.stringify( ROOT ) }`;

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
		execSync( `node ${ cmd }`, { cwd: SCRIPTS, stdio: 'inherit' } );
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

const CSS_CMD = `build-widget-css.js ${ ROOT_ARG } --dev`;
const JS_CMD  = `build-widget-js.js ${ ROOT_ARG } --dev`;

// Initial build.
run( CSS_CMD, 'Widget CSS' );
run( JS_CMD,  'Widget JS ' );

// Watch SCSS.
fs.watch( SASS_DIR, { recursive: true }, ( _event, filename ) => {
	if ( filename && filename.endsWith( '.scss' ) ) {
		debounce( 'css', () => run( CSS_CMD, `Widget CSS (${ filename })` ) );
	}
} );

// Watch JS modules.
fs.watch( JS_DIR, { recursive: true }, ( _event, filename ) => {
	if ( filename && filename.endsWith( '.js' ) ) {
		debounce( 'js', () => run( JS_CMD, `Widget JS  (${ filename })` ) );
	}
} );

console.log( `${ ts() } Watching ${ clr.cyan( SASS_DIR ) }\n${ ' '.repeat( 11 ) } and ${ clr.cyan( JS_DIR ) }` );
