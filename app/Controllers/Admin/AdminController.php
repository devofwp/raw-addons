<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Controllers\Admin;

use RawAddons\Helper\Fns;
use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * AdminController Class
 */
class AdminController {
	use SingletonTraits;

	/** Slug of the hidden full-screen first-run wizard page. */
	const SETUP_SLUG = 'raw-addons-setup';

	/**
	 * Hook suffix of the setup page, as add_submenu_page() returned it.
	 *
	 * @var string
	 */
	public static $setup_hook = '';

	public function __construct() {
		// Priority 9: before core's _add_post_type_submenus() (10) adds the Header & Footer
		// list, so the settings page stays the first submenu and the top-level link.
		add_action( 'admin_menu', [ __CLASS__, 'settings_menu' ], 9 );
		add_action( 'admin_init', [ __CLASS__, 'activation_redirect' ] );
		// The setup page is reachable by URL only: dropped from the menu just before it is drawn.
		add_action( 'admin_head', [ __CLASS__, 'hide_setup_menu_item' ] );
		add_filter( 'admin_body_class', [ __CLASS__, 'setup_body_class' ] );
		add_filter( 'admin_title', [ __CLASS__, 'setup_admin_title' ] );
		add_action( 'in_admin_header',
			function () {
				$screen = get_current_screen();
				if ( isset( $screen->base ) && in_array( $screen->base, [ 'toplevel_page_raw-addons', self::$setup_hook ], true ) ) {
					remove_all_actions( 'admin_notices' );
					remove_all_actions( 'all_admin_notices' );
				}
			}, 1000 );
	}

	public static function settings_menu() {
		add_menu_page(
			'Raw Addons',
			'Raw Addons',
			'manage_options',
			'raw-addons',
			[ __CLASS__, 'raw_addons_settings' ],
			'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTQiIGhlaWdodD0iMTUiIHZpZXdCb3g9IjAgMCAxNCAxNSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJNOS4xNDU0OSAxLjYzNTIyTDkuMDc5NyAwLjY5OTcwN0wwLjI5NTQxIDEuMzE3NDNMMS4xMjQ0MiAxMy4xMDU4TDEuOTE3MzkgMTMuMDVWMi44ODIySDExLjU0NDJWMTMuNzc5M0wxMi41MDgyIDEzLjg4MzFMMTMuNzczNCAyLjEzMzU2TDkuMTQ1NDkgMS42MzUyMloiIGZpbGw9ImJsYWNrIi8+PHBhdGggZD0iTTIuNzM4MjggMy43MDMxMlYxNC42OTk3SDEwLjcyMzRWMy43MDMxMkgyLjczODI4Wk01LjM2ODkxIDUuNTc0NzVDNS44NzQ5OSA1LjU3NDc1IDYuMjczOTEgNS43NTk0NiA2LjUyODc4IDYuMDkxODdMNS45Nzg0MSA2LjU4MzEzQzUuODI2OTUgNi4zOTEwNCA1LjY0NTk5IDYuMjgwMjIgNS40MTMyNyA2LjI4MDIyQzUuMDUxMjYgNi4yODAyMiA0LjgwNzQ5IDYuNTMxNCA0LjgwNzQ5IDYuOTI2NjJDNC44MDc0OSA3LjMyMTg1IDUuMDUxMjkgNy41NzMwMyA1LjQxMzI3IDcuNTczMDNDNS42NDU5OSA3LjU3MzAzIDUuODI2OTggNy40NjIyMSA1Ljk3ODQxIDcuMjcwMTJMNi41Mjg3OCA3Ljc2MTM3QzYuMjczOTEgOC4wOTM3OSA1Ljg3NDk2IDguMjc4NSA1LjM2ODkxIDguMjc4NUM0LjUzNzggOC4yNzg1IDMuOTI4MzQgNy43MjA3NCAzLjkyODM0IDYuOTI2NTdDMy45MjgzNCA2LjEzMjUxIDQuNTM3ODMgNS41NzQ3NSA1LjM2ODkxIDUuNTc0NzVaTTkuNDA3NzIgMTIuOTY1NEg0LjA1MzlWMTIuMTQ0NUg5LjQwNzcyVjEyLjk2NTRaTTkuNDA3NzIgMTEuNTA1Mkg0LjA1MzlWMTAuNjg0M0g5LjQwNzcyVjExLjUwNTJaTTkuNDA3NzIgMTAuMDQ1MUg0LjA1MzlWOS4yMjQyMUg5LjQwNzcyVjEwLjA0NTFaTTguNDQ5NjMgOC4yMTk1Mkg3LjU5MjY0TDYuNDk5MjggNS42MzM4NEg3LjQzNzUyTDguMDU0NCA3LjE0NDYxTDguNjg2MDcgNS42MzM4NEg5LjU0Mjk5TDguNDQ5NjMgOC4yMTk1MloiIGZpbGw9ImJsYWNrIi8+PC9zdmc+',
			30
		);

		// Without its own submenu entry WordPress points the top-level link at the first
		// post type listed under it, which left the settings page unreachable.
		add_submenu_page(
			'raw-addons',
			esc_html__( 'Raw Addons Settings', 'raw-addons' ),
			esc_html__( 'Settings', 'raw-addons' ),
			'manage_options',
			'raw-addons',
			[ __CLASS__, 'raw_addons_settings' ]
		);

		// First-run Setup Wizard, full screen. Registered under the plugin menu for its
		// capability check, then hidden from the menu by hide_setup_menu_item().
		self::$setup_hook = (string) add_submenu_page(
			'raw-addons',
			esc_html__( 'Raw Addons Setup', 'raw-addons' ),
			esc_html__( 'Setup', 'raw-addons' ),
			'manage_options',
			self::SETUP_SLUG,
			[ __CLASS__, 'setup_page' ]
		);
	}

