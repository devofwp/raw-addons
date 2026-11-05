<?php
/**
 * PostTraits
 */

namespace RawAddons\Traits;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

trait ButtonTraits {
	protected $dual_layout = [ 'slide' ];

	/**
	 * General Settings
	 *
	 * @return void
	 */
	protected function traits_btn_layout( $object ) {

		$object->add_control(
			'layout',
			[
				'type'         => 'raw-addons-image-select',
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose layout', 'raw-addons' ),
				'options'      => [
					'default'      => [
						'title' => esc_html__( 'Default Button', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/button/button.svg' ) ),
					],
					'ripple'       => [
						'title'  => esc_html__( 'Ripple Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/ripple.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],
					'gradient'     => [
						'title'  => esc_html__( 'Gradient Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/gradient.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],
					'liquid'       => [
						'title'  => esc_html__( 'Liquid Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/liquid.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],
					'snake-border' => [
						'title'  => esc_html__( 'Snake Border Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/border.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],
					'open-close'   => [
						'title'  => esc_html__( 'Open Close Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/open-close.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],

					'outline' => [
						'title'  => esc_html__( 'Outline Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/outline.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],

					'creative' => [
						'title'  => esc_html__( 'Creative Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/creative.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],

					'slide-border' => [
						'title'  => esc_html__( 'Slide Border', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide-border.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],

					'fill-border' => [
						'title'  => esc_html__( 'Fill Border', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/fill-border.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],

					'slide-bg' => [
						'title'  => esc_html__( 'Slide Background', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide-bg.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],

					'slide-cricle' => [
						'title'  => esc_html__( 'Slide Circle', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide-cricle.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],

					'slide' => [
						'title'  => esc_html__( 'Slide Text Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide.svg' ) ),
						'is_pro' => ! RawAddons()->has_pro()
					],

				],
				'classes'      => 'raw-addons-col-2',
				'default'      => 'default',
				'prefix_class' => 'raw-addons-btn-',
				'render_type'  => 'template',
			]
		);

		$object->add_control(
			'ripple_animation',
			[
				'label'        => esc_html__( 'Ripple Animation', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					''                   => esc_html__( '-Select-', 'raw-addons' ),
					'ripple-hover-pulse' => esc_html__( 'Ripple Hover Pulse', 'raw-addons' ),
					'ripple-bordered'    => esc_html__( 'Ripple Bordered', 'raw-addons' ),
				],
				'default'      => '',
				'prefix_class' => '',
				'render_type'  => 'template',
				'condition'    => [
					'layout' => [ 'default' ],
				]
			]
		);

		$object->add_control(
			'slide_direction',
			[
				'label'        => esc_html__( 'Slide Direction', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'to-top'    => esc_html__( 'To top', 'raw-addons' ),
					'to-bottom' => esc_html__( 'To bottom', 'raw-addons' ),
					'to-right'  => esc_html__( 'To right', 'raw-addons' ),
					'to-left'   => esc_html__( 'To left', 'raw-addons' ),
				],
				'default'      => 'to-top',
				'prefix_class' => 'slide-',
				'render_type'  => 'template',
				'condition'    => [
					'layout' => [ 'slide', 'slide-bg' ],
				]
			]
		);
		$object->add_control(
			'animi_direction',
			[
				'label'        => esc_html__( 'Direction', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'horizontal' => esc_html__( 'Horizontal', 'raw-addons' ),
					'vertical'   => esc_html__( 'Vertical', 'raw-addons' ),
				],
				'default'      => 'horizontal',
				'prefix_class' => 'animi-dir-',
				'render_type'  => 'template',
				'condition'    => [
					'layout' => [ 'open-close', 'slide-border' ],
				]
			]
		);

		$object->add_control(
			'button_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Read More', 'raw-addons' ),
				'dynamic'     => [
					'active' => true,
				],
			]
		);

		$object->add_control(
			'button_text2',
			[
				'label'       => esc_html__( 'Button Text 2', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Click!', 'raw-addons' ),
				'condition'   => [
					'layout' => $object->dual_layout,
				],
				'dynamic'     => [
					'active' => true,
				],
			]
		);

		$object->add_control(
			'link',
			[
				'label'         => __( 'Button Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'label_block'   => false,
				'placeholder'   => __( 'https://your-link.com', 'raw-addons' ),
				'show_external' => true,
				'dynamic'       => [
					'active' => true,
				],
				'default'       => [
					'url' => '#',
				],
			]
		);

		$object->add_control(
			'btn_size',
			[
				'label'   => esc_html__( 'Size', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'md',
				'options' => [
					'xs' => esc_html__( 'Extra Small', 'raw-addons' ),
					'sm' => esc_html__( 'Small', 'raw-addons' ),
					'md' => esc_html__( 'Medium', 'raw-addons' ),
					'lg' => esc_html__( 'Large', 'raw-addons' ),
					'xl' => esc_html__( 'Extra Large', 'raw-addons' ),
				],
			]
		);

		$object->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Position', 'raw-addons' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left'    => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-h-align-left',
					],
					'center'  => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-h-align-center',
					],
					'right'   => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-h-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Stretch', 'raw-addons' ),
						'icon'  => 'eicon-h-align-stretch',
					],
				],
//				'prefix_class' => 'elementor-align-',
			]
		);

		$start = is_rtl() ? 'right' : 'left';
		$end   = is_rtl() ? 'left' : 'right';

		$object->add_responsive_control(
			'content_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'         => [
						'title' => esc_html__( 'Start', 'raw-addons' ),
						'icon'  => "eicon-text-align-{$start}",
					],
					'center'        => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'end'           => [
						'title' => esc_html__( 'End', 'raw-addons' ),
						'icon'  => "eicon-text-align-{$end}",
					],
					'space-between' => [
						'title' => esc_html__( 'Space between', 'raw-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-btn-wrapper .raw-btn' => 'justify-content: {{VALUE}};',
				],
				'condition' => [ 'align' => 'justify' ],
			]
		);

		$object->add_control(
			'button_primary_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Primary Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} ' => '--button-primary-color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'button_secondary_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Secondary Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} ' => '--button-secondary-color: {{VALUE}}',
				],
			]
		);

	}

	/**
	 * Button Settings
	 *
	 * @return void
	 */
	protected function traits_btn_settings( $object ) {

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typo',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-btn',
			]
		);

		$object->add_responsive_control(
			'button_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$object->add_responsive_control(
			'button_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-btn' => '--btnBorderRadius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$object->add_responsive_control(
			'btn_width',
			[
				'label'      => __( 'Button Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 20,
						'max'  => 500,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-btn' => 'width:{{SIZE}}{{UNIT}};',
				],
			]
		);

		$object->add_responsive_control(
			'btn_height',
			[
				'label'      => __( 'Button Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 20,
						'max'  => 500,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-btn' => 'height:{{SIZE}}{{UNIT}};',
				],
			]
		);

		$object->add_responsive_control(
			'wave_pos',
			[
				'label'      => __( 'Wave Position', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 300,
						'max'  => 1,
						'step' => 1,
					],
				],
				'condition'  => [
					'layout' => 'liquid',
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-btn' => '--wavePos:{{SIZE}}{{UNIT}};',
				],
			]
		);

		$object->add_responsive_control(
			'snake_width',
			[
				'label'      => __( 'Snake Border Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 1,
						'max'  => 10,
						'step' => 0.5,
					],
				],
				'condition'  => [
					'layout' => 'snake-border',
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-btn' => '--snakeBorderWidth:{{SIZE}}{{UNIT}};',
				],
			]
		);

		//Button style Tabs
		$object->start_controls_tabs(
			'button_style_tabs', [
			]
		);

		$object->start_controls_tab(
			'button_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);
		$object->add_control(
			'button_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'button_color2',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text 2 Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-btn' => '--btnText2Color: {{VALUE}}',
				],
				'condition' => [
					'layout' => 'slide',
				]
			]
		);

		$condition = [ 'ripple', 'gradient' ];

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_color',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'condition'      => [
					'layout!' => $condition,
				],
				'selector'       => '{{WRAPPER}} .raw-addons-btn',
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_color_alt',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'condition'      => [
					'layout' => $condition,
				],
				'selector'       => '{{WRAPPER}} .raw-addons-btn',
			]
		);

		$object->add_control(
			'wave_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Wave Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-btn' => '--rawaddonsWaveColor: {{VALUE}}',
				],
				'condition' => [
					'layout' => 'liquid',
				]
			]
		);

