<?php
/**
 * A post's title as markup, and where it links.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostTitleFns
 *
 * **The title is `get_the_title()`, unmodified**, so the `the_title` filter —
 * which translation, SEO and "title as HTML" plugins hook — and core's
 * Protected: / Private: prefixes all still apply. It is passed through kses
 * rather than `esc_html()`, because post titles may carry inline markup
 * (`<em>`, `<br>`) and core prints them unescaped; kses keeps that and drops
 * anything that runs.
 *
 * Which post, the editor notices and where a link points are the family's:
 * @see PostFns — `resolve_post()`, `post_link()` and `LINK_MODES`, which this
 * class used to own until the Post Excerpt needed the same link.
 */
class PostTitleFns {

	/**
	 * The title as markup: core's title, through core's filters, made safe.
	 *
	 * A title that carries its own `<a>` loses it when the widget links the
	 * title: an anchor inside an anchor is invalid, and browsers "fix" it by
	 * closing the outer link early, which splits the title in two.
	 *
	 * @param \WP_Post $post   The post.
	 * @param bool     $linked Whether the widget wraps the title in a link.
	 */
	public static function title_html( \WP_Post $post, bool $linked = false ): string {
		$allowed = wp_kses_allowed_html( 'post' );

		if ( $linked ) {
			unset( $allowed['a'] );
		}

		return trim( wp_kses( (string) get_the_title( $post ), $allowed ) );
	}
}
