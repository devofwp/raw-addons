<?php
/**
 * Creates the sample shop data the product widgets are verified against.
 *
 *   ./features/new-widgets/dev.sh fixtures
 *
 * Idempotent — safe to run repeatedly. Everything it creates is prefixed
 * `RawTest` / `Raw Test` so it is easy to find and delete later.
 *
 * Covers the cases the widgets have to get right: an on-sale product, an
 * out-of-stock one, products with and without gallery images (hover swap),
 * products with and without reviews (star rating), and two categories.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Blog posts for the post-list widgets — no WooCommerce needed, so before the check.
require __DIR__ . '/fixtures-posts.php';

if ( ! class_exists( 'WooCommerce' ) ) {
	echo "WooCommerce is not active — nothing to do.\n";
	return;
}

// ---------------------------------------------------------------------------
// Placeholder images
// ---------------------------------------------------------------------------

/**
 * Writes a solid-colour PNG without any image library, so this works on a
 * plain PHP build with no GD.
 */
function rawtest_solid_png( array $rgb, int $size = 600 ): string {
	$raw = '';
	$row = str_repeat( pack( 'C3', $rgb[0], $rgb[1], $rgb[2] ), $size );
	for ( $y = 0; $y < $size; $y++ ) {
		$raw .= "\x00" . $row;
	}

	$chunk = function ( $type, $data ) {
		return pack( 'N', strlen( $data ) ) . $type . $data . pack( 'N', crc32( $type . $data ) );
	};

	return "\x89PNG\r\n\x1a\n"
		. $chunk( 'IHDR', pack( 'NNCCCCC', $size, $size, 8, 2, 0, 0, 0 ) )
		. $chunk( 'IDAT', gzcompress( $raw, 6 ) )
		. $chunk( 'IEND', '' );
}

$colors = [
	'rawtest-a' => [ 214, 90, 80 ],
	'rawtest-b' => [ 60, 120, 200 ],
	'rawtest-c' => [ 90, 170, 120 ],
	'rawtest-d' => [ 230, 180, 70 ],
];

$images = [];

foreach ( $colors as $slug => $rgb ) {
	$existing = get_posts(
		[
			'post_type'      => 'attachment',
			'name'           => $slug,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'inherit',
		]
	);

	if ( $existing ) {
		$images[] = (int) $existing[0];
		continue;
	}

	$upload = wp_upload_bits( $slug . '.png', null, rawtest_solid_png( $rgb ) );

	if ( ! empty( $upload['error'] ) ) {
		echo "image {$slug}: {$upload['error']}\n";
		continue;
	}

	$id = wp_insert_attachment(
		[
			'post_mime_type' => 'image/png',
			'post_title'     => $slug,
			'post_name'      => $slug,
			'post_status'    => 'inherit',
		],
		$upload['file']
	);

	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );

	$images[] = (int) $id;
}

if ( count( $images ) < 4 ) {
	echo "could not prepare placeholder images\n";
	return;
}

// ---------------------------------------------------------------------------
// Categories + products
// ---------------------------------------------------------------------------

$cats = [];
foreach ( [ 'Raw Test Apparel', 'Raw Test Gear' ] as $i => $name ) {
	$term   = term_exists( $name, 'product_cat' );
	$term   = $term ? $term : wp_insert_term( $name, 'product_cat' );
	$cats[] = (int) $term['term_id'];

	// The category widgets read the image from `thumbnail_id` term meta and
	// fall back to WooCommerce's placeholder, so give one of the two a real
	// image and leave the other empty — both paths then get exercised.
	if ( 0 === $i ) {
		update_term_meta( $cats[ $i ], 'thumbnail_id', $images[0] );
	}

	wp_update_term(
		$cats[ $i ],
		'product_cat',
		[ 'description' => 'Sample product category for verifying the Raw Addons category widgets.' ]
	);
}

// A child term, so "Top Level Only" and "Subcategories Of…" have something to
// tell apart. It gets a product further down or hide_empty would drop it.
$child = term_exists( 'Raw Test Jackets', 'product_cat' );
$child = $child ? $child : wp_insert_term( 'Raw Test Jackets', 'product_cat', [ 'parent' => $cats[0] ] );
$child = (int) $child['term_id'];

$defs = [
	[ 'name' => 'RawTest Hooded Jacket', 'price' => '89',  'sale' => '69',  'stock' => true,  'img' => 0, 'gal' => [ 1 ], 'cat' => 0, 'rating' => 5 ],
	// Three gallery images plus the featured one, because this is the product
	// the single-product widgets point at and the Product Images widget needs a
	// strip worth clicking through.
	[ 'name' => 'RawTest Canvas Tote',   'price' => '35',  'sale' => '',    'stock' => true,  'img' => 1, 'gal' => [ 2, 3, 0 ], 'cat' => 0, 'rating' => 4 ],
	[ 'name' => 'RawTest Trail Boots',   'price' => '145', 'sale' => '119', 'stock' => true,  'img' => 2, 'gal' => [],    'cat' => 1, 'rating' => 3 ],
	[ 'name' => 'RawTest Field Cap',     'price' => '28',  'sale' => '',    'stock' => false, 'img' => 3, 'gal' => [],    'cat' => 0, 'rating' => 2 ],
	[ 'name' => 'RawTest Alloy Bottle',  'price' => '22',  'sale' => '',    'stock' => true,  'img' => 0, 'gal' => [ 3 ], 'cat' => 1, 'rating' => 0 ],
	[ 'name' => 'RawTest Wool Scarf',    'price' => '54',  'sale' => '',    'stock' => true,  'img' => 1, 'gal' => [],    'cat' => 0, 'rating' => 0 ],
	[ 'name' => 'RawTest Leather Belt',  'price' => '48',  'sale' => '39',  'stock' => true,  'img' => 2, 'gal' => [ 0 ], 'cat' => 1, 'rating' => 0 ],
	[ 'name' => 'RawTest Merino Socks',  'price' => '18',  'sale' => '',    'stock' => true,  'img' => 3, 'gal' => [],    'cat' => 0, 'rating' => 0 ],
];

$created     = 0;
$found       = 0;
$regalleried = 0;

foreach ( $defs as $i => $d ) {
	$existing = get_posts(
		[
			'post_type'      => 'product',
			'title'          => $d['name'],
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'any',
		]
	);

	if ( $existing ) {
		$found++;

		// Products are not recreated, so a change to $defs would otherwise
		// never reach a site that already has them. The gallery is the one
		// field worth reconciling — the Product Images widget is unusable
		// against a product with a single image, and deleting eight products
		// to pick up one extra picture is a poor trade.
		$existing_product = wc_get_product( (int) $existing[0] );

		if ( $existing_product ) {
			$want = array_map( fn( $g ) => $images[ $g ], $d['gal'] );

			if ( $want !== array_map( 'intval', (array) $existing_product->get_gallery_image_ids() ) ) {
				$existing_product->set_gallery_image_ids( $want );
				$existing_product->save();
				$regalleried++;
			}
		}

		continue;
	}

	$p = new WC_Product_Simple();
	$p->set_name( $d['name'] );
	$p->set_status( 'publish' );
	$p->set_catalog_visibility( 'visible' );
	$p->set_regular_price( $d['price'] );
	if ( $d['sale'] ) {
		$p->set_sale_price( $d['sale'] );
	}
	$p->set_short_description( 'Sample product for verifying the Raw Addons product widgets.' );
	$p->set_stock_status( $d['stock'] ? 'instock' : 'outofstock' );
	$p->set_image_id( $images[ $d['img'] ] );
	if ( $d['gal'] ) {
		$p->set_gallery_image_ids( array_map( fn( $g ) => $images[ $g ], $d['gal'] ) );
	}
	$p->set_category_ids( [ $cats[ $d['cat'] ] ] );
	$p->set_total_sales( ( count( $defs ) - $i ) * 3 );
	$id = $p->save();

	if ( $d['rating'] ) {
		$comment = wp_insert_comment(
			[
				'comment_post_ID'      => $id,
				'comment_author'       => 'Sample Reviewer',
				'comment_author_email' => 'sample@example.com',
				'comment_content'      => 'Sample review.',
				'comment_approved'     => 1,
				'comment_type'         => 'review',
			]
		);
		if ( $comment ) {
			add_comment_meta( $comment, 'rating', $d['rating'] );
		}
	}

	// The average-rating meta is written by these, not by the comment insert.
	WC_Comments::get_rating_counts_for_product( wc_get_product( $id ) );
	WC_Comments::get_average_rating_for_product( wc_get_product( $id ) );

	$created++;
}

