<?php
/**
 * Class PostRenderer
 *
 * Renders the post layout for the RawAdd Gutenberg block based on passed attributes.
 * Handles WP_Query setup, post metadata display, content rendering, and output buffering.
 *
 * @package RawAddons\Blocks\Renderer
 */

namespace RawAddons\Blocks\Renderer;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
use RawAddons\Modules\Thumbnail;
use RawAddons\Traits\SingletonTraits;
use RawAddons\Modules\PostMeta;

/**
 * Class PostRenderer
 */
class PostRenderer {

	use SingletonTraits;

	/**
	 * Block attributes from the editor.
	 *
	 * @var array
	 */
	private $attributes;

	/**
	 * WordPress Query object.
	 *
	 * @var \WP_Query
	 */
	private $query;

	/**
	 * PostRenderer constructor.
	 *
	 * @param array $attributes Block attributes passed from the editor.
	 */
	public function __construct( $attributes ) {
		$this->attributes = $attributes;
		$this->setup_query();
	}

	/**
	 * Sets up WP_Query arguments based on block attributes.
	 *
	 * @return void
	 */
	private function setup_query() {
		$attributes     = $this->attributes;
		$post_type      = sanitize_key( $attributes['postType'] ?? 'post' );
		$public_types   = get_post_types( [ 'public' => true ] );
		if ( ! isset( $public_types[ $post_type ] ) || 'attachment' === $post_type ) {
			$post_type = 'post';
		}
		$posts_per_page = min( 100, max( 1, intval( $attributes['postsPerPage'] ?? 4 ) ) );
		$orderby        = sanitize_text_field( $attributes['orderBy'] ?? 'date' );
		$order          = sanitize_text_field( $attributes['order'] ?? 'DESC' );
		$post_id        = ! empty( $attributes['postId'] ) && is_scalar( $attributes['postId'] ) ? (string) $attributes['postId'] : '';
		$quick_query    = sanitize_text_field( $attributes['quickQuery'] ?? '' );

		$args = [
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'posts_per_page'      => $posts_per_page,
			'ignore_sticky_posts' => 1,
		];

		if ( $orderby ) {
			$args['orderby'] = $orderby;
		}

		if ( $order ) {
			$args['order'] = $order;
		}

		if ( $quick_query ) {
			// $args = Fns::get_quick_query( $quick_query, $args );
		}

		if ( ! empty( $post_id ) ) {
			$ids = array_filter( array_map( 'intval', explode( ',', $post_id ) ) );
			if ( ! empty( $ids ) ) {
				$args['post__in'] = $ids;
				$args['orderby']  = 'post__in';
			}
		}

		$this->query = new \WP_Query( $args );
	}

	/**
	 * Builds the class list for the post container.
	 *
	 * @return string Compiled CSS classes.
	 */
	private function post_clsss() {
		$layout          = 'layout-' . $this->attributes['layout'];
		$blog_meta_style = 'meta-style-default';// raw_addons_option( 'raw_addons_blog_meta_style' );
		$cat_class       = 'cat-different-color';

		return Fns::class_list(
			[
				'raw-addons-post-card blog-list is-above-meta col-lg-12',
				$layout,
				$cat_class,
				$blog_meta_style,
			]
		);
	}

	/**
	 * Determines which metadata to include based on attributes.
	 *
	 * @return array|false Array of metadata keys or false if none.
	 */
	private function meta_include() {
		$general_meta = $tax_meta = [];
		if ( isset( $this->attributes['showMetaUser'] ) && $this->attributes['showMetaUser'] === 'on' ) {
			$general_meta[] = 'author';
		}
		if ( isset( $this->attributes['showMetaDate'] ) && $this->attributes['showMetaDate'] === 'on' ) {
			$general_meta[] = 'date';
		}

		if ( isset( $this->attributes['showMetaCat'] ) && $this->attributes['showMetaCat'] === 'on' ) {
			$tax_meta[] = 'category';
		}

		$meta_visibility = 'on';

        if ( empty( $general_meta ) && empty( $tax_meta ) ) {
			$meta_visibility = false;
		}

		$post_meta = [
			'meta_visibility' => $meta_visibility,
			'general_meta'    => $general_meta,
			'taxonomy_meta'   => $tax_meta,
		];

		return $post_meta;
	}

	/**
	 * Renders the individual post article markup.
	 *
	 * @return void
	 */
	private function render_article() {
		$size           = $this->attributes['imageSize'] ?? 'large';
		$show_thumbnail = $this->attributes['showThumbnail'] ?? '';
		$show_content   = $this->attributes['showContent'] ?? '';
		$show_category  = $this->attributes['showCategory'] ?? '';
		$content_limit  = $this->attributes['contentLimit'] ?? 15;
		?>
		<article
			data-post-id="<?php the_ID(); ?>" <?php post_class( $this->post_clsss() ); ?>>
			<div class="article-inner-wrapper">

				<?php
				$thumbnail = [
					'thumbnail_visibility' => $show_thumbnail,
					'thumbnail_size'       => $size,
				];

				Thumbnail::get_thumbnail( $thumbnail, null );
				?>

				<div class="content-wrapper">
					<header class="content-header">
						<?php
						if ( 'on' === $show_category ) {
							// raw_addons_separate_meta( $this->attributes['postType'], [ 'category' ] );

							$post_meta = [
								'separate_tax_meta' => [ 'category' ],
							];
							Fns::separate_meta_html( $post_meta, $this->attributes['postType'] );
						}

						the_title( sprintf( '<h3 class="post-title default-max-width"><a href="%s">', esc_url( get_permalink() ) ), '</a></h3>' );
						?>
					</header>
					<?php

					if ( $this->meta_include() ) {
						Fns::post_meta( $this->meta_include(), $this->attributes['postType'] );
					}

					$entry_content = [
						'excerpt_visibility' => $show_content,
						'content_limit'      => $content_limit,
						'excerpt_more'       => '',
						'excerpt_type'       => 'plain',
					];

					Fns::entry_content( $entry_content )
					?>
				</div>
			</div>
		</article>
		<?php
	}

	/**
	 * Renders the final HTML output for the block.
	 *
	 * @return string HTML output of the block.
	 */
	public function render() {
		ob_start();
		if ( $this->query->have_posts() ) {
			echo "<div class='raw-addons-post-widget'>";
			while ( $this->query->have_posts() ) {
				$this->query->the_post();
				$this->render_article();
			}
			echo '</div>';
		} else {
			echo '<p>' . esc_html__( 'No posts found.', 'raw-addons' ) . '</p>';
		}

		wp_reset_postdata();

		return ob_get_clean();
	}
}