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
		array_splice( $elements, 2, 0, [ rd_note_band( $o['note'] ) ] );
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

$total  = count( $catalog );
$pro    = count( array_filter( $catalog, static fn( $x ) => $x['pro'] ) );
$groups = [];
foreach ( rd_categories() as $slug => $c ) {
	if ( array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug ) ) {
		$groups[] = rd_row( [ 'slug' => $slug, 'title' => $c[0], 'description' => $c[3], 'icon' => rd_ico( $c[1] ), 'color' => $c[2] ] );
	}
}
// Cards in category order (the catalog is already sorted by category, then title).
$cards = array_map( 'rd_card_item', array_values( $catalog ) );

rd_save_page(
	'widgets',
	'Widgets',
	[
		rd_band(
			'glow',
			[
				rd_kit(
					'hero-banner',
					[
						'pill_text'   => '',
						'kicker'      => 'The widget library',
						'title'       => $total . ' widgets. Every style ready to copy.',
						'highlight'   => '',
						'size'        => 'lg',
						'description' => ( $total - $pro ) . ' free and ' . $pro . ' Pro widgets for Elementor, in ' . count( rd_categories() ) . ' groups. Open one to see all its styles, then copy the one you like straight into your site.',
						'buttons'     => [],
						'scheme'      => 'dark',
					]
				),
			],
			[ 'padding' => rd_pad( 88, 24, 72, 24 ), 'padding_mobile' => rd_pad( 56, 16, 48, 16 ) ]
		),
		rd_band(
			'white',
			[
				rd_kit(
					'icon-card-grid',
					array_merge(
						[
							'look'               => 'row',
							'items'              => $cards,
							'show_search'        => 'yes',
							'search_placeholder' => 'Search widgets, e.g. pricing, slider, cart',
							'show_chips'         => 'yes',
							'all_label'          => 'All',
							'show_tiers'         => 'yes',
							'grouped'            => 'yes',
							'sync_hash'          => 'yes',
							'groups'             => $groups,
							'empty_text'         => 'No widget matches that search. Try a shorter word.',
							'toolbar_sticky'     => 'yes',
							'toolbar_offset'     => 115,
						],
						rd_card_cols()
					)
				),
			],
			[ 'padding' => rd_pad( 32, 24, 40, 24 ), 'padding_mobile' => rd_pad( 24, 16, 24, 16 ) ]
		),
		rd_howto(),
		rd_cta_band(),
	]
);

\Elementor\Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( "$built widget pages built; index at " . get_permalink( $index ) );
