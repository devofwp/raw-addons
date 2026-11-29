<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Post Comments — this plugin's own comment template.
 *
 * **This file is not rendered by `Fns::get_template()`.** It is `require`d by
 * WordPress's own `comments_template()`, which is pointed at it through the
 * `comments_template` filter for the length of one call — the same way
 * `WC_Template_Loader::comments_template_loader` swaps in WooCommerce's review
 * template. So by the time this runs, core has already queried the comments,
 * applied `comments_array`, worked out `max_num_comment_pages` and set `cpage`.
 * @see \RawAddons\Helper\PostCommentsFns for why both modes go through that
 * function rather than calling `wp_list_comments()` directly.
 *
 * Core `require`s this file, so nothing can be passed to it: the widget's
 * settings come from `PostCommentsFns::arg()` / `::on()`. Every local here is
 * prefixed `rpcm_` because `comments_template()`'s own locals — `$comments`,
 * `$comment_author`, `$req` — are in scope and themes expect them intact.
 *
 * The password check is `PostCommentsFns::render()`'s, not this file's: core's
 * `comments_template()` does not make it, and doing it once at the top of the
 * only caller is better than a second copy here.
 */

use RawAddons\Helper\PostCommentsFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rpcm_post  = get_post();
$rpcm_count = (int) get_comments_number( $rpcm_post );
$rpcm_open  = comments_open( $rpcm_post );

// Threaded replies move the form around with core's own script. Enqueued here
// rather than declared in get_script_depends(), which is per widget *type* and
// cannot know whether this instance has threading on — see RESUME.md. Widgets
// render early enough for the handle to still reach the footer.
if ( $rpcm_open && get_option( 'thread_comments' ) ) {
	wp_enqueue_script( 'comment-reply' );
}

// `#comments` is the anchor core's own links point at — `get_comments_link()`
// builds it, and the Post Meta widget's comment item links to it. Two comment
// blocks on one page therefore share the id, exactly as two theme comment
// sections would; core's `#respond` has the same property.
?>
<div id="comments" class="raw-addons-post-comments">
	<?php if ( PostCommentsFns::on( 'show_title', true ) && $rpcm_count > 0 ) : ?>
		<?php
		// Whitelisted against the `title_tag` control's own options — a tag
		// name from a stored setting goes straight into markup.
		$rpcm_tags = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'div', 'span' ];
		$rpcm_tag  = strtolower( (string) PostCommentsFns::arg( 'title_tag', 'h3' ) );
		$rpcm_tag  = in_array( $rpcm_tag, $rpcm_tags, true ) ? $rpcm_tag : 'h3';
		?>
		<<?php echo $rpcm_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?> class="rpcm-title"><?php echo esc_html( PostCommentsFns::title_text( $rpcm_post, (string) PostCommentsFns::arg( 'title_label' ) ) ); ?></<?php echo $rpcm_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?>>
	<?php endif; ?>

	<?php if ( $rpcm_count > 0 ) : ?>
		<ol class="rpcm-list comment-list">
			<?php
			wp_list_comments(
				[
					// `style` decides the walker's own tag: anything but `div`
					// gives <li>, which is what this <ol> wants.
					'style'       => 'ol',
					// Forced rather than left to the theme. Core defaults this
					// to `current_theme_supports( 'html5', 'comment-list' )
					// ? 'html5' : 'xhtml'`, and the two produce *different*
					// markup — <article class="comment-body"> with
					// <div class="comment-metadata"> against
					// <div class="comment-body"> with
					// <div class="comment-meta commentmetadata">. This widget
					// owns the layout, so it picks one and the stylesheet can
					// rely on it.
					'format'      => 'html5',
					'avatar_size' => (int) PostCommentsFns::arg( 'avatar_size', 48 ),
					'short_ping'  => true,
					'type'        => 'comment' === PostCommentsFns::arg( 'comment_type', 'all' ) ? 'comment' : 'all',
					// max_depth, page and per_page are left at '' so core reads
					// the site's own threading and paging settings — the same
					// ones comments_template() queried with. Overriding one
					// here and not the other is how a list stops matching its
					// own pagination.
				]
			);
			?>
		</ol>

		<?php
		// paginate_comments_links() returns nothing unless the *main* query is
		// singular — it is not the post we stood up that it asks. In the editor
		// that is true (Elementor re-renders through a `p=` query) and on a
		// single post it is true; in a template part on an archive it is not,
		// and the links are silently empty. There is deliberately no
		// `is_singular()` guard here: core's own early return makes one
		// redundant, and the empty-result check below is what keeps a bare
		// <nav> off the page either way. (A mutation pass proved the guard
		// could not fail — see the roadmap entry.)
		$rpcm_pages = PostCommentsFns::on( 'show_pagination', true )
			? (string) paginate_comments_links( [ 'echo' => false, 'type' => 'list' ] )
			: '';
		?>
		<?php if ( '' !== trim( $rpcm_pages ) ) : ?>
			<nav class="rpcm-pagination" aria-label="<?php esc_attr_e( 'Comments navigation', 'raw-addons' ); ?>">
				<?php
				// Core's own markup: a <ul> of links it escaped itself.
				echo $rpcm_pages; // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</nav>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( ! $rpcm_open && $rpcm_count > 0 && PostCommentsFns::on( 'show_closed', true ) ) : ?>
		<?php
		// comment_form() below prints nothing at all when comments are closed
		// — it fires `comment_form_comments_closed` and returns — so this line
		// is ours to add or leave out. Only shown when there are comments to
		// have closed the door on; a post that never took any says nothing.
		?>
		<p class="rpcm-closed"><?php echo esc_html( (string) PostCommentsFns::arg( 'closed_text', __( 'Comments are closed.', 'raw-addons' ) ) ); ?></p>
	<?php endif; ?>

	<?php if ( PostCommentsFns::on( 'show_form', true ) ) : ?>
		<div class="rpcm-form">
			<?php
			// Only the three strings the widget offers controls for are passed.
			// Everything else stays core's, so `comment_form_defaults`,
			// `comment_form_default_fields` and every plugin hooked to them
			// keep working — which is where a captcha or a consent checkbox
			// comes from.
			$rpcm_form = array_filter(
				[
					'title_reply'  => trim( (string) PostCommentsFns::arg( 'form_title' ) ),
					'label_submit' => trim( (string) PostCommentsFns::arg( 'form_submit' ) ),
					'class_submit' => 'submit rpcm-submit',
				]
			);

			comment_form( $rpcm_form, $rpcm_post );
			?>
		</div>
	<?php endif; ?>
</div>
