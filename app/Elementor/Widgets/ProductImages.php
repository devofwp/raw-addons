<?php
/**
 * WooCommerce Single Product Images widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\ProductSourceTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductImages
 *
 * The product's featured image and gallery — one main image, a strip of
 * thumbnails, optional hover zoom and a lightbox.
 *
 * **It does not reuse WooCommerce's own gallery, and that is deliberate.**
 * `woocommerce_show_product_images()` produces markup whose slider, zoom and
 * lightbox are each gated on a *theme support* flag — `wc-product-gallery-slider`
 * and friends — which a theme declares on `after_setup_theme`, long before any
 * widget exists. WooCommerce also only enqueues the gallery scripts when
 * `is_product()` is true, decided during `wp_enqueue_scripts`. So a widget
 * rendering that markup would get: no slider, no zoom and no lightbox on most
 * sites, and none at all anywhere but a product page. The gallery here is
 * therefore its own — plain images, one small module, no library.
 *
 * @see ProductSourceTrait for the "which product?" controls and the resolver.
 */
class ProductImages extends ElementorBase {

	use ProductSourceTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Images', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-images';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-images';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'image', 'gallery', 'zoom', 'lightbox', 'single' ];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->product_source_section();
		$this->gallery_section();
		$this->behaviour_section();

