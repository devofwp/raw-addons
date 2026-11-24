<?php
/**
 * Catalog, settings and page-part helpers shared by widgets.php and site.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/copy.php';
require_once __DIR__ . '/overrides.php';
require_once dirname( __DIR__ ) . '/new-widgets/variants-lib.php';

if ( ! defined( 'RD_MAX_BLOCKS' ) ) {
	define( 'RD_MAX_BLOCKS', 12 );
}

/* ---------------------------------------------------------------------------
 * Catalog
 * ------------------------------------------------------------------------- */

/**
 * Widgets left out of the demo, with the reason.
 * partical: its script needs the particles.js library, which neither plugin ships, so it renders nothing.
 */
function rd_excluded() {
	return [ 'partical' ];
}

function rd_catalog( $types ) {
	$cats     = rd_categories();
	$override = rd_category_override();
	$out      = [];
	foreach ( $types as $name => $widget ) {
		if ( 0 !== strpos( $name, 'raw-addons-' ) ) {
			continue;
		}
		$short = substr( $name, strlen( 'raw-addons-' ) );
		if ( in_array( $short, rd_excluded(), true ) ) {
			continue;
		}
		$cat   = $override[ $short ] ?? str_replace( 'raw_addons-', '', (string) ( $widget->get_categories()[0] ?? '' ) );
		if ( ! isset( $cats[ $cat ] ) ) {
			$cat = 'content';
		}
		$src           = ( new ReflectionClass( $widget ) )->getFileName();
		$out[ $short ] = [
			'name'  => $name,
			'short' => $short,
			'title' => html_entity_decode( $widget->get_title() ),
			'icon'  => $widget->get_icon(),
			'cat'   => $cat,
			'pro'   => false !== strpos( $src, '/raw-addons-pro/' ),
		];
	}
	// Category order, then title.
	$order = array_flip( array_keys( $cats ) );
	uasort( $out, static fn( $a, $b ) => [ $order[ $a['cat'] ], $a['title'] ] <=> [ $order[ $b['cat'] ], $b['title'] ] );
	return $out;
}

/* ---------------------------------------------------------------------------
 * Settings: images and content sources
 * ------------------------------------------------------------------------- */

/** Is this media default empty or Elementor's placeholder? */
function rd_is_placeholder( $value ) {
	if ( ! is_array( $value ) ) {
		return true;
	}
	$url = (string) ( $value['url'] ?? '' );
	return '' === $url || false !== strpos( $url, 'placeholder' );
}

/**
 * Fill every placeholder image with a demo image. People-ish widgets get
 * portraits, shop widgets product shots, the rest abstract art.
 */
function rd_fill_media( $widget, $short, array $settings ) {
	$people = (bool) preg_match( '/team|testimonial|review|author|image-stack|avatar|profile/', $short );
	$pool   = $people ? rd_portraits() : rd_pool( 'art' );
	if ( ! $pool ) {
		return $settings;
	}
	$n    = abs( crc32( $short ) ) % count( $pool );
	$next = static function ( $field = '' ) use ( &$n, $pool, $people ) {
		// Inside a people widget, a field that is plainly not a face (background, logo, cover) gets art.
		if ( $people && preg_match( '/bg|background|cover|logo|banner|thumb/', $field ) ) {
			$art = rd_pool( 'art' );
			return rd_img( $art[ ( $n++ ) % count( $art ) ], 'large' );
		}
		return rd_img( $pool[ ( $n++ ) % count( $pool ) ], 'large' );
	};

	foreach ( $widget->get_controls() as $id => $control ) {
		$type = $control['type'] ?? '';
		if ( 'media' === $type && rd_is_placeholder( $settings[ $id ] ?? ( $control['default'] ?? null ) ) ) {
			// Only image media: a control limited to svg/json/video keeps its default.
			$media = (array) ( $control['media_types'] ?? [ 'image' ] );
			if ( in_array( 'image', $media, true ) ) {
				$settings[ $id ] = $next( $id );
			}
		} elseif ( 'gallery' === $type && empty( $settings[ $id ] ) ) {
			$art             = rd_pool( 'art' );
			$settings[ $id ] = array_map( static fn( $a ) => [ 'id' => $a, 'url' => wp_get_attachment_image_url( $a, 'large' ) ], array_slice( $art, 0, 8 ) );
		} elseif ( 'repeater' === $type && ! empty( $settings[ $id ] ) && ! empty( $control['fields'] ) ) {
			$fields = $control['fields'];
			foreach ( $settings[ $id ] as $r => $row ) {
				foreach ( $fields as $field ) {
					$fid = $field['name'] ?? '';
					if ( 'media' === ( $field['type'] ?? '' ) && rd_is_placeholder( $row[ $fid ] ?? ( $field['default'] ?? null ) )
						&& in_array( 'image', (array) ( $field['media_types'] ?? [ 'image' ] ), true ) ) {
						$settings[ $id ][ $r ][ $fid ] = $next( $fid );
					}
				}
			}
		}
	}
	return $settings;
}

