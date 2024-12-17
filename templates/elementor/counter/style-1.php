<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 *
 * @var $layout
 * @var $number
 * @var $speed
 * @var $steps
 * @var $unit
 * @var $title
 * @var $shape_display
 * @var $counter_shape
 */
use RawAddons\Helper\Fns;
?>

<div class="rawadd-counter-wrapper <?php echo esc_attr( $layout ) ?>">
	<div class="rawadd-counter-box">
		<div class="counter-number">
			<span class="counter" data-num="<?php echo esc_html( $number ); ?>" data-rawaddspeed="<?php echo esc_attr( $speed ); ?>" data-rawaddsteps="<?php echo esc_attr( $steps ); ?>"><?php echo esc_html( $number ); ?></span>
			<?php if ( $unit ) { ?><span class="counter-unit"><?php echo esc_html( $unit ); ?></span><?php } ?>
		</div>
		<p class="counter-label"><?php Fns::raw_kses( $title, 'allow_title' ); ?></p>
		<?php if ( $layout == 'layout-1' && $shape_display == 'yes' ) { ?>
			<span class="counter-blr-shape <?php echo esc_attr( $counter_shape ); ?>"></span>
		<?php } ?>
	</div>
</div>