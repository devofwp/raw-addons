<?php
/**
 * @var string $layout
 * @var string $toc_title
 * @var string $collapsible
 * @var string $collapsed_by_default
 * @var string $_toc_cfg  JSON config for JS
 */

defined( 'ABSPATH' ) || exit;

$layout      = $layout ?? 'layout-1';
$toc_title   = $toc_title ?? 'Table of Contents';
// Style 10 is the collapsible style, so it always gets the toggle.
$collapsible = 'layout-10' === $layout ? 'yes' : ( $collapsible ?? '' );
$collapsed   = 'yes' === ( $collapsed_by_default ?? '' );
$cfg         = $_toc_cfg ?? '{}';

$wrapper_classes = 'raw-addons-toc ' . esc_attr( $layout );
if ( 'yes' === $collapsible ) {
	$wrapper_classes .= ' toc-collapsible';
}
if ( $collapsed ) {
	$wrapper_classes .= ' toc-collapsed';
}
?>
<div class="<?php echo esc_attr( $wrapper_classes ); ?>" data-toc="<?php echo esc_attr( $cfg ); ?>">

	<div class="toc-header">
		<?php if ( $toc_title ) : ?>
		<span class="toc-title"><?php echo esc_html( $toc_title ); ?></span>
		<?php endif; ?>

		<?php if ( 'yes' === $collapsible ) : ?>
		<button class="toc-toggle" aria-expanded="<?php echo $collapsed ? 'false' : 'true'; ?>" aria-label="<?php esc_attr_e( 'Toggle table of contents', 'raw-addons' ); ?>">
			<svg class="toc-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true">
				<polyline points="6 9 12 15 18 9"/>
			</svg>
		</button>
		<?php endif; ?>
	</div>

	<nav class="toc-list-wrap" <?php if ( $collapsed ) echo 'hidden'; ?> aria-label="<?php esc_attr_e( 'Page contents', 'raw-addons' ); ?>">
		<ol class="toc-list">
			<!-- JS builds list items here -->
		</ol>
	</nav>

</div>
