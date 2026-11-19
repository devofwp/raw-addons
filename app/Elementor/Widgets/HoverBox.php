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
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HoverBox extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Hover Box', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-hover-box';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-mouse-pointer';
	}

	public function get_keywords() {
		return [ 'hover', 'box', 'reveal', 'overlay', 'card', 'effect' ];
	}

	protected function register_controls() {
		$this->normal_state_section();
		$this->hover_state_section();
		$this->settings_section();
		$this->style_box();
		$this->style_normal();
		$this->style_hover();
	}

	protected function normal_state_section() {
		$this->start_controls_section(
			'sec_normal',
			[
				'label' => esc_html__( 'Normal State', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'normal_icon_type',
			[
				'label'       => esc_html__( 'Icon Type', 'raw-addons' ),
				'description' => esc_html__( 'Shows an icon, an image or nothing above the title before hover.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'icon',
				'options'     => [
					'none'  => esc_html__( 'None', 'raw-addons' ),
					'icon'  => esc_html__( 'Icon', 'raw-addons' ),
					'image' => esc_html__( 'Image', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'normal_icon',
			[
				'label'     => esc_html__( 'Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [ 'value' => 'fas fa-bolt', 'library' => 'fa-solid' ],
				'condition' => [ 'normal_icon_type' => 'icon' ],
			]
		);

		$this->add_control(
			'normal_image',
			[
				'label'     => esc_html__( 'Image', 'raw-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => [ 'url' => Utils::get_placeholder_image_src() ],
				'condition' => [ 'normal_icon_type' => 'image' ],
			]
		);

		$this->add_control(
			'normal_title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Creative Design', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'normal_description',
			[
				'label'       => esc_html__( 'Description', 'raw-addons' ),
				'description' => esc_html__( 'Text shown before hover. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Short description for the normal state.', 'raw-addons' ),
				'rows'        => 4,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'normal_bg',
				'label'    => esc_html__( 'Background', 'raw-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-hover-box .hb-normal',
			]
		);

		$this->end_controls_section();
	}

	protected function hover_state_section() {
		$this->start_controls_section(
			'sec_hover',
			[
				'label' => esc_html__( 'Hover State', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'hover_icon_type',
			[
				'label'       => esc_html__( 'Icon Type', 'raw-addons' ),
				'description' => esc_html__( 'Shows an icon, an image or nothing in the content revealed on hover.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'icon',
				'options'     => [
					'none'  => esc_html__( 'None', 'raw-addons' ),
					'icon'  => esc_html__( 'Icon', 'raw-addons' ),
					'image' => esc_html__( 'Image', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'hover_icon',
			[
				'label'     => esc_html__( 'Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ],
				'condition' => [ 'hover_icon_type' => 'icon' ],
			]
		);

		$this->add_control(
			'hover_image',
			[
				'label'     => esc_html__( 'Image', 'raw-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => [ 'url' => Utils::get_placeholder_image_src() ],
				'condition' => [ 'hover_icon_type' => 'image' ],
			]
		);

		$this->add_control(
			'hover_title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'We Are Awesome', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'hover_description',
			[
				'label'       => esc_html__( 'Description', 'raw-addons' ),
				'description' => esc_html__( 'Text revealed when the visitor hovers over the box.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Description revealed on hover. Make it compelling!', 'raw-addons' ),
				'rows'        => 4,
			]
		);

		$this->add_control(
			'hover_button_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'description' => esc_html__( 'Button shown on hover. Leave empty to hide the button.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Learn More', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'hover_link',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'description'   => esc_html__( 'Where the hover button points. Without a link the button is not clickable.', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => 'https://your-link.com',
				'show_external' => true,
				'default'       => [ 'url' => '' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'hover_bg',
				'label'    => esc_html__( 'Background', 'raw-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-hover-box .hb-hover',
			]
		);

		$this->end_controls_section();
	}

	protected function settings_section() {
		$this->start_controls_section(
			'sec_settings',
			[
				'label' => esc_html__( 'Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'hover_effect',
			[
				'label'        => esc_html__( 'Hover Effect', 'raw-addons' ),
				'description'  => esc_html__( 'How the hover content replaces the normal content.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade',
				'options'      => [
					'fade'     => esc_html__( 'Fade', 'raw-addons' ),
					'slide-up' => esc_html__( 'Slide Up', 'raw-addons' ),
					'scale'    => esc_html__( 'Scale', 'raw-addons' ),
				],
				'prefix_class' => 'hoverbox-effect-',
			]
		);

		$this->add_responsive_control(
			'box_height',
			[
				'label'       => esc_html__( 'Box Height', 'raw-addons' ),
				'description' => esc_html__( 'Fixed height of the box; both states share this height.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', 'vh' ],
				'default'     => [ 'unit' => 'px', 'size' => 280 ],
				'range'       => [ 'px' => [ 'min' => 100, 'max' => 800 ] ],
				'selectors'   => [ '{{WRAPPER}} .raw-addons-hover-box' => 'height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_box() {
		$this->start_controls_section(
			'sec_style_box',
			[
				'label' => esc_html__( 'Box', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'box_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-hover-box'         => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
					'{{WRAPPER}} .raw-addons-hover-box .hb-normal' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-hover-box .hb-hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'box_shadow', 'selector' => '{{WRAPPER}} .raw-addons-hover-box' ]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'box_border', 'selector' => '{{WRAPPER}} .raw-addons-hover-box' ]
		);

		$this->end_controls_section();
	}

	protected function style_normal() {
		$this->start_controls_section(
			'sec_style_normal',
			[
				'label' => esc_html__( 'Normal State', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'normal_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-hover-box .hb-normal' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'normal_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-normal' => 'text-align: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		$this->add_control(
			'normal_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-normal .hb-icon i' => 'color: {{VALUE}};' ],
				'condition' => [ 'normal_icon_type' => 'icon' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'normal_title_typo', 'label' => esc_html__( 'Title Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-hover-box .hb-normal .hb-title' ]
		);

		$this->add_control(
			'normal_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-normal .hb-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'normal_desc_typo', 'label' => esc_html__( 'Description Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-hover-box .hb-normal .hb-desc' ]
		);

		$this->add_control(
			'normal_desc_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Description Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-normal .hb-desc' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_hover() {
		$this->start_controls_section(
			'sec_style_hover',
			[
				'label' => esc_html__( 'Hover State', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'hover_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'hover_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover' => 'text-align: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		$this->add_control(
			'hover_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-icon i' => 'color: {{VALUE}};' ],
				'condition' => [ 'hover_icon_type' => 'icon' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'hover_title_typo', 'label' => esc_html__( 'Title Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-title' ]
		);

		$this->add_control(
			'hover_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'hover_desc_typo', 'label' => esc_html__( 'Description Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-desc' ]
		);

		$this->add_control(
			'hover_desc_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Description Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-desc' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'hover_btn_typo', 'label' => esc_html__( 'Button Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-btn' ]
		);

		$this->start_controls_tabs( 'hover_btn_tabs' );

		$this->start_controls_tab( 'hover_btn_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'hover_btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'hover_btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-btn' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'hover_btn_hover', [ 'label' => __( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'hover_btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-btn:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'hover_btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-btn:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'hover_btn_padding',
			[
				'label'      => esc_html__( 'Button Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'hover_btn_radius',
			[
				'label'      => esc_html__( 'Button Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-hover-box .hb-hover .hb-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/hover-box/default', $data );
	}
}
