<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: the filtered product results — cards plus pagination.
 *
 * Rendered in two places that must agree byte for byte: once by the widget on
 * page load, and again by the ajax handler on every filter change, which
 * replaces this markup wholesale. Anything that depends on request context
 * rather than on `$_settings` would differ between the two, so keep it out.
 *
 * Pagination is buttons rather than links because the page never changes URL —
 * the handler answers with the next page's cards and the JS swaps them in.
 *
 * @var \WP_Query $_query
 * @var array     $_settings
 */

use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $_query->have_posts() ) {
	printf(
		'<p class="rpg-empty">%s</p>',
		esc_html( $not_found_text ?? __( 'No products found.', 'raw-addons' ) )
	);

	return;
}

$rpf_page  = max( 1, (int) $_query->get( 'paged' ) );
$rpf_pages = (int) $_query->max_num_pages;
?>
<div class="rpg-items">
	<?php
	while ( $_query->have_posts() ) :
		$_query->the_post();

		$product = wc_get_product( get_the_ID() );

		if ( ! $product ) {
			continue;
		}

		Fns::get_template(
			'elementor/product-parts/card',
			array_merge( $_settings, [ '_product' => $product, '_settings' => $_settings ] )
		);
	endwhile;

	wp_reset_postdata();
	?>
</div>

<?php if ( 'yes' === ( $show_pagination ?? '' ) && $rpf_pages > 1 ) : ?>
	<nav class="rpf-pagination" aria-label="<?php esc_attr_e( 'Product pagination', 'raw-addons' ); ?>">
		<button
			type="button"
			class="rpf-page rpf-prev"
			data-page="<?php echo esc_attr( $rpf_page - 1 ); ?>"
			<?php disabled( 1, $rpf_page ); ?>
		><?php echo esc_html( $prev_text ?? __( 'Prev', 'raw-addons' ) ); ?></button>

		<?php for ( $i = 1; $i <= $rpf_pages; $i++ ) : ?>
			<button
				type="button"
				class="rpf-page<?php echo $i === $rpf_page ? ' is-current' : ''; ?>"
				data-page="<?php echo esc_attr( $i ); ?>"
				<?php echo $i === $rpf_page ? 'aria-current="page"' : ''; ?>
			><?php echo esc_html( number_format_i18n( $i ) ); ?></button>
		<?php endfor; ?>

		<button
			type="button"
			class="rpf-page rpf-next"
			data-page="<?php echo esc_attr( $rpf_page + 1 ); ?>"
			<?php disabled( $rpf_pages, $rpf_page ); ?>
		><?php echo esc_html( $next_text ?? __( 'Next', 'raw-addons' ) ); ?></button>
	</nav>
<?php endif; ?>
