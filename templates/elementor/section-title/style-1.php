<?php
/**
 * @author  DevOfWP
 * @since   1.0
 * @version 1.0
 * top_sub_title
 * Here is the list of unique variables used:
 *
 * @var $bg_title
 * @var $bg_title_style
 * @var $sub_title
 * @var $subtitle_icon_position
 * @var $subtitle_icon
 * @var $top_sub_title
 * @var $title
 * @var $main_title_tag
 * @var $description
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
		<?php if ( $sub_title ): ?>
            <div class="top-sub-title-wrap">
                <span class="top-sub-title">
                    <?php
                    if ( in_array( $subtitle_icon_position, [ 'both', 'left' ] ) ) {
	                    Icons_Manager::render_icon( $subtitle_icon, [ 'aria-hidden' => 'true' ] );
                    }
                    echo esc_html( $top_sub_title );
                    if ( in_array( $subtitle_icon_position, [ 'both', 'right' ] ) ) {
	                    Icons_Manager::render_icon( $subtitle_icon, [ 'aria-hidden' => 'true' ] );
                    }
                    ?>
                </span>
            </div>
		<?php endif; ?>

        <!--Main Title-->
		<?php if ( $title ): ?>
            <?php Fns::allow_html_tag($title, $main_title_tag, 'main-title') ?>
        <?php endif; ?>

    <!--Description-->
	<?php if ( $description ): ?>
        <div class="description"><?php echo wp_kses_post( $description ); ?></div>
	<?php endif; ?>
</div>
</div>