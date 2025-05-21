<?php
/**
 * @var $heading_tag
 * @var $marquee_direction
 * @var $icon_type
 * @var $marquee_icon
 * @var $image
 * @var $items
 * @var $gradient_display
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;

$title_class = '';
if ( $gradient_display == 'yes' ) {
	$title_class = 'title-gradient';
}
?>
<div class="rawadd-marquee-slider">
	<div class="rawadd-marquee-inner <?php echo esc_attr( $marquee_direction ); ?>">
		<?php for ( $i = 1; $i <= 2; $i++ ) : ?>

			<div class="rawadd-marquee-item">
				<?php
				foreach ( $items as $item ) :

					$attr = '';
					if ( ! empty( $item['link']['url'] ) ) {
						$attr  = 'href="' . $item['link']['url'] . '"';
						$attr .= ! empty( $item['link']['is_external'] ) ? ' target="_blank"' : '';
						$attr .= ! empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : '';
						$title = '<a ' . $attr . '>' . $item['title'] . '</a>';
					} else {
						$title = $item['title'];
					}
					?>

                    <<?php echo esc_attr( $heading_tag ); ?> class="entry-title <?php echo esc_attr( $title_class ); ?>">
                        <span class="icon-holder">
                        <?php Icons_Manager::render_icon( $marquee_icon ); ?>
                    </span>
                        <?php echo Fns::html( $title ); ?>
                    </<?php echo esc_attr( $heading_tag ); ?>>

				<?php endforeach; ?>
			</div>
		<?php endfor; ?>
	</div>
</div>