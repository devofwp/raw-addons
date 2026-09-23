<?php
/**
 * Template: Featured Image.
 *
 * The post comes from `PostFns`, its image from `FeaturedImageFns` — core's
 * own `get_the_post_thumbnail()`. This file owns the figure, the frame, the
 * caption and the notices.
 *
 * @var string       $post_source
 * @var array|string $post_id
 * @var string       $image_size
 * @var string       $fallback
 * @var array        $fallback_image
 * @var string       $show_caption
 * @var string       $caption_source
 * @var string       $caption_text
 * @var string       $link_to
 * @var array        $link_url
 */

use RawAddons\Helper\FeaturedImageFns;
use RawAddons\Helper\LinkFns;
use RawAddons\Helper\PostFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rfi_source = 'manual' === ( $post_source ?? 'current' ) ? 'manual' : 'current';
$rfi_post   = PostFns::resolve_post(
	[
		'post_source' => $rfi_source,
		'post_id'     => $post_id ?? [],
	]
);

if ( ! $rfi_post ) {
	PostFns::no_post_notice( $rfi_source );

	return;
}

$rfi_image = FeaturedImageFns::image(
	$rfi_post,
	(string) ( $image_size ?? 'large' ),
	'image' === ( $fallback ?? 'none' ) && is_array( $fallback_image ?? null ) ? $fallback_image : []
);

if ( '' === $rfi_image['html'] ) {
	FeaturedImageFns::no_image_notice();

	return;
}

$rfi_link = FeaturedImageFns::link(
	(string) ( $link_to ?? 'none' ),
	is_array( $link_url ?? null ) ? $link_url : [],
	$rfi_post,
	$rfi_image['media']
);

$rfi_caption = 'yes' === ( $show_caption ?? '' )
	? FeaturedImageFns::caption(
		$rfi_image['attachment'],
		(string) ( $caption_source ?? 'caption' ),
		(string) ( $caption_text ?? '' )
	)
	: '';

// A <figure> is only a figure when it has a <figcaption>; without one it is a
// wrapper, and <div> says that without adding an empty grouping to the outline.
$rfi_figure_tag = '' !== $rfi_caption ? 'figure' : 'div';

// Not from a setting — from whether the caption came back empty — so there is
// nothing here to whitelist.
$rfi_frame_tag = '' !== $rfi_link['href'] ? 'a' : 'span';

$rfi_frame_classes = [ 'rfi-frame' ];

if ( $rfi_image['fallback'] ) {
	// The widget's own image, not the post's. Emitted whether or not this
	// stylesheet uses it, so a theme can tell the two apart.
	$rfi_frame_classes[] = 'is-fallback';
}
?>
<div class="raw-addons-featured-image">
	<<?php echo esc_attr( $rfi_figure_tag ); ?> class="rfi-figure">
		<<?php echo esc_attr( $rfi_frame_tag ); ?> class="<?php echo esc_attr( implode( ' ', $rfi_frame_classes ) ); ?>"<?php echo 'a' === $rfi_frame_tag ? LinkFns::attributes( $rfi_link ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>>
			<?php
			// Core's get_the_post_thumbnail(), or wp_get_attachment_image() for
			// the fallback; every attribute in it is escaped where it was built.
			echo $rfi_image['html']; // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</<?php echo esc_attr( $rfi_frame_tag ); ?>>
		<?php if ( '' !== $rfi_caption ) : ?>
			<figcaption class="rfi-caption">
				<?php
				// wp_kses_post() in the helper: a caption may carry a link.
				echo $rfi_caption; // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</figcaption>
		<?php endif; ?>
	</<?php echo esc_attr( $rfi_figure_tag ); ?>>
</div>
