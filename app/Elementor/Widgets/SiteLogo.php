<?php
/**
 * Site Logo widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SiteLogo
 *
 * The site's logo for a header or footer template — the one set in Site
 * Identity (or the Site Logo block on a block theme), or an image chosen here —
 * optionally with the site title and tagline beside or below it.
 *
 * **The pro plugin's `site-logo/style-1.php` template is not this widget and
 * is not usable as a starting point**: it calls `raw_addons_site_logo()`,
 * which is defined nowhere in either plugin, so anything rendering it fatals.
 *
 * **A site logo linked home is `get_custom_logo()`, unmodified.** Only a
 * different link rebuilds the markup, in core's shape and through core's
 * filters. @see \RawAddons\Helper\SiteLogoFns for why, and for the one place
 * this departs from core.
 */
class SiteLogo extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Site Logo', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-site-logo';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-image';
	}

	public function get_keywords() {
		return [ 'logo', 'site logo', 'brand', 'branding', 'site identity', 'header', 'site title', 'tagline' ];
	}

	protected function register_controls() {
		$this->logo_section();
		$this->text_section();

		$this->style_logo_section();
		$this->style_wordmark_section();
		$this->style_text_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function logo_section() {
		$this->start_controls_section(
			'sec_logo',
			[
				'label' => esc_html__( 'Logo', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'logo_source',
			[
				'label'       => esc_html__( 'Logo Source', 'raw-addons' ),
				'description' => esc_html__( 'Use the site’s own logo, or pick a different image for this widget.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'site',
				'options'     => [
					'site'   => esc_html__( 'The site logo', 'raw-addons' ),
					'custom' => esc_html__( 'An image chosen here', 'raw-addons' ),
					'text'   => esc_html__( 'Text wordmark', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'wm_text',
			[
				'label'       => esc_html__( 'Wordmark Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( 'Site title', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to use the site title.', 'raw-addons' ),
				'dynamic'     => [ 'active' => true ],
				'condition'   => [ 'logo_source' => 'text' ],
			]
		);

		$this->add_control(
			'wm_accent',
			[
				'label'       => esc_html__( 'Accent Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'description' => esc_html__( 'Optional second part styled on its own, e.g. "." or "Sport" or a tagline.', 'raw-addons' ),
				'dynamic'     => [ 'active' => true ],
				'condition'   => [ 'logo_source' => 'text' ],
			]
		);

		$this->add_control(
			'wm_accent_position',
			[
				'label'     => esc_html__( 'Accent Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'inline',
				'options'   => [
					'inline' => esc_html__( 'Right after the text', 'raw-addons' ),
					'below'  => esc_html__( 'Below the text', 'raw-addons' ),
				],
				'condition' => [ 'logo_source' => 'text', 'wm_accent!' => '' ],
			]
		);

		$this->add_control(
			'wm_marker',
			[
				'label'     => esc_html__( 'Mark Before Text', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'none',
				'options'   => [
					'none'   => esc_html__( 'None', 'raw-addons' ),
					'square' => esc_html__( 'Square', 'raw-addons' ),
					'dot'    => esc_html__( 'Dot', 'raw-addons' ),
					'bar'    => esc_html__( 'Bar', 'raw-addons' ),
				],
				'condition' => [ 'logo_source' => 'text' ],
			]
		);

		$this->add_responsive_control(
			'wm_accent_display',
			[
				'label'     => esc_html__( 'Show Accent', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''     => esc_html__( 'Show', 'raw-addons' ),
					'none' => esc_html__( 'Hide', 'raw-addons' ),
				],
				'selectors' => [ '{{WRAPPER}} .rsl-wm-accent' => 'display: {{VALUE}};' ],
				'condition' => [ 'logo_source' => 'text', 'wm_accent!' => '' ],
			]
		);

		$this->add_control(
			'site_logo_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The logo from Appearance → Customize → Site Identity, or from the Site Logo block on a block theme. Change it there and every template using this widget follows.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
				'condition'       => [ 'logo_source' => 'site' ],
			]
		);

		$this->add_control(
			'custom_logo_image',
			[
				'label'     => esc_html__( 'Image', 'raw-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => [
					'url' => '',
					'id'  => '',
				],
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'logo_source' => 'custom' ],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'custom_logo',
				'default'   => 'full',
				// No custom dimensions: that path goes through Elementor's
				// on-the-fly resize and cannot take an alt override. A logo's
				// on-screen size is the Width control's job anyway, and the
				// srcset a registered size carries keeps it sharp.
				'exclude'   => [ 'custom' ],
				'condition' => [ 'logo_source' => 'custom' ],
			]
		);

		$this->add_control(
			'alt_text',
			[
				'label'       => esc_html__( 'Alt Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Leave empty to use the image\'s own alt text, or the site title when it has none.', 'raw-addons' ),
				'condition'   => [ 'logo_source!' => 'text' ],
			]
		);

		$this->add_control(
			'link_to',
			[
				'label'       => esc_html__( 'Link', 'raw-addons' ),
				'description' => esc_html__( 'Where visitors go when they click the logo.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'home',
				'options'     => [
					'home'   => esc_html__( 'The home page', 'raw-addons' ),
					'custom' => esc_html__( 'A custom URL', 'raw-addons' ),
					'none'   => esc_html__( 'Nothing', 'raw-addons' ),
				],
				'separator'   => 'before',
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

		$this->add_control(
			'fallback',
			[
				'label'       => esc_html__( 'When There Is No Logo', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'title',
				'options'     => [
					'title' => esc_html__( 'Show the site title', 'raw-addons' ),
					'none'  => esc_html__( 'Show nothing', 'raw-addons' ),
				],
				'description' => esc_html__( 'A header template often outlives the logo it was built with — or goes onto a site that has none yet.', 'raw-addons' ),
				'separator'   => 'before',
				'condition'   => [ 'logo_source!' => 'text' ],
			]
		);

		$this->end_controls_section();
	}

	protected function text_section() {
		$this->start_controls_section(
			'sec_text',
			[
				'label'     => esc_html__( 'Site Title & Tagline', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [ 'logo_source!' => 'text' ],
			]
		);

		$this->add_control(
			'show_title',
			[
				'label'        => esc_html__( 'Show Site Title', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'description'  => esc_html__( 'From Settings → General. Beside a linked logo it is kept out of the tab order, since the logo already is that link.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'show_tagline',
			[
				'label'        => esc_html__( 'Show Tagline', 'raw-addons' ),
				'description'  => esc_html__( 'Shows the site tagline from Settings → General.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'       => esc_html__( 'Title HTML Tag', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'p',
				// Kept in step with the whitelist in the template.
				'options'     => [
					'p'    => 'p',
					'div'  => 'div',
					'span' => 'span',
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
				],
				'description' => esc_html__( 'Also used for the title shown in place of a missing logo. A heading in a header repeats on every page, so a paragraph is the default.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'text_position',
			[
				'label'       => esc_html__( 'Position', 'raw-addons' ),
				'description' => esc_html__( 'Places the site title and tagline beside or below the logo.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'beside',
				'options'     => [
					'beside' => esc_html__( 'Beside the logo', 'raw-addons' ),
					'below'  => esc_html__( 'Below the logo', 'raw-addons' ),
				],
				'conditions'  => [
					'relation' => 'or',
					'terms'    => [
						[
							'name'     => 'show_title',
							'operator' => '===',
							'value'    => 'yes',
						],
						[
							'name'     => 'show_tagline',
							'operator' => '===',
							'value'    => 'yes',
						],
					],
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_logo_section() {
		$this->start_controls_section(
			'sec_style_logo',
			[
				'label' => esc_html__( 'Logo', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'logo_align',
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
				'default'              => 'start',
				// Logical values on both properties, so an RTL site's "start"
				// is its right without the RTL stylesheet having to flip a
				// value Elementor generated.
				'selectors_dictionary' => [
					'start'  => '--rsl-align: flex-start; --rsl-text-align: start;',
					'center' => '--rsl-align: center; --rsl-text-align: center;',
					'end'    => '--rsl-align: flex-end; --rsl-text-align: end;',
				],
				'selectors'            => [
					'{{WRAPPER}} .raw-addons-site-logo' => '{{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'logo_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range'      => [
					'px' => [ 'min' => 10, 'max' => 600 ],
					'%'  => [ 'min' => 1, 'max' => 100 ],
					'vw' => [ 'min' => 1, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-site-logo' => '--rsl-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'logo_max_height',
			[
				'label'       => esc_html__( 'Max Height', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [ 'px' => [ 'min' => 10, 'max' => 300 ] ],
				'description' => esc_html__( 'Useful for a header row of fixed height: the logo shrinks to fit and keeps its proportions.', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-site-logo' => '--rsl-max-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'logo_gap',
			[
				'label'      => esc_html__( 'Space To Text', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-site-logo' => '--rsl-gap: {{SIZE}}{{UNIT}};',
				],
				'conditions' => [
					'relation' => 'or',
					'terms'    => [
						[
							'name'     => 'show_title',
							'operator' => '===',
							'value'    => 'yes',
						],
						[
							'name'     => 'show_tagline',
							'operator' => '===',
							'value'    => 'yes',
						],
					],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'logo_border',
				'selector'  => '{{WRAPPER}} .raw-addons-site-logo .rsl-logo img',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'logo_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-site-logo .rsl-logo img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'logo_state_tabs', [ 'separator' => 'before' ] );

		$this->start_controls_tab(
			'logo_tab_normal',
			[ 'label' => esc_html__( 'Normal', 'raw-addons' ) ]
		);

		$this->add_control(
			'logo_opacity',
			[
				'label'     => esc_html__( 'Opacity', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0.1, 'max' => 1, 'step' => 0.05 ] ],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-site-logo' => '--rsl-opacity: {{SIZE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'logo_filters',
				'selector' => '{{WRAPPER}} .raw-addons-site-logo .rsl-logo img',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'logo_tab_hover',
			[ 'label' => esc_html__( 'Hover', 'raw-addons' ) ]
		);

		$this->add_control(
			'logo_opacity_hover',
			[
				'label'     => esc_html__( 'Opacity', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0.1, 'max' => 1, 'step' => 0.05 ] ],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-site-logo' => '--rsl-opacity-hover: {{SIZE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'logo_filters_hover',
				'selector' => '{{WRAPPER}} .raw-addons-site-logo:hover .rsl-logo img',
			]
		);

		$this->add_control(
			'logo_speed',
			[
				'label'       => esc_html__( 'Transition Speed', 'raw-addons' ),
				'description' => esc_html__( 'How long the hover opacity and filter changes take to animate.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'ms' ],
				'range'       => [ 'ms' => [ 'min' => 0, 'max' => 1000, 'step' => 50 ] ],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-site-logo' => '--rsl-speed: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_wordmark_section() {
		$this->start_controls_section(
			'sec_style_wm',
			[
				'label'     => esc_html__( 'Wordmark', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'logo_source' => 'text' ],
			]
		);

		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'wm_typo', 'selector' => '{{WRAPPER}} .rsl-wm' ] );
		$this->add_control( 'wm_color', [ 'label' => esc_html__( 'Color', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsl-wm, {{WRAPPER}} .rsl-wm-link' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'wm_color_hover', [ 'label' => esc_html__( 'Hover Color', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} a.rsl-wm-link:hover .rsl-wm-text' => 'color: {{VALUE}};' ] ] );

		$this->add_control( 'wm_accent_heading', [ 'label' => esc_html__( 'Accent', 'raw-addons' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'condition' => [ 'wm_accent!' => '' ] ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'wm_accent_typo', 'selector' => '{{WRAPPER}} .rsl-wm-accent', 'condition' => [ 'wm_accent!' => '' ] ] );
		$this->add_control( 'wm_accent_color', [ 'label' => esc_html__( 'Color', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsl-wm-accent' => 'color: {{VALUE}};' ], 'condition' => [ 'wm_accent!' => '' ] ] );
		$this->add_control( 'wm_accent_bg', [ 'label' => esc_html__( 'Background', 'raw-addons' ), 'description' => esc_html__( 'Turns the accent into a badge.', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsl-wm-accent' => 'background-color: {{VALUE}};' ], 'condition' => [ 'wm_accent!' => '' ] ] );
		$this->add_responsive_control(
			'wm_accent_pad',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .rsl-wm-accent' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				'condition'  => [ 'wm_accent!' => '' ],
			]
		);
		$this->add_control(
			'wm_accent_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 20 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsl-wm-accent' => 'border-radius: {{SIZE}}{{UNIT}};' ],
				'condition'  => [ 'wm_accent!' => '' ],
			]
		);
		$this->add_control(
			'wm_accent_slant',
			[
				'label'        => esc_html__( 'Slanted', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'selectors'    => [ '{{WRAPPER}} .rsl-wm-accent' => 'transform: skewX(-12deg);' ],
				'condition'    => [ 'wm_accent!' => '' ],
			]
		);
		$this->add_control(
			'wm_valign',
			[
				'label'     => esc_html__( 'Vertical Align', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''       => esc_html__( 'Baseline', 'raw-addons' ),
					'center' => esc_html__( 'Middle', 'raw-addons' ),
				],
				'selectors' => [ '{{WRAPPER}} .rsl-wm' => '--rsl-wm-valign: {{VALUE}};' ],
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'wm_accent_gap',
			[
				'label'      => esc_html__( 'Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsl-wm' => '--rsl-wm-gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control( 'wm_mk_heading', [ 'label' => esc_html__( 'Mark', 'raw-addons' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'condition' => [ 'wm_marker!' => 'none' ] ] );
		$this->add_control( 'wm_mk_color', [ 'label' => esc_html__( 'Color', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsl-wm-mk' => 'background-color: {{VALUE}};' ], 'condition' => [ 'wm_marker!' => 'none' ] ] );
		foreach ( [ 'w' => esc_html__( 'Width', 'raw-addons' ), 'h' => esc_html__( 'Height', 'raw-addons' ) ] as $k => $label ) {
			$this->add_responsive_control(
				'wm_mk_' . $k,
				[
					'label'      => $label,
					'type'       => Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 2, 'max' => 40 ] ],
					'selectors'  => [ '{{WRAPPER}} .rsl-wm' => '--rsl-wm-mk-' . $k . ': {{SIZE}}{{UNIT}};' ],
					'condition'  => [ 'wm_marker!' => 'none' ],
				]
			);
		}
		$this->add_control( 'wm_mk_ring', [ 'label' => esc_html__( 'Ring Colour', 'raw-addons' ), 'description' => esc_html__( 'Optional soft ring around the mark.', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rsl-wm-mk' => 'box-shadow: 0 0 0 4px {{VALUE}};' ], 'condition' => [ 'wm_marker!' => 'none' ] ] );

		$this->end_controls_section();
	}

	protected function style_text_section() {
		$this->start_controls_section(
			'sec_style_text',
			[
				'label' => esc_html__( 'Site Title & Tagline', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_heading',
			[
				'label' => esc_html__( 'Site Title', 'raw-addons' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'selector' => '{{WRAPPER}} .raw-addons-site-logo .rsl-title',
			]
		);

		// Set on the link as well as the heading: themes colour `a:link` and
		// `h1–h6` directly, at a specificity that beats inheritance from a
		// wrapper. Elementor's generated rule is specific and late enough.
		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-site-logo .rsl-title, {{WRAPPER}} .raw-addons-site-logo .rsl-title-link' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-site-logo a.rsl-title-link:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'tagline_heading',
			[
				'label'     => esc_html__( 'Tagline', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'tagline_typo',
				'selector' => '{{WRAPPER}} .raw-addons-site-logo .rsl-tagline',
			]
		);

		$this->add_control(
			'tagline_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-site-logo .rsl-tagline' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'tagline_gap',
			[
				'label'      => esc_html__( 'Space Above', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-site-logo' => '--rsl-tagline-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		// For display: the URL and image controls accept dynamic tags.
		Fns::get_template( 'elementor/site-logo/default', $this->get_settings_for_display() );
	}
}
