<?php
/**
 * Template: WooCommerce Related / Upsell / Cross-sell.
 *
 * The card, the grid and every style control around them are the shared product
 * foundation — this file only adds the heading and the empty-state decision.
 *
 * `$_query` is null when the relation produced no ids at all, which is a
 * different thing from a query that found nothing: an upsell list can be empty
 * because the shop owner set none, and there is no point running a query to
 * discover that.
 *
 * @var \WP_Query|null $_query
 * @var array          $_settings
 */

use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rrp_has = $_query instanceof WP_Query && $_query->have_posts();

// A heading over an empty row is worse than nothing at all, so by default the
// whole widget disappears when the product has no upsells. Switching that off
// shows the "nothing found" line instead.
if ( ! $rrp_has && 'yes' === ( $hide_when_empty ?? 'yes' ) ) {
	return;
}

$rrp_allowed_tags = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' ];
$rrp_tag          = in_array( $heading_tag ?? 'h2', $rrp_allowed_tags, true ) ? $heading_tag : 'h2';
$rrp_heading      = trim( (string) ( $heading_text ?? '' ) );

$wrapper_classes = [
	'raw-addons-product-related',
	'raw-addons-product-scope',
	// WooCommerce scopes its own card CSS — star ratings above all — under
	// `.woocommerce`, a class only its own pages get.
	'woocommerce',
	$layout ?? 'layout-1',
	'cart-' . ( $cart_position ?? 'content' ),
];

if ( ! empty( $image_hover ) ) {
	$wrapper_classes[] = 'img-hover-' . $image_hover;
}

if ( 'yes' === ( $equal_height ?? '' ) && 'layout-4' !== ( $layout ?? '' ) ) {
	$wrapper_classes[] = 'is-equal-height';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
	<?php if ( '' !== $rrp_heading ) : ?>
		<<?php echo esc_attr( $rrp_tag ); ?> class="rrp-heading"><?php echo esc_html( $rrp_heading ); ?></<?php echo esc_attr( $rrp_tag ); ?>>
	<?php endif; ?>

	<?php if ( $rrp_has ) : ?>
		<div class="rpg-items">
			<?php
			while ( $_query->have_posts() ) :
				$_query->the_post();

				$product = wc_get_product( get_the_ID() );

				if ( ! $product ) {
					continue;
				}

				Fns::get_template(
					'elementor/product-parts/card',
					array_merge( $_settings, [ '_product' => $product, '_settings' => $_settings ] )
				);
			endwhile;

			// The widget is rendered inside whatever loop the page is running,
			// so the post pointer has to go back — see WooFns::with_product()
			// for the same problem stated at length.
			wp_reset_postdata();
			?>
		</div>
	<?php else : ?>
		<p class="rpg-empty"><?php echo esc_html( $not_found_text ?? __( 'No related products found.', 'raw-addons' ) ); ?></p>
	<?php endif; ?>
</div>
