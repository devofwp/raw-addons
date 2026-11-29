<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Icon Card Grid.
 *
 * @var string $look
 * @var array  $items
 * @var string $title_tag
 * @var string $scheme
 * @var string $show_search
 * @var string $search_placeholder
 * @var string $show_chips
 * @var string $all_label
 * @var string $show_tiers
 * @var string $grouped
 * @var string $sync_hash
 * @var string $empty_text
 * @var array  $groups
 * @var string $toolbar_sticky
 */

use RawAddons\Helper\UiKit;

defined( 'ABSPATH' ) || exit;

$look    = in_array( $look ?? '', [ 'feature', 'step', 'tile', 'row', 'stat', 'shot', 'ruled' ], true ) ? $look : 'feature';
$items   = array_values( (array) ( $items ?? [] ) );
$groups  = array_values( array_filter( (array) ( $groups ?? [] ), static fn( $g ) => '' !== trim( (string) ( $g['slug'] ?? '' ) ) ) );
$tag     = UiKit::tag( $title_tag ?? 'h3', 'h3' );
$search  = 'yes' === ( $show_search ?? '' );
$chips   = 'yes' === ( $show_chips ?? '' ) && $groups;
$tiers   = 'yes' === ( $show_tiers ?? '' );
$grouped = 'yes' === ( $grouped ?? '' ) && $groups;
$filter  = $search || $chips || $tiers;

if ( ! $items ) {
	return;
}

$classes = [ 'rui', 'ricg', 'raw-addons-icon-card-grid', 'is-' . $look ];
if ( 'dark' === ( $scheme ?? 'light' ) ) {
	$classes[] = 'is-dark';
}
if ( 'yes' === ( $toolbar_sticky ?? '' ) ) {
	$classes[] = 'has-sticky-bar';
}

// Lower-cased text the search matches against (title, text, keywords, group title).
$group_titles = [];
foreach ( $groups as $g ) {
	$group_titles[ sanitize_title( $g['slug'] ) ] = (string) ( $g['title'] ?? '' );
}

/**
 * One card.
 */
