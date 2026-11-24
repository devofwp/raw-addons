<?php
/**
 * Docs helpers: read a widget's registered Elementor settings and turn them into
 * reference HTML (setting tables, style summaries, quick start), plus the docs shell
 * (sidebar, "On this page", prev/next).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/catalog-lib.php';

/* ---------------------------------------------------------------------------
 * Reading the settings
 * ------------------------------------------------------------------------- */

/**
 * Elementor drops labels, tabs and other editor-only data from controls on the front end
 * ("optimized control loading"). The docs need the editor view: switch that off and make
 * the widget rebuild its control stack.
 */
function rd_docs_editor_controls( $widget ) {
	static $switched = false;
	if ( ! $switched ) {
		$p = new ReflectionProperty( \Elementor\Core\Frontend\Performance::class, 'is_frontend' );
		$p->setAccessible( true );
		$p->setValue( null, false );
		$switched = true;
	}
	\Elementor\Plugin::$instance->controls_manager->delete_stack( $widget );
	return $widget->get_controls();
}

const RD_DOCS_GROUPS = [
	'typography'  => 'Typography',
	'border'      => 'Border',
	'box-shadow'  => 'Box shadow',
	'text-shadow' => 'Text shadow',
	'background'  => 'Background',
	'css-filter'  => 'CSS filters',
	'image-size'  => 'Image size',
	'text-stroke' => 'Text stroke',
];

/** Types that are layout helpers in the panel, not settings. */
const RD_DOCS_SKIP = [ 'section', 'tabs', 'tab', 'divider', 'hidden', 'deprecated_notice' ];

function rd_docs_text( $s ) {
	return trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( (string) $s ), ENT_QUOTES ) ) );
}

/**
 * A widget's settings as [ tab => [ section_id => [ label, condition, rows[] ] ] ] for the
 * content and style tabs. Group controls (typography, border…) collapse to one row.
 */
function rd_docs_model( array $controls ) {
	$model    = [ 'content' => [], 'style' => [] ];
	$sections = [];
	$groups   = [];
	foreach ( $controls as $id => $c ) {
		$tab = $c['tab'] ?? 'content';
		if ( 'section' === ( $c['type'] ?? '' ) ) {
			$sections[ $id ] = $c;
			if ( isset( $model[ $tab ] ) && '_' !== $id[0] ) {
				$model[ $tab ][ $id ] = [
					'label' => rd_docs_text( $c['label'] ?? '' ) ?: ucwords( str_replace( [ 'sec_', 'section_', '_' ], [ '', '', ' ' ], $id ) ),
					'cond'  => $c['condition'] ?? null,
					'rows'  => [],
				];
			}
			continue;
		}
		$sec = $c['section'] ?? '';
		if ( ! isset( $model[ $tab ][ $sec ] ) || in_array( $c['type'] ?? '', RD_DOCS_SKIP, true ) ) {
			continue;
		}
		$inner = '';
		if ( ! empty( $c['inner_tab'] ) && isset( $controls[ $c['inner_tab'] ] ) ) {
			$inner = rd_docs_text( $controls[ $c['inner_tab'] ]['label'] ?? '' );
		}
		if ( ! empty( $c['groupType'] ) ) {
			$key = $sec . '|' . ( $c['groupPrefix'] ?? $id ) . '|' . $inner;
			if ( isset( $groups[ $key ] ) ) {
				continue;
			}
			$groups[ $key ] = true;
			$label          = RD_DOCS_GROUPS[ $c['groupType'] ] ?? ucwords( str_replace( '-', ' ', $c['groupType'] ) );
			if ( 'popover_toggle' === ( $c['type'] ?? '' ) && ! empty( $c['label'] ) && ! in_array( rd_docs_text( $c['label'] ), [ 'Typography', 'Box Shadow', 'Text Shadow' ], true ) ) {
				$label = rd_docs_text( $c['label'] );
			}
			$c = [ 'type' => 'group', 'group' => $c['groupType'], 'label' => $label, 'condition' => $c['condition'] ?? null ];
		}
		$model[ $tab ][ $sec ]['rows'][] = [ 'id' => $id, 'c' => $c, 'inner' => $inner ];
	}
	foreach ( $model as $tab => $secs ) {
		$model[ $tab ] = array_filter( $secs, static fn( $s ) => $s['rows'] );
	}
	return $model;
}

