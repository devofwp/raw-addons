<?php
/**
 * Demo content: site options, media, authors, blog posts and a small shop.
 * Idempotent — posts/products are matched by slug and updated in place.
 *
 *   features/demo-site/wpt eval-file features/demo-site/seed.php
 */

require __DIR__ . '/lib.php';

/* ---------- site ---------- */
update_option( 'blogname', 'Raw Addons' );
update_option( 'blogdescription', 'Elementor widgets that ship finished pages.' );
update_option( 'posts_per_page', 9 );
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'timezone_string', 'UTC' );
flush_rewrite_rules();

/* ---------- media ---------- */
foreach ( glob( RD_DIR . '/assets/{art,products,photos}/*.{png,jpg}', GLOB_BRACE ) as $file ) {
	$rel = str_replace( RD_DIR . '/assets/', '', $file );
	rd_media( $rel, ucwords( str_replace( [ '-', '_' ], ' ', pathinfo( $file, PATHINFO_FILENAME ) ) ) );
}
$art   = array_combine( array_map( fn( $id ) => pathinfo( get_post_meta( $id, '_rd_src', true ), PATHINFO_FILENAME ), rd_pool( 'art' ) ), rd_pool( 'art' ) );
$prod  = array_combine( array_map( fn( $id ) => pathinfo( get_post_meta( $id, '_rd_src', true ), PATHINFO_FILENAME ), rd_pool( 'products' ) ), rd_pool( 'products' ) );
$faces = rd_portraits();
echo 'media: ' . count( $art ) . ' art, ' . count( $prod ) . ' products, ' . count( $faces ) . " portraits\n";

/* ---------- authors ---------- */
$authors = [
	'maya'  => [ 'Maya Okafor', 'Product Designer', 'Maya designs the widget presets and writes most of our layout guides.' ],
	'tomas' => [ 'Tomás Rivera', 'WordPress Engineer', 'Tomás works on rendering speed, the asset loader and WooCommerce widgets.' ],
	'ingrid'=> [ 'Ingrid Holm', 'Growth & Content', 'Ingrid runs the demo library and the newsletter, and answers a lot of support email.' ],
	'kenji' => [ 'Kenji Watanabe', 'Frontend Developer', 'Kenji builds the motion widgets: scroll effects, sliders and charts.' ],
];
$uid = [];
$i   = 0;
foreach ( $authors as $login => [ $name, $job, $bio ] ) {
	$u  = get_user_by( 'login', $login );
	$id = $u ? $u->ID : wp_insert_user( [ 'user_login' => $login, 'user_pass' => wp_generate_password( 24 ), 'user_email' => "$login@example.com", 'role' => 'author' ] );
	[ $first, $last ] = explode( ' ', $name, 2 );
	wp_update_user( [ 'ID' => $id, 'display_name' => $name, 'first_name' => $first, 'last_name' => $last, 'description' => $bio, 'user_url' => 'https://example.com/' . $login ] );
	update_user_meta( $id, 'raw_addons_designation', $job );
	update_user_meta( $id, 'orbiq_designation', $job );
	update_user_meta( $id, 'orbiq_avatar_id', $faces[ $i++ ] ?? 0 );
	$uid[ $login ] = $id;
}

/* ---------- categories ---------- */
$cats = [
	'design'      => [ 'Design', '#FF6B3D' ],
	'development' => [ 'Development', '#7C5CFF' ],
	'tutorials'   => [ 'Tutorials', '#19A99A' ],
	'business'    => [ 'Business', '#E2A100' ],
];
$cid = [];
foreach ( $cats as $slug => [ $name, $color ] ) {
	$t = get_term_by( 'slug', $slug, 'category' );
	$t = $t ? (array) $t : wp_insert_term( $name, 'category', [ 'slug' => $slug ] );
	$cid[ $slug ] = (int) $t['term_id'];
	update_term_meta( $cid[ $slug ], 'raw_addons_category_color', $color );
	// Category Block reads rawadd_tax_color / rawadd_tax_image (Pro's term colour + image fields).
	update_term_meta( $cid[ $slug ], 'rawadd_tax_color', $color );
	update_term_meta( $cid[ $slug ], 'rawadd_tax_image', $art[ [ 'design' => 'bauhaus', 'development' => 'orbit', 'tutorials' => 'lagoon', 'business' => 'desert' ][ $slug ] ] );
	update_term_meta( $cid[ $slug ], 'orbiq_category_color', $color );
}
wp_update_term( 1, 'category', [ 'name' => 'Notes', 'slug' => 'notes' ] );

