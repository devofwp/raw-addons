<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Controllers;

use RawAddons\Traits\SingletonTraits;
use RawAddons\Blocks\PostGrid;


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ElementorController Class
 */
class GutenbergController {
	use SingletonTraits;

	public function __construct() {
		PostGrid::instance();

		// Block editor only: this script registers the block's editor UI.
		add_action( 'enqueue_block_editor_assets', [ $this, 'raw_addons_enqueue_block_assets' ] );
	}

	public function raw_addons_enqueue_block_assets() {
		$asset_file = RAW_ADDONS_BASE_DIR . 'assets/blocks/index.asset.php';
		if ( ! file_exists( $asset_file ) ) {
			return;
		}
		$asset = include $asset_file;

		wp_enqueue_script(
			'raw-addons-post-block',
			RAW_ADDONS_BASE_URL . 'assets/blocks/index.js',
			$asset['dependencies'] ?? [],
			$asset['version'] ?? RAW_ADDONS_VERSION,
			true
		);
		wp_set_script_translations( 'raw-addons-post-block', 'raw-addons', RAW_ADDONS_BASE_DIR . 'languages' );
	}

}