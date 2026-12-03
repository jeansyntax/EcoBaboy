/* ECO BABOY: ASF map (Leaflet). All user-supplied text is escaped before it goes into a popup. */
(function () {
  var el = document.getElementById('asfMap');
  if (!el || !window.L) return;

  var COLORS = { confirmed: '#b13a32', suspected: '#d79b2e', ruled_out: '#8b968a' };
  var HOME = { center: [12.88, 121.77], zoom: 6 };

  var map = L.map(el, { zoomControl: true }).setView(HOME.center, HOME.zoom);
  var bases = {
    street: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }),
    satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Tiles &copy; Esri' })
  };
  var base = bases.street.addTo(map);
  L.control.scale({ imperial: false }).addTo(map);

  var pins = L.layerGroup().addTo(map);
  var rings = L.layerGroup().addTo(map);
  var heat = null;
  var last = null;          // last JSON payload
  var byBrgy = {};          // normalised barangay -> [latlng]

  var $ = function (id) { return document.getElementById(id); };
  var norm = function (s) { return String(s || '').trim().toLowerCase(); };
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function message(text) {
    var m = $('asfMsg');
    m.textContent = text || '';
    m.classList.toggle('show', !!text);
  }
  function km(n) { return (Math.round(n * 10) / 10) + ' km'; }

  function popup(p) {
    var h = '<b style="font-size:14px">' + esc(p.code) + (p.mine ? ' (your farm)' : '') + '</b><br>' +
      '<b>' + esc(p.label) + ' ASF</b>' + (p.stage ? ' &middot; ' + esc(p.stage) : '') + '<br>' +
      esc(p.barangay) + '<br><span style="color:#68755f">Reported ' + esc(p.date) + '</span><br>' +
      esc(p.pigs_affected) + ' pigs affected, ' + esc(p.pigs_dead) + ' dead';
    if (p.approx) h += '<br><span style="color:#68755f">Approximate location</span>';
    if (p.closed) h += '<br><span style="color:#68755f">Case closed</span>';
    return h;
  }

  function render(data) {
    last = data;
    pins.clearLayers(); rings.clearLayers();
    if (heat) { map.removeLayer(heat); heat = null; }
    byBrgy = {};
    var pts = [], heatPts = [];
    var s = data.settings || {};

    data.features.forEach(function (f) {
      var p = f.properties, ll = [f.geometry.coordinates[1], f.geometry.coordinates[0]];
      pts.push(ll);
      (byBrgy[norm(p.barangay)] = byBrgy[norm(p.barangay)] || []).push(ll);
      heatPts.push([ll[0], ll[1], p.asf_status === 'confirmed' ? 1 : 0.5]);

      var c = COLORS[p.asf_status] || COLORS.suspected;
      var m = L.circleMarker(ll, {
        radius: p.mine ? 11 : 9, color: p.mine ? '#18220f' : '#ffffff', weight: p.mine ? 3 : 2,
        dashArray: p.approx ? '3 3' : null, fillColor: c, fillOpacity: p.approx ? 0.8 : 0.95
      });
      m.bindPopup(popup(p));
      pins.addLayer(m);

      if (p.asf_status === 'confirmed') {
        rings.addLayer(L.circle(ll, { radius: s.red_km * 1000, color: COLORS.confirmed, weight: 1.5, fillColor: COLORS.confirmed, fillOpacity: 0.12, interactive: false }));
        rings.addLayer(L.circle(ll, { radius: s.watch_km * 1000, color: '#c98a1d', weight: 1.5, dashArray: '6 6', fillOpacity: 0.03, interactive: false }));
      }
    });

    if (!$('tRings').checked) map.removeLayer(rings); else if (!map.hasLayer(rings)) rings.addTo(map);
    if ($('tHeat').checked && L.heatLayer && heatPts.length) {
      heat = L.heatLayer(heatPts, { radius: 30, blur: 24, maxZoom: 12, gradient: { 0.3: '#d5e2c9', 0.6: '#d79b2e', 1: '#b13a32' } }).addTo(map);
    }

    $('lgRed').textContent = 'Quarantine radius (' + km(s.red_km) + ')';
    $('lgWatch').textContent = 'Watch radius (' + km(s.watch_km) + ')';
    var st = data.stats;
    $('kConfirmed').textContent = st.confirmed; $('kSuspected').textContent = st.suspected;
    $('kBarangays').textContent = st.barangays; $('kHigh').textContent = st.high_risk;

    renderList(data.barangays);

    if (pts.length) {
      message('');
      map.fitBounds(L.latLngBounds(pts).pad(0.35), { maxZoom: 13 });
    } else {
      message('No ASF cases match these filters.');
      map.setView(HOME.center, HOME.zoom);
    }
  }

  function renderList(rows) {
    var box = $('brgyList');
    box.textContent = '';
    if (!rows.length) {
      var e = document.createElement('div');
      e.className = 'empty'; e.textContent = 'No affected barangays.';
      box.appendChild(e); return;
    }
    rows.forEach(function (b) {
      var row = document.createElement('button');
      row.type = 'button'; row.className = 'maprow';
      var left = document.createElement('div');
      var nm = document.createElement('b'); nm.textContent = b.name;
      var sm = document.createElement('small'); sm.className = 'muted';
      sm.textContent = b.cases + (b.cases === 1 ? ' case' : ' cases') + (b.confirmed ? ', ' + b.confirmed + ' confirmed' : '') + (b.pigs_dead ? ', ' + b.pigs_dead + ' dead' : '');
      left.appendChild(nm); left.appendChild(document.createElement('br')); left.appendChild(sm);
      var badge = document.createElement('span');
      badge.className = 'badge b-' + b.risk; badge.textContent = b.risk;
      row.appendChild(left); row.appendChild(badge);
      row.addEventListener('click', function () {
        var pts = byBrgy[norm(b.name)];
        if (pts && pts.length) map.fitBounds(L.latLngBounds(pts).pad(0.5), { maxZoom: 15 });
      });
      box.appendChild(row);
    });
  }

  function load() {
    var q = new URLSearchParams({ year: $('fYear').value });
    if ($('fMonth').value) q.set('month', $('fMonth').value);
    if ($('fStatus').value) q.set('status', $('fStatus').value);
    if ($('fClosed').checked) q.set('closed', '1');
    message('Loading...');
    fetch(window.ASF_CFG.dataUrl + '?' + q.toString(), { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(render)
      .catch(function () { message('Could not load the map data. Please refresh the page.'); });
  }

  ['fYear', 'fMonth', 'fStatus', 'fClosed'].forEach(function (id) { $(id).addEventListener('change', load); });
  $('tRings').addEventListener('change', function () { if (this.checked) rings.addTo(map); else map.removeLayer(rings); });
  $('tHeat').addEventListener('change', function () { if (last) render(last); });
  $('bReset').addEventListener('click', function () {
    var all = []; Object.keys(byBrgy).forEach(function (k) { all = all.concat(byBrgy[k]); });
    if (all.length) map.fitBounds(L.latLngBounds(all).pad(0.35), { maxZoom: 13 }); else map.setView(HOME.center, HOME.zoom);
  });
  Array.prototype.forEach.call(document.querySelectorAll('.seg button'), function (b) {
    b.addEventListener('click', function () {
      map.removeLayer(base); base = bases[b.dataset.base].addTo(map); base.bringToBack();
      Array.prototype.forEach.call(document.querySelectorAll('.seg button'), function (x) { x.classList.toggle('on', x === b); });
    });
  });

  load();
})();
