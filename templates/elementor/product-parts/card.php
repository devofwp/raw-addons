<?php
/**
 * Template: single product card.
 *
 * Shared by every product widget that renders cards (Product Grid, Product
 * Carousel, …). Receives the full widget settings plus the product object, so
 * every control id is available here as a local variable.
 *
 * @var \WC_Product $_product
 * @var array       $_settings Full widget settings, for helpers that take the
 *                             whole array rather than individual variables.
 */

use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $_product ) ) {
	return;
}

$gallery  = $_product->get_gallery_image_ids();
$has_swap = 'swap' === ( $image_hover ?? '' ) && ! empty( $gallery[0] );
$img_size = ! empty( $image_size ) ? $image_size : 'woocommerce_thumbnail';
$permalink = get_permalink( $_product->get_id() );

$item_classes = [ 'rpg-item', 'product-type-' . $_product->get_type() ];

if ( $_product->is_on_sale() ) {
	$item_classes[] = 'is-on-sale';
}
if ( ! $_product->is_in_stock() ) {
	$item_classes[] = 'is-out-of-stock';
}
if ( $has_swap ) {
	$item_classes[] = 'has-swap';
}

$badges = WooFns::badges( (array) ( $_settings ?? [] ), $_product );

// With the image hidden there is nothing to hover over, so the button falls
// back into the content regardless of the position setting.
$cart_in_content = 'content' === ( $cart_position ?? 'content' ) || 'yes' !== ( $show_image ?? 'yes' );
?>
<div class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>">

	<?php if ( 'yes' === ( $show_image ?? 'yes' ) ) : ?>
		<div class="rpg-thumb">
			<a href="<?php echo esc_url( $permalink ); ?>" class="rpg-thumb-link">
				<?php
				echo wp_kses_post( $_product->get_image( $img_size, [ 'class' => 'rpg-thumb-main' ] ) );

				if ( $has_swap ) {
					echo wp_kses_post(
						wp_get_attachment_image( $gallery[0], $img_size, false, [ 'class' => 'rpg-thumb-swap' ] )
					);
				}
				?>
			</a>

			<?php if ( $badges ) : ?>
				<div class="rpg-badges">
					<?php foreach ( $badges as $badge ) : ?>
						<span class="rpg-badge <?php echo esc_attr( $badge['class'] ); ?>">
							<?php echo esc_html( $badge['label'] ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( 'yes' === ( $show_cart ?? 'yes' ) && ! $cart_in_content ) : ?>
				<div class="rpg-cart rpg-cart-hover">
					<?php echo WooFns::add_to_cart_link( $_product, $cart_text ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="rpg-content">
		<?php if ( 'yes' === ( $show_category ?? '' ) ) : ?>
			<?php $cat_list = wc_get_product_category_list( $_product->get_id(), ', ' ); ?>
			<?php if ( $cat_list ) : ?>
				<div class="rpg-cat"><?php echo wp_kses_post( $cat_list ); ?></div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_title ?? 'yes' ) ) : ?>
			<?php $tag = ! empty( $title_tag ) ? $title_tag : 'h3'; ?>
			<<?php echo esc_attr( $tag ); ?> class="rpg-title">
				<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $_product->get_name() ); ?></a>
			</<?php echo esc_attr( $tag ); ?>>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_rating ?? 'yes' ) ) : ?>
			<?php $rating_html = wc_get_rating_html( $_product->get_average_rating(), $_product->get_rating_count() ); ?>
			<?php if ( $rating_html ) : ?>
				<div class="rpg-rating"><?php echo wp_kses_post( $rating_html ); ?></div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_price ?? 'yes' ) ) : ?>
			<?php $price_html = $_product->get_price_html(); ?>
			<?php if ( $price_html ) : ?>
				<div class="rpg-price"><?php echo wp_kses_post( $price_html ); ?></div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_excerpt ?? '' ) ) : ?>
			<?php
			$short = $_product->get_short_description();
			$words = ! empty( $excerpt_length ) ? absint( $excerpt_length ) : 12;
			?>
			<?php if ( $short ) : ?>
				<div class="rpg-excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $short ), $words ) ); ?></div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_cart ?? 'yes' ) && $cart_in_content ) : ?>
			<div class="rpg-cart">
				<?php echo WooFns::add_to_cart_link( $_product, $cart_text ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		<?php endif; ?>
	</div>
</div>
