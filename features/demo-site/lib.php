<?php
/**
 * Shared helpers for the Raw Addons demo site build (see README.md).
 * Loaded by every build script through `wp eval-file` (./wpt).
 *
 * Not part of the plugin package: devTools/build.js does not ship features/.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RD_DIR', __DIR__ );

/* ---------- Elementor data ---------- */

function rd_id( $seed = null ) {
	return substr( md5( null === $seed ? uniqid( '', true ) . mt_rand() : 'rd:' . $seed ), 0, 7 );
}
function rd_w( $type, $settings = [], $id = null ) {
	return [ 'id' => $id ?: rd_id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => (object) $settings, 'elements' => [] ];
}
function rd_c( $settings = [], $elements = [], $id = null ) {
	return [ 'id' => $id ?: rd_id(), 'elType' => 'container', 'isInner' => false, 'settings' => (object) $settings, 'elements' => array_values( array_filter( $elements ) ) ];
}
function rd_px( $v, $unit = 'px' ) {
	return [ 'unit' => $unit, 'size' => $v, 'sizes' => [] ];
}
function rd_pad( $t, $r, $b, $l, $unit = 'px' ) {
	return [ 'unit' => $unit, 'top' => (string) $t, 'right' => (string) $r, 'bottom' => (string) $b, 'left' => (string) $l, 'isLinked' => false ];
}
function rd_gap( $col, $row = null ) {
	$row = $row ?? $col;
	return [ 'column' => (string) $col, 'row' => (string) $row, 'isLinked' => $col === $row, 'unit' => 'px', 'size' => $col ];
}

/** Full-width child container. */
function rd_col( $class, $elements, $extra = [] ) {
	return rd_c(
		array_merge(
			[
				'content_width'  => 'full',
				'flex_direction' => 'column',
				'flex_gap'       => rd_gap( 0 ),
				'padding'        => rd_pad( 0, 0, 0, 0 ),
				'css_classes'    => $class,
			],
			$extra
		),
		$elements
	);
}
/* ---------- widget-built sections (see WIDGETIZE.md) ---------- */

define( 'RD_INK', '#13111F' );
define( 'RD_SOFT', '#F7F5FB' );
define( 'RD_LINE', '#E9E6F1' );

/** A Raw Addons widget element. */
function rd_kit( $name, array $settings = [], $id = null ) {
	return rd_w( 'raw-addons-' . $name, $settings, $id );
}
/** Elementor icon value from a Lucide name ("check" or "lucide-check"); eicon-* falls back to a box. */
function rd_ico( $name ) {
	$name = (string) $name;
	$name = 0 === strpos( $name, 'lucide-' ) ? substr( $name, 7 ) : ( 0 === strpos( $name, 'eicon-' ) || '' === $name ? 'box' : $name );
	return [ 'value' => 'lucide lucide-' . $name, 'library' => 'lucide-icons' ];
}
/** Elementor URL control value. */
function rd_link( $url ) {
	return [ 'url' => (string) $url, 'is_external' => '', 'nofollow' => '' ];
}
/** A repeater row with its own _id. */
function rd_row( array $row ) {
	return array_merge( [ '_id' => rd_id() ], $row );
}
/** A row of the UI kit buttons repeater. */
function rd_btn( $text, $url, $style = 'accent', $size = 'md', $icon = '' ) {
	return rd_row( [ 'text' => $text, 'link' => rd_link( $url ), 'style' => $style, 'size' => $size, 'icon' => $icon ? rd_ico( $icon ) : [ 'value' => '', 'library' => '' ], 'icon_position' => 'after' ] );
}
function rd_border( $t, $r, $b, $l, $color = RD_LINE ) {
	return [ 'border_border' => 'solid', 'border_width' => rd_pad( $t, $r, $b, $l ), 'border_color' => $color ];
}
function rd_radius( $px ) {
	return [ 'border_radius' => [ 'unit' => 'px', 'top' => (string) $px, 'right' => (string) $px, 'bottom' => (string) $px, 'left' => (string) $px, 'isLinked' => true ] ];
}
function rd_shadow( $v = 8, $blur = 24, $alpha = .06 ) {
	return [ 'box_shadow_box_shadow_type' => 'yes', 'box_shadow_box_shadow' => [ 'horizontal' => 0, 'vertical' => $v, 'blur' => $blur, 'spread' => 0, 'color' => 'rgba(19,17,31,' . $alpha . ')' ] ];
}

/**
 * Full-width band with a 1240px inner column. Background and padding are container
 * settings (no CSS classes): white, soft, ink, or glow (ink with a violet radial light).
 */
function rd_band( $look, array $elements, array $extra = [] ) {
	$bg = [
		'white' => [],
		'soft'  => [ 'background_background' => 'classic', 'background_color' => RD_SOFT ],
		'ink'   => [ 'background_background' => 'classic', 'background_color' => RD_INK ],
		'glow'  => [
			'background_background'        => 'gradient',
			'background_color'             => '#2E2363',
			'background_color_stop'        => rd_px( 0, '%' ),
			'background_color_b'           => RD_INK,
			'background_color_b_stop'      => rd_px( 62, '%' ),
			'background_gradient_type'     => 'radial',
			'background_gradient_position' => 'top center',
		],
	];
	return rd_c(
		array_merge(
			[
				'content_width'  => 'boxed',
				'boxed_width'    => rd_px( 1240 ),
				'flex_direction' => 'column',
				'flex_gap'       => rd_gap( 48 ),
				'padding'        => rd_pad( 104, 24, 104, 24 ),
				'padding_mobile' => rd_pad( 64, 16, 64, 16 ),
			],
			$bg[ $look ] ?? [],
			$extra
		),
		$elements
	);
}
/** Plain full-width inner container (row or column). */
function rd_box( array $elements, array $extra = [] ) {
	return rd_c( array_merge( [ 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => rd_gap( 0 ), 'padding' => rd_pad( 0, 0, 0, 0 ) ], $extra ), $elements );
}
/** Two or more columns that stack on phones. */
function rd_cols( array $elements, $gap = 64, array $extra = [] ) {
	return rd_box(
		$elements,
		array_merge( [ 'flex_direction' => 'row', 'flex_direction_mobile' => 'column', 'flex_gap' => rd_gap( $gap ), 'flex_wrap' => 'nowrap', 'flex_align_items' => 'center' ], $extra )
	);
}
/** A column of rd_cols() taking a share of the row. */
function rd_colw( array $elements, $percent, array $extra = [] ) {
	return rd_box( $elements, array_merge( [ 'width' => rd_px( $percent, '%' ), 'width_mobile' => rd_px( 100, '%' ) ], $extra ) );
}

