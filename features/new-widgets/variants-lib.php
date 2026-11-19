<?php
/**
 * Style-variant discovery shared by the visual-test harness (visual.php) and the
 * demo-site builder (features/demo-site/). Loaded inside `wp eval-file`.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( defined( 'RAWTEST_VARIANT_RE' ) ) {
	return;
}

// Elementor 4 strips `options`, `label` and friends from controls outside
// the editor (Performance::should_optimize_controls). The harness needs the
// full control list, so it claims to be the editor before any stack is built.
$rawtest_perf = new ReflectionProperty( \Elementor\Core\Frontend\Performance::class, 'is_frontend' );
$rawtest_perf->setAccessible( true );
$rawtest_perf->setValue( null, false );


const RAWTEST_VARIANT_RE = '/(^|_)(layout|style|skin|presets?|design|view|direction)$|^(trigger_type|button_type|animation_type|split_type|badge_type|preset_svg)$/';
// Variant-looking ids that are not a visual style of the widget itself.
const RAWTEST_VARIANT_SKIP_RE = '/^(wawadd_|rawadd_)|_font_style$|^slides_per_view$|(^|_)(title_tag|html_tag)$/';

/**
 * Variant controls of one widget, primary first.
 *
 * @return array<string, array{label:string, default:mixed, options:array, condition:array}>
 */
function rawtest_variant_controls( $widget ): array {
	$found        = [];
	$all_controls = $widget->get_controls();

	foreach ( $all_controls as $id => $control ) {
		$type = $control['type'] ?? '';

		if ( ! in_array( $type, [ 'select', 'select2', 'raw-addons-image-select', 'choose', 'switcher' ], true ) ) {
			continue;
		}
		// A control with a prefix_class adds a class to the widget wrapper: it
		// is a style hook by definition, whatever its id (Marquee's `source`,
		// `enable_dark_bg`, `title_stroke`). Alignment is left out — every
		// widget has one and it would double the page for little.
		// Only the widget's own Content/Style tabs: Elementor's shared Advanced
		// tab (width, position, hide-on-device, entrance animation, and this
		// plugin's parallax/cursor extensions) carries prefix_class too.
		$is_style_hook = ! empty( $control['prefix_class'] )
			&& ! preg_match( '/align/', $id )
			&& in_array( $control['tab'] ?? 'content', [ 'content', 'style' ], true )
			&& '_' !== $id[0];
		if ( ! ( preg_match( RAWTEST_VARIANT_RE, $id ) || $is_style_hook ) || preg_match( RAWTEST_VARIANT_SKIP_RE, $id ) ) {
			continue;
		}
		if ( 'switcher' === $type && ! $is_style_hook ) {
			continue;
		}
		// Only the content tab (and style-hook switches wherever they live);
		// a style-tab select named *_style is usually a border style.
		if ( ( $control['tab'] ?? 'content' ) !== 'content' && ! $is_style_hook ) {
			continue;
		}
		// Responsive copies (layout_tablet, layout_mobile) are the same switch.
		if ( ! empty( $control['responsive'] ) && preg_match( '/_(tablet|mobile|widescreen|laptop|tablet_extra|mobile_extra)$/', $id ) ) {
			continue;
		}

		// array_keys() turns '3' into int 3; Elementor always saves strings, and
		// widgets compare strictly ('3' !== $layout), so keep them strings.
		$options = 'switcher' === $type
			? [ 'no', (string) ( $control['return_value'] ?? 'yes' ) ]
			: array_map( 'strval', array_keys( (array) ( $control['options'] ?? [] ) ) );
		$options = array_values( array_filter( $options, static fn( $o ) => '' !== $o ) );

		if ( count( $options ) < 2 ) {
			continue;
		}

		$default = $control['default'] ?? $options[0];
		if ( 'switcher' === $type && '' === (string) $default ) {
			$default = 'no';
		}

		$found[ $id ] = [
			'label'     => (string) ( $control['label'] ?? $id ),
			'switcher'  => 'switcher' === $type,
			// A multi-select (Pricing Table's stackable `presets`) saves an
			// array: each block gets exactly one of its options.
			'multiple'  => ! empty( $control['multiple'] ),
			'default'   => is_array( $default ) ? '' : $default,
			'options'   => $options,
			// The section's condition too: a whole section can hang off one
			// switch (Post Grid's filter styles need `ajax_filter` on).
			'condition' => array_merge(
				(array) ( $all_controls[ $control['section'] ?? '' ]['condition'] ?? [] ),
				(array) ( $control['condition'] ?? [] )
			),
		];
	}

	// Primary switch first: the widget's own layout/style, then the rest.
	uksort(
		$found,
		static function ( $a, $b ) {
			$rank = static fn( $id ) => in_array( $id, [ 'layout', 'style', 'form_layout', 'skin', 'preset', 'presets' ], true ) ? 0 : 1;
			return $rank( $a ) <=> $rank( $b );
		}
	);

	return $found;
}

