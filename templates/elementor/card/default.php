<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Card Widget
 *
 * @var array  $layout
 * @var array  $image
 * @var string $thumbnail_size
 * @var string $badge_text
 * @var string $title
 * @var string $title_tag
 * @var string $content
 * @var array  $link
 * @var string $button_text
 * @var array  $button_icon
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;

$allowed_tags = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p' ];
$tag          = in_array( strtolower( $title_tag ), $allowed_tags, true ) ? $title_tag : 'h3';
?>
<div class="raw-addons-card <?php echo esc_attr( $layout ); ?>">

	<?php if ( ! empty( $image['id'] ) ) : ?>
		<div class="card-image">
			<?php
			echo Group_Control_Image_Size::get_attachment_image_html( $settings ?? [], 'thumbnail', 'image' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor builds the <img> with escaped attributes; wp_kses_post() would strip decoding/srcset.
			?>
		</div>
	<?php endif; ?>

	<div class="card-body">

		<?php if ( ! empty( $badge_text ) ) : ?>
			<span class="card-badge"><?php echo esc_html( $badge_text ); ?></span>
		<?php endif; ?>

		<?php if ( ! empty( $title ) ) : ?>
			<<?php echo esc_attr( $tag ); ?> class="card-title">
				<?php Fns::link_button( $link, $title ); ?>
			</<?php echo esc_attr( $tag ); ?>>
		<?php endif; ?>

		<?php if ( ! empty( $content ) ) : ?>
			<p class="card-text"><?php echo wp_kses_post( $content ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $link['url'] ) && ! empty( $button_text ) ) : ?>
			<a class="card-btn" <?php Fns::link_attr( $link ); ?>>
				<?php echo esc_html( $button_text ); ?>
				<?php if ( ! empty( $button_icon['value'] ) ) : ?>
					<span class="btn-icon">
						<?php Icons_Manager::render_icon( $button_icon, [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				<?php endif; ?>
			</a>
		<?php endif; ?>

	</div>
</div>
