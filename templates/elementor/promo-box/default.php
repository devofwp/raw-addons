<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Promo Box template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout       = $settings['layout'] ?? 'layout-1';
$badge        = $settings['badge_text'] ?? '';
$title        = $settings['title'] ?? '';
$subtitle     = $settings['subtitle'] ?? '';
$description  = $settings['description'] ?? '';
$image        = $settings['image']['url'] ?? '';
$btn1_text    = $settings['btn1_text'] ?? '';
$btn1_url     = $settings['btn1_url']['url'] ?? '#';
$btn1_ext     = ! empty( $settings['btn1_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$btn2_text    = $settings['btn2_text'] ?? '';
$btn2_url     = $settings['btn2_url']['url'] ?? '#';
$btn2_ext     = ! empty( $settings['btn2_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$coupon_code  = $settings['coupon_code'] ?? '';
$countdown    = $settings['countdown_date'] ?? '';
$widget_id    = $settings['_widget_id'] ?? uniqid( 'pb' );

?>
<div class="pb-wrap <?php echo esc_attr( $layout ); ?>">
	<div class="pb-box">

		<?php if ( $image && in_array( $layout, [ 'layout-2', 'layout-5', 'layout-8' ], true ) ) : ?>
		<div class="pb-image">
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>">
		</div>
		<?php endif; ?>

		<?php if ( $image && $layout === 'layout-3' ) : ?>
		<div class="pb-hero-bg" style="background-image:url('<?php echo esc_url( $image ); ?>');" aria-hidden="true"></div>
		<?php endif; ?>

		<div class="pb-inner">

			<?php if ( $badge ) : ?>
			<span class="pb-badge"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>

			<?php if ( $title ) : ?>
			<h2 class="pb-title"><?php echo wp_kses_post( nl2br( esc_html( $title ) ) ); ?></h2>
			<?php endif; ?>

			<?php if ( $subtitle ) : ?>
			<p class="pb-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<?php if ( $description ) : ?>
			<p class="pb-desc"><?php echo wp_kses_post( $description ); ?></p>
			<?php endif; ?>

			<?php if ( $layout === 'layout-6' && $countdown ) : ?>
			<div class="pb-countdown" data-pb-countdown="<?php echo esc_attr( $countdown ); ?>" id="pb-cd-<?php echo esc_attr( $widget_id ); ?>">
				<div class="pb-cd-unit"><span class="pb-cd-num" data-unit="d">00</span><span class="pb-cd-label"><?php esc_html_e( 'Days', 'raw-addons' ); ?></span></div>
				<div class="pb-cd-unit"><span class="pb-cd-num" data-unit="h">00</span><span class="pb-cd-label"><?php esc_html_e( 'Hrs', 'raw-addons' ); ?></span></div>
				<div class="pb-cd-unit"><span class="pb-cd-num" data-unit="m">00</span><span class="pb-cd-label"><?php esc_html_e( 'Min', 'raw-addons' ); ?></span></div>
				<div class="pb-cd-unit"><span class="pb-cd-num" data-unit="s">00</span><span class="pb-cd-label"><?php esc_html_e( 'Sec', 'raw-addons' ); ?></span></div>
			</div>
			<?php endif; ?>

			<?php if ( $layout === 'layout-10' && $coupon_code ) : ?>
			<div class="pb-coupon">
				<span class="pb-coupon-label"><?php esc_html_e( 'Use code:', 'raw-addons' ); ?></span>
				<button class="pb-coupon-code" data-pb-copy="<?php echo esc_attr( $coupon_code ); ?>" aria-label="<?php esc_attr_e( 'Copy coupon code', 'raw-addons' ); ?>">
					<?php echo esc_html( $coupon_code ); ?>
					<span class="pb-copy-icon" aria-hidden="true">&#x2398;</span>
				</button>
				<span class="pb-copy-msg" aria-live="polite"></span>
			</div>
			<?php endif; ?>

			<?php if ( $image && in_array( $layout, [ 'layout-4', 'layout-7', 'layout-9', 'layout-10' ], true ) ) : ?>
			<div class="pb-image-inline">
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>">
			</div>
			<?php endif; ?>

			<?php if ( $btn1_text || $btn2_text ) : ?>
			<div class="pb-buttons">
				<?php if ( $btn1_text ) : ?>
				<a href="<?php echo esc_url( $btn1_url ); ?>" class="pb-btn pb-btn-primary"<?php echo $btn1_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo esc_html( $btn1_text ); ?>
				</a>
				<?php endif; ?>
				<?php if ( $btn2_text ) : ?>
				<a href="<?php echo esc_url( $btn2_url ); ?>" class="pb-btn pb-btn-secondary"<?php echo $btn2_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo esc_html( $btn2_text ); ?>
				</a>
				<?php endif; ?>
			</div>
			<?php endif; ?>

		</div><!-- .pb-inner -->
	</div><!-- .pb-box -->
</div><!-- .pb-wrap -->
