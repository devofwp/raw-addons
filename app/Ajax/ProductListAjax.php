<?php
/**
 * Ajax endpoint behind the saved product lists — wishlist and compare.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Ajax;

use RawAddons\Helper\ProductListFns;
use RawAddons\Helper\WooFns;
use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductListAjax
 *
 * One endpoint for every saved list, because the operations are identical and
 * only the storage key differs. The list name comes from the request, so it is
 * checked against the known lists before anything acts on it — otherwise the
 * endpoint would happily create arbitrary cookies and user meta keys.
 *
 * The request carries a list, an operation and a product id — no widget
 * settings — so, as with the quick view, there is nothing here for a tampered
 * payload to widen. The id still has to name a product the visitor could
 * legitimately see, or the endpoint becomes a way to confirm that unpublished
 * posts exist.
 */
class ProductListAjax {

	use SingletonTraits;

	const ACTION = 'raw_addons_product_list';

	public function __construct() {
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, [ $this, 'handle' ] );
	}

	/**
	 * Applies one list operation and reports the new state.
	 */
	public function handle() {
		check_ajax_referer( RawAddons()->nonceText, 'nonce' );

		if ( ! WooFns::is_active() ) {
			wp_send_json_error( [ 'message' => __( 'WooCommerce is not active.', 'raw-addons' ) ], 400 );
		}

		// phpcs:ignore WordPress.Security.NonceVerification
		$list = isset( $_POST['list'] ) ? sanitize_key( wp_unslash( $_POST['list'] ) ) : '';

		if ( ! ProductListFns::is_list( $list ) ) {
			wp_send_json_error( [ 'message' => __( 'Unknown list.', 'raw-addons' ) ], 400 );
		}

		// phpcs:ignore WordPress.Security.NonceVerification
		$op = isset( $_POST['op'] ) ? sanitize_key( wp_unslash( $_POST['op'] ) ) : 'toggle';

		if ( 'clear' === $op ) {
			ProductListFns::clear( $list );
			$this->respond( $list, 0, false );
		}

		// phpcs:ignore WordPress.Security.NonceVerification
		$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;

		if ( ! $product_id || ! $this->is_listable( $product_id ) ) {
			wp_send_json_error( [ 'message' => __( 'Product not found.', 'raw-addons' ) ], 404 );
		}

		$adding = 'add' === $op || ( 'toggle' === $op && ! ProductListFns::has( $list, $product_id ) );

		// A full compare list has to say so rather than silently dropping its
		// oldest entry — the visitor picked those columns deliberately.
		if ( $adding && ! ProductListFns::has( $list, $product_id ) && ProductListFns::is_full( $list ) ) {
			wp_send_json_error(
				[
					'message' => sprintf(
						/* translators: %s: maximum number of products. */
						esc_html__( 'You can compare up to %s products at a time.', 'raw-addons' ),
						esc_html( number_format_i18n( ProductListFns::max( $list ) ) )
					),
					'full'    => true,
					'count'   => ProductListFns::count( $list ),
				],
				409
			);
		}

		switch ( $op ) {
			case 'add':
				ProductListFns::add( $list, $product_id );
				break;

			case 'remove':
				ProductListFns::remove( $list, $product_id );
				break;

			default:
				// `toggle` is what the buttons send: the browser does not have
				// to know the current state, which means two buttons for the
				// same product cannot disagree about it.
				if ( ProductListFns::has( $list, $product_id ) ) {
					ProductListFns::remove( $list, $product_id );
				} else {
					ProductListFns::add( $list, $product_id );
				}
		}

		$this->respond( $list, $product_id, ProductListFns::has( $list, $product_id ) );
	}

	/**
	 * Sends the new state.
	 *
	 * @param string $list       List key.
	 * @param int    $product_id Product the operation acted on, 0 for a clear.
	 * @param bool   $in_list    Whether it is now on the list.
	 */
	private function respond( string $list, int $product_id, bool $in_list ): void {
		wp_send_json_success(
			[
				'list'       => $list,
				'product_id' => $product_id,
				'in_list'    => $in_list,
				'count'      => ProductListFns::count( $list ),
				'count_text' => ProductListFns::count_text( $list ),
				'full'       => ProductListFns::is_full( $list ),
			]
		);
	}

	/**
	 * Whether this id names a product the visitor may save.
	 *
	 * `wc_get_product()` returns drafts and hidden products quite happily, so
	 * without this the endpoint would both accept junk into the list and
	 * confirm which unpublished ids exist.
	 *
	 * @param int $product_id Product id.
	 */
	private function is_listable( int $product_id ): bool {
		return wc_get_product( $product_id ) instanceof \WC_Product
			&& 'publish' === get_post_status( $product_id );
	}
}
