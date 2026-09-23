<?php
/**
 * A post's featured image, its fallback, its caption and where it links.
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
 * Class FeaturedImageFns
 *
 * **The image is `get_the_post_thumbnail()`, not `wp_get_attachment_image()`
 * on the thumbnail id.** The two look interchangeable and are not. Core adds
 * the `wp-post-image` class through a filter it hooks and unhooks around the
 * `begin_fetch_post_thumbnail_html` / `end_fetch_post_thumbnail_html` actions
 * (`_wp_post_thumbnail_class_filter_add` in `default-filters.php`), so a widget
 * that fetches the attachment directly emits an `<img>` with no
 * `wp-post-image` on it — and every theme rule, lazy-loader and CDN plugin
 * keyed on that class silently stops matching. The delegation also carries the
 * `post_thumbnail_size` and `post_thumbnail_html` filters and core's
 * in-the-loop thumbnail cache priming.
 *
 * **Whether there is an image is answered by the returned markup, not by
 * `has_post_thumbnail()`.** `post_thumbnail_html` is where plugins supply a
 * site-wide default image for posts that have none; asking `has_post_thumbnail()`
 * first would declare those posts empty and paint this widget's own fallback
 * over somebody else's.
 *
 * Which post, the editor notices and the first three link modes are the
 * family's: @see PostFns.
 */
class FeaturedImageFns {

	/**
	 * Every value the `link_to` control offers.
	 *
	 * The family's three plus `media`, which only a widget rendering an image
	 * can resolve — it is the file's own URL, and `PostFns::post_link()` has no
	 * image to ask.
	 */
	const LINK_MODES = [ 'none', 'post', 'custom', 'media' ];

	/**
	 * The image to render, whichever it turns out to be.
	 *
	 * @param \WP_Post $post     The post.
	 * @param string   $size     Registered image size.
	 * @param array    $fallback Elementor MEDIA control value, used only when
	 *                           the post produces no image at all.
	 *
	 * @return array{html: string, fallback: bool, attachment: int, media: string}
	 *         `media` is the full-size file URL, for the `media` link mode;
	 *         `attachment` is 0 for an image that is not in the library.
	 */
	public static function image( \WP_Post $post, string $size, array $fallback = [] ): array {
		$html = self::thumbnail_html( $post, $size );

		if ( '' !== trim( $html ) ) {
			$id = (int) get_post_thumbnail_id( $post );

			return [
				'html'       => $html,
				'fallback'   => false,
				'attachment' => $id,
				'media'      => $id ? (string) wp_get_attachment_image_url( $id, 'full' ) : '',
			];
		}

		return self::fallback_image( $fallback, $size );
	}

	/**
	 * Core's post thumbnail, with the post made current around it.
	 *
	 * No `class` is passed: `wp_get_attachment_image()` treats `class` as a
	 * replacement for its own `attachment-{size} size-{size}`, and those are
	 * what themes size images with. The widget styles `.rfi-frame img`
	 * instead, which reaches the fallback image as well.
	 *
	 * The post is made current because `post_thumbnail_html` and
	 * `wp_get_attachment_image_attributes` callbacks — lazy-loaders, CDN
	 * rewriters, placeholder plugins — routinely read `global $post` rather
	 * than the id they were handed.
	 *
	 * @param \WP_Post $post The post.
	 * @param string   $size Registered image size.
	 */
	public static function thumbnail_html( \WP_Post $post, string $size ): string {
		return (string) PostFns::with_post(
			$post,
			static function () use ( $post, $size ) {
				return (string) get_the_post_thumbnail( $post, '' !== $size ? $size : 'post-thumbnail' );
			}
		);
	}

	/**
	 * An image chosen in the widget, for posts with no featured image.
	 *
	 * Deliberately not dressed as a post thumbnail — no `wp-post-image` — it
	 * is not one. The frame carries `is-fallback` so the two states are still
	 * tellable apart in CSS, without touching the image's own attributes.
	 *
	 * @param array  $image Elementor MEDIA control value.
	 * @param string $size  Registered image size.
	 *
	 * @return array{html: string, fallback: bool, attachment: int, media: string}
	 */
	public static function fallback_image( array $image, string $size ): array {
		$empty = [
			'html'       => '',
			'fallback'   => false,
			'attachment' => 0,
			'media'      => '',
		];

		$id = (int) ( $image['id'] ?? 0 );

		if ( $id && wp_attachment_is_image( $id ) ) {
			$html = (string) wp_get_attachment_image( $id, '' !== $size ? $size : 'post-thumbnail' );

			return '' === $html ? $empty : [
				'html'       => $html,
				'fallback'   => true,
				'attachment' => $id,
				'media'      => (string) wp_get_attachment_image_url( $id, 'full' ),
			];
		}

		// A dynamic tag or an external URL — there is no attachment to ask for
		// a size, a srcset or an alt.
		$url = esc_url( (string) ( $image['url'] ?? '' ) );

		if ( '' === $url ) {
			return $empty;
		}

		return [
			'html'       => sprintf( '<img src="%s" alt="" />', $url ),
			'fallback'   => true,
			'attachment' => 0,
			'media'      => $url,
		];
	}

	/**
	 * Where the image points.
	 *
	 * @param string   $mode      One of self::LINK_MODES.
	 * @param array    $url       Elementor URL control value, for `custom`.
	 * @param \WP_Post $post      The post, for `post`.
	 * @param string   $media_url The rendered image's own file, for `media`.
	 */
	public static function link( string $mode, array $url, \WP_Post $post, string $media_url = '' ): array {
		if ( 'media' === $mode ) {
			$link = LinkFns::none( 'media' );
			// esc_url() here for the same reason LinkFns does it: it drops a
			// `javascript:` URL to an empty string, which renders unlinked.
			$link['href'] = esc_url( $media_url );

			return $link;
		}

		return PostFns::post_link( $mode, $url, $post );
	}

	/**
	 * The caption under the image, as markup.
	 *
	 * `wp_get_attachment_caption()` is the attachment's own caption through its
	 * filter; kses rather than `esc_html()`, because captions legitimately
	 * carry links and emphasis and core prints them unescaped.
	 *
	 * @param int    $attachment_id The rendered image's attachment, or 0.
	 * @param string $source        `caption` or `custom`.
	 * @param string $custom        The typed caption, for `custom`.
	 */
	public static function caption( int $attachment_id, string $source, string $custom = '' ): string {
		if ( 'custom' === $source ) {
			return trim( wp_kses_post( $custom ) );
		}

		if ( ! $attachment_id ) {
			return '';
		}

		return trim( wp_kses_post( (string) wp_get_attachment_caption( $attachment_id ) ) );
	}

	/**
	 * Editor-only "there is no image" placeholder, with advice.
	 *
	 * Without `post-thumbnails` theme support there is no Featured Image box in
	 * the post editor at all, so "set a featured image" would be advice with
	 * nowhere to follow it.
	 */
	public static function no_image_notice(): void {
		PostFns::editor_notice(
			current_theme_supports( 'post-thumbnails' )
				? __( 'This post has no featured image. Set one in the post editor, or choose a fallback image here.', 'raw-addons' )
				: __( 'This theme does not support featured images, so posts have no Featured Image box. Choose a fallback image here instead.', 'raw-addons' )
		);
	}
}
