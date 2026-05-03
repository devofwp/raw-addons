<?php
/**
 * @author  radiustheme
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

use TLPFoodMenu\Helper\Fns;

?>

<div class="foodmenu-counter-wrapper <?php echo esc_attr( $layout ) ?>">
    <div class="foodmenu-counter-box">

        <div class="counter-number">
            <span class="counter foodmenu-counter-trigger"
                  data-num="<?php echo esc_html( $number ); ?>"
                  data-foodmenuspeed="<?php echo esc_attr( $speed ); ?>"
                  data-foodmenusteps="<?php echo esc_attr( absint(max($steps, 1)) ); ?>">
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