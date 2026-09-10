<?php
/**
 * Template: WooCommerce Product Compare.
 *
 * A real <table>: the point of comparing is reading one field across several
 * products on a single line, which is what a table row *is*. Screen readers get
 * the relationship for free, and the row labels are `<th scope="row">`.
 *
 * Columns are the products, so removing one has to take a cell out of every
 * row — `data-rpl-entry` is on each cell rather than on a wrapper, and the JS
 * removes every matching cell at once.
 *
 * @var \WP_Query $_query
 * @var array     $_settings
 */

use RawAddons\Elementor\Widgets\ProductCompare;
use RawAddons\Helper\ProductListFns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var \WC_Product[] $rpc_products */
$rpc_products = [];

while ( $_query->have_posts() ) {
	$_query->the_post();
	$rpc_product = wc_get_product( get_the_ID() );

	if ( $rpc_product ) {
		$rpc_products[] = $rpc_product;
	}
}
wp_reset_postdata();

$wrapper_classes = [
	'raw-addons-product-compare',
	'raw-addons-product-scope',
	// WooCommerce scopes its own CSS — star ratings above all — under
	// `.woocommerce`, a class only its own pages carry.
	'woocommerce',
];

if ( ! $rpc_products ) {
	$wrapper_classes[] = 'is-empty';
}

if ( 'yes' !== ( $show_labels ?? 'yes' ) ) {
	$wrapper_classes[] = 'no-labels';
}

$rpc_shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );

/**
 * The attribute names shown in the Attributes row.
 *
 * Only attributes that at least one compared product actually has, so the table
 * does not grow a row of empty cells for every attribute the shop has ever
 * registered.
 */
$rpc_attributes = [];

if ( 'yes' === ( $show_attributes ?? 'yes' ) ) {
	foreach ( $rpc_products as $rpc_product ) {
		foreach ( $rpc_product->get_attributes() as $rpc_attr ) {
			$rpc_name = $rpc_attr->get_name();

			if ( ! isset( $rpc_attributes[ $rpc_name ] ) ) {
				$rpc_attributes[ $rpc_name ] = wc_attribute_label( $rpc_name );
			}
		}
	}
}

/**
 * One row's cells for every product.
 *
 * @param array    $products Products, in column order.
 * @param callable $cell     Receives a product, returns the cell's HTML.
 */
