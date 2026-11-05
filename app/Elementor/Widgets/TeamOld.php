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
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TeamOld extends ElementorBase {

	/**
	 * Class constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Team', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-team';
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
			'raw_addons_team_grid',
			[
				'label' => esc_html__( 'Team Grid', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'        => esc_html__( 'Style', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'style-1',
				'options'      => [
					'style-1' => __( 'Style 1', 'raw-addons' ),
					'style-2' => __( 'Style 2', 'raw-addons' ),
					'style-3' => __( 'Style 3', 'raw-addons' ),
				],
				'prefix_class' => 'team-',
				'render_type'  => 'template',
			]
		);

		/*$this->add_control(
			'presets',
			[
				'label'   => esc_html__( 'Presets', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'preset-1',
				'options' => [
					'preset-1' => __( 'Preset 1', 'raw-addons' ),
					'preset-2' => __( 'Preset 2', 'raw-addons' ),
					'preset-3' => __( 'Preset 3', 'raw-addons' ),
					'preset-4' => __( 'Preset 4', 'raw-addons' ),
				],
				'prefix_class' => 'team-',
				'render_type' => 'template',
			]
		);*/

		$this->add_control(
			'image',
			[
				'label'   => __( 'Team Image', 'raw-addons' ),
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
				'label'       => __( 'Team Name', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'E.g. John Doe', 'raw-addons' ),
				'default'     => __( 'John Doe', 'raw-addons' ),
			]
		);

		$this->add_control(
			'designation',
			[
				'label'       => __( 'Designation', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'E.g. Creative Designer', 'raw-addons' ),
				'default'     => __( 'Creative Designer', 'raw-addons' ),
			]
		);

		$this->add_control(
			'company_name',
			[
				'label'       => __( 'Company Name', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'E.g. Eco Builders', 'raw-addons' ),
				'default'     => __( 'Eco Builders', 'raw-addons' ),
			]
		);

		$this->add_control(
			'company_url',
			[
				'label'         => __( 'Company Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => __( 'Company link', 'raw-addons' ),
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
				'label'       => __( 'Phone', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( '+121 456 8976', 'raw-addons' ),
				'default'     => __( '+121 456 8976', 'raw-addons' ),
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'social_title', [
				'label'   => __( 'Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'List Title', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'social_icon',
			[
				'label'   => __( 'Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fab fa-facebook-f',
					'library' => 'fa-brands',
				],
			]
		);

		$repeater->add_control(
			'social_link', [
				'label'       => __( 'Link ', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);


		$this->add_control(
			'social_icon_list',
			[
				'label'       => __( 'Social Icon List', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'social_title' => __( 'Facebook', 'raw-addons' ),
						'social_icon'  => [
							'value'   => 'fab fa-facebook-f',
							'library' => 'fa-brands',
						],
						'social_link'  => '#',
					],
					[
						'social_title' => __( 'Twitter', 'raw-addons' ),
						'social_icon'  => [
							'value'   => 'fab fa-x-twitter',
							'library' => 'fa-brands',
						],
						'social_link'  => '#',
					],
					[
						'social_title' => __( 'linkedin', 'raw-addons' ),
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
				'label' => esc_html__( 'Image Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_margin',
			[
				'label'      => __( 'Image Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'image_padding',
			[
				'label'      => __( 'Image Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => __( 'Image Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-team-wrapper :is(.team-img, img)' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};overflow:hidden;',
				],
			]
		);


		$this->add_responsive_control(
			'image_height',
			[
				'label'      => esc_html__( 'Custom Image Height', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-team-wrapper .team-img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);


		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'image_border',
				'selector'  => '{{WRAPPER}} .raw-addons-team-wrapper .team-img img',
				'separator' => 'before',
			]
		);


		$this->start_controls_tabs( 'image_effects' );

		$this->start_controls_tab( 'normal',
			[
				'label' => esc_html__( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'image_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-img' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'css_filters',
				'selector' => '{{WRAPPER}} .raw-addons-team-wrapper .team-img img',
			]
		);

		$this->add_control(
			'image_opacity',
			[
				'label'     => esc_html__( 'Opacity', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-img img' => 'opacity: {{SIZE}};',
				],
			]
		);


		$this->end_controls_tab();

		$this->start_controls_tab( 'hover',
			[
				'label' => esc_html__( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'image_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-img:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'css_filters_hover',
				'selector' => '{{WRAPPER}}:hover .raw-addons-team-wrapper .team-img img',
			]
		);

		$this->add_control(
			'image_opacity_hover',
			[
				'label'     => esc_html__( 'Opacity', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-img:hover img' => 'opacity: {{SIZE}};',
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
				'label' => __( 'Name Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'name_typography',
				'selector' => '{{WRAPPER}} .raw-addons-team-wrapper .team-name',
			]
		);

		$this->add_control(
			'name_spacing',
			[
				'label'              => __( 'Name Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'label'     => __( 'Name Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-name' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function designation_style() {
		$this->start_controls_section(
			'desig_style',
			[
				'label' => __( 'Designation Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desig_typography',
				'selector' => '{{WRAPPER}} .raw-addons-team-wrapper .item-subtitle',
			]
		);

		$this->add_control(
			'desig_spacing',
			[
				'label'              => __( 'Company Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .raw-addons-team-wrapper .item-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'label'     => __( 'Company Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .item-subtitle, {{WRAPPER}} .raw-addons-team-wrapper .item-subtitle a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function contact_style() {
		$this->start_controls_section(
			'contact_style',
			[
				'label' => __( 'Contact Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'contact_typography',
				'selector' => '{{WRAPPER}} .raw-addons-team-wrapper .team-contact .item-phn-no',
			]
		);

		$this->add_control(
			'contact_color',
			[
				'label'     => __( 'Contact Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-contact .item-phn-no' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'contact_icon_color',
			[
				'label'     => __( 'Contact Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-content .team-contact .item-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function social_icon() {
		$this->start_controls_section(
			'social_icon_style_section',
			[
				'label' => __( 'Social Icon Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'social_icon_style',
			[
				'label'        => esc_html__( 'Social Icon Style', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'circle',
				'options'      => [
					'default' => __( 'Default', 'raw-addons' ),
					'circle'  => __( 'Circle', 'raw-addons' ),
					'square'  => __( 'Square', 'raw-addons' ),
				],
				'prefix_class' => 'social-style-',
				'render_type'  => 'template'
			]
		);

		$this->add_control(
			'social_icon_pos',
			[
				'label'        => esc_html__( 'Social Icon Position', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'default',
				'options'      => [
					'default'   => __( 'Default', 'raw-addons' ),
					'top-right' => __( 'Top Right', 'raw-addons' ),
					'top-left'  => __( 'Top Left', 'raw-addons' ),
				],
				'prefix_class' => 'social-pos-',
				'render_type'  => 'template'
			]
		);
		$this->add_responsive_control(
			'icon_x_pos',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Horizontal Offset', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-team-wrapper .team-social' => 'left: {{SIZE}}{{UNIT}}!important;',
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
				'label'      => esc_html__( 'Vertical Offset', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-team-wrapper .team-social' => 'top: {{SIZE}}{{UNIT}}!important;',
				],
				'condition'  => [
					'social_icon_pos' => [ 'top-right', 'top-left' ]
				]
			]
		);


		$this->add_control(
			'social_icon_size',
			[
				'label'      => __( 'Icon Size', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-team-wrapper .social-item .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);


		$this->start_controls_tabs(
			'social_icon_style_tabs'
		);

		$this->start_controls_tab(
			'social_icon_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'social_icon_color',
			[
				'label'     => __( 'Social Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-social-dropdown .social-link' => 'color: {{VALUE}} !important',
					'{{WRAPPER}} .raw-addons-team-wrapper .team-name:after'                   => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->add_control(
			'social_icon_bg_color',
			[
				'label'     => __( 'Social Icon Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-social-dropdown .social-link' => 'background-color: {{VALUE}} !important',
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
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'social_icon_color_hover',
			[
				'label'     => __( 'Social Icon Color Hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-social-dropdown .social-link:hover' => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->add_control(
			'social_icon_bg_color_hoer',
			[
				'label'     => __( 'Social Icon Background Hover', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-social-dropdown  .social-link:hover' => 'background-color: {{VALUE}} !important',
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
				'label' => esc_html__( 'Box Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_responsive_control(
			'text_align',
			[
				'label'        => __( 'Alignment', 'raw-addons' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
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
				'prefix_class' => 'text-',
				'toggle'       => true,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_box_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-team-wrapper .team-block',
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'card_bg_color',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'exclude'        => [ 'image' ],
				'selector'       => '{{WRAPPER}} .raw-addons-team-wrapper .team-block',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'card_border',
				'label'    => __( 'Card Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-team-wrapper .team-block',
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-team-wrapper .team-block' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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