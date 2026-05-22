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
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AdvancedGoogleMap extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Advanced Google Map', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-advanced-google-map';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-google-maps';
	}

	public function get_keywords() {
		return [ 'map', 'google', 'location', 'marker', 'embed', 'directions', 'places' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->markers_section();
		$this->style_section();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Map Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Standard', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Bordered Frame', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Shadow Card', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Rounded', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — With Info Panel', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Greyscale Filter', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Dark Map', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Satellite View', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Minimal Neon', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Full Bleed', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'api_key',
			[
				'label'       => esc_html__( 'Google Maps API Key', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
				'description' => esc_html__( 'Get your API key from Google Cloud Console.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'lat',
			[
				'label'   => esc_html__( 'Latitude', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '40.7128',
			]
		);

		$this->add_control(
			'lng',
			[
				'label'   => esc_html__( 'Longitude', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '-74.0060',
			]
		);

		$this->add_control(
			'zoom',
			[
				'label'   => esc_html__( 'Zoom Level', 'raw-addons' ),
				'type'    => Controls_Manager::SLIDER,
				'default' => [ 'size' => 13 ],
				'range'   => [ 'px' => [ 'min' => 1, 'max' => 21 ] ],
			]
		);

		$this->add_control(
			'map_type',
			[
				'label'   => esc_html__( 'Map Type', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'roadmap',
				'options' => [
					'roadmap'   => esc_html__( 'Roadmap', 'raw-addons' ),
					'satellite' => esc_html__( 'Satellite', 'raw-addons' ),
					'hybrid'    => esc_html__( 'Hybrid', 'raw-addons' ),
					'terrain'   => esc_html__( 'Terrain', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'height',
			[
				'label'      => esc_html__( 'Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'default'    => [ 'size' => 420, 'unit' => 'px' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-google-map .agm-canvas' => 'height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'disable_ui',
			[
				'label'        => esc_html__( 'Disable Default UI', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'scrollwheel',
			[
				'label'        => esc_html__( 'Scroll Wheel Zoom', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'custom_style_json',
			[
				'label'       => esc_html__( 'Custom Style JSON', 'raw-addons' ),
				'type'        => Controls_Manager::CODE,
				'language'    => 'json',
				'rows'        => 6,
				'default'     => '',
				'description' => esc_html__( 'Paste a Snazzy Maps or custom style JSON array.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function markers_section() {
		$this->start_controls_section(
			'sec_markers',
			[
				'label' => esc_html__( 'Markers', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'marker_lat',
			[
				'label'   => esc_html__( 'Latitude', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '40.7128',
			]
		);

		$repeater->add_control(
			'marker_lng',
			[
				'label'   => esc_html__( 'Longitude', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '-74.0060',
			]
		);

		$repeater->add_control(
			'marker_title',
			[
				'label'   => esc_html__( 'Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Location', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'marker_description',
			[
				'label'   => esc_html__( 'Info Window Content', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => '',
			]
		);

		$repeater->add_control(
			'marker_icon',
			[
				'label' => esc_html__( 'Custom Icon URL', 'raw-addons' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'markers',
			[
				'label'       => esc_html__( 'Markers', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'marker_lat'   => '40.7128',
						'marker_lng'   => '-74.0060',
						'marker_title' => esc_html__( 'New York City', 'raw-addons' ),
					],
				],
				'title_field' => '{{{ marker_title }}}',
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

		$this->add_control(
			'wrap_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-advanced-google-map' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'wrap_border', 'selector' => '{{WRAPPER}} .raw-addons-advanced-google-map' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'wrap_shadow', 'selector' => '{{WRAPPER}} .raw-addons-advanced-google-map' ]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/advanced-google-map/default', $data );
	}
}
