<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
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

defined( 'ABSPATH' ) || exit;

$url      = isset( $button_url['url'] ) ? $button_url['url'] : '#';
$is_ext   = ! empty( $button_url['is_external'] );
$text     = ! empty( $button_text ) ? $button_text : '';
$size_cls = 'cb-size-' . ( $button_size ?? 'md' );

$has_icon   = ! empty( $icon['value'] );
$icon_left  = $has_icon && ( isset( $icon_position ) && 'left' === $icon_position );
$icon_right = $has_icon && ( ! isset( $icon_position ) || 'right' === $icon_position );
?>
<div class="raw-addons-creative-button cb-wrap">
	<a href="<?php echo esc_url( $url ); ?>"<?php echo $is_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> class="cb-btn <?php echo esc_attr( $layout ); ?> <?php echo esc_attr( $size_cls ); ?>" data-cb-layout="<?php echo esc_attr( $layout ); ?>">

		<?php if ( $icon_left ) : ?>
			<span class="cb-icon-wrap cb-icon-left"><?php \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true', 'class' => 'cb-icon' ] ); ?></span>
		<?php endif; ?>

		<?php if ( 'layout-4' === $layout ) : ?>
			<span class="cb-text-top"><?php echo esc_html( $text ); ?></span>
			<span class="cb-text-bottom"><?php echo esc_html( $text ); ?></span>
		<?php elseif ( 'layout-10' === $layout ) : ?>
			<span class="cb-text-visible"><?php echo esc_html( $text ); ?></span>
			<span class="cb-text-hover"><?php echo esc_html( $text ); ?></span>
		<?php else : ?>
			<span class="cb-text"><?php echo esc_html( $text ); ?></span>
		<?php endif; ?>

		<?php if ( $icon_right ) : ?>
			<span class="cb-icon-wrap cb-icon-right"><?php \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true', 'class' => 'cb-icon' ] ); ?></span>
		<?php endif; ?>

		<?php if ( 'layout-7' === $layout ) : ?>
			<span class="cb-ripple-el" aria-hidden="true"></span>
		<?php endif; ?>

		<?php if ( 'layout-9' === $layout ) : ?>
			<span class="cb-ring-el" aria-hidden="true"></span>
		<?php endif; ?>
	</a>
</div>
