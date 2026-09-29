<?php
/**
 * The globals `comments_template()` writes, captured and put back.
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
 * Class CommentScope
 *
 * `comments_template()` was written for a theme rendering the one post the
 * main query is on, and it takes several liberties a widget cannot leave
 * behind. This is the undo, and it is deliberately **orthogonal to whatever
 * stands the post up**: the Product Reviews widget wraps
 * `WooFns::with_product()` in it, the Post Comments widget wraps
 * `PostFns::with_post()`, and both want exactly this list restored.
 *
 * What `comments_template()` does that has to be undone — read off
 * `wp-includes/comment-template.php`, and asserted against it by
 * `features/new-widgets/test-post-comments.php`, because the next WordPress
 * release can quietly add one:
 *
 * - It **returns immediately** unless `is_single() || is_page() ||
 *   $withcomments`. On an Elementor page the second is true, but in a template
 *   part, an archive or a header it is not — so the global `$withcomments`
 *   (WordPress's own escape hatch, and the reason it exists) is set for the
 *   duration.
 * - It **overwrites `$wp_query->comments`**, `comment_count`,
 *   `max_num_comment_pages` and `comments_by_type` with *this* post's
 *   comments. On a page that has comments of its own, leaving that in place
 *   would give the page's own comment template somebody else's comments.
 * - It can **set the `cpage` query var** and flip `$overridden_cpage`, which
 *   changes comment pagination links for the rest of the request.
 *
 * Two things it does that are deliberately *not* undone:
 *
 * - It defines the constant `COMMENTS_TEMPLATE`, which cannot be undefined and
 *   means nothing to anything but itself.
 * - It `require`s the template rather than `require_once`ing it, so two
 *   widgets on one page both render. That is the behaviour we want.
 *
 * Same discipline as `Helper\HookScope`, and for the same reason: getting this
 * wrong is silent — the comments simply do not appear, or somebody else's do.
 */
class CommentScope {

	/**
	 * The `WP_Query` properties `comments_template()` assigns to.
	 *
	 * Named rather than inlined so the executed test can compare this list
	 * against every `$wp_query->…` assignment in core's function.
	 */
	const WP_QUERY_PROPS = [ 'comments', 'comment_count', 'max_num_comment_pages', 'comments_by_type' ];

	/**
	 * Runs a callback with `$withcomments` on, and puts everything back.
	 *
	 * Restores in a `finally`, so a throwing `comments_array` callback or a
	 * fatal in somebody's comment walker cannot leave the main query holding
	 * another post's comments for the rest of the request.
	 *
	 * @param callable $callback Receives nothing; its return value is returned.
	 *
	 * @return mixed
	 */
	public static function around( callable $callback ) {
		global $wp_query, $withcomments, $overridden_cpage;

		$prev_withcomments = $withcomments;
		$prev_overridden   = $overridden_cpage;
		$prev_cpage        = get_query_var( 'cpage' );

		$has_query = $wp_query instanceof \WP_Query;
		$prev      = [];

		if ( $has_query ) {
			foreach ( self::WP_QUERY_PROPS as $prop ) {
				$prev[ $prop ] = $wp_query->$prop;
			}
		}

		$withcomments = true;

		try {
			return $callback();
		} finally {
			$withcomments     = $prev_withcomments;
			$overridden_cpage = $prev_overridden;

			set_query_var( 'cpage', $prev_cpage );

			if ( $has_query ) {
				foreach ( $prev as $prop => $value ) {
					$wp_query->$prop = $value;
				}
			}
		}
	}
}
