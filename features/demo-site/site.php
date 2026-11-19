<?php
/**
 * Site shell and the hand-designed pages: theme options, header and footer
 * (Raw Addons Pro builder templates), Home, Pricing, Blog.
 *
 *   features/demo-site/wpt eval-file features/demo-site/site.php
 *
 * Run after seed.php and widgets.php (Home reads the catalog and style counts).
 */

require __DIR__ . '/catalog-lib.php';

$catalog = (array) get_option( 'rd_catalog', [] );
$counts  = (array) get_option( 'rd_style_counts', [] );
if ( ! $catalog ) {
	WP_CLI::error( 'Run widgets.php first — the catalog is empty.' );
}
$total   = count( $catalog );
$pro_n   = count( array_filter( $catalog, static fn( $x ) => $x['pro'] ) );
$free_n  = $total - $pro_n;
$styles  = array_sum( $counts );
$ncats   = count( array_unique( array_column( $catalog, 'cat' ) ) );

/* =========================================================================
 * Theme options (theme-rendered screens: blog, single, archives, 404)
 * ========================================================================= */
$mods = [
	'orbiq_all_heading_typo'  => wp_json_encode( [ 'font' => 'Sora', 'regularweight' => '700', 'size' => '40', 'lineheight' => '48' ] ),
	'orbiq_body_typo'         => wp_json_encode( [ 'font' => 'Inter', 'regularweight' => '400', 'size' => '16', 'lineheight' => '27' ] ),
	'orbiq_primary_color'     => '#FF6B3D',
	'orbiq_primary_dark'      => '#E8532A',
	'orbiq_primary_soft'      => '#FFF0EA',
	'orbiq_primary_light'     => '#FFF0EA',
	'orbiq_title_color'       => '#13111F',
	'orbiq_body_color'        => '#4A4760',
	'orbiq_meta_color'        => '#7A7790',
	'orbiq_border_color'      => '#E9E6F1',
	'blog_layout'             => 'full-width',
	'orbiq_blog_column'       => 'col-lg-4 col-md-6',
	'orbiq_banner'            => 0,
	'blog_banner'             => 'on',
	'single_banner'           => 'on',
	'error_banner'            => 'on',
	'orbiq_breadcrumb_title'  => 1,
	'orbiq_banner_color_mode' => 'banner-light',
	'single_layout'           => 'full-width',
	'orbiq_error_heading'     => 'This page wandered off',
	'orbiq_error_text'        => 'The page you are looking for has moved or never existed. The widget library is a good place to start again.',
	'orbiq_error_button_text' => 'Back to home',
];
foreach ( $mods as $k => $v ) {
	set_theme_mod( $k, $v );
}
$sw = get_option( 'sidebars_widgets' );
foreach ( [ 'orbiq-sidebar', 'orbiq-single-sidebar' ] as $s ) {
	foreach ( (array) ( $sw[ $s ] ?? [] ) as $wid ) {
		$sw['wp_inactive_widgets'][] = $wid;
	}
	$sw[ $s ] = [];
}
update_option( 'sidebars_widgets', $sw );

// Elementor: use the theme's fonts, full container width as we set it, no default colours/fonts.
update_option( 'elementor_disable_color_schemes', 'yes' );
update_option( 'elementor_disable_typography_schemes', 'yes' );
update_option( 'elementor_experiment-container', 'active' );

// Elementor kit: global colours and fonts, so widget defaults that read them match the demo.
$kit_id = (int) get_option( 'elementor_active_kit' );
if ( $kit_id ) {
	$kit = (array) get_post_meta( $kit_id, '_elementor_page_settings', true );
	$kit['system_colors'] = [
		[ '_id' => 'primary', 'title' => 'Primary', 'color' => '#FF6B3D' ],
		[ '_id' => 'secondary', 'title' => 'Secondary', 'color' => '#7C5CFF' ],
		[ '_id' => 'text', 'title' => 'Text', 'color' => '#4A4760' ],
		[ '_id' => 'accent', 'title' => 'Accent', 'color' => '#13111F' ],
	];
	$font = static fn( $id, $title, $family, $weight ) => [ '_id' => $id, 'title' => $title, 'typography_typography' => 'custom', 'typography_font_family' => $family, 'typography_font_weight' => $weight ];
	$kit['system_typography'] = [
		$font( 'primary', 'Primary', 'Sora', '700' ),
		$font( 'secondary', 'Secondary', 'Sora', '600' ),
		$font( 'text', 'Text', 'Inter', '400' ),
		$font( 'accent', 'Accent', 'Inter', '600' ),
	];
	update_post_meta( $kit_id, '_elementor_page_settings', $kit );
	delete_post_meta( $kit_id, '_elementor_css' );
}

