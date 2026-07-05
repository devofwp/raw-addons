<?php
/**
 * Manages per-widget JS: merges enabled widgets' JS into a single file
 * stored in wp-uploads, falls back to individual file enqueuing when the
 * merged file is absent or uploads are not writable.
 *
 * Build step:  npm run build:widgets-js
 *   Compiles src/js/elementor-features/modules/_*.js → assets/js/widgets/{slug}.js
 *   (particles is built by webpack: src/js/widget-entries/particles.js)
 *
 * Pro plugins can extend via two filters:
 *   raw_addons_widget_js_map      – add WidgetName => 'js-slug' entries
 *   raw_addons_widget_setting_map – add WidgetName => 'option_key' entries
 *   raw_addons_widget_js_paths    – override slug => absolute-file-path
 *
 * @package RawAddons
 */

namespace RawAddons\Managers;

use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class JsManager {

	use SingletonTraits;

	/** Option key that stores the md5 hash of the last-merged widget list. */
	const HASH_OPTION = 'raw_addons_widgets_js_hash';

	/** Sub-directory name inside wp-uploads (shared with CssManager). */
	const UPLOAD_SUBDIR = 'raw-addons';

	/** Merged JS filename. */
	const MERGED_FILENAME = 'widgets.js';

	/**
	 * Slugs for Elementor extensions that are always included in the merged
	 * file regardless of individual widget on/off settings.
	 */
	const ALWAYS_ON = [ 'animation', 'sticky', 'wrapper-link' ];

	// -------------------------------------------------------------------------
	// Static config maps
	// -------------------------------------------------------------------------

	/**
	 * Maps Elementor widget class name → JS slug.
	 * Slugs correspond to files in assets/js/widgets/{slug}.js compiled by
	 * the `npm run build:widgets-js` script.
	 *
	 * Multiple widget classes can share a slug (e.g. all chart widgets).
	 * Filterable so pro plugins can append their own widget → slug pairs.
	 */
	private static function widget_js_map(): array {
		return (array) apply_filters( 'raw_addons_widget_js_map', [
			'AdvancedAccordion'   => 'advanced-accordion',
			'AdvancedGoogleMap'   => 'advanced-google-map',
			'AdvancedTab'         => 'advanced-tab',
			'AgeGate'             => 'age-gate',
			'BarChart'            => 'chart-widgets',
			'LineChart'           => 'chart-widgets',
			'PieDoughnutChart'    => 'chart-widgets',
			'PolarAreaChart'      => 'chart-widgets',
			'RadarChart'          => 'chart-widgets',
			'Countdown'           => 'countdown',
			'CreativeButton'      => 'creative-button',
			'FlipBox'             => 'flip-box',
			'FunFactor'           => 'fun-factor',
			'ImageHoverEffect'    => 'image-hover-effect',
			'ImageSwap'           => 'image-swap',
			'JustifiedGrid'       => 'justified-grid',
			'LightBox'            => 'light-box',
			'LoopTab'             => 'loop-tab',
			'LordIcon'            => 'lord-icon',
			'MultiScroll'         => 'multi-scroll',
			'OffCanvas'           => 'off-canvas',
			'OnePageNav'          => 'one-page-nav',
			'PhotoStack'          => 'photo-stack',
			'PricingTablePro'     => 'pricing-table-pro',
			'PromoBox'            => 'promo-box',
			'RemoteCarousel'      => 'remote-carousel',
			'ScrollSequence'      => 'scroll-sequence',
			'ScrollTabs'          => 'scroll-tabs',
			'ScrollingImage'      => 'scrolling-image',
			'SingleImageScroll'   => 'single-image-scroll',
			'SocialShare'         => 'social-share',
			'SourceCode'          => 'source-code',
			'TableOfContent'      => 'table-of-content',
			'TextScroll'          => 'text-scroll',
			'TitleTips'           => 'title-tips',
		] );
	}

	/**
	 * Maps Elementor widget class name → settings option key.
	 * Mirrors the map used in CssManager and ElementorController.
	 * Filterable so pro plugins can add their own toggleable widgets.
	 */
	private static function widget_setting_map(): array {
		return (array) apply_filters( 'raw_addons_widget_setting_map', [
			'SectionTitle'            => 'rawadd_module_section_title',
			'Button'                  => 'rawadd_module_button',
			'Slider'                  => 'rawadd_module_slider',
			'Marquee'                 => 'rawadd_module_marquee',
			'InfoBox'                 => 'rawadd_module_info_box',
			'PricingTable'            => 'rawadd_module_pricing_table',
			'Testimonial'             => 'rawadd_module_testimonial',
			'PostGrid'                => 'rawadd_module_post_grid',
			'ModernPostGrid'          => 'rawadd_module_modern_post_grid',
			'CategoryBlock'           => 'rawadd_module_category_block',
			'VideoIcon'               => 'rawadd_module_video_icon',
			'Video'                   => 'rawadd_module_video',
			'AjaxSearch'              => 'rawadd_module_ajax_search',
			'Download'                => 'rawadd_module_download',
			'ListsItem'               => 'rawadd_module_list_item',
			'NewsTicker'              => 'rawadd_module_news_ticker',
			'Team'                    => 'rawadd_module_team',
			'Particals'               => 'rawadd_module_particles',
			'SkillBars'               => 'rawadd_module_skill_bars',
			'AdvancedHeading'         => 'rawadd_module_advanced_heading',
			'ImageAccordion'          => 'rawadd_module_image_accordion',
			'ImageGrid'               => 'rawadd_module_image_grid',
			'Card'                    => 'rawadd_module_card',
			'FlipBox'                 => 'rawadd_module_flip_box',
			'HotSpot'                 => 'rawadd_module_hot_spot',
			'GradientHeading'         => 'rawadd_module_gradient_heading',
			'HoverBox'                => 'rawadd_module_hover_box',
			'OffCanvas'               => 'rawadd_module_off_canvas',
			'OnePageNav'              => 'rawadd_module_one_page_nav',
			'Countdown'               => 'rawadd_module_countdown',
			'AdvancedAccordion'       => 'rawadd_module_advanced_accordion',
			'AdvancedTab'             => 'rawadd_module_advanced_tab',
			'LightBox'                => 'rawadd_module_light_box',
			'DualButton'              => 'rawadd_module_dual_button',
			'FeatureList'             => 'rawadd_module_feature_list',
			'ListGroup'               => 'rawadd_module_list_group',
			'Timeline'                => 'rawadd_module_timeline',
			'Breadcrumbs'             => 'rawadd_module_breadcrumbs',
			'Review'                  => 'rawadd_module_review',
			'StepFlow'                => 'rawadd_module_step_flow',
			'LogoGrid'                => 'rawadd_module_logo_grid',
			'TableOfContent'          => 'rawadd_module_table_of_content',
			'DataTable'               => 'rawadd_module_data_table',
			'SourceCode'              => 'rawadd_module_source_code',
			'PDFViewer'               => 'rawadd_module_pdf_viewer',
			'AgeGate'                 => 'rawadd_module_age_gate',
			'Calendly'                => 'rawadd_module_calendly',
			'AdvancedGoogleMap'       => 'rawadd_module_advanced_google_map',
			'AnimatedLink'            => 'rawadd_module_animated_link',
			'CreativeButton'          => 'rawadd_module_creative_button',
			'SuperButton'             => 'rawadd_module_super_button',
			'TitleTips'               => 'rawadd_module_title_tips',
			'FunFactor'               => 'rawadd_module_fun_factor',
			'TextScroll'              => 'rawadd_module_text_scroll',
			'ScrollingImage'          => 'rawadd_module_scrolling_image',
			'ImageHoverEffect'        => 'rawadd_module_image_hover_effect',
			'ImageSwap'               => 'rawadd_module_image_swap',
			'PhotoStack'              => 'rawadd_module_photo_stack',
			'SingleImageScroll'       => 'rawadd_module_single_image_scroll',
			'ImageStackGroup'         => 'rawadd_module_image_stack_group',
			'JustifiedGrid'           => 'rawadd_module_justified_grid',
			'MetroGrid'               => 'rawadd_module_metro_grid',
			'LoopTab'                 => 'rawadd_module_loop_tab',
			'MultiScroll'             => 'rawadd_module_multi_scroll',
			'ScrollTabs'              => 'rawadd_module_scroll_tabs',
			'ScrollSequence'          => 'rawadd_module_scroll_sequence',
			'LordIcon'                => 'rawadd_module_lord_icon',
			'ImageCarousel'           => 'rawadd_module_image_carousel',
			'TeamCarousel'            => 'rawadd_module_team_carousel',
			'TestimonialCarousel'     => 'rawadd_module_testimonial_carousel',
			'AdvancedSlider'          => 'rawadd_module_advanced_slider',
			'CreativeSlider'          => 'rawadd_module_creative_slider',
			'RemoteCarousel'          => 'rawadd_module_remote_carousel',
			'PromoBox'                => 'rawadd_module_promo_box',
			'ComparisonTable'         => 'rawadd_module_comparison_table',
			'PriceMenu'               => 'rawadd_module_price_menu',
			'AdvancedPricingTable'    => 'rawadd_module_advanced_pricing_table',
			'PricingTablePro'         => 'rawadd_module_pricing_table_pro',
			'AdvancedComparisonTable' => 'rawadd_module_advanced_comparison_table',
			'BarChart'                => 'rawadd_module_bar_chart',
			'LineChart'               => 'rawadd_module_line_chart',
			'PieDoughnutChart'        => 'rawadd_module_pie_doughnut_chart',
			'PolarAreaChart'          => 'rawadd_module_polar_area_chart',
			'RadarChart'              => 'rawadd_module_radar_chart',
			'SocialIcon'              => 'rawadd_module_social_icon',
			'SocialShare'             => 'rawadd_module_social_share',
			'InstagramFeed'           => 'rawadd_module_instagram_feed',
			'TwitterXFeed'            => 'rawadd_module_twitter_x_feed',
			'FacebookFeed'            => 'rawadd_module_facebook_feed',
			'TwitterCarousel'         => 'rawadd_module_twitter_carousel',
		] );
	}

	// -------------------------------------------------------------------------
	// Upload-directory helpers
	// -------------------------------------------------------------------------

	private function get_upload_dir(): array {
		$upload = wp_upload_dir();
		return [
			'path' => trailingslashit( $upload['basedir'] ) . self::UPLOAD_SUBDIR,
			'url'  => trailingslashit( $upload['baseurl'] ) . self::UPLOAD_SUBDIR,
		];
	}

	private function get_merged_path(): string {
		return trailingslashit( $this->get_upload_dir()['path'] ) . self::MERGED_FILENAME;
	}

	private function get_merged_url(): string {
		return trailingslashit( $this->get_upload_dir()['url'] ) . self::MERGED_FILENAME;
	}

	// -------------------------------------------------------------------------
	// Enabled-widget logic
	// -------------------------------------------------------------------------

	/**
	 * Returns JS slugs for all widgets that are currently enabled.
	 * Always includes ALWAYS_ON slugs. Skips any slug whose compiled JS file
	 * does not exist on disk.
	 *
	 * @return string[]
	 */
	public function get_enabled_slugs(): array {
		$settings    = get_option( 'raw_addons_settings', [] );
		$js_map      = self::widget_js_map();
		$setting_map = self::widget_setting_map();
		$seen        = [];
		$slugs       = [];

		// Always-on extension slugs first.
		foreach ( self::ALWAYS_ON as $slug ) {
			if ( file_exists( $this->js_file_path( $slug ) ) && ! isset( $seen[ $slug ] ) ) {
				$slugs[]       = $slug;
				$seen[ $slug ] = true;
			}
		}

		// Widget-specific slugs.
		foreach ( $js_map as $widget => $slug ) {
			if ( isset( $seen[ $slug ] ) ) {
				// Slug already queued; only re-check the enabled state for the first widget.
				continue;
			}

			if ( ! file_exists( $this->js_file_path( $slug ) ) ) {
				continue;
			}

			if ( ! isset( $setting_map[ $widget ] ) ) {
				$slugs[]       = $slug;
				$seen[ $slug ] = true;
				continue;
			}

			$key = $setting_map[ $widget ];
			if ( ! isset( $settings[ $key ] ) || ! empty( $settings[ $key ] ) ) {
				$slugs[]       = $slug;
				$seen[ $slug ] = true;
			}
		}

		return $slugs;
	}

	/**
	 * Absolute path to a widget's compiled JS file.
	 * Filterable via `raw_addons_widget_js_paths` so pro/third-party plugins
	 * can point to JS files in their own directories.
	 */
	private function js_file_path( string $slug ): string {
		$overrides = (array) apply_filters( 'raw_addons_widget_js_paths', [] );
		if ( isset( $overrides[ $slug ] ) ) {
			return $overrides[ $slug ];
		}
		return RAW_ADDONS_BASE_DIR . "assets/js/widgets/{$slug}.js";
	}

	private function js_file_url( string $slug ): string {
		$path_overrides = (array) apply_filters( 'raw_addons_widget_js_paths', [] );
		if ( isset( $path_overrides[ $slug ] ) ) {
			$url_overrides = (array) apply_filters( 'raw_addons_widget_js_urls', [] );
			return $url_overrides[ $slug ] ?? '';
		}
		return RAW_ADDONS_BASE_URL . "assets/js/widgets/{$slug}.js";
	}

	// -------------------------------------------------------------------------
	// Merged-file management
	// -------------------------------------------------------------------------

	/**
	 * Writes the merged JS to the uploads directory.
	 * Returns true on success, false when the directory is not writable.
	 */
	public function generate_merged_js(): bool {
		$dir = $this->get_upload_dir()['path'];

		if ( ! wp_mkdir_p( $dir ) ) {
			return false;
		}

		$slugs = $this->get_enabled_slugs();
		$js    = '';

		foreach ( $slugs as $slug ) {
			$file = $this->js_file_path( $slug );
			if ( file_exists( $file ) ) {
				$js .= file_get_contents( $file ) . "\n"; // phpcs:ignore
			}
		}

		$written = file_put_contents( $this->get_merged_path(), $js ); // phpcs:ignore

		if ( false !== $written ) {
			$hash = md5( implode( ',', $slugs ) );
			update_option( self::HASH_OPTION, $hash, false );
		}

		return false !== $written;
	}

	/**
	 * Deletes any existing merged file then rebuilds it.
	 * Called whenever settings are saved.
	 */
	public function regenerate(): void {
		$path = $this->get_merged_path();
		if ( file_exists( $path ) ) {
			@unlink( $path ); // phpcs:ignore
		}
		$this->generate_merged_js();
	}

	// -------------------------------------------------------------------------
	// Enqueue
	// -------------------------------------------------------------------------

	/**
	 * Returns true when at least one per-widget JS file exists on disk.
	 * Used to decide whether to fall back to the legacy elementor-features.js bundle.
	 */
	private function has_widget_assets(): bool {
		$slugs = array_merge( self::ALWAYS_ON, array_unique( array_values( self::widget_js_map() ) ) );
		foreach ( $slugs as $slug ) {
			if ( file_exists( $this->js_file_path( $slug ) ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Enqueues widget JS on the Elementor frontend and inside the preview.
	 *
	 * Priority:
	 *  1. SCRIPT_DEBUG=true  → individual files (developer workflow).
	 *  2. Merged file exists  → single merged file.
	 *  3. No assets at all   → returns false (caller loads legacy bundle).
	 *  4. Fallback            → individual files one by one.
	 *
	 * Returns true when it successfully enqueued something so callers can skip
	 * loading the legacy elementor-features.js bundle.
	 * Returns false when no per-widget JS assets have been built yet.
	 *
	 * @return bool
	 */
	public function enqueue(): bool {
		// No per-widget files built yet → tell caller to use legacy bundle.
		if ( ! $this->has_widget_assets() ) {
			return false;
		}

		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			$this->enqueue_individual();
			return true;
		}

		if ( file_exists( $this->get_merged_path() ) ) {
			$version = get_option( self::HASH_OPTION, RAW_ADDONS_VERSION );
			wp_enqueue_script(
				'raw-addons-widgets',
				$this->get_merged_url(),
				[],
				$version,
				true
			);
			return true;
		}

		// Merged file absent: try to generate, then enqueue whatever exists.
		if ( $this->generate_merged_js() && file_exists( $this->get_merged_path() ) ) {
			return $this->enqueue();
		}

		$this->enqueue_individual();
		return true;
	}

	/**
	 * Enqueues each enabled widget's JS file separately.
	 * Used as fallback when uploads directory is not writable.
	 */
	private function enqueue_individual(): void {
		$version = defined( 'WP_DEBUG' ) && WP_DEBUG ? time() : RAW_ADDONS_VERSION;

		foreach ( $this->get_enabled_slugs() as $slug ) {
			$url = $this->js_file_url( $slug );
			if ( ! $url ) {
				continue;
			}
			wp_enqueue_script( "raw-addons-widget-{$slug}", $url, [], $version, true );
		}
	}

	// -------------------------------------------------------------------------
	// Particles (webpack-built, loaded separately)
	// -------------------------------------------------------------------------

	/**
	 * Enqueues the particles widget JS (webpack-built separately because it
	 * uses dynamic import() for tsparticles chunk-splitting).
	 *
	 * Should be called in addition to enqueue() whenever the Particles
	 * Background extension is active.
	 */
	public function enqueue_particles(): void {
		$path = RAW_ADDONS_BASE_DIR . 'assets/js/widgets/particles.js';
		if ( ! file_exists( $path ) ) {
			return;
		}
		$version = defined( 'WP_DEBUG' ) && WP_DEBUG ? time() : RAW_ADDONS_VERSION;
		wp_enqueue_script(
			'raw-addons-widget-particles',
			RAW_ADDONS_BASE_URL . 'assets/js/widgets/particles.js',
			[],
			$version,
			true
		);
	}
}
