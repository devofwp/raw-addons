<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Search Form.
 *
 * The markup is this plugin's, the contract is WordPress's: `role="search"`,
 * `method="get"`, the `home_url( '/' )` action, `name="s"`, and a real `<label>`
 * — the four things that make this a search form rather than a text box that
 * happens to look like one. The results page is the theme's own.
 *
 * `post_type[]` is left for WordPress to police: `WP::parse_request()`
 * intersects whatever arrives with the `publicly_queryable` post types, so a
 * hand-edited query string cannot reach a post type the site keeps out of
 * search. That is why this template emits the choice and validates nothing.
 *
 * @var string $_uid
 */

use Elementor\Icons_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rsf_id      = ! empty( $_uid ) ? $_uid : 'rsf-search';
$rsf_layout  = in_array( $layout ?? 'classic', [ 'classic', 'expand', 'overlay' ], true ) ? $layout : 'classic';
$rsf_overlay = 'overlay' === $rsf_layout;
$rsf_expand  = 'expand' === $rsf_layout;
$rsf_toggle  = $rsf_overlay || $rsf_expand;

$rsf_button  = in_array( $button_type ?? 'icon', [ 'icon', 'text', 'both', 'none' ], true ) ? $button_type : 'icon';
// The button can only sit *inside* the field in the classic layout: the other
// two put the field in a panel of their own where there is no outside.
$rsf_inside  = 'classic' === $rsf_layout && 'inside' === ( $button_position ?? 'outside' );
$rsf_label   = (string) ( $label_text ?? __( 'Search for:', 'raw-addons' ) );
$rsf_show_lb = 'yes' === ( $show_label ?? '' );

$wrapper_classes = [
	'raw-addons-search-form',
	'layout-' . $rsf_layout,
	'button-' . ( 'none' === $rsf_button ? 'none' : ( $rsf_inside ? 'inside' : 'outside' ) ),
];

if ( $rsf_expand ) {
	$wrapper_classes[] = 'expand-' . ( 'right' === ( $expand_direction ?? 'left' ) ? 'right' : 'left' );
}

/**
 * One icon, rendered the way every other widget in this plugin renders one.
 *
 * @param array $icon Elementor ICONS control value.
 */
$rsf_icon = static function ( $icon ) {
	if ( empty( $icon['value'] ) ) {
		return '';
	}

	ob_start();
	Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );

	return ob_get_clean();
};

$rsf_submit_icon = $rsf_icon( $button_icon ?? [] );
$rsf_open_icon   = $rsf_icon( $toggle_icon ?? [] );
$rsf_close_icon  = $rsf_icon( $toggle_icon_active ?? [] );
?>
<div
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	<?php if ( $rsf_overlay && 'yes' === ( $overlay_lock ?? 'yes' ) ) : ?>
		data-rsf-lock="yes"
	<?php endif; ?>
>

	<?php if ( $rsf_toggle ) : ?>
		<?php
		// A real <button type="button">, not a link: it goes nowhere, and a
		// link that goes nowhere is a link a keyboard user cannot understand.
		// (The cart toggles are anchors for the opposite reason — they stand
		// for a page that exists.)
		?>
		<button
			type="button"
			class="rsf-toggle"
			aria-expanded="false"
			aria-controls="<?php echo esc_attr( $rsf_id . '-panel' ); ?>"
			aria-label="<?php esc_attr_e( 'Open search', 'raw-addons' ); ?>"
			data-rsf-label-open="<?php esc_attr_e( 'Open search', 'raw-addons' ); ?>"
			data-rsf-label-close="<?php esc_attr_e( 'Close search', 'raw-addons' ); ?>"
		>
			<?php
			// Both icons are always in the DOM and swapped in CSS on `.is-open`,
			// so opening and closing needs nothing from the server.
			?>
			<span class="rsf-toggle-icon rsf-icon-open"><?php echo $rsf_open_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?></span>
			<span class="rsf-toggle-icon rsf-icon-close"><?php echo $rsf_close_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?></span>
		</button>
	<?php endif; ?>

	<div
		class="rsf-panel"
		id="<?php echo esc_attr( $rsf_id . '-panel' ); ?>"
		<?php if ( $rsf_toggle ) : ?>
			aria-hidden="true"
		<?php endif; ?>
	>
		<?php if ( $rsf_overlay ) : ?>
			<?php // Clicking the scrim closes, which is the gesture people try first. ?>
			<div class="rsf-backdrop" aria-hidden="true"></div>
		<?php endif; ?>

		<div class="rsf-panel-inner">

			<?php if ( $rsf_overlay && ! empty( $overlay_title ) ) : ?>
				<p class="rsf-overlay-title"><?php echo esc_html( $overlay_title ); ?></p>
			<?php endif; ?>

			<form
				role="search"
				method="get"
				class="rsf-form"
				action="<?php echo esc_url( home_url( '/' ) ); ?>"
			>
				<label
					class="rsf-label<?php echo $rsf_show_lb ? '' : ' rsf-label-hidden screen-reader-text'; ?>"
					for="<?php echo esc_attr( $rsf_id . '-input' ); ?>"
				>
					<?php echo esc_html( $rsf_label ); ?>
				</label>

				<div class="rsf-field">
					<input
						type="search"
						class="rsf-input"
						id="<?php echo esc_attr( $rsf_id . '-input' ); ?>"
						name="s"
						<?php
						// get_search_query() escapes for an attribute itself —
						// core's own search form does exactly this — so running
						// it through esc_attr() again would double-encode an
						// apostrophe on the results page.
						?>
						value="<?php echo get_search_query(); // phpcs:ignore WordPress.Security.EscapeOutput ?>"
						placeholder="<?php echo esc_attr( $placeholder ?? __( 'Search…', 'raw-addons' ) ); ?>"
						autocomplete="off"
						required
					/>

					<?php if ( $rsf_inside && 'none' !== $rsf_button ) : ?>
						<?php require __DIR__ . '/submit.php'; ?>
					<?php endif; ?>
				</div>

				<?php if ( ! $rsf_inside && 'none' !== $rsf_button ) : ?>
					<?php require __DIR__ . '/submit.php'; ?>
				<?php endif; ?>

				<?php
				// WordPress reads `post_type` straight off the query string and
				// intersects it with the publicly queryable types, so this is a
				// narrowing the site already allows rather than a claim this
				// widget has to check.
				foreach ( (array) ( $post_types ?? [] ) as $rsf_type ) :
					if ( '' === $rsf_type ) {
						continue;
					}
					?>
					<input type="hidden" name="post_type[]" value="<?php echo esc_attr( $rsf_type ); ?>" />
				<?php endforeach; ?>
			</form>

			<?php if ( $rsf_overlay ) : ?>
				<?php
				// The overlay covers the toggle, so it needs a close control of
				// its own — the toggle underneath cannot be clicked.
				?>
				<button type="button" class="rsf-close" aria-label="<?php esc_attr_e( 'Close search', 'raw-addons' ); ?>">
					<?php echo $rsf_close_icon ? $rsf_close_icon : '&times;'; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?>
				</button>
			<?php endif; ?>
		</div>
	</div>
</div>
