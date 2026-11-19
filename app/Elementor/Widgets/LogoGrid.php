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
use Elementor\Repeater;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LogoGrid extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Logo Grid', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-logo-grid';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-grid-2x2';
	}

	public function get_keywords() {
		return [ 'logo', 'brand', 'grid', 'clients', 'partners', 'sponsor' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_section();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Logos', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Style', 'raw-addons' ),
				'description' => esc_html__( 'Style 9 scrolls the logos in an endless row instead of a grid.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Simple Grid', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Bordered Cells', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Card Hover', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Grayscale to Color', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Circular Frame', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Outlined Box', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Minimal Row', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Shadow Card', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Ticker Scroll', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Dark Background', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'logo',
			[
				'label'   => esc_html__( 'Logo Image', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'alt',
			[
				'label'       => esc_html__( 'Alt Text', 'raw-addons' ),
				'description' => esc_html__( 'Describes the logo for screen readers; shown as text when no image is set.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Brand', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'       => esc_html__( 'Link', 'raw-addons' ),
				'description' => esc_html__( 'Makes this logo clickable. Leave empty for no link.', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
			]
		);

		$this->add_control(
			'logos',
			[
				'label'       => esc_html__( 'Logo Items', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array_fill( 0, 6, [ 'alt' => esc_html__( 'Brand', 'raw-addons' ) ] ),
				'title_field' => '{{{ alt }}}',
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'          => esc_html__( 'Columns', 'raw-addons' ),
				'description'    => esc_html__( 'Logos per row. Not used by the Ticker Scroll style.', 'raw-addons' ),
				'type'           => Controls_Manager::NUMBER,
				'default'        => 4,
				'tablet_default' => 3,
				'mobile_default' => 2,
				'min'            => 1,
				'max'            => 8,
				'selectors'      => [
					'{{WRAPPER}} .raw-addons-logo-grid .lg-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
				],
			]
		);

		$this->add_control(
			'grayscale',
			[
				'label'        => esc_html__( 'Grayscale (hover reveals color)', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'lg-grayscale-',
			]
		);

		$this->end_controls_section();
	}

	protected function style_section() {
		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'gap',
			[
				'label'       => esc_html__( 'Gap', 'raw-addons' ),
				'description' => esc_html__( 'Space between logos. Not used by the Ticker Scroll style.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'selectors'   => [ '{{WRAPPER}} .raw-addons-logo-grid .lg-grid' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'logo_padding',
			[
				'label'      => esc_html__( 'Item Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-logo-grid .lg-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'logo_max_height',
			[
				'label'      => esc_html__( 'Logo Max Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-logo-grid .lg-item img' => 'max-height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'item_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-logo-grid .lg-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'item_border', 'selector' => '{{WRAPPER}} .raw-addons-logo-grid .lg-item' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'item_shadow', 'selector' => '{{WRAPPER}} .raw-addons-logo-grid .lg-item' ]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/logo-grid/default', $data );
	}
}
