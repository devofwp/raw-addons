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

// Per-item custom properties the layouts read:
//   --ps-i   position in the stack (0 = top)    --ps-z   z-index (top = highest)
//   --ps-off offset from the middle item         --ps-rot / --ps-tx / --ps-ty
// Layout 4's scatter offsets are absolute; everything else derives from these.
$scatter = [
	[ 'r' => -10, 'tx' => -150, 'ty' => 14 ],
	[ 'r' => 7,   'tx' => 120,  'ty' => -18 ],
	[ 'r' => -3,  'tx' => 0,    'ty' => 10 ],
	[ 'r' => 12,  'tx' => -60,  'ty' => -22 ],
	[ 'r' => -7,  'tx' => 190,  'ty' => 16 ],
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

		$off = $idx - ( $count - 1 ) / 2;
		$rot = 0;
		$tx  = 0;
		$ty  = 0;
		switch ( $layout ) {
			case 'layout-1':
				$rot = $idx * 10;
				break;
			case 'layout-2':
				$rot = -$idx * 10;
				break;
			case 'layout-4':
				$d   = $scatter[ $idx % count( $scatter ) ];
				$rot = $d['r'];
				$tx  = $d['tx'];
				$ty  = $d['ty'];
				break;
			case 'layout-6':
			case 'layout-10':
				$rot = $off * 9;
				break;
		}
		$inline_style = sprintf(
			' style="--ps-i:%d;--ps-z:%d;--ps-off:%s;--ps-rot:%sdeg;--ps-tx:%dpx;--ps-ty:%dpx;"',
			$idx,
			$count - $idx,
			round( $off, 2 ),
			round( $rot, 2 ),
			$tx,
			$ty
		);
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
