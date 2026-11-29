<?php
/**
 * A post's content, rendered the way WordPress or Elementor would render it.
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
 * Class PostContentFns
 *
 * Two render paths, chosen by how the post was built:
 *
 * - **Elementor-built** posts go through `Frontend::get_builder_content()`
 *   with CSS, bracketed by edit mode off — exactly what
 *   `get_builder_content_for_display()` does, minus that method's recursion
 *   guard. That guard refuses whenever `get_the_ID()` equals the target, which
 *   is wrong both ways: it blocks a header template showing the post the page
 *   is *about*, and it misses a post that embeds itself when rendered from a
 *   different page (the global stays the outer page all the way down).
 * - **Everything else** is `the_content()`'s own recipe — `get_the_content()`,
 *   the `the_content` filter, `]]>` escaped — with the post made current
 *   first, because shortcodes, blocks and Elementor's own content filter read
 *   the global rather than taking a post.
 *
 * **Recursion is this class's job.** A render stack holds every post being
 * rendered by this widget, seeded with the Elementor document that hosts the
 * outermost one. A post already on the stack — or the host itself — is never
 * rendered again; the caller shows a placeholder in the editor and nothing on
 * the site. Popped in a `finally`, so a throwing filter cannot leave a post
 * permanently refused for the rest of the request.
 */
class PostContentFns {

	/**
	 * Post ids being rendered right now, outermost first.
	 *
	 * @var int[]
	 */
	private static $stack = [];

	/**
	 * The post's content as markup, or null when rendering it would recurse.
	 *
	 * @param \WP_Post $post       The post.
	 * @param bool     $page_links Whether to append page links for a post split
	 *                             with Page Break blocks.
	 *
	 * @return string|null
	 */
	public static function render( \WP_Post $post, bool $page_links = true ) {
		$host = PostFns::current_document_id();

		if ( $post->ID === $host || in_array( $post->ID, self::$stack, true ) ) {
			return null;
		}

		$depth = count( self::$stack );

		if ( ! $depth && $host ) {
			self::$stack[] = $host;
		}
		self::$stack[] = $post->ID;

		try {
			// Before either path: Elementor's own method returns an empty
			// string for a protected post, which would render as "no content"
			// instead of asking for the password.
			if ( post_password_required( $post ) ) {
				return get_the_password_form( $post );
			}

			return self::is_built_with_elementor( $post )
				? self::elementor_content( $post )
				: self::wordpress_content( $post, $page_links );
		} finally {
			self::$stack = array_slice( self::$stack, 0, $depth );
		}
	}

	/**
	 * Whether Elementor, rather than the post content, holds this post.
	 *
	 * @param \WP_Post $post The post.
	 */
	public static function is_built_with_elementor( \WP_Post $post ): bool {
		if ( ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance->documents ) ) {
			return false;
		}

		$document = \Elementor\Plugin::$instance->documents->get( $post->ID );

		return $document && $document->is_built_with_elementor();
	}

	/**
	 * An Elementor-built post, with its CSS — this page never enqueued it.
	 *
	 * @param \WP_Post $post The post.
	 */
	protected static function elementor_content( \WP_Post $post ): string {
		$plugin = \Elementor\Plugin::$instance;

		if ( ! isset( $plugin->frontend, $plugin->editor ) || ! method_exists( $plugin->frontend, 'get_builder_content' ) ) {
			return '';
		}

		// Edit mode off, as get_builder_content_for_display() does: otherwise
		// the nested document renders with editor handles and settings.
		$was_edit_mode = $plugin->editor->is_edit_mode();
		$plugin->editor->set_edit_mode( false );

		try {
			return (string) $plugin->frontend->get_builder_content( $post->ID, true );
		} finally {
			$plugin->editor->set_edit_mode( $was_edit_mode );
		}
	}

	/**
	 * `the_content()` for a post that is not built with Elementor.
	 *
	 * @param \WP_Post $post       The post.
	 * @param bool     $page_links See self::render().
	 */
	protected static function wordpress_content( \WP_Post $post, bool $page_links ): string {
		// Elementor removes wpautop / wptexturize / shortcode_unautop from
		// `the_content` after rendering an Elementor-built page, and puts them
		// back at the start of its next content filter. That filter runs at
		// priority 9 (Frontend::THE_CONTENT_FILTER_PRIORITY), before wpautop's
		// 10, so the filter below restores them in time on its own — a classic
		// post rendered in a footer after an Elementor page keeps its
		// paragraphs with no help from here.
		return (string) PostFns::with_post(
			$post,
			static function () use ( $page_links ) {
				// No post argument: after setup_postdata() the page/more
				// globals are this post's and carry the request's page number.
				// Passing the post makes core generate fresh postdata, which is
				// always page 1.
				$content = get_the_content();

				if ( $page_links && ! empty( $GLOBALS['multipage'] ) ) {
					$content .= wp_link_pages( [ 'echo' => 0 ] );
				}

				/** This filter is documented in wp-includes/post-template.php */
				$content = apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook, applied on purpose.

				return str_replace( ']]>', ']]&gt;', $content );
			}
		);
	}

	/**
	 * Stand-in content for the editor, when the real content would be the
	 * widget's own document — so the typography and spacing controls have
	 * something to act on.
	 */
	public static function placeholder_html(): string {
		return sprintf(
			'<p>%1$s</p><h2>%2$s</h2><p>%3$s <a href="#">%4$s</a> %5$s</p><ul><li>%6$s</li><li>%7$s</li></ul><blockquote><p>%8$s</p></blockquote><p>%9$s</p>',
			esc_html__( 'This is placeholder text. On the site, the content of the post being displayed appears here instead.', 'raw-addons' ),
			esc_html__( 'A heading inside the content', 'raw-addons' ),
			esc_html__( 'Paragraphs, headings, lists, quotes and', 'raw-addons' ),
			esc_html__( 'links', 'raw-addons' ),
			esc_html__( 'are all here, so every style control has something to show.', 'raw-addons' ),
			esc_html__( 'A list item', 'raw-addons' ),
			esc_html__( 'Another list item', 'raw-addons' ),
			esc_html__( 'A quotation from the post.', 'raw-addons' ),
			esc_html__( 'A closing paragraph.', 'raw-addons' )
		);
	}
}
