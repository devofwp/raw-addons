<?php
/**
 * Template: Super Button Widget
 *
 * @var string $layout
 * @var string $button_text
 * @var array  $button_url
 * @var array  $icon
 * @var string $sub_text
 * @var string $show_badge
 * @var string $badge_text
 * @var string $badge_position
 * @var int    $progress_value
 * @var string $progress_label
 * @var string $second_text
 * @var array  $second_url
 * @var array  $second_icon
 */

$url          = isset( $button_url['url'] ) ? esc_url( $button_url['url'] ) : '#';
$target       = ! empty( $button_url['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$text         = ! empty( $button_text ) ? esc_html( $button_text ) : '';
$show_badge   = 'yes' === ( $show_badge ?? '' );
$badge_pos    = esc_attr( $badge_position ?? 'top-right' );
$progress_val = isset( $progress_value['size'] ) ? (int) $progress_value['size'] : 65;

// Older saves used library 'solid', which Elementor does not recognise — it then
// never enqueues Font Awesome and the icon renders blank.
$sb_fix_library = static function ( $ic ) {
	if ( isset( $ic['library'] ) && in_array( $ic['library'], [ 'solid', 'regular', 'brands' ], true ) ) {
		$ic['library'] = 'fa-' . $ic['library'];
	}
	return $ic;
};
$icon        = $sb_fix_library( $icon ?? [] );
$second_icon = $sb_fix_library( $second_icon ?? [] );

$has_icon = ! empty( $icon['value'] );
$icon_html = '';
if ( $has_icon ) {
	ob_start();
	\Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true', 'class' => 'sb-icon' ] );
	$icon_html = ob_get_clean();
}

$has_second_icon = ! empty( $second_icon['value'] );
$second_icon_html = '';
if ( $has_second_icon ) {
	ob_start();
	\Elementor\Icons_Manager::render_icon( $second_icon, [ 'aria-hidden' => 'true', 'class' => 'sb-icon' ] );
	$second_icon_html = ob_get_clean();
}

$second_url_href   = isset( $second_url['url'] ) ? esc_url( $second_url['url'] ) : '#';
$second_url_target = ! empty( $second_url['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
?>
<div class="raw-addons-super-button sb-wrap <?php echo esc_attr( $layout ); ?>">

	<?php if ( 'layout-7' === $layout ) : ?>
		<?php /* Dual CTA */ ?>
		<div class="sb-group">
			<a href="<?php echo $url; ?>"<?php echo $target; ?> class="sb-btn-primary">
				<?php echo $icon_html; ?>
				<span class="sb-btn-text"><?php echo $text; ?></span>
				<?php if ( $show_badge && 'inline-end' === $badge_pos ) : ?>
					<span class="sb-badge"><?php echo esc_html( $badge_text ); ?></span>
				<?php endif; ?>
			</a>
			<a href="<?php echo $second_url_href; ?>"<?php echo $second_url_target; ?> class="sb-btn-secondary">
				<?php echo $second_icon_html; ?>
				<span class="sb-btn-text"><?php echo esc_html( $second_text ?? '' ); ?></span>
			</a>
		</div>

	<?php elseif ( 'layout-2' === $layout ) : ?>
		<?php /* Progress button */ ?>
		<div class="sb-progress-wrap">
			<a href="<?php echo $url; ?>"<?php echo $target; ?> class="sb-btn-primary">
				<?php echo $icon_html; ?>
				<span class="sb-btn-text"><?php echo $text; ?></span>
			</a>
			<div class="sb-progress-bar" role="progressbar" aria-valuenow="<?php echo $progress_val; ?>" aria-valuemin="0" aria-valuemax="100">
				<div class="sb-progress-fill" style="width:<?php echo $progress_val; ?>%"></div>
			</div>
			<?php if ( ! empty( $progress_label ) ) : ?>
				<span class="sb-progress-label"><?php echo esc_html( $progress_label ); ?></span>
			<?php endif; ?>
		</div>

	<?php elseif ( 'layout-3' === $layout ) : ?>
		<?php /* Split icon / text */ ?>
		<a href="<?php echo $url; ?>"<?php echo $target; ?> class="sb-btn-primary sb-split">
			<span class="sb-split-icon"><?php echo $icon_html; ?></span>
			<span class="sb-split-text"><?php echo $text; ?></span>
		</a>

	<?php elseif ( 'layout-8' === $layout ) : ?>
		<?php /* Icon button row */ ?>
		<div class="sb-icon-row">
			<a href="<?php echo $url; ?>"<?php echo $target; ?> class="sb-btn-primary">
				<span class="sb-btn-text"><?php echo $text; ?></span>
			</a>
			<a href="<?php echo $url; ?>"<?php echo $target; ?> class="sb-icon-btn" aria-label="<?php echo esc_attr( $text ); ?>">
				<?php echo $icon_html; ?>
			</a>
		</div>

	<?php elseif ( 'layout-9' === $layout || 'layout-10' === $layout ) : ?>
		<?php /* CTA with subtitle / full-width banner */ ?>
		<div class="sb-cta-wrap">
			<a href="<?php echo $url; ?>"<?php echo $target; ?> class="sb-btn-primary">
				<?php echo $icon_html; ?>
				<span class="sb-btn-text"><?php echo $text; ?></span>
				<?php if ( $show_badge && 'inline-end' === $badge_pos ) : ?>
					<span class="sb-badge"><?php echo esc_html( $badge_text ); ?></span>
				<?php endif; ?>
			</a>
			<?php if ( ! empty( $sub_text ) ) : ?>
				<p class="sb-sub-text"><?php echo esc_html( $sub_text ); ?></p>
			<?php endif; ?>
		</div>

	<?php else : ?>
		<?php /* Default: layouts 1, 4, 5, 6 */ ?>
		<div class="sb-btn-container">
			<?php if ( $show_badge && in_array( $badge_pos, [ 'top-right', 'top-left' ], true ) ) : ?>
				<span class="sb-badge sb-badge-<?php echo $badge_pos; ?>"><?php echo esc_html( $badge_text ); ?></span>
			<?php endif; ?>
			<a href="<?php echo $url; ?>"<?php echo $target; ?> class="sb-btn-primary">
				<?php echo $icon_html; ?>
				<span class="sb-btn-text"><?php echo $text; ?></span>
				<?php if ( $show_badge && 'inline-end' === $badge_pos ) : ?>
					<span class="sb-badge"><?php echo esc_html( $badge_text ); ?></span>
				<?php endif; ?>
			</a>
		</div>
	<?php endif; ?>

</div>
