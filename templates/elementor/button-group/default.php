<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Button Group.
 *
 * @var array  $buttons
 * @var string $hide_on_tablet
 * @var string $scheme
 */

use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$classes = [ 'rui', 'rbg', 'raw-addons-button-group' ];
if ( 'dark' === ( $scheme ?? 'light' ) ) {
	$classes[] = 'is-dark';
}
if ( 'yes' === ( $hide_on_tablet ?? '' ) ) {
	$classes[] = 'hide-line-sm';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php UiKit::buttons( $buttons ?? [] ); ?>
</div>
