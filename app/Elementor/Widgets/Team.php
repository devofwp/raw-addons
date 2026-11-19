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
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Team extends ElementorBase {

	/**
	 * Class constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Team', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-team';
		$this->raw_addons_icon = 'lucide-users';
		parent::__construct( $data, $args );
	}

	/*	public function get_icon() {
			return 'eicon-person';
		}

		public function get_categories() {
			return [ 'raw-addons' ];
		}*/

	public function get_keywords() {
		return [ 'team', 'member', 'staff', 'people', 'slider', 'carousel' ];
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
			'label' => __( 'Content', 'raw-addons' ),
		] );

		$this->add_control( 'layout', [
			'label'       => __( 'Layout Style', 'raw-addons' ),
			'description' => esc_html__( 'Changes the member card design and where the social icons appear.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'l1',
			'options'     => [
				'l1'  => 'Layout 01 — Hover Overlay',
				'l2'  => 'Layout 02 — Circular Minimal',
				'l3'  => 'Layout 03 — Diagonal Split',
				'l4'  => 'Layout 04 — Floating Info',
				'l5'  => 'Layout 05 — Polaroid',
				'l6'  => 'Layout 06 — Glassmorphism',
				'l7'  => 'Layout 07 — Slide Reveal',
				'l8'  => 'Layout 08 — Horizontal Card',
				'l9'  => 'Layout 09 — Hexagon Shape',
				'l10' => 'Layout 10 — Gradient Frame',
				'l11' => 'Layout 11 — Neon Dark',
				'l12' => 'Layout 12 — Magazine Style',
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

		$rep = new Repeater();
		$rep->add_control( 'image', [
			'label'   => __( 'Photo', 'raw-addons' ),
			'type'    => Controls_Manager::MEDIA,
			'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
		] );
		$rep->add_control( 'name', [
			'label'   => __( 'Name', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Jane Cooper',
		] );
		$rep->add_control( 'role', [
			'label'   => __( 'Role', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Product Designer',
		] );
		$rep->add_control( 'bio', [
			'label'       => __( 'Short Bio', 'raw-addons' ),
			'description' => esc_html__( 'Short text below the role. Leave empty to hide it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXTAREA,
			'default'     => 'Crafting human-centered experiences with a passion for clarity.',
		] );
		$rep->add_control( 'facebook', [ 'label' => 'Facebook URL', 'description' => esc_html__( 'Leave empty to hide this icon.', 'raw-addons' ), 'type' => Controls_Manager::URL ] );
		$rep->add_control( 'twitter', [ 'label' => 'Twitter URL', 'description' => esc_html__( 'Leave empty to hide this icon.', 'raw-addons' ), 'type' => Controls_Manager::URL ] );
		$rep->add_control( 'linkedin', [ 'label' => 'LinkedIn URL', 'description' => esc_html__( 'Leave empty to hide this icon.', 'raw-addons' ), 'type' => Controls_Manager::URL ] );
		$rep->add_control( 'instagram', [ 'label' => 'Instagram URL', 'description' => esc_html__( 'Leave empty to hide this icon.', 'raw-addons' ), 'type' => Controls_Manager::URL ] );

		$this->add_control( 'members', [
			'label'       => __( 'Team Members', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => [
				[
					'name'  => 'Jane Cooper',
					'role'  => 'Product Designer',
					'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
					'bio'   => 'Designs that make sense — clean, useful, delightful.'
				],
				[
					'name'  => 'Alex Morgan',
					'role'  => 'Lead Developer',
					'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
					'bio'   => 'Code that scales. Coffee that fuels.'
				],
				[
					'name'  => 'Sara Lin',
					'role'  => 'Marketing Head',
					'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
					'bio'   => 'Storytelling for brands that mean something.'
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
			'description'  => esc_html__( 'Shows the members in a swipeable carousel instead of a grid.', 'raw-addons' ),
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
			'description' => esc_html__( 'Cards visible at once on screens from 768px to 1024px.', 'raw-addons' ),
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
			'label'       => __( 'Transition Speed (ms)', 'raw-addons' ),
			'description' => esc_html__( 'How long the slide animation takes, in milliseconds.', 'raw-addons' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 100,
			'max'         => 5000,
			'step'        => 100,
			'default'     => 600,
			'condition'   => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slider_loop', [
			'label'        => __( 'Infinite Loop', 'raw-addons' ),
			'description'  => esc_html__( 'After the last slide, the carousel continues from the first.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'slider_autoplay', [
			'label'        => __( 'Autoplay', 'raw-addons' ),
			'description'  => esc_html__( 'Moves to the next slide on its own.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'autoplay_delay', [
			'label'       => __( 'Autoplay Delay (ms)', 'raw-addons' ),
			'description' => esc_html__( 'Milliseconds between slides. Applies only when Autoplay is on.', 'raw-addons' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 500,
			'max'         => 15000,
			'step'        => 100,
			'default'     => 4000,
			'condition'   => [ 'enable_slider' => 'yes', 'slider_autoplay' => 'yes' ],
		] );

		$this->add_control( 'pause_on_hover', [
			'label'        => __( 'Pause On Hover', 'raw-addons' ),
			'description'  => esc_html__( 'Autoplay pauses while the pointer is over the carousel.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes', 'slider_autoplay' => 'yes' ],
		] );

		$this->add_control( 'show_pagination', [
			'label'        => __( 'Show Pagination', 'raw-addons' ),
			'description'  => esc_html__( 'Shows dots below the carousel for jumping between slides.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => [ 'enable_slider' => 'yes' ],
		] );

		$this->add_control( 'show_navigation', [
			'label'        => __( 'Show Navigation Arrows', 'raw-addons' ),
			'description'  => esc_html__( 'Shows previous and next arrows on the carousel.', 'raw-addons' ),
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
			'selectors' => [ '{{WRAPPER}} .rawadd-team' => '--rawadd-accent: {{VALUE}};' ],
		] );

		$this->add_control( 'card_bg', [
			'label'     => __( 'Card Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-team-card' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'card_padding', [
			'label'      => __( 'Padding', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', 'em', '%' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-team-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'card_radius', [
			'label'      => __( 'Border Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-team-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ],
		] );

		$this->add_group_control( Group_Control_Border::get_type(), [
			'name'     => 'card_border',
			'selector' => '{{WRAPPER}} .rawadd-team-card',
		] );

		$this->add_group_control( Group_Control_Box_Shadow::get_type(), [
			'name'     => 'card_shadow',
			'selector' => '{{WRAPPER}} .rawadd-team-card',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — IMAGE
		   ========================================================= */
		$this->start_controls_section( 'sec_style_image', [
			'label' => __( 'Image', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_responsive_control( 'image_height', [
			'label'      => __( 'Image Height', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px', 'vh' ],
			'range'      => [ 'px' => [ 'min' => 80, 'max' => 600 ] ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-team-photo' => 'height: {{SIZE}}{{UNIT}}; aspect-ratio: auto;' ],
		] );

		$this->add_responsive_control( 'image_radius', [
			'label'      => __( 'Image Border Radius', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-team-photo, {{WRAPPER}} .rawadd-team-photo img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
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
			'selectors' => [ '{{WRAPPER}} .rawadd-team-name' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'name_typography',
			'selector' => '{{WRAPPER}} .rawadd-team-name',
		] );

		$this->add_responsive_control( 'name_margin', [
			'label'      => __( 'Margin', 'raw-addons' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', 'em' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-team-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — ROLE
		   ========================================================= */
		$this->start_controls_section( 'sec_style_role', [
			'label' => __( 'Role', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'role_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-team-role' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'role_typography',
			'selector' => '{{WRAPPER}} .rawadd-team-role',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — BIO
		   ========================================================= */
		$this->start_controls_section( 'sec_style_bio', [
			'label' => __( 'Bio', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'bio_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-team-bio' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'bio_typography',
			'selector' => '{{WRAPPER}} .rawadd-team-bio',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — SOCIAL ICONS
		   ========================================================= */
		$this->start_controls_section( 'sec_style_social', [
			'label' => __( 'Social Icons', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'social_size', [
			'label'      => __( 'Size', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 20, 'max' => 80 ] ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-soc' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_control( 'social_color', [
			'label'     => __( 'Icon Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-soc' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'social_bg', [
			'label'     => __( 'Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-soc' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'social_hover_color', [
			'label'     => __( 'Hover Icon Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-soc:hover' => 'color: {{VALUE}};' ],
		] );

		$this->add_control( 'social_hover_bg', [
			'label'     => __( 'Hover Background', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-soc:hover' => 'background-color: {{VALUE}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — SLIDER NAV / PAGINATION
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
			'default'   => '#6366f1',
			'selectors' => [ '{{WRAPPER}} .rawadd-swiper .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};' ],
		] );

		$this->end_controls_section();
	}

	private function social_icons( $m ) {
		$out      = '';
		$networks = [ 'facebook' => 'f', 'twitter' => 't', 'linkedin' => 'in', 'instagram' => 'ig' ];
		foreach ( $networks as $key => $label ) {
			$url = isset( $m[ $key ]['url'] ) ? trim( $m[ $key ]['url'] ) : '';
			if ( '' !== $url && '#' !== $url ) {
				$out .= sprintf(
					'<a href="%s" class="rawadd-soc rawadd-soc-%s" target="_blank" rel="noopener" aria-label="%s">%s</a>',
					esc_url( $url ), esc_attr( $key ), esc_attr( $key ), esc_html( strtoupper( $label ) )
				);
			}
		}
		// Sample icons only in the editor preview, so live pages never show dead `#` links.
		if ( ! $out && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			$out = '<a href="#" class="rawadd-soc rawadd-soc-facebook"  aria-label="Facebook">F</a>';
			$out .= '<a href="#" class="rawadd-soc rawadd-soc-twitter"   aria-label="Twitter">T</a>';
			$out .= '<a href="#" class="rawadd-soc rawadd-soc-linkedin"  aria-label="LinkedIn">IN</a>';
			$out .= '<a href="#" class="rawadd-soc rawadd-soc-instagram" aria-label="Instagram">IG</a>';
		}

		return $out;
	}

	private function render_member_card( $m ) {
		$img    = ! empty( $m['image']['url'] ) ? $m['image']['url'] : \Elementor\Utils::get_placeholder_image_src();
		$name   = $m['name'];
		$role   = $m['role'];
		$bio    = $m['bio'];
		$social = $this->social_icons( $m );
		?>
        <div class="rawadd-team-card">
            <div class="rawadd-team-photo">
                <img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
                <div class="rawadd-team-photo-overlay"></div>
                <?php if ( $social ) : ?><div class="rawadd-team-social"><?php echo $social; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in social_icons() from esc_url()/esc_attr()/esc_html() parts and static markup. ?></div><?php endif; ?>
            </div>
            <div class="rawadd-team-info">
                <h3 class="rawadd-team-name"><?php echo esc_html( $name ); ?></h3>
                <span class="rawadd-team-role"><?php echo esc_html( $role ); ?></span>
				<?php if ( $bio ) : ?><p class="rawadd-team-bio"><?php echo esc_html( $bio ); ?></p><?php endif; ?>
                <?php if ( $social ) : ?><div class="rawadd-team-social-inline"><?php echo $social; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built in social_icons() from esc_url()/esc_attr()/esc_html() parts and static markup. ?></div><?php endif; ?>
            </div>
        </div>
		<?php
	}

	private function swiper_options( $s ) {
		$opts = [
			'slidesPerView' => (int) ( $s['slides_per_view_mobile'] ?: 1 ),
			'spaceBetween'  => ( isset( $s['space_between'] ) && '' !== $s['space_between'] ) ? (int) $s['space_between'] : 30, // 0 is a valid gap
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
		$s       = $this->get_settings_for_display();
		$layout  = $s['layout'] ?: 'l1';
		$cols    = $s['columns'] ?: '3';
		$members = $s['members'];
		if ( empty( $members ) ) {
			return;
		}

		$is_slider = ( 'yes' === $s['enable_slider'] );

		if ( $is_slider ) {
			$opts = wp_json_encode( $this->swiper_options( $s ) );
			?>
            <div class="rawadd-team rawadd-team-<?php echo esc_attr( $layout ); ?> rawadd-is-slider swiper rawadd-swiper"
                 data-rawadd-swiper="<?php echo esc_attr( $opts ); ?>">
                <div class="swiper-wrapper">
					<?php foreach ( $members as $m ) : ?>
                        <div class="rawadd-team-item swiper-slide">
							<?php $this->render_member_card( $m ); ?>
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
            <div class="rawadd-team rawadd-team-<?php echo esc_attr( $layout ); ?>"
                 data-cols="<?php echo esc_attr( $cols ); ?>" style="--rawadd-cols: <?php echo (int) $cols; ?>;">
				<?php foreach ( $members as $m ) : ?>
                    <div class="rawadd-team-item">
						<?php $this->render_member_card( $m ); ?>
                    </div>
				<?php endforeach; ?>
            </div>
			<?php
		}
	}
}