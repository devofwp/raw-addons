<?php
/**
 * Template: Hover Box Widget
 *
 * @var string $hover_effect
 * @var string $normal_icon_type
 * @var array  $normal_icon
 * @var array  $normal_image
 * @var string $normal_title
 * @var string $normal_description
 * @var string $hover_icon_type
 * @var array  $hover_icon
 * @var array  $hover_image
 * @var string $hover_title
 * @var string $hover_description
 * @var string $hover_button_text
 * @var array  $hover_link
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;
?>
<?php // prefix_class puts this on the Elementor wrapper; the SCSS reads it from this root ?>
<div class="raw-addons-hover-box hoverbox-effect-<?php echo esc_attr( $hover_effect ?? 'fade' ); ?>">

	<!-- Normal State -->
	<div class="hb-state hb-normal">
		<div class="hb-inner">
			<?php if ( 'icon' === $normal_icon_type && ! empty( $normal_icon['value'] ) ) : ?>
				<div class="hb-icon">
					<?php Icons_Manager::render_icon( $normal_icon, [ 'aria-hidden' => 'true' ] ); ?>
				</div>
			<?php elseif ( 'image' === $normal_icon_type && ! empty( $normal_image['url'] ) ) : ?>
				<div class="hb-icon hb-image">
					<img src="<?php echo esc_url( $normal_image['url'] ); ?>" alt="">
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $normal_title ) ) : ?>
				<h3 class="hb-title"><?php echo esc_html( $normal_title ); ?></h3>
			<?php endif; ?>

			<?php if ( ! empty( $normal_description ) ) : ?>
				<p class="hb-desc"><?php echo wp_kses_post( $normal_description ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<!-- Hover State -->
	<div class="hb-state hb-hover" aria-hidden="true">
		<div class="hb-inner">
			<?php if ( 'icon' === $hover_icon_type && ! empty( $hover_icon['value'] ) ) : ?>
				<div class="hb-icon">
					<?php Icons_Manager::render_icon( $hover_icon, [ 'aria-hidden' => 'true' ] ); ?>
				</div>
			<?php elseif ( 'image' === $hover_icon_type && ! empty( $hover_image['url'] ) ) : ?>
				<div class="hb-icon hb-image">
					<img src="<?php echo esc_url( $hover_image['url'] ); ?>" alt="">
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $hover_title ) ) : ?>
				<h3 class="hb-title"><?php echo esc_html( $hover_title ); ?></h3>
			<?php endif; ?>

			<?php if ( ! empty( $hover_description ) ) : ?>
				<p class="hb-desc"><?php echo wp_kses_post( $hover_description ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $hover_button_text ) ) : ?>
				<?php if ( ! empty( $hover_link['url'] ) ) : ?>
					<a class="hb-btn" <?php Fns::link_attr( $hover_link ); ?>><?php echo esc_html( $hover_button_text ); ?></a>
				<?php else : ?>
					<span class="hb-btn"><?php echo esc_html( $hover_button_text ); ?></span>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>

</div>
