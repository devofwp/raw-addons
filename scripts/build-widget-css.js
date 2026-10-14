#!/usr/bin/env node
/**
 * Compiles each widget SCSS partial in src/sass/blocks/ into its own
 * CSS file at assets/css/widgets/{slug}.css, plus a RTL variant.
 *
 * Flags
 *   --dev          Expanded output + source maps (used by npm run dev / watch)
 *   --root <dir>   Plugin to compile. Defaults to this script's own plugin;
 *                  the pro plugin passes `--root .` so it compiles its own
 *                  src/sass/blocks instead of the free plugin's.
 *
 * Run:
 *   node scripts/build-widget-css.js               (production, compressed)
 *   node scripts/build-widget-css.js --dev         (development, source maps)
 *   node scripts/build-widget-css.js --root ../x   (another plugin's sources)
 */

const sass   = require( 'sass' );
const rtlcss = require( 'rtlcss' );
const fs     = require( 'fs' );
const path   = require( 'path' );

const isDev = process.argv.includes( '--dev' );

function argValue( name ) {
	const i = process.argv.indexOf( name );
	return i !== -1 && process.argv[ i + 1 ] ? process.argv[ i + 1 ] : null;
}

const rootArg = argValue( '--root' );

const ROOT      = rootArg
	? path.resolve( process.cwd(), rootArg )
	: path.resolve( __dirname, '..' );
const BLOCKS    = path.join( ROOT, 'src/sass/blocks' );
const OUT_DIR   = path.join( ROOT, 'assets/css/widgets' );
const LOAD_PATH = path.join( ROOT, 'src/sass' );
// When compiling another plugin (the pro one), fall back to this plugin's
// partials so a widget moved free → pro can keep @use-ing the shared
// components instead of carrying a copy of them.
const OWN_SASS   = path.resolve( __dirname, '../src/sass' );
const LOAD_PATHS = LOAD_PATH === OWN_SASS ? [ LOAD_PATH ] : [ LOAD_PATH, OWN_SASS ];

if ( ! fs.existsSync( BLOCKS ) ) {
	process.stderr.write( `Widget CSS: no blocks directory at ${ BLOCKS }\n` );
	process.exit( 1 );
}

const SILENCE = [ 'import', 'global-builtin', 'slash-div', 'color-functions', 'if-function' ];

fs.mkdirSync( OUT_DIR, { recursive: true } );

// Remove stale source maps when doing a production build.
if ( ! isDev ) {
	for ( const f of fs.readdirSync( OUT_DIR ).filter( ( f ) => f.endsWith( '.css.map' ) ) ) {
		fs.rmSync( path.join( OUT_DIR, f ) );
	}
}

const files = fs.readdirSync( BLOCKS )
	.filter( ( f ) => f.startsWith( '_' ) && f.endsWith( '.scss' ) );

let ok = 0;
let fail = 0;

for ( const file of files ) {
	const slug  = path.basename( file, '.scss' ).replace( /^_/, '' );
	const input = path.join( BLOCKS, file );
	const out   = path.join( OUT_DIR, `${ slug }.css` );

	try {
		const result = sass.compile( input, {
			loadPaths:              LOAD_PATHS,
			style:                  isDev ? 'expanded' : 'compressed',
			sourceMap:              isDev,
			sourceMapIncludeSources: isDev,
			silenceDeprecations:    SILENCE,
		} );

		let css = result.css;

		if ( isDev && result.sourceMap ) {
			const mapFile = `${ slug }.css.map`;
			fs.writeFileSync(
				path.join( OUT_DIR, mapFile ),
				JSON.stringify( result.sourceMap )
			);
			css += `\n/*# sourceMappingURL=${ mapFile } */`;
		}

		fs.writeFileSync( out, css );
		fs.writeFileSync( out.replace( '.css', '-rtl.css' ), rtlcss.process( result.css ) );
		process.stdout.write( `  ✔ ${ slug }\n` );
		ok++;
	} catch ( err ) {
		process.stderr.write( `  ✘ ${ slug }: ${ err.message }\n` );
		fail++;
	}
}

const mode = isDev ? ' [dev + source maps]' : '';
process.stdout.write( `\nWidget CSS: ${ ok } compiled${ fail ? `, ${ fail } failed` : '' }.${ mode }\n` );
if ( fail ) {
	process.exit( 1 );
}
