<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $heading_tag
 * @var $marquee_direction
 * @var $icon_type
 * @var $marquee_icon
 * @var $image
 * @var $items
 * @var $gradient_display
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;

?>
<div class="rawadd-marquee-slider">
    <div class="rawadd-marquee-inner <?php echo esc_attr( $marquee_direction ); ?>">
		<?php for ( $i = 1;
		$i <= 2;
		$i ++ ){ ?>
	    <?php ; ?>
        <div class="rawadd-marquee-item">
			<?php foreach ( $items as $item ) :

			$attr = '';
			if ( ! empty( $item['link']['url'] ) ) {
				$attr  = 'href="' . $item['link']['url'] . '"';
				$attr  .= ! empty( $item['link']['is_external'] ) ? ' target="_blank"' : '';
				$attr  .= ! empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : '';
				$title = '<a ' . $attr . '>' . $item['title'] . '</a>';
			} else {
				$title = $item['title'];
			}
			?>
            <<?php echo esc_attr( $heading_tag ); ?> class="entry-title <?php if ( $gradient_display == 'yes' ) { ?>title-gradient<?php } ?>">
                <span class="icon-holder">
                    <?php Icons_Manager::render_icon( $marquee_icon ); ?>
                </span>
                <?php echo Fns::html( $title ); ?>
             </<?php echo esc_attr( $heading_tag ); ?>>



	<?php endforeach; ?>
    </div>
	<?php }; ?>
</div>
</div>