<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$layout        = ! empty( $layout ) ? $layout : 'layout-1';
$icon_url      = ! empty( $icon_src['url'] ) ? $icon_src['url'] : 'https://cdn.lordicon.com/lupuorrc.json';
$trigger       = ! empty( $trigger ) ? $trigger : 'hover';
$icon_size     = ! empty( $icon_size['size'] ) ? (int) $icon_size['size'] : 80;
$primary_color = ! empty( $primary_color ) ? $primary_color : '#3b82f6';
$secondary     = ! empty( $secondary_color ) ? $secondary_color : '#a855f7';
$stroke_map    = [ 'light' => 50, 'regular' => 100, 'bold' => 150 ];
$stroke_val    = $stroke_map[ $stroke ?? 'regular' ] ?? 100;
$title_text    = ! empty( $title ) ? $title : '';
$desc_text     = ! empty( $description ) ? $description : '';
$badge_text    = ! empty( $badge_text ) ? $badge_text : 'New';
$link_url      = ! empty( $link['url'] ) ? $link['url'] : '';
$link_ext      = ! empty( $link['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';

// The Lordicon player loads through LordIcon::get_script_depends().

$icon_el = sprintf(
	'<lord-icon src="%s" trigger="%s" colors="primary:%s,secondary:%s" stroke="%d" style="width:%dpx;height:%dpx"></lord-icon>',
	esc_url( $icon_url ),
	esc_attr( $trigger ),
	esc_attr( $primary_color ),
	esc_attr( $secondary ),
	(int) $stroke_val,
	(int) $icon_size,
	(int) $icon_size
);
?>

<?php if ( $layout === 'layout-9' ) : // The button look does not depend on a link being set. ?>
	<div class="li-wrap <?php echo esc_attr( $layout ); ?>">
		<?php if ( $link_url ) : ?>
			<a class="li-btn-link" href="<?php echo esc_url( $link_url ); ?>"<?php echo $link_ext; ?>>
		<?php else : ?>
			<span class="li-btn-link">
		<?php endif; ?>
			<span class="li-icon-wrap"><?php echo $icon_el; ?></span>
			<?php if ( $title_text ) : ?>
				<span class="li-title"><?php echo esc_html( $title_text ); ?></span>
			<?php endif; ?>
		<?php echo $link_url ? '</a>' : '</span>'; ?>
	</div>

<?php elseif ( $layout === 'layout-8' ) : ?>
	<div class="li-wrap <?php echo esc_attr( $layout ); ?>">
		<div class="li-badge-wrap">
			<span class="li-icon-wrap"><?php echo $icon_el; ?></span>
			<span class="li-badge"><?php echo esc_html( $badge_text ); ?></span>
		</div>
	</div>

<?php elseif ( $layout === 'layout-7' ) : ?>
	<div class="li-wrap <?php echo esc_attr( $layout ); ?>">
		<div class="li-card li-hero">
			<span class="li-icon-wrap"><?php echo $icon_el; ?></span>
		</div>
	</div>

<?php elseif ( in_array( $layout, [ 'layout-5', 'layout-6' ], true ) ) : ?>
	<div class="li-wrap <?php echo esc_attr( $layout ); ?>">
		<div class="li-card">
			<span class="li-icon-wrap"><?php echo $icon_el; ?></span>
			<?php if ( $title_text ) : ?>
				<h4 class="li-title"><?php echo esc_html( $title_text ); ?></h4>
			<?php endif; ?>
			<?php if ( $desc_text ) : ?>
				<p class="li-desc"><?php echo esc_html( $desc_text ); ?></p>
			<?php endif; ?>
		</div>
	</div>

<?php elseif ( $layout === 'layout-4' ) : ?>
	<div class="li-wrap <?php echo esc_attr( $layout ); ?>">
		<span class="li-icon-wrap"><?php echo $icon_el; ?></span>
		<?php if ( $title_text ) : ?>
			<h4 class="li-title"><?php echo esc_html( $title_text ); ?></h4>
		<?php endif; ?>
	</div>

<?php else : /* layout-1, layout-2, layout-3, layout-10 */ ?>
	<div class="li-wrap <?php echo esc_attr( $layout ); ?>">
		<span class="li-icon-wrap"><?php echo $icon_el; ?></span>
	</div>
<?php endif; ?>
