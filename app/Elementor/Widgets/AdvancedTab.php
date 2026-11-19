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

class AdvancedTab extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Advanced Tab', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-advanced-tab';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-layout-template';
	}

	public function get_keywords() {
		return [ 'tabs', 'tab', 'content', 'switcher', 'panel', 'navigation' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->settings_section();
		$this->style_nav();
		$this->style_tab();
		$this->style_panel();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Tabs', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Layout', 'raw-addons' ),
				'description' => esc_html__( 'Changes how the tab buttons are arranged and styled.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Horizontal Top', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Vertical Left', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Pill / Rounded', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Icon + Label', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Bottom Tabs', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Gradient Underline', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Boxed Filled', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Minimal Text', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Card Tabs', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Segmented Control', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'tab_label',
			[
				'label'       => esc_html__( 'Tab Label', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Tab', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'tab_icon',
			[
				'label'       => esc_html__( 'Icon', 'raw-addons' ),
				'description' => esc_html__( 'Optional icon shown with the tab label.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => '', 'library' => '' ],
			]
		);

		$repeater->add_control(
			'content_type',
			[
				'label'       => esc_html__( 'Content Type', 'raw-addons' ),
				'description' => esc_html__( 'Choose what fills this tab’s panel: text, a shortcode or a template.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'editor',
				'options'     => [
					'editor'    => esc_html__( 'Editor', 'raw-addons' ),
					'shortcode' => esc_html__( 'Shortcode', 'raw-addons' ),
					'template'  => esc_html__( 'Elementor Template ID', 'raw-addons' ),
				],
			]
		);

		$repeater->add_control(
			'tab_content',
			[
				'label'     => esc_html__( 'Content', 'raw-addons' ),
				'type'      => Controls_Manager::WYSIWYG,
				'default'   => esc_html__( 'Tab panel content goes here.', 'raw-addons' ),
				'condition' => [ 'content_type' => 'editor' ],
			]
		);

		$repeater->add_control(
			'tab_shortcode',
			[
				'label'       => esc_html__( 'Shortcode', 'raw-addons' ),
				'description' => esc_html__( 'Any WordPress shortcode; its output is shown inside the panel.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'condition'   => [ 'content_type' => 'shortcode' ],
			]
		);

		$repeater->add_control(
			'tab_template_id',
			[
				'label'       => esc_html__( 'Template ID', 'raw-addons' ),
				'description' => esc_html__( 'ID of a saved Elementor template to show inside the panel.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'condition'   => [ 'content_type' => 'template' ],
			]
		);

		$this->add_control(
			'tabs',
			[
				'label'       => esc_html__( 'Tab Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'tab_label' => esc_html__( 'Tab One', 'raw-addons' ) ],
					[ 'tab_label' => esc_html__( 'Tab Two', 'raw-addons' ) ],
					[ 'tab_label' => esc_html__( 'Tab Three', 'raw-addons' ) ],
				],
				'title_field' => '{{{ tab_label }}}',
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
			'default_active',
			[
				'label'       => esc_html__( 'Default Active Tab', 'raw-addons' ),
				'description' => esc_html__( 'Number of the tab open on page load, counting from 1.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 1,
				'min'         => 1,
			]
		);

		$this->add_control(
			'icon_position',
			[
				'label'        => esc_html__( 'Icon Position', 'raw-addons' ),
				'description'  => esc_html__( 'Places each tab’s icon before, after or above its label.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'before',
				'options'      => [
					'before' => esc_html__( 'Before Label', 'raw-addons' ),
					'after'  => esc_html__( 'After Label', 'raw-addons' ),
					'top'    => esc_html__( 'Above Label', 'raw-addons' ),
				],
				'prefix_class' => 'tab-icon-',
			]
		);

		$this->end_controls_section();
	}

	protected function style_nav() {
		$this->start_controls_section(
			'sec_style_nav',
			[
				'label' => esc_html__( 'Tab Navigation', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'nav_gap',
			[
				'label'      => esc_html__( 'Tab Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: it restated the SCSS 4px and overrode per-layout gaps (L8's 1.5rem)
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-tab .at-nav' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'nav_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-nav',
			]
		);

		$this->add_responsive_control(
			'nav_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-tab .at-nav' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_tab() {
		$this->start_controls_section(
			'sec_style_tab',
			[
				'label' => esc_html__( 'Tab Button', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'tab_typo', 'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-tab' ]
		);

		$this->add_responsive_control(
			'tab_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-tab .at-tab' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'tab_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-tab .at-tab' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->start_controls_tabs( 'tab_tabs' );

		$this->start_controls_tab( 'tab_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'tab_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-advanced-tab .at-tab' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'tab_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-tab',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'tab_border', 'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-tab' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_active', [ 'label' => __( 'Active', 'raw-addons' ) ] );

		$this->add_control(
			'tab_active_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-advanced-tab .at-tab.is-active' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'tab_active_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-tab.is-active',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'tab_active_border', 'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-tab.is-active' ]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_panel() {
		$this->start_controls_section(
			'sec_style_panel',
			[
				'label' => esc_html__( 'Panel', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'panel_typo', 'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-panel' ]
		);

		$this->add_control(
			'panel_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-advanced-tab .at-panel' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'panel_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-panel',
			]
		);

		$this->add_responsive_control(
			'panel_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-tab .at-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'panel_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-tab .at-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'panel_border', 'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-panel' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'panel_shadow', 'selector' => '{{WRAPPER}} .raw-addons-advanced-tab .at-panel' ]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/advanced-tab/default', $data );
	}
}
