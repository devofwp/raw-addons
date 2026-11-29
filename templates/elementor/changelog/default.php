<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Changelog.
 *
 * @var string $title
 * @var string $meta
 * @var array  $lines
 * @var string $footer
 * @var string $scheme
 */

use RawAddons\Elementor\Widgets\Changelog;
use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$lines = array_values( array_filter( (array) ( $lines ?? [] ), static fn( $l ) => '' !== trim( (string) ( $l['text'] ?? '' ) ) ) );
if ( ! $lines && '' === trim( (string) ( $title ?? '' ) ) ) {
	return;
}
$labels = [
	'new'      => __( 'New', 'raw-addons' ),
	'fix'      => __( 'Fix', 'raw-addons' ),
	'tweak'    => __( 'Tweak', 'raw-addons' ),
	'security' => __( 'Security', 'raw-addons' ),
	'improved' => __( 'Improved', 'raw-addons' ),
	'removed'  => __( 'Removed', 'raw-addons' ),
];
$classes = [ 'rui', 'rcl', 'raw-addons-changelog', 'dark' === ( $scheme ?? 'dark' ) ? 'is-dark' : 'is-light' ];
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php if ( '' !== trim( (string) ( $title ?? '' ) . ( $meta ?? '' ) ) ) : ?>
		<div class="rcl-bar">
			<span class="rcl-title"><?php echo esc_html( $title ?? '' ); ?></span>
			<span class="rcl-meta"><?php echo esc_html( $meta ?? '' ); ?></span>
		</div>
	<?php endif; ?>
	<?php if ( $lines ) : ?>
		<ul class="rcl-list">
			<?php
			foreach ( $lines as $l ) :
				$type  = in_array( $l['type'] ?? '', Changelog::TYPES, true ) ? $l['type'] : 'custom';
				$label = 'custom' === $type ? (string) ( $l['label'] ?? '' ) : $labels[ $type ];
				?>
				<li class="elementor-repeater-item-<?php echo esc_attr( $l['_id'] ?? '' ); ?>">
					<b class="rcl-tag is-<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $label ); ?></b>
					<span class="rcl-text"><?php UiKit::rich( $l['text'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php if ( '' !== trim( (string) ( $footer ?? '' ) ) ) : ?>
		<div class="rcl-foot"><?php UiKit::rich( $footer ); ?></div>
	<?php endif; ?>
</div>
