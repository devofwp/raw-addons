<?php
/**
 * The meta line of a post: author, dates, comments, terms, custom fields.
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
 * Class PostMetaFns
 *
 * One resolver per meta type, each answering with the same shape so the
 * template can render them all the same way:
 *
 *     [ 'html' => string, 'link' => <a LinkFns link> ]
 *
 * `html` is **already escaped** — it is printed as-is — and an empty one means
 * "this post has nothing to say here", which is how an item disappears
 * together with its icon, its prefix and the separator that would have gone
 * in front of it.
 *
 * Two things in here are not obvious:
 *
 * 1. **The post has to be named, and sometimes stood up as well.**
 *    `get_the_author()` answers with the global `$authordata`, and
 *    `get_comments_number_text()` defaults to the global `$post` — both of
 *    which are whatever the last `setup_postdata()` left behind, so outside a
 *    loop they describe the wrong post with total confidence. The author is
 *    read off `$post->post_author`, the comment count is passed the post, and
 *    the count is *also* taken inside `PostFns::with_post()`, because the
 *    `comments_number` filter fires in there and theme callbacks read the
 *    global rather than their argument.
 * 2. **A `terms` item links each term, so it must not also be wrapped in a
 *    link.** Its resolver returns markup that already contains anchors and a
 *    link of its own that goes nowhere, because an `<a>` inside an `<a>` is
 *    not a link the browser will keep.
 *
 * Which post, the editor notices and the resolved-link shape are the family's:
 * @see PostFns, @see LinkFns.
 */
class PostMetaFns {

	/**
	 * Every value the repeater's `item_type` control offers.
	 */
	const TYPES = [ 'author', 'date', 'modified', 'time', 'comments', 'terms', 'custom' ];

	/**
	 * The types whose value can be a link, and so show the Link switch.
	 *
	 * `time` is not one of them: WordPress has day, month and year archives and
	 * no hour archive, so there is nowhere for it to point. `custom` is not
	 * either — an arbitrary meta value is not a URL.
	 */
	const LINKABLE = [ 'author', 'date', 'modified', 'comments', 'terms' ];

	/**
	 * Every value the `date_format` control offers.
	 */
	const DATE_FORMATS = [ 'default', 'human', 'custom' ];

	/**
	 * The repeater's rows, resolved against a post, with the empty ones gone.
	 *
	 * Dropping empties here rather than in the template is what keeps a
	 * separator from dangling in front of an item that rendered nothing — a
	 * post in no categories, a custom field that is not set.
	 *
	 * @param \WP_Post $post The post.
	 * @param array    $rows The `meta_items` repeater value.
	 *
	 * @return array<int, array{type: string, icon: array, prefix: string, html: string, link: array}>
	 */
	public static function items( \WP_Post $post, array $rows ): array {
		$items = [];

		foreach ( $rows as $row ) {
			$row  = (array) $row;
			$type = (string) ( $row['item_type'] ?? '' );

			if ( ! in_array( $type, self::TYPES, true ) ) {
				continue;
			}

			$resolved = self::resolve( $post, $type, $row );

			if ( '' === $resolved['html'] ) {
				continue;
			}

			$items[] = [
				'type'   => $type,
				'icon'   => is_array( $row['item_icon'] ?? null ) ? $row['item_icon'] : [],
				'prefix' => trim( (string) ( $row['item_prefix'] ?? '' ) ),
				'html'   => $resolved['html'],
				'link'   => $resolved['link'],
			];
		}

		return $items;
	}

	/**
	 * One row, dispatched to its resolver.
	 *
	 * @param \WP_Post $post The post.
	 * @param string   $type One of self::TYPES.
	 * @param array    $row  The repeater row.
	 */
	public static function resolve( \WP_Post $post, string $type, array $row ): array {
		$link   = ! empty( $row['item_link'] ) && in_array( $type, self::LINKABLE, true );
		$format = (string) ( $row['date_format'] ?? 'default' );
		$custom = (string) ( $row['date_custom'] ?? '' );

		switch ( $type ) {
			case 'author':
				return self::author( $post, $link );

			case 'date':
				return self::date( $post, false, $format, $custom, $link );

			case 'modified':
				return self::date( $post, true, $format, $custom, $link );

			case 'time':
				return self::time( $post, $format, $custom );

			case 'comments':
				return self::comments( $post, $link );

			case 'terms':
				return self::terms(
					$post,
					(string) ( $row['terms_taxonomy'] ?? 'category' ),
					$link,
					(string) ( $row['terms_sep'] ?? ', ' )
				);

			case 'custom':
				return self::custom_field( $post, (string) ( $row['meta_key'] ?? '' ) );
		}

		return self::nothing();
	}

