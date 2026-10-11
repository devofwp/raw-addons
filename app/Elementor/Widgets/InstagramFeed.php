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

class InstagramFeed extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Instagram Feed', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-instagram-feed';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-aperture';
	}

	public function get_keywords() {
		return [ 'instagram', 'feed', 'social', 'photos', 'grid', 'raw' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_api', [
			'label' => esc_html__( 'Instagram API', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'access_token', [
			'label'       => esc_html__( 'Access Token', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'description' => esc_html__( 'Instagram Basic Display API long-lived access token. Never shared in HTML output.', 'raw-addons' ),
			'label_block' => true,
		] );

		$this->add_control( 'media_count', [
			'label'   => esc_html__( 'Number of Posts', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 9,
			'min'     => 1,
			'max'     => 30,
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
				'layout-1'  => esc_html__( 'Style 1 — 3-Column Grid', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — 4-Column Grid', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Masonry Grid', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Horizontal Scroll', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Featured + Grid', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Card with Caption', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Hover Overlay', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Polaroid', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — No-Gap Tiles', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Mosaic', 'raw-addons' ),
			],
		] );

		$this->add_control( 'columns', [
			'label'   => esc_html__( 'Columns', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'options' => [ '' => esc_html__( 'Layout default', 'raw-addons' ), '2' => '2', '3' => '3', '4' => '4', '5' => '5' ],
			// A variable, not grid-template-columns: written directly it out-specified every
			// layout's own column count (Style 2 rendered 3 columns).
			'selectors' => [ '{{WRAPPER}} .igf-wrap' => '--igf-cols: {{VALUE}};' ],
		] );

		$this->add_control( 'show_caption', [
			'label'        => esc_html__( 'Show Caption', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => '',
			'return_value' => 'yes',
		] );

		$this->add_control( 'open_in', [
			'label'   => esc_html__( 'On Click', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'instagram',
			'options' => [
				'instagram' => esc_html__( 'Open on Instagram', 'raw-addons' ),
				'new_tab'   => esc_html__( 'New Tab', 'raw-addons' ),
				'none'      => esc_html__( 'No Link', 'raw-addons' ),
			],
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_responsive_control( 'grid_gap', [
			'label'     => esc_html__( 'Grid Gap', 'raw-addons' ),
			'type'      => Controls_Manager::SLIDER,
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
			// No default and a variable, so the No-Gap style keeps its own 0 gap.
			'selectors' => [ '{{WRAPPER}} .igf-wrap' => '--igf-gap: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'image_radius', [
			'label'      => esc_html__( 'Image Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .igf-item img, {{WRAPPER}} .igf-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'item_shadow',
			'selector' => '{{WRAPPER}} .igf-item',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/instagram-feed/default', $settings );
	}
}
