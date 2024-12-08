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
 * @var $marquee_direction          string
 * @var $title_tag                  string
 */
use Elementor\Icons_Manager;

?>
<div class="rawadd-testimonial-marquee-one">
    <div class="rawadd-marquee <?php echo esc_attr( $marquee_direction );?>">
        <div class="rawadd-marquee-item">
            <div class="rawadd-testimonial-slider rawadd-testimonial-<?php echo esc_attr( $layout ) ?>">
                <?php foreach ( $items as $item ) { ?>
                    <div class="slider-item">
                        <?php if ( $quote_display ) { ?><span class="quote"><?php Icons_Manager::render_icon( $quote_icon ); ?></span><?php } ?>
                        <div class="testimonial-content">
                            <div class="item-author-info">
                                <?php if ( $item['image']['id'] && $thumb_display ) {
                                    echo "<div class='testimonial-img'>";
                                    echo wp_get_attachment_image( $item['image']['id'], 'full' );
                                    echo "</div>";
                                } ?>
                                <div>
                                    <<?php echo esc_attr( $title_tag ) ?> class="rawadd-title"><?php echo esc_html( $item['name'] ); ?></<?php echo esc_attr( $title_tag ) ?>>
                                    <?php if ( $item['designation'] && $designation_display ) { ?>
                                        <div class="rawadd-subtitle"><?php echo esc_html( $item['designation'] ); ?></div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="rawadd-content">
                                <span><?php echo esc_html( $item['content'] ); ?></span>
                            </div>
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
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="rawadd-marquee-item">
            <div class="rawadd-testimonial-slider rawadd-testimonial-<?php echo esc_attr( $layout ) ?>">
                <?php foreach ( $items as $item ) { ?>
                    <div class="slider-item">
                        <?php if ( $quote_display ) { ?><span class="quote"><?php Icons_Manager::render_icon( $quote_icon ); ?></span><?php } ?>
                        <div class="testimonial-content">
                            <div class="item-author-info">
                                <?php if ( $item['image']['id'] && $thumb_display ) {
                                    echo "<div class='testimonial-img'>";
                                    echo wp_get_attachment_image( $item['image']['id'], 'full' );
                                    echo "</div>";
                                } ?>
                                <div>
                                    <h3 class="rawadd-title"><?php echo esc_html( $item['name'] ); ?></h3>
                                    <?php if ( $item['designation'] && $designation_display ) { ?>
                                        <div class="rawadd-subtitle"><?php echo esc_html( $item['designation'] ); ?></div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="rawadd-content">
                                <span><?php echo esc_html( $item['content'] ); ?></span>
                            </div>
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
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>