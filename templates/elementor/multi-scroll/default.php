<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$layout       = ! empty( $layout ) ? $layout : 'layout-1';
$left_items   = ! empty( $left_items ) ? $left_items : [];
$right_items  = ! empty( $right_items ) ? $right_items : [];
$panel_h      = ! empty( $panel_height['size'] ) ? (int) $panel_height['size'] : 100;
$left_w       = ! empty( $left_width['size'] ) ? (int) $left_width['size'] : 50;
$sp_left      = ! empty( $speed_left['size'] ) ? $speed_left['size'] / 100 : 0.6;
$sp_right     = ! empty( $speed_right['size'] ) ? $speed_right['size'] / 100 : 1.0;
$widget_id    = ! empty( $_widget_id ) ? $_widget_id : uniqid( 'ms-' );

$cfg = wp_json_encode( [
	'layout'   => $layout,
	'spLeft'   => (float) $sp_left,
	'spRight'  => (float) $sp_right,
	'panelH'   => $panel_h,
] );

$count = max( count( $left_items ), count( $right_items ) );
?>
<div class="ms-wrap <?php echo esc_attr( $layout ); ?>"
	data-ms="<?php echo esc_attr( $cfg ); ?>"
	id="ms-<?php echo esc_attr( $widget_id ); ?>"
	style="--ms-left-w:<?php echo esc_attr( $left_w ); ?>%; --ms-count:<?php echo (int) max( 1, $count ); ?>">

	<?php if ( $layout === 'layout-8' ) : /* Three columns — left / mid / right */ ?>

		<div class="ms-panel ms-panel-left">
			<?php foreach ( $left_items as $item ) : ?>
				<div class="ms-section" style="background-color:<?php echo esc_attr( $item['bg_color'] ?? '#f8fafc' ); ?>">
					<?php echo wp_kses_post( $item['content'] ?? '' ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="ms-panel ms-panel-mid">
			<?php foreach ( $left_items as $i => $item ) : ?>
				<?php $ri = $right_items[ $i ] ?? []; ?>
				<div class="ms-section" style="background-color:<?php echo esc_attr( $item['bg_color'] ?? '#e2e8f0' ); ?>">
					<?php if ( ! empty( $item['title'] ) ) : ?>
						<h3 class="ms-title"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="ms-panel ms-panel-right">
			<?php foreach ( $right_items as $item ) : ?>
				<div class="ms-section" style="background-color:<?php echo esc_attr( $item['bg_color'] ?? '#1e293b' ); ?>">
					<?php if ( ( $item['content_type'] ?? 'image' ) === 'image' && ! empty( $item['image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="" loading="lazy" class="ms-img">
					<?php else : ?>
						<?php echo wp_kses_post( $item['content'] ?? '' ); ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

	<?php elseif ( $layout === 'layout-7' ) : /* Top / Bottom split */ ?>

		<div class="ms-panel ms-panel-top">
			<?php foreach ( $left_items as $item ) : ?>
				<div class="ms-section" style="background-color:<?php echo esc_attr( $item['bg_color'] ?? '#f8fafc' ); ?>">
					<?php if ( ! empty( $item['title'] ) ) : ?>
						<h3 class="ms-title"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php endif; ?>
					<?php echo wp_kses_post( $item['content'] ?? '' ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="ms-panel ms-panel-bottom">
			<?php foreach ( $right_items as $item ) : ?>
				<div class="ms-section" style="background-color:<?php echo esc_attr( $item['bg_color'] ?? '#1e293b' ); ?>">
					<?php if ( ( $item['content_type'] ?? 'image' ) === 'image' && ! empty( $item['image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="" loading="lazy" class="ms-img">
					<?php else : ?>
						<?php echo wp_kses_post( $item['content'] ?? '' ); ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

	<?php else : /* Default: left/right split */ ?>

		<div class="ms-panel ms-panel-left">
			<?php foreach ( $left_items as $item ) : ?>
				<div class="ms-section" style="background-color:<?php echo esc_attr( $item['bg_color'] ?? '#f8fafc' ); ?>">
					<?php if ( ! empty( $item['title'] ) ) : ?>
						<h3 class="ms-title"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php endif; ?>
					<?php echo wp_kses_post( $item['content'] ?? '' ); ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ms-panel ms-panel-right">
			<?php foreach ( $right_items as $item ) : ?>
				<div class="ms-section" style="background-color:<?php echo esc_attr( $item['bg_color'] ?? '#1e293b' ); ?>">
					<?php if ( ( $item['content_type'] ?? 'image' ) === 'image' && ! empty( $item['image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="" loading="lazy" class="ms-img">
					<?php else : ?>
						<?php if ( ! empty( $item['title'] ) ) : ?>
							<h3 class="ms-title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php endif; ?>
						<?php echo wp_kses_post( $item['content'] ?? '' ); ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

	<?php endif; ?>

</div>
