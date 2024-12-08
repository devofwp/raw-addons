<?php
/**
 * @author  DevOfWP
 * @since   1.0
 * @version 1.0
 *
 * @var $title_tag
 * @var $ticker_speed
 * @var $ticker_title
 * @var $display_type
 * @var $ticker_delay
 * @var $ticker_item
 * @var $catid
 * @var $query_type
 */

use Elementor\Icons_Manager;

?>
<?php if ( $query->have_posts() ) : ?>
    <div class="rawadd-breaking-news-ticker rawadd-newsticker" data-newsticker="<?php echo esc_js( json_encode( $ticker_obj ) ) ?>">
		<?php if ( $breaking_title ) : ?>
            <div class="bn-label"><?php echo esc_html( $breaking_title ); ?></div>
		<?php endif; ?>
        <div class="bn-news">
            <ul>
				<?php while ( $query->have_posts() ) : $query->the_post(); ?>
                    <li>
                        <a href="<?php the_permalink(); ?>"><?php the_title() ?></a>
						<?php
						if ( ! empty($separator_icon) ) {
							Icons_Manager::render_icon( $separator_icon );
						}
						?>
                    </li>
				<?php endwhile; ?>
            </ul>
        </div>
		<?php if ( $controls_visibility ) : ?>
            <div class="bn-controls">
                <button><span class="bn-arrow bn-prev"></span></button>
                <button><span class="bn-action"></span></button>
                <button><span class="bn-arrow bn-next"></span></button>
            </div>
		<?php endif; ?>
    </div>
<?php else: ?>
    <p><?php echo esc_html__( "No posts found", "raw_addonsg" ) ?></p>
<?php endif; ?>
<?php wp_reset_postdata(); ?>