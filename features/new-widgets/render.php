<?php
/**
 * Renders one Elementor widget headlessly and reports on the markup.
 *
 * Run through dev.sh so wp-cli reaches the database:
 *   ./features/new-widgets/dev.sh render raw-addons-product-grid '{"limit":4}'
 *
 * Catches the failure modes a browser check would catch — fatals, empty
 * output, a query that silently returns everything — without needing a page.
 *
 * @var array $args Positional args from `wp eval-file`: [ widget-name, settings-json ].
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$widget_name = $args[0] ?? '';
$overrides   = json_decode( $args[1] ?? '{}', true );

if ( ! is_array( $overrides ) ) {
	echo "settings argument is not valid JSON\n";
	return;
}

$types = \Elementor\Plugin::$instance->widgets_manager->get_widget_types();

if ( ! isset( $types[ $widget_name ] ) ) {
	echo "NOT REGISTERED: {$widget_name}\n\n";
	echo "Registered raw-addons widgets:\n";
	foreach ( array_keys( $types ) as $name ) {
		if ( 0 === strpos( $name, 'raw-addons' ) ) {
			echo "  {$name}\n";
		}
	}
	return;
}

$prototype = $types[ $widget_name ];

printf(
	"widget    : %s (%s)\ncategory  : %s\ncontrols  : %d\n\n",
	$prototype->get_title(),
	$widget_name,
	implode( ', ', $prototype->get_categories() ),
	count( $prototype->get_controls() )
);

// Start from the registered defaults so a sparse override still renders a
// realistic widget rather than one with every switch off.
$settings = [];
foreach ( $prototype->get_controls() as $id => $control ) {
	if ( array_key_exists( 'default', $control ) ) {
		$settings[ $id ] = $control['default'];
	}
}
$settings = array_merge( $settings, $overrides );

$class = get_class( $prototype );

try {
	$widget = new $class(
		[
			'id'         => 'devsh' . wp_rand( 100, 999 ),
			'elType'     => 'widget',
			'widgetType' => $widget_name,
			'settings'   => $settings,
		],
		[]
	);

	ob_start();
	$widget->render_content();
	$html = ob_get_clean();
} catch ( \Throwable $e ) {
	echo 'THREW ' . get_class( $e ) . ': ' . $e->getMessage() . "\n";
	echo $e->getFile() . ':' . $e->getLine() . "\n";
	return;
}

if ( '' === trim( wp_strip_all_tags( $html ) ) && strlen( $html ) < 400 ) {
	echo "WARNING: rendered almost nothing.\n";
}

// Generic markers, plus the product-widget ones. Extend as new widget
// families arrive.
$markers = [
	'bytes'          => strlen( $html ),
	'product cards'  => substr_count( $html, '<div class="rpg-item' ),
	'sale badges'    => substr_count( $html, 'rpg-badge-sale' ),
	'stock badges'   => substr_count( $html, 'rpg-badge-stock' ),
	'add to cart'    => substr_count( $html, 'add_to_cart_button' ),
	'star ratings'   => substr_count( $html, 'star-rating' ),
	'swiper slides'  => substr_count( $html, 'swiper-slide' ),
	// Trailing space, or the `rcg-items` container counts as a card.
	'category cards' => substr_count( $html, '<div class="rcg-item ' ),
	'category count' => substr_count( $html, 'rcg-count' ),
	'placeholders'   => substr_count( $html, 'woocommerce-placeholder' ),
	'empty state'    => substr_count( $html, 'rpg-empty' ),
	'woo scope'      => substr_count( $html, 'raw-addons-product-scope' ),
];

foreach ( $markers as $label => $count ) {
	printf( "  %-14s %d\n", $label, $count );
}

echo "\ntitles rendered:\n";
if ( preg_match_all( '/class="r[pc]g-title">\s*<a[^>]*>([^<]+)<\/a>/', $html, $m ) ) {
	foreach ( $m[1] as $t ) {
		echo '  - ' . trim( $t ) . "\n";
	}
} else {
	echo "  (none)\n";
}
