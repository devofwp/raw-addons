<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Control_Box_Shadow;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;
use RawAddons\Traits\SliderTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Testimonial extends ElementorBase {

	/**
	 * Class constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Testimonial', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-testimonial';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-message-square-quote';
	}

//	public function get_categories() {
//		return [ 'raw-addons' ];
//	}

	public function get_keywords() {
		return [ 'testimonial', 'review', 'feedback', 'quote', 'slider', 'carousel' ];
	}

	public function get_script_depends() {
		return [ 'swiper' ];
	}

	public function get_style_depends() {
		return [ 'e-swiper' ];

		return [ 'e-swiper' ];
	}

	protected function register_controls() {

		/* =========================================================
		   CONTENT TAB
		   ========================================================= */
		$this->start_controls_section( 'sec_content', [
			'label' => __( 'Content', 'raw-addons' ),
		] );

		$this->add_control( 'layout', [
			'label'       => __( 'Layout Style', 'raw-addons' ),
			'description' => esc_html__( 'Switches between twelve preset testimonial card designs.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 't1',
			'options'     => [
				't1'  => 'Layout 01 — Classic Quote',
				't2'  => 'Layout 02 — Speech Bubble',
				't3'  => 'Layout 03 — Centered Minimal',
				't4'  => 'Layout 04 — Side Avatar',
				't5'  => 'Layout 05 — Glassmorphism',
				't6'  => 'Layout 06 — Gradient Card',
				't7'  => 'Layout 07 — Big Quote Mark',
				't8'  => 'Layout 08 — Polaroid Style',
				't9'  => 'Layout 09 — Modern Rated',
				't10' => 'Layout 10 — Dark Neon',
				't11' => 'Layout 11 — Outline Card',
				't12' => 'Layout 12 — Magazine Cover',
			],
		] );

		$this->add_control( 'columns', [
			'label'       => __( 'Columns', 'raw-addons' ),
			'description' => esc_html__( 'Cards per row when the slider is off.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => '3',
			'options'     => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			'condition'   => [ 'enable_slider!' => 'yes' ],
		] );

		$this->add_control(
			'quote_icon',
			[
				'label'       => esc_html__( 'Quote Icon', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to show a plain quotation mark instead.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'default'     => [
					'value'   => 'fas fa-quote-left',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid'   => [
						'quote-left',
						'quote-right',
						'comment',
						'comment-dots',
					],
					'fa-regular' => [
						'comment',
						'comment-dots',
					],
				],
			]
		);

		$rep = new Repeater();
		$rep->add_control( 'avatar', [
			'label'       => __( 'Avatar', 'raw-addons' ),
			'description' => esc_html__( 'Leave empty to use a placeholder image.', 'raw-addons' ),
			'type'        => Controls_Manager::MEDIA,
			'default'     => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
		] );
		$rep->add_control( 'name', [
			'label'   => __( 'Name', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Devon Lane',
		] );
		$rep->add_control( 'role', [
			'label'   => __( 'Role / Company', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'CEO, Studio Co.',
		] );
		$rep->add_control( 'review', [
			'label'   => __( 'Testimonial Text', 'raw-addons' ),
			'type'    => Controls_Manager::TEXTAREA,
			'default' => 'Working with this team felt effortless. They delivered above expectations and the result was beautifully crafted.',
		] );
		$rep->add_control( 'rating', [
			'label'       => __( 'Rating (0–5)', 'raw-addons' ),
			'description' => esc_html__( 'Number of filled stars out of five; 0 leaves all stars empty.', 'raw-addons' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 0,
			'max'         => 5,
			'step'        => 1,
			'default'     => 5,
		] );

		$this->add_control( 'items', [
			'label'       => __( 'Testimonials', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => [
				[
					'name'   => 'Devon Lane',
					'role'   => 'CEO, Studio Co.',
					'avatar' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
					'review' => 'A genuinely outstanding experience from start to finish. Their attention to detail elevated the entire project.',
					'rating' => 5
				],
				[
					'name'   => 'Cody Fisher',
					'role'   => 'Founder, Loop Labs',
					'avatar' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
					'review' => 'Sharp thinking, beautiful execution. We shipped a product we are proud of and customers immediately noticed.',
					'rating' => 5
				],
				[
					'name'   => 'Eleanor Pena',
					'role'   => 'Director, Northwind',
					'avatar' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
					'review' => 'They listened deeply and translated rough ideas into a polished system that just works for our customers.',
					'rating' => 5
				],
			],
		] );

		$this->end_controls_section();

		/* =========================================================
		   SLIDER TAB
		   ========================================================= */
		$this->start_controls_section( 'sec_slider', [
			'label' => __( 'Slider', 'raw-addons' ),
		] );

		$this->add_control( 'enable_slider', [
			'label'        => __( 'Enable Slider', 'raw-addons' ),
			'description'  => esc_html__( 'Shows the cards as a swipeable carousel instead of a grid.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'label_on'     => __( 'Yes', 'raw-addons' ),
			'label_off'    => __( 'No', 'raw-addons' ),
			'return_value' => 'yes',
			'default'      => '',
		] );

		$this->add_control( 'slides_per_view', [
			'label'       => __( 'Slides Per View (Desktop)', 'raw-addons' ),
			'description' => esc_html__( 'Cards visible at once on screens 1025px and wider.', 'raw-addons' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 1,
			'max'         => 6,
			'step'        => 1,
			'default'     => 3,
			'condition'   => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slides_per_view_tablet', [
			'label'       => __( 'Slides Per View (Tablet)', 'raw-addons' ),
			'description' => esc_html__( 'Cards visible at once on screens 768px to 1024px wide.', 'raw-addons' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 1,
			'max'         => 6,
			'step'        => 1,
			'default'     => 2,
			'condition'   => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slides_per_view_mobile', [
			'label'       => __( 'Slides Per View (Mobile)', 'raw-addons' ),
			'description' => esc_html__( 'Cards visible at once on screens narrower than 768px.', 'raw-addons' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 1,
			'max'         => 4,
			'step'        => 1,
			'default'     => 1,
			'condition'   => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'space_between', [
			'label'     => __( 'Space Between Slides (px)', 'raw-addons' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 0,
			'max'       => 100,
			'step'      => 1,
			'default'   => 30,
			'condition' => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slider_speed', [
			'label'     => __( 'Transition Speed (ms)', 'raw-addons' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 100,
			'max'       => 5000,
			'step'      => 100,
			'default'   => 600,
			'condition' => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slider_loop', [
			'label'        => __( 'Infinite Loop', 'raw-addons' ),
			'description'  => esc_html__( 'Starts again from the first card after the last one.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slider_autoplay', [
			'label'        => __( 'Autoplay', 'raw-addons' ),
			'description'  => esc_html__( 'Moves to the next card on its own.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'autoplay_delay', [
			'label'       => __( 'Autoplay Delay (ms)', 'raw-addons' ),
			'description' => esc_html__( 'Time each card stays before the slider moves on.', 'raw-addons' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 500,
			'max'         => 15000,
			'step'        => 100,
			'default'     => 4000,
			'condition'   => [ 'enable_slider' => 'yes', 'slider_autoplay' => 'yes' ],
		] );

		$this->add_control( 'pause_on_hover', [
			'label'        => __( 'Pause On Hover', 'raw-addons' ),
			'description'  => esc_html__( 'Pauses autoplay while the pointer is over the slider.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes', 'slider_autoplay' => 'yes' ],
		] );

		$this->add_control( 'show_pagination', [
			'label'        => __( 'Show Pagination', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'show_navigation', [
			'label'        => __( 'Show Navigation Arrows', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — CARD
		   ========================================================= */
		$this->start_controls_section( 'sec_style_card', [
			'label' => __( 'Card', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'accent_color', [
			'label'     => __( 'Accent Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-tm' => '--rawadd-accent: {{VALUE}};' ],
		] );

		$this->add_control( 'card_bg', [
			'label'     => __( 'Card Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-tm-card' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'card_padding', [
			'label'      => __( 'Padding', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', 'em', '%' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-tm-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'card_radius', [
			'label'      => __( 'Border Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-tm-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Border::get_type(), [
			'name'     => 'card_border',
			'selector' => '{{WRAPPER}} .rawadd-tm-card',
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'card_shadow',
			'selector' => '{{WRAPPER}} .rawadd-tm-card',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — QUOTE MARK
		   ========================================================= */
		$this->start_controls_section( 'sec_style_quote', [
			'label' => __( 'Quote Mark', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'quote_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [
				'{{WRAPPER}} .rawadd-tm-quote-mark'     => 'color: {{VALUE}};',
				'{{WRAPPER}} .rawadd-tm-quote-mark svg' => 'fill: {{VALUE}};',
			],
		] );

		$this->add_responsive_control( 'quote_size', [
			'label'      => __( 'Size', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 20, 'max' => 300 ] ],
			'selectors'  => [
				'{{WRAPPER}} .rawadd-tm-quote-mark' => 'font-size: {{SIZE}}{{UNIT}}; line-height: 1;',
			],
		] );

		$this->add_responsive_control( 'quote_spacing', [
			'label'      => __( 'Spacing Below', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-tm-quote-mark' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — REVIEW TEXT
		   ========================================================= */
		$this->start_controls_section( 'sec_style_text', [
			'label' => __( 'Review Text', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'text_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-tm-text' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'text_typography',
			'selector' => '{{WRAPPER}} .rawadd-tm-text',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — STARS
		   ========================================================= */
		$this->start_controls_section( 'sec_style_stars', [
			'label' => __( 'Rating Stars', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'star_color', [
			'label'     => __( 'Empty Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#d1d5db',
			'selectors' => [ '{{WRAPPER}} .rawadd-tm-star' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'star_active_color', [
			'label'     => __( 'Active Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#f59e0b',
			'selectors' => [ '{{WRAPPER}} .rawadd-tm-star.is-on' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'star_size', [
			'label'      => __( 'Size', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 10, 'max' => 50 ] ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-tm-star' => 'font-size: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — AVATAR
		   ========================================================= */
		$this->start_controls_section( 'sec_style_avatar', [
			'label' => __( 'Avatar', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'avatar_size', [
			'label'      => __( 'Size', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 30, 'max' => 160 ] ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-tm-avatar' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; flex: 0 0 {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'avatar_radius', [
			'label'      => __( 'Border Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-tm-avatar, {{WRAPPER}} .rawadd-tm-avatar img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — NAME
		   ========================================================= */
		$this->start_controls_section( 'sec_style_name', [
			'label' => __( 'Name', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'name_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-tm-name' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'name_typography',
			'selector' => '{{WRAPPER}} .rawadd-tm-name',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — ROLE
		   ========================================================= */
		$this->start_controls_section( 'sec_style_role', [
			'label' => __( 'Role / Company', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'role_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-tm-role' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'role_typography',
			'selector' => '{{WRAPPER}} .rawadd-tm-role',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — SLIDER CONTROLS
		   ========================================================= */
		$this->start_controls_section( 'sec_style_slider', [
			'label'     => __( 'Slider Controls', 'raw-addons' ),
			'tab'       => Controls_Manager::TAB_STYLE,
			'condition' => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'arrow_color', [
			'label'     => __( 'Arrow Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ffffff',
			'selectors' => [ '{{WRAPPER}} .rawadd-swiper .swiper-button-next, {{WRAPPER}} .rawadd-swiper .swiper-button-prev' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'arrow_bg', [
			'label'     => __( 'Arrow Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-swiper .swiper-button-next, {{WRAPPER}} .rawadd-swiper .swiper-button-prev' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'arrow_size', [
			'label'      => __( 'Arrow Size', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 24, 'max' => 80 ] ],
			'default'    => [ 'size' => 44 ],
			'selectors'  => [
				'{{WRAPPER}} .rawadd-swiper .swiper-button-next, {{WRAPPER}} .rawadd-swiper .swiper-button-prev'               => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				'{{WRAPPER}} .rawadd-swiper .swiper-button-next::after, {{WRAPPER}} .rawadd-swiper .swiper-button-prev::after' => 'font-size: calc({{SIZE}}{{UNIT}} * 0.4);',
			],
		] );

		$this->add_control( 'dot_color', [
			'label'     => __( 'Pagination Dot Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#cbd5e1',
			'selectors' => [ '{{WRAPPER}} .rawadd-swiper .swiper-pagination-bullet' => 'background-color: {{VALUE}}; opacity: 1;' ],
		] );

		$this->add_control( 'dot_active_color', [
			'label'     => __( 'Pagination Active Dot Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-swiper .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};' ],
		] );

		$this->end_controls_section();
	}

	private function stars( $r ) {
		$r   = max( 0, min( 5, (int) $r ) );
		$out = '<div class="rawadd-tm-stars" aria-label="' . $r . ' out of 5">';
		for ( $i = 1; $i <= 5; $i ++ ) {
			$out .= '<span class="rawadd-tm-star ' . ( $i <= $r ? 'is-on' : '' ) . '">★</span>';
		}
		$out .= '</div>';

		return $out;
	}

	private function render_item_card( $it, $s = [] ) {
		$avatar     = ! empty( $it['avatar']['url'] ) ? $it['avatar']['url'] : \Elementor\Utils::get_placeholder_image_src();
		$item_style = sprintf( '--rawadd-bg-img: url(%s);', esc_url( $avatar ) );
		$quote_icon = $s['quote_icon'] ?? [];
		?>
        <div class="rawadd-tm-card" style="<?php echo esc_attr( $item_style ); ?>">
            <div class="rawadd-tm-quote-mark" aria-hidden="true">
                <span class="elementor-icon">
				<?php
				if ( ! empty( $quote_icon['value'] ) ) {
					\Elementor\Icons_Manager::render_icon( $quote_icon, [ 'aria-hidden' => 'true' ] );
				} else {
					echo '&ldquo;';
				}
				?>
                </span>
            </div>
            <p class="rawadd-tm-text"><?php echo esc_html( $it['review'] ); ?></p>
			<?php
			echo wp_kses(
				$this->stars( $it['rating'] ),
				[
					'div'  => [ 'class' => [], 'aria-label' => [] ],
					'span' => [ 'class' => [] ],
				]
			);
			?>
            <div class="rawadd-tm-person">
                <div class="rawadd-tm-avatar">
                    <img src="<?php echo esc_url( $avatar ); ?>" alt="<?php echo esc_attr( $it['name'] ); ?>"
                         loading="lazy">
                </div>
                <div class="rawadd-tm-meta">
                    <h4 class="rawadd-tm-name"><?php echo esc_html( $it['name'] ); ?></h4>
                    <span class="rawadd-tm-role"><?php echo esc_html( $it['role'] ); ?></span>
                </div>
            </div>
        </div>
		<?php
	}

	private function swiper_options( $s ) {
		$opts = [
			'slidesPerView' => (int) ( $s['slides_per_view_mobile'] ?: 1 ),
			'spaceBetween'  => (int) ( $s['space_between'] ?: 30 ),
			'speed'         => (int) ( $s['slider_speed'] ?: 600 ),
			'loop'          => ( 'yes' === $s['slider_loop'] ),
			'breakpoints'   => [
				768  => [ 'slidesPerView' => (int) ( $s['slides_per_view_tablet'] ?: 2 ) ],
				1025 => [ 'slidesPerView' => (int) ( $s['slides_per_view'] ?: 3 ) ],
			],
			'__pagination'  => ( 'yes' === $s['show_pagination'] ),
			'__navigation'  => ( 'yes' === $s['show_navigation'] ),
		];
		if ( 'yes' === $s['slider_autoplay'] ) {
			$opts['autoplay'] = [
				'delay'                => (int) ( $s['autoplay_delay'] ?: 4000 ),
				'disableOnInteraction' => false,
				'pauseOnMouseEnter'    => ( 'yes' === $s['pause_on_hover'] ),
			];
		}

		return $opts;
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$layout = $s['layout'] ?: 't1';
		$cols   = $s['columns'] ?: '3';
		$items  = $s['items'];
		if ( empty( $items ) ) {
			return;
		}

		$is_slider = ( 'yes' === $s['enable_slider'] );

		//Slider
		if ( $is_slider ) {
			$opts = wp_json_encode( $this->swiper_options( $s ) );
			?>
            <div class="rawadd-tm rawadd-tm-<?php echo esc_attr( $layout ); ?> rawadd-is-slider swiper rawadd-swiper"
                 data-rawadd-swiper="<?php echo esc_attr( $opts ); ?>">
                <div class="swiper-wrapper">
					<?php foreach ( $items as $it ) : ?>
                        <div class="rawadd-tm-item swiper-slide">
							<?php $this->render_item_card( $it, $s ); ?>
                        </div>
					<?php endforeach; ?>
                </div>
				<?php if ( 'yes' === $s['show_pagination'] ) : ?>
                    <div class="swiper-pagination"></div>
				<?php endif; ?>
				<?php if ( 'yes' === $s['show_navigation'] ) : ?>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
				<?php endif; ?>
            </div>
			<?php
		} else {
			// Not Slider
			?>
            <div class="rawadd-tm rawadd-tm-<?php echo esc_attr( $layout ); ?>"
                 data-cols="<?php echo esc_attr( $cols ); ?>"
                 style="--rawadd-cols: <?php echo (int) $cols; ?>;">
				<?php foreach ( $items as $it ) : ?>
                    <div class="rawadd-tm-item">
						<?php $this->render_item_card( $it, $s ); ?>
                    </div>
				<?php endforeach; ?>
            </div>
			<?php
		}
	}
}
