<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * CTA Banner.
 *
 * @var string $title
 * @var string $title_tag
 * @var string $description
 * @var array  $buttons
 * @var string $layout
 * @var string $glow
 * @var string $scheme
 */

use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$tag     = UiKit::tag( $title_tag ?? 'h2' );
$classes = [ 'rui', 'rcb', 'raw-addons-cta-banner', 'is-' . ( 'center' === ( $layout ?? 'row' ) ? 'center' : 'row' ) ];
if ( 'dark' === ( $scheme ?? 'dark' ) ) {
	$classes[] = 'is-dark';
}
if ( 'yes' === ( $glow ?? 'yes' ) ) {
	$classes[] = 'has-glow';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<div class="rcb-text">
		<?php if ( '' !== trim( (string) ( $title ?? '' ) ) ) : ?>
			<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted. ?> class="rcb-title"><?php echo esc_html( $title ); ?></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php endif; ?>
		<?php if ( '' !== trim( (string) ( $description ?? '' ) ) ) : ?>
			<p class="rcb-desc"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
	</div>
	<?php UiKit::buttons( $buttons ?? [], 'rcb-btns' ); ?>
</div>