	public static function hide_setup_menu_item() {
		remove_submenu_page( 'raw-addons', self::SETUP_SLUG );
	}

	/**
	 * Whether the current admin screen is the setup page.
	 */
	public static function is_setup_screen(): bool {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		return $screen && self::$setup_hook && self::$setup_hook === $screen->id;
	}

	/**
	 * @param string $classes Space-separated body classes.
	 */
	public static function setup_body_class( $classes ) {
		return self::is_setup_screen() ? $classes . ' rawadd-setup-page' : $classes;
	}

	/**
	 * The menu item is removed, so WordPress has no title to show in the tab.
	 *
	 * @param string $title Admin page title.
	 */
	public static function setup_admin_title( $title ) {
		return self::is_setup_screen() ? esc_html__( 'Raw Addons Setup', 'raw-addons' ) . ' &lsaquo; ' . get_bloginfo( 'name' ) : $title;
	}

	public static function setup_page() {
		echo '<div id="rawadd-settings-root" data-mode="setup"></div>';
	}

	/**
	 * Opens the Setup Wizard once, after the plugin's first activation.
	 *
	 * Install::activate() leaves a flag; it is cleared here before anything else so
	 * the redirect can never repeat. Skipped for bulk or network activation, AJAX,
	 * cron, WP-CLI and users who cannot manage options, and never again once the
	 * wizard has been offered (reactivating the plugin does not redirect).
	 */
	public static function activation_redirect() {
		if ( ! get_option( 'raw_addons_activation_redirect' ) ) {
			return;
		}

		delete_option( 'raw_addons_activation_redirect' );

		if (
			wp_doing_ajax()
			|| wp_doing_cron()
			|| ( defined( 'WP_CLI' ) && WP_CLI )
			|| is_network_admin()
			|| isset( $_GET['activate-multi'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check of core's bulk-activation flag.
			|| ! current_user_can( 'manage_options' )
			|| get_option( 'raw_addons_wizard_offered' )
		) {
			return;
		}

		update_option( 'raw_addons_wizard_offered', 1, false );

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::SETUP_SLUG ) );
		exit;
	}

	public static function raw_addons_settings() {
//		echo "<div id='raw-settings'></div>";
		include_once RAW_ADDONS_BASE_DIR . '/views/settings.php';
	}

}