/* =========================================================================
 * Header and footer
 * ========================================================================= */
$logo = '<a class="rd-logo" href="' . esc_url( rd_url() ) . '" aria-label="Raw Addons home"><span class="rd-logo-mark">R</span><span class="rd-logo-text">raw<span>/</span>addons</span></a>';
$nav  = [
	[ 'Widgets', 'widgets/', '<span class="rd-count">' . $total . '</span>' ],
	[ 'Live Copy', '#live-copy', '' ],
	[ 'Shop demo', 'widgets/product-grid/', '' ],
	[ 'Pricing', 'pricing/', '' ],
	[ 'Docs', 'docs/', '' ],
	[ 'Blog', 'blog/', '' ],
];
$links = '';
foreach ( $nav as [ $label, $href, $extra ] ) {
	$url    = '#' === $href[0] ? rd_url( '/' ) . $href : rd_url( $href );
	$links .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . ' ' . $extra . '</a></li>';
}
$header_html = '<div class="rd-announce">New: <b>Live Copy</b>. Copy any block on this site and paste it into your editor. <a href="' . esc_url( rd_url( 'widgets/' ) ) . '">Try it &rarr;</a></div>'
	. '<div class="rd-head-in">' . $logo
	. '<nav class="rd-nav-wrap" aria-label="Main"><ul class="rd-nav">' . $links . '</ul></nav>'
	. '<div class="rd-head-actions"><a class="rd-btn is-line is-sm" href="' . esc_url( rd_url( 'widgets/' ) ) . '">Browse widgets</a><a class="rd-btn is-accent is-sm" href="' . esc_url( rd_url( 'pricing/' ) ) . '">Get <span class="rd-hide-sm">Raw Addons</span> Pro</a>'
	. '<button type="button" class="rd-burger" aria-label="Open menu" aria-expanded="false" data-rd-burger><i class="lucide-menu" aria-hidden="true"></i></button></div></div>';

$header = [
	rd_c(
		[ 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => rd_gap( 0 ), 'padding' => rd_pad( 0, 0, 0, 0 ), 'css_classes' => 'rd-header' ],
		[ rd_html( $header_html ) ]
	),
];

