<?php
/**
 * Template: Creative Button Widget
 *
 * @var string $layout
 * @var string $button_text
 * @var array  $button_url
 * @var array  $icon
 * @var string $icon_position
 * @var string $button_size
 */

$url      = isset( $button_url['url'] ) ? esc_url( $button_url['url'] ) : '#';
$target   = ! empty( $button_url['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$text     = ! empty( $button_text ) ? esc_html( $button_text ) : '';
$size_cls = 'cb-size-' . esc_attr( $button_size ?? 'md' );

$has_icon   = ! empty( $icon['value'] );
$icon_left  = $has_icon && ( isset( $icon_position ) && 'left' === $icon_position );
$icon_right = $has_icon && ( ! isset( $icon_position ) || 'right' === $icon_position );

$icon_html = '';
if ( $has_icon ) {
	ob_start();
	\Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true', 'class' => 'cb-icon' ] );
	$icon_html = ob_get_clean();
}
?>
<div class="raw-addons-creative-button cb-wrap">
	<a href="<?php echo $url; ?>"<?php echo $target; ?> class="cb-btn <?php echo esc_attr( $layout ); ?> <?php echo $size_cls; ?>" data-cb-layout="<?php echo esc_attr( $layout ); ?>">

		<?php if ( $icon_left ) : ?>
			<span class="cb-icon-wrap cb-icon-left"><?php echo $icon_html; ?></span>
		<?php endif; ?>

		<?php if ( 'layout-4' === $layout ) : ?>
			<span class="cb-text-top"><?php echo $text; ?></span>
			<span class="cb-text-bottom"><?php echo $text; ?></span>
		<?php elseif ( 'layout-10' === $layout ) : ?>
			<span class="cb-text-visible"><?php echo $text; ?></span>
			<span class="cb-text-hover"><?php echo $text; ?></span>
		<?php else : ?>
			<span class="cb-text"><?php echo $text; ?></span>
		<?php endif; ?>

		<?php if ( $icon_right ) : ?>
			<span class="cb-icon-wrap cb-icon-right"><?php echo $icon_html; ?></span>
		<?php endif; ?>

		<?php if ( 'layout-7' === $layout ) : ?>
			<span class="cb-ripple-el" aria-hidden="true"></span>
		<?php endif; ?>

		<?php if ( 'layout-9' === $layout ) : ?>
			<span class="cb-ring-el" aria-hidden="true"></span>
		<?php endif; ?>
	</a>
</div>
