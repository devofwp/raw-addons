<?php
/**
 * The site logo, resolved and linked.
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
 * Class SiteLogoFns
 *
 * **The default case is `get_custom_logo()` and nothing else.** A site logo
 * linked to the home page is exactly what core renders, and core's version
 * carries everything a copy would lose: the `unlink-homepage-logo` theme
 * support, `aria-current` on the front page, the alt-text fallback, and the two
 * filters — `get_custom_logo_image_attributes` and `get_custom_logo` — that
 * dark-mode, retina and multilingual logo plugins hook.
 *
 * Only when the widget is told to link somewhere else, or nowhere, is the
 * markup rebuilt, because core has no filter on the URL. The rebuild keeps
 * core's shape (`a.custom-logo-link > img.custom-logo`, or core's own
 * `span.custom-logo-link` when unlinked), core's image attributes, and applies
 * both of core's filters with core's arguments — so a plugin that swaps the
 * logo still swaps it. `test-site-logo.php` renders core's real function beside
 * the rebuild and asserts the `<img>` is identical.
 *
 * Block themes need nothing extra: `wp-includes/blocks/site-logo.php` filters
 * `theme_mod_custom_logo` to read the Site Logo block's `site_logo` option, so
 * `has_custom_logo()` already answers for them.
 */
class SiteLogoFns {

	/**
	 * Every value the `link_to` control offers. The template whitelists
	 * against this rather than trusting the stored setting.
	 */
	const LINK_MODES = [ 'home', 'custom', 'none' ];

	/**
	 * Whether WordPress itself leaves the home-page logo unlinked here.
	 *
	 * Core's condition from `get_custom_logo()`, so a theme that asked for it
	 * gets the same answer from the site title beside the logo.
	 */
	public static function home_unlinked(): bool {
		return (bool) get_theme_support( 'custom-logo', 'unlink-homepage-logo' ) && is_front_page() && ! is_paged();
	}

	/**
	 * Core's `aria-current` expression from `get_custom_logo()`, verbatim.
	 */
	public static function home_is_current(): bool {
		return ! is_paged() && ( is_front_page() || is_home() && ( (int) get_option( 'page_for_posts' ) !== get_queried_object_id() ) );
	}

	/**
	 * Where the logo points.
	 *
	 * `mode` stays the *requested* mode even when the link resolves to
	 * nothing — the site-logo render delegates to core on `home` whatever the
	 * page, and core makes its own unlinking decision.
	 *
	 * @param string $mode One of self::LINK_MODES.
	 * @param array  $url  Elementor URL control value.
	 *
	 * @return array{mode: string, href: string, rel: string[], external: bool, current: bool}
	 */
	public static function link( string $mode, array $url = [] ): array {
		$mode = in_array( $mode, self::LINK_MODES, true ) ? $mode : 'home';

		if ( 'custom' === $mode ) {
			return LinkFns::from_url_control( $url );
		}

		$link = LinkFns::none( $mode );

		if ( 'home' === $mode && ! self::home_unlinked() ) {
			$link['href']    = home_url( '/' );
			$link['rel']     = [ 'home' ];
			$link['current'] = self::home_is_current();
		}

		return $link;
	}

	/**
	 * The site's own logo — Appearance → Customize → Site Identity, or the
	 * Site Logo block on a block theme.
	 *
	 * @param array  $link From self::link().
	 * @param string $alt  Alt text override; empty keeps core's.
	 */
	public static function site_logo_html( array $link, string $alt = '' ): string {
		if ( ! has_custom_logo() ) {
			return '';
		}

		$scope = new HookScope();

		if ( '' !== $alt ) {
			$scope->filter(
				'get_custom_logo_image_attributes',
				static function ( $attr ) use ( $alt ) {
					// Core blanks the alt on purpose when the logo is an
					// unlinked decoration on the home page. An override typed
					// into a widget is about naming the link, and there is no
					// link to name.
					if ( isset( $attr['alt'] ) && '' === $attr['alt'] ) {
						return $attr;
					}

					$attr['alt'] = $alt;

					return $attr;
				}
			);
		}

		try {
			return 'home' === $link['mode'] ? get_custom_logo() : self::rebuilt_site_logo( $link );
		} finally {
			// In a finally because the attribute filter chain is somebody
			// else's code. Left standing, the override would rename every other
			// logo rendered later in the request — the theme's own header
			// included.
			$scope->restore();
		}
	}