$cols = [
	'Widgets'   => [],
	'Product'   => [ [ 'Pricing', 'pricing/' ], [ 'Live Copy', '#live-copy' ], [ 'Changelog', 'blog/' ], [ 'Roadmap', 'blog/' ] ],
	'Resources' => [ [ 'Docs', 'docs/' ], [ 'Widget reference', 'docs/widgets/' ], [ 'Blog', 'blog/' ], [ 'Copy a block', 'copy-a-section-from-the-demo/' ], [ 'Header in 10 minutes', 'a-header-and-footer-in-ten-minutes/' ], [ 'Accessibility', 'our-accessibility-checklist/' ] ],
	'Company'   => [ [ 'About', '#' ], [ 'Support', '#' ], [ 'Terms', '#' ], [ 'Privacy', '#' ] ],
];
foreach ( array_slice( rd_categories(), 0, 6, true ) as $slug => $c ) {
	$cols['Widgets'][] = [ $c[0], 'widgets/#' . $slug ];
}
$footer_cols = '';
foreach ( $cols as $title => $items ) {
	$footer_cols .= '<div class="rd-foot-col"><h4>' . esc_html( $title ) . '</h4><ul>';
	foreach ( $items as [ $label, $href ] ) {
		$url          = '#' === $href ? '#' : ( '#' === $href[0] ? rd_url( '/' ) . $href : rd_url( $href ) );
		$footer_cols .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$footer_cols .= '</ul></div>';
}
$footer_html = '<div class="rd-foot-top"><div class="rd-foot-brand">' . $logo . '<p>' . $total . ' Elementor widgets with ' . $styles . ' ready-made styles. Copy a block from this site, paste it into yours, and keep building.</p>'
	. '<div class="rd-foot-social">'
	// Lucide has no brand icons, so the three brand marks are small inline SVGs.
	. '<a href="#" aria-label="X"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M17.8 3h3.1l-6.8 7.7 8 10.3h-6.3l-4.9-6.3L5.3 21H2.2l7.3-8.3L1.9 3h6.4l4.4 5.8L17.8 3zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5z"/></svg></a>'
	. '<a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="4" fill="currentColor"/><path d="M10 9l5 3-5 3z" fill="#13111f"/></svg></a>'
	. '<a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v7h4v-7h3l.5-4h-3.5V8.8c0-.5.3-.8.5-.8z"/></svg></a>'
	. '<a href="' . esc_url( get_feed_link() ) . '" aria-label="RSS feed"><i class="lucide-rss" aria-hidden="true"></i></a></div></div>'
	. $footer_cols . '</div>'
	. '<div class="rd-foot-big" aria-hidden="true">raw/addons</div>'
	. '<div class="rd-foot-bottom"><span>&copy; ' . gmdate( 'Y' ) . ' Raw Addons by DevofWP. Demo content is fictional.</span><span>Made with Elementor, Orbiq and ' . $total . ' widgets.</span></div>';
$footer = [ rd_section( 'rd-footer', [ rd_html( $footer_html ) ], [ 'padding' => rd_pad( 0, 24, 0, 24 ) ] ) ];

$h = rd_template( 'rd-header', 'Header — Raw Addons demo', 'header', $header );
$f = rd_template( 'rd-footer', 'Footer — Raw Addons demo', 'footer', $footer );
echo "header $h, footer $f\n";

/* =========================================================================
 * Home
 * ========================================================================= */

/** Card with a live widget: title bar + link to its page + the widget. */
function rd_live_card( $short, $title, $icon, array $extra = [], $grow = 1 ) {
	$url = rd_url( 'widgets/' . $short . '/' );
	return rd_c(
		[
			'content_width'  => 'full',
			'flex_direction' => 'column',
			'flex_gap'       => rd_gap( 0 ),
			'padding'        => rd_pad( 0, 0, 0, 0 ),
			'css_classes'    => 'rd-live-card',
			'width'          => rd_px( $grow, '%' ),
			'_flex_size'     => 'custom',
			'_flex_grow'     => $grow,
			'_flex_shrink'   => 1,
			'width_mobile'   => rd_px( 100, '%' ),
		],
		[
			rd_html( '<div class="rd-live-head"><h3><i class="lucide-' . esc_attr( $icon ) . '" aria-hidden="true"></i>' . esc_html( $title ) . '</h3><a href="' . esc_url( $url ) . '">All styles &rarr;</a></div>' ),
			rd_c( [ 'content_width' => 'full', 'flex_direction' => 'column', 'padding' => rd_pad( 32, 28, 32, 28 ), 'css_classes' => 'rd-live-body' ], [ rd_widget( $short, $extra ) ] ),
		]
	);
}
function rd_live_row( array $cards ) {
	return rd_section(
		'rd-live',
		[ rd_c( [ 'content_width' => 'full', 'flex_direction' => 'row', 'flex_direction_mobile' => 'column', 'flex_gap' => rd_gap( 28 ), 'flex_wrap' => 'nowrap', 'padding' => rd_pad( 0, 0, 0, 0 ), 'css_classes' => 'rd-live-row' ], $cards ) ]
	);
}

$hero_html = '<div class="rd-hero">'
	. '<a class="rd-pill" href="#live-copy"><b>New</b>Live Copy: paste any block from this site into yours <span aria-hidden="true">&rarr;</span></a>'
	. '<h1>Elementor widgets that ship <em>finished pages</em></h1>'
	. '<p class="rd-lead">' . $total . ' widgets and ' . $styles . ' ready-made styles for content, shops, blogs and scroll-driven motion. Pick a style, press Copy, paste it into your editor.</p>'
	. '<div class="rd-hero-actions"><a class="rd-btn is-accent" href="' . esc_url( rd_url( 'widgets/' ) ) . '">Browse ' . $total . ' widgets <i class="lucide-arrow-right" aria-hidden="true"></i></a><a class="rd-btn is-ghost" href="' . esc_url( rd_url( 'pricing/' ) ) . '">Compare Free and Pro</a></div>'
	. '<div class="rd-hero-proof"><span><i class="lucide-check"></i>' . $free_n . ' widgets free forever</span><span><i class="lucide-check"></i>Loads only the CSS a page uses</span><span><i class="lucide-check"></i>Works with any theme</span></div>'
	. '</div>';

// Three framed live widgets rising out of the hero.
$shot = static function ( $label, $el, $class = '' ) {
	return rd_c(
		[ 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => rd_gap( 0 ), 'padding' => rd_pad( 14, 14, 0, 14 ), 'css_classes' => 'rd-shot ' . $class, 'overflow' => 'hidden' ],
		[
			rd_c(
				[ 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => rd_gap( 0 ), 'padding' => rd_pad( 0, 0, 0, 0 ), 'css_classes' => 'rd-shot-in', 'overflow' => 'hidden' ],
				[
					rd_html( '<div class="rd-shot-bar"><i></i><i></i><i></i><span>' . esc_html( $label ) . '</span></div>' ),
					rd_c( [ 'content_width' => 'full', 'flex_direction' => 'column', 'padding' => rd_pad( 22, 22, 22, 22 ), 'css_classes' => 'rd-shot-body' ], [ $el ] ),
				]
			),
		]
	);
};
$showcase = rd_c(
	[ 'content_width' => 'full', 'flex_direction' => 'row', 'flex_gap' => rd_gap( 20 ), 'flex_align_items' => 'flex-end', 'padding' => rd_pad( 0, 0, 0, 0 ), 'css_classes' => 'rd-showcase-row' ],
	[
		$shot( 'testimonial', rd_widget( 'testimonial', [ 'columns' => '1', 'columns_tablet' => '1', 'columns_mobile' => '1' ] ), 'is-side' ),
		$shot( 'pricing-table', rd_widget( 'pricing-table' ), 'is-main' ),
		$shot( 'skill-bars', rd_widget( 'skill-bars' ), 'is-side' ),
	]
);

$stats_html = '<div class="rd-stats">'
	. '<div class="rd-stat"><b>' . $total . '<span>+</span></b><p>Widgets for Elementor</p></div>'
	. '<div class="rd-stat"><b>' . $styles . '</b><p>Ready-made styles to copy</p></div>'
	. '<div class="rd-stat"><b>' . $ncats . '</b><p>Widget groups, from content to checkout</p></div>'
	. '<div class="rd-stat"><b>1<span>-click</span></b><p>Copy from this site to yours</p></div>'
	. '</div>';

$cat_tiles = '';
foreach ( rd_categories() as $slug => $c ) {
	$n = count( array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug ) );
	if ( ! $n ) {
		continue;
	}
	$cat_tiles .= '<a class="rd-cat" href="' . esc_url( rd_url( 'widgets/#' . $slug ) ) . '" style="--rd-cat:' . esc_attr( $c[2] ) . '"><span class="rd-cat-icon"><i class="lucide-' . esc_attr( $c[1] ) . '" aria-hidden="true"></i></span><span class="rd-cat-count">' . $n . '</span><span class="rd-cat-title">' . esc_html( $c[0] ) . '</span><span class="rd-cat-desc">' . esc_html( $c[3] ) . '</span></a>';
}
$cat_tiles .= '<a class="rd-cat is-all" href="' . esc_url( rd_url( 'widgets/' ) ) . '" style="--rd-cat:#FF6B3D"><span class="rd-cat-icon"><i class="lucide-layout-grid" aria-hidden="true"></i></span><span class="rd-cat-count">' . $total . '</span><span class="rd-cat-title">All widgets</span><span class="rd-cat-desc">Search the whole library by name or job.</span></a>';
$cats_intro = '<div class="rd-intro"><div><div class="rd-kicker">' . $ncats . ' groups</div><h2 class="rd-h2">A widget for every part of the page</h2><p>From the first heading to the last checkout field. Each group opens on the widget library, filtered.</p></div><a class="rd-btn is-ink" href="' . esc_url( rd_url( 'widgets/' ) ) . '">See all ' . $total . ' widgets</a></div>';

