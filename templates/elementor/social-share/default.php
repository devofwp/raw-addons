<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Social Share template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout      = $settings['layout'] ?? 'layout-1';
$share_label = $settings['share_label'] ?? '';
$platforms   = $settings['platforms'] ?? [];
$btn_size    = $settings['button_size'] ?? 'md';
$widget_id   = $settings['_widget_id'] ?? uniqid( 'ss' );

$url_source = $settings['url_source'] ?? 'current';
if ( $url_source === 'custom' && ! empty( $settings['custom_url']['url'] ) ) {
	$share_url = esc_url( $settings['custom_url']['url'] );
} else {
	$share_url = ''; // JS will use window.location.href at runtime
}

$custom_title = $settings['custom_title'] ?? '';
if ( ! $custom_title ) {
	$custom_title = get_the_title() ?: get_bloginfo( 'name' );
}

// Platform meta: icon, label, brand color
$platform_meta = [
	'facebook'  => [ 'icon' => 'fab fa-facebook-f',  'label' => 'Facebook',  'color' => '#1877f2' ],
	'twitter'   => [ 'icon' => 'fab fa-x-twitter',   'label' => 'Twitter',   'color' => '#000000' ],
	'linkedin'  => [ 'icon' => 'fab fa-linkedin-in', 'label' => 'LinkedIn',  'color' => '#0077b5' ],
	'whatsapp'  => [ 'icon' => 'fab fa-whatsapp',    'label' => 'WhatsApp',  'color' => '#25d366' ],
	'telegram'  => [ 'icon' => 'fab fa-telegram',    'label' => 'Telegram',  'color' => '#0088cc' ],
	'pinterest' => [ 'icon' => 'fab fa-pinterest',   'label' => 'Pinterest', 'color' => '#e60023' ],
	'reddit'    => [ 'icon' => 'fab fa-reddit-alien','label' => 'Reddit',    'color' => '#ff4500' ],
	'email'     => [ 'icon' => 'fas fa-envelope',    'label' => 'Email',     'color' => '#64748b' ],
	'copy'      => [ 'icon' => 'fas fa-link',        'label' => 'Copy Link', 'color' => '#475569' ],
];

if ( empty( $platforms ) ) {
	return;
}

?>
<div class="ss-wrap <?php echo esc_attr( $layout ); ?> ss-size-<?php echo esc_attr( $btn_size ); ?>"
	data-ss-url="<?php echo esc_attr( $share_url ); ?>"
	data-ss-title="<?php echo esc_attr( $custom_title ); ?>"
	id="ss-<?php echo esc_attr( $widget_id ); ?>">

	<?php if ( $share_label ) : ?>
	<span class="ss-label"><?php echo esc_html( $share_label ); ?></span>
	<?php endif; ?>

	<div class="ss-list">
		<?php foreach ( $platforms as $item ) :
			$platform = $item['platform'] ?? 'facebook';
			$meta     = $platform_meta[ $platform ] ?? $platform_meta['facebook'];
			$label    = ! empty( $item['custom_label'] ) ? $item['custom_label'] : $meta['label'];
			$is_copy  = $platform === 'copy';
		?>
		<button class="ss-btn ss-btn-<?php echo esc_attr( $platform ); ?>"
			data-ss-platform="<?php echo esc_attr( $platform ); ?>"
			style="--ss-color:<?php echo esc_attr( $meta['color'] ); ?>"
			aria-label="<?php echo esc_attr( sprintf( /* translators: %s: social network name. */ esc_html__( 'Share on %s', 'raw-addons' ), $label ) ); ?>"
			type="button">
			<?php
			// Font Awesome may not be enqueued (inline-SVG icons experiment), so render through Elementor.
			\Elementor\Icons_Manager::render_icon(
				[
					'value'   => $meta['icon'],
					'library' => 0 === strpos( $meta['icon'], 'fab ' ) ? 'fa-brands' : 'fa-solid',
				],
				[ 'aria-hidden' => 'true' ]
			);
			?>
			<?php if ( in_array( $layout, [ 'layout-2', 'layout-3', 'layout-6', 'layout-7', 'layout-9', 'layout-10' ], true ) ) : ?>
			<span class="ss-btn-label"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
			<?php if ( $is_copy && $layout === 'layout-10' ) : ?>
			<span class="ss-copy-msg" aria-live="polite"></span>
			<?php endif; ?>
		</button>
		<?php endforeach; ?>
	</div>
</div>
