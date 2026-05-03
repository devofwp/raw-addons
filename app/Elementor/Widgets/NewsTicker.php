<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Controls_Manager;
use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Abstracts\ElementorBase;
use TLPFoodMenu\Traits\QueryTraits;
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
		$this->foodmenu_name = __( 'News Ticker', 'tlp-food-menu' );
		$this->foodmenu_base = 'foodmenu-news-ticker';
		parent::__construct( $data, $args );
	}

	public function get_script_depends() {
		return [ 'foodmenu-newsticker' ];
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
				'label' => esc_html__( 'General', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'type'         => 'tlp-food-menu-image-select',
				'label'        => esc_html__( 'Choose Layout', 'tlp-food-menu' ),
				'description'  => esc_html__( 'Choose layout', 'tlp-food-menu' ),
				'options'      => [
					'1' => [
						'title' => esc_html__( 'Layout 1', 'tlp-food-menu' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-1.svg' ) ),
					],
					'2' => [
						'title'  => esc_html__( 'Layout 2', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-2.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'3' => [
						'title'  => esc_html__( 'Layout 3', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-3.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'4' => [
						'title'  => esc_html__( 'Layout 4', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-4.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'5' => [
						'title'  => esc_html__( 'Layout 5', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-5.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'6' => [
						'title'  => esc_html__( 'Layout 6', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-6.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'7' => [
						'title'  => esc_html__( 'Layout 7', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-7.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'8' => [
						'title'  => esc_html__( 'Layout 8', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-7.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
				],
				'classes'      => 'tlp-food-menu-col-2',
				'default'      => '1',
				'prefix_class' => 'ticker-style-',
				'render_type'  => 'template',
			]
		);

		$this->add_control(
			'breaking_title',
			[
				'label'   => esc_html__( 'Breaking Title', 'tlp-food-menu' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Breaking News', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'ticker_settings',
			[
				'label' => esc_html__( 'Ticker Settings', 'tlp-food-menu' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'effect',
			[
				'label'   => esc_html__( 'Effect', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'slide-left'  => esc_html__( 'Slide Left', 'tlp-food-menu' ),
					'slide-down'  => esc_html__( 'Slide Down', 'tlp-food-menu' ),
					'slide-up'    => esc_html__( 'Slide Up', 'tlp-food-menu' ),
					'slide-right' => esc_html__( 'Slide Right', 'tlp-food-menu' ),
					'typography'  => esc_html__( 'Typography', 'tlp-food-menu' ),
					'scroll'      => esc_html__( 'Scroll', 'tlp-food-menu' ),
					'fade'        => esc_html__( 'Fade', 'tlp-food-menu' ),
				],
				'default' => 'slide-left',
			]
		);

		$this->add_control(
			'position',
			[
				'label'   => esc_html__( 'Position', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					''             => esc_html__( 'Default', 'tlp-food-menu' ),
					'fixed-top'    => esc_html__( 'Fixed Top', 'tlp-food-menu' ),
					'fixed-bottom' => esc_html__( 'Fixed Bottom', 'tlp-food-menu' ),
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
				'condition'    => [
					'position' => [ 'fixed-top', 'fixed-bottom' ]
				]
			]
		);

		$this->start_popover();


		$this->add_responsive_control(
			'left_pos',
			[
				'label'      => __( 'Left', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'top_pos',
			[
				'label'      => __( 'Top', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'right_pos',
			[
				'label'      => __( 'Right', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'bottom_pos',
			[
				'label'      => __( 'Bottom', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_popover();


		$this->add_control(
			'height',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Height', 'tlp-food-menu' ),
				'placeholder' => 20,
				'min'         => 16,
				'render_type' => 'template',
				'selectors'   => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker' => 'height: {{VALUE}}px;',
				]
			]
		);

		$this->add_control(
			'controls_visibility',
			[
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'label'     => esc_html__( 'Controls Button Visibility', 'tlp-food-menu' ),
				'label_on'  => esc_html__( 'On', 'tlp-food-menu' ),
				'label_off' => esc_html__( 'Off', 'tlp-food-menu' ),
				'default'   => 'yes',
			]
		);

		$this->add_control(
			'pause_visibility',
			[
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'label'     => esc_html__( 'Pause Button Visibility', 'tlp-food-menu' ),
				'label_on'  => esc_html__( 'On', 'tlp-food-menu' ),
				'label_off' => esc_html__( 'Off', 'tlp-food-menu' ),
				'default'   => 'yes',
				'condition' => [
					'controls_visibility' => 'yes',
				]
			]
		);

		$this->add_control(
		    'ticker_primary_color',
		    [
		        'type'      => Controls_Manager::COLOR,
		        'label'     => esc_html__( 'Primary Color', 'tlp-food-menu' ),
		        'selectors' => [
		            'body {{WRAPPER}} .foodmenu-breaking-news-ticker' => '--ticker-primary-color: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_control(
		    'ticker_secondary_color',
		    [
		        'type'      => Controls_Manager::COLOR,
		        'label'     => esc_html__( 'Secondary Color', 'tlp-food-menu' ),
		        'selectors' => [
		            'body {{WRAPPER}} .foodmenu-breaking-news-ticker' => '--ticker-secondary-color: {{VALUE}};',
		        ],
		    ]
		);

		$this->end_controls_section();
	}

	protected function breaking_title() {
		$this->start_controls_section(
			'breaking_settings',
			[
				'label' => __( 'Breaking Title', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-label',
			]
		);

		$this->add_responsive_control(
			'breaking_title_radius',
			[
				'label'      => __( 'Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);
		$this->add_responsive_control(
			'breaking_title_padding',
			[
				'label'              => __( 'padding', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'allowed_dimensions' => 'horizontal',
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'breaking_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-label' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_control(
			'breaking_title_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-label' => 'background-color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_responsive_control(
			'breaking_title_tune',
			[
				'label'      => __( 'Title Offset Y', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 10,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-label' => 'transform: translateY({{SIZE}}px);',
				],
			]
		);

		$this->add_control(
			'breaking_title_icon_heading',
			[
				'type'  => Controls_Manager::HEADING,
				'label' => esc_html__( 'Icon Settings', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'breaking_icon',
			[
				'label'            => __( 'Breaking Icon', 'tlp-food-menu' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin'             => 'inline',
				'label_block'      => false,
				'default'          => [
					'value'   => 'fas fa-bolt',
					'library' => 'fa-solid',
				],
			]
		);

		$this->add_control(
			'breaking_icon_post',
			[
				'label'     => __( 'Icon Position', 'tlp-food-menu' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'left',
				'options'   => [
					'left'  => esc_html__( 'Left', 'tlp-food-menu' ),
					'right' => esc_html__( 'Right', 'tlp-food-menu' ),
					'both'  => esc_html__( 'Both', 'tlp-food-menu' ),
				],
				'condition' => [
					'breaking_icon[value]!' => '',
				]
			]
		);

		$this->add_control(
			'breaking_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-label .elementor-icon' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'breaking_icon[value]!' => '',
				]
			]
		);

		$this->add_responsive_control(
			'breaking_icon_size',
			[
				'label'      => __( 'Icon Size', 'tlp-food-menu' ),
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
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-label .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'breaking_icon[value]!' => '',
				]
			]
		);

		$this->add_responsive_control(
			'breaking_icon_tune',
			[
				'label'      => __( 'Icon Offset Y', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 10,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-label .elementor-icon' => 'transform: translateY({{SIZE}}px);',
				],
				'condition'  => [
					'breaking_icon[value]!' => '',
				]
			]
		);


		$this->end_controls_section();
	}

	protected function post_title() {
		$this->start_controls_section(
			'post_title_settings',
			[
				'label' => __( 'Post Title', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,

			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'post_title_typo',
				'label'    => esc_html__( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-news a',
			]
		);

		$this->add_control(
			'post_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-news a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'post_title_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color:hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-news a:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'post_title_tune',
			[
				'label'      => __( 'Title Offset Y', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 10,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-news a' => 'transform: translateY({{SIZE}}px);',
				],
			]
		);
		$this->add_control(
			'post_title_icon_heading',
			[
				'type'  => Controls_Manager::HEADING,
				'label' => esc_html__( 'Icon Settings', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'post_title_icon',
			[
				'label'            => __( 'Post Title Icon', 'tlp-food-menu' ),
				'type'             => Controls_Manager::ICONS,
				'skin'             => 'inline',
				'label_block'      => false,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'far fa-dot-circle',
					'library' => 'fa-regular',
				],
			]
		);

		$this->add_control(
			'post_title_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-news .elementor-icon' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'post_title_icon[value]!' => '',
				]
			]
		);

		$this->add_responsive_control(
			'post_title_size',
			[
				'label'      => __( 'Icon Size', 'tlp-food-menu' ),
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
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-news .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'post_title_icon[value]!' => '',
				]
			]
		);

		$this->add_responsive_control(
			'title_icon_tune',
			[
				'label'      => __( 'Icon Offset Y', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 10,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-news .elementor-icon' => 'transform: translateY({{SIZE}}px);',
				],
				'condition'  => [
					'post_title_icon[value]!' => '',
				]
			]
		);


		$this->add_control(
			'title_spacing',
			[
				'label'              => __( 'Icon Spacing', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-news .elementor-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'horizontal',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Controls
	 *
	 * @return void
	 */
	protected function newsticker_controls() {
		$this->start_controls_section(
			'controls_settings',
			[
				'label' => __( 'Controls', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_responsive_control(
			'Controls_wrap_radius',
			[
				'label'      => __( 'Controls Wrapper Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'button_radius',
			[
				'label'      => __( 'Controls Button Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'button_width',
			[
				'label'      => __( 'Button Width', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 10,
						'max'  => 80,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls button' => 'width:{{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'button_height',
			[
				'label'      => __( 'Button Height', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 1,
						'max'  => 60,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls button' => 'height:{{SIZE}}{{UNIT}};max-height:100%;',
				],
			]
		);

		$this->add_responsive_control(
			'btn_wrapper_position',
			[
				'label'      => __( 'Button Horizontal Position', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 200,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls' => '--raadd-ticker-pos:{{SIZE}}{{UNIT}};',
				],
			]
		);


		$this->add_responsive_control(
			'button_gap',
			[
				'label'      => __( 'Button Gap', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 30,
						'step' => 0.5,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls' => 'gap:{{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs(
			'controls_tabs'
		);

		$this->start_controls_tab(
			'controls_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'controls_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls button' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'controls_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls button' => 'background-color: {{VALUE}};',
				],
			]
		);


		$this->end_controls_tab();

		$this->start_controls_tab(
			'controls_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'controls_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color:hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls button:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'controls_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color:hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker .ticker-controls button:hover' => 'background-color: {{VALUE}};',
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
				'label' => __( 'Wrapper', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,

			]
		);

		$this->add_control(
			'wrapper_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-breaking-news-ticker' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'wrap_border',
				'selector' => '{{WRAPPER}} .foodmenu-breaking-news-ticker',
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => __( 'Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'body {{WRAPPER}} .foodmenu-breaking-news-ticker' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
			'breaking_icon_post'  => $data['breaking_icon_post'],
		];

		$height_calculation = 40;
		if ( ! empty( $data['height'] ) && $data['height'] > 20 ) {
			$height_calculation = $data['height'];
		} elseif ( '1' == $layout ) {
			$height_calculation = 30;
		}  elseif ( '8' == $layout ) {
			$height_calculation = 60;
		}
		$ticker_obj = [
			'position'  => $data['position'] ?? '',
			'direction' => is_rtl() ? 'rtl' : 'ltr',
			'effect'    => $data['effect'] ?? '',
			'height'    => intval( $height_calculation )
		];

		$sendData['ticker_obj'] = $ticker_obj;
		$sendData['query']      = $query;

		Fns::get_template( "elementor/news-ticker/style-1", $sendData );
	}

}