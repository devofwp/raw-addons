<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Hooks;

use RawAddons\Modules\Svg;
use RawAddons\Traits\SingletonTraits;

class FilterHooks {
	use SingletonTraits;


	public function __construct() {
		//Add user contact info
		add_filter( 'user_contactmethods', [ __CLASS__, 'raw_addons_user_extra_contact_info' ] );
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