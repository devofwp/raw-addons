<?php
/**
 * @var $list
 * @var $icon_display
 * @version 1.0
 * @author  radiustheme
 * @since   1.0
 */

use TLPFoodMenu\Helper\Fns;
use Elementor\Icons_Manager;

?>
<div class="foodmenu-icon-list">
	<ul class="list-items">
		<?php
		foreach ( $list as $item ) {
			$link = $item['url'] ?? '';
			?>
			<li class="icon-list">
				<a class="title-link" <?php Fns::link_attr( $link ); ?>>
					<?php
					if ( $icon_display === 'yes' && ! empty( $item['list_icon']['value'] ) ) {
						echo "<span class='elementor-icon'>";
						Icons_Manager::render_icon( $item['list_icon'] );
						echo '</span>';
					}
					?>
					<span><?php echo Fns::html( $item['title'], 'title' ); ?></span>
				</a>
			</li>
			<?php
		}
		?>
	</ul>
</div>
