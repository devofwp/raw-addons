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

	// Header
	$a  = '<nav class="rd-dcrumbs"><a href="' . esc_url( rd_docs_url() ) . '">Docs</a><span>/</span><a href="' . esc_url( rd_docs_url( 'widgets/' ) ) . '">Widget reference</a><span>/</span><a href="' . esc_url( rd_docs_url( 'widgets/#' . $w['cat'] ) ) . '">' . esc_html( $c[0] ) . '</a></nav>';
	$a .= '<header class="rd-dhead" style="--rd-cat:' . esc_attr( $c[2] ) . '"><div class="rd-dhead-icon">' . rd_icon( $w['icon'] ) . '</div><div>'
		. '<div class="rd-dhead-tags">' . rd_badge( $w['pro'] ) . '<span class="rd-dchip">' . esc_html( $c[0] ) . '</span><span class="rd-dchip">' . count( $blocks ) . ( 1 === count( $blocks ) ? ' style' : ' styles' ) . '</span></div>'
		. '<h1>' . esc_html( $w['title'] ) . '</h1><p class="rd-dlead">' . esc_html( $desc ) . '</p>'
		. '<div class="rd-dhead-actions"><a class="rd-btn is-accent is-sm" href="' . esc_url( $demo ) . '"><i class="lucide-eye" aria-hidden="true"></i>Live demo</a><a class="rd-btn is-line is-sm" href="' . esc_url( $demo . '#rd-how' ) . '"><i class="lucide-clipboard-copy" aria-hidden="true"></i>Copy a ready style</a></div></div></header>';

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
		$a .= '<div class="rd-dcallout"><i class="lucide-info" aria-hidden="true"></i><div><b class="rd-dcallout-title">Good to know</b><ul><li>' . implode( '</li><li>', $notes ) . '</li></ul></div></div>';
	}

	// Quick start
	$variant = rawtest_variant_controls( $widget );
	$primary = $variant ? array_key_first( $variant ) : null;
	$steps   = [ 'In the Elementor editor, search for <b>' . esc_html( $w['title'] ) . '</b> in the widget panel and drag it onto the page.' ];
	$content_secs = $model['content'];
	if ( $primary && isset( $controls[ $primary ] ) && count( $blocks ) > 1 ) {
		$sec_id  = $controls[ $primary ]['section'] ?? '';
		$sec_lbl = $model['content'][ $sec_id ]['label'] ?? '';
		$ctl_lbl = rd_docs_text( $controls[ $primary ]['label'] ?? '' );
		$steps[] = 'Pick a look in <b>Content' . ( $sec_lbl ? ' → ' . esc_html( $sec_lbl ) : '' ) . ( $ctl_lbl && strcasecmp( $ctl_lbl, $sec_lbl ) ? ' → ' . esc_html( $ctl_lbl ) : '' ) . '</b>. All ' . count( $blocks ) . ' options are shown under <a href="#styles">Styles</a>.';
	}
	$fill = array_values( array_filter( array_map( static fn( $s ) => $s['label'], $content_secs ), static fn( $l ) => ! preg_match( '/^(layouts?|style|general)$/i', $l ) ) );
	if ( $fill ) {
		$steps[] = 'Add your content and options in ' . implode( ', ', array_map( static fn( $l ) => '<b>' . esc_html( $l ) . '</b>', array_slice( $fill, 0, 4 ) ) ) . ( count( $fill ) > 4 ? ' and the other Content sections' : '' ) . '.';
	}
	if ( $model['style'] ) {
		$steps[] = 'Fine-tune colours, fonts and spacing on the <b>Style</b> tab (' . count( $model['style'] ) . ( 1 === count( $model['style'] ) ? ' section' : ' sections' ) . ', listed under <a href="#style-settings">Style settings</a>).';
	}
	$a    .= '<h2 id="quick-start">Quick start</h2><ol class="rd-dsteps"><li>' . implode( '</li><li>', $steps ) . '</li></ol>'
		. '<p class="rd-dtip"><i class="lucide-zap" aria-hidden="true"></i><span>Faster: open the <a href="' . esc_url( $demo ) . '">live demo</a>, press <b>Copy</b> on a style, then right-click in your editor and choose <b>Raw Addons Live Paste</b>.</span></p>';
	$toc[] = [ 'quick-start', 'Quick start', 2 ];

	// Styles gallery
	$cards = '';
	foreach ( $blocks as $n => [ , $settings ] ) {
		$shot      = rd_docs_shot( $short, $n + 1 );
		$needs_pro = rd_variant_needs_pro( $widget, $w, $settings );
		$cards    .= '<a class="rd-dshot" href="' . esc_url( $demo . '#style-' . ( $n + 1 ) ) . '">'
			. '<span class="rd-dshot-img">' . ( $shot ? '<img src="' . esc_url( $shot ) . '" alt="' . esc_attr( $w['title'] . ', ' . $labels[ $n ] ) . '" loading="lazy">' : rd_icon( $w['icon'] ) ) . '</span>'
			. '<span class="rd-dshot-cap"><span class="rd-dshot-n">' . sprintf( '%02d', $n + 1 ) . '</span>' . esc_html( $labels[ $n ] ) . ( $needs_pro ? '<span class="rd-dpro">Pro</span>' : '' ) . '</span></a>';
	}
	$a    .= '<h2 id="styles">Styles</h2><p>' . ( count( $blocks ) > 1 ? 'Every look this widget ships with. Open one to see it live and copy it.' : 'Open it to see it live and copy it.' ) . ( ! $w['pro'] && array_filter( $blocks, static fn( $b ) => rd_variant_needs_pro( $widget, $w, $b[1] ) ) ? ' Styles marked <span class="rd-dpro">Pro</span> need Raw Addons Pro.' : '' ) . '</p><div class="rd-dshots">' . $cards . '</div>';
	$toc[] = [ 'styles', 'Styles', 2 ];

	// Content settings
	rd_docs_primary( $primary, count( $blocks ) );
	$content = rd_docs_content_tab( $model['content'], $controls );
	if ( $content ) {
		$a    .= '<h2 id="content-settings">Content settings</h2><p>Settings on the widget’s <b>Content</b> tab, section by section. <span class="rd-dlegend"><i class="lucide-monitor-smartphone" aria-hidden="true"></i> can differ on desktop, tablet and mobile.</span></p>' . $content;
		$toc[] = [ 'content-settings', 'Content settings', 2 ];
		foreach ( $model['content'] as $s ) {
			$toc[] = [ 'content-' . rd_docs_anchor( $s['label'] ), $s['label'], 3 ];
		}
	}

	// Style settings
	$style = rd_docs_style_tab( $model['style'], $controls );
	if ( $style ) {
		$a    .= '<h2 id="style-settings">Style settings</h2><p>What you can change on the <b>Style</b> tab. Grouped options such as Typography, Border and Box shadow open their full controls in the panel.</p>' . $style;
		$toc[] = [ 'style-settings', 'Style settings', 2 ];
		foreach ( $model['style'] as $s ) {
			if ( rd_docs_is_behaviour_section( $s ) ) {
				$toc[] = [ 'style-' . rd_docs_anchor( $s['label'] ), $s['label'], 3 ];
			}
		}
	}

	// Advanced
	$ext   = rd_docs_extensions( $controls );
	$a    .= '<h2 id="advanced">Advanced tab</h2><p>Elementor’s standard Advanced options apply: margin, padding, position, motion effects, background, border and responsive visibility.'
		. ( $ext ? ' Raw Addons adds these extensions to the same tab:</p><ul class="rd-dext"><li>' . implode( '</li><li>', $ext ) . '</li></ul>' : '</p>' );
	$toc[] = [ 'advanced', 'Advanced tab', 2 ];

	// Prev / next
	$i    = array_search( $short, $keys, true );
	$prev = $i > 0 ? $catalog[ $keys[ $i - 1 ] ] : null;
	$next = $i < count( $keys ) - 1 ? $catalog[ $keys[ $i + 1 ] ] : null;
	$a   .= '<nav class="rd-dpager">'
		. ( $prev ? '<a class="is-prev" href="' . esc_url( rd_docs_url( 'widgets/' . $prev['short'] . '/' ) ) . '"><span>Previous</span>' . esc_html( $prev['title'] ) . '</a>' : '<span></span>' )
		. ( $next ? '<a class="is-next" href="' . esc_url( rd_docs_url( 'widgets/' . $next['short'] . '/' ) ) . '"><span>Next</span>' . esc_html( $next['title'] ) . '</a>' : '<span></span>' )
		. '</nav>';

	rd_docs_save( $short, $w['title'], $widgets_id, rd_docs_sidebar( $catalog, $short ), $a, $toc, $desc, $i );
	$built++;
	printf( "%-30s %3d content rows, %2d style sections\n", $short, array_sum( array_map( static fn( $s ) => count( $s['rows'] ), $model['content'] ) ), count( $model['style'] ) );
}

