<?php
/**
 * Modern 4 — Minimal: no thumbnail, big title with rule line.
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
?>
<div class="article-inner-wrapper rawmod-minimal">
	<header class="content-header">
		<?php Fns::separate_meta( $post_meta ); ?>
		<?php Fns::print_title_with_tag( $title_tag ); ?>
	</header>
	<span class="rawmod-rule" aria-hidden="true"></span>
	<div class="content-wrapper rawmod-body">
		<?php Fns::post_meta( $post_meta, $post_type ); ?>
		<?php Fns::entry_content( $entry_content ); ?>
		<?php Fns::entry_footer( $entry_footer ); ?>
	</div>
</div>
