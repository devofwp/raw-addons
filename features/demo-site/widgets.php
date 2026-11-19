<?php
/**
 * Builds one demo page per Raw Addons widget (every style variant, each with a
 * Copy button) under /widgets/, plus the /widgets/ index itself.
 *
 *   features/demo-site/wpt eval-file features/demo-site/widgets.php            all widgets
 *   features/demo-site/wpt eval-file features/demo-site/widgets.php post-grid  only these (short names)
 *
 * Widget settings = registered defaults + demo images + demo content sources
 * + overrides.php, then one block per style option found by the visual-test
 * variant discovery (features/new-widgets/variants-lib.php).
 *
 * @var array $args
 */

require __DIR__ . '/catalog-lib.php';

$only  = array_values( array_filter( (array) ( $args ?? [] ) ) );
$types = \Elementor\Plugin::$instance->widgets_manager->get_widget_types();
$cats  = rd_categories();
$descs = rd_descriptions();
$ids   = get_option( 'rd_demo_ids', [] );

/* ---------------------------------------------------------------------------
 * Build
 * ------------------------------------------------------------------------- */

$catalog = rd_catalog( $types );
update_option( 'rd_catalog', $catalog );
$index   = get_page_by_path( 'widgets' );
$index   = $index ? $index->ID : wp_insert_post( [ 'post_title' => 'Widgets', 'post_name' => 'widgets', 'post_type' => 'page', 'post_status' => 'publish' ] );
$counts  = get_option( 'rd_style_counts', [] );
$built   = 0;
$order   = 0;

foreach ( $catalog as $short => $w ) {
	$order++;
	if ( in_array( $short, rd_excluded(), true ) ) {
		continue;
	}
	if ( $only && ! in_array( $short, $only, true ) ) {
		continue;
	}
	$widget = $types[ $w['name'] ];
	$o      = rd_overrides()[ $short ] ?? [];
	$base   = array_merge( rawtest_repeater_defaults( $widget ), $o['settings'] ?? [] );
	$base   = rd_fill_media( $widget, $short, $base );
	$base   = rd_fill_sources( $widget, $base, $ids );

	[ $blocks, $labels ] = rd_style_list( $widget, $o );

	$elements = [];
	$desc       = rd_descriptions()[ $short ] ?? '';
	$elements[] = rd_widget_hero( $w, $w['cat'], count( $blocks ), $desc );
	$elements[] = rd_style_nav( $labels );
	foreach ( $blocks as $n => [ , $settings ] ) {
		$elements[] = rd_variant_block( $w, $n, $labels[ $n ], array_merge( $base, $settings ), ! empty( $o['dark'] ), rd_variant_needs_pro( $widget, $w, $settings ) );
	}
	if ( ! empty( $o['note'] ) ) {
		array_splice( $elements, 2, 0, [ rd_section( 'rd-note-band', [ rd_html( '<div class="rd-note"><i class="lucide-info" aria-hidden="true"></i><p>' . $o['note'] . '</p></div>' ) ] ) ] );
	}
	$elements[] = rd_howto();
	$elements[] = rd_related( $w, $catalog );
	$elements[] = rd_cta_band();

	$id = rd_save_page( $short, $w['title'], array_values( array_filter( $elements ) ), [ 'parent' => $index, 'excerpt' => $desc, 'menu_order' => $order ] );
	update_post_meta( $id, '_rd_widget', $w['name'] );
	$counts[ $short ] = count( $blocks );
	$built++;
	printf( "%-34s %-4s %2d styles  %s\n", $short, $w['pro'] ? 'pro' : 'free', count( $blocks ), get_permalink( $id ) );
}
// Widgets that left the catalog (removed, or added to rd_excluded()) drop out of the totals.
update_option( 'rd_style_counts', array_intersect_key( $counts, $catalog ) );
update_option( 'rd_catalog', $catalog );

/* ---------------------------------------------------------------------------
 * /widgets/ index
 * ------------------------------------------------------------------------- */

$total = count( $catalog );
$pro   = count( array_filter( $catalog, static fn( $x ) => $x['pro'] ) );
$hero  = '<div class="rd-ihero"><div class="rd-kicker is-light">The widget library</div><h1 class="rd-h1">' . $total . ' widgets. Every style ready to copy.</h1>'
	. '<p class="rd-lead">' . ( $total - $pro ) . ' free and ' . $pro . ' Pro widgets for Elementor, in ' . count( rd_categories() ) . ' groups. Open one to see all its styles, then copy the one you like straight into your site.</p>'
	. '<label class="rd-search"><i class="lucide-search" aria-hidden="true"></i><input type="search" placeholder="Search widgets, e.g. pricing, slider, cart" data-rd-search aria-label="Search widgets"><kbd>/</kbd></label></div>';
$chips = '<button type="button" class="is-active" data-rd-filter="all">All <span>' . $total . '</span></button>';
foreach ( rd_categories() as $slug => $c ) {
	$n = count( array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug ) );
	if ( $n ) {
		$chips .= '<button type="button" data-rd-filter="' . esc_attr( $slug ) . '">' . esc_html( $c[0] ) . ' <span>' . $n . '</span></button>';
	}
}
$tiers   = '<div class="rd-tiers" role="group" aria-label="Plan"><button type="button" class="is-active" data-rd-tier="all">All</button><button type="button" data-rd-tier="free">Free</button><button type="button" data-rd-tier="pro">Pro</button></div>';
$groups  = '';
foreach ( rd_categories() as $slug => $c ) {
	$list = array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug );
	if ( ! $list ) {
		continue;
	}
	$groups .= '<section class="rd-group" id="' . esc_attr( $slug ) . '" data-group="' . esc_attr( $slug ) . '" style="--rd-cat:' . esc_attr( $c[2] ) . '"><header class="rd-group-head"><span class="rd-group-icon"><i class="lucide-' . esc_attr( $c[1] ) . '" aria-hidden="true"></i></span><div><h2>' . esc_html( $c[0] ) . '</h2><p>' . esc_html( $c[3] ) . '</p></div><span class="rd-group-count">' . count( $list ) . '</span></header><div class="rd-wgrid">';
	foreach ( $list as $x ) {
		$groups .= rd_widget_card( $x );
	}
	$groups .= '</div></section>';
}
$groups .= '<p class="rd-empty" hidden>No widget matches that search. Try a shorter word.</p>';

rd_save_page(
	'widgets',
	'Widgets',
	[
		rd_section( 'rd-band is-ink rd-ihero-band', [ rd_html( $hero ) ] ),
		rd_section( 'rd-filterbar-band', [ rd_html( '<div class="rd-filterbar"><div class="rd-chips">' . $chips . '</div>' . $tiers . '</div>' ) ] ),
		rd_section( 'rd-band rd-index-band', [ rd_html( '<div class="rd-index">' . $groups . '</div>' ) ] ),
		rd_howto(),
		rd_cta_band(),
	]
);

\Elementor\Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( "$built widget pages built; index at " . get_permalink( $index ) );
