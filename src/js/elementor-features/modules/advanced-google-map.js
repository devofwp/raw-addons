// Registered as global callback by the template's inline script loader.
window.rawAddonsGoogleMapInit = function () {
  document.querySelectorAll('.agm-canvas[data-agm]').forEach(initMapCanvas);
};

function initMapCanvas(canvas) {
  if (canvas._agmBound) return;
  canvas._agmBound = true;

  let cfg = {};
  try { cfg = JSON.parse(canvas.dataset.agm); } catch (_) { return; }

  const {
    lat        = 40.7128,
    lng        = -74.006,
    zoom       = 13,
    mapType    = 'roadmap',
    disableUI  = false,
    scrollwheel= false,
    style      = null,
    markers    = [],
  } = cfg;

  /* global google */
  if (typeof google === 'undefined' || !google.maps) return;

  const mapOptions = {
    center: { lat, lng },
    zoom,
    mapTypeId: mapType,
    disableDefaultUI: disableUI,
    scrollwheel,
    styles: style || [],
  };

  const map = new google.maps.Map(canvas, mapOptions);

  markers.forEach((m) => {
    const markerOpts = {
      position : { lat: m.lat, lng: m.lng },
      map,
      title    : m.title || '',
    };

    if (m.icon) {
      markerOpts.icon = { url: m.icon, scaledSize: new google.maps.Size(36, 36) };
    }

    const marker = new google.maps.Marker(markerOpts);

    if (m.title || m.desc) {
      const content = `<div class="agm-infowindow"><strong>${m.title}</strong>${m.desc ? '<p>' + m.desc + '</p>' : ''}</div>`;
      const infoWindow = new google.maps.InfoWindow({ content });
      marker.addListener('click', () => infoWindow.open(map, marker));
    }
  });
}

export function initAdvancedGoogleMap(root) {
  // If API already loaded, init any canvases in this root immediately
  if (typeof google !== 'undefined' && google.maps) {
    root.querySelectorAll('.agm-canvas[data-agm]').forEach(initMapCanvas);
  }
  // Otherwise the rawAddonsGoogleMapInit callback will fire when the API loads
}
