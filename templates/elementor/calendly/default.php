<?php
/**
 * @var string $layout
 * @var string $calendly_url
 * @var string $header_title
 * @var string $header_subtitle
 * @var string $hide_event_type
 * @var string $hide_gdpr_banner
 * @var string $primary_color
 */

defined( 'ABSPATH' ) || exit;

$layout          = $layout ?? 'layout-1';
$calendly_url    = $calendly_url ?? '';
$header_title    = $header_title ?? '';
$header_subtitle = $header_subtitle ?? '';
$hide_event      = $hide_event_type ?? '';
$hide_gdpr       = $hide_gdpr_banner ?? '';
$primary_color   = $primary_color ?? '';

if ( ! $calendly_url ) {
	if ( isset( $_GET['action'] ) && 'elementor' === $_GET['action'] ) {
		echo '<div class="raw-addons-calendly ' . esc_attr( $layout ) . '"><p style="padding:20px;text-align:center;color:#9ca3af;">' . esc_html__( 'Enter your Calendly URL in the widget settings.', 'raw-addons' ) . '</p></div>';
	}
	return;
}

// Build Calendly embed URL with query params
$params = [];
if ( $hide_event ) $params['hide_event_type_details'] = 1;
if ( $hide_gdpr )  $params['hide_gdpr_banner'] = 1;
if ( $primary_color ) $params['primary_color'] = ltrim( $primary_color, '#' );

$embed_url = esc_url( add_query_arg( $params, rtrim( $calendly_url, '/' ) ) );
?>
<div class="raw-addons-calendly <?php echo esc_attr( $layout ); ?>">

	<?php if ( $header_title && 'layout-5' === $layout ) : ?>
	<div class="cly-header">
		<h3 class="cly-header-title"><?php echo esc_html( $header_title ); ?></h3>
		<?php if ( $header_subtitle ) : ?>
		<p class="cly-header-subtitle"><?php echo esc_html( $header_subtitle ); ?></p>
		<?php endif; ?>
	</div>
	<?php endif; ?>

	<div class="cly-embed-wrap">
		<div class="calendly-inline-widget cly-frame"
			data-url="<?php echo $embed_url; ?>"
			style="min-width:320px;"></div>
	</div>

</div>
<script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