/** Point single-object widgets at the seeded post / product / author. */
function rd_fill_sources( $widget, array $settings, array $ids ) {
	$controls = $widget->get_controls();
	$has      = static fn( $id, $opt ) => isset( $controls[ $id ]['options'][ $opt ] );
	$product  = $ids['products']['terracotta-mug'] ?? 0;
	$post     = $ids['posts'][0] ?? 0;
	$author   = reset( $ids['authors'] ) ?: 0;

	if ( $has( 'product_source', 'manual' ) && $product ) {
		$settings['product_source'] = 'manual';
		$settings['product_id']     = (string) $product;
	}
	if ( $has( 'post_source', 'manual' ) && $post ) {
		$settings['post_source'] = 'manual';
		$settings['post_id']     = (string) $post;
	}
	if ( $has( 'author_source', 'manual' ) && $author ) {
		$settings['author_source'] = 'manual';
		$settings['author_id']     = (string) $author;
	}
	return $settings;
}

/** "Layout: Grid Style 2" — the human label of one variant block's setting. */
function rd_variant_label( $widget, array $settings, $fallback ) {
	$controls = $widget->get_controls();
	foreach ( array_reverse( $settings, true ) as $id => $value ) {
		if ( ! isset( $controls[ $id ] ) ) {
			continue;
		}
		$c     = $controls[ $id ];
		$value = is_array( $value ) ? reset( $value ) : $value;
		if ( 'switcher' === ( $c['type'] ?? '' ) ) {
			return trim( wp_strip_all_tags( (string) ( $c['label'] ?? $id ) ) ) . ( '' === $value ? ': off' : ': on' );
		}
		$opt = $c['options'][ $value ] ?? $value;
		if ( is_array( $opt ) ) {
			$opt = $opt['title'] ?? $opt['label'] ?? $value;
		}
		$opt = trim( wp_strip_all_tags( (string) $opt ) );
		if ( '' === $opt || is_numeric( $opt ) ) {
			$opt = ucwords( str_replace( [ '-', '_' ], ' ', (string) $value ) );
		}
		return $opt;
	}
	return $fallback;
}

/* ---------------------------------------------------------------------------
 * Page parts
 * ------------------------------------------------------------------------- */

/**
 * The style blocks of a widget page and their labels: [ [ [label, settings], … ], [ n => label ] ].
 * Shared by the demo pages and the docs, so both name each style the same way.
 */
function rd_style_list( $widget, array $o ) {
	$blocks = isset( $o['blocks'] ) ? $o['blocks'] : rawtest_variant_blocks( $widget );
	$blocks = array_slice( $blocks, 0, RD_MAX_BLOCKS );
	$labels = [];
	foreach ( $blocks as $n => [ $raw_label, $settings ] ) {
		$labels[ $n ] = $settings ? rd_variant_label( $widget, $settings, $raw_label ) : 'Default';
		if ( 'default settings (no style variants)' === $raw_label ) {
			$labels[ $n ] = 'Default style';
		}
	}
	// Two options that print the same label (e.g. both "Style") get their number.
	foreach ( array_count_values( $labels ) as $label => $times ) {
		if ( $times > 1 ) {
			$k = 0;
			foreach ( $labels as $n => $l ) {
				if ( $l === $label ) {
					$labels[ $n ] = $label . ' ' . ( ++$k );
				}
			}
		}
	}
	return [ $blocks, $labels ];
}

