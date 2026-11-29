<?php
/**
 * The author a widget is about: who they are, and everything on their profile.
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
 * Class AuthorFns
 *
 * The user half of the post family. Which *post* a theme-builder widget is
 * about is `PostFns`'; this class answers the same question about a **user**,
 * and then reads the handful of profile fields a box about them shows.
 *
 * Three things in here are not obvious:
 *
 * 1. **`get_the_author_meta()` will hand over the password hash.** It maps
 *    `pass`, `email`, `login`, `activation_key` and `status` onto the
 *    `user_*` columns of the user row, so a widget with a free-text "field
 *    key" control is one typo away from printing `user_pass` or
 *    `user_activation_key` — a live password-reset key — on a public page.
 *    Every read of an arbitrary key goes through `field()`, which refuses
 *    `FORBIDDEN_FIELDS` and anything `is_protected_meta()` calls hidden.
 * 2. **`count_user_posts()` counts private posts by default.** Its
 *    `$public_only` parameter defaults to `false`, and
 *    `get_posts_by_author_sql()` then adds `post_status = 'private'` for
 *    anyone who can read those — so the same page tells an editor "12 Posts"
 *    and a visitor "9 Posts", and whichever of them warms the page cache
 *    decides what everybody else sees. `post_count()` passes `true`.
 * 3. **The avatar is `get_avatar()`, never a Gravatar URL built here.** Local
 *    avatar plugins work by returning early from `pre_get_avatar` or by
 *    rewriting `get_avatar`; a widget that assembled the URL itself would show
 *    the Gravatar on every site that has replaced it. `get_avatar()` also
 *    returns **false** when Settings → Discussion has avatars switched off,
 *    which is a site-wide decision this plugin does not override — see
 *    `avatar()`.
 *
 * The resolved-link shape and its attributes are `LinkFns`'; the editor
 * notices are `PostFns`'.
 */
class AuthorFns {

	/**
	 * Every value the `author_source` control offers.
	 *
	 * There is deliberately no "author of a chosen post": picking a post to
	 * get at its author is a longer way of picking the author, which `manual`
	 * already does.
	 */
	const SOURCES = [ 'post', 'archive', 'manual' ];

	/**
	 * Field keys `field()` refuses, whatever else says otherwise.
	 *
	 * `get_the_author_meta()` prefixes the first five of these with `user_`
	 * and reads them straight off the user row, so both spellings are listed.
	 * `session_tokens` is an array today and would be caught by the scalar
	 * test, but it is named here so a future WordPress storing it as a string
	 * does not quietly become printable.
	 */
	const FORBIDDEN_FIELDS = [
		'pass',
		'user_pass',
		'activation_key',
		'user_activation_key',
		'login',
		'user_login',
		'email',
		'user_email',
		'status',
		'user_status',
		'session_tokens',
	];

	/**
	 * The schemes a stored profile value may already be a link in.
	 */
	const URL_SCHEMES = [ 'http', 'https', 'mailto' ];

	/**
	 * The user a widget should render, or null.
	 *
	 * `post` is the author of whatever post `PostFns` resolves — which never
	 * guesses, so an archive header outside the loop resolves nothing rather
	 * than describing an arbitrary post's author.
	 *
	 * `archive` is the author an author archive is about. It is read from the
	 * queried object rather than from the first post of the list, because a
	 * contributor's archive can legitimately contain a post somebody else
	 * co-wrote — and because in the Elementor canvas there is no author query
	 * at all, which is why that branch shows a notice in the editor.
	 *
	 * `manual` is a chosen user. Unlike a post, a user has no draft state to
	 * leak: everything this class reads off one is either already public on
	 * their posts or refused outright by `field()`.
	 *
	 * @param array $settings Widget settings: `author_source`, `author_id`.
	 *
	 * @return \WP_User|null
	 */
	public static function resolve_user( array $settings ) {
		$source = in_array( $settings['author_source'] ?? '', self::SOURCES, true ) ? $settings['author_source'] : 'post';

		if ( 'manual' === $source ) {
			$ids  = array_filter( array_map( 'absint', (array) ( $settings['author_id'] ?? [] ) ) );
			$user = $ids ? get_userdata( reset( $ids ) ) : false;

			return $user instanceof \WP_User ? $user : null;
		}

		if ( 'archive' === $source ) {
			$queried = is_author() ? get_queried_object() : null;

			return $queried instanceof \WP_User ? $queried : null;
		}

		$post = PostFns::resolve_post( [ 'post_source' => 'current' ] );

		if ( ! $post ) {
			return null;
		}

		$user = get_userdata( (int) $post->post_author );

		return $user instanceof \WP_User ? $user : null;
	}

