<?php
/**
 * Template: Post Comments.
 *
 * The post comes from `PostFns`, the comments from `PostCommentsFns` — which
 * runs WordPress's own `comments_template()` either way and only chooses which
 * file it includes. This file owns the source resolution and the notices.
 *
 * There is deliberately **no markup of this widget's own here**: the wrapper,
 * the heading, the list and the form all live in
 * `templates/elementor/post-comments/comments.php`, because that is the file
 * core `require`s. Adding a wrapper around the result would put a second
 * element between the widget and its style selectors for nothing.
 *
 * @var string       $post_source
 * @var array|string $post_id
 * @var string       $comments_source
 * @var string       $show_title
 * @var string       $title_tag
 * @var string       $title_label
 * @var int|string   $avatar_size
 * @var string       $comment_type
 * @var string       $show_pagination
 * @var string       $show_closed
 * @var string       $closed_text
 * @var string       $show_form
 * @var string       $form_title
 * @var string       $form_submit
 */

use RawAddons\Helper\PostCommentsFns;
use RawAddons\Helper\PostFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rpcm_source = 'manual' === ( $post_source ?? 'current' ) ? 'manual' : 'current';
$rpcm_post   = PostFns::resolve_post(
	[
		'post_source' => $rpcm_source,
		'post_id'     => $post_id ?? [],
	]
);

if ( ! $rpcm_post ) {
	PostFns::no_post_notice( $rpcm_source );

	return;
}

// Asked before rendering rather than after: a post with no comments that is
// not taking any has nothing to say, and an empty heading over an empty list
// is worse than nothing. The password case answers false here too.
if ( ! PostCommentsFns::has_anything( $rpcm_post ) || post_password_required( $rpcm_post ) ) {
	PostCommentsFns::nothing_notice( $rpcm_post );

	return;
}

$rpcm_html = PostCommentsFns::render(
	$rpcm_post,
	(string) ( $comments_source ?? 'default' ),
	[
		'show_title'      => $show_title ?? 'yes',
		'title_tag'       => $title_tag ?? 'h3',
		'title_label'     => $title_label ?? '',
		'avatar_size'     => $avatar_size ?? 48,
		'comment_type'    => $comment_type ?? 'all',
		'show_pagination' => $show_pagination ?? 'yes',
		'show_closed'     => $show_closed ?? 'yes',
		'closed_text'     => $closed_text ?? '',
		'show_form'       => $show_form ?? 'yes',
		'form_title'      => $form_title ?? '',
		'form_submit'     => $form_submit ?? '',
	]
);

if ( '' === trim( $rpcm_html ) ) {
	// The theme's own template can legitimately decide to render nothing —
	// most of them return early when the post is protected or the main query
	// is not singular. Saying so beats a blank space in the canvas.
	PostFns::editor_notice( __( 'The comment template rendered nothing here. Switch Template to this widget\'s own layout, or check the theme\'s comments.php.', 'raw-addons' ) );

	return;
}

// Core's own markup, plus the theme's or this plugin's template: every part of
// it was escaped where it was built, exactly as a theme prints it.
echo $rpcm_html; // phpcs:ignore WordPress.Security.EscapeOutput
