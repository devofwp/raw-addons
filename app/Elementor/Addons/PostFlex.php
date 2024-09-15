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
		$this->dowp_name = esc_html__( 'Post Flex', 'raw-addons' );
		$this->dowp_base = 'dowp-post-flex';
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
		$common_clsss  = 'raw_addons-post-card raw_addons-blog-item';
		$common_clsss  .= $data['separate_cat_visibility'] ? ' is-above-meta' : ' no-above-meta';
		$blog_style    = 'blog-' . $data['layout'];
		$different_cat = $data['different_cat_color'] ? 'cat-different-color' : '';
		$post_classes  = Fns::class_list( [
			"raw_addons-blog-item animate-up $different_cat",
			$common_clsss,
			$blog_style,
		] );

		$data['template'] = 'post-flex';

		$sendData = [
			'template'                => $data['template'] ,
			'layout'                  => $data['layout'],
			'title_tag'               => $data['title_tag'],
			'filter_source'           => $data['filter_source'],
			'post_limit'              => $data['post_limit'],
			'meta_list'               => $data['meta_list'],
			'thumbnail_visibility'    => $data['thumbnail_visibility'],
			'thumbnail_size'          => $data['thumbnail_size'],
			'content_limit'           => $data['content_limit'],
			'separate_cat_visibility' => $data['separate_cat_visibility'],
			'meta_visibility'         => $data['meta_visibility'],
			'meta_author'             => $data['meta_author'],
			'excerpt_visibility'      => $data['excerpt_visibility'],
			'readmore_visibility'     => $data['readmore_visibility'],
			'readmore_text'           => $data['readmore_text'],
			'show_btn_icon'           => $data['show_btn_icon'],
			'separate_cat'            => $data['separate_cat'],
			'separate_meta_position'  => $data['separate_meta_position'],
			'hide_images'             => $data['hide_images'],
			'post_class'              => $post_classes
		];

		$ajax_filter = AjaxFilter::instance( $data );
		?>
		<div class="dowp-el-post-wrapper dowp-flex-wrapper-main dowp-post-ajax-filter blog-grid"
		     data-query='<?php Fns::html_all( htmlspecialchars( wp_json_encode( $args ) ) ) ?>'
		     data-settings='<?php Fns::html_all( htmlspecialchars( wp_json_encode( $sendData ) ) ) ?>'
		>
			<?php
			//Ajax Filter Markup
			$ajax_filter->ajax_filter();
			?>

			<?php if ( $query->have_posts() ) : ?>
				<div class="dowp-article-main has-dowp-loader">
					<?php Fns::loader_spin(); ?>
					<div class="row-grid dowp-article-wrap">
						<?php $count = 1;
						while ( $query->have_posts() ) : $query->the_post();
							$sendData['count'] = $count;
							$dynamic_classes   = Fns::dynamic_classes( $data['layout'], $count );//Make dynamic classes depending on the layout?>
							<article data-post-id="<?php the_ID(); ?>" <?php post_class( $post_classes . ' ' . $dynamic_classes ); ?>>
								<?php Fns::get_template( "elementor/post-flex/{$sendData['layout']}", $sendData ); ?>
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