/* ---------- posts ---------- */
$p = static fn( ...$paras ) => implode( "\n\n", array_map( fn( $x ) => "<!-- wp:paragraph -->\n<p>$x</p>\n<!-- /wp:paragraph -->", $paras ) );
$posts = [
	[ 'designing-a-landing-page-in-an-afternoon', 'Designing a landing page in an afternoon', 'design', 'maya', 'aurora', [ 'landing', 'workflow' ],
		'A repeatable order of work that gets a launch page from blank canvas to published before the coffee goes cold.' ],
	[ 'why-we-load-one-stylesheet-per-widget', 'Why we load one stylesheet per widget', 'development', 'tomas', 'orbit', [ 'performance' ],
		'Shipping 150 widgets does not mean shipping 150 widgets of CSS. How the asset loader decides what a page needs.' ],
	[ 'build-a-product-page-with-woocommerce-widgets', 'Build a product page with the WooCommerce widgets', 'tutorials', 'tomas', 'desert', [ 'woocommerce' ],
		'Gallery, price, add to cart, tabs and related products, laid out your way instead of the theme\'s.' ],
	[ 'scroll-effects-without-the-seasickness', 'Scroll effects without the seasickness', 'design', 'kenji', 'dusk', [ 'motion' ],
		'Motion should explain the page, not decorate it. A short guide to restraint with scroll-driven widgets.' ],
	[ 'pricing-tables-that-convert', 'Pricing tables that actually convert', 'business', 'ingrid', 'bauhaus', [ 'conversion' ],
		'Three plans, one highlighted, monthly and yearly side by side. What we learned from a hundred pricing pages.' ],
	[ 'copy-a-section-from-the-demo', 'Copy any section from the demo into your site', 'tutorials', 'ingrid', 'lagoon', [ 'workflow' ],
		'Every block on this site has a Copy button. Paste it into your editor and the images come with it.' ],
	[ 'a-header-and-footer-in-ten-minutes', 'A header and footer in ten minutes', 'tutorials', 'maya', 'saturn', [ 'theme builder' ],
		'Use the theme builder widgets to replace your theme\'s header and footer without touching PHP.' ],
	[ 'charts-for-people-who-hate-charts', 'Charts for people who hate charts', 'development', 'kenji', 'mosaic', [ 'data' ],
		'Line, bar, radar and doughnut charts from a repeater, with colours that follow your global palette.' ],
	[ 'our-accessibility-checklist', 'Our accessibility checklist for every widget', 'development', 'tomas', 'frost', [ 'accessibility' ],
		'Keyboard focus, reduced motion, contrast and real links. The list every widget passes before it ships.' ],
];
$post_ids = [];
foreach ( $posts as $n => [ $slug, $title, $cat, $author, $cover, $tags, $excerpt ] ) {
	$content = $p(
		$excerpt,
		'Most of the time spent on a page is not spent building it. It goes on deciding what goes where, rewriting the headline four times and nudging spacing until it stops looking wrong. The widgets are there to remove the third kind of work so there is more time for the first two.',
		'Start with the one thing the page has to say. Write it as the main heading, then add only the sections that support it. A features grid, a quote, a price and a call to action cover most launch pages. Everything else is optional.'
	)
		. "\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">What to keep in mind</h2>\n<!-- /wp:heading -->\n\n"
		. "<!-- wp:list -->\n<ul class=\"wp-block-list\"><li>Pick one accent colour and use it for actions only.</li><li>Keep line length between 60 and 75 characters.</li><li>Give every image a real alt text.</li><li>Check the page on a phone before you publish.</li></ul>\n<!-- /wp:list -->\n\n"
		. $p( 'When it is done, copy the sections you like into a template so the next page starts halfway finished.' );
	$existing = get_page_by_path( $slug, OBJECT, 'post' );
	$arr      = [
		'post_title'    => $title,
		'post_name'     => $slug,
		'post_type'     => 'post',
		'post_status'   => 'publish',
		'post_content'  => $content,
		'post_excerpt'  => $excerpt,
		'post_author'   => $uid[ $author ],
		'post_category' => [ $cid[ $cat ] ],
		'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( '2026-11-12 09:00' ) - $n * 4 * DAY_IN_SECONDS ),
	];
	if ( $existing ) {
		$arr['ID'] = $existing->ID;
	}
	$id = wp_insert_post( $arr );
	wp_set_post_tags( $id, $tags );
	set_post_thumbnail( $id, $art[ $cover ] );
	update_post_meta( $id, 'raw_addons_post_views', 120 + ( 9 - $n ) * 37 );
	$post_ids[] = $id;
}
echo 'posts: ' . count( $post_ids ) . "\n";

