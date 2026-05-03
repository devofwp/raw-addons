<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Hooks;

use TLPFoodMenu\Modules\Svg;
use TLPFoodMenu\Traits\SingletonTraits;

class FilterHooks {
	use SingletonTraits;


	public function __construct() {
		//Add user contact info
		add_filter( 'user_contactmethods', [ __CLASS__, 'foodmenu_user_extra_contact_info' ] );
	}

	/* User Contact Info */
	public static function foodmenu_user_extra_contact_info( $contactmethods ) {
		$contactmethods['foodmenu_designation'] = __( 'Designation', 'tlp-food-menu' );
		$contactmethods['foodmenu_phone']     = __( 'Phone Number', 'tlp-food-menu' );
		$contactmethods['foodmenu_facebook']  = __( 'Facebook', 'tlp-food-menu' );
		$contactmethods['foodmenu_twitter']   = __( 'Twitter', 'tlp-food-menu' );
		$contactmethods['foodmenu_linkedin']  = __( 'LinkedIn', 'tlp-food-menu' );
		$contactmethods['foodmenu_vimeo']     = __( 'Vimeo', 'tlp-food-menu' );
		$contactmethods['foodmenu_youtube']   = __( 'Youtube', 'tlp-food-menu' );
		$contactmethods['foodmenu_instagram'] = __( 'Instagram', 'tlp-food-menu' );
		$contactmethods['foodmenu_pinterest'] = __( 'Pinterest', 'tlp-food-menu' );
		$contactmethods['foodmenu_whatsapp']  = __( 'Whatsapp', 'tlp-food-menu' );

		return $contactmethods;
	}

}