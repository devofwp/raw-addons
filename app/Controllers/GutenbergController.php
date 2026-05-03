<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Controllers;

use TLPFoodMenu\Traits\SingletonTraits;
use TLPFoodMenu\Blocks\PostGrid;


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

		add_action( 'init', [ $this, 'foodmenu_enqueue_block_assets' ] );
	}

	public function foodmenu_enqueue_block_assets() {

		wp_enqueue_script(
			'foodmenu-post-block',
			TLP_FOOD_MENU_BASE_URL . 'assets/blocks/main.js',
			[ 'wp-blocks', 'wp-components', 'wp-element', 'wp-i18n', 'wp-block-editor', 'wp-api-fetch', ],
			time(),
			true
		);
	}

}