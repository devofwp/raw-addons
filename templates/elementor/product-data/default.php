<?php
/**
 * Template: WooCommerce Single Product Data.
 *
 * Walks the `blocks` repeater in the order the user arranged it and renders one
 * block per row. `$_product` is the resolved WC_Product and `$_settings` the
 * control values, both put there by the widget.
 *
 * Every value comes from WooCommerce — `get_price_html()`, `wc_get_stock_html()`,
 * `wc_get_product_category_list()` — rather than being rebuilt here, so the
 * filters a shop relies on (currency switchers, tax suffixes, stock wording)
 * all still run. Only the wrappers are ours.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var WC_Product $rpd_product */
$rpd_product = $_product;
$rpd_rows    = ! empty( $blocks ) && is_array( $blocks ) ? $blocks : [];

// Whitelisted against the control's own options — the tag goes straight into
// markup, so it may never be whatever happened to be in the database.
$rpd_allowed_tags = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' ];
$rpd_tag          = in_array( $title_tag ?? 'h2', $rpd_allowed_tags, true ) ? $title_tag : 'h2';

$rpd_words = max( 0, absint( $excerpt_words ?? 0 ) );

$wrapper_classes = [
	'raw-addons-product-data',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	// WooCommerce scopes its price (`del`/`ins`) and `.stock` colours under
	// `.woocommerce`, and this widget renders both.
	'woocommerce',
];

/**
 * The label before a meta value.
 *
 * Falls back to WooCommerce's own wording — in WooCommerce's text domain on
 * purpose, so the label matches the rest of the shop and picks up the
 * translation the site already has, including the singular/plural forms that
 * this plugin has no reason to duplicate.
 *
 * @param string $custom Row's own label, empty for the default.
 * @param string $fallback WooCommerce's wording.
 */
$rpd_label = static function ( $custom, $fallback ) {
	$custom = trim( (string) $custom );

	return '' !== $custom ? $custom : $fallback;
};
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
	<?php
	foreach ( $rpd_rows as $rpd_row ) :
		$rpd_block = $rpd_row['block'] ?? '';

		switch ( $rpd_block ) :

			case 'title':
				// get_the_title() rather than $product->get_name(), so the
				// `the_title` filter still runs — that is what a translation
				// plugin or a "new!" prefix hooks into.
				$rpd_title = get_the_title( $rpd_product->get_id() );

				if ( '' === trim( wp_strip_all_tags( $rpd_title ) ) ) {
					break;
				}
				?>
				<<?php echo esc_attr( $rpd_tag ); ?> class="rpd-block rpd-title">
					<?php if ( 'yes' === ( $title_link ?? '' ) ) : ?>
						<a href="<?php echo esc_url( $rpd_product->get_permalink() ); ?>"><?php echo wp_kses_post( $rpd_title ); ?></a>
					<?php else : ?>
						<?php echo wp_kses_post( $rpd_title ); ?>
					<?php endif; ?>
				</<?php echo esc_attr( $rpd_tag ); ?>>
				<?php
				break;

			case 'price':
				$rpd_price = $rpd_product->get_price_html();

				// Empty for a product with no price set at all, and for a
				// variable product whose variations have none.
				if ( ! $rpd_price ) {
					break;
				}
				?>
				<div class="rpd-block rpd-price price"><?php echo wp_kses_post( $rpd_price ); ?></div>
				<?php
				break;

			case 'excerpt':
				$rpd_excerpt = apply_filters( 'woocommerce_short_description', $rpd_product->get_short_description() );

				if ( '' === trim( wp_strip_all_tags( (string) $rpd_excerpt ) ) ) {
					break;
				}

				// Trimming has to strip tags first — wp_trim_words() counts
				// markup as words and can cut a tag in half.
				if ( $rpd_words > 0 ) {
					$rpd_excerpt = wp_trim_words( wp_strip_all_tags( $rpd_excerpt ), $rpd_words );
				}
				?>
				<div class="rpd-block rpd-excerpt woocommerce-product-details__short-description">
					<?php echo wp_kses_post( $rpd_excerpt ); ?>
				</div>
				<?php
				break;

			case 'stock':
				// Returns '' when there is nothing to say — an always-in-stock
				// product with no stock management, for instance.
				$rpd_stock = wc_get_stock_html( $rpd_product );

				if ( '' === trim( $rpd_stock ) ) {
					break;
				}
				?>
				<div class="rpd-block rpd-stock"><?php echo wp_kses_post( $rpd_stock ); ?></div>
				<?php
				break;

			case 'sku':
				// Matching WooCommerce's own meta.php: nothing at all when SKUs
				// are switched off, and "N/A" for a product that simply has none.
				if ( ! wc_product_sku_enabled() ) {
					break;
				}

				$rpd_sku = $rpd_product->get_sku();
				?>
				<div class="rpd-block rpd-meta rpd-sku sku_wrapper">
					<span class="rpd-meta-label"><?php echo esc_html( $rpd_label( $rpd_row['label'] ?? '', __( 'SKU:', 'woocommerce' ) ) ); ?></span>
					<span class="sku"><?php echo esc_html( $rpd_sku ? $rpd_sku : __( 'N/A', 'woocommerce' ) ); ?></span>
				</div>
				<?php
				break;

			case 'categories':
				$rpd_ids = $rpd_product->get_category_ids();

				if ( ! $rpd_ids ) {
					break;
				}

				// wc_get_product_category_list() is what builds the linked list
				// on a real product page, so the links, separators and filters
				// are identical here.
				$rpd_list = wc_get_product_category_list(
					$rpd_product->get_id(),
					', ',
					'<span class="rpd-meta-label">' . esc_html( $rpd_label( $rpd_row['label'] ?? '', _n( 'Category:', 'Categories:', count( $rpd_ids ), 'woocommerce' ) ) ) . '</span> ',
					''
				);

				if ( ! $rpd_list ) {
					break;
				}
				?>
				<div class="rpd-block rpd-meta rpd-categories posted_in"><?php echo wp_kses_post( $rpd_list ); ?></div>
				<?php
				break;

			case 'tags':
				$rpd_ids = $rpd_product->get_tag_ids();

				if ( ! $rpd_ids ) {
					break;
				}

				$rpd_list = wc_get_product_tag_list(
					$rpd_product->get_id(),
					', ',
					'<span class="rpd-meta-label">' . esc_html( $rpd_label( $rpd_row['label'] ?? '', _n( 'Tag:', 'Tags:', count( $rpd_ids ), 'woocommerce' ) ) ) . '</span> ',
					''
				);

				if ( ! $rpd_list ) {
					break;
				}
				?>
				<div class="rpd-block rpd-meta rpd-tags tagged_as"><?php echo wp_kses_post( $rpd_list ); ?></div>
				<?php
				break;

		endswitch;
	endforeach;
	?>
</div>
