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

class ListGroup extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'List Group', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-list-group';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-layout-list';
	}

	public function get_keywords() {
		return [ 'list', 'group', 'menu', 'items', 'navigation', 'links' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_wrapper();
		$this->style_item();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'List Group', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Style', 'raw-addons' ),
				'description' => esc_html__( 'Switches between ten preset list designs.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Simple Lines', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Bordered Card', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Flush Minimal', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Icon Left', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Badge Right', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Pill Items', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Numbered', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Striped Rows', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Left Accent Line', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Card Separated', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'label',
			[
				'label'       => esc_html__( 'Label', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'List Item', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'       => esc_html__( 'Sub Text', 'raw-addons' ),
				'description' => esc_html__( 'Optional smaller line of text shown after the label.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
			]
		);

		$repeater->add_control(
			'icon',
			[
				'label'   => esc_html__( 'Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => '', 'library' => '' ],
			]
		);

		$repeater->add_control(
			'badge',
			[
				'label'       => esc_html__( 'Badge', 'raw-addons' ),
				'description' => esc_html__( 'Short tag shown at the end of the item, such as New.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'       => esc_html__( 'Link', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to show the item without a link.', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
			]
		);

		$repeater->add_control(
			'active',
			[
				'label'        => esc_html__( 'Active', 'raw-addons' ),
				'description'  => esc_html__( 'Marks this item as current, using the Active style colors.', 'raw-addons' ),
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
					[ 'label' => esc_html__( 'First Item', 'raw-addons' ), 'active' => 'yes' ],
					[ 'label' => esc_html__( 'Second Item', 'raw-addons' ) ],
					[ 'label' => esc_html__( 'Third Item', 'raw-addons' ) ],
					[ 'label' => esc_html__( 'Fourth Item', 'raw-addons' ) ],
				],
				'title_field' => '{{{ label }}}',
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

		$this->add_control(
			'wrap_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-list-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'wrap_border', 'selector' => '{{WRAPPER}} .raw-addons-list-group' ]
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

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'item_typo', 'selector' => '{{WRAPPER}} .raw-addons-list-group .lg-item .lg-label' ]
		);

		$this->add_responsive_control(
			'item_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-list-group .lg-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->start_controls_tabs( 'item_tabs' );

		$this->start_controls_tab( 'item_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'item_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-list-group .lg-item .lg-label' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'item_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-list-group .lg-item',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'item_active', [ 'label' => __( 'Active', 'raw-addons' ) ] );

		$this->add_control(
			'item_active_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-list-group .lg-item.is-active .lg-label' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'item_active_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-list-group .lg-item.is-active',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/list-group/default', $data );
	}
}
