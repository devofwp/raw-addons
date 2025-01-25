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
		$this->general_settings();
		$this->query( $this );
		$this->breaking_title();
		$this->post_title();
		$this->newsticker_controls();
		$this->wrapper_controls();
	}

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
				'type'         => 'raw-addons-image-select',
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose layout', 'raw-addons' ),
				'options'      => [
					'1' => [
						'title' => esc_html__( 'Layout 1', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/newsticker-1.svg' ) ),
					],
					'2' => [
						'title'  => esc_html__( 'Layout 2', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/newsticker-2.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],
					'3' => [
						'title'  => esc_html__( 'Layout 3', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/newsticker-2.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],
					'4' => [
						'title'  => esc_html__( 'Layout 4', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/newsticker-1.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],
				],
				'classes'      => 'raw-addons-col-2',
				'default'      => '1',
				'prefix_class' => 'style-',
				'render_type'  => 'template',
			]
		);

		$this->add_control(
			'breaking_title',
			[
				'label'   => esc_html__( 'Breaking Title', 'neeon-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Breaking News', 'neeon-core' ),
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
				'condition' => [
					'position' => ['fixed-top', 'fixed-bottom']
				]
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
				'label'      => __( 'Right', 'raw-addons' ),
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
				'label'      => __( 'Bottom', 'raw-addons' ),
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
			'height',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Height', 'raw-addons' ),
				'placeholder' => 20,
				'min'         => 16,
				'selectors'   => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker' => 'height: {{VALUE}}px;',
				]
			]
		);

		$this->add_control(
			'controls_visibility',
			[
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'label'     => esc_html__( 'Controls Button Visibility', 'raw-addons' ),
				'label_on'  => esc_html__( 'On', 'raw-addons' ),
				'label_off' => esc_html__( 'Off', 'raw-addons' ),
				'default'   => 'yes',
			]
		);

		$this->add_control(
			'pause_visibility',
			[
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'label'     => esc_html__( 'Pause Button Visibility', 'raw-addons' ),
				'label_on'  => esc_html__( 'On', 'raw-addons' ),
				'label_off' => esc_html__( 'Off', 'raw-addons' ),
				'default'   => 'yes',
				'condition' => [
					'controls_visibility' => 'yes',
				]
			]
		);
		$this->end_controls_section();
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


		$this->add_control(
			'breaking_title_icon_heading',
			[
				'type'  => Controls_Manager::HEADING,
				'label' => esc_html__( 'Icon Settings', 'raw-addons' ),
			]
		);

		$this->add_control(
			'breaking_icon',
			[
				'label'            => __( 'Breaking Icon', 'raw-addons' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin'             => 'inline',
				'label_block'      => false,
			]
		);

		$this->add_control(
			'breaking_icon_post',
			[
				'label'        => __( 'Icon Position', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'left',
				'options'      => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
					'both'  => esc_html__( 'Both', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'breaking_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-label .elementor-icon' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_responsive_control(
			'breaking_icon_size',
			[
				'label'      => __( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 5,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-label .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'breaking_tune',
			[
				'label'      => __( 'Icon Offset Y', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => -10,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-label .elementor-icon' => 'transform: translateY({{SIZE}}px);',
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

		$this->add_control(
			'post_title_icon_heading',
			[
				'type'  => Controls_Manager::HEADING,
				'label' => esc_html__( 'Icon Settings', 'raw-addons' ),
			]
		);

		$this->add_control(
			'post_title_icon',
			[
				'label'            => __( 'Post Title Icon', 'raw-addons' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin'             => 'inline',
				'label_block'      => false,
			]
		);

		$this->add_control(
			'post_title_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-news .elementor-icon' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_responsive_control(
			'post_title_size',
			[
				'label'      => __( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 5,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-breaking-news-ticker .bn-news .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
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
		$data     = $this->get_settings();
		$args     = Fns::query_args( $data );
		$query    = new \WP_Query( $args );
		$layout   = $data['layout'] ?? '1';
		$sendData = [
			'breaking_title'      => $data['breaking_title'],
			'breaking_icon'       => $data['breaking_icon'],
			'post_title_icon'     => $data['post_title_icon'],
			'controls_visibility' => $data['controls_visibility'],
			'pause_visibility'    => $data['pause_visibility'],
			'breaking_icon_post'    => $data['breaking_icon_post'],
		];

		$ticker_obj = [
			'position'  => $data['position'] ?? '',
			'direction' => $data['direction'] ?? '',
			'effect'    => $data['effect'] ?? '',
			'height'    => $data['height'] > 20 ? $data['height'] : 30
		];

		$sendData['ticker_obj'] = $ticker_obj;
		$sendData['query']      = $query;

		Fns::get_template( "elementor/news-ticker/style-1", $sendData );
	}

}