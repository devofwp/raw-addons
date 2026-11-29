<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Section Intro.
 *
 * @var array  $tags
 * @var string $kicker
 * @var string $title
 * @var string $highlight
 * @var string $title_tag
 * @var string $description
 * @var array  $checks
 * @var array  $buttons
 * @var string $layout
 * @var string $size
 * @var string $scheme
 */

use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$layout  = in_array( $layout ?? '', [ 'stacked', 'center', 'split' ], true ) ? $layout : 'stacked';
$size    = in_array( $size ?? '', [ 'sm', 'md', 'lg' ], true ) ? $size : 'md';
$tag     = UiKit::tag( $title_tag ?? 'h2' );
$classes = [ 'rui', 'rsi', 'raw-addons-section-intro', 'is-' . $layout, 'is-' . $size ];
if ( 'dark' === ( $scheme ?? 'light' ) ) {
	$classes[] = 'is-dark';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<div class="rsi-text">
		<?php UiKit::tags( $tags ?? [], 'rsi-tags' ); ?>
		<?php if ( '' !== trim( (string) ( $kicker ?? '' ) ) ) : ?>
			<div class="rui-kicker rsi-kicker"><?php echo esc_html( $kicker ); ?></div>
		<?php endif; ?>
		<?php if ( '' !== trim( (string) ( $title ?? '' ) ) ) : ?>
			<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted. ?> class="rsi-title"><?php echo UiKit::highlight( $title, $highlight ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in highlight(). ?></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php endif; ?>
		<?php if ( '' !== trim( (string) ( $description ?? '' ) ) ) : ?>
			<?php UiKit::paras( $description, 'rsi-desc' ); ?>
		<?php endif; ?>
		<?php UiKit::checks( $checks ?? [], [], 'rsi-checks' ); ?>
		<?php
		if ( 'split' !== $layout ) {
			UiKit::buttons( $buttons ?? [], 'rsi-btns' );
		}
		?>
	</div>
	<?php
	if ( 'split' === $layout ) {
		UiKit::buttons( $buttons ?? [], 'rsi-btns' );
	}
	?>
</div>
