<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Abstracts\ElementorBase;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ListsItem Class
 */
class ListsItem extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_name = esc_html__( 'List Item', 'tlp-food-menu' );
		$this->foodmenu_base = 'foodmenu-list-item';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'foodmenu_icon_list',
			[
				'label' => esc_html__( 'Icon List', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		// Features
		$repeater = new Repeater();

		$repeater->add_control(
			'title', [
				'label'       => __( 'Feature Title', 'tlp-food-menu' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'List Title', 'tlp-food-menu' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'url', [
				'label'         => __( 'Link', 'tlp-food-menu' ),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'tlp-food-menu' ),
				'show_external' => true,
				'default'       => [
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				],
				'label_block'   => true,
			]
		);

		$repeater->add_control(
			'list_icon',
			[
				'label'            => __( 'Icon', 'tlp-food-menu' ),
				'type'             => \Elementor\Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				],
			]
		);

		$repeater->add_control(
			'list_icon_color',
			[
				'label'     => __( 'Icon Color', 'tlp-food-menu' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .foodmenu-pricing-box .feature-lists {{CURRENT_ITEM}} .elementor-icon' => 'color: {{VALUE}}',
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
			'list',
			[
				'label'       => __( 'Icon List', 'tlp-food-menu' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'title'     => __( 'Financing Management', 'tlp-food-menu' ),
						'list_icon' => [
							'value'   => 'icon-foodmenu-data-service',
							'library' => 'solid',
						],
					],
					[
						'title'     => __( 'Business Analytics', 'tlp-food-menu' ),
						'list_icon' => [
							'value'   => 'icon-foodmenu-secure-data-service',
							'library' => 'solid',
						],
					],
					[
						'title'     => __( 'Investment Planning', 'tlp-food-menu' ),
						'list_icon' => [
							'value'   => 'icon-foodmenu-app-service-alt',
							'library' => 'solid',
						],
					],
					[
						'title'     => __( 'Tax Advisory', 'tlp-food-menu' ),
						'list_icon' => [
							'value'   => 'icon-foodmenu-tax-service',
							'library' => 'solid',
						],
					],
					[
						'title'     => __( 'Financial Guidance', 'tlp-food-menu' ),
						'list_icon' => [
							'value'   => 'icon-foodmenu-guidance-service',
							'library' => 'solid',
						],
					],
					[
						'title'     => __( 'Money Analytics', 'tlp-food-menu' ),
						'list_icon' => [
							'value'   => 'icon-foodmenu-money-analysis-service',
							'library' => 'solid',
						],
					],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

		// Title Settings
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
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Typo', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-icon-list .title-link',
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
					'{{WRAPPER}} .foodmenu-icon-list .title-link' => 'color: {{VALUE}}',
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
					'{{WRAPPER}} .foodmenu-icon-list .title-link:hover' => 'color: {{VALUE}}',

				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		// Icon Settings
		$this->start_controls_section(
			'icon_settings',
			[
				'label' => esc_html__( 'Icon Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'icon_display',
			[
				'label'     => __( 'Icon Display', 'tlp-food-menu' ),
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'label_on'  => __( 'Show', 'tlp-food-menu' ),
				'label_off' => __( 'Hide', 'tlp-food-menu' ),
				'default'   => 'yes',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'icon_typo',
				'label'    => esc_html__( 'Typo', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-icon-list .title-link i',
			]
		);
		$this->add_responsive_control(
			'icon_gap',
			[
				'type'       => Controls_Manager::SLIDER,
				'mode'       => 'responsive',
				'label'      => esc_html__( 'Icon Gap', 'tlp-food-menu' ),
				'size_units' => [ '%', 'px' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-icon-list .title-link' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-icon-list .title-link i' => 'color: {{VALUE}}',

				],
			]
		);
		$this->add_control(
			'icon_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Hover Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-icon-list .title-link:hover i' => 'color: {{VALUE}}',

				],
			]
		);
		$this->end_controls_section();

		// Box Settings
		$this->start_controls_section(
			'box_settings',
			[
				'label' => esc_html__( 'Box Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'box_gap',
			[
				'type'       => Controls_Manager::SLIDER,
				'mode'       => 'responsive',
				'label'      => esc_html__( 'Gap', 'tlp-food-menu' ),
				'size_units' => [ '%', 'px' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-icon-list ul li' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		// box tab
		$this->start_controls_tabs(
			'box_style_tabs'
		);

		$this->start_controls_tab(
			'box_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'box_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-icon-list .title-link' => 'background-color: {{VALUE}}',

				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-icon-list .title-link',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'box_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'box_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Hover Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-icon-list .title-link:hover' => 'background-color: {{VALUE}}',

				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_hover_border',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-icon-list .title-link:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => __( 'Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-icon-list .title-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'separator'  => 'before',
			]
		);
		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => __( 'Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-icon-list .title-link' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'separator'  => 'before',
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
		Fns::get_template( "elementor/list-item/style-1", $data );
	}

}