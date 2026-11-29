<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Text Scroll Widget
 *
 * @var string $layout
 * @var array  $items
 * @var string $ticker_label
 * @var array  $speed
 * @var string $pause_on_hover
 * @var array  $gap
 */

defined( 'ABSPATH' ) || exit;

$items         = $items ?? [];
$layout_cls    = $layout ?? 'layout-1';
$speed_val     = isset( $speed['size'] ) ? (float) $speed['size'] : 20;
$pause         = 'yes' === ( $pause_on_hover ?? 'yes' );
$is_reverse    = 'layout-2' === $layout;
$is_vertical   = 'layout-3' === $layout;
$is_dual       = 'layout-5' === $layout;
$is_news       = 'layout-10' === $layout;

$pause_cls = $pause ? ' ts-pause-hover' : '';

$build_items = function( $items, $extra_cls = '' ) {
	$html = '';
	foreach ( $items as $item ) {
		$text      = ! empty( $item['text'] ) ? esc_html( $item['text'] ) : '';
		$has_icon  = ! empty( $item['icon']['value'] );
		$custom_color = ! empty( $item['item_color'] ) ? ' style="color:' . esc_attr( $item['item_color'] ) . '"' : '';

		$icon_html = '';
		if ( $has_icon ) {
			ob_start();
			\Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true', 'class' => 'ts-item-icon' ] );
			$icon_html = ob_get_clean();
		}

		$html .= '<span class="ts-item' . esc_attr( $extra_cls ) . '"' . $custom_color . '>';
		if ( $icon_html ) {
			$html .= '<span class="ts-item-icon-wrap" aria-hidden="true">' . $icon_html . '</span>';
		}
		$html .= '<span class="ts-item-text">' . $text . '</span>';
		$html .= '</span>';
	}
	return $html;
};

// Each copy must be wider than the widget or the loop shows an empty band,
// so short lists are repeated to at least 12 items per copy.
$repeat     = $items ? (int) ceil( 12 / count( $items ) ) : 1;
$items_html = str_repeat( $build_items( $items ), $repeat );
$items_html_dup = $items_html; // second copy for seamless infinite
?>
<div class="raw-addons-text-scroll ts-wrap <?php echo esc_attr( $layout_cls ); echo esc_attr( $pause_cls ); ?>"
	style="--ts-speed:<?php echo esc_attr( round( $speed_val * $repeat, 2 ) ); /* Speed is per list, not per repeated copy. */ ?>s"
	<?php echo $pause ? 'data-ts-pause="1"' : ''; ?>>

	<?php if ( $is_news ) : ?>
		<?php if ( ! empty( $ticker_label ) ) : ?>
			<span class="ts-news-label" aria-label="<?php esc_attr_e( 'Category', 'raw-addons' ); ?>"><?php echo esc_html( $ticker_label ); ?></span>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( $is_dual ) : ?>
		<?php /* Two rows scrolling opposite directions */ ?>
		<div class="ts-row ts-row-fwd" aria-hidden="true">
			<div class="ts-inner"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_html()/esc_attr() parts plus Elementor icon markup; kses would strip uploaded SVG icons. ?></div>
			<div class="ts-inner" aria-hidden="true"><?php echo $items_html_dup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_html()/esc_attr() parts plus Elementor icon markup; kses would strip uploaded SVG icons. ?></div>
		</div>
		<div class="ts-row ts-row-rev" aria-hidden="true">
			<div class="ts-inner"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_html()/esc_attr() parts plus Elementor icon markup; kses would strip uploaded SVG icons. ?></div>
			<div class="ts-inner" aria-hidden="true"><?php echo $items_html_dup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_html()/esc_attr() parts plus Elementor icon markup; kses would strip uploaded SVG icons. ?></div>
		</div>
	<?php else : ?>
		<?php for ( $row = 0, $rows = 'layout-9' === $layout ? 2 : 1; $row < $rows; $row++ ) : // Style 9 stacks two rows ?>
		<div class="ts-track <?php echo $is_reverse ? 'ts-reverse' : ''; ?> <?php echo $is_vertical ? 'ts-vertical' : ''; ?>"<?php echo $row ? ' aria-hidden="true"' : ''; ?>>
			<div class="ts-inner"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_html()/esc_attr() parts plus Elementor icon markup; kses would strip uploaded SVG icons. ?></div>
			<div class="ts-inner" aria-hidden="true"><?php echo $items_html_dup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in $build_items from esc_html()/esc_attr() parts plus Elementor icon markup; kses would strip uploaded SVG icons. ?></div>
		</div>
		<?php endfor; ?>
	<?php endif; ?>

</div>
