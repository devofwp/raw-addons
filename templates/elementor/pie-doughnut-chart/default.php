<?php
/**
 * Pie & Doughnut Chart template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout       = $settings['layout'] ?? 'layout-1';
$segments     = $settings['segments'] ?? [];
$height       = max( 100, (int) ( $settings['chart_height'] ?? 350 ) );
$show_leg     = ( $settings['show_legend'] ?? 'yes' ) === 'yes';
$anim         = max( 0, (int) ( $settings['animation_duration'] ?? 800 ) );
$title        = $settings['chart_title'] ?? '';
$center_text  = $settings['center_text'] ?? '';
$center_value = $settings['center_value'] ?? '';

$default_colors = [ '#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899' ];
$flat_colors    = [ '#0ea5e9', '#10b981', '#f59e0b', '#f43f5e', '#a855f7', '#14b8a6', '#fb923c' ];
$pastel_colors  = [ '#93c5fd', '#86efac', '#fde68a', '#fca5a5', '#c4b5fd', '#67e8f9', '#fbcfe8' ];
$vivid_colors   = [ '#2563eb', '#16a34a', '#d97706', '#dc2626', '#7c3aed', '#0891b2', '#be185d' ];
$dark_colors    = [ '#60a5fa', '#4ade80', '#fbbf24', '#f87171', '#a78bfa', '#22d3ee', '#f472b6' ];

$is_pie     = $layout === 'layout-1';
$is_dough   = in_array( $layout, [ 'layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6', 'layout-8', 'layout-9' ], true );
$is_half    = $layout === 'layout-9';
$is_dark    = $layout === 'layout-5';

if ( $layout === 'layout-7' ) {
	$palette = $flat_colors;
} elseif ( $layout === 'layout-8' ) {
	$palette = $pastel_colors;
} elseif ( $layout === 'layout-10' ) {
	$palette = $vivid_colors;
} elseif ( $is_dark ) {
	$palette = $dark_colors;
} else {
	$palette = $default_colors;
}

$cutout_map = [
	'layout-2' => '55%',
	'layout-3' => '75%',
	'layout-4' => '85%',
	'layout-5' => '60%',
	'layout-6' => '65%',
	'layout-8' => '55%',
	'layout-9' => '70%',
];
$cutout = $cutout_map[ $layout ] ?? '0%';

$labels = [];
$values = [];
$colors = [];
foreach ( $segments as $i => $seg ) {
	$labels[] = $seg['seg_label'] ?? '';
	$values[] = floatval( $seg['seg_value'] ?? 0 );
	$colors[] = ! empty( $seg['seg_color'] ) ? $seg['seg_color'] : $palette[ $i % count( $palette ) ];
}

// Pastel tints whatever colours are in use: with per-segment colours set the
// palette was skipped, so Layout 8 rendered exactly like Layout 2.
if ( 'layout-8' === $layout ) {
	$colors = array_map(
		function ( $hex ) {
			$hex = ltrim( (string) $hex, '#' );
			if ( 3 === strlen( $hex ) ) {
				$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
			}
			if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
				return '#' . $hex;
			}
			$mix = function ( $c ) {
				return (int) round( $c + ( 255 - $c ) * 0.5 );
			};
			return sprintf( '#%02x%02x%02x', $mix( hexdec( substr( $hex, 0, 2 ) ) ), $mix( hexdec( substr( $hex, 2, 2 ) ) ), $mix( hexdec( substr( $hex, 4, 2 ) ) ) );
		},
		$colors
	);
}

$tick_color   = $is_dark ? '#94a3b8' : '#64748b';
$border_width = ( $layout === 'layout-7' ) ? 0 : 2;
$border_color = $is_dark ? '#0f172a' : '#ffffff';

$config = [
	'type' => $is_pie ? 'pie' : 'doughnut',
	'data' => [
		'labels'   => $labels,
		'datasets' => [
			[
				'data'            => $values,
				'backgroundColor' => $colors,
				'borderColor'     => $border_color,
				'borderWidth'     => $border_width,
				'hoverOffset'     => $is_pie ? 10 : 4,
				// Layout 10: exploded segments; Layout 7: flat, edge to edge.
				'offset'          => 'layout-10' === $layout ? 14 : 0,
			],
		],
	],
	'options' => [
		'responsive'          => true,
		'maintainAspectRatio' => false,
		'cutout'              => $cutout,
		'layout'              => [ 'padding' => 'layout-10' === $layout ? 16 : 0 ],
		'rotation'            => $is_half ? -90 : 0,
		'circumference'       => $is_half ? 180 : 360,
		'animation'           => [ 'duration' => $anim ],
		'plugins'             => [
			'legend' => [
				'display'  => $show_leg,
				// Layout 7 keys its flat pie from the side.
				'position' => 'layout-7' === $layout ? 'right' : 'bottom',
				'labels'   => [ 'color' => $tick_color, 'usePointStyle' => true, 'pointStyleWidth' => 10 ],
			],
		],
	],
];

$config_json    = wp_json_encode( $config );
$show_center_el = $layout === 'layout-6' && ( $center_text || $center_value );

?>
<div class="pdc-wrap <?php echo esc_attr( $layout ); ?>">
	<?php if ( $title ) : ?>
	<h4 class="pdc-chart-title"><?php echo esc_html( $title ); ?></h4>
	<?php endif; ?>
	<div class="pdc-chart-wrap" style="height:<?php echo esc_attr( $height ); ?>px; position:relative;">
		<?php if ( $show_center_el ) : ?>
		<div class="pdc-center-text" aria-hidden="true">
			<?php if ( $center_value ) : ?>
			<span class="pdc-center-value"><?php echo esc_html( $center_value ); ?></span>
			<?php endif; ?>
			<?php if ( $center_text ) : ?>
			<span class="pdc-center-label"><?php echo esc_html( $center_text ); ?></span>
			<?php endif; ?>
		</div>
		<?php endif; ?>
		<canvas data-raw-chart="pie-doughnut" data-chart="<?php echo esc_attr( $config_json ); ?>"></canvas>
	</div>
</div>
