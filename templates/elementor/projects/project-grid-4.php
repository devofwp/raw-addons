<?php
/**
 * Template part for displaying content
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package raw_addons
 */

defined( 'ABSPATH' ) || exit;

use RawAddons\Modules\PostMeta;
use RawAddons\Modules\Thumbnail;

?>

	<div class="article-inner-wrapper">
		<?php Thumbnail::get_thumbnail(); ?>

		<div class="content-wrapper">

			<header class="content-header">
				<?php
				Fns::separate_meta('raw-addons-project');
				?>

				<?php Fns::print_title_with_tag( $title_tag ); ?>
			</header>

			<?php if ( raw_addons_option( 'raw_addons_meta_visibility' ) ) {
				PostMeta::get_meta( 'raw-addons-project', [ 'force_exclude' => true ] );
			} ?>

			<?php

			if ( raw_addons_option( 'raw_addons_blog_content_visibility' ) ) : ?>
				<div class="post-content">
					<?php Fns::entry_content() ?>
				</div>
			<?php endif; ?>

			<?php
			if ( raw_addons_option( 'raw_addons_blog_footer_visibility' ) ) {
				raw_addons_entry_footer();
			}
			?>
		</div>
	</div>