echo "products: {$created} created, {$found} already present, {$regalleried} gallery updated\n";

// ---------------------------------------------------------------------------
// A variable product, so the widgets that render WooCommerce's own add-to-cart
// form have variation dropdowns to show. Attributes have to exist as a global
// `pa_` taxonomy term set *and* be attached to the parent with variation=true,
// or get_available_variations() comes back empty and the form renders as a
// bare button with no explanation.
// ---------------------------------------------------------------------------

$variable_name = 'RawTest Variable Tee';
$variable_id   = get_posts(
	[
		'post_type'      => 'product',
		'title'          => $variable_name,
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'post_status'    => 'any',
	]
);
$variable_id = $variable_id ? (int) $variable_id[0] : 0;

if ( ! $variable_id ) {
	$sizes    = [ 'Small', 'Medium', 'Large' ];
	$tax_name = 'pa_rawtest-size';

	// The attribute taxonomy itself.
	$attribute_id = wc_attribute_taxonomy_id_by_name( 'rawtest-size' );
	if ( ! $attribute_id ) {
		$attribute_id = wc_create_attribute(
			[
				'name'         => 'RawTest Size',
				'slug'         => 'rawtest-size',
				'type'         => 'select',
				'order_by'     => 'menu_order',
				'has_archives' => false,
			]
		);

		// wc_create_attribute() only writes the option row; the taxonomy is
		// registered on init, which has already fired by the time wp-cli gets
		// here, so register it by hand for the rest of this request.
		register_taxonomy(
			$tax_name,
			[ 'product' ],
			[ 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ]
		);
	}

	$term_slugs = [];
	foreach ( $sizes as $size ) {
		$term = term_exists( $size, $tax_name );
		$term = $term ? $term : wp_insert_term( $size, $tax_name );

		if ( ! is_wp_error( $term ) ) {
			$term_slugs[] = get_term( (int) $term['term_id'], $tax_name )->slug;
		}
	}

	$attribute = new WC_Product_Attribute();
	$attribute->set_id( wc_attribute_taxonomy_id_by_name( 'rawtest-size' ) );
	$attribute->set_name( $tax_name );
	$attribute->set_options( $term_slugs );
	$attribute->set_visible( true );
	$attribute->set_variation( true );

	$parent = new WC_Product_Variable();
	$parent->set_name( $variable_name );
	$parent->set_status( 'publish' );
	$parent->set_catalog_visibility( 'visible' );
	$parent->set_short_description( 'Sample variable product for verifying the add-to-cart form.' );
	$parent->set_image_id( $images[1] );
	$parent->set_category_ids( [ $cats[0] ] );
	$parent->set_attributes( [ $attribute ] );
	$variable_id = $parent->save();

	wp_set_object_terms( $variable_id, $term_slugs, $tax_name );

	foreach ( $term_slugs as $i => $slug ) {
		$variation = new WC_Product_Variation();
		$variation->set_parent_id( $variable_id );
		$variation->set_status( 'publish' );
		$variation->set_regular_price( (string) ( 30 + ( $i * 10 ) ) );
		$variation->set_stock_status( 'instock' );
		$variation->set_attributes( [ $tax_name => $slug ] );
		$variation->save();
	}

	WC_Product_Variable::sync( $variable_id );

	echo "variable product: created ({$variable_id})\n";
} else {
	echo "variable product: already present ({$variable_id})\n";
}

// Put one product in the child category. Done outside the creation loop so a
// re-run still fixes it up when the products are already there.
$jacket = get_posts(
	[
		'post_type'      => 'product',
		'title'          => 'RawTest Hooded Jacket',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'post_status'    => 'any',
	]
);

if ( $jacket ) {
	wp_set_object_terms( $jacket[0], [ $child ], 'product_cat', true );
}

// ---------------------------------------------------------------------------
// Demo page — every product widget, in several configurations
// ---------------------------------------------------------------------------

$common = [
	'limit'            => 8,
	'source'           => 'latest',
	'show_image'       => 'yes',
	'image_size'       => 'woocommerce_thumbnail',
	'image_hover'      => 'swap',
	'show_sale_badge'  => 'yes',
	'badge_type'       => 'percent',
	'show_stock_badge' => 'yes',
	'show_category'    => 'yes',
	'show_title'       => 'yes',
	'title_tag'        => 'h3',
	'show_rating'      => 'yes',
	'show_price'       => 'yes',
	'show_excerpt'     => 'yes',
	'excerpt_length'   => 10,
	'show_cart'        => 'yes',
	'show_quick_view'  => 'yes',
	'quick_view_text'  => 'Quick View',
	'show_wishlist'    => 'yes',
	'show_compare'     => 'yes',
];

$widgets = [
	[ 'raw-addons-product-grid', [ 'layout' => 'layout-1', 'columns' => '4', 'equal_height' => 'yes', 'cart_position' => 'content' ] ],
	[ 'raw-addons-product-grid', [ 'layout' => 'layout-2', 'columns' => '4', 'limit' => 4, 'cart_position' => 'hover', 'equal_height' => 'yes' ] ],
	[ 'raw-addons-product-grid', [ 'layout' => 'layout-4', 'limit' => 2, 'cart_position' => 'content' ] ],
	[
		'raw-addons-product-carousel',
		[
			'layout'                 => 'layout-3',
			'slides_per_view'        => '4',
			'slides_per_view_tablet' => '2',
			'slides_per_view_mobile' => '1',
			'gap'                    => [ 'size' => 24, 'unit' => 'px' ],
			'loop'                   => 'yes',
			'speed'                  => 600,
			'arrows'                 => 'yes',
			'pagination'             => 'yes',
			'cart_position'          => 'hover',
			'equal_height'           => 'yes',
		],
	],
];

// The category widgets query terms, not products, so they get their own base
// settings — merging the product ones in would set controls they do not have
// (and `image_hover => swap`, which the category card has no markup for).
$cat_common = [
	'source'           => 'all',
	'limit'            => 8,
	'orderby'          => 'name',
	'order'            => 'ASC',
	'hide_empty'       => 'yes',
	'show_image'       => 'yes',
	'image_size'       => 'woocommerce_thumbnail',
	'show_placeholder' => 'yes',
	'image_hover'      => 'zoom',
	'show_title'       => 'yes',
	'title_tag'        => 'h3',
	'show_count'       => 'yes',
	'count_single'     => 'Product',
	'count_plural'     => 'Products',
];

$cat_widgets = [
	[ 'raw-addons-product-category-grid', [ 'layout' => 'layout-1', 'columns' => '3', 'equal_height' => 'yes', 'show_description' => 'yes', 'show_button' => 'yes', 'button_text' => 'Shop Now' ] ],
	[ 'raw-addons-product-category-grid', [ 'layout' => 'layout-2', 'columns' => '3', 'overlay_position' => 'flex-end' ] ],
	[ 'raw-addons-product-category-grid', [ 'layout' => 'layout-3', 'columns' => '3', 'source' => 'top_level' ] ],
	[ 'raw-addons-product-category-grid', [ 'layout' => 'layout-4', 'limit' => 2, 'show_description' => 'yes' ] ],
];

