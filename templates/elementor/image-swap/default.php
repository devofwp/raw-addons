<?php
/**
 * Template: Image Swap Widget
 *
 * @var string $layout
 * @var array  $image_primary
 * @var array  $image_secondary
 * @var string $trigger
 * @var array  $link
 */

$img1    = ! empty( $image_primary['url'] ) ? esc_url( $image_primary['url'] ) : '';
$img2    = ! empty( $image_secondary['url'] ) ? esc_url( $image_secondary['url'] ) : '';
$url     = ! empty( $link['url'] ) ? esc_url( $link['url'] ) : '';
$target  = ! empty( $link['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$trigger = $trigger ?? 'hover';

$data_attrs = ' data-isw-trigger="' . esc_attr( $trigger ) . '"';
$tag_open   = $url ? '<a href="' . $url . '"' . $target . ' class="isw-link">' : '<div class="isw-link">';
$tag_close  = $url ? '</a>' : '</div>';
?>
<div class="raw-addons-image-swap isw-outer">
	<div class="isw-wrap <?php echo esc_attr( $layout ); ?>"<?php echo $data_attrs; ?>>
		<?php echo $tag_open; ?>
			<?php if ( in_array( $layout, [ 'layout-5', 'layout-6' ], true ) ) : ?>
				<div class="isw-flipper">
					<div class="isw-front">
						<?php if ( $img1 ) : ?>
							<img class="isw-img isw-img-primary" src="<?php echo $img1; ?>" alt="" loading="lazy">
						<?php endif; ?>
					</div>
					<div class="isw-back">
						<?php if ( $img2 ) : ?>
							<img class="isw-img isw-img-secondary" src="<?php echo $img2; ?>" alt="" loading="lazy">
						<?php endif; ?>
					</div>
				</div>
			<?php else : ?>
				<?php if ( $img1 ) : ?>
					<img class="isw-img isw-img-primary" src="<?php echo $img1; ?>" alt="" loading="lazy">
				<?php endif; ?>
				<?php if ( $img2 ) : ?>
					<img class="isw-img isw-img-secondary" src="<?php echo $img2; ?>" alt="" loading="lazy">
				<?php endif; ?>
			<?php endif; ?>
		<?php echo $tag_close; ?>
	</div>
</div>
