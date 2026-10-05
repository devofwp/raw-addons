<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AdvancedPricingTable extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Advanced Pricing Table', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-advanced-pricing-table';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-credit-card';
	}

	public function get_keywords() {
		return [ 'advanced', 'pricing', 'table', 'plan', 'saas', 'raw' ];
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
				'layout-1'  => esc_html__( 'Style 1 — Classic Cards', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Highlighted Center', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Dark Premium', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Gradient Cards', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Minimal Outlined', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Floating Badge', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Horizontal List', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Icon Feature', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Glassmorphism', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Stacked Single', 'raw-addons' ),
			],
		] );

		$this->add_control( 'currency', [
			'label'   => esc_html__( 'Currency Symbol', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => '$',
		] );

		$this->add_control( 'columns', [
			'label'   => esc_html__( 'Columns Layout', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => '3',
			'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			// A variable, not the property: written directly it beat the
			// tablet/phone collapse and the single-column layouts (7, 10).
			'selectors' => [ '{{WRAPPER}} .apt-wrap' => '--apt-cols: {{VALUE}};' ],
		] );

		$repeater = new Repeater();

		$repeater->add_control( 'plan_name', [
			'label'   => esc_html__( 'Plan Name', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Pro', 'raw-addons' ),
		] );

		$repeater->add_control( 'badge', [
			'label' => esc_html__( 'Badge (e.g. Most Popular)', 'raw-addons' ),
			'type'  => Controls_Manager::TEXT,
		] );

		$repeater->add_control( 'plan_desc', [
			'label' => esc_html__( 'Plan Description', 'raw-addons' ),
			'type'  => Controls_Manager::TEXT,
		] );

		$repeater->add_control( 'price', [
			'label'   => esc_html__( 'Price', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => '29',
		] );

		$repeater->add_control( 'period', [
			'label'   => esc_html__( 'Billing Period', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( '/ month', 'raw-addons' ),
		] );

		$repeater->add_control( 'features', [
			'label'       => esc_html__( 'Features (one per line)', 'raw-addons' ),
			'type'        => Controls_Manager::TEXTAREA,
			'rows'        => 5,
			'default'     => "10 Projects\n50 GB Storage\nEmail Support\nAPI Access",
			'description' => esc_html__( 'Prefix a line with - to mark it as unavailable.', 'raw-addons' ),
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
			'label'        => esc_html__( 'Highlight / Featured', 'raw-addons' ),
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
					'plan_name' => esc_html__( 'Starter', 'raw-addons' ),
					'price'     => '9',
					'features'  => "5 Projects\n10 GB Storage\nEmail Support\n- API Access",
					'btn_text'  => esc_html__( 'Get Started', 'raw-addons' ),
					'accent_color' => '#64748b',
				],
				[
					'plan_name'      => esc_html__( 'Pro', 'raw-addons' ),
					'badge'          => esc_html__( 'Most Popular', 'raw-addons' ),
					'price'          => '29',
					'features'       => "50 Projects\n100 GB Storage\nPriority Support\nAPI Access",
					'btn_text'       => esc_html__( 'Start Free Trial', 'raw-addons' ),
					'is_highlighted' => 'yes',
					'accent_color'   => '#3b82f6',
				],
				[
					'plan_name' => esc_html__( 'Enterprise', 'raw-addons' ),
					'price'     => '79',
					'features'  => "Unlimited Projects\n1 TB Storage\n24/7 Support\nAPI Access",
					'btn_text'  => esc_html__( 'Contact Sales', 'raw-addons' ),
					'accent_color' => '#7c3aed',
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
			'selectors' => [ '{{WRAPPER}} .apt-card' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'card_radius', [
			'label'      => esc_html__( 'Card Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .apt-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'plan_name_typo',
			'selector' => '{{WRAPPER}} .apt-plan-name',
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'price_typo',
			'label'    => esc_html__( 'Price', 'raw-addons' ),
			'selector' => '{{WRAPPER}} .apt-price',
		] );

		$this->add_control( 'feature_check_color', [
			'label'     => esc_html__( 'Feature ✓ Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .apt-feature.is-avail::before' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'card_shadow',
			'selector' => '{{WRAPPER}} .apt-card',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/advanced-pricing-table/default', $settings );
	}
}