/** The Raw Addons extensions the widget gets on its Advanced tab (Sticky, Tilt…). */
function rd_docs_extensions( array $controls ) {
	$out = [];
	foreach ( $controls as $id => $c ) {
		if ( 'section' === ( $c['type'] ?? '' ) && 'advanced' === ( $c['tab'] ?? '' ) && preg_match( '/^(raw_addons|rawadd)_/', $id ) ) {
			$label = rd_docs_text( $c['label'] ?? $id );
			$pro   = (bool) preg_match( '/Raw Addons Pro\s*$/iu', $label );
			$label = trim( preg_replace( '/\s*[—–-]\s*Raw Addons( Pro)?\s*$/iu', '', $label ) );
			$out[] = $label . ( $pro ? ' (Pro)' : '' );
		}
	}
	return array_values( array_unique( array_filter( $out ) ) );
}

/* ---------------------------------------------------------------------------
 * Describing one setting
 * ------------------------------------------------------------------------- */

function rd_docs_option_label( $c, $value ) {
	$o = $c['options'][ $value ] ?? null;
	if ( is_array( $o ) ) {
		$o = $o['title'] ?? $o['label'] ?? null;
	}
	$o = rd_docs_text( (string) $o );
	return '' !== $o ? $o : ucwords( str_replace( [ '-', '_' ], ' ', (string) $value ) );
}

/** What can be chosen, in a few words. */
function rd_docs_options( array $c ) {
	$type = $c['type'] ?? '';
	switch ( $type ) {
		case 'switcher':
			return 'On / Off';
		case 'select':
		case 'choose':
		case 'visual_choice':
		case 'raw-addons-image-select':
			$opts = [];
			foreach ( array_keys( (array) ( $c['options'] ?? [] ) ) as $k ) {
				if ( '' === (string) $k && 'select' === $type ) {
					continue;
				}
				$opts[] = rd_docs_option_label( $c, $k );
			}
			$opts = array_values( array_unique( array_filter( $opts ) ) );
			if ( ! $opts ) {
				return 'Choice';
			}
			$more = count( $opts ) > 8 ? ' <em>+' . ( count( $opts ) - 8 ) . ' more</em>' : '';
			return implode( ', ', array_map( 'esc_html', array_slice( $opts, 0, 8 ) ) ) . $more;
		case 'select2':
		case 'raw-select2':
			return ! empty( $c['multiple'] ) || 'raw-select2' === $type ? 'Pick one or more' : 'Pick one';
		case 'slider':
			$units = (array) ( $c['size_units'] ?? [ 'px' ] );
			$u     = reset( $units ) ?: 'px';
			$r     = $c['range'][ $u ] ?? null;
			$range = $r ? ( $r['min'] ?? 0 ) . '–' . ( $r['max'] ?? '' ) . ' ' . $u : '';
			return trim( 'Slider ' . $range ) . ( count( $units ) > 1 ? ' <em>' . esc_html( implode( ' · ', $units ) ) . '</em>' : '' );
		case 'number':
			$r = isset( $c['min'] ) || isset( $c['max'] ) ? ' ' . ( $c['min'] ?? '' ) . '–' . ( $c['max'] ?? '' ) : '';
			return 'Number' . $r;
		case 'color':
			return 'Colour';
		case 'dimensions':
			return 'Top, right, bottom, left';
		case 'media':
			return 'Image';
		case 'gallery':
			return 'Images';
		case 'icons':
		case 'icon':
			return 'Icon';
		case 'url':
			return 'Link';
		case 'text':
			return 'Text';
		case 'textarea':
			return 'Text (multi-line)';
		case 'wysiwyg':
			return 'Rich text';
		case 'code':
			return 'Code';
		case 'date_time':
			return 'Date and time';
		case 'font':
			return 'Font';
		case 'animation':
		case 'hover_animation':
		case 'exit_animation':
			return 'Animation';
		case 'repeater':
			return 'List of items';
		case 'group':
			return 'Group';
		case 'popover_toggle':
			return 'Options panel';
		default:
			return esc_html( ucwords( str_replace( [ '-', '_' ], ' ', $type ) ) );
	}
}