// A couple of approved comments for the comments / meta widgets.
if ( ! get_comments( [ 'post_id' => $post_ids[0], 'count' => true ] ) ) {
	foreach ( [ [ 'Priya N.', 'The order of work section is exactly how I do it now. Saved me an hour on the last launch.' ], [ 'Marco B.', 'Would love a follow-up on writing the headline first.' ] ] as [ $who, $text ] ) {
		wp_insert_comment( [ 'comment_post_ID' => $post_ids[0], 'comment_author' => $who, 'comment_author_email' => sanitize_title( $who ) . '@example.com', 'comment_content' => $text, 'comment_approved' => 1 ] );
	}
}

/* ---------- shop ---------- */
if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::warning( 'WooCommerce is not active — shop skipped' );
	return;
}
update_option( 'woocommerce_currency', 'USD' );
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_onboarding_profile', [ 'skipped' => true ] );
WC_Install::create_pages();

$pcats = [ 'kitchen' => 'Kitchen', 'workspace' => 'Workspace', 'living' => 'Living', 'audio' => 'Audio' ];
$pcid  = [];
$cat_img = [ 'kitchen' => 'mug-terracotta', 'workspace' => 'notebook-plum', 'living' => 'plant-cobalt', 'audio' => 'speaker-graphite' ];
foreach ( $pcats as $slug => $name ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	$t = $t ? (array) $t : wp_insert_term( $name, 'product_cat', [ 'slug' => $slug ] );
	$pcid[ $slug ] = (int) $t['term_id'];
	update_term_meta( $pcid[ $slug ], 'thumbnail_id', $prod[ $cat_img[ $slug ] ] );
}

