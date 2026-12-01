// wires the simulator controls to PenSim
(function () {
  const root = document.getElementById('simroot');
  if (!root || !window.PenSim) return;
  const d = root.dataset;
  const std = JSON.parse(d.standards || '{}');
  const $ = (id) => document.getElementById(id);
  const actual = +d.count || 0;
  const resetTo = d.reset === undefined ? actual : (+d.reset || 0);

  const sim = PenSim.create($('simview'), {
    L: +d.l, W: +d.w, stage: d.stage, space: +d.space, count: actual,
    onUpdate: (s) => {
      $('sArea').textContent = s.area.toFixed(1) + ' m²';
      $('sCount').textContent = s.count;
      $('sPer').textContent = s.count ? s.perPig.toFixed(2) + ' m²' : '-';
      $('sCap').textContent = s.cap;
      const st = $('sStatus');
      st.textContent = s.status;
      st.className = 'badge b-' + s.status;
      $('sMove').textContent = s.move;
    },
  });

  const on = (id, ev, fn) => { const el = $(id); if (el) el.addEventListener(ev, fn); };
  const num = (id) => +$(id).value;

  on('btnAdd', 'click', () => sim.setCount(sim.state().count + 1));
  on('btnAdd5', 'click', () => sim.setCount(sim.state().count + 5));
  on('btnRem', 'click', () => sim.setCount(sim.state().count - 1));
  on('btnReset', 'click', () => sim.setCount(resetTo));
  on('btnPause', 'click', (e) => { e.target.textContent = sim.togglePause() ? 'Pause' : 'Play'; });

  ['inL', 'inW'].forEach((id) => on(id, 'input', () => {
    if ($('inL').value && $('inW').value) sim.setPen(num('inL'), num('inW'));
  }));
  on('inSpace', 'input', () => { if (num('inSpace') > 0) sim.setSpace(num('inSpace')); });
  on('inStage', 'change', () => {
    const s = $('inStage').value;
    if ($('inSpace') && std[s]) { $('inSpace').value = std[s].space; sim.setSpace(std[s].space); }
    sim.setStage(s);
  });
})();