/** The default value as plain text (the Spec Table escapes it). Empty when there is nothing worth saying. */
function rd_docs_default( array $c ) {
	if ( ! array_key_exists( 'default', $c ) ) {
		return '';
	}
	$d    = $c['default'];
	$type = $c['type'] ?? '';
	if ( 'switcher' === $type ) {
		return ( ! empty( $c['return_value'] ) ? $c['return_value'] : 'yes' ) === $d ? 'On' : 'Off';
	}
	if ( in_array( $type, [ 'select', 'choose', 'visual_choice', 'raw-addons-image-select' ], true ) ) {
		return '' === (string) $d || is_array( $d ) ? '' : rd_docs_option_label( $c, $d );
	}
	if ( 'slider' === $type && is_array( $d ) ) {
		return isset( $d['size'] ) && '' !== $d['size'] ? $d['size'] . ( $d['unit'] ?? '' ) : '';
	}
	if ( 'color' === $type && is_string( $d ) && '' !== $d ) {
		return $d;
	}
	if ( in_array( $type, [ 'text', 'textarea', 'number' ], true ) && is_scalar( $d ) && '' !== (string) $d ) {
		$t = rd_docs_text( $d );
		return '“' . ( mb_strlen( $t ) > 40 ? mb_substr( $t, 0, 38 ) . '…' : $t ) . '”';
	}
	return '';
}

/** "Shown when Enable Slider is on" from an Elementor condition array. */
function rd_docs_condition( $cond, array $controls ) {
	if ( ! is_array( $cond ) || ! $cond ) {
		return '';
	}
	$parts = [];
	foreach ( $cond as $key => $value ) {
		$neg = '!' === substr( $key, -1 );
		$id  = rtrim( $key, '!' );
		$id  = preg_replace( '/\[.*\]$/', '', $id );
		$c   = $controls[ $id ] ?? null;
		if ( ! $c ) {
			continue;
		}
		$name = rd_docs_text( $c['label'] ?? $id ) ?: $id;
		if ( 'switcher' === ( $c['type'] ?? '' ) ) {
			$on      = ( '' !== $value && [] !== $value );
			$parts[] = '<b>' . esc_html( $name ) . '</b> is ' . ( $on !== $neg ? 'on' : 'off' );
			continue;
		}
		$vals = array_filter( array_map( static fn( $v ) => is_scalar( $v ) && '' !== (string) $v ? rd_docs_option_label( $c, $v ) : null, (array) $value ) );
		if ( ! $vals ) {
			$parts[] = '<b>' . esc_html( $name ) . '</b> is ' . ( $neg ? 'set' : 'empty' );
			continue;
		}
		$list = count( $vals ) > 3 ? implode( ', ', array_slice( $vals, 0, 3 ) ) . ' …' : implode( ', ', $vals );
		$parts[] = '<b>' . esc_html( $name ) . '</b> ' . ( $neg ? 'is not ' : 'is ' ) . esc_html( $list );
	}
	return $parts ? implode( ' and ', $parts ) : '';
}


/* ---------------------------------------------------------------------------
 * Rendering the reference: every part is a widget (Spec Table, Section Intro…)
 * ------------------------------------------------------------------------- */

function rd_docs_anchor( $s ) {
	return sanitize_title( $s );
}

/** The widget's main style control (its options are pictured under Styles) and how many styles there are. */
function rd_docs_primary( $id = null, $count = 0 ) {
	static $primary = [ null, 0 ];
	if ( func_num_args() ) {
		$primary = [ $id, $count ];
	}
	return $primary;
}

/**
 * Spec Table rows for the settings of one Content-tab section. A run of settings with
 * the same condition gets one "condition line" above it instead of repeating it.
 */