// The single-product widgets take one product id rather than a query, so the
// demo page needs concrete ids: a simple one for the ajax button and the
// variable one for the form.
$simple_demo_id = get_posts(
	[
		'post_type'      => 'product',
		'title'          => 'RawTest Canvas Tote',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'post_status'    => 'any',
	]
);
$simple_demo_id = $simple_demo_id ? (int) $simple_demo_id[0] : 0;

// ---------------------------------------------------------------------------
// Upsells and cross-sells on the demo product
//
// Both are plain id lists on the product, and nothing else in the fixtures sets
// them — so without this the Related Products widget has only its `related`
// relation to show, and the other two look broken rather than empty.
// ---------------------------------------------------------------------------
if ( $simple_demo_id ) {
	$rawtest_others = get_posts(
		[
			'post_type'      => 'product',
			'post__not_in'   => [ $simple_demo_id ],
			'posts_per_page' => 5,
			'fields'         => 'ids',
			'post_status'    => 'publish',
			's'              => 'RawTest',
		]
	);

	if ( count( $rawtest_others ) >= 4 ) {
		$demo_product = wc_get_product( $simple_demo_id );

		if ( $demo_product ) {
			$want_up    = array_map( 'intval', array_slice( $rawtest_others, 0, 2 ) );
			$want_cross = array_map( 'intval', array_slice( $rawtest_others, 2, 2 ) );

			if ( $want_up !== array_map( 'intval', (array) $demo_product->get_upsell_ids() )
				|| $want_cross !== array_map( 'intval', (array) $demo_product->get_cross_sell_ids() ) ) {
				$demo_product->set_upsell_ids( $want_up );
				$demo_product->set_cross_sell_ids( $want_cross );
				$demo_product->save();
				echo "demo relations: upsells and cross-sells set\n";
			}
		}
	}
}

// ---------------------------------------------------------------------------
// Extra reviews on the demo product
//
// Every RawTest product gets one review above, which is enough for a star
// rating but makes the Reviews widget's per-star breakdown a single bar. The
// product the single-product widgets point at gets a spread instead.
//
// Idempotent by author name rather than by count, so re-running does not pile
// up duplicates — and so it works on a site where the products already exist,
// which is the case `dev.sh fixtures` is normally run against.
// ---------------------------------------------------------------------------
$demo_reviews = [
	[ 'author' => 'RawTest Reviewer A', 'rating' => 5, 'text' => 'Exactly what I wanted. Sturdy and the right size.' ],
	[ 'author' => 'RawTest Reviewer B', 'rating' => 5, 'text' => 'Second one I have bought. No complaints.' ],
	[ 'author' => 'RawTest Reviewer C', 'rating' => 3, 'text' => 'Fine, though the strap is shorter than I expected.' ],
	[ 'author' => 'RawTest Reviewer D', 'rating' => 1, 'text' => 'Arrived damaged. Support sorted it out, but still.' ],
];

$reviews_added = 0;

// A missing demo product would make every insert below land on post 0.
foreach ( $simple_demo_id ? $demo_reviews : [] as $r ) {
	$already = get_comments(
		[
			'post_id' => $simple_demo_id,
			'author_email' => sanitize_title( $r['author'] ) . '@example.com',
			'number'  => 1,
			'count'   => true,
			'status'  => 'approve',
		]
	);

	if ( $already ) {
		continue;
	}

	$comment = wp_insert_comment(
		[
			'comment_post_ID'      => $simple_demo_id,
			'comment_author'       => $r['author'],
			'comment_author_email' => sanitize_title( $r['author'] ) . '@example.com',
			'comment_content'      => $r['text'],
			'comment_approved'     => 1,
			'comment_type'         => 'review',
		]
	);

	if ( $comment ) {
		add_comment_meta( $comment, 'rating', $r['rating'] );
		$reviews_added++;
	}
}

if ( $reviews_added ) {
	// The average and the per-star counts live in product meta, written by
	// these two calls rather than by the comment insert.
	WC_Comments::get_rating_counts_for_product( wc_get_product( $simple_demo_id ) );
	WC_Comments::get_average_rating_for_product( wc_get_product( $simple_demo_id ) );
}

echo "demo reviews: {$reviews_added} added\n";

$single_widgets = [
	[
		'raw-addons-product-add-to-cart',
		[
			'product_source' => 'manual',
			'product_id'     => (string) $simple_demo_id,
			'mode'           => 'button',
			'show_quantity'  => 'yes',
			'qty_steppers'   => 'yes',
			'qty_default'    => 1,
			'show_price'     => 'yes',
			'price_position' => 'inline',
			'align'          => 'flex-start',
		],
	],
	[
		'raw-addons-product-add-to-cart',
		[
			'product_source' => 'manual',
			'product_id'     => (string) $simple_demo_id,
			'mode'           => 'button',
			'button_text'    => 'Buy it now',
			'align'          => 'center',
		],
	],
	[
		'raw-addons-product-add-to-cart',
		[
			'product_source' => 'manual',
			'product_id'     => (string) $variable_id,
			'mode'           => 'form',
			'show_price'     => 'yes',
			'price_position' => 'above',
			'align'          => 'flex-start',
		],
	],
	// The mini cart takes no product — it reads the session cart. Put it first
	// on the page so the count is visible while adding from the widgets below.
	[
		'raw-addons-mini-cart',
		[
			'show_icon'      => 'yes',
			'show_count'     => 'yes',
			'count_style'    => 'badge',
			'show_label'     => 'yes',
			'label_text'     => 'Cart',
			'show_subtotal'  => 'yes',
			'click_action'   => 'dropdown',
			'open_on_add'    => 'yes',
			'panel_position' => 'left',
			'align'          => 'flex-start',
		],
	],
	// A floating side cart, so the drawer is reachable from anywhere on the
	// demo page while products are being added further down.
	[
		'raw-addons-side-cart',
		[
			'toggle_display'   => 'floating',
			'float_side'       => 'right',
			'show_icon'        => 'yes',
			'show_count'       => 'yes',
			'count_style'      => 'badge',
			'show_label'       => '',
			'show_subtotal'    => '',
			'drawer_side'      => 'right',
			'drawer_title'     => 'Your Cart',
			'show_overlay'     => 'yes',
			'close_on_overlay' => 'yes',
			'open_on_add'      => 'yes',
			'lock_scroll'      => 'yes',
		],
	],
];

// The filter widget renders its own results, so it takes the product query and
// card settings the grid widgets use — but not the grid-only layout keys.
// The standalone quick-view trigger. The card buttons above open the same
// modal, so the demo page covers both routes into it.
$quick_view_widgets = [
	[
		'raw-addons-product-quick-view',
		[
			'product_source' => 'manual',
			'product_id'     => (string) $variable_id,
			'trigger_type'   => 'button',
			'trigger_text'   => 'Quick View this variable product',
			'align'          => 'flex-start',
		],
	],
];

// The wishlist page. The heart buttons on the grids above are what fill it.
// The compare table. The compare buttons on the grids above are what fill it.
$compare_widgets = [
	[
		'raw-addons-product-compare',
		[
			'show_image'       => 'yes',
			'show_title'       => 'yes',
			'show_price'       => 'yes',
			'show_rating'      => 'yes',
			'show_description' => 'yes',
			'show_stock'       => 'yes',
			'show_sku'         => 'yes',
			'show_categories'  => 'yes',
			'show_attributes'  => 'yes',
			'show_cart'        => 'yes',
			'show_remove'      => 'yes',
			'show_labels'      => 'yes',
			'show_clear'       => 'yes',
		],
	],
];

