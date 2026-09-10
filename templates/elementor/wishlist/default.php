<?php
/**
 * Template: WooCommerce Wishlist.
 *
 * The saved products are the shared product card, so they look exactly as they
 * did in the grid they were saved from — and the card's own wishlist button is
 * what removes them, which is why no separate remove control is rendered here.
 *
 * @var \WP_Query $_query
 * @var array     $_settings
 */

use RawAddons\Helper\Fns;
use RawAddons\Helper\ProductListFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rwl_count = ProductListFns::count( ProductListFns::WISHLIST );

$wrapper_classes = [
	'raw-addons-wishlist',
	'raw-addons-product-scope',
	// WooCommerce scopes its own card CSS — star ratings above all — under
	// `.woocommerce`, a class only its own pages carry.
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

// Keyed on what the query actually found, not on the stored count: a product
// that has since been deleted or unpublished is still an id on the list, and
// counting it would leave the widget showing neither cards nor an empty state.
if ( ! $_query->found_posts ) {
	$wrapper_classes[] = 'is-empty';
}

$rwl_shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<div
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	data-rpl-widget="<?php echo esc_attr( ProductListFns::WISHLIST ); ?>"
>

	<?php if ( 'yes' === ( $show_heading ?? 'yes' ) || 'yes' === ( $show_clear ?? 'yes' ) ) : ?>
		<div class="rpl-toolbar">
			<?php if ( 'yes' === ( $show_heading ?? 'yes' ) ) : ?>
				<?php
				// Carries the count so the JS can find it after a toggle
				// anywhere on the page, not only inside this widget.
				?>
				<p class="rpl-count" data-rpl-count="<?php echo esc_attr( ProductListFns::WISHLIST ); ?>">
					<?php
					printf(
						/* translators: %s: number of wishlist items. */
						esc_html( _n( '%s item', '%s items', $rwl_count, 'raw-addons' ) ),
						esc_html( number_format_i18n( $rwl_count ) )
					);
					?>
				</p>
			<?php endif; ?>

			<?php if ( 'yes' === ( $show_clear ?? 'yes' ) && $_query->found_posts ) : ?>
				<button
					type="button"
					class="rpl-clear"
					<?php echo ProductListFns::button_attrs( ProductListFns::WISHLIST, 0 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					data-rpl-op="clear"
				><?php echo esc_html( $clear_text ?? __( 'Clear wishlist', 'raw-addons' ) ); ?></button>
			<?php endif; ?>
		</div>
	<?php endif; ?>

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

			wp_reset_postdata();
			?>
		</div>
	<?php endif; ?>

	<?php
	// Always rendered, hidden by CSS while there are items — removing the last
	// item is a client-side event, and the empty state has to be there for the
	// JS to reveal without another round trip.
	?>
	<div class="rpl-empty">
		<p class="rpl-empty-text"><?php echo esc_html( $empty_text ?? __( 'Your wishlist is empty.', 'raw-addons' ) ); ?></p>

		<?php if ( ! empty( $empty_link_text ) ) : ?>
			<a class="rpl-empty-link" href="<?php echo esc_url( $rwl_shop ); ?>">
				<?php echo esc_html( $empty_link_text ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
