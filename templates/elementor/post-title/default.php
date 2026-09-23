<?php
/**
 * Template: Post Title.
 *
 * The post and its title come from `PostTitleFns` — core's own
 * `get_the_title()`. This file owns the heading, the link and the notices.
 *
 * @var string       $post_source
 * @var array|string $post_id
 * @var string       $title_tag
 * @var string       $link_to
 * @var array        $link_url
 */

use RawAddons\Helper\LinkFns;
use RawAddons\Helper\PostFns;
use RawAddons\Helper\PostTitleFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rpti_source = 'manual' === ( $post_source ?? 'current' ) ? 'manual' : 'current';
$rpti_post   = PostFns::resolve_post(
	[
		'post_source' => $rpti_source,
		'post_id'     => $post_id ?? [],
	]
);

if ( ! $rpti_post ) {
	PostFns::no_post_notice( $rpti_source );

	return;
}

$rpti_link = PostFns::post_link(
	(string) ( $link_to ?? 'none' ),
	is_array( $link_url ?? null ) ? $link_url : [],
	$rpti_post
);

$rpti_title = PostTitleFns::title_html( $rpti_post, '' !== $rpti_link['href'] );

// A title that is only markup (`<br>`) is no title: an empty heading is an
// empty landmark in the outline.
if ( '' === trim( wp_strip_all_tags( $rpti_title ) ) ) {
	PostFns::editor_notice( __( 'This post has no title.', 'raw-addons' ) );

	return;
}

// Whitelisted against the `title_tag` control's own options — a tag name from
// a stored setting goes straight into markup.
$rpti_tags = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'div', 'span' ];
$rpti_tag  = strtolower( (string) ( $title_tag ?? 'h1' ) );
$rpti_tag  = in_array( $rpti_tag, $rpti_tags, true ) ? $rpti_tag : 'h1';

// No whitespace inside the heading: it would render as a leading space in an
// inline or justified title.
?>
<div class="raw-addons-post-title">
	<<?php echo $rpti_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?> class="rpti-title"><?php if ( '' !== $rpti_link['href'] ) : ?><a class="rpti-link"<?php echo LinkFns::attributes( $rpti_link ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>><?php echo $rpti_title; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_kses_post() in the helper. ?></a><?php else : ?><?php echo $rpti_title; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_kses_post() in the helper. ?><?php endif; ?></<?php echo $rpti_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?>>
</div>
