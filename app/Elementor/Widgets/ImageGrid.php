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
		return 'lucide-layout-panel-left';
	}

	public function get_keywords() {
		return [ 'image', 'grid', 'masonry', 'gallery', 'lightbox', 'popup' ];
	}

	public function get_script_depends() {
		return [ 'raw-addons-main' ];
	}

	protected function register_controls() {

		/* CONTENT */
		$this->start_controls_section( 'sec_content', [ 'label' => __( 'Content', 'raw-addons' ) ] );

		$this->add_control( 'layout', [
			'label'       => __( 'Layout Style', 'raw-addons' ),
			'description' => esc_html__( 'Changes the grid arrangement and the hover overlay style.', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'l1',
			'options'     => [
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
			'label'     => __( 'Columns', 'raw-addons' ),
			'type'      => Controls_Manager::SELECT,
			'default'        => '3',
			'mobile_default' => '2',
			'options'        => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ],
			'selectors'      => [ '{{WRAPPER}} .rawadd-ig' => '--rawadd-cols: {{VALUE}};' ],
		] );

		$this->add_control( 'enable_popup', [
			'label'        => __( 'Enable Popup', 'raw-addons' ),
			'description'  => esc_html__( 'Opens the full image in a lightbox when an item is clicked.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'label_on'     => __( 'Yes', 'raw-addons' ),
			'label_off'    => __( 'No', 'raw-addons' ),
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'enable_filter', [
			'label'        => __( 'Enable Filter', 'raw-addons' ),
			'description'  => esc_html__( 'Adds buttons above the grid to filter items by category.', 'raw-addons' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => '',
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
			'default' => 'Project Title',
		] );
		$rep->add_control( 'category', [
			'label'       => __( 'Category', 'raw-addons' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'design',
			'description' => __( 'Used by the filter buttons and shown on the image overlay.', 'raw-addons' ),
		] );
		$rep->add_control( 'link', [
			'label'       => __( 'Custom Link (overrides popup)', 'raw-addons' ),
			'description' => esc_html__( 'Sends visitors to this address instead of opening the popup.', 'raw-addons' ),
			'type'        => Controls_Manager::URL,
			'default'     => [ 'url' => '' ],
		] );

		$this->add_control( 'items', [
			'label'       => __( 'Items', 'raw-addons' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}} — {{{ category }}}',
			'default'     => [
				[ 'title' => 'Northwind',  'category' => 'design',    'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				[ 'title' => 'Atlas',      'category' => 'branding',  'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				[ 'title' => 'Loop Labs',  'category' => 'web',       'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				[ 'title' => 'Riverside',  'category' => 'design',    'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				[ 'title' => 'Aperture',   'category' => 'photo',     'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				[ 'title' => 'Studio Co',  'category' => 'branding',  'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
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
			'selectors' => [ '{{WRAPPER}} .rawadd-ig' => '--rawadd-accent: {{VALUE}};' ],
		] );

		$this->add_control( 'gap', [
			'label'      => __( 'Gap', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
			'default'    => [ 'size' => 14, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-ig' => '--rawadd-gap: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_control( 'radius', [
			'label'      => __( 'Item Radius', 'raw-addons' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
			'default'    => [ 'size' => 12, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .rawadd-ig' => '--rawadd-radius: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'title_typography',
			'label'    => __( 'Title Typography', 'raw-addons' ),
			'selector' => '{{WRAPPER}} .rawadd-ig-title',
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
		$popup_id   = 'rawadd-ig-' . $this->get_id();
		?>
        <div class="rawadd-ig rawadd-ig-<?php echo esc_attr( $layout ); ?>"
             data-popup="<?php echo $enable_popup ? 'yes' : 'no'; ?>"
             data-popup-group="<?php echo esc_attr( $popup_id ); ?>">

			<?php if ( $enable_filter && ! empty( $categories ) ) : ?>
                <div class="rawadd-ig-filter">
                    <button class="rawadd-ig-filter-btn is-active" data-filter="*"><?php esc_html_e( 'All', 'raw-addons' ); ?></button>
					<?php foreach ( $categories as $slug => $label ) : ?>
                        <button class="rawadd-ig-filter-btn" data-filter="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></button>
					<?php endforeach; ?>
                </div>
			<?php endif; ?>

            <div class="rawadd-ig-grid">
				<?php foreach ( $items as $item ) :
					$img         = ! empty( $item['image']['url'] ) ? $item['image']['url'] : \Elementor\Utils::get_placeholder_image_src();
					$cat_slug    = sanitize_title( $item['category'] ?? '' );
					$custom_link = ! empty( $item['link']['url'] ) ? $item['link']['url'] : '';
					$href        = $custom_link ?: $img;
					$is_popup    = $enable_popup && ! $custom_link;
					?>
                    <div class="rawadd-ig-item" data-category="<?php echo esc_attr( $cat_slug ); ?>">
                        <a class="rawadd-ig-link<?php echo $is_popup ? ' rawadd-ig-popup' : ''; ?>"
                           href="<?php echo esc_url( $href ); ?>"
							<?php echo $custom_link && ! empty( $item['link']['is_external'] ) ? ' target="_blank"' : ''; ?>
							<?php echo $custom_link && ! empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : ''; ?>>
                            <img class="rawadd-ig-img" src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
                            <div class="rawadd-ig-overlay">
                                <span class="rawadd-ig-cat"><?php echo esc_html( $item['category'] ); ?></span>
                                <h3 class="rawadd-ig-title"><?php echo esc_html( $item['title'] ); ?></h3>
                                <span class="rawadd-ig-icon" aria-hidden="true">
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