	/**
	 * A user's display name, optionally linked to their archive.
	 *
	 * Extracted from `PostMetaFns::author()` when the Author Box became the
	 * second widget to need it; that method now delegates here. The shape is
	 * the post-meta item's — `[ 'html' => <escaped>, 'link' => <LinkFns> ]` —
	 * because both callers render it the same way.
	 *
	 * Read through `get_the_author_meta()` with an explicit user id, never
	 * `get_the_author()`: that one answers with the global `$authordata`,
	 * which only `setup_postdata()` sets, so outside a loop it is the previous
	 * loop's author — the wrong name, printed with total confidence.
	 *
	 * @param int  $user_id The user.
	 * @param bool $link    Whether to link to the author archive.
	 */
	public static function name( int $user_id, bool $link ): array {
		$name = self::display_name( $user_id );

		if ( '' === $name ) {
			return [
				'html' => '',
				'link' => LinkFns::none(),
			];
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
	 * The user's display name as text, unescaped.
	 *
	 * Wanted wherever the name is going somewhere that escapes it itself — an
	 * `alt` attribute, for one. Stripping the tags back out of `name()`'s
	 * escaped markup would leave `&amp;` in a name containing an ampersand,
	 * and core would then escape that again.
	 *
	 * @param int $user_id The user.
	 */
	public static function display_name( int $user_id ): string {
		return trim( (string) get_the_author_meta( 'display_name', $user_id ) );
	}

	/**
	 * The author archive URL, already escaped, or ''.
	 *
	 * @param int $user_id The user.
	 */
	public static function archive_url( int $user_id ): string {
		return $user_id ? esc_url( (string) get_author_posts_url( $user_id ) ) : '';
	}

	/**
	 * The avatar, as core renders it, or ''.
	 *
	 * `get_avatar()` returns **false** when `show_avatars` is off, and this
	 * does not pass `force_display` to override that: it is a site-wide
	 * privacy decision taken in Settings → Discussion, and a widget is not the
	 * place to reverse it. The empty string becomes an editor-only notice at
	 * the template, so the designer is told why the picture is missing instead
	 * of hunting for a broken image.
	 *
	 * The class is *added* to core's own `avatar avatar-{size} photo`, not
	 * substituted for them — `get_avatar()` merges the argument, unlike
	 * `wp_get_attachment_image()`, whose `$attr` replaces core's classes.
	 *
	 * @param \WP_User $user The user.
	 * @param int      $size Pixels, as requested from the avatar service.
	 * @param string   $alt  Alternative text. Empty is right whenever the
	 *                       author's name is on screen beside the picture: the
	 *                       name is the information, and repeating it makes a
	 *                       screen reader say it twice.
	 */
	public static function avatar( \WP_User $user, int $size, string $alt = '' ): string {
		$size   = max( 16, min( 512, $size ) );
		$avatar = get_avatar( $user->ID, $size, '', $alt, [ 'class' => 'rab-avatar-img' ] );

		return is_string( $avatar ) ? $avatar : '';
	}

	/**
	 * Whether this site shows avatars at all.
	 *
	 * Told apart from "this user has no picture" so the editor notice can say
	 * which of the two it is; a Gravatar always resolves to *something*, so in
	 * practice an empty avatar means the setting.
	 */
	public static function avatars_enabled(): bool {
		return (bool) get_option( 'show_avatars' );
	}

	/**
	 * The biographical info from the user's profile, as paragraphs, or ''.
	 *
	 * Both of core's filters are applied, in core's order: WordPress reads the
	 * field through `get_the_author_description` and *displays* it through
	 * `the_author_description` (that is what `the_author_meta()` does), and
	 * translation and profile plugins hook one or the other.
	 *
	 * kses rather than `esc_html()`, because the field legitimately holds
	 * limited markup — WordPress runs it through `wp_filter_kses` on save for
	 * any user without `unfiltered_html`. `wpautop()` afterwards, because the
	 * profile field is a plain textarea: without it a bio written as three
	 * paragraphs renders as one run-on line.
	 *
	 * @param \WP_User $user The user.
	 */
	public static function bio( \WP_User $user ): string {
		$bio = (string) get_the_author_meta( 'description', $user->ID );

		/** This filter is documented in wp-includes/author-template.php */
		$bio = (string) apply_filters( 'the_author_description', $bio, $user->ID ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook, applied on purpose.

		$bio = trim( wp_kses_post( $bio ) );

		return '' === $bio ? '' : wpautop( $bio );
	}

	/**
	 * How many posts of one type the user has published.
	 *
	 * `$public_only` is true — see the class docblock. The post type is
	 * checked against the registry rather than trusted, because it arrives
	 * from whichever post the widget resolved and a type can be unregistered
	 * between the post being written and the page being rendered.
	 *
	 * @param \WP_User $user      The user.
	 * @param string   $post_type Post type to count.
	 */
	public static function post_count( \WP_User $user, string $post_type = 'post' ): int {
		$post_type = post_type_exists( $post_type ) ? $post_type : 'post';

		return (int) count_user_posts( $user->ID, $post_type, true );
	}

	/**
	 * "12 Posts", or the user's own wording with %s standing for the number.
	 *
	 * `str_replace()` rather than `sprintf()`: the label comes from a text
	 * control, and a stray `%` in it — "100% Posts" — makes `sprintf()` throw
	 * on PHP 8.
	 *
	 * @param int    $count The count.
	 * @param string $label Optional wording containing %s.
	 */
	public static function count_text( int $count, string $label = '' ): string {
		$number = number_format_i18n( $count );
		$label  = trim( $label );

		if ( '' !== $label ) {
			return str_replace( '%s', $number, $label );
		}

		/* translators: %s: number of posts. */
		return sprintf( _n( '%s Post', '%s Posts', $count, 'raw-addons' ), $number );
	}

	/**
	 * The website from the user's profile, escaped, or ''.
	 *
	 * @param \WP_User $user The user.
	 */
	public static function website( \WP_User $user ): string {
		return esc_url( (string) get_the_author_meta( 'url', $user->ID ) );
	}

	/**
	 * The raw value of one profile field, or '' if it must not be shown.
	 *
	 * The refusals are the point of this method — see `FORBIDDEN_FIELDS` and
	 * the class docblock. Arrays and objects are refused as well: serialised
	 * user meta (`wp_capabilities`, `session_tokens`) is stored state, not a
	 * sentence, and casting one prints "Array".
	 *
	 * @param \WP_User $user The user.
	 * @param string   $key  Profile field or user meta key.
	 */
	public static function field( \WP_User $user, string $key ): string {
		$key = trim( $key );

		if ( '' === $key || in_array( strtolower( $key ), self::FORBIDDEN_FIELDS, true ) ) {
			return '';
		}

		if ( is_protected_meta( $key, 'user' ) ) {
			return '';
		}

		$value = get_the_author_meta( $key, $user->ID );

		if ( ! is_scalar( $value ) || is_bool( $value ) ) {
			return '';
		}

		return trim( (string) $value );
	}

	/**
	 * Where one profile row points, escaped, or '' to drop the row.
	 *
	 * Contact-method fields hold one of two things and there is no way to know
	 * which in advance: some plugins store `https://example.com/ada`, others
	 * store `ada` or `@ada`. A value that is already a link is used as it is;
	 * anything else needs the row's own URL pattern, and without one the row
	 * is dropped rather than rendered as a link to nowhere.
	 *
	 * `str_replace()` again, not `sprintf()` — a handle may contain a `%`.
	 * The handle is URL-encoded, and a leading `@` removed, because that is
	 * how people write one and it is not part of the path.
	 *
	 * @param \WP_User $user    The user.
	 * @param string   $key     Profile field key.
	 * @param string   $pattern URL with %s where the value goes.
	 */
	public static function profile_url( \WP_User $user, string $key, string $pattern = '' ): string {
		$value = self::field( $user, $key );

		if ( '' === $value ) {
			return '';
		}

		if ( self::is_url( $value ) ) {
			return esc_url( $value );
		}

		$pattern = trim( $pattern );

		if ( '' === $pattern || false === strpos( $pattern, '%s' ) ) {
			return '';
		}

		return esc_url( str_replace( '%s', rawurlencode( ltrim( $value, '@' ) ), $pattern ) );
	}

	/**
	 * Whether a stored value is already a URL rather than a handle.
	 *
	 * @param string $value The stored value.
	 */
	public static function is_url( string $value ): bool {
		if ( 0 === strpos( $value, '//' ) ) {
			return true;
		}

		$scheme = wp_parse_url( $value, PHP_URL_SCHEME );

		return is_string( $scheme ) && in_array( strtolower( $scheme ), self::URL_SCHEMES, true );
	}

	/**
	 * The profile-links repeater, resolved, with the empty rows gone.
	 *
	 * Dropped here rather than in the template, the same way the post meta
	 * line drops an item that has nothing to say: a row whose field is not
	 * filled in would otherwise leave a bare icon linking nowhere.
	 *
	 * @param \WP_User $user    The user.
	 * @param array    $rows    The `profile_links` repeater value.
	 * @param bool     $new_tab Whether the links open in a new tab.
	 *
	 * @return array<int, array{href: string, label: string, icon: array, show_label: bool, link: array}>
	 */
	public static function profile_links( \WP_User $user, array $rows, bool $new_tab = false ): array {
		$items = [];

		foreach ( $rows as $row ) {
			$row  = (array) $row;
			$key  = (string) ( $row['field_key'] ?? '' );
			$href = self::profile_url( $user, $key, (string) ( $row['url_pattern'] ?? '' ) );

			if ( '' === $href ) {
				continue;
			}

			$label = trim( (string) ( $row['item_label'] ?? '' ) );

			$items[] = [
				'href'       => $href,
				// An icon-only link still needs a name, and the field key is a
				// readable one once the underscores are gone.
				'label'      => '' !== $label ? $label : self::humanize( $key ),
				'icon'       => is_array( $row['item_icon'] ?? null ) ? $row['item_icon'] : [],
				'show_label' => 'yes' === ( $row['show_label'] ?? '' ),
				'link'       => self::profile_link( $href, $new_tab ),
			];
		}

		return $items;
	}

	/**
	 * A resolved link to the author archive on this site.
	 *
	 * Deliberately not `profile_link()`: `rel="me"` claims that the thing at
	 * the other end is the same person *somewhere else*, and an archive on
	 * this very site is not somewhere else. Nor does it ever open in a new
	 * tab — the visitor is not leaving.
	 *
	 * @param string $href Escaped URL.
	 */
	public static function archive_link( string $href ): array {
		$link         = LinkFns::none( 'author' );
		$link['href'] = $href;

		return $link;
	}

	/**
	 * A resolved link to somewhere else that is also the author.
	 *
	 * `rel="me"` is what says "this other profile is the same person" — the
	 * convention Mastodon and the IndieWeb verify links with, and the reason
	 * these links are worth marking up at all rather than being plain icons.
	 *
	 * @param string $href    Escaped URL.
	 * @param bool   $new_tab Whether it opens in a new tab.
	 */
	public static function profile_link( string $href, bool $new_tab ): array {
		$link         = LinkFns::none( 'profile' );
		$link['href'] = $href;
		$link['rel'][] = 'me';

		if ( $new_tab ) {
			$link['external'] = true;
			$link['rel'][]    = 'noopener';
		}

		return $link;
	}

	/**
	 * `twitter_handle` → `Twitter handle`, for an accessible name.
	 *
	 * @param string $key Field key.
	 */
	public static function humanize( string $key ): string {
		return ucfirst( trim( str_replace( [ '_', '-' ], ' ', trim( $key ) ) ) );
	}

	/**
	 * The contact methods this site has registered, for the editor.
	 *
	 * Current WordPress registers **none** — `wp_get_user_contact_methods()`
	 * returns an empty array and the whole list comes from the
	 * `user_contactmethods` filter, which Yoast, Jetpack and the theme add to.
	 * So this is a hint about what the profile screen offers, not a menu of
	 * choices, which is why the widget takes a free-text key.
	 *
	 * @return array<string, string> Label keyed by field key.
	 */
	public static function contact_methods(): array {
		return function_exists( 'wp_get_user_contact_methods' ) ? (array) wp_get_user_contact_methods() : [];
	}

	/**
	 * Editor-only "no author resolved" placeholder, with advice for the source.
	 *
	 * @param string $source One of self::SOURCES.
	 */
	public static function no_author_notice( string $source ): void {
		if ( 'manual' === $source ) {
			$message = __( 'Choose a user, or set Source to the current post.', 'raw-addons' );
		} elseif ( 'archive' === $source ) {
			$message = __( 'There is no author archive here. This source fills in on an author archive template; the editor has no author to show.', 'raw-addons' );
		} else {
			$message = __( 'No author to show here. Place this widget on a post or a loop template, or choose a user.', 'raw-addons' );
		}

		PostFns::editor_notice( $message );
	}
}