$live_intro = '<div class="rd-intro"><div><div class="rd-kicker">Live, not screenshots</div><h2 class="rd-h2">These are the real widgets, running on this page</h2><p>Every block below is the widget itself with its demo settings. Open any of them to see the rest of its styles.</p></div></div>';

$copy_html = '<div class="rd-split" id="live-copy"><div>'
	. '<div class="rd-kicker is-light">Live Copy</div><h2 class="rd-h2">See a style you like? Copy it.</h2>'
	. '<p class="rd-lead" style="color:#c9c6d9">Every block on this site has a Copy button. Right-click in your own Elementor editor, choose Raw Addons Live Paste, and the block lands with its settings and images.</p>'
	. '<ul class="rd-checks"><li><i class="lucide-check"></i>Images are imported into your media library</li><li><i class="lucide-check"></i>Warns you before pasting a Pro widget on a free site</li><li><i class="lucide-check"></i>Falls back to Elementor’s own “Paste from other site”</li></ul>'
	. '<a class="rd-btn is-accent" href="' . esc_url( rd_url( 'widgets/' ) ) . '">Find a block to copy</a></div>'
	. '<div class="rd-visual"><div class="rd-flow">'
	. '<div class="rd-flow-card is-demo"><div><b>Pricing Table · Style 02</b><small>rawaddons demo</small></div><span class="rd-flow-copy"><i class="lucide-copy"></i> Copy</span></div>'
	. '<div class="rd-flow-arrow"><i class="lucide-arrow-down"></i></div>'
	. '<div class="rd-flow-editor"><div class="rd-flow-panel"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div><div class="rd-flow-canvas"><div class="rd-flow-block"></div><div class="rd-flow-block"></div><div class="rd-flow-block"></div>'
	. '<div class="rd-flow-menu"><div><i class="eicon-edit"></i>Edit Container</div><div><i class="eicon-copy"></i>Duplicate</div><hr><div>Copy</div><div>Paste</div><hr><div class="is-on"><i class="lucide-clipboard-paste"></i>Raw Addons Live Paste</div></div></div></div>'
	. '</div></div></div>';

