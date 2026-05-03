<?php
/**
 * PostTraits
 */

namespace TLPFoodMenu\Traits;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

use TLPFoodMenu\Elementor\FieldsTraits\{
	PostQueryTraits,
	PostLayoutTraits,
	PostGlobalSettings,
	PostThumbnailTraits,
	PostTitleTrait,
	PostExcerptTrait,
	PostMetaTrait,
	PostReadMoreTrait
};

trait PostTraits {
	use PostQueryTraits;
	use PostLayoutTraits;
	use PostGlobalSettings;
	use PostThumbnailTraits;
	use PostTitleTrait;
	use PostExcerptTrait;
	use PostMetaTrait;
	use PostReadMoreTrait;
}
