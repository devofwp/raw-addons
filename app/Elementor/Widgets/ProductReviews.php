<?php
/**
 * WooCommerce Single Product Rating & Reviews widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\ProductSourceTrait;
use RawAddons\Elementor\FieldsTraits\WooFormStyleTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\HookScope;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductReviews
 *
 * The rating summary and the reviews for one product: stars and the average, an
 * optional per-star breakdown, the review list and the review form.
 *
 * The list and the form are WooCommerce's own `single-product-reviews.php`,
 * reached through `comments_template()` — which is written for a theme
 * rendering the post the main query is on and takes several liberties with the
 * globals. `WooFns::with_product_comments()` is what makes that safe from a
 * widget; read its docblock before touching the render.
 *
 * The rating summary is *not* WooCommerce's `single-product/rating.php`: that
 * template hardcodes a `#reviews` anchor, which points at nothing when the
 * widget shows the summary on its own. The stars themselves still come from
 * `wc_get_rating_html()`.
 *
 * @see ProductSourceTrait for the "which product?" controls and the resolver.
 */
class ProductReviews extends ElementorBase {

	use ProductSourceTrait;
	use WooFormStyleTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Reviews', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-reviews';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-star';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'review', 'rating', 'stars', 'comments', 'single' ];
	}

	/**
	 * `comment-reply` is what makes the "Reply" links on threaded reviews work
	 * without a page load. WordPress enqueues it only when the *main* query's
	 * post has threaded comments open, which is not this product.
	 */
	public function get_script_depends() {
		return WooFns::is_active() ? [ 'comment-reply' ] : [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->product_source_section();
		$this->blocks_section();
		$this->text_section();

		$this->style_summary_section();
		$this->style_breakdown_section();
		$this->style_list_section();
		// The review form's inputs and submit button are WooCommerce's own
		// markup under WooCommerce's own classes, which is exactly what these
		// two shared sections style. @see WooFormStyleTrait
		$this->style_woo_fields_section();
		$this->style_woo_buttons_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function blocks_section() {
		$this->start_controls_section(
			'sec_blocks',
			[
				'label' => esc_html__( 'Blocks', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_summary',
			[
				'label'        => esc_html__( 'Rating Summary', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Stars, the average and the review count. Hidden automatically when ratings are switched off in WooCommerce, or when the product has none.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_average',
			[
				'label'        => esc_html__( 'Average as a Number', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'show_summary' => 'yes' ],
			]
		);

		$this->add_control(
			'show_count',
			[
				'label'        => esc_html__( 'Review Count', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'show_summary' => 'yes' ],
			]
		);

		$this->add_control(
			'count_links',
			[
				'label'        => esc_html__( 'Count Links to the Reviews', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Only worth switching on when the review list is on the same page — otherwise the link points at nothing.', 'raw-addons' ),
				'condition'    => [
					'show_summary' => 'yes',
					'show_count'   => 'yes',
				],
			]
		);

		$this->add_control(
			'show_breakdown',
			[
				'label'        => esc_html__( 'Per-Star Breakdown', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'A bar per star rating, with how many reviews gave it. WooCommerce has no such block of its own.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_reviews',
			[
				'label'        => esc_html__( 'Review List', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'show_title',
			[
				'label'        => esc_html__( 'List Heading', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'show_reviews' => 'yes' ],
			]
		);

		$this->add_control(
			'show_form',
			[
				'label'        => esc_html__( 'Review Form', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'WooCommerce decides who may see it — reviews must be open, and the shop can require a verified purchase.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function text_section() {
		$this->start_controls_section(
			'sec_text',
			[
				'label'     => esc_html__( 'Text', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [ 'show_reviews' => 'yes' ],
			]
		);

		$this->add_control(
			'title_text',
			[
				'label'       => esc_html__( 'List Heading', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( '3 reviews for Product Name', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to keep WooCommerce\'s own wording, which counts the reviews and names the product.', 'raw-addons' ),
				'condition'   => [ 'show_title' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_summary_section() {
		$this->start_controls_section(
			'sec_style_summary',
			[
				'label'     => esc_html__( 'Rating Summary', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_summary' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'stars_size',
			[
				'label'      => esc_html__( 'Star Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 18 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-reviews' => '--rpr-star-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'stars_color',
			[
				'label'     => esc_html__( 'Star Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews' => '--rpr-star-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'stars_empty_color',
			[
				'label'       => esc_html__( 'Empty Star Color', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-reviews' => '--rpr-star-empty: {{VALUE}};',
				],
				'description' => esc_html__( 'WooCommerce draws the empty stars as the background of the same element, so this is their colour rather than a separate icon.', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'summary_typo',
				'label'     => esc_html__( 'Average & Count Typography', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-product-reviews .rpr-average, {{WRAPPER}} .raw-addons-product-reviews .rpr-count',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'summary_color',
			[
				'label'     => esc_html__( 'Average Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews .rpr-average' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'count_color',
			[
				'label'     => esc_html__( 'Count Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews .rpr-count'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-product-reviews .rpr-count a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'summary_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 10 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-reviews' => '--rpr-summary-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_breakdown_section() {
		$this->start_controls_section(
			'sec_style_breakdown',
			[
				'label'     => esc_html__( 'Breakdown', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_breakdown' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'bar_height',
			[
				'label'      => esc_html__( 'Bar Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 32 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 8 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-reviews' => '--rpr-bar-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'bar_color',
			[
				'label'     => esc_html__( 'Bar Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews' => '--rpr-bar-fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'bar_track_color',
			[
				'label'     => esc_html__( 'Track Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews' => '--rpr-bar-track: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'bar_typo',
				'selector' => '{{WRAPPER}} .raw-addons-product-reviews .rpr-bar-row',
			]
		);

		$this->add_control(
			'bar_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews .rpr-bar-row' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_list_section() {
		$this->start_controls_section(
			'sec_style_list',
			[
				'label'     => esc_html__( 'Review List', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_reviews' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'list_title_typo',
				'label'     => esc_html__( 'Heading Typography', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-product-reviews .woocommerce-Reviews-title',
				'condition' => [ 'show_title' => 'yes' ],
			]
		);

		$this->add_control(
			'list_title_color',
			[
				'label'     => esc_html__( 'Heading Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews .woocommerce-Reviews-title' => 'color: {{VALUE}};',
				],
				'condition' => [ 'show_title' => 'yes' ],
			]
		);

		$this->add_control(
			'show_avatar',
			[
				'label'        => esc_html__( 'Avatars', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_responsive_control(
			'avatar_size',
			[
				'label'      => esc_html__( 'Avatar Size', 'raw-addons' ),
				'condition'  => [ 'show_avatar' => 'yes' ],
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 120 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 60 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-reviews' => '--rpr-avatar: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'review_author_typo',
				'label'    => esc_html__( 'Author Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-product-reviews .woocommerce-review__author',
			]
		);

		$this->add_control(
			'review_author_color',
			[
				'label'     => esc_html__( 'Author Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews .woocommerce-review__author' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'review_meta_color',
			[
				'label'     => esc_html__( 'Date & Verified Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews .woocommerce-review__published-date' => 'color: {{VALUE}};',
					'{{WRAPPER}} .raw-addons-product-reviews .woocommerce-review__verified'       => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'review_text_typo',
				'label'    => esc_html__( 'Review Text Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-product-reviews .description',
			]
		);

		$this->add_control(
			'review_text_color',
			[
				'label'     => esc_html__( 'Review Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews .description' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'review_divider_color',
			[
				'label'     => esc_html__( 'Divider Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-reviews' => '--rpr-divider: {{VALUE}};',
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
		$product  = $this->resolved_product( $settings );

		if ( ! $product ) {
			// resolved_product() has already printed the editor notice.
			return;
		}

		$settings['_settings'] = $settings;
		$settings['_product']  = $product;
		$settings['_scope']    = new HookScope();

		$this->scope_hooks( $settings['_scope'], $settings, $product );

		Fns::get_template( 'elementor/product-reviews/default', $settings );

		$settings['_scope']->restore();
	}

	/**
	 * Holds the hooks WooCommerce's review template needs, for the render only.
	 *
	 * @param HookScope   $scope   Scope to record the changes in.
	 * @param array       $s       Widget settings.
	 * @param \WC_Product $product Resolved product.
	 */
	private function scope_hooks( HookScope $scope, array $s, $product ): void {
		// WC_Template_Loader only registers its comments_template filter when
		// the active theme declares WooCommerce support or is a block theme.
		// Without it, comments_template() falls through to the theme's own
		// comments.php and renders blog comments instead of reviews — so the
		// widget adds the filter itself when nobody else has.
		if ( ! WooFns::reviews_template_hooked() && class_exists( '\WC_Template_Loader' ) ) {
			$scope->filter( 'comments_template', [ '\WC_Template_Loader', 'comments_template_loader' ] );
		}

		$title = trim( (string) ( $s['title_text'] ?? '' ) );

		if ( '' !== $title && 'yes' === ( $s['show_title'] ?? 'yes' ) ) {
			$scope->value( 'woocommerce_reviews_title', $title );
		}
	}
}
