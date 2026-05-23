<?php
/**
 * Pricing Table Pro template (with monthly/annual toggle).
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout          = $settings['layout'] ?? 'layout-1';
$currency        = $settings['currency'] ?? '$';
$label_monthly   = $settings['toggle_label_monthly'] ?? 'Monthly';
$label_annual    = $settings['toggle_label_annual'] ?? 'Annual';
$default_period  = $settings['default_period'] ?? 'monthly';
$savings_badge   = $settings['savings_badge'] ?? '';
$plans           = $settings['plans'] ?? [];
$widget_id       = $settings['_widget_id'] ?? uniqid( 'ptp' );

if ( empty( $plans ) ) {
	return;
}

$is_annual_default = $default_period === 'annual';

?>
<div class="ptp-wrap <?php echo esc_attr( $layout ); ?>" id="ptp-<?php echo esc_attr( $widget_id ); ?>">

	<div class="ptp-toggle-bar">
		<button class="ptp-toggle-btn<?php echo ! $is_annual_default ? ' is-active' : ''; ?>" data-ptp-period="monthly" aria-pressed="<?php echo ! $is_annual_default ? 'true' : 'false'; ?>">
			<?php echo esc_html( $label_monthly ); ?>
		</button>
		<button class="ptp-toggle-btn<?php echo $is_annual_default ? ' is-active' : ''; ?>" data-ptp-period="annual" aria-pressed="<?php echo $is_annual_default ? 'true' : 'false'; ?>">
			<?php echo esc_html( $label_annual ); ?>
			<?php if ( $savings_badge ) : ?>
			<span class="ptp-savings-badge"><?php echo esc_html( $savings_badge ); ?></span>
			<?php endif; ?>
		</button>
	</div>

	<div class="ptp-grid" data-ptp-default="<?php echo esc_attr( $default_period ); ?>">
		<?php foreach ( $plans as $plan ) :
			$is_hl         = ! empty( $plan['is_highlighted'] ) && $plan['is_highlighted'] === 'yes';
			$accent        = $plan['accent_color'] ?? '#3b82f6';
			$plan_name     = $plan['plan_name'] ?? '';
			$badge         = $plan['badge'] ?? '';
			$monthly_price = $plan['monthly_price'] ?? '0';
			$annual_price  = $plan['annual_price'] ?? '0';
			$annual_total  = $plan['annual_total'] ?? '';
			$btn_text      = $plan['btn_text'] ?? '';
			$btn_url       = $plan['btn_url']['url'] ?? '#';
			$btn_ext       = ! empty( $plan['btn_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
			$features_raw  = $plan['features'] ?? '';
			$features      = array_filter( array_map( 'trim', explode( "\n", $features_raw ) ) );
			$card_cls      = 'ptp-card' . ( $is_hl ? ' is-highlighted' : '' );
		?>
		<div class="<?php echo esc_attr( $card_cls ); ?>" style="--ptp-accent:<?php echo esc_attr( $accent ); ?>">
			<?php if ( $badge ) : ?>
			<span class="ptp-badge"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
			<div class="ptp-header">
				<h3 class="ptp-plan-name"><?php echo esc_html( $plan_name ); ?></h3>
			</div>
			<div class="ptp-pricing">
				<div class="ptp-price-wrap" data-ptp-period="monthly"<?php echo $is_annual_default ? ' hidden' : ''; ?>>
					<span class="ptp-currency"><?php echo esc_html( $currency ); ?></span>
					<span class="ptp-price"><?php echo esc_html( $monthly_price ); ?></span>
					<span class="ptp-period"><?php esc_html_e( '/ mo', 'raw-addons' ); ?></span>
				</div>
				<div class="ptp-price-wrap" data-ptp-period="annual"<?php echo ! $is_annual_default ? ' hidden' : ''; ?>>
					<span class="ptp-currency"><?php echo esc_html( $currency ); ?></span>
					<span class="ptp-price"><?php echo esc_html( $annual_price ); ?></span>
					<span class="ptp-period"><?php esc_html_e( '/ mo', 'raw-addons' ); ?></span>
					<?php if ( $annual_total ) : ?>
					<span class="ptp-annual-note">
						<?php
						printf(
							/* translators: %1$s currency symbol, %2$s annual total amount */
							esc_html__( 'Billed %1$s%2$s / year', 'raw-addons' ),
							esc_html( $currency ),
							esc_html( $annual_total )
						);
						?>
					</span>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( ! empty( $features ) ) : ?>
			<ul class="ptp-features">
				<?php foreach ( $features as $feature ) :
					$unavail = strncmp( $feature, '-', 1 ) === 0;
					$text    = $unavail ? ltrim( substr( $feature, 1 ) ) : $feature;
					$cls     = $unavail ? 'ptp-feature is-unavail' : 'ptp-feature is-avail';
				?>
				<li class="<?php echo esc_attr( $cls ); ?>"><?php echo esc_html( $text ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
			<?php if ( $btn_text ) : ?>
			<a href="<?php echo esc_url( $btn_url ); ?>" class="ptp-btn"<?php echo $btn_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php echo esc_html( $btn_text ); ?>
			</a>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
	</div>
</div>
