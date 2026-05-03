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
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use TLPFoodMenu\Abstracts\ElementorBase;
use TLPFoodMenu\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Team extends ElementorBase {

	/**
	 * Class constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_name = esc_html__( 'Team', 'tlp-food-menu' );
		$this->foodmenu_base = 'foodmenu-team';
		parent::__construct( $data, $args );
	}

	protected function register_controls() {
		$this->team_grid();
		$this->box_settings();
		$this->image_settings();
		$this->name_style();
		$this->designation_style();
		$this->contact_style();
		$this->social_icon();
	}

	protected function team_grid() {
		$this->start_controls_section(
			'foodmenu_team_grid',
			[
				'label' => esc_html__( 'Team Grid', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'        => esc_html__( 'Style', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'style-1',
				'options'      => [
					'style-1' => __( 'Style 1', 'tlp-food-menu' ),
					'style-2' => __( 'Style 2', 'tlp-food-menu' ),
					'style-3' => __( 'Style 3', 'tlp-food-menu' ),
				],
				'prefix_class' => 'team-',
				'render_type'  => 'template',
			]
		);

		/*$this->add_control(
			'presets',
			[
				'label'   => esc_html__( 'Presets', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'preset-1',
				'options' => [
					'preset-1' => __( 'Preset 1', 'tlp-food-menu' ),
					'preset-2' => __( 'Preset 2', 'tlp-food-menu' ),
					'preset-3' => __( 'Preset 3', 'tlp-food-menu' ),
					'preset-4' => __( 'Preset 4', 'tlp-food-menu' ),
				],
				'prefix_class' => 'team-',
				'render_type' => 'template',
			]
		);*/

		$this->add_control(
			'image',
			[
				'label'   => __( 'Team Image', 'tlp-food-menu' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'    => 'thumbnail',
				'exclude' => [ 'custom' ],
				'include' => [],
				'default' => 'large',
			]
		);

		$this->add_control(
			'team_name',
			[
				'label'       => __( 'Team Name', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'E.g. John Doe', 'tlp-food-menu' ),
				'default'     => __( 'John Doe', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'designation',
			[
				'label'       => __( 'Designation', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'E.g. Creative Designer', 'tlp-food-menu' ),
				'default'     => __( 'Creative Designer', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'company_name',
			[
				'label'       => __( 'Company Name', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'E.g. Eco Builders', 'tlp-food-menu' ),
				'default'     => __( 'Eco Builders', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'company_url',
			[
				'label'         => __( 'Company Link', 'tlp-food-menu' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => __( 'Company link', 'tlp-food-menu' ),
				'show_external' => true,
				'default'       => [
					'url'         => '',
					'is_external' => true,
					'nofollow'    => true,
				],
				'condition'     => [
					'company_name!' => '',
				],
			]
		);


		$this->add_control(
			'team_phone',
			[
				'label'       => __( 'Phone', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( '+121 456 8976', 'tlp-food-menu' ),
				'default'     => __( '+121 456 8976', 'tlp-food-menu' ),
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'social_title', [
				'label'   => __( 'Title', 'tlp-food-menu' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'List Title', 'tlp-food-menu' ),
			]
		);

		$repeater->add_control(
			'social_icon',
			[
				'label'   => __( 'Icon', 'tlp-food-menu' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fab fa-facebook-f',
					'library' => 'fa-brands',
				],
			]
		);

		$repeater->add_control(
			'social_link', [
				'label'       => __( 'Link ', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);


		$this->add_control(
			'social_icon_list',
			[
				'label'       => __( 'Social Icon List', 'tlp-food-menu' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'social_title' => __( 'Facebook', 'tlp-food-menu' ),
						'social_icon'  => [
							'value'   => 'fab fa-facebook-f',
							'library' => 'fa-brands',
						],
						'social_link'  => '#',
					],
					[
						'social_title' => __( 'Twitter', 'tlp-food-menu' ),
						'social_icon'  => [
							'value'   => 'fab fa-x-twitter',
							'library' => 'fa-brands',
						],
						'social_link'  => '#',
					],
					[
						'social_title' => __( 'linkedin', 'tlp-food-menu' ),
						'social_icon'  => [
							'value'   => 'fab fa-linkedin-in',
							'library' => 'fa-brands',
						],
						'social_link'  => '#',
					],
				],
				'title_field' => '{{{ social_title }}}',
			]
		);


		$this->end_controls_section();
	}

	protected function image_settings() {
		$this->start_controls_section(
			'image_settings',
			[
				'label' => esc_html__( 'Image Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_margin',
			[
				'label'      => __( 'Image Spacing', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'image_padding',
			[
				'label'      => __( 'Image Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => __( 'Image Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-team-wrapper :is(.team-img, img)' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};overflow:hidden;',
				],
			]
		);


		$this->add_responsive_control(
			'image_height',
			[
				'label'      => esc_html__( 'Custom Image Height', 'elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);


		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'image_border',
				'selector'  => '{{WRAPPER}} .foodmenu-team-wrapper .team-img img',
				'separator' => 'before',
			]
		);


		$this->start_controls_tabs( 'image_effects' );

		$this->start_controls_tab( 'normal',
			[
				'label' => esc_html__( 'Normal', 'elementor' ),
			]
		);

		$this->add_control(
			'image_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-img' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'css_filters',
				'selector' => '{{WRAPPER}} .foodmenu-team-wrapper .team-img img',
			]
		);

		$this->add_control(
			'image_opacity',
			[
				'label'     => esc_html__( 'Opacity', 'elementor' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-img img' => 'opacity: {{SIZE}};',
				],
			]
		);


		$this->end_controls_tab();

		$this->start_controls_tab( 'hover',
			[
				'label' => esc_html__( 'Hover', 'elementor' ),
			]
		);

		$this->add_control(
			'image_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color:hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-img:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'css_filters_hover',
				'selector' => '{{WRAPPER}}:hover .foodmenu-team-wrapper .team-img img',
			]
		);

		$this->add_control(
			'image_opacity_hover',
			[
				'label'     => esc_html__( 'Opacity', 'elementor' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-img:hover img' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function name_style() {
		$this->start_controls_section(
			'name_style',
			[
				'label' => __( 'Name Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'name_typography',
				'selector' => '{{WRAPPER}} .foodmenu-team-wrapper .team-name',
			]
		);

		$this->add_control(
			'name_spacing',
			[
				'label'              => __( 'Name Spacing', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$this->add_control(
			'name_color',
			[
				'label'     => __( 'Name Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-name' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function designation_style() {
		$this->start_controls_section(
			'desig_style',
			[
				'label' => __( 'Designation Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desig_typography',
				'selector' => '{{WRAPPER}} .foodmenu-team-wrapper .item-subtitle',
			]
		);

		$this->add_control(
			'desig_spacing',
			[
				'label'              => __( 'Company Spacing', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .foodmenu-team-wrapper .item-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$this->add_control(
			'desig_color',
			[
				'label'     => __( 'Company Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .item-subtitle, {{WRAPPER}} .foodmenu-team-wrapper .item-subtitle a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function contact_style() {
		$this->start_controls_section(
			'contact_style',
			[
				'label' => __( 'Contact Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'contact_typography',
				'selector' => '{{WRAPPER}} .foodmenu-team-wrapper .team-contact .item-phn-no',
			]
		);

		$this->add_control(
			'contact_color',
			[
				'label'     => __( 'Contact Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-contact .item-phn-no' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'contact_icon_color',
			[
				'label'     => __( 'Contact Icon Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-content .team-contact .item-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function social_icon() {
		$this->start_controls_section(
			'social_icon_style_section',
			[
				'label' => __( 'Social Icon Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'social_icon_style',
			[
				'label'        => esc_html__( 'Social Icon Style', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'circle',
				'options'      => [
					'default' => __( 'Default', 'tlp-food-menu' ),
					'circle'  => __( 'Circle', 'tlp-food-menu' ),
					'square'  => __( 'Square', 'tlp-food-menu' ),
				],
				'prefix_class' => 'social-style-',
				'render_type'  => 'template'
			]
		);

		$this->add_control(
			'social_icon_pos',
			[
				'label'        => esc_html__( 'Social Icon Position', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'default',
				'options'      => [
					'default'   => __( 'Default', 'tlp-food-menu' ),
					'top-right' => __( 'Top Right', 'tlp-food-menu' ),
					'top-left'  => __( 'Top Left', 'tlp-food-menu' ),
				],
				'prefix_class' => 'social-pos-',
				'render_type'  => 'template'
			]
		);
		$this->add_responsive_control(
			'icon_x_pos',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Horizontal Offset', 'tlp-food-menu' ),
				'size_units' => [ '%', 'px' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-social' => 'left: {{SIZE}}{{UNIT}}!important;',
				],
				'condition'  => [
					'social_icon_pos' => [ 'top-right', 'top-left' ]
				]
			]
		);

		$this->add_responsive_control(
			'icon_y_pos',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Vertical Offset', 'tlp-food-menu' ),
				'size_units' => [ '%', 'px' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-social' => 'top: {{SIZE}}{{UNIT}}!important;',
				],
				'condition'  => [
					'social_icon_pos' => [ 'top-right', 'top-left' ]
				]
			]
		);


		$this->add_control(
			'social_icon_size',
			[
				'label'      => __( 'Icon Size', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 10,
						'max'  => 60,
						'step' => 1,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 16,
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-team-wrapper .social-item .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);


		$this->start_controls_tabs(
			'social_icon_style_tabs'
		);

		$this->start_controls_tab(
			'social_icon_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'social_icon_color',
			[
				'label'     => __( 'Social Icon Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-social-dropdown .social-link' => 'color: {{VALUE}} !important',
					'{{WRAPPER}} .foodmenu-team-wrapper .team-name:after'                   => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->add_control(
			'social_icon_bg_color',
			[
				'label'     => __( 'Social Icon Background', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-social-dropdown .social-link' => 'background-color: {{VALUE}} !important',
				],
				'condition'    => [
				    'social_icon_style!' => 'default'
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'social_icon_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'social_icon_color_hover',
			[
				'label'     => __( 'Social Icon Color Hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-social-dropdown .social-link:hover' => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->add_control(
			'social_icon_bg_color_hoer',
			[
				'label'     => __( 'Social Icon Background Hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-social-dropdown  .social-link:hover' => 'background-color: {{VALUE}} !important',
				],
				'condition'    => [
					'social_icon_style!' => 'default'
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function box_settings() {

		$this->start_controls_section(
			'box_settings',
			[
				'label' => esc_html__( 'Box Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_responsive_control(
			'text_align',
			[
				'label'        => __( 'Alignment', 'tlp-food-menu' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
					'left'   => [
						'title' => __( 'Left', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'prefix_class' => 'text-',
				'toggle'       => true,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_box_shadow',
				'selector' => '{{WRAPPER}} .foodmenu-team-wrapper .team-block',
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'card_bg_color',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'exclude'        => [ 'image' ],
				'selector'       => '{{WRAPPER}} .foodmenu-team-wrapper .team-block',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'card_border',
				'label'    => __( 'Card Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-team-wrapper .team-block',
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => __( 'Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-team-wrapper .team-block' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();

		Fns::get_template( "elementor/team/{$data['layout']}", [ 'data' => $data ] );
	}

}