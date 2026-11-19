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
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TeamCarousel extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Team Carousel', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-team-carousel';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-users';
	}

	public function get_keywords() {
		return [ 'team', 'carousel', 'member', 'staff', 'slider', 'raw' ];
	}

	public function get_script_depends() {
		return [ 'swiper' ];
	}

	public function get_style_depends() {
		return [ 'e-swiper' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Team Members', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Card Style', 'raw-addons' ),
				'description' => esc_html__( 'Switches between ten preset card designs; Style 9 shows one card at a time.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Classic Card', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Circle Avatar', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Horizontal Card', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Overlay Reveal', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Minimal Clean', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Dark Card', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Border Accent', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Glassmorphism', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Full-Width Banner', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Social Focus', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'photo',
			[
				'label'   => esc_html__( 'Photo', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'name',
			[
				'label'   => esc_html__( 'Name', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Team Member', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'position',
			[
				'label'   => esc_html__( 'Position / Role', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Designer', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'bio',
			[
				'label'       => esc_html__( 'Short Bio', 'raw-addons' ),
				'description' => esc_html__( 'Shown only in Styles 3, 4, 5, 7 and 8.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'         => esc_html__( 'Profile Link', 'raw-addons' ),
				'description'   => esc_html__( 'Makes the member’s name a link; not used in Style 3.', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'show_external' => true,
			]
		);

		$repeater->add_control(
			'facebook',
			[
				'label' => esc_html__( 'Facebook URL', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to hide this icon.', 'raw-addons' ),
				'type'  => Controls_Manager::URL,
				'show_external' => false,
			]
		);

		$repeater->add_control(
			'twitter',
			[
				'label' => esc_html__( 'Twitter / X URL', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to hide this icon.', 'raw-addons' ),
				'type'  => Controls_Manager::URL,
				'show_external' => false,
			]
		);

		$repeater->add_control(
			'linkedin',
			[
				'label' => esc_html__( 'LinkedIn URL', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to hide this icon.', 'raw-addons' ),
				'type'  => Controls_Manager::URL,
				'show_external' => false,
			]
		);

		$repeater->add_control(
			'instagram',
			[
				'label' => esc_html__( 'Instagram URL', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to hide this icon.', 'raw-addons' ),
				'type'  => Controls_Manager::URL,
				'show_external' => false,
			]
		);

		$this->add_control(
			'members',
			[
				'label'       => esc_html__( 'Members', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'name' => esc_html__( 'Alice Johnson', 'raw-addons' ), 'position' => esc_html__( 'CEO', 'raw-addons' ) ],
					[ 'name' => esc_html__( 'Bob Smith', 'raw-addons' ),    'position' => esc_html__( 'CTO', 'raw-addons' ) ],
					[ 'name' => esc_html__( 'Carol White', 'raw-addons' ),  'position' => esc_html__( 'Designer', 'raw-addons' ) ],
				],
				'title_field' => '{{{ name }}}',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_settings',
			[
				'label' => esc_html__( 'Carousel Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'slides_per_view',
			[
				'label'          => esc_html__( 'Slides Per View', 'raw-addons' ),
				'description'    => esc_html__( 'Number of cards visible at once on this screen size.', 'raw-addons' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			]
		);

		$this->add_control(
			'gap',
			[
				'label'   => esc_html__( 'Gap (px)', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 24,
				'min'     => 0,
				'max'     => 80,
			]
		);

		$this->add_control(
			'loop',
			[
				'label'        => esc_html__( 'Loop', 'raw-addons' ),
				'description'  => esc_html__( 'Starts again from the first card after the last one.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Autoplay', 'raw-addons' ),
				'description'  => esc_html__( 'Moves to the next card on its own.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'       => esc_html__( 'Autoplay Delay (ms)', 'raw-addons' ),
				'description' => esc_html__( 'Milliseconds each card stays before the next one, from 1000 to 10000.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 4000,
				'min'         => 1000,
				'max'         => 10000,
				'condition'   => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'arrows',
			[
				'label'        => esc_html__( 'Show Arrows', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'pagination',
			[
				'label'        => esc_html__( 'Show Dots', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Card Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tc-card' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Card Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .tc-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'photo_height',
			[
				'label'      => esc_html__( 'Photo Height', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 80, 'max' => 400 ] ],
				'selectors'  => [ '{{WRAPPER}} .tc-photo' => 'height: {{SIZE}}px;' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'name_typo',
				'label'    => esc_html__( 'Name', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .tc-name',
			]
		);

		$this->add_control(
			'name_color',
			[
				'label'     => esc_html__( 'Name Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tc-name' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'position_color',
			[
				'label'     => esc_html__( 'Position Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tc-position' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'social_color',
			[
				'label'     => esc_html__( 'Social Icon Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tc-social a' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .tc-card',
			]
		);

		$this->add_control(
			'nav_color',
			[
				'label'     => esc_html__( 'Arrow Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/team-carousel/default', $settings );
	}
}
