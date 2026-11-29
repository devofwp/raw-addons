<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Spec Table.
 *
 * @var string $title
 * @var string $title_tag
 * @var string $note
 * @var array  $note_icon
 * @var string $look
 * @var array  $rows
 * @var string $show_head
 * @var string $col_1
 * @var string $col_2
 * @var string $col_3
 * @var string $default_label
 * @var string $scheme
 */

use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$rows = array_values( array_filter( (array) ( $rows ?? [] ), static fn( $r ) => '' !== trim( (string) ( $r['label'] ?? '' ) ) ) );
if ( ! $rows && '' === trim( (string) ( $title ?? '' ) ) ) {
	return;
}
$look  = in_array( $look ?? 'table', [ 'table', 'pairs', 'cards' ], true ) ? $look : 'table';
$pairs = 'pairs' === $look;
$span  = $pairs ? 2 : 3;
$tag  = UiKit::tag( $title_tag ?? 'h3', 'h3' );

/** Paragraphs from text with blank lines between them; inline HTML allowlisted. */
$paras = static function ( $text ) {
	foreach ( preg_split( '/\R\s*\R/', trim( (string) $text ) ) as $p ) {
		if ( '' !== trim( $p ) ) {
			echo '<p>';
			UiKit::rich( nl2br( trim( $p ), false ) );
			echo '</p>';
		}
	}
};

/** Name, tags and the per-device marker. */
$name = static function ( $r ) {
	echo '<span class="rst-name">';
	UiKit::rich( $r['label'] );
	echo '</span>';
	foreach ( array_filter( array_map( 'trim', explode( ',', (string) ( $r['tags'] ?? '' ) ) ) ) as $t ) {
		echo '<span class="rst-tag">' . esc_html( $t ) . '</span>';
	}
	if ( 'yes' === ( $r['responsive'] ?? '' ) ) {
		echo '<span class="rst-tag is-device" title="' . esc_attr__( 'Can differ on desktop, tablet and mobile', 'raw-addons' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v3h-2V5H5v9h7v2H9v2h3v2H6v-2h1v-2H5a2 2 0 0 1-2-2V5zm12 5h5a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1v-9a1 1 0 0 1 1-1zm1 2v7h3v-7h-3z"/></svg><span class="rui-sr">' . esc_html__( 'per device', 'raw-addons' ) . '</span></span>';
	}
};

$classes = [ 'rui', 'rst', 'raw-addons-spec-table', 'is-' . $look ];
if ( 'dark' === ( $scheme ?? 'light' ) ) {
	$classes[] = 'is-dark';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php if ( '' !== trim( (string) ( $title ?? '' ) ) ) : ?>
		<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted. ?> class="rst-title"><?php echo esc_html( $title ); ?></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php endif; ?>
	<?php if ( '' !== trim( (string) ( $note ?? '' ) ) ) : ?>
		<p class="rst-note"><?php UiKit::icon( $note_icon ?? [], 'rst-note-icon' ); ?><span><?php UiKit::rich( $note ); ?></span></p>
	<?php endif; ?>

	<?php if ( 'cards' === $look ) : ?>
		<div class="rst-cards">
			<?php
			// Group the rows: a Sub-heading starts a card, everything up to the next one is its tags.
			$cards = [];
			foreach ( $rows as $r ) {
				if ( 'heading' === ( $r['type'] ?? 'row' ) || ! $cards ) {
					$cards[] = [ 'head' => 'heading' === ( $r['type'] ?? 'row' ) ? $r : null, 'items' => [] ];
					if ( 'heading' === ( $r['type'] ?? 'row' ) ) {
						continue;
					}
				}
				$cards[ count( $cards ) - 1 ]['items'][] = $r;
			}
			foreach ( $cards as $card ) :
				?>
				<div class="rst-card">
					<?php if ( $card['head'] ) : ?>
						<div class="rst-card-title"><?php UiKit::rich( $card['head']['label'] ); ?></div>
						<?php if ( '' !== trim( (string) ( $card['head']['description'] ?? '' ) ) ) : ?>
							<div class="rst-card-note"><?php UiKit::rich( $card['head']['description'] ); ?></div>
						<?php endif; ?>
					<?php endif; ?>
					<?php if ( $card['items'] ) : ?>
						<ul>
							<?php foreach ( $card['items'] as $r ) : ?>
								<?php $item_type = $r['type'] ?? 'row'; ?>
								<?php if ( 'when' === $item_type || 'note' === $item_type ) : // Rich text, as in the table look. ?>
									<li class="rst-<?php echo esc_attr( $item_type ); ?>"><?php UiKit::rich( $r['label'] ?? '' ); ?></li>
								<?php else : ?>
									<li><?php $name( $r ); ?></li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php elseif ( $rows ) : ?>
		<div class="rst-wrap">
			<table class="rst-table">
				<?php if ( 'yes' === ( $show_head ?? 'yes' ) ) : ?>
					<thead><tr><th scope="col"><?php echo esc_html( $col_1 ?? '' ); ?></th><th scope="col"><?php echo esc_html( $col_2 ?? '' ); ?></th><?php if ( ! $pairs ) : ?><th scope="col"><?php echo esc_html( $col_3 ?? '' ); ?></th><?php endif; ?></tr></thead>
				<?php endif; ?>
				<tbody>
					<?php
					foreach ( $rows as $r ) :
						$type = $r['type'] ?? 'row';
						if ( 'heading' === $type ) :
							?>
							<tr class="rst-sub"><th colspan="<?php echo (int) $span; ?>" scope="colgroup"><?php UiKit::rich( $r['label'] ); ?></th></tr>
						<?php elseif ( 'when' === $type || 'note' === $type ) : ?>
							<tr class="rst-<?php echo esc_attr( $type ); ?>"><td colspan="<?php echo (int) $span; ?>"><?php UiKit::rich( $r['label'] ); ?></td></tr>
						<?php else : ?>
							<tr class="elementor-repeater-item-<?php echo esc_attr( $r['_id'] ?? '' ); ?><?php echo 'yes' === ( $r['in_run'] ?? '' ) ? ' rst-in-run' : ''; ?>">
								<th scope="row"><?php $name( $r ); ?></th>
								<td>
									<?php UiKit::rich( $r['options'] ?? '' ); ?>
									<?php if ( '' !== trim( (string) ( $r['default'] ?? '' ) ) ) : ?>
										<div class="rst-default"><?php echo esc_html( trim( ( $default_label ?? '' ) . ' ' . $r['default'] ) ); ?></div>
									<?php endif; ?>
								</td>
								<?php if ( ! $pairs ) : ?>
									<td>
										<?php if ( '' !== trim( (string) ( $r['description'] ?? '' ) ) ) : ?>
											<?php $paras( $r['description'] ); ?>
										<?php else : ?>
											<span class="rst-none" aria-hidden="true">&mdash;</span>
										<?php endif; ?>
									</td>
								<?php endif; ?>
							</tr>
						<?php endif; ?>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</div>
