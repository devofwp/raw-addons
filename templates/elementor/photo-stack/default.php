<?php
/**
 * Template: Photo Stack Widget
 *
 * @var string $layout
 * @var array  $images
 */

$images     = $images ?? [];
$layout_cls = esc_attr( $layout ?? 'layout-1' );
$count      = count( $images );

// Pre-compute rotation/offset for non-CSS-only layouts
$fan_angles = [ -18, -9, 0, 9, 18 ];
$scatter    = [
	[ 'r' => -12, 'tx' => -20, 'ty' => 10 ],
	[ 'r' => 6,   'tx' => 15,  'ty' => -8 ],
	[ 'r' => -3,  'tx' => 0,   'ty' => 0  ],
	[ 'r' => 15,  'tx' => -10, 'ty' => 12 ],
	[ 'r' => -8,  'tx' => 20,  'ty' => -5 ],
];
?>
<div class="raw-addons-photo-stack ps-wrap <?php echo $layout_cls; ?>"
	data-ps-layout="<?php echo $layout_cls; ?>"
	data-ps-count="<?php echo (int) $count; ?>">

	<?php foreach ( $images as $idx => $item ) :
		$img_url = ! empty( $item['image']['url'] ) ? esc_url( $item['image']['url'] ) : '';
		$caption = ! empty( $item['caption'] ) ? esc_html( $item['caption'] ) : '';
		$url     = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '';
		$target  = ! empty( $item['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';

		// Inline transforms for non-JS layouts
		$inline_style = '';
		if ( in_array( $layout, [ 'layout-1', 'layout-2', 'layout-4', 'layout-6' ], true ) ) {
			$angle = $fan_angles[ $idx % count( $fan_angles ) ];
			if ( 'layout-2' === $layout ) $angle = -$angle;
			$inline_style = ' style="--ps-rot:' . $angle . 'deg; --ps-z:' . ( $count - $idx ) . ';"';
		} elseif ( 'layout-4' === $layout ) {
			$d = $scatter[ $idx % count( $scatter ) ];
			$inline_style = ' style="--ps-rot:' . $d['r'] . 'deg; --ps-tx:' . $d['tx'] . 'px; --ps-ty:' . $d['ty'] . 'px; --ps-z:' . ( $count - $idx ) . ';"';
		}
		$inner_tag_open  = $url ? '<a href="' . $url . '"' . $target . ' class="ps-photo-link">' : '<div class="ps-photo-link">';
		$inner_tag_close = $url ? '</a>' : '</div>';
	?>
		<div class="ps-item ps-item-<?php echo $idx + 1; ?>"<?php echo $inline_style; ?>>
			<?php echo $inner_tag_open; ?>
				<div class="ps-photo">
					<?php if ( $img_url ) : ?>
						<img src="<?php echo $img_url; ?>" alt="<?php echo $caption; ?>" loading="lazy">
					<?php endif; ?>
					<?php if ( $caption && in_array( $layout, [ 'layout-6', 'layout-8' ], true ) ) : ?>
						<span class="ps-caption"><?php echo $caption; ?></span>
					<?php endif; ?>
				</div>
			<?php echo $inner_tag_close; ?>
		</div>
	<?php endforeach; ?>

</div>
