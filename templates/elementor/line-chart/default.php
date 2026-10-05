<?php
/**
 * Line Chart template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout    = $settings['layout'] ?? 'layout-1';
$x_labels  = array_map( 'trim', explode( ',', $settings['x_labels'] ?? 'Jan, Feb, Mar' ) );
$datasets  = $settings['datasets'] ?? [];
$height    = max( 100, (int) ( $settings['chart_height'] ?? 350 ) );
$show_leg  = ( $settings['show_legend'] ?? 'yes' ) === 'yes';
$show_grid = ( $settings['show_grid'] ?? 'yes' ) === 'yes';
$anim      = max( 0, (int) ( $settings['animation_duration'] ?? 800 ) );
$title     = $settings['chart_title'] ?? '';

$default_colors = [ '#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4' ];
$dark_colors    = [ '#60a5fa', '#4ade80', '#fbbf24', '#f87171', '#a78bfa', '#22d3ee' ];
$pastel_colors  = [ '#93c5fd', '#86efac', '#fde68a', '#fca5a5', '#c4b5fd', '#67e8f9' ];
$neon_colors    = [ '#00f5ff', '#39ff14', '#ff6ec7', '#ff9f1c', '#bf5af2', '#30d158' ];

$is_dark    = $layout === 'layout-5';
$is_smooth  = in_array( $layout, [ 'layout-2', 'layout-3', 'layout-9' ], true );
$is_area    = in_array( $layout, [ 'layout-3', 'layout-9' ], true );
$is_dashed  = $layout === 'layout-6';
$is_stepped = $layout === 'layout-7';
$no_grid    = $layout === 'layout-8';
$pts_only   = $layout === 'layout-10';

$tension  = $is_smooth ? 0.4 : 0;
$palette  = $is_dark ? $dark_colors : $default_colors;

$chart_datasets = [];
foreach ( $datasets as $i => $ds ) {
	$color  = ! empty( $ds['ds_color'] ) ? $ds['ds_color'] : $palette[ $i % count( $palette ) ];
	$values = array_map( 'floatval', array_map( 'trim', explode( ',', $ds['ds_values'] ?? '' ) ) );

	// Build rgba from hex for fill
	$hex = ltrim( $color, '#' );
	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	$rgba_fill = "rgba({$r},{$g},{$b},0.18)";

	$entry = [
		'label'           => $ds['ds_label'] ?? '',
		'data'            => $values,
		'borderColor'     => $color,
		'backgroundColor' => $is_area ? $rgba_fill : 'transparent',
		'borderWidth'     => $pts_only ? 0 : 2,
		'tension'         => $tension,
		'fill'            => $is_area,
		'pointRadius'     => $pts_only ? 6 : 4,
		'pointBackgroundColor' => $color,
	];

	if ( 'layout-4' === $layout ) {
		// Comparison: heavier lines, a different marker per series and the
		// legend keyed by marker (it had no settings of its own = Layout 1).
		$point_styles         = [ 'circle', 'rectRounded', 'triangle', 'rectRot', 'star', 'crossRot' ];
		$entry['borderWidth'] = 3;
		$entry['pointRadius'] = 6;
		$entry['pointHoverRadius'] = 8;
		$entry['pointStyle']  = $point_styles[ $i % count( $point_styles ) ];
		$entry['pointBackgroundColor'] = '#fff';
		$entry['pointBorderWidth']     = 2;
		$entry['pointBorderColor']     = $color;
	}

	if ( $is_dashed ) {
		$entry['borderDash'] = [ 6, 4 ];
	}
	if ( $is_stepped ) {
		$entry['stepped'] = true;
		$entry['tension'] = 0;
	}
	if ( $layout === 'layout-9' ) {
		// Gradient flag for JS to handle
		$entry['_gradientFill'] = true;
		$entry['_gradientColor'] = $color;
	}

	$chart_datasets[] = $entry;
}

$tick_color = $is_dark ? '#94a3b8' : '#64748b';
$grid_color = $is_dark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.07)';

$config = [
	'type' => 'line',
	'data' => [
		'labels'   => $x_labels,
		'datasets' => $chart_datasets,
	],
	'options' => [
		'responsive'          => true,
		'maintainAspectRatio' => false,
		'animation'           => [ 'duration' => $anim ],
		'interaction'         => [ 'mode' => 'index', 'intersect' => false ],
		'plugins'             => [
			'legend' => [
				'display'  => $show_leg,
				'position' => 'layout-4' === $layout ? 'top' : 'bottom',
				'labels'   => [ 'color' => $tick_color, 'usePointStyle' => in_array( $layout, [ 'layout-4', 'layout-10' ], true ) ],
			],
		],
		'scales' => [
			'x' => [
				'display' => true,
				'grid'    => [ 'display' => false ],
				'ticks'   => [ 'color' => $tick_color ],
			],
			// "No grid" drops gridlines and the axis line, not the value labels.
			'y' => [
				'display' => true,
				'grid'    => [ 'display' => ( $show_grid && ! $no_grid ), 'color' => $grid_color ],
				'ticks'   => [ 'color' => $tick_color ],
				'border'  => [ 'display' => false ],
			],
		],
	],
];

$config_json = wp_json_encode( $config );

?>
<div class="lc-wrap <?php echo esc_attr( $layout ); ?>">
	<?php if ( $title ) : ?>
	<h4 class="lc-chart-title"><?php echo esc_html( $title ); ?></h4>
	<?php endif; ?>
	<div class="lc-chart-wrap" style="height:<?php echo esc_attr( $height ); ?>px; position:relative;">
		<canvas data-raw-chart="line" data-chart="<?php echo esc_attr( $config_json ); ?>"></canvas>
	</div>
</div>
