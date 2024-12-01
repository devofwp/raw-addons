<?php
/**
 * @author  DevOfWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Controllers;

use RawAddons\Framework\Postmeta\PostMeta;
use RawAddons\Framework\Taxmeta\TaxMeta;
use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

class FrameworkController {
	use SingletonTraits;

	public function __construct() {
		PostMeta::instance();
		TaxMeta::instance();
	}

}