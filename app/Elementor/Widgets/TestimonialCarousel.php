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
use Elementor\Group_Control_Background;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TestimonialCarousel extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Testimonial Carousel', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-testimonial-carousel';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-message-square-quote';
	}

	public function get_keywords() {
		return [ 'testimonial', 'review', 'carousel', 'quote', 'slider', 'raw' ];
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
				'label' => esc_html__( 'Testimonials', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Card Style', 'raw-addons' ),
				'description' => esc_html__( 'Switches between ten preset card designs; Style 10 also shows company logos.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Classic Quote Card', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Avatar Left', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Large Quote Mark', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Bubble Speech', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Full-Width Banner', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Dark Elegant', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Glassmorphism', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Minimal Bordered', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Star Highlight', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Company Logo', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'avatar',
			[
				'label'   => esc_html__( 'Avatar', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'name',
			[
				'label'   => esc_html__( 'Name', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Happy Customer', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'role',
			[
				'label'   => esc_html__( 'Role / Title', 'raw-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Product Manager', 'raw-addons' ),
			]
		);

		$repeater->add_control(
			'company',
			[
				'label'       => esc_html__( 'Company', 'raw-addons' ),
				'description' => esc_html__( 'Shown after the role, separated by a comma.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'company_logo',
			[
				'label'       => esc_html__( 'Company Logo', 'raw-addons' ),
				'description' => esc_html__( 'Shown only in Style 10 — Company Logo.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
			]
		);

		$repeater->add_control(
			'quote',
			[
				'label'   => esc_html__( 'Quote', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'This product completely changed how our team works. Highly recommended!', 'raw-addons' ),
				'rows'    => 3,
			]
		);

		$repeater->add_control(
			'rating',
			[
				'label'   => esc_html__( 'Rating (1–5)', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '5',
				'options' => [ '1' => '1★', '2' => '2★', '3' => '3★', '4' => '4★', '5' => '5★' ],
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Testimonials', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'name'  => esc_html__( 'Sarah Mitchell', 'raw-addons' ),
						'role'  => esc_html__( 'CEO, TechCorp', 'raw-addons' ),
						'quote' => esc_html__( 'Outstanding quality and support. Our team loves it.', 'raw-addons' ),
						'rating' => '5',
					],
					[
						'name'  => esc_html__( 'James Park', 'raw-addons' ),
						'role'  => esc_html__( 'Freelance Designer', 'raw-addons' ),
						'quote' => esc_html__( 'Super intuitive. Saved hours of work every week.', 'raw-addons' ),
						'rating' => '5',
					],
					[
						'name'  => esc_html__( 'Emma Torres', 'raw-addons' ),
						'role'  => esc_html__( 'Marketing Lead', 'raw-addons' ),
						'quote' => esc_html__( 'Absolutely love the flexibility and the beautiful designs.', 'raw-addons' ),
						'rating' => '4',
					],
				],
				'title_field' => '{{{ name }}}',
			]
		);

		$this->add_control(
			'show_rating',
			[
				'label'        => esc_html__( 'Show Rating Stars', 'raw-addons' ),
				'description'  => esc_html__( 'Shows each testimonial’s star rating above the quote.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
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
				'default'        => '2',
				'tablet_default' => '1',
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
				'default'      => 'yes',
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
				'default'      => '',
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
				'selectors' => [ '{{WRAPPER}} .tec-card' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Card Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .tec-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Card Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .tec-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'quote_typo',
				'label'    => esc_html__( 'Quote Text', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .tec-quote',
			]
		);

		$this->add_control(
			'quote_color',
			[
				'label'     => esc_html__( 'Quote Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tec-quote' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'name_color',
			[
				'label'     => esc_html__( 'Name Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tec-name' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'role_color',
			[
				'label'     => esc_html__( 'Role Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tec-role' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'star_color',
			[
				'label'     => esc_html__( 'Star Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tec-star.is-filled' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'quote_mark_color',
			[
				'label'     => esc_html__( 'Quote Mark Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tec-quote-mark' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .tec-card',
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

		$this->add_control(
			'dot_color',
			[
				'label'     => esc_html__( 'Dot Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}}; opacity: 1;' ],
			]
		);

		$this->add_control(
			'dot_active_color',
			[
				'label'     => esc_html__( 'Active Dot Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/testimonial-carousel/default', $settings );
	}
}
