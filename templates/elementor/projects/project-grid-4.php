<?php
/**
 * Template part for displaying content
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package raw_addons
 */

use RawAddons\Modules\PostMeta;
use RawAddons\Modules\Thumbnail;

?>

	<div class="article-inner-wrapper">
		<?php Thumbnail::get_thumbnail(); ?>

		<div class="entry-wrapper">

			<header class="entry-header">
				<?php
				Fns::separate_meta('dowp-project');
				the_title( sprintf( '<h2 class="entry-title default-max-width"><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' );
				?>
			</header>

			<?php if ( raw_addons_option( 'dowp_meta_visibility' ) ) {
				PostMeta::get_meta( 'dowp-project', [ 'force_exclude' => true ] );
			} ?>

			<?php

			if ( raw_addons_option( 'dowp_blog_content_visibility' ) ) : ?>
				<div class="entry-content">
					<?php Fns::entry_content() ?>
				</div>
			<?php endif; ?>

			<?php
			if ( raw_addons_option( 'dowp_blog_footer_visibility' ) ) {
				raw_addons_entry_footer();
			}
			?>
		</div>
	</div>
