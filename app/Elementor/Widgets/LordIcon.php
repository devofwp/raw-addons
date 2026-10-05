<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LordIcon extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Lord Icon', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-lord-icon';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-cpu';
	}

	public function get_keywords() {
		return [ 'lord', 'icon', 'animated', 'lottie', 'lordicon', 'raw' ];
	}

	public function get_script_depends() {
		return [ 'lordicon-player' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Lord Icon', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Display Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Bare Icon', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Circle Background', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Rounded Square', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Icon + Title', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Icon + Title + Text', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Colored Card', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Large Hero', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Icon with Badge', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Button Style', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Outlined Border', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'icon_src',
			[
				'label'       => esc_html__( 'Icon JSON URL', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://cdn.lordicon.com/XXXXX.json',
				'default'     => [ 'url' => 'https://cdn.lordicon.com/lupuorrc.json' ],
				'description' => esc_html__( 'Paste the LordIcon CDN JSON URL from lordicon.com.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'trigger',
			[
				'label'   => esc_html__( 'Animation Trigger', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'hover',
				'options' => [
					'hover'      => esc_html__( 'Hover', 'raw-addons' ),
					'click'      => esc_html__( 'Click', 'raw-addons' ),
					'loop'       => esc_html__( 'Loop', 'raw-addons' ),
					'loop-on-hover' => esc_html__( 'Loop on Hover', 'raw-addons' ),
					'morph'      => esc_html__( 'Morph', 'raw-addons' ),
					'boomerang'  => esc_html__( 'Boomerang', 'raw-addons' ),
					'sequence'   => esc_html__( 'Sequence', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 24, 'max' => 320 ] ],
				'default'    => [ 'size' => 80 ],
				'selectors'  => [
					'{{WRAPPER}} lord-icon' => 'width: {{SIZE}}px; height: {{SIZE}}px;',
				],
			]
		);

		$this->add_control(
			'primary_color',
			[
				'label'   => esc_html__( 'Primary Color', 'raw-addons' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#3b82f6',
			]
		);

		$this->add_control(
			'secondary_color',
			[
				'label'   => esc_html__( 'Secondary Color', 'raw-addons' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#a855f7',
			]
		);

		$this->add_control(
			'stroke',
			[
				'label'   => esc_html__( 'Stroke Weight', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'regular',
				'options' => [
					'light'   => esc_html__( 'Light (50)', 'raw-addons' ),
					'regular' => esc_html__( 'Regular (100)', 'raw-addons' ),
					'bold'    => esc_html__( 'Bold (150)', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'title',
			[
				'label'     => esc_html__( 'Title', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Icon Title', 'raw-addons' ),
				'condition' => [ 'layout' => [ 'layout-4', 'layout-5', 'layout-6', 'layout-9' ] ],
			]
		);

		$this->add_control(
			'description',
			[
				'label'     => esc_html__( 'Description', 'raw-addons' ),
				'type'      => Controls_Manager::TEXTAREA,
				'default'   => esc_html__( 'A short description below the icon.', 'raw-addons' ),
				'condition' => [ 'layout' => [ 'layout-5', 'layout-6' ] ],
			]
		);

		$this->add_control(
			'badge_text',
			[
				'label'     => esc_html__( 'Badge Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'New', 'raw-addons' ),
				'condition' => [ 'layout' => 'layout-8' ],
			]
		);

		$this->add_control(
			'link',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'show_external' => true,
				'condition'     => [ 'layout' => 'layout-9' ],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => esc_html__( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => esc_html__( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'default'   => 'center',
				'selectors' => [ '{{WRAPPER}} .li-wrap' => 'text-align: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'icon_bg',
			[
				'label'     => esc_html__( 'Icon Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .li-icon-wrap' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'icon_padding',
			[
				'label'      => esc_html__( 'Icon Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .li-icon-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'icon_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .li-icon-wrap, {{WRAPPER}} .li-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'selector' => '{{WRAPPER}} .li-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .li-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Description Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .li-desc' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .li-card, {{WRAPPER}} .li-icon-wrap',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/lord-icon/default', $settings );
	}
}
