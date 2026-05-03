<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Controllers\Admin;

use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * AdminController Class
 */
class AdminController {
	use SingletonTraits;

	public function __construct() {
		add_action( 'admin_menu', [ __CLASS__, 'settings_menu' ] );
		add_action( 'in_admin_header',
			function () {
				$screen = get_current_screen();
				if ( isset( $screen->base ) && 'toplevel_page_tlp-food-menu' == $screen->base ) {
					remove_all_actions( 'admin_notices' );
					remove_all_actions( 'all_admin_notices' );
				}
			}, 1000 );
	}

	public static function settings_menu() {
		add_menu_page(
			'Food Menu',
			'Food Menu',
			'manage_options',
			'tlp-food-menu',
			[ __CLASS__, 'food_menu_settings' ],
			'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTQiIGhlaWdodD0iMTUiIHZpZXdCb3g9IjAgMCAxNCAxNSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJNOS4xNDU0OSAxLjYzNTIyTDkuMDc5NyAwLjY5OTcwN0wwLjI5NTQxIDEuMzE3NDNMMS4xMjQ0MiAxMy4xMDU4TDEuOTE3MzkgMTMuMDVWMi44ODIySDExLjU0NDJWMTMuNzc5M0wxMi41MDgyIDEzLjg4MzFMMTMuNzczNCAyLjEzMzU2TDkuMTQ1NDkgMS42MzUyMloiIGZpbGw9ImJsYWNrIi8+PHBhdGggZD0iTTIuNzM4MjggMy43MDMxMlYxNC42OTk3SDEwLjcyMzRWMy43MDMxMkgyLjczODI4Wk01LjM2ODkxIDUuNTc0NzVDNS44NzQ5OSA1LjU3NDc1IDYuMjczOTEgNS43NTk0NiA2LjUyODc4IDYuMDkxODdMNS45Nzg0MSA2LjU4MzEzQzUuODI2OTUgNi4zOTEwNCA1LjY0NTk5IDYuMjgwMjIgNS40MTMyNyA2LjI4MDIyQzUuMDUxMjYgNi4yODAyMiA0LjgwNzQ5IDYuNTMxNCA0LjgwNzQ5IDYuOTI2NjJDNC44MDc0OSA3LjMyMTg1IDUuMDUxMjkgNy41NzMwMyA1LjQxMzI3IDcuNTczMDNDNS42NDU5OSA3LjU3MzAzIDUuODI2OTggNy40NjIyMSA1Ljk3ODQxIDcuMjcwMTJMNi41Mjg3OCA3Ljc2MTM3QzYuMjczOTEgOC4wOTM3OSA1Ljg3NDk2IDguMjc4NSA1LjM2ODkxIDguMjc4NUM0LjUzNzggOC4yNzg1IDMuOTI4MzQgNy43MjA3NCAzLjkyODM0IDYuOTI2NTdDMy45MjgzNCA2LjEzMjUxIDQuNTM3ODMgNS41NzQ3NSA1LjM2ODkxIDUuNTc0NzVaTTkuNDA3NzIgMTIuOTY1NEg0LjA1MzlWMTIuMTQ0NUg5LjQwNzcyVjEyLjk2NTRaTTkuNDA3NzIgMTEuNTA1Mkg0LjA1MzlWMTAuNjg0M0g5LjQwNzcyVjExLjUwNTJaTTkuNDA3NzIgMTAuMDQ1MUg0LjA1MzlWOS4yMjQyMUg5LjQwNzcyVjEwLjA0NTFaTTguNDQ5NjMgOC4yMTk1Mkg3LjU5MjY0TDYuNDk5MjggNS42MzM4NEg3LjQzNzUyTDguMDU0NCA3LjE0NDYxTDguNjg2MDcgNS42MzM4NEg5LjU0Mjk5TDguNDQ5NjMgOC4yMTk1MloiIGZpbGw9ImJsYWNrIi8+PC9zdmc+',
			30
		);
	}

	public static function food_menu_settings() {
//		echo "<div id='raw-settings'></div>";
		include_once TLP_FOOD_MENU_BASE_DIR . '/views/settings.php';
	}

}