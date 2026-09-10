<?php
/**
 * Template: WooCommerce Single Product Rating & Reviews.
 *
 * Three blocks. The first two are this plugin's markup; the third is
 * WooCommerce's `single-product-reviews.php`, reached through
 * `comments_template()` inside `WooFns::with_product_comments()` — read that
 * method before changing anything about how it is called, because
 * `comments_template()` mutates `$wp_query` and needs globals a widget does not
 * normally have.
 *
 * The list heading and the review form are hidden with CSS rather than by
 * unhooking anything: WooCommerce renders both from one template with no filter
 * between them, so there is nothing to remove. Same arrangement as the cart's
 * "Update cart" button.
 */

use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var WC_Product $rpr_product */
$rpr_product = $_product;

$rpr_ratings_on = function_exists( 'wc_review_ratings_enabled' ) && wc_review_ratings_enabled();
$rpr_count      = (int) $rpr_product->get_rating_count();
$rpr_reviews    = (int) $rpr_product->get_review_count();
$rpr_average    = (float) $rpr_product->get_average_rating();

$rpr_show_summary   = 'yes' === ( $show_summary ?? 'yes' ) && $rpr_ratings_on && $rpr_count > 0;
$rpr_show_breakdown = 'yes' === ( $show_breakdown ?? '' ) && $rpr_ratings_on && $rpr_count > 0;
$rpr_show_reviews   = 'yes' === ( $show_reviews ?? 'yes' );

$wrapper_classes = [
	'raw-addons-product-reviews',
	// Marks the widget as rendering WooCommerce's own form markup, which is
	// what the shared field and button style controls key on. Despite the name
	// it does not mean "page styler" — see WooFormStyleTrait.
	'raw-addons-woo-page',
	// The Woo family scope class, which carries the shared notice styles.
	'raw-addons-product-scope',
	// WooCommerce scopes its star-rating font and review list under this.
	'woocommerce',
];

if ( $rpr_show_reviews && 'yes' !== ( $show_title ?? 'yes' ) ) {
	$wrapper_classes[] = 'hide-title';
}

if ( $rpr_show_reviews && 'yes' !== ( $show_form ?? 'yes' ) ) {
	$wrapper_classes[] = 'hide-form';
}

if ( $rpr_show_reviews && 'yes' !== ( $show_avatar ?? 'yes' ) ) {
	$wrapper_classes[] = 'hide-avatar';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">

	<?php if ( $rpr_show_summary ) : ?>
		<div class="rpr-summary">
			<?php
			// wc_get_rating_html() emits `.star-rating`, which WooCommerce's own
			// stylesheet draws with its icon font — hence `woocommerce` on the
			// wrapper and `woocommerce-general` in get_style_depends().
			echo wp_kses_post( wc_get_rating_html( $rpr_average, $rpr_count ) );
			?>

			<?php if ( 'yes' === ( $show_average ?? 'yes' ) ) : ?>
				<span class="rpr-average"><?php echo esc_html( number_format_i18n( $rpr_average, 1 ) ); ?></span>
			<?php endif; ?>

			<?php if ( 'yes' === ( $show_count ?? 'yes' ) && $rpr_reviews > 0 ) : ?>
				<span class="rpr-count">
					<?php
					$rpr_label = sprintf(
						/* translators: %s: number of customer reviews */
						_n( '%s review', '%s reviews', $rpr_reviews, 'raw-addons' ),
						number_format_i18n( $rpr_reviews )
					);

					// The anchor is WooCommerce's `#reviews`, which the review
					// list below emits. Optional, because a summary shown on its
					// own would link to nothing.
					if ( 'yes' === ( $count_links ?? 'yes' ) ) {
						printf( '<a href="#reviews" rel="nofollow">%s</a>', esc_html( $rpr_label ) );
					} else {
						echo esc_html( $rpr_label );
					}
					?>
				</span>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $rpr_show_breakdown ) : ?>
		<?php
		// get_rating_counts() is keyed by star value and only holds the values
		// that actually occur, so the loop supplies the zeroes rather than
		// walking the array — otherwise a rating nobody gave would be missing a
		// row instead of showing an empty bar.
		$rpr_counts = (array) $rpr_product->get_rating_counts();
		$rpr_total  = array_sum( $rpr_counts );
		?>
		<div class="rpr-breakdown">
			<?php for ( $rpr_star = 5; $rpr_star >= 1; $rpr_star-- ) : ?>
				<?php
				$rpr_n   = (int) ( $rpr_counts[ $rpr_star ] ?? 0 );
				$rpr_pct = $rpr_total > 0 ? round( ( $rpr_n / $rpr_total ) * 100, 2 ) : 0;
				?>
				<div class="rpr-bar-row">
					<span class="rpr-bar-label">
						<?php
						printf(
							/* translators: %s: a star rating, 1 to 5 */
							esc_html( _n( '%s star', '%s stars', $rpr_star, 'raw-addons' ) ),
							esc_html( number_format_i18n( $rpr_star ) )
						);
						?>
					</span>
					<span
						class="rpr-bar"
						role="img"
						aria-label="<?php
						printf(
							/* translators: 1: number of reviews, 2: percentage of all reviews */
							esc_attr__( '%1$s reviews, %2$s%%', 'raw-addons' ),
							esc_attr( number_format_i18n( $rpr_n ) ),
							esc_attr( number_format_i18n( $rpr_pct ) )
						);
						?>"
					>
						<span class="rpr-bar-fill" style="width: <?php echo esc_attr( $rpr_pct ); ?>%;"></span>
					</span>
					<span class="rpr-bar-count"><?php echo esc_html( number_format_i18n( $rpr_n ) ); ?></span>
				</div>
			<?php endfor; ?>
		</div>
	<?php endif; ?>

	<?php if ( $rpr_show_reviews ) : ?>
		<div class="rpr-reviews">
			<?php
			WooFns::with_product_comments(
				$rpr_product,
				static function () {
					// Echoes directly — it `require`s the template rather than
					// returning anything. `require`, not `require_once`, so two
					// of these widgets on one page both render.
					comments_template();
				}
			);
			?>
		</div>
	<?php endif; ?>

</div>
