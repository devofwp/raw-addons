<?php
/**
 * Template: Single Image Scroll Widget
 *
 * @var string $layout
 * @var array  $image
 * @var string $alt
 * @var array  $link
 * @var array  $parallax_speed
 * @var string $_widget_id
 */

$img_url   = ! empty( $image['url'] ) ? esc_url( $image['url'] ) : '';
$alt_text  = ! empty( $alt ) ? esc_attr( $alt ) : '';
$url       = ! empty( $link['url'] ) ? esc_url( $link['url'] ) : '';
$target    = ! empty( $link['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$layout    = $layout ?? 'layout-1';
$speed_val = isset( $parallax_speed['size'] ) ? (float) $parallax_speed['size'] / 100 : 0.4;
$uid       = esc_attr( $_widget_id ?? uniqid( 'sis-' ) );

$cfg = wp_json_encode( [
	'layout' => $layout,
	'speed'  => $speed_val,
] );

$tag_open  = $url ? '<a href="' . $url . '"' . $target . ' class="sis-link">' : '<div class="sis-link">';
$tag_close = $url ? '</a>' : '</div>';

// layout-10 (split reveal) needs two halves
$is_split = 'layout-10' === $layout;
?>
<div class="raw-addons-single-image-scroll sis-outer <?php echo esc_attr( $layout ); ?>"
	id="sis-<?php echo $uid; ?>"
	data-sis="<?php echo esc_attr( $cfg ); ?>">

	<figure class="sis-figure">
		<?php echo $tag_open; ?>

		<?php if ( $is_split ) : ?>
			<div class="sis-half sis-half-left" aria-hidden="true">
				<?php if ( $img_url ) : ?><img src="<?php echo $img_url; ?>" alt="" loading="lazy"><?php endif; ?>
			</div>
			<div class="sis-half sis-half-right">
				<?php if ( $img_url ) : ?><img src="<?php echo $img_url; ?>" alt="<?php echo $alt_text; ?>" loading="lazy"><?php endif; ?>
			</div>
		<?php else : ?>
			<?php if ( $img_url ) : ?>
				<img class="sis-img" src="<?php echo $img_url; ?>" alt="<?php echo $alt_text; ?>" loading="lazy">
			<?php endif; ?>
		<?php endif; ?>

		<?php echo $tag_close; ?>
	</figure>

</div>
