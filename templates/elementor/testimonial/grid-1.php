<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Templates;

defined( 'ABSPATH' ) || exit;

?>
<div class="raw-addons-testimonial <?php echo esc_attr( $data['layout'] ) ?>">
    <div class="slide-wrap">
        <div class="testimonial-carousel">
            <div class="raw-slick" data-slick="<?php echo esc_attr( htmlspecialchars( wp_json_encode( $data['slider_data'] ) ) ); ?>">
				<?php foreach ( $data['items'] as $item ): ?>
                    <div class="item slider-item">
                        <div class="slick-inner">
							<?php
							if ( $item['image']['id'] ) {
								echo "<div class='testimonial-img'>";
								echo wp_get_attachment_image( $item['image']['id'], 'rdtheme-square' );
								echo "</div>";
							}
							?>
                            <div class="testimonial-content">
								<?php if ( $data['rating'] ) : ?>
                                    <div class="star-rating">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    </div>
								<?php endif; ?>
                                <div class="description">
                                    <span><?php echo esc_html( $item['content'] ); ?></span>
                                </div>
                                <h3 class="item-title"><?php echo esc_html( $item['name'] ); ?></h3>
								<?php if ( $item['designation'] ): ?>
                                    <div class="designation"><?php echo esc_html( $item['designation'] ); ?></div>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
				<?php endforeach; ?>
            </div>
			<?php if ( 'yes' == $data['arrows'] ) :
				?>
                <div class="navigation">
                    <button class="slick-prev slick-arrow" aria-label="Previous" type="button"><?php echo esc_html( 'Previous' ) ?></button>
                    <button class="slick-next slick-arrow" aria-label="Next" type="button" tabindex="-1"><?php echo esc_html( 'Next' ) ?></button>
                </div>
			<?php endif; ?>
        </div>

    </div>
</div>