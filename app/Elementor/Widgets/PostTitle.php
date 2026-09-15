<?php
/**
 * Post Title widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\PostSourceTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostTitle
 *
 * The title of the current post — for a single-post template, a page, or a
 * loop item — or of a post chosen here. The title is core's `get_the_title()`
 * with its filters; @see \RawAddons\Helper\PostTitleFns for why, and
 * \RawAddons\Helper\PostFns for what "current" means (and refuses to guess).
 */
class PostTitle extends ElementorBase {

	use PostSourceTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Post Title', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-post-title';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-heading';
	}

	public function get_keywords() {
		return [ 'post title', 'title', 'heading', 'post', 'page title', 'single', 'theme builder', 'dynamic' ];
	}

	protected function register_controls() {
		$this->title_section();
		$this->style_title_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function title_section() {
		$this->start_controls_section(
			'sec_post_title',
			[
				'label' => esc_html__( 'Post Title', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->post_source_controls( __( 'In a header or footer template, the editor shows the template\'s own title.', 'raw-addons' ) );

		$this->add_control(
			'title_tag',
			[
				'label'     => esc_html__( 'HTML Tag', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				// One h1 per page, and on a single-post template this is it.
				'default'   => 'h1',
				'options'   => [
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'p'    => 'p',
					'div'  => 'div',
					'span' => 'span',
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'link_to',
			[
				'label'   => esc_html__( 'Link', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				// A title on its own post's page linking to itself is noise.
				'default' => 'none',
				'options' => [
					'none'   => esc_html__( 'Nothing', 'raw-addons' ),
					'post'   => esc_html__( 'The post', 'raw-addons' ),
					'custom' => esc_html__( 'A custom URL', 'raw-addons' ),
				],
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

		// Logical values: Elementor's generated CSS never passes through the
		// RTL build, so `left` would stay left on an RTL site.
		$this->add_responsive_control(
			'title_align',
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
					'{{WRAPPER}} .raw-addons-post-title' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_title_section() {
		$this->start_controls_section(
			'sec_style_title',
			[
				'label' => esc_html__( 'Title', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'selector' => '{{WRAPPER}} .raw-addons-post-title .rpti-title',
			]
		);

		// Set on the heading and the link both: themes colour `h1–h6` and
		// `a:link` directly, which beats inheritance from a wrapper.
		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-title .rpti-title, {{WRAPPER}} .raw-addons-post-title .rpti-link' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_color_hover',
			[
				'label'     => esc_html__( 'Link Hover Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-post-title a.rpti-link:hover, {{WRAPPER}} .raw-addons-post-title a.rpti-link:focus-visible' => 'color: {{VALUE}};',
				],
				'condition' => [ 'link_to!' => 'none' ],
			]
		);

		$this->add_control(
			'title_speed',
			[
				'label'      => esc_html__( 'Transition Speed', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 0, 'max' => 1000, 'step' => 50 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-post-title' => '--rpti-speed: {{SIZE}}ms;',
				],
				'condition'  => [ 'link_to!' => 'none' ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'title_stroke',
				'selector'  => '{{WRAPPER}} .raw-addons-post-title .rpti-title',
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'title_shadow',
				'selector' => '{{WRAPPER}} .raw-addons-post-title .rpti-title',
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		// For display: the URL control accepts dynamic tags.
		Fns::get_template( 'elementor/post-title/default', $this->get_settings_for_display() );
	}
}
