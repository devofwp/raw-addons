/**
 * Custom Webpack config layered on top of @wordpress/scripts defaults.
 *
 * - Multi-entry: settings (React + Tailwind), el-editor (admin Elementor),
 *   frontend, gsap-scrolltrigger, style (SCSS-only)
 * - Output JS  → assets/js/[name].js   (+ .js.map in dev)
 * - Output CSS → assets/css/[name].css (+ .css.map in dev, + -rtl.css)
 * - style.js is an SCSS-only shim — RemoveEmptyScriptsPlugin / our custom
 *   plugin drops its empty .js output (and the matching .asset.php).
 */

const path = require( 'node:path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const MiniCssExtractPlugin = require( 'mini-css-extract-plugin' );
const RtlCssPlugin = require( 'rtlcss-webpack-plugin' );
const { CleanWebpackPlugin } = require( 'clean-webpack-plugin' );

const isDev = defaultConfig.mode !== 'production';

const droppedPlugins = new Set( [ 'MiniCssExtractPlugin', 'RtlCssPlugin', 'CleanWebpackPlugin' ] );

/**
 * Entries that exist only to import SCSS — Webpack still emits a runtime
 * bootstrap .js (and matching .asset.php / .js.map) for each. Strip them
 * so `assets/js/` only carries scripts that actually do something.
 */
const SCSS_ONLY_ENTRIES = [ 'style' ];

/**
 * Webpack's css-loader resolves every `url(...)` it sees and tries to
 * bundle the asset. The legacy SCSS in this project writes paths
 * relative to the *served* CSS location (e.g.
 * `../../assets/images/icon.png` resolves to project-root `assets/`
 * once the CSS lives under `assets/css/`). Vite left these alone;
 * css-loader does not. Disable url() resolution for our own SCSS so
 * the paths pass through verbatim. CSS from node_modules
 * (react-toastify, antd, ...) is unaffected — that goes through the
 * .css rule which keeps url-resolution on.
 *
 * wp-scripts wraps its rules in nested `oneOf` / `rules` arrays, so
 * walk the tree recursively. Detect SCSS rules by running their test
 * against a fake `.scss` filename — robust against whatever regex
 * shape wp-scripts uses internally.
 */
function ruleMatchesScss( rule ) {
	const t = rule && rule.test;
	if ( ! t ) return false;
	try {
		if ( t instanceof RegExp ) return t.test( 'x.scss' );
		if ( typeof t === 'function' ) return !! t( 'x.scss' );
		if ( Array.isArray( t ) ) {
			return t.some(
				( inner ) => inner instanceof RegExp && inner.test( 'x.scss' )
			);
		}
	} catch ( _ ) {
		return false;
	}
	return false;
}

/**
 * Silence Sass deprecation warnings emitted from the legacy SCSS in
 * `src/sass/`. The codebase uses syntax (Sass `@import`, global
 * built-ins, `if()`, the legacy JS API) that Dart Sass 3 will remove.
 * Migration is a separate task; quieten the build log in the meantime.
 */
const SILENCED_SASS_DEPRECATIONS = [
	'legacy-js-api',
	'import',
	'global-builtin',
	'if-function',
	'slash-div',
	'color-functions',
];

function patchScssRuleUseEntries( use ) {
	return use.map( ( useEntry ) => {
		const loader =
			typeof useEntry === 'string' ? useEntry : useEntry && useEntry.loader;
		if ( ! loader ) return useEntry;
		const base =
			typeof useEntry === 'string' ? { loader: useEntry } : useEntry;

		// css-loader: skip url() resolution so legacy `url(../../...)`
		// paths pass through verbatim to the served CSS.
		if (
			loader.includes( 'css-loader' ) &&
			! loader.includes( 'postcss-loader' ) &&
			! loader.includes( 'sass-loader' ) &&
			! loader.includes( 'mini-css-extract-plugin' )
		) {
			return {
				...base,
				options: { ...( base.options || {} ), url: false },
			};
		}

		// sass-loader: silence deprecations and skip warnings for deps.
		if ( loader.includes( 'sass-loader' ) ) {
			const existingOptions = base.options || {};
			const existingSassOptions = existingOptions.sassOptions || {};
			return {
				...base,
				options: {
					...existingOptions,
					warnRuleAsWarning: false,
					sassOptions: {
						...existingSassOptions,
						quietDeps: true,
						silenceDeprecations: [
							...( existingSassOptions.silenceDeprecations || [] ),
							...SILENCED_SASS_DEPRECATIONS,
						],
					},
				},
			};
		}

		return useEntry;
	} );
}

function patchScssRules( rules ) {
	if ( ! Array.isArray( rules ) ) return rules;
	return rules.map( ( rule ) => {
		if ( ! rule || typeof rule !== 'object' ) return rule;
		let next = rule;
		if ( Array.isArray( rule.oneOf ) ) {
			next = { ...next, oneOf: patchScssRules( rule.oneOf ) };
		}
		if ( Array.isArray( rule.rules ) ) {
			next = { ...next, rules: patchScssRules( rule.rules ) };
		}
		if ( ruleMatchesScss( rule ) && Array.isArray( rule.use ) ) {
			next = { ...next, use: patchScssRuleUseEntries( rule.use ) };
		}
		return next;
	} );
}

class DropScssOnlyEntryAssets {
	apply( compiler ) {
		compiler.hooks.thisCompilation.tap( 'DropScssOnlyEntryAssets', ( compilation ) => {
			compilation.hooks.processAssets.tap(
				{
					name: 'DropScssOnlyEntryAssets',
					stage: compiler.webpack.Compilation.PROCESS_ASSETS_STAGE_REPORT,
				},
				() => {
					for ( const name of SCSS_ONLY_ENTRIES ) {
						for ( const ext of [ '.js', '.js.map', '.asset.php' ] ) {
							const file = `js/${ name }${ ext }`;
							if ( compilation.getAsset( file ) ) {
								compilation.deleteAsset( file );
							}
						}
					}
				}
			);
		} );
	}
}

module.exports = {
	...defaultConfig,

	module: {
		...defaultConfig.module,
		rules: patchScssRules( defaultConfig.module.rules ),
	},

	/**
	 * wp-scripts ships a `style` splitChunks cacheGroup tuned for
	 * Gutenberg blocks: any imported file matching `style.(s)css` gets
	 * extracted into a separate chunk named `./style-{entry}.css`. We
	 * don't follow that convention here, so disable the cacheGroup —
	 * otherwise our `style` entry emits `css/./style-style.css`.
	 */
	optimization: {
		...defaultConfig.optimization,
		splitChunks: {
			...( defaultConfig.optimization &&
				defaultConfig.optimization.splitChunks ),
			cacheGroups: {
				...( defaultConfig.optimization &&
					defaultConfig.optimization.splitChunks &&
					defaultConfig.optimization.splitChunks.cacheGroups ),
				style: false,
			},
		},
	},

	entry: {
		settings:                  path.resolve( __dirname, 'src/js/settings/main.jsx' ),
		'el-editor':               path.resolve( __dirname, 'src/js/admin/el-editor.js' ),
		'builder-settings':        path.resolve( __dirname, 'src/js/admin/builder-settings.js' ),
		frontend:                  path.resolve( __dirname, 'src/js/frontend/scripts.js' ),
		'gsap-scrolltrigger':      path.resolve( __dirname, 'src/js/frontend/gsap-scrolltrigger.js' ),
		'elementor-features':      path.resolve( __dirname, 'src/js/elementor-features/index.js' ),
		// Per-widget entry — only for modules that use dynamic import() (needs webpack chunk-splitting).
		'widgets/particles':       path.resolve( __dirname, 'src/js/widget-entries/particles.js' ),
		style:                     path.resolve( __dirname, 'src/js/style.js' ),
	},

	output: {
		...defaultConfig.output,
		path: path.resolve( __dirname, 'assets' ),
		filename: 'js/[name].js',
		chunkFilename: 'js/chunks/[name].js',
		assetModuleFilename: ( { filename } ) => {
			if ( /\.(png|jpe?g|gif|svg|webp|avif)$/i.test( filename ) ) {
				return 'images/[name][ext]';
			}
			if ( /\.(woff2?|ttf|eot|otf)$/i.test( filename ) ) {
				return 'fonts/[name][ext]';
			}
			return '[name][ext]';
		},
	},

	resolve: {
		...defaultConfig.resolve,
		alias: {
			...( defaultConfig.resolve && defaultConfig.resolve.alias ),
			'@': path.resolve( __dirname, 'src' ),
		},
	},

	devtool: isDev ? 'source-map' : false,

	/**
	 * `output.path` is `assets/`, which sits inside the project root.
	 * Without this, every rebuild writes to `assets/` → webpack sees a
	 * change → rebuilds → infinite loop. Webpack 5's schema only
	 * accepts a single RegExp here (not an array of RegExps), so
	 * combine all ignored prefixes into one alternation.
	 */
	watchOptions: {
		aggregateTimeout: 300,
		ignored: new RegExp(
			'^(' +
				[ 'assets', 'build', 'dist', 'vendor', 'node_modules', '.git' ]
					.map( ( dir ) =>
						path
							.resolve( __dirname, dir )
							.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' )
					)
					.join( '|' ) +
				')(/|$)'
		),
	},

	plugins: [
		...defaultConfig.plugins.filter(
			( plugin ) => ! droppedPlugins.has( plugin.constructor.name )
		),
		new CleanWebpackPlugin( {
			// Exclude pre-built widget files and static assets from the initial
			// clean. Parent dirs (css, js) must also be excluded so del doesn't
			// delete them recursively and take css/widgets / js/widgets with them.
			cleanOnceBeforeBuildPatterns: [
				'**/*',
				'!fonts', '!fonts/**',
				'!images', '!images/**',
				'!blocks', '!blocks/**',
				'!css', '!css/widgets', '!css/widgets/**',
				'!js',  '!js/widgets',  '!js/widgets/**',
			],
		} ),
		new MiniCssExtractPlugin( {
			filename: 'css/[name].css',
			chunkFilename: 'css/chunks/[name].css',
		} ),
		new RtlCssPlugin( {
			filename: 'css/[name]-rtl.css',
		} ),
		new DropScssOnlyEntryAssets(),
	],
};
