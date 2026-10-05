<?php
/**
 * Template: Image Stack Group Widget
 *
 * @var string $layout
 * @var array  $images
 * @var string $show_count_badge
 * @var string $extra_count
 */

$images     = $images ?? [];
$layout_cls = esc_attr( $layout ?? 'layout-1' );
$show_badge = 'yes' === ( $show_count_badge ?? '' );
$count      = count( $images );
?>
<div class="raw-addons-image-stack-group isg-wrap <?php echo $layout_cls; ?>"
	data-isg-layout="<?php echo $layout_cls; ?>">

	<div class="isg-group">
		<?php foreach ( $images as $idx => $item ) :
			$img_url = ! empty( $item['image']['url'] ) ? esc_url( $item['image']['url'] ) : '';
			$name    = ! empty( $item['name'] ) ? esc_html( $item['name'] ) : '';
			$url     = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '';
			$target  = ! empty( $item['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';

			$scatter_angles = [ -12, 6, -3, 15, -8, 10, -5, 3, -10, 8 ];
			$angle          = $scatter_angles[ $idx % count( $scatter_angles ) ];
			$z_idx          = $count - $idx;

			$tag_open  = $url ? '<a href="' . $url . '"' . $target . ' class="isg-item-link" title="' . esc_attr( $name ) . '">' : '<div class="isg-item-link">';
			$tag_close = $url ? '</a>' : '</div>';
		?>
			<div class="isg-item isg-item-<?php echo $idx + 1; ?>"
				style="--isg-rot:<?php echo $angle; ?>deg; --isg-z:<?php echo $z_idx; ?>; --isg-off:<?php echo round( $idx - ( $count - 1 ) / 2, 2 ); ?>;"
				title="<?php echo esc_attr( $name ); ?>">
				<?php echo $tag_open; ?>
					<?php if ( $img_url ) : ?>
						<img src="<?php echo $img_url; ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
					<?php endif; ?>
					<?php if ( $name && in_array( $layout, [ 'layout-6', 'layout-8' ], true ) ) : ?>
						<span class="isg-name"><?php echo $name; ?></span>
					<?php endif; ?>
				<?php echo $tag_close; ?>
			</div>
		<?php endforeach; ?>

		<?php if ( $show_badge && ! empty( $extra_count ) && 'layout-9' === $layout ) : ?>
			<div class="isg-item isg-count-badge" aria-label="<?php echo esc_attr( $extra_count ); ?> more">
				<span><?php echo esc_html( $extra_count ); ?></span>
			</div>
		<?php endif; ?>
	</div>

</div>
