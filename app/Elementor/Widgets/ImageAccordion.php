<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ImageAccordion extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Image Accordion', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-image-accordion';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-image-rollover';
	}

	public function get_keywords() {
		return [ 'image', 'accordion', 'gallery', 'hover', 'expand', 'slats' ];
	}

	protected function register_controls() {

		/* CONTENT */
		$this->start_controls_section( 'sec_content', [ 'label' => __( 'Content', 'mew' ) ] );

		$this->add_control( 'layout', [
			'label'   => __( 'Layout Style', 'mew' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'l1',
			'options' => [
				'l1'  => 'Layout 01 — Horizontal Classic',
				'l2'  => 'Layout 02 — Vertical Stack',
				'l3'  => 'Layout 03 — Skewed Slats',
				'l4'  => 'Layout 04 — Rounded Slats',
				'l5'  => 'Layout 05 — Dark Frame',
				'l6'  => 'Layout 06 — Bottom Caption',
				'l7'  => 'Layout 07 — Rotated Title',
				'l8'  => 'Layout 08 — Dim Overlay',
				'l9'  => 'Layout 09 — Gradient Veil',
				'l10' => 'Layout 10 — Bordered Tiles',
				'l11' => 'Layout 11 — Hover Zoom',
				'l12' => 'Layout 12 — Vertical Strips',
			],
		] );

		$this->add_control( 'trigger', [
			'label'   => __( 'Trigger', 'mew' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'hover',
			'options' => [ 'hover' => 'Hover', 'click' => 'Click' ],
		] );

		$this->add_responsive_control( 'height', [
			'label'      => __( 'Height', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px', 'vh' ],
			'range'      => [
				'px' => [ 'min' => 200, 'max' => 900 ],
				'vh' => [ 'min' => 20, 'max' => 100 ],
			],
			'default'    => [ 'size' => 480, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .mew-ia' => '--mew-height: {{SIZE}}{{UNIT}};' ],
		] );

		$rep = new Repeater();
		$rep->add_control( 'image', [
			'label'   => __( 'Image', 'mew' ),
			'type'    => Controls_Manager::MEDIA,
			'default' => [ 'url' => 'https://picsum.photos/seed/ia1/900/700' ],
		] );
		$rep->add_control( 'title', [
			'label'   => __( 'Title', 'mew' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Modern Design',
		] );
		$rep->add_control( 'desc', [
			'label'   => __( 'Description', 'mew' ),
			'type'    => Controls_Manager::TEXTAREA,
			'default' => 'A thoughtful approach to layout and detail.',
		] );
		$rep->add_control( 'btn_text', [
			'label'   => __( 'Button Text', 'mew' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Read More',
		] );
		$rep->add_control( 'link', [
			'label'   => __( 'Link', 'mew' ),
			'type'    => Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );

		$this->add_control( 'items', [
			'label'       => __( 'Items', 'mew' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'title' => 'Studio',     'desc' => 'Where ideas begin to take form.',      'image' => [ 'url' => 'https://picsum.photos/seed/ia1/900/700' ] ],
				[ 'title' => 'Workshop',   'desc' => 'Hands-on craft, every detail by hand.', 'image' => [ 'url' => 'https://picsum.photos/seed/ia2/900/700' ] ],
				[ 'title' => 'Gallery',    'desc' => 'A curated showcase of finished work.',  'image' => [ 'url' => 'https://picsum.photos/seed/ia3/900/700' ] ],
				[ 'title' => 'Production', 'desc' => 'Where vision becomes reality.',         'image' => [ 'url' => 'https://picsum.photos/seed/ia4/900/700' ] ],
			],
		] );

		$this->end_controls_section();

		/* STYLE */
		$this->start_controls_section( 'sec_style', [
			'label' => __( 'Style', 'mew' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'accent_color', [
			'label'     => __( 'Accent Color', 'mew' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .mew-ia' => '--mew-accent: {{VALUE}};' ],
		] );

		$this->add_control( 'radius', [
			'label'      => __( 'Border Radius', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
			'default'    => [ 'size' => 16, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .mew-ia' => '--mew-radius: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_control( 'gap', [
			'label'      => __( 'Item Gap', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
			'default'    => [ 'size' => 8, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .mew-ia' => 'gap: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'title_typography',
			'label'    => __( 'Title Typography', 'mew' ),
			'selector' => '{{WRAPPER}} .mew-ia-title',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$layout  = $s['layout'] ?: 'l1';
		$trigger = ( 'click' === $s['trigger'] ) ? 'click' : 'hover';
		$items   = $s['items'];
		if ( empty( $items ) ) {
			return;
		}
		?>
        <div class="mew-ia mew-ia-<?php echo esc_attr( $layout ); ?>" data-trigger="<?php echo esc_attr( $trigger ); ?>">
			<?php foreach ( $items as $i => $item ) :
				$img       = ! empty( $item['image']['url'] ) ? $item['image']['url'] : 'https://picsum.photos/seed/ia/900/700';
				$link      = ! empty( $item['link']['url'] ) ? $item['link']['url'] : '';
				$link_atts = '';
				if ( ! empty( $item['link']['is_external'] ) ) {
					$link_atts .= ' target="_blank"';
				}
				if ( ! empty( $item['link']['nofollow'] ) ) {
					$link_atts .= ' rel="nofollow"';
				}
				?>
                <div class="mew-ia-item<?php echo 0 === $i ? ' is-active' : ''; ?>" tabindex="0">
                    <img class="mew-ia-img" src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
                    <div class="mew-ia-content">
                        <h3 class="mew-ia-title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['desc'] ) ) : ?>
                            <p class="mew-ia-desc"><?php echo esc_html( $item['desc'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $item['btn_text'] ) && $link ) : ?>
                            <a class="mew-ia-btn" href="<?php echo esc_url( $link ); ?>"<?php echo $link_atts; ?>>
								<?php echo esc_html( $item['btn_text'] ); ?>
                            </a>
						<?php endif; ?>
                    </div>
                </div>
			<?php endforeach; ?>
        </div>
		<?php
	}
}
