<?php
/**
 * Particles Background — adds an animated tsparticles canvas behind a
 * section / container. Controls expose preset, color, count, speed and
 * link distance; the JSON config is emitted as a data attribute and the
 * frontend handler initialises the canvas inside the wrapper.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Extensions;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ParticlesBackground extends BaseExtension {

	public function get_setting_key(): string {
		return 'rawadd_feature_particles_bg';
	}

	public function get_name(): string {
		return 'rawadd-particles-bg';
	}

	protected function get_inject_points(): array {
		return [
			[ 'section', 'section_advanced' ],
			[ 'container', 'section_layout' ],
		];
	}

	public function register_controls( $element, $args ) {
		$element->start_controls_section(
			'rawadd_section_particles_bg',
			[
				'label' => esc_html__( 'Particles Background — Raw Addons', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
			'rawadd_particles_enable',
			[
				'label'        => esc_html__( 'Enable Particles', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$element->add_control(
			'rawadd_particles_preset',
			[
				'label'     => esc_html__( 'Preset', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'network',
				'options'   => [
					'network' => esc_html__( 'Network', 'raw-addons' ),
					'snow'    => esc_html__( 'Snow', 'raw-addons' ),
					'bubbles' => esc_html__( 'Bubbles', 'raw-addons' ),
				],
				'condition' => [ 'rawadd_particles_enable' => 'yes' ],
			]
		);

		$element->add_control(
			'rawadd_particles_color',
			[
				'label'     => esc_html__( 'Particle Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'condition' => [ 'rawadd_particles_enable' => 'yes' ],
			]
		);

		$element->add_control(
			'rawadd_particles_count',
			[
				'label'     => esc_html__( 'Particle Count', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 5,
				'max'       => 300,
				'step'      => 5,
				'default'   => 60,
				'condition' => [ 'rawadd_particles_enable' => 'yes' ],
			]
		);

		$element->add_control(
			'rawadd_particles_speed',
			[
				'label'     => esc_html__( 'Speed', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 20,
				'step'      => 0.5,
				'default'   => 2,
				'condition' => [ 'rawadd_particles_enable' => 'yes' ],
			]
		);

		$element->add_control(
			'rawadd_particles_link',
			[
				'label'        => esc_html__( 'Link Particles', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'rawadd_particles_enable' => 'yes',
					'rawadd_particles_preset' => 'network',
				],
			]
		);

		$element->add_control(
			'rawadd_particles_opacity',
			[
				'label'     => esc_html__( 'Opacity', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 1,
				'step'      => 0.1,
				'default'   => 0.6,
				'condition' => [ 'rawadd_particles_enable' => 'yes' ],
			]
		);

		$element->end_controls_section();
	}

	public function before_render( $element ) {
		if ( ! in_array( $element->get_name(), [ 'section', 'container' ], true ) ) {
			return;
		}

		$settings = $element->get_settings_for_display();
		if ( 'yes' !== ( $settings['rawadd_particles_enable'] ?? '' ) ) {
			return;
		}

		$config = $this->build_config( $settings );

		$element->add_render_attribute( '_wrapper', [
			'class'                 => 'rawadd-particles-host',
			'data-rawadd-particles' => wp_json_encode( $config ),
		] );
	}

	private function build_config( array $settings ): array {
		$preset  = $settings['rawadd_particles_preset'] ?? 'network';
		$color   = $settings['rawadd_particles_color'] ?? '#ffffff';
		$count   = (int) ( $settings['rawadd_particles_count'] ?? 60 );
		$speed   = (float) ( $settings['rawadd_particles_speed'] ?? 2 );
		$opacity = (float) ( $settings['rawadd_particles_opacity'] ?? 0.6 );
		$link    = 'yes' === ( $settings['rawadd_particles_link'] ?? 'yes' );

		return [
			'preset'  => $preset,
			'color'   => $color,
			'count'   => $count,
			'speed'   => $speed,
			'opacity' => $opacity,
			'link'    => $link,
		];
	}
}
