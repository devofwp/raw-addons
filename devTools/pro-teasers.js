/**
 * Turns the Pro teasers on or off (the RAW_ADDONS_PRO_TEASERS default in raw-addons.php).
 *
 *   npm run pro-teasers:on   Pro layouts, locked Pro widgets/extensions and the License page shown
 *   npm run pro-teasers:off  hidden (the WordPress.org submission build)
 *   npm run pro-teasers      prints the current state
 *
 * Rebuild afterwards (`npm run build && npm run zip`) for the change to reach the zip.
 * Lives in devTools/, which is not shipped in the plugin package.
 */
const fs = require( 'fs' );
const path = require( 'path' );

const file = path.resolve( __dirname, '..', 'raw-addons.php' );
const line = /define\( 'RAW_ADDONS_PRO_TEASERS', (true|false) \); \/\/ pro-teasers-switch/;

const src = fs.readFileSync( file, 'utf8' );
const match = src.match( line );

if ( ! match ) {
	console.error( 'pro-teasers: switch line not found in raw-addons.php' );
	process.exit( 1 );
}

const mode = process.argv[ 2 ];

if ( ! mode ) {
	console.log( `Pro teasers are ${ match[ 1 ] === 'true' ? 'ON' : 'OFF' }.` );
	process.exit( 0 );
}

if ( mode !== 'on' && mode !== 'off' ) {
	console.error( 'Usage: node devTools/pro-teasers.js [on|off]' );
	process.exit( 1 );
}

const value = mode === 'on' ? 'true' : 'false';
fs.writeFileSync(
	file,
	src.replace( line, `define( 'RAW_ADDONS_PRO_TEASERS', ${ value } ); // pro-teasers-switch` )
);
console.log( `Pro teasers turned ${ mode.toUpperCase() }. Rebuild: npm run build && npm run zip` );
