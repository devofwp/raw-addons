<?php
/**
 * Template: the cart panel body — WooCommerce's own mini cart.
 *
 * Shared by every cart widget that shows the cart contents.
 *
 * `widget_shopping_cart_content` is WooCommerce's **built-in** fragment key —
 * WC_AJAX::get_refreshed_fragments() seeds the fragment array with it before
 * any filter runs. Using that exact class is the whole reason this body
 * refreshes after every add or remove with no code of ours involved. Do not
 * rename it, and do not bind a JS listener inside it: the ajax replaces the
 * node with replaceWith(), which destroys whatever was attached.
 */

use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="widget_shopping_cart_content">
	<?php echo WooFns::mini_cart_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
