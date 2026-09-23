<?php
/**
 * Post Excerpt widget.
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
 * Class PostExcerpt
 *
 * The excerpt of the current post — for a single-post template or a loop
 * item — or of a post chosen here, with an optional Read More link.
 * @see \RawAddons\Helper\PostExcerptFns for the two excerpts WordPress has and
 * where each one is shortened, and \RawAddons\Helper\PostFns for what
 * "current" means and where a link points.
 */
class PostExcerpt extends ElementorBase {

	use PostSourceTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Post Excerpt', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-post-excerpt';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-text-quote';
	}

	public function get_keywords() {
		return [ 'post excerpt', 'excerpt', 'summary', 'post', 'read more', 'single', 'theme builder', 'dynamic' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->more_section();
		$this->style_excerpt_section();
		$this->style_more_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function content_section() {
		$this->start_controls_section(
			'sec_post_excerpt',
			[
				'label' => esc_html__( 'Post Excerpt', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->post_source_controls( __( 'A page built with Elementor usually has no excerpt of its own — its layout is not post content — so write one in the post editor\'s Excerpt box.', 'raw-addons' ) );

		$this->add_control(
			'excerpt_length',
			[
				'label'       => esc_html__( 'Length (words)', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty for the length WordPress is set to use, and a hand-written excerpt in full. Any length shortens to whole words and, like WordPress, leaves plain text behind.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 200,
				'step'        => 1,
				'default'     => '',
				'placeholder' => '55',
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'excerpt_more',
			[
				'label'       => esc_html__( 'Ending', 'raw-addons' ),
				'description' => esc_html__( 'Added only when the text was actually shortened. Leading spaces are kept.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '…',
				'condition'   => [ 'excerpt_length!' => '' ],
			]
		);

		// Logical values: Elementor's generated CSS never passes through the
		// RTL build, so `left` would stay left on an RTL site.
		$this->add_responsive_control(
			'excerpt_align',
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
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-excerpt' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function more_section() {
		$this->start_controls_section(
			'sec_more_link',
			[
				'label' => esc_html__( 'Read More', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'more_link_to',
			[
				'label'   => esc_html__( 'Link', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				// An excerpt is a teaser, but a template may already carry its
				// own button, so the link is opt-in.
				'default' => 'none',
				'options' => [
					'none'   => esc_html__( 'No link', 'raw-addons' ),
					'post'   => esc_html__( 'The post', 'raw-addons' ),
					'custom' => esc_html__( 'A custom URL', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'more_link_url',
			[
				'label'         => esc_html__( 'URL', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'show_external' => true,
				'dynamic'       => [ 'active' => true ],
				'default'       => [ 'url' => '' ],
				'condition'     => [ 'more_link_to' => 'custom' ],
			]
		);

		$this->add_control(
			'more_text',
			[
				'label'       => esc_html__( 'Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Read More', 'raw-addons' ),
				'placeholder' => esc_html__( 'Read More', 'raw-addons' ),
				'condition'   => [ 'more_link_to!' => 'none' ],
			]
		);

		$this->add_control(
			'more_position',
			[
				'label'     => esc_html__( 'Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'block',
				'options'   => [
					'block'  => esc_html__( 'On its own line', 'raw-addons' ),
					'inline' => esc_html__( 'Running on from the text', 'raw-addons' ),
				],
				'condition' => [ 'more_link_to!' => 'none' ],
			]
		);

		$this->add_control(
			'more_aria_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The link is labelled with the post title for screen readers, so a page of "Read More" links still says where each one goes.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
				'condition'       => [ 'more_link_to!' => 'none' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_excerpt_section() {
		$this->start_controls_section(
			'sec_style_excerpt',
			[
				'label' => esc_html__( 'Excerpt', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'excerpt_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-excerpt .rpex-text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'excerpt_typo',
				'selector' => '{{WRAPPER}} .raw-addons-post-excerpt .rpex-text',
			]
		);

		$this->add_responsive_control(
			'paragraph_gap',
			[
				'label'       => esc_html__( 'Paragraph Spacing', 'raw-addons' ),
				'description' => esc_html__( 'A hand-written excerpt can run to more than one paragraph.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', 'em', 'rem' ],
				'range'       => [
					'px' => [ 'min' => 0, 'max' => 80 ],
					'em' => [ 'min' => 0, 'max' => 5, 'step' => 0.1 ],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-post-excerpt' => '--rpex-paragraph-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function style_more_section() {
		$this->start_controls_section(
			'sec_style_more',
			[
				'label'     => esc_html__( 'Read More', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'more_link_to!' => 'none' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'more_typo',
				'selector' => '{{WRAPPER}} .raw-addons-post-excerpt .rpex-more',
			]
		);

		// Set on the link itself: themes colour `a:link` directly, which beats
		// inheritance from the wrapper.
		$this->add_control(
			'more_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-excerpt a.rpex-more' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'more_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-excerpt a.rpex-more:hover, {{WRAPPER}} .raw-addons-post-excerpt a.rpex-more:focus-visible' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'more_speed',
			[
				'label'      => esc_html__( 'Transition Speed', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 0, 'max' => 1000, 'step' => 50 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-excerpt' => '--rpex-more-speed: {{SIZE}}ms;',
				],
			]
		);

		$this->add_responsive_control(
			'more_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 80 ],
					'em' => [ 'min' => 0, 'max' => 5, 'step' => 0.1 ],
				],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-excerpt' => '--rpex-more-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		// For display: the URL control accepts dynamic tags.
		Fns::get_template( 'elementor/post-excerpt/default', $this->get_settings_for_display() );
	}
}
