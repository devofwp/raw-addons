<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.2
 */

namespace RawAddons\Elementor\Addons;

use Elementor\Plugin;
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
		$this->rawadd_name = esc_html__( 'Post Grid', 'raw-addons' );
		$this->prefix      = 'grid';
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
		$this->ajax_filter( $this );
		$this->load_more( $this );
		$this->post_card_settings( $this );
	}

//	public function get_script_depends() {
//		$scripts = [];
//		array_push( $scripts, 'imagesloaded' );
//		array_push( $scripts, 'rt-tpg' );
//		array_push( $scripts, 'rttpg-block-pro' );
//
//		return $scripts;
//	}


	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();

		$main_wrapper_class = '';
		$layout             = $data['layout'];
		$is_masonry         = $data['masonry_layout'];
		$common_class       = 'raw-addons-post-card blog-post-card';
		$common_class       .= $data['separate_meta_visibility'] ? ' is-above-meta' : ' no-above-meta';
		if ( ! Plugin::$instance->editor->is_edit_mode() ) {
			$common_class       .= $is_masonry ? 'blog-post-card' : '';
			$main_wrapper_class = $is_masonry ? 'rawadd-masonry-grid' : '';
		}
		$different_cat = $data['different_cat_color'] ? 'cat-different-color' : '';
		$post_classes  = Fns::class_list( [
			"blog-post-card animate-up $different_cat",
			$common_class,
			Fns::layout_prefix( $layout ),
			Fns::grid_column( $data ),
		] );
		$sendData      = Fns::post_layout_data( $data, $post_classes );

		$ajax_filter = AjaxFilter::instance( $data );

		$args  = Fns::query_args( $data );
		$query = new \WP_Query( $args );

		if ( $is_masonry ) {
			wp_enqueue_script( 'jquery-masonry' );
		}
//		$default_path = null;
//		if ( ! in_array( $layout, [ 'grid-1', 'hover-1', 'list-1' ] ) ) {
//			$default_path = untrailingslashit( RAW_ADDONS_PRO_BASE_DIR ) . '/templates/';
//		}
		$is_pro_layout = ! in_array( $layout, [ 'grid-1', 'hover-1', 'list-1' ] );
		do_action( 'raw_addon_before_post_grid', $sendData );
		?>
        <div class="rawadd-el-post-wrapper rawadd-post-ajax-filter blog-grid"
             data-query='<?php Fns::html_all( htmlspecialchars( wp_json_encode( $args ) ) ) ?>'
             data-settings='<?php Fns::html_all( htmlspecialchars( wp_json_encode( $sendData ) ) ) ?>'
        >

			<?php
			//Ajax Filter Markup
			$ajax_filter->ajax_filter();
			?>

			<?php if ( $query->have_posts() ) : ?>
                <div class="rawadd-article-main has-rawadd-loader">
					<?php Fns::loader_spin() ?>
                    <div class="row rawadd-article-wrap <?php echo esc_attr( $main_wrapper_class ); ?>">
						<?php
						$count = 1;
						while ( $query->have_posts() ) : $query->the_post();
							$sendData['post_type']            = get_post_type( get_the_ID() );
							$sendData['count']                = $count;
							$sendData['thumbnail_visibility'] = Fns::thumbnail_visibility( $data, $count ); ?>
                            <article data-post-id="<?php the_ID(); ?>" <?php post_class( $post_classes ); ?>>
								<?php Fns::get_template( "elementor/post-grid/{$sendData['layout']}", $sendData, $is_pro_layout ); ?>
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
		do_action( 'raw_addon_after_post_grid', $sendData );
	}

}