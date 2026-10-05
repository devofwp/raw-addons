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

class PricingTablePro extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Pricing Table Pro', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-pricing-table-pro';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-badge-dollar-sign';
	}

	public function get_keywords() {
		return [ 'pricing', 'pro', 'toggle', 'monthly', 'annual', 'table', 'raw' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Pricing Plans', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'   => esc_html__( 'Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'layout-1',
			'options' => [
				'layout-1'  => esc_html__( 'Style 1 — Toggle Switch Cards', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Tab Switch', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Pill Toggle + Dark', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Annual Savings Badge', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Gradient Toggle', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Minimal + Comparison', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Side-by-Side Toggle', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Segmented Control', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Large Hero Toggle', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Sticky Toggle Bar', 'raw-addons' ),
			],
		] );

		$this->add_control( 'currency', [
			'label'   => esc_html__( 'Currency Symbol', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => '$',
		] );

		$this->add_control( 'toggle_label_monthly', [
			'label'   => esc_html__( 'Monthly Label', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Monthly', 'raw-addons' ),
		] );

		$this->add_control( 'toggle_label_annual', [
			'label'   => esc_html__( 'Annual Label', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Annual', 'raw-addons' ),
		] );

		$this->add_control( 'default_period', [
			'label'   => esc_html__( 'Default Period', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'monthly',
			'options' => [
				'monthly' => esc_html__( 'Monthly', 'raw-addons' ),
				'annual'  => esc_html__( 'Annual', 'raw-addons' ),
			],
		] );

		$this->add_control( 'savings_badge', [
			'label'   => esc_html__( 'Savings Badge Text', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Save 20%', 'raw-addons' ),
		] );

		$this->add_control( 'columns', [
			'label'   => esc_html__( 'Columns Layout', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => '3',
			'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			// A variable, not the property: written directly it beat the
			// tablet/phone collapse (3 columns at 375px).
			'selectors' => [ '{{WRAPPER}} .ptp-wrap' => '--ptp-cols: {{VALUE}};' ],
		] );

		$repeater = new Repeater();

		$repeater->add_control( 'plan_name', [
			'label'   => esc_html__( 'Plan Name', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Pro', 'raw-addons' ),
		] );

		$repeater->add_control( 'badge', [
			'label' => esc_html__( 'Badge', 'raw-addons' ),
			'type'  => Controls_Manager::TEXT,
		] );

		$repeater->add_control( 'monthly_price', [
			'label'   => esc_html__( 'Monthly Price', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => '29',
		] );

		$repeater->add_control( 'annual_price', [
			'label'   => esc_html__( 'Annual Price (per month)', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => '23',
		] );

		$repeater->add_control( 'annual_total', [
			'label'       => esc_html__( 'Annual Total (billed yearly)', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => '276',
		] );

		$repeater->add_control( 'features', [
			'label'   => esc_html__( 'Features (one per line, - = unavailable)', 'raw-addons' ),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 5,
			'default' => "50 Projects\n100 GB Storage\nPriority Support\nAPI Access",
		] );

		$repeater->add_control( 'btn_text', [
			'label'   => esc_html__( 'Button Text', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Get Started', 'raw-addons' ),
		] );

		$repeater->add_control( 'btn_url', [
			'label'         => esc_html__( 'Button URL', 'raw-addons' ),
			'type'          => Controls_Manager::URL,
			'show_external' => true,
		] );

		$repeater->add_control( 'is_highlighted', [
			'label'        => esc_html__( 'Featured Plan', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
		] );

		$repeater->add_control( 'accent_color', [
			'label'   => esc_html__( 'Accent Color', 'raw-addons' ),
			'type'    => Controls_Manager::COLOR,
			'default' => '#3b82f6',
		] );

		$this->add_control( 'plans', [
			'label'       => esc_html__( 'Plans', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $repeater->get_controls(),
			'default'     => [
				[
					'plan_name'     => esc_html__( 'Starter', 'raw-addons' ),
					'monthly_price' => '9',
					'annual_price'  => '7',
					'features'      => "5 Projects\n10 GB Storage\nEmail Support\n- Priority Support",
					'btn_text'      => esc_html__( 'Get Started', 'raw-addons' ),
					'accent_color'  => '#64748b',
				],
				[
					'plan_name'      => esc_html__( 'Pro', 'raw-addons' ),
					'badge'          => esc_html__( 'Best Value', 'raw-addons' ),
					'monthly_price'  => '29',
					'annual_price'   => '23',
					'annual_total'   => '276',
					'features'       => "50 Projects\n100 GB Storage\nPriority Support\nAPI Access",
					'btn_text'       => esc_html__( 'Start Free Trial', 'raw-addons' ),
					'is_highlighted' => 'yes',
					'accent_color'   => '#3b82f6',
				],
				[
					'plan_name'     => esc_html__( 'Enterprise', 'raw-addons' ),
					'monthly_price' => '79',
					'annual_price'  => '63',
					'features'      => "Unlimited Projects\n1 TB Storage\n24/7 Support\nCustom Integrations",
					'btn_text'      => esc_html__( 'Contact Sales', 'raw-addons' ),
					'accent_color'  => '#7c3aed',
				],
			],
			'title_field' => '{{{ plan_name }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'card_bg', [
			'label'     => esc_html__( 'Card Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .ptp-card' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'card_radius', [
			'label'      => esc_html__( 'Card Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .ptp-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_control( 'toggle_active_bg', [
			'label'     => esc_html__( 'Toggle Active Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .ptp-toggle-btn.is-active' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'feature_check_color', [
			'label'     => esc_html__( 'Feature ✓ Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .ptp-feature.is-avail::before' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'card_shadow',
			'selector' => '{{WRAPPER}} .ptp-card',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/pricing-table-pro/default', $settings );
	}
}
