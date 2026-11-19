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

class CreativeButton extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Creative Button', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-creative-button';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-wand-2';
	}

	public function get_keywords() {
		return [ 'creative', 'button', 'animated', 'hover', 'effect', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Creative Button', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Style', 'raw-addons' ),
				'description' => esc_html__( 'Changes the button’s look and its hover animation.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Liquid Fill', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Shimmer Sweep', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Border Draw', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Split Reveal', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Neon Glow', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — 3D Press', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Ripple Wave', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Gradient Rotate', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Magnetic Ring', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Slide Up Text', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'   => esc_html__( 'Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Click Me', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_url',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'default'       => [ 'url' => '#' ],
				'show_external' => true,
			]
		);

		$this->add_control(
			'icon',
			[
				'label' => esc_html__( 'Icon', 'raw-addons' ),
				'type'  => Controls_Manager::ICONS,
			]
		);

		$this->add_control(
			'icon_position',
			[
				'label'       => esc_html__( 'Icon Position', 'raw-addons' ),
				'description' => esc_html__( 'Places the icon before or after the button text.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'right',
				'options'     => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
				],
				'condition'   => [ 'icon[value]!' => '' ],
			]
		);

		$this->add_control(
			'button_size',
			[
				'label'       => esc_html__( 'Size', 'raw-addons' ),
				'description' => esc_html__( 'Preset padding and font size for the button.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'md',
				'options'     => [
					'sm' => esc_html__( 'Small', 'raw-addons' ),
					'md' => esc_html__( 'Medium', 'raw-addons' ),
					'lg' => esc_html__( 'Large', 'raw-addons' ),
					'xl' => esc_html__( 'X-Large', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => esc_html__( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center'     => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'flex-end'   => [ 'title' => esc_html__( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'default'   => 'center',
				'selectors' => [ '{{WRAPPER}} .cb-wrap' => 'justify-content: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Button Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typo',
				'selector' => '{{WRAPPER}} .cb-btn',
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .cb-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .cb-btn' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_accent',
			[
				'label'       => esc_html__( 'Accent / Effect Color', 'raw-addons' ),
				'description' => esc_html__( 'Colour used by the style’s effect, such as the fill, border or glow.', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'selectors'   => [
					'{{WRAPPER}} .cb-btn' => '--cb-accent: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .cb-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'btn_shadow',
				'selector' => '{{WRAPPER}} .cb-btn',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/creative-button/default', $settings );
	}
}
