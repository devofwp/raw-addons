#!/usr/bin/env bash
#
# Dev harness for the new-widgets work.
#
# Wraps the fiddly parts of working on this plugin outside the Local shell:
# discovering the site's MySQL socket, running wp-cli against it, rebuilding
# the per-widget assets, rendering a widget headlessly, and creating the
# sample shop data the product widgets need.
#
# Usage
#   ./features/new-widgets/dev.sh doctor              Report what is available
#   ./features/new-widgets/dev.sh build               Rebuild widget CSS + JS
#   ./features/new-widgets/dev.sh wp <args...>        Run wp-cli on the site
#   ./features/new-widgets/dev.sh render <widget> [settings-json]
#   ./features/new-widgets/dev.sh fixtures            Sample products + demo page
#   ./features/new-widgets/dev.sh checks              Static checks + the HookScope test
#   ./features/new-widgets/dev.sh visual <widget|list|queue|restore> [settings-json]
#                                                     Visual-test page, one block per style
#
# Environment
#   RAW_SITE   Local site name (default: test)
#   RAW_SOCK   MySQL socket path, if auto-discovery fails
#   RAW_WP     Path to the WordPress root, if auto-discovery fails
#
set -uo pipefail

PLUGIN_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )/../.." && pwd )"
SITE="${RAW_SITE:-test}"

# ---------------------------------------------------------------------------
# Environment discovery
# ---------------------------------------------------------------------------

# WordPress root: walk up from the plugin until wp-config.php shows up.
find_wp_root() {
	if [ -n "${RAW_WP:-}" ]; then
		echo "$RAW_WP"
		return
	fi

	local dir="$PLUGIN_DIR"
	while [ "$dir" != "/" ]; do
		if [ -f "$dir/wp-config.php" ]; then
			echo "$dir"
			return
		fi
		dir="$( dirname "$dir" )"
	done
}

# Local (localwp.com) keeps one mysqld socket per site, keyed by an opaque id
# in sites.json. wp-config says DB_HOST=localhost, which resolves to the
# system socket that does not exist — hence the lookup.
find_socket() {
	if [ -n "${RAW_SOCK:-}" ]; then
		echo "$RAW_SOCK"
		return
	fi

	local runs="$HOME/Library/Application Support/Local/run"
	local sites="$HOME/Library/Application Support/Local/sites.json"

	[ -f "$sites" ] || return

	local id
	id="$( python3 - "$sites" "$SITE" <<'PY' 2>/dev/null
import json, sys
sites, want = sys.argv[1], sys.argv[2]
for k, v in json.load(open(sites)).items():
    if v.get('name') == want:
        print(k)
        break
PY
)"

	[ -n "$id" ] || return

	local sock="$runs/$id/mysql/mysqld.sock"
	[ -S "$sock" ] && echo "$sock"
}

WP_ROOT="$( find_wp_root )"
SOCKET="$( find_socket )"

# wp-config defines DB_HOST itself; defining it first through --require wins,
# because the later define() in wp-config is then a no-op.
socket_require_file() {
	local f="${TMPDIR:-/tmp}/raw-addons-db-socket.php"
	cat > "$f" <<PHP
<?php
define( 'DB_HOST', 'localhost:${SOCKET}' );
PHP
	echo "$f"
}

wp_cli() {
	if [ -z "$WP_ROOT" ]; then
		echo "dev.sh: no WordPress root found — runtime commands unavailable." >&2
		return 1
	fi
	if [ -z "$SOCKET" ]; then
		echo "dev.sh: no MySQL socket for site '$SITE' — is it running in Local?" >&2
		return 1
	fi

	# Filters the noise this stack emits on every call: PHP 8 deprecations from
	# the wp-cli phar and older plugins, the expected DB_HOST redefinition, and
	# Elementor's shutdown logger dump.
	( cd "$WP_ROOT" && wp --require="$( socket_require_file )" "$@" 2>&1 \
		| grep -viE "^(php )?deprecated|^warning: constant|already defined|cookie cannot be set|^php: 2[0-9]{3}-|^\s*'trace' =>|^#[0-9]+: |^\s*\)\]?$|^\s*\[array \($|^\s*',$" )
}

# ---------------------------------------------------------------------------
# Commands
# ---------------------------------------------------------------------------

