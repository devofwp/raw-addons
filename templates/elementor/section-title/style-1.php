<?php
/**
 * @author  DevOfWP
 * @since   1.0
 * @version 1.0
 * top_sub_title
 * title
 * subtitle
 * bg_title
 * top_title_icon
 *
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;
?>
<div class="section-title-wrapper">

    <!--Background Title-->
	<?php if ( $bg_title ): ?>
        <span class="background-title <?php echo esc_attr( $bg_title_style ) ?>">
            <?php echo esc_html( $bg_title ); ?>
        </span>
	<?php endif; ?>

    <div class="title-inner-wrapper">

        <!--Top Sub Title-->
		<?php if ( $top_sub_title ): ?>
            <div class="top-sub-title-wrap">
                <span class="top-sub-title">
                    <?php
                    if ( in_array( $icon_position, [ 'both', 'left' ] ) ) {
	                    Icons_Manager::render_icon( $top_title_icon, [ 'aria-hidden' => 'true' ] );
                    }
                    echo esc_html( $top_sub_title );
                    if ( in_array( $icon_position, [ 'both', 'right' ] ) ) {
	                    Icons_Manager::render_icon( $top_title_icon, [ 'aria-hidden' => 'true' ] );
                    }
                    ?>
                </span>
            </div>
		<?php endif; ?>

        <!--Main Title-->
		<?php if ( $title ): ?>
        <?php Fns::heading($main_title_tag, 'start', 'main-title') ?>
            <?php echo wp_kses_post( $title ); ?>

    </<?php echo esc_attr( $main_title_tag ) ?>>
    <?php endif; ?>

    <!--Description-->
	<?php if ( $description ): ?>
        <div class="description"><?php echo wp_kses_post( $description ); ?></div>
	<?php endif; ?>
</div>
</div>