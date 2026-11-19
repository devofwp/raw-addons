<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 *
 * @var $title_tag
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
 */

defined( 'ABSPATH' ) || exit;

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

	<div class="content-wrapper">
		<header class="content-header">
			<?php
			if ( ! empty( $separate_meta_visibility ) ) {
				Fns::separate_meta();
				$force_exclude = true;
			}
			?>

			<?php Fns::print_title_with_tag( $title_tag ); ?>

			<?php
			if ( $meta_visibility ) {
				$args = [
					'force_exclude' => $force_exclude ?? false,
					'author_avatar'   => $meta_author,
				];
				if ( ! empty( $meta_list ) ) {
					$args['general_meta'] = $meta_list;
				}
				PostMeta::get_meta( 'raw-addons-project', $args );
			}
			?>
		</header>
		<?php if ( $excerpt_visibility ) : ?>
			<?php
			// entry_content() prints its own .post-content wrapper.
			Fns::entry_content( [
				'excerpt_visibility' => 'on',
				'content_limit'      => absint( $content_limit ) ?: 55,
				'excerpt_more'       => '...',
				'excerpt_type'       => 'plain',
			] );
			?>
		<?php endif; ?>

		<?php
		if ( $readmore_visibility ) {
			?>
			<footer class="entry-footer ">
				<a class="raw-btn post-read-more" href="<?php the_permalink(); ?>">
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
                            echo "<i class='icon-arrow-right'></i>";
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