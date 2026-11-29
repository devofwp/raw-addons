<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @var string $layout
 * @var array  $headers
 * @var array  $rows
 * @var string $show_footer
 * @var string $footer_data
 */

defined( 'ABSPATH' ) || exit;

$layout      = $layout ?? 'layout-1';
$headers     = (array) ( $headers ?? [] );
$rows        = (array) ( $rows ?? [] );
$show_footer = $show_footer ?? '';
$footer_data = $footer_data ?? '';
?>
<div class="raw-addons-data-table <?php echo esc_attr( $layout ); ?>">
	<div class="dt-scroll-wrap">
		<table>
			<thead>
				<tr>
					<?php foreach ( $headers as $col ) : ?>
					<th scope="col"
						<?php if ( ! empty( $col['col_width'] ) ) echo 'style="width:' . absint( $col['col_width'] ) . '%"'; ?>>
						<?php echo esc_html( $col['label'] ?? '' ); ?>
					</th>
					<?php endforeach; ?>
				</tr>
			</thead>

			<tbody>
				<?php foreach ( $rows as $row ) :
					$cells   = array_map( 'trim', explode( '|', $row['row_data'] ?? '' ) );
					$classes = 'dt-row';
					if ( 'yes' === ( $row['highlight_row'] ?? '' ) ) {
						$classes .= ' is-highlighted';
					}
				?>
				<tr class="<?php echo esc_attr( $classes ); ?>">
					<?php foreach ( $headers as $i => $col ) : ?>
					<td data-label="<?php echo esc_attr( $col['label'] ?? '' ); ?>">
						<?php echo esc_html( $cells[ $i ] ?? '' ); ?>
					</td>
					<?php endforeach; ?>
				</tr>
				<?php endforeach; ?>
			</tbody>

			<?php if ( 'yes' === $show_footer && $footer_data ) :
				$footer_cells = array_map( 'trim', explode( '|', $footer_data ) );
			?>
			<tfoot>
				<tr>
					<?php foreach ( $headers as $i => $col ) : ?>
					<td><?php echo esc_html( $footer_cells[ $i ] ?? '' ); ?></td>
					<?php endforeach; ?>
				</tr>
			</tfoot>
			<?php endif; ?>
		</table>
	</div>
</div>
