<?php
/**
 * WordPress Search Form widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SearchForm
 *
 * A plain WordPress search form, in the three shapes a site actually needs:
 * a field and a button, an icon that expands into a field, and an icon that
 * opens a full-screen overlay. The last two are what a header wants, which is
 * the gap this fills — the plugin's existing Ajax Search is a hero-section
 * search box and a different thing entirely.
 *
 * **Deliberately not ajax.** Results are WordPress's search results page,
 * reached by a real GET to `home_url( '/' )` with `s` in the query string. That
 * means the theme's search template, the site's SEO plugin and anything hooked
 * on `pre_get_posts` all behave exactly as they do for every other search on
 * the site, and the form still works with JavaScript switched off.
 *
 * It does **not** call `get_search_form()` — that function's markup is fixed
 * and a styler needs the markup — and it deliberately does not apply the
 * `get_search_form` filter either: that filter exists so a theme or plugin can
 * replace *the theme's* search form, and handing it this widget's markup would
 * let an unrelated plugin silently swap a designed header search for a stock
 * one. What is kept is the part that matters: `role="search"`, `method="get"`,
 * the `home_url( '/' )` action, `name="s"`, and a real label.
 */
class SearchForm extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Search Form', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-search-form';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-search';
	}

	public function get_keywords() {
		return [ 'search', 'form', 'find', 'header', 'overlay', 'magnifier' ];
	}

	protected function register_controls() {
		$this->layout_section();
		$this->field_section();
		$this->scope_section();

		$this->style_box_section();
		$this->style_field_section();
		$this->style_button_section();
		$this->style_toggle_section();
		$this->style_overlay_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function layout_section() {
		$this->start_controls_section(
			'sec_layout',
			[
				'label' => esc_html__( 'Layout', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Layout', 'raw-addons' ),
				'description' => esc_html__( 'Expand and overlay start as an icon that visitors click to open the search.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'classic',
				'options'     => [
					'classic' => esc_html__( 'Field and button', 'raw-addons' ),
					'expand'  => esc_html__( 'Icon that expands into a field', 'raw-addons' ),
					'overlay' => esc_html__( 'Icon that opens a full-screen overlay', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'button_type',
			[
				'label'       => esc_html__( 'Button', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'icon',
				'options'     => [
					'icon' => esc_html__( 'Icon', 'raw-addons' ),
					'text' => esc_html__( 'Text', 'raw-addons' ),
					'both' => esc_html__( 'Icon and text', 'raw-addons' ),
					'none' => esc_html__( 'None — press Enter to search', 'raw-addons' ),
				],
				'description' => esc_html__( 'With no button the form is still submitted by pressing Enter, which is how a browser treats a single-field form.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_position',
			[
				'label'     => esc_html__( 'Button Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'outside',
				'options'   => [
					'outside' => esc_html__( 'Beside the field', 'raw-addons' ),
					'inside'  => esc_html__( 'Inside the field', 'raw-addons' ),
				],
				'condition' => [
					'layout'      => 'classic',
					'button_type!' => 'none',
				],
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'     => esc_html__( 'Button Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Search', 'raw-addons' ),
				'condition' => [ 'button_type' => [ 'text', 'both' ] ],
			]
		);

		$this->add_control(
			'button_icon',
			[
				'label'     => esc_html__( 'Button Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-search',
					'library' => 'fa-solid',
				],
				'condition' => [ 'button_type' => [ 'icon', 'both' ] ],
			]
		);

		$this->add_control(
			'toggle_heading',
			[
				'label'     => esc_html__( 'Toggle', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [ 'layout' => [ 'expand', 'overlay' ] ],
			]
		);

		$this->add_control(
			'toggle_icon',
			[
				'label'       => esc_html__( 'Icon', 'raw-addons' ),
				'description' => esc_html__( 'Icon visitors click to open the search field.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [
					'value'   => 'fas fa-search',
					'library' => 'fa-solid',
				],
				'condition'   => [ 'layout' => [ 'expand', 'overlay' ] ],
			]
		);

		$this->add_control(
			'toggle_icon_active',
			[
				'label'       => esc_html__( 'Icon When Open', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [
					'value'   => 'fas fa-times',
					'library' => 'fa-solid',
				],
				'description' => esc_html__( 'Both icons are always in the markup and swapped in CSS, so opening and closing needs nothing from the server.', 'raw-addons' ),
				'condition'   => [ 'layout' => [ 'expand', 'overlay' ] ],
			]
		);

		$this->add_control(
			'expand_direction',
			[
				'label'     => esc_html__( 'Field Opens To The', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'left',
				'options'   => [
					'left'  => esc_html__( 'Left of the icon', 'raw-addons' ),
					'right' => esc_html__( 'Right of the icon', 'raw-addons' ),
				],
				'description' => esc_html__( 'Left suits an icon at the right end of a header. For an icon at the left edge of a column, choose Right, or the field opens off the page.', 'raw-addons' ),
				'condition' => [ 'layout' => 'expand' ],
			]
		);

		$this->add_control(
			'overlay_lock',
			[
				'label'        => esc_html__( 'Stop The Page Scrolling', 'raw-addons' ),
				'description'  => esc_html__( 'Stops the page behind the open overlay from scrolling.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'layout' => 'overlay' ],
			]
		);

		$this->end_controls_section();
	}

	protected function field_section() {
		$this->start_controls_section(
			'sec_field',
			[
				'label' => esc_html__( 'Field', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'placeholder',
			[
				'label'   => esc_html__( 'Placeholder', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Search…', 'raw-addons' ),
			]
		);

		$this->add_control(
			'label_text',
			[
				'label'       => esc_html__( 'Label', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Search for:', 'raw-addons' ),
				'description' => esc_html__( 'Always in the markup for screen readers. The switch below only decides whether it is also drawn.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_label',
			[
				'label'        => esc_html__( 'Show The Label', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'overlay_title',
			[
				'label'       => esc_html__( 'Overlay Heading', 'raw-addons' ),
				'description' => esc_html__( 'Heading shown above the field in the overlay. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'What are you looking for?', 'raw-addons' ),
				'condition'   => [ 'layout' => 'overlay' ],
			]
		);

		$this->end_controls_section();
	}

	protected function scope_section() {
		$this->start_controls_section(
			'sec_scope',
			[
				'label' => esc_html__( 'What To Search', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'scope_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Leave this empty to search everything WordPress normally searches. Choosing post types adds them to the query string, exactly as WordPress expects — the results page is still the theme\'s own.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'post_types',
			[
				'label'       => esc_html__( 'Limit To Post Types', 'raw-addons' ),
				'description' => esc_html__( 'Results include only these types. Leave empty to search everything.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $this->post_type_options(),
				'label_block' => true,
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Post types worth offering: the public, searchable ones.
	 *
	 * `exclude_from_search` is the switch that matters — a post type WordPress
	 * has been told to keep out of search results cannot be put back into them
	 * by a query argument, so offering it would be offering a choice that does
	 * nothing.
	 */
	private function post_type_options(): array {
		$types = get_post_types(
			[
				'public'              => true,
				'exclude_from_search' => false,
			],
			'objects'
		);

		$options = [];

		foreach ( $types as $type ) {
			$options[ $type->name ] = $type->labels->singular_name ?? $type->name;
		}

		return $options;
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_box_section() {
		$this->start_controls_section(
			'sec_style_box',
			[
				'label' => esc_html__( 'Form', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'form_max_width',
			[
				'label'      => esc_html__( 'Maximum Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 120, 'max' => 900 ],
					'%'  => [ 'min' => 10, 'max' => 100 ],
				],
				'default'    => [ 'unit' => '%', 'size' => 100 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form' => '--rsf-max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'form_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => 'flex-start',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form' => '--rsf-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'form_gap',
			[
				'label'      => esc_html__( 'Space Between Field And Button', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 8 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form' => '--rsf-gap: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'button_position' => 'outside' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'label_typo',
				'label'     => esc_html__( 'Label Typography', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-search-form .rsf-label',
				'separator' => 'before',
				'condition' => [ 'show_label' => 'yes' ],
			]
		);

		$this->add_control(
			'label_color',
			[
				'label'     => esc_html__( 'Label Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-label' => 'color: {{VALUE}};',
				],
				'condition' => [ 'show_label' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_field_section() {
		$this->start_controls_section(
			'sec_style_field',
			[
				'label' => esc_html__( 'Field', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'field_typo',
				'selector' => '{{WRAPPER}} .raw-addons-search-form .rsf-input',
			]
		);

		$this->add_control(
			'field_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-input' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'field_placeholder_color',
			[
				'label'     => esc_html__( 'Placeholder Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// Its own rule: a browser that does not understand one
					// selector in a list throws the whole rule away.
					'{{WRAPPER}} .raw-addons-search-form .rsf-input::placeholder' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'field_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-field' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'field_border',
				'selector' => '{{WRAPPER}} .raw-addons-search-form .rsf-field',
			]
		);

		$this->add_control(
			'field_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-field' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'field_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'unit'     => 'px',
					'top'      => 10,
					'right'    => 14,
					'bottom'   => 10,
					'left'     => 14,
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'field_focus_color',
			[
				'label'     => esc_html__( 'Focus Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					// The ring is drawn on the wrapper, not the input, because
					// the wrapper is what carries the border and the button when
					// the button sits inside the field.
					'{{WRAPPER}} .raw-addons-search-form .rsf-field:focus-within' => 'border-color: {{VALUE}}; outline-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'field_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-search-form .rsf-field',
			]
		);

		$this->end_controls_section();
	}

	protected function style_button_section() {
		$this->start_controls_section(
			'sec_style_button',
			[
				'label'     => esc_html__( 'Submit Button', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'button_type!' => 'none' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typo',
				'selector' => '{{WRAPPER}} .raw-addons-search-form .rsf-submit',
			]
		);

		$this->add_responsive_control(
			'button_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 48 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-submit' => '--rsf-button-icon: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'button_type' => [ 'icon', 'both' ] ],
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'unit'     => 'px',
					'top'      => 10,
					'right'    => 16,
					'bottom'   => 10,
					'left'     => 16,
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'button_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_button' );

		$this->start_controls_tab( 'tab_button_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'button_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-submit' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-submit' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'selector' => '{{WRAPPER}} .raw-addons-search-form .rsf-submit',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_button_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'button_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-submit:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-submit:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-submit:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_toggle_section() {
		$this->start_controls_section(
			'sec_style_toggle',
			[
				'label'     => esc_html__( 'Toggle', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'layout' => [ 'expand', 'overlay' ] ],
			]
		);

		$this->add_responsive_control(
			'toggle_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 18 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form' => '--rsf-toggle-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'toggle_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-toggle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'toggle_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-toggle' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_toggle' );

		$this->start_controls_tab( 'tab_toggle_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'toggle_color',
			[
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-toggle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'toggle_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-toggle' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_toggle_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'toggle_color_hover',
			[
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-toggle:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'toggle_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-toggle:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'expand_width',
			[
				'label'      => esc_html__( 'Width When Open', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 120, 'max' => 600 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 260 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form' => '--rsf-expand-width: {{SIZE}}{{UNIT}};',
				],
				'separator'  => 'before',
				'condition'  => [ 'layout' => 'expand' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_overlay_section() {
		$this->start_controls_section(
			'sec_style_overlay',
			[
				'label'     => esc_html__( 'Overlay', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'layout' => 'overlay' ],
			]
		);

		$this->add_control(
			'overlay_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(0, 0, 0, 0.92)',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form' => '--rsf-overlay-bg: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'overlay_field_width',
			[
				'label'      => esc_html__( 'Field Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 200, 'max' => 1000 ],
					'%'  => [ 'min' => 20, 'max' => 100 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 600 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-search-form' => '--rsf-overlay-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'overlay_title_typo',
				'label'    => esc_html__( 'Heading Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-search-form .rsf-overlay-title',
			]
		);

		$this->add_control(
			'overlay_title_color',
			[
				'label'     => esc_html__( 'Heading Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					// Given a default on purpose: a heading sitting on a dark
					// scrim inherits the theme's own h1–h6 colour, which is
					// matched at the same specificity but loaded later. The same
					// trap the category grid's overlay style documented.
					'{{WRAPPER}} .raw-addons-search-form .rsf-overlay-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'overlay_close_color',
			[
				'label'     => esc_html__( 'Close Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-search-form .rsf-close' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		$settings = $this->get_settings_for_display();

		// Elementor's own element id: stable across renders and unique per
		// widget on the page. uniqid() would churn the markup and every ARIA
		// reference built from it on every render.
		$settings['_uid'] = 'rsf-' . $this->get_id();

		Fns::get_template( 'elementor/search-form/default', $settings );
	}
}
