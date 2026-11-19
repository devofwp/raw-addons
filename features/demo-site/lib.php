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

/** Boxed section: outer full-width band with a 1240px inner column. */
function rd_section( $class, $elements, $extra = [] ) {
	return rd_c(
		array_merge(
			[
				'content_width'  => 'boxed',
				'boxed_width'    => rd_px( 1240 ),
				'flex_direction' => 'column',
				'flex_gap'       => rd_gap( 0 ),
				'padding'        => rd_pad( 0, 24, 0, 24 ),
				'css_classes'    => $class,
			],
			$extra
		),
		$elements
	);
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
/** Raw HTML block (the demo's own markup; styled by site.css). */
function rd_html( $html, $class = '' ) {
	return rd_w( 'html', [ 'html' => $html, '_css_classes' => $class ] );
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
