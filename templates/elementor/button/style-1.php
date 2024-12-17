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
<div class="rawadd-button ">
	<a class="<?php echo esc_attr( $btn_class ) ?>" <?php Fns::link_attr( $link ); ?>>
		<?php
		echo esc_html( $button_text );
		if ( $button_icon ) {
			Icons_Manager::render_icon( $button_icon );
		}
		?>
	</a>
</div>




<button class="raw-btn raw-btn--ripple" id="ripple">Ripple</button>

<!-- change gradient  -->
<button class="raw-btn raw-btn--changeGradient">Gradient</button>

<!-- liquid raw-btn  -->
<button class="raw-btn raw-btn--liquidBtn">
    <span>Liquid</span>
    <div class="raw-btn--liquidBtn--liquid" />
</button>

<!-- snake border -->
<button class="raw-btn raw-btn--snakeBorder">
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    Border
</button>

<!-- hover animation 1-->
<button class="raw-btn raw-btn--hoverEffect">Hover 1</button>

<!-- Neon Button -->
<button class="raw-btn raw-btn--neon">
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    Neon
</button>

<!-- hover animation 2 -->
<button class="raw-btn raw-btn--hoverEffect2">Hover 2</button>

<button class="raw-btn raw-btn--hoverEffect3">Hover 3</button>
