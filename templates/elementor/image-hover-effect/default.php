<?php
/**
 * Template: Image Hover Effect Widget
 *
 * @var string $layout
 * @var array  $image
 * @var string $title
 * @var string $subtitle
 * @var array  $link
 * @var array  $icon
 */

$img_url  = ! empty( $image['url'] ) ? esc_url( $image['url'] ) : '';
$img_id   = ! empty( $image['id'] ) ? $image['id'] : 0;
$alt      = $img_id ? get_post_meta( $img_id, '_wp_attachment_image_alt', true ) : esc_html( $title ?? '' );
$url      = ! empty( $link['url'] ) ? esc_url( $link['url'] ) : '';
$target   = ! empty( $link['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$has_icon = ! empty( $icon['value'] );

$icon_html = '';
if ( $has_icon ) {
	ob_start();
	\Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true', 'class' => 'ihe-icon' ] );
	$icon_html = ob_get_clean();
}

$inner_open  = $url ? '<a href="' . esc_url( $url ) . '"' . $target . ' class="ihe-link">' : '<div class="ihe-link">';
$inner_close = $url ? '</a>' : '</div>';
?>
<div class="raw-addons-image-hover-effect ihe-wrap">
	<figure class="ihe-figure <?php echo esc_attr( $layout ); ?>">
		<?php echo $inner_open; ?>
			<?php if ( $img_url ) : ?>
				<img class="ihe-img" src="<?php echo $img_url; ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy">
			<?php endif; ?>
			<div class="ihe-overlay" aria-hidden="true">
				<?php if ( $has_icon ) : ?>
					<span class="ihe-icon-wrap"><?php echo $icon_html; ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $title ) ) : ?>
					<span class="ihe-title"><?php echo esc_html( $title ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $subtitle ) ) : ?>
					<span class="ihe-subtitle"><?php echo esc_html( $subtitle ); ?></span>
				<?php endif; ?>
			</div>
		<?php echo $inner_close; ?>
	</figure>
</div>
