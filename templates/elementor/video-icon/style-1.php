<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 * @var $layout
 * @var $image
 * @var $video_url
 * @var $button_text
 * @var $clip_path
 * @var $icon_ripple_color
 */

use Elementor\Icons_Manager;
use TLPFoodMenu\Modules\Svg;

$classess = '';
if ( ! empty( $video_image['url'] ) ) {
	$classess = 'has-image';
}
?>

<div class="foodmenu-video-icon-wrapper <?php echo esc_attr( $classess ) ?>">
    <div class="icon-box">
        <a class="foodmenu-popup-video video-popup-icon btn-target-animation" href="<?php echo esc_url( $video_url ) ?>">
			<?php
            if( ! empty($button_icon['value']) ){
	            Icons_Manager::render_icon( $button_icon, [ 'aria-hidden' => 'true' ] );
            } else {
	            echo "<i class='raw-icon-play'></i>";
            }
            ?>
            <span class="ripple-circle"></span>
        </a>

		<?php if ( $button_text ) : ?>
            <span class="button-text"><?php echo esc_html( $button_text ) ?></span>
		<?php endif ?>
    </div>
</div>