<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Countdown Widget
 *
 * @var string $layout
 * @var string $show_days
 * @var string $show_hours
 * @var string $show_minutes
 * @var string $show_seconds
 * @var string $label_days
 * @var string $label_hours
 * @var string $label_minutes
 * @var string $label_seconds
 * @var string $separator
 * @var string $expiry_action
 * @var string $expiry_message
 * @var string $_widget_data
 */

defined( 'ABSPATH' ) || exit;

$show_d = 'yes' === ( $show_days    ?? 'yes' );
$show_h = 'yes' === ( $show_hours   ?? 'yes' );
$show_m = 'yes' === ( $show_minutes ?? 'yes' );
$show_s = 'yes' === ( $show_seconds ?? 'yes' );
$sep    = ! empty( $separator ) ? $separator : ':';

$units = [];
if ( $show_d ) $units[] = [ 'key' => 'days',    'label' => $label_days    ?? __( 'Days', 'raw-addons' ) ];
if ( $show_h ) $units[] = [ 'key' => 'hours',   'label' => $label_hours   ?? __( 'Hours', 'raw-addons' ) ];
if ( $show_m ) $units[] = [ 'key' => 'minutes', 'label' => $label_minutes ?? __( 'Minutes', 'raw-addons' ) ];
if ( $show_s ) $units[] = [ 'key' => 'seconds', 'label' => $label_seconds ?? __( 'Seconds', 'raw-addons' ) ];
?>
<div class="raw-addons-countdown <?php echo esc_attr( $layout ); ?>"
	data-cd="<?php echo esc_attr( $_widget_data ); ?>">

	<div class="cd-items">
		<?php foreach ( $units as $idx => $unit ) : ?>
			<div class="cd-item cd-<?php echo esc_attr( $unit['key'] ); ?>">

				<?php if ( 'layout-2' === $layout ) : ?>
					<svg class="cd-ring" viewBox="0 0 100 100" aria-hidden="true">
						<circle class="cd-ring-track" cx="50" cy="50" r="44" />
						<circle class="cd-ring-fill cd-ring-<?php echo esc_attr( $unit['key'] ); ?>" cx="50" cy="50" r="44" />
					</svg>
				<?php endif; ?>

				<span class="cd-number">00</span>
				<span class="cd-label"><?php echo esc_html( $unit['label'] ); ?></span>
			</div>

			<?php if ( $idx < count( $units ) - 1 ) : ?>
				<span class="cd-sep" aria-hidden="true"><?php echo esc_html( $sep ); ?></span>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>

	<?php if ( ! empty( $expiry_message ) && 'message' === ( $expiry_action ?? 'message' ) ) : ?>
		<div class="cd-expired-message" hidden>
			<?php echo wp_kses_post( $expiry_message ); ?>
		</div>
	<?php endif; ?>
</div>
