<?php
/**
 * Section Intro: kicker, title, text, an optional check list and buttons,
 * stacked, centred or split (text left, buttons right).
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\UiKitTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SectionIntro extends ElementorBase {

	use UiKitTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Section Intro', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-section-intro';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-text-quote';
	}

	public function get_keywords() {
		return [ 'section', 'intro', 'heading', 'kicker', 'eyebrow', 'title', 'checklist' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_content', [ 'label' => esc_html__( 'Content', 'raw-addons' ) ] );
		$this->rui_tags_control( 'tags' );
		$this->add_control( 'kicker', [ 'label' => esc_html__( 'Kicker', 'raw-addons' ), 'description' => esc_html__( 'Small label above the title.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Why us', 'raw-addons' ) ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => esc_html__( 'Everything a page needs, in one place', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'highlight', [ 'label' => esc_html__( 'Highlighted Words', 'raw-addons' ), 'description' => esc_html__( 'Words from the title shown in the accent colour.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ],
			]
		);
		$this->add_control( 'description', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'description' => esc_html__( 'Bold, italic, code and links allowed. A blank line starts a new paragraph.', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'default' => esc_html__( 'A short paragraph that tells the reader what this section is about.', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->rui_checks_control( 'checks', esc_html__( 'Check List', 'raw-addons' ), [], [ 'separator' => 'before' ] );
		$this->rui_buttons_control( 'buttons', [], [ 'separator' => 'before' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_layout', [ 'label' => esc_html__( 'Layout', 'raw-addons' ) ] );
		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'stacked',
				'options' => [
					'stacked' => esc_html__( 'Stacked', 'raw-addons' ),
					'center'  => esc_html__( 'Centred', 'raw-addons' ),
					'split'   => esc_html__( 'Split: buttons on the right', 'raw-addons' ),
				],
			]
		);
		$this->add_control(
			'size',
			[
				'label'   => esc_html__( 'Title Size', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'md',
				'options' => [
					'sm' => esc_html__( 'Small', 'raw-addons' ),
					'md' => esc_html__( 'Medium', 'raw-addons' ),
					'lg' => esc_html__( 'Large', 'raw-addons' ),
				],
			]
		);
		$this->add_responsive_control(
			'text_width',
			[
				'label'      => esc_html__( 'Text Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [ 'px' => [ 'min' => 200, 'max' => 1200 ] ],
				'selectors'  => [ '{{WRAPPER}} .rsi' => '--rsi-width: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->rui_scheme_control();
		$this->end_controls_section();

		$this->rui_colors_section();
		$this->rui_text_style_section( 'title', esc_html__( 'Title', 'raw-addons' ), '.rsi-title' );
		$this->rui_text_style_section( 'desc', esc_html__( 'Text', 'raw-addons' ), '.rsi-desc' );
		$this->rui_buttons_style_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/section-intro/default', $this->get_settings_for_display() );
	}
}
