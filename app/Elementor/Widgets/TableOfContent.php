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
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TableOfContent extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Table of Content', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-toc';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-book-open';
	}

	public function get_keywords() {
		return [ 'table of contents', 'toc', 'headings', 'navigation', 'anchor', 'index' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_wrapper();
		$this->style_title();
		$this->style_list();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Table of Content', 'raw-addons' ),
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
					'layout-1'  => esc_html__( 'Style 1 — Classic List', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Bordered Box', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Card Shadow', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Left Accent', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Numbered', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Minimal Dots', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Sidebar Fixed', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Dark Theme', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Pill Items', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Collapsible', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'toc_title',
			[
				'label'   => esc_html__( 'Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Table of Contents', 'raw-addons' ),
			]
		);

		$this->add_control(
			'selectors',
			[
				'label'       => esc_html__( 'Heading Tags', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'default'     => [ 'h2', 'h3' ],
				'options'     => [
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
				],
				'label_block' => true,
			]
		);

		$this->add_control(
			'show_numbers',
			[
				'label'        => esc_html__( 'Show Numbers', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'collapsible',
			[
				'label'        => esc_html__( 'Collapsible', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'collapsed_by_default',
			[
				'label'        => esc_html__( 'Collapsed by Default', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'conditions'   => [
					'relation' => 'or',
					'terms'    => [
						[ 'name' => 'collapsible', 'operator' => '===', 'value' => 'yes' ],
						[ 'name' => 'layout', 'operator' => '===', 'value' => 'layout-10' ],
					],
				],
			]
		);

		$this->add_control(
			'highlight_active',
			[
				'label'        => esc_html__( 'Highlight Active Section', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'scroll_offset',
			[
				'label'   => esc_html__( 'Scroll Offset (px)', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 80,
			]
		);

		$this->end_controls_section();
	}

	protected function style_wrapper() {
		$this->start_controls_section(
			'sec_style_wrap',
			[
				'label' => esc_html__( 'Wrapper', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'wrap_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-toc',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'wrap_border', 'selector' => '{{WRAPPER}} .raw-addons-toc' ]
		);

		$this->add_control(
			'wrap_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-toc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'wrap_shadow', 'selector' => '{{WRAPPER}} .raw-addons-toc' ]
		);

		$this->add_responsive_control(
			'wrap_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-toc' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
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
			[ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .raw-addons-toc .toc-title' ]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-toc .toc-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_list() {
		$this->start_controls_section(
			'sec_style_list',
			[
				'label' => esc_html__( 'List', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'list_typo', 'selector' => '{{WRAPPER}} .raw-addons-toc .toc-list a' ]
		);

		$this->add_control(
			'link_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Link Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-toc .toc-list a' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'active_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Active Color', 'raw-addons' ),
				'default'   => '#3b82f6',
				'selectors' => [ '{{WRAPPER}} .raw-addons-toc .toc-list li.is-active > a' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		$cfg  = wp_json_encode( [
			'selectors'       => array_map( 'esc_attr', (array) ( $data['selectors'] ?? [ 'h2', 'h3' ] ) ),
			'showNumbers'     => 'yes' === ( $data['show_numbers'] ?? '' ),
			'collapsible'     => 'yes' === ( $data['collapsible'] ?? '' ),
			'collapsed'       => 'yes' === ( $data['collapsed_by_default'] ?? '' ),
			'highlightActive' => 'yes' === ( $data['highlight_active'] ?? 'yes' ),
			'scrollOffset'    => absint( $data['scroll_offset'] ?? 80 ),
		] );
		$data['_toc_cfg'] = $cfg;
		Fns::get_template( 'elementor/table-of-content/default', $data );
	}
}
