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
 *   --dev          Expanded output (default: compressed)
 *   --root <dir>   Plugin to compile. Defaults to this script's own plugin;
 *                  the pro plugin passes `--root .` so it compiles its own
 *                  modules instead of the free plugin's.
 *
 * Run:
 *   node scripts/build-widget-js.js               (production)
 *   node scripts/build-widget-js.js --dev         (development)
 *   node scripts/build-widget-js.js --root ../x   (another plugin's sources)
 */

const fs   = require( 'fs' );
const path = require( 'path' );

const isDev = process.argv.includes( '--dev' );

function argValue( name ) {
	const i = process.argv.indexOf( name );
	return i !== -1 && process.argv[ i + 1 ] ? process.argv[ i + 1 ] : null;
}

const rootArg = argValue( '--root' );

const ROOT      = rootArg
	? path.resolve( process.cwd(), rootArg )
	: path.resolve( __dirname, '..' );
const MODS_DIR  = path.join( ROOT, 'src/js/elementor-features/modules' );
const OUT_DIR   = path.join( ROOT, 'assets/js/widgets' );

if ( ! fs.existsSync( MODS_DIR ) ) {
	process.stderr.write( `Widget JS: no modules directory at ${ MODS_DIR }\n` );
	process.exit( 1 );
}

// Modules that need webpack (dynamic import) – built by webpack.config.js instead.
const SKIP = new Set( [ 'particles' ] );

/**
 * A dynamic `import( 'some-package' )` with a bare specifier can only be
 * resolved by a bundler. Concatenating such a module into a plain script
 * leaves the browser fetching a URL literally named `some-package`, so the
 * widget dies at runtime with no build-time warning. Detect it and skip the
 * module — it needs its own webpack entry, the way `particles` has one.
 */
const BARE_DYNAMIC_IMPORT = /\bimport\s*\(\s*['"][^./'"][^'"]*['"]\s*\)/;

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

	const src = path.join( MODS_DIR, file );
	const out = path.join( OUT_DIR, file );

	// A module can start needing webpack after it has already been built here
	// once; drop that stale output so the merge stops shipping it. Webpack's
	// own build for the same slug is left alone — it emits a matching
	// `{slug}.asset.php` next to the script, which marks the file as its own.
	const dropStaleOutput = () => {
		const webpackOwned = fs.existsSync(
			path.join( OUT_DIR, `${ slug }.asset.php` )
		);

		if ( ! webpackOwned && fs.existsSync( out ) ) {
			fs.rmSync( out );
		}
	};

	if ( SKIP.has( slug ) ) {
		dropStaleOutput();
		process.stdout.write( `  ⊘ ${ slug } (skipped — built by webpack)\n` );
		skipped++;
		continue;
	}

	try {
		let code = fs.readFileSync( src, 'utf8' );

		if ( BARE_DYNAMIC_IMPORT.test( code ) ) {
			dropStaleOutput();
			process.stdout.write(
				`  ⊘ ${ slug } (skipped — bare dynamic import needs a webpack entry)\n`
			);
			skipped++;
			continue;
		}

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
