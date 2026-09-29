<?php
/**
 * Blog posts for the post-list widgets (Post Grid, Modern Post Grid, Post
 * Slider, News Ticker…), which need more than a couple of posts, featured
 * images and categories before any of their layouts can be judged.
 *
 * Required by fixtures.php *before* its WooCommerce check — none of this
 * needs WooCommerce. Also runnable on its own:
 *
 *   ./features/new-widgets/dev.sh wp eval-file "$PWD/features/new-widgets/fixtures-posts.php"
 *
 * Idempotent. Creates six `RawTest Grid Post N` posts in the categories
 * `RawTest News` / `RawTest Guides`, featured images taken from the RawTest
 * placeholder attachments (created by fixtures.php; posts are still created
 * without them on a site that has none yet).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rawtest_images = get_posts(
	[
		'post_type'      => 'attachment',
		'post_mime_type' => 'image',
		'posts_per_page' => 4,
		's'              => 'rawtest',
		'orderby'        => 'title',
		'order'          => 'ASC',
		'fields'         => 'ids',
	]
);

// wp-cli has no current user, so without this the posts get author 0 and
// every author meta item renders empty.
$rawtest_admins = get_users( [ 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ] );
$rawtest_author = $rawtest_admins ? (int) $rawtest_admins[0] : 1;

$rawtest_cats = [];
foreach ( [ 'RawTest News', 'RawTest Guides' ] as $rawtest_cat_name ) {
	$rawtest_term   = term_exists( $rawtest_cat_name, 'category' ) ?: wp_insert_term( $rawtest_cat_name, 'category' );
	$rawtest_cats[] = (int) ( is_array( $rawtest_term ) ? $rawtest_term['term_id'] : $rawtest_term );
}

// Category Block reads a per-term image and colour (the pro plugin's
// TaxonomyHooks keys). Three extra empty categories make the default 5-item
// block show a full row; one long name tests wrapping in the pill presets.
foreach ( [ 'RawTest Travel', 'RawTest Food', 'RawTest Design and Architecture' ] as $rawtest_cat_name ) {
	$rawtest_term   = term_exists( $rawtest_cat_name, 'category' ) ?: wp_insert_term( $rawtest_cat_name, 'category' );
	$rawtest_cats[] = (int) ( is_array( $rawtest_term ) ? $rawtest_term['term_id'] : $rawtest_term );
}
foreach ( $rawtest_cats as $rawtest_ci => $rawtest_cat_id ) {
	if ( $rawtest_images && ! get_term_meta( $rawtest_cat_id, 'rawadd_tax_image', true ) ) {
		update_term_meta( $rawtest_cat_id, 'rawadd_tax_image', $rawtest_images[ $rawtest_ci % count( $rawtest_images ) ] );
	}
}
if ( ! get_term_meta( $rawtest_cats[1], 'rawadd_tax_color', true ) ) {
	update_term_meta( $rawtest_cats[1], 'rawadd_tax_color', 'e0457b' );
}

// Titles of different lengths on purpose: the title line-clamp variants and
// equal-height rows are only testable with one short and one long title.
$rawtest_titles = [
	'Five small habits that make a big difference',
	'Why we rebuilt our onboarding from scratch, and what we learned along the way',
	'A short one',
	'Designing for the second visit, not the first',
	'The quiet cost of meetings that could have been an email or a checklist',
	'Notes from a week without notifications',
];

$rawtest_body = 'Most teams notice the problem long before they name it. This post walks through what we tried, what failed, and the one change that stuck. '
	. 'It is placeholder copy written for the visual test page, long enough to exercise excerpt limits and line clamps across every layout.';

$rawtest_created = 0;
foreach ( $rawtest_titles as $rawtest_i => $rawtest_title ) {
	$rawtest_slug = 'rawtest-grid-post-' . ( $rawtest_i + 1 );
	$rawtest_post = get_page_by_path( $rawtest_slug, OBJECT, 'post' );

	$rawtest_id = $rawtest_post ? $rawtest_post->ID : wp_insert_post(
		[
			'post_title'    => 'RawTest Grid Post ' . ( $rawtest_i + 1 ) . ': ' . $rawtest_title,
			'post_name'     => $rawtest_slug,
			'post_content'  => $rawtest_body,
			'post_status'   => 'publish',
			'post_type'     => 'post',
			'post_author'   => $rawtest_author,
			'post_date'     => gmdate( 'Y-m-d H:i:s', time() - $rawtest_i * DAY_IN_SECONDS ),
			'post_category' => [ $rawtest_cats[ $rawtest_i % 2 ] ],
		]
	);

	if ( ! $rawtest_post ) {
		++$rawtest_created;
	} elseif ( ! (int) $rawtest_post->post_author ) {
		wp_update_post( [ 'ID' => $rawtest_id, 'post_author' => $rawtest_author ] );
	}

	if ( $rawtest_images && ! has_post_thumbnail( $rawtest_id ) ) {
		set_post_thumbnail( $rawtest_id, $rawtest_images[ $rawtest_i % count( $rawtest_images ) ] );
	}
}

printf( "grid posts: %d created, %d total; images available: %d\n", $rawtest_created, count( $rawtest_titles ), count( $rawtest_images ) );