$feats = [
	[ 'gauge', 'Loads only what a page uses', 'Each widget has its own stylesheet and script, and a page only loads the ones it contains.' ],
	[ 'palette', 'Follows your global styles', 'Colours and fonts come from your Elementor kit, so new widgets match the site on day one.' ],
	[ 'smartphone', 'Responsive by default', 'Every layout has tablet and phone settings and collapses sensibly without them.' ],
	[ 'accessibility', 'Keyboard and screen reader friendly', 'Real links and buttons, visible focus, and reduced motion respected by every animation.' ],
	[ 'toggle-right', 'Switch off what you do not use', 'Turn widgets on and off in one screen. Disabled widgets do not load at all.' ],
	[ 'layout-panel-top', 'Header and footer builder', 'Pro replaces your theme’s header and footer with templates you build in Elementor.' ],
];
$feat_html = '<div class="rd-intro is-center"><div><div class="rd-kicker is-light">Under the hood</div><h2 class="rd-h2">Fast pages, not just pretty ones</h2></div></div><div class="rd-feats">';
foreach ( $feats as [ $i, $t, $d ] ) {
	$feat_html .= '<div class="rd-feat"><i class="lucide-' . $i . '" aria-hidden="true"></i><h3>' . esc_html( $t ) . '</h3><p>' . esc_html( $d ) . '</p></div>';
}
$feat_html .= '</div>';

