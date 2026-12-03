<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Status Bars.
 *
 * @var string $title
 * @var string $title_tag
 * @var string $summary
 * @var string $note
 * @var int    $bars
 * @var string $unit_label
 * @var string $ok_text
 * @var array  $incidents
 * @var string $legend_start
 * @var string $legend_end
 * @var string $footer
 */

use RawAddons\Elementor\Widgets\StatusBars;

defined( 'ABSPATH' ) || exit;

$count = max( 1, min( StatusBars::MAX_BARS, absint( $bars ?? 90 ) ) );
$tag   = in_array( $title_tag ?? 'h3', [ 'h2', 'h3', 'h4', 'div', 'p' ], true ) ? $title_tag : 'h3';
$unit  = (string) ( $unit_label ?? '' );
$ok    = (string) ( $ok_text ?? '' );

// Position → [ level, label ]. When two incidents share a bar, the worse level wins.
$marks = [];
foreach ( (array) ( $incidents ?? [] ) as $inc ) {
	$pos   = absint( $inc['position'] ?? 0 );
	$level = in_array( $inc['level'] ?? '', StatusBars::LEVELS, true ) ? $inc['level'] : 'minor';
	if ( $pos < 1 || $pos > $count ) {
		continue;
	}
	if ( ! isset( $marks[ $pos ] ) || array_search( $level, StatusBars::LEVELS, true ) > array_search( $marks[ $pos ][0], StatusBars::LEVELS, true ) ) {
		$marks[ $pos ] = [ $level, (string) ( $inc['label'] ?? '' ) ];
	}
}

$head = '' !== trim( (string) ( $title ?? '' ) . ( $summary ?? '' ) . ( $note ?? '' ) );
$aria = trim( implode( ' · ', array_filter( [ (string) ( $title ?? '' ), (string) ( $summary ?? '' ), (string) ( $note ?? '' ) ] ) ) );
?>
<div class="raw-addons-status-bars rsb">
	<?php if ( $head ) : ?>
		<div class="rsb-head">
			<?php if ( '' !== trim( (string) ( $title ?? '' ) ) ) : ?>
				<<?php echo esc_attr( $tag ); ?> class="rsb-title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
			<?php endif; ?>
			<?php if ( '' !== trim( (string) ( $summary ?? '' ) . ( $note ?? '' ) ) ) : ?>
				<p class="rsb-meta">
					<?php if ( '' !== trim( (string) ( $summary ?? '' ) ) ) : ?>
						<b class="rsb-figure"><?php echo esc_html( $summary ); ?></b>
					<?php endif; ?>
					<?php if ( '' !== trim( (string) ( $summary ?? '' ) ) && '' !== trim( (string) ( $note ?? '' ) ) ) : ?>
						<span class="rsb-sep" aria-hidden="true">·</span>
					<?php endif; ?>
					<?php if ( '' !== trim( (string) ( $note ?? '' ) ) ) : ?>
						<span class="rsb-note"><?php echo esc_html( $note ); ?></span>
					<?php endif; ?>
				</p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="rsb-bars" role="img" aria-label="<?php echo esc_attr( $aria ); ?>">
		<?php
		for ( $i = 1; $i <= $count; $i++ ) :
			$level = $marks[ $i ][0] ?? 'ok';
			$tip   = trim( $unit . ' ' . $i ) . ': ' . ( isset( $marks[ $i ] ) && '' !== $marks[ $i ][1] ? $marks[ $i ][1] : $ok );
			?>
			<span class="rsb-bar is-<?php echo esc_attr( $level ); ?>" title="<?php echo esc_attr( $tip ); ?>"></span>
		<?php endfor; ?>
	</div>
	<?php if ( '' !== trim( (string) ( $legend_start ?? '' ) . ( $legend_end ?? '' ) ) ) : ?>
		<div class="rsb-legend"><span><?php echo esc_html( $legend_start ?? '' ); ?></span><span><?php echo esc_html( $legend_end ?? '' ); ?></span></div>
	<?php endif; ?>
	<?php if ( '' !== trim( (string) ( $footer ?? '' ) ) ) : ?>
		<p class="rsb-foot"><?php echo esc_html( $footer ); ?></p>
	<?php endif; ?>
</div>
