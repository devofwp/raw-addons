<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.2
 */

namespace RawAddons\Elementor\Addons;

use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Modules\AjaxFilter;
use RawAddons\Traits\PostTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post Class
 */
class PostGrid extends ElementorBase {

	use PostTraits;

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->dowp_name = esc_html__( 'Post Grid', 'raw-addons' );
		$this->dowp_base = 'dowp-post-grid';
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
		$this->ajax_filter( $this );
		$this->load_more( $this );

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

		$args = Fns::query_args( $data );

		$query         = new \WP_Query( $args );
		$layout        = $data['layout'];
		$common_clsss  = 'raw-addons-post-card dowp-post-card';
		$common_clsss  .= $data['separate_cat_visibility'] ? ' is-above-meta' : ' no-above-meta';
		$blog_style    = 'blog-' . $layout;
		$blog_style    .= strpos( $layout, "list" ) !== false ? ' blog-list' : ' blog-grid';
		$masonry       = false ? 'masonry-item' : '';
		$different_cat = $data['different_cat_color'] ? 'cat-different-color' : '';
		$post_classes  = Fns::class_list( [
			"dowp-post-card animate-up $different_cat",
			$common_clsss,
			$blog_style,
			$masonry,
			Fns::grid_column( $data )
		] );

		$sendData = Fns::post_layout_data( $data, $post_classes );

		$ajax_filter = AjaxFilter::instance( $data );
		?>
        <div class="dowp-el-post-wrapper dowp-post-ajax-filter blog-grid <?php echo esc_attr( $layout ) ?>"
             data-query='<?php Fns::html_all( htmlspecialchars( wp_json_encode( $args ) ) ) ?>'
             data-settings='<?php Fns::html_all( htmlspecialchars( wp_json_encode( $sendData ) ) ) ?>'
        >

			<?php
			//Ajax Filter Markup
			$ajax_filter->ajax_filter();
			?>

			<?php if ( $query->have_posts() ) : ?>
                <div class="dowp-article-main has-dowp-loader">
					<?php Fns::loader_spin() ?>
                    <div class="row dowp-article-wrap">
						<?php
						$count = 1;
						while ( $query->have_posts() ) : $query->the_post();
							$sendData['count']                = $count;
							$sendData['thumbnail_visibility'] = Fns::thumbnail_visibility( $data, $count ); ?>
                            <article data-post-id="<?php the_ID(); ?>" <?php post_class( $post_classes ); ?>>
								<?php Fns::get_template( "elementor/post-grid/{$sendData['layout']}", $sendData ); ?>
                            </article>
							<?php
							$count ++;
						endwhile; ?>
                    </div>
                </div>
			<?php else: ?>
                <p><?php echo esc_html__( "No posts found", "raw_addonsg" ) ?></p>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>

			<?php $ajax_filter->load_more_group(); ?>

        </div>
		<?php
	}

}