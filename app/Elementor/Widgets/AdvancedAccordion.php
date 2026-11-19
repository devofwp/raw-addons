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
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AdvancedAccordion extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Advanced Accordion', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-advanced-accordion';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-rows-4';
	}

	public function get_keywords() {
		return [ 'accordion', 'faq', 'toggle', 'collapse', 'expand', 'content' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->settings_section();
		$this->style_wrapper();
		$this->style_header();
		$this->style_icon();
		$this->style_content();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Accordion Items', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Layout', 'raw-addons' ),
				'description' => esc_html__( 'Switches between ten preset accordion designs.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Classic Chevron', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Plus / Minus', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Left Border Accent', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Boxed Card', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Filled Header', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Gradient Underline', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Icon + Title', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Separated Cards', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Minimal Underline', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Pill Rounded', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Accordion Item', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'content',
			[
				'label'   => esc_html__( 'Content', 'raw-addons' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'Add content for this accordion item here.', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'icon',
			[
				'label'       => esc_html__( 'Icon', 'raw-addons' ),
				'description' => esc_html__( 'Optional icon shown before this item’s title.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => '', 'library' => '' ],
			]
		);

		$repeater->add_control(
			'default_open',
			[
				'label'        => esc_html__( 'Open by Default', 'raw-addons' ),
				'description'  => esc_html__( 'Shows this item expanded when the page loads.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'title' => esc_html__( 'What is this widget?', 'raw-addons' ), 'default_open' => 'yes' ],
					[ 'title' => esc_html__( 'How does it work?', 'raw-addons' ) ],
					[ 'title' => esc_html__( 'Can I customize it?', 'raw-addons' ) ],
				],
				'title_field' => '{{{ title }}}',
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
			'collapse_others',
			[
				'label'        => esc_html__( 'Collapse Others on Open', 'raw-addons' ),
				'description'  => esc_html__( 'Closes the open item when another item is opened.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'icon_open',
			[
				'label'       => esc_html__( 'Open Icon', 'raw-addons' ),
				'description' => esc_html__( 'Toggle icon shown on the header while an item is expanded.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => 'fas fa-chevron-up', 'library' => 'fa-solid' ],
			]
		);

		$this->add_control(
			'icon_close',
			[
				'label'       => esc_html__( 'Close Icon', 'raw-addons' ),
				'description' => esc_html__( 'Toggle icon shown on the header while an item is collapsed.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ],
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'       => esc_html__( 'Title Tag', 'raw-addons' ),
				'description' => esc_html__( 'HTML tag used to wrap each item title.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'div',
				'options'     => [
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'div' => 'div',
					'p'   => 'p',
				],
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

		$this->add_responsive_control(
			'item_gap',
			[
				'label'      => esc_html__( 'Gap Between Items', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 8 ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-accordion' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_header() {
		$this->start_controls_section(
			'sec_style_header',
			[
				'label' => esc_html__( 'Header', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'header_typo', 'selector' => '{{WRAPPER}} .raw-addons-advanced-accordion .acc-header' ]
		);

		$this->add_responsive_control(
			'header_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'header_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-header' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->start_controls_tabs( 'header_tabs' );

		$this->start_controls_tab( 'header_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'header_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-header .acc-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'header_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-advanced-accordion .acc-header',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'header_border', 'selector' => '{{WRAPPER}} .raw-addons-advanced-accordion .acc-header' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'header_active', [ 'label' => __( 'Active', 'raw-addons' ) ] );

		$this->add_control(
			'header_active_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-item.is-open .acc-header .acc-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'header_active_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-advanced-accordion .acc-item.is-open .acc-header',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_icon() {
		$this->start_controls_section(
			'sec_style_icon',
			[
				'label' => esc_html__( 'Toggle Icon', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 14 ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-toggle-icon i' => 'font-size: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-toggle-icon i' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'icon_active_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Active Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-item.is-open .acc-toggle-icon i' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'icon_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-toggle-icon' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'icon_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-toggle-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_content() {
		$this->start_controls_section(
			'sec_style_content',
			[
				'label' => esc_html__( 'Content', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'content_typo', 'selector' => '{{WRAPPER}} .raw-addons-advanced-accordion .acc-body' ]
		);

		$this->add_control(
			'content_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-body' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'content_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-advanced-accordion .acc-body',
			]
		);

		$this->add_responsive_control(
			'content_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-accordion .acc-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/advanced-accordion/default', $data );
	}
}
