<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: WooCommerce Product Grid
 *
 * @var string    $layout
 * @var \WP_Query $_query
 * @var array     $_settings
 */

use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wrapper_classes = [
	'raw-addons-product-grid',
	'raw-addons-product-scope',
	// WooCommerce scopes its own card CSS — star ratings above all — under
	// `.woocommerce`, a class only its own pages get. Without it the rating
	// renders as the plain screen-reader text instead of stars.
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
	<?php if ( $_query->have_posts() ) : ?>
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
			?>
		</div>

		<?php
		if ( 'yes' === ( $show_pagination ?? '' ) && $_query->max_num_pages > 1 ) :
			$big   = 999999999;
			$links = paginate_links(
				[
					'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
					'format'    => '?paged=%#%',
					'current'   => max( 1, (int) $_query->get( 'paged' ) ),
					'total'     => (int) $_query->max_num_pages,
					'prev_text' => $prev_text ?? __( 'Prev', 'raw-addons' ),
					'next_text' => $next_text ?? __( 'Next', 'raw-addons' ),
					'type'      => 'plain',
				]
			);
			?>
			<?php if ( $links ) : ?>
				<nav class="rpg-pagination" aria-label="<?php esc_attr_e( 'Product pagination', 'raw-addons' ); ?>">
					<?php echo wp_kses_post( $links ); ?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>

		<?php wp_reset_postdata(); ?>

	<?php else : ?>
		<p class="rpg-empty"><?php echo esc_html( $not_found_text ?? __( 'No products found.', 'raw-addons' ) ); ?></p>
	<?php endif; ?>
</div>
