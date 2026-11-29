<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @var string $layout
 * @var string $pdf_url
 * @var string $viewer_engine
 * @var string $title
 * @var string $show_download
 * @var string $download_text
 */

defined( 'ABSPATH' ) || exit;

$layout         = $layout ?? 'layout-1';
$pdf_url        = $pdf_url ?? '';
$viewer_engine  = $viewer_engine ?? 'browser';
$title          = $title ?? '';
$show_download  = $show_download ?? '';
$download_text  = $download_text ?? 'Download PDF';

if ( ! $pdf_url ) {
	if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
		echo '<div class="raw-addons-pdf-viewer ' . esc_attr( $layout ) . '"><p style="padding:20px;text-align:center;color:#9ca3af;">' . esc_html__( 'Enter a PDF URL in the widget settings.', 'raw-addons' ) . '</p></div>';
	}
	return;
}

// Build embed URL based on engine
if ( 'google' === $viewer_engine ) {
	$embed_src = 'https://docs.google.com/viewer?url=' . rawurlencode( $pdf_url ) . '&embedded=true';
} elseif ( 'office' === $viewer_engine ) {
	$embed_src = 'https://view.officeapps.live.com/op/embed.aspx?src=' . rawurlencode( $pdf_url );
} else {
	$embed_src = $pdf_url;
}
?>
<div class="raw-addons-pdf-viewer <?php echo esc_attr( $layout ); ?>">

	<?php if ( $title && 'layout-5' === $layout ) : ?>
	<div class="pv-title-bar">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
		<span><?php echo esc_html( $title ); ?></span>
	</div>
	<?php endif; ?>

	<iframe
		class="pv-frame"
		src="<?php echo esc_url( $embed_src ); ?>"
		title="<?php echo $title ? esc_attr( $title ) : esc_attr__( 'PDF Document', 'raw-addons' ); ?>"
		frameborder="0"
		allowfullscreen
		loading="lazy"></iframe>

	<?php if ( 'yes' === $show_download ) : ?>
	<div class="pv-footer">
		<a class="pv-download-btn" href="<?php echo esc_url( $pdf_url ); ?>" download target="_blank" rel="noopener noreferrer">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
			<?php echo esc_html( $download_text ); ?>
		</a>
	</div>
	<?php endif; ?>
</div>
