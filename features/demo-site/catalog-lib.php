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

/** Lucide icon markup from a widget icon class (eicon-* falls back to a box). */
function rd_icon( $icon ) {
	$cls = 0 === strpos( (string) $icon, 'lucide-' ) ? $icon : 'lucide-box';
	return '<i class="' . esc_attr( $cls ) . '" aria-hidden="true"></i>';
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

function rd_badge( $pro ) {
	return $pro ? '<span class="rd-badge is-pro">Pro</span>' : '<span class="rd-badge is-free">Free</span>';
}

function rd_widget_hero( $w, $cat, $count, $desc ) {
	$c   = rd_categories()[ $cat ];
	$cta = $w['pro']
		? '<a class="rd-btn is-accent" href="' . esc_url( rd_url( 'pricing/' ) ) . '">Get Raw Addons Pro</a>'
		: '<a class="rd-btn is-accent" href="' . esc_url( rd_url( 'pricing/' ) ) . '">Download free</a>';
	$html = '<div class="rd-whero" style="--rd-cat:' . esc_attr( $c[2] ) . '">'
		. '<nav class="rd-crumbs"><a href="' . esc_url( rd_url() ) . '">Home</a><span>/</span><a href="' . esc_url( rd_url( 'widgets/' ) ) . '">Widgets</a><span>/</span><a href="' . esc_url( rd_url( 'widgets/#' . $cat ) ) . '">' . esc_html( $c[0] ) . '</a></nav>'
		. '<div class="rd-whero-main"><div class="rd-whero-icon">' . rd_icon( $w['icon'] ) . '</div>'
		. '<div><div class="rd-whero-tags">' . rd_badge( $w['pro'] ) . '<span class="rd-chip">' . esc_html( $c[0] ) . '</span><span class="rd-chip">' . (int) $count . ( 1 === $count ? ' style' : ' styles' ) . '</span></div>'
		. '<h1 class="rd-whero-title">' . esc_html( $w['title'] ) . '</h1>'
		. '<p class="rd-whero-lead">' . esc_html( $desc ) . '</p>'
		. '<div class="rd-whero-actions">' . $cta . '<a class="rd-btn is-ghost" href="#rd-how">How to copy a block</a></div></div></div>'
		. '<div class="rd-whero-tip"><i class="lucide-clipboard-copy" aria-hidden="true"></i><span>Press <b>Copy</b> on any style below, then right-click in your Elementor editor and choose <b>Raw Addons Live Paste</b>.</span></div>'
		. '</div>';
	return rd_section( 'rd-band is-ink rd-whero-band', [ rd_html( $html ) ] );
}

function rd_style_nav( array $labels ) {
	if ( count( $labels ) < 2 ) {
		return null;
	}
	$links = '';
	foreach ( $labels as $n => $label ) {
		$links .= '<a href="#style-' . ( $n + 1 ) . '"><b>' . sprintf( '%02d', $n + 1 ) . '</b> ' . esc_html( $label ) . '</a>';
	}
	return rd_section( 'rd-stylenav-band', [ rd_html( '<nav class="rd-stylenav" aria-label="Styles">' . $links . '</nav>' ) ] );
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

/** One variant: header with the Copy button, then the stage that gets copied. */
function rd_variant_block( $w, $n, $label, $settings, $dark = false, $needs_pro = false ) {
	$stage_id = rd_id( $w['name'] . ':stage:' . $n );
	$head     = '<div class="rd-vhead"><div class="rd-vname"><span class="rd-vnum">' . sprintf( '%02d', $n + 1 ) . '</span><h2>' . esc_html( $label ) . '</h2>' . ( $needs_pro || $w['pro'] ? rd_badge( true ) : rd_badge( false ) ) . '</div>'
		. '<div class="rd-vactions"><button type="button" class="rd-copy-btn" data-rd-copy="' . esc_attr( $stage_id ) . '"><i class="lucide-copy" aria-hidden="true"></i><span>Copy</span></button></div></div>';
	$stage    = rd_c(
		[
			'content_width'  => 'full',
			'flex_direction' => 'column',
			'flex_gap'       => rd_gap( 0 ),
			'padding'        => rd_pad( 48, 40, 48, 40 ),
			'padding_mobile' => rd_pad( 28, 16, 28, 16 ),
			'css_classes'    => 'rd-stage' . ( $dark ? ' is-dark' : '' ),
		],
		[ rd_w( $w['name'], $settings, rd_id( $w['name'] . ':w:' . $n ) ) ],
		$stage_id
	);
	return rd_section(
		'rd-variant',
		[ rd_html( $head ), $stage ],
		[ '_element_id' => 'style-' . ( $n + 1 ), 'padding' => rd_pad( 0, 24, 40, 24 ) ]
	);
}

function rd_howto() {
	$steps = [
		[ 'mouse-pointer-click', 'Press Copy', 'Every style on this site has a Copy button. It puts the whole block, settings and all, on your clipboard.' ],
		[ 'square-mouse-pointer', 'Right-click in Elementor', 'Open any page in the Elementor editor on your own site and right-click a container or the empty area.' ],
		[ 'clipboard-paste', 'Raw Addons Live Paste', 'Choose Live Paste. The block lands where you clicked and its images are imported into your media library.' ],
	];
	$html = '<div class="rd-howto" id="rd-how"><div class="rd-kicker">Live copy</div><h2 class="rd-h2">From this page to your page in three clicks</h2><div class="rd-howto-grid">';
	foreach ( $steps as $i => [ $icon, $t, $d ] ) {
		$html .= '<div class="rd-howto-step"><span class="rd-howto-n">' . ( $i + 1 ) . '</span><i class="lucide-' . $icon . '" aria-hidden="true"></i><h3>' . esc_html( $t ) . '</h3><p>' . esc_html( $d ) . '</p></div>';
	}
	$html .= '</div><p class="rd-howto-note">Live Paste needs the latest Raw Addons on your site, plus Pro for Pro widgets. Elementor’s own “Paste from other site” works too.</p></div>';
	return rd_section( 'rd-band is-soft', [ rd_html( $html ) ] );
}

function rd_related( $w, $catalog ) {
	$c    = rd_categories()[ $w['cat'] ];
	$list = array_filter( $catalog, static fn( $x ) => $x['cat'] === $w['cat'] && $x['short'] !== $w['short'] );
	if ( ! $list ) {
		return null;
	}
	$list  = array_slice( $list, 0, 8 );
	$cards = '';
	foreach ( $list as $x ) {
		$cards .= rd_widget_card( $x );
	}
	$html = '<div class="rd-related"><div class="rd-related-head"><div><div class="rd-kicker">More ' . esc_html( $c[0] ) . '</div><h2 class="rd-h2">Keep exploring</h2></div><a class="rd-link" href="' . esc_url( rd_url( 'widgets/#' . $w['cat'] ) ) . '">All ' . esc_html( $c[0] ) . ' widgets <span aria-hidden="true">&rarr;</span></a></div><div class="rd-wgrid">' . $cards . '</div></div>';
	return rd_section( 'rd-band', [ rd_html( $html ) ] );
}

function rd_widget_card( $x ) {
	$c = rd_categories()[ $x['cat'] ];
	$d = rd_descriptions()[ $x['short'] ] ?? '';
	return '<a class="rd-wcard" href="' . esc_url( rd_url( 'widgets/' . $x['short'] . '/' ) ) . '" data-cat="' . esc_attr( $x['cat'] ) . '" data-tier="' . ( $x['pro'] ? 'pro' : 'free' ) . '" data-name="' . esc_attr( strtolower( $x['title'] . ' ' . $d . ' ' . $c[0] ) ) . '" style="--rd-cat:' . esc_attr( $c[2] ) . '">'
		. '<span class="rd-wcard-icon">' . rd_icon( $x['icon'] ) . '</span>'
		. '<span class="rd-wcard-body"><span class="rd-wcard-title">' . esc_html( $x['title'] ) . '</span><span class="rd-wcard-desc">' . esc_html( $d ) . '</span></span>'
		. rd_badge( $x['pro'] ) . '</a>';
}

function rd_cta_band() {
	$cat  = (array) get_option( 'rd_catalog', [] );
	$pro  = count( array_filter( $cat, static fn( $x ) => $x['pro'] ) );
	$html = '<div class="rd-cta"><div><h2>Start with the free plugin. Add Pro when a page needs more.</h2><p>Free has ' . ( count( $cat ) - $pro ) . ' widgets and no limits on sites or pages. Pro adds ' . $pro . ' more, the header and footer builder and priority support.</p></div>'
		. '<div class="rd-cta-actions"><a class="rd-btn is-light" href="' . esc_url( rd_url( 'pricing/' ) ) . '">Compare plans</a><a class="rd-btn is-accent" href="' . esc_url( rd_url( 'widgets/' ) ) . '">Browse all widgets</a></div></div>';
	return rd_section( 'rd-band rd-cta-band', [ rd_html( $html ) ] );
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
