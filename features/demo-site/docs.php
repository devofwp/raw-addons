<?php
/**
 * Builds the docs: /docs/, /docs/widgets/ and one reference page per widget
 * (/docs/widgets/<name>/), generated from each widget's registered Elementor settings.
 *
 *   features/demo-site/wpt eval-file features/demo-site/docs.php             all
 *   features/demo-site/wpt eval-file features/demo-site/docs.php team        only these widget pages (+ the two index pages)
 *
 * Run widgets.php first (catalog), and docs-shots.mjs for the style screenshots.
 *
 * @var array $args
 */

require __DIR__ . '/docs-lib.php';

$only    = array_values( array_filter( (array) ( $args ?? [] ) ) );
$types   = \Elementor\Plugin::$instance->widgets_manager->get_widget_types();
$catalog = rd_catalog( $types );
$descs   = rd_descriptions();
$cats    = rd_categories();

// The sidebar (Sidebar Nav) on every docs page lists the whole catalog.
$GLOBALS['rd_docs_catalog'] = $catalog;

// Pass 1: style names exactly as the demo pages build them (front-end control data).
$styles = [];
foreach ( $catalog as $short => $w ) {
	if ( ! $only || in_array( $short, $only, true ) ) {
		$styles[ $short ] = rd_style_list( $types[ $w['name'] ], rd_overrides()[ $short ] ?? [] );
	}
}

/* ---------------------------------------------------------------------------
 * Pages: /docs/ and /docs/widgets/ (parents first, filled in at the end)
 * ------------------------------------------------------------------------- */

$ensure = static function ( $slug, $title, $parent ) {
	$path = ( $parent ? get_page_uri( $parent ) . '/' : '' ) . $slug;
	$p    = get_page_by_path( $path );
	return $p ? $p->ID : wp_insert_post( [ 'post_title' => $title, 'post_name' => $slug, 'post_type' => 'page', 'post_status' => 'publish', 'post_parent' => $parent ] );
};
$docs_id    = $ensure( 'docs', 'Docs', 0 );
$widgets_id = $ensure( 'widgets', 'Widget reference', $docs_id );

/* ---------------------------------------------------------------------------
 * Widget pages
 * ------------------------------------------------------------------------- */

