<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Price Menu template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout   = $settings['layout'] ?? 'layout-1';
$currency = $settings['currency'] ?? '$';
$items    = $settings['items'] ?? [];

if ( empty( $items ) ) {
	return;
}

?>
<div class="pm-wrap <?php echo esc_attr( $layout ); ?>">
	<div class="pm-list">
		<?php foreach ( $items as $item ) :
			$is_section = ! empty( $item['is_section_title'] ) && $item['is_section_title'] === 'yes';
			$is_popular = ! empty( $item['is_popular'] ) && $item['is_popular'] === 'yes';
			$name       = $item['name'] ?? '';
			$desc       = $item['description'] ?? '';
			$price      = $item['price'] ?? '';
			$old_price  = $item['old_price'] ?? '';
			$image      = $item['image']['url'] ?? '';
			$badge      = $item['badge'] ?? '';
			$badge_col  = $item['badge_color'] ?? '#ef4444';

			if ( $is_section ) : ?>
			<div class="pm-section-title">
				<span><?php echo esc_html( $name ); ?></span>
			</div>
			<?php else : ?>
			<div class="pm-item<?php echo $is_popular ? ' pm-popular' : ''; ?>">
				<?php if ( $image ) : ?>
				<div class="pm-image">
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
				</div>
				<?php endif; ?>
				<div class="pm-body">
					<div class="pm-header">
						<span class="pm-name"><?php echo esc_html( $name ); ?></span>
						<?php if ( $badge ) : ?>
						<span class="pm-badge" style="background-color:<?php echo esc_attr( $badge_col ); ?>">
							<?php echo esc_html( $badge ); ?>
						</span>
						<?php endif; ?>
						<?php if ( $is_popular ) : ?>
						<span class="pm-popular-flag"><?php esc_html_e( '★ Popular', 'raw-addons' ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( $desc ) : ?>
					<p class="pm-desc"><?php echo wp_kses_post( $desc ); ?></p>
					<?php endif; ?>
				</div>
				<div class="pm-dots" aria-hidden="true"></div>
				<div class="pm-price-wrap">
					<?php if ( $old_price ) : ?>
					<span class="pm-old-price"><?php echo esc_html( $currency . $old_price ); ?></span>
					<?php endif; ?>
					<?php if ( $price ) : ?>
					<span class="pm-price"><?php echo esc_html( $currency . $price ); ?></span>
					<?php endif; ?>
				</div>
			</div>
			<div class="pm-divider" role="separator"></div>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
</div>
