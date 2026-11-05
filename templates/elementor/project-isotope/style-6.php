<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 * @var $post_limit                 string
 * @var $post_ordering              string
 * @var $post_orderby               string
 * @var $query_type                 string
 * @var $content_count              string
 * @var $content_type               string
 * @var $layout                     string
 * @var $item_space                 string
 * @var $col_xl                     string
 * @var $col_lg                     string
 * @var $col_md                     string
 * @var $col_sm                     string
 * @var $col_xs                     string
 * @var $category_display           string
 * @var $button_display             string
 * @var $content_display            string
 * @var $title_tag                  string
 * @var $project_thumbnail_size     string
 * @var $grayscale_display          string
 * @var $button_icon                string
 * @var $all_button                 string
 * @var $link_popup                 string
 * @var $tab_separator_display      string
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;

$args = array(
	'post_type'      	=> 'raw-addons-project',
	'posts_per_page' 	=> $post_limit,
	'order' 			=> $post_ordering,
	'orderby' 			=> $post_orderby,
);

if( !empty( $cat_id ) ){
	if( $query_type == 'category'){
		$args['tax_query'] = [
			[
				'taxonomy' => 'raw-addons-project-category',
				'field' => 'term_id',
				'terms' => $cat_id,
			],
		];
	}
}
if( !empty( $post_id ) ){
	if( $query_type == 'posts'){
		$args['post__in'] = $post_id;
	}
}

$thumb_size = '';
if( $project_thumbnail_size ) {
    $thumb_size = $project_thumbnail_size;
} else {
	$thumb_size = 'raw_addons-size3';
}

$query = new WP_Query( $args );

?>
<div class="raw-addons-project-default raw-addons-project-multi-layout-6 project-grid-<?php echo esc_attr( $layout );?> <?php if ( $all_button == 'hide' ) {?>hide-all<?php } ?> raw-addons-isotope-wrapper">
    <div class="raw-addons-project-tab raw-addons-isotope-tab">
        <div class="case-cat-tab <?php if ( $tab_separator_display == 'yes' ) { ?>separator<?php } ?>">
			<?php if ( $all_button == 'show' ) { ?>
                <a href="#" data-filter="*" class="current"><?php esc_html_e( 'See All', 'raw-addons' );?></a>
			<?php } ?>
			<?php
			$terms = get_terms( array(
				'taxonomy' => 'raw-addons-project-category',
				'include'  => $cat_id,
				'orderby' => 'include',
			) );
			foreach( $terms as $term ) {
				?>
                <a href="#" data-filter=".tab-<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></a>
				<?php
			}
			?>
        </div>
    </div>
    <div class="row <?php echo esc_attr( $item_space );?> raw-addons-isotope-content raw-addons-masonry-grid">
		<?php $count = 1; if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$id = get_the_ID();
				if ( $content_type == 'content' ) {
					$content = apply_filters( 'the_content', get_the_content() );
				}
				else {
					$content = apply_filters( 'the_excerpt', get_the_excerpt() );;
				}
				$content = wp_trim_words( $content, $content_count, '' );
				$content = "$content";

                $item_terms = get_the_terms( get_the_ID(), 'raw-addons-project-category' );
                $term_links = array();
                $terms_of_item = '';
                foreach ( $item_terms as $term ) {
                    $terms_of_item .= 'tab-'.$term->slug . ' ';
                }

                if($count === 1){
                    $cols = 4;
                } elseif ($count === 2){
                    $cols = 8;
                } elseif ($count === 6){
	                $cols = 8;
                } elseif ($count === 7){
	                $cols = 4;
                } else {
                    $cols = 4;
                }

				?>
                <div class="col-lg-<?php echo esc_attr($cols) ?> blog-post-card <?php echo esc_attr( $terms_of_item ); ?>">
                    <div class="project-item">
                        <div class="project-thumbs <?php echo esc_attr( $grayscale_display );?>">
			                <?php raw_addons_post_thumbnail( esc_attr( $thumb_size ) ); ?>
                        </div>
                        <div class="project-content d-flex gap-15 align-items-center justify-content-between">
                            <div class="project-info">
                                <<?php echo esc_attr( \Elementor\Utils::validate_html_tag( $title_tag ) ) ?> class="project-title"><a href="<?php the_permalink();?>"><?php the_title();?></a></<?php echo esc_attr( \Elementor\Utils::validate_html_tag( $title_tag ) ) ?>>
			                <?php if ( $category_display ) { ?>
                                <span class="project-cat"><?php
					                $i = 1;
					                $term_lists = get_the_terms( get_the_ID(), 'raw-addons-project-category' );
					                if( $term_lists ) {
						                foreach ( $term_lists as $term_list ){
							                $link = get_term_link( $term_list->term_id, 'raw-addons-project-category' ); ?>
							                <?php if ( $i > 1 ){ echo esc_html( ', ' ); } ?><a href="<?php echo esc_url( $link ); ?>">
							                <?php echo esc_html( $term_list->name ); ?></a><?php $i++; } } ?></span>
			                <?php } if ( $content_display == 'yes' ) { ?>
                                <div class="project-excerpt"><?php Fns::html( $content ); ?></div>
			                <?php } ?>
                        </div>

		                <?php if( $button_display ) { ?>
                            <div class="">
	                            <?php if( $link_popup == 'popup' ) { ?>
                                    <a class="raw-btn button-1" href="<?php echo wp_get_attachment_url( get_post_thumbnail_id() ); ?>"
                                       data-elementor-open-lightbox="yes"
                                       data-elementor-lightbox-slideshow="1"
                                       data-elementor-lightbox-title="<?php echo get_the_title(); ?>">
			                            <?php Icons_Manager::render_icon( $button_icon ); ?></a>
	                            <?php } else { ?>
                                    <a class="raw-btn button-1" href="<?php the_permalink();?>" aria-label="project link"><?php Icons_Manager::render_icon( $button_icon ); ?></a>
	                            <?php } ?>
                            </div>
		                <?php } ?>
                    </div>
                </div>
                </div>
            <?php $count++; } ?>
		<?php } ?>
	</div>
</div>