<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Hooks;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\WooFns;
use RawAddons\Modules\Svg;
use RawAddons\Traits\SingletonTraits;

class FilterHooks {
	use SingletonTraits;


	public function __construct() {
		//Add user contact info
		add_filter( 'user_contactmethods', [ __CLASS__, 'raw_addons_user_extra_contact_info' ] );

		// Mini cart count / subtotal, refreshed by WooCommerce's cart ajax.
		//
		// Registered on every request rather than by the widget, because the
		// request that rebuilds fragments renders no page and so cannot know
		// which widgets were on it. WooFns::cart_fragments() no-ops when there
		// is no cart.
		//
		// Deliberately *not* gated on the widget's enable toggle: the cost of
		// leaving it on is two small spans in a cart-ajax response, while the
		// cost of getting the gate wrong — forgetting to add the next cart
		// widget to it — is a count that silently stops updating. Don't
		// "optimise" this into a condition. @see WooFns::cart_fragments()
		add_filter( 'woocommerce_add_to_cart_fragments', [ WooFns::class, 'cart_fragments' ] );
	}

	/* User Contact Info */
	public static function raw_addons_user_extra_contact_info( $contactmethods ) {
		$contactmethods['raw_addons_designation'] = __( 'Designation', 'raw-addons' );
		$contactmethods['raw_addons_phone']     = __( 'Phone Number', 'raw-addons' );
		$contactmethods['raw_addons_facebook']  = __( 'Facebook', 'raw-addons' );
		$contactmethods['raw_addons_twitter']   = __( 'Twitter', 'raw-addons' );
		$contactmethods['raw_addons_linkedin']  = __( 'LinkedIn', 'raw-addons' );
		$contactmethods['raw_addons_vimeo']     = __( 'Vimeo', 'raw-addons' );
		$contactmethods['raw_addons_youtube']   = __( 'Youtube', 'raw-addons' );
		$contactmethods['raw_addons_instagram'] = __( 'Instagram', 'raw-addons' );
		$contactmethods['raw_addons_pinterest'] = __( 'Pinterest', 'raw-addons' );
		$contactmethods['raw_addons_whatsapp']  = __( 'Whatsapp', 'raw-addons' );

		return $contactmethods;
	}

}