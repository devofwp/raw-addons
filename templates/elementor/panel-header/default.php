<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Panel Header.
 *
 * @var string $look
 * @var string $number
 * @var array  $icon
 * @var string $title
 * @var string $title_tag
 * @var string $badge
 * @var string $badge_text
 * @var string $action
 * @var string $action_text
 * @var array  $action_link
 * @var string $copy_target  Sanitised in PanelHeader::render().
 * @var string $copied_text
 */

use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$look   = in_array( $look ?? '', [ 'window', 'title', 'numbered' ], true ) ? $look : 'title';
$tag    = UiKit::tag( $title_tag ?? 'h3', 'h3' );
$action = in_array( $action ?? '', [ 'none', 'link', 'copy' ], true ) ? $action : 'none';
?>
<div class="rui rph raw-addons-panel-header is-<?php echo esc_attr( $look ); ?>">
	<?php if ( 'window' === $look ) : ?>
		<span class="rph-dots" aria-hidden="true"><i></i><i></i><i></i></span>
		<?php if ( '' !== trim( (string) ( $title ?? '' ) ) ) : ?>
			<span class="rph-label"><?php echo esc_html( $title ); ?></span>
		<?php endif; ?>
	<?php else : ?>
		<div class="rph-name">
			<?php if ( 'numbered' === $look && '' !== trim( (string) ( $number ?? '' ) ) ) : ?>
				<span class="rph-num"><?php echo esc_html( $number ); ?></span>
			<?php endif; ?>
			<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted. ?> class="rph-title">
				<?php
				if ( 'title' === $look ) {
					UiKit::icon( $icon ?? [], 'rph-icon' );
				}
				echo esc_html( $title ?? '' );
				?>
			</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php
			if ( 'numbered' === $look ) {
				UiKit::badge( $badge ?? 'none', $badge_text ?? '' );
			}
			?>
		</div>
		<?php
		if ( 'link' === $action && '' !== trim( (string) ( $action_text ?? '' ) ) ) :
			$attrs = UiKit::link_attrs( $action_link ?? '' );
			if ( $attrs ) :
				?>
				<a class="rph-link"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link_attrs(). ?>><?php echo esc_html( $action_text ); ?> <span aria-hidden="true">&rarr;</span></a>
				<?php
			endif;
		elseif ( 'copy' === $action && '' !== (string) ( $copy_target ?? '' ) ) :
			?>
			<button type="button" class="rph-copy" data-raw-copy="<?php echo esc_attr( $copy_target ); ?>" data-copied="<?php echo esc_attr( $copied_text ?? '' ); ?>">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 1H6a2 2 0 0 0-2 2v12h2V3h10V1zm3 4H10a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm0 16H10V7h9v14z"/></svg>
				<span><?php echo esc_html( '' !== trim( (string) ( $action_text ?? '' ) ) ? $action_text : __( 'Copy', 'raw-addons' ) ); ?></span>
			</button>
		<?php endif; ?>
	<?php endif; ?>
</div>
