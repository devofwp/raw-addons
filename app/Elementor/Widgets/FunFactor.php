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
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FunFactor extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Fun Factor', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-fun-factor';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-zap';
	}

	public function get_keywords() {
		return [ 'counter', 'fun', 'number', 'stat', 'animated', 'count', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Fun Factor', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Style', 'raw-addons' ),
				'description' => esc_html__( 'Changes the counter’s look; Style 5 adds an animated progress ring.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Simple Center', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Icon + Number Card', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Inline Horizontal', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Neon Glow', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Circle Ring', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Terminal', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Gradient Card', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Line Accent', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Stat Box', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Hero Large', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'number_end',
			[
				'label'       => esc_html__( 'Target Number', 'raw-addons' ),
				'description' => esc_html__( 'Number the counter counts up to. Decimals you type (like 4.5) are kept.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 250,
			]
		);

		$this->add_control(
			'number_start',
			[
				'label'       => esc_html__( 'Start From', 'raw-addons' ),
				'description' => esc_html__( 'Number the count begins from when it comes into view.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
			]
		);

		$this->add_control(
			'number_prefix',
			[
				'label'       => esc_html__( 'Prefix', 'raw-addons' ),
				'description' => esc_html__( 'Text shown right before the number, such as a currency sign.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( '$', 'raw-addons' ),
			]
		);

		$this->add_control(
			'number_suffix',
			[
				'label'       => esc_html__( 'Suffix', 'raw-addons' ),
				'description' => esc_html__( 'Text shown right after the number, such as + or %.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( '+', 'raw-addons' ),
				'default'     => '+',
			]
		);

		$this->add_control(
			'label',
			[
				'label'   => esc_html__( 'Label', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Happy Clients', 'raw-addons' ),
			]
		);

		$this->add_control(
			'description',
			[
				'label'       => esc_html__( 'Description', 'raw-addons' ),
				'description' => esc_html__( 'Extra text below the label, shown in Styles 9 and 10.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'condition'   => [ 'layout' => [ 'layout-9', 'layout-10' ] ],
			]
		);

		$this->add_control(
			'icon',
			[
				'label'   => esc_html__( 'Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => 'fas fa-smile', 'library' => 'fa-solid' ],
			]
		);

		$this->add_control(
			'duration',
			[
				'label'       => esc_html__( 'Count Duration (ms)', 'raw-addons' ),
				'description' => esc_html__( 'How long the count-up animation lasts, in milliseconds.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 2000,
				'min'         => 500,
				'max'         => 10000,
				'step'        => 100,
			]
		);

		$this->add_control(
			'separator',
			[
				'label'        => esc_html__( 'Thousand Separator', 'raw-addons' ),
				'description'  => esc_html__( 'Groups digits with the visitor’s thousands separator, like 1,000.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'ring_size',
			[
				'label'     => esc_html__( 'Ring Size (px)', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 80, 'max' => 300 ] ],
				'default'   => [ 'size' => 160 ],
				'selectors' => [
					// The SVG has a fixed viewBox, so scaling the box scales the ring; its circles keep their own attributes.
					'{{WRAPPER}} .ff-ring-svg' => 'width: {{SIZE}}px; height: {{SIZE}}px;',
				],
				'condition' => [ 'layout' => 'layout-5' ],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => esc_html__( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => esc_html__( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'default'   => 'center',
				'selectors' => [ '{{WRAPPER}} .ff-wrap' => 'text-align: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style_number',
			[
				'label' => esc_html__( 'Number', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'number_typo',
				'selector' => '{{WRAPPER}} .ff-number',
			]
		);

		$this->add_control(
			'number_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .ff-number' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style_label',
			[
				'label' => esc_html__( 'Label', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'label_typo',
				'selector' => '{{WRAPPER}} .ff-label',
			]
		);

		$this->add_control(
			'label_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .ff-label' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style_icon',
			[
				'label' => esc_html__( 'Icon', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .ff-icon' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .ff-icon' => 'font-size: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();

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
				'selector' => '{{WRAPPER}} .ff-card',
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .ff-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .ff-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .ff-card',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/fun-factor/default', $settings );
	}
}