$rpc_row = static function ( array $products, callable $cell ) {
	foreach ( $products as $product ) {
		printf(
			'<td data-rpl-entry="%s">%s</td>',
			esc_attr( $product->get_id() ),
			$cell( $product ) // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
};

$rpc_rows   = ProductCompare::rows();
$rpc_labels = $rpc_rows;
?>
<div
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	data-rpl-widget="<?php echo esc_attr( ProductListFns::COMPARE ); ?>"
>
	<?php if ( 'yes' === ( $show_clear ?? 'yes' ) ) : ?>
		<div class="rpl-toolbar">
			<button
				type="button"
				class="rpl-clear"
				<?php echo ProductListFns::button_attrs( ProductListFns::COMPARE, 0 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				data-rpl-op="clear"
			><?php echo esc_html( $clear_text ?? __( 'Clear all', 'raw-addons' ) ); ?></button>
		</div>
	<?php endif; ?>

	<?php if ( $rpc_products ) : ?>
		<div class="rpc-scroll">
			<table class="rpc-table">
				<?php if ( 'yes' === ( $show_remove ?? 'yes' ) ) : ?>
					<tr class="rpc-row rpc-row-remove">
						<?php if ( 'yes' === ( $show_labels ?? 'yes' ) ) : ?>
							<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Remove', 'raw-addons' ); ?></span></th>
						<?php endif; ?>
						<?php
						$rpc_row(
							$rpc_products,
							static function ( $product ) {
								return sprintf(
									'<button type="button" class="rpc-remove" aria-label="%s" %s data-rpl-op="remove">&times;</button>',
									esc_attr(
										sprintf(
											/* translators: %s: product name. */
											__( 'Remove %s from compare', 'raw-addons' ),
											$product->get_name()
										)
									),
									ProductListFns::button_attrs( ProductListFns::COMPARE, (int) $product->get_id() )
								);
							}
						);
						?>
					</tr>
				<?php endif; ?>

				<?php foreach ( $rpc_rows as $rpc_control => $rpc_label ) : ?>
					<?php
					if ( 'yes' !== ( $_settings[ $rpc_control ] ?? '' ) ) {
						continue;
					}

					// The attributes row is really several rows, one per
					// attribute — handled after this loop's simple cases.
					if ( 'show_attributes' === $rpc_control ) {
						continue;
					}
					?>
					<tr class="rpc-row rpc-row-<?php echo esc_attr( str_replace( 'show_', '', $rpc_control ) ); ?>">
						<?php if ( 'yes' === ( $show_labels ?? 'yes' ) ) : ?>
							<th scope="row"><?php echo esc_html( $rpc_label ); ?></th>
						<?php endif; ?>
						<?php
						$rpc_row(
							$rpc_products,
							static function ( $product ) use ( $rpc_control, $_settings ) {
								switch ( $rpc_control ) {
									case 'show_image':
										return sprintf(
											'<a href="%s" class="rpc-image">%s</a>',
											esc_url( get_permalink( $product->get_id() ) ),
											wp_kses_post( $product->get_image( $_settings['image_size'] ?? 'woocommerce_thumbnail' ) )
										);

									case 'show_title':
										return sprintf(
											'<a href="%s" class="rpc-title">%s</a>',
											esc_url( get_permalink( $product->get_id() ) ),
											esc_html( $product->get_name() )
										);

									case 'show_price':
										return wp_kses_post( $product->get_price_html() );

									case 'show_rating':
										$html = wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() );

										return $html
											? wp_kses_post( $html )
											: '<span class="rpc-none">' . esc_html__( 'No reviews yet', 'raw-addons' ) . '</span>';

									case 'show_description':
										$short = $product->get_short_description();

										return $short
											? esc_html( wp_trim_words( wp_strip_all_tags( $short ), absint( $_settings['excerpt_length'] ?? 20 ) ) )
											: '<span class="rpc-none">&mdash;</span>';

									case 'show_stock':
										return sprintf(
											'<span class="rpc-stock %s">%s</span>',
											esc_attr( $product->is_in_stock() ? 'is-in-stock' : 'is-out-of-stock' ),
											esc_html( $product->is_in_stock() ? __( 'In stock', 'raw-addons' ) : __( 'Out of stock', 'raw-addons' ) )
										);

									case 'show_sku':
										return $product->get_sku()
											? esc_html( $product->get_sku() )
											: '<span class="rpc-none">&mdash;</span>';

									case 'show_categories':
										$cats = wc_get_product_category_list( $product->get_id(), ', ' );

										return $cats ? wp_kses_post( $cats ) : '<span class="rpc-none">&mdash;</span>';

									case 'show_cart':
										return WooFns::add_to_cart_link( $product );
								}

								return '';
							}
						);
						?>
					</tr>
				<?php endforeach; ?>

				<?php foreach ( $rpc_attributes as $rpc_attr_name => $rpc_attr_label ) : ?>
					<tr class="rpc-row rpc-row-attribute">
						<?php if ( 'yes' === ( $show_labels ?? 'yes' ) ) : ?>
							<th scope="row"><?php echo esc_html( $rpc_attr_label ); ?></th>
						<?php endif; ?>
						<?php
						$rpc_row(
							$rpc_products,
							static function ( $product ) use ( $rpc_attr_name ) {
								// wc_display_product_attributes() would render
								// the whole block; this needs one attribute at
								// a time so the columns line up.
								$value = $product->get_attribute( $rpc_attr_name );

								return $value ? esc_html( $value ) : '<span class="rpc-none">&mdash;</span>';
							}
						);
						?>
					</tr>
				<?php endforeach; ?>
			</table>
		</div>
	<?php endif; ?>

	<?php
	// Always rendered, hidden by CSS while there are columns — removing the
	// last product is a client-side event, and the empty state has to be there
	// for the JS to reveal without another round trip.
	?>
	<div class="rpl-empty">
		<p class="rpl-empty-text"><?php echo esc_html( $empty_text ?? __( 'Nothing to compare yet.', 'raw-addons' ) ); ?></p>

		<?php if ( ! empty( $empty_link_text ) ) : ?>
			<a class="rpl-empty-link" href="<?php echo esc_url( $rpc_shop ); ?>">
				<?php echo esc_html( $empty_link_text ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
