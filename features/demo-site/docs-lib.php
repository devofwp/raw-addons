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
			$out[] = esc_html( $label ) . ( $pro ? '<span class="rd-dpro">Pro</span>' : '' );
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
			$more = count( $opts ) > 8 ? ' <span class="rd-dmore">+' . ( count( $opts ) - 8 ) . ' more</span>' : '';
			return implode( ', ', array_map( 'esc_html', array_slice( $opts, 0, 8 ) ) ) . $more;
		case 'select2':
		case 'raw-select2':
			return ! empty( $c['multiple'] ) || 'raw-select2' === $type ? 'Pick one or more' : 'Pick one';
		case 'slider':
			$units = (array) ( $c['size_units'] ?? [ 'px' ] );
			$u     = reset( $units ) ?: 'px';
			$r     = $c['range'][ $u ] ?? null;
			$range = $r ? ( $r['min'] ?? 0 ) . '–' . ( $r['max'] ?? '' ) . ' ' . $u : '';
			return trim( 'Slider ' . $range ) . ( count( $units ) > 1 ? ' <span class="rd-dmore">' . esc_html( implode( ' · ', $units ) ) . '</span>' : '' );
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

/** The default value, readable. Empty string when there is nothing worth saying. */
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
		return '<span class="rd-dswatch" style="--c:' . esc_attr( $d ) . '"></span>' . esc_html( $d );
	}
	if ( in_array( $type, [ 'text', 'textarea', 'number' ], true ) && is_scalar( $d ) && '' !== (string) $d ) {
		$t = rd_docs_text( $d );
		return '“' . esc_html( mb_strlen( $t ) > 40 ? mb_substr( $t, 0, 38 ) . '…' : $t ) . '”';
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
 * Rendering the reference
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
 * One table row per setting of a Content-tab section. A run of settings with the same
 * condition gets one "When …" row above it instead of repeating it on every row.
 */
function rd_docs_rows( array $rows, array $controls, $section_cond = '' ) {
	$out   = '';
	$conds = array_map( static fn( $r ) => rd_docs_condition( $r['c']['condition'] ?? null, $controls ), $rows );
	$conds = array_map( static fn( $c ) => $c === $section_cond ? '' : $c, $conds );
	foreach ( $rows as $i => $r ) {
		$cond_i = $conds[ $i ];
		$in_run = '' !== $cond_i && ( ( $conds[ $i - 1 ] ?? null ) === $cond_i || ( $conds[ $i + 1 ] ?? null ) === $cond_i );
		if ( $in_run && ( $conds[ $i - 1 ] ?? null ) !== $cond_i ) {
			$out .= '<tr class="is-when"><td colspan="3"><i class="lucide-eye" aria-hidden="true"></i> These appear when ' . $cond_i . ':</td></tr>';
		}
		$c     = $r['c'];
		$type  = $c['type'] ?? '';
		$label = rd_docs_text( $c['label'] ?? '' );
		if ( in_array( $type, [ 'raw_html', 'alert', 'notice' ], true ) ) {
			$note = rd_docs_text( $c['raw'] ?? $c['content'] ?? '' );
			if ( $note ) {
				$out .= '<tr class="is-note"><td colspan="3"><i class="lucide-info" aria-hidden="true"></i> ' . esc_html( $note ) . '</td></tr>';
			}
			continue;
		}
		if ( 'heading' === $type ) {
			if ( $label ) {
				$out .= '<tr class="is-sub"><th colspan="3">' . esc_html( $label ) . '</th></tr>';
			}
			continue;
		}
		if ( '' === $label ) {
			continue;
		}
		$desc  = rd_docs_text( $c['description'] ?? '' );
		$cond  = $in_run ? '' : $cond_i;
		$def   = rd_docs_default( $c );
		[ $primary, $count ] = rd_docs_primary();
		$opts = $r['id'] === $primary && $count > 1 ? $count . ' styles, pictured under <a href="#styles">Styles</a>' : rd_docs_options( $c );
		$resp  = array_key_exists( 'responsive', $c ) ? '<span class="rd-dtag" title="Can differ on desktop, tablet and mobile"><i class="lucide-monitor-smartphone" aria-hidden="true"></i></span>' : '';
		$inner = $r['inner'] ? '<span class="rd-dtag">' . esc_html( $r['inner'] ) . '</span>' : '';
		$what  = '';
		if ( $desc ) {
			$what .= '<p>' . esc_html( $desc ) . '</p>';
		}
		if ( 'repeater' === $type && ! empty( $c['fields'] ) ) {
			$f = [];
			foreach ( $c['fields'] as $fid => $field ) {
				$fl = rd_docs_text( $field['label'] ?? '' );
				if ( $fl && ! in_array( $field['type'] ?? '', RD_DOCS_SKIP, true ) && ! in_array( $field['type'] ?? '', [ 'heading', 'raw_html', 'alert' ], true ) ) {
					$f[] = $fl;
				}
			}
			if ( $f ) {
				$what .= '<p class="rd-dfields">Each item has: ' . esc_html( implode( ', ', array_unique( $f ) ) ) . '.</p>';
			}
		}
		if ( $cond ) {
			$what .= '<p class="rd-dcond"><i class="lucide-eye" aria-hidden="true"></i> Shown when ' . $cond . '.</p>';
		}
		$out .= '<tr' . ( $in_run ? ' class="in-when"' : '' ) . '><th scope="row"><span>' . esc_html( $label ) . '</span>' . $inner . $resp . '</th>'
			. '<td>' . $opts . ( $def ? '<div class="rd-ddef">Default: ' . $def . '</div>' : '' ) . '</td>'
			. '<td>' . ( $what ?: '<span class="rd-dnone">—</span>' ) . '</td></tr>';
	}
	return $out;
}

function rd_docs_content_tab( array $sections, array $controls, $prefix = 'content-' ) {
	$out = '';
	foreach ( $sections as $id => $s ) {
		$cond = rd_docs_condition( $s['cond'], $controls );
		$rows = rd_docs_rows( $s['rows'], $controls, $cond );
		if ( ! $rows ) {
			continue;
		}
		$out .= '<section class="rd-dsec" id="' . $prefix . esc_attr( rd_docs_anchor( $s['label'] ) ) . '">'
			. '<h3>' . esc_html( $s['label'] ) . '</h3>'
			. ( $cond ? '<p class="rd-dcond"><i class="lucide-eye" aria-hidden="true"></i> This section appears when ' . $cond . '.</p>' : '' )
			. '<div class="rd-dtable-wrap"><table class="rd-dtable"><thead><tr><th>Setting</th><th>Options</th><th>What it does</th></tr></thead><tbody>' . $rows . '</tbody></table></div></section>';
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
 * Style tab: one card per section listing what can be styled. Sections that hold
 * behaviour settings come first, as full tables.
 */
function rd_docs_style_tab( array $sections, array $controls ) {
	$tables = '';
	foreach ( $sections as $id => $s ) {
		if ( rd_docs_is_behaviour_section( $s ) ) {
			$tables .= rd_docs_content_tab( [ $id => $s ], $controls, 'style-' );
			unset( $sections[ $id ] );
		}
	}
	$out = '';
	foreach ( $sections as $id => $s ) {
		$items = [];
		foreach ( $s['rows'] as $r ) {
			$c = $r['c'];
			if ( in_array( $c['type'] ?? '', [ 'heading', 'raw_html', 'alert', 'notice' ], true ) ) {
				continue;
			}
			$l = rd_docs_text( $c['label'] ?? '' );
			if ( '' === $l ) {
				continue;
			}
			$key           = $l . ( $r['inner'] ? ' (' . $r['inner'] . ')' : '' );
			$items[ $key ] = '<li>' . esc_html( $l ) . ( $r['inner'] ? ' <span>' . esc_html( $r['inner'] ) . '</span>' : '' ) . '</li>';
		}
		if ( ! $items ) {
			continue;
		}
		$cond = rd_docs_condition( $s['cond'], $controls );
		$out .= '<div class="rd-dstyle"><h4>' . esc_html( $s['label'] ) . '</h4>'
			. ( $cond ? '<p class="rd-dcond"><i class="lucide-eye" aria-hidden="true"></i> When ' . $cond . '</p>' : '' )
			. '<ul>' . implode( '', $items ) . '</ul></div>';
	}
	return $tables . ( $out ? '<div class="rd-dstyles">' . $out . '</div>' : '' );
}

/* ---------------------------------------------------------------------------
 * Shell
 * ------------------------------------------------------------------------- */

function rd_docs_url( $path = '' ) {
	return rd_url( 'docs/' . $path );
}

/** Left sidebar: search, then every category with its widgets. */
function rd_docs_sidebar( array $catalog, $current = '', $current_page = '' ) {
	$guides = '<div class="rd-dnav-top">'
		. '<a href="' . esc_url( rd_docs_url() ) . '"' . ( 'home' === $current_page ? ' class="is-current"' : '' ) . '><i class="lucide-book-open" aria-hidden="true"></i>Docs home</a>'
		. '<a href="' . esc_url( rd_docs_url( 'widgets/' ) ) . '"' . ( 'widgets' === $current_page ? ' class="is-current"' : '' ) . '><i class="lucide-layout-grid" aria-hidden="true"></i>Widget reference</a>'
		. '</div>';
	$groups = '';
	foreach ( rd_categories() as $slug => $c ) {
		$list = array_filter( $catalog, static fn( $x ) => $x['cat'] === $slug );
		if ( ! $list ) {
			continue;
		}
		$open  = $current && isset( $catalog[ $current ] ) && $catalog[ $current ]['cat'] === $slug;
		$links = '';
		foreach ( $list as $x ) {
			$links .= '<li><a href="' . esc_url( rd_docs_url( 'widgets/' . $x['short'] . '/' ) ) . '"' . ( $x['short'] === $current ? ' class="is-current" aria-current="page"' : '' ) . ' data-rd-dname="' . esc_attr( strtolower( $x['title'] ) ) . '">' . esc_html( $x['title'] ) . ( $x['pro'] ? '<span class="rd-dpro">Pro</span>' : '' ) . '</a></li>';
		}
		$groups .= '<details class="rd-dnav-group"' . ( $open ? ' open' : '' ) . ' style="--rd-cat:' . esc_attr( $c[2] ) . '"><summary><i class="lucide-' . esc_attr( $c[1] ) . '" aria-hidden="true"></i>' . esc_html( $c[0] ) . '<span>' . count( $list ) . '</span></summary><ul>' . $links . '</ul></details>';
	}
	return '<aside class="rd-dnav" aria-label="Documentation"><button type="button" class="rd-dnav-toggle" aria-expanded="false"><i class="lucide-menu" aria-hidden="true"></i>Browse the docs</button>'
		. '<div class="rd-dnav-inner"><label class="rd-dnav-search"><i class="lucide-search" aria-hidden="true"></i><input type="search" placeholder="Filter widgets" data-rd-dfilter aria-label="Filter widgets"></label>'
		. $guides . '<div class="rd-dnav-label">Widgets</div>' . $groups . '<p class="rd-dnav-empty" hidden>No widget matches.</p></div></aside>';
}

/** The right-hand "On this page" list. */
function rd_docs_toc( array $items ) {
	if ( ! $items ) {
		return '';
	}
	$li = '';
	foreach ( $items as [ $anchor, $label, $level ] ) {
		$li .= '<li class="is-l' . (int) $level . '"><a href="#' . esc_attr( $anchor ) . '">' . esc_html( $label ) . '</a></li>';
	}
	return '<nav class="rd-dtoc" aria-label="On this page"><div class="rd-dtoc-label">On this page</div><ul>' . $li . '</ul></nav>';
}

/** Saves a docs page: sidebar + article + "On this page". */
function rd_docs_save( $slug, $title, $parent, $sidebar, $article, array $toc, $excerpt = '', $order = 0 ) {
	$html = '<div class="rd-docs' . ( $toc ? '' : ' is-home' ) . '">' . $sidebar . '<article class="rd-dmain">' . $article . '</article>' . rd_docs_toc( $toc ) . '</div>';
	return rd_save_page( $slug, $title, [ rd_section( 'rd-docs-band', [ rd_html( $html ) ] ) ], [ 'parent' => $parent, 'excerpt' => $excerpt, 'menu_order' => $order ] );
}

/** Screenshot URL of one demo style, or '' when it has not been shot (see docs-shots.mjs). */
function rd_docs_shot( $short, $n ) {
	$up   = wp_upload_dir();
	$file = $up['basedir'] . "/rd-docs/$short/$n.webp";
	return file_exists( $file ) ? $up['baseurl'] . "/rd-docs/$short/$n.webp?v=" . filemtime( $file ) : '';
}
