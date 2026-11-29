<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Traits\QueryTraits;
use Elementor\Group_Control_Typography;
use RawAddons\Elementor\LayoutChoice;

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
		$this->raw_addons_name = __( 'News Ticker', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-news-ticker';
		$this->raw_addons_icon = 'lucide-newspaper';
		parent::__construct( $data, $args );
	}

	public function get_script_depends() {
		return [ 'raw-addons-main' ];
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
			LayoutChoice::args(
				[
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose a layout for the ticker bar.', 'raw-addons' ),
				'options'      => [
					'1' => [
						'title' => esc_html__( 'Layout 1', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-1.svg' ) ),
					],
					'2' => [
						'title'  => esc_html__( 'Layout 2', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-2.svg' ) ),
					],
					'3' => [
						'title'  => esc_html__( 'Layout 3', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-3.svg' ) ),
					],
					'4' => [
						'title'  => esc_html__( 'Layout 4', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-4.svg' ) ),
					],
					'5' => [
						'title'  => esc_html__( 'Layout 5', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-5.svg' ) ),
					],
					'6' => [
						'title'  => esc_html__( 'Layout 6', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-6.svg' ) ),
					],
					'7' => [
						'title'  => esc_html__( 'Layout 7', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-7.svg' ) ),
					],
					'8' => [
						'title'  => esc_html__( 'Layout 8', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/ticker/newsticker-7.svg' ) ),
					],
				],
				'classes'      => 'raw-addons-col-2',
				'default'      => '1',
				'prefix_class' => 'ticker-style-',
				'render_type'  => 'template',
			]
			)
		);

		$this->add_control(
			'breaking_title',
			[
				'label'       => esc_html__( 'Breaking Title', 'raw-addons' ),
				'description' => esc_html__( 'Label at the start of the bar. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Breaking News', 'raw-addons' ),
			]
		);

		$this->add_control(
			'ticker_settings',
			[
				'label' => esc_html__( 'Ticker Settings', 'raw-addons' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'effect',
			[
				'label'       => esc_html__( 'Effect', 'raw-addons' ),
				'description' => esc_html__( 'How headlines change. Slide effects move in the named direction; Typography types each title; Scroll runs all headlines across the bar.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options' => [
					'slide-left'  => esc_html__( 'Slide Left', 'raw-addons' ),
					'slide-down'  => esc_html__( 'Slide Down', 'raw-addons' ),
					'slide-up'    => esc_html__( 'Slide Up', 'raw-addons' ),
					'slide-right' => esc_html__( 'Slide Right', 'raw-addons' ),
					'typography'  => esc_html__( 'Typography', 'raw-addons' ),
					'scroll'      => esc_html__( 'Scroll', 'raw-addons' ),
					'fade'        => esc_html__( 'Fade', 'raw-addons' ),
				],
				'default' => 'slide-left',
			]
		);

		$this->add_control(
			'position',
			[
				'label'       => esc_html__( 'Position', 'raw-addons' ),
				'description' => esc_html__( 'Fixed Top/Bottom pins the bar to the browser window on the live page. The editor keeps it in place so you can still edit it.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options' => [
					''             => esc_html__( 'Default', 'raw-addons' ),
					'fixed-top'    => esc_html__( 'Fixed Top', 'raw-addons' ),
					'fixed-bottom' => esc_html__( 'Fixed Bottom', 'raw-addons' ),
				],
				'default' => '',
			]
		);


		$this->add_control(
			'custom_pos_popover',
			[
				'label'        => esc_html__( 'Custom Position', 'raw-addons' ),
				'description'  => esc_html__( 'Offsets of the fixed bar from the window edges, in %. Applied on the live page only.', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'Default', 'raw-addons' ),
				'label_on'     => esc_html__( 'Custom', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker.bn-fixed-top, {{WRAPPER}} .raw-addons-breaking-news-ticker.bn-fixed-bottom' => 'left: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker.bn-fixed-top, {{WRAPPER}} .raw-addons-breaking-news-ticker.bn-fixed-bottom' => 'top: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker.bn-fixed-top, {{WRAPPER}} .raw-addons-breaking-news-ticker.bn-fixed-bottom' => 'right: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker.bn-fixed-top, {{WRAPPER}} .raw-addons-breaking-news-ticker.bn-fixed-bottom' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_popover();


		$this->add_control(
			'height',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Height', 'raw-addons' ),
				'description' => esc_html__( 'Bar height in pixels. 20 or less uses the layout’s own height.', 'raw-addons' ),
				'placeholder' => 20,
				'min'         => 16,
				'render_type' => 'template',
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker' => 'height: {{VALUE}}px;',
				]
			]
		);

		$this->add_control(
			'controls_visibility',
			[
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__( 'Controls Button Visibility', 'raw-addons' ),
				'description' => esc_html__( 'Shows the previous, next and pause buttons on the bar.', 'raw-addons' ),
				'label_on'    => esc_html__( 'On', 'raw-addons' ),
				'label_off'   => esc_html__( 'Off', 'raw-addons' ),
				'default'     => 'yes',
			]
		);

		$this->add_control(
			'pause_visibility',
			[
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__( 'Pause Button Visibility', 'raw-addons' ),
				'description' => esc_html__( 'Shows a button that pauses and resumes the ticker.', 'raw-addons' ),
				'label_on'    => esc_html__( 'On', 'raw-addons' ),
				'label_off'   => esc_html__( 'Off', 'raw-addons' ),
				'default'     => 'yes',
				'condition'   => [
					'controls_visibility' => 'yes',
				]
			]
		);

		$this->add_control(
		    'ticker_primary_color',
		    [
		        'type'      => Controls_Manager::COLOR,
		        'label'     => esc_html__( 'Primary Color', 'raw-addons' ),
		        'selectors' => [
		            'body {{WRAPPER}} .raw-addons-breaking-news-ticker' => '--ticker-primary-color: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_control(
		    'ticker_secondary_color',
		    [
		        'type'      => Controls_Manager::COLOR,
		        'label'     => esc_html__( 'Secondary Color', 'raw-addons' ),
		        'selectors' => [
		            'body {{WRAPPER}} .raw-addons-breaking-news-ticker' => '--ticker-secondary-color: {{VALUE}};',
		        ],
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
				'selector' => '{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-label',
			]
		);

		$this->add_responsive_control(
			'breaking_title_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'breaking_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-label' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_control(
			'breaking_title_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-label' => 'background-color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_responsive_control(
			'breaking_title_tune',
			[
				'label'       => __( 'Title Offset Y', 'raw-addons' ),
				'description' => esc_html__( 'Nudges the label up or down to line it up with the bar.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => - 10,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-label' => 'transform: translateY({{SIZE}}px);',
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
				'description'      => esc_html__( 'Shown beside the breaking title. Leave empty for no icon.', 'raw-addons' ),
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
				'label'       => __( 'Icon Position', 'raw-addons' ),
				'description' => esc_html__( 'Show the icon before, after or on both sides of the title.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'left',
				'options'     => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
					'both'  => esc_html__( 'Both', 'raw-addons' ),
				],
				'condition'   => [
					'breaking_icon[value]!' => '',
				]
			]
		);

		$this->add_control(
			'breaking_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-label .elementor-icon' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'breaking_icon[value]!' => '',
				]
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-label .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'breaking_icon[value]!' => '',
				]
			]
		);

		$this->add_responsive_control(
			'breaking_icon_tune',
			[
				'label'       => __( 'Icon Offset Y', 'raw-addons' ),
				'description' => esc_html__( 'Nudges the label icon up or down.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => - 10,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-label .elementor-icon' => 'transform: translateY({{SIZE}}px);',
				],
				'condition'   => [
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
				'label' => __( 'Post Title', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,

			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'post_title_typo',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-news a',
			]
		);

		$this->add_control(
			'post_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-news a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'post_title_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-news a:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'post_title_tune',
			[
				'label'       => __( 'Title Offset Y', 'raw-addons' ),
				'description' => esc_html__( 'Nudges the post titles up or down.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => - 10,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-news a' => 'transform: translateY({{SIZE}}px);',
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
				'description'      => esc_html__( 'Shown before every post title. Leave empty for no icon.', 'raw-addons' ),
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
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-news .elementor-icon' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'post_title_icon[value]!' => '',
				]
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-news .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'post_title_icon[value]!' => '',
				]
			]
		);

		$this->add_responsive_control(
			'title_icon_tune',
			[
				'label'       => __( 'Icon Offset Y', 'raw-addons' ),
				'description' => esc_html__( 'Nudges the post title icon up or down.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => - 10,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-news .elementor-icon' => 'transform: translateY({{SIZE}}px);',
				],
				'condition'   => [
					'post_title_icon[value]!' => '',
				]
			]
		);


		$this->add_control(
			'title_spacing',
			[
				'label'              => __( 'Icon Spacing', 'raw-addons' ),
				'description'        => esc_html__( 'Space on the left and right of each post title icon.', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-news .elementor-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'label' => __( 'Controls', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_responsive_control(
			'Controls_wrap_radius',
			[
				'label'      => __( 'Controls Wrapper Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'button_radius',
			[
				'label'      => __( 'Controls Button Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'button_width',
			[
				'label'      => __( 'Button Width', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls button' => 'width:{{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'button_height',
			[
				'label'      => __( 'Button Height', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls button' => 'height:{{SIZE}}{{UNIT}};max-height:100%;',
				],
			]
		);

		$this->add_responsive_control(
			'btn_wrapper_position',
			[
				'label'      => __( 'Button Horizontal Position', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls' => '--raw-addons-ticker-pos:{{SIZE}}{{UNIT}};',
				],
			]
		);


		$this->add_responsive_control(
			'button_gap',
			[
				'label'      => __( 'Button Gap', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls' => 'gap:{{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls button' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'controls_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls button' => 'background-color: {{VALUE}};',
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls button:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'controls_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-breaking-news-ticker .ticker-controls button:hover' => 'background-color: {{VALUE}};',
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
					'{{WRAPPER}} .raw-addons-breaking-news-ticker' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'wrap_border',
				'selector' => '{{WRAPPER}} .raw-addons-breaking-news-ticker',
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'body {{WRAPPER}} .raw-addons-breaking-news-ticker' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
		// Fixed Top/Bottom pin the bar to the window — only on the live page,
		// never inside the editor canvas where it would cover the page.
		$sendData['fixed_class'] = '';
		if ( in_array( $ticker_obj['position'], [ 'fixed-top', 'fixed-bottom' ], true )
			&& ! \Elementor\Plugin::$instance->editor->is_edit_mode()
			&& ! \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
			$sendData['fixed_class'] = 'bn-' . $ticker_obj['position'];
		}
		$sendData['query']      = $query;

		Fns::get_template( "elementor/news-ticker/style-1", $sendData );
	}

}