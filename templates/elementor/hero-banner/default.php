<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Hero Banner.
 *
 * @var array  $breadcrumbs
 * @var string $pill_badge
 * @var string $pill_text
 * @var array  $pill_link
 * @var array  $icon
 * @var string $icon_position
 * @var array  $tags
 * @var string $kicker
 * @var string $title
 * @var string $highlight
 * @var string $highlight_style
 * @var string $title_tag
 * @var string $size
 * @var string $description
 * @var array  $buttons
 * @var array  $proof
 * @var array  $tip_icon
 * @var string $tip_text
 * @var string $scheme
 */

use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$breadcrumbs = array_filter( (array) ( $breadcrumbs ?? [] ), static fn( $c ) => '' !== trim( (string) ( $c['label'] ?? '' ) ) );
$tags        = array_filter( (array) ( $tags ?? [] ), static fn( $t ) => '' !== trim( (string) ( $t['text'] ?? '' ) ) );
$has_icon    = UiKit::has_icon( $icon ?? [] );
$tag         = UiKit::tag( $title_tag ?? 'h1', 'h1' );
$size        = in_array( $size ?? '', [ 'md', 'lg', 'xl' ], true ) ? $size : 'lg';
$hl          = in_array( $highlight_style ?? '', [ 'gradient', 'accent', 'underline' ], true ) ? $highlight_style : 'gradient';
$classes     = [ 'rui', 'rhb', 'raw-addons-hero-banner', 'is-' . $size, 'hl-' . $hl ];
if ( 'dark' === ( $scheme ?? 'dark' ) ) {
	$classes[] = 'is-dark';
}
if ( $has_icon ) {
	$classes[] = 'icon-' . ( 'top' === ( $icon_position ?? 'left' ) ? 'top' : 'left' );
}
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php if ( $breadcrumbs ) : ?>
		<nav class="rhb-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'raw-addons' ); ?>">
			<?php
			$last = count( $breadcrumbs ) - 1;
			foreach ( array_values( $breadcrumbs ) as $i => $c ) :
				$attrs = UiKit::link_attrs( $c['link'] ?? '' );
				if ( $attrs ) :
					?>
					<a<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link_attrs(). ?>><?php echo esc_html( $c['label'] ); ?></a>
				<?php else : ?>
					<span<?php echo $i === $last ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $c['label'] ); ?></span>
				<?php endif; ?>
				<?php if ( $i < $last ) : ?>
					<span class="rhb-sep" aria-hidden="true">/</span>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<?php
	if ( '' !== trim( (string) ( $pill_text ?? '' ) ) ) :
		$attrs = UiKit::link_attrs( $pill_link ?? '' );
		$ptag  = $attrs ? 'a' : 'span';
		?>
		<<?php echo $ptag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed tag. ?> class="rhb-pill"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( '' !== trim( (string) ( $pill_badge ?? '' ) ) ) : ?>
				<b><?php echo esc_html( $pill_badge ); ?></b>
			<?php endif; ?>
			<span><?php echo esc_html( $pill_text ); ?></span>
			<?php if ( $attrs ) : ?>
				<span aria-hidden="true">&rarr;</span>
			<?php endif; ?>
		</<?php echo $ptag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php endif; ?>

	<div class="rhb-main">
		<?php if ( $has_icon ) : ?>
			<div class="rhb-icon"><?php UiKit::icon( $icon ); ?></div>
		<?php endif; ?>
		<div class="rhb-body">
			<?php if ( $tags ) : ?>
				<div class="rhb-tags">
					<?php
					foreach ( $tags as $t ) {
						if ( in_array( $t['type'] ?? '', [ 'free', 'pro' ], true ) ) {
							UiKit::badge( $t['type'], $t['text'] );
						} else {
							echo '<span class="rui-chip">' . esc_html( $t['text'] ) . '</span>';
						}
					}
					?>
				</div>
			<?php endif; ?>
			<?php if ( '' !== trim( (string) ( $kicker ?? '' ) ) ) : ?>
				<div class="rui-kicker rhb-kicker"><?php echo esc_html( $kicker ); ?></div>
			<?php endif; ?>
			<?php if ( '' !== trim( (string) ( $title ?? '' ) ) ) : ?>
				<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted. ?> class="rhb-title"><?php echo UiKit::highlight( $title, $highlight ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in highlight(). ?></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php endif; ?>
			<?php if ( '' !== trim( (string) ( $description ?? '' ) ) ) : ?>
				<p class="rhb-desc"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
			<?php UiKit::buttons( $buttons ?? [], 'rhb-btns' ); ?>
			<?php UiKit::checks( $proof ?? [], [], 'rhb-proof' ); ?>
		</div>
	</div>

	<?php if ( '' !== trim( (string) ( $tip_text ?? '' ) ) ) : ?>
		<div class="rhb-tip">
			<?php UiKit::icon( $tip_icon ?? [], 'rhb-tip-icon' ); ?>
			<span><?php UiKit::rich( $tip_text ); ?></span>
		</div>
	<?php endif; ?>
</div>
