<?php
/**
 * Template: WooCommerce Single Product Tabs.
 *
 * `$_tabs` is the ordered list the widget assembled — each entry a key, a title
 * and the markup that tab's own callback printed. The callbacks have already
 * run (inside the comments context, because the Reviews tab's callback is
 * `comments_template`), so nothing here needs a product global.
 *
 * Every panel carries **both** sets of hooks: this widget's `.rpt-*` classes,
 * and WooCommerce's `#tab-{key}` id and `woocommerce-Tabs-panel` class. The
 * second set is what keeps an existing anchor link, a theme's panel CSS and the
 * Reviews tab's own `#reviews` target working.
 *
 * Each panel also gets its own heading, always — hidden in the tab layouts by
 * CSS. That is what lets "accordion on mobile" be a media query rather than a
 * second render.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rpt_tabs   = (array) $_tabs;
$rpt_layout = in_array( $layout ?? 'tabs', [ 'tabs', 'vertical', 'accordion' ], true ) ? $layout : 'tabs';
$rpt_uid    = ! empty( $_uid ) ? $_uid : 'rpt-fallback';

$wrapper_classes = [
	'raw-addons-product-tabs',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	// WooCommerce scopes the star ratings and review list inside the Reviews
	// panel under this.
	'woocommerce',
	'layout-' . $rpt_layout,
];

if ( 'accordion' !== $rpt_layout && 'yes' === ( $mobile_accordion ?? 'yes' ) ) {
	$wrapper_classes[] = 'mobile-accordion';
}
?>
<div
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	data-rpt-multiple="<?php echo esc_attr( 'accordion' === $rpt_layout && 'yes' === ( $accordion_multiple ?? '' ) ? 'yes' : 'no' ); ?>"
>
	<?php if ( 'accordion' !== $rpt_layout ) : ?>
		<div class="rpt-nav" role="tablist">
			<?php foreach ( $rpt_tabs as $rpt_i => $rpt_tab ) : ?>
				<button
					type="button"
					class="rpt-title rpt-nav-title<?php echo 0 === $rpt_i ? ' is-active' : ''; ?>"
					role="tab"
					id="<?php echo esc_attr( $rpt_uid . '-title-' . $rpt_tab['key'] ); ?>"
					aria-controls="tab-<?php echo esc_attr( $rpt_tab['key'] ); ?>"
					aria-selected="<?php echo 0 === $rpt_i ? 'true' : 'false'; ?>"
					data-rpt-target="<?php echo esc_attr( $rpt_tab['key'] ); ?>"
				>
					<?php echo wp_kses_post( $rpt_tab['title'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="rpt-panels">
		<?php foreach ( $rpt_tabs as $rpt_i => $rpt_tab ) : ?>
			<div class="rpt-section<?php echo 0 === $rpt_i ? ' is-active' : ''; ?>" data-rpt-section="<?php echo esc_attr( $rpt_tab['key'] ); ?>">
				<?php
				// Always rendered, hidden by CSS in the tab layouts — this is
				// what "accordion on mobile" switches on, with no second render
				// and no JavaScript involved in the switch itself.
				?>
				<button
					type="button"
					class="rpt-title rpt-acc-title<?php echo 0 === $rpt_i ? ' is-active' : ''; ?>"
					id="<?php echo esc_attr( $rpt_uid . '-acc-' . $rpt_tab['key'] ); ?>"
					aria-expanded="<?php echo 0 === $rpt_i ? 'true' : 'false'; ?>"
					aria-controls="tab-<?php echo esc_attr( $rpt_tab['key'] ); ?>"
					data-rpt-target="<?php echo esc_attr( $rpt_tab['key'] ); ?>"
				>
					<span class="rpt-acc-label"><?php echo wp_kses_post( $rpt_tab['title'] ); ?></span>
					<span class="rpt-acc-icon" aria-hidden="true"></span>
				</button>

				<?php
				// The roles follow the layout, because a tabpanel outside a
				// tablist is not a tabpanel. In the accordion layout there is
				// no nav at all, so the panel is a labelled region instead and
				// the accordion button is what labels it.
				//
				// With "accordion on mobile" the markup cannot change per
				// viewport, so it stays a tablist and the accordion headings
				// double as the tab list at narrow widths. That is the one
				// place the roles are a compromise.
				$rpt_is_accordion = 'accordion' === $rpt_layout;
				$rpt_label_id     = $rpt_is_accordion
					? $rpt_uid . '-acc-' . $rpt_tab['key']
					: $rpt_uid . '-title-' . $rpt_tab['key'];
				?>
				<div
					class="rpt-panel woocommerce-Tabs-panel woocommerce-Tabs-panel--<?php echo esc_attr( $rpt_tab['key'] ); ?> panel entry-content wc-tab"
					id="tab-<?php echo esc_attr( $rpt_tab['key'] ); ?>"
					role="<?php echo esc_attr( $rpt_is_accordion ? 'region' : 'tabpanel' ); ?>"
					aria-labelledby="<?php echo esc_attr( $rpt_label_id ); ?>"
				>
					<?php
					// WooCommerce's own tab callbacks escape their output; this
					// is that output verbatim.
					echo $rpt_tab['content']; // phpcs:ignore WordPress.Security.EscapeOutput
					?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