		$object->add_control(
			'snake_border1',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Snake Border 1', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-btn' => '--snakeBorder1: {{VALUE}};',
				],
				'condition' => [
					'layout' => 'snake-border',
				],
			]
		);

		$object->add_control(
			'snake_border2',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Snake Border 2', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-btn' => '--snakeBorder2: {{VALUE}};',
				],
				'condition' => [
					'layout' => 'snake-border',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'selector' => '{{WRAPPER}} .raw-addons-btn',
			]
		);

		$object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow',
				'label'    => __( 'Box Shadow', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-btn',
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'button_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$object->add_control(
			'button_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover_color',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'condition'      => [
					'layout!' => $condition,
				],
				'selector'       => '{{WRAPPER}} .raw-addons-btn:hover',
			]
		);
		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover_color2',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'condition'      => [
					'layout' => $condition,
				],
				'selector'       => '{{WRAPPER}} .raw-addons-btn:hover',
			]
		);

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_hover_border',
				'selector' => '{{WRAPPER}} .raw-addons-btn:hover',
			]
		);

		$object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_hover_box_shadow',
				'label'    => __( 'Box Shadow', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-btn:hover',
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();


	}

	/**
	 * Icon Settings
	 *
	 * @return void
	 */
	protected function traits_btn_icon_settings( $object ) {
		$object->add_control(
			'btn_icon',
			[
				'label'            => esc_html__( 'Icon', 'raw-addons' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin'             => 'inline',
				'label_block'      => false,
			]
		);

		$object->add_control(
			'icon_position',
			[
				'label'     => __( 'Icon Position', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
					'both'  => esc_html__( 'Both', 'raw-addons' ),
				],
                'prefix_class' => 'btn-position-',
				'condition' => [
					'btn_icon[value]!' => '',
					'layout!'          => 'creative'
				]
			]
		);

		$object->add_control(
			'icon_size',
			[
				'label'      => __( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-btn :is(i, svg)' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'btn_icon[value]!' => '',
				]
			]
		);

		$object->add_control(
			'icon_gap',
			[
				'label'              => __( 'Icon Gap', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .raw-addons-btn :is(i, svg)' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'horizontal',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'condition'          => [
					'btn_icon[value]!' => '',
				]
			]
		);
		$object->add_control(
			'btn_icon_translate_hover',
			[
				'label'        => esc_html__( 'Move Icon Hover', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'no',
				'return_value' => 'yes',
				'prefix_class' => 'btn-icon-move-',
				'condition'    => [
					'btn_icon[value]!' => '',
				]
			]
		);

		$object->add_control(
			'btn_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-btn :is(i, svg)' => 'color: {{VALUE}}',
				],
				'condition' => [
					'btn_icon[value]!' => '',
				]
			]
		);
	}

	protected function print_span( $layout ) {
		$count = null;
		if ( 'snake-border' == $layout ) {
			$count = 4;
		} elseif ( 'liquid' == $layout ) {
			$count = 1;
		}
		if ( ! $count ) {
			return;
		}
		for ( $i = 0; $i < $count; $i ++ ) {
			echo '<span class="span"></span>';
		}
	}

	protected function button_icon( $data, $context = 'left' ) {
		$icon = $data['btn_icon'];
		if ( 'creative' == $data['layout'] ) {
			if ( empty( $icon['value'] ) ) {
				$icon['value']   = 'icon-arrow-small-right';
				$icon['library'] = 'lucide-icons';
			}
			$data['icon_position'] = 'right';
		}

		if ( $context === 'left' && in_array( $data['icon_position'], [ 'both', 'left' ], true ) ) {
			echo "<span class='elementor-icon'>";
            Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
            echo "</span>";
		}

		if ( $context === 'right' && in_array( $data['icon_position'], [ 'both', 'right' ], true ) ) {
			echo "<span class='elementor-icon'>";
			Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
            echo "</span>";
		}
	}

	protected function traits_btn_render( $data ) {
		$layout       = $data['layout'];
		$button_text  = $data['button_text'];
		$button_text2 = $data['button_text2'] ?? null;
		$btn_class    = "raw-addons-btn btn-target-animation";

		if ( ! empty( $data['btn_size'] ) ) {
			$btn_class .= " btn-size-" . $data['btn_size'];
		}

		$align = 'elementor-align-' . $data['align'];
		?>
        <div class="raw-addons-button-wrapper <?php echo esc_attr( $align ); ?>">
            <a class="raw-addons-btn-link" <?php Fns::link_attr( $data['link'] ); ?>>
                <div class="<?php echo esc_attr( $btn_class ) ?>">
					<?php
					//Print span layout specific
					$this->print_span( $layout );

					//Print left button conditionally
					$this->button_icon( $data );
					?>
                    <?php if( $button_text ) : ?>
                        <span class="btn-label"><?php echo esc_html( $button_text ); ?></span>
                    <?php endif; ?>

					<?php if ( $button_text2 && in_array( $layout, $this->dual_layout ) ) : ?>
                        <span class="dual-label"><?php echo esc_html( $button_text2 ); ?></span>
					<?php endif; ?>

					<?php
					//Print right button conditionally
					$this->button_icon( $data, 'right' ); ?>
                </div>
            </a>
        </div>
		<?php
	}
}