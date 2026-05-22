<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AnimatedLink extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Animated Link', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-animated-link';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-anchor';
	}

	public function get_keywords() {
		return [ 'animated', 'link', 'hover', 'animation', 'anchor', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Animated Link', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Underline Slide', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Underline Center', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Fill Background', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Letter Spacing', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Glow Pulse', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Strikethrough', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Clip Reveal', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Border Draw', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Gradient Sweep', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Shimmer', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'link_text',
			[
				'label'   => esc_html__( 'Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Hover Over Me', 'raw-addons' ),
			]
		);

		$this->add_control(
			'link_url',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'default'       => [ 'url' => '#' ],
				'show_external' => true,
				'placeholder'   => esc_html__( 'https://...', 'raw-addons' ),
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
				'label'     => esc_html__( 'Icon Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
				],
				'condition' => [ 'icon[value]!' => '' ],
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
				'selectors' => [ '{{WRAPPER}} .al-wrap' => 'text-align: {{VALUE}};' ],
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

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'link_typo',
				'selector' => '{{WRAPPER}} .al-link',
			]
		);

		$this->add_control(
			'link_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .al-link' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'link_hover_color',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .al-link:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Accent / Effect Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#3b82f6',
				'selectors' => [
					'{{WRAPPER}} .al-link::after'  => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .al-link::before' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/animated-link/default', $settings );
	}
}
