<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SocialShare extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Social Share', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-social-share';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-share-2';
	}

	public function get_keywords() {
		return [ 'social', 'share', 'facebook', 'twitter', 'linkedin', 'raw' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Social Share', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'       => esc_html__( 'Style', 'raw-addons' ),
			'description' => esc_html__( 'Switches between ten preset share button designs; some show platform names.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'layout-1',
			'options'     => [
				'layout-1'  => esc_html__( 'Style 1 — Icon Buttons Row', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Icon + Label Buttons', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Vertical Sidebar', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Floating Sticky Left', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Dark Theme', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Minimal Text Links', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Pill Buttons', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Count Display', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Gradient Buttons', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Compact + Copy Link', 'raw-addons' ),
			],
		] );

		$this->add_control( 'share_label', [
			'label'       => esc_html__( 'Label', 'raw-addons' ),
			'description' => esc_html__( 'Text shown before the buttons; leave empty to hide it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => esc_html__( 'Share this:', 'raw-addons' ),
		] );

		$this->add_control( 'url_source', [
			'label'       => esc_html__( 'URL to Share', 'raw-addons' ),
			'description' => esc_html__( 'Share the page being viewed, or a fixed link you enter.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'current',
			'options'     => [
				'current' => esc_html__( 'Current Page URL', 'raw-addons' ),
				'custom'  => esc_html__( 'Custom URL', 'raw-addons' ),
			],
		] );

		$this->add_control( 'custom_url', [
			'label'     => esc_html__( 'Custom URL', 'raw-addons' ),
			'type'      => Controls_Manager::URL,
			'condition' => [ 'url_source' => 'custom' ],
		] );

		$this->add_control( 'custom_title', [
			'label'       => esc_html__( 'Share Title / Message', 'raw-addons' ),
			'description' => esc_html__( 'Text sent with the shared link; leave empty to use the page title.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => esc_html__( 'Defaults to page title', 'raw-addons' ),
		] );

		$rep = new Repeater();

		$rep->add_control( 'platform', [
			'label'   => esc_html__( 'Platform', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'facebook',
			'options' => [
				'facebook'  => esc_html__( 'Facebook', 'raw-addons' ),
				'twitter'   => esc_html__( 'Twitter / X', 'raw-addons' ),
				'linkedin'  => esc_html__( 'LinkedIn', 'raw-addons' ),
				'whatsapp'  => esc_html__( 'WhatsApp', 'raw-addons' ),
				'telegram'  => esc_html__( 'Telegram', 'raw-addons' ),
				'pinterest' => esc_html__( 'Pinterest', 'raw-addons' ),
				'reddit'    => esc_html__( 'Reddit', 'raw-addons' ),
				'email'     => esc_html__( 'Email', 'raw-addons' ),
				'copy'      => esc_html__( 'Copy Link', 'raw-addons' ),
			],
		] );

		$rep->add_control( 'custom_label', [
			'label'       => esc_html__( 'Custom Label (optional)', 'raw-addons' ),
			'description' => esc_html__( 'Replaces the platform name; visible only in styles that show text labels.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => esc_html__( 'Auto-filled from platform', 'raw-addons' ),
		] );

		$this->add_control( 'platforms', [
			'label'       => esc_html__( 'Platforms', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [
				[ 'platform' => 'facebook' ],
				[ 'platform' => 'twitter' ],
				[ 'platform' => 'linkedin' ],
				[ 'platform' => 'whatsapp' ],
				[ 'platform' => 'copy' ],
			],
			'title_field' => '{{{ platform }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'button_size', [
			'label'   => esc_html__( 'Button Size', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'md',
			'options' => [
				'sm' => esc_html__( 'Small', 'raw-addons' ),
				'md' => esc_html__( 'Medium', 'raw-addons' ),
				'lg' => esc_html__( 'Large', 'raw-addons' ),
			],
		] );

		$this->add_responsive_control( 'alignment', [
			'label'     => esc_html__( 'Alignment', 'raw-addons' ),
			'type'      => Controls_Manager::CHOOSE,
			'options'   => [
				'flex-start' => [ 'title' => esc_html__( 'Left', 'raw-addons' ),   'icon' => 'eicon-text-align-left' ],
				'center'     => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
				'flex-end'   => [ 'title' => esc_html__( 'Right', 'raw-addons' ),  'icon' => 'eicon-text-align-right' ],
			],
			'default'   => 'flex-start',
			'selectors' => [ '{{WRAPPER}} .ss-list' => 'justify-content: {{VALUE}};' ],
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/social-share/default', $settings );
	}
}
