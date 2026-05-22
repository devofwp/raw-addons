<?php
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

$items         = $items ?? [];
$layout_cls    = esc_attr( $layout ?? 'layout-1' );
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

// Duplicate items for seamless loop
$items_html = $build_items( $items );
$items_html_dup = $items_html; // second copy for seamless infinite
?>
<div class="raw-addons-text-scroll ts-wrap <?php echo $layout_cls; echo $pause_cls; ?>"
	style="--ts-speed:<?php echo round( $speed_val, 2 ); ?>s"
	<?php echo $pause ? 'data-ts-pause="1"' : ''; ?>>

	<?php if ( $is_news ) : ?>
		<?php if ( ! empty( $ticker_label ) ) : ?>
			<span class="ts-news-label" aria-label="<?php esc_attr_e( 'Category', 'raw-addons' ); ?>"><?php echo esc_html( $ticker_label ); ?></span>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( $is_dual ) : ?>
		<?php /* Two rows scrolling opposite directions */ ?>
		<div class="ts-row ts-row-fwd" aria-hidden="true">
			<div class="ts-inner"><?php echo $items_html; ?></div>
			<div class="ts-inner" aria-hidden="true"><?php echo $items_html_dup; ?></div>
		</div>
		<div class="ts-row ts-row-rev" aria-hidden="true">
			<div class="ts-inner"><?php echo $items_html; ?></div>
			<div class="ts-inner" aria-hidden="true"><?php echo $items_html_dup; ?></div>
		</div>
	<?php else : ?>
		<div class="ts-track <?php echo $is_reverse ? 'ts-reverse' : ''; ?> <?php echo $is_vertical ? 'ts-vertical' : ''; ?>">
			<div class="ts-inner"><?php echo $items_html; ?></div>
			<div class="ts-inner" aria-hidden="true"><?php echo $items_html_dup; ?></div>
		</div>
	<?php endif; ?>

</div>
