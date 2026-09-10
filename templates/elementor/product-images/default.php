<?php
/**
 * Template: WooCommerce Single Product Images.
 *
 * `$_images` is the ordered list of attachment ids the widget resolved and
 * `$_product` the WC_Product. The gallery is this plugin's own markup, not
 * WooCommerce's — see the class docblock for why.
 *
 * Every item carries its full-size URL on the item itself rather than in a JSON
 * blob: the lightbox and the main-image swap both read it straight off the
 * element they were given, so there is no index to keep in step with the DOM.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var WC_Product $rpi_product */
$rpi_product = $_product;
$rpi_ids     = (array) $_images;

$rpi_position = in_array( $thumbs_position ?? 'bottom', [ 'bottom', 'left', 'right', 'none' ], true )
	? $thumbs_position
	: 'bottom';

$rpi_main_size  = ! empty( $image_size ) ? $image_size : 'woocommerce_single';
$rpi_thumb_size = ! empty( $thumb_size ) ? $thumb_size : 'woocommerce_gallery_thumbnail';
$rpi_lightbox   = 'yes' === ( $enable_lightbox ?? 'yes' );
$rpi_zoom       = 'yes' === ( $enable_zoom ?? 'yes' );

$wrapper_classes = [
	'raw-addons-product-images',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	'woocommerce',
	'thumbs-' . $rpi_position,
];

if ( $rpi_zoom ) {
	$wrapper_classes[] = 'has-zoom';
}

if ( $rpi_lightbox ) {
	$wrapper_classes[] = 'has-lightbox';
}

if ( count( $rpi_ids ) < 2 ) {
	// One image is not a gallery: the thumbnail strip would be a single
	// thumbnail of the picture directly above it.
	$wrapper_classes[] = 'is-single';
}
?>
<div
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	data-rpi-product="<?php echo esc_attr( $rpi_product->get_id() ); ?>"
	data-rpi-zoom="<?php echo esc_attr( $rpi_zoom ? 'yes' : 'no' ); ?>"
	data-rpi-lightbox="<?php echo esc_attr( $rpi_lightbox ? 'yes' : 'no' ); ?>"
	data-rpi-variations="<?php echo esc_attr( 'yes' === ( $variation_sync ?? 'yes' ) ? 'yes' : 'no' ); ?>"
	data-rpi-close-label="<?php esc_attr_e( 'Close', 'raw-addons' ); ?>"
	data-rpi-prev-label="<?php esc_attr_e( 'Previous image', 'raw-addons' ); ?>"
	data-rpi-next-label="<?php esc_attr_e( 'Next image', 'raw-addons' ); ?>"
>
	<?php if ( ! $rpi_ids ) : ?>
		<div class="rpi-main rpi-placeholder">
			<?php
			// wc_placeholder_img() carries WooCommerce's own placeholder class,
			// so a shop that has replaced the placeholder gets its own here.
			echo wp_kses_post( wc_placeholder_img( $rpi_main_size ) );
			?>
		</div>
	<?php else : ?>

		<?php
		$rpi_first = $rpi_ids[0];
		$rpi_full  = wp_get_attachment_image_url( $rpi_first, 'full' );
		?>
		<div class="rpi-main" data-rpi-stage>
			<?php
			echo wp_get_attachment_image(
				$rpi_first,
				$rpi_main_size,
				false,
				[
					'class'         => 'rpi-main-image',
					'data-rpi-full' => (string) $rpi_full,
				]
			);
			?>

			<?php if ( $rpi_lightbox ) : ?>
				<button type="button" class="rpi-expand" aria-label="<?php esc_attr_e( 'View full size', 'raw-addons' ); ?>">
					<span aria-hidden="true">&#10530;</span>
				</button>
			<?php endif; ?>
		</div>

		<?php if ( 'none' !== $rpi_position && count( $rpi_ids ) > 1 ) : ?>
			<div class="rpi-thumbs" role="list">
				<?php foreach ( $rpi_ids as $rpi_index => $rpi_id ) : ?>
					<?php
					$rpi_item_full = wp_get_attachment_image_url( $rpi_id, 'full' );
					$rpi_item_main = wp_get_attachment_image_src( $rpi_id, $rpi_main_size );
					?>
					<button
						type="button"
						role="listitem"
						class="rpi-thumb<?php echo 0 === $rpi_index ? ' is-active' : ''; ?>"
						data-rpi-thumb
						data-rpi-index="<?php echo esc_attr( $rpi_index ); ?>"
						data-rpi-full="<?php echo esc_url( (string) $rpi_item_full ); ?>"
						data-rpi-src="<?php echo esc_url( $rpi_item_main ? $rpi_item_main[0] : (string) $rpi_item_full ); ?>"
						data-rpi-srcset="<?php echo esc_attr( (string) wp_get_attachment_image_srcset( $rpi_id, $rpi_main_size ) ); ?>"
						data-rpi-sizes="<?php echo esc_attr( (string) wp_get_attachment_image_sizes( $rpi_id, $rpi_main_size ) ); ?>"
						data-rpi-alt="<?php echo esc_attr( (string) get_post_meta( $rpi_id, '_wp_attachment_image_alt', true ) ); ?>"
					>
						<?php echo wp_get_attachment_image( $rpi_id, $rpi_thumb_size, false, [ 'class' => 'rpi-thumb-image' ] ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	<?php endif; ?>
</div>