function rd_docs_rows( array $rows, array $controls, $section_cond = '' ) {
	$out   = [];
	$conds = array_map( static fn( $r ) => rd_docs_condition( $r['c']['condition'] ?? null, $controls ), $rows );
	$conds = array_map( static fn( $c ) => $c === $section_cond ? '' : $c, $conds );
	foreach ( $rows as $i => $r ) {
		$cond_i = $conds[ $i ];
		$in_run = '' !== $cond_i && ( ( $conds[ $i - 1 ] ?? null ) === $cond_i || ( $conds[ $i + 1 ] ?? null ) === $cond_i );
		if ( $in_run && ( $conds[ $i - 1 ] ?? null ) !== $cond_i ) {
			$out[] = rd_row( [ 'type' => 'when', 'label' => 'These appear when ' . $cond_i . ':' ] );
		}
		$c     = $r['c'];
		$type  = $c['type'] ?? '';
		$label = rd_docs_text( $c['label'] ?? '' );
		if ( in_array( $type, [ 'raw_html', 'alert', 'notice' ], true ) ) {
			$note = rd_docs_text( $c['raw'] ?? $c['content'] ?? '' );
			if ( $note ) {
				$out[] = rd_row( [ 'type' => 'note', 'label' => esc_html( $note ) ] );
			}
			continue;
		}
		if ( 'heading' === $type ) {
			if ( $label ) {
				$out[] = rd_row( [ 'type' => 'heading', 'label' => esc_html( $label ) ] );
			}
			continue;
		}
		if ( '' === $label ) {
			continue;
		}
		$desc = [];
		if ( $d = rd_docs_text( $c['description'] ?? '' ) ) {
			$desc[] = esc_html( $d );
		}
		if ( 'repeater' === $type && ! empty( $c['fields'] ) ) {
			$f = [];
			foreach ( $c['fields'] as $field ) {
				$fl = rd_docs_text( $field['label'] ?? '' );
				if ( $fl && ! in_array( $field['type'] ?? '', RD_DOCS_SKIP, true ) && ! in_array( $field['type'] ?? '', [ 'heading', 'raw_html', 'alert' ], true ) ) {
					$f[] = $fl;
				}
			}
			if ( $f ) {
				$desc[] = 'Each item has: ' . esc_html( implode( ', ', array_unique( $f ) ) ) . '.';
			}
		}
		if ( ! $in_run && $cond_i ) {
			$desc[] = '<em>Shown when ' . $cond_i . '.</em>';
		}
		[ $primary, $count ] = rd_docs_primary();
		$out[] = rd_row(
			[
				'type'        => 'row',
				'label'       => esc_html( $label ),
				'tags'        => $r['inner'] ? str_replace( ',', ' ', $r['inner'] ) : '',
				'responsive'  => array_key_exists( 'responsive', $c ) ? 'yes' : '',
				'options'     => $r['id'] === $primary && $count > 1 ? $count . ' styles, pictured under <a href="#styles">Styles</a>' : rd_docs_options( $c ),
				'default'     => rd_docs_default( $c ),
				'description' => implode( "\n\n", $desc ),
				'in_run'      => $in_run ? 'yes' : '',
			]
		);
	}
	return $out;
}

/** One Spec Table per section; each carries the CSS ID the "On this page" list links to. */
function rd_docs_content_tab( array $sections, array $controls, $prefix = 'content-' ) {
	$out = [];
	foreach ( $sections as $s ) {
		$cond = rd_docs_condition( $s['cond'], $controls );
		$rows = rd_docs_rows( $s['rows'], $controls, $cond );
		if ( ! $rows ) {
			continue;
		}
		$out[] = rd_kit(
			'spec-table',
			[
				'title'       => $s['label'],
				'note'        => $cond ? 'This section appears when ' . $cond . '.' : '',
				'rows'        => $rows,
				'_element_id' => $prefix . rd_docs_anchor( $s['label'] ),
				'_margin'     => [ 'unit' => 'px', 'top' => '28', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ],
			]
		);
	}
	return $out;
}

/** Controls that change behaviour or content rather than looks. */
const RD_DOCS_BEHAVIOUR = [ 'switcher', 'select2', 'raw-select2', 'text', 'textarea', 'wysiwyg', 'url', 'repeater', 'number', 'media', 'icons', 'date_time' ];