/* ---------------------------------------------------------------------------
 * /docs/widgets/ — the reference index
 * ------------------------------------------------------------------------- */

$total = count( $catalog );
$pro   = count( array_filter( $catalog, static fn( $x ) => $x['pro'] ) );
$a     = '<nav class="rd-dcrumbs"><a href="' . esc_url( rd_docs_url() ) . '">Docs</a><span>/</span><span>Widget reference</span></nav>'
	. '<header class="rd-dhead is-plain"><div><h1>Widget reference</h1><p class="rd-dlead">Every setting of all ' . $total . ' widgets, ' . ( $total - $pro ) . ' free and ' . $pro . ' Pro, with a picture of each style.</p></div></header>';
$toc   = [];
foreach ( $cats as $slug => $c ) {
	$list = array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug );
	if ( ! $list ) {
		continue;
	}
	$items = '';
	foreach ( $list as $x ) {
		$items .= '<a class="rd-dref" href="' . esc_url( rd_docs_url( 'widgets/' . $x['short'] . '/' ) ) . '"><span class="rd-dref-icon">' . rd_icon( $x['icon'] ) . '</span><span><b>' . esc_html( $x['title'] ) . ( $x['pro'] ? '<span class="rd-dpro">Pro</span>' : '' ) . '</b><small>' . esc_html( $descs[ $x['short'] ] ?? '' ) . '</small></span></a>';
	}
	$a    .= '<section class="rd-dgroup" id="' . esc_attr( $slug ) . '" style="--rd-cat:' . esc_attr( $c[2] ) . '"><h2><i class="lucide-' . esc_attr( $c[1] ) . '" aria-hidden="true"></i>' . esc_html( $c[0] ) . '<span>' . count( $list ) . '</span></h2><p>' . esc_html( $c[3] ) . '</p><div class="rd-drefs">' . $items . '</div></section>';
	$toc[] = [ $slug, $c[0], 2 ];
}
rd_docs_save( 'widgets', 'Widget reference', $docs_id, rd_docs_sidebar( $catalog, '', 'widgets' ), $a, $toc, 'Every setting of every Raw Addons widget.' );

