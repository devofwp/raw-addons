<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $display_arrow              string
 * @var $display_pagination         string
 * @var $rating_display             string
 * @var $designation_display        string
 * @var $thumb_display              string
 * @var $layout                     string
 * @var $swiper_data                string
 * @var $items                      string
 * @var $quote_icon                 string
 * @var $quote_display              string
 * @var $title_tag                  string
 * @var $arrow_hover_visibility     string
 */
use Elementor\Icons_Manager;
?>
<div class="rawadd-testimonial-slider rawadd-horizontal-slider rawadd-testimonial-<?php echo esc_attr( $layout ) ?>">
	<?php if ( $quote_display ) { ?><span class="quote"><?php Icons_Manager::render_icon( $quote_icon ); ?></span><?php } ?>
    <div class="swiper-container swiper horizontal-slider <?php echo esc_attr( $arrow_hover_visibility ) ?>" data-xld ="<?php echo esc_attr( $swiper_data );?>">
        <div class="swiper-wrapper">
			<?php foreach ( $items as $item ): ?>
                <div class="swiper-slide">
                    <div class="slider-item">
                        <div class="testimonial-content">
                            <<?php echo esc_attr( $title_tag ) ?> class="rawadd-title"><?php echo esc_html( $item['name'] ); ?></<?php echo esc_attr( $title_tag ) ?>>
	                        <?php if ( $item['designation'] && $designation_display ) { ?>
                                <div class="rawadd-subtitle"><?php echo esc_html( $item['designation'] ); ?></div>
	                        <?php } ?>
							<?php if ( $rating_display ) { ?>
                                <ul class="item-rating">
									<?php for ( $i=0; $i <=4 ; $i++ ) {
										if ( $i < $item['rating'] ) {
											$full = 'active';
										} else {
											$full = 'deactive';
										}
										echo '<li class="has-rating"><i class="icon-rawadd-star '.$full.'"></i></li>';
									} ?>
                                </ul>
							<?php } ?>
                            <div class="rawadd-content">
                                <span><?php echo esc_html( $item['content'] ); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
			<?php endforeach; ?>
        </div>
    </div>

        <div class="rawadd-thumbnail-area">
            <div class="swiper swiper-item-wrap horizontal-thumb-slider" data-xld ="<?php echo esc_attr( $swiper_data );?>">
                <div class="swiper-wrapper">
				    <?php foreach ( $items as $item ) { ?>
                        <div class="swiper-slide">
                            <div class="item-thumb">
                                <?php if ( $item['image']['id'] && $thumb_display ) {
                                    echo "<div class='testimonial-img'>";
                                    echo wp_get_attachment_image( $item['image']['id'], 'full' );
                                    echo "</div>";
                                } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

		<?php if ( $display_arrow == 'yes' ) { ?>
            <div class="swiper-navigation">
                <div class="swiper-button swiper-button-prev"><i class="icon-rawadd-left-arrow"></i></div>
                <div class="swiper-button swiper-button-next"><i class="icon-rawadd-right-arrow"></i></div>
            </div>
		<?php } ?>
		<?php if ( $display_pagination == 'yes' ) { ?>
            <div class="swiper-pagination"></div>
		<?php } ?>
</div>