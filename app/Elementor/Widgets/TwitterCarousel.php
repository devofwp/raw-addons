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

class TwitterCarousel extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Twitter Carousel', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-twitter-carousel';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-gallery-horizontal';
	}

	public function get_keywords() {
		return [ 'twitter', 'x', 'carousel', 'tweet', 'slider', 'social', 'raw' ];
	}

	public function get_script_depends() {
		return [ 'swiper' ];
	}

	public function get_style_depends() {
		return [ 'e-swiper' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_api', [
			'label' => esc_html__( 'Twitter / X API', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'bearer_token', [
			'label'       => esc_html__( 'Bearer Token', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'description' => esc_html__( 'Twitter API v2 Bearer Token. Never exposed in HTML.', 'raw-addons' ),
			'label_block' => true,
		] );

		$this->add_control( 'username', [
			'label'       => esc_html__( 'Username (without @)', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => '',
			'placeholder' => esc_html__( 'e.g. elonmusk', 'raw-addons' ),
		] );

		$this->add_control( 'tweet_count', [
			'label'   => esc_html__( 'Number of Tweets', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 6,
			'min'     => 1,
			'max'     => 15,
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
			'label' => esc_html__( 'Carousel', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'   => esc_html__( 'Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'layout-1',
			'options' => [
				'layout-1'  => esc_html__( 'Style 1 — Standard Slide', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Featured Large', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Dark Theme Slide', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Quote Style', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Mini Cards', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Glass Card', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Stacked Peek', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Minimal Slide', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Author Highlight', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Full-Width Banner', 'raw-addons' ),
			],
		] );

		$this->add_responsive_control( 'slides_per_view', [
			'label'   => esc_html__( 'Slides per View', 'raw-addons' ),
			'type'    => Controls_Manager::NUMBER,
			'default' => 1,
			'min'     => 1,
			'max'     => 3,
		] );

		$this->add_control( 'loop', [
			'label'        => esc_html__( 'Loop', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
		] );

		$this->add_control( 'autoplay', [
			'label'        => esc_html__( 'Autoplay', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => '',
			'return_value' => 'yes',
		] );

		$this->add_control( 'arrows', [
			'label'        => esc_html__( 'Navigation Arrows', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
		] );

		$this->add_control( 'pagination', [
			'label'        => esc_html__( 'Dots Pagination', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
		] );

		$this->add_control( 'show_avatar', [
			'label'        => esc_html__( 'Show Avatar', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'card_bg', [
			'label'     => esc_html__( 'Card Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .twc-slide' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'card_shadow',
			'selector' => '{{WRAPPER}} .twc-slide',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/twitter-carousel/default', $settings );
	}
}