/** Page hero of one widget: crumbs, icon tile, tags, title, text, buttons and the copy tip. */
function rd_widget_hero( $w, $cat, $count, $desc ) {
	$c = rd_categories()[ $cat ];
	return rd_band(
		'glow',
		[
			rd_kit(
				'hero-banner',
				[
					'breadcrumbs'   => [ rd_row( [ 'label' => 'Home', 'link' => rd_link( rd_url() ) ] ), rd_row( [ 'label' => 'Widgets', 'link' => rd_link( rd_url( 'widgets/' ) ) ] ), rd_row( [ 'label' => $c[0], 'link' => rd_link( rd_url( 'widgets/#' . $cat ) ) ] ) ],
					'pill_text'     => '',
					'icon'          => rd_ico( $w['icon'] ),
					'icon_position' => 'left',
					'icon_bg'       => $c[2],
					'tags'          => [
						rd_row( [ 'text' => $w['pro'] ? 'Pro' : 'Free', 'type' => $w['pro'] ? 'pro' : 'free' ] ),
						rd_row( [ 'text' => $c[0], 'type' => 'chip' ] ),
						rd_row( [ 'text' => $count . ( 1 === $count ? ' style' : ' styles' ), 'type' => 'chip' ] ),
					],
					'title'         => $w['title'],
					'highlight'     => '',
					'size'          => 'md',
					'description'   => $desc,
					'buttons'       => [
						rd_btn( $w['pro'] ? 'Get Raw Addons Pro' : 'Download free', rd_url( 'pricing/' ) ),
						rd_btn( 'How to copy a block', '#rd-how', 'ghost' ),
					],
					'proof'         => [],
					'tip_icon'      => rd_ico( 'clipboard-copy' ),
					'tip_text'      => 'Press <b>Copy</b> on any style below, then right-click in your Elementor editor and choose <b>Raw Addons Live Paste</b>.',
					'scheme'        => 'dark',
				]
			),
		],
		[ 'padding' => rd_pad( 56, 24, 64, 24 ), 'padding_mobile' => rd_pad( 40, 16, 48, 16 ) ]
	);
}

/** Sticky row of links to each style (Anchor Nav in a sticky band). */
function rd_style_nav( array $labels ) {
	if ( count( $labels ) < 2 ) {
		return null;
	}
	$items = [];
	foreach ( $labels as $n => $label ) {
		$items[] = rd_row( [ 'label' => $label, 'anchor' => 'style-' . ( $n + 1 ) ] );
	}
	return rd_band(
		'white',
		[ rd_kit( 'anchor-nav', [ 'items' => $items, 'numbered' => 'yes', 'spy' => 'yes', 'aria_label' => 'Styles' ] ) ],
		array_merge(
			[
				'padding'               => rd_pad( 0, 24, 0, 24 ),
				'padding_mobile'        => rd_pad( 0, 16, 0, 16 ),
				'background_background' => 'classic',
				'background_color'      => 'rgba(255,255,255,0.94)',
				'z_index'               => 50,
				'rawadd_sticky_enable'  => 'yes',
				'rawadd_sticky_offset'  => 115,
			],
			rd_border( 0, 0, 1, 0 )
		)
	);
}

/**
 * A free widget's numbered layout past its free limit needs Pro (the plugin
 * falls back to the first layout without it — ElementorBase::pro_layout_keys()).
 */
function rd_variant_needs_pro( $widget, $w, array $settings ) {
	if ( $w['pro'] ) {
		return false;
	}
	if ( ! isset( $settings['layout'] ) || ! method_exists( $widget, 'free_layout_limit' ) ) {
		return false;
	}
	return (bool) preg_match( '/^(?:(?:layout|style|grid)-|[ltv])?(\d+)$/', (string) $settings['layout'], $m ) && (int) $m[1] > $widget->free_layout_limit();
}

/** The dotted background of a style stage. */
function rd_stage_bg( $dark ) {
	static $ids = [];
	$key = $dark ? 'dark' : 'light';
	if ( ! isset( $ids[ $key ] ) ) {
		$ids[ $key ] = rd_media( 'visuals/dots-' . $key . '.png', 'Dot pattern' );
	}
	return [
		'background_background' => 'classic',
		'background_color'      => $dark ? RD_INK : '#FFFFFF',
		'background_image'      => rd_img( $ids[ $key ] ),
		'background_repeat'     => 'repeat',
		'background_size'       => 'auto',
		'background_position'   => 'top left',
	];
}

