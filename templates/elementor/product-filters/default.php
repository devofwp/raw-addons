<?php
/**
 * Template: WooCommerce Product Filters.
 *
 * The results block is rendered by the shared product-parts/results partial —
 * the same partial the ajax handler renders — so the markup on page load and
 * the markup that replaces it are guaranteed to match.
 *
 * @var \WP_Query $_query
 * @var array     $_settings
 */

use RawAddons\Ajax\ProductFilterAjax;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rpf_position = in_array( $filter_position ?? 'top', [ 'left', 'right' ], true ) ? $filter_position : 'top';

$wrapper_classes = [
	'raw-addons-product-filters',
	'raw-addons-product-scope',
	// WooCommerce scopes its own card CSS — star ratings above all — under
	// `.woocommerce`, a class only its own pages get.
	'woocommerce',
	'pos-' . $rpf_position,
	$layout ?? 'layout-1',
	'cart-' . ( $cart_position ?? 'content' ),
];

if ( ! empty( $image_hover ) ) {
	$wrapper_classes[] = 'img-hover-' . $image_hover;
}

if ( 'yes' === ( $equal_height ?? '' ) && 'layout-4' !== ( $layout ?? '' ) ) {
	$wrapper_classes[] = 'is-equal-height';
}

/**
 * The categories offered as filter options.
 *
 * Built with a purpose-made settings array rather than the widget's own —
 * WooFns::product_categories() reads `limit`, and this widget's `limit` is
 * products per page, which would silently cap the category list at 8.
 */
$rpf_cat_ids = WooFns::id_list( $category_source ?? [] );
$rpf_cats    = 'yes' === ( $show_categories ?? 'yes' )
	? WooFns::product_categories(
		[
			'source'     => $rpf_cat_ids ? 'manual' : 'all',
			'term_ids'   => $rpf_cat_ids,
			'orderby'    => 'name',
			'order'      => 'ASC',
			'hide_empty' => 'yes',
		]
	)
	: [];

// Attribute groups: each repeater row names a global attribute taxonomy.
$rpf_attributes = [];
if ( 'yes' === ( $show_attributes ?? '' ) && ! empty( $attribute_list ) ) {
	foreach ( (array) $attribute_list as $row ) {
		$taxonomy = sanitize_key( $row['attribute_taxonomy'] ?? '' );

		if ( ! $taxonomy || ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}

		$terms = get_terms( [ 'taxonomy' => $taxonomy, 'hide_empty' => true ] );

		if ( is_wp_error( $terms ) || ! $terms ) {
			continue;
		}

		$object = get_taxonomy( $taxonomy );

		$rpf_attributes[] = [
			'taxonomy' => $taxonomy,
			'label'    => ! empty( $row['attribute_label'] )
				? $row['attribute_label']
				: ( $object ? $object->labels->singular_name : $taxonomy ),
			'terms'    => $terms,
		];
	}
}

$rpf_found = (int) $_query->found_posts;
?>
<div
	class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
	data-rpf-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
	data-rpf-action="<?php echo esc_attr( ProductFilterAjax::ACTION ); ?>"
	data-rpf-nonce="<?php echo esc_attr( wp_create_nonce( RawAddons()->nonceText ) ); ?>"
	data-rpf-settings="<?php echo esc_attr( wp_json_encode( ProductFilterAjax::payload_settings( (array) ( $_settings ?? [] ) ) ) ); ?>"
