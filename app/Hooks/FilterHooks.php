<?php
/**
 * @author  DevofWP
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
		add_filter( 'user_contactmethods', [ __CLASS__, 'rawadd_user_extra_contact_info' ] );
	}

	/* User Contact Info */
	public static function rawadd_user_extra_contact_info( $contactmethods ) {
		$contactmethods['rawadd_designation'] = __( 'Designation', 'raw-addons' );
		$contactmethods['rawadd_phone']     = __( 'Phone Number', 'raw-addons' );
		$contactmethods['rawadd_facebook']  = __( 'Facebook', 'raw-addons' );
		$contactmethods['rawadd_twitter']   = __( 'Twitter', 'raw-addons' );
		$contactmethods['rawadd_linkedin']  = __( 'LinkedIn', 'raw-addons' );
		$contactmethods['rawadd_vimeo']     = __( 'Vimeo', 'raw-addons' );
		$contactmethods['rawadd_youtube']   = __( 'Youtube', 'raw-addons' );
		$contactmethods['rawadd_instagram'] = __( 'Instagram', 'raw-addons' );
		$contactmethods['rawadd_pinterest'] = __( 'Pinterest', 'raw-addons' );
		$contactmethods['rawadd_whatsapp']  = __( 'Whatsapp', 'raw-addons' );

		return $contactmethods;
	}

}