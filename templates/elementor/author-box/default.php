<?php
/**
 * Template: Author Box.
 *
 * The user comes from `AuthorFns`, and so does every field on the box. This
 * file owns the layout, the links, the accessible names and the notices.
 *
 * Two decisions live here rather than in the helper, and both are about the
 * same thing — the avatar, the name and the post count can all point at one
 * author archive, and three tab stops to the same place with the same name is
 * two too many:
 *
 *  - **The avatar's alt text is empty while the name is beside it**, because
 *    the name is the information and a screen reader would otherwise say it
 *    twice. The exception is a *linked* avatar that nothing named follows: an
 *    anchor around an `alt=""` image is a link with no accessible name, which
 *    is worse than the repetition, so there the alt carries the name.
 *  - **Only the first named archive link is a real one.** The rest keep their
 *    anchor — a mouse still expects the avatar to be clickable — and take
 *    `aria-hidden` + `tabindex="-1"`, which is what `LinkFns::attributes()`'s
 *    `$duplicate` argument is for. Which links exist has to be worked out
 *    before any of them is printed, which is why everything below is resolved
 *    first and the markup comes last.
 *
 * @var string       $author_source
 * @var array|string $author_id
 * @var string       $show_avatar
 * @var int|string   $avatar_size
 * @var string       $avatar_link
 * @var string       $show_name
 * @var string       $name_tag
 * @var string       $name_link
 * @var string       $show_bio
 * @var string       $show_count
 * @var string       $count_label
 * @var string       $count_link
 * @var string       $show_website
 * @var string       $website_label
 * @var string       $new_tab
 * @var array        $profile_links
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\AuthorFns;
use RawAddons\Helper\LinkFns;
use RawAddons\Helper\PostFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rab_source = in_array( $author_source ?? '', AuthorFns::SOURCES, true ) ? $author_source : 'post';
$rab_user   = AuthorFns::resolve_user(
	[
		'author_source' => $rab_source,
		'author_id'     => $author_id ?? [],
	]
);

if ( ! $rab_user ) {
	AuthorFns::no_author_notice( $rab_source );

	return;
}

$rab_show_avatar = 'yes' === ( $show_avatar ?? '' );
$rab_show_name   = 'yes' === ( $show_name ?? '' );
$rab_new_tab     = 'yes' === ( $new_tab ?? '' );
$rab_archive     = AuthorFns::archive_url( (int) $rab_user->ID );

$rab_name      = AuthorFns::name( (int) $rab_user->ID, 'yes' === ( $name_link ?? '' ) && '' !== $rab_archive );
$rab_has_name  = $rab_show_name && '' !== $rab_name['html'];
$rab_bio       = 'yes' === ( $show_bio ?? '' ) ? AuthorFns::bio( $rab_user ) : '';
$rab_website   = 'yes' === ( $show_website ?? '' ) ? AuthorFns::website( $rab_user ) : '';
$rab_profiles  = AuthorFns::profile_links(
	$rab_user,
	is_array( $profile_links ?? null ) ? $profile_links : [],
	$rab_new_tab
);

$rab_count_text = '';

if ( 'yes' === ( $show_count ?? '' ) ) {
	// The post type of the post this box is about, so an author box under a
	// custom post type counts that type. There is no post to ask on an author
	// archive or for a chosen user — and WordPress's own author archive lists
	// posts — so `post` is the answer there.
	$rab_post      = 'post' === $rab_source ? PostFns::resolve_post( [ 'post_source' => 'current' ] ) : null;
	$rab_post_type = $rab_post ? (string) $rab_post->post_type : 'post';

	$rab_count_text = AuthorFns::count_text(
		AuthorFns::post_count( $rab_user, $rab_post_type ),
		(string) ( $count_label ?? '' )
	);
}

// Which links to the archive there are. All three are decided here, before the
// first one is printed — see the file docblock.
$rab_name_linked   = $rab_has_name && '' !== $rab_name['link']['href'];
$rab_count_linked  = '' !== $rab_count_text && 'yes' === ( $count_link ?? '' ) && '' !== $rab_archive;
$rab_avatar_linked = $rab_show_avatar && 'yes' === ( $avatar_link ?? '' ) && '' !== $rab_archive;

$rab_avatar_alt = '';

if ( ! $rab_has_name || ( $rab_avatar_linked && ! $rab_name_linked && ! $rab_count_linked ) ) {
	$rab_avatar_alt = AuthorFns::display_name( (int) $rab_user->ID );
}

$rab_avatar = $rab_show_avatar ? AuthorFns::avatar( $rab_user, (int) ( $avatar_size ?? 96 ), $rab_avatar_alt ) : '';

if ( '' === $rab_avatar ) {
	$rab_avatar_linked = false;
}

// Has a link that assistive technology can name reached the archive yet? The
// avatar only counts when its alt text says who it is.
$rab_archive_named = $rab_avatar_linked && '' !== $rab_avatar_alt;

// Everything is off, or this user has filled nothing in. Worth saying out loud
// in the editor; the frontend stays silent.
if ( '' === $rab_avatar && ! $rab_has_name && '' === $rab_bio && '' === $rab_count_text && '' === $rab_website && ! $rab_profiles ) {
	PostFns::editor_notice(
		$rab_show_avatar && ! AuthorFns::avatars_enabled()
			? __( 'Nothing to show. Avatars are switched off under Settings → Discussion, and this user has filled in nothing else.', 'raw-addons' )
			: __( 'Nothing to show. Switch an element on, or check this user has filled their profile in.', 'raw-addons' )
	);

	return;
}

// Whitelisted against the `name_tag` control's own options — a tag name from a
// stored setting goes straight into markup.
$rab_tags     = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'div', 'span' ];
$rab_name_tag = strtolower( (string) ( $name_tag ?? 'h4' ) );
$rab_name_tag = in_array( $rab_name_tag, $rab_tags, true ) ? $rab_name_tag : 'h4';
?>
<div class="raw-addons-author-box">
	<?php if ( '' !== $rab_avatar ) : ?>
		<?php if ( $rab_avatar_linked ) : ?>
			<a class="rab-avatar"<?php echo LinkFns::attributes( AuthorFns::archive_link( $rab_archive ), '' === $rab_avatar_alt ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>>
				<?php
				// get_avatar(): core escapes every attribute it builds, and a
				// local-avatar plugin's own markup arrives through the same
				// filter WordPress itself prints unescaped.
				echo $rab_avatar; // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</a>
		<?php else : ?>
			<span class="rab-avatar"><?php echo $rab_avatar; // phpcs:ignore WordPress.Security.EscapeOutput -- see above. ?></span>
		<?php endif; ?>
	<?php endif; ?>

	<div class="rab-body">
		<?php if ( $rab_has_name ) : ?>
			<<?php echo $rab_name_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?> class="rab-name"><?php if ( $rab_name_linked ) : ?><a class="rab-name-link"<?php echo LinkFns::attributes( $rab_name['link'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. Never a duplicate: the avatar above only claims the accessible name when no name link follows it, so these two cannot both be named. ?>><?php echo $rab_name['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- esc_html() in the helper. ?></a><?php else : ?><?php echo $rab_name['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- esc_html() in the helper. ?><?php endif; ?></<?php echo $rab_name_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?>>
			<?php $rab_archive_named = $rab_archive_named || $rab_name_linked; ?>
		<?php endif; ?>

		<?php if ( '' !== $rab_bio ) : ?>
			<div class="rab-bio">
				<?php
				// wp_kses_post() then wpautop() in the helper: the profile
				// field carries limited markup by design.
				echo $rab_bio; // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $rab_count_text || '' !== $rab_website ) : ?>
			<ul class="rab-meta">
				<?php if ( '' !== $rab_count_text ) : ?>
					<li class="rab-meta-item rab-count">
						<?php if ( $rab_count_linked ) : ?>
							<a class="rab-meta-link"<?php echo LinkFns::attributes( AuthorFns::archive_link( $rab_archive ), $rab_archive_named ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>><?php echo esc_html( $rab_count_text ); ?></a>
							<?php $rab_archive_named = true; ?>
						<?php else : ?>
							<?php echo esc_html( $rab_count_text ); ?>
						<?php endif; ?>
					</li>
				<?php endif; ?>
				<?php if ( '' !== $rab_website ) : ?>
					<?php $rab_site_label = trim( (string) ( $website_label ?? '' ) ); ?>
					<li class="rab-meta-item rab-website">
						<?php // No whitespace inside the anchor: it underlines as part of the link. ?>
						<a class="rab-meta-link"<?php echo LinkFns::attributes( AuthorFns::profile_link( $rab_website, $rab_new_tab ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>><?php echo esc_html( '' !== $rab_site_label ? $rab_site_label : $rab_website ); ?></a>
					</li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $rab_profiles ) : ?>
			<ul class="rab-profiles">
				<?php foreach ( $rab_profiles as $rab_profile ) : ?>
					<li class="rab-profile-item">
						<a class="rab-profile"<?php echo LinkFns::attributes( $rab_profile['link'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>>
							<?php if ( ! empty( $rab_profile['icon']['value'] ) ) : ?>
								<span class="rab-profile-icon">
									<?php Icons_Manager::render_icon( $rab_profile['icon'], [ 'aria-hidden' => 'true' ] ); ?>
								</span>
							<?php endif; ?>
							<?php if ( $rab_profile['show_label'] || empty( $rab_profile['icon']['value'] ) ) : ?>
								<span class="rab-profile-label"><?php echo esc_html( $rab_profile['label'] ); ?></span>
							<?php else : ?>
								<?php
								// An icon on its own has no accessible name. A
								// clipped span adds one and still answers to
								// voice control, which an aria-label — which
								// replaces the visible text — would not.
								?>
								<span class="rab-sr"><?php echo esc_html( $rab_profile['label'] ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</div>
