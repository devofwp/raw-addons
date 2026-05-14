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

class Testimonial2 extends ElementorBase {

	/**
	 * Class constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Testimonial-2', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-testimonial';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-testimonial';
	}

//	public function get_categories() {
//		return [ 'mew' ];
//	}

	public function get_keywords() {
		return [ 'testimonial', 'review', 'feedback', 'quote', 'slider', 'carousel' ];
	}

	public function get_script_depends() {
		return [ 'swiper' ];
	}

	public function get_style_depends() {
		return [ 'e-swiper' ];
	}

	protected function register_controls() {

		/* =========================================================
		   CONTENT TAB
		   ========================================================= */
		$this->start_controls_section( 'sec_content', [
			'label' => __( 'Content', 'mew' ),
		] );

		$this->add_control( 'layout', [
			'label'   => __( 'Layout Style', 'mew' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 't1',
			'options' => [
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
			'label'     => __( 'Columns', 'mew' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => '3',
			'options'   => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
			'condition' => [ 'enable_slider!' => 'yes' ],
		] );

		$rep = new Repeater();
		$rep->add_control( 'avatar', [
			'label'   => __( 'Avatar', 'mew' ),
			'type'    => Controls_Manager::MEDIA,
			'default' => [ 'url' => 'https://i.pravatar.cc/300?img=8' ],
		] );
		$rep->add_control( 'name', [
			'label'   => __( 'Name', 'mew' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Devon Lane',
		] );
		$rep->add_control( 'role', [
			'label'   => __( 'Role / Company', 'mew' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'CEO, Studio Co.',
		] );
		$rep->add_control( 'review', [
			'label'   => __( 'Testimonial Text', 'mew' ),
			'type'    => Controls_Manager::TEXTAREA,
			'default' => 'Working with this team felt effortless. They delivered above expectations and the result was beautifully crafted.',
		] );
		$rep->add_control( 'rating', [
			'label'   => __( 'Rating (0–5)', 'mew' ),
			'type'    => Controls_Manager::NUMBER,
			'min'     => 0,
			'max'     => 5,
			'step'    => 1,
			'default' => 5,
		] );

		$this->add_control( 'items', [
			'label'       => __( 'Testimonials', 'mew' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => [
				[
					'name'   => 'Devon Lane',
					'role'   => 'CEO, Studio Co.',
					'avatar' => [ 'url' => 'https://i.pravatar.cc/300?img=8' ],
					'review' => 'A genuinely outstanding experience from start to finish. Their attention to detail elevated the entire project.',
					'rating' => 5
				],
				[
					'name'   => 'Cody Fisher',
					'role'   => 'Founder, Loop Labs',
					'avatar' => [ 'url' => 'https://i.pravatar.cc/300?img=15' ],
					'review' => 'Sharp thinking, beautiful execution. We shipped a product we are proud of and customers immediately noticed.',
					'rating' => 5
				],
				[
					'name'   => 'Eleanor Pena',
					'role'   => 'Director, Northwind',
					'avatar' => [ 'url' => 'https://i.pravatar.cc/300?img=23' ],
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
			'label' => __( 'Slider', 'mew' ),
		] );

		$this->add_control( 'enable_slider', [
			'label'        => __( 'Enable Slider', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'label_on'     => __( 'Yes', 'mew' ),
			'label_off'    => __( 'No', 'mew' ),
			'return_value' => 'yes',
			'default'      => '',
		] );

		$this->add_control( 'slides_per_view', [
			'label'     => __( 'Slides Per View (Desktop)', 'mew' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 1,
			'max'       => 6,
			'step'      => 1,
			'default'   => 3,
			'condition' => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slides_per_view_tablet', [
			'label'     => __( 'Slides Per View (Tablet)', 'mew' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 1,
			'max'       => 6,
			'step'      => 1,
			'default'   => 2,
			'condition' => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slides_per_view_mobile', [
			'label'     => __( 'Slides Per View (Mobile)', 'mew' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 1,
			'max'       => 4,
			'step'      => 1,
			'default'   => 1,
			'condition' => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'space_between', [
			'label'     => __( 'Space Between Slides (px)', 'mew' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 0,
			'max'       => 100,
			'step'      => 1,
			'default'   => 30,
			'condition' => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slider_speed', [
			'label'     => __( 'Transition Speed (ms)', 'mew' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 100,
			'max'       => 5000,
			'step'      => 100,
			'default'   => 600,
			'condition' => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slider_loop', [
			'label'        => __( 'Infinite Loop', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slider_autoplay', [
			'label'        => __( 'Autoplay', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'autoplay_delay', [
			'label'     => __( 'Autoplay Delay (ms)', 'mew' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 500,
			'max'       => 15000,
			'step'      => 100,
			'default'   => 4000,
			'condition' => [ 'enable_slider' => 'yes', 'slider_autoplay' => 'yes' ],
		] );

		$this->add_control( 'pause_on_hover', [
			'label'        => __( 'Pause On Hover', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes', 'slider_autoplay' => 'yes' ],
		] );

		$this->add_control( 'show_pagination', [
			'label'        => __( 'Show Pagination', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'show_navigation', [
			'label'        => __( 'Show Navigation Arrows', 'mew' ),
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
			'label' => __( 'Card', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'accent_color', [
			'label'     => __( 'Accent Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-tm' => '--mew-accent: {{VALUE}};' ],
		] );

		$this->add_control( 'card_bg', [
			'label'     => __( 'Card Background', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-tm-card' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'card_padding', [
			'label'      => __( 'Padding', 'mew' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', 'em', '%' ],
			'selectors'  => [ '{{WRAPPER}} .mew-tm-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'card_radius', [
			'label'      => __( 'Border Radius', 'mew' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .mew-tm-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Border::get_type(), [
			'name'     => 'card_border',
			'selector' => '{{WRAPPER}} .mew-tm-card',
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'card_shadow',
			'selector' => '{{WRAPPER}} .mew-tm-card',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — QUOTE MARK
		   ========================================================= */
		$this->start_controls_section( 'sec_style_quote', [
			'label' => __( 'Quote Mark', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'quote_color', [
			'label'     => __( 'Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-tm-quote-mark' => 'color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'quote_size', [
			'label'      => __( 'Size', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 20, 'max' => 300 ] ],
			'selectors'  => [ '{{WRAPPER}} .mew-tm-quote-mark' => 'font-size: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — REVIEW TEXT
		   ========================================================= */
		$this->start_controls_section( 'sec_style_text', [
			'label' => __( 'Review Text', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'text_color', [
			'label'     => __( 'Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-tm-text' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'text_typography',
			'selector' => '{{WRAPPER}} .mew-tm-text',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — STARS
		   ========================================================= */
		$this->start_controls_section( 'sec_style_stars', [
			'label' => __( 'Rating Stars', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'star_color', [
			'label'     => __( 'Empty Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#d1d5db',
			'selectors' => [ '{{WRAPPER}} .mew-tm-star' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'star_active_color', [
			'label'     => __( 'Active Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#f59e0b',
			'selectors' => [ '{{WRAPPER}} .mew-tm-star.is-on' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'star_size', [
			'label'      => __( 'Size', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 10, 'max' => 50 ] ],
			'selectors'  => [ '{{WRAPPER}} .mew-tm-star' => 'font-size: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — AVATAR
		   ========================================================= */
		$this->start_controls_section( 'sec_style_avatar', [
			'label' => __( 'Avatar', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'avatar_size', [
			'label'      => __( 'Size', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 30, 'max' => 160 ] ],
			'selectors'  => [ '{{WRAPPER}} .mew-tm-avatar' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; flex: 0 0 {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'avatar_radius', [
			'label'      => __( 'Border Radius', 'mew' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .mew-tm-avatar, {{WRAPPER}} .mew-tm-avatar img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — NAME
		   ========================================================= */
		$this->start_controls_section( 'sec_style_name', [
			'label' => __( 'Name', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'name_color', [
			'label'     => __( 'Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-tm-name' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'name_typography',
			'selector' => '{{WRAPPER}} .mew-tm-name',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — ROLE
		   ========================================================= */
		$this->start_controls_section( 'sec_style_role', [
			'label' => __( 'Role / Company', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'role_color', [
			'label'     => __( 'Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-tm-role' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'role_typography',
			'selector' => '{{WRAPPER}} .mew-tm-role',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — SLIDER CONTROLS
		   ========================================================= */
		$this->start_controls_section( 'sec_style_slider', [
			'label'     => __( 'Slider Controls', 'mew' ),
			'tab'       => Controls_Manager::TAB_STYLE,
			'condition' => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'arrow_color', [
			'label'     => __( 'Arrow Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#ffffff',
			'selectors' => [ '{{WRAPPER}} .mew-swiper .swiper-button-next, {{WRAPPER}} .mew-swiper .swiper-button-prev' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'arrow_bg', [
			'label'     => __( 'Arrow Background', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-swiper .swiper-button-next, {{WRAPPER}} .mew-swiper .swiper-button-prev' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'arrow_size', [
			'label'      => __( 'Arrow Size', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 24, 'max' => 80 ] ],
			'default'    => [ 'size' => 44 ],
			'selectors'  => [
				'{{WRAPPER}} .mew-swiper .swiper-button-next, {{WRAPPER}} .mew-swiper .swiper-button-prev'               => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				'{{WRAPPER}} .mew-swiper .swiper-button-next::after, {{WRAPPER}} .mew-swiper .swiper-button-prev::after' => 'font-size: calc({{SIZE}}{{UNIT}} * 0.4);',
			],
		] );

		$this->add_control( 'dot_color', [
			'label'     => __( 'Pagination Dot Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'default'   => '#cbd5e1',
			'selectors' => [ '{{WRAPPER}} .mew-swiper .swiper-pagination-bullet' => 'background-color: {{VALUE}}; opacity: 1;' ],
		] );

		$this->add_control( 'dot_active_color', [
			'label'     => __( 'Pagination Active Dot Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-swiper .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};' ],
		] );

		$this->end_controls_section();
	}

	private function stars( $r ) {
		$r   = max( 0, min( 5, (int) $r ) );
		$out = '<div class="mew-tm-stars" aria-label="' . $r . ' out of 5">';
		for ( $i = 1; $i <= 5; $i ++ ) {
			$out .= '<span class="mew-tm-star ' . ( $i <= $r ? 'is-on' : '' ) . '">★</span>';
		}
		$out .= '</div>';

		return $out;
	}

	private function render_item_card( $it ) {
		$avatar     = ! empty( $it['avatar']['url'] ) ? $it['avatar']['url'] : 'https://i.pravatar.cc/300?img=5';
		$item_style = sprintf( '--mew-bg-img: url(%s);', esc_url( $avatar ) );
		?>
        <div class="mew-tm-card" style="<?php echo esc_attr( $item_style ); ?>">
            <div class="mew-tm-quote-mark" aria-hidden="true">“</div>
            <p class="mew-tm-text"><?php echo esc_html( $it['review'] ); ?></p>
			<?php echo $this->stars( $it['rating'] ); ?>
            <div class="mew-tm-person">
                <div class="mew-tm-avatar">
                    <img src="<?php echo esc_url( $avatar ); ?>" alt="<?php echo esc_attr( $it['name'] ); ?>"
                         loading="lazy">
                </div>
                <div class="mew-tm-meta">
                    <h4 class="mew-tm-name"><?php echo esc_html( $it['name'] ); ?></h4>
                    <span class="mew-tm-role"><?php echo esc_html( $it['role'] ); ?></span>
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

		if ( $is_slider ) {
			$opts = wp_json_encode( $this->swiper_options( $s ) );
			?>
            <div class="mew-tm mew-tm-<?php echo esc_attr( $layout ); ?> mew-is-slider swiper mew-swiper"
                 data-mew-swiper="<?php echo esc_attr( $opts ); ?>">
                <div class="swiper-wrapper">
					<?php foreach ( $items as $it ) : ?>
                        <div class="mew-tm-item swiper-slide">
							<?php $this->render_item_card( $it ); ?>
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
			?>
            <div class="mew-tm mew-tm-<?php echo esc_attr( $layout ); ?>" data-cols="<?php echo esc_attr( $cols ); ?>"
                 style="--mew-cols: <?php echo (int) $cols; ?>;">
				<?php foreach ( $items as $it ) : ?>
                    <div class="mew-tm-item">
						<?php $this->render_item_card( $it ); ?>
                    </div>
				<?php endforeach; ?>
            </div>
			<?php
		}
	}
}
