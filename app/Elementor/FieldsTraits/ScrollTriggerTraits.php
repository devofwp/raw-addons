<?php

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

trait ScrollTriggerTraits {

	/**
	 * ScrollTrigger animation controls.
	 *
	 * @param string $id Control prefix.
	 * @param string $label Section label.
	 *
	 * @return void
	 */
	protected function scrolltrigger_controls( $id = 'st', $label = '' ) {
		$this->start_controls_section(
			$id . '_scrolltrigger_section',
			[
				'label' => '' !== $label ? esc_html( $label ) : esc_html__( 'ScrollTrigger Animation', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			$id . '_enable_st',
			[
				'label'        => esc_html__( 'Enable ScrollTrigger', 'raw-addons' ),
				'description'  => esc_html__( 'Animates the widget when it scrolls into view.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'raw-addons' ),
				'label_off'    => __( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			$id . '_animation_type',
			[
				'label'     => esc_html__( 'Animation', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'fade-up',
				'options'   => [
					'fade-up'      => esc_html__( 'Fade Up', 'raw-addons' ),
					'fade-down'    => esc_html__( 'Fade Down', 'raw-addons' ),
					'fade-left'    => esc_html__( 'Fade Left', 'raw-addons' ),
					'fade-right'   => esc_html__( 'Fade Right', 'raw-addons' ),
					'fade-in'      => esc_html__( 'Fade In', 'raw-addons' ),
					'zoom-in'      => esc_html__( 'Zoom In', 'raw-addons' ),
					'zoom-out'     => esc_html__( 'Zoom Out', 'raw-addons' ),
					'slide-up'     => esc_html__( 'Slide Up', 'raw-addons' ),
					'slide-down'   => esc_html__( 'Slide Down', 'raw-addons' ),
					'slide-left'   => esc_html__( 'Slide Left', 'raw-addons' ),
					'slide-right'  => esc_html__( 'Slide Right', 'raw-addons' ),
					'rotate-in'    => esc_html__( 'Rotate In', 'raw-addons' ),
					'flip-x'       => esc_html__( 'Flip X', 'raw-addons' ),
					'flip-y'       => esc_html__( 'Flip Y', 'raw-addons' ),
					'blur-in'      => esc_html__( 'Blur In', 'raw-addons' ),
				],
				'condition' => [
					$id . '_enable_st' => 'yes',
				],
			]
		);

		$this->add_control(
			$id . '_duration',
			[
				'label'       => esc_html__( 'Duration (s)', 'raw-addons' ),
				'description' => esc_html__( 'Length of the animation, from 0.1 to 5 seconds.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 1,
				'min'         => 0.1,
				'max'         => 5,
				'step'        => 0.1,
				'condition'   => [
					$id . '_enable_st' => 'yes',
				],
			]
		);

		$this->add_control(
			$id . '_delay',
			[
				'label'       => esc_html__( 'Delay (s)', 'raw-addons' ),
				'description' => esc_html__( 'Wait before the animation starts, up to 3 seconds.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
				'max'         => 3,
				'step'        => 0.1,
				'condition'   => [
					$id . '_enable_st' => 'yes',
				],
			]
		);

		$this->add_control(
			$id . '_easing',
			[
				'label'       => esc_html__( 'Easing', 'raw-addons' ),
				'description' => esc_html__( 'How the animation speeds up and slows down.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'power2.out',
				'options'     => [
					'none'          => esc_html__( 'Linear', 'raw-addons' ),
					'power1.out'    => esc_html__( 'Ease Out (Soft)', 'raw-addons' ),
					'power2.out'    => esc_html__( 'Ease Out (Medium)', 'raw-addons' ),
					'power3.out'    => esc_html__( 'Ease Out (Strong)', 'raw-addons' ),
					'power4.out'    => esc_html__( 'Ease Out (Extra)', 'raw-addons' ),
					'back.out(1.7)' => esc_html__( 'Back Out', 'raw-addons' ),
					'elastic.out(1,0.3)' => esc_html__( 'Elastic Out', 'raw-addons' ),
					'bounce.out'    => esc_html__( 'Bounce Out', 'raw-addons' ),
					'expo.out'      => esc_html__( 'Expo Out', 'raw-addons' ),
					'circ.out'      => esc_html__( 'Circ Out', 'raw-addons' ),
				],
				'condition'   => [
					$id . '_enable_st' => 'yes',
				],
			]
		);

		$this->add_control(
			$id . '_trigger_start',
			[
				'label'       => esc_html__( 'Trigger Start', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'top 85%',
				'description' => esc_html__( 'Format: "element viewport" e.g. "top 85%"', 'raw-addons' ),
				'condition'   => [
					$id . '_enable_st' => 'yes',
				],
			]
		);

		$this->add_control(
			$id . '_trigger_end',
			[
				'label'       => esc_html__( 'Trigger End', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'bottom 20%',
				'description' => esc_html__( 'Format: "element viewport" e.g. "bottom 20%"', 'raw-addons' ),
				'condition'   => [
					$id . '_enable_st' => 'yes',
				],
			]
		);

		$this->add_control(
			$id . '_scrub',
			[
				'label'        => esc_html__( 'Scrub (Sync with scroll)', 'raw-addons' ),
				'description'  => esc_html__( 'Ties the animation to the scroll position instead of playing once.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'raw-addons' ),
				'label_off'    => __( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [
					$id . '_enable_st' => 'yes',
				],
			]
		);

		$this->add_control(
			$id . '_markers',
			[
				'label'        => esc_html__( 'Show Markers (Debug)', 'raw-addons' ),
				'description'  => esc_html__( 'Shows start and end marker lines on the page. Turn off before publishing.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'raw-addons' ),
				'label_off'    => __( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [
					$id . '_enable_st' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Get ScrollTrigger data attributes from settings.
	 *
	 * @param array  $data Widget settings.
	 * @param string $id   Control prefix.
	 *
	 * @return string HTML data attributes.
	 */
	protected function get_scrolltrigger_data( $data, $id = 'st' ) {
		if ( empty( $data[ $id . '_enable_st' ] ) || 'yes' !== $data[ $id . '_enable_st' ] ) {
			return '';
		}

		$st_data = [
			'animation'    => ! empty( $data[ $id . '_animation_type' ] ) ? $data[ $id . '_animation_type' ] : 'fade-up',
			'duration'     => ! empty( $data[ $id . '_duration' ] ) ? (float) $data[ $id . '_duration' ] : 1,
			'delay'        => ! empty( $data[ $id . '_delay' ] ) ? (float) $data[ $id . '_delay' ] : 0,
			'easing'       => ! empty( $data[ $id . '_easing' ] ) ? $data[ $id . '_easing' ] : 'power2.out',
			'triggerStart' => ! empty( $data[ $id . '_trigger_start' ] ) ? $data[ $id . '_trigger_start' ] : 'top 85%',
			'triggerEnd'   => ! empty( $data[ $id . '_trigger_end' ] ) ? $data[ $id . '_trigger_end' ] : 'bottom 20%',
			'scrub'        => ! empty( $data[ $id . '_scrub' ] ) && 'yes' === $data[ $id . '_scrub' ],
			'markers'      => ! empty( $data[ $id . '_markers' ] ) && 'yes' === $data[ $id . '_markers' ],
		];

		return " data-raw-addons-st='" . esc_attr( wp_json_encode( $st_data ) ) . "'";
	}
}