>
	<div class="rpf-panel">

		<?php if ( 'yes' === ( $show_search ?? '' ) ) : ?>
			<div class="rpf-group rpf-group-search">
				<span class="rpf-group-title"><?php echo esc_html( $search_label ?? __( 'Search', 'raw-addons' ) ); ?></span>
				<input
					type="search"
					class="rpf-field rpf-search"
					data-rpf-search
					placeholder="<?php esc_attr_e( 'Search products…', 'raw-addons' ); ?>"
					aria-label="<?php echo esc_attr( $search_label ?? __( 'Search', 'raw-addons' ) ); ?>"
				/>
			</div>
		<?php endif; ?>

		<?php if ( $rpf_cats ) : ?>
			<div class="rpf-group rpf-group-category style-<?php echo esc_attr( $category_style ?? 'checkbox' ); ?>">
				<span class="rpf-group-title"><?php echo esc_html( $category_label ?? __( 'Categories', 'raw-addons' ) ); ?></span>

				<?php if ( 'dropdown' === ( $category_style ?? 'checkbox' ) ) : ?>
					<select class="rpf-field rpf-select" data-rpf-category-select aria-label="<?php echo esc_attr( $category_label ?? __( 'Categories', 'raw-addons' ) ); ?>">
						<option value=""><?php esc_html_e( 'All categories', 'raw-addons' ); ?></option>
						<?php foreach ( $rpf_cats as $term ) : ?>
							<option value="<?php echo esc_attr( $term->term_id ); ?>">
								<?php echo esc_html( $term->name ); ?> (<?php echo esc_html( number_format_i18n( $term->count ) ); ?>)
							</option>
						<?php endforeach; ?>
					</select>

				<?php elseif ( 'pills' === ( $category_style ?? 'checkbox' ) ) : ?>
					<div class="rpf-pills">
						<?php foreach ( $rpf_cats as $term ) : ?>
							<button
								type="button"
								class="rpf-pill"
								data-rpf-category="<?php echo esc_attr( $term->term_id ); ?>"
								aria-pressed="false"
							><?php echo esc_html( $term->name ); ?></button>
						<?php endforeach; ?>
					</div>

				<?php else : ?>
					<?php foreach ( $rpf_cats as $term ) : ?>
						<label class="rpf-option">
							<input type="checkbox" data-rpf-category="<?php echo esc_attr( $term->term_id ); ?>" />
							<span><?php echo esc_html( $term->name ); ?></span>
							<span class="rpf-option-count"><?php echo esc_html( number_format_i18n( $term->count ) ); ?></span>
						</label>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php foreach ( $rpf_attributes as $group ) : ?>
			<div class="rpf-group rpf-group-attribute">
				<span class="rpf-group-title"><?php echo esc_html( $group['label'] ); ?></span>
				<?php foreach ( $group['terms'] as $term ) : ?>
					<label class="rpf-option">
						<input
							type="checkbox"
							data-rpf-attribute="<?php echo esc_attr( $group['taxonomy'] ); ?>"
							value="<?php echo esc_attr( $term->slug ); ?>"
						/>
						<span><?php echo esc_html( $term->name ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>

		<?php if ( 'yes' === ( $show_price_filter ?? 'yes' ) ) : ?>
			<div class="rpf-group rpf-group-price">
				<span class="rpf-group-title"><?php echo esc_html( $price_label ?? __( 'Price', 'raw-addons' ) ); ?></span>
				<div class="rpf-price-row">
					<input
						type="number"
						class="rpf-field rpf-price-input"
						data-rpf-min
						min="0"
						step="any"
						placeholder="<?php esc_attr_e( 'Min', 'raw-addons' ); ?>"
						aria-label="<?php esc_attr_e( 'Minimum price', 'raw-addons' ); ?>"
					/>
					<span class="rpf-price-sep" aria-hidden="true">&ndash;</span>
					<input
						type="number"
						class="rpf-field rpf-price-input"
						data-rpf-max
						min="0"
						step="any"
						placeholder="<?php esc_attr_e( 'Max', 'raw-addons' ); ?>"
						aria-label="<?php esc_attr_e( 'Maximum price', 'raw-addons' ); ?>"
					/>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_rating_filter ?? '' ) ) : ?>
			<?php
			// One name for the whole group, unique to this widget instance —
			// radios only deselect each other when they share a name, and two
			// filter widgets on a page must not share one.
			$rpf_rating_name = 'rpf-rating-' . uniqid();
			?>
			<div class="rpf-group rpf-group-rating">
				<span class="rpf-group-title"><?php echo esc_html( $rating_label ?? __( 'Rating', 'raw-addons' ) ); ?></span>

				<label class="rpf-option">
					<input type="radio" name="<?php echo esc_attr( $rpf_rating_name ); ?>" data-rpf-rating value="" checked />
					<span><?php esc_html_e( 'Any rating', 'raw-addons' ); ?></span>
				</label>

				<?php for ( $stars = 5; $stars >= 1; $stars-- ) : ?>
					<label class="rpf-option">
						<input type="radio" name="<?php echo esc_attr( $rpf_rating_name ); ?>" data-rpf-rating value="<?php echo esc_attr( $stars ); ?>" />
						<span>
							<?php
							/* translators: %s: star rating, e.g. 4 */
							echo esc_html( sprintf( __( '%s stars & up', 'raw-addons' ), number_format_i18n( $stars ) ) );
							?>
						</span>
					</label>
				<?php endfor; ?>
			</div>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_status_filter ?? '' ) ) : ?>
			<div class="rpf-group rpf-group-status">
				<span class="rpf-group-title"><?php echo esc_html( $status_label ?? __( 'Availability', 'raw-addons' ) ); ?></span>
				<label class="rpf-option">
					<input type="checkbox" data-rpf-in-stock />
					<span><?php esc_html_e( 'In stock only', 'raw-addons' ); ?></span>
				</label>
				<label class="rpf-option">
					<input type="checkbox" data-rpf-on-sale />
					<span><?php esc_html_e( 'On sale', 'raw-addons' ); ?></span>
				</label>
			</div>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_reset ?? 'yes' ) ) : ?>
			<button type="button" class="rpf-reset" data-rpf-reset>
				<?php echo esc_html( $reset_text ?? __( 'Clear all', 'raw-addons' ) ); ?>
			</button>
		<?php endif; ?>
	</div>

	<div class="rpf-main">
		<?php if ( 'yes' === ( $show_count ?? 'yes' ) || 'yes' === ( $show_sort ?? 'yes' ) ) : ?>
			<div class="rpf-toolbar">
				<?php if ( 'yes' === ( $show_count ?? 'yes' ) ) : ?>
					<p class="rpf-count" data-rpf-count>
						<?php
						printf(
							/* translators: %s: number of products found. */
							esc_html( _n( '%s product', '%s products', $rpf_found, 'raw-addons' ) ),
							esc_html( number_format_i18n( $rpf_found ) )
						);
						?>
					</p>
				<?php endif; ?>

				<?php if ( 'yes' === ( $show_sort ?? 'yes' ) ) : ?>
					<select class="rpf-field rpf-sort" data-rpf-sort aria-label="<?php esc_attr_e( 'Sort products', 'raw-addons' ); ?>">
						<option value=""><?php esc_html_e( 'Default sorting', 'raw-addons' ); ?></option>
						<option value="date|DESC"><?php esc_html_e( 'Newest first', 'raw-addons' ); ?></option>
						<option value="title|ASC"><?php esc_html_e( 'Name: A–Z', 'raw-addons' ); ?></option>
						<option value="title|DESC"><?php esc_html_e( 'Name: Z–A', 'raw-addons' ); ?></option>
						<option value="price|ASC"><?php esc_html_e( 'Price: low to high', 'raw-addons' ); ?></option>
						<option value="price|DESC"><?php esc_html_e( 'Price: high to low', 'raw-addons' ); ?></option>
						<option value="rating|DESC"><?php esc_html_e( 'Highest rated', 'raw-addons' ); ?></option>
						<option value="popularity|DESC"><?php esc_html_e( 'Most popular', 'raw-addons' ); ?></option>
					</select>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="rpf-results" data-rpf-results aria-live="polite" aria-busy="false">
			<?php
			Fns::get_template(
				'elementor/product-parts/results',
				array_merge( (array) ( $_settings ?? [] ), [ '_query' => $_query, '_settings' => $_settings ] )
			);
			?>
		</div>
	</div>
</div>