/** A Style-tab section that holds behaviour settings (Ajax filter, Load more…) and needs a full table. */
function rd_docs_is_behaviour_section( array $s ) {
	foreach ( $s['rows'] as $r ) {
		if ( in_array( $r['c']['type'] ?? '', RD_DOCS_BEHAVIOUR, true ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Style tab: behaviour sections as full Spec Tables, then one Spec Table in its
 * "cards of tags" look listing what each remaining section can style.
 */
function rd_docs_style_tab( array $sections, array $controls ) {
	$out = [];
	foreach ( $sections as $id => $s ) {
		if ( rd_docs_is_behaviour_section( $s ) ) {
			$out = array_merge( $out, rd_docs_content_tab( [ $id => $s ], $controls, 'style-' ) );
			unset( $sections[ $id ] );
		}
	}
	$rows = [];
	foreach ( $sections as $s ) {
		$items = [];
		foreach ( $s['rows'] as $r ) {
			$c = $r['c'];
			if ( in_array( $c['type'] ?? '', [ 'heading', 'raw_html', 'alert', 'notice' ], true ) ) {
				continue;
			}
			$l = rd_docs_text( $c['label'] ?? '' );
			if ( '' !== $l ) {
				$items[ $l . '|' . $r['inner'] ] = rd_row( [ 'type' => 'row', 'label' => esc_html( $l ), 'tags' => $r['inner'] ? str_replace( ',', ' ', $r['inner'] ) : '' ] );
			}
		}
		if ( $items ) {
			$cond   = rd_docs_condition( $s['cond'], $controls );
			$rows[] = rd_row( [ 'type' => 'heading', 'label' => esc_html( $s['label'] ), 'description' => $cond ? 'When ' . $cond : '' ] );
			$rows   = array_merge( $rows, array_values( $items ) );
		}
	}
	if ( $rows ) {
		$out[] = rd_kit( 'spec-table', [ 'title' => '', 'look' => 'cards', 'rows' => $rows, '_margin' => [ 'unit' => 'px', 'top' => '18', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ] ] );
	}
	return $out;
}

/** An H2 of the article: Section Intro with the CSS ID the "On this page" list links to. */
function rd_docs_h2( $id, $title, $text = '', array $extra = [] ) {
	return rd_kit(
		'section-intro',
		array_merge(
			[
				'kicker'      => '',
				'title'       => $title,
				'title_tag'   => 'h2',
				'description' => $text,
				'size'        => 'sm',
				'text_width'  => [ 'unit' => '%', 'size' => 100 ],
				'_element_id' => $id,
				'_margin'     => [ 'unit' => 'px', 'top' => '48', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ],
				'_padding'    => [ 'unit' => 'px', 'top' => '28', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ],
				'_border_border' => 'solid',
				'_border_width'  => [ 'unit' => 'px', 'top' => '1', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ],
				'_border_color'  => RD_LINE,
			],
			$extra
		)
	);
}

/* ---------------------------------------------------------------------------
 * Shell: Sidebar Nav | article | Anchor Nav ("On this page")
 * ------------------------------------------------------------------------- */

function rd_docs_url( $path = '' ) {
	return rd_url( 'docs/' . $path );
}

/** Left sidebar: Sidebar Nav with every category and its widgets (current page detected by the widget). */
function rd_docs_sidebar( array $catalog ) {
	$groups = [];
	$links  = [];
	foreach ( rd_categories() as $slug => $c ) {
		$list = array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug );
		if ( ! $list ) {
			continue;
		}
		$groups[] = rd_row( [ 'slug' => $slug, 'title' => $c[0], 'icon' => rd_ico( $c[1] ), 'color' => $c[2] ] );
		foreach ( $list as $x ) {
			$links[] = rd_row( [ 'label' => $x['title'], 'link' => rd_link( rd_docs_url( 'widgets/' . $x['short'] . '/' ) ), 'group' => $slug, 'badge' => $x['pro'] ? 'pro' : 'none' ] );
		}
	}
	return rd_kit(
		'sidebar-nav',
		[
			'top_links'          => [
				rd_row( [ 'label' => 'Docs home', 'link' => rd_link( rd_docs_url() ), 'icon' => rd_ico( 'book-open' ) ] ),
				rd_row( [ 'label' => 'Widget reference', 'link' => rd_link( rd_docs_url( 'widgets/' ) ), 'icon' => rd_ico( 'layout-grid' ) ] ),
			],
			'groups_label'       => 'Widgets',
			'groups'             => $groups,
			'links'              => $links,
			'search_placeholder' => 'Filter widgets',
			'empty_text'         => 'No widget matches.',
			'toggle_text'        => 'Browse the docs',
			'collapse'           => 'tablet',
			'max_height'         => [ 'unit' => 'vh', 'size' => 80 ],
		]
	);
}

/** The right-hand "On this page" list: Anchor Nav in its List look. */
function rd_docs_toc( array $items ) {
	if ( ! $items ) {
		return null;
	}
	$rows = [];
	foreach ( $items as [ $anchor, $label, $level ] ) {
		$rows[] = rd_row( [ 'label' => $label, 'anchor' => $anchor, 'level' => 3 <= (int) $level ? '2' : '1' ] );
	}
	return rd_kit( 'anchor-nav', [ 'look' => 'list', 'title' => 'On this page', 'items' => $rows, 'numbered' => '', 'spy' => 'yes', 'aria_label' => 'On this page' ] );
}

/** A sticky docs column (Sticky Element extension on the container). */
function rd_docs_col( array $elements, array $extra ) {
	return rd_c(
		array_merge(
			[
				'content_width'            => 'full',
				'flex_direction'           => 'column',
				'flex_gap'                 => rd_gap( 0 ),
				'padding'                  => rd_pad( 32, 0, 40, 0 ),
				'_flex_shrink'             => 0,
				'rawadd_sticky_enable'     => 'yes',
				'rawadd_sticky_offset'     => 140,
				'rawadd_sticky_breakpoint' => '1024',
			],
			$extra
		),
		$elements
	);
}

/** Saves a docs page: sidebar | article | "On this page". */
function rd_docs_save( $slug, $title, $parent, array $article, array $toc, $excerpt = '', $order = 0 ) {
	global $rd_docs_catalog;
	$toc_el = rd_docs_toc( $toc );
	$cols   = [
		rd_docs_col( [ rd_docs_sidebar( $rd_docs_catalog ) ], [ 'width' => rd_px( 264 ), 'width_tablet' => rd_px( 100, '%' ), 'padding_tablet' => rd_pad( 20, 0, 0, 0 ), 'rawadd_sticky_enable' => 'yes' ] ),
		rd_c(
			[ 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => rd_gap( 0 ), 'padding' => rd_pad( 36, 0, 96, 0 ), '_flex_grow' => 1, '_flex_shrink' => 1, '_flex_size' => 'custom', 'width' => rd_px( 10, '%' ), 'width_tablet' => rd_px( 100, '%' ) ],
			$article
		),
	];
	if ( $toc_el ) {
		$cols[] = rd_docs_col( [ $toc_el ], [ 'width' => rd_px( 210 ), 'hide_tablet' => 'hidden-tablet', 'hide_mobile' => 'hidden-mobile' ] );
	}
	$band = rd_c(
		array_merge(
			[
				'content_width'         => 'boxed',
				'boxed_width'           => rd_px( 1480 ),
				'flex_direction'        => 'row',
				'flex_direction_tablet' => 'column',
				'flex_align_items'      => 'flex-start',
				'flex_align_items_tablet' => 'stretch',
				'flex_wrap'             => 'nowrap',
				'flex_gap'              => rd_gap( 52 ),
				'flex_gap_tablet'       => rd_gap( 0 ),
				'padding'               => rd_pad( 0, 32, 0, 32 ),
				'padding_mobile'        => rd_pad( 0, 16, 0, 16 ),
				'background_background' => 'classic',
				'background_color'      => '#FFFFFF',
			],
			rd_border( 1, 0, 0, 0 )
		),
		$cols
	);
	return rd_save_page( $slug, $title, [ $band ], [ 'parent' => $parent, 'excerpt' => $excerpt, 'menu_order' => $order ] );
}

/** Screenshot URL of one demo style, or '' when it has not been shot (see docs-shots.mjs). */
function rd_docs_shot( $short, $n ) {
	$up   = wp_upload_dir();
	$file = $up['basedir'] . "/rd-docs/$short/$n.webp";
	return file_exists( $file ) ? $up['baseurl'] . "/rd-docs/$short/$n.webp?v=" . filemtime( $file ) : '';
}