/* ---------------------------------------------------------------------------
 * /docs/ — landing
 * ------------------------------------------------------------------------- */

$search = [];
foreach ( $catalog as $x ) {
	$search[] = [ 't' => $x['title'], 'd' => $descs[ $x['short'] ] ?? '', 'u' => rd_docs_url( 'widgets/' . $x['short'] . '/' ), 'p' => $x['pro'] ? 1 : 0, 'c' => $cats[ $x['cat'] ][0] ];
}
$tiles = '';
foreach ( $cats as $slug => $c ) {
	$n = count( array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug ) );
	if ( $n ) {
		$tiles .= '<a class="rd-dtile" href="' . esc_url( rd_docs_url( 'widgets/#' . $slug ) ) . '" style="--rd-cat:' . esc_attr( $c[2] ) . '"><span class="rd-dtile-icon"><i class="lucide-' . esc_attr( $c[1] ) . '" aria-hidden="true"></i></span><b>' . esc_html( $c[0] ) . '</b><small>' . $n . ' widgets</small></a>';
	}
}
$a = '<header class="rd-dhome-hero"><div class="rd-kicker">Documentation</div><h1>How to use Raw Addons</h1><p class="rd-dlead">Set up each widget, learn what every setting does, and copy ready-made styles into your own pages.</p>'
	. '<div class="rd-dhome-search"><label><i class="lucide-search" aria-hidden="true"></i><input type="search" placeholder="Search ' . $total . ' widgets, e.g. slider, pricing, cart" data-rd-dsearch aria-label="Search the docs" autocomplete="off"><kbd>/</kbd></label><ul class="rd-dhome-results" hidden></ul></div>'
	. '<script type="application/json" id="rd-dsearch-data">' . wp_json_encode( $search, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES ) . '</script></header>'
	. '<div class="rd-dhome-cards">'
	. '<a class="rd-dcard is-main" href="' . esc_url( rd_docs_url( 'widgets/' ) ) . '"><i class="lucide-layout-grid" aria-hidden="true"></i><b>Widget reference</b><span>Every setting of all ' . $total . ' widgets, with a picture of each style.</span><em>Open the reference →</em></a>'
	. '<a class="rd-dcard" href="' . esc_url( rd_url( 'widgets/' ) ) . '"><i class="lucide-clipboard-copy" aria-hidden="true"></i><b>Live demo &amp; Copy</b><span>See every style working and copy it straight into your editor.</span><em>Browse the demo →</em></a>'
	. '<a class="rd-dcard" href="' . esc_url( rd_url( 'pricing/' ) ) . '"><i class="lucide-badge-check" aria-hidden="true"></i><b>Free or Pro?</b><span>What each plan includes, side by side.</span><em>Compare plans →</em></a>'
	. '</div>'
	. '<h2 id="browse">Browse by group</h2><div class="rd-dtiles">' . $tiles . '</div>';
rd_docs_save( 'docs', 'Docs', 0, rd_docs_sidebar( $catalog, '', 'home' ), $a, [], 'Documentation for Raw Addons and Raw Addons Pro.' );

\Elementor\Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( "$built widget reference pages; docs at " . get_permalink( $docs_id ) );
