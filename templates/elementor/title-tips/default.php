<?php
/**
 * Template: Title Tips (Tooltip) Widget
 *
 * @var string $layout
 * @var string $trigger_type
 * @var array  $items
 * @var string $display_mode
 */

$items        = $items ?? [];
$trigger      = $trigger_type ?? 'hover';
$mode         = $display_mode ?? 'inline';
$layout_cls   = esc_attr( $layout ?? 'layout-1' );
$cfg          = wp_json_encode( [ 'trigger' => $trigger ] );

$wrap_tag = 'block' === $mode ? 'div' : 'span';
?>
<div class="raw-addons-title-tips tt-wrap <?php echo $layout_cls; ?>" data-tt="<?php echo esc_attr( $cfg ); ?>">
	<<?php echo $wrap_tag; ?> class="tt-items">
		<?php foreach ( $items as $item ) :
			$trigger_text    = ! empty( $item['trigger_text'] ) ? esc_html( $item['trigger_text'] ) : '';
			$tooltip_content = ! empty( $item['tooltip_content'] ) ? esc_html( $item['tooltip_content'] ) : '';
			$has_icon        = ! empty( $item['tooltip_icon']['value'] );
			$accent          = ! empty( $item['accent_color'] ) ? ' style="--tt-accent:' . esc_attr( $item['accent_color'] ) . '"' : '';

			$icon_html = '';
			if ( $has_icon ) {
				ob_start();
				\Elementor\Icons_Manager::render_icon( $item['tooltip_icon'], [ 'aria-hidden' => 'true', 'class' => 'tt-box-icon' ] );
				$icon_html = ob_get_clean();
			}
		?>
			<span class="tt-trigger-wrap"<?php echo $accent; ?>>
				<span class="tt-trigger" role="button" tabindex="0" aria-describedby="tt-box-<?php echo esc_attr( $item['_id'] ); ?>">
					<?php echo $trigger_text; ?>
				</span>
				<span class="tt-box" id="tt-box-<?php echo esc_attr( $item['_id'] ); ?>" role="tooltip" aria-hidden="true">
					<?php if ( $icon_html ) : ?>
						<span class="tt-box-icon-wrap"><?php echo $icon_html; ?></span>
					<?php endif; ?>
					<span class="tt-box-text"><?php echo $tooltip_content; ?></span>
					<span class="tt-arrow" aria-hidden="true"></span>
				</span>
			</span>
		<?php endforeach; ?>
	</<?php echo $wrap_tag; ?>>
</div>
