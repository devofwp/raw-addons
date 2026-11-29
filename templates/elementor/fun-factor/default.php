<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Fun Factor (Counter) Widget
 *
 * @var string $layout
 * @var int    $number_end
 * @var int    $number_start
 * @var string $number_prefix
 * @var string $number_suffix
 * @var string $label
 * @var string $description
 * @var array  $icon
 * @var int    $duration
 * @var string $separator
 * @var string $_widget_id
 */

defined( 'ABSPATH' ) || exit;

$end        = (float) ( $number_end ?? 0 );
$start      = (float) ( $number_start ?? 0 );

// Keep as many decimals as the user typed (start or target), e.g. 4.5 → 1 decimal.
$decimals = 0;
foreach ( [ $number_end ?? '', $number_start ?? '' ] as $ff_raw ) {
	if ( is_numeric( $ff_raw ) && preg_match( '/\.(\d+)$/', (string) $ff_raw, $ff_m ) ) {
		$decimals = max( $decimals, min( 6, strlen( $ff_m[1] ) ) );
	}
}
$prefix     = $number_prefix ?? '';
$suffix     = $number_suffix ?? '';
$sep        = 'yes' === ( $separator ?? '' );
$dur        = absint( $duration ?? 2000 );
$layout_cls = $layout ?? 'layout-1';
$is_ring    = 'layout-5' === $layout;

$cfg = wp_json_encode( [
	'start'     => $start,
	'end'       => $end,
	'duration'  => $dur,
	'separator' => $sep,
	'decimals'  => $decimals,
] );

// First paint before the JS runs: same decimals, thousands separator only when it is on.
$start_text = number_format( $start, $decimals, '.', $sep ? ',' : '' );

$has_icon = ! empty( $icon['value'] );
?>
<div class="raw-addons-fun-factor ff-wrap <?php echo esc_attr( $layout_cls ); ?>">
	<div class="ff-card" data-ff="<?php echo esc_attr( $cfg ); ?>">

		<?php if ( $is_ring ) : ?>
			<?php
			$r   = 60;
			$c   = 2 * M_PI * $r;
			?>
			<div class="ff-ring">
				<svg class="ff-ring-svg" viewBox="0 0 140 140" aria-hidden="true">
					<circle class="ff-ring-bg" cx="70" cy="70" r="<?php echo esc_attr( $r ); ?>"/>
					<circle class="ff-ring-fill" cx="70" cy="70" r="<?php echo esc_attr( $r ); ?>"
						stroke-dasharray="<?php echo esc_attr( round( $c, 2 ) ); ?>"
						stroke-dashoffset="<?php echo esc_attr( round( $c, 2 ) ); ?>"/>
				</svg>
				<div class="ff-ring-inner">
					<div class="ff-number-row">
						<?php if ( $prefix ) : ?><span class="ff-prefix"><?php echo esc_html( $prefix ); ?></span><?php endif; ?>
						<span class="ff-number" aria-live="polite"><?php echo esc_html( $start_text ); ?></span>
						<?php if ( $suffix ) : ?><span class="ff-suffix"><?php echo esc_html( $suffix ); ?></span><?php endif; ?>
					</div>
				</div>
			</div>
			<?php if ( ! empty( $label ) ) : ?>
				<span class="ff-label"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>

		<?php elseif ( 'layout-6' === $layout ) : ?>
			<?php /* Terminal */ ?>
			<div class="ff-terminal-header" aria-hidden="true">
				<span class="ff-dot"></span><span class="ff-dot"></span><span class="ff-dot"></span>
			</div>
			<div class="ff-terminal-body">
				<span class="ff-terminal-prompt" aria-hidden="true">$ count</span>
				<div class="ff-number-row">
					<?php if ( $prefix ) : ?><span class="ff-prefix"><?php echo esc_html( $prefix ); ?></span><?php endif; ?>
					<span class="ff-number"><?php echo esc_html( $start_text ); ?></span>
					<?php if ( $suffix ) : ?><span class="ff-suffix"><?php echo esc_html( $suffix ); ?></span><?php endif; ?>
				</div>
				<?php if ( ! empty( $label ) ) : ?>
					<span class="ff-label"><?php echo esc_html( $label ); ?></span>
				<?php endif; ?>
			</div>

		<?php elseif ( 'layout-3' === $layout ) : ?>
			<?php /* Inline horizontal */ ?>
			<?php if ( $has_icon ) : ?>
				<span class="ff-icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] ); ?></span>
			<?php endif; ?>
			<div class="ff-inline-body">
				<div class="ff-number-row">
					<?php if ( $prefix ) : ?><span class="ff-prefix"><?php echo esc_html( $prefix ); ?></span><?php endif; ?>
					<span class="ff-number"><?php echo esc_html( $start_text ); ?></span>
					<?php if ( $suffix ) : ?><span class="ff-suffix"><?php echo esc_html( $suffix ); ?></span><?php endif; ?>
				</div>
				<?php if ( ! empty( $label ) ) : ?>
					<span class="ff-label"><?php echo esc_html( $label ); ?></span>
				<?php endif; ?>
			</div>

		<?php else : ?>
			<?php /* Default: layouts 1,2,4,7,8,9,10 */ ?>
			<?php if ( $has_icon ) : ?>
				<span class="ff-icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] ); ?></span>
			<?php endif; ?>
			<div class="ff-number-row">
				<?php if ( $prefix ) : ?><span class="ff-prefix"><?php echo esc_html( $prefix ); ?></span><?php endif; ?>
				<span class="ff-number"><?php echo esc_html( $start_text ); ?></span>
				<?php if ( $suffix ) : ?><span class="ff-suffix"><?php echo esc_html( $suffix ); ?></span><?php endif; ?>
			</div>
			<?php if ( ! empty( $label ) ) : ?>
				<span class="ff-label"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $description ) && in_array( $layout, [ 'layout-9', 'layout-10' ], true ) ) : ?>
				<p class="ff-desc"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		<?php endif; ?>

	</div>
</div>
