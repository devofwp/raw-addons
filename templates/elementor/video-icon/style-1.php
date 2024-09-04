<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $layout         string
 * @var $image          string
 * @var $video_url      string
 * @var $button_text    string
 * @var $clip_path    string
 */

$animation_opacity1 = $animation_opacity ?? 30;
$animation_opacity2 = $animation_opacity1 - 10;
$animation_opacity3 = $animation_opacity1 - 20;
$img_url = wp_get_attachment_image_src( $image['id'], 'full' );
$img_bg  = '';
if ( $img_url ) {
	$img_bg = "background-image:url(" . esc_attr( $img_url[0] ) . ")";
}
?>


<div class="dowp-video-icon-wrapper <?php echo esc_attr( $layout . ' '. $clip_path  ) ?>" style="<?php echo esc_attr( $img_bg ) ?>">
	<div class="video-icon-inner">
		<div class="icon-left">
			<div class="icon-box">
				<a class="popup-youtube video-popup-icon" href="<?php echo esc_url( $video_url ) ?>">
					<span class="triangle"><i class="icon-dowp-play"></i></span>
					<span class="dowp-ripple-effect"></span>
				</a>
			</div>
		</div>
		<?php if ( $button_text ) : ?>
			<div class="icon-right">
				<a class="popup-youtube button-text" href="<?php echo esc_url( $video_url ) ?>">
					<?php echo esc_html( $button_text ) ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>

