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

class FlipBox extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Flip Box', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-flip-box';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-flip-vertical-2';
	}

	public function get_keywords() {
		return [ 'flip', 'box', 'card', 'hover', '3d', 'rotate' ];
	}

	protected function register_controls() {
		$this->front_face_section();
		$this->back_face_section();
		$this->settings_section();
		$this->style_box();
		$this->style_front();
		$this->style_back();
	}

	protected function front_face_section() {
		$this->start_controls_section(
			'sec_front',
			[
				'label' => esc_html__( 'Front Face', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'front_icon_type',
			[
				'label'       => esc_html__( 'Icon Type', 'raw-addons' ),
				'description' => esc_html__( 'Shows an icon, an image or nothing above the front title.', 'raw-addons' ),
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
			'front_icon',
			[
				'label'     => esc_html__( 'Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ],
				'condition' => [ 'front_icon_type' => 'icon' ],
			]
		);

		$this->add_control(
			'front_image',
			[
				'label'     => esc_html__( 'Image', 'raw-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => [ 'url' => Utils::get_placeholder_image_src() ],
				'condition' => [ 'front_icon_type' => 'image' ],
			]
		);

		$this->add_control(
			'front_title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Front Title', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'front_description',
			[
				'label'       => esc_html__( 'Description', 'raw-addons' ),
				'description' => esc_html__( 'Text below the front title. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Add some description for the front face.', 'raw-addons' ),
				'rows'        => 4,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'front_bg',
				'label'    => esc_html__( 'Background', 'raw-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-flip-box .flip-front',
			]
		);

		$this->end_controls_section();
	}

	protected function back_face_section() {
		$this->start_controls_section(
			'sec_back',
			[
				'label' => esc_html__( 'Back Face', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'back_icon_type',
			[
				'label'       => esc_html__( 'Icon Type', 'raw-addons' ),
				'description' => esc_html__( 'Shows an icon, an image or nothing above the back title.', 'raw-addons' ),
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
			'back_icon',
			[
				'label'     => esc_html__( 'Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [ 'value' => 'fas fa-heart', 'library' => 'fa-solid' ],
				'condition' => [ 'back_icon_type' => 'icon' ],
			]
		);

		$this->add_control(
			'back_image',
			[
				'label'     => esc_html__( 'Image', 'raw-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => [ 'url' => Utils::get_placeholder_image_src() ],
				'condition' => [ 'back_icon_type' => 'image' ],
			]
		);

		$this->add_control(
			'back_title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Back Title', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'back_description',
			[
				'label'       => esc_html__( 'Description', 'raw-addons' ),
				'description' => esc_html__( 'Text below the back title. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Add some description for the back face.', 'raw-addons' ),
				'rows'        => 4,
			]
		);

		$this->add_control(
			'back_button_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'description' => esc_html__( 'The button shows only when both this and Button Link are set.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Get Started', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'back_link',
			[
				'label'         => esc_html__( 'Button Link', 'raw-addons' ),
				'description'   => esc_html__( 'Leave empty to hide the button.', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => 'https://your-link.com',
				'show_external' => true,
				'default'       => [ 'url' => '' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'back_bg',
				'label'    => esc_html__( 'Background', 'raw-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-flip-box .flip-back',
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
			'flip_direction',
			[
				'label'        => esc_html__( 'Flip Direction', 'raw-addons' ),
				'description'  => esc_html__( 'The axis the box turns on when it flips.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'horizontal',
				'options'      => [
					'horizontal' => esc_html__( 'Left ↔ Right', 'raw-addons' ),
					'vertical'   => esc_html__( 'Top ↕ Bottom', 'raw-addons' ),
				],
				'prefix_class' => 'flip-direction-',
			]
		);

		$this->add_control(
			'flip_trigger',
			[
				'label'        => esc_html__( 'Flip Trigger', 'raw-addons' ),
				'description'  => esc_html__( 'Hover flips while the pointer is over it; Click toggles on each click.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'hover',
				'options'      => [
					'hover' => esc_html__( 'On Hover', 'raw-addons' ),
					'click' => esc_html__( 'On Click', 'raw-addons' ),
				],
				'prefix_class' => 'flip-trigger-',
			]
		);

		$this->add_responsive_control(
			'box_height',
			[
				'label'      => esc_html__( 'Box Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'default'    => [ 'unit' => 'px', 'size' => 300 ],
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 800 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-flip-box' => 'height: {{SIZE}}{{UNIT}};' ],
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
					'{{WRAPPER}} .raw-addons-flip-box .flip-front' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-flip-box .flip-back'  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'box_shadow', 'selector' => '{{WRAPPER}} .raw-addons-flip-box' ]
		);

		$this->end_controls_section();
	}

	protected function style_front() {
		$this->start_controls_section(
			'sec_style_front',
			[
				'label' => esc_html__( 'Front Face', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'front_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-flip-box .flip-front' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'front_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-front' => 'text-align: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		$this->add_control(
			'front_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-front .face-icon i' => 'color: {{VALUE}};' ],
				'condition' => [ 'front_icon_type' => 'icon' ],
			]
		);

		$this->add_responsive_control(
			'front_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 150 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-flip-box .flip-front .face-icon i' => 'font-size: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'front_icon_type' => 'icon' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'front_title_typo', 'label' => esc_html__( 'Title Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-flip-box .flip-front .face-title' ]
		);

		$this->add_control(
			'front_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-front .face-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'front_desc_typo', 'label' => esc_html__( 'Description Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-flip-box .flip-front .face-desc' ]
		);

		$this->add_control(
			'front_desc_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Description Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-front .face-desc' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_back() {
		$this->start_controls_section(
			'sec_style_back',
			[
				'label' => esc_html__( 'Back Face', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'back_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'back_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back' => 'text-align: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		$this->add_control(
			'back_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-icon i' => 'color: {{VALUE}};' ],
				'condition' => [ 'back_icon_type' => 'icon' ],
			]
		);

		$this->add_responsive_control(
			'back_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 150 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-icon i' => 'font-size: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'back_icon_type' => 'icon' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'back_title_typo', 'label' => esc_html__( 'Title Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-title' ]
		);

		$this->add_control(
			'back_title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'back_desc_typo', 'label' => esc_html__( 'Description Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-desc' ]
		);

		$this->add_control(
			'back_desc_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Description Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-desc' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'back_btn_typo', 'label' => esc_html__( 'Button Typography', 'raw-addons' ), 'selector' => '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-btn' ]
		);

		$this->start_controls_tabs( 'back_btn_tabs' );

		$this->start_controls_tab( 'back_btn_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'back_btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'back_btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-btn' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'back_btn_border', 'selector' => '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-btn' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'back_btn_hover', [ 'label' => __( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'back_btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-btn:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'back_btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-btn:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'back_btn_padding',
			[
				'label'      => esc_html__( 'Button Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'back_btn_radius',
			[
				'label'      => esc_html__( 'Button Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-flip-box .flip-back .face-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/flip-box/default', $data );
	}
}
