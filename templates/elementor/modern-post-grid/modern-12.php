<?php
/**
 * Modern 12 — Editorial hero with overlapping title plate.
 *
 * @var array $thumbnail
 * @var array $post_meta
 * @var string $title_tag
 * @var string $post_type
 * @var array $entry_content
 * @var array $entry_footer
 */

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
use RawAddons\Modules\Thumbnail;
?>
<div class="article-inner-wrapper rawmod-editorial">
	<div class="rawmod-media rawmod-media--editorial">
		<?php Thumbnail::get_thumbnail( $thumbnail, $post_meta ); ?>
	</div>
	<div class="content-wrapper rawmod-body rawmod-body--plate">
		<header class="content-header">
			<?php Fns::separate_meta( $post_meta ); ?>
			<?php Fns::print_title_with_tag( $title_tag ); ?>
		</header>
		<?php Fns::post_meta( $post_meta, $post_type ); ?>
		<?php Fns::entry_content( $entry_content ); ?>
		<?php Fns::entry_footer( $entry_footer ); ?>
	</div>
</div>
