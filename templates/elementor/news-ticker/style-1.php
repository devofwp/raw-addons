<?php
/**
 * @author  radiustheme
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
    <div class="foodmenu-breaking-news-ticker foodmenu-newsticker" data-newsticker="<?php echo esc_js( json_encode( $ticker_obj ) ) ?>">
		<?php if ( $breaking_title ) : ?>
            <div class="ticker-label">
				<?php
				if ( ! empty( $breaking_icon['value'] ) && in_array( $breaking_icon_post, [ 'left', 'both' ] ) ) {
					echo "<span class='elementor-icon'>";
					Icons_Manager::render_icon( $breaking_icon );
					echo "</span>";
				}
				?>
                <span class="breaking-title"><?php echo esc_html( $breaking_title ); ?></span>
				<?php
				if ( ! empty( $breaking_icon['value'] ) && in_array( $breaking_icon_post, [ 'right', 'both' ] ) ) {
					echo "<span class='elementor-icon'>";
					Icons_Manager::render_icon( $breaking_icon );
					echo "</span>";
				}
				?>
            </div>
		<?php endif; ?>
        <div class="ticker-news">
            <ul>
				<?php while ( $query->have_posts() ) : $query->the_post(); ?>
                    <li>
                        <a href="<?php the_permalink(); ?>">
							<?php
							if ( ! empty( $post_title_icon['value'] ) ) {
								echo "<span class='elementor-icon'>";
								Icons_Manager::render_icon( $post_title_icon );
								echo "</span>";
							}
							?>
                            <span class="title"><?php the_title() ?></span>
                        </a>
                    </li>
				<?php endwhile; ?>
            </ul>
        </div>
		<?php if ( $controls_visibility ) :
			$left = is_rtl() ? 'right' : 'left';
			$right = is_rtl() ? 'left' : 'right';
			?>
            <div class="ticker-controls">
                <button class="ticker-arrow"><span class="bn-prev"><i class="raw-icon-angle-<?php echo esc_attr($left) ?>"></i></span></button>
				<?php if ( $pause_visibility ) : ?>
                    <button class="ticker-pause"><span class="ticker-action"><i class="raw-icon-pause-thin pause-icon"></i><i class="raw-icon-play play-icon"></i></span></button>
				<?php endif; ?>
                <button class="ticker-arrow"><span class="bn-next"><i class="raw-icon-angle-<?php echo esc_attr($right) ?>"></i></span></button>
            </div>
		<?php endif; ?>
    </div>
<?php else: ?>
    <p><?php echo esc_html__( "No posts found", "food_menug" ) ?></p>
<?php endif; ?>
<?php wp_reset_postdata(); ?>