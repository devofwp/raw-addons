<?php
/**
 * Polar Area Chart template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout   = $settings['layout'] ?? 'layout-1';
$segments = $settings['segments'] ?? [];
$height   = max( 100, (int) ( $settings['chart_height'] ?? 380 ) );
$show_leg = ( $settings['show_legend'] ?? 'yes' ) === 'yes';
$anim     = max( 0, (int) ( $settings['animation_duration'] ?? 800 ) );
$title    = $settings['chart_title'] ?? '';

$default_colors = [ '#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4' ];
$dark_colors    = [ '#60a5fa', '#4ade80', '#fbbf24', '#f87171', '#a78bfa', '#22d3ee' ];
$pastel_colors  = [ '#93c5fd', '#86efac', '#fde68a', '#fca5a5', '#c4b5fd', '#67e8f9' ];
$vivid_colors   = [ '#2563eb', '#16a34a', '#d97706', '#dc2626', '#7c3aed', '#0891b2' ];
$mono_colors    = [ '#64748b', '#94a3b8', '#475569', '#334155', '#cbd5e1', '#0f172a' ];

$is_dark   = $layout === 'layout-2';
$is_pastel = $layout === 'layout-3';
$is_vivid  = $layout === 'layout-6';
$is_mono   = $layout === 'layout-7';
$is_semi   = $layout === 'layout-10';

if ( $is_mono )   { $palette = $mono_colors; }
elseif ( $is_vivid ) { $palette = $vivid_colors; }
elseif ( $is_dark )  { $palette = $dark_colors; }
elseif ( $is_pastel ) { $palette = $pastel_colors; }
else              { $palette = $default_colors; }

$labels = [];
$values = [];
$colors = [];
$solid  = [];

foreach ( $segments as $i => $seg ) {
	$labels[] = $seg['seg_label'] ?? '';
	$values[] = floatval( $seg['seg_value'] ?? 0 );
	$raw_color = ! empty( $seg['seg_color'] ) ? $seg['seg_color'] : $palette[ $i % count( $palette ) ];

	// Pastel and Outlined work from whatever colour is in use: with
	// per-segment colours set the palettes were skipped, so these layouts
	// rendered exactly like Layout 1.
	$hex6 = ltrim( $raw_color, '#' );
	if ( strlen( $hex6 ) === 3 ) { $hex6 = $hex6[0].$hex6[0].$hex6[1].$hex6[1].$hex6[2].$hex6[2]; }
	$rgb = ( 6 === strlen( $hex6 ) && ctype_xdigit( $hex6 ) ) ? [ hexdec( substr( $hex6, 0, 2 ) ), hexdec( substr( $hex6, 2, 2 ) ), hexdec( substr( $hex6, 4, 2 ) ) ] : null;
	if ( $rgb && $is_pastel ) {
		$raw_color = sprintf( '#%02x%02x%02x', ...array_map( function ( $c ) { return (int) round( $c + ( 255 - $c ) * 0.5 ); }, $rgb ) );
	}
	$solid[] = $raw_color;
	if ( $rgb && $layout === 'layout-4' ) {
		$colors[] = "rgba({$rgb[0]},{$rgb[1]},{$rgb[2]},0.18)";
		continue;
	}

	if ( $is_semi ) {
		$hex = ltrim( $raw_color, '#' );
		if ( strlen( $hex ) === 3 ) { $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2]; }
		$r = hexdec( substr( $hex, 0, 2 ) );
		$g = hexdec( substr( $hex, 2, 2 ) );
		$b = hexdec( substr( $hex, 4, 2 ) );
		$colors[] = "rgba({$r},{$g},{$b},0.6)";
	} else {
		$colors[] = $raw_color;
	}
}

$is_outlined  = $layout === 'layout-4';
$tick_color   = $is_dark ? '#94a3b8' : '#64748b';
$grid_color   = $is_dark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.07)';
$no_grid      = $layout === 'layout-5';
// Outlined: a tinted fill with a solid edge (the edge was the fill colour,
// so it never showed). Vivid: segments split by white seams.
$border_width = $is_outlined ? 2 : ( $is_vivid ? 3 : 0 );
$border_color = $is_outlined ? $solid : ( $is_vivid ? '#ffffff' : 'transparent' );
// Large means large.
if ( 'layout-8' === $layout ) {
	$height = (int) round( $height * 1.4 );
}

$config = [
	'type' => 'polarArea',
	'data' => [
		'labels'   => $labels,
		'datasets' => [
			[
				'data'            => $values,
				'backgroundColor' => $colors,
				'borderColor'     => $border_color,
				'borderWidth'     => $border_width,
			],
		],
	],
	'options' => [
		'responsive'          => true,
		'maintainAspectRatio' => false,
		'animation'           => [ 'duration' => $anim ],
		'plugins'             => [
			'legend' => [
				'display'  => $show_leg,
				'position' => 'bottom',
				'labels'   => [ 'color' => $tick_color, 'usePointStyle' => true ],
			],
		],
		'scales' => [
			'r' => [
				'display'    => ! $no_grid,
				// Chart.js backs radial tick labels with a white box by default —
				// glaring on the dark layout; the grid rings already carry them.
				'ticks'      => [ 'display' => ! $no_grid, 'color' => $tick_color, 'backdropColor' => 'transparent' ],
				'grid'       => [ 'display' => ! $no_grid, 'color' => $grid_color ],
				'pointLabels'=> [ 'display' => false ],
			],
		],
	],
];

$config_json = wp_json_encode( $config );

?>
<div class="pac-wrap <?php echo esc_attr( $layout ); ?>">
	<?php if ( $title ) : ?>
	<h4 class="pac-chart-title"><?php echo esc_html( $title ); ?></h4>
	<?php endif; ?>
	<div class="pac-chart-wrap" style="height:<?php echo esc_attr( $height ); ?>px; position:relative;">
		<canvas data-raw-chart="polar-area" data-chart="<?php echo esc_attr( $config_json ); ?>"></canvas>
	</div>
</div>