/**
 * Create or update a page built with Elementor.
 */
function rd_save_page( $slug, $title, $data, $args = [] ) {
	$args     = array_merge( [ 'template' => 'elementor_header_footer', 'parent' => 0, 'excerpt' => '', 'menu_order' => 0 ], $args );
	$existing = get_page_by_path( ( $args['parent'] ? get_page_uri( $args['parent'] ) . '/' : '' ) . $slug, OBJECT, 'page' );
	$postarr  = [
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_parent'  => $args['parent'],
		'post_excerpt' => $args['excerpt'],
		'menu_order'   => $args['menu_order'],
	];
	if ( $existing ) {
		$postarr['ID'] = $existing->ID;
		$id            = wp_update_post( $postarr );
	} else {
		$id = wp_insert_post( $postarr );
	}
	rd_store_elementor( $id, $data, 'wp-page', $args['template'] );
	return $id;
}

function rd_store_elementor( $id, $data, $doc_type, $template ) {
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', $doc_type );
	update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $id, '_elementor_css' );
	delete_post_meta( $id, '_elementor_element_cache' );
	delete_post_meta( $id, '_elementor_page_assets' );
}

/**
 * Raw Addons Pro header/footer builder template (post type elementor-raw_addons).
 */
function rd_template( $slug, $title, $type, $data, $show_on = [ 'sitewide-global' ] ) {
	$existing = get_page_by_path( $slug, OBJECT, 'elementor-raw_addons' );
	$id       = $existing ? $existing->ID : wp_insert_post( [ 'post_title' => $title, 'post_name' => $slug, 'post_type' => 'elementor-raw_addons', 'post_status' => 'publish' ] );
	wp_update_post( [ 'ID' => $id, 'post_title' => $title ] );
	update_post_meta( $id, 'template_type', $type );
	update_post_meta( $id, 'show_on', $show_on );
	update_post_meta( $id, 'choose_post', [] );
	rd_store_elementor( $id, $data, 'wp-post', 'elementor_canvas' );
	return $id;
}

/* ---------- media ---------- */

/**
 * Import a file from assets/ once and return its attachment id (deduplicated by meta _rd_src).
 */
function rd_media( $rel, $title = '', $force = false ) {
	$file = RD_DIR . '/assets/' . $rel;
	if ( ! file_exists( $file ) ) {
		WP_CLI::warning( "rd_media: missing $rel" );
		return 0;
	}
	$found = get_posts( [ 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_rd_src', 'meta_value' => $rel, 'fields' => 'ids', 'numberposts' => 1 ] );
	if ( $found && ! $force ) {
		return (int) $found[0];
	}
	if ( $found ) {
		wp_delete_attachment( $found[0], true );
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$tmp = wp_tempnam( basename( $file ) );
	copy( $file, $tmp );
	$id = media_handle_sideload( [ 'name' => sanitize_file_name( 'rd-' . str_replace( '/', '-', $rel ) ), 'tmp_name' => $tmp ], 0, $title ?: null );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "rd_media: $rel " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_rd_src', $rel );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	return (int) $id;
}

/** Elementor media control value. */
function rd_img( $id, $size = 'full' ) {
	return [ 'id' => (int) $id, 'url' => (string) wp_get_attachment_image_url( $id, $size ), 'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ), 'source' => 'library' ];
}

/** The image pools the demo draws from (attachment ids). */
function rd_pool( $kind ) {
	static $cache = [];
	if ( isset( $cache[ $kind ] ) ) {
		return $cache[ $kind ];
	}
	$map = [
		'art'      => 'art/',
		'photos'   => 'photos/',
		'products' => 'products/',
	];
	$ids = get_posts(
		[
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => -1,
			'fields'      => 'ids',
			'orderby'     => 'ID',
			'order'       => 'ASC',
			'meta_query'  => [ [ 'key' => '_rd_src', 'value' => '^' . $map[ $kind ], 'compare' => 'REGEXP' ] ],
		]
	);
	return $cache[ $kind ] = array_map( 'intval', $ids );
}

/** Portraits only (the people photos), landscape office shots excluded. */
function rd_portraits() {
	$offices = [ '1517245386807', '1521737604893', '1522071820081', '1552664730', '1556761175', '1557804506', '1600880292203' ];
	return array_values(
		array_filter(
			rd_pool( 'photos' ),
			static function ( $id ) use ( $offices ) {
				$src = get_post_meta( $id, '_rd_src', true );
				foreach ( $offices as $o ) {
					if ( false !== strpos( $src, $o ) ) {
						return false;
					}
				}
				return true;
			}
		)
	);
}

/* ---------- misc ---------- */

function rd_esc( $s ) {
	return esc_html( $s );
}
function rd_url( $path = '' ) {
	return home_url( '/' . ltrim( $path, '/' ) );
}