$wishlist_widgets = [
	[
		'raw-addons-wishlist',
		[
			'layout'          => 'layout-1',
			'columns'         => '4',
			'equal_height'    => 'yes',
			'limit'           => 24,
			'show_heading'    => 'yes',
			'show_clear'      => 'yes',
			'empty_text'      => 'Your wishlist is empty — try the hearts on the grids above.',
			'empty_link_text' => 'Browse the shop',
			'show_image'      => 'yes',
			'image_size'      => 'woocommerce_thumbnail',
			'show_title'      => 'yes',
			'title_tag'       => 'h3',
			'show_price'      => 'yes',
			'show_cart'       => 'yes',
			'cart_position'   => 'content',
		],
	],
];

// The cart page reads the session cart rather than a query, so it takes no
// product settings — but it *does* need something in the cart to be worth
// looking at. Add a product from one of the widgets above first; the demo page
// puts this last for exactly that reason.
$cart_page_widgets = [
	[
		'raw-addons-cart-page',
		[
			'layout'             => 'columns',
			'sticky_totals'      => 'yes',
			'show_notices'       => 'yes',
			'show_coupon'        => 'yes',
			'show_shipping_calc' => 'yes',
			'show_update_button' => 'yes',
			'auto_update'        => 'yes',
			'keep_on_page'       => 'yes',
			'show_cross_sells'   => 'yes',
		],
	],
	[
		'raw-addons-cart-page',
		[
			'layout'             => 'stacked',
			'show_notices'       => '',
			'show_coupon'        => '',
			'show_shipping_calc' => '',
			'show_update_button' => '',
			'auto_update'        => 'yes',
			'keep_on_page'       => '',
			'show_cross_sells'   => '',
			'empty_text'         => 'Nothing in the cart yet.',
			'return_text'        => 'Back to the shop',
		],
	],
];

// The checkout belongs on the page WooCommerce is configured to use, not on a
// demo page — the order-pay and order-received endpoints only resolve there,
// and the widget says so in the editor. It is on the demo page anyway so the
// layouts and styling can be eyeballed; expect that editor notice above it.
$checkout_widgets = [
	[
		'raw-addons-checkout',
		[
			'layout'              => 'columns',
			'wpage_sticky'        => 'yes',
			'show_notices'        => 'yes',
			'show_login'          => 'yes',
			'show_coupon'         => 'yes',
			'show_order_notes'    => 'yes',
			'show_review_heading' => 'yes',
			'show_thumbnails'     => 'yes',
		],
	],
	[
		'raw-addons-checkout',
		[
			'layout'              => 'stacked',
			'show_notices'        => 'yes',
			'show_login'          => '',
			'show_coupon'         => '',
			'show_order_notes'    => '',
			'show_review_heading' => '',
			'show_thumbnails'     => '',
			'place_order_text'    => 'Pay now',
		],
	],
];

// My account needs a logged-in user to show anything but the login form, and
// wp-cli has none — so headlessly this renders the editor notice like the other
// two page stylers. On the demo page, signed in as an admin, it shows the real
// account screen.
$account_widgets = [
	[
		'raw-addons-my-account',
		[
			'layout'         => 'columns',
			'nav_position'   => 'left',
			'wpage_sticky'   => 'yes',
			'show_nav'       => 'yes',
			'show_notices'   => 'yes',
			'show_register'  => 'yes',
			'editor_preview' => 'auto',
		],
	],
	[
		'raw-addons-my-account',
		[
			'layout'         => 'tabs',
			'tabs_align'     => 'stretch',
			'show_nav'       => 'yes',
			'hide_endpoints' => [ 'downloads', 'payment-methods' ],
			'show_notices'   => 'yes',
			'show_register'  => '',
			'editor_preview' => 'auto',
		],
	],
];

// Product Data renders one product, so it goes in $single_widgets-style with an
// explicit id. Two configurations: WooCommerce's own order, and a rearranged
// one with the meta rows on — which is the whole point of the repeater.
$product_data_widgets = [
	[
		'raw-addons-product-data',
		[
			'product_source' => 'manual',
			'product_id'     => (string) $simple_demo_id,
			'title_tag'      => 'h2',
			'blocks'         => [
				[ '_id' => 'rpd1', 'block' => 'title' ],
				[ '_id' => 'rpd2', 'block' => 'price' ],
				[ '_id' => 'rpd3', 'block' => 'excerpt' ],
				[ '_id' => 'rpd4', 'block' => 'stock' ],
			],
		],
	],
	[
		'raw-addons-product-data',
		[
			'product_source' => 'manual',
			'product_id'     => (string) $simple_demo_id,
			'title_tag'      => 'h3',
			'title_link'     => 'yes',
			'excerpt_words'  => 12,
			'stock_format'   => 'no_amount',
			'blocks'         => [
				[ '_id' => 'rpe1', 'block' => 'price' ],
				[ '_id' => 'rpe2', 'block' => 'title' ],
				[ '_id' => 'rpe3', 'block' => 'stock' ],
				[ '_id' => 'rpe4', 'block' => 'sku', 'label' => 'Item code:' ],
				[ '_id' => 'rpe5', 'block' => 'categories' ],
				[ '_id' => 'rpe6', 'block' => 'tags' ],
				[ '_id' => 'rpe7', 'block' => 'excerpt' ],
			],
		],
	],
];

// Product Images against the demo product, which has a featured image plus
// three gallery images. Two configurations: thumbnails below with a square
// ratio, and a left-hand strip with zoom off.
$product_images_widgets = [
	[
		'raw-addons-product-images',
		[
			'product_source'  => 'manual',
			'product_id'      => (string) $simple_demo_id,
			'thumbs_position' => 'bottom',
			'thumbs_columns'  => 4,
			'image_ratio'     => '1/1',
			'enable_zoom'     => 'yes',
			'enable_lightbox' => 'yes',
			'variation_sync'  => 'yes',
		],
	],
	[
		'raw-addons-product-images',
		[
			'product_source'  => 'manual',
			'product_id'      => (string) $variable_id,
			'thumbs_position' => 'left',
			'image_ratio'     => '',
			'enable_zoom'     => '',
			'enable_lightbox' => 'yes',
			// Paired with the variable product's Add to Cart form higher up the
			// page, so choosing a size should swap the main image.
			'variation_sync'  => 'yes',
		],
	],
];

// Reviews against the demo product. `dev.sh fixtures` gives the RawTest
// products star ratings, so the summary and the breakdown have something to
// draw; whether the *form* appears depends on WooCommerce's "verified owner"
// setting and who is logged in.
$product_reviews_widgets = [
	[
		'raw-addons-product-reviews',
		[
			'product_source' => 'manual',
			'product_id'     => (string) $simple_demo_id,
			'show_summary'   => 'yes',
			'show_average'   => 'yes',
			'show_count'     => 'yes',
			'count_links'    => 'yes',
			'show_breakdown' => 'yes',
			'show_reviews'   => 'yes',
			'show_title'     => 'yes',
			'show_form'      => 'yes',
			'show_avatar'    => 'yes',
		],
	],
	[
		'raw-addons-product-reviews',
		[
			'product_source' => 'manual',
			'product_id'     => (string) $simple_demo_id,
			'show_summary'   => 'yes',
			'show_average'   => '',
			'show_count'     => 'yes',
			// Summary only, so the anchor would point at nothing.
			'count_links'    => '',
			'show_breakdown' => '',
			'show_reviews'   => '',
			'show_form'      => '',
		],
	],
];

