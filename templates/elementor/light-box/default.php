<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Light Box Widget
 *
 * @var string $layout
 * @var array  $trigger_image
 * @var string $trigger_button_text
 * @var array  $trigger_icon
 * @var string $trigger_link_text
 * @var string $caption
 * @var string $_lb_data
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use Elementor\Group_Control_Image_Size;

$uid = uniqid( 'lb-' );
?>
<div class="raw-addons-light-box <?php echo esc_attr( $layout ); ?>">

	<div class="lb-trigger" data-lb="<?php echo esc_attr( $_lb_data ); ?>"
		role="button" tabindex="0" aria-haspopup="dialog">

		<?php // An image from the library (id) or just a URL, like the default placeholder: Elementor's helper falls back to the URL. ?>
		<?php if ( in_array( $layout, [ 'layout-1', 'layout-2', 'layout-5', 'layout-8' ], true ) && ( ! empty( $trigger_image['id'] ) || ! empty( $trigger_image['url'] ) ) ) : ?>
			<div class="lb-trigger-img">
				<?php echo Group_Control_Image_Size::get_attachment_image_html( $settings ?? [], 'thumbnail', 'trigger_image' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor builds the <img> with escaped attributes; wp_kses_post() would strip decoding/srcset. ?>

				<span class="lb-trigger-overlay">
					<?php if ( ! empty( $trigger_icon['value'] ) ) : ?>
						<span class="lb-trigger-icon">
							<?php Icons_Manager::render_icon( $trigger_icon, [ 'aria-hidden' => 'true' ] ); ?>
						</span>
					<?php endif; ?>
				</span>
			</div>

			<?php if ( ! empty( $caption ) ) : ?>
				<p class="lb-caption"><?php echo esc_html( $caption ); ?></p>
			<?php endif; ?>

		<?php elseif ( 'layout-3' === $layout || 'layout-10' === $layout ) : ?>
			<button class="lb-trigger-btn" type="button">
				<?php if ( ! empty( $trigger_icon['value'] ) ) : ?>
					<span class="btn-icon">
						<?php Icons_Manager::render_icon( $trigger_icon, [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				<?php endif; ?>
				<?php echo esc_html( $trigger_button_text ?? __( 'Watch Video', 'raw-addons' ) ); ?>
			</button>

		<?php elseif ( 'layout-4' === $layout ) : ?>
			<span class="lb-trigger-icon-only">
				<?php Icons_Manager::render_icon( $trigger_icon, [ 'aria-hidden' => 'true' ] ); ?>
			</span>

		<?php elseif ( 'layout-6' === $layout ) : ?>
			<span class="lb-pulse-btn">
				<span class="lb-pulse-ring"></span>
				<span class="lb-pulse-icon">
					<?php Icons_Manager::render_icon( $trigger_icon, [ 'aria-hidden' => 'true' ] ); ?>
				</span>
			</span>

		<?php elseif ( 'layout-7' === $layout ) : ?>
			<a class="lb-trigger-link" href="#" role="button">
				<?php echo esc_html( $trigger_link_text ?? __( 'Click to open', 'raw-addons' ) ); ?>
			</a>

		<?php elseif ( 'layout-9' === $layout ) : ?>
			<span class="lb-neon-btn">
				<?php if ( ! empty( $trigger_icon['value'] ) ) : ?>
					<?php Icons_Manager::render_icon( $trigger_icon, [ 'aria-hidden' => 'true' ] ); ?>
				<?php endif; ?>
				<?php echo esc_html( $trigger_button_text ?? __( 'Open', 'raw-addons' ) ); ?>
			</span>

		<?php else : ?>
			<button class="lb-trigger-btn" type="button">
				<?php if ( ! empty( $trigger_icon['value'] ) ) : ?>
					<span class="btn-icon">
						<?php Icons_Manager::render_icon( $trigger_icon, [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				<?php endif; ?>
				<?php echo esc_html( $trigger_button_text ?? __( 'Open', 'raw-addons' ) ); ?>
			</button>
		<?php endif; ?>

	</div>
</div>
