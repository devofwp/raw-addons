<?php
/**
 * Entrance Animation+ — adds extra entrance animations triggered by
 * IntersectionObserver. The animations themselves are pure CSS keyframes
 * (see src/scss/elementor-features) so they work without any external
 * library beyond what we already ship.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Extensions;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EntranceAnimation extends BaseExtension {

	public function get_setting_key(): string {
		return 'rawadd_feature_animation';
	}

	public function get_name(): string {
		return 'rawadd-entrance-anim';
	}

	public function register_controls( $element, $args ) {
		$element->start_controls_section(
			'rawadd_section_entrance_anim',
			[
				'label' => esc_html__( 'Entrance Animation+ — Raw Addons', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
			'rawadd_anim_name',
			[
				'label'   => esc_html__( 'Animation', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => [
					''             => esc_html__( 'None', 'raw-addons' ),
					'fade-up'      => esc_html__( 'Fade Up', 'raw-addons' ),
					'fade-down'    => esc_html__( 'Fade Down', 'raw-addons' ),
					'fade-left'    => esc_html__( 'Fade Left', 'raw-addons' ),
					'fade-right'   => esc_html__( 'Fade Right', 'raw-addons' ),
					'zoom-in'      => esc_html__( 'Zoom In', 'raw-addons' ),
					'zoom-out'     => esc_html__( 'Zoom Out', 'raw-addons' ),
					'flip-x'       => esc_html__( 'Flip X', 'raw-addons' ),
					'flip-y'       => esc_html__( 'Flip Y', 'raw-addons' ),
					'rotate-in'    => esc_html__( 'Rotate In', 'raw-addons' ),
					'slide-up'     => esc_html__( 'Slide Up', 'raw-addons' ),
					'slide-down'   => esc_html__( 'Slide Down', 'raw-addons' ),
				],
			]
		);

		$element->add_control(
			'rawadd_anim_duration',
			[
				'label'     => esc_html__( 'Duration (ms)', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 100,
				'max'       => 5000,
				'step'      => 50,
				'default'   => 700,
				'condition' => [ 'rawadd_anim_name!' => '' ],
			]
		);

		$element->add_control(
			'rawadd_anim_delay',
			[
				'label'     => esc_html__( 'Delay (ms)', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 5000,
				'step'      => 50,
				'default'   => 0,
				'condition' => [ 'rawadd_anim_name!' => '' ],
			]
		);

		$element->add_control(
			'rawadd_anim_threshold',
			[
				'label'       => esc_html__( 'Trigger Threshold (%)', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 100,
				'step'        => 5,
				'default'     => 15,
				'description' => esc_html__( 'How much of the element must be visible before the animation runs.', 'raw-addons' ),
				'condition'   => [ 'rawadd_anim_name!' => '' ],
			]
		);

		$element->add_control(
			'rawadd_anim_once',
			[
				'label'        => esc_html__( 'Play Once', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'rawadd_anim_name!' => '' ],
			]
		);

		$element->end_controls_section();
	}

	public function before_render( $element ) {
		$settings = $element->get_settings_for_display();
		$name     = (string) ( $settings['rawadd_anim_name'] ?? '' );
		if ( '' === $name ) {
			return;
		}

		$duration  = max( 100, (int) ( $settings['rawadd_anim_duration'] ?? 700 ) );
		$delay     = max( 0, (int) ( $settings['rawadd_anim_delay'] ?? 0 ) );
		$threshold = max( 0, min( 100, (int) ( $settings['rawadd_anim_threshold'] ?? 15 ) ) );
		$once      = 'yes' === ( $settings['rawadd_anim_once'] ?? 'yes' ) ? 'yes' : 'no';

		$element->add_render_attribute( '_wrapper', [
			'class'                     => 'rawadd-anim',
			'data-rawadd-anim'          => sanitize_html_class( $name ),
			'data-rawadd-anim-duration' => (string) $duration,
			'data-rawadd-anim-delay'    => (string) $delay,
			'data-rawadd-anim-threshold' => (string) $threshold,
			'data-rawadd-anim-once'     => $once,
		] );
	}
}
