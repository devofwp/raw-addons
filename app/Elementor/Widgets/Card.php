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
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Card extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Card', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-card';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-box';
	}

	public function get_keywords() {
		return [ 'card', 'box', 'content', 'image', 'post' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_card();
		$this->style_image();
		$this->style_badge();
		$this->style_title();
		$this->style_text();
		$this->style_button();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Card', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Layout', 'raw-addons' ),
				'description' => esc_html__( 'Image on top, text laid over the image, or image beside the text.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'style-1',
				'options'     => [
					'style-1' => esc_html__( 'Style 1 — Image Top', 'raw-addons' ),
					'style-2' => esc_html__( 'Style 2 — Image Overlay', 'raw-addons' ),
					'style-3' => esc_html__( 'Style 3 — Horizontal', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'image',
			[
				'label'       => esc_html__( 'Image', 'raw-addons' ),
				'description' => esc_html__( 'Only an image picked from the Media Library is shown; the placeholder is not.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => Utils::get_placeholder_image_src() ],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'    => 'thumbnail',
				'default' => 'large',
			]
		);

		$this->add_control(
			'badge_text',
			[
				'label'       => esc_html__( 'Badge Text', 'raw-addons' ),
				'description' => esc_html__( 'Small label shown above the title. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Card Title', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'       => esc_html__( 'Title Tag', 'raw-addons' ),
				'description' => esc_html__( 'HTML tag that wraps the title, for the page’s heading structure.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'h3',
				'options'     => [
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'h6'  => 'H6',
					'div' => 'div',
					'p'   => 'p',
				],
			]
		);

		$this->add_control(
			'content',
			[
				'label'       => esc_html__( 'Description', 'raw-addons' ),
				'description' => esc_html__( 'Text shown below the title. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'default'     => esc_html__( 'Add a short description for this card item.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'link',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'description'   => esc_html__( 'Links the title and shows the button. Leave empty for no link.', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => 'https://your-link.com',
				'show_external' => true,
				'dynamic'       => [ 'active' => true ],
				'default'       => [ 'url' => '' ],
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to hide the button.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Read More', 'raw-addons' ),
				'label_block' => true,
				'condition'   => [ 'link[url]!' => '' ],
			]
		);

		$this->add_control(
			'button_icon',
			[
				'label'       => esc_html__( 'Button Icon', 'raw-addons' ),
				'description' => esc_html__( 'Shown after the button text.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => 'fas fa-arrow-right', 'library' => 'fa-solid' ],
				'condition'   => [ 'link[url]!' => '' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_card() {
		$this->start_controls_section(
			'sec_style_card',
			[
				'label' => esc_html__( 'Card Box', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'text_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-card' => 'text-align: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Content Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-card .card-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ],
			]
		);

		$this->start_controls_tabs( 'card_tabs' );

		$this->start_controls_tab( 'card_tab_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg',
				'label'    => esc_html__( 'Background', 'raw-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-card',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'card_border', 'selector' => '{{WRAPPER}} .raw-addons-card' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .raw-addons-card' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'card_tab_hover', [ 'label' => __( 'Hover', 'raw-addons' ) ] );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg_hover',
				'label'    => esc_html__( 'Background', 'raw-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-card:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'card_shadow_hover', 'selector' => '{{WRAPPER}} .raw-addons-card:hover' ]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_image() {
		$this->start_controls_section(
			'sec_style_image',
			[
				'label' => esc_html__( 'Image', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label'       => esc_html__( 'Image Height', 'raw-addons' ),
				'description' => esc_html__( 'Crops the image to this height without stretching it.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', 'vh' ],
				'range'       => [ 'px' => [ 'min' => 50, 'max' => 600 ] ],
				'selectors'   => [ '{{WRAPPER}} .raw-addons-card .card-image img' => 'height: {{SIZE}}{{UNIT}}; object-fit: cover; width: 100%;' ],
			]
		);

		$this->add_control(
			'image_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-card .card-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_badge() {
		$this->start_controls_section(
			'sec_style_badge',
			[
				'label'     => esc_html__( 'Badge', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'badge_text!' => '' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'badge_typo', 'selector' => '{{WRAPPER}} .raw-addons-card .card-badge' ]
		);

		$this->add_control(
			'badge_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-card .card-badge' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'badge_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-card .card-badge' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'badge_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-card .card-badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'badge_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-card .card-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_title() {
		$this->start_controls_section(
			'sec_style_title',
			[
				'label' => esc_html__( 'Title', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .raw-addons-card .card-title' ]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-card .card-title, {{WRAPPER}} .raw-addons-card .card-title a' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-card:hover .card-title'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-card:hover .card-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'title_margin',
			[
				'label'      => esc_html__( 'Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-card .card-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_text() {
		$this->start_controls_section(
			'sec_style_text',
			[
				'label' => esc_html__( 'Description', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'text_typo', 'selector' => '{{WRAPPER}} .raw-addons-card .card-text' ]
		);

		$this->add_control(
			'text_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-card .card-text' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'text_margin',
			[
				'label'      => esc_html__( 'Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-card .card-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_button() {
		$this->start_controls_section(
			'sec_style_btn',
			[
				'label'     => esc_html__( 'Button', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'link[url]!' => '' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'btn_typo', 'selector' => '{{WRAPPER}} .raw-addons-card .card-btn' ]
		);

		$this->add_responsive_control(
			'btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-card .card-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'btn_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-card .card-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->start_controls_tabs( 'btn_tabs' );

		$this->start_controls_tab( 'btn_tab_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-card .card-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-card .card-btn' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'btn_border', 'selector' => '{{WRAPPER}} .raw-addons-card .card-btn' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'btn_tab_hover', [ 'label' => __( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-card .card-btn:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-card .card-btn:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'btn_border_hover', 'selector' => '{{WRAPPER}} .raw-addons-card .card-btn:hover' ]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings_for_display();
		Fns::get_template( 'elementor/card/default', $data );
	}
}
