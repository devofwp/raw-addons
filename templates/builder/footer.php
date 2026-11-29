<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package raw_addons
 */

defined( 'ABSPATH' ) || exit;

?>

</div><!-- #content -->

<?php do_action( 'raw_addons_hf_footer_markup' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons. ?>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
