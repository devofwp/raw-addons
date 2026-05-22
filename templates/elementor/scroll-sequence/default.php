<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$layout        = ! empty( $layout ) ? $layout : 'layout-1';
$frames        = ! empty( $frames ) ? $frames : [];
$scroll_h      = ! empty( $scroll_height['size'] ) ? (int) $scroll_height['size'] : 300;
$show_progress = ! empty( $show_progress ) && 'yes' === $show_progress;
$show_counter  = ! empty( $show_counter ) && 'yes' === $show_counter;
$widget_id     = ! empty( $_widget_id ) ? $_widget_id : uniqid( 'ssq-' );

$frame_count = count( $frames );

$cfg = wp_json_encode( [
	'layout'       => $layout,
	'frameCount'   => $frame_count,
	'scrollHeight' => $scroll_h,
] );
?>
<div class="ssq-outer <?php echo esc_attr( $layout ); ?>"
	data-ssq="<?php echo esc_attr( $cfg ); ?>"
	id="ssq-<?php echo esc_attr( $widget_id ); ?>"
	style="height:<?php echo esc_attr( $scroll_h ); ?>vh">

	<div class="ssq-sticky">

		<?php if ( $show_progress || $layout === 'layout-10' ) : ?>
			<div class="ssq-progress-wrap">
				<div class="ssq-progress-bar"></div>
			</div>
		<?php endif; ?>

		<?php if ( $show_counter || in_array( $layout, [ 'layout-9', 'layout-10' ], true ) ) : ?>
			<div class="ssq-counter">
				<span class="ssq-current">1</span>
				<span class="ssq-sep">/</span>
				<span class="ssq-total"><?php echo esc_html( $frame_count ); ?></span>
			</div>
		<?php endif; ?>

		<?php foreach ( $frames as $idx => $frame ) :
			$img_url = $frame['image']['url'] ?? '';
			$caption = ! empty( $frame['caption'] ) ? $frame['caption'] : '';
			$active  = 0 === $idx ? ' is-active' : '';
		?>
			<div class="ssq-frame<?php echo esc_attr( $active ); ?>" data-ssq-idx="<?php echo esc_attr( $idx ); ?>">
				<?php if ( $img_url ) : ?>
					<img src="<?php echo esc_url( $img_url ); ?>"
						alt="<?php echo esc_attr( $caption ); ?>"
						loading="<?php echo 0 === $idx ? 'eager' : 'lazy'; ?>">
				<?php endif; ?>

				<?php if ( $caption && in_array( $layout, [ 'layout-9', 'layout-10' ], true ) ) : ?>
					<div class="ssq-caption"><?php echo esc_html( $caption ); ?></div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

	</div><!-- .ssq-sticky -->
</div><!-- .ssq-outer -->
