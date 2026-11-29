<?php
/**
 * Manages per-widget JS: merges the enabled widgets' JS into a single file
 * stored in wp-uploads, and falls back to enqueuing the individual files when
 * merging is switched off or the uploads directory is not writable.
 *
 * Build step:  npm run build:widgets-js
 *   Compiles src/js/elementor-features/modules/*.js → assets/js/widgets/{slug}.js
 *   (particles is built by webpack: src/js/widget-entries/particles.js)
 *
 * Each module is wrapped in its own try/catch inside the merged bundle. A
 * module that throws while initialising used to take every widget after it in
 * the bundle down with it; now it only takes itself out and logs.
 *
 * Widget → slug and widget → setting maps live in WidgetRegistry. Pro and
 * third-party plugins extend the merge through:
 *   raw_addons_widget_js_map    – WidgetName => 'js-slug'
 *   raw_addons_widget_js_paths  – slug => absolute file path
 *   raw_addons_widget_js_urls   – slug => public URL (required alongside paths)
 *   raw_addons_widget_js_always – extra always-on slugs (extensions)
 *
 * @package RawAddons
 */

namespace RawAddons\Managers;

use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class JsManager extends AssetManager {

	use SingletonTraits;

	/** Option key that stores the signature of the merged file. */
	const HASH_OPTION = 'raw_addons_widgets_js_hash';

	/** Merged JS filename. */
	const MERGED_FILENAME = 'widgets.js';

	/**
	 * Elementor extensions that ship as widget-style modules but are not tied
	 * to a single widget, so they are always part of the bundle.
	 */
	const ALWAYS_ON = [ 'animation', 'sticky', 'wrapper-link' ];

	/** Cached filter results so the maps are resolved once per request. */
	private $path_overrides = null;
	private $url_overrides  = null;
	private $always_on      = null;

	protected function base_hash_option(): string {
		return self::HASH_OPTION;
	}

	protected function base_filename(): string {
		return self::MERGED_FILENAME;
	}

	protected function flush_local_caches(): void {
		$this->path_overrides = null;
		$this->url_overrides  = null;
		$this->always_on      = null;
	}

	// -------------------------------------------------------------------------
	// Paths
	// -------------------------------------------------------------------------

	/**
	 * Absolute path to a widget's compiled JS file.
	 */
	protected function file_path( string $slug ): string {
		if ( null === $this->path_overrides ) {
			$this->path_overrides = (array) apply_filters( 'raw_addons_widget_js_paths', [] ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
		}

		if ( isset( $this->path_overrides[ $slug ] ) ) {
			return $this->path_overrides[ $slug ];
		}

		return RAW_ADDONS_BASE_DIR . "assets/js/widgets/{$slug}.js";
	}

	protected function file_url( string $slug ): string {
		if ( null === $this->path_overrides ) {
			$this->path_overrides = (array) apply_filters( 'raw_addons_widget_js_paths', [] ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
		}

		if ( isset( $this->path_overrides[ $slug ] ) ) {
			if ( null === $this->url_overrides ) {
				$this->url_overrides = (array) apply_filters( 'raw_addons_widget_js_urls', [] ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
			}
			return $this->url_overrides[ $slug ] ?? '';
		}

		return RAW_ADDONS_BASE_URL . "assets/js/widgets/{$slug}.js";
	}

	/**
	 * Always-on extension slugs, filterable so the pro plugin can add its own
	 * (tilt, parallax background, cursor effects, custom JS).
	 *
	 * @return string[]
	 */
	private function always_on_slugs(): array {
		if ( null === $this->always_on ) {
			$this->always_on = array_values( array_unique(
				(array) apply_filters( 'raw_addons_widget_js_always', self::ALWAYS_ON ) // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
			) );
		}

		return $this->always_on;
	}

	// -------------------------------------------------------------------------
	// Enabled-widget logic
	// -------------------------------------------------------------------------

	/**
	 * JS slugs for every enabled widget whose compiled file exists on disk,
	 * preceded by the always-on extension slugs.
	 *
	 * A slug shared by several widgets (all chart widgets share
	 * `chart-widgets`) is included when *any* of them is enabled, and only
	 * once.
	 *
	 * @return string[]
	 */
	public function get_enabled_slugs(): array {
		$slugs = [];

		foreach ( $this->always_on_slugs() as $slug ) {
			if ( ! isset( $slugs[ $slug ] ) && file_exists( $this->file_path( $slug ) ) ) {
				$slugs[ $slug ] = true;
			}
		}

		foreach ( WidgetRegistry::js_map() as $widget => $slug ) {
			if ( isset( $slugs[ $slug ] ) ) {
				continue;
			}

			if ( ! WidgetRegistry::is_enabled( $widget ) ) {
				continue;
			}

			if ( ! file_exists( $this->file_path( $slug ) ) ) {
				continue;
			}

			$slugs[ $slug ] = true;
		}

		return array_keys( $slugs );
	}

	/**
	 * JS slugs for every widget whose compiled file exists on disk, enabled
	 * or not, preceded by the always-on extension slugs — the content of the
	 * full bundle.
	 *
	 * @return string[]
	 */
	public function get_all_slugs(): array {
		$slugs = [];

		foreach ( array_merge( $this->always_on_slugs(), array_values( WidgetRegistry::js_map() ) ) as $slug ) {
			if ( ! isset( $slugs[ $slug ] ) && file_exists( $this->file_path( $slug ) ) ) {
				$slugs[ $slug ] = true;
			}
		}

		return array_keys( $slugs );
	}

	// -------------------------------------------------------------------------
	// Merged-file management
	// -------------------------------------------------------------------------

	/**
	 * Concatenates the enabled widgets' JS and writes it atomically.
	 *
	 * @param string[] $slugs
	 */
	protected function build( array $slugs, string $signature ): bool {
		if ( ! $this->prepare_dir() ) {
			return false;
		}

		$js = "/* Raw Addons merged widget scripts */\n";

		foreach ( $slugs as $slug ) {
			$file = $this->file_path( $slug );

			if ( ! file_exists( $file ) ) {
				continue;
			}

			$module = file_get_contents( $file ); // phpcs:ignore

			// Isolate each module: one widget throwing must not stop the
			// widgets bundled after it from initialising. The trailing
			// semicolon guards against a module whose last statement is
			// unterminated.
			$js .= "/* {$slug} */\ntry{\n" . $module . "\n;}catch(e){"
				. "if(window.console&&console.error){console.error('[raw-addons] "
				. esc_js( $slug ) . " failed to initialise',e);}}\n";
		}

		if ( ! $this->write_atomic( $this->merged_path(), $js ) ) {
			return false;
		}

		update_option( $this->hash_option(), $signature, false );

		return true;
	}

	/**
	 * Kept for backwards compatibility with anything calling the old API.
	 */
	public function generate_merged_js(): bool {
		$slugs = $this->get_mode_slugs();
		return $this->build( $slugs, $this->signature( $slugs ) );
	}

	// -------------------------------------------------------------------------
	// Enqueue
	// -------------------------------------------------------------------------

	/**
	 * Enqueues widget JS on the Elementor frontend and inside the preview.
	 *
	 * Returns false only when no per-widget JS has been built at all, which
	 * tells ElementorController to fall back to the legacy
	 * assets/js/elementor-features.js bundle.
	 */
	public function enqueue(): bool {
		$slugs = $this->get_mode_slugs();

		// Nothing built yet → caller loads the legacy bundle.
		if ( ! $slugs ) {
			return false;
		}

		if ( self::MODE_SEPARATE === self::asset_mode() ) {
			$this->enqueue_individual( $slugs );
			return true;
		}

		$signature = $this->ensure_bundle( $slugs );

		if ( null === $signature ) {
			$this->enqueue_individual( $slugs );
			return true;
		}

		wp_enqueue_script(
			'raw-addons-widgets',
			$this->merged_url(),
			[],
			$signature,
			true
		);

		return true;
	}

	/**
	 * Enqueues each enabled widget's JS file separately.
	 *
	 * @param string[]|null $slugs Pre-resolved slugs, resolved here when null.
	 */
	private function enqueue_individual( ?array $slugs = null ): void {
		$slugs = null === $slugs ? $this->get_enabled_slugs() : $slugs;

		foreach ( $slugs as $slug ) {
			$url = $this->file_url( $slug );

			if ( ! $url ) {
				continue;
			}

			wp_enqueue_script(
				"raw-addons-widget-{$slug}",
				$url,
				[],
				(string) ( @filemtime( $this->file_path( $slug ) ) ?: RAW_ADDONS_VERSION ), // phpcs:ignore
				true
			);
		}
	}

	// -------------------------------------------------------------------------
	// Particles (webpack-built, loaded separately)
	// -------------------------------------------------------------------------

	/**
	 * Enqueues the particles widget JS. It is webpack-built and kept out of
	 * the merge because it uses dynamic import() for tsparticles
	 * chunk-splitting, so it must keep its own chunk URLs.
	 */
	public function enqueue_particles(): void {
		if ( self::MODE_FULL !== self::asset_mode() && ! WidgetRegistry::is_enabled( 'Particals' ) ) {
			return;
		}

		$path = RAW_ADDONS_BASE_DIR . 'assets/js/widgets/particles.js';

		if ( ! file_exists( $path ) ) {
			return;
		}

		wp_enqueue_script(
			'raw-addons-widget-particles',
			RAW_ADDONS_BASE_URL . 'assets/js/widgets/particles.js',
			[],
			(string) ( @filemtime( $path ) ?: RAW_ADDONS_VERSION ), // phpcs:ignore
			true
		);
	}
}