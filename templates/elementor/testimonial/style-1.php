<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 *
 * @var $args;
 */

namespace RawAddons\Templates;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
$image_size = $args['thumbnail_size'] ? $args['thumbnail_size'] : 'thumbnail';
?>
<div class="item">
    <div class="testimonial-inner-wrap">
		<?php
		if ( ! empty( $args['image']['id'] ) ) {
			echo "<div class='testimonial-img'>";
			Fns::html( wp_get_attachment_image( $args['image']['id'], $image_size ), 'image' );
			echo '</div>';
		}
		?>
        <div class="testimonial-content">

			<?php if ( $args['rating'] ) : ?>
                <div class="star-rating">★★★★★</div>
			<?php endif; ?>

            <div class="description">
                <?php echo esc_html( $args['content'] ); ?>
            </div>

            <h3 class="item-title"><?php echo esc_html( $args['name'] ); ?></h3>

			<?php if ( $args['designation'] ): ?>
                <div class="designation">
                    <span><?php echo esc_html( $args['designation'] ); ?></span>
                </div>
			<?php endif; ?>

        </div>
    </div>
</div>