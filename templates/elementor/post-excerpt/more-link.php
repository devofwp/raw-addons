<?php
/**
 * Template part: the Post Excerpt's Read More link.
 *
 * Rendered in two places by `default.php` — inside the text when the link runs
 * on from it, after the text when it has its own line — so it is `require`d
 * rather than fetched with `Fns::get_template()`: it wants the caller's locals
 * (`$rpex_link`, `$rpex_more_text`, `$rpex_title`), and forwarding those
 * through `get_template()` is the recursion trap the family already hit once.
 *
 * @var array  $rpex_link      A link resolved by PostFns::post_link().
 * @var string $rpex_more_text The visible text.
 * @var string $rpex_title     The post title, for the accessible name.
 */

use RawAddons\Helper\LinkFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<a class="rpex-more"<?php echo LinkFns::attributes( $rpex_link ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>><?php echo esc_html( $rpex_more_text ); ?><?php if ( '' !== $rpex_title ) : ?><span class="rpex-sr"> <?php /* translators: %s: post title. */ printf( esc_html__( 'about %s', 'raw-addons' ), esc_html( $rpex_title ) ); ?></span><?php endif; ?></a>
