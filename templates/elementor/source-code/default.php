<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @var string $layout
 * @var string $language
 * @var string $code
 * @var string $show_header
 * @var string $header_label
 * @var string $show_line_numbers
 * @var string $show_copy_button
 * @var string $copy_text
 * @var string $copied_text
 */

defined( 'ABSPATH' ) || exit;

$layout           = $layout ?? 'layout-1';
$language         = $language ?? 'javascript';
$code             = $code ?? '';
$show_header      = $show_header ?? 'yes';
$header_label     = $header_label ?? '';
$show_line_numbers= $show_line_numbers ?? '';
$show_copy_btn    = $show_copy_button ?? 'yes';
$copy_text        = $copy_text ?? 'Copy';
$copied_text      = $copied_text ?? 'Copied!';

$cfg = wp_json_encode( [
	'copyText'   => $copy_text,
	'copiedText' => $copied_text,
] );

$lang_labels = [
	'javascript' => 'JavaScript',
	'php'        => 'PHP',
	'html'       => 'HTML',
	'css'        => 'CSS',
	'python'     => 'Python',
	'bash'       => 'Bash',
	'typescript' => 'TypeScript',
	'json'       => 'JSON',
	'sql'        => 'SQL',
	'none'       => '',
];

$lang_label = $lang_labels[ $language ] ?? $language;
$display_label = $header_label ?: $lang_label;
?>
<div class="raw-addons-source-code <?php echo esc_attr( $layout ); ?>"
	data-sc="<?php echo esc_attr( $cfg ); ?>">

	<?php if ( 'yes' === $show_header ) : ?>
	<div class="sc-header">
		<div class="sc-header-dots" aria-hidden="true">
			<span></span><span></span><span></span>
		</div>
		<?php if ( $display_label ) : ?>
		<span class="sc-lang-label"><?php echo esc_html( $display_label ); ?></span>
		<?php endif; ?>
		<?php if ( 'yes' === $show_copy_btn ) : ?>
		<button class="sc-copy-btn" aria-label="<?php esc_attr_e( 'Copy code', 'raw-addons' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
			<span class="sc-copy-label"><?php echo esc_html( $copy_text ); ?></span>
		</button>
		<?php endif; ?>
	</div>
	<?php elseif ( 'yes' === $show_copy_btn ) : ?>
	<div class="sc-header sc-header-minimal">
		<button class="sc-copy-btn" aria-label="<?php esc_attr_e( 'Copy code', 'raw-addons' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
			<span class="sc-copy-label"><?php echo esc_html( $copy_text ); ?></span>
		</button>
	</div>
	<?php endif; ?>

	<div class="sc-body">
		<?php if ( 'yes' === $show_line_numbers ) :
			$lines = explode( "\n", $code );
		?>
		<div class="sc-line-numbers" aria-hidden="true">
			<?php for ( $i = 1; $i <= count( $lines ); $i++ ) : ?>
			<span><?php echo (int) $i; ?></span>
			<?php endfor; ?>
		</div>
		<?php endif; ?>

		<pre class="sc-pre<?php if ( 'yes' === $show_line_numbers ) echo ' has-line-numbers'; ?>"><code class="language-<?php echo esc_attr( $language ); ?>"><?php echo esc_html( $code ); ?></code></pre>
	</div>
</div>