$card = static function ( $item, $n ) use ( $look, $tag, $group_titles ) {
	$attrs  = UiKit::link_attrs( $item['link'] ?? '' );
	$el     = $attrs ? 'a' : 'div';
	$group  = sanitize_title( (string) ( $item['group'] ?? '' ) );
	$badge  = (string) ( $item['badge'] ?? 'none' );
	$tier   = in_array( $badge, [ 'free', 'pro' ], true ) ? $badge : '';
	$title  = (string) ( $item['title'] ?? '' );
	$desc   = (string) ( $item['description'] ?? '' );
	$count  = (string) ( $item['count'] ?? '' );
	$hay    = function_exists( 'mb_strtolower' ) ? 'mb_strtolower' : 'strtolower';
	$search = $hay( trim( $title . ' ' . wp_strip_all_tags( $desc ) . ' ' . ( $item['keywords'] ?? '' ) . ' ' . ( $group_titles[ $group ] ?? '' ) ) );
	$cls    = 'ricg-card elementor-repeater-item-' . ( $item['_id'] ?? '' ) . ( 'yes' === ( $item['featured'] ?? '' ) ? ' is-featured' : '' );

	echo '<' . $el . ' class="' . esc_attr( $cls ) . '"' . $attrs // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed tag; $attrs escaped in link_attrs().
		. ' data-group="' . esc_attr( $group ) . '" data-tier="' . esc_attr( $tier ) . '" data-search="' . esc_attr( $search ) . '">';

	if ( 'stat' === $look ) {
		echo '<b class="ricg-num">' . esc_html( $count );
		if ( '' !== trim( (string) ( $item['suffix'] ?? '' ) ) ) {
			echo '<span>' . esc_html( $item['suffix'] ) . '</span>';
		}
		echo '</b>';
		if ( '' !== $title ) {
			echo '<' . $tag . ' class="ricg-title">' . esc_html( $title ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted tag.
		}
		if ( '' !== $desc ) {
			echo '<p class="ricg-desc">';
			UiKit::rich( $desc );
			echo '</p>';
		}
		echo '</' . $el . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	if ( 'shot' === $look ) {
		$img = is_array( $item['image'] ?? null ) ? $item['image'] : [];
		echo '<span class="ricg-shot">';
		if ( ! empty( $img['id'] ) ) {
			echo wp_get_attachment_image( (int) $img['id'], 'large', false, [ 'alt' => $title, 'loading' => 'lazy' ] );
		} elseif ( ! empty( $img['url'] ) ) {
			echo '<img src="' . esc_url( $img['url'] ) . '" alt="' . esc_attr( $title ) . '" loading="lazy">';
		} else {
			UiKit::icon( $item['icon'] ?? [], 'ricg-icon' );
		}
		echo '</span><span class="ricg-cap">';
		if ( '' !== $count ) {
			echo '<span class="ricg-n">' . esc_html( $count ) . '</span>';
		}
		echo '<' . $tag . ' class="ricg-title">' . esc_html( $title ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted tag.
		UiKit::badge( $badge, $item['badge_text'] ?? '', 'ricg-badge' );
		echo '</span></' . $el . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	if ( 'ruled' === $look ) {
		echo '<span class="ricg-n">' . esc_html( '' !== $count ? $count : sprintf( '%02d', $n + 1 ) ) . '</span>';
		echo '<' . $tag . ' class="ricg-title">' . esc_html( $title ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted tag.
		echo '<span class="ricg-desc">';
		UiKit::rich( $desc );
		echo '</span>';
		$tags = array_filter( array_map( 'trim', explode( ',', (string) ( $item['tags'] ?? '' ) ) ) );
		if ( $tags ) {
			echo '<span class="ricg-tags">';
			foreach ( $tags as $t ) {
				echo '<span class="rui-chip">' . esc_html( $t ) . '</span>';
			}
			echo '</span>';
		}
		echo '</' . $el . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	if ( 'step' === $look ) {
		echo '<span class="ricg-n" aria-hidden="true">' . esc_html( '' !== $count ? $count : (string) ( $n + 1 ) ) . '</span>';
	} elseif ( 'tile' === $look && '' !== $count ) {
		echo '<span class="ricg-count">' . esc_html( $count ) . '</span>';
	}

	UiKit::icon( $item['icon'] ?? [], 'ricg-icon' );

	echo '<span class="ricg-body">';
	if ( '' !== $title ) {
		echo '<' . $tag . ' class="ricg-title">' . esc_html( $title ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- allowlisted tag.
	}
	if ( '' !== $desc ) {
		echo '<span class="ricg-desc">';
		UiKit::rich( $desc );
		echo '</span>';
	}
	echo '</span>';

	UiKit::badge( $badge, $item['badge_text'] ?? '', 'ricg-badge' );
	echo '</' . $el . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
};
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo $filter ? ' data-ricg-filter' . ( 'yes' === ( $sync_hash ?? '' ) ? ' data-ricg-hash' : '' ) : ''; ?>>
	<?php if ( $filter ) : ?>
		<div class="ricg-bar">
			<?php if ( $search ) : ?>
				<label class="ricg-search">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.5 3a7.5 7.5 0 0 1 5.96 12.05l4.25 4.24-1.42 1.42-4.24-4.25A7.5 7.5 0 1 1 10.5 3zm0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11z"/></svg>
					<span class="rui-sr"><?php echo esc_html( $search_placeholder ?? __( 'Search', 'raw-addons' ) ); ?></span>
					<input type="search" data-ricg-search placeholder="<?php echo esc_attr( $search_placeholder ?? '' ); ?>" autocomplete="off">
					<kbd aria-hidden="true">/</kbd>
				</label>
			<?php endif; ?>
			<?php if ( $chips || $tiers ) : ?>
				<div class="ricg-filters">
					<?php if ( $chips ) : ?>
						<div class="ricg-chips" role="group" aria-label="<?php esc_attr_e( 'Filter by group', 'raw-addons' ); ?>">
							<button type="button" class="is-active" aria-pressed="true" data-ricg-chip="all"><?php echo esc_html( $all_label ?? __( 'All', 'raw-addons' ) ); ?> <span><?php echo count( $items ); ?></span></button>
							<?php
							foreach ( $groups as $g ) :
								$slug = sanitize_title( $g['slug'] );
								$n    = count( array_filter( $items, static fn( $i ) => sanitize_title( (string) ( $i['group'] ?? '' ) ) === $slug ) );
								if ( ! $n ) {
									continue;
								}
								?>
								<button type="button" aria-pressed="false" data-ricg-chip="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $g['title'] ?? $slug ); ?> <span><?php echo (int) $n; ?></span></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( $tiers ) : ?>
						<div class="ricg-tiers" role="group" aria-label="<?php esc_attr_e( 'Filter by plan', 'raw-addons' ); ?>">
							<button type="button" class="is-active" aria-pressed="true" data-ricg-tier="all"><?php esc_html_e( 'All', 'raw-addons' ); ?></button>
							<button type="button" aria-pressed="false" data-ricg-tier="free"><?php esc_html_e( 'Free', 'raw-addons' ); ?></button>
							<button type="button" aria-pressed="false" data-ricg-tier="pro"><?php esc_html_e( 'Pro', 'raw-addons' ); ?></button>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $grouped ) : ?>
		<?php
		foreach ( $groups as $g ) :
			$slug  = sanitize_title( $g['slug'] );
			$list  = array_filter( $items, static fn( $i ) => sanitize_title( (string) ( $i['group'] ?? '' ) ) === $slug );
			if ( ! $list ) {
				continue;
			}
			?>
			<section class="ricg-group elementor-repeater-item-<?php echo esc_attr( $g['_id'] ?? '' ); ?>" id="<?php echo esc_attr( $slug ); ?>" data-ricg-group="<?php echo esc_attr( $slug ); ?>">
				<header class="ricg-group-head">
					<?php UiKit::icon( $g['icon'] ?? [], 'ricg-group-icon' ); ?>
					<div>
						<h2 class="ricg-group-title"><?php echo esc_html( $g['title'] ?? '' ); ?></h2>
						<?php if ( '' !== trim( (string) ( $g['description'] ?? '' ) ) ) : ?>
							<p class="ricg-group-desc"><?php echo esc_html( $g['description'] ); ?></p>
						<?php endif; ?>
					</div>
					<span class="ricg-group-count"><?php echo (int) count( $list ); ?></span>
				</header>
				<div class="ricg-grid">
					<?php
					$n = 0;
					foreach ( $list as $item ) {
						$card( $item, $n++ );
					}
					?>
				</div>
			</section>
		<?php endforeach; ?>
	<?php else : ?>
		<div class="ricg-grid">
			<?php
			foreach ( $items as $n => $item ) {
				$card( $item, $n );
			}
			?>
		</div>
	<?php endif; ?>

	<?php if ( $filter ) : ?>
		<p class="ricg-empty" hidden><?php echo esc_html( $empty_text ?? '' ); ?></p>
	<?php endif; ?>
</div>
