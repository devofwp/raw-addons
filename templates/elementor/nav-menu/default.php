<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Nav Menu.
 *
 * The `<ul>` is WordPress's — `wp_nav_menu()` builds it, classes and all. This
 * file owns the `<nav>` around it and the toggle beside it, and nothing else.
 *
 * @var string $_uid
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\MenuFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rnm_id      = ! empty( $_uid ) ? $_uid : 'rnm-menu';
$rnm_menu    = (string) ( $menu ?? '' );
$rnm_arrows  = 'yes' === ( $show_arrow ?? 'yes' );
$rnm_vert    = 'vertical' === ( $layout ?? 'horizontal' );
$rnm_hover   = 'click' !== ( $submenu_open ?? 'hover' );

/**
 * One icon, rendered the way every other widget in this plugin renders one.
 *
 * @param array $icon Elementor ICONS control value.
 */
$rnm_icon = static function ( $icon ) {
	if ( empty( $icon['value'] ) ) {
		return '';
	}

	ob_start();
	Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );

	return ob_get_clean();
};

$rnm_html = MenuFns::render_menu(
	$rnm_menu,
	$rnm_id . '-list',
	$rnm_arrows ? $rnm_icon( $arrow_icon ?? [] ) : '',
	$rnm_arrows,
	(int) ( $depth ?? 0 )
);

if ( '' === $rnm_html ) {
	// Nothing to show. The frontend stays silent; the editor gets told which of
	// the two reasons it is.
	MenuFns::no_menu_notice();

	return;
}

$wrapper_classes = [
	'raw-addons-nav-menu',
	// The menu family scope — MenuFieldsTrait keys every one of its selectors
	// on this and the shared component styles it, so it is load bearing rather
	// than decoration.
	'raw-addons-menu-scope',
	'layout-' . ( $rnm_vert ? 'vertical' : 'horizontal' ),
	$rnm_hover ? 'open-hover' : 'open-click',
];

// "Fit items on one line": the script moves what does not fit into a "More"
// item. Its markup is built here, where the translations and the arrow icon
// are, and handed to the script in a <template> it clones when needed.
$rnm_more = ! $rnm_vert && 'yes' === ( $overflow_more ?? '' );
if ( $rnm_more ) {
	$wrapper_classes[] = 'rnm-fit';

	$rnm_more_label = trim( (string) ( $overflow_label ?? '' ) );
	$rnm_more_label = '' !== $rnm_more_label ? $rnm_more_label : __( 'More', 'raw-addons' );
	$rnm_more_open  = esc_attr( sprintf( /* translators: %s: menu item title. */ __( 'Open submenu of %s', 'raw-addons' ), $rnm_more_label ) );
	$rnm_more_close = esc_attr( sprintf( /* translators: %s: menu item title. */ __( 'Close submenu of %s', 'raw-addons' ), $rnm_more_label ) );
	$rnm_more_icon  = $rnm_icon( $arrow_icon ?? [] );
}

$rnm_toggle_open  = $rnm_icon( $toggle_icon ?? [] );
$rnm_toggle_close = $rnm_icon( $toggle_icon_active ?? [] );
$rnm_toggle_text  = trim( (string) ( $toggle_text ?? '' ) );
?>
<nav
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	<?php
	// Names this navigation landmark. Two menus on one page with the same name
	// are two landmarks a screen-reader user cannot tell apart, which is why
	// this is a control rather than a constant.
	?>
	aria-label="<?php echo esc_attr( $aria_label ?? __( 'Main', 'raw-addons' ) ); ?>"
>
	<?php
	// A real <button type="button">: it goes nowhere, and a link that goes
	// nowhere is a link a keyboard user cannot make sense of. (The cart toggles
	// are anchors for the opposite reason — they stand for a page.)
	//
	// Always rendered, never conditional on a breakpoint: which devices show it
	// is a CSS question answered by the responsive `collapse` control, and PHP
	// has no idea how wide the screen is.
	?>
	<button
		type="button"
		class="rnm-toggle"
		aria-expanded="false"
		aria-controls="<?php echo esc_attr( $rnm_id . '-list' ); ?>"
		aria-label="<?php esc_attr_e( 'Open menu', 'raw-addons' ); ?>"
		data-rnm-label-open="<?php esc_attr_e( 'Open menu', 'raw-addons' ); ?>"
		data-rnm-label-close="<?php esc_attr_e( 'Close menu', 'raw-addons' ); ?>"
	>
		<?php if ( $rnm_toggle_open || $rnm_toggle_close ) : ?>
			<?php
			// Both icons ship and are swapped in CSS on `.is-open`, so opening
			// and closing needs nothing from the server.
			?>
			<span class="rnm-toggle-icon rnm-icon-open"><?php echo $rnm_toggle_open; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?></span>
			<span class="rnm-toggle-icon rnm-icon-close"><?php echo $rnm_toggle_close; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?></span>
		<?php endif; ?>

		<?php if ( '' !== $rnm_toggle_text ) : ?>
			<span class="rnm-toggle-text"><?php echo esc_html( $rnm_toggle_text ); ?></span>
		<?php endif; ?>
	</button>

	<?php
	// WordPress's markup, straight through. wp_nav_menu() escapes every part of
	// it — titles through `the_title`, attributes through esc_attr — and the
	// walker's own additions are built with esc_attr__() and sprintf().
	echo $rnm_html; // phpcs:ignore WordPress.Security.EscapeOutput
	?>

	<?php if ( $rnm_more ) : ?>
		<?php
		// Same shape as a parent item from the walker: a link, the disclosure
		// button, the submenu. The link goes nowhere, so when there is a button
		// it is taken out of the tab order and hidden from screen readers — the
		// button is the control. Without arrows the link is the only way in, and
		// `:focus-within` opens the submenu.
		?>
		<template class="rnm-more-tpl">
			<li class="menu-item menu-item-has-children rnm-more rnm-more-host" hidden>
				<?php if ( $rnm_arrows ) : ?>
					<a href="#" class="rnm-more-link" tabindex="-1" aria-hidden="true"><?php echo esc_html( $rnm_more_label ); ?></a><button type="button" class="rnm-arrow" aria-expanded="false" aria-label="<?php echo $rnm_more_open; // phpcs:ignore WordPress.Security.EscapeOutput -- esc_attr() above. ?>" data-rnm-label-open="<?php echo $rnm_more_open; // phpcs:ignore WordPress.Security.EscapeOutput -- esc_attr() above. ?>" data-rnm-label-close="<?php echo $rnm_more_close; // phpcs:ignore WordPress.Security.EscapeOutput -- esc_attr() above. ?>"><?php echo $rnm_more_icon ? $rnm_more_icon : '<span class="rnm-caret" aria-hidden="true"></span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?></button>
				<?php else : ?>
					<a href="#" class="rnm-more-link" role="button" aria-haspopup="true"><?php echo esc_html( $rnm_more_label ); ?></a>
				<?php endif; ?>
				<ul class="sub-menu rnm-submenu"></ul>
			</li>
		</template>
	<?php endif; ?>
</nav>
