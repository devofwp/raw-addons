<?php
/**
 * Shared machinery for the per-widget CSS / JS merge.
 *
 * Both CssManager and JsManager do the same thing with different file
 * extensions: resolve the enabled widgets' asset files, concatenate them
 * into one file under wp-uploads, and serve that file instead of ~90
 * separate requests.
 *
 * The pieces that made the old implementation unreliable and are handled
 * here:
 *
 *  - Staleness. The merged file used to be served whenever it existed, so
 *    anything that changed the enabled-widget set without going through the
 *    settings screen (activating the pro plugin, a plugin update adding
 *    widgets, rebuilding the assets) kept serving the old bundle. The merged
 *    file now carries a signature built from the slug list *and* the source
 *    files' mtimes, and is rebuilt as soon as that signature moves.
 *
 *  - Cache busting. The `?ver=` query arg is that same signature, so a
 *    rebuild of the widget assets always reaches the browser.
 *
 *  - Torn reads. file_put_contents() is not atomic: a visitor could be served
 *    a half-written bundle while another request was rebuilding it. Writes go
 *    to a temp file and are renamed into place.
 *
 *  - Regeneration storms. A short transient lock keeps concurrent requests
 *    from all rebuilding at once; whoever loses the race falls back to the
 *    individual files for that request, so nothing is ever served unstyled.
 *
 * @package RawAddons
 */

namespace RawAddons\Managers;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class AssetManager {

	/** Sub-directory name inside wp-uploads, shared by both managers. */
	const UPLOAD_SUBDIR = 'raw-addons';

	/** How long (seconds) a regeneration lock is held before it is ignored. */
	const LOCK_TTL = 30;

	/** One merged file holding the enabled widgets' assets (default). */
	const MODE_MERGED = 'merged';

	/** One file per enabled widget. */
	const MODE_SEPARATE = 'separate';

	/**
	 * One file holding every widget's assets, enabled or not. A fallback for
	 * sites where the enabled-widget bundle misbehaves: it does not depend on
	 * the widget toggles, so nothing a page renders can be missing from it.
	 */
	const MODE_FULL = 'full';

	/** Settings key holding the asset mode. */
	const MODE_SETTING = 'rawadd_asset_mode';

	// -------------------------------------------------------------------------
	// Contract
	// -------------------------------------------------------------------------

	/** Option key storing the signature of the merged file (merged mode). */
	abstract protected function base_hash_option(): string;

	/** Merged filename for merged mode, e.g. `widgets.css`. */
	abstract protected function base_filename(): string;

	/** Absolute path to a single widget's source asset. */
	abstract protected function file_path( string $slug ): string;

	/** Public URL for a single widget's source asset ('' when unknown). */
	abstract protected function file_url( string $slug ): string;

	/** Slugs for every currently enabled widget that has a built asset. */
	abstract public function get_enabled_slugs(): array;

	/** Slugs for every widget that has a built asset, enabled or not. */
	abstract public function get_all_slugs(): array;

	// -------------------------------------------------------------------------
	// Asset mode
	// -------------------------------------------------------------------------

