<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Addons;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Counter Class
 */
class Counter extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->rawadd_name = esc_html__( 'Counter', 'raw-addons' );
		$this->rawadd_base = 'rawadd-counter';
		parent::__construct( $data, $args );
	}

	public function get_script_depends() {
		return [ 'rawadd-counterup', 'rawadd-waypoints' ];
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->general_settings();
		$this->counter_settings();
		$this->title_settings();
	}


	/**
	 * General Settings
	 *
	 * @return void
	 */
	protected function general_settings() {
		$this->start_controls_section(
			'sec_general',
			[
				'label' => esc_html__( 'General', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Counter Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'style-1' => __( 'Layout 01', 'raw-addons' ),
					'style-2' => __( 'Layout 02', 'raw-addons' ),
					'style-3' => __( 'Layout 03', 'raw-addons' ),
					'style-4' => __( 'Layout 04', 'raw-addons' ),
				],
				'default' => 'style-1',
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => __( 'Projects Completed', 'raw-addons' ),
			]
		);

		$this->add_control(
			'number',
			[
				'label'   => esc_html__( 'Count Number', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 567,
			]
		);

		$this->add_control(
			'unit',
			[
				'label'       => esc_html__( 'Counter Unit', 'raw-addons' ),
				'placeholder' => esc_html__( 'K+', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => '',
			]
		);

		$this->add_control(
			'speed',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Counter Speed', 'raw-addons' ),
				'default'     => 3000,
				'description' => esc_html__( 'The total duration of the count animation in milisecond eg. 3000', 'raw-addons' ),
			]
		);

		$this->add_control(
			'steps',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Counter Steps', 'raw-addons' ),
				'default'     => 10,
				'min'         => 1,
				'description' => esc_html__( 'Counter steps eg. 10', 'raw-addons' ),
			]
		);

		$this->add_responsive_control(
			'alignment',
			[
				'label'     => __( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rawadd-counter-wrapper' => 'text-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Counter Settings
	 *
	 * @return void
	 */
	protected function counter_settings() {
		// Counter number setting
		$this->start_controls_section(
			'counter_style',
			[
				'label' => esc_html__( 'Counter Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'counter_typo',
				'label'    => esc_html__( 'Typo', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-counter-wrapper .rawadd-counter-box .counter-number',
			]
		);

		$this->add_control(
			'stroke_title',
			[
				'label'        => esc_html__( 'Stroke Title', 'neuzin-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => false,
				'return_value' => 'yes',
				'prefix_class' => 'stroke-title-',
			]
		);

		$this->add_control(
			'counter_stroke_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Stroke Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-counter-wrapper .rawadd-counter-box .counter-number' => '-webkit-text-stroke: 2px {{VALUE}}',
				],
				'condition' => [
					'stroke_title' => 'yes',
				],
			]
		);

		$this->add_control(
			'counter_gap',
			[
				'label'      => __( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-counter-wrapper .counter-number' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'counter_space',
			[
				'label'              => __( 'Counter Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'          => [
					'{{WRAPPER}} .rawadd-counter-wrapper .rawadd-counter-box .counter-number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'counter_bg',
				'selector'       => '{{WRAPPER}} .rawadd-counter-wrapper .rawadd-counter-box .counter-number',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Counter Background', 'raw-addons' ),
					],
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Title Settings
	 *
	 * @return void
	 */
	protected function title_settings() {
		// Title setting
		$this->start_controls_section(
			'title_style',
			[
				'label' => esc_html__( 'Title Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Typo', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-counter-wrapper .rawadd-counter-box .counter-label',
			]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-counter-wrapper .rawadd-counter-box .counter-label' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'title_space',
			[
				'label'              => __( 'Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'          => [
					'{{WRAPPER}} .rawadd-counter-wrapper .rawadd-counter-box .counter-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( "elementor/counter/style-1", $data );
	}

}