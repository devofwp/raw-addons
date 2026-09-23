<?php
/**
 * Template: Post Meta.
 *
 * The post comes from `PostFns`, each item's value from `PostMetaFns`. This
 * file owns the list, the separators, the icons and the prefixes.
 *
 * Every item is resolved *before* anything is printed, because an item that
 * turns out to have nothing to say — a post in no categories, an unset custom
 * field — disappears along with the separator that would have gone in front of
 * it. Deciding that while printing is what leaves a bullet hanging at the
 * start of a line.
 *
 * @var string       $post_source
 * @var array|string $post_id
 * @var array        $meta_items
 * @var string       $separator_text
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\LinkFns;
use RawAddons\Helper\PostFns;
use RawAddons\Helper\PostMetaFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rpme_source = 'manual' === ( $post_source ?? 'current' ) ? 'manual' : 'current';
$rpme_post   = PostFns::resolve_post(
	[
		'post_source' => $rpme_source,
		'post_id'     => $post_id ?? [],
	]
);

if ( ! $rpme_post ) {
	PostFns::no_post_notice( $rpme_source );

	return;
}

$rpme_items = PostMetaFns::items( $rpme_post, is_array( $meta_items ?? null ) ? $meta_items : [] );

if ( ! $rpme_items ) {
	PostFns::editor_notice( __( 'Nothing to show. Add an item, or check this post has the ones you chose.', 'raw-addons' ) );

	return;
}

// Markup, not a CSS `content:` on the separator — the text comes from a control
// and a quote mark in it would close the CSS string and leak into the rule.
// `display` is still the stylesheet's, so a responsive Layout can drop the
// separators on the breakpoints where the items stack.
$rpme_separator = trim( (string) ( $separator_text ?? '' ) );
?>
<div class="raw-addons-post-meta">
	<ul class="rpme-list">
		<?php foreach ( $rpme_items as $rpme_index => $rpme_item ) : ?>
			<li class="rpme-item rpme-item-<?php echo esc_attr( $rpme_item['type'] ); ?>">
				<?php if ( $rpme_index && '' !== $rpme_separator ) : ?>
					<span class="rpme-separator" aria-hidden="true"><?php echo esc_html( $rpme_separator ); ?></span>
				<?php endif; ?>
				<span class="rpme-body">
					<?php if ( ! empty( $rpme_item['icon']['value'] ) ) : ?>
						<span class="rpme-icon">
							<?php Icons_Manager::render_icon( $rpme_item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
						</span>
					<?php endif; ?>
					<?php if ( '' !== $rpme_item['prefix'] ) : ?>
						<span class="rpme-prefix"><?php echo esc_html( $rpme_item['prefix'] ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $rpme_item['link']['href'] ) : ?>
						<a class="rpme-link"<?php echo LinkFns::attributes( $rpme_item['link'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>>
							<?php
							// Escaped by the resolver: esc_html() for a name or
							// a date, kses for the comment count, and anchors
							// built one by one for the terms.
							echo $rpme_item['html']; // phpcs:ignore WordPress.Security.EscapeOutput
							?>
						</a>
					<?php else : ?>
						<span class="rpme-value"><?php echo $rpme_item['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?></span>
					<?php endif; ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
