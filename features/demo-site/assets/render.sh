#!/bin/zsh
# Render the demo's art and product images with headless Chrome.
#   features/demo-site/assets/render.sh            all
# art/<name>.png 1600x1000, products/<name>.png 1000x1000. Re-run after editing the lists below.
chrome="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
dir="${0:A:h}"
shot() { "$chrome" --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=1 --virtual-time-budget=1500 --window-size="$3" --screenshot="$dir/$1" "file://$dir/$2" >/dev/null 2>&1; echo "$1"; }
art=(
  aurora    "blobs,1B1446,FF6B3D,7C5CFF,19C3B1,11"
  ember     "blobs,2A0E0A,FF8A3D,FF3D6B,FFD166,5"
  lagoon    "waves,07343D,19C3B1,7FE0D4,F4F1E8,3"
  dusk      "waves,231942,FF6B3D,FFB37A,7C5CFF,9"
  orbit     "orbit,0E0B1F,FF6B3D,7C5CFF,19C3B1,21"
  saturn    "orbit,10233F,FFD166,FF6B3D,8EC5FF,4"
  bauhaus   "blocks,F4EDE2,FF6B3D,1F2A44,19C3B1,13"
  mosaic    "blocks,151226,7C5CFF,FF6B3D,F4EDE2,8"
  desert    "dunes,FFE7CC,F2A65A,D9783A,FF6B3D,2"
  nightfall "dunes,1C1838,4B3F8F,2E2763,FFD166,6"
  prism     "glass,FF8A5B,7C5CFF,19C3B1,FFD166,17"
  frost     "glass,6C8CFF,FF6B3D,19C3B1,FFFFFF,31"
)
for (( i=1; i<=${#art}; i+=2 )); do shot "art/${art[i]}.png" "art.html#${art[i+1]}" 1600,1000; done
prod=(
  mug-terracotta   "mug,F6E3D4,D9673E,F4EDE2"
  bottle-sage      "bottle,E3EEE6,4F8A6E,F2C14E"
  candle-amber     "candle,F7EAD7,F4EDE2,D9673E"
  tote-ink         "tote,E6E4F2,2D2A4A,FF6B3D"
  plant-cobalt     "plant,E4ECF7,2F5BD9,3E9B6A"
  lamp-sun         "lamp,FFF1D6,F2B33D,2D2A4A"
  notebook-plum    "notebook,F1E4EE,7A2E5E,F2B33D"
  speaker-graphite "speaker,E7E7EA,34343C,FF6B3D"
)
for (( i=1; i<=${#prod}; i+=2 )); do shot "products/${prod[i]}.png" "product.html#${prod[i+1]}" 1000,1000; done
# Live Copy illustration (home page), 2x.
"$chrome" --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=2 --window-size=640,540 --screenshot="$dir/visuals/live-copy-flow.png" "file://$dir/flow.html" >/dev/null 2>&1; echo visuals/live-copy-flow.png
# Logo: dark text for light backgrounds, light text for the footer (3x).
for v in dark light; do "$chrome" --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=3 --default-background-color=00000000 --virtual-time-budget=3000 --window-size=164,40 --screenshot="$dir/visuals/logo-$v.png" "file://$dir/logo.html#$v" >/dev/null 2>&1; echo "visuals/logo-$v.png"; done
