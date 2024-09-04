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
 * @var $separate_cat_visibility
 * @var $meta_visibility
 * @var $meta_author
 * @var $excerpt_visibility
 * @var $readmore_visibility
 * @var $readmore_text
 * @var $show_btn_icon
 * @var $separate_cat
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
	$image_condition = $hide_images == 0 || $hide_images >= $count;
	$has_thumb_cat = ( $separate_cat_visibility && 'in-thumb' === $separate_meta_position ) ? $separate_cat : '';
	if ( $thumbnail_visibility && $image_condition ) {
		Thumbnail::get_thumbnail( $thumbnail_size, false, $has_thumb_cat );
	}

	?>

	<div class="entry-wrapper">
		<header class="entry-header">
			<?php
			if ( $separate_cat_visibility && 'above-title' === $separate_meta_position ) {
				Fns::separate_meta( 'post', $separate_cat );
			}
			?>

			<?php Fns::heading( $title_tag, 'start', 'entry-title default-max-width' ); ?>
			<a href="<?php echo esc_url( get_permalink() ) ?>"><?php the_title() ?></a>
			<?php Fns::heading( $title_tag, 'end' ); ?>
		</header>
		<?php

		if ( $meta_visibility ) {
			$args = [
				'with_avatar' => $meta_author,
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
        if ( $readmore_visibility && $readmore_text) {
        			?>
        			<footer class="entry-footer raw_addons-button">
        				<a class="btn read-more" href="<?php the_permalink(); ?>">
        					<?php
        						echo esc_html( $readmore_text );

        					if ( $show_btn_icon ) {
        						if ( ! empty( $btn_icon['value'] ) ) {
        							Icons_Manager::render_icon( $btn_icon );
        						} else {
        							Svg::get_svg( 'arrow-right' );
        						}
        					}
        					?>
        				</a>
        			</footer>
        			<?php
        		}
		?>
	</div>
</div>