$keys  = array_keys( $catalog );
$built = 0;
foreach ( $catalog as $short => $w ) {
	if ( $only && ! in_array( $short, $only, true ) ) {
		continue;
	}
	$widget   = $types[ $w['name'] ];
	$controls = rd_docs_editor_controls( $widget );
	$model    = rd_docs_model( $controls );
	$c        = $cats[ $w['cat'] ];
	$o        = rd_overrides()[ $short ] ?? [];
	$desc     = $descs[ $short ] ?? '';
	$demo     = rd_url( 'widgets/' . $short . '/' );
	[ $blocks, $labels ] = $styles[ $short ];
	$toc      = [];

	// Header: Hero Banner (light) with breadcrumbs, icon tile, tags and two buttons.
	$a   = [];
	$a[] = rd_kit(
		'hero-banner',
		[
			'breadcrumbs'   => [ rd_row( [ 'label' => 'Docs', 'link' => rd_link( rd_docs_url() ) ] ), rd_row( [ 'label' => 'Widget reference', 'link' => rd_link( rd_docs_url( 'widgets/' ) ) ] ), rd_row( [ 'label' => $c[0], 'link' => rd_link( rd_docs_url( 'widgets/#' . $w['cat'] ) ) ] ) ],
			'pill_text'     => '',
			'icon'          => rd_ico( $w['icon'] ),
			'icon_position' => 'left',
			'icon_bg'       => $c[2],
			'icon_size'     => rd_px( 64 ),
			'tags'          => [
				rd_row( [ 'text' => $w['pro'] ? 'Pro' : 'Free', 'type' => $w['pro'] ? 'pro' : 'free' ] ),
				rd_row( [ 'text' => $c[0], 'type' => 'chip' ] ),
				rd_row( [ 'text' => count( $blocks ) . ( 1 === count( $blocks ) ? ' style' : ' styles' ), 'type' => 'chip' ] ),
			],
			'title'         => $w['title'],
			'highlight'     => '',
			'size'          => 'md',
			'description'   => $desc,
			'buttons'       => [ rd_btn( 'Live demo', $demo, 'accent', 'sm', 'eye' ), rd_btn( 'Copy a ready style', $demo . '#rd-how', 'line', 'sm', 'clipboard-copy' ) ],
			'proof'         => [],
			'tip_text'      => '',
			'scheme'        => 'light',
		]
	);

	// Good to know
	$notes = [];
	if ( $w['pro'] ) {
		$notes[] = 'Part of <b>Raw Addons Pro</b>. It appears in the Elementor panel once Pro is active.';
	}
	if ( 'woocommerce' === $w['cat'] ) {
		$notes[] = 'Needs <b>WooCommerce</b> to be active.';
	}
	if ( 'theme' === $w['cat'] && 0 === strpos( $short, 'post-' ) ) {
		$notes[] = 'Shows the current post’s data, so place it where a post is displayed, such as a single post template.';
	}
	if ( ! empty( $o['doc'] ) ) {
		$notes[] = wp_kses( $o['doc'], [ 'a' => [ 'href' => [] ], 'b' => [] ] );
	}
	if ( $notes ) {
		$a[] = rd_kit( 'notice-box', [ 'look' => 'info', 'icon' => rd_ico( 'info' ), 'text' => '<b>Good to know</b><br>' . implode( '<br>', $notes ), 'link_text' => '', '_margin' => [ 'unit' => 'px', 'top' => '32', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ] ] );
	}

	// Quick start
	$variant = rawtest_variant_controls( $widget );
	$primary = $variant ? array_key_first( $variant ) : null;
	$steps   = [ 'In the Elementor editor, search for <b>' . esc_html( $w['title'] ) . '</b> in the widget panel and drag it onto the page.' ];
	if ( $primary && isset( $controls[ $primary ] ) && count( $blocks ) > 1 ) {
		$sec_id  = $controls[ $primary ]['section'] ?? '';
		$sec_lbl = $model['content'][ $sec_id ]['label'] ?? '';
		$ctl_lbl = rd_docs_text( $controls[ $primary ]['label'] ?? '' );
		$steps[] = 'Pick a look in <b>Content' . ( $sec_lbl ? ' → ' . esc_html( $sec_lbl ) : '' ) . ( $ctl_lbl && strcasecmp( $ctl_lbl, $sec_lbl ) ? ' → ' . esc_html( $ctl_lbl ) : '' ) . '</b>. All ' . count( $blocks ) . ' options are shown under <a href="#styles">Styles</a>.';
	}
	$fill = array_values( array_filter( array_map( static fn( $s ) => $s['label'], $model['content'] ), static fn( $l ) => ! preg_match( '/^(layouts?|style|general)$/i', $l ) ) );
	if ( $fill ) {
		$steps[] = 'Add your content and options in ' . implode( ', ', array_map( static fn( $l ) => '<b>' . esc_html( $l ) . '</b>', array_slice( $fill, 0, 4 ) ) ) . ( count( $fill ) > 4 ? ' and the other Content sections' : '' ) . '.';
	}
	if ( $model['style'] ) {
		$steps[] = 'Fine-tune colours, fonts and spacing on the <b>Style</b> tab (' . count( $model['style'] ) . ( 1 === count( $model['style'] ) ? ' section' : ' sections' ) . ', listed under <a href="#style-settings">Style settings</a>).';
	}
	$a[]   = rd_docs_h2( 'quick-start', 'Quick start' );
	$a[]   = rd_kit( 'icon-card-grid', [ 'look' => 'step', 'columns' => '1', 'columns_tablet' => '1', 'columns_mobile' => '1', 'gap' => rd_px( 10 ), 'items' => array_map( static fn( $t ) => rd_row( [ 'title' => '', 'description' => $t, 'icon' => [ 'value' => '', 'library' => '' ] ] ), $steps ) ] );
	$a[]   = rd_kit( 'notice-box', [ 'look' => 'accent', 'icon' => rd_ico( 'zap' ), 'text' => 'Faster: open the <a href="' . esc_url( $demo ) . '">live demo</a>, press <b>Copy</b> on a style, then right-click in your editor and choose <b>Raw Addons Live Paste</b>.', 'link_text' => '', '_margin' => [ 'unit' => 'px', 'top' => '16', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ] ] );
	$toc[] = [ 'quick-start', 'Quick start', 2 ];

	// Styles: Icon Card Grid in its Shot look, one picture per style.
	$shots     = [];
	$any_pro   = false;
	foreach ( $blocks as $n => [ , $settings ] ) {
		$needs_pro = ! $w['pro'] && rd_variant_needs_pro( $widget, $w, $settings );
		$any_pro   = $any_pro || $needs_pro;
		$shots[]   = rd_row(
			[
				'image' => [ 'url' => rd_docs_shot( $short, $n + 1 ), 'id' => '' ],
				'icon'  => rd_ico( $w['icon'] ),
				'title' => $labels[ $n ],
				'count' => sprintf( '%02d', $n + 1 ),
				'badge' => $needs_pro ? 'pro' : 'none',
				'link'  => rd_link( $demo . '#style-' . ( $n + 1 ) ),
			]
		);
	}
	$a[]   = rd_docs_h2( 'styles', 'Styles', ( count( $blocks ) > 1 ? 'Every look this widget ships with. Open one to see it live and copy it.' : 'Open it to see it live and copy it.' ) . ( $any_pro ? ' Styles marked Pro need Raw Addons Pro.' : '' ) );
	$a[]   = rd_kit( 'icon-card-grid', [ 'look' => 'shot', 'columns' => '3', 'columns_tablet' => '2', 'columns_mobile' => '1', 'title_tag' => 'div', 'items' => $shots, '_margin' => [ 'unit' => 'px', 'top' => '18', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ] ] );
	$toc[] = [ 'styles', 'Styles', 2 ];

	// Content settings
	rd_docs_primary( $primary, count( $blocks ) );
	$content = rd_docs_content_tab( $model['content'], $controls );
	if ( $content ) {
		$a[]   = rd_docs_h2( 'content-settings', 'Content settings', 'Settings on the widget’s Content tab, section by section. A device marker means the value can differ on desktop, tablet and mobile.' );
		$a     = array_merge( $a, $content );
		$toc[] = [ 'content-settings', 'Content settings', 2 ];
		foreach ( $model['content'] as $s ) {
			$toc[] = [ 'content-' . rd_docs_anchor( $s['label'] ), $s['label'], 3 ];
		}
	}

	// Style settings
	$style = rd_docs_style_tab( $model['style'], $controls );
	if ( $style ) {
		$a[]   = rd_docs_h2( 'style-settings', 'Style settings', 'What you can change on the Style tab. Grouped options such as Typography, Border and Box shadow open their full controls in the panel.' );
		$a     = array_merge( $a, $style );
		$toc[] = [ 'style-settings', 'Style settings', 2 ];
		foreach ( $model['style'] as $s ) {
			if ( rd_docs_is_behaviour_section( $s ) ) {
				$toc[] = [ 'style-' . rd_docs_anchor( $s['label'] ), $s['label'], 3 ];
			}
		}
	}

	// Advanced
	$ext   = rd_docs_extensions( $controls );
	$a[]   = rd_docs_h2( 'advanced', 'Advanced tab', 'Elementor’s standard Advanced options apply: margin, padding, position, motion effects, background, border and responsive visibility.' . ( $ext ? ' Raw Addons adds these extensions to the same tab:' : '' ), [ 'checks' => array_map( static fn( $e ) => rd_row( [ 'text' => $e ] ), $ext ) ] );
	$toc[] = [ 'advanced', 'Advanced tab', 2 ];

	// Previous / next: Button Group spread across the column.
	$i     = array_search( $short, $keys, true );
	$prev  = $i > 0 ? $catalog[ $keys[ $i - 1 ] ] : null;
	$next  = $i < count( $keys ) - 1 ? $catalog[ $keys[ $i + 1 ] ] : null;
	$pager = [];
	if ( $prev ) {
		$pager[] = array_merge( rd_btn( $prev['title'], rd_docs_url( 'widgets/' . $prev['short'] . '/' ), 'line', 'md', 'arrow-left' ), [ 'icon_position' => 'before' ] );
	}
	if ( $next ) {
		$pager[] = rd_btn( $next['title'], rd_docs_url( 'widgets/' . $next['short'] . '/' ), 'line', 'md', 'arrow-right' );
	}
	$a[] = rd_kit( 'button-group', [ 'buttons' => $pager, 'align' => $prev ? 'space-between' : 'flex-end', 'hide_on_tablet' => '', '_margin' => [ 'unit' => 'px', 'top' => '56', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ], '_padding' => [ 'unit' => 'px', 'top' => '28', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ], '_border_border' => 'solid', '_border_width' => [ 'unit' => 'px', 'top' => '1', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ], '_border_color' => RD_LINE ] );

	rd_docs_save( $short, $w['title'], $widgets_id, $a, $toc, $desc, $i );
	$built++;
	printf( "%-30s %3d content rows, %2d style sections\n", $short, array_sum( array_map( static fn( $s ) => count( $s['rows'] ), $model['content'] ) ), count( $model['style'] ) );
}

