<?php
/**
 * @var string $layout
 * @var string $api_key
 * @var string $lat
 * @var string $lng
 * @var array  $zoom
 * @var string $map_type
 * @var string $disable_ui
 * @var string $scrollwheel
 * @var string $custom_style_json
 * @var array  $markers
 */

defined( 'ABSPATH' ) || exit;

$layout      = $layout ?? 'layout-1';
$api_key     = $api_key ?? '';
$lat         = $lat ?? '40.7128';
$lng         = $lng ?? '-74.0060';
$zoom_val    = isset( $zoom['size'] ) ? (int) $zoom['size'] : 13;
$map_type    = $map_type ?? 'roadmap';
$disable_ui  = 'yes' === ( $disable_ui ?? '' );
$scrollwheel = 'yes' === ( $scrollwheel ?? '' );
$style_json  = $custom_style_json ?? '';
$markers     = (array) ( $markers ?? [] );

// Check for style override based on layout
$auto_style_json = '';
if ( 'layout-7' === $layout ) {
	$auto_style_json = '[{"elementType":"geometry","stylers":[{"color":"#212121"}]},{"elementType":"labels.icon","stylers":[{"visibility":"off"}]},{"elementType":"labels.text.fill","stylers":[{"color":"#757575"}]},{"elementType":"labels.text.stroke","stylers":[{"color":"#212121"}]},{"featureType":"road","elementType":"geometry","stylers":[{"color":"#424242"}]},{"featureType":"water","elementType":"geometry","stylers":[{"color":"#000000"}]}]';
} elseif ( 'layout-6' === $layout ) {
	$auto_style_json = '[{"featureType":"all","stylers":[{"saturation":-100}]}]';
} elseif ( 'layout-9' === $layout ) {
	$auto_style_json = '[{"featureType":"all","elementType":"labels.text.fill","stylers":[{"color":"#00f2fe"}]},{"elementType":"geometry","stylers":[{"color":"#0a0a2e"}]},{"featureType":"road","elementType":"geometry","stylers":[{"color":"#1a1a4e"}]},{"featureType":"water","elementType":"geometry","stylers":[{"color":"#000033"}]}]';
}

$final_style = $style_json ?: $auto_style_json;

$map_id = 'agm-' . uniqid();

// Build marker data for JS
$marker_data = [];
foreach ( $markers as $m ) {
	$marker_data[] = [
		'lat'   => (float) ( $m['marker_lat'] ?? 0 ),
		'lng'   => (float) ( $m['marker_lng'] ?? 0 ),
		'title' => $m['marker_title'] ?? '',
		'desc'  => $m['marker_description'] ?? '',
		'icon'  => $m['marker_icon']['url'] ?? '',
	];
}

$cfg = wp_json_encode( [
	'lat'        => (float) $lat,
	'lng'        => (float) $lng,
	'zoom'       => $zoom_val,
	'mapType'    => $map_type,
	'disableUI'  => $disable_ui,
	'scrollwheel'=> $scrollwheel,
	'style'      => $final_style ? json_decode( $final_style ) : null,
	'markers'    => $marker_data,
] );
?>
<div class="raw-addons-advanced-google-map <?php echo esc_attr( $layout ); ?>">

	<?php if ( 'layout-5' === $layout && ! empty( $marker_data[0] ) ) : ?>
	<div class="agm-info-panel">
		<div class="agm-info-icon">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
		</div>
		<div>
			<strong><?php echo esc_html( $marker_data[0]['title'] ); ?></strong>
			<?php if ( $marker_data[0]['desc'] ) : ?>
			<p><?php echo esc_html( $marker_data[0]['desc'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php endif; ?>

	<div class="agm-canvas"
		id="<?php echo esc_attr( $map_id ); ?>"
		data-agm="<?php echo esc_attr( $cfg ); ?>"
		aria-label="<?php esc_attr_e( 'Interactive Google Map', 'raw-addons' ); ?>"
		role="application"></div>

</div>

<?php if ( $api_key ) : ?>
<script>
(function() {
	var s = document.createElement('script');
	s.src = 'https://maps.googleapis.com/maps/api/js?key=<?php echo esc_js( $api_key ); ?>&callback=rawAddonsGoogleMapInit';
	s.async = true; s.defer = true;
	document.head.appendChild(s);
})();
</script>
<?php else : ?>
<p style="padding:16px;text-align:center;color:#ef4444;font-size:.85rem;"><?php esc_html_e( 'Google Maps API key is required. Set it in the widget settings.', 'raw-addons' ); ?></p>
<?php endif; ?>
