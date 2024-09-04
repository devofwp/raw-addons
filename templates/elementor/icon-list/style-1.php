<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $list
 * @var $icon_display
 */

use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;

?>
<div class="dowp-icon-list">
	<ul class="list-items">
		<?php
		foreach ( $list as $item ) {
			$link = $item['url'] ?? ''; ?>
			<li class="icon-list">
				<a class="title-link" <?php Fns::link_attr( $link ); ?>>
				<?php
				if ( $icon_display == 'yes' ) {
					Icons_Manager::render_icon( $item['list_icon'] );
				}
				?>
				<span><?php echo raw_addons_html( $item['title'], 'allow_title' ); ?></span>
				</a>
			</li>
			<?php
		} ?>
	</ul>
</div>
