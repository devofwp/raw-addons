<?php
/**
 * Notice Box: a one-line message with an icon and an optional link, as an
 * announcement bar, a warning, a tip, an info box or a plain note.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NoticeBox extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Notice Box', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-notice-box';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-info';
	}

	public function get_keywords() {
		return [ 'notice', 'alert', 'announcement', 'bar', 'note', 'tip', 'message', 'callout' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_content', [ 'label' => esc_html__( 'Notice', 'raw-addons' ) ] );
		$this->add_control(
			'look',
			[
				'label'   => esc_html__( 'Look', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'info',
				'options' => [
					'bar'     => esc_html__( 'Announcement bar', 'raw-addons' ),
					'info'    => esc_html__( 'Info box', 'raw-addons' ),
					'warning' => esc_html__( 'Warning box', 'raw-addons' ),
					'tip'     => esc_html__( 'Dashed tip (on dark)', 'raw-addons' ),
					'accent'  => esc_html__( 'Accent tip (on light)', 'raw-addons' ),
					'plain'   => esc_html__( 'Plain small note', 'raw-addons' ),
				],
			]
		);
		$this->add_control(
			'icon',
			[
				'label'   => esc_html__( 'Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => 'lucide lucide-info', 'library' => 'lucide-icons' ],
			]
		);
		$this->add_control(
			'text',
			[
				'label'       => esc_html__( 'Text', 'raw-addons' ),
				'description' => esc_html__( 'Bold, italic, code and links are allowed.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Heads up: this is a short message for your visitors.', 'raw-addons' ),
				'dynamic'     => [ 'active' => true ],
			]
		);
		$this->add_control( 'link_text', [ 'label' => esc_html__( 'Link Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'link', [ 'label' => esc_html__( 'Link', 'raw-addons' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'condition' => [ 'link_text!' => '' ] ] );
		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => esc_html__( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center'     => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
				],
				'selectors' => [ '{{WRAPPER}} .rnb' => 'justify-content: {{VALUE}}; text-align: {{VALUE}};' ],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [ 'label' => esc_html__( 'Box', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_control( 'bg', [ 'label' => esc_html__( 'Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rnb' => 'background-color: {{VALUE}};' ] ] );
		$this->add_control( 'border_color', [ 'label' => esc_html__( 'Border Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rnb' => 'border-color: {{VALUE}};' ] ] );
		$this->add_control( 'text_color', [ 'label' => esc_html__( 'Text Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rnb' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'strong_color', [ 'label' => esc_html__( 'Bold & Link Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rnb b, {{WRAPPER}} .rnb strong, {{WRAPPER}} .rnb a' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'icon_color', [ 'label' => esc_html__( 'Icon Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rnb-icon' => 'color: {{VALUE}};' ] ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'text_typo', 'selector' => '{{WRAPPER}} .rnb' ] );
		$this->add_responsive_control(
			'padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .rnb' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);
		$this->add_control(
			'radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .rnb' => 'border-radius: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/notice-box/default', $this->get_settings_for_display() );
	}
}
