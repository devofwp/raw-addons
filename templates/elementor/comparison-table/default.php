<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Comparison Table template.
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
<div class="ct-wrap <?php echo esc_attr( $layout ); ?>">
	<div class="ct-table-scroll">
		<table class="ct-table" role="grid">
			<thead>
				<tr class="ct-head-row">
					<?php foreach ( $columns as $col ) :
						$is_hl = ! empty( $col['is_highlight'] ) && $col['is_highlight'] === 'yes';
						$cls   = $is_hl ? ' ct-head-highlight' : '';
					?>
					<th class="ct-head-cell<?php echo esc_attr( $cls ); ?>" scope="col">
						<?php if ( ! empty( $col['col_icon']['value'] ) ) : ?>
						<span class="ct-col-icon" aria-hidden="true">
							<?php \Elementor\Icons_Manager::render_icon( $col['col_icon'], [ 'aria-hidden' => 'true' ] ); ?>
						</span>
						<?php endif; ?>
						<span class="ct-col-label"><?php echo esc_html( $col['col_label'] ?? '' ); ?></span>
						<?php if ( ! empty( $col['col_sub'] ) ) : ?>
						<span class="ct-col-sub"><?php echo esc_html( $col['col_sub'] ); ?></span>
						<?php endif; ?>
					</th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) :
					$is_section = ! empty( $row['is_section'] ) && $row['is_section'] === 'yes';
					if ( $is_section ) : ?>
					<tr class="ct-row ct-section-row">
						<td colspan="<?php echo count( $columns ); ?>" class="ct-section-label">
							<?php echo esc_html( $row['row_label'] ?? '' ); ?>
						</td>
					</tr>
					<?php else : ?>
					<tr class="ct-row">
						<?php
						foreach ( $columns as $ci => $col ) :
							$is_hl = ! empty( $col['is_highlight'] ) && $col['is_highlight'] === 'yes';
							$cls   = $is_hl ? ' ct-col-highlight' : '';
							if ( $ci === 0 ) :
							?>
							<td class="ct-feature-label<?php echo esc_attr( $cls ); ?>">
								<?php echo esc_html( $row['row_label'] ?? '' ); ?>
							</td>
							<?php else :
								$val     = $row[ 'col_' . $ci . '_value' ] ?? '—';
								$is_chk  = in_array( $val, [ '✓', '✔', 'yes', 'Yes' ], true );
								$is_crs  = in_array( $val, [ '—', '✗', '✘', 'no', 'No', '-' ], true );
								$val_cls = $is_chk ? ' ct-check' : ( $is_crs ? ' ct-cross' : '' );
							?>
							<td class="ct-cell<?php echo esc_attr( $cls . $val_cls ); ?>">
								<span class="ct-val"><?php echo esc_html( $val ); ?></span>
							</td>
							<?php endif; ?>
						<?php endforeach; ?>
					</tr>
					<?php endif; ?>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