/**
 * One variant: Panel Header (number, name, badge, Copy) over the stage. The Copy button
 * copies the inner container (CSS ID rd-copy-N), so the stage's frame stays behind.
 */
function rd_variant_block( $w, $n, $label, $settings, $dark = false, $needs_pro = false ) {
	$copy_id = 'rd-copy-' . ( $n + 1 );
	$stage   = rd_c(
		array_merge(
			[
				'content_width'  => 'full',
				'flex_direction' => 'column',
				'flex_gap'       => rd_gap( 0 ),
				'padding'        => rd_pad( 48, 40, 48, 40 ),
				'padding_mobile' => rd_pad( 28, 16, 28, 16 ),
				'css_classes'    => 'rd-stage', // Hook for docs-shots.mjs only, no styles.
			],
			rd_stage_bg( $dark ),
			rd_border( 1, 1, 1, 1, $dark ? RD_INK : RD_LINE ),
			rd_radius( 22 ),
			rd_shadow()
		),
		[ rd_box( [ rd_w( $w['name'], $settings, rd_id( $w['name'] . ':w:' . $n ) ) ], [ '_element_id' => $copy_id ] ) ],
		rd_id( $w['name'] . ':stage:' . $n )
	);
	$head = rd_kit(
		'panel-header',
		[
			'look'        => 'numbered',
			'number'      => sprintf( '%02d', $n + 1 ),
			'title'       => $label,
			'title_tag'   => 'h2',
			'badge'       => $needs_pro || $w['pro'] ? 'pro' : 'free',
			'action'      => 'copy',
			'action_text' => 'Copy',
			'copy_target' => $copy_id,
			'copied_text' => 'Copied',
		]
	);
	return rd_c(
		[
			'content_width'  => 'boxed',
			'boxed_width'    => rd_px( 1240 ),
			'flex_direction' => 'column',
			'flex_gap'       => rd_gap( 14 ),
			'padding'        => rd_pad( 0 === $n ? 56 : 0, 24, 40, 24 ),
			'padding_mobile' => rd_pad( 0 === $n ? 40 : 0, 16, 32, 16 ),
			'_element_id'    => 'style-' . ( $n + 1 ),
			'css_classes'    => 'rd-variant',
		],
		[ $head, $stage ]
	);
}

/** "How to copy a block": intro, three steps and a note. */
function rd_howto() {
	$steps = [
		[ 'mouse-pointer-click', 'Press Copy', 'Every style on this site has a Copy button. It puts the whole block, settings and all, on your clipboard.' ],
		[ 'square-mouse-pointer', 'Right-click in Elementor', 'Open any page in the Elementor editor on your own site and right-click a container or the empty area.' ],
		[ 'clipboard-paste', 'Raw Addons Live Paste', 'Choose Live Paste. The block lands where you clicked and its images are imported into your media library.' ],
	];
	$items = [];
	foreach ( $steps as [ $icon, $t, $d ] ) {
		$items[] = rd_row( [ 'icon' => rd_ico( $icon ), 'title' => $t, 'description' => $d ] );
	}
	return rd_band(
		'soft',
		[
			rd_kit( 'section-intro', [ 'kicker' => 'Live copy', 'title' => 'From this page to your page in three clicks', 'description' => '', 'layout' => 'center', 'text_width' => rd_px( 680 ) ] ),
			rd_kit( 'icon-card-grid', [ 'look' => 'step', 'items' => $items, 'columns' => '3', 'columns_tablet' => '1', 'columns_mobile' => '1', 'gap' => rd_px( 20 ) ] ),
			rd_kit( 'notice-box', [ 'look' => 'plain', 'icon' => [ 'value' => '', 'library' => '' ], 'text' => 'Live Paste needs the latest Raw Addons on your site, plus Pro for Pro widgets. Elementor’s own “Paste from other site” works too.' ] ),
		],
		[ '_element_id' => 'rd-how', 'flex_gap' => rd_gap( 40 ) ]
	);
}

