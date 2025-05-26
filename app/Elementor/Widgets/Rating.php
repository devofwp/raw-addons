<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rating Class
 */
class Rating extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->rawadd_name = esc_html__( 'Rating', 'raw-addons' );
		$this->rawadd_base = 'rawadd-rating';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'sec_general',
			[
				'label' => esc_html__( 'General', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'number',
			[
				'label'       => esc_html__( 'Count Number', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '4.45/5',
			]
		);

		$this->add_control(
			'rating',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Rating', 'raw-addons' ),
				'default' => '5',
				'options' => [
					'1' => esc_html__( 'Rating 1', 'raw-addons' ),
					'2' => esc_html__( 'Rating 2', 'raw-addons' ),
					'3' => esc_html__( 'Rating 3', 'raw-addons' ),
					'4' => esc_html__( 'Rating 4', 'raw-addons' ),
					'5' => esc_html__( 'Rating 5', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'label',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => __( 'Ratings', 'raw-addons' ),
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
					'{{WRAPPER}} .rawadd-rating-layout' => 'text-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$this->end_controls_section();

		// Rating setting
		$this->start_controls_section(
			'rating_style',
			[
				'label' => esc_html__( 'Rating Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'number_style_heading',
			[
				'label'     => __( 'Rating Number Style', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'number_typo',
				'label'    => esc_html__( 'Number Typo', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-rating-layout .rating-number',
			]
		);

		$this->add_control(
			'number_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Number Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-rating-layout .rating-number' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'number_space',
			[
				'label'      => __( 'Number Space', 'raw-addons' ),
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
					'{{WRAPPER}} .rawadd-rating-layout .rating-number' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'star_style_heading',
			[
				'label'     => __( 'Rating Star Style', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'rating_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Rating Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-rating-layout .item-rating .deactive' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'rating_active_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Rating Active Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-rating-layout .item-rating .active' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'rating_size',
			[
				'label'     => __( 'Font Size', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 50,
				'step'      => 1,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .rawadd-rating-layout .item-rating' => 'font-size: {{VALUE}}px',
				],
			]
		);

		$this->add_control(
			'rating_space',
			[
				'label'      => __( 'Rating Space', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-rating-layout .item-rating' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'rating_label_heading',
			[
				'label'     => __( 'Rating Label Style', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'label_typo',
				'label'    => esc_html__( 'Label Typo', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-rating-layout .rating-label',
			]
		);

		$this->add_control(
			'label_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Label Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-rating-layout .rating-label' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'rating_label_space',
			[
				'label'      => __( 'Label Space', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-rating-layout .rating-wrap' => 'column-gap: {{SIZE}}{{UNIT}};',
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
		$data  = $this->get_settings();
		Fns::get_template( "elementor/rating/style-1", $data );
	}

}