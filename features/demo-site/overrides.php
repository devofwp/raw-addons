<?php
/**
 * Per-widget demo tweaks, keyed by short widget name.
 *   settings => merged over the defaults for every block
 *   blocks   => [ [ label, settings ], … ] replaces the discovered variants
 *   dark     => true renders the stage on the ink background
 *   note     => HTML shown above the styles on the demo page (e.g. "needs an API key")
 *   doc      => HTML for the "Good to know" box of the widget's docs page (the demo note talks about the demo)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rd_overrides() {
	$faq = [
		[ 'Do I need to know how to code?', 'No. Every widget is set up from the Elementor panel: pick a style, change the words, adjust colours. Nothing to write by hand.', 'yes' ],
		[ 'Will it slow my site down?', 'Each widget loads its own small stylesheet only on pages that use it. Widgets you switch off do not load at all.', '' ],
		[ 'Does it work with my theme?', 'Yes. Raw Addons works with any theme that supports Elementor, including block and classic themes.', '' ],
		[ 'Can I copy blocks from this demo?', 'Yes. Press Copy on any style, then right-click in your editor and choose Raw Addons Live Paste.', '' ],
	];
	$ids     = (array) get_option( 'rd_demo_ids', [] );
	$mug     = (int) ( $ids['products']['terracotta-mug'] ?? 0 );
	$lamp    = (int) ( $ids['products']['sun-lamp'] ?? 0 );
	$fill    = static fn( $slug ) => '<a href="' . esc_url( add_query_arg( 'add-to-cart', $mug, home_url( '/widgets/' . $slug . '/' ) ) ) . '">Add a sample product to your cart</a>';
	$token   = static fn( $what ) => 'This widget shows your live ' . $what . ' once you add your own access token in its settings. The demo has no token, so each style shows the setup message you would see. The Copy button still copies the full style.';
	$cart    = static fn( $slug ) => [ 'note' => 'This widget shows the visitor’s own cart, so it starts empty. ' . $fill( $slug ) . ' to see it filled in.', 'doc' => 'Shows each visitor’s own cart, so it is empty until they add a product.' ];
	$tdoc    = static fn( $what ) => 'Add your ' . $what . ' in the widget’s settings. Until you do, the widget shows a setup message instead of posts.';

	return [
		'instagram-feed'      => [ 'note' => $token( 'Instagram posts' ), 'doc' => $tdoc( 'Instagram access token' ) ],
		'facebook-feed'       => [ 'note' => $token( 'Facebook page posts' ), 'doc' => $tdoc( 'Facebook Page access token and Page ID' ) ],
		'twitter-x-feed'      => [ 'note' => $token( 'posts from X' ), 'doc' => $tdoc( 'X (Twitter) API bearer token and username' ) ],
		'twitter-carousel'    => [ 'note' => $token( 'posts from X' ), 'doc' => $tdoc( 'X (Twitter) API bearer token and username' ) ],
		'advanced-google-map' => [ 'note' => 'Google Maps needs your own API key, added in the widget settings. The demo has none, so each style shows the setup message. The Copy button still copies the full style with its markers.', 'doc' => 'Needs your own Google Maps API key, added in the widget’s settings. Until you add one, the widget shows a setup message instead of the map.' ],
		'cart-page'           => $cart( 'cart-page' ),
		'checkout'            => [ 'note' => 'Checkout only appears when the cart has something in it. ' . $fill( 'checkout' ) . ' and the form appears in every style below.', 'doc' => 'The checkout form appears only when the cart has products in it.' ],
		'mini-cart'           => $cart( 'mini-cart' ),
		'side-cart'           => $cart( 'side-cart' ),
		'wishlist'            => [ 'note' => 'The wishlist belongs to each visitor, so it starts empty. Save a product with the heart on the <a href="' . esc_url( home_url( '/widgets/product-grid/' ) ) . '">Product Grid</a> page, then come back.', 'doc' => 'The wishlist belongs to each visitor, so it is empty until they save a product.' ],
		'product-compare'     => [ 'note' => 'The compare list belongs to each visitor, so it starts empty. Add products from the <a href="' . esc_url( home_url( '/widgets/product-grid/' ) ) . '">Product Grid</a> page, then come back.', 'doc' => 'The compare list belongs to each visitor, so it is empty until they add products to it.' ],
		'my-account'          => [ 'note' => 'Logged-out visitors see the login form. After logging in, each style shows the account menu and dashboard in its own layout.', 'doc' => 'Logged-out visitors see the login form. Logged-in customers see the account menu and dashboard.' ],
		'registration-form'   => [ 'doc' => 'The form shows only when <b>Anyone can register</b> is turned on in WordPress under Settings → General.' ],
		'advanced-accordion' => [
			'settings' => [
				'items' => array_map(
					static fn( $r, $i ) => [ '_id' => 'rdfaq' . $i, 'title' => $r[0], 'content' => '<p>' . $r[1] . '</p>', 'default_open' => $r[2] ],
					$faq,
					array_keys( $faq )
				),
			],
		],
	];
}
