<?php
/**
 * Template: Post Excerpt.
 *
 * The post comes from `PostFns`, its excerpt from `PostExcerptFns` — core's
 * `the_excerpt()` recipe, at the length this widget asked for. This file owns
 * the wrapper, the Read More link and the notices.
 *
 * @var string       $post_source
 * @var array|string $post_id
 * @var string|int   $excerpt_length
 * @var string       $excerpt_more
 * @var string       $more_link_to
 * @var array        $more_link_url
 * @var string       $more_text
 * @var string       $more_position
 */

use RawAddons\Helper\PostExcerptFns;
use RawAddons\Helper\PostFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rpex_source = 'manual' === ( $post_source ?? 'current' ) ? 'manual' : 'current';
$rpex_post   = PostFns::resolve_post(
	[
		'post_source' => $rpex_source,
		'post_id'     => $post_id ?? [],
	]
);

if ( ! $rpex_post ) {
	PostFns::no_post_notice( $rpex_source );

	return;
}

$rpex_html = PostExcerptFns::excerpt_html(
	$rpex_post,
	absint( $excerpt_length ?? 0 ),
	(string) ( $excerpt_more ?? '' )
);

// A post with no excerpt and no content produces nothing at all — the usual
// state of a page built with Elementor, whose layout is not post content.
if ( '' === trim( wp_strip_all_tags( $rpex_html ) ) ) {
	PostFns::editor_notice( __( 'This post has no excerpt. Write one in the post editor\'s Excerpt box — a page built with Elementor has no content for WordPress to make one from.', 'raw-addons' ) );

	return;
}

$rpex_link = PostFns::post_link(
	(string) ( $more_link_to ?? 'none' ),
	is_array( $more_link_url ?? null ) ? $more_link_url : [],
	$rpex_post
);

// Whitelisted against the `more_position` control's own options.
$rpex_inline = 'inline' === ( $more_position ?? 'block' );

// The link's visible name is the same on every card in a loop, so the post it
// leads to is named in a visually hidden span — not an aria-label, which would
// replace the visible text and leave voice control with nothing to say.
$rpex_more_text = trim( (string) ( $more_text ?? '' ) );
$rpex_more_text = '' !== $rpex_more_text ? $rpex_more_text : __( 'Read More', 'raw-addons' );
$rpex_title     = trim( wp_strip_all_tags( (string) get_the_title( $rpex_post ) ) );

$rpex_classes = [ 'raw-addons-post-excerpt', $rpex_inline ? 'rpex-more-inline' : 'rpex-more-block' ];
?>
<div class="<?php echo esc_attr( implode( ' ', $rpex_classes ) ); ?>">
	<div class="rpex-text">
		<?php
		// The excerpt through `the_excerpt`, which core prints unescaped —
		// `wpautop` has just wrapped it in the markup being escaped away here
		// otherwise. Everything in it has been through kses-equivalent core
		// filters or `wp_trim_words()`, which strips tags outright.
		echo $rpex_html; // phpcs:ignore WordPress.Security.EscapeOutput
		?>
		<?php
		if ( $rpex_inline && '' !== $rpex_link['href'] ) {
			// Inside the text, so the last paragraph and the link share a line
			// once the stylesheet makes that paragraph inline. A sibling of
			// `.rpex-text` could not, whatever its own `display` was.
			require __DIR__ . '/more-link.php';
		}
		?>
	</div>
	<?php
	if ( ! $rpex_inline && '' !== $rpex_link['href'] ) {
		require __DIR__ . '/more-link.php';
	}
	?>
</div>
