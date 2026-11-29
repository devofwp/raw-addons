<?php
/**
 * Hero Banner: page hero with breadcrumbs, a pill link, an icon tile, tags,
 * a highlighted title, text, buttons, a proof list and a tip line.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\UiKitTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HeroBanner extends ElementorBase {

	use UiKitTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Hero Banner', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-hero-banner';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-panel-top';
	}

	public function get_keywords() {
		return [ 'hero', 'banner', 'header', 'title', 'intro', 'breadcrumbs', 'landing' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_top', [ 'label' => esc_html__( 'Above The Title', 'raw-addons' ) ] );

		$crumb = new Repeater();
		$crumb->add_control( 'label', [ 'label' => esc_html__( 'Label', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Home', 'raw-addons' ) ] );
		$crumb->add_control( 'link', [ 'label' => esc_html__( 'Link', 'raw-addons' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$this->add_control(
			'breadcrumbs',
			[
				'label'       => esc_html__( 'Breadcrumbs', 'raw-addons' ),
				'description' => esc_html__( 'Optional trail above everything else. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $crumb->get_controls(),
				'default'     => [],
				'title_field' => '{{{ label }}}',
			]
		);

		$this->add_control( 'pill_badge', [ 'label' => esc_html__( 'Pill Badge', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'New', 'raw-addons' ), 'separator' => 'before' ] );
		$this->add_control( 'pill_text', [ 'label' => esc_html__( 'Pill Text', 'raw-addons' ), 'description' => esc_html__( 'A short announcement in a rounded pill. Leave empty to hide it.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => esc_html__( 'Version 2 is here, see what changed', 'raw-addons' ) ] );
		$this->add_control( 'pill_link', [ 'label' => esc_html__( 'Pill Link', 'raw-addons' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'condition' => [ 'pill_text!' => '' ] ] );

		$this->add_control(
			'icon',
			[
				'label'       => esc_html__( 'Icon Tile', 'raw-addons' ),
				'description' => esc_html__( 'A large icon in a coloured tile beside or above the title.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'separator'   => 'before',
			]
		);
		$this->add_control(
			'icon_position',
			[
				'label'     => esc_html__( 'Icon Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'left',
				'options'   => [
					'left' => esc_html__( 'Beside the text', 'raw-addons' ),
					'top'  => esc_html__( 'Above the text', 'raw-addons' ),
				],
				'condition' => [ 'icon[value]!' => '' ],
			]
		);

		$tag = new Repeater();
		$tag->add_control( 'text', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Tag', 'raw-addons' ) ] );
		$tag->add_control(
			'type',
			[
				'label'   => esc_html__( 'Look', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'chip',
				'options' => [
					'chip' => esc_html__( 'Chip', 'raw-addons' ),
					'free' => esc_html__( 'Free badge', 'raw-addons' ),
					'pro'  => esc_html__( 'Pro badge', 'raw-addons' ),
				],
			]
		);
		$this->add_control(
			'tags',
			[
				'label'       => esc_html__( 'Tags', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $tag->get_controls(),
				'default'     => [],
				'title_field' => '{{{ text }}}',
				'separator'   => 'before',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'sec_content', [ 'label' => esc_html__( 'Title & Text', 'raw-addons' ) ] );
		$this->add_control( 'kicker', [ 'label' => esc_html__( 'Kicker', 'raw-addons' ), 'description' => esc_html__( 'Small label above the title.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => esc_html__( 'Build pages that look finished on day one', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'highlight', [ 'label' => esc_html__( 'Highlighted Words', 'raw-addons' ), 'description' => esc_html__( 'Words from the title to colour, exactly as they appear in it.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'finished', 'raw-addons' ) ] );
		$this->add_control(
			'highlight_style',
			[
				'label'   => esc_html__( 'Highlight Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'gradient',
				'options' => [
					'gradient'  => esc_html__( 'Gradient', 'raw-addons' ),
					'accent'    => esc_html__( 'Accent colour', 'raw-addons' ),
					'underline' => esc_html__( 'Marker underline', 'raw-addons' ),
				],
			]
		);
		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ],
			]
		);
		$this->add_control(
			'size',
			[
				'label'   => esc_html__( 'Title Size', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'lg',
				'options' => [
					'md' => esc_html__( 'Medium', 'raw-addons' ),
					'lg' => esc_html__( 'Large', 'raw-addons' ),
					'xl' => esc_html__( 'Extra large', 'raw-addons' ),
				],
			]
		);
		$this->add_control( 'description', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'default' => esc_html__( 'Ready-made sections for every part of the page. Pick one, change the words, publish.', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->rui_buttons_control(
			'buttons',
			[
				[ 'text' => esc_html__( 'Get started', 'raw-addons' ), 'style' => 'accent', 'link' => [ 'url' => '#' ] ],
				[ 'text' => esc_html__( 'Learn more', 'raw-addons' ), 'style' => 'ghost', 'link' => [ 'url' => '#' ] ],
			],
			[ 'separator' => 'before' ]
		);
		$this->rui_checks_control(
			'proof',
			esc_html__( 'Proof Points', 'raw-addons' ),
			[],
			[ 'description' => esc_html__( 'Short ticked lines in a row under the buttons.', 'raw-addons' ), 'separator' => 'before' ]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'sec_tip', [ 'label' => esc_html__( 'Tip Line', 'raw-addons' ) ] );
		$this->add_control( 'tip_icon', [ 'label' => esc_html__( 'Icon', 'raw-addons' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'lucide lucide-lightbulb', 'library' => 'lucide-icons' ] ] );
		$this->add_control( 'tip_text', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'description' => esc_html__( 'A boxed hint at the bottom. Bold, italic and links allowed. Leave empty to hide it.', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_layout', [ 'label' => esc_html__( 'Layout', 'raw-addons' ) ] );
		$this->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Alignment', 'raw-addons' ),
				'type'    => Controls_Manager::CHOOSE,
				'default' => 'left',
				'options' => [
					'left'   => [ 'title' => esc_html__( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
				],
				'selectors_dictionary' => [
					'left'   => '--rhb-align: flex-start; --rhb-text: left; --rhb-mx: 0;',
					'center' => '--rhb-align: center; --rhb-text: center; --rhb-mx: auto;',
				],
				'selectors' => [ '{{WRAPPER}} .rhb' => '{{VALUE}}' ],
			]
		);
		$this->rui_scheme_control(); // light: the banner draws no background of its own, so dark text suits most pages
		$this->end_controls_section();

		$this->rui_colors_section();
		$this->rui_text_style_section( 'title', esc_html__( 'Title', 'raw-addons' ), '.rhb-title' );
		$this->rui_text_style_section( 'desc', esc_html__( 'Text', 'raw-addons' ), '.rhb-desc' );

		$this->start_controls_section( 'sec_style_icon', [ 'label' => esc_html__( 'Icon Tile', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => [ 'icon[value]!' => '' ] ] );
		$this->add_control( 'icon_bg', [ 'label' => esc_html__( 'Tile Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rhb' => '--rhb-icon: {{VALUE}};' ] ] );
		$this->add_responsive_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Tile Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 40, 'max' => 200 ] ],
				'selectors'  => [ '{{WRAPPER}} .rhb' => '--rhb-icon-size: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();

		$this->rui_buttons_style_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/hero-banner/default', $this->get_settings_for_display() );
	}
}
