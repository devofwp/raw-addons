<?php
/**
 * Anchor Nav: a row of pill links to sections on the same page, numbered,
 * with the link of the section in view highlighted.
 *
 * Make it sticky with the container's Advanced → Sticky — Raw Addons setting.
 *
 * @package RawAddons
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

class AnchorNav extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Anchor Nav', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-anchor-nav';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-list-ordered';
	}

	public function get_keywords() {
		return [ 'anchor', 'jump', 'links', 'in page', 'scroll spy', 'sections', 'nav', 'pills' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_content', [ 'label' => esc_html__( 'Links', 'raw-addons' ) ] );
		$r = new Repeater();
		$r->add_control( 'label', [ 'label' => esc_html__( 'Label', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Section', 'raw-addons' ) ] );
		$r->add_control( 'anchor', [ 'label' => esc_html__( 'Section CSS ID', 'raw-addons' ), 'description' => esc_html__( 'The CSS ID of the section to jump to, without #.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$r->add_control(
			'level',
			[
				'label'   => esc_html__( 'Level', 'raw-addons' ),
				'description' => esc_html__( 'Level 2 links are indented in the List look.', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '1',
				'options' => [ '1' => esc_html__( 'Main', 'raw-addons' ), '2' => esc_html__( 'Sub', 'raw-addons' ) ],
			]
		);
		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Links', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => [
					[ 'label' => esc_html__( 'Overview', 'raw-addons' ), 'anchor' => 'overview' ],
					[ 'label' => esc_html__( 'Features', 'raw-addons' ), 'anchor' => 'features' ],
					[ 'label' => esc_html__( 'Pricing', 'raw-addons' ), 'anchor' => 'pricing' ],
				],
			]
		);
		$this->add_control(
			'look',
			[
				'label'     => esc_html__( 'Look', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'pills',
				'separator' => 'before',
				'options'   => [
					'pills' => esc_html__( 'Pills in a row', 'raw-addons' ),
					'list'  => esc_html__( 'List ("On this page")', 'raw-addons' ),
				],
			]
		);
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'On this page', 'raw-addons' ), 'condition' => [ 'look' => 'list' ] ] );
		$this->add_control( 'numbered', [ 'label' => esc_html__( 'Number The Links', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ] );
		$this->add_control( 'spy', [ 'label' => esc_html__( 'Highlight The Section In View', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ] );
		$this->add_control( 'aria_label', [ 'label' => esc_html__( 'Accessible Name', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'On this page', 'raw-addons' ) ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [ 'label' => esc_html__( 'Links', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'link_typo', 'selector' => '{{WRAPPER}} .ran a' ] );
		$this->add_control( 'link_color', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ran a' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'link_bg', [ 'label' => esc_html__( 'Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ran a' => 'background-color: {{VALUE}};' ] ] );
		$this->add_control( 'link_border', [ 'label' => esc_html__( 'Border', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ran a' => 'border-color: {{VALUE}};' ] ] );
		$this->add_control( 'active_bg', [ 'label' => esc_html__( 'Active Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ran a.is-active' => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ] ] );
		$this->add_control( 'active_color', [ 'label' => esc_html__( 'Active Text', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ran a.is-active' => 'color: {{VALUE}};' ] ] );
		$this->add_responsive_control(
			'gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .ran' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/anchor-nav/default', $this->get_settings_for_display() );
	}
}
