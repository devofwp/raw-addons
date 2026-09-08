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
	[ 'name' => 'RawTest Canvas Tote',   'price' => '35',  'sale' => '',    'stock' => true,  'img' => 1, 'gal' => [ 2 ], 'cat' => 0, 'rating' => 4 ],
	[ 'name' => 'RawTest Trail Boots',   'price' => '145', 'sale' => '119', 'stock' => true,  'img' => 2, 'gal' => [],    'cat' => 1, 'rating' => 3 ],
	[ 'name' => 'RawTest Field Cap',     'price' => '28',  'sale' => '',    'stock' => false, 'img' => 3, 'gal' => [],    'cat' => 0, 'rating' => 2 ],
	[ 'name' => 'RawTest Alloy Bottle',  'price' => '22',  'sale' => '',    'stock' => true,  'img' => 0, 'gal' => [ 3 ], 'cat' => 1, 'rating' => 0 ],
	[ 'name' => 'RawTest Wool Scarf',    'price' => '54',  'sale' => '',    'stock' => true,  'img' => 1, 'gal' => [],    'cat' => 0, 'rating' => 0 ],
	[ 'name' => 'RawTest Leather Belt',  'price' => '48',  'sale' => '39',  'stock' => true,  'img' => 2, 'gal' => [ 0 ], 'cat' => 1, 'rating' => 0 ],
	[ 'name' => 'RawTest Merino Socks',  'price' => '18',  'sale' => '',    'stock' => true,  'img' => 3, 'gal' => [],    'cat' => 0, 'rating' => 0 ],
];

$created = 0;
$found   = 0;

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

echo "products: {$created} created, {$found} already present\n";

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
