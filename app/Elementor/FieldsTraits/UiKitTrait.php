<?php
/**
 * Controls shared by the UI kit widgets: colour scheme, buttons repeater,
 * check list repeater and the common colour / typography / button style sections.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

trait UiKitTrait {

	/**
	 * Light / dark text scheme (dark = for a dark background).
	 *
	 * @param string $default light|dark.
	 */
	protected function rui_scheme_control( $default = 'light' ) {
		$this->add_control(
			'scheme',
			[
				'label'       => esc_html__( 'Text Scheme', 'raw-addons' ),
				'description' => esc_html__( 'Pick Dark when the widget sits on a dark background: titles turn white and text light.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => $default,
				'options'     => [
					'light' => esc_html__( 'For a light background', 'raw-addons' ),
					'dark'  => esc_html__( 'For a dark background', 'raw-addons' ),
				],
			]
		);
	}

	/**
	 * Buttons repeater.
	 *
	 * @param string $id       Control id.
	 * @param array  $defaults Default rows.
	 * @param array  $extra    Extra control args (condition, label…).
	 */
	protected function rui_buttons_control( $id = 'buttons', array $defaults = [], array $extra = [] ) {
		$r = new Repeater();
		$r->add_control(
			'text',
			[
				'label'       => esc_html__( 'Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Get started', 'raw-addons' ),
				'label_block' => true,
				'dynamic'     => [ 'active' => true ],
			]
		);
		$r->add_control(
			'link',
			[
				'label'   => esc_html__( 'Link', 'raw-addons' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
				'dynamic' => [ 'active' => true ],
			]
		);
		$r->add_control(
			'style',
			[
				'label'   => esc_html__( 'Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'accent',
				'options' => [
					'accent' => esc_html__( 'Accent', 'raw-addons' ),
					'ink'    => esc_html__( 'Dark', 'raw-addons' ),
					'light'  => esc_html__( 'White', 'raw-addons' ),
					'line'   => esc_html__( 'Outline', 'raw-addons' ),
					'ghost'  => esc_html__( 'Ghost (on dark)', 'raw-addons' ),
					'link'   => esc_html__( 'Text link', 'raw-addons' ),
				],
			]
		);
		$r->add_control(
			'size',
			[
				'label'   => esc_html__( 'Size', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'md',
				'options' => [
					'sm' => esc_html__( 'Small', 'raw-addons' ),
					'md' => esc_html__( 'Medium', 'raw-addons' ),
					'lg' => esc_html__( 'Large', 'raw-addons' ),
				],
			]
		);
		$r->add_control(
			'icon',
			[
				'label' => esc_html__( 'Icon', 'raw-addons' ),
				'type'  => Controls_Manager::ICONS,
			]
		);
		$r->add_control(
			'icon_position',
			[
				'label'     => esc_html__( 'Icon Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'after',
				'options'   => [
					'before' => esc_html__( 'Before', 'raw-addons' ),
					'after'  => esc_html__( 'After', 'raw-addons' ),
				],
				'condition' => [ 'icon[value]!' => '' ],
			]
		);
		$this->add_control(
			$id,
			array_merge(
				[
					'label'       => esc_html__( 'Buttons', 'raw-addons' ),
					'type'        => Controls_Manager::REPEATER,
					'fields'      => $r->get_controls(),
					'default'     => $defaults,
					'title_field' => '{{{ text }}}',
				],
				$extra
			)
		);
	}

	/**
	 * Check list repeater ({ text }).
	 *
	 * @param string $id       Control id.
	 * @param string $label    Label.
	 * @param array  $defaults Default rows.
	 * @param array  $extra    Extra control args.
	 */
	/**
	 * Repeater of tags: chips or Free / Pro badges.
	 *
	 * @param string $id    Control id.
	 * @param array  $extra Extra control args.
	 */
	protected function rui_tags_control( $id = 'tags', array $extra = [] ) {
		$r = new Repeater();
		$r->add_control( 'text', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Tag', 'raw-addons' ) ] );
		$r->add_control(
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
			$id,
			array_merge(
				[
					'label'       => esc_html__( 'Tags', 'raw-addons' ),
					'description' => esc_html__( 'Small labels above the title. Leave empty to hide them.', 'raw-addons' ),
					'type'        => Controls_Manager::REPEATER,
					'fields'      => $r->get_controls(),
					'default'     => [],
					'title_field' => '{{{ text }}}',
				],
				$extra
			)
		);
	}

	protected function rui_checks_control( $id, $label, array $defaults = [], array $extra = [] ) {
		$r = new Repeater();
		$r->add_control(
			'text',
			[
				'label'       => esc_html__( 'Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'A clear benefit', 'raw-addons' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			$id,
			array_merge(
				[
					'label'       => $label,
					'type'        => Controls_Manager::REPEATER,
					'fields'      => $r->get_controls(),
					'default'     => $defaults,
					'title_field' => '{{{ text }}}',
				],
				$extra
			)
		);
	}

	/**
	 * Style tab: colours shared by every kit widget.
	 *
	 * @param array $parts Which colours to offer: accent, title, text, kicker.
	 */
	protected function rui_colors_section( array $parts = [ 'accent', 'title', 'text', 'kicker' ] ) {
		$this->start_controls_section(
			'sec_style_colors',
			[
				'label' => esc_html__( 'Colors', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$map = [
			'accent' => [ esc_html__( 'Accent', 'raw-addons' ), '--rui-accent', esc_html__( 'Buttons, highlights and icons. Defaults to the kit’s primary colour.', 'raw-addons' ) ],
			'title'  => [ esc_html__( 'Title', 'raw-addons' ), '--rui-title', '' ],
			'text'   => [ esc_html__( 'Text', 'raw-addons' ), '--rui-body', '' ],
			'kicker' => [ esc_html__( 'Kicker', 'raw-addons' ), '--rui-kicker', '' ],
		];
		foreach ( $parts as $p ) {
			if ( ! isset( $map[ $p ] ) ) {
				continue;
			}
			$this->add_control(
				'color_' . $p,
				[
					'label'       => $map[ $p ][0],
					'description' => $map[ $p ][2],
					'type'        => Controls_Manager::COLOR,
					'selectors'   => [ '{{WRAPPER}} .rui' => $map[ $p ][1] . ': {{VALUE}};' ],
				]
			);
		}
		$this->end_controls_section();
	}

	/**
	 * Style tab: a typography + colour pair for one element.
	 *
	 * @param string $id       Section id (prefix).
	 * @param string $label    Section label.
	 * @param string $selector Element selector inside the widget.
	 * @param bool   $color    Offer a colour control too.
	 */
	protected function rui_text_style_section( $id, $label, $selector, $color = true ) {
		$this->start_controls_section(
			'sec_style_' . $id,
			[
				'label' => $label,
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => $id . '_typo',
				'selector' => '{{WRAPPER}} ' . $selector,
			]
		);
		if ( $color ) {
			$this->add_control(
				$id . '_color',
				[
					'label'     => esc_html__( 'Color', 'raw-addons' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} ' . $selector => 'color: {{VALUE}};' ],
				]
			);
		}
		$this->add_responsive_control(
			$id . '_spacing',
			[
				'label'      => esc_html__( 'Space Below', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'selectors'  => [ '{{WRAPPER}} ' . $selector => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Style tab: buttons.
	 */
	protected function rui_buttons_style_section() {
		$this->start_controls_section(
			'sec_style_buttons',
			[
				'label' => esc_html__( 'Buttons', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typo',
				'selector' => '{{WRAPPER}} .rui-btn',
			]
		);
		$this->add_control(
			'btn_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [ '{{WRAPPER}} .rui-btn:not(.is-link)' => 'border-radius: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->add_responsive_control(
			'btn_gap',
			[
				'label'      => esc_html__( 'Gap Between', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [ '{{WRAPPER}} .rui-btns' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}
}