	/**
	 * `get_custom_logo()` with a different link, and nothing else different.
	 *
	 * Mirrors core's non-decorative branch: `custom-logo` class, lazy loading
	 * off (a logo is above the fold), the site name as alt when the attachment
	 * has none, then both filters with core's arguments. It never takes core's
	 * decorative branch — a logo linking somewhere other than home, or a logo
	 * deliberately unlinked by the widget, is not the "you are already home"
	 * case that branch exists for.
	 *
	 * @param array $link From self::link().
	 */
	protected static function rebuilt_site_logo( array $link ): string {
		$id   = get_theme_mod( 'custom_logo' );
		$attr = [
			'class'   => 'custom-logo',
			'loading' => false,
		];

		$image_alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
		if ( empty( $image_alt ) ) {
			$attr['alt'] = get_bloginfo( 'name', 'display' );
		}

		/** This filter is documented in wp-includes/general-template.php */
		$attr  = apply_filters( 'get_custom_logo_image_attributes', $attr, $id, 0 ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook, applied on purpose.
		$image = wp_get_attachment_image( $id, 'full', false, $attr );

		if ( ! $image ) {
			return '';
		}

		$html = '' !== $link['href']
			? sprintf( '<a%1$s class="custom-logo-link">%2$s</a>', LinkFns::attributes( $link ), $image )
			: sprintf( '<span class="custom-logo-link">%s</span>', $image );

		/** This filter is documented in wp-includes/general-template.php */
		return (string) apply_filters( 'get_custom_logo', $html, 0 ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook, applied on purpose.
	}

	/**
	 * An image chosen in the widget instead of the site logo.
	 *
	 * Deliberately not `custom-logo` / `custom-logo-link`: those classes mean
	 * "the Site Identity logo" to themes and plugins, and this is not it.
	 *
	 * @param array  $image Elementor MEDIA control value.
	 * @param string $size  Registered image size.
	 * @param string $alt   Alt text override; empty keeps the attachment's.
	 * @param array  $link  From self::link().
	 */
	public static function custom_image_html( array $image, string $size, string $alt, array $link ): string {
		$id  = (int) ( $image['id'] ?? 0 );
		$img = '';

		if ( $id && wp_attachment_is_image( $id ) ) {
			$attr = [
				'class'   => 'rsl-image',
				'loading' => false,
			];

			// Core's rule for its own logo: a logo inside a link with no alt
			// is a link with no name, so the site name stands in.
			if ( '' !== $alt ) {
				$attr['alt'] = $alt;
			} elseif ( empty( get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) {
				$attr['alt'] = get_bloginfo( 'name', 'display' );
			}

			$img = wp_get_attachment_image( $id, '' !== $size ? $size : 'full', false, $attr );
		} elseif ( ! empty( $image['url'] ) ) {
			// A dynamic tag or an external URL — no attachment to ask.
			$img = sprintf(
				'<img src="%1$s" alt="%2$s" class="rsl-image" />',
				esc_url( $image['url'] ),
				esc_attr( '' !== $alt ? $alt : get_bloginfo( 'name', 'display' ) )
			);
		}

		if ( ! $img ) {
			return '';
		}

		return '' !== $link['href']
			? sprintf( '<a%1$s class="rsl-logo-link">%2$s</a>', LinkFns::attributes( $link ), $img )
			: sprintf( '<span class="rsl-logo-link">%s</span>', $img );
	}

	/**
	 * Editor-only placeholder for "there is nothing to show". The frontend
	 * stays silent, so a header on a site without a logo is simply empty
	 * rather than carrying an admin message.
	 *
	 * @param string $source `site` or `custom`.
	 */
	public static function no_logo_notice( string $source ): void {
		if ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			return;
		}

		if ( 'custom' === $source ) {
			$message = __( 'Choose an image, or set Logo Source back to the site logo.', 'raw-addons' );
		} elseif ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() ) {
			// Block themes have no Customizer logo field; the Site Logo block
			// writes the same setting.
			$message = __( 'This site has no logo yet. Add one with the Site Logo block in Appearance → Editor, or choose an image under Logo Source.', 'raw-addons' );
		} elseif ( current_theme_supports( 'custom-logo' ) ) {
			$message = __( 'This site has no logo yet. Set one in Appearance → Customize → Site Identity, or choose an image under Logo Source.', 'raw-addons' );
		} else {
			// Without theme support there is no field to send anybody to.
			$message = __( 'This theme has no site logo setting. Choose an image under Logo Source instead.', 'raw-addons' );
		}

		printf( '<div class="raw-addons-site-logo-notice">%s</div>', esc_html( $message ) );
	}
}
