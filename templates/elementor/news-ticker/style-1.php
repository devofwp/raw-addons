<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @author  devofwp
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

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use RawAddons\Modules\Svg;

?>
<?php if ( $query->have_posts() ) : ?>
    <div class="raw-addons-breaking-news-ticker raw-addons-newsticker<?php echo ! empty( $fixed_class ) ? ' ' . esc_attr( $fixed_class ) : ''; ?>" data-newsticker="<?php echo esc_js( wp_json_encode( $ticker_obj ) ) ?>">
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
				<?php // SVGs: the `icon-*` font these used is not shipped, so the buttons were blank. ?>
                <button class="ticker-arrow" aria-label="<?php esc_attr_e( 'Previous', 'raw-addons' ); ?>"><span class="bn-prev"><?php Svg::get_svg( 'chevron-right', true, is_rtl() ? '' : '180' ); ?></span></button>
				<?php if ( $pause_visibility ) : ?>
                    <button class="ticker-pause" aria-label="<?php esc_attr_e( 'Pause / Play', 'raw-addons' ); ?>"><span class="ticker-action"><span class="pause-icon"><?php Svg::get_svg( 'pause' ); ?></span><span class="play-icon"><?php Svg::get_svg( 'play' ); ?></span></span></button>
				<?php endif; ?>
                <button class="ticker-arrow" aria-label="<?php esc_attr_e( 'Next', 'raw-addons' ); ?>"><span class="bn-next"><?php Svg::get_svg( 'chevron-right', true, is_rtl() ? '180' : '' ); ?></span></button>
            </div>
		<?php endif; ?>
    </div>
<?php else: ?>
    <p><?php echo esc_html__( "No posts found", "raw-addons" ) ?></p>
<?php endif; ?>
<?php wp_reset_postdata(); ?>