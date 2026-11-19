<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GradientHeading extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Gradient Heading', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-gradient-heading';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-paintbrush';
	}

	public function get_keywords() {
		return [ 'heading', 'gradient', 'title', 'text', 'color', 'typography' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_section();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Heading', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'before_text',
			[
				'label'       => esc_html__( 'Before Text', 'raw-addons' ),
				'description' => esc_html__( 'Plain text shown before the gradient part. Include a trailing space if needed.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'We Build ', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'gradient_text',
			[
				'label'       => esc_html__( 'Gradient Text', 'raw-addons' ),
				'description' => esc_html__( 'The part of the heading painted with the gradient.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Amazing Things', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'after_text',
			[
				'label'       => esc_html__( 'After Text', 'raw-addons' ),
				'description' => esc_html__( 'Plain text shown after the gradient part. Leave empty to skip it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'       => esc_html__( 'HTML Tag', 'raw-addons' ),
				'description' => esc_html__( 'HTML tag for the heading; matters for SEO, not visual size.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'h2',
				'options'     => [
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'div'  => 'div',
					'span' => 'span',
					'p'    => 'p',
				],
			]
		);

		$this->add_control(
			'link',
			[
				'label'         => esc_html__( 'Link', 'raw-addons' ),
				'description'   => esc_html__( 'Makes the whole heading clickable. Leave empty for no link.', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => 'https://your-link.com',
				'show_external' => true,
				'default'       => [ 'url' => '' ],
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
			'alignment',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-gradient-heading' => 'text-align: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'heading_typo', 'selector' => '{{WRAPPER}} .raw-addons-gradient-heading .gh-wrap' ]
		);

		$this->add_control(
			'text_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Text Color', 'raw-addons' ),
				'description' => esc_html__( 'Colour of the plain before and after text.', 'raw-addons' ),
				'selectors'   => [ '{{WRAPPER}} .raw-addons-gradient-heading .gh-wrap' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'gradient_heading_divider',
			[
				'type'      => Controls_Manager::DIVIDER,
			]
		);

		$this->add_control(
			'gradient_type',
			[
				'label'       => esc_html__( 'Gradient Type', 'raw-addons' ),
				'description' => esc_html__( 'Linear blends along an angle; radial blends outward from the centre.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'linear',
				'options'     => [
					'linear' => esc_html__( 'Linear', 'raw-addons' ),
					'radial' => esc_html__( 'Radial', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'gradient_color_1',
			[
				'type'    => Controls_Manager::COLOR,
				'label'   => esc_html__( 'Color 1', 'raw-addons' ),
				'default' => '#833ab4',
			]
		);

		$this->add_control(
			'gradient_color_2',
			[
				'type'    => Controls_Manager::COLOR,
				'label'   => esc_html__( 'Color 2', 'raw-addons' ),
				'default' => '#fd1d1d',
			]
		);

		$this->add_control(
			'gradient_color_3',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Color 3 (optional)', 'raw-addons' ),
				'description' => esc_html__( 'Clear this colour to use a two-colour gradient.', 'raw-addons' ),
				'default'     => '#fcb045',
			]
		);

		$this->add_control(
			'gradient_angle',
			[
				'label'       => esc_html__( 'Angle (deg)', 'raw-addons' ),
				'description' => esc_html__( 'Direction of the linear gradient, from 0 to 360 degrees.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'default'     => [ 'size' => 135 ],
				'range'       => [ 'px' => [ 'min' => 0, 'max' => 360 ] ],
				'condition'   => [ 'gradient_type' => 'linear' ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[ 'name' => 'heading_shadow', 'selector' => '{{WRAPPER}} .raw-addons-gradient-heading .gh-wrap' ]
		);

		$this->add_responsive_control(
			'heading_margin',
			[
				'label'      => esc_html__( 'Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-gradient-heading' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data        = $this->get_settings();
		$allowed_tags = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'p' ];
		$tag          = in_array( strtolower( $data['title_tag'] ), $allowed_tags, true ) ? $data['title_tag'] : 'h2';

		$gc1   = ! empty( $data['gradient_color_1'] ) ? $data['gradient_color_1'] : '#833ab4';
		$gc2   = ! empty( $data['gradient_color_2'] ) ? $data['gradient_color_2'] : '#fd1d1d';
		$gc3   = ! empty( $data['gradient_color_3'] ) ? $data['gradient_color_3'] : '';
		$angle = isset( $data['gradient_angle']['size'] ) ? absint( $data['gradient_angle']['size'] ) : 135;
		$type  = ! empty( $data['gradient_type'] ) ? $data['gradient_type'] : 'linear';

		$stops = $gc3 ? "{$gc1}, {$gc2}, {$gc3}" : "{$gc1}, {$gc2}";
		if ( 'radial' === $type ) {
			$gradient_css = "radial-gradient(circle, {$stops})";
		} else {
			$gradient_css = "linear-gradient({$angle}deg, {$stops})";
		}

		$link_open  = '';
		$link_close = '';
		if ( ! empty( $data['link']['url'] ) ) {
			$target     = ! empty( $data['link']['is_external'] ) ? ' target="_blank"' : '';
			$nofollow   = ! empty( $data['link']['nofollow'] ) ? ' rel="nofollow"' : '';
			$link_open  = '<a href="' . esc_url( $data['link']['url'] ) . '"' . $target . $nofollow . '>';
			$link_close = '</a>';
		}

		echo '<div class="raw-addons-gradient-heading">';
		echo wp_kses( $link_open, [ 'a' => [ 'href' => [], 'target' => [], 'rel' => [] ] ] );
		echo '<' . esc_attr( $tag ) . ' class="gh-wrap">';
		if ( ! empty( $data['before_text'] ) ) {
			echo '<span class="gh-plain">' . esc_html( $data['before_text'] ) . '</span>';
		}
		if ( ! empty( $data['gradient_text'] ) ) {
			echo '<span class="gh-gradient" style="background: ' . esc_attr( $gradient_css ) . '; -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">' . esc_html( $data['gradient_text'] ) . '</span>';
		}
		if ( ! empty( $data['after_text'] ) ) {
			echo '<span class="gh-plain">' . esc_html( $data['after_text'] ) . '</span>';
		}
		echo '</' . esc_attr( $tag ) . '>';
		echo wp_kses( $link_close, [ 'a' => [] ] );
		echo '</div>';
	}
}
