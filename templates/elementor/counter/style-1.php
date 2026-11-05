<?php
/**
 * @author  devofwp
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

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;

?>

<div class="raw-addons-counter-wrapper <?php echo esc_attr( $layout ) ?>">
    <div class="raw-addons-counter-box">

        <div class="counter-number">
            <span class="counter raw-addons-counter-trigger"
                  data-num="<?php echo esc_html( $number ); ?>"
                  data-speed="<?php echo esc_attr( $speed ); ?>"
                  data-steps="<?php echo esc_attr( absint(max($steps, 1)) ); ?>">
                <?php echo esc_html( $number ); ?>
            </span>
			<?php if ( $unit ) : ?>
                <span class="counter-unit"><?php echo esc_html( $unit ); ?></span>
            <?php endif; ?>
        </div>

        <p class="counter-label"><?php Fns::html( $title, 'title' ); ?></p>

		<?php if ( $layout == 'layout-1' && $shape_display == 'yes' ) : ?>
            <span class="counter-blr-shape <?php echo esc_attr( $counter_shape ); ?>"></span>
		<?php endif; ?>

    </div>
</div>