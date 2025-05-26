<?php
/**
 * PostTraits
 */

namespace RawAddons\Traits;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

use RawAddons\Elementor\FieldsTraits\PostQueryTraits;
use RawAddons\Elementor\FieldsTraits\PostLayoutTraits;
use RawAddons\Elementor\FieldsTraits\PostGlobalSettings;
use RawAddons\Elementor\FieldsTraits\PostThumbnailTraits;
use RawAddons\Elementor\FieldsTraits\PostTitleTrait;
use RawAddons\Elementor\FieldsTraits\PostExcerptTrait;
use RawAddons\Elementor\FieldsTraits\PostMetaTrait;
use RawAddons\Elementor\FieldsTraits\PostReadMoreTrait;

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
