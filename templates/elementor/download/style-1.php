<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $title              string
 * @var $items              string
 * @var $animation          string
 * @var $animation_effect   string
 * @var $delay              string
 * @var $duration           string
 */

use RawAddons\Helper\Fns;

?>

<div class="download-list">
	<?php
    foreach ( $items as $item ):
//		$attr = '';
//		if ( !empty( $item['link']['url'] ) ) {
//			$attr  = 'href="' . $item['link']['url'] . '"';
//			$attr .= !empty( $item['link']['is_external'] ) ? ' target="_blank"' : '';
//			$attr .= !empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : '';
//		}
		?>
		<?php if ( empty( $item['title'] ) ) continue; ?>

        <div class="item-list">
            <a class="download-link" download <?php Fns::link_attr( $item['link'] ) ?>>
                <span class="text">
	                <?php \Elementor\Icons_Manager::render_icon( $item['list_icon'] ) ; ?>
	                <?php raw_addons_html( $item['title'], 'allow_title' );?>
                </span>
                <span class="icon"><i class="icon-dowp-download"></i></span>
            </a>
        </div>
	<?php endforeach; ?>
</div>