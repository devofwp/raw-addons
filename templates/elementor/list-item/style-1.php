<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @var $list
 * @var $icon_display
 * @version 1.0
 * @author  devofwp
 * @since   1.0
 */

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;

?>
<div class="raw-addons-icon-list">
	<ul class="list-items">
		<?php
		foreach ( $list as $item ) {
			$link = $item['url'] ?? '';
			?>
			<li class="icon-list elementor-repeater-item-<?php echo esc_attr( $item['_id'] ?? '' ); ?>">
				<a class="title-link" <?php Fns::link_attr( $link ); ?>>
					<?php
					if ( $icon_display === 'yes' && ! empty( $item['list_icon']['value'] ) ) {
						echo "<span class='elementor-icon'>";
						Icons_Manager::render_icon( $item['list_icon'] );
						echo '</span>';
					}
					?>
					<span><?php Fns::html( $item['title'], 'title' ); ?></span>
				</a>
			</li>
			<?php
		}
		?>
	</ul>
</div>
