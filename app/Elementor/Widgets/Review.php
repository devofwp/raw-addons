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
use Elementor\Repeater;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Review extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Review', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-review';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-trophy';
	}

	public function get_keywords() {
		return [ 'review', 'rating', 'testimonial', 'star', 'feedback', 'customer' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->settings_section();
		$this->style_card();
		$this->style_rating();
		$this->style_text();
		$this->style_author();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Reviews', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Classic Card', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Avatar Left', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Centered', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Minimal Inline', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Speech Bubble', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Bordered Left Accent', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Dark Card', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Rating Prominent', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Grid Card', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Glassmorphism', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'reviewer_name',
			[
				'label'       => esc_html__( 'Name', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'John Doe', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'reviewer_role',
			[
				'label'   => esc_html__( 'Role / Company', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'CEO, Acme Inc.', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'reviewer_avatar',
			[
				'label'   => esc_html__( 'Avatar', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'rating',
			[
				'label'       => esc_html__( 'Rating (1-5)', 'raw-addons' ),
				'description' => esc_html__( 'Half values such as 4.5 show a half star.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 5,
				'min'         => 1,
				'max'         => 5,
				'step'        => 0.5,
			]
		);

		$repeater->add_control(
			'review_text',
			[
				'label'   => esc_html__( 'Review Text', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'This product exceeded all my expectations. Absolutely recommend!', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'review_date',
			[
				'label'       => esc_html__( 'Date', 'raw-addons' ),
				'description' => esc_html__( 'Free text, such as “March 2025”. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
			]
		);

		$repeater->add_control(
			'verified',
			[
				'label'        => esc_html__( 'Verified', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a verified badge using the Verified Label text.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Reviews', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'reviewer_name' => esc_html__( 'Sarah Johnson', 'raw-addons' ),
						'reviewer_role' => esc_html__( 'Product Designer', 'raw-addons' ),
						'rating'        => 5,
						'review_text'   => esc_html__( 'Absolutely love this! The quality is outstanding and delivery was super fast.', 'raw-addons' ),
						'verified'      => 'yes',
					],
					[
						'reviewer_name' => esc_html__( 'Mark Williams', 'raw-addons' ),
						'reviewer_role' => esc_html__( 'Freelance Developer', 'raw-addons' ),
						'rating'        => 4,
						'review_text'   => esc_html__( 'Great experience overall. The interface is clean and intuitive. Highly recommend!', 'raw-addons' ),
					],
					[
						'reviewer_name' => esc_html__( 'Emily Chen', 'raw-addons' ),
						'reviewer_role' => esc_html__( 'Marketing Manager', 'raw-addons' ),
						'rating'        => 5,
						'review_text'   => esc_html__( 'Best investment I\'ve made this year. Support team is very responsive too.', 'raw-addons' ),
						'verified'      => 'yes',
					],
				],
				'title_field' => '{{{ reviewer_name }}}',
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

		$this->add_responsive_control(
			'columns',
			[
				'label'       => esc_html__( 'Columns', 'raw-addons' ),
				'description' => esc_html__( 'Reviews per row. Default keeps the chosen style’s own layout.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				// no default: '1' was printed on every widget and kept L9 "Grid Card" a single column
				'options'     => [ '' => esc_html__( 'Default', 'raw-addons' ), '1' => '1', '2' => '2', '3' => '3' ],
				'selectors'   => [ '{{WRAPPER}} .raw-addons-review' => 'grid-template-columns: repeat({{VALUE}}, 1fr);' ],
			]
		);

		$this->add_control(
			'show_rating',
			[
				'label'        => esc_html__( 'Show Stars', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'star_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Star Color', 'raw-addons' ),
				// no default: same as the SCSS star colour
				'selectors' => [ '{{WRAPPER}} .raw-addons-review .rv-stars .star-filled' => 'color: {{VALUE}};' ],
				'condition' => [ 'show_rating' => 'yes' ],
			]
		);

		$this->add_control(
			'verified_text',
			[
				'label'       => esc_html__( 'Verified Label', 'raw-addons' ),
				'description' => esc_html__( 'Text of the badge on reviews marked as Verified.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Verified', 'raw-addons' ),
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

		$this->add_responsive_control(
			'card_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: restated the SCSS and out-specified the per-layout sizes
				'selectors'  => [ '{{WRAPPER}} .raw-addons-review' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-review .rv-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-review .rv-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-review .rv-item',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'card_border', 'selector' => '{{WRAPPER}} .raw-addons-review .rv-item' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .raw-addons-review .rv-item' ]
		);

		$this->end_controls_section();
	}

	protected function style_rating() {
		$this->start_controls_section(
			'sec_style_rating',
			[
				'label'     => esc_html__( 'Rating', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_rating' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'star_size',
			[
				'label'      => esc_html__( 'Star Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: restated the SCSS and out-specified the per-layout sizes
				'selectors'  => [ '{{WRAPPER}} .raw-addons-review .rv-stars' => 'font-size: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_text() {
		$this->start_controls_section(
			'sec_style_text',
			[
				'label' => esc_html__( 'Review Text', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'text_typo', 'selector' => '{{WRAPPER}} .raw-addons-review .rv-text' ]
		);

		$this->add_control(
			'text_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-review .rv-text' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_author() {
		$this->start_controls_section(
			'sec_style_author',
			[
				'label' => esc_html__( 'Author', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'avatar_size',
			[
				'label'      => esc_html__( 'Avatar Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				// no default: restated the SCSS and out-specified the per-layout sizes
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-review .rv-avatar img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'name_typo', 'selector' => '{{WRAPPER}} .raw-addons-review .rv-name' ]
		);

		$this->add_control(
			'name_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Name Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-review .rv-name' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'role_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Role Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-review .rv-role' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/review/default', $data );
	}
}