cmd_doctor() {
	echo "plugin dir : $PLUGIN_DIR"
	echo "site       : $SITE"
	echo "wp root    : ${WP_ROOT:-NOT FOUND}"
	echo "socket     : ${SOCKET:-NOT FOUND (site stopped, or not a Local site)}"
	echo -n "node_modules: "; [ -d "$PLUGIN_DIR/node_modules" ] && echo "present" || echo "MISSING — run 'bun install' or 'npm install'"
	echo -n "wp-cli     : "
	if command -v wp >/dev/null 2>&1; then
		wp --version 2>/dev/null | grep -i '^WP-CLI' | head -1
	else
		echo "not installed"
	fi
	echo

	if [ -n "$SOCKET" ]; then
		echo "--- site ---"
		wp_cli eval '
			echo "url        : " . home_url() . "\n";
			echo "woocommerce: " . ( class_exists( "WooCommerce" ) ? WC()->version : "inactive" ) . "\n";
			echo "elementor  : " . ( defined( "ELEMENTOR_VERSION" ) ? ELEMENTOR_VERSION : "inactive" ) . "\n";
			echo "products   : " . wp_count_posts( "product" )->publish . "\n";
		'
	else
		echo "Runtime verification is unavailable. Static checks still work:"
		echo "  ./features/new-widgets/dev.sh checks"
	fi
}

cmd_build() {
	( cd "$PLUGIN_DIR" && node scripts/build-widget-css.js "$@" && node scripts/build-widget-js.js "$@" )
}

cmd_render() {
	local widget="${1:-}"
	local settings="${2:-{\}}"

	if [ -z "$widget" ]; then
		echo "usage: dev.sh render <elementor-widget-name> [settings-json]" >&2
		echo "example: dev.sh render raw-addons-product-grid '{\"limit\":4}'" >&2
		return 1
	fi

	wp_cli eval-file "$PLUGIN_DIR/features/new-widgets/render.php" "$widget" "$settings"
}

# Puts one widget onto the visual-test page (RAW_VISUAL_PAGE, default test-4)
# once per style variant. See visual.php for the modes.
cmd_visual() {
	wp_cli eval-file "$PLUGIN_DIR/features/new-widgets/visual.php" "$@"
}

cmd_fixtures() {
	wp_cli eval-file "$PLUGIN_DIR/features/new-widgets/fixtures.php"
}

