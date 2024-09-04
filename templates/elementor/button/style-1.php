<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 *
 * @var $link
 * @var $button_style
 * @var $button_icon
 * @var $animation
 * @var $animation_effect
 * @var $delay
 * @var $duration
 *
 */

use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;

$btn_class = "btn button-$button_style";
if ( empty( $button_text ) ) {
	return;
}
?>
<div class="dowp-button raw_addons-button">
	<a class="<?php echo esc_attr( $btn_class ) ?>" <?php Fns::link_attr( $link ); ?>>
		<?php
		echo esc_html( $button_text );
		if ( $button_icon ) {
			Icons_Manager::render_icon( $button_icon );
		}
		?>
	</a>
</div>