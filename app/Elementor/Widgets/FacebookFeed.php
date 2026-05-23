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
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FacebookFeed extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Facebook Feed', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-facebook-feed';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-facebook';
	}

	public function get_keywords() {
		return [ 'facebook', 'feed', 'social', 'posts', 'page', 'raw' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_api', [
			'label' => esc_html__( 'Facebook API', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'page_access_token', [
			'label'       => esc_html__( 'Page Access Token', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'description' => esc_html__( 'Facebook Graph API Page Access Token. Never exposed in HTML.', 'raw-addons' ),
			'label_block' => true,
		] );

		$this->add_control( 'page_id', [
			'label'       => esc_html__( 'Page ID', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'description' => esc_html__( 'Your Facebook Page numeric ID.', 'raw-addons' ),
		] );

		$this->add_control( 'post_count', [
			'label'   => esc_html__( 'Number of Posts', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 6,
			'min'     => 1,
			'max'     => 20,
		] );

		$this->add_control( 'cache_time', [
			'label'   => esc_html__( 'Cache Duration', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => '1800',
			'options' => [
				'900'   => esc_html__( '15 Minutes', 'raw-addons' ),
				'1800'  => esc_html__( '30 Minutes', 'raw-addons' ),
				'3600'  => esc_html__( '1 Hour', 'raw-addons' ),
				'21600' => esc_html__( '6 Hours', 'raw-addons' ),
				'86400' => esc_html__( '24 Hours', 'raw-addons' ),
			],
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Display', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'   => esc_html__( 'Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'layout-1',
			'options' => [
				'layout-1'  => esc_html__( 'Style 1 — Classic Card', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Photo Grid', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Dark Theme', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Minimal List', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Magazine Card', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Wide Timeline', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Compact Row', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Featured Post', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Bordered Cards', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Mosaic Grid', 'raw-addons' ),
			],
		] );

		$this->add_control( 'show_media', [
			'label'        => esc_html__( 'Show Post Images', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
		] );

		$this->add_control( 'show_date', [
			'label'        => esc_html__( 'Show Date', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
		] );

		$this->add_control( 'excerpt_length', [
			'label'   => esc_html__( 'Message Length (chars)', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 120,
			'min'     => 20,
			'max'     => 500,
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'card_bg', [
			'label'     => esc_html__( 'Card Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .fbf-card' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'card_radius', [
			'label'      => esc_html__( 'Card Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .fbf-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'card_shadow',
			'selector' => '{{WRAPPER}} .fbf-card',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/facebook-feed/default', $settings );
	}
}