# Static checks that need no database: syntax, duplicate control ids, and
# control conditions that point at controls which do not exist. These are the
# mistakes that fatal Elementor on load.
cmd_checks() {
	local fail=0

	echo "--- php -l ---"
	while IFS= read -r f; do
		if ! out="$( php -l "$f" 2>&1 )"; then
			echo "$out"
			fail=1
		fi
	done < <( find "$PLUGIN_DIR/app" "$PLUGIN_DIR/templates" -name '*.php' )
	[ "$fail" -eq 0 ] && echo "  all files parse"

	echo
	echo "--- widget control ids ---"
	# No args: checks the widgets changed in the working tree. Pass widget
	# class names, or --all, to widen it.
	python3 "$PLUGIN_DIR/features/new-widgets/check-controls.py" "$@" || fail=1

	echo
	echo "--- grid collapse (mobile single-column layouts) ---"
	# Needs built CSS. Same default as the control-id checker — the widgets
	# changed in the working tree — because the older widgets have a
	# pre-existing problem of their own (see RESUME.md).
	python3 "$PLUGIN_DIR/features/new-widgets/check-grid-collapse.py" || fail=1

	echo
	echo "--- HookScope (executed against the real WP hook API) ---"
	# The one part of this project that runs without the site: wp-includes/
	# plugin.php loads standalone, so the page-styler widgets' promise to leave
	# the hook table exactly as they found it is actually tested rather than
	# read.
	php "$PLUGIN_DIR/features/new-widgets/test-hookscope.php" "$( find_wp_root )" | tail -n 3 || fail=1

	echo
	echo "--- account-form hook scopes (executed) ---"
	# The same trick for the two account endpoints that change a global filter
	# for the duration of one call: the registration email suppression and the
	# reset-link rewrite, each held up for exactly one call and then put back,
	# including when somebody else's hook throws.
	php "$PLUGIN_DIR/features/new-widgets/test-auth-scope.php" "$( find_wp_root )" | tail -n 2 || fail=1

	echo
	echo "--- account forms (contracts with WordPress) ---"
	python3 "$PLUGIN_DIR/features/new-widgets/check-auth-forms.py" || fail=1

	echo
	echo "--- menu family (executed: walker, render, shared trait) ---"
	# The walker's whole claim is "adds one button, changes nothing else", which
	# is a claim about core's code — and core's walker loads standalone, so it
	# is tested rather than argued. The trait's claim is that every selector it
	# emits is keyed on the family scope class, which is what makes one set of
	# controls serve both menu widgets.
	php "$PLUGIN_DIR/features/new-widgets/test-menu.php" "$( find_wp_root )" | tail -n 2 || fail=1

	echo
	echo "--- site logo (executed: against core's real get_custom_logo) ---"
	# The widget's claim is "core's logo, or core's logo with a different
	# link" — so core's function renders beside the rebuild and the two <img>
	# tags are compared, third-party filters included.
	php "$PLUGIN_DIR/features/new-widgets/test-site-logo.php" "$( find_wp_root )" | tail -n 2 || fail=1

	echo
	echo "--- post title (executed: against core's real get_the_title) ---"
	# "Current post" must never guess: an archive header outside the loop has a
	# global \$post (the first post of the list) and must still show nothing.
	php "$PLUGIN_DIR/features/new-widgets/test-post-title.php" "$( find_wp_root )" | tail -n 2 || fail=1

	echo
	echo "--- post content (executed: the_content recipe, Elementor path, recursion) ---"
	# A post that contains this widget pointing at itself must render once and
	# stop — including A -> B -> A, which Elementor's own guard does not catch.
	php "$PLUGIN_DIR/features/new-widgets/test-post-content.php" "$( find_wp_root )" | tail -n 2 || fail=1

	echo
	echo "--- post excerpt (executed: core's real wp_trim_excerpt) ---"
	# WordPress shortens the two kinds of excerpt in two different places, and
	# a Length control that picks the wrong one is silent: it does nothing at
	# all on posts with a hand-written excerpt.
	php "$PLUGIN_DIR/features/new-widgets/test-post-excerpt.php" "$( find_wp_root )" | tail -n 2 || fail=1

	echo
	echo "--- featured image (executed: core's real get_the_post_thumbnail) ---"
	# wp-post-image is added by a filter core hooks and unhooks around two
	# actions, so fetching the attachment directly instead of delegating emits
	# an image no theme rule matches.
	php "$PLUGIN_DIR/features/new-widgets/test-featured-image.php" "$( find_wp_root )" | tail -n 2 || fail=1

	echo
	echo "--- post meta (executed: core's real author, date and comment functions) ---"
	# Two of core's functions answer about the global post rather than the one
	# they were given, and an item that resolves to nothing has to take its
	# separator with it.
	php "$PLUGIN_DIR/features/new-widgets/test-post-meta.php" "$( find_wp_root )" | tail -n 2 || fail=1

	echo
	echo "--- author box (executed: core's real get_avatar and get_the_author_meta) ---"
	# get_the_author_meta() maps `pass` and `activation_key` onto the user row,
	# so a free-text field key is one typo away from printing a password hash;
	# and get_avatar() is somebody else's function all the way down.
	php "$PLUGIN_DIR/features/new-widgets/test-author-box.php" "$( find_wp_root )" | tail -n 2 || fail=1

	echo
	echo "--- post comments (executed: core's real comments_template and walker) ---"
	# comments_template() writes six things and puts none of them back, and
	# wp_list_comments() picks its markup from the theme unless told. Both are
	# run here rather than described, and the scope's list is diffed against
	# core's own function body.
	php "$PLUGIN_DIR/features/new-widgets/test-post-comments.php" "$( find_wp_root )" | tail -n 2 || fail=1

	return "$fail"
}

case "${1:-doctor}" in
	doctor)   shift; cmd_doctor "$@" ;;
	build)    shift; cmd_build "$@" ;;
	wp)       shift; wp_cli "$@" ;;
	render)   shift; cmd_render "$@" ;;
	fixtures) shift; cmd_fixtures "$@" ;;
	visual)   shift; cmd_visual "$@" ;;
	checks)   shift; cmd_checks "$@" ;;
	*)
		sed -n '2,30p' "${BASH_SOURCE[0]}" | sed 's/^# \{0,1\}//'
		exit 1
		;;
esac
