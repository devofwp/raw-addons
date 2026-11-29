<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: the quick view modal's contents.
 *
 * Rendered only by QuickViewAjax, into a modal the JS has already put on the
 * page. There is one modal per page shared by every trigger on it, so this
 * layout is deliberately **not** configurable per widget: two triggers with
 * different settings would otherwise disagree about what the same modal should
 * look like. The trigger is fully styleable; the modal is styled once, by
 * src/sass/components/_quick-view-modal.scss.
 *
 * Called inside WooFns::with_product(), so `$GLOBALS['product']` and `$post`
 * are this product — which is what lets WooCommerce's own add-to-cart form,
 * variations and all, render here.
 *
 * @var \WC_Product $_product
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $_product ) ) {
	return;
}

$rqv_gallery   = $_product->get_gallery_image_ids();
$rqv_permalink = get_permalink( $_product->get_id() );
$rqv_rating    = wc_get_rating_html( $_product->get_average_rating(), $_product->get_rating_count() );
$rqv_excerpt   = $_product->get_short_description();
?>
<div class="rqv-product product-type-<?php echo esc_attr( $_product->get_type() ); ?>">

	<div class="rqv-media">
		<div class="rqv-main-image">
			<?php echo wp_kses_post( $_product->get_image( 'woocommerce_single' ) ); ?>
		</div>

		<?php if ( $rqv_gallery ) : ?>
			<div class="rqv-thumbs">
				<?php
				// The main image is the first thumb, so clicking back to it is
				// possible after picking a gallery shot.
				$rqv_main_id = $_product->get_image_id();

				if ( $rqv_main_id ) {
					printf(
						'<button type="button" class="rqv-thumb is-active" data-rqv-full="%s">%s</button>',
						esc_url( (string) wp_get_attachment_image_url( $rqv_main_id, 'woocommerce_single' ) ),
						wp_kses_post( (string) wp_get_attachment_image( $rqv_main_id, 'woocommerce_gallery_thumbnail' ) )
					);
				}

				foreach ( $rqv_gallery as $rqv_id ) {
					printf(
						'<button type="button" class="rqv-thumb" data-rqv-full="%s">%s</button>',
						esc_url( (string) wp_get_attachment_image_url( $rqv_id, 'woocommerce_single' ) ),
						wp_kses_post( (string) wp_get_attachment_image( $rqv_id, 'woocommerce_gallery_thumbnail' ) )
					);
				}
				?>
			</div>
		<?php endif; ?>
	</div>

	<div class="rqv-summary">
		<h2 class="rqv-title"><?php echo esc_html( $_product->get_name() ); ?></h2>

		<?php if ( $rqv_rating ) : ?>
			<div class="rqv-rating"><?php echo wp_kses_post( $rqv_rating ); ?></div>
		<?php endif; ?>

		<?php if ( $_product->get_price_html() ) : ?>
			<div class="rqv-price"><?php echo wp_kses_post( $_product->get_price_html() ); ?></div>
		<?php endif; ?>

		<?php if ( $rqv_excerpt ) : ?>
			<div class="rqv-excerpt"><?php echo wp_kses_post( wpautop( $rqv_excerpt ) ); ?></div>
		<?php endif; ?>

		<div class="rqv-cart">
			<?php
			// WooCommerce's real add-to-cart form, so a variable product gets
			// its variation dropdowns here rather than a link away.
			if ( function_exists( 'woocommerce_template_single_add_to_cart' ) ) {
				woocommerce_template_single_add_to_cart();
			}
			?>
		</div>

		<div class="rqv-meta">
			<?php if ( $_product->get_sku() ) : ?>
				<span class="rqv-sku">
					<?php esc_html_e( 'SKU:', 'raw-addons' ); ?>
					<span><?php echo esc_html( $_product->get_sku() ); ?></span>
				</span>
			<?php endif; ?>

			<?php $rqv_cats = wc_get_product_category_list( $_product->get_id(), ', ' ); ?>
			<?php if ( $rqv_cats ) : ?>
				<span class="rqv-cats">
					<?php esc_html_e( 'Category:', 'raw-addons' ); ?>
					<?php echo wp_kses_post( $rqv_cats ); ?>
				</span>
			<?php endif; ?>

			<?php
			$rqv_stock = $_product->is_in_stock()
				? __( 'In stock', 'raw-addons' )
				: __( 'Out of stock', 'raw-addons' );
			?>
			<span class="rqv-stock <?php echo esc_attr( $_product->is_in_stock() ? 'is-in-stock' : 'is-out-of-stock' ); ?>">
				<?php echo esc_html( $rqv_stock ); ?>
			</span>
		</div>

		<a class="rqv-full-link" href="<?php echo esc_url( $rqv_permalink ); ?>">
			<?php esc_html_e( 'View full details', 'raw-addons' ); ?>
		</a>
	</div>
</div>
