<?php
/**
 * Post Content widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\PostSourceTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostContent
 *
 * The content of the current post — for a single-post template or a loop
 * item — or of a post chosen here, rendered the way WordPress or Elementor
 * renders it. @see \RawAddons\Helper\PostContentFns for the two render paths
 * and the recursion guard, and \RawAddons\Helper\PostFns for which post.
 */
class PostContent extends ElementorBase {

	use PostSourceTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Post Content', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-post-content';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-file-text';
	}

	public function get_keywords() {
		return [ 'post content', 'content', 'post', 'page content', 'single', 'theme builder', 'dynamic', 'embed' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_text_section();
		$this->style_headings_section();
		$this->style_links_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function content_section() {
		$this->start_controls_section(
			'sec_post_content',
			[
				'label' => esc_html__( 'Post Content', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->post_source_controls( __( 'Inside the post it would show — the page you are editing, or a template — it shows placeholder text in the editor and nothing on the site.', 'raw-addons' ) );

		$this->add_control(
			'show_page_links',
			[
				'label'        => esc_html__( 'Page Links', 'raw-addons' ),
				'description'  => esc_html__( 'For a post split into pages with Page Break blocks.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		// Logical values: Elementor's generated CSS never passes through the
		// RTL build.
		$this->add_responsive_control(
			'content_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'   => [
						'title' => esc_html__( 'Start', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'  => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'end'     => [
						'title' => esc_html__( 'End', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'raw-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-content' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_text_section() {
		$this->start_controls_section(
			'sec_style_text',
			[
				'label' => esc_html__( 'Text', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'text_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-content' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'text_typo',
				'selector' => '{{WRAPPER}} .raw-addons-post-content',
			]
		);

		$this->add_responsive_control(
			'paragraph_gap',
			[
				'label'      => esc_html__( 'Paragraph Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 80 ],
					'em' => [ 'min' => 0, 'max' => 5, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-content' => '--rpco-paragraph-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_headings_section() {
		$this->start_controls_section(
			'sec_style_headings',
			[
				'label' => esc_html__( 'Headings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		// Set on the headings themselves: themes colour `h1–h6` directly, which
		// beats inheritance from the wrapper's Color.
		$this->add_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-content :is(h1, h2, h3, h4, h5, h6)' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typo',
				'selector' => '{{WRAPPER}} .raw-addons-post-content :is(h1, h2, h3, h4, h5, h6)',
			]
		);

		$this->end_controls_section();
	}

	protected function style_links_section() {
		$this->start_controls_section(
			'sec_style_links',
			[
				'label' => esc_html__( 'Links', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'links_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Text links only. Button blocks inside the content keep their own colours.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		// Button blocks are `a.wp-element-button`: a text-link colour applied
		// to them would put, say, blue text on a blue button.
		$this->add_control(
			'link_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-content a:not(.wp-element-button)' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'link_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-content a:not(.wp-element-button):hover, {{WRAPPER}} .raw-addons-post-content a:not(.wp-element-button):focus-visible' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		Fns::get_template( 'elementor/post-content/default', $this->get_settings_for_display() );
	}
}
