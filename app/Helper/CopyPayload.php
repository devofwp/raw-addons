<?php
/**
 * "Copy a section" payloads for the Panel Header widget's Copy action.
 *
 * A Panel Header with the Copy action registers the CSS ID of a container on
 * the current page. In the footer, every registered container is printed as
 * Elementor clipboard data — { type: 'elementor', siteurl, elements: [ … ] },
 * exactly the shape Elementor's own copy writes (Elementor's paste refuses
 * extra keys) — which Raw Addons Live Paste, or Elementor's "Paste from other
 * site", reads in the visitor's editor.
 *
 * Only containers of the page being viewed are printed (never on a page that
 * still asks for its password), and settings that look like credentials or
 * private contact data (tokens, keys, secrets, e-mail recipients, webhooks)
 * are removed from every element first.
 *
 * @package RawAddons
 */

namespace RawAddons\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CopyPayload {

	/** @var string[] CSS IDs registered on this request. */
	private static $targets = [];

	/** @var bool */
	private static $hooked = false;

	/**
	 * Register a container CSS ID to print; returns the sanitised ID ('' when invalid).
	 *
	 * @param string $css_id CSS ID as typed in the widget.
	 *
	 * @return string
	 */
	public static function register( $css_id ) {
		$css_id = preg_replace( '/[^A-Za-z0-9_-]/', '', ltrim( trim( (string) $css_id ), '#' ) );
		if ( '' === $css_id || strlen( $css_id ) > 100 ) {
			return '';
		}
		self::$targets[ $css_id ] = true;
		if ( ! self::$hooked ) {
			self::$hooked = true;
			add_action( 'wp_footer', [ __CLASS__, 'print_payloads' ], 5 );
		}
		return $css_id;
	}

	/**
	 * Print the registered containers of the current page as JSON.
	 */
	public static function print_payloads() {
		if ( ! self::$targets || ! is_singular() || ! class_exists( '\Elementor\Plugin' ) ) {
			return;
		}
		$post_id = get_queried_object_id();
		// A password-protected page shows only its form, so none of its content may be offered either.
		if ( ! $post_id || post_password_required( $post_id ) ) {
			return;
		}
		$document = \Elementor\Plugin::$instance->documents->get( $post_id );
		if ( ! $document || ! $document->is_built_with_elementor() ) {
			return;
		}
		$found = [];
		self::collect( (array) $document->get_elements_data(), $found );
		if ( ! $found ) {
			return;
		}
		$out = [];
		foreach ( $found as $css_id => $el ) {
			/**
			 * Filter one element before it is offered for copying.
			 *
			 * @param array  $el     Elementor element data.
			 * @param string $css_id The container's CSS ID.
			 */
			$el = apply_filters( 'raw_addons_copy_element', self::scrub( $el ), $css_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
			// Exactly these three keys: Elementor's paste rejects clipboard data with extra ones.
			$out[ $css_id ] = [
				'type'     => 'elementor',
				'siteurl'  => get_rest_url(),
				'elements' => [ $el ],
			];
		}
		printf(
			'<script type="application/json" id="raw-addons-copy-data">%s</script>',
			wp_json_encode( $out, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES )
		);
	}

	/**
	 * Find registered containers by their CSS ID.
	 *
	 * @param array $elements Elements.
	 * @param array $found    Found elements, by CSS ID.
	 */
	private static function collect( array $elements, array &$found ) {
		foreach ( $elements as $el ) {
			$css_id = (string) ( $el['settings']['_element_id'] ?? '' );
			if ( '' !== $css_id && isset( self::$targets[ $css_id ] ) && ! isset( $found[ $css_id ] ) ) {
				$found[ $css_id ] = $el;
				continue;
			}
			if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
				self::collect( $el['elements'], $found );
			}
		}
	}

	/**
	 * Remove credential-like settings (tokens, API keys, secrets, passwords, e-mail
	 * recipients, webhooks, licence keys) recursively.
	 *
	 * @param array $el Element data.
	 *
	 * @return array
	 */
	private static function scrub( array $el ) {
		if ( isset( $el['settings'] ) && is_array( $el['settings'] ) ) {
			$el['settings'] = self::scrub_settings( $el['settings'] );
		}
		if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
			$el['elements'] = array_map( [ __CLASS__, 'scrub' ], $el['elements'] );
		}
		return $el;
	}

	/**
	 * @param array $settings Settings.
	 *
	 * @return array
	 */
	private static function scrub_settings( array $settings ) {
		foreach ( $settings as $key => $value ) {
			if ( is_string( $key ) && preg_match( '/token|api_?key|secret|password|passwd|client_id|app_id|private|e_?mail|webhook|smtp|licen[cs]e|recaptcha/i', $key ) ) {
				unset( $settings[ $key ] );
			} elseif ( is_array( $value ) ) {
				$settings[ $key ] = self::scrub_settings( $value );
			}
		}
		return $settings;
	}
}
