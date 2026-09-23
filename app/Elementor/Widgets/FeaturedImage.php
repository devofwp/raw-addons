<?php
/**
 * Featured Image widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\PostSourceTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class FeaturedImage
 *
 * The featured image of the current post — for a single-post template or a
 * loop item — or of a post chosen here, with a fallback for posts that have
 * none. @see \RawAddons\Helper\FeaturedImageFns for why it delegates to
 * `get_the_post_thumbnail()` rather than fetching the attachment, and
 * \RawAddons\Helper\PostFns for what "current" means.
 */
class FeaturedImage extends ElementorBase {

	use PostSourceTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Featured Image', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-featured-image';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-image-plus';
	}

	public function get_keywords() {
		return [ 'featured image', 'thumbnail', 'post thumbnail', 'image', 'post', 'single', 'theme builder', 'dynamic' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->caption_section();
		$this->link_section();
		$this->style_image_section();
		$this->style_caption_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function content_section() {
		$this->start_controls_section(
			'sec_featured_image',
			[
				'label' => esc_html__( 'Featured Image', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->post_source_controls( __( 'In a header or footer template the editor shows the template\'s own featured image, which it usually has not got.', 'raw-addons' ) );

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'image',
				'default'   => 'large',
				// No custom dimensions: that path goes through Elementor's
				// on-the-fly resize, which means building the <img> here — and
				// the markup would then miss `post_thumbnail_html`, the filter
				// lazy-loaders and CDN plugins hook. On-screen size is the
				// Width control's job; a registered size brings its own srcset.
				'exclude'   => [ 'custom' ],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'fallback',
			[
				'label'   => esc_html__( 'If There Is No Image', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'  => esc_html__( 'Show nothing', 'raw-addons' ),
					'image' => esc_html__( 'Show another image', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'fallback_image',
			[
				'label'     => esc_html__( 'Fallback Image', 'raw-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [ 'active' => true ],
				'default'   => [
					'url' => '',
					'id'  => '',
				],
				'condition' => [ 'fallback' => 'image' ],
			]
		);

		// Logical values: Elementor's generated CSS never passes through the
		// RTL build, so `left` would stay left on an RTL site.
		$this->add_responsive_control(
			'image_align',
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
				// Auto margins rather than flex or text-align: the figure has a
				// width of its own, and this has to move that box.
				'selectors_dictionary' => [
					'start'  => '--rfi-margin-start: 0; --rfi-margin-end: auto;',
					'center' => '--rfi-margin-start: auto; --rfi-margin-end: auto;',
					'end'    => '--rfi-margin-start: auto; --rfi-margin-end: 0;',
				],
				'separator'            => 'before',
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-featured-image' => '{{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function caption_section() {
		$this->start_controls_section(
			'sec_caption',
			[
				'label' => esc_html__( 'Caption', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_caption',
			[
				'label'        => esc_html__( 'Caption', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'caption_source',
			[
				'label'       => esc_html__( 'Text', 'raw-addons' ),
				'description' => esc_html__( 'The image\'s own caption is the one set in the media library, so it changes with the post.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'caption',
				'options'     => [
					'caption' => esc_html__( 'The image\'s own caption', 'raw-addons' ),
					'custom'  => esc_html__( 'A caption typed here', 'raw-addons' ),
				],
				'condition'   => [ 'show_caption' => 'yes' ],
			]
		);

		$this->add_control(
			'caption_text',
			[
				'label'       => esc_html__( 'Caption', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'dynamic'     => [ 'active' => true ],
				'default'     => '',
				'label_block' => true,
				'condition'   => [
					'show_caption'   => 'yes',
					'caption_source' => 'custom',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function link_section() {
		$this->start_controls_section(
			'sec_link',
			[
				'label' => esc_html__( 'Link', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'link_to',
			[
				'label'   => esc_html__( 'Link', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'   => esc_html__( 'Nothing', 'raw-addons' ),
					'post'   => esc_html__( 'The post', 'raw-addons' ),
					'media'  => esc_html__( 'The image file', 'raw-addons' ),
					'custom' => esc_html__( 'A custom URL', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'link_media_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Opens the full-size file in the browser. There is no lightbox on this widget.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
				'condition'       => [ 'link_to' => 'media' ],
			]
		);

		$this->add_control(
			'link_url',
			[
				'label'         => esc_html__( 'URL', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'show_external' => true,
				'dynamic'       => [ 'active' => true ],
				'default'       => [ 'url' => '' ],
				'condition'     => [ 'link_to' => 'custom' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_image_section() {
		$this->start_controls_section(
			'sec_style_image',
			[
				'label' => esc_html__( 'Image', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px', 'vw' ],
				'range'      => [
					'%'  => [ 'min' => 10, 'max' => 100 ],
					'px' => [ 'min' => 40, 'max' => 1400 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_ratio',
			[
				'label'                => esc_html__( 'Aspect Ratio', 'raw-addons' ),
				'description'          => esc_html__( 'Anything but Original crops the image to fit the box.', 'raw-addons' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'original',
				'options'              => [
					'original' => esc_html__( 'Original', 'raw-addons' ),
					'square'   => esc_html__( 'Square (1:1)', 'raw-addons' ),
					'standard' => esc_html__( 'Standard (4:3)', 'raw-addons' ),
					'classic'  => esc_html__( 'Classic (3:2)', 'raw-addons' ),
					'wide'     => esc_html__( 'Wide (16:9)', 'raw-addons' ),
					'portrait' => esc_html__( 'Portrait (3:4)', 'raw-addons' ),
					'story'    => esc_html__( 'Story (9:16)', 'raw-addons' ),
				],
				// `auto` is a real aspect-ratio value, so the Original case is
				// the stylesheet's default rather than a missing declaration.
				'selectors_dictionary' => [
					'original' => 'auto',
					'square'   => '1 / 1',
					'standard' => '4 / 3',
					'classic'  => '3 / 2',
					'wide'     => '16 / 9',
					'portrait' => '3 / 4',
					'story'    => '9 / 16',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-ratio: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'image_fit',
			[
				'label'     => esc_html__( 'Fit', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => [
					'cover'   => esc_html__( 'Cover', 'raw-addons' ),
					'contain' => esc_html__( 'Contain', 'raw-addons' ),
					'fill'    => esc_html__( 'Stretch', 'raw-addons' ),
				],
				'condition' => [ 'image_ratio!' => 'original' ],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-fit: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'image_position',
			[
				'label'     => esc_html__( 'Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'center',
				'options'   => [
					'center' => esc_html__( 'Center', 'raw-addons' ),
					'top'    => esc_html__( 'Top', 'raw-addons' ),
					'bottom' => esc_html__( 'Bottom', 'raw-addons' ),
					'left'   => esc_html__( 'Left', 'raw-addons' ),
					'right'  => esc_html__( 'Right', 'raw-addons' ),
				],
				'condition' => [
					'image_ratio!' => 'original',
					'image_fit'    => 'cover',
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-object-position: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'image_border',
				'selector'  => '{{WRAPPER}} .rfi-frame',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					// On the frame, which is what clips the image — a radius on
					// the image alone would leave the hover zoom spilling out of
					// the corners.
					'{{WRAPPER}} .rfi-frame' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'image_shadow',
				'selector' => '{{WRAPPER}} .rfi-frame',
			]
		);

		$this->start_controls_tabs( 'tabs_image' );

		$this->start_controls_tab(
			'tab_image_normal',
			[ 'label' => esc_html__( 'Normal', 'raw-addons' ) ]
		);

		$this->add_control(
			'image_opacity',
			[
				'label'     => esc_html__( 'Opacity', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0.1, 'max' => 1, 'step' => 0.01 ] ],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-opacity: {{SIZE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'image_filters',
				'selector' => '{{WRAPPER}} .rfi-frame img',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_image_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'image_opacity_hover',
			[
				'label'     => esc_html__( 'Opacity', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0.1, 'max' => 1, 'step' => 0.01 ] ],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-opacity-hover: {{SIZE}};',
				],
			]
		);

		$this->add_control(
			'image_scale_hover',
			[
				'label'       => esc_html__( 'Zoom', 'raw-addons' ),
				'description' => esc_html__( 'The frame clips the image, so a zoom stays inside the border and its radius.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => [ 'px' => [ 'min' => 1, 'max' => 1.5, 'step' => 0.01 ] ],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-scale-hover: {{SIZE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'image_filters_hover',
				'selector' => '{{WRAPPER}} .rfi-figure:hover .rfi-frame img',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'image_speed',
			[
				'label'      => esc_html__( 'Transition Speed', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 0, 'max' => 1500, 'step' => 50 ] ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-speed: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_caption_section() {
		$this->start_controls_section(
			'sec_style_caption',
			[
				'label'     => esc_html__( 'Caption', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_caption' => 'yes' ],
			]
		);

		$this->add_control(
			'caption_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rfi-caption' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'caption_typo',
				'selector' => '{{WRAPPER}} .rfi-caption',
			]
		);

		$this->add_responsive_control(
			'caption_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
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
				'selectors' => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-caption-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'caption_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 80 ],
					'em' => [ 'min' => 0, 'max' => 5, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-featured-image' => '--rfi-caption-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		// For display: the URL, media and caption controls accept dynamic tags.
		Fns::get_template( 'elementor/featured-image/default', $this->get_settings_for_display() );
	}
}
