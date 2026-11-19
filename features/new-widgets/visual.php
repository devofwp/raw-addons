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

require_once __DIR__ . '/variants-lib.php';

$mode      = $args[0] ?? '';
$page_slug = getenv( 'RAW_VISUAL_PAGE' ) ?: 'test-4';
$plugin    = dirname( __DIR__, 2 );
$queue_md  = $plugin . '/features/new-widgets/VISUAL-TEST.md';

$types = \Elementor\Plugin::$instance->widgets_manager->get_widget_types();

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
