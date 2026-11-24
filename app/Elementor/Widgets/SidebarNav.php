<?php
/**
 * Sidebar Nav: a docs / knowledge-base sidebar. Top links, then collapsible
 * groups of links with a filter box. The link to the page being viewed is
 * marked current and its group opens; on small screens the list folds behind
 * a toggle button.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\UiKitTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SidebarNav extends ElementorBase {

	use UiKitTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Sidebar Nav', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-sidebar-nav';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-panel-left';
	}

	public function get_keywords() {
		return [ 'sidebar', 'docs', 'navigation', 'menu', 'knowledge base', 'tree', 'filter', 'links' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_top', [ 'label' => esc_html__( 'Top Links', 'raw-addons' ) ] );
		$top = new Repeater();
		$top->add_control( 'label', [ 'label' => esc_html__( 'Label', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Overview', 'raw-addons' ) ] );
		$top->add_control( 'link', [ 'label' => esc_html__( 'Link', 'raw-addons' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$top->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'raw-addons' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'lucide lucide-book-open', 'library' => 'lucide-icons' ] ] );
		$this->add_control(
			'top_links',
			[
				'label'       => esc_html__( 'Top Links', 'raw-addons' ),
				'description' => esc_html__( 'Bold links above the groups, e.g. the docs home.', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $top->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => [ [ 'label' => esc_html__( 'Overview', 'raw-addons' ), 'link' => [ 'url' => '#' ] ] ],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'sec_groups', [ 'label' => esc_html__( 'Groups', 'raw-addons' ) ] );
		$this->add_control( 'groups_label', [ 'label' => esc_html__( 'Label Above The Groups', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Guides', 'raw-addons' ) ] );
		$g = new Repeater();
		$g->add_control( 'slug', [ 'label' => esc_html__( 'Slug', 'raw-addons' ), 'description' => esc_html__( 'Links whose Group field holds this slug go in this group.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => 'basics' ] );
		$g->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Basics', 'raw-addons' ) ] );
		$g->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'raw-addons' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'lucide lucide-folder', 'library' => 'lucide-icons' ] ] );
		$g->add_control( 'color', [ 'label' => esc_html__( 'Icon Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}}' => '--rsn-cat: {{VALUE}};' ] ] );
		$g->add_control( 'open', [ 'label' => esc_html__( 'Open By Default', 'raw-addons' ), 'description' => esc_html__( 'The group holding the current page opens anyway.', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ] );
		$this->add_control(
			'groups',
			[
				'label'       => esc_html__( 'Groups', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $g->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[ 'slug' => 'basics', 'title' => esc_html__( 'Basics', 'raw-addons' ), 'open' => 'yes' ],
					[ 'slug' => 'advanced', 'title' => esc_html__( 'Advanced', 'raw-addons' ) ],
				],
			]
		);

		$l = new Repeater();
		$l->add_control( 'label', [ 'label' => esc_html__( 'Label', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Page', 'raw-addons' ) ] );
		$l->add_control( 'link', [ 'label' => esc_html__( 'Link', 'raw-addons' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$l->add_control( 'group', [ 'label' => esc_html__( 'Group', 'raw-addons' ), 'description' => esc_html__( 'Slug of the group it belongs to.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => 'basics' ] );
		$l->add_control(
			'badge',
			[
				'label'   => esc_html__( 'Badge', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'    => esc_html__( 'None', 'raw-addons' ),
					'free'    => esc_html__( 'Free', 'raw-addons' ),
					'pro'     => esc_html__( 'Pro', 'raw-addons' ),
					'neutral' => esc_html__( 'Custom text', 'raw-addons' ),
				],
			]
		);
		$l->add_control( 'badge_text', [ 'label' => esc_html__( 'Badge Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'condition' => [ 'badge!' => 'none' ] ] );
		$this->add_control(
			'links',
			[
				'label'       => esc_html__( 'Links', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $l->get_controls(),
				'title_field' => '{{{ group }}} › {{{ label }}}',
				'separator'   => 'before',
				'default'     => [
					[ 'label' => esc_html__( 'Install', 'raw-addons' ), 'group' => 'basics', 'link' => [ 'url' => '#' ] ],
					[ 'label' => esc_html__( 'First page', 'raw-addons' ), 'group' => 'basics', 'link' => [ 'url' => '#' ] ],
					[ 'label' => esc_html__( 'Hooks', 'raw-addons' ), 'group' => 'advanced', 'link' => [ 'url' => '#' ] ],
				],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'sec_behaviour', [ 'label' => esc_html__( 'Filter & Mobile', 'raw-addons' ) ] );
		$this->add_control( 'show_search', [ 'label' => esc_html__( 'Filter Box', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ] );
		$this->add_control( 'search_placeholder', [ 'label' => esc_html__( 'Placeholder', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Filter', 'raw-addons' ), 'condition' => [ 'show_search' => 'yes' ] ] );
		$this->add_control( 'empty_text', [ 'label' => esc_html__( 'No Match Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Nothing matches.', 'raw-addons' ), 'condition' => [ 'show_search' => 'yes' ] ] );
		$this->add_control(
			'collapse',
			[
				'label'     => esc_html__( 'Fold Behind A Button On', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'tablet',
				'separator' => 'before',
				'options'   => [
					'none'   => esc_html__( 'Never', 'raw-addons' ),
					'tablet' => esc_html__( 'Tablet and mobile', 'raw-addons' ),
					'mobile' => esc_html__( 'Mobile only', 'raw-addons' ),
				],
			]
		);
		$this->add_control( 'toggle_text', [ 'label' => esc_html__( 'Button Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Browse the docs', 'raw-addons' ), 'condition' => [ 'collapse!' => 'none' ] ] );
		$this->add_responsive_control(
			'max_height',
			[
				'label'       => esc_html__( 'Max Height', 'raw-addons' ),
				'description' => esc_html__( 'Scrolls inside itself when taller. Use with a sticky column so the sidebar stays in view.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'vh', 'px' ],
				'range'       => [ 'vh' => [ 'min' => 30, 'max' => 100 ], 'px' => [ 'min' => 200, 'max' => 1400 ] ],
				'separator'   => 'before',
				'selectors'   => [ '{{WRAPPER}} .rsn-inner' => 'max-height: {{SIZE}}{{UNIT}}; overflow-y: auto;' ],
			]
		);
		$this->end_controls_section();

		$this->rui_colors_section( [ 'accent', 'title', 'text' ] );

		$this->start_controls_section( 'sec_style_links', [ 'label' => esc_html__( 'Links', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'link_typo', 'selector' => '{{WRAPPER}} .rsn-links a' ] );
		$this->add_control( 'hover_bg', [ 'label' => esc_html__( 'Hover Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsn' => '--rsn-hover: {{VALUE}};' ] ] );
		$this->add_control( 'current_bg', [ 'label' => esc_html__( 'Current Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsn' => '--rsn-current-bg: {{VALUE}};' ] ] );
		$this->add_control( 'current_color', [ 'label' => esc_html__( 'Current Text', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsn' => '--rsn-current: {{VALUE}};' ] ] );
		$this->end_controls_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/sidebar-nav/default', $this->get_settings_for_display() );
	}
}
