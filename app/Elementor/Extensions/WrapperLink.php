<?php
/**
 * Wrapper Link extension — makes an entire section, column or container
 * clickable. Implemented as a URL control plus data attributes that the
 * frontend handler reads to attach the click behaviour.
 *
 * Limited to layout containers — wrapping a widget in <a> would conflict
 * with anchors inside it.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Extensions;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WrapperLink extends BaseExtension {

	const CONTROL = 'rawadd_wrapper_link';

	public function get_setting_key(): string {
		return 'rawadd_feature_wrapper_link';
	}

	public function get_name(): string {
		return 'rawadd-wrapper-link';
	}

	protected function get_inject_points(): array {
		return [
			[ 'section', 'section_advanced' ],
			[ 'column', 'section_advanced' ],
			[ 'container', 'section_layout' ],
		];
	}

	public function register_controls( $element, $args ) {
		$element->start_controls_section(
			'rawadd_section_wrapper_link',
			[
				'label' => esc_html__( 'Wrapper Link — Raw Addons', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
			self::CONTROL,
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => esc_html__( 'https://example.com', 'raw-addons' ),
				'show_external' => true,
				'default'       => [
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				],
				'description'   => esc_html__( 'The entire section will become clickable. Inner links and buttons keep their own behavior.', 'raw-addons' ),
			]
		);

		$element->end_controls_section();
	}

	public function before_render( $element ) {
		if ( ! in_array( $element->get_name(), [ 'section', 'column', 'container' ], true ) ) {
			return;
		}

		$link = $element->get_settings_for_display( self::CONTROL );
		$url  = isset( $link['url'] ) ? trim( (string) $link['url'] ) : '';
		if ( '' === $url ) {
			return;
		}

		$attrs = [
			'class'                    => 'rawadd-wrapper-link',
			'data-rawadd-wrapper-link' => esc_url( $url ),
		];
		if ( ! empty( $link['is_external'] ) ) {
			$attrs['data-rawadd-wrapper-target'] = '_blank';
		}
		if ( ! empty( $link['nofollow'] ) ) {
			$attrs['data-rawadd-wrapper-nofollow'] = 'nofollow';
		}

		$element->add_render_attribute( '_wrapper', $attrs );
	}
}
