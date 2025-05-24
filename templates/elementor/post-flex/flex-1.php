<?php
/**
 * @author  DevOfWP
 * @since   1.0
 * @version 1.0
 *
 * @var $title_tag
 * @var $meta_list
 * @var $thumbnail_visibility
 * @var $thumbnail_size
 * @var $content_limit
 * @var $separate_meta_visibility
 * @var $meta_visibility
 * @var $meta_author
 * @var $excerpt_visibility
 * @var $readmore_visibility
 * @var $readmore_text
 * @var $show_btn_icon
 * @var $separate_meta
 * @var $thumbnail_meta
 * @var $separate_meta_position
 */


use RawAddons\Modules\PostMeta;
use RawAddons\Modules\Svg;
use RawAddons\Modules\Thumbnail;
use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;

?>
<div class="article-inner-wrapper">

	<?php
	if ( $thumbnail_visibility ) {
		Thumbnail::get_thumbnail( $thumbnail_size, false, $thumbnail_meta );
	}
	?>

    <div class="entry-wrapper">
        <header class="entry-header">
			<?php
			if ( $separate_meta_visibility && 'above-title' === $separate_meta_position ) {
				Fns::separate_meta( 'post', $separate_meta );
			}
			?>

	        <?php Fns::print_title_with_tag( $title_tag ); ?>
        </header>
		<?php

		if ( $meta_visibility ) {
			$args = [
				'author_avatar' => $meta_author,
			];
			if ( ! empty( $meta_list ) ) {
				$args['include'] = $meta_list;
			}
			PostMeta::get_meta( 'post', $args );
		}

		if ( $excerpt_visibility ) : ?>
            <div class="entry-content">
				<?php Fns::entry_content( $content_limit ) ?>
            </div>
		<?php endif; ?>

	    <?php
	    if ( $readmore_visibility && $readmore_text ) {
		    ?>
		    <footer class="entry-footer">
			    <?php Fns::read_more( $readmore_text, $show_btn_icon, $btn_icon ); ?>
		    </footer>
		    <?php
	    }
	    ?>
    </div>
</div>