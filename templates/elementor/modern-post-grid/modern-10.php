<?php
/**
 * Modern 10 — Tall hero with floating category badge.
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
<div class="article-inner-wrapper rawmod-hero">
	<div class="rawmod-media rawmod-media--tall">
		<?php Thumbnail::get_thumbnail( $thumbnail, $post_meta ); ?>
		<div class="rawmod-hero__badge">
			<?php
			// This layout *is* the in-thumbnail badge: honour the visibility
			// switch, not the position (whose default, above-title, is never
			// printed here — so the badge never showed).
			if ( 'on' === ( $post_meta['separate_meta_visibility'] ?? '' ) ) {
				Fns::separate_meta_html( $post_meta );
			}
			?>
		</div>
	</div>
	<div class="content-wrapper rawmod-body">
		<header class="content-header">
			<?php Fns::print_title_with_tag( $title_tag ); ?>
		</header>
		<?php Fns::post_meta( $post_meta, $post_type ); ?>
		<?php Fns::entry_content( $entry_content ); ?>
		<?php Fns::entry_footer( $entry_footer ); ?>
	</div>
</div>