// Product Tabs against the demo product. It has a description, attributes come
// from the variable product rather than this one, and reviews are open — so
// expect two tabs on the simple product and three on the variable one.
$product_tabs_widgets = [
	[
		'raw-addons-product-tabs',
		[
			'product_source'   => 'manual',
			'product_id'       => (string) $simple_demo_id,
			'layout'           => 'tabs',
			'tabs_align'       => 'flex-start',
			'mobile_accordion' => 'yes',
			'show_description' => 'yes',
			'show_additional_information' => 'yes',
			'show_reviews'     => 'yes',
		],
	],
	[
		'raw-addons-product-tabs',
		[
			'product_source'   => 'manual',
			'product_id'       => (string) $variable_id,
			'layout'           => 'vertical',
			'show_description' => 'yes',
			'show_additional_information' => 'yes',
			'show_reviews'     => 'yes',
			'title_description' => 'About this product',
		],
	],
	[
		'raw-addons-product-tabs',
		[
			'product_source'     => 'manual',
			'product_id'         => (string) $simple_demo_id,
			'layout'             => 'accordion',
			'accordion_multiple' => 'yes',
			'show_description'   => 'yes',
			'show_additional_information' => 'yes',
			'show_reviews'       => '',
		],
	],
];

// Related products. The RawTest products share categories, so `related` has
// something to find; upsells and cross-sells are set on the demo product below
// so those two paths are on screen as well.
$product_related_widgets = [
	[
		'raw-addons-product-related',
		[
			'product_source'   => 'manual',
			'product_id'       => (string) $simple_demo_id,
			'relation'         => 'related',
			'limit'            => 4,
			'orderby'          => 'default',
			'layout'           => 'layout-1',
			'columns'          => '4',
			'equal_height'     => 'yes',
			'heading_text'     => 'You might also like',
			'show_image'       => 'yes',
			'image_size'       => 'woocommerce_thumbnail',
			'show_title'       => 'yes',
			'title_tag'        => 'h3',
			'show_rating'      => 'yes',
			'show_price'       => 'yes',
			'show_cart'        => 'yes',
			'cart_position'    => 'content',
			'show_sale_badge'  => 'yes',
			'badge_type'       => 'percent',
		],
	],
	[
		'raw-addons-product-related',
		[
			'product_source'  => 'manual',
			'product_id'      => (string) $simple_demo_id,
			'relation'        => 'upsell',
			'limit'           => 3,
			'orderby'         => 'price',
			'order'           => 'ASC',
			'layout'          => 'layout-3',
			'columns'         => '3',
			'heading_text'    => 'Upgrade to',
			'hide_when_empty' => '',
			'show_image'      => 'yes',
			'show_title'      => 'yes',
			'show_price'      => 'yes',
		],
	],
];

// The Login Form needs no shop data at all — it is on the demo page so the two
// layouts can be eyeballed. Note that whoever opens the page is normally logged
// in as an admin, so both will show the signed-in message rather than the form
// unless the second one is told to show the form anyway.
$login_widgets = [
	[
		'raw-addons-login-form',
		[
			'form_layout'        => 'stacked',
			'show_labels'        => 'yes',
			'show_remember'      => 'yes',
			'show_lost_password' => 'yes',
			'show_register'      => 'yes',
			'use_ajax'           => 'yes',
			'redirect_type'      => 'same',
			'logged_in_action'   => 'message',
		],
	],
	[
		'raw-addons-login-form',
		[
			'form_layout'        => 'inline',
			'show_labels'        => '',
			'show_placeholders'  => 'yes',
			'show_remember'      => '',
			'show_lost_password' => 'yes',
			'show_register'      => '',
			'use_ajax'           => 'yes',
			// Shows the form even to a logged-in admin, which is the only way
			// to see it while editing the demo page.
			'logged_in_action'   => 'form',
		],
	],
];

// The Registration Form needs no shop data either. Note that registration has
// to be on in Settings → General for the form to appear at all on the frontend
// — with it off both of these show the "registration is closed" message, which
// is the correct behaviour rather than a broken widget. Whoever opens the page
// is normally a logged-in admin, so the second one is told to show the form
// anyway.
$registration_widgets = [
	[
		'raw-addons-registration-form',
		[
			'form_layout'      => 'stacked',
			'show_labels'      => 'yes',
			'show_password'    => 'yes',
			'auto_login'       => 'yes',
			'show_terms'       => 'yes',
			'show_login_link'  => 'yes',
			'use_ajax'         => 'yes',
			'redirect_type'    => 'same',
			'logged_in_action' => 'message',
		],
	],
	[
		'raw-addons-registration-form',
		[
			'form_layout'       => 'two-column',
			'show_labels'       => '',
			'show_placeholders' => 'yes',
			'show_first_name'   => 'yes',
			'show_last_name'    => 'yes',
			// No password field: WordPress emails a link instead, which is the
			// other half of this widget and the only way to see it.
			'show_password'     => '',
			'show_login_link'   => 'yes',
			'use_ajax'          => 'yes',
			'logged_in_action'  => 'form',
		],
	],
];

// The Password Reset Form needs no shop data either. Both configurations show
// the *request* form on the demo page: the reset half only appears for a
// request carrying a key that verifies, which means following a real link from
// a real email. The second one is set to the reset half for editing, which is
// how the "choose a new password" layout gets eyeballed at all.
$password_reset_widgets = [
	[
		'raw-addons-password-reset',
		[
			'editor_state'     => 'request',
			'show_labels'      => 'yes',
			'show_intro'       => 'yes',
			'link_target'      => 'this',
			'show_login_link'  => 'yes',
			'use_ajax'         => 'yes',
			'logged_in_action' => 'form',
		],
	],
	[
		'raw-addons-password-reset',
		[
			'editor_state'      => 'reset',
			'show_labels'       => '',
			'show_placeholders' => 'yes',
			'show_intro'        => 'yes',
			// WordPress's own wording, so the enumeration difference is visible
			// side by side with the widget above.
			'show_wp_errors'    => 'yes',
			'link_target'       => 'wp',
			'show_login_link'   => '',
			'use_ajax'          => 'yes',
			'logged_in_action'  => 'form',
		],
	],
];

// The Search Form needs nothing at all — no shop data, no account, no key. All
// three layouts are on the demo page because the two that hide their field
// cannot be told apart from a broken widget in a screenshot: click the icon.
$search_widgets = [
	[
		'raw-addons-search-form',
		[
			'layout'          => 'classic',
			'button_type'     => 'both',
			'button_position' => 'outside',
			'show_label'      => 'yes',
			'placeholder'     => 'Search the site…',
		],
	],
	[
		'raw-addons-search-form',
		[
			'layout'          => 'classic',
			'button_type'     => 'icon',
			'button_position' => 'inside',
			'placeholder'     => 'Search products…',
			// Narrowed to products, which is the case worth eyeballing: the
			// results page should come back with products only.
			'post_types'      => [ 'product' ],
		],
	],
	[
		'raw-addons-search-form',
		[
			'layout'           => 'expand',
			'expand_direction' => 'left',
			'button_type'      => 'none',
			'form_align'       => 'flex-end',
		],
	],
	[
		'raw-addons-search-form',
		[
			'layout'        => 'overlay',
			'button_type'   => 'icon',
			'overlay_title' => 'What are you looking for?',
			'overlay_lock'  => 'yes',
			'form_align'    => 'center',
		],
	],
];

