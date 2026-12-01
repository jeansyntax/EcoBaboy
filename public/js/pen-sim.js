// 3D pen simulator (three.js r128). Pigs are built from code, no model files needed.
window.PenSim = (function () {
  const STG = {
    weaner: { l: 0.55, hk: 1.25, speed: 0.22 },
    grower: { l: 0.85, hk: 1.1, speed: 0.3 },
    finisher: { l: 1.1, hk: 1.0, speed: 0.34 },
    sow: { l: 1.6, hk: 0.95, speed: 0.36 },
  };
  const rnd = (a, b) => a + Math.random() * (b - a);
  const texCache = {};

  function canvas(w, h) {
    const c = document.createElement('canvas');
    c.width = w; c.height = h;
    return c;
  }

  // skin texture per breed look
  function skin(kind) {
    if (texCache[kind]) return texCache[kind];
    const c = canvas(256, 128), g = c.getContext('2d');
    g.fillStyle = { landrace: '#efc7bb', duroc: '#9b4a2a', spotted: '#f0c8bc' }[kind];
    g.fillRect(0, 0, 256, 128);
    for (let i = 0; i < 16; i++) {
      const x = rnd(0, 256), y = rnd(0, 128), r = rnd(14, 42);
      const gr = g.createRadialGradient(x, y, 2, x, y, r);
      gr.addColorStop(0, kind === 'duroc' ? 'rgba(60,20,10,.3)' : 'rgba(214,138,128,.35)');
      gr.addColorStop(1, 'rgba(0,0,0,0)');
      g.fillStyle = gr; g.fillRect(x - r, y - r, r * 2, r * 2);
    }
    if (kind === 'spotted') {
      for (let i = 0; i < 5; i++) {
        const x = rnd(0, 256), y = rnd(10, 118), r = rnd(18, 40);
        const gr = g.createRadialGradient(x, y, r * 0.4, x, y, r);
        gr.addColorStop(0, 'rgba(38,30,28,.95)');
        gr.addColorStop(1, 'rgba(38,30,28,0)');
        g.fillStyle = gr; g.fillRect(x - r, y - r, r * 2, r * 2);
      }
    }
    for (let i = 0; i < 900; i++) {
      g.fillStyle = 'rgba(90,50,40,' + rnd(0.04, 0.12) + ')';
      g.fillRect(rnd(0, 256), rnd(0, 128), 1, rnd(1, 2.5));
    }
    const t = new THREE.CanvasTexture(c);
    t.wrapS = THREE.RepeatWrapping;
    return (texCache[kind] = t);
  }

  function beddingTexture() {
    const c = canvas(256, 256), g = c.getContext('2d');
    g.fillStyle = '#d6bb80'; g.fillRect(0, 0, 256, 256);
    const cols = ['#c8a665', '#e7d19b', '#b8955a', '#dcc28a'];
    for (let i = 0; i < 1400; i++) {
      g.fillStyle = cols[i % 4];
      g.save(); g.translate(rnd(0, 256), rnd(0, 256)); g.rotate(rnd(0, 6.28));
      g.fillRect(0, 0, rnd(2, 6), rnd(1, 2)); g.restore();
    }
    const t = new THREE.CanvasTexture(c);
    t.wrapS = t.wrapT = THREE.RepeatWrapping;
    return t;
  }

  const lathe = (pts, seg) => new THREE.LatheGeometry(pts.map((p) => new THREE.Vector2(p[0], p[1])), seg);

  // one pig, length about 1 unit along +x, scaled by the caller
  function makePig(kind, headK) {
    const g = new THREE.Group();
    const mat = new THREE.MeshStandardMaterial({ map: skin(kind), roughness: 0.88, metalness: 0 });
    const hoof = new THREE.MeshStandardMaterial({ color: 0x3a2f2a, roughness: 0.6 });
    const dark = new THREE.MeshStandardMaterial({ color: 0x1d1715, roughness: 0.5 });
    const snoutM = new THREE.MeshStandardMaterial({ color: kind === 'duroc' ? 0x7a3a22 : 0xe39a93, roughness: 0.6 });
    const add = (geo, m, x, y, z, parent) => {
      const o = new THREE.Mesh(geo, m);
      o.position.set(x, y, z); o.castShadow = true; o.receiveShadow = true;
      (parent || g).add(o);
      return o;
    };

    // body: lathe profile, thicker at the hams and shoulders, belly hangs lower
    const bg = lathe([[0.001, -0.5], [0.07, -0.48], [0.14, -0.43], [0.2, -0.34], [0.235, -0.2], [0.245, -0.02],
      [0.245, 0.12], [0.23, 0.26], [0.19, 0.37], [0.13, 0.44], [0.001, 0.48]], 28);
    bg.rotateZ(-Math.PI / 2);
    bg.scale(1, 1, 0.88);
    const bp = bg.attributes.position;
    for (let i = 0; i < bp.count; i++) { const y = bp.getY(i); bp.setY(i, y < 0 ? y * 1.1 : y * 0.97); }
    bg.computeVertexNormals();
    const body = add(bg, mat, 0, 0.34, 0);

    // head pivots at the neck
    const head = new THREE.Group();
    head.position.set(0.42, 0.33, 0);
    head.scale.setScalar(headK);
    g.add(head);
    const hg = lathe([[0.001, -0.05], [0.12, -0.03], [0.15, 0.05], [0.14, 0.13], [0.11, 0.21], [0.08, 0.27], [0.065, 0.31], [0.001, 0.32]], 20);
    hg.rotateZ(-Math.PI / 2); hg.scale(1, 1, 0.88);
    add(hg, mat, 0, 0, 0, head);
    const sg = new THREE.CylinderGeometry(0.075, 0.08, 0.035, 16); sg.rotateZ(-Math.PI / 2);
    add(sg, snoutM, 0.325, -0.005, 0, head);
    [-1, 1].forEach((s) => {
      const ng = new THREE.CylinderGeometry(0.014, 0.014, 0.012, 8); ng.rotateZ(-Math.PI / 2);
      add(ng, dark, 0.343, -0.004, s * 0.026, head);
      add(new THREE.SphereGeometry(0.017, 10, 8), dark, 0.14, 0.07, s * 0.1, head);
      // ear flops forward and down
      const eg = new THREE.ConeGeometry(0.075, 0.17, 10); eg.translate(0, 0.085, 0); eg.scale(1, 1, 0.25);
      const ear = add(eg, mat, 0.04, 0.12, s * 0.09, head);
      ear.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), new THREE.Vector3(0.5, -0.35, s * 0.8).normalize());
    });
    head.rotation.z = -0.22;

    // four legs, hips at the body, hooves at the floor
    const legs = [];
    [[0.3, 1], [0.3, -1], [-0.3, 1], [-0.3, -1]].forEach((a) => {
      const lg = new THREE.Group();
      lg.position.set(a[0], 0.3, a[1] * 0.12);
      const ug = new THREE.CylinderGeometry(0.055, 0.036, 0.27, 10); ug.translate(0, -0.135, 0);
      add(ug, mat, 0, 0, 0, lg);
      add(new THREE.CylinderGeometry(0.038, 0.04, 0.04, 10), hoof, 0, -0.28, 0, lg);
      g.add(lg); legs.push(lg);
    });

    // curly tail
    const curve = new THREE.CatmullRomCurve3([
      new THREE.Vector3(0, 0, 0), new THREE.Vector3(-0.05, 0.04, 0.01), new THREE.Vector3(-0.06, 0.1, 0.02),
      new THREE.Vector3(-0.03, 0.14, 0), new THREE.Vector3(0, 0.12, -0.02),
    ]);
    const tail = new THREE.Group();
    tail.position.set(-0.48, 0.42, 0);
    add(new THREE.TubeGeometry(curve, 14, 0.012, 6), mat, 0, 0, 0, tail);
    g.add(tail);

    g.userData = { legs, head, tail, body };
    return g;
  }

  function create(el, opt) {
    const S = { L: opt.L || 4, W: opt.W || 3, stage: opt.stage || 'grower', space: opt.space || 0.8, pigs: [], run: true, tight: 0, msg: '', t: 0 };
    let P = {};
    const setP = () => { const l = (STG[S.stage] || STG.grower).l; P = { l, r: l * 0.36, m: l * 0.45 }; };
    setP();

    let ren;
    try {
      ren = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    } catch (e) {
      el.innerHTML = '<p style="padding:20px">3D view needs WebGL. Try a newer browser.</p>';
      return { setPen() {}, setStage() {}, setSpace() {}, setCount() {}, togglePause() { return true; }, state() { return { count: 0 }; } };
    }
    ren.shadowMap.enabled = true;
    ren.shadowMap.type = THREE.PCFSoftShadowMap;
    ren.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    el.appendChild(ren.domElement);
    const hint = document.createElement('div');
    hint.className = 'hint'; hint.textContent = 'Drag to rotate, scroll or pinch to zoom';
    el.appendChild(hint);

    const scene = new THREE.Scene();
    const cam = new THREE.PerspectiveCamera(42, 1, 0.1, 300);
    scene.add(new THREE.HemisphereLight(0xffffff, 0x8a7a60, 0.8));
    const sun = new THREE.DirectionalLight(0xfff4e0, 0.85);
    sun.position.set(6, 12, 7); sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    scene.add(sun);
    const penGrp = new THREE.Group(); scene.add(penGrp);
    const pigGrp = new THREE.Group(); scene.add(pigGrp);

    let yaw = 0.7, pitch = 0.8, dist = 9, railMat;
    const place = () => {
      cam.position.set(dist * Math.sin(yaw) * Math.cos(pitch), dist * Math.sin(pitch), dist * Math.cos(yaw) * Math.cos(pitch));
      cam.lookAt(0, 0.2, 0);
    };
    const fit = () => { dist = Math.max(S.L, S.W) * 1.5 + 2.2; place(); };

    function buildPen() {
      while (penGrp.children.length) penGrp.remove(penGrp.children[0]);
      const { L, W } = S;
      const bt = beddingTexture(); bt.repeat.set(L / 1.2, W / 1.2);
      const floor = new THREE.Mesh(new THREE.BoxGeometry(L, 0.08, W), new THREE.MeshStandardMaterial({ map: bt, roughness: 1 }));
      floor.position.y = -0.04; floor.receiveShadow = true; penGrp.add(floor);
      const ground = new THREE.Mesh(new THREE.CircleGeometry(Math.max(L, W) * 3, 40), new THREE.MeshStandardMaterial({ color: 0xcfc6b0, roughness: 1 }));
      ground.rotation.x = -Math.PI / 2; ground.position.y = -0.09; ground.receiveShadow = true; penGrp.add(ground);
      const wallM = new THREE.MeshStandardMaterial({ color: 0xb8b2a4, roughness: 0.9 });
      railMat = new THREE.MeshStandardMaterial({ color: 0x2e7d32, roughness: 0.6 });
      const wall = (w, d, x, z) => {
        const m = new THREE.Mesh(new THREE.BoxGeometry(w, 0.8, d), wallM);
        m.position.set(x, 0.4, z); m.castShadow = true; m.receiveShadow = true; penGrp.add(m);
        const r = new THREE.Mesh(new THREE.BoxGeometry(w, 0.06, d + 0.04), railMat);
        r.position.set(x, 0.83, z); penGrp.add(r);
      };
      wall(L + 0.12, 0.06, 0, W / 2 + 0.03); wall(L + 0.12, 0.06, 0, -W / 2 - 0.03);
      wall(0.06, W, L / 2 + 0.03, 0); wall(0.06, W, -L / 2 - 0.03, 0);
      const sc = Math.max(L, W) / 2 + 2;
      sun.shadow.camera.left = -sc; sun.shadow.camera.right = sc; sun.shadow.camera.top = sc; sun.shadow.camera.bottom = -sc;
      sun.shadow.camera.updateProjectionMatrix();
    }

    const bounds = () => [Math.max(0.05, S.L / 2 - P.m), Math.max(0.05, S.W / 2 - P.m * 0.7)];

    function spawn() {
      const [bx, bz] = bounds();
      const k = Math.random();
      const kind = k < 0.6 ? 'landrace' : k < 0.8 ? 'spotted' : 'duroc';
      const g = makePig(kind, (STG[S.stage] || STG.grower).hk);
      g.scale.setScalar(P.l * rnd(0.94, 1.06));
      const q = { g, x: rnd(-bx, bx), z: rnd(-bz, bz), a: rnd(0, 6.28), ta: 0, t: rnd(0, 3), state: 'stand', amp: 0, ph: rnd(0, 6), seed: rnd(0, 10), hp: 0 };
      g.position.set(q.x, 0, q.z);
      pigGrp.add(g); S.pigs.push(q);
    }

    function relax() {
      const [bx, bz] = bounds();
      for (let it = 0; it < 25; it++) {
        S.pigs.forEach((q, i) => S.pigs.forEach((n, j) => {
          if (i === j) return;
          const dx = q.x - n.x, dz = q.z - n.z, dd = Math.hypot(dx, dz) || 0.001;
          if (dd < P.r * 2) { const p = (P.r * 2 - dd) * 0.5; q.x += dx / dd * p; q.z += dz / dd * p; }
          q.x = Math.max(-bx, Math.min(bx, q.x)); q.z = Math.max(-bz, Math.min(bz, q.z));
        }));
      }
      S.pigs.forEach((q) => q.g.position.set(q.x, 0, q.z));
    }

    function metrics() {
      const area = S.L * S.W, count = S.pigs.length, cap = Math.floor(area / Math.max(S.space, 0.1));
      let status = 'comfortable';
      if (count === 0) status = 'empty';
      else if (count > cap) status = 'overcrowded';
      else if (count / Math.max(cap, 1) > 0.85) status = 'tight';
      const move = count === 0 ? '-' : S.tight < 0.12 ? 'Roaming freely' : S.tight < 0.5 ? 'Bumping, tight' : 'Cannot move freely';
      return { area, count, cap, perPig: count ? area / count : area, status, move };
    }

    function refresh() {
      const m = metrics();
      if (railMat) railMat.color.set({ comfortable: 0x2e7d32, tight: 0xc27a00, overcrowded: 0xc62828, empty: 0x777777 }[m.status]);
      S.msg = m.move;
      if (opt.onUpdate) opt.onUpdate(m);
    }

    function step(dt) {
      S.t += dt;
      const [bx, bz] = bounds();
      const cd = P.r * 2.6;
      let tot = 0;
      const sp = (STG[S.stage] || STG.grower).speed;
      S.pigs.forEach((q, i) => {
        const u = q.g.userData;
        if (S.run) {
          q.t -= dt;
          if (q.t <= 0) {
            q.t = rnd(2, 6);
            const k = Math.random();
            q.state = k < 0.55 ? 'walk' : k < 0.8 ? 'stand' : 'root';
            q.ta = rnd(0, 6.283);
          }
          if (Math.abs(q.x) > bx - 0.1 || Math.abs(q.z) > bz - 0.1) { q.ta = Math.atan2(-q.z, -q.x); if (q.state !== 'walk') q.state = 'walk'; }
          q.a += Math.atan2(Math.sin(q.ta - q.a), Math.cos(q.ta - q.a)) * Math.min(1, dt * 3);
          const v = q.state === 'walk' ? sp : 0;
          q.x += Math.cos(q.a) * v * dt; q.z += Math.sin(q.a) * v * dt;
          let o = 0;
          S.pigs.forEach((n, j) => {
            if (i === j) return;
            const dx = q.x - n.x, dz = q.z - n.z, dd = Math.hypot(dx, dz) || 0.001;
            if (dd < cd) o += (cd - dd) / cd;
            if (dd < P.r * 2) { const p = (P.r * 2 - dd) * 0.5; q.x += dx / dd * p; q.z += dz / dd * p; }
          });
          tot += o;
          q.x = Math.max(-bx, Math.min(bx, q.x)); q.z = Math.max(-bz, Math.min(bz, q.z));
          q.amp += ((v > 0 ? 1 : 0) - q.amp) * Math.min(1, dt * 6);
          q.ph += dt * (v / P.l) * 7;
          q.hp += ((q.state === 'root' ? 1 : 0) - q.hp) * Math.min(1, dt * 3);
        }
        // legs swing in diagonal pairs, small bob, head and tail motion
        u.legs.forEach((l, k) => { l.rotation.z = (k === 0 || k === 3 ? 1 : -1) * Math.sin(q.ph) * 0.55 * q.amp; });
        u.body.position.y = 0.34 + Math.abs(Math.sin(q.ph * 2)) * 0.012 * q.amp;
        u.body.scale.y = 1 + Math.sin(S.t * 2.2 + q.seed) * 0.012;
        u.head.rotation.z = -0.22 - q.hp * 0.55 + Math.sin(q.ph) * 0.04 * q.amp + Math.sin(S.t * 9 + q.seed) * 0.03 * q.hp;
        u.tail.rotation.y = Math.sin(S.t * (4 + q.amp * 3) + q.seed) * 0.35;
        q.g.position.set(q.x, 0, q.z);
        q.g.rotation.y = -q.a;
      });
      if (S.run && S.pigs.length) {
        S.tight = S.tight * 0.97 + (tot / S.pigs.length) * 0.03;
        const label = metrics().move;
        if (label !== S.msg) refresh();
      }
    }

    function resize() {
      const w = el.clientWidth || 600, h = el.clientHeight || 400;
      ren.setSize(w, h, false); cam.aspect = w / h; cam.updateProjectionMatrix();
    }
    if (window.ResizeObserver) new ResizeObserver(resize).observe(el); else window.addEventListener('resize', resize);

    // orbit with pointer, zoom with wheel
    let drag = null;
    el.addEventListener('pointerdown', (e) => { drag = [e.clientX, e.clientY]; el.setPointerCapture(e.pointerId); });
    el.addEventListener('pointerup', () => { drag = null; });
    el.addEventListener('pointermove', (e) => {
      if (!drag) return;
      yaw -= (e.clientX - drag[0]) * 0.008;
      pitch = Math.min(1.45, Math.max(0.15, pitch + (e.clientY - drag[1]) * 0.006));
      drag = [e.clientX, e.clientY]; place();
    });
    el.addEventListener('wheel', (e) => { e.preventDefault(); dist = Math.min(80, Math.max(3, dist * (1 + e.deltaY * 0.001))); place(); }, { passive: false });

    const MAXP = 80;
    const api = {
      setPen(L, W) { S.L = Math.min(50, Math.max(1, L)); S.W = Math.min(50, Math.max(1, W)); buildPen(); relax(); fit(); S.tight = 0; refresh(); },
      setSpace(s) { S.space = s; refresh(); },
      setStage(st) {
        S.stage = st; setP();
        const n = S.pigs.length;
        while (pigGrp.children.length) pigGrp.remove(pigGrp.children[0]);
        S.pigs = []; for (let i = 0; i < n; i++) spawn();
        relax(); S.tight = 0; refresh();
      },
      setCount(n) {
        n = Math.max(0, Math.min(MAXP, Math.round(n)));
        while (S.pigs.length < n) spawn();
        while (S.pigs.length > n) pigGrp.remove(S.pigs.pop().g);
        relax(); refresh();
      },
      togglePause() { S.run = !S.run; return S.run; },
      state() { return metrics(); },
    };

    buildPen(); resize(); fit();
    api.setCount(opt.count || 0);
    let last = performance.now();
    (function loop(t) {
      requestAnimationFrame(loop);
      const dt = Math.min(0.05, (t - last) / 1000 || 0); last = t;
      step(dt); ren.render(scene, cam);
    })(last);
    return api;
  }

  return { create, makePig, STG };
})();
