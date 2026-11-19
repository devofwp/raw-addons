<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AdvancedHeading extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Advanced Heading', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-advanced-heading';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-heading';
	}

	public function get_keywords() {
		return [ 'heading', 'title', 'highlight', 'gradient', 'animated', 'text' ];
	}

	protected function register_controls() {

		/* CONTENT */
		$this->start_controls_section( 'sec_content', [ 'label' => __( 'Content', 'raw-addons' ) ] );

		$this->add_control( 'layout', [
			'label'       => __( 'Layout Style', 'raw-addons' ),
			'description' => esc_html__( 'Changes the heading’s decoration style; Layout 09 adds a number prefix.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'l1',
			'options'     => [
				'l1'  => 'Layout 01 — Underline Accent',
				'l2'  => 'Layout 02 — Side Bar Left',
				'l3'  => 'Layout 03 — Gradient Text',
				'l4'  => 'Layout 04 — Brush Highlight',
				'l5'  => 'Layout 05 — Box Behind Word',
				'l6'  => 'Layout 06 — Decorated Lines',
				'l7'  => 'Layout 07 — Outline Stroke',
				'l8'  => 'Layout 08 — Boxed Heading',
				'l9'  => 'Layout 09 — Number Prefix',
				'l10' => 'Layout 10 — Quote Mark',
				'l11' => 'Layout 11 — Slanted Ribbon',
				'l12' => 'Layout 12 — Two-Tone Split',
			],
		] );

		$this->add_control( 'sub_heading', [
			'label'       => __( 'Subheading', 'raw-addons' ),
			'description' => esc_html__( 'Short line shown before the heading. Leave empty to hide it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'OUR EXPERTISE',
			'label_block' => true,
		] );

		$this->add_control( 'heading', [
			'label'       => __( 'Heading', 'raw-addons' ),
			'description' => esc_html__( 'Line breaks you type are kept on the page.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXTAREA,
			'default'     => 'Crafting beautiful experiences that work',
			'label_block' => true,
		] );

		$this->add_control( 'highlight_word', [
			'label'       => __( 'Highlight Word(s)', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'beautiful',
			'description' => __( 'First occurrence is wrapped in a highlight span.', 'raw-addons' ),
			'label_block' => true,
		] );

		$this->add_control( 'description', [
			'label'       => __( 'Description', 'raw-addons' ),
			'description' => esc_html__( 'Paragraph shown below the heading. Leave empty to hide it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXTAREA,
			'default'     => '',
			'label_block' => true,
		] );

		$this->add_control( 'number_text', [
			'label'       => __( 'Number Text', 'raw-addons' ),
			'description' => esc_html__( 'Number shown before the heading in Layout 09. Leave empty to hide it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => '01',
			'condition'   => [ 'layout' => 'l9' ],
		] );

		$this->add_control( 'heading_tag', [
			'label'       => __( 'Heading Tag', 'raw-addons' ),
			'description' => esc_html__( 'HTML tag for the heading; matters for SEO, not visual size.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'h2',
			'options'     => [
				'h1'  => 'H1', 'h2' => 'H2', 'h3' => 'H3',
				'h4'  => 'H4', 'h5' => 'H5', 'h6' => 'H6',
				'div' => 'div', 'p' => 'p',
			],
		] );

		$this->add_responsive_control( 'alignment', [
			'label'     => __( 'Alignment', 'raw-addons' ),
			'type'      => Controls_Manager::CHOOSE,
			'options'   => [
				'left'   => [ 'title' => __( 'Left', 'raw-addons' ),   'icon' => 'eicon-text-align-left' ],
				'center' => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
				'right'  => [ 'title' => __( 'Right', 'raw-addons' ),  'icon' => 'eicon-text-align-right' ],
			],
			'default'   => 'left',
			'selectors' => [ '{{WRAPPER}} .rawadd-ah' => 'text-align: {{VALUE}};' ],
		] );

		$this->end_controls_section();

		/* STYLE — SUBHEADING */
		$this->start_controls_section( 'sec_style_sub', [
			'label' => __( 'Subheading', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'sub_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-ah-sub' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'sub_typography',
			'selector' => '{{WRAPPER}} .rawadd-ah-sub',
		] );

		$this->end_controls_section();

		/* STYLE — HEADING */
		$this->start_controls_section( 'sec_style_heading', [
			'label' => __( 'Heading', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'heading_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-ah-title' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'heading_typography',
			'selector' => '{{WRAPPER}} .rawadd-ah-title',
		] );

		$this->end_controls_section();

		/* STYLE — HIGHLIGHT */
		$this->start_controls_section( 'sec_style_highlight', [
			'label' => __( 'Highlight Accent', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'accent_color', [
			'label'       => __( 'Accent Color', 'raw-addons' ),
			'description' => esc_html__( 'Colours the highlighted word and the layout’s decorative accents.', 'raw-addons' ),
			'type'        => Controls_Manager::COLOR,
			'selectors'   => [ '{{WRAPPER}} .rawadd-ah' => '--rawadd-accent: {{VALUE}};' ],
		] );

		$this->end_controls_section();

		/* STYLE — DESCRIPTION */
		$this->start_controls_section( 'sec_style_desc', [
			'label' => __( 'Description', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'desc_color', [
			'label'     => __( 'Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-ah-desc' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'desc_typography',
			'selector' => '{{WRAPPER}} .rawadd-ah-desc',
		] );

		$this->end_controls_section();
	}

	private function apply_highlight( $text, $word ) {
		$text = esc_html( $text );
		$word = trim( $word );
		if ( $word === '' ) {
			return nl2br( $text );
		}
		$escaped = preg_quote( esc_html( $word ), '/' );
		$text    = preg_replace(
			'/(' . $escaped . ')/iu',
			'<span class="rawadd-ah-hl"><span>$1</span></span>',
			$text,
			1
		);
		return nl2br( $text );
	}

	protected function render() {
		$s            = $this->get_settings_for_display();
		$layout       = $s['layout'] ?: 'l1';
		$tag          = in_array( $s['heading_tag'], [ 'h1','h2','h3','h4','h5','h6','div','p' ], true ) ? $s['heading_tag'] : 'h2';
		$heading_html = $this->apply_highlight( (string) $s['heading'], (string) $s['highlight_word'] );
		?>
        <div class="rawadd-ah rawadd-ah-<?php echo esc_attr( $layout ); ?>">
			<?php if ( 'l9' === $layout && ! empty( $s['number_text'] ) ) : ?>
                <span class="rawadd-ah-num"><?php echo esc_html( $s['number_text'] ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $s['sub_heading'] ) ) : ?>
                <span class="rawadd-ah-sub"><?php echo esc_html( $s['sub_heading'] ); ?></span>
			<?php endif; ?>
            <<?php echo esc_html( $tag ); ?> class="rawadd-ah-title"><?php echo wp_kses( $heading_html, [ 'span' => [ 'class' => [] ], 'br' => [] ] ); ?></<?php echo esc_html( $tag ); ?>>
			<?php if ( ! empty( $s['description'] ) ) : ?>
                <p class="rawadd-ah-desc"><?php echo nl2br( esc_html( $s['description'] ) ); ?></p>
			<?php endif; ?>
        </div>
		<?php
	}
}
