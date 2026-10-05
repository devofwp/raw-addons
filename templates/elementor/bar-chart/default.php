<?php
/**
 * Bar Chart template.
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

$default_colors = [ '#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899' ];
$dark_colors    = [ '#60a5fa', '#4ade80', '#fbbf24', '#f87171', '#a78bfa', '#22d3ee', '#f472b6' ];
$pastel_colors  = [ '#93c5fd', '#86efac', '#fde68a', '#fca5a5', '#c4b5fd', '#67e8f9', '#fbcfe8' ];
$neon_colors    = [ '#00f5ff', '#39ff14', '#ff6ec7', '#ff9f1c', '#bf5af2', '#30d158', '#ff453a' ];

$is_dark    = $layout === 'layout-5' || $layout === 'layout-10';
$is_pastel  = $layout === 'layout-6';
$is_neon    = $layout === 'layout-10';
$is_stacked = $layout === 'layout-4';
$is_horiz   = $layout === 'layout-2';
$no_grid    = $layout === 'layout-8';
$is_rounded = $layout === 'layout-7';
$is_outline = $layout === 'layout-9';
$is_grouped = $layout === 'layout-3';

$palette = $is_neon ? $neon_colors : ( $is_pastel ? $pastel_colors : ( $is_dark ? $dark_colors : $default_colors ) );

$chart_datasets = [];
foreach ( $datasets as $i => $ds ) {
	$color  = ! empty( $ds['ds_color'] ) ? $ds['ds_color'] : $palette[ $i % count( $palette ) ];
	$values = array_map( 'floatval', array_map( 'trim', explode( ',', $ds['ds_values'] ?? '' ) ) );
	$entry  = [
		'label' => $ds['ds_label'] ?? '',
		'data'  => $values,
	];
	if ( $is_outline ) {
		$entry['backgroundColor'] = 'rgba(0,0,0,0)';
		$entry['borderColor']     = $color;
		$entry['borderWidth']     = 2;
	} else {
		$entry['backgroundColor'] = $color;
		$entry['borderColor']     = $color;
		$entry['borderWidth']     = 0;
	}
	if ( $is_rounded ) {
		$entry['borderRadius'] = 12;
		$entry['borderSkipped'] = false;
	}
	if ( $is_stacked ) {
		$entry['stack'] = 'stack0';
	}
	if ( $is_neon ) {
		$entry['borderWidth'] = 0;
		// chart-widgets.js draws a glow in the dataset's colour.
		$entry['_neon'] = true;
	}
	if ( $is_grouped ) {
		// Slim bars with clear gaps between groups (Chart.js groups by
		// default, so without this Layout 3 rendered exactly like Layout 1).
		$entry['categoryPercentage'] = 0.6;
		$entry['barPercentage']      = 0.85;
		$entry['borderRadius']       = 4;
	}
	if ( $is_pastel ) {
		// Bars fade from the colour to a pale tint (chart-widgets.js builds
		// the gradient against the canvas).
		$entry['_gradientFill']  = true;
		$entry['_gradientColor'] = $color;
		$entry['_gradientStops'] = [ 0.95, 0.25 ];
		$entry['borderRadius']   = 6;
	}
	$chart_datasets[] = $entry;
}

$tick_color  = $is_dark ? '#94a3b8' : '#64748b';
$grid_color  = $is_dark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.07)';

$config = [
	'type' => 'bar',
	'data' => [
		'labels'   => $x_labels,
		'datasets' => $chart_datasets,
	],
	'options' => [
		'responsive'          => true,
		'maintainAspectRatio' => false,
		'indexAxis'           => $is_horiz ? 'y' : 'x',
		'animation'           => [ 'duration' => $anim ],
		'plugins'             => [
			'legend' => [
				'display'  => $show_leg,
				'position' => 'bottom',
				'labels'   => [ 'color' => $tick_color ],
			],
		],
		'scales' => [
			// "No grid" drops the gridlines and axis lines, not the axes:
			// hiding the axis also hid the category labels (L8 had no months).
			'x' => [
				'display' => true,
				'border'  => [ 'display' => ! $no_grid ],
				'stacked' => $is_stacked,
				'grid'    => [ 'display' => ( ! $no_grid && $is_horiz ), 'color' => $grid_color ],
				'ticks'   => [ 'color' => $tick_color ],
			],
			'y' => [
				'display' => true,
				'stacked' => $is_stacked,
				'grid'    => [ 'display' => ( $show_grid && ! $no_grid && ! $is_horiz ), 'color' => $grid_color ],
				'ticks'   => [ 'color' => $tick_color ],
				'border'  => [ 'display' => false ],
			],
		],
	],
];

$config_json = wp_json_encode( $config );

?>
<div class="bc-wrap <?php echo esc_attr( $layout ); ?>">
	<?php if ( $title ) : ?>
	<h4 class="bc-chart-title"><?php echo esc_html( $title ); ?></h4>
	<?php endif; ?>
	<div class="bc-chart-wrap" style="height:<?php echo esc_attr( $height ); ?>px; position:relative;">
		<canvas data-raw-chart="bar" data-chart="<?php echo esc_attr( $config_json ); ?>"></canvas>
	</div>
</div>
