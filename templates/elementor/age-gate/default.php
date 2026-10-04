<?php
/**
 * @var string $layout
 * @var string $title
 * @var string $description
 * @var string $enter_text
 * @var string $exit_text
 * @var array  $redirect_url
 * @var string $min_age
 * @var string $use_dob
 * @var string $remember
 * @var string $disclaimer
 * @var array  $logo
 * @var string $_widget_id
 */

defined( 'ABSPATH' ) || exit;

$layout      = $layout ?? 'layout-1';
$title       = $title ?? 'Age Verification';
$description = $description ?? '';
$enter_text  = $enter_text ?? 'I am 18 or older — Enter';
$exit_text   = $exit_text ?? 'I am under 18 — Exit';
$redirect    = $redirect_url['url'] ?? 'https://google.com';
$min_age     = absint( $min_age ?? 18 );
// Style 5 is the date-of-birth style, so it always asks for one.
$use_dob     = 'layout-5' === $layout ? 'yes' : ( $use_dob ?? '' );
$remember    = $remember ?? 'session';
$disclaimer  = $disclaimer ?? '';
$logo_url    = $logo['url'] ?? '';
$widget_id   = $_widget_id ?? uniqid( 'ag-' );

$cfg = wp_json_encode( [
	'minAge'      => $min_age,
	'useDob'      => 'yes' === $use_dob,
	'remember'    => $remember,
	'redirectUrl' => $redirect,
	'widgetId'    => $widget_id,
] );
?>
<div class="raw-addons-age-gate <?php echo esc_attr( $layout ); ?>"
	data-ag="<?php echo esc_attr( $cfg ); ?>"
	id="ag-<?php echo esc_attr( $widget_id ); ?>">

	<div class="ag-overlay" aria-modal="true" role="dialog"
		aria-label="<?php esc_attr_e( 'Age Verification', 'raw-addons' ); ?>">

		<div class="ag-card">

			<?php if ( $logo_url ) : ?>
			<div class="ag-logo">
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'Logo', 'raw-addons' ); ?>">
			</div>
			<?php elseif ( 'layout-7' === $layout ) : ?>
			<div class="ag-logo ag-logo-badge" aria-hidden="true"><?php echo esc_html( $min_age . '+' ); ?></div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
			<h2 class="ag-title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
			<p class="ag-desc"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>

			<?php if ( 'yes' === $use_dob ) : ?>
			<div class="ag-dob-wrap">
				<label for="ag-dob-<?php echo esc_attr( $widget_id ); ?>"><?php esc_html_e( 'Enter your date of birth', 'raw-addons' ); ?></label>
				<div class="ag-dob-fields">
					<input type="number" class="ag-dob-field ag-dob-month" placeholder="<?php esc_attr_e( 'MM', 'raw-addons' ); ?>" min="1" max="12" maxlength="2" aria-label="<?php esc_attr_e( 'Month', 'raw-addons' ); ?>">
					<span>/</span>
					<input type="number" class="ag-dob-field ag-dob-day" placeholder="<?php esc_attr_e( 'DD', 'raw-addons' ); ?>" min="1" max="31" maxlength="2" aria-label="<?php esc_attr_e( 'Day', 'raw-addons' ); ?>">
					<span>/</span>
					<input type="number" class="ag-dob-field ag-dob-year" placeholder="<?php esc_attr_e( 'YYYY', 'raw-addons' ); ?>" min="1900" max="<?php echo (int) date( 'Y' ); ?>" maxlength="4" aria-label="<?php esc_attr_e( 'Year', 'raw-addons' ); ?>">
				</div>
				<p class="ag-dob-error" hidden><?php printf( esc_html__( 'You must be at least %d years old to enter.', 'raw-addons' ), $min_age ); ?></p>
			</div>
			<?php endif; ?>

			<div class="ag-actions">
				<button class="ag-enter-btn">
					<?php echo esc_html( $enter_text ); ?>
				</button>
				<button class="ag-exit-btn">
					<?php echo esc_html( $exit_text ); ?>
				</button>
			</div>

			<?php if ( $disclaimer ) : ?>
			<p class="ag-disclaimer"><?php echo esc_html( $disclaimer ); ?></p>
			<?php endif; ?>

		</div>
	</div>

	<div class="ag-content">
		<!-- Page content shows here after verification -->
	</div>
</div>
