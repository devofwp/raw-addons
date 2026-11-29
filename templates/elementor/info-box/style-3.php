<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 *
 * Template variables:
 *
 * @var $link
 * @var $bg_animation_2
 * @var $bg_animation
 * @var $image
 * @var $icon_animation
 * @var $thumbnail_size
 * @var $image_invert
 * @var $icon_type
 * @var $image_icon
 * @var $info_icon
 * @var $button_style
 * @var $title
 * @var $sub_title
 * @var $show_readmore_btn
 * @var $read_more_btn
 * @var $btn_visibility
 * @var $btn_icon_position
 * @var $show_btn_icon
 * @var $button_icon
 * @var $read_more_btn_text
 */

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;
$thumbnail_size = ! empty( $thumbnail_size ) ? $thumbnail_size : 'full';
?>

<div class="raw-addons-info-box-wrapper <?php echo esc_attr( $layout )?>">
    <div class="service-box">
	    <?php if ( ! empty( $content ) ) : ?>
            <div class="text"><?php echo wp_kses_post( $content ); ?></div>
	    <?php endif; ?>

        <header class="icon-holder">
			<?php
			if ( 'image' == $icon_type ) {
				echo '<div class="' . esc_attr( trim( 'img-wrap animate-trigger ' . ( $image_hover_class ?? '' ) ) ) . '">';
				echo wp_get_attachment_image( $image['id'], $thumbnail_size );
				echo '</div>';
			} else {
				echo "<div class='elementor-icon animate-trigger'>";
				Icons_Manager::render_icon( $info_icon );
				echo '</div>';
			}
			?>
        </header>

        <div class="content-holder">
			<?php if ( $title ) : ?>
                <h3 class="info-title">
					<?php Fns::link_button( $link, $title ); ?>
                </h3>
			<?php endif; ?>

			<?php if ( ! empty( $subtitle ) ) : ?>
                <div class="subtitle"><?php echo wp_kses_post( $subtitle ); ?></div>
			<?php endif; ?>

			<?php if ( 'hide' !== $btn_visibility && ! empty( $link['url'] ) ) : // No link, no button: an empty footer still took space (style 12: a green strip). ?>
                <footer class="info-footer <?php echo esc_attr( $btn_visibility ); ?>">
					<?php
					if ( ! empty( $link['url'] ) ) :
						$class = 'btn' === $button_style ? 'readmore raw-btn' : 'readmore'; // the stylesheet styles .raw-btn; a bare `btn` class matched nothing, so both styles looked the same
						?>
                        <a class="<?php echo esc_attr( $class ) ?>" <?php Fns::link_attr( $link ); ?>>
                            <span class="button-text"><?php echo esc_html( $read_more_btn ); ?></span>
							<?php if ( $show_btn_icon ) : ?>
                                <span class="elementor-icon">
								<?php Icons_Manager::render_icon( $button_icon, [ 'aria-hidden' => 'true' ] ); ?>
							</span>
							<?php endif; ?>
                        </a>
					<?php
					endif;
					?>
                </footer>
			<?php endif; ?>
        </div>
    </div>
</div>