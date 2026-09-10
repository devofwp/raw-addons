<?php
/**
 * A reversible set of WordPress hook changes.
 *
 * The "page styler" widgets (cart, checkout, my account) render WooCommerce's
 * own shortcodes and change what appears in them the only way that is safe:
 * by adding and removing WooCommerce's own hooks *around* the render. Every one
 * of those changes has to be taken back out again, because the things being
 * filtered — `wc_get_cart_url()`, the cross-sell display hook, the coupon
 * switch — are global, and half of WooCommerce reads them for the rest of the
 * request.
 *
 * Doing that by hand means keeping an add and an undo in sync at every call
 * site, which is exactly the sort of pairing that rots. This class records the
 * undo as a side effect of making the change, so the two cannot drift.
 *
 *     $scope = new HookScope();
 *     $scope->value( 'woocommerce_coupons_enabled', false );
 *     $scope->unhook( 'woocommerce_before_cart', 'woocommerce_output_all_notices' );
 *     $html = do_shortcode( '[woocommerce_cart]' );
 *     $scope->restore();
 *
 * Extracted from CartPage when the Checkout widget needed the same machinery.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HookScope {

	/**
	 * Callables that reverse what this scope changed, in the order they were made.
	 *
	 * @var callable[]
	 */
	private $undo = [];

	/**
	 * Adds a filter for the duration of the scope.
	 *
	 * The default priority is deliberately 20 rather than 10: these filters are
	 * meant to be the last word for the render, so they run after whatever the
	 * theme and other plugins registered at the default.
	 *
	 * @param string   $tag      Filter name.
	 * @param callable $callback Filter callback.
	 * @param int      $priority Priority.
	 * @param int      $args     Accepted argument count.
	 */
	public function filter( string $tag, callable $callback, int $priority = 20, int $args = 1 ): void {
		add_filter( $tag, $callback, $priority, $args );

		// The same closure object goes back to remove_filter(), so
		// _wp_filter_build_unique_id() derives the same id and the removal
		// actually matches.
		$this->undo[] = static function () use ( $tag, $callback, $priority ) {
			remove_filter( $tag, $callback, $priority );
		};
	}

	/**
	 * Forces a filter to one fixed value for the duration of the scope.
	 *
	 * By far the commonest case — "make wc_coupons_enabled() false", "make
	 * wc_get_cart_url() this permalink" — and worth its own method so the call
	 * sites do not each grow a closure that only closes over one variable.
	 *
	 * @param string $tag      Filter name.
	 * @param mixed  $value    Value to return.
	 * @param int    $priority Priority.
	 */
	public function value( string $tag, $value, int $priority = 20 ): void {
		$this->filter(
			$tag,
			static function () use ( $value ) {
				return $value;
			},
			$priority
		);
	}

	/**
	 * Forces `get_option()` to one value for the duration of the scope.
	 *
	 * WooCommerce settles several of its own "is this feature on" questions by
	 * reading an option directly in a template, where there is no filter to
	 * catch — the shipping calculator is the worked example. `pre_option_*` is
	 * the only lever, and it is one line often enough to be worth naming.
	 *
	 * @param string $option Option name, without the `pre_option_` prefix.
	 * @param mixed  $value  Value to return.
	 */
	public function option( string $option, $value ): void {
		$this->value( 'pre_option_' . $option, $value );
	}

	/**
	 * Adds an action for the duration of the scope.
	 *
	 * @param string   $tag      Action name.
	 * @param callable $callback Action callback.
	 * @param int      $priority Priority.
	 * @param int      $args     Accepted argument count.
	 */
	public function action( string $tag, callable $callback, int $priority = 10, int $args = 1 ): void {
		add_action( $tag, $callback, $priority, $args );

		$this->undo[] = static function () use ( $tag, $callback, $priority ) {
			remove_action( $tag, $callback, $priority );
		};
	}

	/**
	 * Removes an action for the duration of the scope, and puts it back after.
	 *
	 * Two things are deliberate here.
	 *
	 * It is guarded on the callback actually being hooked: without that, the
	 * undo would *add* an action a different plugin had deliberately removed —
	 * the widget would be quietly re-enabling behaviour it never disabled.
	 *
	 * And the priority is **read, not passed**. `remove_action()` only matches
	 * at the exact priority a callback was registered at, so a caller guessing
	 * wrong gets silence: the removal does nothing, and the undo then adds a
	 * second copy at the wrong priority. `has_action()` already returns the
	 * real priority, so taking it as an argument could only ever be a way to
	 * get it wrong. (WooCommerce hooks its notices at 5 on one hook and 10 on
	 * another, which is exactly the trap.)
	 *
	 * @param string         $tag      Action name.
	 * @param callable|array $callback Action callback, as it was registered.
	 *
	 * @return bool Whether anything was actually removed.
	 */
	public function unhook( string $tag, $callback ): bool {
		$priority = has_action( $tag, $callback );

		if ( false === $priority ) {
			return false;
		}

		remove_action( $tag, $callback, $priority );

		$this->undo[] = static function () use ( $tag, $callback, $priority ) {
			add_action( $tag, $callback, $priority );
		};

		return true;
	}

	/**
	 * Moves an action from one hook to another for the duration of the scope.
	 *
	 * WooCommerce's structure is fixed by where its callbacks are hooked, so
	 * re-laying it out sometimes means moving one — the cart's cross-sells out
	 * of the narrow totals column, for instance. Guarded the same way as
	 * unhook(): a callback that is not on the source hook is not moved, and
	 * nothing is put anywhere on restore.
	 *
	 * The priority is read from the source hook and reused on the target, for
	 * the same reason unhook() reads it.
	 *
	 * @param string         $from     Hook it is on now.
	 * @param string         $to       Hook to move it to.
	 * @param callable|array $callback The callback.
	 *
	 * @return bool Whether the move happened.
	 */
	public function move( string $from, string $to, $callback ): bool {
		$priority = has_action( $from, $callback );

		if ( false === $priority ) {
			return false;
		}

		remove_action( $from, $callback, $priority );
		add_action( $to, $callback, $priority );

		$this->undo[] = static function () use ( $from, $to, $callback, $priority ) {
			remove_action( $to, $callback, $priority );
			add_action( $from, $callback, $priority );
		};

		return true;
	}

	/**
	 * Puts everything back, most recent change first.
	 *
	 * Safe to call twice — the second call has nothing left to do, which
	 * matters because a widget that bails early still has to be able to leave
	 * the request as it found it.
	 */
	public function restore(): void {
		foreach ( array_reverse( $this->undo ) as $undo ) {
			$undo();
		}

		$this->undo = [];
	}

	/**
	 * How many changes are currently outstanding. For tests and checks.
	 */
	public function count(): int {
		return count( $this->undo );
	}
}
