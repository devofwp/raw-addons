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
use Elementor\Repeater;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Timeline extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Timeline', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-timeline';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-milestone';
	}

	public function get_keywords() {
		return [ 'timeline', 'history', 'events', 'steps', 'vertical', 'roadmap' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_line();
		$this->style_item();
		$this->style_content();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Timeline', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Left Aligned', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Right Aligned', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Alternating', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Center Line', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Minimal Dots', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Gradient Line', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Card Stack', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Numbered', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Icon Centered', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Compact Inline', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'date',
			[
				'label'       => esc_html__( 'Date / Label', 'raw-addons' ),
				'description' => esc_html__( 'Free text shown above the title, such as a year or month.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'January 2024', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Milestone Title', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'content',
			[
				'label'   => esc_html__( 'Content', 'raw-addons' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'Describe the event or milestone here.', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'icon',
			[
				'label'       => esc_html__( 'Dot Icon', 'raw-addons' ),
				'description' => esc_html__( 'Shown inside this item’s dot. Leave empty for a plain dot.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => '', 'library' => '' ],
			]
		);

		$repeater->add_control(
			'dot_color',
			[
				'label'       => esc_html__( 'Dot Color', 'raw-addons' ),
				'description' => esc_html__( 'Overrides the dot color for this item only.', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'selectors'   => [ '{{WRAPPER}} {{CURRENT_ITEM}} .tl-dot' => 'background-color: {{VALUE}};' ],
			]
		);

		$repeater->add_control(
			'image',
			[
				'label'       => esc_html__( 'Image', 'raw-addons' ),
				'description' => esc_html__( 'Shown between the title and the content. Leave empty for none.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => '' ],
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Events', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'date' => 'Jan 2022', 'title' => esc_html__( 'Company Founded', 'raw-addons' ) ],
					[ 'date' => 'Mar 2022', 'title' => esc_html__( 'First Product Launch', 'raw-addons' ) ],
					[ 'date' => 'Jan 2023', 'title' => esc_html__( 'Reached 10K Users', 'raw-addons' ) ],
					[ 'date' => 'Jun 2024', 'title' => esc_html__( 'New Partnership', 'raw-addons' ) ],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function style_line() {
		$this->start_controls_section(
			'sec_style_line',
			[
				'label' => esc_html__( 'Line & Dot', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'line_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Line Color', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to keep the layout’s own line color.', 'raw-addons' ),
				// no default: restated the SCSS colour and overrode L6/L9's own colours
				'selectors'   => [ '{{WRAPPER}} .raw-addons-timeline::before' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'line_width',
			[
				'label'      => esc_html__( 'Line Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: restated the SCSS and out-specified the per-layout values
				'selectors'  => [ '{{WRAPPER}} .raw-addons-timeline::before' => 'width: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'dot_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Dot Color', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to keep the layout’s own dot color.', 'raw-addons' ),
				// no default: restated the SCSS colour and overrode L6/L9's own colours
				'selectors'   => [ '{{WRAPPER}} .raw-addons-timeline .tl-dot' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'dot_size',
			[
				'label'      => esc_html__( 'Dot Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: restated the SCSS and out-specified the per-layout values
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-timeline .tl-dot' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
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
			'item_gap',
			[
				'label'      => esc_html__( 'Gap Between Items', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: restated the SCSS and out-specified the per-layout values
				'selectors'  => [ '{{WRAPPER}} .raw-addons-timeline' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'item_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-timeline .tl-content',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'item_border', 'selector' => '{{WRAPPER}} .raw-addons-timeline .tl-content' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'item_shadow', 'selector' => '{{WRAPPER}} .raw-addons-timeline .tl-content' ]
		);

		$this->add_control(
			'item_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-timeline .tl-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'item_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-timeline .tl-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_content() {
		$this->start_controls_section(
			'sec_style_text',
			[
				'label' => esc_html__( 'Text', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'date_typo', 'selector' => '{{WRAPPER}} .raw-addons-timeline .tl-date', 'label' => esc_html__( 'Date Typography', 'raw-addons' ) ]
		);

		$this->add_control(
			'date_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Date Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-timeline .tl-date' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .raw-addons-timeline .tl-title' ]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-timeline .tl-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'body_typo', 'selector' => '{{WRAPPER}} .raw-addons-timeline .tl-body' ]
		);

		$this->add_control(
			'body_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Body Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-timeline .tl-body' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/timeline/default', $data );
	}
}
