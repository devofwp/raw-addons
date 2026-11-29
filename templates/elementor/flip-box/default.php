<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Flip Box Widget
 *
 * @var string $flip_direction
 * @var string $flip_trigger
 * @var string $front_icon_type
 * @var array  $front_icon
 * @var array  $front_image
 * @var string $front_title
 * @var string $front_description
 * @var string $back_icon_type
 * @var array  $back_icon
 * @var array  $back_image
 * @var string $back_title
 * @var string $back_description
 * @var string $back_button_text
 * @var array  $back_link
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;
?>
<?php
// prefix_class puts these on the Elementor wrapper; the SCSS and JS read them from this root
$flip_classes = 'flip-direction-' . ( $flip_direction ?? 'horizontal' ) . ' flip-trigger-' . ( $flip_trigger ?? 'hover' );
?>
<div class="raw-addons-flip-box <?php echo esc_attr( $flip_classes ); ?>"
	data-flip-trigger="<?php echo esc_attr( $flip_trigger ); ?>"
	role="region"
	aria-label="<?php echo esc_attr( $front_title ); ?>">

	<div class="flip-inner">

		<!-- Front Face -->
		<div class="flip-front" aria-hidden="false">
			<div class="face-inner">
				<?php if ( 'icon' === $front_icon_type && ! empty( $front_icon['value'] ) ) : ?>
					<div class="face-icon">
						<?php Icons_Manager::render_icon( $front_icon, [ 'aria-hidden' => 'true' ] ); ?>
					</div>
				<?php elseif ( 'image' === $front_icon_type && ! empty( $front_image['url'] ) ) : ?>
					<div class="face-icon face-image">
						<img src="<?php echo esc_url( $front_image['url'] ); ?>" alt="<?php echo esc_attr( $front_title ); ?>">
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $front_title ) ) : ?>
					<h3 class="face-title"><?php echo esc_html( $front_title ); ?></h3>
				<?php endif; ?>

				<?php if ( ! empty( $front_description ) ) : ?>
					<p class="face-desc"><?php echo wp_kses_post( $front_description ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<!-- Back Face -->
		<div class="flip-back" aria-hidden="true">
			<div class="face-inner">
				<?php if ( 'icon' === $back_icon_type && ! empty( $back_icon['value'] ) ) : ?>
					<div class="face-icon">
						<?php Icons_Manager::render_icon( $back_icon, [ 'aria-hidden' => 'true' ] ); ?>
					</div>
				<?php elseif ( 'image' === $back_icon_type && ! empty( $back_image['url'] ) ) : ?>
					<div class="face-icon face-image">
						<img src="<?php echo esc_url( $back_image['url'] ); ?>" alt="<?php echo esc_attr( $back_title ); ?>">
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $back_title ) ) : ?>
					<h3 class="face-title"><?php echo esc_html( $back_title ); ?></h3>
				<?php endif; ?>

				<?php if ( ! empty( $back_description ) ) : ?>
					<p class="face-desc"><?php echo wp_kses_post( $back_description ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $back_button_text ) && ! empty( $back_link['url'] ) ) : ?>
					<a class="face-btn" <?php Fns::link_attr( $back_link ); ?>>
						<?php echo esc_html( $back_button_text ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>

	</div>
</div>