/** Simple `key => value` / `key => [values]` conditions become settings; `!`-conditions are left to defaults. */
function rawtest_condition_settings( array $condition ): array {
	$settings = [];
	foreach ( $condition as $key => $value ) {
		if ( false !== strpos( $key, '!' ) || false !== strpos( $key, '[' ) ) {
			continue;
		}
		$settings[ $key ] = is_array( $value ) ? reset( $value ) : $value;
	}
	return $settings;
}

/** Settings the fixtures demo page already uses for this widget, if any. */
function rawtest_fixture_settings( string $widget_name ): array {
	$demo = get_page_by_path( 'rawtest-product-widgets', OBJECT, 'page' );
	if ( ! $demo ) {
		return [];
	}

	$data  = json_decode( (string) get_post_meta( $demo->ID, '_elementor_data', true ), true );
	$stack = is_array( $data ) ? $data : [];

	while ( $stack ) {
		$el = array_shift( $stack );
		if ( ( $el['widgetType'] ?? '' ) === $widget_name ) {
			return (array) ( $el['settings'] ?? [] );
		}
		foreach ( (array) ( $el['elements'] ?? [] ) as $child ) {
			$stack[] = $child;
		}
	}

	return [];
}

/**
 * Repeater defaults with the `_id` each row gets when the widget is dropped in
 * the editor. Left to the raw control default, rows have no `_id` and
 * Elementor's CSS generator prints `Undefined array key "_id"` for every row —
 * a page no real user could produce.
 */
function rawtest_repeater_defaults( $widget ): array {
	$settings = [];
	foreach ( $widget->get_controls() as $id => $control ) {
		if ( 'repeater' !== ( $control['type'] ?? '' ) || empty( $control['default'] ) || ! is_array( $control['default'] ) ) {
			continue;
		}
		$settings[ $id ] = array_map(
			static fn( $row ) => is_array( $row ) ? $row + [ '_id' => substr( md5( $id . wp_json_encode( $row ) ), 0, 7 ) ] : $row,
			array_values( $control['default'] )
		);
	}
	return $settings;
}

/** One block per variant: [ label, settings ]. */
function rawtest_variant_blocks( $widget ): array {
	$controls = rawtest_variant_controls( $widget );

	if ( ! $controls ) {
		return [ [ 'default settings (no style variants)', [] ] ];
	}

	$blocks  = [];
	$primary = array_key_first( $controls );

	foreach ( $controls as $id => $control ) {
		foreach ( $control['options'] as $option ) {
			// Secondary switches: only the values the primary pass has not shown.
			if ( $id !== $primary && (string) $option === (string) $control['default'] ) {
				continue;
			}

			$blocks[] = [
				sprintf( '%s (%s) = %s', $control['label'], $id, $option ),
				array_merge(
					rawtest_condition_settings( $control['condition'] ),
					// 'no' is only the label: Elementor saves a switched-off switcher
					// as '', and widgets test it with ! empty().
					[ $id => $control['multiple'] ? [ $option ] : ( $control['switcher'] && 'no' === $option ? '' : $option ) ]
				),
			];
		}
	}

	return $blocks;
}
