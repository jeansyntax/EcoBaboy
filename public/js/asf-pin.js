/* ECO BABOY: farm pin picker on the health report form (shown only when ASF is suspected). */
(function () {
  var chk = document.getElementById('asfCheck'), box = document.getElementById('asfPin');
  var el = document.getElementById('pinMap');
  if (!el || !window.L) return;
  var standalone = !chk;
  var latI = document.getElementById('lat'), lngI = document.getElementById('lng');
  var status = document.getElementById('pinStatus'), locBtn = document.getElementById('useLoc');
  var map = null, marker = null;
  L.Icon.Default.imagePath = el.getAttribute('data-img');

  function setPoint(lat, lng, zoom) {
    lat = +lat.toFixed(6); lng = +lng.toFixed(6);
    latI.value = lat; lngI.value = lng;
    if (!marker) {
      marker = L.marker([lat, lng], { draggable: true }).addTo(map);
      marker.on('dragend', function () { var p = marker.getLatLng(); setPoint(p.lat, p.lng); });
    } else { marker.setLatLng([lat, lng]); }
    status.textContent = 'Pinned: ' + lat.toFixed(5) + ', ' + lng.toFixed(5) + '. Drag the pin to adjust.';
    if (zoom) map.setView([lat, lng], zoom);
  }

  function init() {
    if (map) { setTimeout(function () { map.invalidateSize(); }, 50); return; }
    var PH = L.latLngBounds([4, 116], [22, 128]);
    map = L.map(el, { maxBounds: PH.pad(0.1), maxBoundsViscosity: 1, minZoom: 5 }).fitBounds(PH);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
    map.on('click', function (e) {
      if (!PH.contains(e.latlng)) { status.textContent = 'That point is outside the Philippines. Tap inside the country.'; return; }
      setPoint(e.latlng.lat, e.latlng.lng);
    });
    if (latI.value && lngI.value) setPoint(parseFloat(latI.value), parseFloat(lngI.value), 14);
    setTimeout(function () { map.invalidateSize(); }, 50);
  }

  function sync() {
    if (standalone) { init(); return; }
    var on = chk.checked;
    box.style.display = on ? 'block' : 'none';
    latI.disabled = lngI.disabled = !on;   // disabled fields are not submitted
    if (on) init();
  }

  locBtn.addEventListener('click', function () {
    if (!navigator.geolocation) { status.textContent = 'Your browser cannot share its location. Tap the map instead.'; return; }
    status.textContent = 'Finding your location...';
    navigator.geolocation.getCurrentPosition(
      function (pos) { setPoint(pos.coords.latitude, pos.coords.longitude, 15); },
      function () { status.textContent = 'Could not get your location. Tap the map instead.'; },
      { enableHighAccuracy: true, timeout: 10000 }
    );
  });

  if (chk) chk.addEventListener('change', sync);
  sync();
})();
