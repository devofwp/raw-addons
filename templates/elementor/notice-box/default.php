<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Notice Box.
 *
 * @var string $look
 * @var array  $icon
 * @var string $text
 * @var string $link_text
 * @var array  $link
 */

use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$look = in_array( $look ?? '', [ 'bar', 'info', 'warning', 'tip', 'accent', 'plain' ], true ) ? $look : 'info';
if ( '' === trim( (string) ( $text ?? '' ) ) && '' === trim( (string) ( $link_text ?? '' ) ) ) {
	return;
}
$attrs = '' !== trim( (string) ( $link_text ?? '' ) ) ? UiKit::link_attrs( $link ?? '' ) : '';
?>
<div class="rui rnb raw-addons-notice-box is-<?php echo esc_attr( $look ); ?>"<?php echo 'warning' === $look ? ' role="note"' : ''; ?>>
	<?php UiKit::icon( $icon ?? [], 'rnb-icon' ); ?>
	<p class="rnb-text">
		<?php UiKit::rich( $text ?? '' ); ?>
		<?php if ( $attrs ) : ?>
			<a class="rnb-link"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link_attrs(). ?>><?php echo esc_html( $link_text ); ?> <span aria-hidden="true">&rarr;</span></a>
		<?php endif; ?>
	</p>
</div>