// The Nav Menu needs a menu, which is the one thing fixtures cannot assume —
// `menu` is left unset so the widget falls back to its own default (the first
// menu the site has) rather than naming a slug that may not exist here. With no
// menus at all both of these render the editor notice, which is correct.
$nav_menu_widgets = [
	[
		'raw-addons-nav-menu',
		[
			'layout'       => 'horizontal',
			'align'        => 'flex-start',
			'show_arrow'   => 'yes',
			'submenu_open' => 'hover',
			'aria_label'   => 'RawTest main',
		],
	],
	[
		'raw-addons-nav-menu',
		[
			'layout'       => 'vertical',
			'show_arrow'   => 'yes',
			// The arrow-only mode, which is the one worth clicking: hover must
			// not be what opens a submenu here.
			'submenu_open' => 'click',
			'aria_label'   => 'RawTest sidebar',
			// Forced collapsed on every device, so the toggle and its panel can
			// be exercised on a desktop browser without resizing the window.
			'collapse'     => 'yes',
		],
	],
];

// The Mobile Menu needs the same menu the Nav Menu above needs, and the same
// caveat applies: `menu` is left unset so the widget falls back to the first
// menu the site has. Both drawers are on the page so left and right can be
// opened side by side — and so two of them can be opened in turn, which is the
// case the derived scroll lock exists for.
$mobile_menu_widgets = [
	[
		'raw-addons-mobile-menu',
		[
			'drawer_side'  => 'left',
			'drawer_title' => 'RawTest menu',
			'show_overlay' => 'yes',
			'scroll_lock'  => 'yes',
			'show_arrow'   => 'yes',
			'aria_label'   => 'RawTest drawer left',
		],
	],
	[
		'raw-addons-mobile-menu',
		[
			'drawer_side'   => 'right',
			// No scrim and no lock, which is the combination worth eyeballing:
			// the page behind should still scroll and still be visible.
			'show_overlay'  => '',
			'scroll_lock'   => '',
			'toggle_text'   => 'Menu',
			'toggle_align'  => 'flex-end',
			'aria_label'    => 'RawTest drawer right',
		],
	],
];

// The Site Logo needs nothing but WordPress. Whether a logo is set is the one
// thing fixtures cannot assume, so all three configurations show *something*
// either way: with no logo, each falls back to the site title.
$site_logo_widgets = [
	[
		'raw-addons-site-logo',
		[
			// The default case: core's get_custom_logo(), unmodified.
			'logo_source'  => 'site',
			'link_to'      => 'home',
			'show_title'   => 'yes',
			'show_tagline' => 'yes',
		],
	],
	[
		'raw-addons-site-logo',
		[
			// Unlinked, text below, centred — the rebuilt span.custom-logo-link.
			'logo_source'     => 'site',
			'link_to'         => 'none',
			'show_tagline'    => 'yes',
			'text_position'   => 'below',
			'logo_align'      => 'center',
			'logo_max_height' => [ 'unit' => 'px', 'size' => 48 ],
		],
	],
	[
		'raw-addons-site-logo',
		[
			// A custom external link with the title beside it: the title link
			// should be out of the tab order (tab once, not twice) and `rel`
			// should read "noopener nofollow".
			'logo_source' => 'site',
			'link_to'     => 'custom',
			'link_url'    => [ 'url' => 'https://wordpress.org/', 'is_external' => 'on', 'nofollow' => 'on' ],
			'show_title'  => 'yes',
			'title_tag'   => 'h2',
		],
	],
];

// The Post Title needs nothing but a post. `current` on the demo page is the
// demo page's own title ("RawTest Product Widgets"); the chosen-post one points
// at the tote, linked, so the link and hover colour have something to show.
// The Post Content widget needs a post that is *not* the demo page — the demo
// page is the widget's own document, so `current` there is the recursion case
// (nothing on the site, placeholder text in the editor). A classic block post
// with a page break gives the manual source paragraphs, a heading, a list, a
// quote, a button block (whose colour the Links controls must leave alone) and
// page links.
$classic_post = get_page_by_path( 'rawtest-classic-post', OBJECT, 'post' );
$classic_id   = $classic_post ? $classic_post->ID : wp_insert_post(
	[
		'post_title'   => 'RawTest Classic Post',
		'post_name'    => 'rawtest-classic-post',
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_content' => implode(
			"\n\n",
			[
				'<!-- wp:paragraph --><p>The first paragraph of a post rendered by the Post Content widget, with <a href="https://wordpress.org/">a text link</a> in it.</p><!-- /wp:paragraph -->',
				'<!-- wp:heading --><h2 class="wp-block-heading">A heading in the content</h2><!-- /wp:heading -->',
				'<!-- wp:list --><ul class="wp-block-list"><li>A list item</li><li>Another list item</li></ul><!-- /wp:list -->',
				'<!-- wp:quote --><blockquote class="wp-block-quote"><p>A quotation.</p></blockquote><!-- /wp:quote -->',
				'<!-- wp:buttons --><div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://wordpress.org/">A button block</a></div></div><!-- /wp:buttons -->',
				'<!-- wp:nextpage --><!--nextpage--><!-- /wp:nextpage -->',
				'<!-- wp:paragraph --><p>The second page of the post.</p><!-- /wp:paragraph -->',
			]
		),
	]
);

$post_content_widgets = [
	[
		'raw-addons-post-content',
		[
			// The demo page's own content: nothing on the site, placeholder
			// text in the editor.
			'post_source' => 'current',
		],
	],
	[
		'raw-addons-post-content',
		[
			'post_source'   => 'manual',
			'post_id'       => (string) $classic_id,
			'link_color'    => '#b32d2e',
			'heading_color' => '#1d4ed8',
		],
	],
];

// ---------------------------------------------------------------------------
// Post Excerpt
//
// The widget has two paths and they are shortened in different places, so the
// demo page needs one post of each: the classic post above has content and no
// excerpt of its own (WordPress builds one), and this one has a hand-written
// excerpt long enough for a Length to visibly cut it.
$excerpt_post = get_page_by_path( 'rawtest-excerpt-post', OBJECT, 'post' );
$excerpt_id   = $excerpt_post ? $excerpt_post->ID : wp_insert_post(
	[
		'post_title'   => 'RawTest Excerpt Post',
		'post_name'    => 'rawtest-excerpt-post',
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_excerpt' => 'A hand-written excerpt, set in the post editor rather than built from the content, and deliberately long enough that a Length of ten words has something to cut off the end of it.',
		'post_content' => '<!-- wp:paragraph --><p>The content of a post that also has an excerpt of its own. WordPress never builds an excerpt from this, which is why the Length control has to shorten the excerpt itself here.</p><!-- /wp:paragraph -->',
	]
);

$post_excerpt_widgets = [
	[
		'raw-addons-post-excerpt',
		[
			// Built from the content: the native path, where Length is the
			// `excerpt_length` filter.
			'post_source'    => 'manual',
			'post_id'        => (string) $classic_id,
			'excerpt_length' => 20,
			'excerpt_more'   => '…',
			'more_link_to'   => 'post',
			'more_position'  => 'inline',
		],
	],
	[
		'raw-addons-post-excerpt',
		[
			// Hand-written: WordPress leaves it alone, so the widget trims it.
			// Ten words, so the ending must appear.
			'post_source'    => 'manual',
			'post_id'        => (string) $excerpt_id,
			'excerpt_length' => 10,
			'excerpt_more'   => ' [more]',
			'more_link_to'   => 'post',
			'more_position'  => 'block',
			'more_text'      => 'Continue reading',
			'more_color'     => '#b32d2e',
		],
	],
	[
		'raw-addons-post-excerpt',
		[
			// No Length at all, so the excerpt arrives whole and WordPress owns
			// the ending; no link. The demo page has no excerpt of its own, so
			// on the site this one renders nothing and the editor says why.
			'post_source'   => 'current',
			'excerpt_align' => 'center',
		],
	],
];

// ---------------------------------------------------------------------------
// Featured Image
//
// The classic post gets a featured image with a caption on the attachment, so
// the caption control has something to show; the excerpt post deliberately gets
// none, so the fallback path is on the page too.
if ( ! get_post_thumbnail_id( $classic_id ) ) {
	set_post_thumbnail( $classic_id, $images[0] );
}

