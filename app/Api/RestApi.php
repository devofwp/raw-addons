<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Api;

defined( 'ABSPATH' ) || exit;

use RawAddons\Traits\SingletonTraits;

class RestApi {
	use SingletonTraits;

	/**
	 * Register rest route
	 */
	public function __construct() {
		ImageSizeRestApi::instance();
		PostsRestApi::instance();
	}
}
