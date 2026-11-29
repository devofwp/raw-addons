<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Advanced Tab Widget
 *
 * @var string $layout
 * @var array  $tabs
 * @var int    $default_active
 * @var string $icon_position
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;

$active_idx  = max( 1, (int) ( $default_active ?? 1 ) ) - 1;
$base_id     = uniqid( 'at-' );
$icon_pos    = $icon_position ?? 'before';
?>
<?php // prefix_class puts tab-icon-* on the Elementor wrapper; the SCSS reads it from this root ?>
<div class="raw-addons-advanced-tab <?php echo esc_attr( $layout ); ?> tab-icon-<?php echo esc_attr( $icon_pos ); ?>">

	<div class="at-nav" role="tablist">
		<?php foreach ( ( $tabs ?? [] ) as $idx => $tab ) :
			$is_active = ( $idx === $active_idx );
			$tab_id    = $base_id . '-tab-' . $idx;
			$panel_id  = $base_id . '-panel-' . $idx;
			$has_icon  = ! empty( $tab['tab_icon']['value'] );
		?>
			<button class="at-tab<?php echo $is_active ? ' is-active' : ''; ?>"
				role="tab"
				id="<?php echo esc_attr( $tab_id ); ?>"
				aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
				aria-controls="<?php echo esc_attr( $panel_id ); ?>"
				tabindex="<?php echo $is_active ? '0' : '-1'; ?>">

				<?php if ( $has_icon && 'top' === $icon_pos ) : ?>
					<span class="at-tab-icon">
						<?php Icons_Manager::render_icon( $tab['tab_icon'], [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $has_icon && 'before' === $icon_pos ) : ?>
					<span class="at-tab-icon">
						<?php Icons_Manager::render_icon( $tab['tab_icon'], [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				<?php endif; ?>

				<span class="at-tab-label"><?php echo esc_html( $tab['tab_label'] ?? '' ); ?></span>

				<?php if ( $has_icon && 'after' === $icon_pos ) : ?>
					<span class="at-tab-icon">
						<?php Icons_Manager::render_icon( $tab['tab_icon'], [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				<?php endif; ?>
			</button>
		<?php endforeach; ?>
	</div>

	<div class="at-panels">
		<?php foreach ( ( $tabs ?? [] ) as $idx => $tab ) :
			$is_active = ( $idx === $active_idx );
			$tab_id    = $base_id . '-tab-' . $idx;
			$panel_id  = $base_id . '-panel-' . $idx;
		?>
			<div class="at-panel<?php echo $is_active ? ' is-active' : ''; ?>"
				id="<?php echo esc_attr( $panel_id ); ?>"
				role="tabpanel"
				aria-labelledby="<?php echo esc_attr( $tab_id ); ?>"
				<?php echo $is_active ? '' : 'hidden'; ?>>

				<?php
				$type = $tab['content_type'] ?? 'editor';
				if ( 'editor' === $type ) :
					echo wp_kses_post( $tab['tab_content'] ?? '' );
				elseif ( 'shortcode' === $type && ! empty( $tab['tab_shortcode'] ) ) :
					echo do_shortcode( $tab['tab_shortcode'] );
				elseif ( 'template' === $type && ! empty( $tab['tab_template_id'] ) ) :
					echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( (int) $tab['tab_template_id'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered Elementor template; its widgets escape their own output, and kses would strip scripts/forms/SVG.
				endif;
				?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
