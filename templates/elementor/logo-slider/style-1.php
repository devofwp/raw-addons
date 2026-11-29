<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.

/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 * @var $logos                      string
 * @var $swiper_data                string
 * @var $logo_color_mode            string
 * @var $display_arrow              string
 * @var $display_pagination         string
 * @var $arrow_hover_visibility     string
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="raw-addons-logo-slider">
    <div class="raw-addons-swiper-slider <?php echo esc_attr( $arrow_hover_visibility ) ?>" data-xld ="<?php echo esc_attr( $swiper_data );?>">
        <div class="swiper-wrapper">
            <?php foreach ( $logos as $logo ):
	            $attr = '';
	            if ( !empty( $logo['url']['url'] ) ) {
		            $attr  = 'href=' . esc_url( $logo['url']['url'] );
		            $attr .= !empty( $logo['url']['is_external'] ) ? ' target=_blank' : '';
		            $attr .= !empty( $logo['url']['nofollow'] ) ? ' rel=nofollow' : '';
	            }

                ?>
                <?php if ( empty( $logo['image']['id'] ) ) continue; ?>
                <div class="swiper-slide">
                    <div class="logo-box <?php echo esc_attr( $logo_color_mode );?>">
                        <?php if( $attr ) : ?>
                        <a <?php echo esc_attr($attr) ?> aria-label="brand logo">
	                    <?php endif ?>
	                        <?php echo wp_get_attachment_image( $logo['image']['id'], 'full' ); ?>
                        <?php if( $attr ) : ?>
                        </a>
                        <?php endif ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
	    <?php if ( $display_arrow == 'yes' ) { ?>
            <div class="swiper-navigation">
                <div class="swiper-button swiper-button-prev"><i class="icon-raw-addons-left-arrow"></i></div>
                <div class="swiper-button swiper-button-next"><i class="icon-raw-addons-right-arrow"></i></div>
            </div>
	    <?php } ?>
	    <?php if ( $display_pagination == 'yes' ) { ?>
            <div class="swiper-pagination"></div>
	    <?php } ?>
    </div>
</div>