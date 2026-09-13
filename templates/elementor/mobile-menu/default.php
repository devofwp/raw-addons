<?php
/**
 * Template: Mobile Menu.
 *
 * The `<ul>` is WordPress's — `wp_nav_menu()` builds it, classes and all. This
 * file owns the toggle, the drawer around the list, and the scrim behind it.
 *
 * The drawer is rendered **inside the widget wrapper** rather than moved to
 * `<body>`, matching the off-canvas and side-cart widgets, so every
 * `{{WRAPPER}} …` style selector keeps working. The cost is the standard
 * `position: fixed` caveat: an ancestor with a transform, filter or perspective
 * becomes the containing block and the drawer positions against it rather than
 * the viewport.
 *
 * @var string $_uid
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\MenuFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rmm_id     = ! empty( $_uid ) ? $_uid : 'rmm-menu';
$rmm_menu   = (string) ( $menu ?? '' );
$rmm_arrows = 'yes' === ( $show_arrow ?? 'yes' );
$rmm_side   = in_array( $drawer_side ?? 'left', [ 'left', 'right', 'full' ], true ) ? $drawer_side : 'left';
$rmm_scrim  = 'yes' === ( $show_overlay ?? 'yes' );

/**
 * One icon, rendered the way every other widget in this plugin renders one.
 *
 * @param array $icon Elementor ICONS control value.
 */
$rmm_icon = static function ( $icon ) {
	if ( empty( $icon['value'] ) ) {
		return '';
	}

	ob_start();
	Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );

	return ob_get_clean();
};

$rmm_html = MenuFns::render_menu(
	$rmm_menu,
	$rmm_id . '-list',
	$rmm_arrows ? $rmm_icon( $arrow_icon ?? [] ) : '',
	$rmm_arrows,
	(int) ( $depth ?? 0 )
);

if ( '' === $rmm_html ) {
	// Nothing to show. The frontend stays silent; the editor gets told which of
	// the two reasons it is.
	MenuFns::no_menu_notice();

	return;
}

$wrapper_classes = [
	'raw-addons-mobile-menu',
	// The menu family scope — MenuFieldsTrait keys every one of its selectors
	// on this and the shared component styles it, so it is load bearing rather
	// than decoration.
	'raw-addons-menu-scope',
	'drawer-' . $rmm_side,
];

$rmm_toggle_open  = $rmm_icon( $toggle_icon ?? [] );
$rmm_toggle_close = $rmm_icon( $toggle_icon_active ?? [] );
$rmm_close_icon   = $rmm_icon( $close_icon ?? [] );
$rmm_toggle_text  = trim( (string) ( $toggle_text ?? '' ) );
$rmm_title        = trim( (string) ( $drawer_title ?? '' ) );
?>
<nav
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	aria-label="<?php echo esc_attr( $aria_label ?? __( 'Main', 'raw-addons' ) ); ?>"
	<?php if ( 'yes' === ( $scroll_lock ?? 'yes' ) ) : ?>
		<?php
		// Read by the shared module, which derives one body class from "is any
		// menu that asked for the lock still open?" rather than assigning
		// `body.style.overflow` — two drawers closing would otherwise leave the
		// page permanently unscrollable.
		?>
		data-rnm-lock="yes"
	<?php endif; ?>
>
	<?php
	// A real <button type="button">: it goes nowhere, and a link that goes
	// nowhere is a link a keyboard user cannot make sense of.
	?>
	<button
		type="button"
		class="rnm-toggle rmm-toggle"
		aria-expanded="false"
		aria-controls="<?php echo esc_attr( $rmm_id . '-drawer' ); ?>"
		aria-label="<?php esc_attr_e( 'Open menu', 'raw-addons' ); ?>"
		data-rnm-label-open="<?php esc_attr_e( 'Open menu', 'raw-addons' ); ?>"
		data-rnm-label-close="<?php esc_attr_e( 'Close menu', 'raw-addons' ); ?>"
	>
		<?php if ( $rmm_toggle_open || $rmm_toggle_close ) : ?>
			<?php
			// Both icons are always in the markup and swapped in CSS on
			// `.is-open`, so opening and closing needs nothing from the server.
			?>
			<span class="rnm-toggle-icon rnm-icon-open"><?php echo $rmm_toggle_open; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?></span>
			<span class="rnm-toggle-icon rnm-icon-close"><?php echo $rmm_toggle_close; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?></span>
		<?php endif; ?>

		<?php if ( '' !== $rmm_toggle_text ) : ?>
			<span class="rnm-toggle-text"><?php echo esc_html( $rmm_toggle_text ); ?></span>
		<?php endif; ?>
	</button>

	<?php if ( $rmm_scrim ) : ?>
		<?php
		// Clicking the scrim closes, which is the gesture people try first.
		// `data-rnm-close` rather than a class, so the shared module never has
		// to know this widget's own chrome prefix.
		?>
		<div class="rmm-overlay" data-rnm-close aria-hidden="true"></div>
	<?php endif; ?>

	<div class="rmm-drawer" id="<?php echo esc_attr( $rmm_id . '-drawer' ); ?>" aria-hidden="true">
		<div class="rmm-head">
			<?php if ( '' !== $rmm_title ) : ?>
				<p class="rmm-title"><?php echo esc_html( $rmm_title ); ?></p>
			<?php endif; ?>

			<button type="button" class="rmm-close" data-rnm-close aria-label="<?php esc_attr_e( 'Close menu', 'raw-addons' ); ?>">
				<?php echo $rmm_close_icon ? $rmm_close_icon : '&times;'; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?>
			</button>
		</div>

		<?php
		// WordPress's markup, straight through. wp_nav_menu() escapes every
		// part of it, and the walker's own additions are built with esc_attr()
		// around the finished string.
		echo $rmm_html; // phpcs:ignore WordPress.Security.EscapeOutput
		?>
	</div>
</nav>
