<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Social Icon template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout    = $settings['layout'] ?? 'layout-1';
$icons     = $settings['icons'] ?? [];
$icon_size = $settings['icon_size'] ?? 'md';

$brand_colors = [
	'fa-facebook-f'  => '#1877f2',
	'fa-facebook'    => '#1877f2',
	'fa-x-twitter'   => '#000000',
	'fa-twitter'     => '#1da1f2',
	'fa-instagram'   => '#e1306c',
	'fa-linkedin-in' => '#0077b5',
	'fa-linkedin'    => '#0077b5',
	'fa-youtube'     => '#ff0000',
	'fa-pinterest'   => '#e60023',
	'fa-tiktok'      => '#010101',
	'fa-github'      => '#24292e',
	'fa-whatsapp'    => '#25d366',
	'fa-telegram'    => '#0088cc',
	'fa-reddit'      => '#ff4500',
	'fa-snapchat'    => '#fffc00',
	'fa-discord'     => '#5865f2',
];

if ( empty( $icons ) ) {
	return;
}

?>
<div class="si-wrap <?php echo esc_attr( $layout ); ?> si-size-<?php echo esc_attr( $icon_size ); ?>">
	<div class="si-list">
		<?php foreach ( $icons as $item ) :
			$icon_val    = $item['icon']['value'] ?? '';
			$label       = $item['label'] ?? '';
			$url         = $item['url']['url'] ?? '#';
			$is_external = ! empty( $item['url']['is_external'] );
			$nofollow    = ! empty( $item['url']['nofollow'] );
			$icon_color  = $item['icon_color'] ?? '';
			$bg_color    = $item['bg_color'] ?? '';
			$tooltip     = $item['tooltip'] ?? '';

			// Auto brand color for layout-4
			if ( $layout === 'layout-4' && empty( $bg_color ) ) {
				$icon_slug = str_replace( [ 'fab ', 'fas ', 'far ', 'fa ' ], '', $icon_val );
				$bg_color  = $brand_colors[ $icon_slug ] ?? '#64748b';
			}

			$style_parts = [];
			// Per-item colours go through custom properties so each layout decides where they land
			// (fill, outline, icon tint) instead of an inline background flattening every layout.
			if ( $bg_color )   { $style_parts[] = "--si-bg:{$bg_color}"; }
			if ( $icon_color ) { $style_parts[] = "--si-color:{$icon_color}"; }
			$style_attr = $style_parts ? ' style="' . esc_attr( implode( ';', $style_parts ) ) . '"' : '';

			$attrs  = ' href="' . esc_url( $url ) . '"';
			$attrs .= $is_external ? ' target="_blank" rel="noopener noreferrer' . ( $nofollow ? ' nofollow' : '' ) . '"' : '';
			if ( $tooltip ) { $attrs .= ' title="' . esc_attr( $tooltip ) . '"'; }
		?>
		<a class="si-link"<?php echo $attrs . $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
			<?php if ( $label && in_array( $layout, [ 'layout-5', 'layout-7', 'layout-8' ], true ) ) : ?>
			<span class="si-label"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
		</a>
		<?php endforeach; ?>
	</div>
</div>
