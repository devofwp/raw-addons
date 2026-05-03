<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Controllers;

use TLPFoodMenu\Framework\Postmeta\PostMeta;
use TLPFoodMenu\Framework\Taxmeta\TaxMeta;
use TLPFoodMenu\Traits\SingletonTraits;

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