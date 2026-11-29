<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Scrolling Image Widget
 *
 * @var string $layout
 * @var array  $images
 * @var string $direction
 * @var array  $speed
 * @var string $pause_on_hover
 */

defined( 'ABSPATH' ) || exit;

$images     = $images ?? [];
$layout_cls = $layout ?? 'layout-1';
$speed_val  = isset( $speed['size'] ) ? (float) $speed['size'] : 25;
$pause      = 'yes' === ( $pause_on_hover ?? 'yes' );
$direction  = $direction ?? 'left';
$is_dual    = 'layout-9' === $layout;
$is_vert    = 'layout-10' === $layout || 'up' === $direction;
$is_reverse = 'right' === $direction;
$pause_cls  = $pause ? ' si-pause-hover' : '';

$build_items = function( $images ) {
	$html = '';
	foreach ( $images as $item ) {
		$img_url = ! empty( $item['image']['url'] ) ? esc_url( $item['image']['url'] ) : '';
		$alt     = ! empty( $item['alt'] ) ? esc_attr( $item['alt'] ) : '';
		$caption = ! empty( $item['caption'] ) ? esc_html( $item['caption'] ) : '';
		$link    = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '';
		$target  = ! empty( $item['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';

		if ( ! $img_url ) {
			continue;
		}

		$html .= '<div class="si-item">';
		if ( $link ) {
			$html .= '<a href="' . $link . '"' . $target . ' class="si-img-link">';
		}
		$html .= '<img src="' . $img_url . '" alt="' . $alt . '" loading="lazy">';
		if ( $caption ) {
			$html .= '<span class="si-caption">' . $caption . '</span>';
		}
		if ( $link ) {
			$html .= '</a>';
		}
		$html .= '</div>';
	}
	return $html;
};

$items_html = $build_items( $images );

// Each .si-inner is one copy of the loop and must be wider (or taller) than
// the visible window, or the loop shows an empty band. Repeat short lists to
// at least 12 items per copy, and scale the duration so the speed holds.
$count  = count( array_filter( $images, function( $item ) {
	return ! empty( $item['image']['url'] );
} ) );
$repeat = $count ? (int) ceil( 12 / $count ) : 1;
if ( $repeat > 1 ) {
	$items_html = str_repeat( $items_html, $repeat );
	$speed_val *= $repeat;
}
$vert_cls = ( $is_vert && ! $is_dual ) ? ' si-is-vertical' : '';
?>
<div class="raw-addons-scrolling-image si-wrap <?php echo esc_attr( $layout_cls ); echo esc_attr( $pause_cls ); echo esc_attr( $vert_cls ); ?>"
	style="--si-speed:<?php echo esc_attr( round( $speed_val, 2 ) ); ?>s"
	<?php echo $pause ? 'data-si-pause="1"' : ''; ?>>

	<?php if ( $is_dual ) : ?>
		<div class="si-row si-row-fwd">
			<div class="si-inner"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_url()/esc_attr()/esc_html() parts; wp_kses would re-encode &#038; in URLs. ?></div>
			<div class="si-inner" aria-hidden="true"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_url()/esc_attr()/esc_html() parts; wp_kses would re-encode &#038; in URLs. ?></div>
		</div>
		<div class="si-row si-row-rev">
			<div class="si-inner"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_url()/esc_attr()/esc_html() parts; wp_kses would re-encode &#038; in URLs. ?></div>
			<div class="si-inner" aria-hidden="true"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_url()/esc_attr()/esc_html() parts; wp_kses would re-encode &#038; in URLs. ?></div>
		</div>
	<?php else : ?>
		<div class="si-track <?php echo $is_reverse ? 'si-reverse' : ''; ?> <?php echo $is_vert ? 'si-vertical' : ''; ?>">
			<div class="si-inner"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_url()/esc_attr()/esc_html() parts; wp_kses would re-encode &#038; in URLs. ?></div>
			<div class="si-inner" aria-hidden="true"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_url()/esc_attr()/esc_html() parts; wp_kses would re-encode &#038; in URLs. ?></div>
		</div>
	<?php endif; ?>

</div>
