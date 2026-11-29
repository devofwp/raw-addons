<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Anchor Nav.
 *
 * @var array  $items
 * @var string $numbered
 * @var string $spy
 * @var string $aria_label
 * @var string $look
 * @var string $title
 */

defined( 'ABSPATH' ) || exit;

$items = array_values(
	array_filter(
		(array) ( $items ?? [] ),
		static fn( $i ) => '' !== trim( (string) ( $i['label'] ?? '' ) ) && '' !== preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $i['anchor'] ?? '' ) )
	)
);
if ( ! $items ) {
	return;
}
$look = 'list' === ( $look ?? 'pills' ) ? 'list' : 'pills';
?>
<nav class="rui ran raw-addons-anchor-nav is-<?php echo esc_attr( $look ); ?>"<?php echo 'yes' === ( $spy ?? 'yes' ) ? ' data-ran-spy' : ''; ?> aria-label="<?php echo esc_attr( $aria_label ?? '' ); ?>">
	<?php if ( 'list' === $look && '' !== trim( (string) ( $title ?? '' ) ) ) : ?>
		<div class="ran-title"><?php echo esc_html( $title ); ?></div>
	<?php endif; ?>
	<?php
	foreach ( $items as $n => $item ) :
		$anchor = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $item['anchor'] );
		?>
		<a href="#<?php echo esc_attr( $anchor ); ?>"<?php echo '2' === (string) ( $item['level'] ?? '1' ) ? ' class="is-sub"' : ''; ?>>
			<?php if ( 'yes' === ( $numbered ?? 'yes' ) ) : ?>
				<b><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></b>
			<?php endif; ?>
			<?php echo esc_html( $item['label'] ); ?>
		</a>
	<?php endforeach; ?>
</nav>
