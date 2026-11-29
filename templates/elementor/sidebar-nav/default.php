<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Sidebar Nav.
 *
 * @var array  $top_links
 * @var string $groups_label
 * @var array  $groups
 * @var array  $links
 * @var string $show_search
 * @var string $search_placeholder
 * @var string $empty_text
 * @var string $collapse
 * @var string $toggle_text
 * @var string $scheme
 */

use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$has_label = static fn( $i ) => '' !== trim( (string) ( $i['label'] ?? '' ) );
$top       = array_values( array_filter( (array) ( $top_links ?? [] ), $has_label ) );
$links     = array_values( array_filter( (array) ( $links ?? [] ), $has_label ) );
$groups    = array_values( array_filter( (array) ( $groups ?? [] ), static fn( $g ) => '' !== sanitize_title( (string) ( $g['slug'] ?? '' ) ) ) );
if ( ! $top && ! $links ) {
	return;
}

// The page being viewed, as a path, to mark its link current.
$path_of = static function ( $url ) {
	$path = wp_parse_url( (string) $url, PHP_URL_PATH );
	return null === $path || false === $path ? '' : trailingslashit( $path );
};
$here       = wp_doing_ajax() ? '' : $path_of( home_url( add_query_arg( [] ) ) );
$is_current = static function ( $item ) use ( $here, $path_of ) {
	$url = is_array( $item['link'] ?? null ) ? (string) ( $item['link']['url'] ?? '' ) : '';
	return '' !== $here && '' !== $url && '#' !== $url[0] && $path_of( $url ) === $here;
};

$collapse = in_array( $collapse ?? 'tablet', [ 'none', 'tablet', 'mobile' ], true ) ? $collapse : 'tablet';
$lower    = function_exists( 'mb_strtolower' ) ? 'mb_strtolower' : 'strtolower';
$classes  = [ 'rui', 'rsn', 'raw-addons-sidebar-nav', 'fold-' . $collapse ];
if ( 'dark' === ( $scheme ?? 'light' ) ) {
	$classes[] = 'is-dark';
}
$inner_id = 'rsn-' . substr( md5( wp_json_encode( [ $top, $links ] ) ), 0, 8 );

/** One link: <a> with the current-page marker, label and badge. */
$link = static function ( $item, $class = '' ) use ( $is_current ) {
	$attrs = UiKit::link_attrs( $item['link'] ?? '' );
	$cur   = $is_current( $item );
	echo '<a class="' . esc_attr( trim( $class . ( $cur ? ' is-current' : '' ) ) ) . '"' . ( $attrs ? $attrs : ' href="#"' ) . ( $cur ? ' aria-current="page"' : '' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link_attrs().
	UiKit::icon( $item['icon'] ?? [], 'rsn-icon' );
	echo '<span>' . esc_html( $item['label'] ) . '</span>';
	UiKit::badge( $item['badge'] ?? 'none', $item['badge_text'] ?? '', 'rsn-badge' );
	echo '</a>';
};
?>
<nav class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" aria-label="<?php echo esc_attr( '' !== trim( (string) ( $toggle_text ?? '' ) ) ? $toggle_text : __( 'Sidebar', 'raw-addons' ) ); ?>" data-rsn>
	<?php if ( 'none' !== $collapse ) : ?>
		<button type="button" class="rsn-toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $inner_id ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v2H3zm0 5h18v2H3zm0 5h18v2H3z"/></svg>
			<?php echo esc_html( $toggle_text ?? '' ); ?>
		</button>
	<?php endif; ?>
	<div class="rsn-inner" id="<?php echo esc_attr( $inner_id ); ?>">
		<?php if ( 'yes' === ( $show_search ?? 'yes' ) && $links ) : ?>
			<label class="rsn-search">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.5 3a7.5 7.5 0 0 1 5.96 12.05l4.25 4.24-1.42 1.42-4.24-4.25A7.5 7.5 0 1 1 10.5 3zm0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11z"/></svg>
				<span class="rui-sr"><?php echo esc_html( $search_placeholder ?? '' ); ?></span>
				<input type="search" data-rsn-filter placeholder="<?php echo esc_attr( $search_placeholder ?? '' ); ?>" autocomplete="off">
			</label>
		<?php endif; ?>

		<?php if ( $top ) : ?>
			<div class="rsn-top">
				<?php
				foreach ( $top as $item ) {
					$link( $item );
				}
				?>
			</div>
		<?php endif; ?>

		<?php if ( $links ) : ?>
			<?php if ( '' !== trim( (string) ( $groups_label ?? '' ) ) ) : ?>
				<div class="rsn-label"><?php echo esc_html( $groups_label ); ?></div>
			<?php endif; ?>
			<?php
			$render_list = static function ( $list ) use ( $link, $lower ) {
				echo '<ul class="rsn-links">';
				foreach ( $list as $item ) {
					echo '<li data-rsn-name="' . esc_attr( $lower( trim( (string) $item['label'] ) ) ) . '">';
					$link( $item );
					echo '</li>';
				}
				echo '</ul>';
			};
			$placed = [];
			foreach ( $groups as $g ) :
				$slug = sanitize_title( $g['slug'] );
				$list = array_filter( $links, static fn( $l ) => sanitize_title( (string) ( $l['group'] ?? '' ) ) === $slug );
				if ( ! $list ) {
					continue;
				}
				$placed += $list;
				$open    = 'yes' === ( $g['open'] ?? '' ) || array_filter( $list, $is_current );
				?>
				<details class="rsn-group elementor-repeater-item-<?php echo esc_attr( $g['_id'] ?? '' ); ?>"<?php echo $open ? ' open' : ''; ?> data-rsn-open="<?php echo $open ? '1' : '0'; ?>">
					<summary>
						<?php UiKit::icon( $g['icon'] ?? [], 'rsn-group-icon' ); ?>
						<span><?php echo esc_html( $g['title'] ?? $slug ); ?></span>
						<span class="rsn-count"><?php echo (int) count( $list ); ?></span>
					</summary>
					<?php $render_list( $list ); ?>
				</details>
				<?php
			endforeach;

			// Links without a matching group are listed on their own.
			$loose = array_diff_key( $links, $placed );
			if ( $loose ) {
				$render_list( $loose );
			}
			?>
			<p class="rsn-empty" hidden><?php echo esc_html( $empty_text ?? '' ); ?></p>
		<?php endif; ?>
	</div>
</nav>
