#!/usr/bin/env bash
# Lists everything a free widget owns, so it can be moved to raw-addons-pro.
#
#   ./features/free-to-pro/inventory.sh ProductQuickView
#   ./features/free-to-pro/inventory.sh --next 3     # next 3 pending widgets in PLAN.md
#
# Read-only. Prints: class file, setting key, css/js slugs, templates (flagged SHARED
# when another widget also loads them), SCSS/JS sources, every other reference to the
# class in the free plugin, and collisions in the pro plugin.

set -uo pipefail

FREE="$(cd "$(dirname "$0")/../.." && pwd)"
PRO="$(cd "$FREE/../raw-addons-pro" 2>/dev/null && pwd)"
PLAN="$FREE/features/free-to-pro/PLAN.md"
REG="$FREE/app/Managers/WidgetRegistry.php"
WIDGETS="$FREE/app/Elementor/Widgets"

if [ "${1:-}" = "--next" ]; then
	grep -E '^- \[ \] `[A-Za-z0-9]+`' "$PLAN" | head -n "${2:-1}" | sed -E 's/^- \[ \] `([A-Za-z0-9]+)`.*/\1/'
	exit 0
fi

W="${1:?usage: inventory.sh <ClassName> | --next <n>}"

# Value of 'W' => '...' inside one map function of WidgetRegistry.
map_value() {
	awk -v fn="function $1" -v w="'$W'" '
		index($0, fn) { inmap = 1 }
		inmap && /^\t}/ { inmap = 0 }
		inmap && index($0, w) && /=>/ { sub(/.*=>[ \t]*'"'"'/, ""); sub(/'"'"'.*/, ""); print; exit }
	' "$REG"
}

echo "== $W"
echo "free branch: $(git -C "$FREE" branch --show-current)   pro branch: $(git -C "$PRO" branch --show-current 2>/dev/null || echo 'MISSING')"

CLASS_FILE="$WIDGETS/$W.php"
[ -f "$CLASS_FILE" ] && echo "class:      app/Elementor/Widgets/$W.php" || echo "class:      MISSING in free"

echo "setting:    $(map_value setting_map)"
CSS="$(map_value css_map)"; JS="$(map_value js_map)"
echo "css slug:   ${CSS:--}"
echo "js slug:    ${JS:--}"
echo "category:   $(map_value category_map)"
grep -q "^\s*'$W',\s*$" "$FREE/app/Controllers/ElementorController.php" && echo "registered: yes (ElementorController)" || echo "registered: NO"

echo "-- sources"
[ -n "$CSS" ] && [ -f "$FREE/src/sass/blocks/_$CSS.scss" ] && {
	echo "scss:       src/sass/blocks/_$CSS.scss"
	grep -nE '^\s*@(use|import)' "$FREE/src/sass/blocks/_$CSS.scss" | sed 's/^/            uses /'
}
if [ -n "$JS" ] && [ -f "$FREE/src/js/elementor-features/modules/$JS.js" ]; then
	sharers=$(awk -v js="'$JS'" '/function js_map/{m=1} m&&/^\t}/{m=0} m&&index($0,js)&&/=>/{gsub(/[\t ]/,"");split($0,a,"=>");gsub(/'"'"'/,"",a[1]);print a[1]}' "$REG" | grep -vx "$W" | tr '\n' ' ')
	if [ -n "$sharers" ]; then echo "SHARED js   src/js/elementor-features/modules/$JS.js  (also: $sharers) — leave module + js_map line in free"
	else echo "js:         src/js/elementor-features/modules/$JS.js"; fi
fi

echo "-- templates (from the class file)"
if [ -f "$CLASS_FILE" ]; then
	for t in $(grep -oE "'elementor/[a-z0-9_-]+" "$CLASS_FILE" | sed "s/'elementor\///" | sort -u); do
		users=$(grep -lE "'elementor/$t/" "$WIDGETS"/*.php "$FREE"/app/Elementor/Renderers/*.php "$FREE"/templates -r 2>/dev/null | grep -v "/$W.php$" | xargs -n1 basename 2>/dev/null | sort -u | tr '\n' ' ')
		if [ -n "$users" ]; then echo "SHARED      templates/elementor/$t/  (also: $users) — leave in free"; else echo "owned       templates/elementor/$t/"; fi
	done
fi

echo "-- free-plugin symbols the class uses (stay in free, pro must reuse them)"
[ -f "$CLASS_FILE" ] && grep -E '^use RawAddons\\' "$CLASS_FILE" | sed 's/^use /            /; s/;$//'
[ -f "$CLASS_FILE" ] && grep -nE '^\s*use [A-Z][A-Za-z]+(Trait|Traits)?;' "$CLASS_FILE" | sed 's/^/            trait /'

echo "-- other references in free (handle each)"
grep -rnw "$W" "$FREE/app" "$FREE/src/js" "$FREE/templates" "$FREE/features/new-widgets" 2>/dev/null \
	| grep -v "app/Elementor/Widgets/$W.php" | grep -v "WidgetRegistry.php" \
	| grep -v "ElementorController.php:[0-9]*:\s*'$W',$" | sed "s|$FREE/||"
KEY="$(map_value setting_map)"
[ -n "$KEY" ] && grep -n "key: '$KEY'" "$FREE/src/js/settings/components/sections/WidgetsSettings.jsx" | sed 's/^/settings ui WidgetsSettings.jsx:/'

echo "-- pro collisions"
[ -f "$PRO/app/Elementor/Widgets/$W.php" ] && echo "COLLISION   pro already has app/Elementor/Widgets/$W.php" || echo "none (class)"
[ -n "$CSS" ] && [ -f "$PRO/src/sass/blocks/_$CSS.scss" ] && echo "COLLISION   pro already has src/sass/blocks/_$CSS.scss"
[ -n "$JS" ] && [ -f "$PRO/src/js/elementor-features/modules/$JS.js" ] && echo "COLLISION   pro already has modules/$JS.js"
exit 0
