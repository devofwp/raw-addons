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
		add_filter( 'user_contactmethods', [ __CLASS__, 'dowp_user_extra_contact_info' ] );
		add_filter( 'the_password_form', [ __CLASS__, 'dowp_post_password_form' ] );
	}

	/* User Contact Info */
	public static function dowp_user_extra_contact_info( $contactmethods ) {
		$contactmethods['dowp_designation'] = __( 'Designation', 'raw-addons' );
		$contactmethods['dowp_phone']     = __( 'Phone Number', 'raw-addons' );
		$contactmethods['dowp_facebook']  = __( 'Facebook', 'raw-addons' );
		$contactmethods['dowp_twitter']   = __( 'Twitter', 'raw-addons' );
		$contactmethods['dowp_linkedin']  = __( 'LinkedIn', 'raw-addons' );
		$contactmethods['dowp_vimeo']     = __( 'Vimeo', 'raw-addons' );
		$contactmethods['dowp_youtube']   = __( 'Youtube', 'raw-addons' );
		$contactmethods['dowp_instagram'] = __( 'Instagram', 'raw-addons' );
		$contactmethods['dowp_pinterest'] = __( 'Pinterest', 'raw-addons' );
		$contactmethods['dowp_whatsapp']  = __( 'Whatsapp', 'raw-addons' );

		return $contactmethods;
	}

	/*
	 * change post password from
	 */
	public static function dowp_post_password_form() {
		global $post;
		$label  = 'pwbox-' . ( empty( $post->ID ) ? rand() : $post->ID );
		$output = '<form action="' . esc_url( home_url( 'wp-login.php?action=postpass', 'login_post' ) ) . '" class="post-password-form" method="post">
		<p>' . __( 'This content is password protected. To view it please enter your password below:' ) . '</p>
		<p><label for="' . $label . '"><span class="pass-label">' . __( 'Password:' ) . ' </span><input name="post_password" id="' . $label
		          . '" type="password" size="20" /> <input type="submit" name="Submit" value="' . esc_attr_x( 'Enter', 'post password form' ) . '" /></label></p></form>
		';

		return $output;
	}

}