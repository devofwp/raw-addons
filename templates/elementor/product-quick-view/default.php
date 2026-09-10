<?php
/**
 * Template: WooCommerce Product Quick View trigger.
 *
 * Only the trigger — the modal it opens is created once per page by the shared
 * quick-view JS module and filled by QuickViewAjax.
 *
 * @var \WC_Product $_product
 * @var array       $_settings
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $_product ) ) {
	return;
}

$rqv_type = $trigger_type ?? 'button';
$rqv_text = 'icon' === $rqv_type ? '' : trim( (string) ( $trigger_text ?? '' ) );

$rqv_icon = '';
if ( ! empty( $trigger_icon['value'] ) ) {
	ob_start();
	Icons_Manager::render_icon( $trigger_icon, [ 'aria-hidden' => 'true' ] );
	$rqv_icon = ob_get_clean();
}

// An icon-only trigger has no text to name it, so it needs an accessible label.
$rqv_label = $rqv_text
	? $rqv_text
	: sprintf(
		/* translators: %s: product name. */
		__( 'Quick view: %s', 'raw-addons' ),
		$_product->get_name()
	);
?>
<div class="raw-addons-product-quick-view raw-addons-product-scope type-<?php echo esc_attr( $rqv_type ); ?>">
	<button
		type="button"
		class="rqv-trigger"
		aria-label="<?php echo esc_attr( $rqv_label ); ?>"
		<?php echo WooFns::quick_view_attrs( (int) $_product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	>
		<?php
		if ( $rqv_icon && 'after' !== ( $icon_position ?? 'before' ) ) {
			printf( '<span class="rqv-trigger-icon">%s</span>', $rqv_icon ); // phpcs:ignore WordPress.Security.EscapeOutput
		}

		if ( $rqv_text ) {
			printf( '<span class="rqv-trigger-text">%s</span>', esc_html( $rqv_text ) );
		}

		if ( $rqv_icon && 'after' === ( $icon_position ?? 'before' ) && $rqv_text ) {
			printf( '<span class="rqv-trigger-icon">%s</span>', $rqv_icon ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
	</button>
</div>
