<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Dual Button Widget
 *
 * @var string $layout
 * @var string $btn_a_text
 * @var array  $btn_a_link
 * @var array  $btn_a_icon
 * @var string $btn_a_icon_pos
 * @var string $btn_b_text
 * @var array  $btn_b_link
 * @var array  $btn_b_icon
 * @var string $btn_b_icon_pos
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;
?>
<div class="raw-addons-dual-button <?php echo esc_attr( $layout ); ?>">
	<?php foreach ( [ 'a', 'b' ] as $side ) :
		$text     = ${ "btn_{$side}_text" } ?? '';
		$link     = ${ "btn_{$side}_link" } ?? [];
		$icon     = ${ "btn_{$side}_icon" } ?? [];
		$icon_pos = ${ "btn_{$side}_icon_pos" } ?? 'before';
		$tag      = ! empty( $link['url'] ) ? 'a' : 'span';
		$has_icon = ! empty( $icon['value'] );
		$attrs    = '';
		if ( 'a' === $tag ) { ob_start(); Fns::link_attr( $link ); $attrs = ob_get_clean(); }
	?>
		<<?php echo esc_attr( $tag ); ?> class="db-btn db-btn-<?php echo esc_attr( $side ); ?>" <?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $has_icon && 'before' === $icon_pos ) : ?>
				<span class="db-btn-icon"><?php Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] ); ?></span>
			<?php endif; ?>
			<span class="db-btn-text"><?php echo esc_html( $text ); ?></span>
			<?php if ( $has_icon && 'after' === $icon_pos ) : ?>
				<span class="db-btn-icon"><?php Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] ); ?></span>
			<?php endif; ?>
		</<?php echo esc_attr( $tag ); ?>>
	<?php endforeach; ?>
</div>