if ( '' === (string) get_post_field( 'post_excerpt', $images[0] ) ) {
	wp_update_post(
		[
			'ID'           => $images[0],
			'post_excerpt' => 'A caption on the attachment, with <a href="https://wordpress.org/">a link</a> in it.',
		]
	);
}

$featured_image_widgets = [
	[
		'raw-addons-featured-image',
		[
			// The plain case: the post's own image, unlinked, original ratio.
			'post_source' => 'manual',
			'post_id'     => (string) $classic_id,
		],
	],
	[
		'raw-addons-featured-image',
		[
			// Cropped, captioned, linked to the file, and zoomed on hover —
			// the frame should clip the zoom inside the rounded corners.
			'post_source'       => 'manual',
			'post_id'           => (string) $classic_id,
			'image_ratio'       => 'wide',
			'image_fit'         => 'cover',
			'show_caption'      => 'yes',
			'link_to'           => 'media',
			'image_align'       => 'center',
			'image_width'       => [ 'unit' => '%', 'size' => 60 ],
			'image_radius'      => [ 'unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'isLinked' => true ],
			'image_scale_hover' => [ 'size' => 1.08 ],
		],
	],
	[
		'raw-addons-featured-image',
		[
			// No featured image on this post, so the fallback stands in — the
			// frame should carry `is-fallback`.
			'post_source'    => 'manual',
			'post_id'        => (string) $excerpt_id,
			'fallback'       => 'image',
			'fallback_image' => [ 'id' => $images[3], 'url' => wp_get_attachment_url( $images[3] ) ],
			'link_to'        => 'post',
			'show_caption'   => 'yes',
			'caption_source' => 'custom',
			'caption_text'   => 'A typed caption, because the fallback image has none of its own.',
		],
	],
];

// ---------------------------------------------------------------------------
// Post Meta
//
// The classic post needs something for every item type to find: a category, a
// tag and a custom field. The demo then shows the three interesting cases —
// the full byline, a stacked one with icons, and one whose first configured
// item is empty, which is where a dangling separator would show up.
wp_set_post_terms( $classic_id, [ 'RawTest Category' ], 'category', true );
wp_set_post_terms( $classic_id, [ 'rawtest-tag', 'second-tag' ], 'post_tag', true );
update_post_meta( $classic_id, 'rawtest_subtitle', 'A subtitle, stored in a custom field' );
update_post_meta( $classic_id, '_rawtest_private', 'Never shown: the key is protected' );

$post_meta_widgets = [
	[
		'raw-addons-post-meta',
		[
			// The default byline, linked.
			'post_source' => 'manual',
			'post_id'     => (string) $classic_id,
			'meta_items'  => [
				[ '_id' => 'rpm1', 'item_type' => 'author', 'item_prefix' => 'By', 'item_link' => 'yes' ],
				[ '_id' => 'rpm2', 'item_type' => 'date', 'date_format' => 'default', 'item_link' => 'yes' ],
				[ '_id' => 'rpm3', 'item_type' => 'comments', 'item_link' => 'yes' ],
				[ '_id' => 'rpm4', 'item_type' => 'terms', 'terms_taxonomy' => 'category', 'item_link' => 'yes' ],
			],
		],
	],
	[
		'raw-addons-post-meta',
		[
			// Stacked, centred, with icons and no separator — and a relative
			// date, which is the branch that does not go through the site's
			// Date Format setting at all.
			'post_source'    => 'manual',
			'post_id'        => (string) $classic_id,
			'layout'         => 'stacked',
			'align'          => 'center',
			'separator_text' => '',
			'meta_items'     => [
				[ '_id' => 'rpm5', 'item_type' => 'date', 'date_format' => 'human', 'item_icon' => [ 'value' => 'fas fa-clock', 'library' => 'fa-solid' ] ],
				[ '_id' => 'rpm6', 'item_type' => 'modified', 'date_format' => 'custom', 'date_custom' => 'j M Y, H:i', 'item_prefix' => 'Updated' ],
				[ '_id' => 'rpm7', 'item_type' => 'custom', 'meta_key' => 'rawtest_subtitle', 'item_icon' => [ 'value' => 'fas fa-quote-left', 'library' => 'fa-solid' ] ],
			],
		],
	],
	[
		'raw-addons-post-meta',
		[
			// The empty-item case: this post has no tags and the protected key
			// is refused, so the line has to start with the author and no
			// leading bullet.
			'post_source'    => 'manual',
			'post_id'        => (string) $excerpt_id,
			'separator_text' => '—',
			'meta_items'     => [
				[ '_id' => 'rpm8', 'item_type' => 'terms', 'terms_taxonomy' => 'post_tag', 'item_prefix' => 'Tagged' ],
				[ '_id' => 'rpm9', 'item_type' => 'custom', 'meta_key' => '_rawtest_private' ],
				[ '_id' => 'rpma', 'item_type' => 'author', 'item_prefix' => 'By', 'item_link' => 'yes' ],
				[ '_id' => 'rpmb', 'item_type' => 'time' ],
			],
		],
	],
];

// ---------------------------------------------------------------------------
// Author Box
//
// The demo user is whoever wrote the classic post — normally the admin, who
// has no biographical info and no website out of the box, so the widget would
// show a name and nothing else. These fill the profile in. `rawtest_twitter`
// and `rawtest_site` are plain user meta and are *not* registered contact
// methods, which is the point: the widget reads a key, not a registry.
$demo_author_id = (int) get_post_field( 'post_author', $classic_id );

if ( $demo_author_id ) {
	wp_update_user(
		[
			'ID'          => $demo_author_id,
			'description' => "Writes about the things this plugin is tested with.\n\nSecond paragraph, so the Author Box has two to lay out.",
			'user_url'    => 'https://example.com/',
		]
	);
	update_user_meta( $demo_author_id, 'rawtest_twitter', 'rawtesthandle' );
	update_user_meta( $demo_author_id, 'rawtest_site', 'https://example.org/profile' );
	// Refused by AuthorFns::field(): the key is protected.
	update_user_meta( $demo_author_id, '_rawtest_hidden', 'Never shown' );
}

$author_box_widgets = [
	[
		'raw-addons-author-box',
		[
			// The default: avatar beside the name, bio, everything linked.
			'author_source' => 'post',
		],
	],
	[
		'raw-addons-author-box',
		[
			// Everything on, avatar above, centred — and both kinds of profile
			// link: one stored as a handle with a URL pattern, one stored as a
			// full URL with no pattern at all.
			'author_source' => 'manual',
			'author_id'     => (string) $demo_author_id,
			'layout'        => 'top',
			'align'         => 'center',
			'name_tag'      => 'h3',
			'show_count'    => 'yes',
			'show_website'  => 'yes',
			'avatar_size'   => 120,
			'profile_links' => [
				[
					'_id'         => 'rab1',
					'field_key'   => 'rawtest_twitter',
					'url_pattern' => 'https://x.com/%s',
					'item_icon'   => [ 'value' => 'fab fa-twitter', 'library' => 'fa-brands' ],
					'item_label'  => 'On X',
				],
				[
					'_id'        => 'rab2',
					'field_key'  => 'rawtest_site',
					'item_icon'  => [ 'value' => 'fas fa-globe', 'library' => 'fa-solid' ],
					'item_label' => 'Profile',
					'show_label' => 'yes',
				],
				[
					// Protected: this row must disappear, icon and all.
					'_id'       => 'rab3',
					'field_key' => '_rawtest_hidden',
					'item_icon' => [ 'value' => 'fas fa-lock', 'library' => 'fa-solid' ],
				],
				[
					// A handle with no pattern: dropped rather than linked to
					// nowhere.
					'_id'       => 'rab4',
					'field_key' => 'rawtest_twitter',
					'item_icon' => [ 'value' => 'fas fa-at', 'library' => 'fa-solid' ],
				],
			],
		],
	],
	[
		'raw-addons-author-box',
		[
			// No name: the avatar link has to pick the accessible name up, and
			// the count wording is the user's own.
			'author_source' => 'manual',
			'author_id'     => (string) $demo_author_id,
			'layout'        => 'end',
			'show_name'     => '',
			'show_bio'      => '',
			'show_count'    => 'yes',
			'count_label'   => '%s articles here',
		],
	],
];

// ---------------------------------------------------------------------------
// Post Comments
//
// The classic post needs comments to show, including a threaded reply — a flat
// list never exercises the walker's <ol class="children">. Inserted only when
// the post has none, so re-running fixtures does not pile up duplicates.
if ( 0 === (int) get_comments_number( $classic_id ) ) {
	$rawtest_parent = wp_insert_comment(
		[
			'comment_post_ID'      => $classic_id,
			'comment_author'       => 'RawTest Ada',
			'comment_author_email' => 'ada@rawtest.test',
			'comment_author_url'   => 'https://example.com/',
			'comment_content'      => 'A first comment, long enough to wrap onto a second line so the spacing controls have something to act on.',
			'comment_approved'     => 1,
		]
	);

	if ( $rawtest_parent ) {
		wp_insert_comment(
			[
				'comment_post_ID'      => $classic_id,
				'comment_parent'       => $rawtest_parent,
				'comment_author'       => 'RawTest Bob',
				'comment_author_email' => 'bob@rawtest.test',
				'comment_content'      => 'A threaded reply, which is the only way to see the indent control work.',
				'comment_approved'     => 1,
			]
		);
	}

	wp_insert_comment(
		[
			'comment_post_ID'      => $classic_id,
			'comment_author'       => 'RawTest Carol',
			'comment_author_email' => 'carol@rawtest.test',
			'comment_content'      => 'A second top-level comment.',
			'comment_approved'     => 1,
		]
	);
}

// The excerpt post is the closed case: comments already on it, none accepted.
wp_update_post( [ 'ID' => $excerpt_id, 'comment_status' => 'closed' ] );

if ( 0 === (int) get_comments_number( $excerpt_id ) ) {
	wp_insert_comment(
		[
			'comment_post_ID'      => $excerpt_id,
			'comment_author'       => 'RawTest Dave',
			'comment_author_email' => 'dave@rawtest.test',
			'comment_content'      => 'Said before the door was closed.',
			'comment_approved'     => 1,
		]
	);
}

$post_comments_widgets = [
	[
		'raw-addons-post-comments',
		[
			// The default: this widget's own layout, everything on.
			'post_source' => 'manual',
			'post_id'     => (string) $classic_id,
		],
	],
	[
		'raw-addons-post-comments',
		[
			// The closed case — the notice shows, the form does not.
			'post_source'  => 'manual',
			'post_id'      => (string) $excerpt_id,
			'title_label'  => '%s replies so far',
			'title_tag'    => 'h4',
			'avatar_size'  => 0,
			'closed_text'  => 'This discussion is over.',
		],
	],
	[
		'raw-addons-post-comments',
		[
			// The theme's own template, which ignores every setting above it.
			'post_source'     => 'manual',
			'post_id'         => (string) $classic_id,
			'comments_source' => 'theme',
		],
	],
];

$post_title_widgets = [
	[
		'raw-addons-post-title',
		[
			// The default case: the current post, h1, unlinked.
			'post_source' => 'current',
		],
	],
	[
		'raw-addons-post-title',
		[
			'post_source' => 'manual',
			'post_id'     => (string) $simple_demo_id,
			'title_tag'   => 'h3',
			'link_to'     => 'post',
			'title_align' => 'center',
		],
	],
	[
		'raw-addons-post-title',
		[
			// `rel` should read "noopener nofollow".
			'post_source' => 'current',
			'title_tag'   => 'h2',
			'link_to'     => 'custom',
			'link_url'    => [ 'url' => 'https://wordpress.org/', 'is_external' => 'on', 'nofollow' => 'on' ],
		],
	],
];

$filter_widgets = [
	[
		'raw-addons-product-filters',
		[
			'filter_position'    => 'left',
			'columns'            => '3',
			'layout'             => 'layout-1',
			'equal_height'       => 'yes',
			'limit'              => 6,
			'source'             => 'latest',
			'show_pagination'    => 'yes',
			'show_search'        => 'yes',
			'show_categories'    => 'yes',
			'category_style'     => 'checkbox',
			'show_price_filter'  => 'yes',
			'show_rating_filter' => 'yes',
			'show_status_filter' => 'yes',
			'show_sort'          => 'yes',
			'show_count'         => 'yes',
			'show_reset'         => 'yes',
			'show_image'         => 'yes',
			'image_size'         => 'woocommerce_thumbnail',
			'show_title'         => 'yes',
			'title_tag'          => 'h3',
			'show_rating'        => 'yes',
			'show_price'         => 'yes',
			'show_cart'          => 'yes',
			'cart_position'      => 'content',
			'show_sale_badge'    => 'yes',
			'badge_type'         => 'percent',
			'show_stock_badge'   => 'yes',
		],
	],
];

$registered = \Elementor\Plugin::$instance->widgets_manager->get_widget_types();
$elements   = [];
$skipped    = [];

$queue = [];
foreach ( $widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, array_merge( $common, $settings ) ];
}
foreach ( $cat_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, array_merge( $cat_common, $settings ) ];
}
// No shared base settings — these widgets render one product, so every control
// they have is already in the entry above.
foreach ( $single_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $filter_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $quick_view_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $wishlist_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $compare_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $cart_page_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $checkout_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $account_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $product_data_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $product_images_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $product_reviews_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $product_tabs_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $product_related_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $login_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $registration_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $password_reset_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $search_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $nav_menu_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $mobile_menu_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $site_logo_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $post_title_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $post_content_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $post_excerpt_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $featured_image_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $post_meta_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $author_box_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}
foreach ( $post_comments_widgets as [ $type, $settings ] ) {
	$queue[] = [ $type, $settings ];
}