function rd_plans_html( $free_n, $pro_n, $total ) {
	$plans = [
		[ 'Free', 'For your first site', '$0', 'forever', false, [ $free_n . ' widgets', 'Layouts 1–3 of every widget', 'Live Paste from this site', 'Unlimited sites', 'Community support' ], 'Download free', 'is-line' ],
		[ 'Pro', 'For freelancers', '$49', 'per year, 1 site', true, [ 'All ' . $total . ' widgets', 'Every style of every widget', 'Header and footer builder', 'WooCommerce page widgets', 'Priority email support' ], 'Get Pro', 'is-accent' ],
		[ 'Agency', 'For studios and teams', '$149', 'per year, unlimited sites', false, [ 'Everything in Pro', 'Unlimited client sites', 'White-label settings page', 'Early access to new widgets', 'Support within one working day' ], 'Get Agency', 'is-ink' ],
	];
	$html = '<div class="rd-plans">';
	foreach ( $plans as [ $name, $sub, $price, $per, $hot, $items, $cta, $btn ] ) {
		$html .= '<div class="rd-plan' . ( $hot ? ' is-hot' : '' ) . '">' . ( $hot ? '<span class="rd-plan-flag">Most popular</span>' : '' )
			. '<h3>' . $name . '</h3><p class="rd-plan-sub">' . $sub . '</p><div class="rd-plan-price"><b>' . $price . '</b><span>' . $per . '</span></div><ul class="rd-checks">';
		foreach ( $items as $it ) {
			$html .= '<li><i class="lucide-check"></i>' . esc_html( $it ) . '</li>';
		}
		$html .= '</ul><a class="rd-btn ' . $btn . '" href="#">' . $cta . '</a></div>';
	}
	return $html . '</div>';
}

$faces  = rd_portraits();
$q_img  = static fn( $i ) => wp_get_attachment_image_url( $faces[ $i ] ?? 0, 'thumbnail' );
$quotes = '<div class="rd-quotes">'
	. '<div class="rd-quote is-big"><div class="rd-stars">★★★★★</div><blockquote>“We rebuilt our agency site in two days by copying blocks from the demo and changing the words. The pricing table alone saved a morning.”</blockquote><div class="rd-who"><img src="' . esc_url( $q_img( 4 ) ) . '" alt=""><div><b>Leila Haddad</b><span>Founder, Northlight Studio</span></div></div></div>'
	. '<div class="rd-quote"><div class="rd-stars">★★★★★</div><blockquote>“The product widgets finally let me lay out a Woo page the way the client drew it.”</blockquote><div class="rd-who"><img src="' . esc_url( $q_img( 7 ) ) . '" alt=""><div><b>Arjun Mehta</b><span>Freelance developer</span></div></div></div>'
	. '<div class="rd-quote"><div class="rd-stars">★★★★★</div><blockquote>“Page speed went up after we switched, because only the widgets in use load.”</blockquote><div class="rd-who"><img src="' . esc_url( $q_img( 10 ) ) . '" alt=""><div><b>Clara Jensen</b><span>Marketing lead, Fjord Coffee</span></div></div></div>'
	. '</div>';