	/**
	 * How widget assets are delivered: merged, separate or full.
	 *
	 * Read from the settings screen (`rawadd_asset_mode`). Installs saved
	 * before that setting existed keep what their old `rawadd_merge_assets`
	 * toggle said, and an unsaved setting means merged.
	 *
	 * SCRIPT_DEBUG turns merged into separate so developers keep per-file
	 * source maps. Full is left alone: it is chosen deliberately to work
	 * around a broken merge, so it has to keep working while debugging one.
	 */
	public static function asset_mode(): string {
		$settings = WidgetRegistry::settings();
		$mode     = $settings[ self::MODE_SETTING ] ?? '';

		if ( ! in_array( $mode, [ self::MODE_MERGED, self::MODE_SEPARATE, self::MODE_FULL ], true ) ) {
			$legacy_off = isset( $settings['rawadd_merge_assets'] ) && empty( $settings['rawadd_merge_assets'] );
			$mode       = $legacy_off ? self::MODE_SEPARATE : self::MODE_MERGED;
		}

		if ( self::MODE_MERGED === $mode ) {
			$debug = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG;

			if ( $debug || ! apply_filters( 'raw_addons_merge_assets', true ) ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
				$mode = self::MODE_SEPARATE;
			}
		}

		$mode = (string) apply_filters( 'raw_addons_asset_mode', $mode ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.

		return in_array( $mode, [ self::MODE_MERGED, self::MODE_SEPARATE, self::MODE_FULL ], true )
			? $mode
			: self::MODE_MERGED;
	}

	/**
	 * Whether assets are served from a single bundle (merged or full mode).
	 * Kept for anything calling the old API.
	 */
	public static function merge_enabled(): bool {
		return self::MODE_SEPARATE !== self::asset_mode();
	}

	/**
	 * Slugs the current mode serves: every built widget in full mode, the
	 * enabled ones otherwise.
	 *
	 * @return string[]
	 */
	public function get_mode_slugs(): array {
		return self::MODE_FULL === self::asset_mode()
			? $this->get_all_slugs()
			: $this->get_enabled_slugs();
	}

	/**
	 * The full bundle gets its own file and signature, so switching modes
	 * never serves the other mode's bundle while it is being rebuilt.
	 */
	protected function hash_option(): string {
		return $this->base_hash_option() . ( self::MODE_FULL === self::asset_mode() ? '_full' : '' );
	}

	protected function merged_filename(): string {
		$name = $this->base_filename();

		return self::MODE_FULL === self::asset_mode()
			? preg_replace( '/(\.[a-z]+)$/', '-full$1', $name )
			: $name;
	}

	// -------------------------------------------------------------------------
	// Bundle resolution
	// -------------------------------------------------------------------------

	/**
	 * Makes sure the bundle for the given slugs is current, rebuilding it when
	 * the slug set or the built assets have changed.
	 *
	 * Returns its signature (the `?ver=` value), or null when the caller has
	 * to fall back to the individual files for this request: another request
	 * holds the rebuild lock, or the uploads directory is not writable.
	 *
	 * @param string[] $slugs
	 */
	protected function ensure_bundle( array $slugs ): ?string {
		$signature = $this->signature( $slugs );

		if ( $this->is_fresh( $signature ) ) {
			return $signature;
		}

		if ( ! $this->acquire_lock() ) {
			return null;
		}

		$built = $this->build( $slugs, $signature );
		$this->release_lock();

		return $built ? $signature : null;
	}

	// -------------------------------------------------------------------------
	// Paths
	// -------------------------------------------------------------------------

	protected function upload_dir(): array {
		$upload = wp_upload_dir( null, false );

		return [
			'path' => trailingslashit( $upload['basedir'] ) . self::UPLOAD_SUBDIR,
			'url'  => trailingslashit( $upload['baseurl'] ) . self::UPLOAD_SUBDIR,
		];
	}

	protected function merged_path(): string {
		return trailingslashit( $this->upload_dir()['path'] ) . $this->merged_filename();
	}

	protected function merged_url(): string {
		return trailingslashit( $this->upload_dir()['url'] ) . $this->merged_filename();
	}

	// -------------------------------------------------------------------------
	// Signature / freshness
	// -------------------------------------------------------------------------

	/**
	 * Fingerprint of everything that should invalidate the merged file:
	 * the plugin version, the ordered slug list, and each source file's
	 * size + mtime. Rebuilding the widget assets moves the signature even
	 * when the same widgets stay enabled.
	 *
	 * @param string[] $slugs
	 */
	protected function signature( array $slugs ): string {
		$parts = [ RAW_ADDONS_VERSION ];

		foreach ( $slugs as $slug ) {
			$file    = $this->file_path( $slug );
			$parts[] = $slug . ':' . (int) @filemtime( $file ) . ':' . (int) @filesize( $file ); // phpcs:ignore
		}

		return md5( implode( '|', $parts ) );
	}

	/**
	 * True when the merged file on disk matches the given signature.
	 */
	protected function is_fresh( string $signature ): bool {
		return file_exists( $this->merged_path() )
			&& get_option( $this->hash_option() ) === $signature;
	}

	// -------------------------------------------------------------------------
	// Writing
	// -------------------------------------------------------------------------

	/**
	 * Creates the uploads sub-directory and reports whether it can be written.
	 */
	protected function prepare_dir(): bool {
		$dir = $this->upload_dir()['path'];

		if ( ! wp_mkdir_p( $dir ) ) {
			return false;
		}

		return wp_is_writable( $dir );
	}

	/**
	 * Writes via a temp file + rename so readers never see a partial bundle.
	 */
	protected function write_atomic( string $path, string $contents ): bool {
		$tmp = $path . '.' . wp_generate_password( 8, false ) . '.tmp';

		if ( false === @file_put_contents( $tmp, $contents ) ) { // phpcs:ignore
			return false;
		}

		if ( ! @rename( $tmp, $path ) ) { // phpcs:ignore
			@unlink( $tmp ); // phpcs:ignore
			return false;
		}

		return true;
	}

	protected function lock_key(): string {
		return $this->hash_option() . '_lock';
	}

	/**
	 * Claims the regeneration lock. Returns false when another request is
	 * already rebuilding, in which case the caller should fall back to the
	 * individual files for this request rather than wait.
	 */
	protected function acquire_lock(): bool {
		if ( get_transient( $this->lock_key() ) ) {
			return false;
		}

		set_transient( $this->lock_key(), 1, self::LOCK_TTL );

		return true;
	}

	protected function release_lock(): void {
		delete_transient( $this->lock_key() );
	}

	/**
	 * Removes the merged file(s) and rebuilds them. Called when settings are
	 * saved and whenever a plugin that feeds the maps is activated.
	 */
	public function regenerate(): void {
		$this->flush();

		// Both bundles go, so neither can be served stale after a mode switch.
		$dir  = trailingslashit( $this->upload_dir()['path'] );
		$name = $this->base_filename();
		$full = preg_replace( '/(\.[a-z]+)$/', '-full$1', $name );

		foreach ( [ $name, $full ] as $file ) {
			foreach ( $this->bundle_variants( $dir . $file ) as $path ) {
				if ( file_exists( $path ) ) {
					@unlink( $path ); // phpcs:ignore
				}
			}
		}

		foreach ( [ $this->base_hash_option(), $this->base_hash_option() . '_full' ] as $option ) {
			delete_option( $option );
			delete_transient( $option . '_lock' );
		}

		if ( self::MODE_SEPARATE === self::asset_mode() ) {
			return;
		}

		$slugs = $this->get_mode_slugs();
		$this->build( $slugs, $this->signature( $slugs ) );
	}

	/**
	 * Every file one bundle writes; overridden by CssManager to add the RTL
	 * file.
	 *
	 * @return string[]
	 */
	protected function bundle_variants( string $path ): array {
		return [ $path ];
	}

	/**
	 * Drops the per-request caches — the settings/maps held by WidgetRegistry
	 * and the resolved path/URL overrides held by the subclass. Needed when
	 * something changes the inputs mid-request, e.g. the settings screen
	 * saving new toggles before rebuilding.
	 */
	public function flush(): void {
		WidgetRegistry::flush();
		$this->flush_local_caches();
	}

	/**
	 * Subclass hook for resetting its own filter-result caches.
	 */
	protected function flush_local_caches(): void {}

	/**
	 * Concatenates the given slugs and stores the result plus its signature.
	 *
	 * @param string[] $slugs
	 */
	abstract protected function build( array $slugs, string $signature ): bool;
}