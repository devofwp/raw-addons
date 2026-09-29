<?php
/**
 * A post's comments: the theme's template, or this widget's own.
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
 * Class PostCommentsFns
 *
 * **Both modes go through `comments_template()`.** That is the whole design,
 * and it is worth being clear about why, because "just call
 * `wp_list_comments()`" looks simpler and does not work:
 *
 * `wp_list_comments()` reads `$wp_query->comments` and **returns early when it
 * is empty**. The only thing in WordPress that fills it is
 * `comments_template()`, which also applies `comments_array`, works out
 * `max_num_comment_pages`, honours the threading, page-comments and
 * comment-order settings, includes the visitor's own unapproved comment, and
 * sets `cpage`. Handing `wp_list_comments()` a list fetched here instead skips
 * every one of those — pagination first.
 *
 * So the mode only decides **which file `comments_template()` includes**:
 *
 * - `theme` adds nothing. The theme's `comments.php` runs, and so does
 *   whatever Jetpack Comments, wpDiscuz or a page builder has hooked onto
 *   `comments_template`. Compatible, and styled by the theme.
 * - `default` points the `comments_template` filter at this plugin's own
 *   `templates/elementor/post-comments/comments.php`, through `HookScope`, for
 *   the length of one call. That is exactly how WooCommerce swaps the reviews
 *   template in (`WC_Template_Loader::comments_template_loader`) — a filter,
 *   not a copied core function.
 *
 * The globals `comments_template()` writes are put back by
 * `Helper\CommentScope`; which post is current is `PostFns::with_post()`'s.
 *
 * The included template needs the widget's settings and cannot be passed any,
 * because core `require`s it. They are parked on `self::$args` for the length
 * of the call and cleared in a `finally` — the same channel WooCommerce uses
 * for its own review template arguments.
 */
class PostCommentsFns {

	/**
	 * Every value the `comments_source` control offers.
	 */
	const MODES = [ 'default', 'theme' ];

	/**
	 * Settings for the template core is about to `require`.
	 *
	 * @var array
	 */
	protected static $args = [];

	/**
	 * The comments block as markup, or '' when there is nothing to show.
	 *
	 * @param \WP_Post $post The post.
	 * @param string   $mode One of self::MODES.
	 * @param array    $args Settings for the bundled template.
	 */
	public static function render( \WP_Post $post, string $mode, array $args = [] ): string {
		$mode = in_array( $mode, self::MODES, true ) ? $mode : 'default';

		// Comments on a password-protected post are the post's content as much
		// as its body is. Core's comments_template() does *not* check — the
		// theme's comments.php is what usually does — so a widget that skipped
		// this would publish the replies to a post nobody is allowed to read.
		if ( post_password_required( $post ) ) {
			return '';
		}

		return (string) CommentScope::around(
			static function () use ( $post, $mode, $args ) {
				return PostFns::with_post(
					$post,
					static function () use ( $mode, $args ) {
						return self::render_template( $mode, $args );
					}
				);
			}
		);
	}

	/**
	 * One `comments_template()` call, captured.
	 *
	 * @param string $mode One of self::MODES.
	 * @param array  $args Settings for the bundled template.
	 */
	protected static function render_template( string $mode, array $args ): string {
		$scope = new HookScope();

		if ( 'default' === $mode ) {
			// Priority 20, HookScope's default: late enough to win against a
			// comment plugin hooked at 10, which is the point of choosing this
			// widget's own layout over the theme's.
			$scope->value( 'comments_template', self::template_path() );
		}

		self::$args = $args;
		$html       = '';

		ob_start();

		try {
			// `false`: separate_comments() splits pingbacks out into
			// $wp_query->comments_by_type, which the bundled template does not
			// use — it asks wp_list_comments() for a type instead.
			comments_template( '/comments.php', false );
		} finally {
			// In the `finally`, so a throwing comment walker cannot leave an
			// output buffer open for the rest of the page.
			$html       = (string) ob_get_clean();
			self::$args = [];
			$scope->restore();
		}

		return $html;
	}

	/**
	 * This plugin's own comments template, for the `comments_template` filter.
	 */
	public static function template_path(): string {
		return untrailingslashit( RAW_ADDONS_BASE_DIR ) . '/templates/elementor/post-comments/comments.php';
	}

	/**
	 * One setting for the template core `require`d.
	 *
	 * @param string $key     Setting key.
	 * @param mixed  $default Value when it was not set.
	 *
	 * @return mixed
	 */
	public static function arg( string $key, $default = '' ) {
		return self::$args[ $key ] ?? $default;
	}

	/**
	 * Whether a switch-shaped setting is on.
	 *
	 * @param string $key     Setting key.
	 * @param bool   $default Value when it was not set.
	 */
	public static function on( string $key, bool $default = false ): bool {
		return array_key_exists( $key, self::$args ) ? 'yes' === self::$args[ $key ] : $default;
	}

	/**
	 * The heading above the list, with %s standing for the count.
	 *
	 * `str_replace()`, not `sprintf()` — the wording comes from a text control
	 * and a stray `%` in it would throw on PHP 8. Same reasoning as the Author
	 * Box's post-count wording.
	 *
	 * @param \WP_Post $post  The post.
	 * @param string   $label Wording containing %s, or '' for core's own.
	 */
	public static function title_text( \WP_Post $post, string $label = '' ): string {
		$count  = (int) get_comments_number( $post );
		$number = number_format_i18n( $count );
		$label  = trim( $label );

		if ( '' !== $label ) {
			return str_replace( '%s', $number, $label );
		}

		/* translators: %s: number of comments. */
		return sprintf( _n( '%s Comment', '%s Comments', $count, 'raw-addons' ), $number );
	}

	/**
	 * Whether there is anything at all to render for this post.
	 *
	 * "No comments and the form is closed" is nothing — not an empty list with
	 * an empty heading over it. Note that `comments_open()` is about *new*
	 * comments, so a closed post that already has some still shows them.
	 *
	 * @param \WP_Post $post The post.
	 */
	public static function has_anything( \WP_Post $post ): bool {
		return comments_open( $post ) || (int) get_comments_number( $post ) > 0;
	}

	/**
	 * Editor-only placeholder for a post that has nothing to show.
	 *
	 * @param \WP_Post $post The post.
	 */
	public static function nothing_notice( \WP_Post $post ): void {
		if ( post_password_required( $post ) ) {
			PostFns::editor_notice( __( 'This post is password protected, so its comments are hidden too.', 'raw-addons' ) );

			return;
		}

		PostFns::editor_notice( __( 'This post has no comments and is not accepting them. Nothing shows here on the site.', 'raw-addons' ) );
	}
}
