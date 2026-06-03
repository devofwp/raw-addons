<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LoopTab extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Loop Tab', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-loop-tab';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-repeat';
	}

	public function get_keywords() {
		return [ 'tab', 'loop', 'cycle', 'auto', 'toggle', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Loop Tab', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Tab Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Top Tabs', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Left Side', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Right Side', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Bottom Tabs', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Pill Tabs', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Underline Tabs', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Card Tabs', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Accordion', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Step Numbered', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Dropdown Select', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'tab_title',
			[
				'label'   => esc_html__( 'Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Tab Title', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'tab_icon',
			[
				'label' => esc_html__( 'Icon', 'raw-addons' ),
				'type'  => Controls_Manager::ICONS,
			]
		);

		$repeater->add_control(
			'content_type',
			[
				'label'   => esc_html__( 'Content Type', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'text',
				'options' => [
					'text'  => esc_html__( 'Text / HTML', 'raw-addons' ),
					'image' => esc_html__( 'Image', 'raw-addons' ),
				],
			]
		);

		$repeater->add_control(
			'content',
			[
				'label'     => esc_html__( 'Content', 'raw-addons' ),
				'type'      => Controls_Manager::WYSIWYG,
				'default'   => esc_html__( 'Tab content goes here. Add text, images, and other elements.', 'raw-addons' ),
				'condition' => [ 'content_type' => 'text' ],
			]
		);

		$repeater->add_control(
			'tab_image',
			[
				'label'     => esc_html__( 'Image', 'raw-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'condition' => [ 'content_type' => 'image' ],
			]
		);

		$repeater->add_control(
			'badge',
			[
				'label'       => esc_html__( 'Badge', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'New', 'raw-addons' ),
			]
		);

		$this->add_control(
			'tabs',
			[
				'label'       => esc_html__( 'Tabs', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'tab_title' => esc_html__( 'Design', 'raw-addons' ), 'content' => esc_html__( 'Beautiful UI/UX design that captures user attention.', 'raw-addons' ) ],
					[ 'tab_title' => esc_html__( 'Develop', 'raw-addons' ), 'content' => esc_html__( 'Clean and scalable code for every project.', 'raw-addons' ) ],
					[ 'tab_title' => esc_html__( 'Deploy', 'raw-addons' ), 'content' => esc_html__( 'Fast and reliable deployment to any platform.', 'raw-addons' ) ],
				],
				'title_field' => '{{{ tab_title }}}',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_loop',
			[
				'label' => esc_html__( 'Auto Loop', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'auto_play',
			[
				'label'        => esc_html__( 'Auto Play', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'interval',
			[
				'label'     => esc_html__( 'Interval (ms)', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 3000,
				'min'       => 1000,
				'max'       => 20000,
				'step'      => 500,
				'condition' => [ 'auto_play' => 'yes' ],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'        => esc_html__( 'Pause on Hover', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'auto_play' => 'yes' ],
			]
		);

		$this->add_control(
			'show_progress',
			[
				'label'        => esc_html__( 'Show Progress Bar', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'auto_play' => 'yes' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style_nav',
			[
				'label' => esc_html__( 'Tab Nav', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'nav_typo',
				'selector' => '{{WRAPPER}} .lt-nav-btn',
			]
		);

		$this->add_control(
			'nav_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .lt-nav-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'nav_active_color',
			[
				'label'     => esc_html__( 'Active Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .lt-nav-btn.is-active' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'nav_active_bg',
			[
				'label'     => esc_html__( 'Active Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .lt-nav-btn.is-active' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .lt-nav-btn.is-active::after' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style_panel',
			[
				'label' => esc_html__( 'Content Panel', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'panel_bg',
				'selector' => '{{WRAPPER}} .lt-panel',
			]
		);

		$this->add_responsive_control(
			'panel_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .lt-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'panel_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .lt-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'panel_shadow',
				'selector' => '{{WRAPPER}} .lt-panel',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/loop-tab/default', $settings );
	}
}
