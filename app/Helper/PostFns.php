<?php
/**
 * The post a theme-builder widget is about, shared by the post family.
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
 * Class PostFns
 *
 * The family foundation for the W-33+ post widgets (title, content, excerpt,
 * featured image, meta…). Extracted from the Post Title when the Post Content
 * became the second member. The matching controls are
 * `RawAddons\Elementor\FieldsTraits\PostSourceTrait`.
 *
 * Templates call `resolve_post()` themselves rather than the widget handing
 * them a post, so the executed tests can render a template with nothing but
 * WordPress loaded.
 */
class PostFns {

	/**
	 * Every value the `post_source` control offers.
	 */
	const SOURCES = [ 'current', 'manual' ];

	/**
	 * Every value a "where does this link go" control offers.
	 *
	 * Shared because the family keeps growing links: the Post Title's heading
	 * and the Post Excerpt's Read More both offer nothing / the post / a
	 * custom URL, and a second copy of the list is a second thing to keep in
	 * step with `post_link()`.
	 */
	const LINK_MODES = [ 'none', 'post', 'custom' ];

	/**
	 * The post a widget should render, or null.
	 *
	 * `current` never guesses. It is the post being looped over, or the
	 * singular page's own post, or — in the Elementor editor, as a fallback —
	 * the global. On an archive, *outside* the loop (a header template, say),
	 * WordPress has already pointed `$post` at the first post of the list; a
	 * widget that read it would show an arbitrary post. Nothing, and an editor
	 * notice, is the better failure.
	 *
	 * The editor's ajax re-render (`Widgets_Manager::ajax_render_widget()`)
	 * runs `query_posts( [ 'p' => <document> ] )` first, so it is already
	 * singular there; the edit-mode branch only catches a render Elementor
	 * starts some other way.
	 *
	 * `manual` shows a published post to anyone, and anything else only to a
	 * visitor who could already read it — a stored id is otherwise a way to
	 * print a draft on a public page.
	 *
	 * @param array $settings Widget settings: `post_source`, `post_id`.
	 *
	 * @return \WP_Post|null
	 */
	public static function resolve_post( array $settings ) {
		$source = in_array( $settings['post_source'] ?? '', self::SOURCES, true ) ? $settings['post_source'] : 'current';

		if ( 'manual' === $source ) {
			$ids  = array_filter( array_map( 'absint', (array) ( $settings['post_id'] ?? [] ) ) );
			$post = $ids ? get_post( reset( $ids ) ) : null;

			if ( ! $post instanceof \WP_Post ) {
				return null;
			}

			return 'publish' === $post->post_status || current_user_can( 'read_post', $post->ID ) ? $post : null;
		}

		if ( in_the_loop() ) {
			$post = get_post();
		} elseif ( is_singular() ) {
			// The queried object, not the global: a sidebar loop that forgot
			// wp_reset_postdata() leaves the global pointing somewhere else.
			$post = get_queried_object();
		} elseif ( self::is_edit_mode() ) {
			$post = get_post();
		} else {
			$post = null;
		}

		return $post instanceof \WP_Post ? $post : null;
	}

	/**
	 * Runs a callback with `$post` and the postdata globals pointing at a post,
	 * and puts them back — including when the callback throws.
	 *
	 * Restores by re-running `setup_postdata()` on what was actually current,
	 * not `wp_reset_postdata()`, which restores from the main query and would
	 * corrupt an enclosing loop. Same shape as `WooFns::with_product()`.
	 *
	 * @param \WP_Post $post     Post to make current.
	 * @param callable $callback Receives the post; its return value is returned.
	 *
	 * @return mixed
	 */
	public static function with_post( \WP_Post $post, callable $callback ) {
		$prev_post = $GLOBALS['post'] ?? null;

		$GLOBALS['post'] = $post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $post );

		try {
			return $callback( $post );
		} finally {
			$GLOBALS['post'] = $prev_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

			if ( $prev_post instanceof \WP_Post ) {
				setup_postdata( $prev_post );
			} else {
				wp_reset_postdata();
			}
		}
	}

	/**
	 * Whether this request is the Elementor editor.
	 */
	public static function is_edit_mode(): bool {
		return class_exists( '\Elementor\Plugin' )
			&& isset( \Elementor\Plugin::$instance->editor )
			&& \Elementor\Plugin::$instance->editor->is_edit_mode();
	}

	/**
	 * The post id of the Elementor document being rendered right now, or 0.
	 *
	 * A revision or autosave answers with its parent, which is the post a
	 * widget would be pointed at.
	 */
	public static function current_document_id(): int {
		if ( ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance->documents ) ) {
			return 0;
		}

		$document = \Elementor\Plugin::$instance->documents->get_current();

		return $document && method_exists( $document, 'get_main_id' ) ? (int) $document->get_main_id() : 0;
	}

	/**
	 * Editor-only placeholder. The frontend stays silent.
	 *
	 * @param string $message Plain text.
	 */
	public static function editor_notice( string $message ): void {
		if ( ! self::is_edit_mode() ) {
			return;
		}

		printf( '<div class="raw-addons-post-notice">%s</div>', esc_html( $message ) );
	}

	/**
	 * Editor-only "nothing resolved" placeholder, with advice for the source.
	 *
	 * @param string $source `current` or `manual`.
	 */
	public static function no_post_notice( string $source ): void {
		self::editor_notice(
			'manual' === $source
				? __( 'Choose a post, or set Source to the current post.', 'raw-addons' )
				: __( 'No post to show here. Place this widget on a post, a page or a loop template, or choose a post.', 'raw-addons' )
		);
	}

	/**
	 * Where a link on a post widget points.
	 *
	 * Extracted from `PostTitleFns::link()` when the Post Excerpt's Read More
	 * became the second one; the shape of a resolved link, and its attributes,
	 * are `LinkFns`'.
	 *
	 * @param string   $mode One of self::LINK_MODES.
	 * @param array    $url  Elementor URL control value, for `custom`.
	 * @param \WP_Post $post The post, for `post`.
	 */
	public static function post_link( string $mode, array $url, \WP_Post $post ): array {
		$mode = in_array( $mode, self::LINK_MODES, true ) ? $mode : 'none';

		if ( 'custom' === $mode ) {
			return LinkFns::from_url_control( $url );
		}

		$link = LinkFns::none( $mode );

		if ( 'post' === $mode ) {
			$link['href'] = (string) get_permalink( $post );
			// A link to the page it is already on says so.
			$link['current'] = is_singular() && get_queried_object_id() === $post->ID;
		}

		return $link;
	}
}
