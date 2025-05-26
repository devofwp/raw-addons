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
		$this->rawadd_name = esc_html__( 'Post Slider', 'raw-addons' );
		$this->prefix    = 'slider';
		$this->rawadd_base = 'rawadd-post-' . $this->prefix;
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
		$this->query( $this );
		//Post Content
		$this->thumbnail_settings( $this );
		$this->title_settings( $this );
		$this->excerpt_settings( $this );
		$this->meta_settings( $this );
		$this->separate_meta_settings( $this );
		$this->readmore_settings( $this );

		//Global
		$this->section_title( $this );
		$this->slider_settings( $this );
		$this->post_card_settings( $this );
	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();

		$layout        = $data['layout'];
		$common_class  = 'raw-addons-post-card blog-post-card';
		$common_class  .= $data['separate_meta_visibility'] ? ' is-above-meta' : ' no-above-meta';
		$different_cat = $data['different_cat_color'] ? 'cat-different-color' : '';
		$post_classes  = Fns::class_list( [
			"blog-post-card $different_cat",
			$common_class,
			Fns::layout_prefix( $layout ),
		] );
		$dataSwiper    = Fns::slick_args( $data );
		$sendData      = Fns::post_layout_data( $data );

		$args  = Fns::query_args( $data );
		$query = new \WP_Query( $args );
		do_action( 'raw_addon_before_post_grid', $sendData );
		?>
		<div class="rawadd-el-post-wrapper raw-swiper-slider blog-grid">
			<?php if ( $query->have_posts() ) : ?>
				<div class="raw-slick" data-slick="<?php echo esc_attr( htmlspecialchars( wp_json_encode( $dataSwiper ) ) ); ?>">
					<?php
					$count = 1;
					while ( $query->have_posts() ) : $query->the_post();
						$sendData['post_type']            = get_post_type( get_the_ID() );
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
		do_action( 'raw_addon_after_post_grid', $sendData );
	}

}