/* ---------------------------------------------------------------------------
 * Shared: every widget as an Icon Card Grid card that opens its docs page
 * ------------------------------------------------------------------------- */

$total  = count( $catalog );
$pro    = count( array_filter( $catalog, static fn( $x ) => $x['pro'] ) );
$cards  = [];
$groups = [];
foreach ( $cats as $slug => $c ) {
	$list = array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug );
	if ( ! $list ) {
		continue;
	}
	$groups[] = rd_row( [ 'slug' => $slug, 'title' => $c[0], 'description' => $c[3], 'icon' => rd_ico( $c[1] ), 'color' => $c[2] ] );
	foreach ( $list as $x ) {
		$cards[] = rd_row( [ 'icon' => rd_ico( $x['icon'] ), 'title' => $x['title'], 'description' => $descs[ $x['short'] ] ?? '', 'link' => rd_link( rd_docs_url( 'widgets/' . $x['short'] . '/' ) ), 'badge' => $x['pro'] ? 'pro' : 'none', 'accent' => $c[2], 'group' => $slug, 'keywords' => $x['short'] ] );
	}
}

/* ---------------------------------------------------------------------------
 * /docs/widgets/ — the reference index
 * ------------------------------------------------------------------------- */

$toc = array_map( static fn( $g ) => [ $g['slug'], $g['title'], 2 ], $groups );
rd_docs_save(
	'widgets',
	'Widget reference',
	$docs_id,
	[
		rd_kit( 'hero-banner', [ 'breadcrumbs' => [ rd_row( [ 'label' => 'Docs', 'link' => rd_link( rd_docs_url() ) ] ), rd_row( [ 'label' => 'Widget reference' ] ) ], 'pill_text' => '', 'title' => 'Widget reference', 'highlight' => '', 'size' => 'md', 'description' => 'Every setting of all ' . $total . ' widgets, ' . ( $total - $pro ) . ' free and ' . $pro . ' Pro, with a picture of each style.', 'buttons' => [], 'scheme' => 'light' ] ),
		rd_kit( 'icon-card-grid', [ 'look' => 'row', 'items' => $cards, 'groups' => $groups, 'grouped' => 'yes', 'columns' => '2', 'columns_tablet' => '2', 'columns_mobile' => '1', 'show_search' => 'yes', 'search_placeholder' => 'Search widgets', 'empty_text' => 'No widget matches. Try another word.', '_margin' => [ 'unit' => 'px', 'top' => '36', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ] ] ),
	],
	$toc,
	'Every setting of every Raw Addons widget.'
);

