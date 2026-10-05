<?php
/**
 * Advanced Comparison Table template (plan headers + feature rows).
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout  = $settings['layout'] ?? 'layout-1';
$columns = $settings['columns'] ?? [];
$rows    = $settings['rows'] ?? [];

if ( empty( $columns ) || empty( $rows ) ) {
	return;
}

?>
<div class="act-wrap <?php echo esc_attr( $layout ); ?>">
	<div class="act-table-scroll">
		<table class="act-table" role="grid">
			<thead>
				<tr class="act-header-row">
					<th class="act-feature-head" scope="col"></th>
					<?php foreach ( $columns as $col ) :
						$is_hl  = ! empty( $col['is_highlight'] ) && $col['is_highlight'] === 'yes';
						$accent = $col['accent_color'] ?? '#3b82f6';
						$cls    = 'act-col-head' . ( $is_hl ? ' is-highlighted' : '' );
					?>
					<th class="<?php echo esc_attr( $cls ); ?>" scope="col" style="--act-accent:<?php echo esc_attr( $accent ); ?>">
						<div class="act-col-inner">
							<span class="act-col-name"><?php echo esc_html( $col['col_name'] ?? '' ); ?></span>
							<?php if ( ! empty( $col['col_badge'] ) ) : ?>
							<span class="act-col-badge"><?php echo esc_html( $col['col_badge'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $col['col_price'] ) ) : ?>
							<span class="act-col-price">
								<?php echo esc_html( $col['col_price'] ); ?>
								<?php if ( ! empty( $col['col_period'] ) ) : ?>
								<span class="act-col-period"><?php echo esc_html( $col['col_period'] ); ?></span>
								<?php endif; ?>
							</span>
							<?php endif; ?>
							<?php
							$btn_text = $col['col_btn_text'] ?? '';
							$btn_url  = $col['col_btn_url']['url'] ?? '';
							$btn_ext  = ! empty( $col['col_btn_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
							// A button without a link still shows (it rendered nothing).
							if ( $btn_text && $btn_url ) : ?>
							<a href="<?php echo esc_url( $btn_url ); ?>" class="act-col-btn"<?php echo $btn_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<?php echo esc_html( $btn_text ); ?>
							</a>
							<?php elseif ( $btn_text ) : ?>
							<span class="act-col-btn"><?php echo esc_html( $btn_text ); ?></span>
							<?php endif; ?>
						</div>
					</th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) :
					$is_section = ! empty( $row['is_section'] ) && $row['is_section'] === 'yes';
					$has_tip    = ! empty( $row['row_tooltip'] );

					if ( $is_section ) : ?>
					<tr class="act-row act-section-row">
						<td colspan="<?php echo count( $columns ) + 1; ?>" class="act-section-label">
							<?php echo esc_html( $row['row_label'] ?? '' ); ?>
						</td>
					</tr>
					<?php else : ?>
					<tr class="act-row">
						<td class="act-feature-cell">
							<?php echo esc_html( $row['row_label'] ?? '' ); ?>
							<?php if ( $has_tip ) : ?>
							<span class="act-tooltip" data-tip="<?php echo esc_attr( $row['row_tooltip'] ); ?>" aria-label="<?php echo esc_attr( $row['row_tooltip'] ); ?>">?</span>
							<?php endif; ?>
						</td>
						<?php foreach ( $columns as $ci => $col ) :
							$val_key = 'val_' . ( $ci + 1 );
							$val     = $row[ $val_key ] ?? '—';
							$is_hl   = ! empty( $col['is_highlight'] ) && $col['is_highlight'] === 'yes';
							$is_chk  = in_array( $val, [ '✓', '✔', 'yes', 'Yes' ], true );
							$is_crs  = in_array( $val, [ '—', '✗', '✘', 'no', 'No', '-' ], true );
							$cls     = 'act-cell';
							if ( $is_hl ) $cls .= ' is-highlighted';
							if ( $is_chk ) $cls .= ' act-check';
							if ( $is_crs ) $cls .= ' act-cross';
						?>
						<td class="<?php echo esc_attr( $cls ); ?>"><?php echo esc_html( $val ); ?></td>
						<?php endforeach; ?>
					</tr>
					<?php endif; ?>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
