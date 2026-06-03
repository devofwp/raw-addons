<?php
/**
 * Manages per-widget CSS: merges enabled widgets' CSS into a single file
 * stored in wp-uploads, falls back to individual file enqueuing when the
 * merged file is absent or uploads are not writable.
 *
 * Build step:  npm run build:widgets
 *   Compiles src/sass/blocks/_*.scss → assets/css/widgets/{slug}.css (+rtl)
 *
 * Pro plugins can extend via two filters:
 *   raw_addons_widget_css_map      – add WidgetName => 'css-slug' entries
 *   raw_addons_widget_setting_map  – add WidgetName => 'option_key' entries
 *   raw_addons_widget_css_paths    – override slug => absolute-file-path
 *
 * @package RawAddons
 */

namespace RawAddons\Managers;

use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CssManager {

	use SingletonTraits;

	/** Option key that stores the md5 hash of the last-merged widget list. */
	const HASH_OPTION = 'raw_addons_widgets_css_hash';

	/** Sub-directory name inside wp-uploads. */
	const UPLOAD_SUBDIR = 'raw-addons';

	/** Merged CSS filename. */
	const MERGED_FILENAME = 'widgets.css';

	// -------------------------------------------------------------------------
	// Static config maps
	// -------------------------------------------------------------------------

	/**
	 * Maps Elementor widget class name → CSS slug (filename without extension).
	 * Slugs correspond to files in assets/css/widgets/{slug}.css compiled by
	 * the `npm run build:widgets` script.
	 *
	 * Filterable so the pro plugin can append its own widget → slug pairs.
	 */
	private static function widget_css_map(): array {
		return (array) apply_filters( 'raw_addons_widget_css_map', [
			'SectionTitle'            => 'section-title',
			'Button'                  => 'button',
			'Slider'                  => 'slider',
			'Marquee'                 => 'marquee',
			'InfoBox'                 => 'info-box',
			'PricingTable'            => 'pricing-table',
			'Testimonial'             => 'testimonial',
			'PostGrid'                => 'post-grid',
			'ModernPostGrid'          => 'modern-post-grid',
			'CategoryBlock'           => 'category-block',
			'VideoIcon'               => 'video-icon',
			'Video'                   => 'video',
			'AjaxSearch'              => 'ajax-search',
			'Download'                => 'download',
			'NewsTicker'              => 'newsticker',
			'Team'                    => 'team',
			'SkillBars'               => 'skill-bars',
			'AdvancedHeading'         => 'advanced-heading',
			'ImageAccordion'          => 'image-accordion',
			'ImageGrid'               => 'image-grid',
			'Card'                    => 'card',
			'FlipBox'                 => 'flip-box',
			'HotSpot'                 => 'hot-spot',
			'GradientHeading'         => 'gradient-heading',
			'HoverBox'                => 'hover-box',
			'OffCanvas'               => 'off-canvas',
			'OnePageNav'              => 'one-page-nav',
			'Countdown'               => 'countdown',
			'AdvancedAccordion'       => 'advanced-accordion',
			'AdvancedTab'             => 'advanced-tab',
			'LightBox'                => 'light-box',
			'DualButton'              => 'dual-button',
			'FeatureList'             => 'feature-list',
			'ListGroup'               => 'list-group',
			'Timeline'                => 'timeline',
			'Breadcrumbs'             => 'breadcrumbs',
			'Review'                  => 'review',
			'StepFlow'                => 'step-flow',
			'LogoGrid'                => 'logo-grid',
			'TableOfContent'          => 'table-of-content',
			'DataTable'               => 'data-table',
			'SourceCode'              => 'source-code',
			'PDFViewer'               => 'pdf-viewer',
			'AgeGate'                 => 'age-gate',
			'Calendly'                => 'calendly',
			'AdvancedGoogleMap'       => 'advanced-google-map',
			'AnimatedLink'            => 'animated-link',
			'CreativeButton'          => 'creative-button',
			'SuperButton'             => 'super-button',
			'TitleTips'               => 'title-tips',
			'FunFactor'               => 'fun-factor',
			'TextScroll'              => 'text-scroll',
			'ScrollingImage'          => 'scrolling-image',
			'ImageHoverEffect'        => 'image-hover-effect',
			'ImageSwap'               => 'image-swap',
			'PhotoStack'              => 'photo-stack',
			'SingleImageScroll'       => 'single-image-scroll',
			'ImageStackGroup'         => 'image-stack-group',
			'JustifiedGrid'           => 'justified-grid',
			'MetroGrid'               => 'metro-grid',
			'LoopTab'                 => 'loop-tab',
			'MultiScroll'             => 'multi-scroll',
			'ScrollTabs'              => 'scroll-tabs',
			'ScrollSequence'          => 'scroll-sequence',
			'LordIcon'                => 'lord-icon',
			'ImageCarousel'           => 'image-carousel',
			'TeamCarousel'            => 'team-carousel',
			'TestimonialCarousel'     => 'testimonial-carousel',
			'AdvancedSlider'          => 'advanced-slider',
			'CreativeSlider'          => 'creative-slider',
			'RemoteCarousel'          => 'remote-carousel',
			'PromoBox'                => 'promo-box',
			'ComparisonTable'         => 'comparison-table',
			'PriceMenu'               => 'price-menu',
			'AdvancedPricingTable'    => 'advanced-pricing-table',
			'PricingTablePro'         => 'pricing-table-pro',
			'AdvancedComparisonTable' => 'advanced-comparison-table',
			'BarChart'                => 'bar-chart',
			'LineChart'               => 'line-chart',
			'PieDoughnutChart'        => 'pie-doughnut-chart',
			'PolarAreaChart'          => 'polar-area-chart',
			'RadarChart'              => 'radar-chart',
			'SocialIcon'              => 'social-icon',
			'SocialShare'             => 'social-share',
			'InstagramFeed'           => 'instagram-feed',
			'TwitterXFeed'            => 'twitter-x-feed',
			'FacebookFeed'            => 'facebook-feed',
			'TwitterCarousel'         => 'twitter-carousel',
		] );
	}

	/**
	 * Maps Elementor widget class name → settings option key.
	 * Mirrors the map in ElementorController::filter_disabled_widgets().
	 * Filterable so the pro plugin can add its own toggleable widgets.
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

	private function get_merged_rtl_path(): string {
		return str_replace( '.css', '-rtl.css', $this->get_merged_path() );
	}

	private function get_merged_rtl_url(): string {
		return str_replace( '.css', '-rtl.css', $this->get_merged_url() );
	}

	// -------------------------------------------------------------------------
	// Enabled-widget logic
	// -------------------------------------------------------------------------

	/**
	 * Returns CSS slugs for all widgets that are currently enabled.
	 * Skips any slug whose compiled CSS file does not exist on disk.
	 *
	 * @return string[]
	 */
	public function get_enabled_slugs(): array {
		$settings    = get_option( 'raw_addons_settings', [] );
		$css_map     = self::widget_css_map();
		$setting_map = self::widget_setting_map();
		$slugs       = [];

		foreach ( $css_map as $widget => $slug ) {
			if ( ! file_exists( $this->css_file_path( $slug ) ) ) {
				continue;
			}

			if ( ! isset( $setting_map[ $widget ] ) ) {
				$slugs[] = $slug;
				continue;
			}

			$key = $setting_map[ $widget ];

			if ( ! isset( $settings[ $key ] ) || ! empty( $settings[ $key ] ) ) {
				$slugs[] = $slug;
			}
		}

		return $slugs;
	}

	/**
	 * Absolute path to a widget's compiled CSS file.
	 * Filterable via `raw_addons_widget_css_paths` so pro/third-party plugins
	 * can point to CSS files in their own directories.
	 */
	private function css_file_path( string $slug ): string {
		$overrides = (array) apply_filters( 'raw_addons_widget_css_paths', [] );
		if ( isset( $overrides[ $slug ] ) ) {
			return $overrides[ $slug ];
		}
		return RAW_ADDONS_BASE_DIR . "assets/css/widgets/{$slug}.css";
	}

	private function css_file_url( string $slug ): string {
		$path_overrides = (array) apply_filters( 'raw_addons_widget_css_paths', [] );
		if ( isset( $path_overrides[ $slug ] ) ) {
			$url_overrides = (array) apply_filters( 'raw_addons_widget_css_urls', [] );
			return $url_overrides[ $slug ] ?? '';
		}
		return RAW_ADDONS_BASE_URL . "assets/css/widgets/{$slug}.css";
	}

	// -------------------------------------------------------------------------
	// Merged-file management
	// -------------------------------------------------------------------------

	/**
	 * Writes the merged CSS (and RTL variant) to the uploads directory.
	 * Returns true on success, false when the directory is not writable.
	 */
	public function generate_merged_css(): bool {
		$dir = $this->get_upload_dir()['path'];

		if ( ! wp_mkdir_p( $dir ) ) {
			return false;
		}

		$slugs   = $this->get_enabled_slugs();
		$css     = '';
		$rtl_css = '';

		foreach ( $slugs as $slug ) {
			$ltr_file = $this->css_file_path( $slug );
			$rtl_file = str_replace( '.css', '-rtl.css', $ltr_file );

			if ( file_exists( $ltr_file ) ) {
				$css .= file_get_contents( $ltr_file ); // phpcs:ignore
			}
			if ( file_exists( $rtl_file ) ) {
				$rtl_css .= file_get_contents( $rtl_file ); // phpcs:ignore
			}
		}

		$written = file_put_contents( $this->get_merged_path(), $css ); // phpcs:ignore
		file_put_contents( $this->get_merged_rtl_path(), $rtl_css ); // phpcs:ignore

		if ( false !== $written ) {
			$hash = md5( implode( ',', $slugs ) );
			update_option( self::HASH_OPTION, $hash, false );
		}

		return false !== $written;
	}

	/**
	 * Deletes any existing merged files then rebuilds them.
	 * Called whenever settings are saved.
	 */
	public function regenerate(): void {
		foreach ( [ $this->get_merged_path(), $this->get_merged_rtl_path() ] as $f ) {
			if ( file_exists( $f ) ) {
				@unlink( $f ); // phpcs:ignore
			}
		}
		$this->generate_merged_css();
	}

	// -------------------------------------------------------------------------
	// Enqueue
	// -------------------------------------------------------------------------

	/**
	 * Enqueues widget CSS on the frontend and inside the Elementor preview.
	 *
	 * Priority:
	 *  1. SCRIPT_DEBUG=true  → individual files (developer workflow).
	 *  2. Merged file exists  → single merged file (+ RTL variant).
	 *  3. Fallback            → individual files one by one.
	 */
	public function enqueue(): void {
		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			$this->enqueue_individual();
			return;
		}

		if ( file_exists( $this->get_merged_path() ) ) {
			$version = get_option( self::HASH_OPTION, RAW_ADDONS_VERSION );

			wp_enqueue_style( 'raw-addons-widgets', $this->get_merged_url(), [], $version );

			if ( is_rtl() && file_exists( $this->get_merged_rtl_path() ) ) {
				wp_enqueue_style(
					'raw-addons-widgets-rtl',
					$this->get_merged_rtl_url(),
					[ 'raw-addons-widgets' ],
					$version
				);
			}

			return;
		}

		// Merged file absent: attempt to generate once, then enqueue whatever exists.
		if ( $this->generate_merged_css() && file_exists( $this->get_merged_path() ) ) {
			$this->enqueue();
			return;
		}

		$this->enqueue_individual();
	}

	/**
	 * Enqueues each enabled widget's CSS file separately.
	 * Used as fallback when uploads directory is not writable.
	 */
	private function enqueue_individual(): void {
		$version = defined( 'WP_DEBUG' ) && WP_DEBUG ? time() : RAW_ADDONS_VERSION;

		foreach ( $this->get_enabled_slugs() as $slug ) {
			$url = $this->css_file_url( $slug );
			if ( ! $url ) {
				continue;
			}

			wp_enqueue_style( "raw-addons-widget-{$slug}", $url, [], $version );

			if ( is_rtl() ) {
				$rtl_ltr_path = str_replace( '.css', '-rtl.css', $this->css_file_path( $slug ) );
				$rtl_url      = str_replace( '.css', '-rtl.css', $url );
				if ( file_exists( $rtl_ltr_path ) ) {
					wp_enqueue_style(
						"raw-addons-widget-{$slug}-rtl",
						$rtl_url,
						[ "raw-addons-widget-{$slug}" ],
						$version
					);
				}
			}
		}
	}
}
