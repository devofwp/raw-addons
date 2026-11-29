<?php
/**
 * Registers Elementor extensions enabled in the Features settings page.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Extensions;

use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ExtensionLoader {

	use SingletonTraits;

	/**
	 * Map of setting key => extension class.
	 *
	 * @var array<string, string>
	 */
	private $free_extensions = [
		'rawadd_feature_custom_css'   => CustomCss::class,
		'rawadd_feature_wrapper_link' => WrapperLink::class,
		'rawadd_feature_particles_bg' => ParticlesBackground::class,
		'rawadd_feature_sticky'       => StickyElement::class,
		'rawadd_feature_animation'    => EntranceAnimation::class,
	];

	/**
	 * @var array<string, BaseExtension>
	 */
	private $active = [];

	public function __construct() {
		$extensions = apply_filters( 'raw_addons_elementor_extensions', $this->free_extensions ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
		$settings   = get_option( 'raw_addons_settings', [] );

		foreach ( $extensions as $setting_key => $class ) {
			if ( ! class_exists( $class ) ) {
				continue;
			}
			if ( ! $this->is_enabled( $setting_key, $settings ) ) {
				continue;
			}
			$this->active[ $setting_key ] = new $class();
		}
	}

	/**
	 * Features default to enabled when the setting is missing — matches the
	 * React FeatureSettings component which displays toggles as on by default
	 * via v(key, '1') === '1'.
	 */
	private function is_enabled( string $key, array $settings ): bool {
		if ( ! array_key_exists( $key, $settings ) ) {
			return true;
		}

		return ! empty( $settings[ $key ] );
	}

	/**
	 * @return array<string, BaseExtension>
	 */
	public function get_active(): array {
		return $this->active;
	}

	public function is_active( string $setting_key ): bool {
		return isset( $this->active[ $setting_key ] );
	}
}
