<?php
/**
 * Template: Post Content.
 *
 * The post comes from `PostFns`, its content from `PostContentFns` — core's
 * `the_content()` recipe, or Elementor's own renderer for an Elementor-built
 * post. This file owns the wrapper, the placeholder and the notices.
 *
 * @var string       $post_source
 * @var array|string $post_id
 * @var string       $show_page_links
 */

use RawAddons\Helper\PostContentFns;
use RawAddons\Helper\PostFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rpco_source = 'manual' === ( $post_source ?? 'current' ) ? 'manual' : 'current';
$rpco_post   = PostFns::resolve_post(
	[
		'post_source' => $rpco_source,
		'post_id'     => $post_id ?? [],
	]
);

if ( ! $rpco_post ) {
	PostFns::no_post_notice( $rpco_source );

	return;
}

$rpco_html        = PostContentFns::render( $rpco_post, 'yes' === ( $show_page_links ?? 'yes' ) );
$rpco_placeholder = false;

if ( null === $rpco_html ) {
	// The post it would show is the one this widget is inside. Nothing on the
	// site; in the editor, stand-in content so the styles can still be set.
	if ( ! PostFns::is_edit_mode() ) {
		return;
	}

	PostFns::editor_notice( __( 'This widget is inside the post it would show, so placeholder text stands in for the content. On the site it shows nothing here.', 'raw-addons' ) );

	$rpco_html        = PostContentFns::placeholder_html();
	$rpco_placeholder = true;
} elseif ( '' === trim( $rpco_html ) ) {
	PostFns::editor_notice( __( 'This post has no content.', 'raw-addons' ) );

	return;
}

$wrapper_classes = [
	'raw-addons-post-content',
	// What core's Post Content block emits, and what themes and block styles
	// key content rules (alignments, galleries, embeds) on.
	'entry-content',
];

if ( $rpco_placeholder ) {
	$wrapper_classes[] = 'is-placeholder';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
	<?php
	// The post's own content through `the_content` (or Elementor's renderer),
	// which core prints unescaped; escaping here would break every embed,
	// shortcode and block. The placeholder is escaped where it is built.
	echo $rpco_html; // phpcs:ignore WordPress.Security.EscapeOutput
	?>
</div>
