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

class DataTable extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Data Table', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-data-table';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-table';
	}

	public function get_keywords() {
		return [ 'table', 'data', 'grid', 'rows', 'columns', 'list', 'comparison' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_table();
		$this->style_header();
		$this->style_cell();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Data Table', 'raw-addons' ),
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
					'layout-1'  => esc_html__( 'Style 1 — Classic', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Striped Rows', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Bordered', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Minimal Lines', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Card Shadow', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Color Header', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Dark Theme', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Rounded', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Gradient Header', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Glassmorphism', 'raw-addons' ),
				],
			]
		);

		// Header columns repeater
		$header_repeater = new Repeater();

		$header_repeater->add_control(
			'label',
			[
				'label'   => esc_html__( 'Column Header', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Column', 'raw-addons' ),
			]
		);

		$header_repeater->add_control(
			'col_width',
			[
				'label'       => esc_html__( 'Width (%)', 'raw-addons' ),
				'description' => esc_html__( 'Column width as a percentage of the table. Leave empty for automatic width.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => '',
				'min'         => 5,
				'max'         => 100,
			]
		);

		$this->add_control(
			'headers',
			[
				'label'       => esc_html__( 'Column Headers', 'raw-addons' ),
				'description' => esc_html__( 'Sets the table’s columns; row cells beyond the last column are not shown.', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $header_repeater->get_controls(),
				'default'     => [
					[ 'label' => esc_html__( 'Feature', 'raw-addons' ) ],
					[ 'label' => esc_html__( 'Basic', 'raw-addons' ) ],
					[ 'label' => esc_html__( 'Pro', 'raw-addons' ) ],
					[ 'label' => esc_html__( 'Enterprise', 'raw-addons' ) ],
				],
				'title_field' => '{{{ label }}}',
			]
		);

		// Body rows repeater
		$row_repeater = new Repeater();

		$row_repeater->add_control(
			'row_data',
			[
				'label'       => esc_html__( 'Row Cells (pipe-separated)', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Cell 1 | Cell 2 | Cell 3 | Cell 4', 'raw-addons' ),
				'description' => esc_html__( 'Separate cell values with |, in the same order as the columns.', 'raw-addons' ),
			]
		);

		$row_repeater->add_control(
			'highlight_row',
			[
				'label'        => esc_html__( 'Highlight Row', 'raw-addons' ),
				'description'  => esc_html__( 'Picks out this row with the Highlighted Row Color.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'rows',
			[
				'label'       => esc_html__( 'Body Rows', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $row_repeater->get_controls(),
				'default'     => [
					[ 'row_data' => esc_html__( 'Storage | 5 GB | 50 GB | Unlimited', 'raw-addons' ) ],
					[ 'row_data' => esc_html__( 'Users | 1 | 5 | Unlimited', 'raw-addons' ) ],
					[ 'row_data' => esc_html__( 'Support | Email | Priority | 24/7 Dedicated', 'raw-addons' ) ],
					[ 'row_data' => esc_html__( 'Price | Free | $9/mo | $29/mo', 'raw-addons' ) ],
				],
				'title_field' => '{{{ row_data }}}',
			]
		);

		$this->add_control(
			'show_footer',
			[
				'label'        => esc_html__( 'Show Footer Row', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a final row below the body, for example for totals.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'footer_data',
			[
				'label'       => esc_html__( 'Footer Cells (pipe-separated)', 'raw-addons' ),
				'description' => esc_html__( 'Separate cell values with |, in the same order as the columns.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Total | — | $9/mo | $29/mo', 'raw-addons' ),
				'condition'   => [ 'show_footer' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_table() {
		$this->start_controls_section(
			'sec_style_table',
			[
				'label' => esc_html__( 'Table', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'table_shadow', 'selector' => '{{WRAPPER}} .raw-addons-data-table table' ]
		);

		$this->add_control(
			'table_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-data-table' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ],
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
			Group_Control_Background::get_type(),
			[
				'name'     => 'header_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-data-table thead th',
			]
		);

		$this->add_control(
			'header_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-data-table thead th' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'header_typo', 'selector' => '{{WRAPPER}} .raw-addons-data-table thead th' ]
		);

		$this->add_responsive_control(
			'header_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-data-table thead th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_cell() {
		$this->start_controls_section(
			'sec_style_cell',
			[
				'label' => esc_html__( 'Cells', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'cell_typo', 'selector' => '{{WRAPPER}} .raw-addons-data-table tbody td' ]
		);

		$this->add_control(
			'cell_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-data-table tbody td' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'cell_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Row Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-data-table tbody tr td' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'cell_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-data-table td, {{WRAPPER}} .raw-addons-data-table th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'cell_border', 'selector' => '{{WRAPPER}} .raw-addons-data-table td, {{WRAPPER}} .raw-addons-data-table th' ]
		);

		$this->add_control(
			'highlight_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Highlighted Row Color', 'raw-addons' ),
				'description' => esc_html__( 'Background of rows that have Highlight Row turned on.', 'raw-addons' ),
				'default'     => '#fef9c3',
				'selectors'   => [ '{{WRAPPER}} .raw-addons-data-table tbody tr.is-highlighted td' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/data-table/default', $data );
	}
}
