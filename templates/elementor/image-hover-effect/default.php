<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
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

defined( 'ABSPATH' ) || exit;

$img_url  = ! empty( $image['url'] ) ? $image['url'] : '';
$img_id   = ! empty( $image['id'] ) ? $image['id'] : 0;
$alt      = $img_id ? get_post_meta( $img_id, '_wp_attachment_image_alt', true ) : esc_html( $title ?? '' );
$url      = ! empty( $link['url'] ) ? $link['url'] : '';
$is_ext   = ! empty( $link['is_external'] );
$has_icon = ! empty( $icon['value'] );
?>
<div class="raw-addons-image-hover-effect ihe-wrap">
	<figure class="ihe-figure <?php echo esc_attr( $layout ); ?>">
		<?php echo $url ? '<a href="' . esc_url( $url ) . '"' . ( $is_ext ? ' target="_blank" rel="noopener noreferrer"' : '' ) . ' class="ihe-link">' : '<div class="ihe-link">'; ?>
			<?php if ( $img_url ) : ?>
				<img class="ihe-img" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy">
			<?php endif; ?>
			<div class="ihe-overlay" aria-hidden="true">
				<?php if ( $has_icon ) : ?>
					<span class="ihe-icon-wrap"><?php \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true', 'class' => 'ihe-icon' ] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $title ) ) : ?>
					<span class="ihe-title"><?php echo esc_html( $title ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $subtitle ) ) : ?>
					<span class="ihe-subtitle"><?php echo esc_html( $subtitle ); ?></span>
				<?php endif; ?>
			</div>
		<?php echo $url ? '</a>' : '</div>'; ?>
	</figure>
</div>
