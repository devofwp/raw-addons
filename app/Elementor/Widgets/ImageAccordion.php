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
		return 'lucide-images';
	}

	public function get_keywords() {
		return [ 'image', 'accordion', 'gallery', 'hover', 'expand', 'slats' ];
	}

	protected function register_controls() {

		/* CONTENT */
		$this->start_controls_section( 'sec_content', [ 'label' => __( 'Content', 'raw-addons' ) ] );

		$this->add_control( 'layout', [
			'label'       => __( 'Layout Style', 'raw-addons' ),
			'description' => esc_html__( 'Changes how the panels are arranged and how the active one looks.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'l1',
			'options'     => [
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
			'label'       => __( 'Trigger', 'raw-addons' ),
			'description' => esc_html__( 'Opens a panel when the visitor hovers over it or clicks it.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'hover',
			'options'     => [ 'hover' => 'Hover', 'click' => 'Click' ],
		] );

		$this->add_responsive_control( 'height', [
			'label'      => __( 'Height', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px', 'vh' ],
			'range'      => [
				'px' => [ 'min' => 200, 'max' => 900 ],
				'vh' => [ 'min' => 20, 'max' => 100 ],
			],
			'default'    => [ 'size' => 480, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-ia' => '--rawadd-height: {{SIZE}}{{UNIT}};' ],
		] );

		$rep = new Repeater();
		$rep->add_control( 'image', [
			'label'   => __( 'Image', 'raw-addons' ),
			'type'    => Controls_Manager::MEDIA,
			'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
		] );
		$rep->add_control( 'title', [
			'label'   => __( 'Title', 'raw-addons' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Modern Design',
		] );
		$rep->add_control( 'desc', [
			'label'       => __( 'Description', 'raw-addons' ),
			'description' => esc_html__( 'Text shown on the open panel. Leave empty to hide it.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXTAREA,
			'default'     => 'A thoughtful approach to layout and detail.',
		] );
		$rep->add_control( 'btn_text', [
			'label'       => __( 'Button Text', 'raw-addons' ),
			'description' => esc_html__( 'Button on the open panel; it appears only when a link is set.', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'Read More',
		] );
		$rep->add_control( 'link', [
			'label'       => __( 'Link', 'raw-addons' ),
			'description' => esc_html__( 'Where the panel’s button points. Leave empty to hide the button.', 'raw-addons' ),
			'type'        => Controls_Manager::URL,
			'default'     => [ 'url' => '#' ],
		] );

		$this->add_control( 'items', [
			'label'       => __( 'Items', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'title' => 'Studio',     'desc' => 'Where ideas begin to take form.',      'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				[ 'title' => 'Workshop',   'desc' => 'Hands-on craft, every detail by hand.', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				[ 'title' => 'Gallery',    'desc' => 'A curated showcase of finished work.',  'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				[ 'title' => 'Production', 'desc' => 'Where vision becomes reality.',         'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
			],
		] );

		$this->end_controls_section();

		/* STYLE */
		$this->start_controls_section( 'sec_style', [
			'label' => __( 'Style', 'raw-addons' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'accent_color', [
			'label'     => __( 'Accent Color', 'raw-addons' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => [ '{{WRAPPER}} .rawadd-ia' => '--rawadd-accent: {{VALUE}};' ],
		] );

		$this->add_control( 'radius', [
			'label'      => __( 'Border Radius', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
			'default'    => [ 'size' => 16, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-ia' => '--rawadd-radius: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_control( 'gap', [
			'label'      => __( 'Item Gap', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
			'default'    => [ 'size' => 8, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-ia' => 'gap: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'title_typography',
			'label'    => __( 'Title Typography', 'raw-addons' ),
			'selector' => '{{WRAPPER}} .rawadd-ia-title',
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
        <div class="rawadd-ia rawadd-ia-<?php echo esc_attr( $layout ); ?>" data-trigger="<?php echo esc_attr( $trigger ); ?>">
			<?php foreach ( $items as $i => $item ) :
				$img       = ! empty( $item['image']['url'] ) ? $item['image']['url'] : \Elementor\Utils::get_placeholder_image_src();
				$link      = ! empty( $item['link']['url'] ) ? $item['link']['url'] : '';
				?>
                <div class="rawadd-ia-item<?php echo 0 === $i ? ' is-active' : ''; ?>" tabindex="0">
                    <img class="rawadd-ia-img" src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
                    <div class="rawadd-ia-content">
                        <h3 class="rawadd-ia-title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['desc'] ) ) : ?>
                            <p class="rawadd-ia-desc"><?php echo esc_html( $item['desc'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $item['btn_text'] ) && $link ) : ?>
                            <a class="rawadd-ia-btn" href="<?php echo esc_url( $link ); ?>"<?php echo ! empty( $item['link']['is_external'] ) ? ' target="_blank"' : ''; ?><?php echo ! empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : ''; ?>>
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
