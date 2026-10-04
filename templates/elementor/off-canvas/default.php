<?php
/**
 * Template: Off Canvas Widget
 *
 * @var string $trigger_type
 * @var string $trigger_text
 * @var array  $trigger_icon
 * @var string $trigger_icon_position
 * @var string $panel_position
 * @var string $panel_content
 * @var string $close_on_overlay
 * @var array  $close_icon
 */

use Elementor\Icons_Manager;

$uid            = uniqid( 'oc-' );
$close_overlay  = 'yes' === $close_on_overlay ? 'yes' : 'no';
?>
<div class="raw-addons-off-canvas"
	data-close-overlay="<?php echo esc_attr( $close_overlay ); ?>"
	id="<?php echo esc_attr( $uid ); ?>">

	<!-- Trigger -->
	<button class="oc-trigger oc-trigger--<?php echo esc_attr( $trigger_type ); ?>"<?php echo 'icon-only' === $trigger_type ? ' aria-label="' . esc_attr( $trigger_text ?: __( 'Open menu', 'raw-addons' ) ) . '"' : ''; ?> aria-expanded="false" aria-controls="<?php echo esc_attr( $uid ); ?>-panel" type="button">
		<?php if ( 'button' === $trigger_type || 'icon-only' === $trigger_type ) : ?>
			<?php if ( ! empty( $trigger_icon['value'] ) && 'before' === ( $trigger_icon_position ?? 'before' ) ) : ?>
				<span class="oc-trigger-icon">
					<?php Icons_Manager::render_icon( $trigger_icon, [ 'aria-hidden' => 'true' ] ); ?>
				</span>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'button' === $trigger_type || 'text-only' === $trigger_type ) : ?>
			<?php if ( ! empty( $trigger_text ) ) : ?>
				<span class="oc-trigger-text"><?php echo esc_html( $trigger_text ); ?></span>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'button' === $trigger_type && ! empty( $trigger_icon['value'] ) && 'after' === ( $trigger_icon_position ?? 'before' ) ) : ?>
			<span class="oc-trigger-icon">
				<?php Icons_Manager::render_icon( $trigger_icon, [ 'aria-hidden' => 'true' ] ); ?>
			</span>
		<?php endif; ?>
	</button>

	<!-- Overlay -->
	<div class="oc-overlay" aria-hidden="true"></div>

	<!-- Panel -->
	<div class="oc-panel pos-<?php echo esc_attr( $panel_position ); ?>"
		id="<?php echo esc_attr( $uid ); ?>-panel"
		role="dialog"
		aria-modal="true"
		aria-hidden="true">

		<button class="oc-close" aria-label="<?php esc_attr_e( 'Close', 'raw-addons' ); ?>" type="button">
			<?php if ( ! empty( $close_icon['value'] ) ) : ?>
				<?php Icons_Manager::render_icon( $close_icon, [ 'aria-hidden' => 'true' ] ); ?>
			<?php else : ?>
				&times;
			<?php endif; ?>
		</button>

		<div class="oc-content">
			<?php echo wp_kses_post( $panel_content ); ?>
		</div>

	</div>

</div>