	/**
	 * The post's author, optionally linked to their archive.
	 *
	 * Read off `$post->post_author`, never `get_the_author()`: that one returns
	 * the global `$authordata`, which only `setup_postdata()` sets. In a
	 * sidebar, a header template or anywhere else outside the loop it is the
	 * previous loop's author — the wrong name, printed with total confidence.
	 *
	 * @param \WP_Post $post The post.
	 * @param bool     $link Whether to link to the author archive.
	 */
	public static function author( \WP_Post $post, bool $link ): array {
		$user_id = (int) $post->post_author;
		$name    = trim( (string) get_the_author_meta( 'display_name', $user_id ) );

		if ( '' === $name ) {
			return self::nothing();
		}

		$out = [
			'html' => esc_html( $name ),
			'link' => LinkFns::none( 'author' ),
		];

		if ( $link && $user_id ) {
			$out['link']['href'] = esc_url( (string) get_author_posts_url( $user_id ) );
		}

		return $out;
	}

	/**
	 * The published or modified date.
	 *
	 * `get_the_date()`, never `the_date()`: core's printing version has a
	 * static guard that prints nothing the second time it is called for the
	 * same day, so a loop of posts published on one day would show the date
	 * once and leave the rest blank.
	 *
	 * The link is always the **published** day archive, even on a Modified
	 * item. Day archives are indexed by publication date, so linking a
	 * modified date to its own day would land on an archive the post is not in.
	 *
	 * @param \WP_Post $post     The post.
	 * @param bool     $modified Modified date rather than published.
	 * @param string   $format   One of self::DATE_FORMATS.
	 * @param string   $custom   PHP date format, for `custom`.
	 * @param bool     $link     Whether to link to the day archive.
	 */
	public static function date( \WP_Post $post, bool $modified, string $format, string $custom, bool $link ): array {
		$format = in_array( $format, self::DATE_FORMATS, true ) ? $format : 'default';

		if ( 'human' === $format ) {
			$text = self::human( $post, $modified );
		} else {
			// '' is core's own "use the site's Date Format setting".
			$pattern = 'custom' === $format ? $custom : '';
			$text    = $modified ? get_the_modified_date( $pattern, $post ) : get_the_date( $pattern, $post );
			$text    = is_string( $text ) ? $text : '';
		}

		$text = trim( $text );

		if ( '' === $text ) {
			return self::nothing();
		}

		$out = [
			'html' => esc_html( $text ),
			'link' => LinkFns::none( $modified ? 'modified' : 'date' ),
		];

		if ( $link ) {
			$out['link']['href'] = esc_url( self::day_archive( $post ) );
		}

		return $out;
	}

	/**
	 * The published or modified time of day.
	 *
	 * @param \WP_Post $post   The post.
	 * @param string   $format One of self::DATE_FORMATS.
	 * @param string   $custom PHP time format, for `custom`.
	 */
	public static function time( \WP_Post $post, string $format, string $custom ): array {
		$format = in_array( $format, self::DATE_FORMATS, true ) ? $format : 'default';

		if ( 'human' === $format ) {
			$text = self::human( $post, false );
		} else {
			// '' is core's own "use the site's Time Format setting".
			$text = get_the_time( 'custom' === $format ? $custom : '', $post );
			$text = is_string( $text ) ? $text : '';
		}

		$text = trim( $text );

		return '' === $text ? self::nothing() : [
			'html' => esc_html( $text ),
			'link' => LinkFns::none( 'time' ),
		];
	}

	/**
	 * "2 hours ago", or "in 2 hours" for anything not yet published.
	 *
	 * A scheduled post has a date in the future, and `human_time_diff()` only
	 * ever reports the distance — it does not say which way. "ago" on a post
	 * that has not happened yet is simply wrong.
	 *
	 * @param \WP_Post $post     The post.
	 * @param bool     $modified Modified timestamp rather than published.
	 */
	public static function human( \WP_Post $post, bool $modified ): string {
		$stamp = get_post_timestamp( $post, $modified ? 'modified' : 'date' );

		if ( ! $stamp ) {
			return '';
		}

		$now  = time();
		$diff = human_time_diff( $stamp, $now );

		return $stamp <= $now
			/* translators: %s: human-readable time difference, e.g. "2 hours". */
			? sprintf( __( '%s ago', 'raw-addons' ), $diff )
			/* translators: %s: human-readable time difference, e.g. "2 hours". */
			: sprintf( __( 'in %s', 'raw-addons' ), $diff );
	}

	/**
	 * The day archive the post was published in.
	 *
	 * @param \WP_Post $post The post.
	 */
	public static function day_archive( \WP_Post $post ): string {
		$year  = (int) get_post_time( 'Y', false, $post );
		$month = (int) get_post_time( 'm', false, $post );
		$day   = (int) get_post_time( 'd', false, $post );

		return $year ? (string) get_day_link( $year, $month, $day ) : '';
	}

