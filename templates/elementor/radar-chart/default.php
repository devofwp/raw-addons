<?php
/**
 * Radar Chart template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout   = $settings['layout'] ?? 'layout-1';
$axes     = array_map( 'trim', explode( ',', $settings['axes'] ?? 'A, B, C, D, E' ) );
$datasets = $settings['datasets'] ?? [];
$height   = max( 150, (int) ( $settings['chart_height'] ?? 380 ) );
$show_leg = ( $settings['show_legend'] ?? 'yes' ) === 'yes';
$anim     = max( 0, (int) ( $settings['animation_duration'] ?? 800 ) );
$title    = $settings['chart_title'] ?? '';

$default_colors = [ '#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6' ];
$dark_colors    = [ '#60a5fa', '#4ade80', '#fbbf24', '#f87171', '#a78bfa' ];
$pastel_colors  = [ '#93c5fd', '#86efac', '#fde68a', '#fca5a5', '#c4b5fd' ];
$neon_colors    = [ '#00f5ff', '#39ff14', '#ff6ec7', '#ff9f1c', '#bf5af2' ];

$is_dark    = $layout === 'layout-2';
$is_pastel  = $layout === 'layout-5';
$is_neon    = $layout === 'layout-9';
$is_minimal = $layout === 'layout-6';
$big_fill   = in_array( $layout, [ 'layout-3', 'layout-10' ], true );

$palette = $is_neon ? $neon_colors : ( $is_pastel ? $pastel_colors : ( $is_dark ? $dark_colors : $default_colors ) );

$chart_datasets = [];
foreach ( $datasets as $i => $ds ) {
	$color  = ! empty( $ds['ds_color'] ) ? $ds['ds_color'] : $palette[ $i % count( $palette ) ];
	$values = array_map( 'floatval', array_map( 'trim', explode( ',', $ds['ds_values'] ?? '' ) ) );

	$hex = ltrim( $color, '#' );
	if ( strlen( $hex ) === 3 ) { $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2]; }
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	// Pastel tints the colour in use (per-dataset colours skipped the
	// palette, so Layout 5 rendered like Layout 1).
	if ( $is_pastel ) {
		$r = (int) round( $r + ( 255 - $r ) * 0.45 );
		$g = (int) round( $g + ( 255 - $g ) * 0.45 );
		$b = (int) round( $b + ( 255 - $b ) * 0.45 );
		$color = sprintf( '#%02x%02x%02x', $r, $g, $b );
	}
	$fill_alpha = $big_fill ? 0.35 : 0.15;
	$rgba_fill  = "rgba({$r},{$g},{$b},{$fill_alpha})";

	$entry = [
		'label'           => $ds['ds_label'] ?? '',
		'data'            => $values,
		'borderColor'     => $color,
		'backgroundColor' => $is_minimal ? 'transparent' : $rgba_fill,
		'borderWidth'     => $is_neon ? 2 : 2,
		'pointBackgroundColor' => $color,
		'pointRadius'          => in_array( $layout, [ 'layout-9', 'layout-10' ], true ) ? 5 : 3,
	];
	if ( $is_neon ) {
		$entry['_neon'] = true; // chart-widgets.js draws the glow
	}
	if ( 'layout-4' === $layout ) {
		// Multi-dataset: a marker and dash pattern per series so overlapping
		// shapes stay tellable apart (it had no settings of its own = L1).
		$styles               = [ 'circle', 'rectRounded', 'triangle', 'rectRot', 'star' ];
		$entry['pointStyle']  = $styles[ $i % count( $styles ) ];
		$entry['pointRadius'] = 5;
		$entry['pointBackgroundColor'] = '#fff';
		$entry['pointBorderColor']     = $color;
		$entry['pointBorderWidth']     = 2;
		$entry['backgroundColor']      = 'rgba(0,0,0,0)';
		if ( $i % 2 ) {
			$entry['borderDash'] = [ 6, 4 ];
		}
	}
	$chart_datasets[] = $entry;
}

$is_dark_bg   = $is_dark || $is_neon;
$tick_color   = $is_dark_bg ? '#94a3b8' : '#64748b';
$grid_color   = $is_dark_bg ? 'rgba(255,255,255,0.12)' : 'rgba(0,0,0,0.09)';
$label_color  = $is_dark_bg ? '#e2e8f0' : '#334155';

$config = [
	'type' => 'radar',
	'data' => [
		'labels'   => $axes,
		'datasets' => $chart_datasets,
	],
	'options' => [
		'responsive'          => true,
		'maintainAspectRatio' => false,
		'animation'           => [ 'duration' => $anim ],
		'plugins'             => [
			'legend' => [
				'display'  => $show_leg,
				'position' => 'bottom',
				'labels'   => [ 'color' => $tick_color, 'usePointStyle' => 'layout-4' === $layout ],
			],
		],
		'scales' => [
			'r' => [
				// Layout 10: a circular web (it was Layout 3 with bigger points).
				'grid'        => [ 'color' => $grid_color, 'circular' => 'layout-10' === $layout ],
				'angleLines'  => [ 'color' => $grid_color ],
				'ticks'       => [ 'display' => ! $is_minimal, 'color' => $tick_color, 'backdropColor' => 'transparent' ],
				'pointLabels' => [ 'color' => $label_color, 'font' => [ 'size' => 12 ] ],
			],
		],
	],
];

// Large means large.
if ( 'layout-7' === $layout ) {
	$height = (int) round( $height * 1.4 );
}

$config_json = wp_json_encode( $config );

?>
<div class="rdc-wrap <?php echo esc_attr( $layout ); ?>">
	<?php if ( $title ) : ?>
	<h4 class="rdc-chart-title"><?php echo esc_html( $title ); ?></h4>
	<?php endif; ?>
	<div class="rdc-chart-wrap" style="height:<?php echo esc_attr( $height ); ?>px; position:relative;">
		<canvas data-raw-chart="radar" data-chart="<?php echo esc_attr( $config_json ); ?>"></canvas>
	</div>
</div>