/* ---------------------------------------------------------------------------
 * /docs/ — landing
 * ------------------------------------------------------------------------- */

$tiles = [];
foreach ( $cats as $slug => $c ) {
	$n = count( array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug ) );
	if ( $n ) {
		$tiles[] = rd_row( [ 'icon' => rd_ico( $c[1] ), 'title' => $c[0], 'description' => $n . ' widgets', 'link' => rd_link( rd_docs_url( 'widgets/#' . $slug ) ), 'accent' => $c[2] ] );
	}
}
rd_docs_save(
	'docs',
	'Docs',
	0,
	[
		rd_kit( 'hero-banner', [ 'kicker' => 'Documentation', 'pill_text' => '', 'title' => 'How to use Raw Addons', 'highlight' => '', 'size' => 'lg', 'description' => 'Set up each widget, learn what every setting does, and copy ready-made styles into your own pages.', 'buttons' => [], 'scheme' => 'light' ] ),
		rd_kit(
			'icon-card-grid',
			[
				'look'           => 'feature',
				'columns'        => '3',
				'columns_tablet' => '1',
				'columns_mobile' => '1',
				'gap'            => rd_px( 16 ),
				'_margin'        => [ 'unit' => 'px', 'top' => '32', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ],
				'items'          => [
					rd_row( [ 'icon' => rd_ico( 'layout-grid' ), 'title' => 'Widget reference', 'description' => 'Every setting of all ' . $total . ' widgets, with a picture of each style.', 'link' => rd_link( rd_docs_url( 'widgets/' ) ), 'featured' => 'yes' ] ),
					rd_row( [ 'icon' => rd_ico( 'clipboard-copy' ), 'title' => 'Live demo & Copy', 'description' => 'See every style working and copy it straight into your editor.', 'link' => rd_link( rd_url( 'widgets/' ) ) ] ),
					rd_row( [ 'icon' => rd_ico( 'badge-check' ), 'title' => 'Free or Pro?', 'description' => 'What each plan includes, side by side.', 'link' => rd_link( rd_url( 'pricing/' ) ) ] ),
				],
			]
		),
		rd_docs_h2( 'search', 'Find a widget', 'Search all ' . $total . ' widgets by name or job, then open its page.' ),
		rd_kit( 'icon-card-grid', [ 'look' => 'row', 'items' => $cards, 'groups' => $groups, 'show_search' => 'yes', 'show_chips' => 'yes', 'all_label' => 'All', 'search_placeholder' => 'Search ' . $total . ' widgets, e.g. slider, pricing, cart', 'empty_text' => 'No widget matches. Try another word.', 'columns' => '2', 'columns_tablet' => '2', 'columns_mobile' => '1', '_margin' => [ 'unit' => 'px', 'top' => '20', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ] ] ),
		rd_docs_h2( 'browse', 'Browse by group' ),
		rd_kit( 'icon-card-grid', [ 'look' => 'tile', 'items' => $tiles, 'columns' => '3', 'columns_tablet' => '2', 'columns_mobile' => '1', 'gap' => rd_px( 14 ), '_margin' => [ 'unit' => 'px', 'top' => '20', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ] ] ),
	],
	[],
	'Documentation for Raw Addons and Raw Addons Pro.'
);

\Elementor\Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( "$built widget reference pages; docs at " . get_permalink( $docs_id ) );
