<?php
/**
 * @author  DevOfWP
 * @since   1.0
 * @version 1.0
 *
 * @var $title_tag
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
		Thumbnail::get_thumbnail( $thumbnail_size );
	}
	?>

	<div class="entry-wrapper">
		<header class="entry-header">
			<?php
			if ( $separate_cat_visibility ) {
				Fns::separate_meta();
				$force_exclude = true;
			}
			?>

			<?php Fns::heading( $title_tag, 'start', 'entry-title default-max-width' ); ?>
			<a href="<?php echo esc_url( get_permalink() ) ?>"><?php the_title() ?></a>
			<?php Fns::heading( $title_tag, 'end' ); ?>

			<?php
			if ( $meta_visibility ) {
				$args = [
					'force_exclude' => $force_exclude,
					'with_avatar'   => $meta_author,
				];
				if ( ! empty( $meta_list ) ) {
					$args['include'] = $meta_list;
				}
				PostMeta::get_meta( 'dowp-project', $args );
			}
			?>
		</header>
		<?php if ( $excerpt_visibility ) : ?>
			<div class="entry-content">
				<?php Fns::entry_content( $content_limit ) ?>
			</div>
		<?php endif; ?>

		<?php
		if ( $readmore_visibility ) {
			?>
			<footer class="entry-footer raw_addons-button">
				<a class="btn read-more" href="<?php the_permalink(); ?>">
					<?php
					if ( $readmore_text ) {
						echo esc_html( $readmore_text );
					} else {
						raw_addons_readmore_text();
					}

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