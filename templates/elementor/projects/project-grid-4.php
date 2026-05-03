<?php
/**
 * Template part for displaying content
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package food_menu
 */

use TLPFoodMenu\Modules\PostMeta;
use TLPFoodMenu\Modules\Thumbnail;

?>

	<div class="article-inner-wrapper">
		<?php Thumbnail::get_thumbnail(); ?>

		<div class="entry-wrapper">

			<header class="entry-header">
				<?php
				Fns::separate_meta('foodmenu-project');
				?>

				<?php Fns::print_title_with_tag( $title_tag ); ?>
			</header>

			<?php if ( food_menu_option( 'foodmenu_meta_visibility' ) ) {
				PostMeta::get_meta( 'foodmenu-project', [ 'force_exclude' => true ] );
			} ?>

			<?php

			if ( food_menu_option( 'foodmenu_blog_content_visibility' ) ) : ?>
				<div class="entry-content">
					<?php Fns::entry_content() ?>
				</div>
			<?php endif; ?>

			<?php
			if ( food_menu_option( 'foodmenu_blog_footer_visibility' ) ) {
				food_menu_entry_footer();
			}
			?>
		</div>
	</div>
