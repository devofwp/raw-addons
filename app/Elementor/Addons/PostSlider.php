<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.2
 */

namespace RawAddons\Elementor\Addons;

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
class PostSlider extends ElementorBase {
	use PostTraits, SliderTraits;

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->dowp_name = esc_html__( 'Post Slider', 'raw-addons' );
		$this->dowp_base = 'dowp-post-slider';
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
		$this->separate_category( $this );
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
		$common_clsss  = 'raw-addons-post-card dowp-post-card';
		$common_clsss  .= $data['separate_cat_visibility'] ? ' is-above-meta' : ' no-above-meta';
		$blog_style    = 'blog-' . $layout;
		$blog_style    .= strpos( $layout, "list" ) !== false ? ' blog-list' : ' blog-grid';
		$different_cat = $data['different_cat_color'] ? 'cat-different-color' : '';
		$post_classes  = Fns::class_list( [
			"dowp-post-card $different_cat",
			$common_clsss,
			$blog_style,
		] );
		$dataSwiper    = Fns::slick_args( $data );
		$sendData      = Fns::post_layout_data( $data );
		//$dir           = $data['direction'] === 'default' ? ( is_rtl() ? 'rtl' : 'ltr' ) : $data['direction'];
		?>
        <div class="dowp-el-post-wrapper raw-swiper-slider blog-grid <?php echo esc_attr( $data['layout'] ) ?>">
			<?php if ( $query->have_posts() ) : ?>

                <div class="raw-slick" data-slick="<?php echo esc_attr( htmlspecialchars( wp_json_encode( $dataSwiper ) ) ); ?>">
					<?php
					$count = 1;
					while ( $query->have_posts() ) : $query->the_post();
						$sendData['count']                = $count;
						$sendData['thumbnail_visibility'] = Fns::thumbnail_visibility( $data, $count );
						?>
                        <div class="item">
                            <article data-post-id="<?php the_ID(); ?>" <?php post_class( $post_classes ); ?>>
								<?php Fns::get_template( "elementor/post-slider/{$sendData['layout']}", $sendData ); ?>
                            </article>
                        </div>
						<?php
						$count ++;
					endwhile; ?>
                    <div class="raw-dots"></div>
                </div>

				<?php if ( $data['arrows'] ) : ?>
                    <div class="navigation">
                        <button class="slick-prev slick-arrow" aria-label="Previous" type="button"><?php echo esc_html( 'Previous' ) ?></button>
                        <button class="slick-next slick-arrow" aria-label="Next" type="button" tabindex="-1"><?php echo esc_html( 'Next' ) ?></button>
                    </div>
				<?php endif; ?>


			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
        </div>

		<?php
	}

}