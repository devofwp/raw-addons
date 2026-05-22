<?php
/**
 * Template: Loop Tab Widget
 *
 * @var string $layout
 * @var array  $tabs
 * @var string $auto_play
 * @var int    $interval
 * @var string $pause_on_hover
 * @var string $show_progress
 * @var string $_widget_id
 */

$tabs         = $tabs ?? [];
$layout_cls   = esc_attr( $layout ?? 'layout-1' );
$uid          = esc_attr( $_widget_id ?? uniqid( 'lt-' ) );
$auto         = 'yes' === ( $auto_play ?? 'yes' );
$interval_ms  = absint( $interval ?? 3000 );
$pause_hover  = 'yes' === ( $pause_on_hover ?? 'yes' );
$show_prog    = 'yes' === ( $show_progress ?? '' );
$is_accordion = 'layout-8' === $layout;
$is_dropdown  = 'layout-10' === $layout;

$cfg = wp_json_encode( [
	'auto'       => $auto,
	'interval'   => $interval_ms,
	'pauseHover' => $pause_hover,
	'isAccordion'=> $is_accordion,
	'isDropdown' => $is_dropdown,
] );
?>
<div class="raw-addons-loop-tab lt-wrap <?php echo $layout_cls; ?>"
	id="lt-<?php echo $uid; ?>"
	data-lt="<?php echo esc_attr( $cfg ); ?>">

	<?php if ( $show_prog && $auto ) : ?>
		<div class="lt-progress" role="progressbar" aria-label="<?php esc_attr_e( 'Tab progress', 'raw-addons' ); ?>">
			<div class="lt-progress-bar" style="animation-duration:<?php echo $interval_ms; ?>ms"></div>
		</div>
	<?php endif; ?>

	<?php if ( $is_dropdown ) : ?>
		<div class="lt-dropdown-wrap">
			<select class="lt-dropdown-select" aria-label="<?php esc_attr_e( 'Select tab', 'raw-addons' ); ?>">
				<?php foreach ( $tabs as $idx => $tab ) : ?>
					<option value="<?php echo $idx; ?>"><?php echo esc_html( $tab['tab_title'] ?? '' ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	<?php else : ?>
		<div class="lt-nav" role="tablist">
			<?php foreach ( $tabs as $idx => $tab ) :
				$tab_id     = $uid . '-tab-' . $idx;
				$panel_id   = $uid . '-panel-' . $idx;
				$is_active  = 0 === $idx;
				$has_icon   = ! empty( $tab['tab_icon']['value'] );
				$badge      = ! empty( $tab['badge'] ) ? esc_html( $tab['badge'] ) : '';

				$icon_html = '';
				if ( $has_icon ) {
					ob_start();
					\Elementor\Icons_Manager::render_icon( $tab['tab_icon'], [ 'aria-hidden' => 'true', 'class' => 'lt-nav-icon' ] );
					$icon_html = ob_get_clean();
				}
			?>
				<button class="lt-nav-btn <?php echo $is_active ? 'is-active' : ''; ?>"
					id="<?php echo $tab_id; ?>"
					role="tab"
					aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
					aria-controls="<?php echo $panel_id; ?>"
					data-lt-idx="<?php echo $idx; ?>">
					<?php if ( $icon_html ) : ?>
						<span class="lt-nav-icon-wrap" aria-hidden="true"><?php echo $icon_html; ?></span>
					<?php endif; ?>
					<?php if ( ! $is_accordion ) : ?>
						<span class="lt-nav-label"><?php echo esc_html( $tab['tab_title'] ?? '' ); ?></span>
					<?php endif; ?>
					<?php if ( 'layout-9' === $layout ) : ?>
						<span class="lt-step-num" aria-hidden="true"><?php echo str_pad( $idx + 1, 2, '0', STR_PAD_LEFT ); ?></span>
					<?php endif; ?>
					<?php if ( $badge ) : ?>
						<span class="lt-badge"><?php echo $badge; ?></span>
					<?php endif; ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="lt-panels">
		<?php foreach ( $tabs as $idx => $tab ) :
			$panel_id  = $uid . '-panel-' . $idx;
			$tab_id    = $uid . '-tab-' . $idx;
			$is_active = 0 === $idx;
			$type      = $tab['content_type'] ?? 'text';
		?>
			<div class="lt-panel <?php echo $is_active ? 'is-active' : ''; ?>"
				id="<?php echo $panel_id; ?>"
				role="tabpanel"
				aria-labelledby="<?php echo $tab_id; ?>"
				<?php echo ! $is_active ? 'hidden' : ''; ?>>

				<?php if ( $is_accordion ) : ?>
					<button class="lt-accordion-trigger lt-nav-btn <?php echo $is_active ? 'is-active' : ''; ?>"
						aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>">
						<span class="lt-nav-label"><?php echo esc_html( $tab['tab_title'] ?? '' ); ?></span>
						<span class="lt-accordion-icon" aria-hidden="true"></span>
					</button>
					<div class="lt-accordion-body">
				<?php endif; ?>

				<?php if ( 'image' === $type && ! empty( $tab['tab_image']['url'] ) ) : ?>
					<img class="lt-panel-img" src="<?php echo esc_url( $tab['tab_image']['url'] ); ?>" alt="" loading="lazy">
				<?php elseif ( ! empty( $tab['content'] ) ) : ?>
					<div class="lt-panel-content"><?php echo wp_kses_post( $tab['content'] ); ?></div>
				<?php endif; ?>

				<?php if ( $is_accordion ) : ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

</div>
