<?php
/**
 * WooCommerce Single Product Tabs widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\ProductSourceTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\HookScope;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductTabs
 *
 * WooCommerce's product data tabs — Description, Additional information,
 * Reviews and whatever a third-party plugin has added — as horizontal tabs,
 * vertical tabs or an accordion.
 *
 * **The tab contents are WooCommerce's, the chrome is ours.** The tabs come
 * from the `woocommerce_product_tabs` filter and each panel is filled by that
 * tab's own callback, called exactly as `tabs.php` calls it — so a plugin that
 * adds a tab, or a theme that overrides `tabs/description.php`, keeps working.
 * What this widget replaces is the list markup and the switching, because
 * WooCommerce's tab script is only enqueued on `is_product()` and offers
 * neither a vertical layout nor an accordion.
 *
 * The Reviews tab's callback is literally `comments_template`, which is why the
 * whole loop runs inside `WooFns::with_product_comments()` — read that method
 * before changing the render.
 *
 * @see ProductSourceTrait for the "which product?" controls and the resolver.
 */
class ProductTabs extends ElementorBase {

	use ProductSourceTrait;

	/**
	 * The tabs WooCommerce registers itself, and the control that hides each.
	 *
	 * Third-party tabs are hidden through the `hide_keys` field instead —
	 * there is no way to know their keys at control-registration time, because
	 * the tab list is only assembled once a product is current.
	 *
	 * @return array<string,string>
	 */
	public static function core_tabs(): array {
		return [
			'description'            => 'show_description',
			'additional_information' => 'show_additional_information',
			'reviews'                => 'show_reviews',
		];
	}

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Tabs', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-tabs';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-rows-3';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'tabs', 'accordion', 'description', 'reviews', 'single' ];
	}

	/**
	 * `comment-reply` for the threaded reply links inside the Reviews tab —
	 * WordPress enqueues it only for the main query's post, which is not this
	 * product. The switching itself is this widget's own module, not
	 * WooCommerce's `wc-single-product`, which is enqueued only on a product
	 * page and knows nothing about vertical tabs or accordions.
	 */
	public function get_script_depends() {
		return WooFns::is_active() ? [ 'comment-reply' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->product_source_section();
		$this->tabs_section();
		$this->text_section();

		$this->style_nav_section();
		$this->style_panel_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function tabs_section() {
		$this->start_controls_section(
			'sec_tabs',
			[
				'label' => esc_html__( 'Tabs', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'tabs',
				'options' => [
					'tabs'      => esc_html__( 'Tabs — titles in a row above', 'raw-addons' ),
					'vertical'  => esc_html__( 'Vertical Tabs — titles beside', 'raw-addons' ),
					'accordion' => esc_html__( 'Accordion — a heading per panel', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'tabs_align',
			[
				'label'                => esc_html__( 'Alignment', 'raw-addons' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => [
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
					'stretch'    => [
						'title' => esc_html__( 'Justified', 'raw-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'default'              => 'flex-start',
				// One choice, two things to set: where the row sits, and
				// whether a tab may grow to fill it. `justify-content: stretch`
				// does nothing to flex items. Same trick as the My Account tabs.
				'selectors_dictionary' => [
					'flex-start' => '--rpt-nav-align: flex-start; --rpt-nav-grow: 0;',
					'center'     => '--rpt-nav-align: center; --rpt-nav-grow: 0;',
					'flex-end'   => '--rpt-nav-align: flex-end; --rpt-nav-grow: 0;',
					'stretch'    => '--rpt-nav-align: flex-start; --rpt-nav-grow: 1;',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-product-tabs' => '{{VALUE}}',
				],
				'condition'            => [ 'layout' => 'tabs' ],
			]
		);

		$this->add_responsive_control(
			'vertical_width',
			[
				'label'      => esc_html__( 'Title Column Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 120, 'max' => 480 ],
					'%'  => [ 'min' => 15, 'max' => 50 ],
				],
				'default'    => [ 'unit' => '%', 'size' => 28 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-tabs' => '--rpt-nav-width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'layout' => 'vertical' ],
			]
		);

		$this->add_responsive_control(
			'layout_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-tabs' => '--rpt-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'mobile_accordion',
			[
				'label'        => esc_html__( 'Accordion on Mobile', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'A row of tab titles has nowhere to go on a phone. Each panel keeps its own heading for this, hidden in the tab layouts.', 'raw-addons' ),
				'condition'    => [ 'layout!' => 'accordion' ],
			]
		);

		$this->add_control(
			'accordion_multiple',
			[
				'label'        => esc_html__( 'Allow Several Open', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'condition'    => [ 'layout' => 'accordion' ],
			]
		);

		// Written out one by one rather than looped over core_tabs(), because
		// check-controls.py reads literal `add_control( 'id'` calls and
		// controls conjured in a loop are invisible to it.
		$this->add_control(
			'show_description',
			[
				'label'        => esc_html__( 'Description Tab', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'show_additional_information',
			[
				'label'        => esc_html__( 'Additional Information Tab', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'WooCommerce only adds this tab when the product has attributes, a weight or dimensions.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_reviews',
			[
				'label'        => esc_html__( 'Reviews Tab', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Only appears when reviews are open on the product.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'hide_keys',
			[
				'label'       => esc_html__( 'Hide Other Tabs', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => 'shipping, size_guide',
				'description' => esc_html__( 'Comma-separated tab keys, for tabs added by other plugins. Their keys are not known here until a product is being rendered, which is why this is a text field rather than a list.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function text_section() {
		$this->start_controls_section(
			'sec_text',
			[
				'label' => esc_html__( 'Titles', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'titles_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Leave a field empty to keep WooCommerce\'s own wording, which is translated — and, for Reviews, counts them.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'title_description',
			[
				'label'       => esc_html__( 'Description Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Description', 'raw-addons' ),
				'condition'   => [ 'show_description' => 'yes' ],
			]
		);

		$this->add_control(
			'title_additional_information',
			[
				'label'       => esc_html__( 'Additional Information Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Additional information', 'raw-addons' ),
				'condition'   => [ 'show_additional_information' => 'yes' ],
			]
		);

		$this->add_control(
			'title_reviews',
			[
				'label'       => esc_html__( 'Reviews Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Reviews (3)', 'raw-addons' ),
				'condition'   => [ 'show_reviews' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_nav_section() {
		$this->start_controls_section(
			'sec_style_nav',
			[
				'label' => esc_html__( 'Tab Titles', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'nav_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Applies to the accordion headings too — they are the same control in a different layout.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'nav_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-tabs .rpt-title',
			]
		);

		$this->add_responsive_control(
			'nav_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'unit'     => 'px',
					'top'      => 12,
					'right'    => 18,
					'bottom'   => 12,
					'left'     => 18,
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'nav_gap',
			[
				'label'      => esc_html__( 'Space Between Titles', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 4 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-tabs' => '--rpt-nav-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'nav_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_nav_state' );

		$this->start_controls_tab(
			'tab_nav_normal',
			[ 'label' => esc_html__( 'Normal', 'raw-addons' ) ]
		);

		$this->add_control(
			'nav_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'nav_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-title' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'nav_border',
				'selector' => '{{WRAPPER}} .raw-addons-product-tabs .rpt-title',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_nav_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'nav_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-title:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'nav_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-title:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_nav_active',
			[ 'label' => esc_html__( 'Active', 'raw-addons' ) ]
		);

		$this->add_control(
			'nav_color_active',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-title.is-active' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'nav_bg_active',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-title.is-active' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'nav_border_active',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-title.is-active' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'nav_icon_color',
			[
				'label'       => esc_html__( 'Accordion Icon Color', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'separator'   => 'before',
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-tabs' => '--rpt-icon-color: {{VALUE}};',
				],
				'description' => esc_html__( 'The open/closed chevron, which only appears in the accordion layout and on mobile.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function style_panel_section() {
		$this->start_controls_section(
			'sec_style_panel',
			[
				'label' => esc_html__( 'Panels', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'panel_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-tabs .rpt-panel',
			]
		);

		$this->add_control(
			'panel_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-panel' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'panel_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-panel' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'panel_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'panel_border',
				'selector' => '{{WRAPPER}} .raw-addons-product-tabs .rpt-panel',
			]
		);

		$this->add_control(
			'panel_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'panel_heading_color',
			[
				'label'       => esc_html__( 'Panel Heading Color', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'separator'   => 'before',
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-panel h2' => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-product-tabs .rpt-panel h3' => 'color: {{VALUE}};',
				],
				'description' => esc_html__( 'WooCommerce\'s own headings inside a panel — "Description", "Reviews", and so on.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		$settings = $this->get_settings_for_display();
		$product  = $this->resolved_product( $settings );

		if ( ! $product ) {
			// resolved_product() has already printed the editor notice.
			return;
		}

		$scope = new HookScope();
		$this->scope_hooks( $scope, $settings );

		// Everything happens inside one comments context: the tab *list* is
		// assembled by callbacks that read `global $product` / `$post`
		// (`woocommerce_default_product_tabs` reads `$post->post_content` and
		// calls `comments_open()`), and the Reviews panel's callback is
		// `comments_template` itself.
		$tabs = [];

		WooFns::with_product_comments(
			$product,
			function () use ( &$tabs, $settings ) {
				$tabs = $this->collect_tabs( $settings );
			}
		);

		$scope->restore();

		if ( ! $tabs ) {
			WooFns::editor_notice(
				__( 'This product has no tabs to show. WooCommerce adds Description, Additional information and Reviews only when the product has content, attributes or open reviews.', 'raw-addons' )
			);
			return;
		}

		$settings['_settings'] = $settings;
		$settings['_product']  = $product;
		$settings['_tabs']     = $tabs;
		// Elementor's own element id — stable across renders, unique per widget
		// on the page, and therefore the right thing to build the ARIA ids from.
		// uniqid() would change on every render and churn the markup.
		$settings['_uid']      = 'rpt-' . $this->get_id();

		Fns::get_template( 'elementor/product-tabs/default', $settings );
	}

	/**
	 * Runs every tab's callback and captures what it prints.
	 *
	 * The callbacks are invoked exactly as `tabs.php` invokes them —
	 * `call_user_func( $callback, $key, $tab )` — so a third-party tab behaves
	 * identically here. They *echo*, hence the output buffer; the panels have to
	 * be rendered inside the comments context, which is why the whole list is
	 * built up front rather than lazily while the template loops.
	 *
	 * Must be called inside WooFns::with_product_comments().
	 *
	 * @param array $s Widget settings.
	 *
	 * @return array<int,array{key:string,title:string,content:string}>
	 */
	private function collect_tabs( array $s ): array {
		// Already sorted: WooCommerce hooks woocommerce_sort_product_tabs onto
		// this same filter at priority 99.
		$raw = apply_filters( 'woocommerce_product_tabs', [] );

		if ( ! is_array( $raw ) ) {
			return [];
		}

		$core   = self::core_tabs();
		$hidden = array_filter( array_map( 'trim', explode( ',', (string) ( $s['hide_keys'] ?? '' ) ) ) );
		$out    = [];

		foreach ( $raw as $key => $tab ) {
			if ( in_array( $key, $hidden, true ) ) {
				continue;
			}

			// A core tab switched off. Third-party tabs have no control of
			// their own and fall through to `hide_keys`.
			if ( isset( $core[ $key ] ) && 'yes' !== ( $s[ $core[ $key ] ] ?? 'yes' ) ) {
				continue;
			}

			ob_start();

			if ( isset( $tab['callback'] ) && is_callable( $tab['callback'] ) ) {
				call_user_func( $tab['callback'], $key, $tab );
			}

			$content = (string) ob_get_clean();

			// A tab whose callback printed nothing at all is a title that opens
			// onto an empty box. WooCommerce gets away without this check
			// because its own tabs are only registered when they have
			// something to say; a third-party tab need not be so careful.
			//
			// Deliberately only whitespace-empty, not text-empty: a tab whose
			// content is a table, an image or an embed has no text of its own
			// and must not be dropped.
			if ( '' === trim( $content ) ) {
				continue;
			}

			$out[] = [
				'key'     => (string) $key,
				'title'   => (string) apply_filters( 'woocommerce_product_' . $key . '_tab_title', $tab['title'] ?? $key, $key ),
				'content' => $content,
			];
		}

		return $out;
	}

	/**
	 * Holds the title overrides for the render only.
	 *
	 * `woocommerce_product_{$key}_tab_title` is WooCommerce's own filter, and
	 * the same one `tabs.php` runs — so overriding through it keeps a
	 * third-party plugin that also filters the title in the loop.
	 *
	 * @param HookScope $scope Scope to record the changes in.
	 * @param array     $s     Widget settings.
	 */
	private function scope_hooks( HookScope $scope, array $s ): void {
		if ( ! WooFns::reviews_template_hooked() && class_exists( '\WC_Template_Loader' ) ) {
			// Without this the Reviews tab renders the theme's blog comments.
			// @see WooFns::reviews_template_hooked()
			$scope->filter( 'comments_template', [ '\WC_Template_Loader', 'comments_template_loader' ] );
		}

		foreach ( array_keys( self::core_tabs() ) as $key ) {
			$title = trim( (string) ( $s[ 'title_' . $key ] ?? '' ) );

			if ( '' !== $title ) {
				$scope->value( 'woocommerce_product_' . $key . '_tab_title', $title );
			}
		}
	}
}
