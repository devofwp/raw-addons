<?php
/**
 * Post Meta widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\PostSourceTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostMeta
 *
 * The byline of a post — author, date, comment count, terms, custom fields —
 * as a list of items the user builds themselves, each with its own icon and
 * prefix. @see \RawAddons\Helper\PostMetaFns for what each type resolves to
 * and which of core's functions read globals rather than arguments, and
 * \RawAddons\Helper\PostFns for what "current" means.
 */
class PostMeta extends ElementorBase {

	use PostSourceTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Post Meta', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-post-meta';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-info';
	}

	public function get_keywords() {
		return [ 'post meta', 'post info', 'byline', 'author', 'date', 'comments', 'terms', 'category', 'single', 'theme builder', 'dynamic' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->layout_section();
		$this->style_items_section();
		$this->style_icon_section();
		$this->style_separator_section();
	}

	/**
	 * Every public taxonomy, for the terms item.
	 *
	 * Read at control-registration time, which only happens in the editor —
	 * where every plugin that registers one is loaded.
	 */
	protected function taxonomy_options(): array {
		$options = [];

		foreach ( get_taxonomies( [ 'public' => true ], 'objects' ) as $taxonomy ) {
			$options[ $taxonomy->name ] = $taxonomy->label ? $taxonomy->label : $taxonomy->name;
		}

		return $options ? $options : [ 'category' => esc_html__( 'Categories', 'raw-addons' ) ];
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function content_section() {
		$this->start_controls_section(
			'sec_post_meta',
			[
				'label' => esc_html__( 'Post Meta', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->post_source_controls( __( 'In a header or footer template the editor shows the template\'s own meta, which is rarely what the page will say.', 'raw-addons' ) );

		$repeater = new Repeater();

		$repeater->add_control(
			'item_type',
			[
				'label'   => esc_html__( 'Type', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'author',
				'options' => [
					'author'   => esc_html__( 'Author', 'raw-addons' ),
					'date'     => esc_html__( 'Date', 'raw-addons' ),
					'modified' => esc_html__( 'Last Updated', 'raw-addons' ),
					'time'     => esc_html__( 'Time', 'raw-addons' ),
					'comments' => esc_html__( 'Comments', 'raw-addons' ),
					'terms'    => esc_html__( 'Terms', 'raw-addons' ),
					'custom'   => esc_html__( 'Custom Field', 'raw-addons' ),
				],
			]
		);

		$repeater->add_control(
			'date_format',
			[
				'label'     => esc_html__( 'Format', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'default',
				'options'   => [
					'default' => esc_html__( 'Site setting', 'raw-addons' ),
					'human'   => esc_html__( 'Time since (2 hours ago)', 'raw-addons' ),
					'custom'  => esc_html__( 'Custom', 'raw-addons' ),
				],
				'condition' => [ 'item_type' => [ 'date', 'modified', 'time' ] ],
			]
		);

		$repeater->add_control(
			'date_custom',
			[
				'label'       => esc_html__( 'Custom Format', 'raw-addons' ),
				'description' => esc_html__( 'PHP date format, the same as Settings → General uses. F j, Y is "January 1, 2026".', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'F j, Y',
				'condition'   => [
					'item_type'   => [ 'date', 'modified', 'time' ],
					'date_format' => 'custom',
				],
			]
		);

		$repeater->add_control(
			'terms_taxonomy',
			[
				'label'     => esc_html__( 'Taxonomy', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'category',
				'options'   => $this->taxonomy_options(),
				'condition' => [ 'item_type' => 'terms' ],
			]
		);

		$repeater->add_control(
			'terms_sep',
			[
				'label'     => esc_html__( 'Between Terms', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => ', ',
				'condition' => [ 'item_type' => 'terms' ],
			]
		);

		$repeater->add_control(
			'meta_key',
			[
				'label'       => esc_html__( 'Field Key', 'raw-addons' ),
				'description' => esc_html__( 'Keys starting with an underscore are hidden by WordPress and are never shown here.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'condition'   => [ 'item_type' => 'custom' ],
			]
		);

		$repeater->add_control(
			'item_link',
			[
				'label'        => esc_html__( 'Link', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				// Terms link one by one; the rest link the whole value.
				'condition'    => [ 'item_type' => [ 'author', 'date', 'modified', 'comments', 'terms' ] ],
			]
		);

		$repeater->add_control(
			'item_icon',
			[
				'label'     => esc_html__( 'Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'separator' => 'before',
			]
		);

		$repeater->add_control(
			'item_prefix',
			[
				'label'       => esc_html__( 'Prefix', 'raw-addons' ),
				'description' => esc_html__( 'Text in front of the value, such as "By" or "Posted on".', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
			]
		);

		$this->add_control(
			'meta_items',
			[
				'label'       => esc_html__( 'Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_type }}}',
				'separator'   => 'before',
				'default'     => [
					[
						'item_type'   => 'author',
						'item_prefix' => esc_html__( 'By', 'raw-addons' ),
						'item_link'   => 'yes',
					],
					[
						'item_type'   => 'date',
						'date_format' => 'default',
						'item_link'   => '',
					],
					[
						'item_type' => 'comments',
						'item_link' => 'yes',
					],
				],
			]
		);

		$this->end_controls_section();
	}

	protected function layout_section() {
		$this->start_controls_section(
			'sec_layout',
			[
				'label' => esc_html__( 'Layout', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'layout',
			[
				'label'                => esc_html__( 'Layout', 'raw-addons' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'inline',
				'options'              => [
					'inline'  => esc_html__( 'One line', 'raw-addons' ),
					'stacked' => esc_html__( 'Stacked', 'raw-addons' ),
				],
				// Three properties from one control, because no rule can read
				// the *value* of --rpme-direction to work any of them out for
				// itself. The separator has to go when the items stack; and
				// Alignment means justify-content on one line but align-items
				// when stacked, so --rpme-cross picks up the user's value only
				// in the second case — on one line the items stay centred on
				// each other, which is what keeps a large icon from pushing
				// its neighbours' text off the baseline.
				'selectors_dictionary' => [
					'inline'  => '--rpme-direction: row; --rpme-separator-display: inline; --rpme-cross: center;',
					'stacked' => '--rpme-direction: column; --rpme-separator-display: none; --rpme-cross: var(--rpme-align);',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-post-meta' => '{{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'                => esc_html__( 'Alignment', 'raw-addons' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => [
					'start'  => [
						'title' => esc_html__( 'Start', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'end'    => [
						'title' => esc_html__( 'End', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				// The flex-* spellings, not start/end: one value has to serve
				// both justify-content (one line) and align-items (stacked),
				// and these are the pair every browser accepts on both.
				'selectors_dictionary' => [
					'start'  => 'flex-start',
					'center' => 'center',
					'end'    => 'flex-end',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-post-meta' => '--rpme-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'separator_text',
			[
				'label'       => esc_html__( 'Separator', 'raw-addons' ),
				'description' => esc_html__( 'Between items on one line. Leave it empty for none.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '•',
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_items_section() {
		$this->start_controls_section(
			'sec_style_items',
			[
				'label' => esc_html__( 'Items', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'items_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 80 ],
					'em' => [ 'min' => 0, 'max' => 5, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-meta' => '--rpme-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'items_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpme-item' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'items_typo',
				'selector' => '{{WRAPPER}} .rpme-item',
			]
		);

		$this->add_control(
			'prefix_color',
			[
				'label'     => esc_html__( 'Prefix Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpme-prefix' => 'color: {{VALUE}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_link' );

		$this->start_controls_tab(
			'tab_link_normal',
			[ 'label' => esc_html__( 'Link', 'raw-addons' ) ]
		);

		$this->add_control(
			'link_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpme-link, {{WRAPPER}} .rpme-term' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_link_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'link_color_hover',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpme-link:hover, {{WRAPPER}} .rpme-link:focus, {{WRAPPER}} .rpme-term:hover, {{WRAPPER}} .rpme-term:focus' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_icon_section() {
		$this->start_controls_section(
			'sec_style_icon',
			[
				'label' => esc_html__( 'Icon', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// The fill as well: an SVG icon inherits colour only if it
					// was drawn with currentColor, which not all of them are.
					'{{WRAPPER}} .rpme-icon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .rpme-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 6, 'max' => 60 ],
					'em' => [ 'min' => 0.5, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .rpme-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_gap',
			[
				'label'       => esc_html__( 'Gap', 'raw-addons' ),
				'description' => esc_html__( 'Between the icon, the prefix and the value of one item.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', 'em', 'rem' ],
				'range'       => [
					'px' => [ 'min' => 0, 'max' => 40 ],
					'em' => [ 'min' => 0, 'max' => 3, 'step' => 0.1 ],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-post-meta' => '--rpme-inner-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_separator_section() {
		$this->start_controls_section(
			'sec_style_separator',
			[
				'label' => esc_html__( 'Separator', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'separator_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpme-separator' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'separator_size',
			[
				'label'      => esc_html__( 'Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 6, 'max' => 60 ],
					'em' => [ 'min' => 0.5, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .rpme-separator' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		// For display: the prefix, the field key and the separator accept
		// dynamic tags.
		Fns::get_template( 'elementor/post-meta/default', $this->get_settings_for_display() );
	}
}
