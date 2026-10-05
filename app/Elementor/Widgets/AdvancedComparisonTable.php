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

class AdvancedComparisonTable extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Adv. Comparison Table', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-advanced-comparison-table';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-columns';
	}

	public function get_keywords() {
		return [ 'advanced', 'comparison', 'table', 'features', 'plans', 'compare', 'raw' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_columns', [
			'label' => esc_html__( 'Plan Columns', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'   => esc_html__( 'Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'layout-1',
			'options' => [
				'layout-1'  => esc_html__( 'Style 1 — Classic Boxed', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Sticky Header', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Highlighted Winner', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Dark Mode', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Minimal Lines', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Horizontal Cards', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Icon-Rich', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Gradient Header', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Scrollable', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Tooltip Values', 'raw-addons' ),
			],
		] );

		$col_rep = new Repeater();

		$col_rep->add_control( 'col_name', [
			'label'   => esc_html__( 'Plan Name', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Pro', 'raw-addons' ),
		] );

		$col_rep->add_control( 'col_badge', [
			'label' => esc_html__( 'Badge', 'raw-addons' ),
			'type'  => Controls_Manager::TEXT,
		] );

		$col_rep->add_control( 'col_price', [
			'label' => esc_html__( 'Price', 'raw-addons' ),
			'type'  => Controls_Manager::TEXT,
		] );

		$col_rep->add_control( 'col_period', [
			'label'   => esc_html__( 'Period', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( '/mo', 'raw-addons' ),
		] );

		$col_rep->add_control( 'col_btn_text', [
			'label'   => esc_html__( 'Button Text', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Get Started', 'raw-addons' ),
		] );

		$col_rep->add_control( 'col_btn_url', [
			'label'         => esc_html__( 'Button URL', 'raw-addons' ),
			'type'          => Controls_Manager::URL,
			'show_external' => true,
		] );

		$col_rep->add_control( 'is_highlight', [
			'label'        => esc_html__( 'Highlight Column', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
		] );

		$col_rep->add_control( 'accent_color', [
			'label'   => esc_html__( 'Accent Color', 'raw-addons' ),
			'type'    => Controls_Manager::COLOR,
			'default' => '#3b82f6',
		] );

		$this->add_control( 'columns', [
			'label'       => esc_html__( 'Plan Columns', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $col_rep->get_controls(),
			'default'     => [
				[ 'col_name' => esc_html__( 'Starter', 'raw-addons' ),    'col_price' => '$9',  'col_btn_text' => esc_html__( 'Start Free', 'raw-addons' ), 'accent_color' => '#64748b' ],
				[ 'col_name' => esc_html__( 'Pro', 'raw-addons' ),         'col_price' => '$29', 'col_btn_text' => esc_html__( 'Go Pro', 'raw-addons' ),    'is_highlight' => 'yes', 'col_badge' => esc_html__( '⭐ Popular', 'raw-addons' ), 'accent_color' => '#3b82f6' ],
				[ 'col_name' => esc_html__( 'Enterprise', 'raw-addons' ),  'col_price' => '$79', 'col_btn_text' => esc_html__( 'Contact Us', 'raw-addons' ), 'accent_color' => '#7c3aed' ],
			],
			'title_field' => '{{{ col_name }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_rows', [
			'label' => esc_html__( 'Feature Rows', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$row_rep = new Repeater();

		$row_rep->add_control( 'row_label', [
			'label'   => esc_html__( 'Feature Label', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Feature', 'raw-addons' ),
		] );

		$row_rep->add_control( 'row_tooltip', [
			'label' => esc_html__( 'Tooltip (optional)', 'raw-addons' ),
			'type'  => Controls_Manager::TEXT,
		] );

		$row_rep->add_control( 'is_section', [
			'label'        => esc_html__( 'Section Divider Row', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
		] );

		foreach ( range( 1, 4 ) as $i ) {
			$row_rep->add_control( "val_{$i}", [
				'label'   => sprintf( esc_html__( 'Column %d Value', 'raw-addons' ), $i ),
				'type'    => Controls_Manager::TEXT,
				'default' => $i <= 2 ? '✓' : '—',
			] );
		}

		$this->add_control( 'rows', [
			'label'       => esc_html__( 'Feature Rows', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row_rep->get_controls(),
			'default'     => [
				[ 'row_label' => esc_html__( 'Core Features', 'raw-addons' ), 'is_section' => 'yes' ],
				[ 'row_label' => esc_html__( 'Projects',    'raw-addons' ), 'val_1' => '5',  'val_2' => '50',         'val_3' => 'Unlimited' ],
				[ 'row_label' => esc_html__( 'Storage',     'raw-addons' ), 'val_1' => '10 GB', 'val_2' => '100 GB', 'val_3' => '1 TB' ],
				[ 'row_label' => esc_html__( 'Support',     'raw-addons' ), 'val_1' => 'Email', 'val_2' => 'Priority','val_3' => '24/7' ],
				[ 'row_label' => esc_html__( 'API Access',  'raw-addons' ), 'val_1' => '—',    'val_2' => '✓',       'val_3' => '✓' ],
				[ 'row_label' => esc_html__( 'Advanced',    'raw-addons' ), 'is_section' => 'yes' ],
				[ 'row_label' => esc_html__( 'Custom Domain','raw-addons' ),'val_1' => '—',    'val_2' => '✓',       'val_3' => '✓' ],
				[ 'row_label' => esc_html__( 'White Label', 'raw-addons' ), 'val_1' => '—',    'val_2' => '—',       'val_3' => '✓' ],
			],
			'title_field' => '{{{ row_label }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'header_bg', [
			'label'     => esc_html__( 'Header Row Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			// Not the empty corner cell, and no default: it painted that cell and
			// L5's transparent header dark.
			'selectors' => [ '{{WRAPPER}} .act-header-row th:not(.act-feature-head)' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'header_color', [
			'label'     => esc_html__( 'Header Text Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .act-header-row th' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'stripe_color', [
			'label'     => esc_html__( 'Row Stripe Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .act-row:nth-child(even)' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'section_row_bg', [
			'label'     => esc_html__( 'Section Divider Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#eff6ff',
			'selectors' => [ '{{WRAPPER}} .act-section-row' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'check_color', [
			'label'     => esc_html__( '✓ Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#22c55e',
			'selectors' => [ '{{WRAPPER}} .act-check' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'cross_color', [
			'label'     => esc_html__( '— Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#cbd5e1',
			'selectors' => [ '{{WRAPPER}} .act-cross' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'cell_typo',
			'selector' => '{{WRAPPER}} .act-table td, {{WRAPPER}} .act-table th',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/advanced-comparison-table/default', $settings );
	}
}
