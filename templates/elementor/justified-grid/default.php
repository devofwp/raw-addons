<?php
/**
 * Template: Justified Grid Widget
 *
 * @var string $layout
 * @var array  $images
 * @var array  $row_height
 * @var array  $gap
 * @var string $last_row
 * @var string $_widget_id
 */

$images     = $images ?? [];
$layout_cls = esc_attr( $layout ?? 'layout-1' );
$row_h      = isset( $row_height['size'] ) ? (int) $row_height['size'] : 200;
$gap_val    = isset( $gap['size'] ) ? (int) $gap['size'] : 6;
$last_row   = $last_row ?? 'left';
$uid        = esc_attr( $_widget_id ?? uniqid( 'jg-' ) );

$cfg = wp_json_encode( [
	'rowHeight' => $row_h,
	'gap'       => $gap_val,
	'lastRow'   => $last_row,
] );
?>
<div class="raw-addons-justified-grid jg-wrap <?php echo $layout_cls; ?>"
	id="jg-<?php echo $uid; ?>"
	data-jg="<?php echo esc_attr( $cfg ); ?>">

	<?php foreach ( $images as $item ) :
		$img_url = ! empty( $item['image']['url'] ) ? esc_url( $item['image']['url'] ) : '';
		$img_id  = ! empty( $item['image']['id'] ) ? (int) $item['image']['id'] : 0;
		$caption = ! empty( $item['caption'] ) ? esc_html( $item['caption'] ) : '';
		$badge   = ! empty( $item['badge'] ) ? esc_html( $item['badge'] ) : '';
		$url     = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '';
		$target  = ! empty( $item['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';

		// Get natural dimensions for aspect ratio calculation
		$width  = 4;
		$height = 3;
		if ( $img_id ) {
			$meta = wp_get_attachment_metadata( $img_id );
			if ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
				$width  = $meta['width'];
				$height = $meta['height'];
			}
		}
		$ratio = round( $width / $height, 4 );

		$tag_open  = $url ? '<a href="' . $url . '"' . $target . ' class="jg-item-link">' : '<div class="jg-item-link">';
		$tag_close = $url ? '</a>' : '</div>';
	?>
		<div class="jg-item" style="--jg-ratio:<?php echo $ratio; ?>;" data-ratio="<?php echo $ratio; ?>">
			<?php echo $tag_open; ?>
				<?php if ( $img_url ) : ?>
					<img class="jg-img" src="<?php echo $img_url; ?>" alt="<?php echo $caption; ?>" loading="lazy">
				<?php endif; ?>
				<div class="jg-overlay" aria-hidden="true">
					<?php if ( $caption ) : ?>
						<span class="jg-caption"><?php echo $caption; ?></span>
					<?php endif; ?>
				</div>
				<?php if ( $badge ) : ?>
					<span class="jg-badge"><?php echo $badge; ?></span>
				<?php endif; ?>
			<?php echo $tag_close; ?>
		</div>
	<?php endforeach; ?>

</div>
