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
 * Menus (real WP menus: the header and footer Nav Menu widgets read them)
 * ========================================================================= */

/** Create or refill a WP menu; returns its slug. */
function rd_menu( $name, array $items ) {
	$menu = wp_get_nav_menu_object( $name );
	$mid  = $menu ? $menu->term_id : wp_create_nav_menu( $name );
	foreach ( (array) wp_get_nav_menu_items( $mid ) as $item ) {
		wp_delete_post( $item->ID, true );
	}
	foreach ( $items as $i => [ $title, $href ] ) {
		$url = '#' === $href ? '#' : ( '#' === $href[0] ? rd_url( '/' ) . $href : rd_url( $href ) );
		wp_update_nav_menu_item( $mid, 0, [ 'menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1 ] );
	}
	return wp_get_nav_menu_object( $mid )->slug;
}

$main_menu = rd_menu( 'Main', [ [ 'Widgets', 'widgets/' ], [ 'Live Copy', '#live-copy' ], [ 'Shop demo', 'widgets/product-grid/' ], [ 'Pricing', 'pricing/' ], [ 'Docs', 'docs/' ], [ 'Blog', 'blog/' ] ] );
$locs      = get_theme_mod( 'nav_menu_locations', [] );
foreach ( array_keys( get_registered_nav_menus() ) as $loc ) {
	$locs[ $loc ] = wp_get_nav_menu_object( $main_menu )->term_id;
}
set_theme_mod( 'nav_menu_locations', $locs );

$foot_cols = [
	'Widgets'   => [],
	'Product'   => [ [ 'Pricing', 'pricing/' ], [ 'Live Copy', '#live-copy' ], [ 'Changelog', 'blog/' ], [ 'Roadmap', 'blog/' ] ],
	'Resources' => [ [ 'Docs', 'docs/' ], [ 'Widget reference', 'docs/widgets/' ], [ 'Blog', 'blog/' ], [ 'Copy a block', 'copy-a-section-from-the-demo/' ], [ 'Header in 10 minutes', 'a-header-and-footer-in-ten-minutes/' ], [ 'Accessibility', 'our-accessibility-checklist/' ] ],
	'Company'   => [ [ 'About', '#' ], [ 'Support', '#' ], [ 'Terms', '#' ], [ 'Privacy', '#' ] ],
];
foreach ( array_slice( rd_categories(), 0, 6, true ) as $slug => $c ) {
	$foot_cols['Widgets'][] = [ $c[0], 'widgets/#' . $slug ];
}
$foot_menus = [];
foreach ( $foot_cols as $title => $items ) {
	$foot_menus[ $title ] = rd_menu( 'Footer — ' . $title, $items );
}

/* =========================================================================
 * Header and footer (Raw Addons Pro builder templates)
 * ========================================================================= */
$logo_dark  = rd_media( 'visuals/logo-dark.png', 'Raw Addons' );
$logo_light = rd_media( 'visuals/logo-light.png', 'Raw Addons' );
$logo       = static fn( $id ) => rd_w( 'raw-addons-site-logo', [ 'logo_source' => 'custom', 'custom_logo_image' => rd_img( $id ), 'alt_text' => 'Raw Addons home', 'link_to' => 'home', 'logo_width' => rd_px( 164 ), 'logo_width_mobile' => rd_px( 140 ) ] );

$header = [
	rd_c(
		array_merge(
			[ 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => rd_gap( 0 ), 'padding' => rd_pad( 0, 0, 0, 0 ), 'background_background' => 'classic', 'background_color' => 'rgba(255,255,255,0.92)' ],
			rd_border( 0, 0, 1, 0 )
		),
		[
			rd_kit( 'notice-box', [ 'look' => 'bar', 'icon' => [ 'value' => '', 'library' => '' ], 'text' => 'New: <b>Live Copy</b>. Copy any block on this site and paste it into your editor.', 'link_text' => 'Try it', 'link' => rd_link( rd_url( 'widgets/' ) ) ] ),
			rd_c(
				[
					'content_width'         => 'boxed',
					'boxed_width'           => rd_px( 1288 ),
					'flex_direction'        => 'row',
					'flex_justify_content'  => 'space-between',
					'flex_align_items'      => 'center',
					'flex_wrap'             => 'nowrap',
					'flex_gap'              => rd_gap( 24 ),
					'min_height'            => rd_px( 72 ),
					'padding'               => rd_pad( 0, 24, 0, 24 ),
					'padding_mobile'        => rd_pad( 0, 16, 0, 16 ),
				],
				[
					$logo( $logo_dark ),
					rd_w(
						'raw-addons-nav-menu',
						[
							'menu'             => $main_menu,
							'layout'           => 'horizontal',
							'align'            => 'center',
							'aria_label'       => 'Main',
							'collapse'         => 'no',
							'collapse_tablet'  => 'yes',
							'collapse_mobile'  => 'yes',
							'item_gap'         => rd_px( 4 ),
							'item_padding'     => rd_pad( 11, 14, 11, 14 ),
							'item_color'       => '#4A4760',
							'item_color_hover' => '#13111F',
							'item_bg_hover'    => '#F0EDF7',
							'item_radius'      => rd_px( 10 ),
							'_flex_grow'       => 1,
							'_flex_size'       => 'grow',
						]
					),
					rd_kit( 'button-group', [ 'buttons' => [ rd_btn( 'Browse widgets', rd_url( 'widgets/' ), 'line', 'sm' ), rd_btn( 'Get Pro', rd_url( 'pricing/' ), 'accent', 'sm' ) ], 'hide_on_tablet' => 'yes', 'align' => 'flex-end' ] ),
				]
			),
		]
	),
];

$col_head = static fn( $t ) => rd_kit( 'section-intro', [ 'kicker' => $t, 'title' => '', 'description' => '', 'scheme' => 'dark', 'size' => 'sm' ] );
$foot_nav = static fn( $slug ) => rd_w(
	'raw-addons-nav-menu',
	[
		'menu'             => $slug,
		'layout'           => 'vertical',
		'collapse'         => 'no',
		'collapse_tablet'  => 'no',
		'collapse_mobile'  => 'no',
		'item_gap'         => rd_px( 4 ),
		'item_padding'     => rd_pad( 4, 0, 4, 0 ),
		'item_color'       => '#CFCBE0',
		'item_color_hover' => '#FFFFFF',
		'item_bg_hover'    => 'rgba(0,0,0,0)',
	]
);
$foot_cols_el = [
	rd_colw(
		[
			$logo( $logo_light ),
			rd_kit( 'section-intro', [ 'kicker' => '', 'title' => '', 'description' => $total . ' Elementor widgets with ' . $styles . ' ready-made styles. Copy a block from this site, paste it into yours, and keep building.', 'scheme' => 'dark', 'size' => 'sm', 'text_width' => rd_px( 340 ) ] ),
			rd_w(
				'raw-addons-social-icon',
				[
					'layout'            => 'layout-2',
					'alignment'         => 'left',
					'icon_color_global' => '#CFCBE0',
					'bg_color_global'   => 'rgba(255,255,255,0.06)',
					'icons'             => [
						rd_row( [ 'icon' => [ 'value' => 'fab fa-x-twitter', 'library' => 'fa-brands' ], 'label' => 'X', 'url' => rd_link( '#' ) ] ),
						rd_row( [ 'icon' => [ 'value' => 'fab fa-youtube', 'library' => 'fa-brands' ], 'label' => 'YouTube', 'url' => rd_link( '#' ) ] ),
						rd_row( [ 'icon' => [ 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ], 'label' => 'Facebook', 'url' => rd_link( '#' ) ] ),
						rd_row( [ 'icon' => rd_ico( 'rss' ), 'label' => 'RSS feed', 'url' => rd_link( get_feed_link() ) ] ),
					],
				]
			),
		],
		30,
		[ 'flex_gap' => rd_gap( 18 ), 'width_tablet' => rd_px( 100, '%' ) ]
	),
];
foreach ( $foot_menus as $title => $slug ) {
	$foot_cols_el[] = rd_colw( [ $col_head( $title ), $foot_nav( $slug ) ], 15, [ 'width_tablet' => rd_px( 46, '%' ), 'width_mobile' => rd_px( 46, '%' ) ] );
}
$small = static fn( $text ) => rd_w( 'text-editor', [ 'editor' => '<p>' . esc_html( $text ) . '</p>', 'text_color' => '#A9A5BD', 'typography_typography' => 'custom', 'typography_font_size' => rd_px( 14 ) ] );

$footer = [
	rd_band(
		'ink',
		[
			rd_cols( $foot_cols_el, 40, [ 'flex_align_items' => 'flex-start', 'flex_wrap' => 'nowrap', 'flex_wrap_tablet' => 'wrap', 'flex_direction_tablet' => 'row' ] ),
			rd_w(
				'heading',
				[
					'title'                        => 'raw/addons',
					'header_size'                  => 'div',
					'align'                        => 'center',
					'title_color'                  => 'rgba(0,0,0,0)',
					'typography_typography'        => 'custom',
					'typography_font_family'       => 'Sora',
					'typography_font_weight'       => '800',
					'typography_font_size'         => rd_px( 11, 'vw' ),
					'typography_line_height'       => rd_px( 0.8, 'em' ),
					'typography_letter_spacing'    => rd_px( -0.06, 'em' ),
					'text_stroke_text_stroke_type' => 'yes',
					'text_stroke_text_stroke'      => rd_px( 1 ),
					'text_stroke_stroke_color'     => 'rgba(255,255,255,0.14)',
				]
			),
			rd_cols(
				[ $small( '© ' . gmdate( 'Y' ) . ' Raw Addons by DevofWP. Demo content is fictional.' ), $small( 'Made with Elementor, Orbiq and ' . $total . ' widgets.' ) ],
				16,
				array_merge( [ 'flex_justify_content' => 'space-between', 'flex_wrap' => 'wrap', 'padding' => rd_pad( 24, 0, 0, 0 ) ], rd_border( 1, 0, 0, 0, 'rgba(255,255,255,0.08)' ) )
			),
		],
		[ 'padding' => rd_pad( 80, 24, 32, 24 ), 'padding_mobile' => rd_pad( 56, 16, 24, 16 ), 'flex_gap' => rd_gap( 40 ) ]
	),
];

$h = rd_template( 'rd-header', 'Header — Raw Addons demo', 'header', $header );
$f = rd_template( 'rd-footer', 'Footer — Raw Addons demo', 'footer', $footer );
echo "header $h, footer $f\n";

/* =========================================================================
 * Shared sections (Home and Pricing)
 * ========================================================================= */

function rd_plans( $free_n, $total ) {
	$plans = [
		[ 'Free', 'For your first site', '0', 'forever', false, [ $free_n . ' widgets', 'Layouts 1–3 of every widget', 'Live Paste from this site', 'Unlimited sites', 'Community support' ], 'Download free' ],
		[ 'Pro', 'For freelancers', '49', 'per year, 1 site', true, [ 'All ' . $total . ' widgets', 'Every style of every widget', 'Header and footer builder', 'WooCommerce page widgets', 'Priority email support' ], 'Get Pro' ],
		[ 'Agency', 'For studios and teams', '149', 'per year, unlimited sites', false, [ 'Everything in Pro', 'Unlimited client sites', 'White-label settings page', 'Early access to new widgets', 'Support within one working day' ], 'Get Agency' ],
	];
	$cols = [];
	foreach ( $plans as [ $name, $sub, $price, $per, $hot, $items, $cta ] ) {
		$cols[] = rd_colw(
			[
				rd_w(
					'raw-addons-pricing-table',
					[
						'layout'             => 'style-1',
						'pricing_icon'       => [ 'value' => '', 'library' => '' ],
						'title'              => $name,
						'enable_badge'       => $hot ? 'yes' : '',
						'featured_text'      => 'Most popular',
						'subtitle'           => $sub,
						'currency_symbol'    => '$',
						'price'              => $price,
						'period'             => $per,
						'faature_list_title' => '',
						'list_icon'          => rd_ico( 'check' ),
						'list'               => array_map( static fn( $t ) => rd_row( [ 'faature_title' => $t ] ), $items ),
						'btn_text'           => $cta,
						'link'               => rd_link( '#' ),
						'info'               => '',
						// Demo palette: ink price, accent buttons and ticks.
						'price_color'              => '#13111F',
						'price_symbol_color'       => '#13111F',
						'feature_icon_color'       => '#FF6B3D',
						'button_color'             => '#FFFFFF',
						'button_hover_color'       => '#FFFFFF',
						'button_bg_background'     => 'classic',
						'button_bg_color'          => $hot ? '#FF6B3D' : '#13111F',
						'button_border_radius'     => [ 'unit' => 'px', 'top' => '999', 'right' => '999', 'bottom' => '999', 'left' => '999', 'isLinked' => true ],
						'is_featured_bg_color'     => '#FF6B3D',
					]
				),
			],
			33
		);
	}
	return rd_cols( $cols, 20, [ 'flex_align_items' => 'stretch' ] );
}

function rd_faq_band() {
	$faq   = [
		[ 'Does Live Paste work with the free plugin?', 'Yes. Install Raw Addons on your site, open the Elementor editor, right-click and choose Raw Addons Live Paste. Blocks that use Pro widgets need Raw Addons Pro, and the editor tells you before it pastes.' ],
		[ 'Do the images come with a pasted block?', 'Yes. Elementor imports them into your media library when you paste, so the block does not depend on this site afterwards.' ],
		[ 'Will it slow my site down?', 'Each widget ships its own small stylesheet and script, and a page only loads the ones it uses. Widgets you switch off in the settings do not load at all.' ],
		[ 'Does it work with my theme?', 'Raw Addons works with any theme that supports Elementor. This demo runs on Orbiq.' ],
		[ 'Can I use Pro on client sites?', 'The Pro plan covers one site. The Agency plan covers unlimited sites, including client work.' ],
	];
	$items = [];
	foreach ( $faq as $i => [ $q, $a ] ) {
		$items[] = rd_row( [ 'title' => $q, 'content' => '<p>' . esc_html( $a ) . '</p>', 'default_open' => 0 === $i ? 'yes' : '' ] );
	}
	return rd_band(
		'white',
		[
			rd_cols(
				[
					rd_colw( [ rd_kit( 'section-intro', [ 'kicker' => 'Questions', 'title' => 'Asked and answered', 'description' => 'Still unsure? Write to support and a developer will answer, usually the same day.' ] ) ], 40 ),
					rd_colw( [ rd_widget( 'advanced-accordion', [ 'items' => $items ] ) ], 60 ),
				],
				64,
				[ 'flex_align_items' => 'flex-start' ]
			),
		]
	);
}

/* =========================================================================
 * Home
 * ========================================================================= */

/** Card with a live widget: Panel Header (title + link to its page) over the widget. */
function rd_live_card( $short, $title, $icon, array $extra = [], $grow = 1 ) {
	return rd_c(
		array_merge(
			[
				'content_width'  => 'full',
				'flex_direction' => 'column',
				'flex_gap'       => rd_gap( 0 ),
				'padding'        => rd_pad( 0, 0, 0, 0 ),
				'width'          => rd_px( $grow, '%' ),
				'_flex_size'     => 'custom',
				'_flex_grow'     => $grow,
				'_flex_shrink'   => 1,
				'width_mobile'   => rd_px( 100, '%' ),
				'overflow'       => 'hidden',
				'background_background' => 'classic',
				'background_color'      => '#FFFFFF',
			],
			rd_border( 1, 1, 1, 1 ),
			rd_radius( 24 ),
			rd_shadow()
		),
		[
			rd_kit( 'panel-header', [ 'look' => 'title', 'icon' => rd_ico( $icon ), 'title' => $title, 'action' => 'link', 'action_text' => 'All styles', 'action_link' => rd_link( rd_url( 'widgets/' . $short . '/' ) ) ] ),
			rd_box( [ rd_widget( $short, $extra ) ], [ 'padding' => rd_pad( 32, 28, 32, 28 ), 'padding_mobile' => rd_pad( 24, 16, 24, 16 ), 'flex_justify_content' => 'center', '_flex_grow' => 1, '_flex_size' => 'grow' ] ),
		]
	);
}
function rd_live_row( array $cards ) {
	return rd_cols( $cards, 28, [ 'flex_align_items' => 'stretch' ] );
}

// Three framed live widgets rising out of the hero (browser-window frames).
$shot = static function ( $label, $el, $main ) {
	return rd_c(
		array_merge(
			[
				'content_width'         => 'full',
				'flex_direction'        => 'column',
				'flex_gap'              => rd_gap( 0 ),
				'padding'               => rd_pad( 14, 14, 0, 14 ),
				'width'                 => rd_px( $main ? 40 : 30, '%' ),
				'width_tablet'          => rd_px( 100, '%' ),
				'min_height'            => rd_px( $main ? 470 : 400 ),
				'overflow'              => 'hidden',
				'background_background' => 'classic',
				'background_color'      => 'rgba(255,255,255,0.07)',
				'border_radius'         => [ 'unit' => 'px', 'top' => '22', 'right' => '22', 'bottom' => '0', 'left' => '0', 'isLinked' => false ],
			],
			rd_border( 1, 1, 0, 1, 'rgba(255,255,255,0.12)' ),
			$main ? [] : [ 'hide_tablet' => 'hidden-tablet', 'hide_mobile' => 'hidden-mobile' ]
		),
		[
			rd_c(
				[
					'content_width'         => 'full',
					'flex_direction'        => 'column',
					'flex_gap'              => rd_gap( 0 ),
					'padding'               => rd_pad( 0, 0, 0, 0 ),
					'overflow'              => 'hidden',
					'_flex_grow'            => 1,
					'_flex_size'            => 'grow',
					'background_background' => 'classic',
					'background_color'      => '#FFFFFF',
					'border_radius'         => [ 'unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '0', 'left' => '0', 'isLinked' => false ],
				],
				[
					rd_kit( 'panel-header', [ 'look' => 'window', 'title' => $label ] ),
					rd_box( [ $el ], [ 'padding' => rd_pad( 22, 22, 22, 22 ), 'overflow' => 'hidden' ] ),
				]
			),
		]
	);
};

$hero = rd_band(
	'glow',
	[
		rd_kit(
			'hero-banner',
			[
				'pill_badge'      => 'New',
				'pill_text'       => 'Live Copy: paste any block from this site into yours',
				'pill_link'       => rd_link( '#live-copy' ),
				'title'           => 'Elementor widgets that ship finished pages',
				'highlight'       => 'finished pages',
				'highlight_style' => 'gradient',
				'size'            => 'xl',
				'align'           => 'center',
				'description'     => $total . ' widgets and ' . $styles . ' ready-made styles for content, shops, blogs and scroll-driven motion. Pick a style, press Copy, paste it into your editor.',
				'buttons'         => [ rd_btn( 'Browse ' . $total . ' widgets', rd_url( 'widgets/' ), 'accent', 'lg', 'arrow-right' ), rd_btn( 'Compare Free and Pro', rd_url( 'pricing/' ), 'ghost', 'lg' ) ],
				'proof'           => [ rd_row( [ 'text' => $free_n . ' widgets free forever' ] ), rd_row( [ 'text' => 'Loads only the CSS a page uses' ] ), rd_row( [ 'text' => 'Works with any theme' ] ) ],
				'scheme'          => 'dark',
			]
		),
		rd_cols(
			[
				$shot( 'testimonial', rd_widget( 'testimonial', [ 'columns' => '1', 'columns_tablet' => '1', 'columns_mobile' => '1', 'items' => [ rd_row( [ 'avatar' => rd_img( rd_portraits()[2] ?? 0, 'thumbnail' ), 'name' => 'Devon Lane', 'role' => 'CEO, Studio Co.', 'review' => 'A genuinely outstanding experience from start to finish. Their attention to detail elevated the entire project.', 'rating' => 5 ] ) ] ] ), false ),
				$shot( 'pricing-table', rd_widget( 'pricing-table' ), true ),
				$shot( 'skill-bars', rd_widget( 'skill-bars' ), false ),
			],
			20,
			[ 'flex_align_items' => 'flex-end', 'flex_direction_tablet' => 'column', 'flex_align_items_tablet' => 'center' ]
		),
	],
	[ 'padding' => rd_pad( 96, 24, 0, 24 ), 'padding_mobile' => rd_pad( 64, 16, 0, 16 ), 'flex_gap' => rd_gap( 64 ) ]
);

$stat = static fn( $n, $suffix, $text ) => rd_row( [ 'count' => (string) $n, 'suffix' => $suffix, 'title' => '', 'description' => $text, 'icon' => [ 'value' => '', 'library' => '' ] ] );
$stats = rd_band(
	'white',
	[
		rd_kit(
			'icon-card-grid',
			[
				'look'           => 'stat',
				'columns'        => '4',
				'columns_tablet' => '2',
				'columns_mobile' => '2',
				'gap'            => rd_px( 24 ),
				'items'          => [ $stat( $total, '+', 'Widgets for Elementor' ), $stat( $styles, '', 'Ready-made styles to copy' ), $stat( $ncats, '', 'Widget groups, from content to checkout' ), $stat( 1, '-click', 'Copy from this site to yours' ) ],
			]
		),
	],
	array_merge( [ 'padding' => rd_pad( 56, 24, 56, 24 ), 'padding_mobile' => rd_pad( 40, 16, 40, 16 ) ], rd_border( 0, 0, 1, 0 ) )
);

$tiles = [];
foreach ( rd_categories() as $slug => $c ) {
	$n = count( array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug ) );
	if ( $n ) {
		$tiles[] = rd_row( [ 'icon' => rd_ico( $c[1] ), 'title' => $c[0], 'description' => $c[3], 'count' => (string) $n, 'link' => rd_link( rd_url( 'widgets/#' . $slug ) ), 'accent' => $c[2] ] );
	}
}
$tiles[] = rd_row( [ 'icon' => rd_ico( 'layout-grid' ), 'title' => 'All widgets', 'description' => 'Search the whole library by name or job.', 'count' => (string) $total, 'link' => rd_link( rd_url( 'widgets/' ) ), 'accent' => '#FF6B3D', 'featured' => 'yes' ] );
$cats = rd_band(
	'white',
	[
		rd_kit( 'section-intro', [ 'kicker' => $ncats . ' groups', 'title' => 'A widget for every part of the page', 'description' => 'From the first heading to the last checkout field. Each group opens on the widget library, filtered.', 'layout' => 'split', 'buttons' => [ rd_btn( 'See all ' . $total . ' widgets', rd_url( 'widgets/' ), 'ink' ) ] ] ),
		rd_kit( 'icon-card-grid', [ 'look' => 'tile', 'items' => $tiles, 'columns' => '4', 'columns_tablet' => '3', 'columns_mobile' => '1', 'gap' => rd_px( 16 ) ] ),
	]
);

$live = rd_band(
	'soft',
	[
		rd_kit( 'section-intro', [ 'kicker' => 'Live, not screenshots', 'title' => 'These are the real widgets, running on this page', 'description' => 'Every block below is the widget itself with its demo settings. Open any of them to see the rest of its styles.' ] ),
		rd_live_row( [ rd_live_card( 'post-grid', 'Post Grid', 'grid-3x3', [ 'post_limit' => '3' ] ) ] ),
		rd_live_row( [ rd_live_card( 'countdown', 'Countdown', 'timer' ), rd_live_card( 'advanced-accordion', 'Advanced Accordion', 'rows-4' ) ] ),
		rd_live_row( [ rd_live_card( 'product-grid', 'Product Grid', 'shopping-bag', [ 'limit' => 4, 'columns' => '4' ] ) ] ),
		rd_live_row( [ rd_live_card( 'testimonial-carousel', 'Testimonial Carousel', 'message-square-quote', [], 2 ), rd_live_card( 'fun-factor', 'Fun Factor', 'zap' ) ] ),
	],
	[ 'flex_gap' => rd_gap( 28 ) ]
);

$copy = rd_band(
	'ink',
	[
		rd_cols(
			[
				rd_colw(
					[
						rd_kit(
							'section-intro',
							[
								'kicker'      => 'Live Copy',
								'title'       => 'See a style you like? Copy it.',
								'description' => 'Every block on this site has a Copy button. Right-click in your own Elementor editor, choose Raw Addons Live Paste, and the block lands with its settings and images.',
								'checks'      => [ rd_row( [ 'text' => 'Images are imported into your media library' ] ), rd_row( [ 'text' => 'Warns you before pasting a Pro widget on a free site' ] ), rd_row( [ 'text' => 'Falls back to Elementor’s own “Paste from other site”' ] ) ],
								'buttons'     => [ rd_btn( 'Find a block to copy', rd_url( 'widgets/' ) ) ],
								'scheme'      => 'dark',
							]
						),
					],
					46
				),
				rd_colw( [ rd_w( 'image', [ 'image' => rd_img( rd_media( 'visuals/live-copy-flow.png', 'Copy on the demo, then Raw Addons Live Paste in the Elementor editor' ) ), 'image_size' => 'full', 'image_border_radius' => [ 'unit' => 'px', 'top' => '28', 'right' => '28', 'bottom' => '28', 'left' => '28', 'isLinked' => true ] ] ) ], 54 ),
			],
			64
		),
	],
	[ '_element_id' => 'live-copy' ]
);

$feats = [
	[ 'gauge', 'Loads only what a page uses', 'Each widget has its own stylesheet and script, and a page only loads the ones it contains.' ],
	[ 'palette', 'Follows your global styles', 'Colours and fonts come from your Elementor kit, so new widgets match the site on day one.' ],
	[ 'smartphone', 'Responsive by default', 'Every layout has tablet and phone settings and collapses sensibly without them.' ],
	[ 'accessibility', 'Keyboard and screen reader friendly', 'Real links and buttons, visible focus, and reduced motion respected by every animation.' ],
	[ 'toggle-right', 'Switch off what you do not use', 'Turn widgets on and off in one screen. Disabled widgets do not load at all.' ],
	[ 'layout-panel-top', 'Header and footer builder', 'Pro replaces your theme’s header and footer with templates you build in Elementor.' ],
];
$features = rd_band(
	'ink',
	[
		rd_kit( 'section-intro', [ 'kicker' => 'Under the hood', 'title' => 'Fast pages, not just pretty ones', 'description' => '', 'layout' => 'center', 'scheme' => 'dark' ] ),
		rd_kit( 'icon-card-grid', [ 'look' => 'feature', 'scheme' => 'dark', 'columns' => '3', 'columns_tablet' => '2', 'columns_mobile' => '1', 'items' => array_map( static fn( $f ) => rd_row( [ 'icon' => rd_ico( $f[0] ), 'title' => $f[1], 'description' => $f[2] ] ), $feats ) ] ),
	],
	[ 'padding' => rd_pad( 0, 24, 104, 24 ), 'padding_mobile' => rd_pad( 0, 16, 64, 16 ) ]
);

$pricing_band = rd_band(
	'white',
	[
		rd_kit( 'section-intro', [ 'kicker' => 'Pricing', 'title' => 'Start free. Upgrade when a page needs more.', 'description' => '', 'layout' => 'center' ] ),
		rd_plans( $free_n, $total ),
	]
);

$faces  = rd_portraits();
$quote  = static fn( $i, $name, $role, $text ) => rd_row( [ 'avatar' => rd_img( $faces[ $i ] ?? 0, 'thumbnail' ), 'name' => $name, 'role' => $role, 'review' => $text, 'rating' => 5 ] );
$quotes = rd_band(
	'soft',
	[
		rd_kit( 'section-intro', [ 'kicker' => 'Loved by builders', 'title' => 'What people make with it', 'description' => '' ] ),
		rd_w(
			'raw-addons-testimonial',
			[
				'layout'         => 't1',
				'columns'        => '3',
				'columns_tablet' => '1',
				'columns_mobile' => '1',
				'items'          => [
					$quote( 4, 'Leila Haddad', 'Founder, Northlight Studio', 'We rebuilt our agency site in two days by copying blocks from the demo and changing the words. The pricing table alone saved a morning.' ),
					$quote( 7, 'Arjun Mehta', 'Freelance developer', 'The product widgets finally let me lay out a Woo page the way the client drew it.' ),
					$quote( 10, 'Clara Jensen', 'Marketing lead, Fjord Coffee', 'Page speed went up after we switched, because only the widgets in use load.' ),
				],
			]
		),
	]
);

$home = [
	$hero,
	$stats,
	$cats,
	$live,
	$copy,
	$features,
	$pricing_band,
	$quotes,
	rd_faq_band(),
	rd_cta( 'Your next page is already half built.', 'Open the widget library, copy the blocks you like, and spend the afternoon on the words instead.', [ rd_btn( 'See pricing', rd_url( 'pricing/' ), 'light' ), rd_btn( 'Browse widgets', rd_url( 'widgets/' ) ) ] ),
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
$cell = static fn( $v ) => 1 === $v ? '✓' : ( 0 === $v ? '—' : (string) $v );
$compare_rows = [];
foreach ( $rows as $r ) {
	$compare_rows[] = rd_row( [ 'row_label' => $r[0], 'col_1_value' => $cell( $r[1] ), 'col_2_value' => $cell( $r[2] ), 'col_3_value' => $cell( $r[3] ), 'col_4_value' => '' ] );
}

$pricing = [
	rd_band(
		'glow',
		[ rd_kit( 'hero-banner', [ 'pill_text' => '', 'kicker' => 'Pricing', 'title' => 'One plugin. Pay only when you need more.', 'highlight' => '', 'size' => 'lg', 'align' => 'center', 'description' => $free_n . ' widgets are free for any number of sites. Pro unlocks all ' . $total . ', every style and the theme builder.', 'buttons' => [], 'scheme' => 'dark' ] ) ],
		[ 'padding' => rd_pad( 88, 24, 88, 24 ), 'padding_mobile' => rd_pad( 56, 16, 56, 16 ) ]
	),
	rd_band( 'white', [ rd_plans( $free_n, $total ) ] ),
	rd_band(
		'soft',
		[
			rd_kit( 'section-intro', [ 'kicker' => 'Side by side', 'title' => 'What each plan includes', 'description' => '' ] ),
			rd_w(
				'raw-addons-comparison-table',
				[
					'layout'          => 'layout-1',
					'highlight_color' => '#FF6B3D',
					'header_bg'       => '#13111F',
					'columns' => [ rd_row( [ 'col_label' => 'Compare plans' ] ), rd_row( [ 'col_label' => 'Free' ] ), rd_row( [ 'col_label' => 'Pro', 'is_highlight' => 'yes' ] ), rd_row( [ 'col_label' => 'Agency' ] ) ],
					'rows'    => $compare_rows,
				]
			),
		]
	),
	rd_faq_band(),
	rd_cta( 'Not sure yet? Copy a few blocks first.', 'Everything on this site works with the free plugin, apart from the widgets marked Pro.', [ rd_btn( 'Browse widgets', rd_url( 'widgets/' ) ) ] ),
];
rd_save_page( 'pricing', 'Pricing', $pricing );

/* =========================================================================
 * Blog page
 * ========================================================================= */
$blog = get_page_by_path( 'blog' );
$blog = $blog ? $blog->ID : wp_insert_post( [ 'post_title' => 'Blog', 'post_name' => 'blog', 'post_type' => 'page', 'post_status' => 'publish' ] );
update_option( 'page_for_posts', $blog );

\Elementor\Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( "home $home_id · $total widgets · $styles styles · $ncats groups" );
