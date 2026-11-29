<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 * @var $layout ;
 * @var $link ;
 * @var $is_featured ;
 * @var $featured_text ;
 * @var $title ;
 * @var $price ;
 * @var $period ;
 * @var $subtitle ;
 * @var $list ;
 * @var $btn_text ;
 * @var $icon_type ;
 * @var $bgicon ;
 * @var $image ;
 * @var $button_icon ;
 * @var $title_tag ;
 * @var $pricing_icon ;
 * @var $currency_symbol ;
 * @var $item ;
 * @var $info ;
 * @var $faature_list_title ;
 */

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;

?>
<header class="pricing-header">
	<div class="icon-holder">
		<div class="elementor-icon"><?php Icons_Manager::render_icon( $pricing_icon ); ?></div>
	</div>

	<div class="plan-info-wrap">
		<?php Fns::allow_html_tag( $title, $title_tag, 'plan-name' ); ?>

		<?php if ( $subtitle ) : ?>
			<div class="subtitle"><?php echo esc_html( $subtitle ); ?></div>
		<?php endif; ?>
	</div>
</header>

<div class="price-wrap">
	<?php if ( $currency_symbol ) : ?>
		<span class="currency"><?php echo esc_html( $currency_symbol ); ?></span>
	<?php endif; ?>
	<span class="price"><?php echo esc_html( $price ); ?></span>
	<?php if ( $period ) : ?>
		<span class="period"><?php echo esc_html( $period ); ?></span>
	<?php endif; ?>
</div>

<div class="feature-lists">
	<?php if ( ! empty( $faature_list_title ) ) : // the setting id is misspelled on purpose: saved pages use it ?>
		<div class="feature-list-title"><?php echo esc_html( $faature_list_title ); ?></div>
	<?php endif; ?>
	<ul>
		<?php
		foreach ( $list as $item ) {
			?>
			<li class="elementor-repeater-item-<?php echo esc_attr( $item['_id'] ); ?>">
				<div class="elementor-icon"><?php Icons_Manager::render_icon( $item['list_icon'] ); ?></div>
				<div class="list-item">
					<?php echo esc_html( $item['faature_title'] ); ?>
					<?php if ( $item['feature_info'] ) : ?>
						<span class="info-box"><?php echo esc_html( $item['feature_info'] ); ?></span>
					<?php endif; ?>
				</div>
			</li>
			<?php
		}
		?>
	</ul>
</div>

<footer>
	<a class="raw-btn pricing-btn button-1" <?php Fns::link_attr( $link ); ?>>
		<?php
		echo esc_html( $btn_text );
		if ( $button_icon ) {
			echo "<span class='elementor-icon'>";
			Icons_Manager::render_icon( $button_icon );
			echo '</span>';
		}
		?>
	</a>

	<?php if ( ! empty( $info ) ) : ?>
		<div class="footer-text"><?php echo esc_html( $info ); ?></div>
	<?php endif; ?>
</footer>

