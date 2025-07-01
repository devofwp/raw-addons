<?php
/**
 * @author  RadiusTheme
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

		add_action( 'init', [ $this, 'rawadd_enqueue_block_assets' ] );
	}

	public function rawadd_enqueue_block_assets() {

		wp_enqueue_script(
			'rawadd-post-block',
			RAW_ADDONS_BASE_URL . 'assets/blocks/main.js',
			[ 'wp-blocks', 'wp-components', 'wp-element', 'wp-i18n', 'wp-block-editor', 'wp-api-fetch', ],
			time(),
			true
		);
	}

}