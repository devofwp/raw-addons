<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $layout                 string
 * @var $link                   string
 * @var $is_featured            string
 * @var $featured_text          string
 * @var $title                  string
 * @var $price                  string
 * @var $period                 string
 * @var $subtitle               string
 * @var $list                   string
 * @var $btn_text               string
 * @var $icon_type              string
 * @var $bgicon                 string
 * @var $image                  string
 * @var $button_icon            string
 * @var $title_tag              string
 */

use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;

?>

<div class="dowp-pricing-box-wrapper dowp-pricing-<?php echo esc_attr( $layout ) ?> <?php echo esc_attr( $is_featured ) ?>">
	<?php if ( $is_featured == 'is-featured' ) : ?>
		<div class="is-featured">
			<span><?php echo esc_html( $featured_text ) ?></span>
		</div>
	<?php endif; ?>
	<header>
		<div class="plan-name-wrap">
			<?php
			Fns::heading( $title_tag, 'start', 'plan-name' );
			echo esc_html( $title );
			Fns::heading( $title_tag, 'end' );
			?>
		</div>

		<?php if ( $subtitle ) { ?>
			<div class="subtitle">
				<?php echo esc_html( $subtitle ); ?>
			</div>
		<?php } ?>

		<div class="price-wrap">
			<span class="price"><?php echo esc_html( $price ) ?></span>
			<span class="seperator">/</span>
			<span class="period"><?php echo esc_html( $period ) ?></span>
		</div>

		<div class="raw_addons-button">
			<a class="btn button-4" <?php Fns::link_attr( $link ); ?>>
			<?php
			echo esc_html( $btn_text );
			if ( $button_icon ) {
				Icons_Manager::render_icon( $button_icon );
			}
			?>
			</a>
		</div>
	</header>

	<hr/>

	<div class="feature-lists">
		<ul>
			<?php
			foreach ( $list as $item ) {
				?>
				<li class="elementor-repeater-item-<?php echo esc_attr( $item['_id'] ) ?>">
					<?php Icons_Manager::render_icon( $item['list_icon'] ); ?>
					<span class="list-item"><?php echo esc_html( $item['faature_title'] ) ?></span>
				</li>
				<?php
			}
			?>
		</ul>
	</div>
	<?php if ( 'icon' == $icon_type || 'image' == $icon_type ) : ?>
		<div class="icon-holder">
			<?php
			if ( 'icon' == $icon_type ) {
				Icons_Manager::render_icon( $bgicon );
			} elseif ( 'image' == $icon_type ) {
				echo wp_get_attachment_image( $image['id'], 'full' );
			}
			?>
		</div>
	<?php endif; ?>
</div>