foreach ( $queue as $n => [ $type, $settings ] ) {
	if ( ! isset( $registered[ $type ] ) ) {
		$skipped[] = $type;
		continue;
	}

	$elements[] = [
		'id'         => 'rwtw' . $n,
		'elType'     => 'widget',
		'widgetType' => $type,
		'elements'   => [],
		'settings'   => $settings,
	];
}

$data = [
	[
		'id'       => 'rwtc1',
		'elType'   => 'container',
		'isInner'  => false,
		'settings' => [],
		'elements' => $elements,
	],
];

$page = get_page_by_path( 'rawtest-product-widgets', OBJECT, 'page' );
$id   = $page ? $page->ID : wp_insert_post(
	[
		'post_title'  => 'RawTest Product Widgets',
		'post_name'   => 'rawtest-product-widgets',
		'post_type'   => 'page',
		'post_status' => 'publish',
	]
);

update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
update_post_meta( $id, '_elementor_edit_mode', 'builder' );
update_post_meta( $id, '_elementor_template_type', 'wp-page' );
update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );

\Elementor\Plugin::$instance->files_manager->clear_cache();

if ( $skipped ) {
	echo 'skipped (not registered): ' . implode( ', ', $skipped ) . "\n";
}

echo "demo page: " . get_permalink( $id ) . "\n";
echo "editor   : " . admin_url( "post.php?post={$id}&action=elementor" ) . "\n";