$products = [
	// slug, name, cat, image, gallery, regular, sale, short description, stock
	[ 'terracotta-mug', 'Terracotta Stoneware Mug', 'kitchen', 'mug-terracotta', [ 'candle-amber' ], '24', '19', 'Hand-glazed stoneware that keeps coffee warm and sits well in the hand.', 'instock' ],
	[ 'sage-bottle', 'Sage Insulated Bottle', 'kitchen', 'bottle-sage', [ 'mug-terracotta' ], '32', '', 'Double-walled steel. Cold for 24 hours, hot for 12, no metallic taste.', 'instock' ],
	[ 'amber-candle', 'Amber & Cedar Candle', 'living', 'candle-amber', [ 'lamp-sun' ], '28', '', 'Soy wax, cotton wick, around 50 hours of slow, even burn.', 'instock' ],
	[ 'canvas-tote', 'Midnight Canvas Tote', 'living', 'tote-ink', [ 'notebook-plum' ], '36', '29', 'Heavy organic canvas with an inner pocket for keys and a laptop sleeve.', 'instock' ],
	[ 'cobalt-planter', 'Cobalt Desk Planter', 'living', 'plant-cobalt', [ 'bottle-sage' ], '42', '', 'Glazed ceramic with a drainage tray. Fits a small succulent or a pothos.', 'outofstock' ],
	[ 'sun-lamp', 'Sun Table Lamp', 'workspace', 'lamp-sun', [ 'candle-amber' ], '89', '74', 'Warm dimmable light with a linen shade and a brass-finish stem.', 'instock' ],
	[ 'plum-notebook', 'Plum Dot-Grid Notebook', 'workspace', 'notebook-plum', [ 'tote-ink' ], '18', '', '192 pages of 100gsm paper that takes fountain pens without bleed.', 'instock' ],
	[ 'graphite-speaker', 'Graphite Bookshelf Speaker', 'audio', 'speaker-graphite', [ 'lamp-sun' ], '149', '129', 'Room-filling sound from a small cabinet, with Bluetooth and a line input.', 'instock' ],
];
$pids = [];
foreach ( $products as [ $slug, $name, $cat, $img, $gallery, $reg, $sale, $short, $stock ] ) {
	$existing = get_page_by_path( $slug, OBJECT, 'product' );
	$product  = $existing ? wc_get_product( $existing->ID ) : new WC_Product_Simple();
	$product->set_name( $name );
	$product->set_slug( $slug );
	$product->set_status( 'publish' );
	$product->set_regular_price( $reg );
	$product->set_sale_price( $sale );
	$product->set_short_description( $short );
	$product->set_description( $short . "\n\nDesigned in small batches and packed in recycled card. Every order ships within two working days, and you have 30 days to change your mind." );
	$product->set_category_ids( [ $pcid[ $cat ] ] );
	$product->set_image_id( $prod[ $img ] );
	$product->set_gallery_image_ids( array_map( fn( $g ) => $prod[ $g ], $gallery ) );
	$product->set_stock_status( $stock );
	$product->set_sku( 'RD-' . strtoupper( substr( md5( $slug ), 0, 6 ) ) );
	$product->set_weight( '0.6' );
	$product->set_featured( in_array( $slug, [ 'sun-lamp', 'graphite-speaker', 'terracotta-mug' ], true ) );
	$pids[ $slug ] = $product->save();
}

// Reviews on two products so star ratings and the reviews widget have data.
$reviews = [
	'terracotta-mug'   => [ [ 'Hannah L.', 5, 'The glaze is even nicer in person. My morning coffee mug now.' ], [ 'Owen T.', 4, 'Lovely weight. Slightly smaller than I expected.' ], [ 'Sofia R.', 5, 'Bought a second one as a gift.' ] ],
	'graphite-speaker' => [ [ 'Daniel K.', 5, 'Fills the living room easily. Pairing took ten seconds.' ], [ 'Amira S.', 4, 'Great sound, wish it came in white.' ] ],
	'sun-lamp'         => [ [ 'Lucas M.', 5, 'The dimmer is smooth and the light is properly warm.' ] ],
];
foreach ( $reviews as $slug => $list ) {
	$pid = $pids[ $slug ];
	if ( get_comments( [ 'post_id' => $pid, 'count' => true, 'type' => 'review' ] ) ) {
		continue;
	}
	foreach ( $list as [ $who, $rating, $text ] ) {
		$c = wp_insert_comment( [ 'comment_post_ID' => $pid, 'comment_author' => $who, 'comment_author_email' => sanitize_title( $who ) . '@example.com', 'comment_content' => $text, 'comment_approved' => 1, 'comment_type' => 'review' ] );
		add_comment_meta( $c, 'rating', $rating );
		add_comment_meta( $c, 'verified', 1 );
	}
	WC_Comments::clear_transients( $pid );
	$wcp = wc_get_product( $pid );
	WC_Comments::get_rating_counts_for_product( $wcp );
	WC_Comments::get_average_rating_for_product( $wcp );
	WC_Comments::get_review_count_for_product( $wcp );
}
echo 'products: ' . count( $pids ) . "\n";

update_option( 'rd_demo_ids', [ 'posts' => $post_ids, 'products' => $pids, 'authors' => $uid, 'product_cats' => $pcid, 'cats' => $cid ] );
WP_CLI::success( 'seed done' );