/** One widget as a card row of the Icon Card Grid. */
function rd_card_item( $x ) {
	$c = rd_categories()[ $x['cat'] ];
	return rd_row(
		[
			'icon'        => rd_ico( $x['icon'] ),
			'title'       => $x['title'],
			'description' => rd_descriptions()[ $x['short'] ] ?? '',
			'link'        => rd_link( rd_url( 'widgets/' . $x['short'] . '/' ) ),
			'badge'       => $x['pro'] ? 'pro' : 'free',
			'accent'      => $c[2],
			'group'       => $x['cat'],
			'keywords'    => $c[0],
		]
	);
}

/** Columns of the widget-card grids. */
function rd_card_cols() {
	return [ 'columns' => '4', 'columns_tablet' => '3', 'columns_mobile' => '1' ];
}

function rd_related( $w, $catalog ) {
	$c    = rd_categories()[ $w['cat'] ];
	$list = array_filter( $catalog, static fn( $x ) => $x['cat'] === $w['cat'] && $x['short'] !== $w['short'] );
	if ( ! $list ) {
		return null;
	}
	return rd_band(
		'white',
		[
			rd_kit(
				'section-intro',
				[
					'kicker'      => 'More ' . $c[0],
					'title'       => 'Keep exploring',
					'description' => '',
					'layout'      => 'split',
					'buttons'     => [ rd_btn( 'All ' . $c[0] . ' widgets', rd_url( 'widgets/#' . $w['cat'] ), 'link', 'md', 'arrow-right' ) ],
				]
			),
			rd_kit( 'icon-card-grid', array_merge( [ 'look' => 'row', 'items' => array_map( 'rd_card_item', array_values( array_slice( $list, 0, 8 ) ) ), 'title_tag' => 'h3' ], rd_card_cols() ) ),
		],
		[ 'flex_gap' => rd_gap( 32 ) ]
	);
}

function rd_cta_band() {
	$cat = (array) get_option( 'rd_catalog', [] );
	$pro = count( array_filter( $cat, static fn( $x ) => $x['pro'] ) );
	return rd_cta(
		'Start with the free plugin. Add Pro when a page needs more.',
		'Free has ' . ( count( $cat ) - $pro ) . ' widgets and no limits on sites or pages. Pro adds ' . $pro . ' more, the header and footer builder and priority support.',
		[ rd_btn( 'Compare plans', rd_url( 'pricing/' ), 'light' ), rd_btn( 'Browse all widgets', rd_url( 'widgets/' ) ) ]
	);
}

/** The CTA band: a CTA Banner at the end of a page. */
function rd_cta( $title, $text, array $buttons ) {
	return rd_band(
		'white',
		[ rd_kit( 'cta-banner', [ 'title' => $title, 'description' => $text, 'buttons' => $buttons, 'layout' => 'row', 'glow' => 'yes', 'scheme' => 'dark' ] ) ],
		[ 'padding' => rd_pad( 0, 24, 104, 24 ), 'padding_mobile' => rd_pad( 0, 16, 64, 16 ) ]
	);
}

/** A warning note above the styles. */
function rd_note_band( $html ) {
	return rd_band( 'white', [ rd_kit( 'notice-box', [ 'look' => 'warning', 'icon' => rd_ico( 'info' ), 'text' => $html ] ) ], [ 'padding' => rd_pad( 32, 24, 0, 24 ), 'padding_mobile' => rd_pad( 24, 16, 0, 16 ) ] );
}

/**
 * Demo-ready settings for one widget: defaults + demo images + content
 * sources + overrides.php + $extra.
 */
function rd_demo_settings( $short, array $extra = [] ) {
	$types  = \Elementor\Plugin::$instance->widgets_manager->get_widget_types();
	$widget = $types[ 'raw-addons-' . $short ] ?? null;
	if ( ! $widget ) {
		WP_CLI::warning( "rd_demo_settings: no widget raw-addons-$short" );
		return $extra;
	}
	$o    = rd_overrides()[ $short ] ?? [];
	$base = array_merge( rawtest_repeater_defaults( $widget ), $o['settings'] ?? [], $extra );
	$base = rd_fill_media( $widget, $short, $base );
	return rd_fill_sources( $widget, $base, (array) get_option( 'rd_demo_ids', [] ) );
}

/** A widget element with demo-ready settings. */
function rd_widget( $short, array $extra = [], $id = null ) {
	return rd_w( 'raw-addons-' . $short, rd_demo_settings( $short, $extra ), $id );
}
