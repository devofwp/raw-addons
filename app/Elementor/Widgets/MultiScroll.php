<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MultiScroll extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Multi Scroll', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-multi-scroll';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-v-align-stretch';
	}

	public function get_keywords() {
		return [ 'multi', 'scroll', 'split', 'parallax', 'panel', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Multi Scroll', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Classic Split 50/50', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Fixed Left, Scroll Right', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Opposite Directions', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Speed Difference', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Fade + Depth', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Image Gallery + Text', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Top / Bottom Split', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Three Columns', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Zoom vs Slide', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Rotating Panel', 'raw-addons' ),
				],
			]
		);

		// Left / Panel A items
		$left_rep = new Repeater();

		$left_rep->add_control(
			'content_type',
			[
				'label'   => esc_html__( 'Content Type', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'text',
				'options' => [
					'text'  => esc_html__( 'Text', 'raw-addons' ),
					'image' => esc_html__( 'Image', 'raw-addons' ),
				],
			]
		);

		$left_rep->add_control(
			'title',
			[
				'label'     => esc_html__( 'Title', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Panel Title', 'raw-addons' ),
				'condition' => [ 'content_type' => 'text' ],
			]
		);

		$left_rep->add_control(
			'content',
			[
				'label'     => esc_html__( 'Content', 'raw-addons' ),
				'type'      => Controls_Manager::WYSIWYG,
				'condition' => [ 'content_type' => 'text' ],
			]
		);

		$left_rep->add_control(
			'image',
			[
				'label'     => esc_html__( 'Image', 'raw-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
				'condition' => [ 'content_type' => 'image' ],
			]
		);

		$left_rep->add_control(
			'bg_color',
			[
				'label'   => esc_html__( 'Background Color', 'raw-addons' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#f8fafc',
			]
		);

		$this->add_control(
			'left_items',
			[
				'label'       => esc_html__( 'Left Panel Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $left_rep->get_controls(),
				'default'     => [
					[ 'title' => esc_html__( 'Left Item 1', 'raw-addons' ), 'content' => esc_html__( 'Content for the left panel first section.', 'raw-addons' ), 'bg_color' => '#f8fafc' ],
					[ 'title' => esc_html__( 'Left Item 2', 'raw-addons' ), 'content' => esc_html__( 'Content for the left panel second section.', 'raw-addons' ), 'bg_color' => '#eff6ff' ],
				],
				'title_field' => '{{{ title || "Item" }}}',
			]
		);

		// Right / Panel B items
		$right_rep = new Repeater();

		$right_rep->add_control(
			'content_type',
			[
				'label'   => esc_html__( 'Content Type', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'image',
				'options' => [
					'text'  => esc_html__( 'Text', 'raw-addons' ),
					'image' => esc_html__( 'Image', 'raw-addons' ),
				],
			]
		);

		$right_rep->add_control(
			'title',
			[
				'label'     => esc_html__( 'Title', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'condition' => [ 'content_type' => 'text' ],
			]
		);

		$right_rep->add_control(
			'content',
			[
				'label'     => esc_html__( 'Content', 'raw-addons' ),
				'type'      => Controls_Manager::WYSIWYG,
				'condition' => [ 'content_type' => 'text' ],
			]
		);

		$right_rep->add_control(
			'image',
			[
				'label'     => esc_html__( 'Image', 'raw-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
				'condition' => [ 'content_type' => 'image' ],
			]
		);

		$right_rep->add_control(
			'bg_color',
			[
				'label'   => esc_html__( 'Background Color', 'raw-addons' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#1e293b',
			]
		);

		$this->add_control(
			'right_items',
			[
				'label'       => esc_html__( 'Right Panel Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $right_rep->get_controls(),
				'default'     => [
					[ 'content_type' => 'image', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ], 'bg_color' => '#1e293b' ],
					[ 'content_type' => 'image', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ], 'bg_color' => '#0f172a' ],
				],
				'title_field' => esc_html__( 'Item', 'raw-addons' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_settings',
			[
				'label' => esc_html__( 'Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'panel_height',
			[
				'label'      => esc_html__( 'Section Height (vh)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => [ 'px' => [ 'min' => 40, 'max' => 100 ] ],
				'default'    => [ 'size' => 100 ],
				'selectors'  => [ '{{WRAPPER}} .ms-section' => 'height: {{SIZE}}vh;' ],
			]
		);

		$this->add_control(
			'left_width',
			[
				'label'      => esc_html__( 'Left Panel Width (%)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => [ 'px' => [ 'min' => 20, 'max' => 80 ] ],
				'default'    => [ 'size' => 50 ],
				'selectors'  => [
					'{{WRAPPER}} .ms-panel-left'  => 'width: {{SIZE}}%;',
					'{{WRAPPER}} .ms-panel-right' => 'width: calc(100% - {{SIZE}}%);',
				],
				'condition'  => [ 'layout!' => [ 'layout-7', 'layout-8' ] ],
			]
		);

		$this->add_control(
			'speed_left',
			[
				'label'     => esc_html__( 'Left Parallax Speed (0.1–2)', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 10, 'max' => 200 ] ],
				'default'   => [ 'size' => 60 ],
				'condition' => [ 'layout' => [ 'layout-4', 'layout-3' ] ],
			]
		);

		$this->add_control(
			'speed_right',
			[
				'label'     => esc_html__( 'Right Parallax Speed (0.1–2)', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 10, 'max' => 200 ] ],
				'default'   => [ 'size' => 100 ],
				'condition' => [ 'layout' => [ 'layout-4', 'layout-3' ] ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Text Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'selector' => '{{WRAPPER}} .ms-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .ms-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/multi-scroll/default', $settings );
	}
}
