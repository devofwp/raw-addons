<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AgeGate extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Age Gate', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-age-gate';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-shield-check';
	}

	public function get_keywords() {
		return [ 'age', 'gate', 'verification', 'adult', '18', 'restriction', 'consent' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->settings_section();
		$this->style_overlay();
		$this->style_card();
		$this->style_buttons();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Content', 'raw-addons' ),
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
					'layout-1'  => esc_html__( 'Style 1 — Classic Center', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Dark Overlay', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Blur Background', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Split Screen', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — DOB Picker', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Minimal Banner', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Card with Logo', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Glassmorphism', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Bold Warning', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Notification Bar', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'logo',
			[
				'label' => esc_html__( 'Logo / Icon', 'raw-addons' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'title',
			[
				'label'   => esc_html__( 'Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Age Verification', 'raw-addons' ),
			]
		);

		$this->add_control(
			'description',
			[
				'label'   => esc_html__( 'Description', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'You must be 18 years or older to enter this site. Please verify your age.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'enter_text',
			[
				'label'   => esc_html__( 'Enter Button', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'I am 18 or older — Enter', 'raw-addons' ),
			]
		);

		$this->add_control(
			'exit_text',
			[
				'label'   => esc_html__( 'Exit Button', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'I am under 18 — Exit', 'raw-addons' ),
			]
		);

		$this->add_control(
			'redirect_url',
			[
				'label'       => esc_html__( 'Redirect URL (on deny)', 'raw-addons' ),
				'type'        => Controls_Manager::URL,
				'default'     => [ 'url' => 'https://google.com' ],
				'label_block' => true,
			]
		);

		$this->end_controls_section();
	}

	protected function settings_section() {
		$this->start_controls_section(
			'sec_settings',
			[
				'label' => esc_html__( 'Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'min_age',
			[
				'label'   => esc_html__( 'Minimum Age', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 18,
				'min'     => 1,
				'max'     => 99,
			]
		);

		$this->add_control(
			'use_dob',
			[
				'label'        => esc_html__( 'Use Date of Birth Fields', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Requires user to enter their birth date instead of just clicking.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'remember',
			[
				'label'   => esc_html__( 'Remember Verification', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'session',
				'options' => [
					'session' => esc_html__( 'Session (cleared on browser close)', 'raw-addons' ),
					'local'   => esc_html__( 'Local (persists 30 days)', 'raw-addons' ),
					'none'    => esc_html__( 'Never remember', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'disclaimer',
			[
				'label'   => esc_html__( 'Disclaimer Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'By entering this site you accept our Terms of Service and Privacy Policy.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function style_overlay() {
		$this->start_controls_section(
			'sec_style_overlay',
			[
				'label' => esc_html__( 'Overlay', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'overlay_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-age-gate .ag-overlay',
			]
		);

		$this->end_controls_section();
	}

	protected function style_card() {
		$this->start_controls_section(
			'sec_style_card',
			[
				'label' => esc_html__( 'Card', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-age-gate .ag-card',
			]
		);

		$this->add_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-age-gate .ag-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .raw-addons-age-gate .ag-card' ]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-age-gate .ag-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .raw-addons-age-gate .ag-title' ]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-age-gate .ag-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'desc_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Description Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-age-gate .ag-desc' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_buttons() {
		$this->start_controls_section(
			'sec_style_btns',
			[
				'label' => esc_html__( 'Buttons', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'enter_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Enter Button BG', 'raw-addons' ),
				'default'   => '#3b82f6',
				'selectors' => [ '{{WRAPPER}} .raw-addons-age-gate .ag-enter-btn' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'enter_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Enter Button Color', 'raw-addons' ),
				'default'   => '#fff',
				'selectors' => [ '{{WRAPPER}} .raw-addons-age-gate .ag-enter-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'exit_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Exit Button Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-age-gate .ag-exit-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		$data['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/age-gate/default', $data );
	}
}
