<?php
/**
 * Site Settings → Raw Addons UI Kit: site-wide look of the UI kit widgets
 * (Hero Banner, Section Intro, Icon Card Grid, Changelog…). Values become
 * `--rui-kit-*` custom properties on the kit wrapper; the widgets read them
 * as fallbacks, so a widget's own Style controls still win.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Kit;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class UiKitTab extends Tab_Base {

	public function get_id() {
		return 'raw-addons-ui-kit';
	}

	public function get_title() {
		return esc_html__( 'Raw Addons UI Kit', 'raw-addons' );
	}

	public function get_group() {
		return 'theme-style';
	}

	public function get_icon() {
		return 'eicon-theme-style';
	}

	protected function register_tab_controls() {
		$this->start_controls_section( 'rawadd_kit_colors', [ 'label' => esc_html__( 'Colours', 'raw-addons' ), 'tab' => $this->get_id() ] );
		$this->add_control(
			'rawadd_kit_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Accent, dark text, body text and fonts come from Global Colors and Global Fonts. These add the rest. Leave a value empty to keep the default.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
			]
		);
		$colors = [
			'muted'  => esc_html__( 'Muted Text', 'raw-addons' ),
			'line'   => esc_html__( 'Lines & Borders', 'raw-addons' ),
			'soft'   => esc_html__( 'Soft Background', 'raw-addons' ),
			'soft-2' => esc_html__( 'Soft Background 2', 'raw-addons' ),
			'kicker' => esc_html__( 'Kicker', 'raw-addons' ),
			'kicker-dark' => esc_html__( 'Kicker On Dark', 'raw-addons' ),
			'card'   => esc_html__( 'Card Background', 'raw-addons' ),
		];
		foreach ( $colors as $key => $label ) {
			$this->add_control(
				'rawadd_kit_' . str_replace( '-', '_', $key ),
				[
					'label'     => $label,
					'type'      => Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}}' => '--rui-kit-' . $key . ': {{VALUE}};' ],
				]
			);
		}
		$this->end_controls_section();

		$this->start_controls_section( 'rawadd_kit_shape', [ 'label' => esc_html__( 'Shape & Type', 'raw-addons' ), 'tab' => $this->get_id() ] );
		$sizes = [
			'radius'     => [ esc_html__( 'Card Corner Radius', 'raw-addons' ), 40 ],
			'btn-radius' => [ esc_html__( 'Button Corner Radius', 'raw-addons' ), 60 ],
			'btn-height' => [ esc_html__( 'Button Height', 'raw-addons' ), 72 ],
		];
		foreach ( $sizes as $key => $def ) {
			$this->add_control(
				'rawadd_kit_' . str_replace( '-', '_', $key ),
				[
					'label'      => $def[0],
					'type'       => Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => $def[1] ] ],
					'selectors'  => [ '{{WRAPPER}}' => '--rui-kit-' . $key . ': {{SIZE}}{{UNIT}};' ],
				]
			);
		}
		$this->add_control(
			'rawadd_kit_mono',
			[
				'label'       => esc_html__( 'Monospace Font', 'raw-addons' ),
				'description' => esc_html__( 'Used for kickers, numbers and the Changelog panel.', 'raw-addons' ),
				'type'        => Controls_Manager::FONT,
				'selectors'   => [ '{{WRAPPER}}' => '--rui-kit-mono: "{{VALUE}}", ui-monospace, monospace;' ],
			]
		);
		$this->end_controls_section();
	}
}
