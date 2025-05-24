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
class PostFlex extends ElementorBase {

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
		$this->rawadd_name = esc_html__( 'Post Flex', 'raw-addons' );
		$this->prefix      = 'flex';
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


	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();

		$args = Fns::query_args( $data );

		$query         = new \WP_Query( $args );
		$common_clsss  = 'raw-addons-post-card blog-post-card';
		$common_clsss  .= $data['separate_meta_visibility'] ? ' is-above-meta' : ' no-above-meta';
		$layout        = $data['layout'];
		$blog_style    = 'blog-' . $layout;
		$is_pro_layout = ! in_array( $layout, [ 'flex-1', 'flex-2', 'flex-3' ] );
		$different_cat = $data['different_cat_color'] ? 'cat-different-color' : '';
		$post_classes  = Fns::class_list( [
			"blog-post-card animate-up $different_cat",
			$common_clsss,
			$blog_style,
		] );

		$sendData             = Fns::post_layout_data( $data, $post_classes );
		$sendData['template'] = 'post-flex';
		$ajax_filter          = AjaxFilter::instance( $data );
		do_action( 'raw_addon_before_post_grid', $sendData );
		?>
        <div class="rawadd-el-post-wrapper rawadd-flex-wrapper-main rawadd-post-ajax-filter blog-grid"
             data-query='<?php Fns::html_all( htmlspecialchars( wp_json_encode( $args ) ) ) ?>'
             data-settings='<?php Fns::html_all( htmlspecialchars( wp_json_encode( $sendData ) ) ) ?>'
        >
			<?php
			//Ajax Filter Markup
			$ajax_filter->ajax_filter();
			?>

			<?php if ( $query->have_posts() ) : ?>
                <div class="rawadd-article-main has-rawadd-loader">
					<?php Fns::loader_spin(); ?>
                    <div class="row-grid rawadd-article-wrap clearfix">
						<?php $count = 1;
						while ( $query->have_posts() ) : $query->the_post();
							$sendData['post_type']            = get_post_type( get_the_ID() );
							$sendData['count']                = $count;
							$sendData['thumbnail_visibility'] = Fns::thumbnail_visibility( $data, $count );
							$dynamic_classes                  = Fns::dynamic_classes( $layout, $count );//Make dynamic classes depending on the layout?>
                            <article data-post-id="<?php the_ID(); ?>" <?php post_class( $post_classes . ' ' . $dynamic_classes ); ?>>
								<?php Fns::get_template( "elementor/post-flex/{$sendData['layout']}", $sendData, $is_pro_layout ); ?>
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