<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LightBox extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Light Box', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-light-box';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-maximize-2';
	}

	public function get_keywords() {
		return [ 'lightbox', 'light box', 'popup', 'image', 'video', 'zoom', 'modal' ];
	}

	protected function register_controls() {
		$this->trigger_section();
		$this->content_source_section();
		$this->style_trigger();
		$this->style_lightbox();
	}

	protected function trigger_section() {
		$this->start_controls_section(
			'sec_trigger',
			[
				'label' => esc_html__( 'Trigger', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Trigger Style', 'raw-addons' ),
				'description' => esc_html__( 'Sets what visitors click to open the lightbox: image, button, icon or link.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Image with Zoom Icon', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Image with Play Button', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Button', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Icon Only', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Card with Hover Overlay', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Circular Pulse Button', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Text Link', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Thumbnail Strip', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Neon Border', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Gradient Button', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'trigger_image',
			[
				'label'       => esc_html__( 'Trigger Image', 'raw-addons' ),
				'description' => esc_html__( 'Image visitors click to open the lightbox. Pick one from the media library; the image size applies to library images only.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => Utils::get_placeholder_image_src() ],
				'condition'   => [ 'layout' => [ 'layout-1', 'layout-2', 'layout-5', 'layout-8' ] ],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'thumbnail',
				'default'   => 'large',
				'condition' => [ 'layout' => [ 'layout-1', 'layout-2', 'layout-5', 'layout-8' ] ],
			]
		);

		$this->add_control(
			'trigger_button_text',
			[
				'label'     => esc_html__( 'Button Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Watch Video', 'raw-addons' ),
				'condition' => [ 'layout' => [ 'layout-3', 'layout-10' ] ],
			]
		);

		$this->add_control(
			'trigger_icon',
			[
				'label'   => esc_html__( 'Trigger Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => 'fas fa-play', 'library' => 'fa-solid' ],
			]
		);

		$this->add_control(
			'trigger_link_text',
			[
				'label'     => esc_html__( 'Link Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Click to open', 'raw-addons' ),
				'condition' => [ 'layout' => 'layout-7' ],
			]
		);

		$this->add_control(
			'caption',
			[
				'label'       => esc_html__( 'Caption', 'raw-addons' ),
				'description' => esc_html__( 'Text shown below the trigger image in image styles.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
			]
		);

		$this->add_responsive_control(
			'trigger_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-h-align-left' ],
					'center' => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-h-align-center' ],
					'right'  => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-h-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-light-box' => 'text-align: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		$this->end_controls_section();
	}

	protected function content_source_section() {
		$this->start_controls_section(
			'sec_source',
			[
				'label' => esc_html__( 'Lightbox Content', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'content_type',
			[
				'label'       => esc_html__( 'Content Type', 'raw-addons' ),
				'description' => esc_html__( 'What opens inside the lightbox.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'image',
				'options'     => [
					'image'   => esc_html__( 'Image', 'raw-addons' ),
					'youtube' => esc_html__( 'YouTube', 'raw-addons' ),
					'vimeo'   => esc_html__( 'Vimeo', 'raw-addons' ),
					'iframe'  => esc_html__( 'iFrame URL', 'raw-addons' ),
					'html'    => esc_html__( 'Custom HTML', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'lightbox_image',
			[
				'label'       => esc_html__( 'Image', 'raw-addons' ),
				'description' => esc_html__( 'Full image shown inside the lightbox.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => Utils::get_placeholder_image_src() ],
				'condition'   => [ 'content_type' => 'image' ],
			]
		);

		$this->add_control(
			'video_url',
			[
				'label'       => esc_html__( 'Video URL', 'raw-addons' ),
				'description' => esc_html__( 'Paste a normal YouTube or Vimeo page link; it autoplays when opened.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'https://www.youtube.com/watch?v=...',
				'condition'   => [ 'content_type' => [ 'youtube', 'vimeo' ] ],
			]
		);

		$this->add_control(
			'iframe_url',
			[
				'label'       => esc_html__( 'URL', 'raw-addons' ),
				'description' => esc_html__( 'Page loaded inside the lightbox in a frame. Some sites block framing.', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'condition'   => [ 'content_type' => 'iframe' ],
			]
		);

		$this->add_control(
			'custom_html',
			[
				'label'       => esc_html__( 'Custom HTML', 'raw-addons' ),
				'description' => esc_html__( 'Scripts and event attributes are stripped for safety.', 'raw-addons' ),
				'type'        => Controls_Manager::CODE,
				'language'    => 'html',
				'default'     => '<p>Your custom HTML here.</p>',
				'condition'   => [ 'content_type' => 'html' ],
			]
		);

		$this->add_control(
			'lightbox_width',
			[
				'label'       => esc_html__( 'Lightbox Max Width', 'raw-addons' ),
				'description' => esc_html__( 'Widest the lightbox box can grow, in pixels.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'default'     => [ 'size' => 900 ],
				'range'       => [ 'px' => [ 'min' => 200, 'max' => 1600 ] ],
			]
		);

		$this->add_control(
			'close_on_overlay',
			[
				'label'        => esc_html__( 'Close on Overlay Click', 'raw-addons' ),
				'description'  => esc_html__( 'Closes the lightbox when the dark area around it is clicked.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->end_controls_section();
	}

	protected function style_trigger() {
		$this->start_controls_section(
			'sec_style_trigger',
			[
				'label' => esc_html__( 'Trigger', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_width',
			[
				'label'      => esc_html__( 'Image Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [ 'px' => [ 'min' => 50, 'max' => 1200 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-light-box .lb-trigger-img' => 'width: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'image_radius',
			[
				'label'      => esc_html__( 'Image Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-light-box .lb-trigger-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'btn_typo', 'selector' => '{{WRAPPER}} .raw-addons-light-box .lb-trigger-btn' ]
		);

		$this->start_controls_tabs( 'trigger_tabs' );

		$this->start_controls_tab( 'trigger_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-light-box .lb-trigger-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Button Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-light-box .lb-trigger-btn' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'trigger_hover', [ 'label' => __( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-light-box .lb-trigger-btn:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-light-box .lb-trigger-btn:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_lightbox() {
		$this->start_controls_section(
			'sec_style_lb',
			[
				'label' => esc_html__( 'Lightbox Container', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Overlay Color', 'raw-addons' ),
				'description' => esc_html__( 'Colour of the backdrop behind the open lightbox.', 'raw-addons' ),
				'default'     => 'rgba(0,0,0,0.85)',
				'selectors'   => [ '#raw-addons-lb-overlay' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'container_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Container Background', 'raw-addons' ),
				'default'   => '#fff',
				'selectors' => [ '#raw-addons-lb-container' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'container_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '#raw-addons-lb-container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'container_shadow', 'selector' => '#raw-addons-lb-container' ]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();

		$video_embed = '';
		if ( in_array( $data['content_type'], [ 'youtube', 'vimeo' ], true ) && ! empty( $data['video_url'] ) ) {
			$video_embed = $this->build_video_embed( $data['content_type'], $data['video_url'] );
		}

		$max_width  = isset( $data['lightbox_width']['size'] ) ? absint( $data['lightbox_width']['size'] ) : 900;
		$lb_data    = wp_json_encode( [
			'type'          => $data['content_type'],
			'imageUrl'      => esc_url_raw( $data['lightbox_image']['url'] ?? '' ),
			'videoEmbed'    => $video_embed,
			'iframeUrl'     => esc_url_raw( $data['iframe_url']['url'] ?? '' ),
			// Rendered with innerHTML: allow post HTML only, never scripts or event handlers.
			'customHtml'    => wp_kses_post( $data['custom_html'] ?? '' ),
			'maxWidth'      => $max_width,
			'closeOverlay'  => 'yes' === ( $data['close_on_overlay'] ?? 'yes' ),
		] );

		$data['_lb_data'] = $lb_data;
		Fns::get_template( 'elementor/light-box/default', $data );
	}

	private function build_video_embed( string $type, string $url ): string {
		if ( 'youtube' === $type ) {
			preg_match( '/(?:v=|youtu\.be\/)([A-Za-z0-9_\-]{11})/', $url, $m );
			$id = $m[1] ?? '';
			return $id ? 'https://www.youtube.com/embed/' . $id . '?autoplay=1' : '';
		}
		if ( 'vimeo' === $type ) {
			preg_match( '/vimeo\.com\/(\d+)/', $url, $m );
			$id = $m[1] ?? '';
			return $id ? 'https://player.vimeo.com/video/' . $id . '?autoplay=1' : '';
		}
		return '';
	}
}
