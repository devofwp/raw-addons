<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 * @var $layout
 * @var $image
 * @var $video_url
 * @var $button_text
 * @var $clip_path
 * @var $icon_ripple_color
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use RawAddons\Modules\Svg;

$classess = '';
if ( ! empty( $video_image['url'] ) ) {
	$classess = 'has-image';
}
?>

<div class="raw-addons-video-icon-wrapper <?php echo esc_attr( $classess ) ?>">
    <div class="icon-box">
        <a class="raw-addons-popup-video video-popup-icon btn-target-animation" href="<?php echo esc_url( $video_url ) ?>">
			<?php
            if( ! empty($button_icon['value']) ){
	            Icons_Manager::render_icon( $button_icon, [ 'aria-hidden' => 'true' ] );
            } else {
	            // The `icon-*` font is not shipped — the plugin's own SVG, so the button is never blank.
	            Svg::get_svg( 'play' );
            }
            ?>
            <span class="ripple-circle"></span>
        </a>

		<?php if ( $button_text ) : ?>
            <span class="button-text"><?php echo esc_html( $button_text ) ?></span>
		<?php endif ?>
    </div>
</div>