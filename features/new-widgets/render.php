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
	// Add to cart: the button mode emits our anchor, the form mode hands over
	// to WooCommerce's own single-product form.
	'atc buttons'    => substr_count( $html, 'ratc-button' ),
	'atc qty input'  => substr_count( $html, 'class="ratc-qty"' ),
	'atc price'      => substr_count( $html, 'ratc-price' ),
	'woo cart form'  => substr_count( $html, '<form class="' ) + substr_count( $html, 'variations_form' ),
	'variation rows' => substr_count( $html, 'data-attribute_name' ),
	'editor notice'  => substr_count( $html, 'rpg-notice' ),
	// Mini cart. Note that under wp-cli WC()->cart is null (WooCommerce builds
	// it on wp_loaded, frontend only), so `cart items` is expected to be 0
	// here even with a full cart — it is not evidence the panel is broken.
	'cart scope'     => substr_count( $html, 'raw-addons-cart-scope' ),
	'cart toggle'    => substr_count( $html, 'rct-toggle' ),
	'cart count'     => substr_count( $html, 'class="rct-count' ),
	'cart subtotal'  => substr_count( $html, 'rct-subtotal' ),
	'cart panel'     => substr_count( $html, 'rmc-panel' ) + substr_count( $html, 'rsc-drawer' ),
	'cart overlay'   => substr_count( $html, 'rsc-overlay' ),
	'cart fragment'  => substr_count( $html, 'widget_shopping_cart_content' ),
	'cart items'     => substr_count( $html, 'woocommerce-mini-cart-item' ),
	// Product filters. `filter groups` counts the rendered filter blocks; the
	// results inside come from the same partial the ajax handler renders, so a
	// healthy render here means the ajax response would be healthy too.
	'filter panel'   => substr_count( $html, 'rpf-panel' ),
	'filter groups'  => substr_count( $html, '<div class="rpf-group ' ),
	'filter options' => substr_count( $html, 'rpf-option' ),
	'filter pills'   => substr_count( $html, 'rpf-pill' ),
	'filter pages'   => substr_count( $html, 'rpf-page ' ) + substr_count( $html, 'rpf-page"' ),
	'ajax settings'  => substr_count( $html, 'data-rpf-settings' ),
	'ajax nonce'     => substr_count( $html, 'data-rpf-nonce' ),
	// Quick view. The modal itself is built in JavaScript and filled by ajax,
	// so a headless render can only ever show the *triggers* — `qv modal 0` is
	// expected here and says nothing about whether the modal works.
	'qv triggers'    => substr_count( $html, 'data-rqv-product' ),
	'qv card button' => substr_count( $html, 'rpg-quick-view' ),
	'qv widget'      => substr_count( $html, 'raw-addons-product-quick-view' ),
	// Wishlist. Under wp-cli there is no cookie and no logged-in user, so the
	// list is always empty here — `wl saved 0` and an empty state are the
	// expected result, not a broken widget.
	'list toggles'   => substr_count( $html, 'rpg-list-toggle' ),
	'list saved'     => substr_count( $html, 'is-active' ),
	'list empty'     => substr_count( $html, 'rpl-empty-text' ),
	'list toolbar'   => substr_count( $html, 'rpl-toolbar' ),
	// Compare is a table, so its columns are cells rather than cards.
	'compare rows'   => substr_count( $html, '<tr class="rpc-row' ),
	'compare cells'  => substr_count( $html, 'data-rpl-entry' ),
	// Cart page. Under wp-cli WC()->cart is null, so WooFns::page_shortcode_html()
	// returns nothing at all and the widget falls back to its editor notice —
	// every marker below reading 0, and `editor notice` reading 1, is the
	// *expected* headless result for this widget, not a broken cart. What a
	// render here does prove is that the widget registers, that its controls
	// resolve and that neither the widget nor the template fatals.
	'woo page scope' => substr_count( $html, 'raw-addons-woo-page' ),
	'cart page'      => substr_count( $html, 'raw-addons-cart-page' ),
	'cart form'      => substr_count( $html, 'woocommerce-cart-form' ),
	'cart rows'      => substr_count( $html, 'woocommerce-cart-form__cart-item' ),
	'cart totals'    => substr_count( $html, 'cart_totals' ),
	'cart coupon'    => substr_count( $html, 'name="coupon_code"' ),
	'cart update'    => substr_count( $html, 'name="update_cart"' ),
	'cart checkout'  => substr_count( $html, 'checkout-button' ),
	'cross sells'    => substr_count( $html, 'cross-sells' ),
	'cart empty msg' => substr_count( $html, 'cart-empty' ),
	// Checkout. Same wp-cli caveat as the cart, and one more on top: the
	// checkout shortcode renders *nothing at all* when the cart is empty
	// (WC_Shortcode_Checkout::checkout() returns early), so headlessly this
	// widget always falls through to its editor notice. Every marker below
	// reading 0 is expected here.
	'checkout'       => substr_count( $html, 'raw-addons-checkout' ),
	'checkout form'  => substr_count( $html, 'woocommerce-checkout' ),
	'billing fields' => substr_count( $html, 'woocommerce-billing-fields' ),
	'shipping flds'  => substr_count( $html, 'woocommerce-shipping-fields' ),
	'review table'   => substr_count( $html, 'woocommerce-checkout-review-order-table' ),
	'payment box'    => substr_count( $html, 'id="payment"' ),
	'place order'    => substr_count( $html, 'id="place_order"' ),
	'coupon bar'     => substr_count( $html, 'woocommerce-form-coupon-toggle' ),
	'login bar'      => substr_count( $html, 'woocommerce-form-login-toggle' ),
	'review thumbs'  => substr_count( $html, 'rck-thumb' ),
	// My account. Same wp-cli caveat as the other two page stylers —
	// WC_Shortcode_My_Account::output() opens with its own `is_null( WC()->cart )`
	// guard — so every marker below reads 0 headlessly and the widget falls
	// through to its editor notice.
	'my account'     => substr_count( $html, 'raw-addons-my-account' ),
	'account nav'    => substr_count( $html, 'woocommerce-MyAccount-navigation"' ),
	'account links'  => substr_count( $html, 'woocommerce-MyAccount-navigation-link' ),
	'account active' => substr_count( $html, 'is-active' ),
	'account pane'   => substr_count( $html, 'woocommerce-MyAccount-content' ),
	'login form'     => substr_count( $html, 'woocommerce-form-login' ),
	'register form'  => substr_count( $html, 'woocommerce-form-register' ),
	// Product data. Unlike the page stylers this needs no cart, so it *does*
	// render headlessly — a run with a manual product id should show real
	// counts here, and all-zero means the product did not resolve.
	'data widget'    => substr_count( $html, 'raw-addons-product-data' ),
	'data blocks'    => substr_count( $html, 'rpd-block' ),
	'data title'     => substr_count( $html, 'rpd-title' ),
	'data price'     => substr_count( $html, 'rpd-price' ),
	'data excerpt'   => substr_count( $html, 'rpd-excerpt' ),
	'data stock'     => substr_count( $html, 'rpd-stock' ),
	'data meta'      => substr_count( $html, 'rpd-meta ' ),
	'data sku'       => substr_count( $html, 'rpd-sku' ),
	// Product images. Needs no cart either, so this renders headlessly — a run
	// with a manual product id should show a main image and one thumbnail per
	// gallery image. Note `lightbox` counts the *trigger*, not the overlay: the
	// overlay is built in JavaScript and appended to <body>, so a headless
	// render can never show it.
	'images widget'  => substr_count( $html, 'raw-addons-product-images' ),
	'images main'    => substr_count( $html, 'rpi-main-image' ),
	'images thumbs'  => substr_count( $html, 'data-rpi-thumb' ),
	'images expand'  => substr_count( $html, 'rpi-expand' ),
	'images holder'  => substr_count( $html, 'rpi-placeholder' ),
	// Reviews. `comments_template()` bails unless the main query is singular or
	// $withcomments is set — WooFns::with_product_comments() sets it, so the
	// review list *does* render headlessly. What will be missing under wp-cli
	// is anything depending on the theme: the template is chosen through the
	// `comments_template` filter, and the widget adds WooCommerce's own loader
	// when the theme has not. `review form 0` is normal for a product nobody
	// has bought when the shop requires a verified purchase.
	'rating summary' => substr_count( $html, 'rpr-summary' ),
	'rating stars'   => substr_count( $html, 'star-rating' ),
	'rating bars'    => substr_count( $html, 'rpr-bar-row' ),
	'reviews block'  => substr_count( $html, 'woocommerce-Reviews' ),
	'review items'   => substr_count( $html, 'comment_container' ),
	'review noreply' => substr_count( $html, 'woocommerce-noreviews' ),
	'review form'    => substr_count( $html, 'review_form' ),
	// Product tabs. Renders headlessly for the same reason the Reviews widget
	// does — with_product_comments() sets $withcomments. `tab panels` counts
	// what WooCommerce's own `woocommerce_product_tabs` filter returned for
	// this product, so 0 means the product has no description, no attributes
	// and no open reviews, not that the widget is broken.
	'tabs widget'    => substr_count( $html, 'raw-addons-product-tabs' ),
	'tab titles'     => substr_count( $html, 'rpt-nav-title' ),
	'tab acc titles' => substr_count( $html, 'rpt-acc-title' ),
	'tab panels'     => substr_count( $html, 'rpt-panel ' ),
	'tab woo panels' => substr_count( $html, 'woocommerce-Tabs-panel--' ),
	// Related products. Renders headlessly — no cart needed. The cards are the
	// shared ones, so `product cards` at the top of this list counts them too;
	// these markers are about the relation itself. `related cards 0` on the
	// `related` relation usually means the product shares no category or tag
	// with anything else, which is WooCommerce's own rule, not a fault here.
	'related widget' => substr_count( $html, 'raw-addons-product-related' ),
	'related head'   => substr_count( $html, 'rrp-heading' ),
	'related cards'  => substr_count( $html, '<div class="rpg-item' ),
	// Login form. Needs no plugin and no cart, so it renders headlessly — but
	// wp-cli has no logged-in user, so this always shows the *form*, never the
	// signed-in message. `login filters` counts the three login_form_* hook
	// points only when something is hooked to them; 0 is normal on a site with
	// no captcha plugin and says nothing about whether they are applied.
	'login form'     => substr_count( $html, 'raw-addons-login-form' ),
	'login fields'   => substr_count( $html, 'class="raf-input"' ),
	'login submit'   => substr_count( $html, 'raf-submit' ),
	'login ajax'     => substr_count( $html, 'data-raf-ajax' ),
	'login links'    => substr_count( $html, 'raf-links' ),
	'login signedin' => substr_count( $html, 'raf-signed-in' ),
	// Registration form. Also renders headlessly. `reg form 0` with everything
	// else 0 means registration is off in Settings → General — the widget shows
	// the closed message instead, and `reg closed` counts that. wp-cli is not
	// the editor, so the editor-only "you can still style it" note never
	// appears here.
	'reg form'       => substr_count( $html, 'raw-addons-registration-form' ),
	// Counted by a field name only this form emits — the login form's inputs
	// carry the same `raf-input` class, so counting the class would count both.
	'reg fields'     => substr_count( $html, 'name="user_login"' ),
	'reg password'   => substr_count( $html, 'name="pass1"' ),
	'reg honeypot'   => substr_count( $html, 'rawadd_hp' ),
	'reg terms'      => substr_count( $html, 'name="rawadd_terms"' ),
	'reg closed'     => substr_count( $html, 'raf-closed' ),
	'reg flags'      => substr_count( $html, 'name="has_password"' ),
	// Password reset. Renders headlessly, but wp-cli carries no cookie and no
	// query string, so it is always the *request* form: `pw reset fields 0` and
	// `pw rp key 0` are the expected result, not a broken widget. The reset half
	// only appears for a request carrying a key that verifies.
	'pw form'        => substr_count( $html, 'raw-addons-password-reset' ),
	'pw request'     => substr_count( $html, 'state-request' ),
	'pw reset'       => substr_count( $html, 'state-reset' ),
	// Counted by markers this widget alone emits. `name="user_login"` and
	// `name="pass1"` would count the registration form's fields too, and a
	// marker that needs arithmetic to mean anything is a marker that will be
	// read wrong. The trailing quote matters: `raf-row-user` is a prefix of the
	// registration form's `raf-row-username`.
	'pw user field'  => substr_count( $html, 'raf-row-user"' ),
	'pw rp key'      => substr_count( $html, 'name="rp_key"' ),
	'pw link target' => substr_count( $html, 'name="reset_page"' ),
	'pw intro'       => substr_count( $html, 'raf-intro' ),
	// Search form. Needs no plugin, no cart and no query string, so it renders
	// completely headlessly — the only widget in this phase that does. The
	// toggle and overlay markers are 0 for a classic-layout instance, which is
	// the layout, not a fault.
	'search form'    => substr_count( $html, 'raw-addons-search-form' ),
	'search field'   => substr_count( $html, 'class="rsf-input"' ),
	'search submit'  => substr_count( $html, '<button type="submit" class="rsf-submit"' ),
	'search toggle'  => substr_count( $html, 'class="rsf-toggle"' ),
	'search overlay' => substr_count( $html, 'rsf-backdrop' ),
	'search types'   => substr_count( $html, 'name="post_type[]"' ),
	'search label'   => substr_count( $html, 'class="rsf-label' ),
	// Nav menu. Renders headlessly, but only if the site actually has a menu:
	// `nav menu 0` with `nav notice 1` means no menu was chosen or none exists,
	// which is the widget working, not failing. `nav arrows` counts disclosure
	// buttons, so 0 means the chosen menu has no submenu items.
	'nav menu'       => substr_count( $html, 'raw-addons-nav-menu' ),
	'nav items'      => substr_count( $html, 'class="menu-item' ),
	'nav submenus'   => substr_count( $html, 'rnm-submenu' ),
	'nav arrows'     => substr_count( $html, 'class="rnm-arrow"' ),
	'nav toggle'     => substr_count( $html, 'class="rnm-toggle"' ),
	'nav notice'     => substr_count( $html, 'raw-addons-menu-notice' ),
	// Mobile menu. Same menu, different chrome — `nav items` and `nav arrows`
	// above count both widgets' items, because the list markup is shared. These
	// are the drawer itself.
	'mob menu'       => substr_count( $html, 'raw-addons-mobile-menu' ),
	'mob drawer'     => substr_count( $html, 'rmm-drawer' ),
	'mob overlay'    => substr_count( $html, 'rmm-overlay' ),
	'mob close'      => substr_count( $html, 'rmm-close' ),
	'mob lock'       => substr_count( $html, 'data-rnm-lock' ),
	'menu scope'     => substr_count( $html, 'raw-addons-menu-scope' ),
	// Site logo. Renders headlessly, but what it shows depends on the site:
	// `logo core 1` means a Site Identity logo is set (core's own
	// `custom-logo-link`), `logo core 0` with `logo title 1` is the site-title
	// fallback, and `logo image 1` is a chosen image. `logo notice` is always 0
	// here — wp-cli is not the editor.
	'logo widget'    => substr_count( $html, 'class="raw-addons-site-logo ' ),
	'logo core'      => substr_count( $html, 'class="custom-logo-link' ),
	'logo image'     => substr_count( $html, 'class="rsl-image' ),
	'logo title'     => substr_count( $html, 'class="rsl-title"' ),
	'logo tagline'   => substr_count( $html, 'class="rsl-tagline"' ),
	'logo dup link'  => substr_count( $html, 'aria-hidden="true" tabindex="-1"' ),
	'logo notice'    => substr_count( $html, 'raw-addons-site-logo-notice' ),
	// Post title. Under wp-cli there is no loop and no singular query, so the
	// `current` source is *meant* to resolve nothing — `post title 0` for the
	// defaults is correct, not broken. Render with
	// '{"post_source":"manual","post_id":"<id>"}' to see a title.
	'post title'     => substr_count( $html, 'class="rpti-title"' ),
	'title link'     => substr_count( $html, 'class="rpti-link"' ),
	'title current'  => substr_count( $html, 'aria-current="page"' ),
	'post notice'    => substr_count( $html, 'raw-addons-post-notice' ),
	// Post content. Same as the title: `current` resolves nothing under wp-cli.
	// `content placeholder` is editor-only, so 0 here; a manual post pointing
	// at a page that contains this widget renders nothing (the recursion
	// guard), which is also what an empty `post content 0` means.
	'post content'   => substr_count( $html, 'class="raw-addons-post-content ' ),
	'content placeholder' => substr_count( $html, 'is-placeholder' ),
	'page links'     => substr_count( $html, 'post-page-numbers' ),
	// Post excerpt. Same as the two above: `current` resolves nothing under
	// wp-cli. `excerpt more` counts Read More links; `excerpt inline` is 1 when
	// the link runs on from the text. A post with neither an excerpt nor
	// content renders nothing at all, which is `post excerpt 0` with
	// `post notice 0` on the frontend.
	'post excerpt'   => substr_count( $html, 'class="raw-addons-post-excerpt ' ),
	'excerpt more'   => substr_count( $html, 'class="rpex-more"' ),
	'excerpt inline' => substr_count( $html, 'rpex-more-inline' ),
	'excerpt sr'     => substr_count( $html, 'class="rpex-sr"' ),
	// Featured image. `current` resolves nothing under wp-cli, same as the rest
	// of the post family. `fi post image` counts core's own `wp-post-image`
	// class, so `fi image 1` with `fi post image 0` means the fallback is what
	// rendered — or that the delegation to get_the_post_thumbnail() was lost.
	'featured image' => substr_count( $html, 'class="raw-addons-featured-image"' ),
	'fi post image'  => substr_count( $html, 'wp-post-image' ),
	'fi fallback'    => substr_count( $html, 'is-fallback' ),
	'fi figure'      => substr_count( $html, '<figure class="rfi-figure">' ),
	'fi caption'     => substr_count( $html, 'class="rfi-caption"' ),
	'fi link'        => substr_count( $html, '<a class="rfi-frame' ),
	// Post meta. `current` resolves nothing under wp-cli, same as the rest of
	// the family. `meta items` counts the items that survived resolving, so it
	// is lower than the number configured whenever one had nothing to say —
	// and `meta seps` is always one less than `meta items`, or 0.
	'post meta'      => substr_count( $html, 'class="raw-addons-post-meta"' ),
	'meta items'     => substr_count( $html, '<li class="rpme-item' ),
	'meta seps'      => substr_count( $html, 'class="rpme-separator"' ),
	'meta links'     => substr_count( $html, 'class="rpme-link"' ),
	'meta terms'     => substr_count( $html, 'class="rpme-term"' ),
	// Author box. The `post` source resolves nothing under wp-cli, same as the
	// rest of the family, and `archive` never resolves there at all — render
	// with '{"author_source":"manual","author_id":"1"}'. `ab avatar 0` with a
	// user resolved means Settings -> Discussion has avatars switched off, not
	// a broken widget. `ab dup link` counts archive links hidden from
	// assistive technology; at most one archive link is ever left named.
	'author box'     => substr_count( $html, 'class="raw-addons-author-box"' ),
	'ab avatar'      => substr_count( $html, 'class="rab-avatar-img' ),
	'ab name'        => substr_count( $html, 'class="rab-name"' ),
	'ab bio'         => substr_count( $html, 'class="rab-bio"' ),
	'ab count'       => substr_count( $html, 'rab-meta-item rab-count' ),
	'ab website'     => substr_count( $html, 'rab-meta-item rab-website' ),
	'ab profiles'    => substr_count( $html, 'class="rab-profile"' ),
	'ab rel me'      => substr_count( $html, 'rel="me"' ),
	'ab dup link'    => substr_count( $html, 'aria-hidden="true" tabindex="-1"' ),
	// Post comments. `current` resolves nothing under wp-cli, same as the rest
	// of the family — render with '{"post_source":"manual","post_id":"<id>"}'.
	// `pc pagination 0` is expected here whatever the settings say:
	// paginate_comments_links() returns immediately unless the *main* query is
	// singular, and under wp-cli it is not. `pc form 0` on a post that is not
	// accepting comments is also correct, not broken — comment_form() prints
	// nothing at all when comments are closed.
	'post comments'  => substr_count( $html, 'class="raw-addons-post-comments"' ),
	'pc title'       => substr_count( $html, 'class="rpcm-title"' ),
	'pc items'       => substr_count( $html, '<article id="div-comment-' ),
	'pc children'    => substr_count( $html, 'class="children"' ),
	'pc pagination'  => substr_count( $html, 'class="rpcm-pagination"' ),
	'pc closed'      => substr_count( $html, 'class="rpcm-closed"' ),
	'pc form'        => substr_count( $html, 'class="comment-form"' ),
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
