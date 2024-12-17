<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $heading_tag                string
 * @var $marquee_direction          string
 * @var $icon_type                  string
 * @var $bgicon                     string
 * @var $image                      string
 * @var $items                      string
 * @var $gradient_display           string
 */
use Elementor\Icons_Manager;

?>
<div class="rawadd-marquee-slider">
    <div class="rawadd-marquee <?php echo esc_attr( $marquee_direction );?>">
        <div class="rawadd-marquee-item">
	        <?php foreach ( $items as $item ) :
			$attr = '';
			if ( !empty( $item['url']['url'] ) ) {
				$attr  = 'href="' . $item['url']['url'] . '"';
				$attr .= !empty( $item['url']['is_external'] ) ? ' target="_blank"' : '';
				$attr .= !empty( $item['url']['nofollow'] ) ? ' rel="nofollow"' : '';
				$title = '<a ' . $attr . '>' . $item['title'] . '</a>';
			} else {
				$title = $item['title'];
			}
			?>
            <<?php echo esc_attr( $heading_tag ); ?> class="entry-title <?php if( $gradient_display == 'yes' ) { ?>title-gradient<?php } ?>">
	        <?php  if('icon' == $icon_type || 'image' == $icon_type) : ?>
                <span class="icon-holder">
			        <?php
			        if('icon' == $icon_type) {
				        Icons_Manager::render_icon( $bgicon );
			        } elseif ('image' == $icon_type) {
				        echo wp_get_attachment_image( $image['id'], 'full' );
			        }
			        ?>
                </span>
	        <?php endif; ?>
			<?php echo wp_kses_post( $title );?>
            </<?php echo esc_attr( $heading_tag ); ?>>
		    <?php endforeach; ?>
        </div>
        <div class="rawadd-marquee-item">
            <?php foreach ( $items as $item ) :
            $attr = '';
            if ( !empty( $item['url']['url'] ) ) {
                $attr  = 'href="' . $item['url']['url'] . '"';
                $attr .= !empty( $item['url']['is_external'] ) ? ' target="_blank"' : '';
                $attr .= !empty( $item['url']['nofollow'] ) ? ' rel="nofollow"' : '';
                $title = '<a ' . $attr . '>' . $item['title'] . '</a>';
            } else {
                $title = $item['title'];
            }
            ?>
            <<?php echo esc_attr( $heading_tag ); ?> class="entry-title <?php if( $gradient_display == 'yes' ) { ?>title-gradient<?php } ?>">

            <?php  if('icon' == $icon_type || 'image' == $icon_type) : ?>
                <span class="icon-holder">
                    <?php
                    if('icon' == $icon_type) {
                        Icons_Manager::render_icon( $bgicon );
                    } elseif ('image' == $icon_type) {
                        echo wp_get_attachment_image( $image['id'], 'full' );
                    }
                    ?>
                </span>
            <?php endif; ?>

            <?php echo wp_kses_post( $title );?>
            </<?php echo esc_attr( $heading_tag ); ?>>
            <?php endforeach; ?>
        </div>
    </div>
</div>