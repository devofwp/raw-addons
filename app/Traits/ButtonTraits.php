<?php
/**
 * PostTraits
 */

namespace TLPFoodMenu\Traits;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

use Elementor\Icons_Manager;
use TLPFoodMenu\Helper\Fns;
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
				'type'         => 'tlp-food-menu-image-select',
				'label'        => esc_html__( 'Choose Layout', 'tlp-food-menu' ),
				'description'  => esc_html__( 'Choose layout', 'tlp-food-menu' ),
				'options'      => [
					'default'      => [
						'title' => esc_html__( 'Default Button', 'tlp-food-menu' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/button/button.svg' ) ),
					],
					'ripple'       => [
						'title'  => esc_html__( 'Ripple Button', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/ripple.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'gradient'     => [
						'title'  => esc_html__( 'Gradient Button', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/gradient.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'liquid'       => [
						'title'  => esc_html__( 'Liquid Button', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/liquid.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'snake-border' => [
						'title'  => esc_html__( 'Snake Border Button', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/border.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],
					'open-close'   => [
						'title'  => esc_html__( 'Open Close Button', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/open-close.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],

					'outline' => [
						'title'  => esc_html__( 'Outline Button', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/outline.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],

					'creative' => [
						'title'  => esc_html__( 'Creative Button', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/creative.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],

					'slide-border' => [
						'title'  => esc_html__( 'Slide Border', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide-border.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],

					'fill-border' => [
						'title'  => esc_html__( 'Fill Border', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/fill-border.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],

					'slide-bg' => [
						'title'  => esc_html__( 'Slide Background', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide-bg.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],

					'slide-cricle' => [
						'title'  => esc_html__( 'Slide Circle', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide-cricle.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],

					'slide' => [
						'title'  => esc_html__( 'Slide Text Button', 'tlp-food-menu' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide.svg' ) ),
						'is_pro' => ! TLPFoodMenu()->has_pro()
					],

				],
				'classes'      => 'tlp-food-menu-col-3',
				'default'      => 'default',
				'prefix_class' => 'foodmenu-btn-',
				'render_type'  => 'template',
			]
		);

		$object->add_control(
			'ripple_animation',
			[
				'label'        => esc_html__( 'Ripple Animation', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					''                   => esc_html__( '-Select-', 'tlp-food-menu' ),
					'ripple-hover-pulse' => esc_html__( 'Ripple Hover Pulse', 'tlp-food-menu' ),
					'ripple-bordered'    => esc_html__( 'Ripple Bordered', 'tlp-food-menu' ),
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
				'label'        => esc_html__( 'Slide Direction', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'to-top'    => esc_html__( 'To top', 'tlp-food-menu' ),
					'to-bottom' => esc_html__( 'To bottom', 'tlp-food-menu' ),
					'to-right'  => esc_html__( 'To right', 'tlp-food-menu' ),
					'to-left'   => esc_html__( 'To left', 'tlp-food-menu' ),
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
				'label'        => esc_html__( 'Direction', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'horizontal' => esc_html__( 'Horizontal', 'tlp-food-menu' ),
					'vertical'   => esc_html__( 'Vertical', 'tlp-food-menu' ),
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
				'label'       => esc_html__( 'Button Text', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Read More', 'tlp-food-menu' ),
				'dynamic'     => [
					'active' => true,
				],
			]
		);

		$object->add_control(
			'button_text2',
			[
				'label'       => esc_html__( 'Button Text 2', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Click!', 'tlp-food-menu' ),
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
				'label'         => __( 'Button Link', 'tlp-food-menu' ),
				'type'          => Controls_Manager::URL,
				'label_block'   => false,
				'placeholder'   => __( 'https://your-link.com', 'tlp-food-menu' ),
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
				'label'   => esc_html__( 'Size', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'md',
				'options' => [
					'xs' => esc_html__( 'Extra Small', 'elementor' ),
					'sm' => esc_html__( 'Small', 'elementor' ),
					'md' => esc_html__( 'Medium', 'elementor' ),
					'lg' => esc_html__( 'Large', 'elementor' ),
					'xl' => esc_html__( 'Extra Large', 'elementor' ),
				],
			]
		);

		$object->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Position', 'elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left'    => [
						'title' => esc_html__( 'Left', 'elementor' ),
						'icon'  => 'eicon-h-align-left',
					],
					'center'  => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-h-align-center',
					],
					'right'   => [
						'title' => esc_html__( 'Right', 'elementor' ),
						'icon'  => 'eicon-h-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Stretch', 'elementor' ),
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
				'label'     => esc_html__( 'Alignment', 'elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'         => [
						'title' => esc_html__( 'Start', 'elementor' ),
						'icon'  => "eicon-text-align-{$start}",
					],
					'center'        => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
					'end'           => [
						'title' => esc_html__( 'End', 'elementor' ),
						'icon'  => "eicon-text-align-{$end}",
					],
					'space-between' => [
						'title' => esc_html__( 'Space between', 'elementor' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .foodmenu-btn-wrapper .raw-btn' => 'justify-content: {{VALUE}};',
				],
				'condition' => [ 'align' => 'justify' ],
			]
		);

		$object->add_control(
			'button_primary_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Primary Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} ' => '--button-primary-color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'button_secondary_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Secondary Color', 'tlp-food-menu' ),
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
				'label'    => esc_html__( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-btn',
			]
		);

		$object->add_responsive_control(
			'button_padding',
			[
				'label'      => __( 'Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$object->add_responsive_control(
			'button_radius',
			[
				'label'      => __( 'Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-btn' => '--btnBorderRadius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$object->add_responsive_control(
			'wave_pos',
			[
				'label'      => __( 'Wave Position', 'tlp-food-menu' ),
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
					'{{WRAPPER}} .foodmenu-btn' => '--wavePos:{{SIZE}}{{UNIT}};',
				],
			]
		);

		$object->add_responsive_control(
			'snake_width',
			[
				'label'      => __( 'Snake Border Width', 'tlp-food-menu' ),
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
					'{{WRAPPER}} .foodmenu-btn' => '--snakeBorderWidth:{{SIZE}}{{UNIT}};',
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
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);
		$object->add_control(
			'button_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'button_color2',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text 2 Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-btn' => '--btnText2Color: {{VALUE}}',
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
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'condition'      => [
					'layout!' => $condition,
				],
				'selector'       => '{{WRAPPER}} .foodmenu-btn',
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_color_alt',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'condition'      => [
					'layout' => $condition,
				],
				'selector'       => '{{WRAPPER}} .foodmenu-btn',
			]
		);

		$object->add_control(
			'wave_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Wave Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-btn' => '--foodmenuWaveColor: {{VALUE}}',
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
				'label'     => esc_html__( 'Snake Border 1', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-btn' => '--snakeBorder1: {{VALUE}};',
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
				'label'     => esc_html__( 'Snake Border 2', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-btn' => '--snakeBorder2: {{VALUE}};',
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
				'selector' => '{{WRAPPER}} .foodmenu-btn',
			]
		);

		$object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow',
				'label'    => __( 'Box Shadow', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-btn',
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'button_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$object->add_control(
			'button_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover_color',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'condition'      => [
					'layout!' => $condition,
				],
				'selector'       => '{{WRAPPER}} .foodmenu-btn:hover',
			]
		);
		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover_color2',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'condition'      => [
					'layout' => $condition,
				],
				'selector'       => '{{WRAPPER}} .foodmenu-btn:hover',
			]
		);

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_hover_border',
				'selector' => '{{WRAPPER}} .foodmenu-btn:hover',
			]
		);

		$object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_hover_box_shadow',
				'label'    => __( 'Box Shadow', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-btn:hover',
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
				'label'            => esc_html__( 'Icon', 'elementor' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin'             => 'inline',
				'label_block'      => false,
			]
		);

		$object->add_control(
			'icon_position',
			[
				'label'     => __( 'Icon Position', 'tlp-food-menu' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => [
					'left'  => esc_html__( 'Left', 'tlp-food-menu' ),
					'right' => esc_html__( 'Right', 'tlp-food-menu' ),
					'both'  => esc_html__( 'Both', 'tlp-food-menu' ),
				],
				'condition' => [
					'btn_icon[value]!' => '',
					'layout!'          => 'creative'
				]
			]
		);

		$object->add_control(
			'icon_size',
			[
				'label'      => __( 'Icon Size', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-btn :is(i, svg)' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'btn_icon[value]!' => '',
				]
			]
		);

		$object->add_control(
			'icon_gap',
			[
				'label'              => __( 'Icon Gap', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .foodmenu-btn :is(i, svg)' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
			'icon_translate_hover',
			[
				'label'        => esc_html__( 'Move Icon Hover', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'no',
				'return_value' => 'yes',
				'prefix_class' => 'icon-move-x-',
				'condition'    => [
					'btn_icon[value]!' => '',
				]
			]
		);

		$object->add_control(
			'btn_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-btn :is(i, svg)' => 'color: {{VALUE}}',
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
				$icon['value']   = 'raw-icon-arrow-small-right';
				$icon['library'] = 'raw-icons';
			}
			$data['icon_position'] = 'right';
		}

		if ( $context === 'left' && in_array( $data['icon_position'], [ 'both', 'left' ], true ) ) {
			Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
		}

		if ( $context === 'right' && in_array( $data['icon_position'], [ 'both', 'right' ], true ) ) {
			Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
		}
	}

	protected function traits_btn_render( $data ) {
		$layout       = $data['layout'];
		$button_text  = $data['button_text'];
		$button_text2 = $data['button_text2'] ?? null;
		$btn_class    = "foodmenu-btn btn-target-animation";

		if ( ! empty( $data['btn_size'] ) ) {
			$btn_class .= " btn-size-" . $data['btn_size'];
		}
		if ( empty( $button_text ) ) {
			return;
		}

		$align = 'elementor-align-' . $data['align'];
		?>
        <div class="foodmenu-button-wrapper <?php echo esc_attr( $align ); ?>">
            <a class="foodmenu-btn-link" <?php Fns::link_attr( $data['link'] ); ?>>
                <div class="<?php echo esc_attr( $btn_class ) ?>">
					<?php
					//Print span layout specific
					$this->print_span( $layout );

					//Print left button conditionally
					$this->button_icon( $data );
					?>
                    <span class="btn-label"><?php echo esc_html( $button_text ); ?></span>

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