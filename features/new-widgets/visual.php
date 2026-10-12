<?php
/**
 * Visual-test harness: puts one widget onto a test page once per style
 * variant, so every layout/style can be looked at in a real browser.
 *
 * Run through dev.sh so wp-cli reaches the database:
 *   ./features/new-widgets/dev.sh visual list                 every widget + its variants
 *   ./features/new-widgets/dev.sh visual queue                (re)write VISUAL-TEST.md, keeping ticks
 *   ./features/new-widgets/dev.sh visual <widget> [json]      build the test page for one widget
 *   ./features/new-widgets/dev.sh visual restore              put the test page back as it was
 *
 * Page: RAW_VISUAL_PAGE (slug, default `test-4`). Its original content and
 * Elementor meta are backed up once, the first time the harness touches it.
 *
 * What counts as a "variant": a select / image-select / choose control whose
 * id is a layout or style switch (see VARIANT_RE). The primary one (layout,
 * style, form_layout…) gets one block per option; every other variant
 * control gets one block per non-default option with everything else at
 * defaults — one-at-a-time, not a cartesian product, so the page stays
 * reviewable.
 *
 * Base settings: if the fixtures demo page (`rawtest-product-widgets`) has an
 * instance of the widget, its settings are the base — that is where the
 * "point at RawTest Canvas Tote" / "manual post id" choices already live, so
 * data-driven widgets render real content here too. A JSON argument is merged
 * on top of that.
 *
 * @var array $args Positional args from `wp eval-file`.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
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

$mode      = $args[0] ?? '';
$page_slug = getenv( 'RAW_VISUAL_PAGE' ) ?: 'test-4';
$plugin    = dirname( __DIR__, 2 );
$queue_md  = $plugin . '/features/new-widgets/VISUAL-TEST.md';

$types = \Elementor\Plugin::$instance->widgets_manager->get_widget_types();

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

// ---------------------------------------------------------------------------
// list / queue
// ---------------------------------------------------------------------------

if ( 'list' === $mode || 'queue' === $mode ) {
	$rows = [];

	foreach ( $types as $name => $widget ) {
		if ( 0 !== strpos( $name, 'raw-addons' ) ) {
			continue;
		}
		$summary = [];
		foreach ( rawtest_variant_controls( $widget ) as $id => $control ) {
			$summary[] = $id . ' ×' . count( $control['options'] );
		}
		$source = ( new ReflectionClass( $widget ) )->getFileName();
		$rows[] = [
			'name'    => $name,
			'title'   => $widget->get_title(),
			'plugin'  => false !== strpos( $source, '/raw-addons-pro/' ) ? 'pro' : 'free',
			'summary' => $summary ? implode( ', ', $summary ) : 'no variants',
			'blocks'  => count( rawtest_variant_blocks( $widget ) ),
		];
	}

	if ( 'list' === $mode ) {
		foreach ( $rows as $r ) {
			printf( "%-42s %-4s %3d blocks  %s\n", $r['name'], $r['plugin'], $r['blocks'], $r['summary'] );
		}
		printf( "\n%d widgets\n", count( $rows ) );
		return;
	}

	// queue: rewrite the checklist, keeping every existing status line and note.
	$existing = [];
	if ( is_readable( $queue_md ) ) {
		$current = null;
		foreach ( file( $queue_md ) as $line ) {
			if ( preg_match( '/^- \[(.)\] `([^`]+)`/', $line, $m ) ) {
				$current              = $m[2];
				$existing[ $current ] = [ 'mark' => $m[1], 'notes' => '' ];
			} elseif ( $current && preg_match( '/^\s{2,}\S/', $line ) ) {
				$existing[ $current ]['notes'] .= $line;
			} elseif ( '' !== trim( $line ) ) {
				$current = null;
			}
		}
	}

	$out  = "# Visual test queue\n\n";
	$out .= "Worked through by `/test-next`, one widget per run. Regenerate with\n";
	$out .= "`./features/new-widgets/dev.sh visual queue` — ticks and notes are kept.\n\n";
	$out .= "`[ ]` not tested · `[x]` all variants pass · `[!]` tested, open issue noted below it · `[-]` skipped (reason below)\n\n";

	$done = 0;
	foreach ( $rows as $r ) {
		$mark  = $existing[ $r['name'] ]['mark'] ?? ' ';
		$notes = $existing[ $r['name'] ]['notes'] ?? '';
		$done += ' ' !== $mark ? 1 : 0;
		$out  .= sprintf( "- [%s] `%s` — %s (%s) — %d blocks: %s\n%s", $mark, $r['name'], $r['title'], $r['plugin'], $r['blocks'], $r['summary'], $notes );
	}

	file_put_contents( $queue_md, $out );
	printf( "wrote %s — %d widgets, %d already tested\n", $queue_md, count( $rows ), $done );
	return;
}

// ---------------------------------------------------------------------------
// page helpers
// ---------------------------------------------------------------------------

$page = get_page_by_path( $page_slug, OBJECT, [ 'page', 'post' ] );

if ( ! $page ) {
	echo "No page with slug '{$page_slug}'. Create it, or set RAW_VISUAL_PAGE.\n";
	return;
}

$backup_keys = [ '_elementor_data', '_elementor_edit_mode', '_elementor_template_type', '_elementor_version', '_wp_page_template', '_elementor_page_settings' ];

if ( 'restore' === $mode ) {
	$backup = get_post_meta( $page->ID, '_rawtest_visual_backup', true );
	if ( ! is_array( $backup ) ) {
		echo "Nothing to restore — the harness has not touched this page.\n";
		return;
	}
	foreach ( $backup_keys as $key ) {
		if ( null === $backup['meta'][ $key ] ) {
			delete_post_meta( $page->ID, $key );
		} else {
			update_post_meta( $page->ID, $key, wp_slash( $backup['meta'][ $key ] ) );
		}
	}
	wp_update_post( [ 'ID' => $page->ID, 'post_content' => $backup['content'] ] );
	delete_post_meta( $page->ID, '_rawtest_visual_backup' );
	\Elementor\Plugin::$instance->files_manager->clear_cache();
	echo 'restored ' . get_permalink( $page->ID ) . "\n";
	return;
}

// ---------------------------------------------------------------------------
// build the test page for one widget
// ---------------------------------------------------------------------------

if ( '' === $mode || ! isset( $types[ $mode ] ) ) {
	echo $mode ? "NOT REGISTERED: {$mode}\n" : "usage: visual <widget-name> [settings-json] | list | queue | restore\n";
	return;
}

$overrides = json_decode( $args[1] ?? '{}', true );
if ( ! is_array( $overrides ) ) {
	echo "settings argument is not valid JSON\n";
	return;
}

if ( ! is_array( get_post_meta( $page->ID, '_rawtest_visual_backup', true ) ) ) {
	$meta = [];
	foreach ( $backup_keys as $key ) {
		$meta[ $key ] = metadata_exists( 'post', $page->ID, $key ) ? get_post_meta( $page->ID, $key, true ) : null;
	}
	update_post_meta( $page->ID, '_rawtest_visual_backup', [ 'content' => $page->post_content, 'meta' => $meta ] );
}

$widget   = $types[ $mode ];
$base     = array_merge( rawtest_repeater_defaults( $widget ), rawtest_fixture_settings( $mode ), $overrides );
$blocks   = rawtest_variant_blocks( $widget );
$elements = [];

foreach ( $blocks as $n => [ $label, $settings ] ) {
	$elements[] = [
		'id'       => 'rtvc' . $n,
		'elType'   => 'container',
		'isInner'  => false,
		'settings' => [
			'css_classes'  => 'rawtest-variant rawtest-v-' . $n,
			'_element_id'  => 'rawtest-v-' . $n,
			'content_width' => 'boxed',
			'flex_direction' => 'column',
			'padding'      => [ 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '40', 'left' => '20', 'isLinked' => false ],
			'border_border' => 'dashed',
			'border_width' => [ 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '1', 'left' => '0', 'isLinked' => false ],
			'border_color' => '#c9c9c9',
		],
		'elements' => [
			[
				'id'         => 'rtvh' . $n,
				'elType'     => 'widget',
				'widgetType' => 'heading',
				'elements'   => [],
				'settings'   => [
					'title'       => sprintf( '#%d — %s', $n, $label ),
					'header_size' => 'h6',
					'title_color' => '#8a8a8a',
					'_css_classes' => 'rawtest-label',
				],
			],
			[
				'id'         => 'rtvw' . $n,
				'elType'     => 'widget',
				'widgetType' => $mode,
				'elements'   => [],
				'settings'   => array_merge( $base, $settings ),
			],
		],
	];
}

update_post_meta( $page->ID, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );
update_post_meta( $page->ID, '_elementor_edit_mode', 'builder' );
update_post_meta( $page->ID, '_elementor_template_type', 'wp-page' );
update_post_meta( $page->ID, '_elementor_version', ELEMENTOR_VERSION );
update_post_meta( $page->ID, '_wp_page_template', 'elementor_header_footer' );
wp_update_post( [ 'ID' => $page->ID, 'post_title' => 'Visual test — ' . $widget->get_title() ] );

\Elementor\Plugin::$instance->files_manager->clear_cache();

printf( "widget : %s (%s)\n", $widget->get_title(), $mode );
printf( "source : %s\n", ( new ReflectionClass( $widget ) )->getFileName() );
printf( "base   : %s\n", $base ? 'fixture/override settings ' . wp_json_encode( $base ) : 'registered defaults' );
printf( "page   : %s\n", get_permalink( $page->ID ) );
printf( "editor : %s\n\n", admin_url( "post.php?post={$page->ID}&action=elementor" ) );
echo "blocks (each is .rawtest-v-N / #rawtest-v-N on the page):\n";
foreach ( $blocks as $n => [ $label ] ) {
	printf( "  #%-3d %s\n", $n, $label );
}
