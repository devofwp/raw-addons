<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: WooCommerce Product Category Grid
 *
 * @var string     $layout
 * @var \WP_Term[] $_terms
 * @var array      $_settings
 */

use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wrapper_classes = [
	'raw-addons-product-category-grid',
	// The Woo family scope class. It carries the shared "WooCommerce is not
	// active" / "nothing found" message styles, and marks the widget as part of
	// the same family for anything that styles the group as a whole.
	'raw-addons-product-scope',
	// WooCommerce scopes parts of its own CSS — the placeholder image included —
	// under `.woocommerce`, a class only its own pages get.
	'woocommerce',
	$layout ?? 'layout-1',
];

if ( ! empty( $image_hover ) ) {
	$wrapper_classes[] = 'img-hover-' . $image_hover;
}

if ( 'yes' === ( $equal_height ?? '' ) && 'layout-4' !== ( $layout ?? '' ) ) {
	$wrapper_classes[] = 'is-equal-height';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
	<?php if ( ! empty( $_terms ) ) : ?>
		<div class="rcg-items">
			<?php
			foreach ( $_terms as $_term ) :
				Fns::get_template(
					'elementor/product-parts/category-card',
					array_merge( $_settings, [ '_term' => $_term, '_settings' => $_settings ] )
				);
			endforeach;
			?>
		</div>
	<?php else : ?>
		<p class="rpg-empty"><?php echo esc_html( $not_found_text ?? __( 'No product categories found.', 'raw-addons' ) ); ?></p>
	<?php endif; ?>
</div>
