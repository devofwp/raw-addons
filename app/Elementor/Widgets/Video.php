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
use Elementor\Group_Control_Typography;
use Elementor\Modules\DynamicTags\Module as TagsModule;
use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * VideoIcon Class
 */
class Video extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Video', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-video';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-play-o';
	}

//	public function get_categories() {
//		return [ 'mew' ];
//	}

	public function get_keywords() {
		return [ 'video', 'youtube', 'vimeo', 'player', 'lightbox', 'popup', 'mp4' ];
	}

//	public function get_script_depends() {
//		return [ 'mew-video' ];
//	}
//
//	public function get_style_depends() {
//		return [ 'mew-video' ];
//	}

	protected function register_controls() {

		/* =========================================================
		   CONTENT — SOURCE
		   ========================================================= */
		$this->start_controls_section( 'sec_source', [
			'label' => __( 'Video Source', 'mew' ),
		] );

		$this->add_control( 'layout', [
			'label'   => __( 'Layout Style', 'mew' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'v1',
			'options' => [
				'v1'  => 'Layout 01 — Hero Banner',
				'v2'  => 'Layout 02 — Centered Pulse',
				'v3'  => 'Layout 03 — Split Showcase',
				'v4'  => 'Layout 04 — Glassmorphism',
				'v5'  => 'Layout 05 — Gradient Frame',
				'v6'  => 'Layout 06 — Cinematic Wide',
				'v7'  => 'Layout 07 — Floating Card',
				'v8'  => 'Layout 08 — Minimal Clean',
				'v9'  => 'Layout 09 — Neon Dark',
				'v10' => 'Layout 10 — Polaroid',
				'v11' => 'Layout 11 — Diagonal Cut',
				'v12' => 'Layout 12 — Magazine Cover',
			],
		] );

		$this->add_control( 'source_type', [
			'label'   => __( 'Video Type', 'mew' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'youtube',
			'options' => [
				'youtube' => __( 'YouTube', 'mew' ),
				'vimeo'   => __( 'Vimeo', 'mew' ),
				'self'    => __( 'Self Hosted', 'mew' ),
			],
		] );

		$this->add_control( 'youtube_url', [
			'label'       => __( 'YouTube URL', 'mew' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
			'placeholder' => 'https://www.youtube.com/watch?v=XXXXXXXX',
			'condition'   => [ 'source_type' => 'youtube' ],
			'label_block' => true,
		] );

		$this->add_control( 'vimeo_url', [
			'label'       => __( 'Vimeo URL', 'mew' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'https://vimeo.com/253989945',
			'placeholder' => 'https://vimeo.com/XXXXXXXX',
			'condition'   => [ 'source_type' => 'vimeo' ],
			'label_block' => true,
		] );

		$this->add_control( 'self_url', [
			'label'      => __( 'Self Hosted MP4', 'mew' ),
			'type'       => Controls_Manager::MEDIA,
			'media_type' => 'video',
			'default'    => [ 'url' => '' ],
			'condition'  => [ 'source_type' => 'self' ],
		] );

		$this->add_control( 'self_poster', [
			'label'     => __( 'Custom Poster Image', 'mew' ),
			'type'      => Controls_Manager::MEDIA,
			'condition' => [ 'source_type' => 'self' ],
		] );

		$this->add_control( 'cover_image', [
			'label'       => __( 'Cover / Thumbnail Image', 'mew' ),
			'type'        => Controls_Manager::MEDIA,
			'description' => __( 'Used as the preview before play. Leave empty to auto-pull from YouTube/Vimeo or the self-hosted poster.', 'mew' ),
		] );

		$this->add_control( 'title', [
			'label'       => __( 'Video Title', 'mew' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'Watch our story',
			'label_block' => true,
		] );

		$this->add_control( 'subtitle', [
			'label'   => __( 'Subtitle / Caption', 'mew' ),
			'type'    => Controls_Manager::TEXTAREA,
			'default' => 'See how we craft modern digital experiences from the ground up.',
		] );

		$this->add_control( 'duration_text', [
			'label'   => __( 'Duration Badge', 'mew' ),
			'type'    => Controls_Manager::TEXT,
			'default' => '02:45',
		] );

		$this->add_control( 'category_text', [
			'label'   => __( 'Category / Tag', 'mew' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Showreel 2026',
		] );

		$this->end_controls_section();

		/* =========================================================
		   CONTENT — PLAYBACK
		   ========================================================= */
		$this->start_controls_section( 'sec_playback', [
			'label' => __( 'Playback', 'mew' ),
		] );

		$this->add_control( 'play_mode', [
			'label'   => __( 'Play Mode', 'mew' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'inline',
			'options' => [
				'inline' => __( 'Inline (replace cover)', 'mew' ),
				'popup'  => __( 'Popup / Lightbox', 'mew' ),
			],
		] );

		$this->add_control( 'autoplay', [
			'label'        => __( 'Autoplay', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => '',
			'description'  => __( 'Autoplay requires the video to be muted in most browsers.', 'mew' ),
		] );

		$this->add_control( 'muted', [
			'label'        => __( 'Muted', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => '',
		] );

		$this->add_control( 'loop', [
			'label'        => __( 'Loop', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => '',
		] );

		$this->add_control( 'custom_controls', [
			'label'        => __( 'Custom Controls', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'description'  => __( 'Custom skinned controls for self-hosted video. YouTube/Vimeo use the embed branding.', 'mew' ),
		] );

		$this->add_control( 'show_title_bar', [
			'label'        => __( 'Show Title / Subtitle', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'show_duration_badge', [
			'label'        => __( 'Show Duration Badge', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'show_category', [
			'label'        => __( 'Show Category', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->end_controls_section();

		/* =========================================================
		   CONTENT — OVERLAY
		   ========================================================= */
		$this->start_controls_section( 'sec_overlay', [
			'label' => __( 'Overlay', 'mew' ),
		] );

		$this->add_control( 'enable_overlay', [
			'label'        => __( 'Enable Overlay', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'overlay_style', [
			'label'     => __( 'Overlay Style', 'mew' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'gradient',
			'options'   => [
				'solid'    => __( 'Solid Color', 'mew' ),
				'gradient' => __( 'Gradient', 'mew' ),
				'blur'     => __( 'Blur (Frosted)', 'mew' ),
				'dotted'   => __( 'Dotted Pattern', 'mew' ),
			],
			'condition' => [ 'enable_overlay' => 'yes' ],
		] );

		$this->add_control( 'play_icon_style', [
			'label'   => __( 'Play Icon Style', 'mew' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'pulse',
			'options' => [
				'pulse'    => __( 'Pulse Ring', 'mew' ),
				'ripple'   => __( 'Triple Ripple', 'mew' ),
				'square'   => __( 'Square Soft', 'mew' ),
				'rounded'  => __( 'Rounded Bar', 'mew' ),
				'minimal'  => __( 'Minimal Outline', 'mew' ),
				'gradient' => __( 'Gradient Glow', 'mew' ),
			],
		] );

		$this->add_control( 'play_icon_size', [
			'label'      => __( 'Play Icon Size', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 40, 'max' => 200 ] ],
			'default'    => [ 'size' => 90, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .mew-vid-play' => 'width:{{SIZE}}{{UNIT}}; height:{{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — WRAPPER
		   ========================================================= */
		$this->start_controls_section( 'sec_style_wrap', [
			'label' => __( 'Wrapper', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'accent_color', [
			'label'     => __( 'Accent Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ff3366',
			'selectors' => [ '{{WRAPPER}} .mew-vid' => '--mew-accent: {{VALUE}};' ],
		] );

		$this->add_control( 'accent_color_2', [
			'label'     => __( 'Accent Color 2', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#6366f1',
			'selectors' => [ '{{WRAPPER}} .mew-vid' => '--mew-accent-2: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'video_height', [
			'label'      => __( 'Video Height', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px', 'vh' ],
			'range'      => [ 'px' => [ 'min' => 180, 'max' => 900 ], 'vh' => [ 'min' => 20, 'max' => 100 ] ],
			'default'    => [ 'size' => 480, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .mew-vid-stage' => 'height: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'wrap_radius', [
			'label'      => __( 'Border Radius', 'mew' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .mew-vid-stage' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ],
		] );

		$this->add_group_control( Group_Control_Border::get_type(), [
			'name'     => 'wrap_border',
			'selector' => '{{WRAPPER}} .mew-vid-stage',
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'wrap_shadow',
			'selector' => '{{WRAPPER}} .mew-vid-stage',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — OVERLAY
		   ========================================================= */
		$this->start_controls_section( 'sec_style_overlay', [
			'label'     => __( 'Overlay', 'mew' ),
			'tab'       => Controls_Manager::TAB_STYLE,
			'condition' => [ 'enable_overlay' => 'yes' ],
		] );

		$this->add_control( 'overlay_color', [
			'label'     => __( 'Solid Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => 'rgba(2,6,23,.55)',
			'selectors' => [ '{{WRAPPER}} .mew-vid-overlay.is-solid' => 'background-color: {{VALUE}};' ],
			'condition' => [ 'overlay_style' => 'solid' ],
		] );

		$this->add_control( 'overlay_gradient_from', [
			'label'     => __( 'Gradient From', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => 'rgba(2,6,23,.85)',
			'selectors' => [ '{{WRAPPER}} .mew-vid-overlay.is-gradient' => '--mew-grad-from: {{VALUE}};' ],
			'condition' => [ 'overlay_style' => 'gradient' ],
		] );

		$this->add_control( 'overlay_gradient_to', [
			'label'     => __( 'Gradient To', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => 'rgba(99,102,241,.25)',
			'selectors' => [ '{{WRAPPER}} .mew-vid-overlay.is-gradient' => '--mew-grad-to: {{VALUE}};' ],
			'condition' => [ 'overlay_style' => 'gradient' ],
		] );

		$this->add_control( 'overlay_blur', [
			'label'      => __( 'Blur Amount', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
			'default'    => [ 'size' => 6, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .mew-vid-overlay.is-blur' => 'backdrop-filter: blur({{SIZE}}{{UNIT}}); -webkit-backdrop-filter: blur({{SIZE}}{{UNIT}});' ],
			'condition'  => [ 'overlay_style' => 'blur' ],
		] );

		$this->add_control( 'overlay_opacity', [
			'label'     => __( 'Overlay Opacity', 'mew' ),
			'type'      => Controls_Manager::SLIDER,
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 1, 'step' => 0.05 ] ],
			'default'   => [ 'size' => 1 ],
			'selectors' => [ '{{WRAPPER}} .mew-vid-overlay' => 'opacity: {{SIZE}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — PLAY BUTTON
		   ========================================================= */
		$this->start_controls_section( 'sec_style_play', [
			'label' => __( 'Play Button', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'play_bg', [
			'label'     => __( 'Background', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ffffff',
			'selectors' => [ '{{WRAPPER}} .mew-vid-play' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'play_color', [
			'label'     => __( 'Icon Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#0f172a',
			'selectors' => [ '{{WRAPPER}} .mew-vid-play svg' => 'fill: {{VALUE}};' ],
		] );

		$this->add_control( 'play_hover_bg', [
			'label'     => __( 'Hover Background', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-vid-play:hover' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'play_hover_color', [
			'label'     => __( 'Hover Icon Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-vid-play:hover svg' => 'fill: {{VALUE}};' ],
		] );

		$this->add_control( 'play_ring_color', [
			'label'     => __( 'Pulse / Ripple Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => 'rgba(255,255,255,.7)',
			'selectors' => [ '{{WRAPPER}} .mew-vid-play' => '--mew-ring: {{VALUE}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — TITLE / SUBTITLE
		   ========================================================= */
		$this->start_controls_section( 'sec_style_text', [
			'label'     => __( 'Title & Caption', 'mew' ),
			'tab'       => Controls_Manager::TAB_STYLE,
			'condition' => [ 'show_title_bar' => 'yes' ],
		] );

		$this->add_control( 'title_color', [
			'label'     => __( 'Title Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ffffff',
			'selectors' => [ '{{WRAPPER}} .mew-vid-title' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'title_typography',
			'selector' => '{{WRAPPER}} .mew-vid-title',
		] );

		$this->add_control( 'subtitle_color', [
			'label'     => __( 'Subtitle Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => 'rgba(255,255,255,.78)',
			'selectors' => [ '{{WRAPPER}} .mew-vid-subtitle' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'subtitle_typography',
			'selector' => '{{WRAPPER}} .mew-vid-subtitle',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — BADGES
		   ========================================================= */
		$this->start_controls_section( 'sec_style_badge', [
			'label' => __( 'Badges', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'badge_bg', [
			'label'     => __( 'Background', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => 'rgba(0,0,0,.55)',
			'selectors' => [ '{{WRAPPER}} .mew-vid-badge' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'badge_color', [
			'label'     => __( 'Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ffffff',
			'selectors' => [ '{{WRAPPER}} .mew-vid-badge' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'category_bg', [
			'label'     => __( 'Category Background', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-vid-cat' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'category_color', [
			'label'     => __( 'Category Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ffffff',
			'selectors' => [ '{{WRAPPER}} .mew-vid-cat' => 'color: {{VALUE}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — CUSTOM CONTROL BAR
		   ========================================================= */
		$this->start_controls_section( 'sec_style_controls', [
			'label'     => __( 'Custom Control Bar', 'mew' ),
			'tab'       => Controls_Manager::TAB_STYLE,
			'condition' => [ 'custom_controls' => 'yes', 'source_type' => 'self' ],
		] );

		$this->add_control( 'ctrl_bg', [
			'label'     => __( 'Bar Background', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => 'rgba(2,6,23,.65)',
			'selectors' => [ '{{WRAPPER}} .mew-vid-ctrls' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'ctrl_color', [
			'label'     => __( 'Icon Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ffffff',
			'selectors' => [ '{{WRAPPER}} .mew-vid-ctrls' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'progress_bg', [
			'label'     => __( 'Progress Track', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => 'rgba(255,255,255,.25)',
			'selectors' => [ '{{WRAPPER}} .mew-vid-prog' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'progress_fill', [
			'label'     => __( 'Progress Fill', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ff3366',
			'selectors' => [ '{{WRAPPER}} .mew-vid-prog-fill, {{WRAPPER}} .mew-vid-prog-buf' => 'background-color: {{VALUE}};' ],
		] );

		$this->end_controls_section();
	}

	/* ---------- Helpers ---------- */

	private function youtube_id( $url ) {
		if ( ! $url ) {
			return '';
		}
		$url = trim( $url );
		if ( preg_match( '~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/|v/))([A-Za-z0-9_\-]{6,})~', $url, $m ) ) {
			return $m[1];
		}
		if ( preg_match( '~^[A-Za-z0-9_\-]{6,}$~', $url ) ) {
			return $url;
		}

		return '';
	}

	private function vimeo_id( $url ) {
		if ( ! $url ) {
			return '';
		}
		$url = trim( $url );
		if ( preg_match( '~vimeo\.com/(?:video/)?(\d+)~', $url, $m ) ) {
			return $m[1];
		}
		if ( preg_match( '~^\d{5,}$~', $url ) ) {
			return $url;
		}

		return '';
	}

	private function resolve_cover( $s, $yt_id, $vm_id ) {
		if ( ! empty( $s['cover_image']['url'] ) ) {
			return $s['cover_image']['url'];
		}
		if ( 'youtube' === $s['source_type'] && $yt_id ) {
			return 'https://i.ytimg.com/vi/' . $yt_id . '/maxresdefault.jpg';
		}
		if ( 'self' === $s['source_type'] && ! empty( $s['self_poster']['url'] ) ) {
			return $s['self_poster']['url'];
		}

		return '';
	}

	private function play_icon_svg() {
		return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5.14v13.72c0 .79.87 1.27 1.54.85l10.78-6.86a1 1 0 0 0 0-1.7L9.54 4.29C8.87 3.87 8 4.35 8 5.14z"/></svg>';
	}

	private function build_media_data( $s, $yt_id, $vm_id ) {
		$data = [
			'type'     => $s['source_type'],
			'mode'     => $s['play_mode'],
			'autoplay' => ( 'yes' === $s['autoplay'] ),
			'muted'    => ( 'yes' === $s['muted'] ),
			'loop'     => ( 'yes' === $s['loop'] ),
			'controls' => ( 'yes' === $s['custom_controls'] ),
			'yt'       => $yt_id,
			'vm'       => $vm_id,
			'src'      => ( 'self' === $s['source_type'] && ! empty( $s['self_url']['url'] ) ) ? $s['self_url']['url'] : '',
		];

		return wp_json_encode( $data );
	}

	protected function render() {
		$s          = $this->get_settings_for_display();
		$layout     = $s['layout'] ?: 'v1';
		$yt_id      = $this->youtube_id( $s['youtube_url'] );
		$vm_id      = $this->vimeo_id( $s['vimeo_url'] );
		$cover      = $this->resolve_cover( $s, $yt_id, $vm_id );
		$mode       = $s['play_mode'] ?: 'inline';
		$ov_style   = ( 'yes' === $s['enable_overlay'] ) ? ( $s['overlay_style'] ?: 'gradient' ) : '';
		$play_style = $s['play_icon_style'] ?: 'pulse';
		$data       = $this->build_media_data( $s, $yt_id, $vm_id );

		$classes = [
			'mew-vid',
			'mew-vid-' . $layout,
			'mew-vid-mode-' . $mode,
			'mew-vid-src-' . esc_attr( $s['source_type'] ),
			'mew-vid-play-' . esc_attr( $play_style ),
		];
		if ( $ov_style ) {
			$classes[] = 'mew-vid-ov-' . esc_attr( $ov_style );
		}
		?>
        <div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
             data-mew-video="<?php echo esc_attr( $data ); ?>">
            <div class="mew-vid-stage"
			     <?php if ( $cover ) : ?>style="background-image:url('<?php echo esc_url( $cover ); ?>');"<?php endif; ?>>

				<?php if ( $cover ) : ?>
                    <img class="mew-vid-cover" src="<?php echo esc_url( $cover ); ?>"
                         alt="<?php echo esc_attr( $s['title'] ); ?>" loading="lazy">
				<?php endif; ?>

				<?php if ( 'yes' === $s['enable_overlay'] && $ov_style ) : ?>
                    <div class="mew-vid-overlay is-<?php echo esc_attr( $ov_style ); ?>"></div>
				<?php endif; ?>

				<?php if ( 'yes' === $s['show_category'] && ! empty( $s['category_text'] ) ) : ?>
                    <span class="mew-vid-cat"><?php echo esc_html( $s['category_text'] ); ?></span>
				<?php endif; ?>

				<?php if ( 'yes' === $s['show_duration_badge'] && ! empty( $s['duration_text'] ) ) : ?>
                    <span class="mew-vid-badge mew-vid-badge-dur">
						<svg viewBox="0 0 24 24" width="12" height="12" aria-hidden="true"><path fill="currentColor"
                                                                                                 d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 11h-5v-2h3V6h2v7z"/></svg>
						<?php echo esc_html( $s['duration_text'] ); ?>
					</span>
				<?php endif; ?>

                <div class="mew-vid-center">
                    <button type="button" class="mew-vid-play" aria-label="<?php esc_attr_e( 'Play video', 'mew' ); ?>">
						<?php echo $this->play_icon_svg(); ?>
                    </button>
                </div>

				<?php if ( 'yes' === $s['show_title_bar'] && ( ! empty( $s['title'] ) || ! empty( $s['subtitle'] ) ) ) : ?>
                    <div class="mew-vid-textbar">
						<?php if ( ! empty( $s['title'] ) ) : ?>
                            <h3 class="mew-vid-title"><?php echo esc_html( $s['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $s['subtitle'] ) ) : ?>
                            <p class="mew-vid-subtitle"><?php echo esc_html( $s['subtitle'] ); ?></p>
						<?php endif; ?>
                    </div>
				<?php endif; ?>

                <div class="mew-vid-frame" aria-hidden="true"></div>

				<?php if ( 'yes' === $s['custom_controls'] && 'self' === $s['source_type'] ) : ?>
                    <div class="mew-vid-ctrls" hidden>
                        <button type="button" class="mew-vid-ctrl mew-vid-ctrl-play" aria-label="Play / Pause">
                            <svg class="mew-vid-ico-play" viewBox="0 0 24 24" width="18" height="18">
                                <path fill="currentColor" d="M8 5v14l11-7z"/>
                            </svg>
                            <svg class="mew-vid-ico-pause" viewBox="0 0 24 24" width="18" height="18">
                                <path fill="currentColor" d="M6 5h4v14H6zm8 0h4v14h-4z"/>
                            </svg>
                        </button>
                        <div class="mew-vid-time"><span class="mew-vid-cur">0:00</span> / <span
                                    class="mew-vid-dur">0:00</span></div>
                        <div class="mew-vid-prog" role="slider" aria-label="Seek" tabindex="0">
                            <div class="mew-vid-prog-buf"></div>
                            <div class="mew-vid-prog-fill"></div>
                            <div class="mew-vid-prog-handle"></div>
                        </div>
                        <button type="button" class="mew-vid-ctrl mew-vid-ctrl-mute" aria-label="Mute / Unmute">
                            <svg class="mew-vid-ico-vol" viewBox="0 0 24 24" width="18" height="18">
                                <path fill="currentColor"
                                      d="M3 10v4h4l5 5V5L7 10H3zm13.5 2A4.5 4.5 0 0 0 14 8v8a4.5 4.5 0 0 0 2.5-4z"/>
                            </svg>
                            <svg class="mew-vid-ico-muted" viewBox="0 0 24 24" width="18" height="18">
                                <path fill="currentColor"
                                      d="M16.5 12 19 9.5 17.5 8 15 10.5 12.5 8 11 9.5 13.5 12 11 14.5 12.5 16 15 13.5 17.5 16 19 14.5zM3 10v4h4l5 5V5L7 10H3z"/>
                            </svg>
                        </button>
                        <input type="range" min="0" max="1" step="0.05" value="1" class="mew-vid-vol"
                               aria-label="Volume">
                        <button type="button" class="mew-vid-ctrl mew-vid-ctrl-fs" aria-label="Fullscreen">
                            <svg viewBox="0 0 24 24" width="18" height="18">
                                <path fill="currentColor"
                                      d="M5 5h5V3H3v7h2V5zm9-2v2h5v5h2V3h-7zm5 16h-5v2h7v-7h-2v5zM5 14H3v7h7v-2H5v-5z"/>
                            </svg>
                        </button>
                    </div>
				<?php endif; ?>

            </div>
        </div>
		<?php
	}
}