function rd_faq_html( $intro = true ) {
	$faq = [
		[ 'Does Live Paste work with the free plugin?', 'Yes. Install Raw Addons on your site, open the Elementor editor, right-click and choose Raw Addons Live Paste. Blocks that use Pro widgets need Raw Addons Pro, and the editor tells you before it pastes.' ],
		[ 'Do the images come with a pasted block?', 'Yes. Elementor imports them into your media library when you paste, so the block does not depend on this site afterwards.' ],
		[ 'Will it slow my site down?', 'Each widget ships its own small stylesheet and script, and a page only loads the ones it uses. Widgets you switch off in the settings do not load at all.' ],
		[ 'Does it work with my theme?', 'Raw Addons works with any theme that supports Elementor. This demo runs on Orbiq.' ],
		[ 'Can I use Pro on client sites?', 'The Pro plan covers one site. The Agency plan covers unlimited sites, including client work.' ],
	];
	$html = '<div class="rd-faq"><div>' . ( $intro ? '<div class="rd-kicker">Questions</div><h2 class="rd-h2">Asked and answered</h2><p>Still unsure? Write to support and a developer will answer, usually the same day.</p>' : '' ) . '</div><div>';
	foreach ( $faq as $i => [ $q, $a ] ) {
		$html .= '<details' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $q ) . '</summary><p>' . esc_html( $a ) . '</p></details>';
	}
	return $html . '</div></div>';
}

$home = [
	rd_section( 'rd-band is-ink rd-hero-band', [ rd_html( $hero_html ), $showcase ] ),
	rd_section( 'rd-stats-band', [ rd_html( $stats_html ) ] ),
	rd_section( 'rd-band', [ rd_html( $cats_intro . '<div class="rd-cats">' . $cat_tiles . '</div>' ) ] ),
	rd_section( 'rd-band is-soft rd-live-intro', [ rd_html( $live_intro ) ], [ 'padding' => rd_pad( 0, 24, 0, 24 ) ] ),
	rd_live_row( [ rd_live_card( 'post-grid', 'Post Grid', 'grid-3x3', [ 'post_limit' => '3' ] ) ] ),
	rd_live_row( [ rd_live_card( 'countdown', 'Countdown', 'timer' ), rd_live_card( 'advanced-accordion', 'Advanced Accordion', 'rows-4' ) ] ),
	rd_live_row( [ rd_live_card( 'product-grid', 'Product Grid', 'shopping-bag', [ 'limit' => 4, 'columns' => '4' ] ) ] ),
	rd_live_row( [ rd_live_card( 'testimonial-carousel', 'Testimonial Carousel', 'message-square-quote', [], 2 ), rd_live_card( 'fun-factor', 'Fun Factor', 'zap' ) ] ),
	rd_section( 'rd-band is-ink', [ rd_html( $copy_html ) ] ),
	rd_section( 'rd-band is-ink rd-feats-band', [ rd_html( $feat_html ) ], [ 'padding' => rd_pad( 0, 24, 0, 24 ) ] ),
	rd_section( 'rd-band', [ rd_html( '<div class="rd-intro is-center"><div><div class="rd-kicker">Pricing</div><h2 class="rd-h2">Start free. Upgrade when a page needs more.</h2></div></div>' . rd_plans_html( $free_n, $pro_n, $total ) ) ] ),
	rd_section( 'rd-band is-soft', [ rd_html( '<div class="rd-intro"><div><div class="rd-kicker">Loved by builders</div><h2 class="rd-h2">What people make with it</h2></div></div>' . $quotes ) ] ),
	rd_section( 'rd-band', [ rd_html( rd_faq_html() ) ] ),
	rd_section( 'rd-band rd-cta-band', [ rd_html( '<div class="rd-cta"><div><h2>Your next page is already half built.</h2><p>Open the widget library, copy the blocks you like, and spend the afternoon on the words instead.</p></div><div class="rd-cta-actions"><a class="rd-btn is-light" href="' . esc_url( rd_url( 'pricing/' ) ) . '">See pricing</a><a class="rd-btn is-accent" href="' . esc_url( rd_url( 'widgets/' ) ) . '">Browse widgets</a></div></div>' ) ] ),
];
$home_id = rd_save_page( 'home', 'Home', $home );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );

/* =========================================================================
 * Pricing
 * ========================================================================= */
