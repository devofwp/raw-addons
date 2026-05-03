<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PricingTable Class
 */
class PricingTable extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_name = esc_html__( 'Pricing Table', 'tlp-food-menu' );
		$this->foodmenu_base = 'foodmenu-pricing-table';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->pricing_table();
		$this->title_settings();
		$this->sub_title_settings();
		$this->price_settings();
		$this->featured_settings();
		$this->feature_list_settings();
		$this->icon_settings();
		$this->button_settings();
		$this->box_settings();
		$this->common_settings();
	}


	/**
	 * Pricing Table
	 *
	 * @return void
	 */
	protected function pricing_table() {
		$this->start_controls_section(
			'foodmenu_pricing_table',
			[
				'label' => esc_html__( 'Pricing Table Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'type'         => 'tlp-food-menu-image-select',
				'label'        => esc_html__( 'Layout', 'tlp-food-menu' ),
				'options'      => [
					'style-1' => [
						'title' => esc_html__( 'Layout 1', 'tlp-food-menu' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/pricing-table-1.svg' ) ),
					],
					/*'style-2' => [
						'title' => esc_html__( 'Layout 2', 'tlp-food-menu' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/pricing-table-1.svg' ) ),
					],
					'style-3' => [
						'title' => esc_html__( 'Layout 3', 'tlp-food-menu' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/pricing-table-1.svg' ) ),
					],*/
				],
				'default'      => 'style-1',
				'prefix_class' => '',
				'render_type'  => 'template',
			]
		);

		$this->add_control(
			'presets',
			[
				'label'       => esc_html__( 'Presets', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'description' => esc_html__( 'You can add multiple presets for a layout.', 'tlp-food-menu' ),
				'options'     => [
					'preset-1' => __( 'Odd-event List', 'tlp-food-menu' ),
					'preset-2' => __( 'Circle Icon', 'tlp-food-menu' ),
					'preset-3' => __( 'Header BG', 'tlp-food-menu' ),
					'preset-4' => __( 'Center header', 'tlp-food-menu' ),
					'preset-5' => __( 'Center Content', 'tlp-food-menu' ),
					'preset-6' => __( 'Background', 'tlp-food-menu' ),
					'preset-7' => __( 'Add Shadow', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_control(
			'pricing_icon',
			[
				'label'            => __( 'Choose Icon', 'tlp-food-menu' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'far fa-paper-plane',
					'library' => 'fa-regular',
				],
			]
		);

		$this->add_control(
			'title',
			[
				'label'   => esc_html__( 'Title', 'tlp-food-menu' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Standard',
			]
		);

		$this->add_control(
			'enable_badge',
			[
				'label'        => __( 'Enable Badge?', 'tlp-food-menu' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'tlp-food-menu' ),
				'label_off'    => __( 'No', 'tlp-food-menu' ),
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$this->add_control(
			'badge_style',
			[
				'label'        => esc_html__( 'Badge Style', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => '4',
				'options'      => [
					'1' => __( 'Vertical top left', 'tlp-food-menu' ),
					'2' => __( 'Vertical top right', 'tlp-food-menu' ),
					'3' => __( '45deg left top', 'tlp-food-menu' ),
					'4' => __( '45deg right top', 'tlp-food-menu' ),
					'5' => __( 'Top Center', 'tlp-food-menu' ),

				],
				'prefix_class' => 'badge-style-',
				'render_type'  => 'template',
			]
		);

		$this->add_control(
			'featured_text',
			[
				'label'       => esc_html__( 'Featured Text', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Featured',
				'label_block' => false,
				'condition'   => [
					'is_featured' => 'is-featured',
				],
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'   => esc_html__( 'Subtitle', 'tlp-food-menu' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Manage and streamline operations acr osers multiple locations wenels',
				'rows'    => 3,
			]
		);

		$this->add_control(
			'currency_symbol',
			[
				'label'       => esc_html__( 'Currency Symbol', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '$',
				'label_block' => false,
			]
		);

		$this->add_control(
			'price',
			[
				'label'       => esc_html__( 'Price', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '29.00',
				'label_block' => false,
			]
		);

		$this->add_control(
			'period',
			[
				'label'       => esc_html__( 'Period', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '/ billed per month',
				'label_block' => false,
			]
		);

		// Features
		$repeater = new Repeater();

		$repeater->add_control(
			'faature_title',
			[
				'label'       => __( 'Feature Title', 'tlp-food-menu' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'List Title', 'tlp-food-menu' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'feature_info',
			[
				'label'       => __( 'Infor Tooltip', 'tlp-food-menu' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'list_icon',
			[
				'label'            => __( 'Choose Icon', 'tlp-food-menu' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'fas fa-check-circle',
					'library' => 'fa-solid',
				],
				'skin'             => 'inline',
			]
		);

		$repeater->add_control(
			'list_icon_color',
			[
				'label'     => __( 'Icon Color', 'tlp-food-menu' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .feature-lists {{CURRENT_ITEM}} i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .foodmenu-pricing-box .feature-lists {{CURRENT_ITEM}} svg path' => 'fill: {{VALUE}}',
				],
			]
		);

		$repeater->add_control(
			'list_title_color',
			[
				'label'     => __( 'Title Color', 'tlp-food-menu' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .feature-lists {{CURRENT_ITEM}} .list-item' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'faature_list_title',
			[
				'label'       => __( 'Feature List Title', 'tlp-food-menu' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'Features', 'tlp-food-menu' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'list',
			[
				'label'       => __( 'Feature List', 'tlp-food-menu' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'faature_title' => __( 'Sync between pages', 'tlp-food-menu' ),
						'list_icon'     => 'fas fa-check-circle',
					],
					[
						'faature_title' => __( 'Powerful database store', 'tlp-food-menu' ),
						'list_icon'     => 'fas fa-check-circle',
					],
					[
						'faature_title' => __( 'Free / Pro Ads', 'tlp-food-menu' ),
						'list_icon'     => 'fas fa-check-circle',
					],
					[
						'faature_title' => __( 'Unlimited guests', 'tlp-food-menu' ),
						'list_icon'     => 'fas fa-check-circle',
					],
					[
						'faature_title' => __( 'Version history', 'tlp-food-menu' ),
						'list_icon'     => 'fas fa-check-circle',
					],
				],
				'title_field' => '{{{ faature_title }}}',
			]
		);

		$this->add_control(
			'btn_text',
			[
				'label'       => esc_html__( 'Button Text', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Get Started',
				'label_block' => false,
			]
		);

		$this->add_control(
			'info',
			[
				'label'       => esc_html__( 'Bottom Information', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '*It is a long established fact that a reader will be distracted by the readable',
				'label_block' => false,
			]
		);

		$this->add_control(
			'link',
			[
				'label'         => __( 'Link', 'tlp-food-menu' ),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'tlp-food-menu' ),
				'show_external' => true,
				'default'       => [
					'url'         => '#',
					'is_external' => false,
					'nofollow'    => false,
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
		$this->start_controls_section(
			'title_settings',
			[
				'label' => esc_html__( 'Title Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .plan-name',
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1' => esc_html__( 'H1', 'tlp-food-menu' ),
					'h2' => esc_html__( 'H2', 'tlp-food-menu' ),
					'h3' => esc_html__( 'H3', 'tlp-food-menu' ),
					'h4' => esc_html__( 'H4', 'tlp-food-menu' ),
					'h5' => esc_html__( 'H5', 'tlp-food-menu' ),
					'h6' => esc_html__( 'H6', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_responsive_control(
			'title_spacing',
			[
				'label'      => __( 'Title Spacing', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'default'    => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .plan-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->start_controls_tabs(
			'title_style_tabs'
		);

		$this->start_controls_tab(
			'title_style_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .plan-name' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'title_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Hover Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box:hover .plan-name' => 'color: {{VALUE}}',

				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Sub Title Settings
	 *
	 * @return void
	 */
	protected function sub_title_settings() {
		$this->start_controls_section(
			'sub_title_settings',
			[
				'label' => esc_html__( 'Sub Title Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => esc_html__( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .subtitle',
			]
		);

		$this->add_responsive_control(
			'subtitle_list_spacing',
			[
				'label'      => __( 'Spacing', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'default'    => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Sub Title Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .subtitle' => 'color: {{VALUE}}',

				],
			]
		);

		$this->end_controls_section();
	}


	/**
	 * Price Settings
	 *
	 * @return void
	 */
	protected function price_settings() {
		$this->start_controls_section(
			'price_settings',
			[
				'label' => esc_html__( 'Price Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'pricing_heading',
			[
				'label' => __( 'Pricing Options', 'tlp-food-menu' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
				// 'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'currency_typography',
				'label'    => esc_html__( 'Currency Symbol Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .price-wrap .currency',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'price_typography',
				'label'    => esc_html__( 'Price Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .price-wrap .price',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'period_typography',
				'label'    => esc_html__( 'Period Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .price-wrap .period',
			]
		);

		$this->add_control(
			'price_symbol_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Currency Symbol Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .price-wrap .currency' => 'color: {{VALUE}}',

				],
			]
		);

		$this->add_control(
			'price_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Price Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .price-wrap .price' => 'color: {{VALUE}}',

				],
			]
		);

		$this->add_control(
			'period_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Period Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .price-wrap .period' => 'color: {{VALUE}}',

				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Featured Settings
	 *
	 * @return void
	 */
	protected function featured_settings() {
		$this->start_controls_section(
			'featured_settings',
			[
				'label'     => esc_html__( 'Feature Badge Settings', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'is_featured' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'is_featured_typography',
				'label'    => esc_html__( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .featured-badge',
			]
		);

		$this->add_control(
			'is_featured_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .featured-badge' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'is_featured_bg_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .featured-badge' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Feature List Settings
	 *
	 * @return void
	 */
	protected function feature_list_settings() {
		$this->start_controls_section(
			'feature_list_settings',
			[
				'label' => esc_html__( 'Feature List Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'feature_list_typography',
				'label'    => esc_html__( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .feature-lists',
			]
		);

		$this->add_responsive_control(
			'feature_icon_size',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Size', 'tlp-food-menu' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .feature-lists ul .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'border_enable',
			[
				'label'        => esc_html__( 'Enable Border', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'prefix_class' => 'list-border-',
				'render-type'  => 'template',
			]
		);

		$this->add_responsive_control(
			'feature_list_spacing',
			[
				'label'              => __( 'Spacing', 'tlp-food-menu' ),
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
					'{{WRAPPER}} .foodmenu-pricing-box .feature-lists' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->start_controls_tabs(
			'feature_list_style_tabs'
		);

		$this->start_controls_tab(
			'feature_list_style_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'feature_list_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors'   => [
					'{{WRAPPER}} .foodmenu-pricing-box .list-item' => 'color: {{VALUE}}',
				],
				'description' => esc_html__( 'This color will work if you don\'t set color from the list', 'tlp-food-menu' ),
			]
		);
		$this->add_control(
			'feature_list_border',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Border Bottom Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box' => '--pricing-list-border: {{VALUE}};',
				],
				'condition' => [ 'border_enable' => 'yes' ],
			]
		);

		$this->add_control(
			'feature_icon_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'List Icon Color', 'tlp-food-menu' ),
				'selectors'   => [
					'{{WRAPPER}} .foodmenu-pricing-box .feature-lists i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .foodmenu-pricing-box .feature-lists svg path' => 'fill: {{VALUE}}',
				],
				'description' => esc_html__( 'This color will work if you don\'t set color from the list', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'feature_icon_bg_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'List Icon BG Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .feature-lists .elementor-icon' => 'background-color: {{VALUE}}; padding: 5px;border-radius:50%;',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'feature_list_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'feature_list_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color Hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box:hover .feature-lists li .list-item' => 'color: {{VALUE}}',

				],
			]
		);

		$this->add_control(
			'feature_icon_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'List Icon Color Hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box:hover .feature-lists i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .foodmenu-pricing-box:hover .feature-lists svg path' => 'fill: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Image Icon Settings
	 *
	 * @return void
	 */
	protected function icon_settings() {
		$this->start_controls_section(
			'icon_settings',
			[
				'label' => esc_html__( 'Icon Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Size', 'tlp-food-menu' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 20,
						'max'  => 400,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],

			]
		);

		$this->add_responsive_control(
			'icon_padding',
			[
				'label'      => __( 'Icon Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .elementor-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'icon_radius',
			[
				'label'      => __( 'Icon Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .elementor-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'enable_icon_move',
			[
				'label'        => esc_html__( 'Move Icon?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => false,
				'return_value' => 'yes',
				'prefix_class' => 'icon-move-',
				'render_type'  => 'template',
			]
		);

		$this->add_responsive_control(
			'icon_x_position',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'X Position', 'tlp-food-menu' ),
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 500,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .icon-holder' => 'left: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'enable_icon_move' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'icon_y_position',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Y Position', 'tlp-food-menu' ),
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 700,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .icon-holder' => 'top: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'enable_icon_move' => 'yes',
				],
			]
		);

		// Start Icon Style Tab
		$this->start_controls_tabs(
			'icon_style_tabs'
		);

		// Normal Style
		$this->start_controls_tab(
			'icon_style_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);
		$this->add_control(
			'icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .icon-holder .elementor-icon' => 'color: {{VALUE}}',
				],
				'condition' => [
					'icon_type' => [ 'icon' ],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'icon_background',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'exclude'        => [ 'image' ],
				'selector'       => '{{WRAPPER}} .foodmenu-pricing-box .icon-holder .elementor-icon',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'icon_border',
				'label'    => __( 'Icon Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .icon-holder .elementor-icon',
			]
		);

		$this->add_responsive_control(
			'icon_opacity',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Opacity', 'tlp-food-menu' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0.1,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .icon-holder' => 'Opacity: {{SIZE}};',
				],
			]
		);

		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'icon_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color Hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box:hover .icon-holder .elementor-icon' => 'color: {{VALUE}}',
				],
				'condition' => [
					'icon_type' => [ 'icon' ],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'icon_background_hover',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background:hover', 'tlp-food-menu' ),
					],
				],
				'exclude'        => [ 'image' ],
				'selector'       => '{{WRAPPER}} .foodmenu-pricing-box:hover .icon-holder .elementor-icon',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'icon_border_hover',
				'label'    => __( 'Icon Border:hover', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box:hover .icon-holder .elementor-icon',
			]
		);

		$this->add_responsive_control(
			'icon_opacity_hover',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Opacity Hover', 'tlp-food-menu' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0.1,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box:hover .icon-holder' => 'Opacity: {{SIZE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();
		// End Icon Style Tab

		$this->end_controls_section();
	}

	/**
	 * Button Settings
	 *
	 * @return void
	 */
	protected function button_settings() {
		$this->start_controls_section(
			'button_settings',
			[
				'label' => esc_html__( 'Button Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typography',
				'label'    => esc_html__( 'Button Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .pricing-btn',
			]
		);

		$this->add_responsive_control(
			'button_border_radius',
			[
				'label'      => __( 'Button Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .pricing-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label'      => __( 'Button Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .pricing-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'button_icon',
			[
				'label'            => __( 'Choose Icon', 'tlp-food-menu' ),
				'type'             => \Elementor\Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				],
			]
		);

		// Start button Style Tab
		$this->start_controls_tabs(
			'button_style_tabs'
		);

		// Normal Style
		$this->start_controls_tab(
			'button_style_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'button_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .pricing-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'selector'       => '{{WRAPPER}} .foodmenu-pricing-box .pricing-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow',
				'label'    => __( 'Box Shadow', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .pricing-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .pricing-btn',
			]
		);

		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'button_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'button_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color Hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .pricing-btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'selector'       => '{{WRAPPER}} .foodmenu-pricing-box .pricing-btn:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow_hover',
				'label'    => __( 'Box Shadow Hover', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .pricing-btn:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border_hover',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .pricing-btn:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Box Settings
	 *
	 * @return void
	 */
	protected function box_settings() {
		$this->start_controls_section(
			'box_settings',
			[
				'label' => esc_html__( 'Box Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'box_min_height',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Box Min Height', 'tlp-food-menu' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 200,
						'max'  => 1000,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => __( 'Border Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => __( 'Box Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'box_margin',
			[
				'label'      => __( 'Box Margin', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->start_controls_tabs(
			'box_style_tabs'
		);

		$this->start_controls_tab(
			'box_style_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'box_bg',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'selector'       => '{{WRAPPER}} .foodmenu-pricing-box',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'label'    => __( 'Box Shadow', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box',
			]
		);

		$this->add_control(
			'box_up',
			[
				'label'      => __( 'Translate Y', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 50,
						'max'  => 50,
						'step' => 1,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => '',
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box' => 'transform: translateY( {{SIZE}}{{UNIT}} );',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'box_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'box_bg_hover',
				'label'          => __( 'Background Hover', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background - Hover', 'tlp-food-menu' ),
					],
				],
				'selector'       => '{{WRAPPER}} .foodmenu-pricing-box::after',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow_hover',
				'label'    => __( 'Box Shadow Hover', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border_hover',
				'label'    => __( 'Border Hover', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box:hover',
			]
		);

		$this->add_control(
			'box_up_hover',
			[
				'label'      => __( 'Translate Y on Hover', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 50,
						'max'  => 50,
						'step' => 1,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => '',
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box:hover' => 'transform: translateY( {{SIZE}}{{UNIT}} );',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Common Settings
	 *
	 * @return void
	 */
	protected function common_settings() {
		$this->start_controls_section(
			'common_settings',
			[
				'label' => esc_html__( 'Common Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'pricing_header_bg',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Pricing Header Background', 'tlp-food-menu' ),
					],
				],
				'selector'       => '{{WRAPPER}} .foodmenu-pricing-box .pricing-header',
			]
		);

		$this->add_control(
			'pricing_heading_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .pricing-header'   => 'color: {{VALUE}}',
					'{{WRAPPER}} .foodmenu-pricing-box .pricing-header *' => 'color: inherit;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'pricing_header_border',
				'label'    => __( 'Pricing Header Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-pricing-box .pricing-header',
			]
		);

		$this->add_responsive_control(
			'pricing_header_padding',
			[
				'label'      => __( 'Pricing Header Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .pricing-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'pricing_header_margin',
			[
				'label'      => __( 'Pricing Header Margin', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .pricing-header' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'pricing_header_radius',
			[
				'label'      => __( 'Pricing Header Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-pricing-box .pricing-header' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
		$data    = $this->get_settings();
		$layout  = $data['layout'];
		$presets = implode( ' ', (array) $data['presets'] );
		?>
		<div class="foodmenu-pricing-box <?php echo esc_attr( Fns::class_list( [ $layout, $presets ] ) ); ?>">
			<?php if ( $data['enable_badge'] ) : ?>
				<span class="featured-badge"><?php echo esc_html( $data['featured_text'] ); ?></span>
			<?php endif; ?>
			<?php Fns::get_template( "elementor/pricing-table/{$layout}", $data ); ?>
		</div>
		<?php
	}
}