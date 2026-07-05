#!/usr/bin/env node
/**
 * Compiles each per-widget JS module in src/js/elementor-features/modules/
 * into a self-contained IIFE at assets/js/widgets/{slug}.js.
 *
 * The particles module is skipped here because it uses dynamic import()
 * which requires webpack chunk support — it is compiled as a separate
 * webpack entry (see webpack.config.js and src/js/widget-entries/particles.js).
 *
 * Flags
 *   --dev   Expanded output (default: compressed)
 *
 * Run:
 *   node scripts/build-widget-js.js          (production)
 *   node scripts/build-widget-js.js --dev    (development)
 */

const fs   = require( 'fs' );
const path = require( 'path' );

const isDev = process.argv.includes( '--dev' );

const ROOT      = path.resolve( __dirname, '..' );
const MODS_DIR  = path.join( ROOT, 'src/js/elementor-features/modules' );
const OUT_DIR   = path.join( ROOT, 'assets/js/widgets' );

// Modules that need webpack (dynamic import) – built by webpack.config.js instead.
const SKIP = new Set( [ 'particles' ] );

// Boot template: wraps an initXxx(root) function so the widget self-initialises
// on DOMContentLoaded and re-initialises on every Elementor element_ready event.
function makeBootCode( fnName ) {
	return `
var _rs = document.readyState;
if ( _rs === 'complete' || _rs === 'interactive' ) {
	${ fnName }( document );
} else {
	document.addEventListener( 'DOMContentLoaded', function () { ${ fnName }( document ); } );
}
(function _bind() {
	var ef = window.elementorFrontend;
	if ( ! ef || ! ef.hooks ) {
		var _$ = window.jQuery;
		if ( _$ ) {
			_$( window ).on( 'elementor/frontend/init', _bind );
		} else {
			var _t = setInterval( function () { if ( _bind() ) clearInterval( _t ); }, 200 );
		}
		return false;
	}
	[ 'section', 'column', 'container', 'widget' ].forEach( function ( type ) {
		ef.hooks.addAction( 'frontend/element_ready/' + type, function ( scope ) {
			${ fnName }( scope && scope[ 0 ] ? scope[ 0 ] : document );
		} );
	} );
	return true;
})();`.trim();
}

fs.mkdirSync( OUT_DIR, { recursive: true } );

const files = fs.readdirSync( MODS_DIR )
	.filter( ( f ) => f.endsWith( '.js' ) );

let ok = 0;
let fail = 0;
let skipped = 0;

for ( const file of files ) {
	const slug = path.basename( file, '.js' );

	if ( SKIP.has( slug ) ) {
		process.stdout.write( `  ⊘ ${ slug } (skipped — built by webpack)\n` );
		skipped++;
		continue;
	}

	const src = path.join( MODS_DIR, file );
	const out = path.join( OUT_DIR, file );

	try {
		let code = fs.readFileSync( src, 'utf8' );

		// Find the exported init function name.
		const match = code.match( /export\s+(?:async\s+)?function\s+(\w+)/ );
		if ( ! match ) {
			process.stderr.write( `  ✘ ${ slug }: no export function found\n` );
			fail++;
			continue;
		}
		const fnName = match[ 1 ];

		// Strip ES-module `export ` keywords so the code can live inside an IIFE.
		code = code.replace( /\bexport\s+((?:async\s+)?function\s+)/g, '$1' );

		const boot = makeBootCode( fnName );

		let output;
		if ( isDev ) {
			output = `/* raw-addons widget: ${ slug } */\n(function () {\n\n${ code }\n\n${ boot }\n\n})();\n`;
		} else {
			// Minimal compression: collapse consecutive blank lines.
			const minified = code.replace( /\n{3,}/g, '\n\n' ).trim();
			output = `(function(){\n${ minified }\n${ boot }\n})();\n`;
		}

		fs.writeFileSync( out, output );
		process.stdout.write( `  ✔ ${ slug } (${ fnName })\n` );
		ok++;
	} catch ( err ) {
		process.stderr.write( `  ✘ ${ slug }: ${ err.message }\n` );
		fail++;
	}
}

const mode = isDev ? ' [dev]' : '';
process.stdout.write(
	`\nWidget JS: ${ ok } compiled, ${ skipped } skipped${ fail ? `, ${ fail } failed` : '' }.${ mode }\n`
);
if ( fail ) {
	process.exit( 1 );
}
