<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @var array $layout
 * @var array $items
 * @var string $columns
 * @var string $show_rating
 * @var string $verified_text
 */

defined( 'ABSPATH' ) || exit;

$layout       = $layout ?? 'layout-1';
$items        = $items ?? [];
$show_rating  = $show_rating ?? 'yes';
$verified_text= $verified_text ?? 'Verified';
?>
<div class="raw-addons-review <?php echo esc_attr( $layout ); ?>" style="display:grid;">
	<?php foreach ( $items as $item ) :
		$name    = $item['reviewer_name'] ?? '';
		$role    = $item['reviewer_role'] ?? '';
		$avatar  = $item['reviewer_avatar']['url'] ?? '';
		$rating  = (float) ( $item['rating'] ?? 5 );
		$text    = $item['review_text'] ?? '';
		$date    = $item['review_date'] ?? '';
		$verified= 'yes' === ( $item['verified'] ?? '' );
	?>
	<div class="rv-item elementor-repeater-item-<?php echo esc_attr( $item['_id'] ?? '' ); ?>">

		<?php if ( 'yes' === $show_rating ) : ?>
		<div class="rv-stars" aria-label="<?php echo esc_attr( number_format( $rating, 1 ) . ' out of 5 stars' ); ?>">
			<?php
			for ( $i = 1; $i <= 5; $i++ ) {
				if ( $rating >= $i ) {
					echo '<span class="star-filled" aria-hidden="true">&#9733;</span>';
				} elseif ( $rating >= $i - 0.5 ) {
					echo '<span class="star-half" aria-hidden="true">&#9733;</span>';
				} else {
					echo '<span class="star-empty" aria-hidden="true">&#9734;</span>';
				}
			}
			?>
		</div>
		<?php endif; ?>

		<?php if ( $text ) : ?>
		<p class="rv-text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>

		<div class="rv-author">
			<?php if ( $avatar ) : ?>
			<div class="rv-avatar">
				<img src="<?php echo esc_url( $avatar ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
			</div>
			<?php endif; ?>

			<div class="rv-meta">
				<?php if ( $name ) : ?>
				<strong class="rv-name"><?php echo esc_html( $name ); ?></strong>
				<?php endif; ?>
				<?php if ( $role ) : ?>
				<span class="rv-role"><?php echo esc_html( $role ); ?></span>
				<?php endif; ?>
				<?php if ( $date ) : ?>
				<span class="rv-date"><?php echo esc_html( $date ); ?></span>
				<?php endif; ?>
			</div>

			<?php if ( $verified ) : ?>
			<span class="rv-verified">
				<svg viewBox="0 0 20 20" fill="currentColor" width="14" height="14" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
				<?php echo esc_html( $verified_text ); ?>
			</span>
			<?php endif; ?>
		</div>

	</div>
	<?php endforeach; ?>
</div>
