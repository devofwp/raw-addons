<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Event List.
 *
 * @var array[] $items      Rows from EventFns::items(): title, url, datetime, day, month, details.
 * @var string  $title_tag
 * @var string  $link_title
 * @var string  $empty_text
 */

defined( 'ABSPATH' ) || exit;

$items     = is_array( $items ?? null ) ? $items : [];
$title_tag = in_array( $title_tag ?? '', [ 'h2', 'h3', 'h4', 'h5', 'div' ], true ) ? $title_tag : 'h3';
$linked    = 'yes' === ( $link_title ?? 'yes' );

if ( ! $items ) {
	if ( '' !== trim( (string) ( $empty_text ?? '' ) ) ) {
		echo '<p class="rel-empty">' . esc_html( $empty_text ) . '</p>';
	}

	return;
}
?>
<ul class="rel raw-addons-event-list">
	<?php foreach ( $items as $item ) : ?>
		<li class="rel-item">
			<time class="rel-date" datetime="<?php echo esc_attr( $item['datetime'] ); ?>">
				<span class="rel-day"><?php echo esc_html( $item['day'] ); ?></span>
				<span class="rel-month"><?php echo esc_html( $item['month'] ); ?></span>
			</time>
			<div class="rel-body">
				<<?php echo tag_escape( $title_tag ); ?> class="rel-title">
					<?php if ( $linked ) : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $item['title'] ); ?>
					<?php endif; ?>
				</<?php echo tag_escape( $title_tag ); ?>>
				<?php if ( '' !== $item['details'] ) : ?>
					<p class="rel-meta"><?php echo esc_html( $item['details'] ); ?></p>
				<?php endif; ?>
			</div>
		</li>
	<?php endforeach; ?>
</ul>
