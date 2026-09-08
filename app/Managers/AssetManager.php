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

	// -------------------------------------------------------------------------
	// Contract
	// -------------------------------------------------------------------------

	/** Option key storing the signature of the current merged file. */
	abstract protected function hash_option(): string;

	/** Merged filename, e.g. `widgets.css`. */
	abstract protected function merged_filename(): string;

	/** Absolute path to a single widget's source asset. */
	abstract protected function file_path( string $slug ): string;

	/** Public URL for a single widget's source asset ('' when unknown). */
	abstract protected function file_url( string $slug ): string;

	/** Slugs for every currently enabled widget that has a built asset. */
	abstract public function get_enabled_slugs(): array;

	// -------------------------------------------------------------------------
	// Merge toggle
	// -------------------------------------------------------------------------

	/**
	 * Whether enabled widgets' assets should be served as one merged file.
	 *
	 * Off under SCRIPT_DEBUG so developers keep per-file source maps, and
	 * controllable from the settings screen (`rawadd_merge_assets`) — an
	 * unsaved setting means "on", which keeps existing installs merging.
	 */
	public static function merge_enabled(): bool {
		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			return false;
		}

		$settings = WidgetRegistry::settings();
		$enabled  = ! isset( $settings['rawadd_merge_assets'] ) || ! empty( $settings['rawadd_merge_assets'] );

		return (bool) apply_filters( 'raw_addons_merge_assets', $enabled );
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

		foreach ( $this->merged_files() as $file ) {
			if ( file_exists( $file ) ) {
				@unlink( $file ); // phpcs:ignore
			}
		}

		delete_option( $this->hash_option() );
		$this->release_lock();

		$slugs = $this->get_enabled_slugs();
		$this->build( $slugs, $this->signature( $slugs ) );
	}

	/**
	 * Every file the merge owns; overridden by CssManager to add the RTL file.
	 *
	 * @return string[]
	 */
	protected function merged_files(): array {
		return [ $this->merged_path() ];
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