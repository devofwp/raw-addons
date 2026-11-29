<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: WooCommerce Add to Cart.
 *
 * @var \WC_Product $_product
 * @var array       $_settings Full widget settings.
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $_product ) ) {
	return;
}

$ratc_mode  = 'form' === ( $mode ?? 'button' ) ? 'form' : 'button';
$ratc_price = 'yes' === ( $show_price ?? '' ) ? $_product->get_price_html() : '';
$ratc_pos   = $price_position ?? 'above';

/**
 * Whether the button mode can actually add this product in one step.
 *
 * `supports( 'ajax_add_to_cart' )` is false for variable, grouped and external
 * products — for those WooFns::add_to_cart_link() emits a plain "Select
 * options" link to the product page, and a quantity box next to a link that
 * navigates away would be a lie.
 */
$ratc_addable = $_product->is_purchasable()
	&& $_product->is_in_stock()
	&& $_product->supports( 'ajax_add_to_cart' );

$ratc_qty = 'button' === $ratc_mode && 'yes' === ( $show_quantity ?? '' ) && $ratc_addable;

$wrapper_classes = [
	'raw-addons-product-add-to-cart',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	// WooCommerce scopes its quantity input, variation table and button CSS
	// under `.woocommerce`, a class only its own pages carry.
	'woocommerce',
	'mode-' . $ratc_mode,
	'product-type-' . $_product->get_type(),
];

if ( $ratc_qty ) {
	$wrapper_classes[] = 'has-qty';
}
if ( $ratc_price ) {
	$wrapper_classes[] = 'price-' . $ratc_pos;
}

/**
 * The icon is built once and handed to WooFns::add_to_cart_link(), which is
 * the single place that knows how the loop button has to be marked up for
 * WooCommerce's ajax handler to pick it up.
 */
$ratc_icon = '';
if ( 'button' === $ratc_mode && ! empty( $button_icon['value'] ) ) {
	ob_start();
	Icons_Manager::render_icon( $button_icon, [ 'aria-hidden' => 'true' ] );
	$ratc_icon = ob_get_clean();
}

$ratc_start = max( 1, absint( $qty_default ?? 1 ) );

// WooCommerce's own stock/step rules, so the input cannot offer a quantity the
// product would refuse.
$ratc_max = $_product->get_max_purchase_quantity();
$ratc_min = $_product->get_min_purchase_quantity();

if ( $ratc_max > 0 ) {
	$ratc_start = min( $ratc_start, $ratc_max );
}
$ratc_start = max( $ratc_start, $ratc_min );

$ratc_price_html = $ratc_price
	? '<div class="ratc-price">' . wp_kses_post( $ratc_price ) . '</div>'
	: '';
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">

	<?php if ( $ratc_price_html && 'above' === $ratc_pos ) : ?>
		<?php echo $ratc_price_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php endif; ?>

	<div class="ratc-row">

		<?php if ( $ratc_price_html && 'inline' === $ratc_pos ) : ?>
			<?php echo $ratc_price_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>

		<?php if ( 'form' === $ratc_mode ) : ?>
			<?php
			// WooCommerce's single-product templates read the globals rather
			// than taking arguments, so stand them up around the call.
			WooFns::with_product(
				$_product,
				static function () {
					woocommerce_template_single_add_to_cart();
				}
			);
			?>
		<?php else : ?>

			<?php if ( $ratc_qty ) : ?>
				<div class="ratc-qty-box<?php echo 'yes' === ( $qty_steppers ?? 'yes' ) ? ' has-steppers' : ''; ?>">
					<?php if ( 'yes' === ( $qty_steppers ?? 'yes' ) ) : ?>
						<button type="button" class="ratc-qty-step ratc-qty-minus" aria-label="<?php esc_attr_e( 'Decrease quantity', 'raw-addons' ); ?>">&minus;</button>
					<?php endif; ?>

					<input
						type="number"
						class="ratc-qty"
						value="<?php echo esc_attr( $ratc_start ); ?>"
						min="<?php echo esc_attr( $ratc_min ); ?>"
						<?php echo $ratc_max > 0 ? 'max="' . esc_attr( $ratc_max ) . '"' : ''; ?>
						step="1"
						inputmode="numeric"
						aria-label="<?php esc_attr_e( 'Quantity', 'raw-addons' ); ?>"
					/>

					<?php if ( 'yes' === ( $qty_steppers ?? 'yes' ) ) : ?>
						<button type="button" class="ratc-qty-step ratc-qty-plus" aria-label="<?php esc_attr_e( 'Increase quantity', 'raw-addons' ); ?>">+</button>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php
			$ratc_link = WooFns::add_to_cart_link(
				$_product,
				$button_text ?? '',
				[
					'class'         => 'ratc-button',
					'icon'          => $ratc_icon,
					'icon_position' => $icon_position ?? 'before',
					'quantity'      => $ratc_start,
				]
			);
			echo $ratc_link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Anchor built from esc_*() parts plus icon markup, filtered by WooCommerce's woocommerce_loop_add_to_cart_link.
			?>

		<?php endif; ?>
	</div>

	<?php if ( $ratc_price_html && 'below' === $ratc_pos ) : ?>
		<?php echo $ratc_price_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php endif; ?>

	<?php
	// A variable or grouped product in button mode silently becomes a link to
	// the product page. That is the right frontend behaviour, but it looks like
	// a broken widget in the editor unless it says why.
	if ( 'button' === $ratc_mode && ! $ratc_addable && $_product->is_in_stock() ) {
		WooFns::editor_notice(
			sprintf(
				/* translators: %s: WooCommerce product type, e.g. variable. */
				__( 'A %s product cannot be added to the cart in one step, so this button links to the product page. Switch Mode to "Full Form" to show the options here.', 'raw-addons' ),
				$_product->get_type()
			)
		);
	}
	?>
</div>
