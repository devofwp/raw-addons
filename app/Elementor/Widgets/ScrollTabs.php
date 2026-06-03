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

class ScrollTabs extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Scroll Tabs', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-scroll-tabs';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-rows-2';
	}

	public function get_keywords() {
		return [ 'scroll', 'tabs', 'sticky', 'navigation', 'anchor', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Scroll Tabs', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Nav Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Top Sticky Bar', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Left Sidebar', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Numbered Steps', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Timeline Dots', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Progress Bar', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Pill Nav', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Breadcrumb Path', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Card Preview Nav', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Floating Bubbles', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Thumbnail Nav', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'tab_title',
			[
				'label'   => esc_html__( 'Tab Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Section', 'raw-addons' ),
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
			'thumbnail',
			[
				'label' => esc_html__( 'Thumbnail (layout-10)', 'raw-addons' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$repeater->add_control(
			'content',
			[
				'label'   => esc_html__( 'Section Content', 'raw-addons' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'Section content goes here.', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'section_bg',
			[
				'label'   => esc_html__( 'Section Background', 'raw-addons' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#ffffff',
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Sections', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'tab_title' => esc_html__( 'Introduction', 'raw-addons' ), 'content' => esc_html__( 'First section content.', 'raw-addons' ), 'section_bg' => '#ffffff' ],
					[ 'tab_title' => esc_html__( 'Features', 'raw-addons' ),    'content' => esc_html__( 'Second section content.', 'raw-addons' ), 'section_bg' => '#f8fafc' ],
					[ 'tab_title' => esc_html__( 'Pricing', 'raw-addons' ),     'content' => esc_html__( 'Third section content.', 'raw-addons' ), 'section_bg' => '#eff6ff' ],
					[ 'tab_title' => esc_html__( 'Contact', 'raw-addons' ),     'content' => esc_html__( 'Fourth section content.', 'raw-addons' ), 'section_bg' => '#f0fdf4' ],
				],
				'title_field' => '{{{ tab_title }}}',
			]
		);

		$this->add_control(
			'sticky_offset',
			[
				'label'   => esc_html__( 'Sticky Top Offset (px)', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 0,
				'min'     => 0,
				'max'     => 200,
			]
		);

		$this->add_control(
			'section_min_height',
			[
				'label'      => esc_html__( 'Section Min Height (vh)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => [ 'px' => [ 'min' => 20, 'max' => 100 ] ],
				'default'    => [ 'size' => 60 ],
				'selectors'  => [ '{{WRAPPER}} .sct-section' => 'min-height: {{SIZE}}vh;' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style_nav',
			[
				'label' => esc_html__( 'Nav Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'nav_typo',
				'selector' => '{{WRAPPER}} .sct-nav-item',
			]
		);

		$this->add_control(
			'nav_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .sct-nav-item' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'nav_active_color',
			[
				'label'     => esc_html__( 'Active Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#3b82f6',
				'selectors' => [ '{{WRAPPER}} .sct-nav-item.is-active' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'nav_bg',
			[
				'label'     => esc_html__( 'Nav Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .sct-nav' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'nav_shadow',
				'selector' => '{{WRAPPER}} .sct-nav',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/scroll-tabs/default', $settings );
	}
}
