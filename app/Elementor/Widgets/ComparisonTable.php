<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ComparisonTable extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Comparison Table', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-comparison-table';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-scale';
	}

	public function get_keywords() {
		return [ 'comparison', 'table', 'features', 'vs', 'compare', 'raw' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Columns', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'   => esc_html__( 'Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'layout-1',
			'options' => [
				'layout-1'  => esc_html__( 'Style 1 — Classic Striped', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Card Per Column', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Dark Header', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Highlighted Winner', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Minimal Lines', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Icon Rich', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Vertical Scroll', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Color Coded', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Sticky Header', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Glassmorphism', 'raw-addons' ),
			],
		] );

		// Column headers
		$col_rep = new Repeater();
		$col_rep->add_control( 'col_label', [
			'label'   => esc_html__( 'Column Label', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Option A', 'raw-addons' ),
		] );
		$col_rep->add_control( 'col_sub', [
			'label'       => esc_html__( 'Sub-label', 'raw-addons' ),
			'description' => esc_html__( 'Smaller text shown under the column label.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
		] );
		$col_rep->add_control( 'is_highlight', [
			'label'        => esc_html__( 'Highlight Column', 'raw-addons' ),
			'description'  => esc_html__( 'Picks out this column with the Highlight Column Color.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
		] );
		$col_rep->add_control( 'col_icon', [
			'label'       => esc_html__( 'Icon', 'raw-addons' ),
			'description' => esc_html__( 'Shown before the column label.', 'raw-addons' ),
			'type'        => Controls_Manager::ICONS,
		] );

		$this->add_control( 'columns', [
			'label'       => esc_html__( 'Columns', 'raw-addons' ),
			'description' => esc_html__( 'The first column lists feature names; the others hold each row’s values.', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $col_rep->get_controls(),
			'default'     => [
				[ 'col_label' => esc_html__( 'Feature', 'raw-addons' ) ],
				[ 'col_label' => esc_html__( 'Basic', 'raw-addons' ) ],
				[ 'col_label' => esc_html__( 'Pro', 'raw-addons' ), 'is_highlight' => 'yes' ],
				[ 'col_label' => esc_html__( 'Enterprise', 'raw-addons' ) ],
			],
			'title_field' => '{{{ col_label }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_rows', [
			'label' => esc_html__( 'Rows', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$row_rep = new Repeater();
		$row_rep->add_control( 'row_label', [
			'label'   => esc_html__( 'Feature Name', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Feature', 'raw-addons' ),
		] );
		$row_rep->add_control( 'is_section', [
			'label'        => esc_html__( 'Section Divider', 'raw-addons' ),
			'description'  => esc_html__( 'Shows this row as a full-width heading with only the feature name.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
		] );
		// Values for up to 5 columns (col 0 is the feature label)
		foreach ( range( 1, 4 ) as $i ) {
			$row_rep->add_control( "col_{$i}_value", [
				/* translators: %d: column number. */
				'label'       => sprintf( esc_html__( 'Column %d Value', 'raw-addons' ), $i ),
				'description' => esc_html__( '✓ or yes get “yes” styling; —, ✗ or no get “no” styling.', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => '✓ or text',
				'default'     => $i === 2 ? '✓' : ( $i === 1 ? '✓' : '—' ),
			] );
		}

		$this->add_control( 'rows', [
			'label'       => esc_html__( 'Rows', 'raw-addons' ),
			'description' => esc_html__( 'One row per feature, with a value for each column.', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row_rep->get_controls(),
			'default'     => [
				[ 'row_label' => esc_html__( 'Storage',      'raw-addons' ), 'col_1_value' => '5 GB',   'col_2_value' => '50 GB',  'col_3_value' => 'Unlimited' ],
				[ 'row_label' => esc_html__( 'Users',        'raw-addons' ), 'col_1_value' => '1',      'col_2_value' => '5',      'col_3_value' => 'Unlimited' ],
				[ 'row_label' => esc_html__( 'API Access',   'raw-addons' ), 'col_1_value' => '—',      'col_2_value' => '✓',      'col_3_value' => '✓' ],
				[ 'row_label' => esc_html__( 'Priority Support', 'raw-addons' ), 'col_1_value' => '—', 'col_2_value' => '—',      'col_3_value' => '✓' ],
				[ 'row_label' => esc_html__( 'Custom Domain','raw-addons' ), 'col_1_value' => '—',      'col_2_value' => '✓',      'col_3_value' => '✓' ],
			],
			'title_field' => '{{{ row_label }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'highlight_color', [
			'label'       => esc_html__( 'Highlight Column Color', 'raw-addons' ),
			'description' => esc_html__( 'Solid on the header cell; body cells get a light tint of it.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
			'default'     => '#3b82f6',
			// Body cells get a tint of it, not the solid colour (solid blue under
			// dark cell text was unreadable); the header cell takes it solid.
			'selectors'   => [ '{{WRAPPER}} .ct-col-highlight' => 'background-color: color-mix(in srgb, {{VALUE}} 9%, transparent);', '{{WRAPPER}} .ct-head-highlight' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'header_bg', [
			'label'       => esc_html__( 'Header Background', 'raw-addons' ),
			'description' => esc_html__( 'Leave empty to keep the style’s own color. Skips the highlighted column.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
			// On the cells (the row's colour was hidden behind them, except in
			// L5, whose transparent header it turned dark). No default: the
			// layouts set their own.
			'selectors'   => [ '{{WRAPPER}} .ct-head-row th:not(.ct-head-highlight)' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'header_color', [
			'label'     => esc_html__( 'Header Text Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .ct-head-row th' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'stripe_color', [
			'label'       => esc_html__( 'Stripe Color', 'raw-addons' ),
			'description' => esc_html__( 'Background of every second row.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
			'selectors'   => [ '{{WRAPPER}} .ct-row:nth-child(even)' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'cell_typo',
			'selector' => '{{WRAPPER}} .ct-table td, {{WRAPPER}} .ct-table th',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/comparison-table/default', $settings );
	}
}
