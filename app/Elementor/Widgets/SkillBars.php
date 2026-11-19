<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SkillBars extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Skill Bars', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-skill-bars';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-trending-up';
	}

	public function get_keywords() {
		return [ 'skill', 'bar', 'progress', 'percent', 'rating', 'level', 'meter' ];
	}

	protected function register_controls() {

		/* =========================================================
		   CONTENT TAB
		   ========================================================= */
		$this->start_controls_section( 'sec_content', [
			'label' => __( 'Content', 'raw-addons' ),
		] );

		$this->add_control( 'layout', [
			'label'   => __( 'Layout Style', 'raw-addons' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'l1',
			'options' => [
				'l1'  => 'Layout 01 — Classic Horizontal',
				'l2'  => 'Layout 02 — Striped Animated',
				'l3'  => 'Layout 03 — Outline Inverse',
				'l4'  => 'Layout 04 — Segmented Blocks',
				'l5'  => 'Layout 05 — Circular Progress',
				'l6'  => 'Layout 06 — Vertical EQ',
				'l7'  => 'Layout 07 — Dots Row',
				'l8'  => 'Layout 08 — Icon Card',
				'l9'  => 'Layout 09 — Thin Line',
				'l10' => 'Layout 10 — Neon Dark',
				'l11' => 'Layout 11 — Gradient Pill',
				'l12' => 'Layout 12 — Hexagon Badge',
			],
		] );

		$this->add_control( 'columns', [
			'label'       => __( 'Columns', 'raw-addons' ),
			'description' => esc_html__( 'Number of skills shown side by side in each row.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => '1',
			'options'     => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
		] );

		$rep = new Repeater();
		$rep->add_control( 'name', [
			'label'   => __( 'Skill Name', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Photoshop',
		] );
		$rep->add_control( 'percent', [
			'label'       => __( 'Percentage', 'raw-addons' ),
			'description' => esc_html__( 'How full the bar is, 0–100. Fills when scrolled into view on the live page.', 'raw-addons' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 0,
			'max'         => 100,
			'step'        => 1,
			'default'     => 85,
		] );
		$rep->add_control( 'icon', [
			'label'       => __( 'Icon', 'raw-addons' ),
			'description' => esc_html__( 'Shown before the skill name. Leave empty for no icon.', 'raw-addons' ),
			'type'        => Controls_Manager::ICONS,
		] );

		$this->add_control( 'skills', [
			'label'       => __( 'Skills', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ name }}} — {{{ percent }}}%',
			'default'     => [
				[ 'name' => 'Photoshop',   'percent' => 90 ],
				[ 'name' => 'Illustrator', 'percent' => 80 ],
				[ 'name' => 'Figma',       'percent' => 95 ],
				[ 'name' => 'Webflow',     'percent' => 70 ],
			],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — TRACK
		   ========================================================= */
		$this->start_controls_section( 'sec_style_track', [
			'label' => __( 'Track', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'track_color', [
			'label'       => __( 'Track Color', 'raw-addons' ),
			'description' => esc_html__( 'Color of the unfilled part of each bar.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
			'selectors'   => [ '{{WRAPPER}} .rawadd-sk' => '--rawadd-track: {{VALUE}};' ],
		] );

		$this->add_control( 'accent_color', [
			'label'       => __( 'Accent Color', 'raw-addons' ),
			'description' => esc_html__( 'Color of the filled part of each bar, also used for highlights.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
			'selectors'   => [ '{{WRAPPER}} .rawadd-sk' => '--rawadd-accent: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'item_gap', [
			'label'      => __( 'Item Spacing', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-sk' => 'gap: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — NAME
		   ========================================================= */
		$this->start_controls_section( 'sec_style_name', [
			'label' => __( 'Skill Name', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'name_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-sk-name' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'name_typography',
			'selector' => '{{WRAPPER}} .rawadd-sk-name',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — PERCENT
		   ========================================================= */
		$this->start_controls_section( 'sec_style_percent', [
			'label' => __( 'Percentage', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'percent_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-sk-percent' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'percent_typography',
			'selector' => '{{WRAPPER}} .rawadd-sk-percent',
		] );

		$this->end_controls_section();

		/* =========================================================
		   STYLE — ICON
		   ========================================================= */
		$this->start_controls_section( 'sec_style_icon', [
			'label' => __( 'Icon', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'icon_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [
				'{{WRAPPER}} .rawadd-sk-icon'           => 'color: {{VALUE}};',
				'{{WRAPPER}} .rawadd-sk-icon svg'       => 'fill: {{VALUE}};',
				'{{WRAPPER}} .rawadd-sk-icon svg path'  => 'fill: {{VALUE}};',
			],
		] );

		$this->add_control( 'icon_size', [
			'label'      => __( 'Size', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 10, 'max' => 60 ] ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-sk-icon' => 'font-size: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();
	}

	private function render_skill( $skill ) {
		$name        = $skill['name'];
		$percent     = max( 0, min( 100, (int) ( $skill['percent'] ?? 0 ) ) );
		$dots_filled = (int) ceil( $percent / 10 );
		$has_icon    = ! empty( $skill['icon']['value'] );
		?>
        <div class="rawadd-sk-item">
            <div class="rawadd-sk-card"
                 style="--rawadd-percent:<?php echo (int) $percent; ?>;--rawadd-percent-w:<?php echo (int) $percent; ?>%;">
                <div class="rawadd-sk-header">
					<?php if ( $has_icon ) : ?>
                        <span class="rawadd-sk-icon">
                            <?php Icons_Manager::render_icon( $skill['icon'], [ 'aria-hidden' => 'true' ] ); ?>
                        </span>
					<?php endif; ?>
                    <span class="rawadd-sk-name"><?php echo esc_html( $name ); ?></span>
                    <span class="rawadd-sk-percent"><?php echo (int) $percent; ?>%</span>
                </div>
                <div class="rawadd-sk-track" role="progressbar"
                     data-percent="<?php echo (int) $percent; ?>"
                     aria-valuenow="<?php echo (int) $percent; ?>"
                     aria-valuemin="0" aria-valuemax="100"
                     aria-label="<?php echo esc_attr( $name ); ?>">
                    <div class="rawadd-sk-fill"></div>
                    <div class="rawadd-sk-dots" aria-hidden="true">
						<?php for ( $i = 1; $i <= 10; $i ++ ) : ?>
                            <span class="rawadd-sk-dot<?php echo $i <= $dots_filled ? ' is-on' : ''; ?>"></span>
						<?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
		<?php
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$layout = $s['layout'] ?: 'l1';
		$cols   = $s['columns'] ?: '1';
		$skills = $s['skills'];
		if ( empty( $skills ) ) {
			return;
		}
		?>
        <div class="rawadd-sk rawadd-sk-<?php echo esc_attr( $layout ); ?>"
             data-cols="<?php echo esc_attr( $cols ); ?>"
             style="--rawadd-cols:<?php echo (int) $cols; ?>;">
			<?php foreach ( $skills as $skill ) : ?>
				<?php $this->render_skill( $skill ); ?>
			<?php endforeach; ?>
        </div>
		<?php
	}
}
