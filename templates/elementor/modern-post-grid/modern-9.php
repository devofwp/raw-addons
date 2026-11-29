<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Modern 9 — Editorial: oversized index number behind the title.
 *
 * @var array $thumbnail
 * @var array $post_meta
 * @var string $title_tag
 * @var string $post_type
 * @var array $entry_content
 * @var array $entry_footer
 * @var int $count
 */

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
use RawAddons\Modules\Thumbnail;

$display_index = isset( $count ) ? (int) $count : 1;
?>
<div class="article-inner-wrapper rawmod-bignum">
	<span class="rawmod-bignum__index" aria-hidden="true">
		<?php echo esc_html( str_pad( (string) $display_index, 2, '0', STR_PAD_LEFT ) ); ?>
	</span>
	<div class="rawmod-media rawmod-media--inline">
		<?php Thumbnail::get_thumbnail( $thumbnail, $post_meta ); ?>
	</div>
	<div class="content-wrapper rawmod-body">
		<header class="content-header">
			<?php Fns::separate_meta( $post_meta ); ?>
			<?php Fns::print_title_with_tag( $title_tag ); ?>
		</header>
		<?php Fns::post_meta( $post_meta, $post_type ); ?>
		<?php Fns::entry_content( $entry_content ); ?>
		<?php Fns::entry_footer( $entry_footer ); ?>
	</div>
</div>
