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
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PriceMenu extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Price Menu', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-price-menu';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-tag';
	}

	public function get_keywords() {
		return [ 'price', 'menu', 'restaurant', 'food', 'service', 'raw' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Menu Items', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'       => esc_html__( 'Style', 'raw-addons' ),
			'description' => esc_html__( 'Changes how menu items, prices and images are arranged.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'layout-1',
			'options'     => [
				'layout-1'  => esc_html__( 'Style 1 — Classic List', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Card Grid', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Image Card', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Horizontal Row', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Chalkboard Dark', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Elegant Script', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Magazine Grid', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Minimal Dotted', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Tag Badge', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Two-Column Split', 'raw-addons' ),
			],
		] );

		$this->add_control( 'currency', [
			'label'       => esc_html__( 'Currency Symbol', 'raw-addons' ),
			'description' => esc_html__( 'Shown right before every price and old price.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => '$',
		] );

		$repeater = new Repeater();

		$repeater->add_control( 'name', [
			'label'   => esc_html__( 'Item Name', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Menu Item', 'raw-addons' ),
		] );

		$repeater->add_control( 'description', [
			'label' => esc_html__( 'Description', 'raw-addons' ),
			'type'  => Controls_Manager::TEXTAREA,
			'rows'  => 2,
		] );

		$repeater->add_control( 'price', [
			'label'   => esc_html__( 'Price', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => '12.99',
		] );

		$repeater->add_control( 'old_price', [
			'label'       => esc_html__( 'Old Price (strikethrough)', 'raw-addons' ),
			'description' => esc_html__( 'Shown crossed out next to the price. Leave empty to hide it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
		] );

		$repeater->add_control( 'image', [
			'label'       => esc_html__( 'Image', 'raw-addons' ),
			'description' => esc_html__( 'Optional photo shown with the item.', 'raw-addons' ),
			'type'        => Controls_Manager::MEDIA,
		] );

		$repeater->add_control( 'badge', [
			'label'       => esc_html__( 'Badge', 'raw-addons' ),
			'description' => esc_html__( 'Small tag shown next to the item name, such as New or Spicy.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
		] );

		$repeater->add_control( 'badge_color', [
			'label'       => esc_html__( 'Badge Color', 'raw-addons' ),
			'description' => esc_html__( 'Background colour of this item’s badge.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
			'default'     => '#ef4444',
		] );

		$repeater->add_control( 'is_popular', [
			'label'        => esc_html__( 'Mark as Popular', 'raw-addons' ),
			'description'  => esc_html__( 'Adds a “Popular” flag next to the item name.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
		] );

		$repeater->add_control( 'is_section_title', [
			'label'        => esc_html__( 'Section Title Row', 'raw-addons' ),
			'description'  => esc_html__( 'Turns this row into a category heading; only the item name is shown.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
		] );

		$this->add_control( 'items', [
			'label'       => esc_html__( 'Items', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $repeater->get_controls(),
			'default'     => [
				[ 'name' => esc_html__( 'Appetizers', 'raw-addons' ), 'is_section_title' => 'yes' ],
				[ 'name' => esc_html__( 'Caesar Salad', 'raw-addons' ), 'description' => esc_html__( 'Romaine, croutons, parmesan', 'raw-addons' ), 'price' => '9.99' ],
				[ 'name' => esc_html__( 'Soup of the Day', 'raw-addons' ), 'price' => '7.50' ],
				[ 'name' => esc_html__( 'Mains', 'raw-addons' ), 'is_section_title' => 'yes' ],
				[ 'name' => esc_html__( 'Grilled Salmon', 'raw-addons' ), 'description' => esc_html__( 'Served with seasonal vegetables', 'raw-addons' ), 'price' => '22.00', 'is_popular' => 'yes' ],
				[ 'name' => esc_html__( 'Ribeye Steak', 'raw-addons' ), 'price' => '34.00' ],
			],
			'title_field' => '{{{ name }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'item_bg', [
			'label'     => esc_html__( 'Item Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .pm-item' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'item_radius', [
			'label'      => esc_html__( 'Item Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .pm-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'name_typo',
			'selector' => '{{WRAPPER}} .pm-name',
		] );

		$this->add_control( 'name_color', [
			'label'     => esc_html__( 'Name Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .pm-name' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'price_color', [
			'label'     => esc_html__( 'Price Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .pm-price' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'desc_color', [
			'label'     => esc_html__( 'Description Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .pm-desc' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'divider_color', [
			'label'     => esc_html__( 'Divider Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .pm-divider' => 'background-color: {{VALUE}};', '{{WRAPPER}} .pm-dots' => 'border-bottom-color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'item_shadow',
			'selector' => '{{WRAPPER}} .pm-item',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/price-menu/default', $settings );
	}
}