		$this->style_main_section();
		$this->style_thumbs_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function gallery_section() {
		$this->start_controls_section(
			'sec_gallery',
			[
				'label' => esc_html__( 'Gallery', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'thumbs_position',
			[
				'label'   => esc_html__( 'Thumbnails', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'bottom',
				'options' => [
					'bottom' => esc_html__( 'Below the Image', 'raw-addons' ),
					'left'   => esc_html__( 'Left of the Image', 'raw-addons' ),
					'right'  => esc_html__( 'Right of the Image', 'raw-addons' ),
					'none'   => esc_html__( 'Hidden', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'thumbs_columns',
			[
				'label'     => esc_html__( 'Thumbnail Columns', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 2,
				'max'       => 8,
				'default'   => 4,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-thumb-columns: {{VALUE}};',
				],
				'condition' => [ 'thumbs_position' => 'bottom' ],
			]
		);

		$this->add_responsive_control(
			'thumbs_width',
			[
				'label'      => esc_html__( 'Thumbnail Strip Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 48, 'max' => 260 ],
					'%'  => [ 'min' => 10, 'max' => 40 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 96 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-thumb-strip: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'thumbs_position' => [ 'left', 'right' ] ],
			]
		);

		$this->add_control(
			'include_featured',
			[
				'label'        => esc_html__( 'Include the Featured Image', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'On by default, matching WooCommerce — the featured image is the first item. Turn it off to show only the gallery images.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'image_size',
			[
				'label'   => esc_html__( 'Main Image Size', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'woocommerce_single',
				'options' => Fns::image_size_lists(),
			]
		);

		$this->add_control(
			'thumb_size',
			[
				'label'     => esc_html__( 'Thumbnail Size', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'woocommerce_gallery_thumbnail',
				'options'   => Fns::image_size_lists(),
				'condition' => [ 'thumbs_position!' => 'none' ],
			]
		);

		$this->add_control(
			'image_ratio',
			[
				'label'       => esc_html__( 'Image Ratio', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => [
					''      => esc_html__( 'Whatever the image is', 'raw-addons' ),
					'1/1'   => esc_html__( 'Square — 1:1', 'raw-addons' ),
					'4/3'   => esc_html__( 'Landscape — 4:3', 'raw-addons' ),
					'3/4'   => esc_html__( 'Portrait — 3:4', 'raw-addons' ),
					'16/9'  => esc_html__( 'Wide — 16:9', 'raw-addons' ),
				],
				'description' => esc_html__( 'A fixed ratio crops images to match each other, which is what stops the layout jumping as the gallery is browsed.', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-ratio: {{VALUE}};',
				],
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function behaviour_section() {
		$this->start_controls_section(
			'sec_behaviour',
			[
				'label' => esc_html__( 'Behaviour', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'enable_zoom',
			[
				'label'        => esc_html__( 'Zoom on Hover', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Ignored on touch screens, where there is no hover to follow.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'zoom_scale',
			[
				'label'      => esc_html__( 'Zoom Amount', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '' ],
				'range'      => [ '' => [ 'min' => 1.1, 'max' => 3, 'step' => .1 ] ],
				'default'    => [ 'size' => 1.8 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-zoom-scale: {{SIZE}};',
				],
				'condition'  => [ 'enable_zoom' => 'yes' ],
			]
		);

		$this->add_control(
			'enable_lightbox',
			[
				'label'        => esc_html__( 'Lightbox', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'Opens the full-size image over the page, with arrows for the rest of the gallery. There is one lightbox per page and it is styled in the plugin stylesheet, not here — see the note in the docs.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'variation_sync',
			[
				'label'        => esc_html__( 'Follow Variation Images', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
				'description'  => esc_html__( 'When an Add to Cart widget in Full Form mode is on the same page, choosing a variation swaps the main image to that variation\'s. Does nothing without one.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_main_section() {
		$this->start_controls_section(
			'sec_style_main',
			[
				'label' => esc_html__( 'Main Image', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'main_bg',
			[
				'label'       => esc_html__( 'Background', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-images .rpi-main' => 'background-color: {{VALUE}};',
				],
				'description' => esc_html__( 'Shows through where a fixed ratio leaves the image letterboxed.', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'main_border',
				'selector' => '{{WRAPPER}} .raw-addons-product-images .rpi-main',
			]
		);

		$this->add_control(
			'main_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-images .rpi-main' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'main_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-product-images .rpi-main',
			]
		);

		$this->add_control(
			'main_fit',
			[
				'label'       => esc_html__( 'Image Fit', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'cover',
				'options'     => [
					'cover'   => esc_html__( 'Cover — fill the box, crop the overflow', 'raw-addons' ),
					'contain' => esc_html__( 'Contain — fit the whole image in', 'raw-addons' ),
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-fit: {{VALUE}};',
				],
				'description' => esc_html__( 'Only matters when a fixed ratio is set.', 'raw-addons' ),
				'condition'   => [ 'image_ratio!' => '' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_thumbs_section() {
		$this->start_controls_section(
			'sec_style_thumbs',
			[
				'label'     => esc_html__( 'Thumbnails', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'thumbs_position!' => 'none' ],
			]
		);

		$this->add_responsive_control(
			'thumbs_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 10 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-thumb-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'thumbs_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-images .rpi-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'thumbs_opacity',
			[
				'label'      => esc_html__( 'Inactive Opacity', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '' ],
				'range'      => [ '' => [ 'min' => .2, 'max' => 1, 'step' => .05 ] ],
				'default'    => [ 'size' => .6 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-thumb-idle: {{SIZE}};',
				],
			]
		);

		$this->add_control(
			'thumbs_border_width',
			[
				'label'      => esc_html__( 'Border Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 8 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 2 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-thumb-border: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'thumbs_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-thumb-border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'thumbs_border_active',
			[
				'label'     => esc_html__( 'Active Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-images' => '--rpi-thumb-border-active: {{VALUE}};',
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
		$settings['_images']   = self::gallery_ids( $product, 'yes' === ( $settings['include_featured'] ?? 'yes' ) );

		Fns::get_template( 'elementor/product-images/default', $settings );
	}

	/**
	 * The attachment ids to show, in order.
	 *
	 * WooCommerce keeps the featured image and the gallery apart — the gallery
	 * meta does *not* contain the featured id — so "the images for this
	 * product" is the two lists joined, which is what its own gallery template
	 * does too. Deduplicated, because a shop can put the featured image in the
	 * gallery as well and then it would appear twice.
	 *
	 * Returns an empty array rather than a placeholder id: whether to show a
	 * placeholder is the template's decision, and it has no attachment to hang
	 * the thumbnail markup off anyway.
	 *
	 * @param \WC_Product $product          Product object.
	 * @param bool        $include_featured Whether the featured image leads.
	 *
	 * @return int[]
	 */
	public static function gallery_ids( $product, bool $include_featured = true ): array {
		$ids = [];

		if ( $include_featured && $product->get_image_id() ) {
			$ids[] = (int) $product->get_image_id();
		}

		foreach ( (array) $product->get_gallery_image_ids() as $id ) {
			$ids[] = (int) $id;
		}

		return array_values( array_unique( array_filter( $ids ) ) );
	}
}
