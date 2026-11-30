<?php
/**
 * Shared look for Raw Addons meta boxes (Post Format Settings, Event Details):
 * stacked fields, full-width controls that never overflow the editor sidebar,
 * side-by-side pairs and help text. Follows the admin colour scheme.
 *
 * @package RawAddons
 */

namespace RawAddons\Helper;

defined( 'ABSPATH' ) || exit;

/**
 * Meta box UI helper.
 */
class MetaBoxUi {

	/**
	 * Whether the styles were already printed on this page.
	 *
	 * @var bool
	 */
	private static $printed = false;

	/**
	 * Print the meta box styles once per page. Call from a box's render callback.
	 *
	 * @return void
	 */
	public static function styles(): void {
		if ( self::$printed ) {
			return;
		}
		self::$printed = true;
		?>
		<style id="raw-addons-metabox-ui">
			.rawmb{--rawmb-accent:var(--wp-admin-theme-color,#2271b1);--rawmb-ink:#1e1e1e;--rawmb-muted:#757575;--rawmb-line:#ccc;--rawmb-rule:#e6e6e6;display:grid;gap:16px;padding:14px 20px 16px;container-type:inline-size;color:#3c434a;font-size:13px}
			.postbox .inside:has(> .rawmb){padding:0}
			.rawmb>*,.rawmb-f>*{min-width:0}
			.rawmb p{margin:0}
			.rawmb-f{display:grid;gap:6px;align-content:start}
			.rawmb-f[hidden]{display:none}
			.rawmb-l{color:var(--rawmb-ink);font-size:13px;font-weight:600;line-height:1.4}
			.rawmb-l small{color:var(--rawmb-muted);font-weight:400}
			.rawmb-help{color:var(--rawmb-muted);font-size:12px;line-height:1.5}
			.rawmb :is(input[type=text],input[type=url],input[type=date],input[type=time],input[type=number],select,textarea){width:100%;max-width:100%;min-width:0;min-height:36px;margin:0;padding:6px 10px;border:1px solid var(--rawmb-line);border-radius:6px;box-shadow:none;box-sizing:border-box;color:var(--rawmb-ink);font-size:13px;line-height:1.4}
			.rawmb select{padding-right:28px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;background-position:right 8px top 55%}
			.rawmb input[type=time],.rawmb input[type=date]{padding-right:6px}
			.rawmb :is(input,select,textarea):hover{border-color:#8c8f94}
			.rawmb :is(input,select,textarea):focus{border-color:var(--rawmb-accent);box-shadow:0 0 0 1px var(--rawmb-accent);outline:0}
			.rawmb-pair{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
			.rawmb-sub{display:grid;gap:12px;padding:2px 0 2px 12px;border-left:2px solid color-mix(in srgb,var(--rawmb-accent) 25%,#fff)}
			.rawmb-sub[hidden]{display:none}
			.rawmb-actions{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
			.rawmb-actions .button{margin:0;border-radius:6px}
			.rawmb-sec{display:grid;gap:12px;padding-top:14px;border-top:1px solid var(--rawmb-rule)}
			@container (max-width:240px){.rawmb-pair{grid-template-columns:1fr}}
		</style>
		<?php
	}
}
