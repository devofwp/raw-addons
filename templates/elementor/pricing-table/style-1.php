<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $layout
 * @var $link
 * @var $is_featured
 * @var $featured_text
 * @var $title
 * @var $price
 * @var $period
 * @var $subtitle
 * @var $list
 * @var $btn_text
 * @var $icon_type
 * @var $bgicon
 * @var $image
 * @var $button_icon
 * @var $title_tag
 */

use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;

error_log( print_r( $pricing_icon, true ) . "\n", 3, __DIR__ . '/log.txt' );
?>

<div class="rawadd-pricing-box-wrapper rawadd-pricing-<?php echo esc_attr( $layout ) ?> <?php echo esc_attr( $is_featured ) ?>">
	<?php if ( $is_featured == 'is-featured' ) : ?>
        <div class="is-featured">
            <span><?php echo esc_html( $featured_text ) ?></span>
        </div>
	<?php endif; ?>

    <header class="pricing-header">


        <div class="icon-holder elementor-icon">
			<?php Icons_Manager::render_icon( $pricing_icon ); ?>
        </div>


        <div class="plan-info-wrap">
			<?php Fns::allow_html_tag( $title, $title_tag, 'plan-name' ); ?>

			<?php if ( $subtitle ) : ?>
                <div class="subtitle"><?php echo esc_html( $subtitle ); ?></div>
			<?php endif; ?>
        </div>
    </header>

    <div class="hr-line"></div>

    <div class="price-wrap">
		<?php if ( $price_icon ) : ?>
            <span class="price-icon"><?php echo esc_html( $price_icon ) ?></span>
		<?php endif; ?>
        <span class="price"><?php echo esc_html( $price ) ?></span>
		<?php if ( $period ) : ?>
            <span class="period"><?php echo esc_html( $period ) ?></span>
		<?php endif; ?>
    </div>

    <div class="feature-lists">
        <ul>
			<?php
			foreach ( $list as $item ) {
				?>
                <li class="elementor-repeater-item-<?php echo esc_attr( $item['_id'] ) ?>">
                    <span class="elementor-icon">
					<?php Icons_Manager::render_icon( $item['list_icon'] ); ?>
                        </span>
                    <span class="list-item"><?php echo esc_html( $item['faature_title'] ) ?></span>
                </li>
				<?php
			}
			?>
        </ul>
    </div>

    <a class="btn button-1" <?php Fns::link_attr( $link ); ?>>
		<?php
		echo esc_html( $btn_text );
		if ( $button_icon ) {
			Icons_Manager::render_icon( $button_icon );
		}
		?>
    </a>

</div>
