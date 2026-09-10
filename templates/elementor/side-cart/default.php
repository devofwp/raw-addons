<?php
/**
 * Template: WooCommerce Side Cart.
 *
 * The toggle and the cart body are both shared with the other cart widgets —
 * see templates/elementor/cart-parts/. Everything this file owns is the drawer
 * chrome around them: the overlay, the header and the sliding panel.
 *
 * The drawer is rendered *inside* the widget wrapper rather than moved to
 * <body>, matching the existing Off Canvas widget. That keeps every
 * `{{WRAPPER}} …` style selector working, at the cost of the standard
 * position:fixed caveat — an ancestor with a transform, filter or perspective
 * becomes the containing block and the drawer will position against it rather
 * than the viewport.
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rsc_floating = 'floating' === ( $toggle_display ?? 'inline' );
$rsc_side     = 'left' === ( $drawer_side ?? 'right' ) ? 'left' : 'right';
$rsc_title    = trim( (string) ( $drawer_title ?? '' ) );
$rsc_tag      = ! empty( $title_tag ) ? $title_tag : 'h3';

$wrapper_classes = [
	'raw-addons-side-cart',
	// The cart family scope class. WooFns::cart_fragments() keys its selectors
	// on this, and the shared toggle / body CSS hangs off it — load bearing.
	'raw-addons-cart-scope',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	// WooCommerce scopes the mini cart's own CSS under `.woocommerce`.
	'woocommerce',
	'toggle-' . ( $rsc_floating ? 'floating' : 'inline' ),
	'drawer-' . $rsc_side,
	'count-' . ( 'badge' === ( $count_style ?? 'badge' ) ? 'badge' : 'inline' ),
];

if ( $rsc_floating ) {
	$wrapper_classes[] = 'float-' . ( 'left' === ( $float_side ?? 'right' ) ? 'left' : 'right' );
}

$rsc_close_icon = '';
if ( ! empty( $close_icon['value'] ) ) {
	ob_start();
	Icons_Manager::render_icon( $close_icon, [ 'aria-hidden' => 'true' ] );
	$rsc_close_icon = ob_get_clean();
}
?>
<div
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	data-rsc-overlay-close="<?php echo esc_attr( 'yes' === ( $close_on_overlay ?? 'yes' ) && 'yes' === ( $show_overlay ?? 'yes' ) ? 'yes' : 'no' ); ?>"
	data-rsc-open-on-add="<?php echo esc_attr( 'yes' === ( $open_on_add ?? 'yes' ) ? 'yes' : 'no' ); ?>"
	data-rsc-lock="<?php echo esc_attr( 'yes' === ( $lock_scroll ?? 'yes' ) ? 'yes' : 'no' ); ?>"
>
	<?php
	Fns::get_template(
		'elementor/cart-parts/toggle',
		array_merge(
			// The control values only — get_defined_vars() would also hand over
			// Fns::get_template()'s own locals, $template_name among them, and
			// the nested extract() would send the call back into this file.
			(array) ( $_settings ?? [] ),
			[
				'_toggle_href'       => wc_get_cart_url(),
				'_toggle_expandable' => true,
			]
		)
	);
	?>

	<?php if ( 'yes' === ( $show_overlay ?? 'yes' ) ) : ?>
		<div class="rsc-overlay" aria-hidden="true"></div>
	<?php endif; ?>

	<div
		class="rsc-drawer"
		role="dialog"
		aria-modal="true"
		aria-hidden="true"
		aria-label="<?php echo esc_attr( $rsc_title ? $rsc_title : __( 'Cart', 'raw-addons' ) ); ?>"
	>
		<div class="rsc-header">
			<?php if ( $rsc_title ) : ?>
				<<?php echo esc_attr( $rsc_tag ); ?> class="rsc-title"><?php echo esc_html( $rsc_title ); ?></<?php echo esc_attr( $rsc_tag ); ?>>
			<?php endif; ?>

			<button type="button" class="rsc-close" aria-label="<?php esc_attr_e( 'Close cart', 'raw-addons' ); ?>">
				<?php
				if ( $rsc_close_icon ) {
					echo $rsc_close_icon; // phpcs:ignore WordPress.Security.EscapeOutput
				} else {
					echo '&times;';
				}
				?>
			</button>
		</div>

		<div class="rsc-body">
			<?php Fns::get_template( 'elementor/cart-parts/panel-body' ); ?>
		</div>
	</div>
</div>
