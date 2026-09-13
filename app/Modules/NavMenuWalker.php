<?php
/**
 * Nav menu walker: WordPress's own, plus a disclosure button.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Modules;

use Walker_Nav_Menu;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class NavMenuWalker
 *
 * **It adds one thing and changes nothing.** `start_el()` calls the parent and
 * appends a `<button>` after the link when the item has children; everything
 * else — the `<li>` classes, the link attributes, every one of the nine filters
 * `Walker_Nav_Menu` applies (`nav_menu_css_class`, `nav_menu_item_args`,
 * `nav_menu_link_attributes`, `walker_nav_menu_start_el`, …) — is WordPress's,
 * untouched. That is what keeps `current-menu-item` styling, multilingual
 * plugins and menu-item add-ons working inside this widget.
 *
 * **Why a separate button rather than making the link open the submenu.** A
 * parent item is usually a real page, and hijacking its link to open a dropdown
 * takes that page away from everyone who is not using a mouse. A hover-only
 * dropdown is worse: unreachable by keyboard and unusable on touch. The
 * disclosure pattern keeps both — the link navigates, the button next to it
 * opens the submenu, and CSS `:hover` / `:focus-within` still opens it on a
 * pointer device with no script running at all.
 */
class NavMenuWalker extends Walker_Nav_Menu {

	/**
	 * Rendered icon markup for the button, or an empty string for a CSS caret.
	 *
	 * @var string
	 */
	private $icon;

	/**
	 * Whether to emit the button at all.
	 *
	 * @var bool
	 */
	private $enabled;

	/**
	 * @param string $icon    Rendered icon markup.
	 * @param bool   $enabled Whether submenus get a disclosure button.
	 */
	public function __construct( string $icon = '', bool $enabled = true ) {
		$this->icon    = $icon;
		$this->enabled = $enabled;
	}

	/**
	 * The parent's item, with a disclosure button appended when it has children.
	 *
	 * The button lands directly after the `<a>` and inside the `<li>`, because
	 * `start_el()` does not close the `<li>` — `end_el()` does.
	 *
	 * `$this->has_children` is set by `Walker::display_element()` immediately
	 * before this runs, which is why it is read rather than the
	 * `menu-item-has-children` class: the class is added by `wp_nav_menu()` and
	 * a `nav_menu_css_class` filter could legitimately take it away, while the
	 * structural fact cannot change.
	 *
	 * @param string   $output            Passed by reference, appended to.
	 * @param \WP_Post $data_object       The menu item.
	 * @param int      $depth             Depth of the item.
	 * @param \stdClass $args             wp_nav_menu() arguments.
	 * @param int      $current_object_id ID of the current item.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		parent::start_el( $output, $data_object, $depth, $args, $current_object_id );

		if ( ! $this->enabled || ! $this->has_children ) {
			return;
		}

		$output .= $this->arrow( $data_object );
	}

	/**
	 * The disclosure button.
	 *
	 * The accessible name names the item it belongs to — a page full of
	 * buttons all called "Open submenu" is a page a screen-reader user cannot
	 * navigate. Both wordings ship on the element because the script cannot
	 * reach the translations, the same arrangement the saved-list toggles use.
	 *
	 * @param \WP_Post $item The menu item.
	 */
	private function arrow( $item ): string {
		$title = wp_strip_all_tags( (string) ( $item->title ?? '' ) );

		// esc_attr() goes around the *finished sentence*, not around the format
		// string. `esc_attr__( 'Open submenu of %s' )` escapes a string with
		// nothing in it to escape and then sprintf() drops the raw title into
		// it — so a menu item called `Tom's "Big" Shop` closes the aria-label
		// attribute and everything after it becomes markup. Found by
		// features/new-widgets/test-nav-menu.php, which is why that test exists.
		$open = esc_attr(
			sprintf(
				/* translators: %s: menu item title. */
				__( 'Open submenu of %s', 'raw-addons' ),
				$title
			)
		);

		$close = esc_attr(
			sprintf(
				/* translators: %s: menu item title. */
				__( 'Close submenu of %s', 'raw-addons' ),
				$title
			)
		);

		return sprintf(
			'<button type="button" class="rnm-arrow" aria-expanded="false" aria-label="%1$s" data-rnm-label-open="%1$s" data-rnm-label-close="%2$s">%3$s</button>',
			$open,
			$close,
			// Either an Elementor icon or nothing — the stylesheet draws a
			// caret with a border when there is no icon, so the button is
			// never empty on screen.
			$this->icon ? $this->icon : '<span class="rnm-caret" aria-hidden="true"></span>'
		);
	}
}
