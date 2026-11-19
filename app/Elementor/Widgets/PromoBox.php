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
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PromoBox extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Promo Box', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-promo-box';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-megaphone';
	}

	public function get_keywords() {
		return [ 'promo', 'box', 'cta', 'banner', 'offer', 'raw' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Promo Box', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'   => esc_html__( 'Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'layout-1',
			'options' => [
				'layout-1'  => esc_html__( 'Style 1 — Classic CTA Card', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Image + Content Split', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Gradient Hero Banner', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Floating Badge Card', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Dark Offer Panel', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Countdown Deal', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Inline Strip', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Glassmorphism', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Minimal Border', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Coupon Style', 'raw-addons' ),
			],
		] );

		$this->add_control( 'badge_text', [
			'label'       => esc_html__( 'Badge / Tag', 'raw-addons' ),
			'description' => esc_html__( 'Small tag shown above the title. Leave empty to hide it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => esc_html__( '🔥 Limited Offer', 'raw-addons' ),
		] );

		$this->add_control( 'title', [
			'label'       => esc_html__( 'Title', 'raw-addons' ),
			'description' => esc_html__( 'Line breaks you type are kept on the page.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXTAREA,
			'rows'        => 2,
			'default'     => esc_html__( 'Get 50% Off Today', 'raw-addons' ),
		] );

		$this->add_control( 'subtitle', [
			'label'   => esc_html__( 'Subtitle', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => esc_html__( 'Upgrade to Pro and save big', 'raw-addons' ),
		] );

		$this->add_control( 'description', [
			'label'       => esc_html__( 'Description', 'raw-addons' ),
			'description' => esc_html__( 'Text shown below the subtitle. Leave empty to hide it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXTAREA,
			'rows'        => 2,
		] );

		$this->add_control( 'image', [
			'label'       => esc_html__( 'Image', 'raw-addons' ),
			'description' => esc_html__( 'Used as the background in Style 3; not shown in Styles 1 and 6.', 'raw-addons' ),
			'type'        => Controls_Manager::MEDIA,
		] );

		$this->add_control( 'btn1_text', [
			'label'       => esc_html__( 'Button 1 Text', 'raw-addons' ),
			'description' => esc_html__( 'Leave empty to hide this button.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => esc_html__( 'Grab the Deal', 'raw-addons' ),
		] );

		$this->add_control( 'btn1_url', [
			'label'         => esc_html__( 'Button 1 URL', 'raw-addons' ),
			'type'          => Controls_Manager::URL,
			'show_external' => true,
		] );

		$this->add_control( 'btn2_text', [
			'label'       => esc_html__( 'Button 2 Text', 'raw-addons' ),
			'description' => esc_html__( 'Leave empty to hide this button.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
		] );

		$this->add_control( 'btn2_url', [
			'label'         => esc_html__( 'Button 2 URL', 'raw-addons' ),
			'type'          => Controls_Manager::URL,
			'show_external' => true,
		] );

		$this->add_control( 'coupon_code', [
			'label'       => esc_html__( 'Coupon Code', 'raw-addons' ),
			'description' => esc_html__( 'Visitors can click the code to copy it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'SAVE50',
			'condition'   => [ 'layout' => 'layout-10' ],
		] );

		$this->add_control( 'countdown_date', [
			'label'       => esc_html__( 'Countdown End Date', 'raw-addons' ),
			'type'        => Controls_Manager::DATE_TIME,
			'default'     => gmdate( 'Y-m-d H:i', strtotime( '+7 days' ) ),
			'condition'   => [ 'layout' => 'layout-6' ],
			'description' => esc_html__( 'Set a future date/time for the deal countdown.', 'raw-addons' ),
		] );

		$this->add_responsive_control( 'align', [
			'label'     => esc_html__( 'Alignment', 'raw-addons' ),
			'type'      => Controls_Manager::CHOOSE,
			'options'   => [
				'left'   => [ 'title' => esc_html__( 'Left', 'raw-addons' ),   'icon' => 'eicon-text-align-left' ],
				'center' => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
				'right'  => [ 'title' => esc_html__( 'Right', 'raw-addons' ),  'icon' => 'eicon-text-align-right' ],
			],
			'default'   => 'center',
			// --pb-justify lines up the flex rows (buttons, countdown) with the text.
			'selectors' => [ '{{WRAPPER}} .pb-inner' => 'text-align: {{VALUE}}; --pb-justify: {{VALUE}};' ],
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_group_control( Group_Control_Background::get_type(), [
			'name'     => 'box_bg',
			'selector' => '{{WRAPPER}} .pb-box',
		] );

		$this->add_responsive_control( 'box_radius', [
			'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .pb-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'box_padding', [
			'label'      => esc_html__( 'Padding', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', 'em' ],
			'selectors'  => [ '{{WRAPPER}} .pb-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'title_typo',
			'selector' => '{{WRAPPER}} .pb-title',
		] );

		$this->add_control( 'title_color', [
			'label'     => esc_html__( 'Title Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .pb-title' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'subtitle_color', [
			'label'       => esc_html__( 'Subtitle Color', 'raw-addons' ),
			'description' => esc_html__( 'Also colors the description text.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
			'selectors'   => [ '{{WRAPPER}} .pb-subtitle, {{WRAPPER}} .pb-desc' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'badge_bg', [
			'label'     => esc_html__( 'Badge Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ef4444',
			'selectors' => [ '{{WRAPPER}} .pb-badge' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'btn1_bg', [
			'label'     => esc_html__( 'Button 1 Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .pb-btn-primary' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'btn1_color', [
			'label'     => esc_html__( 'Button 1 Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .pb-btn-primary' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'box_shadow',
			'selector' => '{{WRAPPER}} .pb-box',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/promo-box/default', $settings );
	}
}
