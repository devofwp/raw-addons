<?php
/**
 * Render helpers shared by the UI kit widgets (Hero Banner, Section Intro,
 * Icon Card Grid, CTA Banner, Notice Box, Panel Header, Anchor Nav).
 *
 * Every helper escapes its own output.
 *
 * @package RawAddons
 */

namespace RawAddons\Helper;

use Elementor\Icons_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class UiKit {

	/** Button styles the buttons repeater offers (class suffix => label). */
	const BUTTON_STYLES = [ 'accent', 'ink', 'ghost', 'line', 'light', 'link' ];

	/** Badge types (class suffix). */
	const BADGES = [ 'none', 'free', 'pro', 'neutral' ];

	/**
	 * Inline markup allowed in short "rich" texts (notes, tips, announcement).
	 *
	 * @return array
	 */
	public static function inline_html() {
		return [
			'a'      => [ 'href' => true, 'target' => true, 'rel' => true ],
			'b'      => [],
			'strong' => [],
			'em'     => [],
			'i'      => [],
			'br'     => [],
			'code'   => [],
		];
	}

	/**
	 * Echo a short rich text (b, strong, em, a, br, code only).
	 *
	 * @param string $text Text.
	 */
	public static function rich( $text ) {
		echo wp_kses( (string) $text, self::inline_html() );
	}

	/**
	 * Attributes for an Elementor URL control value.
	 *
	 * @param array|string $link URL control value.
	 *
	 * @return string Escaped attribute string, starting with a space; '' without a URL.
	 */
	public static function link_attrs( $link ) {
		$link = is_array( $link ) ? $link : [ 'url' => (string) $link ];
		$url  = trim( (string) ( $link['url'] ?? '' ) );
		if ( '' === $url ) {
			return '';
		}
		$out = ' href="' . esc_url( $url ) . '"';
		$rel = [];
		if ( ! empty( $link['is_external'] ) ) {
			$out  .= ' target="_blank"';
			$rel[] = 'noopener';
		}
		if ( ! empty( $link['nofollow'] ) ) {
			$rel[] = 'nofollow';
		}
		if ( $rel ) {
			$out .= ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"';
		}
		return $out;
	}

	/**
	 * Render an Elementor icon control value (nothing when empty).
	 *
	 * @param array  $icon  ICONS control value.
	 * @param string $class Wrapper class.
	 */
	public static function icon( $icon, $class = '' ) {
		if ( empty( $icon['value'] ) ) {
			return;
		}
		if ( $class ) {
			echo '<span class="' . esc_attr( $class ) . '" aria-hidden="true">';
		}
		Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
		if ( $class ) {
			echo '</span>';
		}
	}

	/**
	 * Has an icon control a value?
	 *
	 * @param mixed $icon ICONS control value.
	 *
	 * @return bool
	 */
	public static function has_icon( $icon ) {
		return is_array( $icon ) && ! empty( $icon['value'] );
	}

	/**
	 * Escaped title with the highlighted words wrapped in <em>.
	 *
	 * @param string $title     Title.
	 * @param string $highlight Words to highlight (first occurrence).
	 *
	 * @return string Safe HTML.
	 */
	public static function highlight( $title, $highlight ) {
		$title     = esc_html( (string) $title );
		$highlight = esc_html( trim( (string) $highlight ) );
		if ( '' === $highlight ) {
			return $title;
		}
		$pos = mb_stripos( $title, $highlight );
		if ( false === $pos ) {
			return $title;
		}
		return mb_substr( $title, 0, $pos ) . '<em>' . mb_substr( $title, $pos, mb_strlen( $highlight ) ) . '</em>' . mb_substr( $title, $pos + mb_strlen( $highlight ) );
	}

	/**
	 * Safe heading tag.
	 *
	 * @param string $tag     Requested tag.
	 * @param string $default Fallback.
	 *
	 * @return string
	 */
	public static function tag( $tag, $default = 'h2' ) {
		return in_array( $tag, [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' ], true ) ? $tag : $default;
	}

	/**
	 * Buttons from the buttons repeater.
	 *
	 * @param array  $buttons Repeater rows.
	 * @param string $class   Extra wrapper class.
	 */
	public static function buttons( $buttons, $class = '' ) {
		$buttons = array_filter( (array) $buttons, static fn( $b ) => '' !== trim( (string) ( $b['text'] ?? '' ) ) );
		if ( ! $buttons ) {
			return;
		}
		echo '<div class="rui-btns ' . esc_attr( $class ) . '">';
		foreach ( $buttons as $b ) {
			$style = in_array( $b['style'] ?? '', self::BUTTON_STYLES, true ) ? $b['style'] : 'accent';
			$size  = in_array( $b['size'] ?? '', [ 'sm', 'md', 'lg' ], true ) ? $b['size'] : 'md';
			$attrs = self::link_attrs( $b['link'] ?? '' );
			$tag   = $attrs ? 'a' : 'span';
			$after = 'before' !== ( $b['icon_position'] ?? 'after' );
			echo '<' . $tag . ' class="rui-btn is-' . esc_attr( $style ) . ' is-' . esc_attr( $size ) . ' elementor-repeater-item-' . esc_attr( $b['_id'] ?? '' ) . '"' . $attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $tag is fixed, $attrs is escaped.
			if ( ! $after ) {
				self::icon( $b['icon'] ?? [] );
			}
			echo '<span>' . esc_html( $b['text'] ) . '</span>';
			if ( $after ) {
				self::icon( $b['icon'] ?? [] );
			}
			echo '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
	}

	/**
	 * Check list from a repeater of { text }.
	 *
	 * @param array $items Rows.
	 * @param array $icon  Icon for every row (falls back to a check mark).
	 * @param string $class Extra list class.
	 */
	/**
	 * A row of tags: chips, or Free / Pro badges.
	 *
	 * @param array  $tags  Rows with text and type (chip|free|pro).
	 * @param string $class Extra class.
	 */
	public static function tags( $tags, $class = '' ) {
		$tags = array_filter( (array) $tags, static fn( $t ) => '' !== trim( (string) ( $t['text'] ?? '' ) ) );
		if ( ! $tags ) {
			return;
		}
		echo '<div class="rui-tags ' . esc_attr( $class ) . '">';
		foreach ( $tags as $t ) {
			if ( in_array( $t['type'] ?? '', [ 'free', 'pro' ], true ) ) {
				self::badge( $t['type'], $t['text'] );
			} else {
				echo '<span class="rui-chip">' . esc_html( $t['text'] ) . '</span>';
			}
		}
		echo '</div>';
	}

	/**
	 * Paragraphs from text with blank lines between them; inline HTML allowlisted.
	 *
	 * @param string $text  Text.
	 * @param string $class Class of each paragraph.
	 */
	public static function paras( $text, $class = '' ) {
		foreach ( preg_split( '/\R\s*\R/', trim( (string) $text ) ) as $p ) {
			if ( '' !== trim( $p ) ) {
				echo '<p class="' . esc_attr( $class ) . '">';
				self::rich( nl2br( trim( $p ), false ) );
				echo '</p>';
			}
		}
	}

	public static function checks( $items, $icon = [], $class = '' ) {
		$items = array_filter( (array) $items, static fn( $r ) => '' !== trim( (string) ( $r['text'] ?? '' ) ) );
		if ( ! $items ) {
			return;
		}
		echo '<ul class="rui-checks ' . esc_attr( $class ) . '">';
		foreach ( $items as $r ) {
			echo '<li><span class="rui-check" aria-hidden="true">';
			if ( self::has_icon( $icon ) ) {
				Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
			} else {
				echo '<svg viewBox="0 0 24 24"><path d="M9.5 16.2 5.3 12l-1.4 1.4 5.6 5.6 11-11-1.4-1.4z"/></svg>';
			}
			echo '</span><span>' . esc_html( $r['text'] ) . '</span></li>';
		}
		echo '</ul>';
	}

	/**
	 * A badge (Free / Pro / neutral) or nothing.
	 *
	 * @param string $type  none|free|pro|neutral.
	 * @param string $text  Label; Free/Pro default to their name.
	 * @param string $class Extra class.
	 */
	public static function badge( $type, $text = '', $class = '' ) {
		if ( ! in_array( $type, self::BADGES, true ) || 'none' === $type ) {
			return;
		}
		$text = '' !== trim( (string) $text ) ? $text : ( 'pro' === $type ? __( 'Pro', 'raw-addons' ) : ( 'free' === $type ? __( 'Free', 'raw-addons' ) : '' ) );
		if ( '' === $text ) {
			return;
		}
		echo '<span class="rui-badge is-' . esc_attr( $type ) . ' ' . esc_attr( $class ) . '">' . esc_html( $text ) . '</span>';
	}
}
