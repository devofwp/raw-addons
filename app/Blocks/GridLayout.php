<?php

namespace RawAddons\Blocks;

use RawAddons\Traits\SingletonTraits;

class GridLayout extends BlockBase {
	use SingletonTraits;

	public function __construct() {
		add_action( 'init', [ $this, 'register_blocks' ] );
	}

	/**
	 * Register Block
	 * @return void
	 */
	public function register_blocks() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		register_block_type(
            RAW_ADDONS_CODE . "/post-block",
			[
				'attributes'      => $this->get_attributes(),
				'render_callback' => [ $this, 'render_block' ],
			]
		);
	}

	/**
	 * Get attributes
	 *
	 * @param bool $default
	 *
	 * @return array
	 */
	public function get_attributes() {
		return [
			'uniqueId' => [
				'type'    => 'string',
				'default' => '',
			],
			'card_bg' => [
				'type'    => 'string',
				'default' => '',
				'style'   => [
					(object) [
						'selector' => '{{WRAPPER}}.raw_addons-post-wrapper { background-color: {{card_bg}} }; }'
					]
				]
			],
		];
	}

	/**
	 * @param array $data
	 *
	 * @return false|string
	 */
	public function render_block( $data ) {
		ob_start();
		$uniqueId    = isset( $data['uniqueId'] ) ? $data['uniqueId'] : null;
		$unique_id   = RAW_ADDONS_CODE . '-block-' . $uniqueId;
		$uniqueClass = 'raw_addons-post-wrapper ' . $unique_id;
		?>
		<div class="block <?php echo esc_attr( $uniqueClass ); ?>">
			Hello world
		</div>
		<?php

		do_action( 'rawadd_elementor_script' );

		return ob_get_clean();
	}
}