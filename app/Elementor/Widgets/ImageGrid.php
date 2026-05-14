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

class ImageGrid extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Image Grid', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-image-grid';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_keywords() {
		return [ 'image', 'grid', 'masonry', 'gallery', 'lightbox', 'popup' ];
	}

	public function get_script_depends() {
		return [ 'jquery-magnific-popup' ];
	}

	protected function register_controls() {

		/* CONTENT */
		$this->start_controls_section( 'sec_content', [ 'label' => __( 'Content', 'mew' ) ] );

		$this->add_control( 'layout', [
			'label'   => __( 'Layout Style', 'mew' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'l1',
			'options' => [
				'l1'  => 'Layout 01 — Equal Grid',
				'l2'  => 'Layout 02 — Masonry',
				'l3'  => 'Layout 03 — Mixed Sizes',
				'l4'  => 'Layout 04 — Polaroid Tilt',
				'l5'  => 'Layout 05 — Hexagonal',
				'l6'  => 'Layout 06 — Justified',
				'l7'  => 'Layout 07 — Bento Box',
				'l8'  => 'Layout 08 — Horizontal Scroll',
				'l9'  => 'Layout 09 — Hover Reveal',
				'l10' => 'Layout 10 — Stacked Offset',
				'l11' => 'Layout 11 — Caption Card',
				'l12' => 'Layout 12 — Circle Mosaic',
			],
		] );

		$this->add_responsive_control( 'columns', [
			'label'     => __( 'Columns', 'mew' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => '3',
			'options'   => [ '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ],
			'selectors' => [ '{{WRAPPER}} .mew-ig' => '--mew-cols: {{VALUE}};' ],
		] );

		$this->add_control( 'enable_popup', [
			'label'        => __( 'Enable Popup', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'label_on'     => __( 'Yes', 'mew' ),
			'label_off'    => __( 'No', 'mew' ),
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'enable_filter', [
			'label'        => __( 'Enable Filter', 'mew' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => '',
		] );

		$rep = new Repeater();
		$rep->add_control( 'image', [
			'label'   => __( 'Image', 'mew' ),
			'type'    => Controls_Manager::MEDIA,
			'default' => [ 'url' => 'https://picsum.photos/seed/ig1/800/800' ],
		] );
		$rep->add_control( 'title', [
			'label'   => __( 'Title', 'mew' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Project Title',
		] );
		$rep->add_control( 'category', [
			'label'       => __( 'Category', 'mew' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'design',
			'description' => __( 'Used by the filter (lowercase, no spaces).', 'mew' ),
		] );
		$rep->add_control( 'link', [
			'label'   => __( 'Custom Link (overrides popup)', 'mew' ),
			'type'    => Controls_Manager::URL,
			'default' => [ 'url' => '' ],
		] );

		$this->add_control( 'items', [
			'label'       => __( 'Items', 'mew' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}} — {{{ category }}}',
			'default'     => [
				[ 'title' => 'Northwind',  'category' => 'design',    'image' => [ 'url' => 'https://picsum.photos/seed/ig1/900/700' ] ],
				[ 'title' => 'Atlas',      'category' => 'branding',  'image' => [ 'url' => 'https://picsum.photos/seed/ig2/700/900' ] ],
				[ 'title' => 'Loop Labs',  'category' => 'web',       'image' => [ 'url' => 'https://picsum.photos/seed/ig3/800/800' ] ],
				[ 'title' => 'Riverside',  'category' => 'design',    'image' => [ 'url' => 'https://picsum.photos/seed/ig4/900/800' ] ],
				[ 'title' => 'Aperture',   'category' => 'photo',     'image' => [ 'url' => 'https://picsum.photos/seed/ig5/700/900' ] ],
				[ 'title' => 'Studio Co',  'category' => 'branding',  'image' => [ 'url' => 'https://picsum.photos/seed/ig6/800/800' ] ],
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
			'selectors' => [ '{{WRAPPER}} .mew-ig' => '--mew-accent: {{VALUE}};' ],
		] );

		$this->add_control( 'gap', [
			'label'      => __( 'Gap', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
			'default'    => [ 'size' => 14, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .mew-ig' => '--mew-gap: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_control( 'radius', [
			'label'      => __( 'Item Radius', 'mew' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
			'default'    => [ 'size' => 12, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .mew-ig' => '--mew-radius: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'title_typography',
			'label'    => __( 'Title Typography', 'mew' ),
			'selector' => '{{WRAPPER}} .mew-ig-title',
		] );

		$this->end_controls_section();
	}

	private function build_categories( $items ) {
		$cats = [];
		foreach ( $items as $it ) {
			$cat = sanitize_title( $it['category'] ?? '' );
			if ( $cat ) {
				$cats[ $cat ] = $it['category'];
			}
		}
		return $cats;
	}

	protected function render() {
		$s             = $this->get_settings_for_display();
		$layout        = $s['layout'] ?: 'l1';
		$items         = $s['items'];
		$enable_popup  = ( 'yes' === $s['enable_popup'] );
		$enable_filter = ( 'yes' === $s['enable_filter'] );
		if ( empty( $items ) ) {
			return;
		}

		$categories = $this->build_categories( $items );
		$popup_id   = 'mew-ig-' . $this->get_id();
		?>
        <div class="mew-ig mew-ig-<?php echo esc_attr( $layout ); ?>"
             data-popup="<?php echo $enable_popup ? 'yes' : 'no'; ?>"
             data-popup-group="<?php echo esc_attr( $popup_id ); ?>">

			<?php if ( $enable_filter && ! empty( $categories ) ) : ?>
                <div class="mew-ig-filter">
                    <button class="mew-ig-filter-btn is-active" data-filter="*"><?php esc_html_e( 'All', 'mew' ); ?></button>
					<?php foreach ( $categories as $slug => $label ) : ?>
                        <button class="mew-ig-filter-btn" data-filter="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></button>
					<?php endforeach; ?>
                </div>
			<?php endif; ?>

            <div class="mew-ig-grid">
				<?php foreach ( $items as $item ) :
					$img         = ! empty( $item['image']['url'] ) ? $item['image']['url'] : 'https://picsum.photos/seed/ig/800/800';
					$cat_slug    = sanitize_title( $item['category'] ?? '' );
					$custom_link = ! empty( $item['link']['url'] ) ? $item['link']['url'] : '';
					$href        = $custom_link ?: $img;
					$is_popup    = $enable_popup && ! $custom_link;
					?>
                    <div class="mew-ig-item" data-category="<?php echo esc_attr( $cat_slug ); ?>">
                        <a class="mew-ig-link<?php echo $is_popup ? ' mew-ig-popup' : ''; ?>"
                           href="<?php echo esc_url( $href ); ?>"
							<?php echo $custom_link && ! empty( $item['link']['is_external'] ) ? ' target="_blank"' : ''; ?>
							<?php echo $custom_link && ! empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : ''; ?>>
                            <img class="mew-ig-img" src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
                            <div class="mew-ig-overlay">
                                <span class="mew-ig-cat"><?php echo esc_html( $item['category'] ); ?></span>
                                <h3 class="mew-ig-title"><?php echo esc_html( $item['title'] ); ?></h3>
                                <span class="mew-ig-icon" aria-hidden="true">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="m21 21-4.3-4.3"></path>
                                        <line x1="11" y1="8" x2="11" y2="14"></line>
                                        <line x1="8" y1="11" x2="14" y2="11"></line>
                                    </svg>
                                </span>
                            </div>
                        </a>
                    </div>
				<?php endforeach; ?>
            </div>
        </div>
		<?php
	}
}
