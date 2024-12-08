<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Addons;

use Elementor\Controls_Manager;
use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Traits\QueryTraits;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Counter Class
 */
class NewsTicker extends ElementorBase {
	use QueryTraits;

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->rawadd_name = __( 'News Ticker', 'raw-addons' );
		$this->rawadd_base = 'rawadd-news-ticker';
		parent::__construct( $data, $args );
	}

	public function get_script_depends() {
		return [ 'rawadd-newsticker' ];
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
			'breaking_title',
			[
				'label'   => esc_html__( 'Breaking Title', 'neeon-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Breaking', 'neeon-core' ),
			]
		);

		$this->add_control(
			'ticker_settings',
			[
				'label' => esc_html__( 'Ticker Settings', 'neeon-core' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'effect',
			[
				'label'   => esc_html__( 'Effect', 'neeon-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'slide-left'  => esc_html__( 'Slide Left', 'neeon-core' ),
					'slide-down'  => esc_html__( 'Slide Down', 'neeon-core' ),
					'slide-up'    => esc_html__( 'Slide Up', 'neeon-core' ),
					'slide-right' => esc_html__( 'Slide Right', 'neeon-core' ),
					'typography'  => esc_html__( 'Typography', 'neeon-core' ),
					'scroll'      => esc_html__( 'Scroll', 'neeon-core' ),
					'fade'        => esc_html__( 'Fade', 'neeon-core' ),
				],
				'default' => 'slide-left',
			]
		);

		$this->add_control(
			'separator_icon',
			[
				'label'            => __( 'Separator Icon', 'raw-addons' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin'             => 'inline',
				'label_block'      => false,
				'condition'        => [
					'effect' => 'scroll',
				],
			]
		);

		$this->add_control(
			'direction',
			[
				'label'   => esc_html__( 'Direction', 'neeon-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					''    => esc_html__( '-Select-', 'neeon-core' ),
					'ltr' => esc_html__( 'LTR', 'neeon-core' ),
					'rtl' => esc_html__( 'RTL', 'neeon-core' ),
				],
				'default' => '',
			]
		);

		$this->add_control(
			'position',
			[
				'label'   => esc_html__( 'Position', 'neeon-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					''             => esc_html__( 'Default', 'neeon-core' ),
					'fixed-top'    => esc_html__( 'Fixed Top', 'neeon-core' ),
					'fixed-bottom' => esc_html__( 'Fixed Bottom', 'neeon-core' ),
				],
				'default' => '',
			]
		);


		$this->add_control(
			'custom_pos_popover',
			[
				'label'        => esc_html__( 'Custom Position', 'textdomain' ),
				'type'         => \Elementor\Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'Default', 'textdomain' ),
				'label_on'     => esc_html__( 'Custom', 'textdomain' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->start_popover();


		$this->add_responsive_control(
			'left_pos',
			[
				'label'      => __( 'Left', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'top_pos',
			[
				'label'      => __( 'Top', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'right_pos',
			[
				'label'      => __( 'Top', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'bottom_pos',
			[
				'label'      => __( 'Top', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_popover();


		$this->add_control(
			'themeColor',
			[
				'type'  => Controls_Manager::COLOR,
				'label' => esc_html__( 'Theme Color', 'raw-addons' ),
			]
		);

		$this->add_control(
			'fontSize',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Font Size', 'raw-addons' ),
				'placeholder' => 16,
				'min'         => 10,
			]
		);

		$this->add_control(
			'height',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Height', 'raw-addons' ),
				'placeholder' => 20,
				'min'         => 20,
			]
		);

		$this->add_control(
			'borderWidth',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Border Width', 'raw-addons' ),
				'description' => esc_html__( 'Enter 0 for none', 'raw-addons' ),
				'placeholder' => 1,
			]
		);

		$this->add_control(
			'controls_visibility',
			[
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'label'     => esc_html__( 'Controls Visibility', 'raw-addons' ),
				'label_on'  => esc_html__( 'On', 'raw-addons' ),
				'label_off' => esc_html__( 'Off', 'raw-addons' ),
				'default'   => 'yes',
			]
		);


		$this->add_control(
			'query',
			[
				'label' => esc_html__( 'Query', 'neeon-core' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->query( $this );


		$this->end_controls_section();

		$this->breaking_title();
		$this->post_title();
		$this->newsticker_controls();
		$this->wrapper_controls();
	}

	protected function breaking_title() {
		$this->start_controls_section(
			'breaking_settings',
			[
				'label' => __( 'Breaking Title', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,

			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-breaking-news-ticker .bn-label',
			]
		);

		$this->add_responsive_control(
			'breaking_title_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);
		$this->add_responsive_control(
			'breaking_title_padding',
			[
				'label'              => __( 'padding', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'allowed_dimensions' => 'horizontal',
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'breaking_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-label' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_control(
			'breaking_title_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-label' => 'background-color: {{VALUE}} !important;',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function post_title() {
		$this->start_controls_section(
			'post_title_settings',
			[
				'label' => __( 'Post Title', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,

			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'post_title_typo',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-breaking-news-ticker .bn-news a',
			]
		);

		$this->add_control(
			'post_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-news a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'post_title_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-news a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function newsticker_controls() {
		$this->start_controls_section(
			'controls_settings',
			[
				'label' => __( 'Controls', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,

			]
		);


		$this->add_responsive_control(
			'button_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-controls' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->start_controls_tabs(
			'controls_tabs'
		);

		$this->start_controls_tab(
			'controls_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'controls_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-controls button' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'controls_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-controls button' => 'background-color: {{VALUE}};',
				],
			]
		);


		$this->end_controls_tab();

		$this->start_controls_tab(
			'controls_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'controls_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-controls button:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'controls_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-controls button:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function wrapper_controls() {
		$this->start_controls_section(
			'wrapper_settings',
			[
				'label' => __( 'Wrapper', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,

			]
		);

		$this->add_control(
			'wrapper_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'wrap_border',
				'selector' => '{{WRAPPER}} .rawadd-breaking-news-ticker',
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
		$data       = $this->get_settings();
		$args       = Fns::query_args( $data );
		$query      = new \WP_Query( $args );
		$ticker_obj = [
			'position'    => $data['position'] ?? '',
			'direction'   => $data['direction'] ?? '',
			'effect'      => $data['effect'] ?? '',
			'themeColor'  => $data['themeColor'] ?? '',
			'borderWidth' => $data['borderWidth'] ?? '',
		];

		if ( $data['height'] > 20 ) {
			$ticker_obj['height'] = $data['height'];
		}

		if ( $data['fontSize'] > 10 ) {
			$ticker_obj['fontSize'] = $data['fontSize'];
		}

		$data['ticker_obj'] = $ticker_obj;
		$data['query']      = $query;

		Fns::get_template( "elementor/news-ticker/style-1", $data );
	}

}