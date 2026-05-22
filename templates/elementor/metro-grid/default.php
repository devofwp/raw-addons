<?php
/**
 * Template: Metro Grid Widget
 *
 * @var string $layout
 * @var array  $items
 */

$items      = $items ?? [];
$layout_cls = esc_attr( $layout ?? 'layout-1' );

$size_map = [
	'small' => 'mg-span-1x1',
	'wide'  => 'mg-span-2x1',
	'tall'  => 'mg-span-1x2',
	'large' => 'mg-span-2x2',
];
?>
<div class="raw-addons-metro-grid mg-wrap <?php echo $layout_cls; ?>">
	<div class="mg-grid">
		<?php foreach ( $items as $idx => $item ) :
			$img_url  = ! empty( $item['image']['url'] ) ? esc_url( $item['image']['url'] ) : '';
			$title    = ! empty( $item['title'] ) ? esc_html( $item['title'] ) : '';
			$desc     = ! empty( $item['description'] ) ? esc_html( $item['description'] ) : '';
			$tile_cls = $size_map[ $item['tile_size'] ?? 'small' ] ?? 'mg-span-1x1';
			$url      = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '';
			$target   = ! empty( $item['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
			$accent   = ! empty( $item['accent_color'] ) ? ' style="--mg-accent:' . esc_attr( $item['accent_color'] ) . '"' : '';

			$tag_open  = $url ? '<a href="' . $url . '"' . $target . ' class="mg-tile-inner">' : '<div class="mg-tile-inner">';
			$tag_close = $url ? '</a>' : '</div>';
		?>
			<div class="mg-tile <?php echo $tile_cls; ?> mg-tile-<?php echo $idx + 1; ?>"<?php echo $accent; ?>>
				<?php echo $tag_open; ?>
					<?php if ( $img_url ) : ?>
						<img class="mg-img" src="<?php echo $img_url; ?>" alt="<?php echo $title; ?>" loading="lazy">
					<?php endif; ?>
					<div class="mg-overlay" aria-hidden="true"></div>
					<div class="mg-content">
						<?php if ( $title ) : ?>
							<span class="mg-title"><?php echo $title; ?></span>
						<?php endif; ?>
						<?php if ( $desc ) : ?>
							<span class="mg-desc"><?php echo $desc; ?></span>
						<?php endif; ?>
					</div>
				<?php echo $tag_close; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
