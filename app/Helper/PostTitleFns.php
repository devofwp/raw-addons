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
 * Which post, and the editor notices, are the family's: @see PostFns.
 */
class PostTitleFns {

	/**
	 * Every value the `link_to` control offers.
	 */
	const LINK_MODES = [ 'none', 'post', 'custom' ];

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

	/**
	 * Where the title points.
	 *
	 * @param string   $mode One of self::LINK_MODES.
	 * @param array    $url  Elementor URL control value, for `custom`.
	 * @param \WP_Post $post The post, for `post`.
	 */
	public static function link( string $mode, array $url, \WP_Post $post ): array {
		$mode = in_array( $mode, self::LINK_MODES, true ) ? $mode : 'none';

		if ( 'custom' === $mode ) {
			return LinkFns::from_url_control( $url );
		}

		$link = LinkFns::none( $mode );

		if ( 'post' === $mode ) {
			$link['href'] = (string) get_permalink( $post );
			// A title linking to the page it is already on says so.
			$link['current'] = is_singular() && get_queried_object_id() === $post->ID;
		}

		return $link;
	}
}
