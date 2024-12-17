<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $layout
 * @var $image
 * @var $video_url
 * @var $button_text
 * @var $clip_path
 * @var $icon_ripple_color
 */

use RawAddons\Helper\Fns;
use RawAddons\Modules\Svg;

$animation_opacity1 = $animation_opacity ?? 30;
$animation_opacity2 = $animation_opacity1 - 10;
$animation_opacity3 = $animation_opacity1 - 20;
$img_url            = wp_get_attachment_image_src( $image['id'], 'full' );
$img_bg             = '';
if ( $img_url ) {
	$img_bg = "background-image:url(" . esc_attr( $img_url[0] ) . ")";
}


$box_shadow = '';
$ripple_bg1 = Fns::hex_to_rgba( $icon_ripple_color, 1 );
$ripple_bg2 = Fns::hex_to_rgba( $icon_ripple_color, 0.67 );
$ripple_bg3 = Fns::hex_to_rgba( $icon_ripple_color, 0.33 );
$ripple_bg4 = Fns::hex_to_rgba( $icon_ripple_color, 0.3 );
if ( 'style1' == $layout ) {
	$box_shadow = "box-shadow: 0 0 0 10px $ripple_bg1, 0 0 0 20px $ripple_bg2, 0 0 0 30px $ripple_bg3;, 0 0 0 40px $ripple_bg4;";
}
?>


<div class="rawadd-video-icon-wrapper icon-<?php echo esc_attr( $layout ) ?>" style="<?php echo esc_attr( $img_bg ) ?>">
    <div class="video-icon-inner">
        <div class="icon-left">
            <div class="icon-box">
                <a class="popup-youtube video-popup-icon" href="<?php echo esc_url( $video_url ) ?>">
					<span class="triangle">
                        <?php Svg::get_svg( 'play' ); ?>
                    </span>
                    <span class="rawadd-ripple-effect" style="<?php echo esc_attr( $box_shadow ) ?>"></span>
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

