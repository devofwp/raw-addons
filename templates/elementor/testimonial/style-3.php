<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 *
 * @var $args;
 */

namespace radiustheme\HomListi_Core;

use RawAddons\Helper\Fns;
$image_size = $args['thumbnail_size'] ? $args['thumbnail_size'] : 'thumbnail';
?>
<div class="item slider-item">
    <div class="slick-inner">
		<?php
		if ( ! empty( $args['image']['id'] ) ) {
			printf(
				"<div class='testimonial-img'>%s</div>",
				Fns::html( wp_get_attachment_image( $args['image']['id'], $image_size ), 'image', false )
			);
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
                <div class="designation"><?php echo esc_html( $args['designation'] ); ?></div>
			<?php endif; ?>

        </div>
    </div>
</div>