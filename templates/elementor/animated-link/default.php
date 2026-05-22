<?php
/**
 * Template: Animated Link Widget
 *
 * @var string $layout
 * @var string $link_text
 * @var array  $link_url
 * @var array  $icon
 * @var string $icon_position
 */

$url    = isset( $link_url['url'] ) ? esc_url( $link_url['url'] ) : '#';
$target = ! empty( $link_url['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$nofollow = ! empty( $link_url['nofollow'] ) ? ' rel="nofollow"' : $target;
$text   = ! empty( $link_text ) ? esc_html( $link_text ) : '';

$has_icon   = ! empty( $icon['value'] );
$icon_left  = $has_icon && ( isset( $icon_position ) && 'left' === $icon_position );
$icon_right = $has_icon && ( ! isset( $icon_position ) || 'right' === $icon_position );

$icon_html = '';
if ( $has_icon ) {
	ob_start();
	\Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true', 'class' => 'al-icon' ] );
	$icon_html = ob_get_clean();
}
?>
<div class="raw-addons-animated-link al-wrap">
	<a href="<?php echo $url; ?>"<?php echo $target; echo $nofollow; ?> class="al-link <?php echo esc_attr( $layout ); ?>">
		<?php if ( $icon_left ) : ?>
			<span class="al-icon-wrap al-icon-left"><?php echo $icon_html; ?></span>
		<?php endif; ?>

		<?php if ( 'layout-7' === $layout ) : ?>
			<span class="al-text-inner">
				<?php foreach ( str_split( $text ) as $char ) : ?>
					<span class="al-char"><?php echo ' ' === $char ? '&nbsp;' : esc_html( $char ); ?></span>
				<?php endforeach; ?>
			</span>
		<?php else : ?>
			<span class="al-text"><?php echo $text; ?></span>
		<?php endif; ?>

		<?php if ( $icon_right ) : ?>
			<span class="al-icon-wrap al-icon-right"><?php echo $icon_html; ?></span>
		<?php endif; ?>
	</a>
</div>
