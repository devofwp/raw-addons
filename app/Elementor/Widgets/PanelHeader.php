<?php
/**
 * Panel Header: the head row of a card or showcase panel — a browser-window
 * bar, an icon + title with a link, or a numbered title with a badge and an
 * action (link, or "Copy" which copies a section for Live Paste).
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\CopyPayload;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PanelHeader extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Panel Header', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-panel-header';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-app-window';
	}

	public function get_keywords() {
		return [ 'panel', 'header', 'card head', 'browser', 'window', 'copy', 'live paste', 'numbered' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_content', [ 'label' => esc_html__( 'Header', 'raw-addons' ) ] );
		$this->add_control(
			'look',
			[
				'label'   => esc_html__( 'Look', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'title',
				'options' => [
					'window'   => esc_html__( 'Browser window bar', 'raw-addons' ),
					'title'    => esc_html__( 'Icon, title and link', 'raw-addons' ),
					'numbered' => esc_html__( 'Number, title and action', 'raw-addons' ),
				],
			]
		);
		$this->add_control( 'number', [ 'label' => esc_html__( 'Number', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '01', 'condition' => [ 'look' => 'numbered' ] ] );
		$this->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'raw-addons' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'lucide lucide-layout-grid', 'library' => 'lucide-icons' ], 'condition' => [ 'look' => 'title' ] ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'description' => esc_html__( 'In the window bar this is the small label on the right.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => esc_html__( 'Panel title', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control(
			'title_tag',
			[
				'label'     => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div', 'span' => 'span' ],
				'condition' => [ 'look!' => 'window' ],
			]
		);
		$this->add_control(
			'badge',
			[
				'label'     => esc_html__( 'Badge', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'none',
				'options'   => [
					'none'    => esc_html__( 'None', 'raw-addons' ),
					'free'    => esc_html__( 'Free', 'raw-addons' ),
					'pro'     => esc_html__( 'Pro', 'raw-addons' ),
					'neutral' => esc_html__( 'Custom text', 'raw-addons' ),
				],
				'condition' => [ 'look' => 'numbered' ],
			]
		);
		$this->add_control( 'badge_text', [ 'label' => esc_html__( 'Badge Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'condition' => [ 'look' => 'numbered', 'badge!' => 'none' ] ] );

		$this->add_control(
			'action',
			[
				'label'     => esc_html__( 'Action', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'link',
				'options'   => [
					'none' => esc_html__( 'None', 'raw-addons' ),
					'link' => esc_html__( 'Link', 'raw-addons' ),
					'copy' => esc_html__( 'Copy a section (Live Paste)', 'raw-addons' ),
				],
				'separator' => 'before',
				'condition' => [ 'look!' => 'window' ],
			]
		);
		$this->add_control( 'action_text', [ 'label' => esc_html__( 'Action Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'View all', 'raw-addons' ), 'condition' => [ 'look!' => 'window', 'action!' => 'none' ] ] );
		$this->add_control( 'action_link', [ 'label' => esc_html__( 'Link', 'raw-addons' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'condition' => [ 'look!' => 'window', 'action' => 'link' ] ] );
		$this->add_control(
			'copy_target',
			[
				'label'       => esc_html__( 'Section To Copy (CSS ID)', 'raw-addons' ),
				'description' => esc_html__( 'The CSS ID of a container on this page (Advanced → CSS ID). Visitors can paste it into their own editor with Raw Addons Live Paste. Access tokens and API keys in its widgets are left out.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'condition'   => [ 'look!' => 'window', 'action' => 'copy' ],
			]
		);
		$this->add_control( 'copied_text', [ 'label' => esc_html__( 'Text After Copying', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Copied', 'raw-addons' ), 'condition' => [ 'look!' => 'window', 'action' => 'copy' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [ 'label' => esc_html__( 'Header', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_control( 'bg', [ 'label' => esc_html__( 'Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rph' => 'background-color: {{VALUE}};' ] ] );
		$this->add_control( 'border_color', [ 'label' => esc_html__( 'Bottom Border', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rph' => 'border-bottom-color: {{VALUE}};' ] ] );
		$this->add_control( 'accent', [ 'label' => esc_html__( 'Accent', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rui' => '--rui-accent: {{VALUE}};' ] ] );
		$this->add_control( 'title_color', [ 'label' => esc_html__( 'Title Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rph-title' => 'color: {{VALUE}};' ] ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .rph-title' ] );
		$this->add_responsive_control(
			'padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .rph' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( 'copy' === ( $s['action'] ?? '' ) ) {
			$s['copy_target'] = CopyPayload::register( (string) ( $s['copy_target'] ?? '' ) );
		}
		Fns::get_template( 'elementor/panel-header/default', $s );
	}
}
