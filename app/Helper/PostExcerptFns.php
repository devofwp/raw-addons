<?php
/**
 * A post's excerpt, at the length a widget asked for.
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
 * Class PostExcerptFns
 *
 * **The excerpt is `get_the_excerpt()` then the `the_excerpt` filter** — the
 * same two steps core's `the_excerpt()` takes — so `wp_trim_excerpt()`, every
 * SEO and translation plugin hooked to either, and `wpautop` all still apply.
 * Nothing here reimplements WordPress's excerpt.
 *
 * WordPress has **two** excerpts and a widget-level Length control has to know
 * which one it is looking at, because they are shortened in different places:
 *
 * - **No manual excerpt.** `wp_trim_excerpt()` builds one from the content and
 *   trims it with `wp_trim_words()` at `excerpt_length` words, ending it with
 *   `excerpt_more`. Both are filters, so the length is applied by *filtering
 *   them* for the duration of the one call — the native path, which a plugin
 *   that also filters them still sees.
 * - **A manual excerpt** (`has_excerpt()`). `wp_trim_excerpt()` returns it
 *   untouched and neither filter is consulted at all, so a Length set on the
 *   widget would silently do nothing. It is trimmed here instead, afterwards.
 *
 * Doing both at once would trim twice, and the second pass would eat the
 * ending the first had just appended — hence the branch rather than a single
 * uniform `wp_trim_words()`. The branch predicts which way core will go from
 * `has_excerpt()`, which is core's own test for it (`! empty( $post_excerpt )`,
 * where `wp_trim_excerpt()` uses `'' === trim( $text )` on whatever the
 * `get_the_excerpt` filters below priority 10 produced). A plugin that injects
 * an excerpt for a post that has none earlier than that would take the manual
 * path while this took the generated one: the length then goes unapplied,
 * which is a wrong length rather than wrong content.
 *
 * **Recursion is not this class's problem, unlike the Post Content's.** An
 * auto excerpt runs the post's raw content through `the_content`, and Elementor
 * would ordinarily answer that with the built page — which is this widget
 * again. It does not, because it flags `get_the_excerpt` at priority 1 and
 * unflags it at 20 (`Frontend::start_excerpt_flag()`, elementor/includes/
 * frontend.php), and `apply_builder_in_content()` returns the raw content
 * whenever that flag is up. `wp_trim_excerpt()` runs at 10, between the two.
 * The same flag is why an Elementor-built page usually has *no* auto excerpt:
 * its layout lives in post meta, and the `post_content` the excerpt is built
 * from is empty.
 *
 * Which post, the editor notices and where the Read More link points are the
 * family's: @see PostFns.
 */
class PostExcerptFns {

	/**
	 * The excerpt as markup, at this widget's length.
	 *
	 * @param \WP_Post $post   The post.
	 * @param int      $length Words to keep; 0 leaves WordPress's own length
	 *                         alone and a manual excerpt whole.
	 * @param string   $more   Appended when the text was actually shortened.
	 *                         Passed verbatim: any leading space is the
	 *                         caller's to include, as core's `' [&hellip;]'` is.
	 */
	public static function excerpt_html( \WP_Post $post, int $length = 0, string $more = '' ): string {
		return (string) PostFns::with_post(
			$post,
			static function () use ( $post, $length, $more ) {
				// Core answers a protected post with a sentence explaining
				// itself. Trimming that to five words would be nonsense.
				if ( post_password_required( $post ) ) {
					return self::formatted( (string) get_the_excerpt( $post ) );
				}

				$manual = has_excerpt( $post );
				$scope  = new HookScope();

				if ( $length > 0 && ! $manual ) {
					$scope->value( 'excerpt_length', $length );
					$scope->value( 'excerpt_more', $more );
				}

				try {
					$text = (string) get_the_excerpt( $post );
				} finally {
					$scope->restore();
				}

				if ( $length > 0 && $manual ) {
					// wp_strip_all_tags() inside wp_trim_words() means a
					// shortened manual excerpt is plain text — which is what
					// WordPress does to a generated one too. The control says so.
					$text = wp_trim_words( $text, $length, $more );
				}

				return self::formatted( $text );
			}
		);
	}

	/**
	 * The second half of core's `the_excerpt()`: `wpautop` and friends.
	 *
	 * @param string $text The excerpt.
	 */
	protected static function formatted( string $text ): string {
		/** This filter is documented in wp-includes/post-template.php */
		return (string) apply_filters( 'the_excerpt', $text ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook, applied on purpose.
	}
}
