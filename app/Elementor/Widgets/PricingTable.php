<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\LayoutChoice;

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
		$this->raw_addons_name = esc_html__( 'Pricing Table', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-pricing-table';
		$this->raw_addons_icon = 'lucide-dollar-sign';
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
			'raw_addons_pricing_table',
			[
				'label' => esc_html__( 'Pricing Table Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			LayoutChoice::args(
				[
				'label'        => esc_html__( 'Layout', 'raw-addons' ),
				'options'      => [
					'style-1' => [
						'title' => esc_html__( 'Layout 1', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/pricing-table-1.svg' ) ),
					],
					/*'style-2' => [
						'title' => esc_html__( 'Layout 2', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/pricing-table-1.svg' ) ),
					],
					'style-3' => [
						'title' => esc_html__( 'Layout 3', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/pricing-table-1.svg' ) ),
					],*/
				],
				'default'      => 'style-1',
				'prefix_class' => '',
				'render_type'  => 'template',
			]
			)
		);

		$this->add_control(
			'presets',
			[
				'label'       => esc_html__( 'Presets', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'description' => esc_html__( 'You can add multiple presets for a layout.', 'raw-addons' ),
				'options'     => [
					'preset-1' => __( 'Odd-event List', 'raw-addons' ),
					'preset-2' => __( 'Circle Icon', 'raw-addons' ),
					'preset-3' => __( 'Header BG', 'raw-addons' ),
					'preset-4' => __( 'Center header', 'raw-addons' ),
					'preset-5' => __( 'Center Content', 'raw-addons' ),
					'preset-6' => __( 'Background', 'raw-addons' ),
					'preset-7' => __( 'Add Shadow', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'pricing_icon',
			[
				'label'            => __( 'Choose Icon', 'raw-addons' ),
				'description'      => esc_html__( 'Icon shown at the top of the pricing header.', 'raw-addons' ),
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
				'label'   => esc_html__( 'Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Standard',
			]
		);

		$this->add_control(
			'enable_badge',
			[
				'label'        => __( 'Enable Badge?', 'raw-addons' ),
				'description'  => esc_html__( 'Shows a ribbon with the Featured Text on the table.', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'raw-addons' ),
				'label_off'    => __( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$this->add_control(
			'badge_style',
			[
				'label'        => esc_html__( 'Badge Style', 'raw-addons' ),
				'description'  => esc_html__( 'Where the badge sits and how it is shaped. Applies when the badge is on.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => '4',
				'options'      => [
					'1' => __( 'Vertical top left', 'raw-addons' ),
					'2' => __( 'Vertical top right', 'raw-addons' ),
					'3' => __( '45deg left top', 'raw-addons' ),
					'4' => __( '45deg right top', 'raw-addons' ),
					'5' => __( 'Top Center', 'raw-addons' ),

				],
				'prefix_class' => 'badge-style-',
				'render_type'  => 'template',
				'condition'    => [
					'enable_badge' => 'yes',
				],
			]
		);

		$this->add_control(
			'featured_text',
			[
				'label'       => esc_html__( 'Featured Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Featured',
				'label_block' => false,
				'condition'   => [
					'enable_badge' => 'yes', // was `is_featured`, a control that does not exist — the field never showed
				],
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'   => esc_html__( 'Subtitle', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Manage and streamline operations acr osers multiple locations wenels',
				'rows'    => 3,
			]
		);

		$this->add_control(
			'currency_symbol',
			[
				'label'       => esc_html__( 'Currency Symbol', 'raw-addons' ),
				'description' => esc_html__( 'Shown before the price. Leave empty to show the price alone.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '$',
				'label_block' => false,
			]
		);

		$this->add_control(
			'price',
			[
				'label'       => esc_html__( 'Price', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '29.00',
				'label_block' => false,
			]
		);

		$this->add_control(
			'period',
			[
				'label'       => esc_html__( 'Period', 'raw-addons' ),
				'description' => esc_html__( 'Billing period shown after the price. Leave empty to hide it.', 'raw-addons' ),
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
				'label'       => __( 'Feature Title', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'List Title', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'feature_info',
			[
				'label'       => __( 'Infor Tooltip', 'raw-addons' ),
				'description' => esc_html__( 'Extra details shown in a tooltip when the feature is hovered.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'list_icon',
			[
				'label'            => __( 'Choose Icon', 'raw-addons' ),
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
				'label'       => __( 'Icon Color', 'raw-addons' ),
				'description' => esc_html__( 'Icon colour for this feature only; overrides the list’s icon colour.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'default'     => '',
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-pricing-box .feature-lists {{CURRENT_ITEM}} i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .raw-addons-pricing-box .feature-lists {{CURRENT_ITEM}} svg path' => 'fill: {{VALUE}}',
				],
			]
		);

		$repeater->add_control(
			'list_title_color',
			[
				'label'       => __( 'Title Color', 'raw-addons' ),
				'description' => esc_html__( 'Text colour for this feature only; overrides the list’s text colour.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'default'     => '',
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-pricing-box .feature-lists {{CURRENT_ITEM}} .list-item' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'faature_list_title',
			[
				'label'       => __( 'Feature List Title', 'raw-addons' ),
				'description' => esc_html__( 'Heading shown above the feature list. Leave empty to hide it.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'Features', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'list',
			[
				'label'       => __( 'Feature List', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'faature_title' => __( 'Sync between pages', 'raw-addons' ),
						'list_icon'     => 'fas fa-check-circle',
					],
					[
						'faature_title' => __( 'Powerful database store', 'raw-addons' ),
						'list_icon'     => 'fas fa-check-circle',
					],
					[
						'faature_title' => __( 'Free / Pro Ads', 'raw-addons' ),
						'list_icon'     => 'fas fa-check-circle',
					],
					[
						'faature_title' => __( 'Unlimited guests', 'raw-addons' ),
						'list_icon'     => 'fas fa-check-circle',
					],
					[
						'faature_title' => __( 'Version history', 'raw-addons' ),
						'list_icon'     => 'fas fa-check-circle',
					],
				],
				'title_field' => '{{{ faature_title }}}',
			]
		);

		$this->add_control(
			'btn_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Get Started',
				'label_block' => false,
			]
		);

		$this->add_control(
			'info',
			[
				'label'       => esc_html__( 'Bottom Information', 'raw-addons' ),
				'description' => esc_html__( 'Small note shown below the button.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '*It is a long established fact that a reader will be distracted by the readable',
				'label_block' => false,
			]
		);

		$this->add_control(
			'link',
			[
				'label'         => __( 'Link', 'raw-addons' ),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'raw-addons' ),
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
				'label' => esc_html__( 'Title Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .plan-name',
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'       => esc_html__( 'Title Tag', 'raw-addons' ),
				'description' => esc_html__( 'HTML tag for the plan title; matters for SEO, not visual size.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'h3',
				'options'     => [
					'h1' => esc_html__( 'H1', 'raw-addons' ),
					'h2' => esc_html__( 'H2', 'raw-addons' ),
					'h3' => esc_html__( 'H3', 'raw-addons' ),
					'h4' => esc_html__( 'H4', 'raw-addons' ),
					'h5' => esc_html__( 'H5', 'raw-addons' ),
					'h6' => esc_html__( 'H6', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'title_spacing',
			[
				'label'      => __( 'Title Spacing', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-pricing-box .plan-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->start_controls_tabs(
			'title_style_tabs'
		);

		$this->start_controls_tab(
			'title_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .plan-name' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'title_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box:hover .plan-name' => 'color: {{VALUE}}',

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
				'label' => esc_html__( 'Sub Title Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .subtitle',
			]
		);

		$this->add_responsive_control(
			'subtitle_list_spacing',
			[
				'label'      => __( 'Spacing', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-pricing-box .subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Sub Title Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .subtitle' => 'color: {{VALUE}}',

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
				'label' => esc_html__( 'Price Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'pricing_heading',
			[
				'label' => __( 'Pricing Options', 'raw-addons' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
				// 'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'currency_typography',
				'label'    => esc_html__( 'Currency Symbol Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .price-wrap .currency',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'price_typography',
				'label'    => esc_html__( 'Price Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .price-wrap .price',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'period_typography',
				'label'    => esc_html__( 'Period Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .price-wrap .period',
			]
		);

		$this->add_control(
			'price_symbol_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Currency Symbol Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .price-wrap .currency' => 'color: {{VALUE}}',

				],
			]
		);

		$this->add_control(
			'price_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Price Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .price-wrap .price' => 'color: {{VALUE}}',

				],
			]
		);

		$this->add_control(
			'period_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Period Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .price-wrap .period' => 'color: {{VALUE}}',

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
				'label'     => esc_html__( 'Feature Badge Settings', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'enable_badge' => 'yes', // was `is_featured` (no such control): the badge could not be styled
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'is_featured_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .featured-badge',
			]
		);

		$this->add_control(
			'is_featured_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .featured-badge' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'is_featured_bg_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .featured-badge' => 'background-color: {{VALUE}}',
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
				'label' => esc_html__( 'Feature List Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'feature_list_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .feature-lists',
			]
		);

		$this->add_responsive_control(
			'feature_icon_size',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .feature-lists ul .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'border_enable',
			[
				'label'        => esc_html__( 'Enable Border', 'raw-addons' ),
				'description'  => esc_html__( 'Draws a line between feature list items.', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-pricing-box .feature-lists' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->start_controls_tabs(
			'feature_list_style_tabs'
		);

		$this->start_controls_tab(
			'feature_list_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'feature_list_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Color', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-pricing-box .list-item' => 'color: {{VALUE}}',
				],
				'description' => esc_html__( 'Used for items that have no colour of their own set in the list.', 'raw-addons' ),
			]
		);
		$this->add_control(
			'feature_list_border',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Border Bottom Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box' => '--pricing-list-border: {{VALUE}};',
				],
				'condition' => [ 'border_enable' => 'yes' ],
			]
		);

		$this->add_control(
			'feature_icon_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'List Icon Color', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-pricing-box .feature-lists i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .raw-addons-pricing-box .feature-lists svg path' => 'fill: {{VALUE}}',
				],
				'description' => esc_html__( 'Used for items that have no colour of their own set in the list.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'feature_icon_bg_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'List Icon BG Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .feature-lists .elementor-icon' => 'background-color: {{VALUE}}; padding: 5px;border-radius:50%;',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'feature_list_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'feature_list_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box:hover .feature-lists li .list-item' => 'color: {{VALUE}}',

				],
			]
		);

		$this->add_control(
			'feature_icon_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'List Icon Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box:hover .feature-lists i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .raw-addons-pricing-box:hover .feature-lists svg path' => 'fill: {{VALUE}}',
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
				'label' => esc_html__( 'Icon Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 20,
						'max'  => 400,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],

			]
		);

		$this->add_responsive_control(
			'icon_padding',
			[
				'label'      => __( 'Icon Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .elementor-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'icon_radius',
			[
				'label'      => __( 'Icon Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .elementor-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'enable_icon_move',
			[
				'label'        => esc_html__( 'Move Icon?', 'raw-addons' ),
				'description'  => esc_html__( 'Takes the icon out of the header flow so X and Y Position can place it.', 'raw-addons' ),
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
				'label'      => esc_html__( 'X Position', 'raw-addons' ),
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 500,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .icon-holder' => 'left: {{SIZE}}{{UNIT}};',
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
				'label'      => esc_html__( 'Y Position', 'raw-addons' ),
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 700,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .icon-holder' => 'top: {{SIZE}}{{UNIT}};',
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
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);
		$this->add_control(
			'icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .icon-holder .elementor-icon' => 'color: {{VALUE}}',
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
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'exclude'        => [ 'image' ],
				'selector'       => '{{WRAPPER}} .raw-addons-pricing-box .icon-holder .elementor-icon',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'icon_border',
				'label'    => __( 'Icon Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .icon-holder .elementor-icon',
			]
		);

		$this->add_responsive_control(
			'icon_opacity',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Opacity', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0.1,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .icon-holder' => 'Opacity: {{SIZE}};',
				],
			]
		);

		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'icon_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box:hover .icon-holder .elementor-icon' => 'color: {{VALUE}}',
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
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background:hover', 'raw-addons' ),
					],
				],
				'exclude'        => [ 'image' ],
				'selector'       => '{{WRAPPER}} .raw-addons-pricing-box:hover .icon-holder .elementor-icon',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'icon_border_hover',
				'label'    => __( 'Icon Border:hover', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box:hover .icon-holder .elementor-icon',
			]
		);

		$this->add_responsive_control(
			'icon_opacity_hover',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Opacity Hover', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0.1,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box:hover .icon-holder' => 'Opacity: {{SIZE}};',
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
				'label' => esc_html__( 'Button Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typography',
				'label'    => esc_html__( 'Button Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .pricing-btn',
			]
		);

		$this->add_responsive_control(
			'button_border_radius',
			[
				'label'      => __( 'Button Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .pricing-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label'      => __( 'Button Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .pricing-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'button_icon',
			[
				'label'            => __( 'Choose Icon', 'raw-addons' ),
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
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .pricing-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-pricing-box .pricing-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow',
				'label'    => __( 'Box Shadow', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .pricing-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .pricing-btn',
			]
		);

		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'button_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .pricing-btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-pricing-box .pricing-btn:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow_hover',
				'label'    => __( 'Box Shadow Hover', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .pricing-btn:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border_hover',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .pricing-btn:hover',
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
				'label' => esc_html__( 'Box Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'box_min_height',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Box Min Height', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 200,
						'max'  => 1000,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => __( 'Box Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'box_margin',
			[
				'label'      => __( 'Box Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->start_controls_tabs(
			'box_style_tabs'
		);

		$this->start_controls_tab(
			'box_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'box_bg',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-pricing-box',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'label'    => __( 'Box Shadow', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box',
			]
		);

		$this->add_control(
			'box_up',
			[
				'label'       => __( 'Translate Y', 'raw-addons' ),
				'description' => esc_html__( 'Shifts the whole box up or down. Negative values move it up.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => - 50,
						'max'  => 50,
						'step' => 1,
					],
				],
				'default'     => [
					'unit' => 'px',
					'size' => '',
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-pricing-box' => 'transform: translateY( {{SIZE}}{{UNIT}} );',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'box_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'box_bg_hover',
				'label'          => __( 'Background Hover', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background - Hover', 'raw-addons' ),
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-pricing-box::after',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow_hover',
				'label'    => __( 'Box Shadow Hover', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border_hover',
				'label'    => __( 'Border Hover', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box:hover',
			]
		);

		$this->add_control(
			'box_up_hover',
			[
				'label'       => __( 'Translate Y on Hover', 'raw-addons' ),
				'description' => esc_html__( 'Shifts the box up or down on hover. Negative values lift it.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => - 50,
						'max'  => 50,
						'step' => 1,
					],
				],
				'default'     => [
					'unit' => 'px',
					'size' => '',
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-pricing-box:hover' => 'transform: translateY( {{SIZE}}{{UNIT}} );',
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
				'label' => esc_html__( 'Common Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'pricing_header_bg',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Pricing Header Background', 'raw-addons' ),
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-pricing-box .pricing-header',
			]
		);

		$this->add_control(
			'pricing_heading_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-pricing-box .pricing-header'   => 'color: {{VALUE}}',
					'{{WRAPPER}} .raw-addons-pricing-box .pricing-header *' => 'color: inherit;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'pricing_header_border',
				'label'    => __( 'Pricing Header Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-pricing-box .pricing-header',
			]
		);

		$this->add_responsive_control(
			'pricing_header_padding',
			[
				'label'      => __( 'Pricing Header Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .pricing-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'pricing_header_margin',
			[
				'label'      => __( 'Pricing Header Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .pricing-header' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'pricing_header_radius',
			[
				'label'      => __( 'Pricing Header Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-pricing-box .pricing-header' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
		<div class="raw-addons-pricing-box <?php echo esc_attr( Fns::class_list( [ $layout, $presets ] ) ); ?>">
			<?php if ( $data['enable_badge'] ) : ?>
				<span class="featured-badge"><?php echo esc_html( $data['featured_text'] ); ?></span>
			<?php endif; ?>
			<?php Fns::get_template( "elementor/pricing-table/{$layout}", $data ); ?>
		</div>
		<?php
	}
}