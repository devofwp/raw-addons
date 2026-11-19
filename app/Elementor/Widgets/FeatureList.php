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
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FeatureList extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Feature List', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-feature-list';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-list-checks';
	}

	public function get_keywords() {
		return [ 'feature', 'list', 'benefits', 'checklist', 'items', 'icon list' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_wrapper();
		$this->style_item();
		$this->style_icon();
		$this->style_title();
		$this->style_description();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Features', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Layout', 'raw-addons' ),
				'description' => esc_html__( 'Switches between ten preset feature list designs.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Icon Left Classic', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Checkmark List', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Icon Top Card Grid', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Numbered Steps', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Large Icon + Content', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Inline Horizontal', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Minimal Underline', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Boxed Cards', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Gradient Icon', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Two Column Grid', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'     => esc_html__( 'Columns', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '1',
				'options'   => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-feature-list' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
				],
				'condition' => [ 'layout!' => [ 'layout-3', 'layout-6', 'layout-10' ] ],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'icon',
			[
				'label'       => esc_html__( 'Icon', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to show this item without an icon.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => 'fas fa-check', 'library' => 'fa-solid' ],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Feature Title', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'   => esc_html__( 'Description', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Short description of the feature.', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'highlighted',
			[
				'label'        => esc_html__( 'Highlight', 'raw-addons' ),
				'description'  => esc_html__( 'Gives this item a tinted background so it stands out.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$repeater->add_control(
			'icon_color',
			[
				'label'       => esc_html__( 'Icon Color', 'raw-addons' ),
				'description' => esc_html__( 'Overrides the icon color for this item only.', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'selectors'   => [ '{{WRAPPER}} {{CURRENT_ITEM}} .fl-icon' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'title' => esc_html__( 'High Performance', 'raw-addons' ) ],
					[ 'title' => esc_html__( 'Easy Customization', 'raw-addons' ) ],
					[ 'title' => esc_html__( 'Responsive Design', 'raw-addons' ) ],
				],
				'title_field' => '{{{ title }}}',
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
			'row_gap',
			[
				'label'      => esc_html__( 'Row Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default (16px is the SCSS gap): it overrode L7's gap: 0
				'selectors'  => [ '{{WRAPPER}} .raw-addons-feature-list' => 'row-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'col_gap',
			[
				'label'      => esc_html__( 'Column Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 24 ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-feature-list' => 'column-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_item() {
		$this->start_controls_section(
			'sec_style_item',
			[
				'label' => esc_html__( 'Item', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'item_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-feature-list .fl-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'item_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-feature-list .fl-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'item_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-feature-list .fl-item',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'item_border', 'selector' => '{{WRAPPER}} .raw-addons-feature-list .fl-item' ]
		);

		$this->end_controls_section();
	}

	protected function style_icon() {
		$this->start_controls_section(
			'sec_style_icon',
			[
				'label' => esc_html__( 'Icon', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default (18px now in the SCSS): it overrode L5's large icon
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-feature-list .fl-icon i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-feature-list .fl-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-feature-list .fl-icon' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'icon_bg_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-feature-list .fl-icon-wrap' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'icon_box_size',
			[
				'label'      => esc_html__( 'Box Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: it restated the SCSS 40px and overrode L5's 60px large icon
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-feature-list .fl-icon-wrap' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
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
			[ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .raw-addons-feature-list .fl-title' ]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-feature-list .fl-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_description() {
		$this->start_controls_section(
			'sec_style_desc',
			[
				'label' => esc_html__( 'Description', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'desc_typo', 'selector' => '{{WRAPPER}} .raw-addons-feature-list .fl-desc' ]
		);

		$this->add_control(
			'desc_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-feature-list .fl-desc' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/feature-list/default', $data );
	}
}
