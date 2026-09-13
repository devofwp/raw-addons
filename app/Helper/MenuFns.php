<?php
/**
 * The bits every menu widget needs.
 *
 * Choosing a menu, rendering one, and saying so in the editor when there is
 * nothing to render. Shared ground for the Nav Menu widget and the Mobile Menu
 * that follows it — neither of which should be re-deriving a `wp_nav_menu()`
 * call.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Helper;

use RawAddons\Modules\NavMenuWalker;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MenuFns {

	/**
	 * Every menu the site has, for a SELECT control.
	 *
	 * Keyed by slug rather than by term id, because a slug survives an export
	 * and re-import of the site while an id does not — a layout moved from
	 * staging to live would otherwise come back pointing at nothing.
	 */
	public static function menu_options(): array {
		$menus   = wp_get_nav_menus();
		$options = [];

		if ( is_wp_error( $menus ) || ! $menus ) {
			return $options;
		}

		foreach ( $menus as $menu ) {
			$options[ $menu->slug ] = $menu->name;
		}

		return $options;
	}

	/**
	 * Whether the site has any menu at all.
	 *
	 * Worth asking separately: "you have not picked a menu" and "this site has
	 * no menus yet" want different advice, and the second is the one a person
	 * building their first header actually hits.
	 */
	public static function has_menus(): bool {
		return (bool) self::menu_options();
	}

	/**
	 * One menu, rendered.
	 *
	 * Returns an empty string when there is nothing to show — a menu that was
	 * deleted, or none chosen — rather than falling through to
	 * `wp_page_menu()`, which is `wp_nav_menu()`'s default and would quietly
	 * put a list of every page on the site into somebody's header.
	 *
	 * The submenu class is added through WordPress's own
	 * `nav_menu_submenu_css_class` filter and taken straight back out, rather
	 * than by overriding `start_lvl()` and re-implementing it: the filter
	 * cannot drift from core the way a copied method can.
	 *
	 * @param string $menu      Menu slug.
	 * @param string $list_id   DOM id for the `<ul>`.
	 * @param string $icon      Rendered icon markup for the disclosure button.
	 * @param bool   $arrows    Whether submenus get a disclosure button.
	 * @param int    $depth     0 for unlimited.
	 */
	public static function render_menu( string $menu, string $list_id, string $icon = '', bool $arrows = true, int $depth = 0 ): string {
		if ( '' === $menu ) {
			return '';
		}

		$scope = new HookScope();

		$scope->filter(
			'nav_menu_submenu_css_class',
			static function ( $classes ) {
				$classes[] = 'rnm-submenu';

				return $classes;
			}
		);

		try {
			$html = wp_nav_menu(
				[
					'menu'        => $menu,
					'container'   => false,
					'menu_class'  => 'rnm-list',
					'menu_id'     => $list_id,
					'depth'       => $depth,
					'echo'        => false,
					// Not wp_page_menu(): see the docblock.
					'fallback_cb' => '__return_empty_string',
					'walker'      => new NavMenuWalker( $icon, $arrows ),
					'items_wrap'  => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				]
			);
		} finally {
			// In a finally because a `nav_menu_css_class` callback is somebody
			// else's code and may throw; a filter left standing would put the
			// class on every other menu rendered later in the request.
			$scope->restore();
		}

		// wp_nav_menu() returns false when there is no menu and no usable
		// fallback.
		return is_string( $html ) ? $html : '';
	}

	/**
	 * Editor-only placeholder. The frontend stays silent so a misconfigured
	 * widget never puts an admin message on a live page.
	 *
	 * @param string $message Message to show while editing.
	 */
	public static function editor_notice( string $message ): void {
		if ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			return;
		}

		printf(
			'<div class="raw-addons-menu-notice">%s</div>',
			esc_html( $message )
		);
	}

	/**
	 * The right editor notice for why nothing rendered.
	 */
	public static function no_menu_notice(): void {
		self::editor_notice(
			self::has_menus()
				? __( 'Choose a menu to show. Menus are created in Appearance → Menus.', 'raw-addons' )
				: __( 'This site has no menus yet. Create one in Appearance → Menus, then choose it here.', 'raw-addons' )
		);
	}
}