	/**
	 * The comment count, in the theme's own words.
	 *
	 * The post is passed explicitly — `get_comments_number_text()` has taken
	 * one since WordPress 5.4, and its documented default is "the global
	 * `$post`", which outside a loop is the wrong post or none.
	 *
	 * It is *also* called inside `PostFns::with_post()`, for a second reason:
	 * the `comments_number` filter fires in there, and a theme's callback
	 * routinely reads `get_the_ID()` rather than the count it was handed. A
	 * widget that renders somebody else's post — which is this whole family's
	 * job — would otherwise hand that callback the wrong one.
	 *
	 * The wording and its singular/plural belong to core and to that filter,
	 * which is why the result goes through kses rather than `esc_html()`: a
	 * theme may legitimately return a `<span>` in it.
	 *
	 * @param \WP_Post $post The post.
	 * @param bool     $link Whether to link to the comments.
	 */
	public static function comments( \WP_Post $post, bool $link ): array {
		$text = (string) PostFns::with_post(
			$post,
			static function ( $post ) {
				return get_comments_number_text( false, false, false, $post );
			}
		);

		$text = trim( wp_kses_post( $text ) );

		if ( '' === $text ) {
			return self::nothing();
		}

		$out = [
			'html' => $text,
			'link' => LinkFns::none( 'comments' ),
		];

		if ( $link ) {
			$out['link']['href'] = esc_url( (string) get_comments_link( $post ) );
		}

		return $out;
	}

	/**
	 * The post's terms in one taxonomy, each one linked.
	 *
	 * Returns a link that goes nowhere whatever `$link` is: the anchors are
	 * *inside* the value, one per term, and wrapping that in another `<a>`
	 * would nest anchors — which the HTML parser resolves by closing the first
	 * one early, so the terms stop being links at all.
	 *
	 * `get_the_terms()` answers `false` for "none" but a `WP_Error` for a
	 * taxonomy that is not registered, or not registered for this post type.
	 * A taxonomy chosen here outlives the plugin that registered it, so that
	 * is a normal state, not an exceptional one.
	 *
	 * @param \WP_Post $post      The post.
	 * @param string   $taxonomy  Taxonomy name.
	 * @param bool     $link      Whether each term links to its archive.
	 * @param string   $separator Between terms.
	 */
	public static function terms( \WP_Post $post, string $taxonomy, bool $link, string $separator = ', ' ): array {
		if ( '' === $taxonomy || ! taxonomy_exists( $taxonomy ) ) {
			return self::nothing();
		}

		$terms = get_the_terms( $post, $taxonomy );

		if ( ! is_array( $terms ) ) {
			return self::nothing();
		}

		$parts = [];

		foreach ( $terms as $term ) {
			$name = esc_html( $term->name );

			if ( $link ) {
				$url = get_term_link( $term );

				if ( ! is_wp_error( $url ) ) {
					$name = sprintf( '<a class="rpme-term" href="%s">%s</a>', esc_url( $url ), $name );
				}
			}

			$parts[] = $name;
		}

		if ( ! $parts ) {
			return self::nothing();
		}

		return [
			'html' => implode( esc_html( $separator ), $parts ),
			'link' => LinkFns::none( 'terms' ),
		];
	}

	/**
	 * A custom field's value.
	 *
	 * Protected keys are refused. `is_protected_meta()` is core's own "this is
	 * not for display" marker — the leading underscore convention, plus
	 * whatever a plugin has registered as hidden — and a widget that printed
	 * them would put `_edit_lock`, an ACF field's raw reference or a licence
	 * key on a public page because somebody typed the key into a text box.
	 *
	 * Arrays and objects are refused too: a serialised value is stored meta,
	 * not a sentence, and casting one prints "Array".
	 *
	 * @param \WP_Post $post The post.
	 * @param string   $key  Meta key.
	 */
	public static function custom_field( \WP_Post $post, string $key ): array {
		$key = trim( $key );

		if ( '' === $key || is_protected_meta( $key, 'post' ) ) {
			return self::nothing();
		}

		$value = get_post_meta( $post->ID, $key, true );

		if ( ! is_scalar( $value ) || is_bool( $value ) ) {
			return self::nothing();
		}

		$value = trim( (string) $value );

		return '' === $value ? self::nothing() : [
			'html' => esc_html( $value ),
			'link' => LinkFns::none( 'custom' ),
		];
	}

	/**
	 * An item with nothing in it, which the template drops.
	 */
	public static function nothing(): array {
		return [
			'html' => '',
			'link' => LinkFns::none(),
		];
	}
}
