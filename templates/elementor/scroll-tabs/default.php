<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$layout        = ! empty( $layout ) ? $layout : 'layout-1';
$items         = ! empty( $items ) ? $items : [];
$sticky_top    = ! empty( $sticky_offset ) ? (int) $sticky_offset : 0;
$widget_id     = ! empty( $_widget_id ) ? $_widget_id : uniqid( 'sct-' );

$is_sidebar   = in_array( $layout, [ 'layout-2' ], true );
$is_thumbnail = $layout === 'layout-10';

$cfg = wp_json_encode( [
	'layout'      => $layout,
	'stickyTop'   => $sticky_top,
	'widgetId'    => $widget_id,
] );
?>
<div class="sct-wrap <?php echo esc_attr( $layout ); ?>"
	data-sct="<?php echo esc_attr( $cfg ); ?>"
	id="sct-<?php echo esc_attr( $widget_id ); ?>">

	<!-- Navigation -->
	<?php // Stick below the admin bar when it is showing, not under it. ?>
	<nav class="sct-nav" role="tablist" style="top:calc(var(--wp-admin--admin-bar--height, 0px) + <?php echo (int) $sticky_top; ?>px)">
		<?php foreach ( $items as $idx => $item ) :
			$id_slug = 'sct-sec-' . $widget_id . '-' . $idx;
		?>
			<a class="sct-nav-item<?php echo 0 === $idx ? ' is-active' : ''; ?>"
				href="#<?php echo esc_attr( $id_slug ); ?>"
				role="tab"
				aria-controls="<?php echo esc_attr( $id_slug ); ?>"
				aria-selected="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
				data-sct-idx="<?php echo esc_attr( $idx ); ?>">

				<?php if ( ! empty( $item['tab_icon']['value'] ) ) : ?>
					<span class="sct-nav-icon">
						<?php \Elementor\Icons_Manager::render_icon( $item['tab_icon'], [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $is_thumbnail && ! empty( $item['thumbnail']['url'] ) ) : ?>
					<span class="sct-nav-thumb">
						<img src="<?php echo esc_url( $item['thumbnail']['url'] ); ?>" alt="" loading="lazy">
					</span>
				<?php endif; ?>

				<span class="sct-nav-label"><?php echo esc_html( $item['tab_title'] ?? '' ); ?></span>

				<?php if ( in_array( $layout, [ 'layout-3' ], true ) ) : ?>
					<span class="sct-step-num"><?php echo esc_html( str_pad( $idx + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
				<?php endif; ?>

			</a>
		<?php endforeach; ?>
	</nav>

	<!-- Sections -->
	<div class="sct-body">
		<?php foreach ( $items as $idx => $item ) :
			$id_slug = 'sct-sec-' . $widget_id . '-' . $idx;
		?>
			<section class="sct-section"
				id="<?php echo esc_attr( $id_slug ); ?>"
				role="tabpanel"
				data-sct-section="<?php echo esc_attr( $idx ); ?>"
				style="background-color:<?php echo esc_attr( $item['section_bg'] ?? '#ffffff' ); ?>">
				<?php echo wp_kses_post( $item['content'] ?? '' ); ?>
			</section>
		<?php endforeach; ?>
	</div>

</div>
