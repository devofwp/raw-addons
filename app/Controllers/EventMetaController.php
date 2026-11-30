<?php
/**
 * "Event details" box on posts: date, start/end time and venue. A post with an
 * event date is listed by the Event List widget.
 *
 * @package RawAddons
 */

namespace RawAddons\Controllers;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\EventFns;
use RawAddons\Helper\MetaBoxUi;
use RawAddons\Traits\SingletonTraits;

/**
 * Event meta box and registered (sanitised, capability-checked) event meta.
 */
class EventMetaController {
	use SingletonTraits;

	const NONCE_ACTION = 'raw_addons_event_meta_action';
	const NONCE_NAME   = 'raw_addons_event_meta_nonce';

	public function __construct() {
		add_action( 'init', [ $this, 'register_meta' ] );
		add_action( 'add_meta_boxes', [ $this, 'register_meta_box' ] );
		add_action( 'save_post', [ $this, 'save_meta' ] );
	}

	/**
	 * Register the meta so it is typed, sanitised and only writable by editors of the post.
	 *
	 * @return void
	 */
	public function register_meta() {
		$fields = [
			EventFns::META_DATE  => [ EventFns::class, 'clean_date' ],
			EventFns::META_START => [ EventFns::class, 'clean_time' ],
			EventFns::META_END   => [ EventFns::class, 'clean_time' ],
			EventFns::META_VENUE => 'sanitize_text_field',
			EventFns::META_SORT  => 'sanitize_text_field',
		];
		foreach ( EventFns::post_types() as $post_type ) {
			foreach ( $fields as $key => $sanitize ) {
				register_post_meta(
					$post_type,
					$key,
					[
						'type'              => 'string',
						'single'            => true,
						// Edited through the box below, which also keeps META_SORT in step; not exposed over REST.
						'show_in_rest'      => false,
						'sanitize_callback' => $sanitize,
						'auth_callback'     => static function ( $allowed, $meta_key, $object_id ) {
							return current_user_can( 'edit_post', (int) $object_id );
						},
					]
				);
			}
		}
	}

	/**
	 * Add the box to event-capable post types.
	 *
	 * @return void
	 */
	public function register_meta_box() {
		foreach ( EventFns::post_types() as $post_type ) {
			add_meta_box(
				'raw_addons_event_details',
				__( 'Event Details', 'raw-addons' ),
				[ $this, 'render_meta_box' ],
				$post_type,
				'side',
				'default'
			);
		}
	}

	/**
	 * Box markup.
	 *
	 * @param \WP_Post $post Post.
	 *
	 * @return void
	 */
	public function render_meta_box( $post ) {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );
		$date  = EventFns::clean_date( get_post_meta( $post->ID, EventFns::META_DATE, true ) );
		$start = EventFns::clean_time( get_post_meta( $post->ID, EventFns::META_START, true ) );
		$end   = EventFns::clean_time( get_post_meta( $post->ID, EventFns::META_END, true ) );
		$venue = (string) get_post_meta( $post->ID, EventFns::META_VENUE, true );
		MetaBoxUi::styles();
		?>
		<div class="rawmb">
			<div class="rawmb-f">
				<label class="rawmb-l" for="raw_addons_event_date"><?php esc_html_e( 'Event date', 'raw-addons' ); ?></label>
				<input type="date" id="raw_addons_event_date" name="raw_addons_event[date]" value="<?php echo esc_attr( $date ); ?>" aria-describedby="raw_addons_event_help">
				<p class="rawmb-help" id="raw_addons_event_help"><?php esc_html_e( 'Set a date to list this post in Event List widgets. Leave it empty if this post is not an event.', 'raw-addons' ); ?></p>
			</div>
			<div class="rawmb-pair">
				<div class="rawmb-f">
					<label class="rawmb-l" for="raw_addons_event_start"><?php esc_html_e( 'Starts', 'raw-addons' ); ?></label>
					<input type="time" id="raw_addons_event_start" name="raw_addons_event[start]" value="<?php echo esc_attr( $start ); ?>">
				</div>
				<div class="rawmb-f">
					<label class="rawmb-l" for="raw_addons_event_end"><?php esc_html_e( 'Ends', 'raw-addons' ); ?> <small><?php esc_html_e( '(optional)', 'raw-addons' ); ?></small></label>
					<input type="time" id="raw_addons_event_end" name="raw_addons_event[end]" value="<?php echo esc_attr( $end ); ?>">
				</div>
			</div>
			<div class="rawmb-f">
				<label class="rawmb-l" for="raw_addons_event_venue"><?php esc_html_e( 'Venue', 'raw-addons' ); ?></label>
				<input type="text" id="raw_addons_event_venue" name="raw_addons_event[venue]" maxlength="200" value="<?php echo esc_attr( $venue ); ?>" placeholder="<?php esc_attr_e( 'e.g. Central Library', 'raw-addons' ); ?>">
			</div>
		</div>
		<?php
	}

	/**
	 * Save from the box. Nonce, autosave/revision and capability checked first.
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return void
	 */
	public function save_meta( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE_NAME ] )
			|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) ), self::NONCE_ACTION ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! in_array( get_post_type( $post_id ), EventFns::post_types(), true ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$raw = isset( $_POST['raw_addons_event'] ) && is_array( $_POST['raw_addons_event'] )
			? map_deep( wp_unslash( $_POST['raw_addons_event'] ), 'sanitize_text_field' ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised by map_deep, validated in EventFns::save().
			: [];

		EventFns::save( (int) $post_id, [
			'date'  => is_string( $raw['date'] ?? null ) ? $raw['date'] : '',
			'start' => is_string( $raw['start'] ?? null ) ? $raw['start'] : '',
			'end'   => is_string( $raw['end'] ?? null ) ? $raw['end'] : '',
			'venue' => is_string( $raw['venue'] ?? null ) ? $raw['venue'] : '',
		] );
	}
}
