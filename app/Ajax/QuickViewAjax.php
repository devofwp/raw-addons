<?php
/**
 * Ajax endpoint behind the Product Quick View modal.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Ajax;

use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;
use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class QuickViewAjax
 *
 * Answers a quick-view click with one product's preview markup.
 *
 * The request carries a product id and nothing else — deliberately. The modal's
 * contents are a fixed layout rather than a per-widget one, so there are no
 * display settings to send, and therefore no settings for a tampered payload to
 * play with. @see ProductFilterAjax for the case where settings *do* have to
 * travel, and what has to be done to them when they do.
 *
 * The id itself is still untrusted: it names a post that must turn out to be a
 * published, catalog-visible product before anything is rendered, or the
 * endpoint becomes a way to read drafts and private products.
 */
class QuickViewAjax {

	use SingletonTraits;

	const ACTION = 'raw_addons_quick_view';

	public function __construct() {
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, [ $this, 'handle' ] );
	}

	/**
	 * Renders one product's quick view.
	 */
	public function handle() {
		check_ajax_referer( RawAddons()->nonceText, 'nonce' );

		if ( ! WooFns::is_active() ) {
			wp_send_json_error( [ 'message' => __( 'WooCommerce is not active.', 'raw-addons' ) ], 400 );
		}

		$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
		$product    = $product_id ? wc_get_product( $product_id ) : null;

		if ( ! $product instanceof \WC_Product || ! $this->is_previewable( $product ) ) {
			wp_send_json_error( [ 'message' => __( 'Product not found.', 'raw-addons' ) ], 404 );
		}

		// WooCommerce's single-product templates read the globals rather than
		// taking arguments — the add-to-cart form above all, which is what
		// makes variations work inside the modal.
		ob_start();
		WooFns::with_product(
			$product,
			static function ( $current ) {
				Fns::get_template(
					'elementor/product-parts/quick-view',
					[ '_product' => $current ]
				);
			}
		);
		$html = ob_get_clean();

		wp_send_json_success(
			[
				'html'      => $html,
				'title'     => $product->get_name(),
				'permalink' => get_permalink( $product->get_id() ),
			]
		);
	}

	/**
	 * Whether this product may be shown to whoever is asking.
	 *
	 * A bare `wc_get_product()` happily returns drafts, pending products and
	 * ones hidden from the catalog, so without this the endpoint would preview
	 * anything an id was guessed for. Private products stay available to users
	 * who could read them anyway.
	 *
	 * @param \WC_Product $product Product to check.
	 */
	private function is_previewable( $product ): bool {
		$status = get_post_status( $product->get_id() );

		if ( 'publish' === $status ) {
			return true;
		}

		return 'private' === $status && current_user_can( 'read_post', $product->get_id() );
	}
}
