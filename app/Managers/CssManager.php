<?php
/**
 * Manages per-widget CSS: merges the enabled widgets' CSS into a single file
 * stored in wp-uploads, and falls back to enqueuing the individual files when
 * merging is switched off or the uploads directory is not writable.
 *
 * Build step:  npm run build:widgets
 *   Compiles src/sass/blocks/_*.scss → assets/css/widgets/{slug}.css (+rtl)
 *
 * Widget → slug and widget → setting maps live in WidgetRegistry. Pro and
 * third-party plugins extend the merge through:
 *   raw_addons_widget_css_map    – WidgetName => 'css-slug'
 *   raw_addons_widget_css_paths  – slug => absolute file path
 *   raw_addons_widget_css_urls   – slug => public URL (required alongside paths)
 *
 * @package RawAddons
 */

namespace RawAddons\Managers;

use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CssManager extends AssetManager {

	use SingletonTraits;

	/** Option key that stores the signature of the merged file. */
	const HASH_OPTION = 'raw_addons_widgets_css_hash';

	/** Merged CSS filename. */
	const MERGED_FILENAME = 'widgets.css';

	/** Cached filter results so the maps are resolved once per request. */
	private $path_overrides = null;
	private $url_overrides  = null;

	protected function base_hash_option(): string {
		return self::HASH_OPTION;
	}

	protected function base_filename(): string {
		return self::MERGED_FILENAME;
	}

	// -------------------------------------------------------------------------
	// Paths
	// -------------------------------------------------------------------------

	private function merged_rtl_path(): string {
		return $this->rtl_variant( $this->merged_path() );
	}

	private function merged_rtl_url(): string {
		return $this->rtl_variant( $this->merged_url() );
	}

	/**
	 * `foo.css` → `foo-rtl.css`. Only the extension at the very end is
	 * touched — str_replace( '.css', ... ) would also rewrite a directory
	 * called `.css` somewhere earlier in the path.
	 */
	private function rtl_variant( string $file ): string {
		return preg_replace( '/\.css$/', '-rtl.css', $file );
	}

	protected function bundle_variants( string $path ): array {
		return [ $path, $this->rtl_variant( $path ) ];
	}

	protected function flush_local_caches(): void {
		$this->path_overrides = null;
		$this->url_overrides  = null;
	}

	/**
	 * Absolute path to a widget's compiled CSS file.
	 */
	protected function file_path( string $slug ): string {
		if ( null === $this->path_overrides ) {
			$this->path_overrides = (array) apply_filters( 'raw_addons_widget_css_paths', [] ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
		}

		if ( isset( $this->path_overrides[ $slug ] ) ) {
			return $this->path_overrides[ $slug ];
		}

		return RAW_ADDONS_BASE_DIR . "assets/css/widgets/{$slug}.css";
	}

	protected function file_url( string $slug ): string {
		if ( null === $this->path_overrides ) {
			$this->path_overrides = (array) apply_filters( 'raw_addons_widget_css_paths', [] ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
		}

		if ( isset( $this->path_overrides[ $slug ] ) ) {
			if ( null === $this->url_overrides ) {
				$this->url_overrides = (array) apply_filters( 'raw_addons_widget_css_urls', [] ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
			}
			return $this->url_overrides[ $slug ] ?? '';
		}

		return RAW_ADDONS_BASE_URL . "assets/css/widgets/{$slug}.css";
	}

	// -------------------------------------------------------------------------
	// Enabled-widget logic
	// -------------------------------------------------------------------------

	/**
	 * CSS slugs for every enabled widget whose compiled file exists on disk.
	 * Duplicates are dropped so two widgets sharing a stylesheet only add it
	 * once.
	 *
	 * @return string[]
	 */
	public function get_enabled_slugs(): array {
		$slugs = [];

		foreach ( WidgetRegistry::css_map() as $widget => $slug ) {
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
	 * CSS slugs for every widget whose compiled file exists on disk, enabled
	 * or not — the content of the full bundle.
	 *
	 * @return string[]
	 */
	public function get_all_slugs(): array {
		$slugs = [];

		foreach ( WidgetRegistry::css_map() as $slug ) {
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
	 * Concatenates the enabled widgets' CSS (and the RTL variants) and writes
	 * both files atomically.
	 *
	 * @param string[] $slugs
	 */
	protected function build( array $slugs, string $signature ): bool {
		if ( ! $this->prepare_dir() ) {
			return false;
		}

		$css     = '';
		$rtl_css = '';

		foreach ( $slugs as $slug ) {
			$ltr_file = $this->file_path( $slug );
			$rtl_file = $this->rtl_variant( $ltr_file );

			if ( file_exists( $ltr_file ) ) {
				$css .= "/* {$slug} */\n" . file_get_contents( $ltr_file ) . "\n"; // phpcs:ignore
			}

			// Fall back to the LTR file so a widget without an RTL build is
			// still styled on RTL sites instead of silently disappearing.
			$rtl_source = file_exists( $rtl_file ) ? $rtl_file : $ltr_file;

			if ( file_exists( $rtl_source ) ) {
				$rtl_css .= "/* {$slug} */\n" . file_get_contents( $rtl_source ) . "\n"; // phpcs:ignore
			}
		}

		if ( ! $this->write_atomic( $this->merged_path(), $css ) ) {
			return false;
		}

		$this->write_atomic( $this->merged_rtl_path(), $rtl_css );

		update_option( $this->hash_option(), $signature, false );

		return true;
	}

	/**
	 * Kept for backwards compatibility with anything calling the old API.
	 */
	public function generate_merged_css(): bool {
		$slugs = $this->get_mode_slugs();
		return $this->build( $slugs, $this->signature( $slugs ) );
	}

	protected function is_fresh( string $signature ): bool {
		if ( ! parent::is_fresh( $signature ) ) {
			return false;
		}

		// On an RTL site the RTL bundle has to exist too.
		return ! is_rtl() || file_exists( $this->merged_rtl_path() );
	}

	// -------------------------------------------------------------------------
	// Enqueue
	// -------------------------------------------------------------------------

	/**
	 * Enqueues widget CSS on the frontend and inside the Elementor preview.
	 *
	 * Merged and full mode serve one bundle (the enabled widgets, or all of
	 * them), rebuilding it first if its slug set or the built assets have
	 * changed. Separate mode, and any request where the bundle cannot be
	 * built, enqueue the individual files so a page is never rendered without
	 * its widget CSS.
	 */
	public function enqueue(): void {
		$slugs = $this->get_mode_slugs();

		if ( ! $slugs ) {
			return;
		}

		if ( self::MODE_SEPARATE === self::asset_mode() ) {
			$this->enqueue_individual( $slugs );
			return;
		}

		// Losing the lock race, or an unwritable uploads dir, means the
		// individual files carry this request.
		$signature = $this->ensure_bundle( $slugs );

		if ( null === $signature ) {
			$this->enqueue_individual( $slugs );
			return;
		}

		$use_rtl = is_rtl() && file_exists( $this->merged_rtl_path() );
		$url     = $use_rtl ? $this->merged_rtl_url() : $this->merged_url();

		wp_enqueue_style( 'raw-addons-widgets', $url, [], $signature );
	}

	/**
	 * Enqueues each enabled widget's CSS file separately.
	 *
	 * @param string[]|null $slugs Pre-resolved slugs, resolved here when null.
	 */
	private function enqueue_individual( ?array $slugs = null ): void {
		$slugs = null === $slugs ? $this->get_enabled_slugs() : $slugs;

		foreach ( $slugs as $slug ) {
			$path = $this->file_path( $slug );
			$url  = $this->file_url( $slug );

			if ( ! $url ) {
				continue;
			}

			$rtl_path = $this->rtl_variant( $path );

			if ( is_rtl() && file_exists( $rtl_path ) ) {
				$path = $rtl_path;
				$url  = $this->rtl_variant( $url );
			}

			wp_enqueue_style(
				"raw-addons-widget-{$slug}",
				$url,
				[],
				(string) ( @filemtime( $path ) ?: RAW_ADDONS_VERSION ) // phpcs:ignore
			);
		}
	}
}