<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @var $heading_tag
 * @var $marquee_direction
 * @var $icon_type
 * @var $marquee_icon
 * @var $image
 * @var $items
 * @var $gradient_display
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;

?>
<div class="raw-addons-marquee-slider">
	<div class="raw-addons-marquee-inner <?php echo esc_attr( $marquee_direction ); ?>">
		<?php for ( $i = 1; $i <= 2; $i++ ) : ?>

			<div class="raw-addons-marquee-item">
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

                    <<?php echo esc_attr( \Elementor\Utils::validate_html_tag( $heading_tag ) ); ?> class="post-title">
                        <span class="icon-holder">
                        <?php Icons_Manager::render_icon( $marquee_icon ); ?>
                    </span>
                        <span class="title"><?php Fns::html( $title ); ?></span>
                    </<?php echo esc_attr( \Elementor\Utils::validate_html_tag( $heading_tag ) ); ?>>

				<?php endforeach; ?>
			</div>
		<?php endfor; ?>
	</div>
</div>