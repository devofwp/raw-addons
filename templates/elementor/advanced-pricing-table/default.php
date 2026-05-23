<?php
/**
 * Advanced Pricing Table template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout   = $settings['layout'] ?? 'layout-1';
$currency = $settings['currency'] ?? '$';
$plans    = $settings['plans'] ?? [];

if ( empty( $plans ) ) {
	return;
}

?>
<div class="apt-wrap <?php echo esc_attr( $layout ); ?>">
	<div class="apt-grid">
		<?php foreach ( $plans as $plan ) :
			$is_hl       = ! empty( $plan['is_highlighted'] ) && $plan['is_highlighted'] === 'yes';
			$accent      = $plan['accent_color'] ?? '#3b82f6';
			$plan_name   = $plan['plan_name'] ?? '';
			$badge       = $plan['badge'] ?? '';
			$plan_desc   = $plan['plan_desc'] ?? '';
			$price       = $plan['price'] ?? '0';
			$period      = $plan['period'] ?? '/ month';
			$btn_text    = $plan['btn_text'] ?? '';
			$btn_url     = $plan['btn_url']['url'] ?? '#';
			$btn_ext     = ! empty( $plan['btn_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
			$features_raw = $plan['features'] ?? '';
			$features    = array_filter( array_map( 'trim', explode( "\n", $features_raw ) ) );
			$card_cls    = 'apt-card' . ( $is_hl ? ' is-highlighted' : '' );
		?>
		<div class="<?php echo esc_attr( $card_cls ); ?>" style="--apt-accent:<?php echo esc_attr( $accent ); ?>">
			<?php if ( $badge ) : ?>
			<span class="apt-badge"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
			<div class="apt-header">
				<h3 class="apt-plan-name"><?php echo esc_html( $plan_name ); ?></h3>
				<?php if ( $plan_desc ) : ?>
				<p class="apt-plan-desc"><?php echo esc_html( $plan_desc ); ?></p>
				<?php endif; ?>
			</div>
			<div class="apt-pricing">
				<span class="apt-currency"><?php echo esc_html( $currency ); ?></span>
				<span class="apt-price"><?php echo esc_html( $price ); ?></span>
				<span class="apt-period"><?php echo esc_html( $period ); ?></span>
			</div>
			<?php if ( ! empty( $features ) ) : ?>
			<ul class="apt-features">
				<?php foreach ( $features as $feature ) :
					$unavail = strncmp( $feature, '-', 1 ) === 0;
					$text    = $unavail ? ltrim( substr( $feature, 1 ) ) : $feature;
					$cls     = $unavail ? 'apt-feature is-unavail' : 'apt-feature is-avail';
				?>
				<li class="<?php echo esc_attr( $cls ); ?>"><?php echo esc_html( $text ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
			<?php if ( $btn_text ) : ?>
			<a href="<?php echo esc_url( $btn_url ); ?>" class="apt-btn"<?php echo $btn_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php echo esc_html( $btn_text ); ?>
			</a>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
	</div>
</div>
