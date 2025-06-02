<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.2
 */

namespace RawAddons\Elementor\Widgets;

use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Traits\PostTraits;
use RawAddons\Traits\SliderTraits;


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post Class
 */
class PostSliderSwiper extends ElementorBase {
	use PostTraits, SliderTraits;

	/**
	 * Class Constructor
	 *
	 * Initializes the module with provided data and arguments.
	 *
	 * @param array $data Data to initialize the module.
	 * @param mixed $args Optional additional arguments.
	 *
	 * @throws \Exception If the parent constructor fails to initialize properly.
	 */
	public function __construct( $data = [], $args = null ) {
		$this->rawadd_name = esc_html__( 'Post Slider', 'raw-addons' );
		$this->rawadd_base = 'rawadd-post-slider';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		//Layout
		$this->layout( $this );

		//Global
		$this->section_title( $this );
		$this->slider_settings( $this );

		//Post Content
		$this->thumbnail_settings( $this );
		$this->title_settings( $this );
		$this->excerpt_settings( $this );
		$this->meta_settings( $this );
		$this->separate_meta_settings( $this );
		$this->readmore_settings( $this );
		$this->post_card_settings( $this );
	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();

		$args  = Fns::query_args( $data );
		$query = new \WP_Query( $args );

		$layout        = $data['layout'];
		$common_clsss  = 'raw-addons-post-card blog-post-card';
		$common_clsss  .= $data['separate_meta_visibility'] ? ' is-above-meta' : ' no-above-meta';
		$blog_style    = 'blog-' . $layout;
		$blog_style    .= strpos( $layout, "list" ) !== false ? ' blog-list' : ' blog-grid';
		$different_cat = $data['different_cat_color'] ? 'cat-different-color' : '';
		$post_classes  = Fns::class_list( [
			"blog-post-card $different_cat",
			$common_clsss,
			$blog_style,
		] );
		$uid           = uniqid();
		$dataSwiper    = Fns::swiper_args( $data, $uid );
		$dir           = $data['direction'] === 'default' ? ( is_rtl() ? 'rtl' : 'ltr' ) : $data['direction'];
		?>
        <div class="rawadd-el-post-wrapper raw-swiper-slider blog-grid <?php echo esc_attr( $data['layout'] ) ?>">
			<?php if ( $query->have_posts() ) : ?>
                <div class="swiper swiper-container" dir="<?php echo esc_attr( $dir ) ?>" data-swiper="<?php echo esc_attr( htmlspecialchars( wp_json_encode( $dataSwiper ) ) ); ?>">
                    <div class="swiper-wrapper">
						<?php while ( $query->have_posts() ) : $query->the_post(); ?>
                            <div class="swiper-slide">
                                <article data-post-id="<?php the_ID(); ?>" <?php post_class( $post_classes ); ?>>
									<?php Fns::get_template( "elementor/post-slider/{$data['layout']}", $data ); ?>
                                </article>
                            </div>
						<?php
						endwhile; ?>
                    </div>

					<?php if ( 'yes' === $data['pagination'] ) : ?>
                        <div class="swiper-pagination"></div>
					<?php endif; ?>

					<?php if ( 'yes' === $data['scrollbar'] ) : ?>
                        <div class="swiper-scrollbar"></div>
					<?php endif; ?>
                </div>

				<?php if ( 'yes' === $data['navigation'] ) : ?>
                    <div class="swiper-button-prev swiper-button-prev-<?php echo esc_attr( $uid ) ?>"></div>
                    <div class="swiper-button-next swiper-button-next-<?php echo esc_attr( $uid ) ?>"></div>
				<?php endif; ?>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
        </div>

		<?php
	}

}