$rows = [
	[ 'Widgets', $free_n, $total, $total ],
	[ 'Styles per widget', 'Layouts 1–3', 'All', 'All' ],
	[ 'Live Paste from the demo', 1, 1, 1 ],
	[ 'WooCommerce grids and carts', 1, 1, 1 ],
	[ 'Cart, checkout and account widgets', 0, 1, 1 ],
	[ 'Header and footer builder', 0, 1, 1 ],
	[ 'Scroll effects (GSAP)', 0, 1, 1 ],
	[ 'Charts', 0, 1, 1 ],
	[ 'Sites', 'Unlimited', '1', 'Unlimited' ],
	[ 'Support', 'Community', 'Priority email', 'One working day' ],
];
$table = '<div class="rd-compare-wrap"><table class="rd-compare"><thead><tr><th>Compare plans</th><th>Free</th><th>Pro</th><th>Agency</th></tr></thead><tbody>';
foreach ( $rows as $r ) {
	$table .= '<tr><td>' . esc_html( $r[0] ) . '</td>';
	foreach ( array_slice( $r, 1 ) as $v ) {
		$table .= '<td>' . ( 1 === $v ? '<i class="lucide-check" aria-label="Included"></i>' : ( 0 === $v ? '<i class="lucide-minus" aria-label="Not included"></i>' : esc_html( (string) $v ) ) ) . '</td>';
	}
	$table .= '</tr>';
}
$table .= '</tbody></table></div>';

$pricing = [
	rd_section( 'rd-band is-ink rd-phero-band', [ rd_html( '<div class="rd-phero"><div class="rd-kicker is-light">Pricing</div><h1 class="rd-h1">One plugin. Pay only when you need more.</h1><p class="rd-lead">' . $free_n . ' widgets are free for any number of sites. Pro unlocks all ' . $total . ', every style and the theme builder.</p></div>' ) ] ),
	rd_section( 'rd-band', [ rd_html( rd_plans_html( $free_n, $pro_n, $total ) ) ] ),
	rd_section( 'rd-band is-soft', [ rd_html( '<div class="rd-intro"><div><div class="rd-kicker">Side by side</div><h2 class="rd-h2">What each plan includes</h2></div></div>' . $table ) ] ),
	rd_section( 'rd-band', [ rd_html( rd_faq_html() ) ] ),
	rd_section( 'rd-band rd-cta-band', [ rd_html( '<div class="rd-cta"><div><h2>Not sure yet? Copy a few blocks first.</h2><p>Everything on this site works with the free plugin, apart from the widgets marked Pro.</p></div><div class="rd-cta-actions"><a class="rd-btn is-accent" href="' . esc_url( rd_url( 'widgets/' ) ) . '">Browse widgets</a></div></div>' ) ] ),
];
rd_save_page( 'pricing', 'Pricing', $pricing );

/* =========================================================================
 * Blog page + menu
 * ========================================================================= */
$blog = get_page_by_path( 'blog' );
$blog = $blog ? $blog->ID : wp_insert_post( [ 'post_title' => 'Blog', 'post_name' => 'blog', 'post_type' => 'page', 'post_status' => 'publish' ] );
update_option( 'page_for_posts', $blog );

// A real WP menu for theme screens and the Nav Menu widget demo.
$menu = wp_get_nav_menu_object( 'Main' );
$mid  = $menu ? $menu->term_id : wp_create_nav_menu( 'Main' );
foreach ( (array) wp_get_nav_menu_items( $mid ) as $item ) {
	wp_delete_post( $item->ID, true );
}
foreach ( [ [ 'Home', rd_url() ], [ 'Widgets', rd_url( 'widgets/' ) ], [ 'Pricing', rd_url( 'pricing/' ) ], [ 'Docs', rd_url( 'docs/' ) ], [ 'Blog', rd_url( 'blog/' ) ] ] as $i => [ $t, $u ] ) {
	wp_update_nav_menu_item( $mid, 0, [ 'menu-item-title' => $t, 'menu-item-url' => $u, 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1 ] );
}
$locs = get_theme_mod( 'nav_menu_locations', [] );
foreach ( array_keys( get_registered_nav_menus() ) as $loc ) {
	$locs[ $loc ] = $mid;
}
set_theme_mod( 'nav_menu_locations', $locs );

\Elementor\Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( "home $home_id · $total widgets · $styles styles · $ncats groups" );
