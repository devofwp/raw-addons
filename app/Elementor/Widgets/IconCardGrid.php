<?php
/**
 * Icon Card Grid: a grid of icon cards in five looks (feature, step, tile,
 * compact row, stat), with optional search, group filter chips, a Free/Pro
 * switch and grouped sections.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\UiKitTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class IconCardGrid extends ElementorBase {

	use UiKitTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Icon Card Grid', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-icon-card-grid';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-layout-grid';
	}

	public function get_keywords() {
		return [ 'cards', 'grid', 'features', 'icon box', 'steps', 'stats', 'filter', 'directory', 'categories' ];
	}

	protected function register_controls() {
		$this->content_cards();
		$this->content_filters();
		$this->style_controls();
	}

	protected function content_cards() {
		$this->start_controls_section( 'sec_cards', [ 'label' => esc_html__( 'Cards', 'raw-addons' ) ] );

		$this->add_control(
			'look',
			[
				'label'   => esc_html__( 'Card Look', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'feature',
				'options' => [
					'feature' => esc_html__( 'Feature: icon, title, text', 'raw-addons' ),
					'step'    => esc_html__( 'Step: big number in the corner', 'raw-addons' ),
					'tile'    => esc_html__( 'Tile: coloured icon and count', 'raw-addons' ),
					'row'     => esc_html__( 'Compact: icon beside the text', 'raw-addons' ),
					'stat'    => esc_html__( 'Stat: big number and label', 'raw-addons' ),
					'shot'    => esc_html__( 'Shot: picture with a caption', 'raw-addons' ),
					'ruled'   => esc_html__( 'Ruled rows: number, title, text, tags', 'raw-addons' ),
				],
			]
		);

		$r = new Repeater();
		$r->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'raw-addons' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'lucide lucide-sparkles', 'library' => 'lucide-icons' ] ] );
		$r->add_control( 'image', [ 'label' => esc_html__( 'Picture', 'raw-addons' ), 'description' => esc_html__( 'Used by the Shot look. Without one, the icon fills the picture area.', 'raw-addons' ), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => '' ], 'dynamic' => [ 'active' => true ] ] );
		$r->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => esc_html__( 'Card title', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$r->add_control( 'description', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'default' => esc_html__( 'One or two lines about this card.', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$r->add_control( 'link', [ 'label' => esc_html__( 'Link', 'raw-addons' ), 'description' => esc_html__( 'Makes the whole card a link.', 'raw-addons' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$r->add_control( 'tags', [ 'label' => esc_html__( 'Tags', 'raw-addons' ), 'description' => esc_html__( 'Ruled rows: small labels, separated by commas.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$r->add_control( 'count', [ 'label' => esc_html__( 'Number', 'raw-addons' ), 'description' => esc_html__( 'Stat: the big number. Tile: the count in the corner. Step and Ruled rows: replaces the item number.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$r->add_control( 'suffix', [ 'label' => esc_html__( 'Number Suffix', 'raw-addons' ), 'description' => esc_html__( 'Stat only, shown in the accent colour (e.g. +, %, -click).', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$r->add_control(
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
		$r->add_control( 'badge_text', [ 'label' => esc_html__( 'Badge Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'condition' => [ 'badge!' => 'none' ] ] );
		$r->add_control(
			'accent',
			[
				'label'     => esc_html__( 'Card Colour', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}}' => '--ricg-accent: {{VALUE}};' ],
			]
		);
		$r->add_control(
			'featured',
			[
				'label'        => esc_html__( 'Dark Card', 'raw-addons' ),
				'description'  => esc_html__( 'Shows this card inverted, to stand out from the rest.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]
		);
		$r->add_control( 'group', [ 'label' => esc_html__( 'Group', 'raw-addons' ), 'description' => esc_html__( 'Slug of a group from the Filters section. Used by the filter chips and grouped layout.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'separator' => 'before' ] );
		$r->add_control( 'keywords', [ 'label' => esc_html__( 'Search Keywords', 'raw-addons' ), 'description' => esc_html__( 'Extra words the search should match.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Cards', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ title || count }}}',
				'default'     => [
					[ 'title' => esc_html__( 'Fast by default', 'raw-addons' ), 'description' => esc_html__( 'Only the styles a page uses are loaded.', 'raw-addons' ), 'icon' => [ 'value' => 'lucide lucide-gauge', 'library' => 'lucide-icons' ] ],
					[ 'title' => esc_html__( 'Matches your kit', 'raw-addons' ), 'description' => esc_html__( 'Colours and fonts follow your global styles.', 'raw-addons' ), 'icon' => [ 'value' => 'lucide lucide-palette', 'library' => 'lucide-icons' ] ],
					[ 'title' => esc_html__( 'Responsive', 'raw-addons' ), 'description' => esc_html__( 'Every layout has tablet and phone settings.', 'raw-addons' ), 'icon' => [ 'value' => 'lucide lucide-smartphone', 'library' => 'lucide-icons' ] ],
				],
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'          => esc_html__( 'Columns', 'raw-addons' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ],
				'selectors'      => [ '{{WRAPPER}} .ricg' => '--ricg-cols: {{VALUE}};' ],
			]
		);
		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Card Title Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div', 'span' => 'span' ],
			]
		);
		$this->rui_scheme_control();
		$this->end_controls_section();
	}

	protected function content_filters() {
		$this->start_controls_section( 'sec_filters', [ 'label' => esc_html__( 'Search & Filters', 'raw-addons' ) ] );

		$this->add_control( 'show_search', [ 'label' => esc_html__( 'Search Box', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ] );
		$this->add_control( 'search_placeholder', [ 'label' => esc_html__( 'Search Placeholder', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Search…', 'raw-addons' ), 'condition' => [ 'show_search' => 'yes' ] ] );
		$this->add_control( 'show_chips', [ 'label' => esc_html__( 'Group Filter Chips', 'raw-addons' ), 'description' => esc_html__( 'One chip per group below, plus “All”.', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ] );
		$this->add_control( 'all_label', [ 'label' => esc_html__( '“All” Label', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'All', 'raw-addons' ), 'condition' => [ 'show_chips' => 'yes' ] ] );
		$this->add_control( 'show_tiers', [ 'label' => esc_html__( 'Free / Pro Switch', 'raw-addons' ), 'description' => esc_html__( 'Filters cards by their Free or Pro badge.', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ] );
		$this->add_control( 'grouped', [ 'label' => esc_html__( 'Show Cards In Groups', 'raw-addons' ), 'description' => esc_html__( 'Each group gets its own heading, in the order below.', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ] );
		$this->add_control( 'sync_hash', [ 'label' => esc_html__( 'Link Chips To The URL', 'raw-addons' ), 'description' => esc_html__( 'Opening page#group selects that group, and picking a chip updates the address.', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'condition' => [ 'show_chips' => 'yes' ] ] );
		$this->add_control( 'empty_text', [ 'label' => esc_html__( 'No Results Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => esc_html__( 'Nothing matches that search. Try a shorter word.', 'raw-addons' ) ] );

		$g = new Repeater();
		$g->add_control( 'slug', [ 'label' => esc_html__( 'Slug', 'raw-addons' ), 'description' => esc_html__( 'Cards with this slug in their Group field belong here.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => 'group' ] );
		$g->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Group', 'raw-addons' ) ] );
		$g->add_control( 'description', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => '' ] );
		$g->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'raw-addons' ), 'type' => Controls_Manager::ICONS ] );
		$g->add_control( 'color', [ 'label' => esc_html__( 'Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}}' => '--ricg-accent: {{VALUE}};' ] ] );
		$this->add_control(
			'groups',
			[
				'label'       => esc_html__( 'Groups', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $g->get_controls(),
				'default'     => [],
				'title_field' => '{{{ title }}}',
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'toolbar_sticky',
			[
				'label'        => esc_html__( 'Sticky Toolbar', 'raw-addons' ),
				'description'  => esc_html__( 'Keeps the search and chips in view while scrolling the grid.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);
		$this->add_control(
			'toolbar_offset',
			[
				'label'     => esc_html__( 'Sticky Top Offset (px)', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 0,
				'min'       => 0,
				'max'       => 400,
				'selectors' => [ '{{WRAPPER}} .ricg' => '--ricg-sticky-top: {{VALUE}}px;' ],
				'condition' => [ 'toolbar_sticky' => 'yes' ],
			]
		);
		$this->end_controls_section();
	}

	protected function style_controls() {
		$this->rui_colors_section( [ 'accent', 'title', 'text' ] );

		$this->start_controls_section( 'sec_style_card', [ 'label' => esc_html__( 'Card', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_responsive_control(
			'gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'selectors'  => [ '{{WRAPPER}} .ricg' => '--ricg-gap: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_control( 'card_bg', [ 'label' => esc_html__( 'Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ricg-card:not(.is-featured)' => 'background-color: {{VALUE}};' ] ] );
		$this->add_control( 'card_border', [ 'label' => esc_html__( 'Border Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ricg-card' => 'border-color: {{VALUE}};' ] ] );
		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .ricg-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);
		$this->add_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [ '{{WRAPPER}} .ricg-card' => 'border-radius: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();

		$this->rui_text_style_section( 'card_title', esc_html__( 'Card Title', 'raw-addons' ), '.ricg-title' );
		$this->rui_text_style_section( 'card_desc', esc_html__( 'Card Text', 'raw-addons' ), '.ricg-desc' );
	}

	protected function render() {
		Fns::get_template( 'elementor/icon-card-grid/default', $this->get_settings_for_display() );
	}
}
