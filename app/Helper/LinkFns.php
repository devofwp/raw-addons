<?php
/**
 * A link resolved from a widget control, and its attributes.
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
 * Class LinkFns
 *
 * Shared by every widget that offers "link to X, a custom URL, or nothing" —
 * the Site Logo and the Post Title so far. A resolved link is a plain array:
 *
 *     [ 'mode' => string, 'href' => string, 'rel' => string[],
 *       'external' => bool, 'current' => bool ]
 *
 * An empty `href` means "render unlinked", whatever the mode.
 */
class LinkFns {

	/**
	 * A link that goes nowhere.
	 *
	 * @param string $mode The mode that was requested.
	 */
	public static function none( string $mode = 'none' ): array {
		return [
			'mode'     => $mode,
			'href'     => '',
			'rel'      => [],
			'external' => false,
			'current'  => false,
		];
	}

	/**
	 * A link from an Elementor URL control.
	 *
	 * @param array $url Elementor URL control value.
	 */
	public static function from_url_control( array $url ): array {
		$link = self::none( 'custom' );

		// esc_url() drops a `javascript:` URL to an empty string, which is then
		// rendered unlinked rather than as a link that runs something.
		$link['href'] = esc_url( (string) ( $url['url'] ?? '' ) );

		if ( '' === $link['href'] ) {
			return $link;
		}

		$link['external'] = ! empty( $url['is_external'] );

		if ( $link['external'] ) {
			$link['rel'][] = 'noopener';
		}
		if ( ! empty( $url['nofollow'] ) ) {
			$link['rel'][] = 'nofollow';
		}

		return $link;
	}

	/**
	 * The attributes of an `<a>` for a resolved link, with a leading space.
	 *
	 * `rel` is one attribute built from a list: writing `target` and
	 * `nofollow` as two separate `rel="…"` strings, as some older templates in
	 * this plugin do, means the second silently replaces the first.
	 *
	 * @param array $link      A resolved link.
	 * @param bool  $duplicate Whether this link repeats one already beside it.
	 *                         A second tab stop to the same place with the same
	 *                         name is taken out of the tab order and hidden
	 *                         from assistive technology; both attributes are
	 *                         needed, because a focusable element inside
	 *                         `aria-hidden` is its own failure.
	 */
	public static function attributes( array $link, bool $duplicate = false ): string {
		$out = ' href="' . esc_url( $link['href'] ) . '"';

		if ( ! empty( $link['external'] ) ) {
			$out .= ' target="_blank"';
		}
		if ( ! empty( $link['rel'] ) ) {
			$out .= ' rel="' . esc_attr( implode( ' ', $link['rel'] ) ) . '"';
		}

		if ( $duplicate ) {
			$out .= ' aria-hidden="true" tabindex="-1"';
		} elseif ( ! empty( $link['current'] ) ) {
			$out .= ' aria-current="page"';
		}

		return $out;
	}
}
