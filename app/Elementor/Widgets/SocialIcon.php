<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SocialIcon extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Social Icon', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-social-icon';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-globe';
	}

	public function get_keywords() {
		return [ 'social', 'icon', 'share', 'facebook', 'twitter', 'instagram', 'raw' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 'sec_content', [
			'label' => esc_html__( 'Social Icons', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'layout', [
			'label'       => esc_html__( 'Style', 'raw-addons' ),
			'description' => esc_html__( 'Changes the icon shape and colours; Styles 5, 7 and 8 show labels.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'layout-1',
			'options'     => [
				'layout-1'  => esc_html__( 'Style 1 — Circle Row', 'raw-addons' ),
				'layout-2'  => esc_html__( 'Style 2 — Rounded Square', 'raw-addons' ),
				'layout-3'  => esc_html__( 'Style 3 — Outlined Circle', 'raw-addons' ),
				'layout-4'  => esc_html__( 'Style 4 — Brand Colors', 'raw-addons' ),
				'layout-5'  => esc_html__( 'Style 5 — Dark Pill', 'raw-addons' ),
				'layout-6'  => esc_html__( 'Style 6 — Icon Only Minimal', 'raw-addons' ),
				'layout-7'  => esc_html__( 'Style 7 — Icon + Label Row', 'raw-addons' ),
				'layout-8'  => esc_html__( 'Style 8 — Icon + Label Stack', 'raw-addons' ),
				'layout-9'  => esc_html__( 'Style 9 — Floating Card', 'raw-addons' ),
				'layout-10' => esc_html__( 'Style 10 — Glassmorphism', 'raw-addons' ),
			],
		] );

		$this->add_responsive_control( 'alignment', [
			'label'     => esc_html__( 'Alignment', 'raw-addons' ),
			'type'      => Controls_Manager::CHOOSE,
			'options'   => [
				'flex-start' => [ 'title' => esc_html__( 'Left', 'raw-addons' ),   'icon' => 'eicon-text-align-left' ],
				'center'     => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
				'flex-end'   => [ 'title' => esc_html__( 'Right', 'raw-addons' ),  'icon' => 'eicon-text-align-right' ],
			],
			'default'   => 'center',
			'selectors' => [ '{{WRAPPER}} .si-list' => 'justify-content: {{VALUE}};' ],
		] );

		$this->add_control( 'icon_size', [
			'label'       => esc_html__( 'Icon Size', 'raw-addons' ),
			'description' => esc_html__( 'Preset size for every icon in the list.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'md',
			'options'     => [
				'sm' => esc_html__( 'Small', 'raw-addons' ),
				'md' => esc_html__( 'Medium', 'raw-addons' ),
				'lg' => esc_html__( 'Large', 'raw-addons' ),
				'xl' => esc_html__( 'X-Large', 'raw-addons' ),
			],
		] );

		$this->add_responsive_control( 'icon_gap', [
			'label'     => esc_html__( 'Gap', 'raw-addons' ),
			'type'      => Controls_Manager::SLIDER,
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 48 ] ],
			'default'   => [ 'px' => 12, 'size' => 12 ],
			'selectors' => [ '{{WRAPPER}} .si-list' => 'gap: {{SIZE}}{{UNIT}};' ],
		] );

		$rep = new Repeater();

		$rep->add_control( 'icon', [
			'label'   => esc_html__( 'Icon', 'raw-addons' ),
			'type'    => Controls_Manager::ICONS,
			'default' => [ 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ],
		] );

		$rep->add_control( 'label', [
			'label'       => esc_html__( 'Label', 'raw-addons' ),
			'description' => esc_html__( 'Network name shown beside the icon in Styles 5, 7 and 8.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
		] );

		$rep->add_control( 'url', [
			'label'         => esc_html__( 'Link', 'raw-addons' ),
			'type'          => Controls_Manager::URL,
			'show_external' => true,
			'default'       => [ 'url' => '#', 'is_external' => true ],
		] );

		$rep->add_control( 'icon_color', [
			'label'       => esc_html__( 'Icon Color', 'raw-addons' ),
			'description' => esc_html__( 'Overrides the default icon colour for this item only.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
		] );

		$rep->add_control( 'bg_color', [
			'label'       => esc_html__( 'Background Color', 'raw-addons' ),
			'description' => esc_html__( 'Background for this item only. Left empty, Style 4 uses the brand colour.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
		] );

		$rep->add_control( 'tooltip', [
			'label'       => esc_html__( 'Tooltip', 'raw-addons' ),
			'description' => esc_html__( 'Text shown when the visitor hovers over the icon.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
		] );

		$this->add_control( 'icons', [
			'label'       => esc_html__( 'Icons', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [
				[ 'icon' => [ 'value' => 'fab fa-facebook-f',  'library' => 'fa-brands' ], 'label' => 'Facebook',  'url' => [ 'url' => '#' ], 'bg_color' => '#1877f2' ],
				[ 'icon' => [ 'value' => 'fab fa-x-twitter',   'library' => 'fa-brands' ], 'label' => 'Twitter X', 'url' => [ 'url' => '#' ], 'bg_color' => '#000000' ],
				[ 'icon' => [ 'value' => 'fab fa-instagram',   'library' => 'fa-brands' ], 'label' => 'Instagram', 'url' => [ 'url' => '#' ], 'bg_color' => '#e1306c' ],
				[ 'icon' => [ 'value' => 'fab fa-linkedin-in', 'library' => 'fa-brands' ], 'label' => 'LinkedIn',  'url' => [ 'url' => '#' ], 'bg_color' => '#0077b5' ],
				[ 'icon' => [ 'value' => 'fab fa-youtube',     'library' => 'fa-brands' ], 'label' => 'YouTube',   'url' => [ 'url' => '#' ], 'bg_color' => '#ff0000' ],
			],
			'title_field' => '{{{ label || "Icon" }}}',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'sec_style', [
			'label' => esc_html__( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'icon_color_global', [
			'label'     => esc_html__( 'Default Icon Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			// Feeds the same variable as the per-item colour, so each layout applies it its own way.
			'selectors' => [ '{{WRAPPER}} .si-link' => '--si-color: {{VALUE}};' ],
		] );

		$this->add_control( 'bg_color_global', [
			'label'     => esc_html__( 'Default Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .si-link' => '--si-bg: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'icon_shadow',
			'selector' => '{{WRAPPER}} .si-link',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Fns::get_template( 'elementor/social-icon/default', $settings );
	}
}
